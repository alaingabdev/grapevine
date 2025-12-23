<?php

namespace modmore\Commerce\Pricing\Renderer;

use modmore\Commerce\Pricing\Interfaces\PriceInterface;

interface RendererInterface
{
    /**
     * Renders a price.
     *
     * @param PriceInterface $price
     * @return string
     */
    public function format(PriceInterface $price);
}
