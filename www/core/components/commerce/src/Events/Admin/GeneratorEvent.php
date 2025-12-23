<?php

namespace modmore\Commerce\Events\Admin;

use modmore\Commerce\Dispatcher\Event;

/**
 * The Generator event is fired during rendering of the merchant dashboard.
 *
 * @package modmore\Commerce\Events
 */
class GeneratorEvent extends Event
{
    protected $generator;
    protected $items;

    public function __construct(\modmore\Commerce\Admin\GeneratorInterface $generator)
    {
        $this->generator = $generator;
    }

    public function getGenerator()
    {
        return $this->generator;
    }
}
