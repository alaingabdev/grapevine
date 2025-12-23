<?php

namespace modmore\Commerce\Admin\Widgets\Form;

class ClassField extends TextField
{
    protected $options = [];
    protected $parentClass;
    protected $includeParentClass = true;
    protected $_skippedClasses = [];

    public function __construct(\Commerce $commerce, array $options = [])
    {
        parent::__construct($commerce, $options);
        if (array_key_exists('includeParentClass', $options) && !$options['includeParentClass']) {
            $this->includeParentClass = false;
        }
        if (array_key_exists('parentClass', $options)) {
            $this->setParentClass($options['parentClass']);
        }
    }

    public function setParentClass($parentClass)
    {
        $this->parentClass = $parentClass;
        if ($this->includeParentClass) {
            $this->options = [
                [
                    'value' => $this->parentClass,
                    'label' => $this->adapter->lexicon('commerce.' . $parentClass),
                ]
            ];
        }

        $descendants = $this->adapter->getDescendants($parentClass);
        foreach ($descendants as $descClass) {
            if (class_exists($descClass) && property_exists($descClass, 'visibleType') && $descClass::$visibleType) {
                $this->options[] = [
                    'value' => $descClass,
                    'label' => $this->adapter->lexicon('commerce.' . $descClass),
                ];
            } else {
                $this->_skippedClasses[] = $descClass;
            }
        }
    }

    public function isValidValue($value)
    {
        foreach ($this->options as $option) {
            if ($option['value'] == $value) {
                return true;
            }
        }
        if (in_array($value, $this->_skippedClasses, true)) {
            return true;
        }
        return false;
    }

    public function getOptions()
    {
        return $this->options;
    }

    public function getHTML()
    {
        if (count($this->options) === 1 || in_array($this->value, $this->_skippedClasses, true)) {
            return $this->commerce->view()->render('admin/widgets/fields/hidden.twig', ['field' => $this]);
        }
        return $this->commerce->view()->render('admin/widgets/fields/select.twig', ['field' => $this]);
    }
}
