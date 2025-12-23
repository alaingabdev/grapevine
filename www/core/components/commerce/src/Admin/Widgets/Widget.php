<?php

namespace modmore\Commerce\Admin\Widgets;

abstract class Widget
{
    /** @deprecated Will be removed in 2.0  */
    public const WIDTH_1_COL = 'pure-u-1-4 pure-u-md-1-12';
    /** @deprecated Will be removed in 2.0 */
    public const WIDTH_2_COL = 'pure-u-1-3 pure-u-md-1-6';
    /** @deprecated Will be removed in 2.0 */
    public const WIDTH_3_COL = 'pure-u-1-2 pure-u-md-1-4';
    /** @deprecated Will be removed in 2.0 */
    public const WIDTH_4_COL = 'pure-u-1 pure-u-md-1-3';
    /** @deprecated Will be removed in 2.0 */
    public const WIDTH_5_COL = 'pure-u-1 pure-u-md-5-12';
    /** @deprecated Will be removed in 2.0 */
    public const WIDTH_6_COL = 'pure-u-1 pure-u-md-1-2';
    /** @deprecated Will be removed in 2.0 */
    public const WIDTH_7_COL = 'pure-u-1 pure-u-md-7-12';
    /** @deprecated Will be removed in 2.0 */
    public const WIDTH_8_COL = 'pure-u-1 pure-u-md-2-3';
    /** @deprecated Will be removed in 2.0 */
    public const WIDTH_9_COL = 'pure-u-1 pure-u-md-3-4';
    /** @deprecated Will be removed in 2.0 */
    public const WIDTH_10_COL = 'pure-u-1 pure-u-md-4-5';
    /** @deprecated Will be removed in 2.0 */
    public const WIDTH_11_COL = 'pure-u-1 pure-u-md-11-12';
    /** @deprecated Will be removed in 2.0 */
    public const WIDTH_12_COL = 'pure-u-1 ';

    /** @var \Commerce */
    protected $commerce;
    /** @var \modmore\Commerce\Adapter\AdapterInterface */
    protected $adapter;
    protected $options;
    protected $modxV3;

    public $key = 'my-widget';
    public $title = '';
    public $width = '';

    public function __construct(\Commerce $commerce, array $options = array())
    {
        $this->commerce =& $commerce;
        $this->adapter =& $commerce->adapter;
        $this->options = $options;

        $modxVersion = $this->commerce->modx->getVersionData();
        $this->modxV3 = version_compare($modxVersion['full_version'], '3.0.0-dev', '>=');
    }

    public function setUp()
    {
        return $this;
    }

    public function getMeta()
    {
        return array(
            'type' => 'widget',
            //'priority' => $this->priority,
            'key' => $this->key,
            'title' => $this->getTitle(),
//            'file' => __FILE__,
            'width' => $this->width,
        );
    }

    abstract public function generate(array $options = []);

    public function getOption($key, $default = null)
    {
        if (isset($this->options[$key])) {
            return $this->options[$key];
        }
        return $default;
    }

    /**
     * @return mixed
     */
    public function getOptions()
    {
        return $this->options;
    }

    /**
     * @param mixed $options
     */
    public function setOptions($options)
    {
        $this->options = $options;
    }

    /**
     * Sets the width for the widget (see the Widget::WIDTH_ constants)
     *
     * @param $width
     */
    public function setWidth($width)
    {
        $this->width = $width;
    }

    public function getTitle()
    {
        if ($title = $this->getOption('title')) {
            $this->title = $title;
        }
        return $this->adapter->lexicon($this->title);
    }
}
