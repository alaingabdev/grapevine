<?php

namespace modmore\Commerce\Gateways\Interfaces;

use DateTimeImmutable;

interface AuthorizedTransactionInterface extends TransactionInterface
{
    /**
     * Indicates if the transaction is authorized, in the sense of an auth/capture flow
     * where the transaction is, for now, complete *but* the transaction is not yet charged.
     *
     * Only returns true if the transaction was not already completed. So if the authorization has
     * expired, returns false. If the authorization can only be captured once, and it has been
     * captured before, returns false.
     *
     *  In most cases, only a single capture per authorization is allowed.
     *
     * @return bool
     */
    public function isAuthorized(): bool;

    /**
     * Return true if the authorization can be captured (charged). In many cases, but not all,
     * this is likel to follow the same rules as {@see static::isAuthorized()} because only an
     * authorized transaction is capturable.
     *
     * @return bool
     */
    public function isCapturable(): bool;

    /**
     * The amount that the transaction was authorized for. This is typically the original amount
     * of the transaction.
     *
     * @return int
     */
    public function getAmountAuthorized(): int;

    /**
     * The amount that the transaction is still able to charge. This needs to take into account
     * the original authorization amount, as well as the amount already charged, and whatever
     * rules the payment provider has about charging more than the original amount.
     *
     * If the payment provider limits each authorization to a single charge, this should be 0
     * after any charge is made.
     *
     * @return int
     */
    public function getAmountChargeable(): int;

    /**
     * The total amount that was charged to the authorization already.
     *
     * In the case of multiple charges to a single authorization, this would be the combined
     * total of each charge associated with the transaction reference.
     *
     * @return int
     */
    public function getAmountCharged(): int;

    /**
     * Optionally, the final date/time at which an authorization may be captured. Typical
     * payment gateways have a limit of 1-4 week holds on authorizations.
     *
     * @return DateTimeImmutable|null
     */
    public function getAuthorizationExpiration(): ?DateTimeImmutable;
}
