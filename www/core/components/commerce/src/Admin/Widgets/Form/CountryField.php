<?php

namespace modmore\Commerce\Admin\Widgets\Form;

use modmore\Commerce\Services\Countries;

class CountryField extends TextField
{
    protected $options = [];
    protected $parentClass;

    public function __construct(\Commerce $commerce, array $options = [])
    {
        $this->getCountries();
        parent::__construct($commerce, $options);
    }

    public function getCountries()
    {
        $countries = Countries::getList();

        $this->options[] = [
            'value' => '',
            'label' => ''
        ];
        foreach ($countries as $code => $country) {
            $this->options[] = [
                'value' => $code,
                'label' => $country['name'] . ' (' . $code . ')',
            ];
        }
    }

    public function isValidValue($value)
    {
        foreach ($this->options as $option) {
            if ($option['value'] === $value) {
                return true;
            }
        }
        return false;
    }

    public function getOptions()
    {
        return $this->options;
    }

    public function getHTML()
    {
        return $this->commerce->view()->render('admin/widgets/fields/select.twig', ['field' => $this]);
    }
}
