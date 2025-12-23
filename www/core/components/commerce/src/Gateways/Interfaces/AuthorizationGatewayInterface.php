<?php

namespace modmore\Commerce\Gateways\Interfaces;

use comTransaction;
use modmore\Commerce\Gateways\Exceptions\TransactionException;
use modmore\Commerce\Pricing\Price;

/**
 * A gateway type that supports auth/capture flows.
 *
 * Typically, offer the merchant configuration to determine if immediate charges or the auth/capture
 * flow should be used for gateways implementing this interface.
 *
 * If enabled, create an authorization instead of an immediate payment in the
 * {@see GatewayInterface::submit()} method, and return the appropriate {@see AuthorizedTransactionInterface}
 * instance that properly returns `paid = false` and `authorized = true`.
 *
 * Whenever initiated by the merchant (or automation), the {@see static::captureAuthorization()} method
 * will be called to make a "capture", or a charge. These charges **update the Commerce transaction**
 * and do not create new transactions for each charge.
 *
 * Each time the {@see AuthorizedTransactionInterface} is requested or updated via a webhook, be sure
 * to return the right amounts that are available to be charged. Each amount will be visible in the
 * order view to help the merchant understand what has, or has not, been captured.
 */
interface AuthorizationGatewayInterface extends GatewayInterface
{
    /**
     * Provided a comTransaction that was previously authorized, attempt to capture the authorization
     * for the provided amount.
     *
     * If the transaction was captured before, the provided $amount is the amount that needs to be
     * captured at this point in time - NOT the cumulative total already charged.
     *
     * The returned transaction SHOULD return the CUMULATIVE total charged to this transaction
     * in its {@see AuthorizedTransactionInterface::getAmountCharged()} method.
     *
     * @param comTransaction $transaction The transaction record.
     * @param Price $amount Amount to capture, which may be different from the authorized amount.
     * @param array $data
     * @return AuthorizedTransactionInterface
     * @throws TransactionException
     */
    public function captureAuthorization(comTransaction $transaction, Price $amount, array $data = []): AuthorizedTransactionInterface;
}
