<?php

namespace modmore\Commerce\Events;

use modmore\Commerce\Frontend\Checkout\Process;
use modmore\Commerce\Frontend\Response;
use modmore\Commerce\Frontend\Steps\Step;
use modmore\Commerce\Dispatcher\Event;

/**
 * The Checkout event is fired during the front-end customer checkout and can be used to show messages
 * or interact with the order before it is placed.
 *
 * If an event is related to a specific item in the order, see modmore\Commerce\Events\OrderItem.
 *
 * @package modmore\Commerce\Events
 */
class Checkout extends Event
{
    protected $process;
    protected $stepKey;
    protected $step;
    protected $data;
    protected $order;
    protected $response;
    protected $requestMethod;

    public function __construct(Process $process, Response $response, $currentKey, Step $step, \comOrder $order, array $data = array(), $requestMethod = 'GET')
    {
        $this->process = $process;
        $this->response = $response;
        $this->stepKey = $currentKey;
        $this->step = $step;
        $this->order = $order;
        $this->data = $data;
        $this->requestMethod = in_array($requestMethod, ['GET', 'POST'], true) ? $requestMethod : 'GET';
    }

    /**
     * @return Process
     */
    public function getProcess()
    {
        return $this->process;
    }

    /**
     * @return mixed
     */
    public function getStepKey()
    {
        return $this->stepKey;
    }

    /**
     * @return Step
     */
    public function getStep()
    {
        return $this->step;
    }

    /**
     * @return array
     */
    public function getData()
    {
        return $this->data;
    }

    /**
     * @param string $key
     * @param mixed $default
     * @return mixed|null
     */
    public function getDataKey($key, $default = null)
    {
        if (array_key_exists($key, $this->data)) {
            return $this->data[$key];
        }
        return $default;
    }

    /**
     * @param array $data
     */
    public function setData($data)
    {
        $this->data = $data;
    }

    /**
     * @return \comOrder
     */
    public function getOrder()
    {
        return $this->order;
    }

    /**
     * @return Response
     */
    public function getResponse()
    {
        return $this->response;
    }

    /**
     * Either GET or POST
     *
     * @return string
     */
    public function getRequestMethod(): string
    {
        return $this->requestMethod;
    }
}
