<?php

namespace modmore\Commerce\PDF\Writer;

use modmore\Commerce\PDF\Exception\InvalidOutputException;
use modmore\Commerce\PDF\Exception\MissingSourceException;
use modmore\Commerce\PDF\Exception\RenderException;

interface WriterInterface
{
    /**
     * @param array $options
     * @return string
     * @throws MissingSourceException
     * @throws RenderException
     */
    public function render(array $options = []);

    /**
     * @param string $file
     * @return void
     * @throws InvalidOutputException
     */
    public function setOutputFile($file);
}
