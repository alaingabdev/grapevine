<?php

namespace modmore\Commerce\Reports\Data;

class Header
{
    protected $name;
    protected $label;
    protected $sortable;

    public function __construct($name, $label, $sortable = true)
    {
        $this->name = $name;
        $this->label = $label;
        $this->sortable = $sortable;
    }

    public function getName()
    {
        return $this->name;
    }

    public function getLabel()
    {
        return $this->label;
    }

    public function isSortable()
    {
        return (bool)$this->sortable;
    }
}
