<?php

namespace modmore\Commerce\Gateways;

use comOrder;
use comOrderItem;
use comOrderShipment;
use modmore\Commerce\Admin\Widgets\Form\CheckboxField;
use modmore\Commerce\Admin\Widgets\Form\PasswordField;
use modmore\Commerce\Admin\Widgets\Form\SelectField;
use modmore\Commerce\Admin\Widgets\Form\TextField;
use modmore\Commerce\Exceptions\ViewException;
use Omnipay\Common\Item;
use Omnipay\Common\Message\ResponseInterface;
use Omnipay\Common\PaymentMethod;
use Omnipay\MultiSafepay\RestGateway;

/**
 * @package modmore\Commerce\Gateways
 * @property RestGateway $instance
 */
class MultiSafePay extends BaseGateway
{
    protected $omnipayGateway = 'MultiSafepay_Rest';

    /**
     * @param \comPaymentMethod $method
     * @return array
     */
    public function getGatewayProperties(\comPaymentMethod $method)
    {
        $fields = [];

        $fields[] = new PasswordField($this->commerce, [
            'name' => 'properties[apiKey]',
            'label' => $this->adapter->lexicon('commerce.gateway.multisafepay.api_key'),
            'description' => $this->adapter->lexicon('commerce.gateway.multisafepay.api_key.description'),
            'value' => $method->getProperty('apiKey'),
        ]);

        $fields[] = new TextField($this->commerce, [
            'name' => 'properties[locale]',
            'label' => $this->adapter->lexicon('commerce.gateway.multisafepay.locale'),
            'description' => $this->adapter->lexicon('commerce.gateway.multisafepay.locale.description'),
            'value' => $method->getProperty('locale'),
        ]);

        $options = [];
        $options[] = [
            'value' => '',
            'label' => $this->adapter->lexicon('commerce.gateway.multisafepay.gateway.any'),
        ];

        try {
            $request = $this->instance->fetchPaymentMethods();
            $response = $request->send();
            if ($response->isSuccessful()) {
                /** @var PaymentMethod[] $paymentMethods */
                $paymentMethods = $response->getPaymentMethods();

                foreach ($paymentMethods as $pm) {
                    $options[] = [
                        'value' => $pm->getId(),
                        'label' => $pm->getName()
                    ];
                }
            } else {
                $this->adapter->log(1, 'Could not load available MultiSafePay payment methods: ' . $response->getMessage() . ' with parameters ' . print_r($response->getRequest()->getParameters(), true));
            }
        } catch (\Exception $e) {
            $this->adapter->log(1, 'Could not load payment methods for MultiSafePay, threw exception ' . get_class($e) . ' with message ' . $e->getMessage(), '', __METHOD__, __FILE__, __LINE__);
        }

        $fields[] = new SelectField($this->commerce, [
            'name' => 'properties[gateway]',
            'label' => $this->adapter->lexicon('commerce.gateway.multisafepay.gateway'),
            'description' => $this->adapter->lexicon('commerce.gateway.multisafepay.gateway.description'),
            'options' => $options,
            'value' => $method->getProperty('gateway'),
        ]);


        $fields[] = new CheckboxField($this->commerce, [
            'name' => 'properties[testMode]',
            'label' => $this->adapter->lexicon('commerce.gateway.test_mode'),
            'description' => $this->adapter->lexicon('commerce.gateway.multisafepay.test_mode.description'),
            'value' => $method->getProperty('testMode'),
        ]);

        return $fields;
    }

    /**
     * @param \comOrder $order
     * @return string
     */
    public function getPaymentForm(\comOrder $order)
    {
        if ($this->method->getProperty('gateway') === 'IDEAL') {
            $issuers = $this->instance->fetchIssuers([
                'paymentMethod' => 'IDEAL',
            ])->send();

            try {
                return $this->commerce->view()->render('frontend/gateways/mollie/issuers.twig', [
                    'issuers' => $issuers->getIssuers(),
                    'method' => $this->method->get('id'),
                ]);
            } catch (ViewException $e) {
                $this->adapter->log(1, 'ViewException rendering frontend/gateways/mollie/issuers.twig: ' . $e->getMessage());
            }
        }

        // @todo Show other available gateways

        return '';
    }

    public function preparePurchaseOptions(array $options = [])
    {
        $options = parent::preparePurchaseOptions($options);
        if ($options['gateway'] === 'IDEAL' && !empty($options['issuer'])) {
            $options['type'] = 'direct';
        } elseif (in_array($options['gateway'], ['BANKTRANS', 'DIRDEB', 'PAYAFTER', 'PAYPAL'], true)) {
            $options['type'] = 'direct';
        } else {
            $options['type'] = 'redirect';
        }
        return $options;
    }

    /**
     * {@inheritdoc}
     *
     * @param array $data
     * @return bool|\Omnipay\Common\Message\AbstractResponse
     */
    public function handleNotification(array $data = array())
    {
        return $this->completePurchase($data);
    }

    /**
     * Grab transaction information from the response to store.
     *
     * @param ResponseInterface $response
     * @return array
     */
    public function getTransactionInfo(ResponseInterface $response)
    {
        $data = $response->getData();

        $method = $data['method'];
        $return = [
            'method' => $method,
        ];

        if (array_key_exists('gateway_info', $data) && is_array($data['gateway_info'])) {
            $map = [
                'issuer_id' => 'issuer',
                'bank_account' => 'customer_account',
                'account_id' => 'customer_account',
                'account_holder_name' => 'customer_name',
                'account_holder_country' => 'country',
                'account_holder_iban' => 'customer_account',
                'account_holder_bic' => 'customer_bic',
            ];
            foreach ($data['gateway_info'] as $key => $value) {
                if (array_key_exists($key, $map)) {
                    $return[$map[$key]] = $value;
                }
            }
        }

        return $return;
    }

    /**
     * @param comOrderItem $item
     * @return Item
     */
    // phpcs:ignore PSR2.Methods.MethodDeclaration.Underscore
    protected function _prepareItem(comOrderItem $item)
    {
        return new Item([
            'name' => $item->get('name'),
            'price' => number_format(round($item->getTotal() / $item->get('quantity') / 100, 2), 2),
            'description' => $item->get('description'),
            'quantity' => $item->get('quantity')
        ]);
    }

    /**
     * @param comOrderShipment $shipment
     * @return null|Item
     */
    // phpcs:ignore PSR2.Methods.MethodDeclaration.Underscore
    protected function _prepareShipmentItem(comOrderShipment $shipment)
    {
        $feeInclusive = $shipment->get('fee_incl_tax');
        if ($feeInclusive !== 0) {
            $method = $shipment->getShippingMethod();
            return new Item([
                'name' => $method ? $method->get('name') : $this->adapter->lexicon('commerce.shipping'),
                'price' => number_format(round($feeInclusive / 100, 2), 2),
                'description' => '',
                'quantity' => 1,
            ]);
        }
        return null;
    }

    /**
     * @param comOrder $order
     * @return null|Item
     */
    // phpcs:ignore PSR2.Methods.MethodDeclaration.Underscore
    protected function _prepareTransactionItem(comOrder $order)
    {
        $transaction = $order->get('transaction');
        if ($transaction !== 0) {
            return new Item([
                'name' => $this->adapter->lexicon('commerce.transaction_fee'),
                'price' => number_format(round($transaction / 100, 2), 2),
                'description' => '',
                'quantity' => 1,
            ]);
        }
        return null;
    }
}
