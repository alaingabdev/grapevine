<?php

use modmore\Commerce\Gateways\Exceptions\TransactionException;
use modmore\Commerce\Gateways\Interfaces\AuthorizationGatewayInterface;
use modmore\Commerce\Pricing\Price;

/**
 * Commerce
 *
 * Copyright 2014-2015 by Mark Hamstra <mark@modmore.com>
 *
 * This file is part of Commerce, developed for modmore.
 *
 * It is built to be used with the MODX Revolution CMS.
 *
 * @category commerce
 * @package commerce
 * @author Mark Hamstra <mark@modmore.com>
 * @license See core/components/commerce/docs/license.txt
 * @link https://www.modmore.com/commerce/
 */
class comStatusChangeActionCaptureTransactions extends comStatusChangeAction
{
    /**
     * Look for any authorized transactions that can be captured.
     *
     * @param comOrder $order
     * @param comStatus $oldStatus
     * @param comStatus $newStatus
     * @param comStatusChange $statusChange
     * @return bool
     */
    public function process(comOrder $order, comStatus $oldStatus, comStatus $newStatus, comStatusChange $statusChange): bool
    {
        // Only run for orders that have outstanding payments
        if ($order->get('total_due') <= 0) {
            return false;
        }

        $transactions = $order->getTransactions();

        foreach ($transactions as $transaction) {
            if (!$transaction->isAuthorized()) {
                continue;
            }

            $method = $transaction->getMethod();
            if (!$method) {
                $transaction->log(
                    'Unable to capture transaction: payment method cannot be loaded.',
                    comTransactionLog::SOURCE_INTERNAL
                );
                continue;
            }

            $gateway = $method->getGatewayInstance();
            if (!($gateway instanceof AuthorizationGatewayInterface)) {
                $transaction->log('Unable to capture transaction: gateway ' . get_class($gateway) . ' could not be loaded or it does not support authorize/capture flows', comTransactionLog::SOURCE_INTERNAL);
                continue;
            }

            $transaction->log('Attempting to capture ' . $transaction->getCurrency()->format($order->get('total_due')) . ' from status change...', comTransactionLog::SOURCE_INTERNAL);
            $order->log('Attempting to charge ' . $transaction->getCurrency()->format($order->get('total_due')) . ' to authorized transaction #' . $transaction->get('id'), false);
            try {
                $result = $gateway->captureAuthorization($transaction, new Price($order->getCurrency(), $order->get('total_due')));
            } catch (TransactionException $e) {
                $transaction->log('TransactionException capturing authorization: ' . $e->getMessage(), comTransactionLog::SOURCE_INTERNAL);
                $this->adapter->log(1, 'TransactionException capturing authorization for transaction ' . $transaction->get('id') . ' on order #' . $order->get('id') . ': ' . $e->getMessage() . ' // ' . $e->getTraceAsString());
                continue;
            }


            $expires = $result->getAuthorizationExpiration();
            $transaction->set('amount_authorized_expires', $expires ? $expires->getTimestamp() : 0);
            $transaction->set('amount_chargeable', $result->getAmountChargeable());
            $transaction->set('amount_charged', $result->getAmountCharged());

            $transaction->setProperties($result->getExtraInformation());
            if ($result->getAmountCharged() > 0) {
                $transaction->set('amount', $result->getAmountCharged());
                $transaction->markCompleted();
            } else {
                $transaction->markFailed('Failed to charge authorization, see log for details.');
            }

            $order->calculate();
            $order->save();

            if ($order->get('total_due') <= 0) {
                return true;
            }
        }

        return false;
    }
}
