<?php

namespace modmore\Commerce\Reports\Formatters;

use modmore\Commerce\Reports\Data\Header;
use modmore\Commerce\Reports\Data\Row;

interface FormatterInterface
{
    /**
     * Creates a new instance of the formatter, including the data (headers and rows).
     *
     * @param \Commerce $commerce
     * @param Header[] $headers
     * @param Row[] $rows
     */
    public function __construct(\Commerce $commerce, array $headers, array $rows);

    /**
     * Creates the output for the report in this specific format in a way that it can be viewed/downloaded.
     *
     * @return string
     */
    public function output();
}
