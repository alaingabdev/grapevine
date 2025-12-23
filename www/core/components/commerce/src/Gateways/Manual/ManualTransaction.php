<?php

namespace modmore\Commerce\Gateways\Manual;

use comTransaction;
use modmore\Commerce\Gateways\Interfaces\AuthorizedTransactionInterface;
use modmore\Commerce\Gateways\Interfaces\TransactionInterface;

class ManualTransaction implements TransactionInterface, AuthorizedTransactionInterface
{
    private string $reference;
    private bool $authorized;
    private bool $captured;
    private int $amount;

    public function __construct(comTransaction $transaction, bool $authorized = false, bool $captured = false)
    {
        $this->reference = $transaction->get('reference') ?: $transaction->get('id');
        $this->authorized = $authorized;
        $this->captured = $captured;
        $this->amount = $transaction->get('amount');
    }

    public function isPaid(): bool
    {
        return !$this->authorized;
    }

    public function isAwaitingConfirmation(): bool
    {
        return false;
    }

    public function isRedirect(): bool
    {
        return false;
    }

    public function isFailed(): bool
    {
        return false;
    }

    public function isCancelled(): bool
    {
        return false;
    }

    public function getErrorMessage(): string
    {
        return '';
    }

    public function getPaymentReference(): string
    {
        return $this->reference;
    }

    public function getExtraInformation(): array
    {
        return [];
    }

    public function getData(): array
    {
        return [];
    }

    public function isAuthorized(): bool
    {
        return $this->authorized;
    }

    public function isCapturable(): bool
    {
        return $this->authorized && !$this->captured;
    }

    public function getAmountAuthorized(): int
    {
        return $this->amount;
    }

    public function getAmountChargeable(): int
    {
        // If not an auth/capture flow, chargeable is always 0.
        if (!$this->authorized) {
            return 0;
        }
        // Simulate only being able to capture once
        if ($this->captured) {
            return 0;
        }
        // Add a static €25 to capture amount
        // @todo make configurable for non-testing use cases where this does matter?
        return $this->amount + 2500;
    }

    public function getAmountCharged(): int
    {
        return ($this->authorized && $this->captured) ? $this->amount : 0;
    }

    public function getAuthorizationExpiration(): ?\DateTimeImmutable
    {
        return null;
    }
}
