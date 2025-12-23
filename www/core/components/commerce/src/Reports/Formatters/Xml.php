<?php

namespace modmore\Commerce\Reports\Formatters;

use modmore\Commerce\Reports\Data\Header;
use modmore\Commerce\Reports\Data\Row;

class Xml implements FormatterInterface
{
    protected $commerce;
    /** @var Header[] */
    protected $headers;
    /** @var Row[] */
    protected $rows;

    public function __construct(\Commerce $commerce, array $headers, array $rows)
    {
        $this->commerce = $commerce;
        $this->headers = $headers;
        $this->rows = $rows;
    }

    public function output()
    {
        $xml = new \SimpleXMLElement('<data />');

        // Get each row of data, and add it to the xml in an <item> element
        foreach ($this->rows as $row) {
            $dataRow = [];
            foreach ($this->headers as $header) {
                $value = $row->getValue($header);
                $name = $header->getName();
                if (is_array($name)) {
                    $name = reset($name);
                }
                $dataRow[$name] = $value;
            }
            $this->toXml($xml, ['item' => $dataRow]);
        }

        // Format the XML nicely
        $dom = new \DOMDocument('1.0');
        $dom->preserveWhiteSpace = false;
        $dom->formatOutput = true;
        $dom->loadXML($xml->asXML());
        return $dom->saveXML();
    }

    protected function toXml(\SimpleXMLElement $element, array $data)
    {
        foreach ($data as $key => $value) {
            if (is_array($value)) {
                $new_object = $element->addChild($key);
                $this->toXml($new_object, $value);
            } else {
                $element->addChild($key, $value);
            }
        }
    }
}
