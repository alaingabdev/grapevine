<?php

namespace modmore\Commerce\Reports\Formatters;

use modmore\Commerce\Reports\Data\Header;
use modmore\Commerce\Reports\Data\Row;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\IWriter;

class Xls implements FormatterInterface
{
    protected $commerce;
    /** @var Header[] */
    protected $headers;
    /** @var Row[] */
    protected $rows;

    public $phpExcelWriter = 'Excel5';
    public $tmpFileExtension = 'xls';

    public function __construct(\Commerce $commerce, array $headers, array $rows)
    {
        $this->commerce = $commerce;
        $this->headers = $headers;
        $this->rows = $rows;
    }

    public function output()
    {
        $spreadsheet = new Spreadsheet();
        $spreadsheet->getProperties()
            ->setCreator('Commerce ' . (string)$this->commerce->version);
        $sheet = $spreadsheet->getActiveSheet();

        $data = [];
        $headers = [];
        foreach ($this->headers as $header) {
            $headers[] = $header->getLabel();
        }
        $data[] = $headers;

        foreach ($this->rows as $row) {
            $tmpArray = [];
            foreach ($this->headers as $header) {
                $value = $row->getValue($header);
                if (is_array($value)) {
                    $value = json_encode($value);
                }
                $tmpArray[] = $value;
            }
            $data[] = $tmpArray;
        }


        $sheet->fromArray($data);

        $tmpFile = MODX_CORE_PATH . 'export/' . date('Y-m-d-h-i') . '.' . $this->tmpFileExtension;
        $writer = $this->getWriter($spreadsheet);
        $writer->save($tmpFile);

        return file_get_contents($tmpFile);
    }

    protected function getWriter(Spreadsheet $spreadsheet): IWriter
    {
        return new \PhpOffice\PhpSpreadsheet\Writer\Xls($spreadsheet);
    }
}
