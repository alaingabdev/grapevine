<?php

namespace modmore\Commerce\Admin\Widgets\Form;

class CheckboxField extends TextField
{
    public function getHTML()
    {
        return $this->commerce->view()->render('admin/widgets/fields/checkbox.twig', ['field' => $this]);
    }

    public function setValue($value)
    {
        if ($this->isValidValue($value)) {
            $this->value = (bool)$value;
        }
        return $this;
    }

    public function isValidValue($value)
    {
        return is_bool($value) || in_array($value, [1,0,'1','0',''], true);
    }
}
