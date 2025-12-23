<?php

namespace modmore\Commerce\Admin\Widgets\Form;

class SelectMultipleField extends SelectField
{
    public function __construct(\Commerce $commerce, array $options = [])
    {
        parent::__construct($commerce, $options);
    }

    public function isValidValue($value)
    {
        return true;
    }

    public function setValue($value)
    {
        if (!is_array($value)) {
            $value = explode(',', $value);
        }
        // filter out empty-ish values
        $value = array_filter($value);
        if ($this->isValidValue($value)) {
            $this->value = implode(',', $value);
        }
        return $this;
    }

    public function getHTML()
    {
        return $this->commerce->view()->render('admin/widgets/fields/select-multiple.twig', ['field' => $this]);
    }
}
