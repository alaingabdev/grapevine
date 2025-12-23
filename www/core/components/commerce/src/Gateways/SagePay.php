<?php

namespace modmore\Commerce\Gateways;

use modmore\Commerce\Admin\Widgets\Form\DescriptionField;
use modmore\Commerce\Admin\Widgets\Form\TextField;
use modmore\Commerce\Gateways\Exceptions\TransactionException;
use Omnipay\Common\Message\AbstractResponse;
use Omnipay\SagePay\Message\ServerNotifyResponse;
use Omnipay\SagePay\ServerGateway;

/**
 * Primary SagePay gateway
 *
 * SagePay has a number of different implementations, listed here: https://www.sagepay.co.uk/our-payment-solutions/online-payments/flexible-integration-options
 *
 * This gateway implements the "Server" approach. This is a simple submit-to-own-server-and-redirect-to-sagepay integration.
 * The "Server Inframe" integration is similar, and can be enabled by setting "profile" to "low" in the OmniPay driver,
 * however is not as easy to implement into Commerce as it requires transaction info that's not available until the
 * payment method was chosen. It would be nice to find a way to implement that as optional improvement.
 *
 * An alternative implementation is JS-based, like Stripe/Braintree. This can use a drop-in form (http://integrations.sagepay.co.uk/content/getting-started-integrate-using-drop-checkout)
 * or a custom form (http://integrations.sagepay.co.uk/content/getting-started-integrate-using-your-own-form) and
 * submits a `cardIdentifier` to the server that can be used to create a transaction server-side. This would be the
 * ideal implementation of SagePay, but unfortunately there's no support for it yet in OmniPay. The 3DS support also
 * seems to be non-standard, so that's for the long term.
 *
 * @package modmore\Commerce\Gateways
 * @var ServerGateway $instance
 */
class SagePay extends BaseGateway
{
    protected $omnipayGateway = 'SagePay_Server';

    /**
     * @param \comPaymentMethod $method
     * @return array
     */
    public function getGatewayProperties(\comPaymentMethod $method)
    {
        $fields = [];

        $fields[] = new TextField($this->commerce, [
            'name' => 'properties[vendor]',
            'label' => $this->adapter->lexicon('commerce.gateway.sagepay.vendor'),
            'description' => $this->adapter->lexicon('commerce.gateway.sagepay.vendor.description'),
            'value' => $method->getProperty('vendor'),
        ]);

        $fields[] = new DescriptionField($this->commerce, [
            'label' => $this->adapter->lexicon('commerce.gateway.sagepay.auth_note'),
            'description' => $this->adapter->lexicon('commerce.gateway.sagepay.auth_note.description'),
        ]);

        return $fields;
    }

    public function preparePurchaseOptions(array $options = [])
    {
        $options = parent::preparePurchaseOptions($options);
//        $options['referrerId'] = 'Partner that referred the Vendor to Sage Pay.';
        return $options;
    }

    public function purchase(array $options = [])
    {
        if ($this->instance->supportsPurchase()) {
            $options = $this->preparePurchaseOptions($options);
            $response = $this->instance->purchase($options)->send();

            // SagePay requires that we store some information
            $data = $response->getData();
            $vpsTxId = array_key_exists('VPSTxId', $data) ? $data['VPSTxId'] : false;
            $securityKey = array_key_exists('SecurityKey', $data) ? $data['SecurityKey'] : false;
            $vendorTxCode = array_key_exists('VendorTxCode', $data) ? $data['VendorTxCode'] : false;
            $this->transaction->setProperty('VPSTxId', $vpsTxId);
            $this->transaction->setProperty('SecurityKey', $securityKey);
            $this->transaction->setProperty('VendorTxCode', $vendorTxCode);
            $this->transaction->setProperty('returnUrl', $options['returnUrl']);
            $this->transaction->save();

            // Return the response like normal
            return $response;
        }
        return false;
    }

    public function completePurchase(array $options = [])
    {
        if ($this->instance->supportsCompletePurchase()) {
            $options = $this->preparePurchaseOptions($options);
            $options['transactionReference'] = $this->transaction->get('reference');
            $options = array_merge($options, $this->transaction->getProperty('authResponseData'));
            /** @var AbstractResponse $response */
            try {
                return $this->instance->completePurchase($options)->sendData($options);
            } catch (\Exception | \Error $e) {
                throw new TransactionException($e->getMessage(), $e->getCode(), $e);
            }
        }
        return false;
    }

    /**
     * {@inheritdoc}
     *
     * @param array $data
     * @return bool|\Omnipay\Common\Message\AbstractResponse
     */
    public function handleNotification(array $data = array())
    {
        $options = $this->preparePurchaseOptions($data);
        $options['SecurityKey'] = $this->transaction->getProperty('SecurityKey');
        /** @var ServerNotifyResponse $response */
        $response = $this->instance->acceptNotification($options)->send();
        if ($response->isValid()) {
            $data = $response->getData();
            if ($data['Status'] === 'ABORT') {
                $this->markTransactionCancelled($response);
                $response->accept($this->transaction->getProperty('returnUrl'), 'Payment was cancelled');
            } elseif (in_array($data['Status'], ['NOTAUTHED', 'REJECTED', 'ERROR'], true)) {
                $this->markTransactionCancelled($response);
                $this->transaction->set('status', \comTransaction::STATUS_FAILED);
                $this->transaction->setProperty('Status', $data['Status']);
                $this->transaction->setProperty('StatusDetail', $data['StatusDetail']);
                $this->transaction->save();
                $this->order->log('commerce.log.failed_transaction', false, ['method' => $this->method->get('id'), 'method_name' => $this->method->get('name'), 'transaction' => $this->transaction->get('id'), 'message' => $response->getMessage()]);
                $response->reject($this->transaction->getProperty('returnUrl'), 'Payment failed or was rejected');
            } elseif ($data['Status'] === 'OK') {
                $this->transaction->setProperty('authResponseData', $data);
                $this->transaction->save();
                $response->accept($this->transaction->getProperty('returnUrl'), 'Payment received, thank you!');
            } else {
                $this->transaction->setProperty('error', 'Unsupported Status provided: ' . $data['Status']);
                $this->transaction->setProperty('error_data', $response->getData());
                $this->transaction->save();
                $response->reject($this->transaction->getProperty('returnUrl'), 'Unknown status');
            }
        } else {
            $this->transaction->setProperty('error', 'VPSSignature not valid');
            $this->transaction->setProperty('error_data', $response->getData());
            $this->transaction->save();
            $this->adapter->log(1, 'Invalid response from SagePay for transaction ' . $this->transaction->get('id') . ' - ' . print_r($response->getData(), true));
            $response->reject($this->transaction->getProperty('returnUrl'), 'Invalid VPSSignature provided.');
        }
        return $response;
    }
}
