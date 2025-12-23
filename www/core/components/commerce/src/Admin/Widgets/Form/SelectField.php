<?php

namespace modmore\Commerce\Admin\Widgets\Form;

class SelectField extends TextField
{
    protected $options = [];

    public function __construct(\Commerce $commerce, array $options = [])
    {
        if (array_key_exists('options', $options)) {
            $this->setOptions($options['options']);
        } elseif (array_key_exists('optionsClass', $options)) {
            $c = $commerce->adapter->newQuery($options['optionsClass']);
            if (array_key_exists('optionsCondition', $options) && is_array($options['optionsCondition'])) {
                $c->where($options['optionsCondition']);
            }
            $opts = [];
            if (array_key_exists('emptyOption', $options) && $options['emptyOption']) {
                $opts[] = [
                    'label' => array_key_exists('emptyOptionLabel', $options) ? $options['emptyOptionLabel'] : $commerce->adapter->lexicon('commerce.report.empty_filter'),
                    'value' => array_key_exists('emptyOptionValue', $options) ? $options['emptyOptionValue'] : '',
                ];
            }
            $labelFld = array_key_exists('optionsLabelField', $options) ? $options['optionsLabelField'] : 'name';
            /** @var \comSimpleObject $obj */
            foreach ($commerce->adapter->getIterator($options['optionsClass'], $c) as $obj) {
                $opts[] = [
                    'label' => $obj->get($labelFld),
                    'value' => $obj->getPrimaryKey()
                ];
            }
            $this->setOptions($opts);
        }
        parent::__construct($commerce, $options);
    }

    public function isValidValue($value)
    {
        foreach ($this->getOptions() as $option) {
            if ($option['value'] == $value) {
                return true;
            }
        }
        return false;
    }

    public function setOptions(array $options)
    {
        $this->options = $options;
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
