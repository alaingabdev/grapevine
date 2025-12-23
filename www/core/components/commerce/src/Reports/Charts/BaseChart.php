<?php

namespace modmore\Commerce\Reports\Charts;

use modmore\Commerce\Reports\Data\Header;
use modmore\Commerce\Reports\Data\Row;

abstract class BaseChart
{
    /** @var \Commerce */
    protected $commerce;
    /** @var string */
    protected $title;
    /** @var Header[] */
    protected $valueHeader;
    /** @var Header */
    protected $labelHeader;
    /** @var array */
    protected $options;

    /** @var Header[] */
    protected $headers;
    /** @var Row[] */
    protected $rows;

    protected $_borderIdx = 0;
    protected $_borderColors = [
        'rgba(255,99,132,1)',
        'rgba(54, 162, 235, 1)',
        'rgba(255, 206, 86, 1)',
        'rgba(75, 192, 192, 1)',
        'rgba(153, 102, 255, 1)',
        'rgba(255, 159, 64, 1)'
    ];

    protected $_backgroundIdx = 0;
    protected $_backgroundColors = [
        'rgba(255, 99, 132, 0.2)',
        'rgba(54, 162, 235, 0.2)',
        'rgba(255, 206, 86, 0.2)',
        'rgba(75, 192, 192, 0.2)',
        'rgba(153, 102, 255, 0.2)',
        'rgba(255, 159, 64, 0.2)'
    ];

    /**
     * BaseChart constructor.
     * @param \Commerce $commerce
     * @param $title
     * @param array $valueHeader
     * @param Header $labelHeader
     * @param array $options
     */
    public function __construct(
        \Commerce $commerce,
        $title,
        array $valueHeader,
        Header $labelHeader,
        array $options = array()
    ) {
        $this->commerce = $commerce;
        $this->title = $title;
        $this->valueHeader = $valueHeader;
        $this->labelHeader = $labelHeader;
        $this->options = $options;
    }

    public function setData(array $headers, array $rows)
    {
        $this->headers = $headers;
        $this->rows = $rows;
    }

    abstract public function getDataSets();
    abstract public function getType();
    abstract public function getTypeOptions();
    abstract public function getIcon();

    public function getTitle()
    {
        return $this->title;
    }

    public function getNextBorderColor()
    {
        $this->_borderIdx++;
        $index = $this->_borderIdx % count($this->_borderColors);
        return $this->_borderColors[$index];
    }

    public function getNextBackgroundColor()
    {
        $this->_backgroundIdx++;
        $index = $this->_backgroundIdx % count($this->_backgroundColors);
        return $this->_backgroundColors[$index];
    }

    public function resetColors()
    {
        $this->_borderIdx = 0;
        $this->_backgroundIdx = 0;
    }
}
