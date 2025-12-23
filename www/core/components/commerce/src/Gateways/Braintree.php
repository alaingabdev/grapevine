<?php

namespace modmore\Commerce\Gateways;

use Braintree\Exception;
use comOrder;
use comOrderItem;
use modmore\Commerce\Admin\Widgets\Form\CheckboxField;
use modmore\Commerce\Admin\Widgets\Form\DescriptionField;
use modmore\Commerce\Admin\Widgets\Form\Field;
use modmore\Commerce\Admin\Widgets\Form\PasswordField;
use modmore\Commerce\Admin\Widgets\Form\TextField;
use modmore\Commerce\Exceptions\ViewException;
use modmore\Commerce\Gateways\Braintree\BraintreeTransaction;
use modmore\Commerce\Gateways\Helpers\GatewayHelper;
use modmore\Commerce\Gateways\Omnipay\OmnipayGateway;
use Omnipay\Common\Item;
use Omnipay\Common\Message\ResponseInterface;

/**
 * @package modmore\Commerce\Gateways
 * @property \Omnipay\Braintree\Gateway $instance
 */
class Braintree extends OmnipayGateway
{
    protected $gatewayName = 'Braintree';

    private const EXTENDED_FIELD = '_commerce_braintree_customer';

    /**
     * Braintree requires some javascript and a publishableKey on the frontend to function properly and PCI DSS compliant.
     *
     * @param \comOrder $order
     * @return string
     */
    public function view(\comOrder $order)
    {
        try {
            $tokenData = [];
            if ($customer = $this->getCustomer($order)) {
                $tokenData['customerId'] = $customer;
            }
            $response = $this->instance->clientToken($tokenData)->send();
            $token = $response->getToken();
        } catch (Exception $e) {
            $this->adapter->log(1, '[Commerce/Gateways/BrainTree] Exception ' . get_class($e) . ' while fetching client token for Braintree javascript integration: ' . $e->getMessage() . ' in ' . $e->getFile() . ' on line ' . $e->getLine() . '. Response: ' . (isset($response) ? print_r($response->getData(), true) : 'not available'));
            return '';
        }

        $total = $order->get('total_due') + $this->method->getPrice($order);

        try {
            $billing = $order->getBillingAddress() ?? $order->getExpectedAddress();
            $firstName = $billing->get('firstname');
            $lastName = $billing->get('lastname');
            $fullName = $billing->get('fullname');
            GatewayHelper::normalizeNames($firstName, $lastName, $fullName);
            $shipping = $order->getShippingAddress() ?? $order->getExpectedAddress();
            $firstNameShipping = $billing->get('firstname');
            $lastNameShipping = $billing->get('lastname');
            $fullNameShipping = $billing->get('fullname');
            GatewayHelper::normalizeNames($firstNameShipping, $lastNameShipping, $fullNameShipping);
            return $this->commerce->view()->render('frontend/gateways/braintree/dropin_v3.twig', [
                'token' => $token,
                'method' => $this->method->get('id'),
                'amount_formatted' => number_format($total / 100, 2, '.', ''),
                'currency_code' => $order->getCurrency()->get('alpha_code'),
                'vault_manager' => $this->method->getProperty('vaultManager', true),
                'paypal' => $this->method->getProperty('paypal', true),
                'three_d_secure' => $this->method->getProperty('threeDSecure', true),
                'three_d_secure_required' => $this->method->getProperty('threeDSecureRequired', false),
                'kount' => $this->method->getProperty('kount', false),
                'billing' => $billing->toArray(),
                'billing_firstname' => $firstName,
                'billing_lastname' => $lastName,
                'shipping' => $shipping->toArray(),
                'shipping_firstname' => $firstNameShipping,
                'shipping_lastname' => $lastNameShipping,
            ]);
        } catch (ViewException $e) {
            $this->adapter->log(1, 'ViewException rendering frontend/gateways/braintree/form.twig: ' . $e->getMessage());
            return 'Sorry, we can\'t show you this payment form right now.';
        }
    }

