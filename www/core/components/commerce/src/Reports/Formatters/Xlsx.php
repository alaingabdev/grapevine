<?php

namespace modmore\Commerce\Reports\Formatters;

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\IWriter;

class Xlsx extends Xls
{
    public $phpExcelWriter = 'Excel2007';
    public $tmpFileExtension = 'xlsx';

    protected function getWriter(Spreadsheet $spreadsheet): IWriter
    {
        return new \PhpOffice\PhpSpreadsheet\Writer\Xlsx($spreadsheet);
    }
}
