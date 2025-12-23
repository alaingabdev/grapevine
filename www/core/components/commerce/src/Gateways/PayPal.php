<?php

namespace modmore\Commerce\Gateways;

use modmore\Commerce\Admin\Widgets\Form\CheckboxField;
use modmore\Commerce\Admin\Widgets\Form\PasswordField;
use modmore\Commerce\Admin\Widgets\Form\TextField;
use Omnipay\Common\Item;

/**
 * @package modmore\Commerce\Gateways
 */
class PayPal extends BaseGateway
{
    protected $omnipayGateway = 'PayPal_ExpressInContext';

    public function getGatewayProperties(\comPaymentMethod $method)
    {
        $fields = [];

        $fields[] = new TextField($this->commerce, [
            'name' => 'properties[username]',
            'label' => 'Username',
            'description' => 'The API Key username for a PayPal or PayPal developer account.',
            'value' => $method->getProperty('username'),
        ]);

        $fields[] = new PasswordField($this->commerce, [
            'name' => 'properties[password]',
            'label' => 'Password',
            'description' => 'The API Key password for a PayPal or PayPal developer account.',
            'value' => $method->getProperty('password'),
        ]);

        $fields[] = new PasswordField($this->commerce, [
            'name' => 'properties[signature]',
            'label' => 'Signature',
            'description' => 'The API Key signature for a PayPal or PayPal developer account.',
            'value' => $method->getProperty('signature'),
        ]);

        $fields[] = new CheckboxField($this->commerce, [
            'name' => 'properties[testMode]',
            'label' => 'Test Mode',
            'description' => 'Check to use the PayPal developer mode, leave unchecked to use the live PayPal service.',
            'value' => $method->getProperty('testMode'),
        ]);
        return $fields;
    }

    protected function getItemItem(\comOrderItem $item, array $options = [])
    {
        return new Item([
            'name' => $item->get('quantity') . 'x ' . $item->get('name'),
            'price' => round($item->getTotal() / 100, 2),
            'description' => $item->get('description'),
            'quantity' => 1
        ]);
    }

    public function preparePurchaseOptions(array $options = [])
    {
        $options = parent::preparePurchaseOptions($options);
        // The gateway does not currently support IPN, so don't provide any.
        unset($options['notifyUrl']);
        return $options;
    }
}
