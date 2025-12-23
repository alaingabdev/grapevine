<?php

namespace modmore\Commerce\Gateways\Omnipay;

use comOrder;
use comOrderAddress;
use comOrderItem;
use comOrderShipment;
use comPaymentMethod;
use comTransaction;
use modmore\Commerce\Adapter\AdapterInterface;
use modmore\Commerce\Adapter\Revolution;
use modmore\Commerce\Gateways\Exceptions\InvalidStateException;
use modmore\Commerce\Gateways\Exceptions\TransactionException;
use modmore\Commerce\Gateways\Helpers\GatewayHelper;
use modmore\Commerce\Gateways\Interfaces\GatewayInterface;
use modmore\Commerce\Gateways\Interfaces\WebhookGatewayInterface;
use Omnipay\Common\AbstractGateway;
use Omnipay\Common\CreditCard;
use Omnipay\Common\Exception\OmnipayException;
use Omnipay\Common\Exception\RuntimeException;
use Omnipay\Common\Item;
use Omnipay\Common\Message\RedirectResponseInterface;
use Omnipay\Common\Message\ResponseInterface;
use Omnipay\Omnipay;

abstract class OmnipayGateway implements GatewayInterface, WebhookGatewayInterface
{
    protected $gatewayName;

    /**
     * @var \Commerce
     */
    protected $commerce;

    /**
     * @var AdapterInterface|Revolution
     */
    protected $adapter;

    /**
     * @var comPaymentMethod
     */
    protected $method;

    /**
     * @var AbstractGateway
     */
    protected $instance;

    /**
     * Creates
     *
     * @param \Commerce $commerce
     * @param comPaymentMethod $method
     */
    public function __construct(\Commerce $commerce, comPaymentMethod $method)
    {
        $this->commerce = $commerce;
        $this->adapter = $this->commerce->adapter;
        $this->method = $method;

        try {
            $this->instance = Omnipay::create($this->gatewayName);
            if ($this->instance instanceof AbstractGateway) {
                $this->instance->initialize($this->method->getProperties());
            }
        } catch (RuntimeException $e) {
            $this->commerce->adapter->log(1, 'Exception instantiating gateway "' . $this->gatewayName . '" in ' . get_class($this) . ': ' . $e->getMessage() . ' (#' . $e->getCode() . ') ');
            $this->instance = false;
        }
    }

    public function view(comOrder $order)
    {
        return '';
    }

    public function submit(comTransaction $transaction, array $data)
    {
        if ($this->instance->supportsPurchase()) {
            $data = $this->_prepareRequestOptions($transaction, $data);
            try {
                $response = $this->instance->purchase($data)->send();
                if ($response instanceof ResponseInterface) {
                    return static::responseToTransaction($response);
                }
            } catch (OmnipayException $e) {
                throw new TransactionException($e->getMessage(), $e->getCode(), $e);
            }
            throw new TransactionException('Failed submitting payment to provider');
        }

        throw new TransactionException('purchase() not implemented in Omnipay driver');
    }

    public function returned(comTransaction $transaction, array $data)
    {
        if ($this->instance->supportsCompletePurchase()) {
            $options = $this->_prepareRequestOptions($transaction, $data);
            try {
                $response = $this->instance->completePurchase($options)->send();
                if ($response instanceof ResponseInterface) {
                    return static::responseToTransaction($response);
                }
            } catch (OmnipayException $e) {
                throw new TransactionException($e->getMessage(), $e->getCode(), $e);
            }
            throw new TransactionException('Failed verifying payment to provider');
        }
        throw new TransactionException('completePurchase() not implemented in Omnipay driver');
    }

    public function webhook(comTransaction $transaction, array $data)
    {
        if ($this->instance->supportsAcceptNotification()) {
            $options = $this->_prepareRequestOptions($transaction, $data);
            try {
                $response = $this->instance->acceptNotification($options);
                if ($response instanceof ResponseInterface) {
                    return static::responseToTransaction($response);
                }
            } catch (OmnipayException $e) {
                throw new TransactionException($e->getMessage(), $e->getCode(), $e);
            }
            throw new TransactionException('Failed handling webhook, did not receive expected response');
        }
        throw new TransactionException('completePurchase() not implemented in Omnipay driver');
    }

    public function getGatewayProperties(comPaymentMethod $method)
    {
        return [];
    }

    /**
     * Prepares an array containing all information necessary to tell OmniPay to charge the customer. This includes
     * the transaction amount, items in the order, a description etc.
     *
     * @param comTransaction $transaction
     * @param array $options
     * @return array
     */
    // phpcs:ignore PSR2.Methods.MethodDeclaration.Underscore
    protected function _prepareRequestOptions(comTransaction $transaction, array $options = [])
    {
        $order = $transaction->getOrder();
        if (!($order instanceof comOrder)) {
            throw new InvalidStateException('Can\'t prepare purchase options; transaction has no associated order.');
        }

        $options = array_merge($this->method->getProperties(), $options);
        $options['card'] = $this->_prepareCard($order);
        $options['items'] = $this->_prepareItems($order);
        $options['amount'] = round($transaction->get('amount') / 100, 2);
        $options['currency'] = $order->get('currency');

        $idOrRef = $order->get('reference');
        if (empty($idOrRef)) {
            $idOrRef = '#' . $order->get('id');
        }
        $options['description'] = $this->adapter->lexicon('commerce.transaction_description', [
            'order' => $idOrRef,
            'transaction' => $transaction->get('id'),
            'site_name' => $this->commerce->getOption('site_name')
        ]);
        $options['transactionId'] = $transaction->get('id');
        $options['clientIp'] = $_SERVER['REMOTE_ADDR'];
        $options['notifyUrl'] = GatewayHelper::getNotifyURL($transaction);
        $options['testMode'] = $this->commerce->isTestMode();
        return $options;
    }