    /**
     * The Braintree gateway currently accepts these properties:
     * - merchantId
     * - publicKey
     * - privateKey
     *
     * @param \comPaymentMethod $method
     * @return Field[]
     */
    public function getGatewayProperties(\comPaymentMethod $method)
    {
        $fields = [];

        $fields[] = new TextField($this->commerce, [
            'name' => 'properties[publicKey]',
            'label' => $this->adapter->lexicon('commerce.gateway.braintree.publicKey'),
            'description' =>  $this->adapter->lexicon('commerce.gateway.braintree.publicKey.description'),
            'value' => $method->getProperty('publicKey'),
        ]);

        $fields[] = new PasswordField($this->commerce, [
            'name' => 'properties[privateKey]',
            'label' => $this->adapter->lexicon('commerce.gateway.braintree.privateKey'),
            'description' => $this->adapter->lexicon('commerce.gateway.braintree.privateKey.description'),
            'value' => $method->getProperty('privateKey'),
        ]);

        $fields[] = new TextField($this->commerce, [
            'name' => 'properties[merchantId]',
            'label' => $this->adapter->lexicon('commerce.gateway.braintree.merchantId'),
            'description' => $this->adapter->lexicon('commerce.gateway.braintree.merchantId.description'),
            'value' => $method->getProperty('merchantId'),
        ]);

        $fields[] = new CheckboxField($this->commerce, [
            'name' => 'properties[testMode]',
            'label' => $this->adapter->lexicon('commerce.gateway.braintree.testMode'),
            'description' => $this->adapter->lexicon('commerce.gateway.braintree.testMode.description'),
            'value' => $method->getProperty('testMode'),
        ]);

        $fields[] = new CheckboxField($this->commerce, [
            'name' => 'properties[vaultManager]',
            'label' => $this->adapter->lexicon('commerce.gateway.braintree.vaultManager'),
            'description' => $this->adapter->lexicon('commerce.gateway.braintree.vaultManager.description'),
            'value' => $method->getProperty('vaultManager'),
        ]);

        $fields[] = new CheckboxField($this->commerce, [
            'name' => 'properties[paypal]',
            'label' => $this->adapter->lexicon('commerce.gateway.braintree.paypal'),
            'description' => $this->adapter->lexicon('commerce.gateway.braintree.paypal.description'),
            'value' => $method->getProperty('paypal', true),
        ]);

        $fields[] = new CheckboxField($this->commerce, [
            'name' => 'properties[threeDSecure]',
            'label' => $this->adapter->lexicon('commerce.gateway.braintree.threeDSecure'),
            'description' => $this->adapter->lexicon('commerce.gateway.braintree.threeDSecure.description'),
            'value' => $method->getProperty('threeDSecure', true),
        ]);

        $fields[] = new CheckboxField($this->commerce, [
            'name' => 'properties[threeDSecureRequired]',
            'label' => $this->adapter->lexicon('commerce.gateway.braintree.threeDSecureRequired'),
            'description' => $this->adapter->lexicon('commerce.gateway.braintree.threeDSecureRequired.description'),
            'value' => $method->getProperty('threeDSecureRequired', false),
        ]);

        $fields[] = new CheckboxField($this->commerce, [
            'name' => 'properties[kount]',
            'label' => $this->adapter->lexicon('commerce.gateway.braintree.kount'),
            'value' => $method->getProperty('kount', false),
        ]);

        $fields[] = new DescriptionField($this->commerce, [
            'label' => ' ',
            'description' => $this->adapter->lexicon('commerce.gateway.braintree.kount.description'),
            'raw' => true,
        ]);

        return $fields;
    }

    /**
     * Overriding parent method, as Braintree will error out if an item's name or description is too long.
     * https://developer.paypal.com/braintree/docs/reference/response/transaction-line-item
     * @param comOrderItem $item
     * @return Item
     */
    // phpcs:ignore PSR2.Methods.MethodDeclaration.Underscore
    protected function _prepareItem(comOrderItem $item): Item
    {
        $name = $this->shortenItemField($item->get('name'), 35);
        $desc = $this->shortenItemField($item->get('description'), 127);
        return new Item([
            'name' => $name,
            'price' => round($item->getTotal() / $item->get('quantity') / 100, 2),
            'description' => $desc,
            'quantity' => $item->get('quantity')
        ]);
    }

    /**
     * @param string $fieldContent
     * @param int $maxLength
     * @return string
     */
    protected function shortenItemField(string $fieldContent, int $maxLength): string
    {
        // Shorten content adding '...' at the end.
        if (mb_strlen($fieldContent) >= $maxLength) {
            $fieldContent = mb_substr($fieldContent, 0, $maxLength - 3) . '...';
        }

        return $fieldContent;
    }

    /**
     * @param ResponseInterface $response
     * @return mixed|BraintreeTransaction
     */
    public static function responseToTransaction(ResponseInterface $response)
    {
        return new BraintreeTransaction($response);
    }

    /**
     * @param comOrder $order
     * @return string The Customer ID
     */
    private function getCustomer(comOrder $order)
    {
        if ($uid = $order->get('user')) {
            /** @var \modUser|\MODX\Revolution\modUser|null $user */
            $user = $this->adapter->getObject('modUser', ['id' => $uid]);
            /** @var \modUserProfile|\MODX\Revolution\modUserProfile|null $profile */
            $profile = $this->adapter->getObject('modUserProfile', ['internalKey' => $uid]);
            if ($user && $profile) {
                $extended = $profile->get('extended');
                if (!is_array($extended)) {
                    $extended = [];
                }

                if (array_key_exists(self::EXTENDED_FIELD, $extended) && !empty($extended[self::EXTENDED_FIELD])) {
                    try {
                        $existingCustomer = $this->instance->findCustomer($extended[self::EXTENDED_FIELD])->send();
                        if (($customer = $existingCustomer->getData()) && isset($customer->id)) {
                            return $customer->id;
                        }
                    } catch (\Exception $e) {
                        $this->adapter->log(1, 'Customer ' . $extended[self::EXTENDED_FIELD] . ' cant be loaded: ' . $e->getMessage() . ' // ' . $e->getTraceAsString());
                        // silent pass-through to allow creating a new customer
                    }
                }

                $firstName = $lastName = '';
                $fullName = $profile->get('fullname');
                GatewayHelper::normalizeNames($firstName, $lastName, $fullName);
                $data = [
                    'customerData' => [
                        'firstName' => $firstName,
                        'lastName' => $lastName,
                        'email' => $profile->get('email'),
                    ]
                ];


                try {
                    $newCustomer = $this->instance->createCustomer($data)->send();
                } catch (\Exception $e) {
                    $this->adapter->log(1, '[Commerce\Braintree] Could not create new customer record: ' . $e->getMessage() . ' // ' . $e->getTraceAsString());
                    return null;
                }
                if ($customer = $newCustomer->getCustomerData()) {
                    $extended[self::EXTENDED_FIELD] = $customer->id;
                    $profile->set('extended', $extended);
                    $profile->save();
                    return $customer->id;
                }
            }
        }

        return null;
    }
}
