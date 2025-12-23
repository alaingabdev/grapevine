<?php

namespace modmore\Commerce\Admin\Widgets\Form;

class TextField extends Field
{
    public function isValidValue($value)
    {
        return is_string($value) || is_numeric($value);
    }

    public function getHTML()
    {
        return $this->commerce->view()->render('admin/widgets/fields/text.twig', ['field' => $this]);
    }
}