    /**
     * Generates the OmniPay "CreditCard" object (array), that really just contains the billing details
     * in this case. Theoretically, this object could also include raw credit card details, however that would make
     * PCI DSS compliance a royal pain in the butt, so we actively discourage that and do not provide out of the box
     * support for stuff like that.
     *
     * @param comOrder $order
     * @return CreditCard
     */
    // phpcs:ignore PSR2.Methods.MethodDeclaration.Underscore
    protected function _prepareCard(comOrder $order)
    {
        $card = [];
        $billingAddress = $order->getBillingAddress();
        if ($billingAddress instanceof comOrderAddress) {
            $firstName = $billingAddress->get('firstname');
            $lastName = $billingAddress->get('lastname');
            $fullName = $billingAddress->get('fullname');
            GatewayHelper::normalizeNames($firstName, $lastName, $fullName);
            $card['firstName'] = $card['billingFirstName'] = $firstName;
            $card['lastName'] = $card['billingLastName'] = $lastName;
            $card['name'] = $card['billingName'] = $fullName;
            $card['address1'] = $card['billingAddress1'] = $billingAddress->get('address1');
            $card['address2'] = $card['billingAddress2'] = $billingAddress->get('address2');
            $card['city'] = $card['billingCity'] = $billingAddress->get('city');
            $card['postcode'] = $card['billingPostcode'] = $billingAddress->get('zip');
            $card['state'] = $card['billingState'] = $billingAddress->get('state');
            $card['country'] = $card['billingCountry'] = $billingAddress->get('country');
            $card['phone'] = $card['billingPhone'] = $billingAddress->get('phone');
            $card['company'] = $card['billingCompany'] = $billingAddress->get('company');
            $card['email'] = $billingAddress->get('email');
        }

        $shippingAddress = $order->getShippingAddress();
        if ($shippingAddress && $billingAddress && ($shippingAddress->get('id') !== $billingAddress->get('id'))) {
            $firstName = $shippingAddress->get('firstname');
            $lastName = $shippingAddress->get('lastname');
            $fullName = $shippingAddress->get('fullname');
            GatewayHelper::normalizeNames($firstName, $lastName, $fullName);
            $card['shippingFirstName'] = $firstName;
            $card['shippingLastName'] = $lastName;
            $card['shippingName'] = $fullName;
            $card['shippingAddress1'] = $shippingAddress->get('address1');
            $card['shippingAddress2'] = $shippingAddress->get('address2');
            $card['shippingCity'] = $shippingAddress->get('city');
            $card['shippingPostcode'] = $shippingAddress->get('zip');
            $card['shippingState'] = $shippingAddress->get('state');
            $card['shippingCountry'] = $shippingAddress->get('country');
            $card['shippingPhone'] = $shippingAddress->get('phone');
            $card['shippingCompany'] = $shippingAddress->get('company');
        }

        return new CreditCard($card);
    }


    /**
     * Turns the list of order items into an Omnipay specific format that can be used in certain gateways (for example
     * in PayPal Express) to show a list of the order items that are included.
     *
     * The shipping costs are automatically added as additional item as well to ensure the calculation is correct.
     *
     * @param comOrder $order
     * @return array[]|Item[]
     */
    // phpcs:ignore PSR2.Methods.MethodDeclaration.Underscore
    protected function _prepareItems(comOrder $order)
    {
        $items = [];

        $orderItems = $order->getItems();
        foreach ($orderItems as $item) {
            $items[] = $this->_prepareItem($item);
        }

        $shipments = $order->getShipments();
        foreach ($shipments as $shipment) {
            if ($shipmentItem = $this->_prepareShipmentItem($shipment)) {
                $items[] = $shipmentItem;
            }
        }

        if ($transaction = $this->_prepareTransactionItem($order)) {
            $items[] = $transaction;
        }

        return $items;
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
            'price' => round($item->getTotal() / $item->get('quantity') / 100, 2),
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
                'price' => round($feeInclusive / 100, 2),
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
                'price' => round($transaction / 100, 2),
                'description' => '',
                'quantity' => 1,
            ]);
        }
        return null;
    }


    public static function responseToTransaction(ResponseInterface $response)
    {
        $type = Transaction::class;
        if ($response instanceof RedirectResponseInterface) {
            $type = RedirectTransaction::class;
        }

        return new $type($response);
    }
}
