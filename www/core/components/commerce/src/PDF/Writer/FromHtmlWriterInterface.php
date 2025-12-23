<?php

namespace modmore\Commerce\PDF\Writer;

interface FromHtmlWriterInterface extends WriterInterface
{
    /**
     * @param string $html
     * @return void
     */
    public function setSourceHtml($html);
}
