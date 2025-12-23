<?php

namespace modmore\Commerce\Order\Field;

interface FieldInterface
{
    public function __construct(\Commerce $commerce, $name, $value);
    public function renderForAdmin();
    public function renderForCustomer();
    public function getName();
    public function getStoredValue();
}
