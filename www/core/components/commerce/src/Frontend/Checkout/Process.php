<?php

namespace modmore\Commerce\Frontend\Checkout;

use modmore\Commerce\Events\Checkout;
use modmore\Commerce\Exceptions\ViewException;
use modmore\Commerce\Frontend\Response;
use modmore\Commerce\Frontend\Steps\Step;

abstract class Process
{
    public $currentKey;
    /** @var \Commerce  */
    public $commerce;
    /** @var \modmore\Commerce\Adapter\AdapterInterface  */
    public $adapter;
    /** @var Step[] */
    protected $steps;
    /** @var Response  */
    protected $response;
    /** @var \comOrder */
    public $order;

    public function __construct(\Commerce $commerce, \comOrder $order)
    {
        $this->commerce = $commerce;
        $this->adapter = $commerce->adapter;
        $this->order = $order;
        $this->response = new Response($commerce, $order);
        $this->adapter->loadLexicon('commerce:default', 'commerce:frontend', 'commerce:messages', 'commerce:modules');

        $this->steps = $this->defineSteps();
    }

    public function run(array $data = array())
    {
        $requested = array_key_exists('step', $data) ? htmlentities($data['step'], ENT_QUOTES, 'UTF-8') : '';
        if ($step = $this->getCurrentStep($requested)) {
            $this->runStep($step, $data);
        }
        // If we can't find an accepted step to run, nor was a redirect already set, send to the cart
        elseif (!$this->response->getRedirect()) {
            $this->response->setRedirect('cart');
        }
        // Return the response object so it can be returned
        return $this->response;
    }

    /**
     * Runs a step through the process.
     *
     * @param Step $step
     * @param array $data
     */
    public function runStep(Step $step, array $data)
    {
        $step->setOrder($this->order);
        $step->setPlaceholder('current_url', $this->getStepLink($this->currentKey));
        $step->setPlaceholder('tax_exclusive', $this->commerce->isTaxExclusive());
        /**
         * Fire the BEFORE_PROCESS_STEP event
         * @var Checkout $event
         */
        $event = $this->commerce->dispatcher->dispatch(
            \Commerce::EVENT_CHECKOUT_BEFORE_STEP,
            new Checkout($this, $this->response, $this->currentKey, $step, $this->order, $data, $_SERVER['REQUEST_METHOD'])
        );
        $data = $event->getData();
        $step->process($data);
    }

    public function output(Step $step, $template)
    {
        $data = $step->getPlaceholders();
        /** @var Checkout $event */
        $event = $this->commerce->dispatcher->dispatch(
            \Commerce::EVENT_CHECKOUT_AFTER_STEP,
            new Checkout($this, $this->response, $this->currentKey, $step, $this->order, $data, $_SERVER['REQUEST_METHOD'] ?? 'GET')
        );

        $step->setSharedPlaceholders();
        $data = array_merge($step->getPlaceholders(), $event->getData());

        try {
            $output = $this->commerce->view()->render($template, $data);
        } catch (ViewException $e) {
            $this->adapter->log(1, 'ViewException rendering checkout template ' . $template . ': ' . $e->getMessage() . ' - ' . $e->getTraceAsString());
            $output = 'Sorry, we encountered a technical error displaying your order.';
        }
        $this->response->setOutput($output, true);
    }

    /**
     * @param string $requested
     * @return Step|null
     */
    public function getCurrentStep($requested = '')
    {
        $lastAccepted = null;
        foreach ($this->steps as $key => $step) {
            /** @var Step $step */
            if ($step->meetsRequirements($this->order)) {
                $lastAccepted = $key;
                if ($requested === $key) {
                    // If we have the step available that was requested, return it so it can be executed
                    $this->currentKey = $key;
                    return $step;
                }
            }
        }

        // If we don't have the requested step, redirect the user to the latest step in the checkout that is allowed
        // without returning any step, so there's nothing being processed
        if ($lastAccepted !== null && array_key_exists($lastAccepted, $this->steps)) {
            $this->response->setRedirect('checkout', ['step' => $lastAccepted]);
        }
        return null;
    }

    public function getResponse()
    {
        return $this->response;
    }

    /**
     * Define the steps for this checkout process by providing an associative array of `key` => `array of Step objects`
     *
     * The key is used for URLs and the likes.
     *
     * @return array[]
     */
    abstract protected function defineSteps();

    public function getSteps()
    {
        $steps = [];
        foreach ($this->steps as $key => $step) {
            $steps[(string)$key] = [
                'obj' => $step,
                'allowed' => $step->meetsRequirements($this->order),
                'link' => $this->getStepLink($key),
            ];
        }
        return $steps;
    }

    /**
     * Generates a link to a specific step in the checkout.
     *
     * @todo Make it possible to use friendly urls (e.g. checkout/thank-you instead of checkout?step=thank-you)
     *
     * @param string $key
     * @return string
     */
    public function getStepLink($key = '')
    {
        if (empty($key) && $this->adapter->getOption('commerce.checkout_allow_skipping_steps', null, true)) {
            foreach ($this->steps as $stepKey => $step) {
                if ($step->meetsRequirements($this->order)) {
                    $key = (string)$stepKey;
                }
            }
        }
        if (empty($key)) {
            $keys = array_keys($this->steps);
            $idx = array_search($this->currentKey, $keys, true);
            if (isset($keys[$idx + 1])) {
                $key = $keys[$idx + 1];
            }
        }

        $checkoutResource = (int)$this->adapter->getOption('commerce.checkout_resource');
        if ($checkoutResource < 1) {
            $checkoutResource = (int)$this->adapter->getOption('site_start');
        }
        $cartResource = (int)$this->adapter->getOption('commerce.cart_resource');
        if ($cartResource < 1) {
            $cartResource = $checkoutResource;
        }

        $resource = $checkoutResource;
        $arguments = ['step' => $key];

        if ($key === 'cart' && $checkoutResource !== $cartResource) {
            $resource = $cartResource;
            $arguments = [];
        }
        return $this->adapter->makeResourceUrl($resource, '', $arguments);
    }
}
