<?php

namespace modmore\Commerce\Gateways\Omnipay;

use modmore\Commerce\Gateways\Interfaces\TransactionInterface;
use Omnipay\Common\Message\AbstractResponse;
use Omnipay\Common\Message\ResponseInterface;

class Transaction implements TransactionInterface
{
    /**
     * @var AbstractResponse
     */
    protected $response;

    public function __construct(ResponseInterface $response)
    {
        $this->response = $response;
    }

    public function isPaid()
    {
        return $this->response->isSuccessful();
    }

    public function isAwaitingConfirmation()
    {
        return $this->response->isPending();
    }

    public function isRedirect()
    {
        return $this->response->isRedirect();
    }

    public function isFailed()
    {
        return !$this->response->isSuccessful()
            && !$this->response->isCancelled()
            && !$this->response->isPending();
    }

    public function isCancelled()
    {
        return $this->response->isCancelled();
    }

    public function getErrorMessage()
    {
        $msg = $this->response->getMessage();
        if ($code = $this->response->getCode()) {
            $msg .= ' [' . $code . ']';
        }
        return $msg;
    }

    public function getPaymentReference()
    {
        return $this->response->getTransactionReference();
    }

    public function getExtraInformation()
    {
        return [];
    }

    public function getData()
    {
        return $this->response->getData();
    }
}
