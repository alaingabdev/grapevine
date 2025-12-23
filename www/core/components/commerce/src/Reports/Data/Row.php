<?php

namespace modmore\Commerce\Reports\Data;

class Row
{
    protected $values;

    public function __construct(array $values)
    {
        $this->values = $values;
    }

    public function getValue(Header $header)
    {
        $name = $header->getName();
        if (is_array($name)) {
            $values = [];
            foreach ($name as $key) {
                if (array_key_exists($key, $this->values)) {
                    $values[] = $this->values[$key];
                }
            }
            return implode(' / ', $values);
        } else {
            if (array_key_exists($name, $this->values)) {
                return $this->values[$name];
            }
        }
        return null;
    }

    public function getValues()
    {
        return $this->values;
    }
}
