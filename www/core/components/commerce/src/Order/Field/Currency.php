<?php

namespace modmore\Commerce\Order\Field;

class Currency extends AbstractField
{
    public function renderForAdmin()
    {
        return $this->commerce->formatValue($this->value, 'financial');
    }

    public function renderForCustomer()
    {
        return $this->renderForAdmin();
    }
}
