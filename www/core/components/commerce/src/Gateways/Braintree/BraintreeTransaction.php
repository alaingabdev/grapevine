<?php

namespace modmore\Commerce\Gateways\Braintree;

use modmore\Commerce\Gateways\Omnipay\Transaction;

class BraintreeTransaction extends Transaction
{
    /**
     * Grab the credit card and brand from the response
     *
     * @return array
     */
    public function getExtraInformation()
    {
        $data = $this->response->getData();

        /** @var \Braintree\Transaction $transaction */
        $transaction = $data->transaction;

        $type = $transaction->paymentInstrumentType;
        $return = [
            'payment_type' => $type,
        ];

        if ($type === 'credit_card') {
            $return['creditcard'] = $transaction->creditCardDetails->last4;
            $return['creditcard_brand'] = $transaction->creditCardDetails->cardType;
            $return['country'] = $transaction->creditCardDetails->countryOfIssuance;
        } elseif ($type === 'paypal_account') {
            $return['paypal_account'] = $transaction->paypalDetails->payerEmail;
            $return['paypal_account_status'] = $transaction->paypalDetails->payerStatus;
            $return['paypal_seller_protection'] = $transaction->paypalDetails->sellerProtectionStatus;
        }

        return $return;
    }
}
