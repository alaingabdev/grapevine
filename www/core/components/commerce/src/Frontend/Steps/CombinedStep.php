<?php

namespace modmore\Commerce\Frontend\Steps;

use modmore\Commerce\Frontend\Checkout\Process;

class CombinedStep extends Step
{
    /** @var Step[] */
    protected $steps = array();

    public function __construct(Process $process, array $options = array())
    {
        $steps = (array_key_exists('steps', $options) && is_array($options['steps'])) ? (array)$options['steps'] : [];
        foreach ($steps as $key => $step) {
            if ($step instanceof Step) {
                $this->steps[$key] = $step;
            }
        }
        parent::__construct($process, $options);
    }

    protected function loadRequirements()
    {
        $requirements = [];
        foreach ($this->steps as $step) {
            $requirements = array_merge($requirements, $step->loadRequirements());
        }
        return $requirements;
    }

    public function process(array $data = array())
    {
        foreach ($this->steps as $step) {
            $step->process($data);
        }
    }
    public function setOrder(\comOrder $order)
    {
        foreach ($this->steps as $step) {
            $step->setOrder($order);
        }
    }

    public function meetsRequirements(\comOrder $order)
    {
        foreach ($this->steps as $step) {
            if (false === $step->meetsRequirements($order)) {
                return false;
            }
        }
        return true;
    }
}
