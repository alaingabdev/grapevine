<?php

namespace modmore\Commerce\Events;

use modmore\Commerce\Gateways\BaseGateway;
use Omnipay\Common\Message\ResponseInterface;
use modmore\Commerce\Dispatcher\Event;

/**
 * The Payment event container is used when payments are received.
 *
 * @package modmore\Commerce\Events
 * @deprecated No longer in use as of v1.1; will be removed in v1.3. Modules depending on this event should be refactored.
 */
class Payment extends Event
{
    protected $gateway;
    protected $method;
    protected $transaction;
    protected $order;
    protected $response;

    public function __construct(BaseGateway $gateway, \comPaymentMethod $method, \comTransaction $transaction, \comOrder $order, ResponseInterface $response)
    {
        $this->gateway = $gateway;
        $this->method = $method;
        $this->transaction = $transaction;
        $this->order = $order;
        $this->response = $response;
    }

    /**
     * @return BaseGateway
     */
    public function getGateway()
    {
        return $this->gateway;
    }

    /**
     * @return \comPaymentMethod
     */
    public function getMethod()
    {
        return $this->method;
    }

    /**
     * @return \comTransaction
     */
    public function getTransaction()
    {
        return $this->transaction;
    }

    /**
     * @return \comOrder
     */
    public function getOrder()
    {
        return $this->order;
    }


    /**
     * @return ResponseInterface
     */
    public function getResponse()
    {
        return $this->response;
    }
}
