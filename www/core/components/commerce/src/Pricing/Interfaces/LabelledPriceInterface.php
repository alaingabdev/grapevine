<?php

namespace modmore\Commerce\Pricing\Interfaces;

interface LabelledPriceInterface extends PriceInterface
{
    public function setLabel(string $label): void;

    public function getLabel(): string;
}
