<?php

namespace modmore\Commerce\Reports\Formatters;

use modmore\Commerce\Reports\Data\Header;
use modmore\Commerce\Reports\Data\Row;

class Csv implements FormatterInterface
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
        $tmpFile = MODX_CORE_PATH . 'export/' . date('Y-m-d-h-i') . '.csv';

        $fh = fopen($tmpFile, 'wb');

        $headRow = [];
        foreach ($this->headers as $header) {
            $headRow[] = $header->getLabel();
        }
        fputcsv($fh, $headRow);

        foreach ($this->rows as $row) {
            $tmpArray = [];
            foreach ($this->headers as $header) {
                $value = $row->getValue($header);
                if (is_array($value)) {
                    $value = json_encode($value);
                }
                $tmpArray[] = $value;
            }
            fputcsv($fh, $tmpArray);
        }

        fclose($fh);

        return file_get_contents($tmpFile);
    }
}
