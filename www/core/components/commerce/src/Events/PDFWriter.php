<?php

namespace modmore\Commerce\Events;

use modmore\Commerce\PDF\Writer\WriterInterface;
use modmore\Commerce\Dispatcher\Event;

class PDFWriter extends Event
{
    protected $writers = [];

    public function addWriter(WriterInterface $instance)
    {
        $this->writers[] = $instance;
    }

    public function getWriters()
    {
        return $this->writers;
    }
}
