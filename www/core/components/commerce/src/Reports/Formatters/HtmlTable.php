<?php

namespace modmore\Commerce\Reports\Formatters;

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\IWriter;

class HtmlTable extends Xls
{
    public $phpExcelWriter = 'HTML';
    public $tmpFileExtension = 'html';

    protected function getWriter(Spreadsheet $spreadsheet): IWriter
    {
        return new \PhpOffice\PhpSpreadsheet\Writer\Html($spreadsheet);
    }
}
