<?php

namespace modmore\Commerce\Events;

use modmore\Commerce\Dispatcher\Event;

/**
 * Class Product
 *
 * The Product event container is for events that are directly related to a product, and it has a reference to the
 * comProduct object that was affected.
 *
 * @package modmore\Commerce\Events
 */
class Product extends Event
{
    protected $product;

    public function __construct(\comProduct $product)
    {
        $this->product = $product;
    }

    public function getProduct(): \comProduct
    {
        return $this->product;
    }
}
