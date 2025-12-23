<?php

namespace modmore\Commerce\Admin;

use modmore\Commerce\Admin\Widgets\Widget;

abstract class Section
{
    public $priority = 0;
    public $key = '';
    public $title = 'Section Title';

    /** @var Widget[]  */
    public $widgets = [];

    /** @var \Commerce */
    public $commerce;
    /** @var \modmore\Commerce\Adapter\AdapterInterface */
    public $adapter;
    protected $options;

    final public function __construct(\Commerce $commerce, array $options = array())
    {
        $this->commerce =& $commerce;
        $this->adapter =& $commerce->adapter;
        $this->options = $options;
    }

    public function setUp()
    {
        return $this;
    }

    public function addWidget(Widget $widget, $width = Widget::WIDTH_12_COL)
    {
        $widget->setWidth($width);
        $this->widgets[] = $widget;
    }

    public function findWidget($key)
    {
        foreach ($this->widgets as $widget) {
            if ($widget->key == $key) {
                return $widget;
            }
        }
        return false;
    }

    public function generate(array $options = [])
    {
        $pieces = array();
        foreach ($this->widgets as $widget) {
            $item = $widget->getMeta();
            $item['generated'] = $widget->generate($options);
            $pieces[] = $this->commerce->view()->render('admin/widget.twig', $item);
        }

        $pieces = implode("\n\n", $pieces);
        return $pieces;
    }

    public function getMeta()
    {
        return array(
            'type' => 'section',
            'priority' => $this->priority,
            'key' => $this->key,
            'title' => $this->getTitle(),
            'widget_count' => count($this->widgets),
        );
    }

    public function getTitle()
    {
        if ($title = $this->getOption('title')) {
            $this->title = $title;
        }
        return $this->adapter->lexicon($this->title);
    }

    /**
     * @param string $key
     * @param null $default
     * @return null
     */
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
}
