<?php

namespace modmore\Commerce\Admin\Widgets\Form;

class TaxGroupField extends TextField
{
    protected $options = [];
    protected $parentClass;

    public function __construct(\Commerce $commerce, array $options = [])
    {
        parent::__construct($commerce, $options);
        $this->getDeliveryTypes();
    }

    public function getDeliveryTypes()
    {
        $c = $this->adapter->newQuery('comTaxGroup');
        $c->sortby('name', 'ASC');

        foreach ($this->adapter->getIterator('comTaxGroup', $c) as $taxGroup) {
            $this->options[] = [
                'value' => $taxGroup->get('id'),
                'label' => $taxGroup->get('name')
            ];
        }
    }

    public function isValidValue($value)
    {
        foreach ($this->options as $option) {
            if ($option['value'] == $value) {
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
        if (count($this->options) === 1) {
            $this->setValue($this->options[0]['value']);
            return $this->commerce->view()->render('admin/widgets/fields/hidden.twig', ['field' => $this]);
        }
        return $this->commerce->view()->render('admin/widgets/fields/select.twig', ['field' => $this]);
    }
}
