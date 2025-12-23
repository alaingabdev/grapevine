<?php

namespace modmore\Commerce\Reports\Formatters;

use modmore\Commerce\Reports\Data\Header;
use modmore\Commerce\Reports\Data\Row;

class Json implements FormatterInterface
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
        $data = [];
        // Get each row of data, and add it to the xml in an <item> element
        foreach ($this->rows as $row) {
            $dataRow = [];
            foreach ($this->headers as $header) {
                $name = $header->getName();
                $value = $row->getValue($header);
                $dataRow[$name] = $value;
            }
            $data[] = $dataRow;
        }
        return json_encode($data);
    }
}
