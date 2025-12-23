<?php

namespace modmore\Commerce\Gateways\Omnipay;

use modmore\Commerce\Gateways\Interfaces\RedirectTransactionInterface;
use Omnipay\Common\Message\RedirectResponseInterface;

/**
 * @property RedirectResponseInterface $response
 */
class RedirectTransaction extends Transaction implements RedirectTransactionInterface
{
    public function getRedirectMethod()
    {
        return $this->response->getRedirectMethod();
    }

    public function getRedirectUrl()
    {
        return $this->response->getRedirectUrl();
    }

    public function getRedirectData()
    {
        return $this->response->getRedirectData();
    }
}
