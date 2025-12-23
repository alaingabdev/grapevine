<?php

namespace modmore\Commerce\Taxes;

use modmore\Commerce\Services\Countries;

class Condition
{
    protected $field = '';
    protected $condition = 'equals';
    protected $value;
    protected $combinator = 'and';

    /** @var \Commerce  */
    protected $commerce;
    /** @var \modmore\Commerce\Adapter\AdapterInterface|\modmore\Commerce\Adapter\Revolution  */
    protected $adapter;

    public function __construct(\Commerce $commerce, array $dsl)
    {
        $this->commerce = $commerce;
        $this->adapter = $commerce->adapter;
        if (array_key_exists('field', $dsl)) {
            $this->field = trim($dsl['field']);
        }
        if (array_key_exists('condition', $dsl)) {
            $this->condition = trim($dsl['condition']);
        }
        if (array_key_exists('value', $dsl)) {
            $v = $dsl['value'];
            if (!is_numeric($v) && !is_array($v)) {
                $v = trim(strtoupper($v));
            }
            $this->value = $v;

            // Set the value to an array for `in` and `not in` conditions
            if (in_array($this->condition, ['in', 'not in'], true)) {
                $this->value = array_map('trim', explode(',', $this->value));
            }
        }
        if (array_key_exists('combinator', $dsl)) {
            $this->combinator = $dsl['combinator'];
        }
    }

    public function check(\comOrder $order)
    {
        $target = null;
        if (strpos($this->field, 'shipping_address.') === 0) {
            $target = $order->getShippingAddress();
            $this->field = substr($this->field, strlen('shipping_address.'));
        } elseif (strpos($this->field, 'billing_address.') === 0) {
            $target = $order->getBillingAddress();
            $this->field = substr($this->field, strlen('billing_address.'));
        } elseif (strpos($this->field, 'order.') === 0) {
            $target = $order;
            $this->field = substr($this->field, strlen('order.'));
        } elseif (strpos($this->field, 'order_field.') === 0) {
            $orderFieldName = substr($this->field, strlen('order_field.'));
            $orderField = $order->getOrderField($orderFieldName);
            if ($orderField) {
                $value = $orderField->getStoredValue();
                return $this->checkValue($value);
            }
        }

        if ($target instanceof \comSimpleObject) {
            if (strpos($this->field, 'properties.') === 0) {
                $this->field = substr($this->field, strlen('properties.'));
                $value = $target->getProperty($this->field);
            } else {
                $value = $target->get($this->field);
            }
            return $this->checkValue($value);
        }


        // Pre-1.2 logic without any dotted prefixes goes into order > billing > expected based on matching field names, no props
        if (array_key_exists($this->field, $order->_fieldMeta)) {
            $value = $order->get($this->field);
            return $this->checkValue($value);
        }

        $address = $order->getBillingAddress();
        if ($address && array_key_exists($this->field, $address->_fieldMeta)) {
            $value = $address->get($this->field);
            return $this->checkValue($value);
        }

        $expected = $order->getExpectedAddress();
        if ($expected && array_key_exists($this->field, $expected->_fieldMeta)) {
            $value = $expected->get($this->field);
            return $this->checkValue($value);
        }
        return $this->checkValue('');
    }

    public function checkValue($actualValue)
    {
        if (!is_numeric($actualValue) && !is_array($actualValue)) {
            $actualValue = trim(strtoupper($actualValue));
        }
        $method = 'check' . implode('', array_map('ucfirst', explode(' ', $this->condition)));
        if (method_exists($this, $method)) {
            return $this->$method($actualValue);
        }
        return null;
    }

    public function checkAlways($value)
    {
        return true;
    }

    public function checkNever($value)
    {
        return false;
    }

    public function checkEquals($value)
    {
        return $this->value === $value;
    }

    public function checkNotEquals($value)
    {
        return !$this->checkEquals($value);
    }

    public function checkIn($value)
    {
        return in_array(strtoupper($value), $this->value, true);
    }

    public function checkNotIn($value)
    {
        return !$this->checkIn($value);
    }

    public function checkEmpty($value)
    {
        if (is_array($value)) {
            return count($value) === 0;
        }
        return $value === '';
    }

    public function checkNotEmpty($value)
    {

        return !$this->checkEmpty($value);
    }

    public function checkGreaterThan($value)
    {
        $value1 = round((float)$value, 5);
        $value2 = round((float)$this->value, 5);
        return $value1 > $value2;
    }

    public function checkLessThan($value)
    {
        $value1 = round((float)$value, 5);
        $value2 = round((float)$this->value, 5);
        return $value1 < $value2;
    }

    public function checkInEuropeanUnion($value)
    {
        return Countries::isInEuropeanUnion($value);
    }

    public function checkNotInEuropeanUnion($value)
    {
        return !$this->checkInEuropeanUnion($value);
    }

    public function getTextSummary()
    {
        $condition = str_replace(' ', '_', $this->condition);
        switch ($this->condition) {
            case 'always':
            case 'never':
                return $this->adapter->lexicon('commerce.condition.' . $condition);

            case 'empty':
            case 'not empty':
            case 'in european union':
            case 'not in european union':
                return '<code>' . $this->encode($this->field) . '</code> ' . $this->adapter->lexicon('commerce.condition.' . $condition);

            default:
                $value = is_array($this->value) ? '[' . implode(', ', $this->value) . ']' : $this->value;
                return '<code>' . $this->encode($this->field) . '</code> ' .
                    $this->adapter->lexicon('commerce.condition.' . $condition) .
                    ' <code>' . $this->encode($value) . '</code>';
        }
    }

    protected function encode($value)
    {
        return htmlentities($value, ENT_QUOTES, 'UTF-8');
    }
}
