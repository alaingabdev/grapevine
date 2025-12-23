<?php

namespace modmore\Commerce\Gateways\AuthorizeNet;

use comTransaction;
use DateTimeImmutable;
use modmore\Commerce\Gateways\Interfaces\AuthorizedTransactionInterface;
use modmore\Commerce\Gateways\Interfaces\TransactionInterface;

class Transaction implements TransactionInterface, AuthorizedTransactionInterface
{
    private const RESPONSE_APPROVED = 1;
    private const RESPONSE_DECLINED = 2;
    private const RESPONSE_ERROR = 3;
    private const RESPONSE_HELD_FOR_REVIEW = 4;

    public const REQUEST_PAYMENT = 'request_payment';
    public const REQUEST_AUTH = 'request_auth';
    public const REQUEST_CAPTURE = 'request_capture';

    private array $response;
    private array $transactionResponse = [];
    private comTransaction $record;
    private string $requestType;

    public function __construct(array $transactionResponse, comTransaction $record, string $requestType = self::REQUEST_PAYMENT)
    {
        $this->response = $transactionResponse;
        if (isset($transactionResponse['transactionResponse'])) {
            $this->transactionResponse = (array)$transactionResponse['transactionResponse'];
        }
        $this->record = $record;
        $this->requestType = $requestType;
    }

    public function isPaid(): bool
    {
        if ($this->requestType === self::REQUEST_PAYMENT || $this->requestType === self::REQUEST_CAPTURE) {
            return isset($this->transactionResponse['responseCode'])
                && (int)$this->transactionResponse['responseCode'] === self::RESPONSE_APPROVED;
        }
        return false;
    }

    public function isAuthorized(): bool
    {
        if ($this->requestType === self::REQUEST_AUTH) {
            return isset($this->transactionResponse['responseCode'])
                && (int)$this->transactionResponse['responseCode'] === self::RESPONSE_APPROVED;
        }

        return false;
    }

    public function isCapturable(): bool
    {
        return $this->isAuthorized();
    }

    public function isAwaitingConfirmation(): bool
    {
        return isset($this->transactionResponse['responseCode']) && (int)$this->transactionResponse['responseCode'] === self::RESPONSE_HELD_FOR_REVIEW;
    }

    public function isFailed(): bool
    {
        if (isset($this->transactionResponse['responseCode'])) {
            return in_array((int)$this->transactionResponse['responseCode'], [
                self::RESPONSE_ERROR,
                self::RESPONSE_DECLINED,
            ], true);
        }
        return true;
    }

    public function isCancelled(): bool
    {
        // There's no separate cancelled state in the api
        return false;
    }

    public function getErrorMessage(): string
    {
        if (!$this->isFailed()) {
            return '';
        }

        return $this->response['messages']['message'][0]['text'] . ' (' . $this->response['messages']['message'][0]['code'] . ')';
    }

    public function getPaymentReference(): string
    {
        return (string)($this->transactionResponse['transId'] ?? '');
    }

    public function getExtraInformation(): array
    {
        $messages = [];

        foreach ($this->response['messages']['message'] as $msg) {
            $messages[] = "[{$msg['code']}] {$msg['text']}";
        }
        if (isset($this->transactionResponse['messages'])) {
            foreach ($this->transactionResponse['messages'] as $msg) {
                $messages[] = "[{$msg['code']}] {$msg['description']}";
            }
        }
        if (isset($this->transactionResponse['errors'])) {
            foreach ($this->transactionResponse['errors'] as $msg) {
                $messages[] = "[{$msg['errorCode']}] {$msg['errorText']}";
            }
        }
        return array_filter([
            'authnet_messages' => implode("\n", $messages),
            'reference' => $this->transactionResponse['refTransId'] ?? '',
            'creditcard_brand' => $this->transactionResponse['accountType'] ?? '',
            'creditcard' => $this->transactionResponse['accountNumber'] ?? '',
            'authnet_networkTransId' => $this->transactionResponse['networkTransId'] ?? '',
            'authnet_authCode' => $this->transactionResponse['authCode'] ?? '',
            'authnet_avsResultCode' => $this->transactionResponse['avsResultCode'] ?? '',
            'authnet_cvvResultCode' => $this->transactionResponse['cvvResultCode'] ?? '',
            'authnet_cavvResultCode' => $this->transactionResponse['cavvResultCode'] ?? '',
        ]);
    }

    public function getData(): array
    {
        return $this->response;
    }

    public function getAmountAuthorized(): int
    {
        return $this->isAuthorized() ? $this->record->get('amount') : 0;
    }

    public function getAmountChargeable(): int
    {
        return $this->getAmountAuthorized();
    }

    public function getAmountCharged(): int
    {
        return $this->requestType === self::REQUEST_CAPTURE && $this->isPaid() ? $this->record->get('amount') : 0;
    }

    public function getAuthorizationExpiration(): ?DateTimeImmutable
    {
        if ($this->isAuthorized()) {
            $u = $this->record->get('created_on');
            $u += (30 * 24 * 60 * 60);
            return new DateTimeImmutable('@' . $u);
        }
        return null;
    }
}
