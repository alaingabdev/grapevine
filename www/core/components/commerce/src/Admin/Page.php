<?php

namespace modmore\Commerce\Admin;

use modmore\Commerce\Admin\Sections\SimpleSection;
use modmore\Commerce\Admin\Widgets\HtmlWidget;
use modmore\Commerce\Events\Admin\PageEvent;

abstract class Page
{
    /** @var Section[]  */
    protected $sections = [];

    public static $permissions = [];

    /**
     * The priority indicates the order of the page within the output.
     * @var int
     */
    public $priority = 0;
    /**
     * An internal, unique key to reference the page by.
     * @var string
     */
    public $key = 'my-page';
    /**
     * A title for the page, used in various places.
     * @var string
     */
    public $title = 'page';

    /** @var \Commerce */
    public $commerce;
    /** @var \modmore\Commerce\Adapter\AdapterInterface */
    public $adapter;

    protected $options = [];

    /** @var Generator  */
    protected $generator;

    /**
     * @return $this
     */
    public function setUp()
    {
        return $this;
    }

    public function __construct(\Commerce $commerce, array $options, Generator $generator)
    {
        $this->commerce =& $commerce;
        $this->adapter =& $commerce->adapter;
        $this->options = $options;
        $this->generator = $generator;
    }

    public function addSection(Section $section)
    {
        if ($section->key === '') {
            $section->key = $this->key . '-section' . count($this->sections);
        }
        if ($section->priority === 0) {
            $section->priority = (count($this->sections) + 1) * 5;
        }
        $this->sections[$section->key] = $section;
    }

    public function findSection($key)
    {
        if (array_key_exists($key, $this->sections)) {
            return $this->sections[$key];
        }
        return false;
    }

    public function removeSection($key)
    {
        if (array_key_exists($key, $this->sections)) {
            unset($this->sections[$key]);
            return true;
        }
        return false;
    }

    public function getMeta()
    {
        return array(
            'type' => 'page',
            'priority' => $this->priority,
            'key' => $this->key,
            'title' => $this->getTitle(),
            'section_count' => count($this->sections),
        );
    }

    public function generate(array $options = [])
    {
        $this->commerce->dispatcher->dispatch(\Commerce::EVENT_DASHBOARD_PAGE_BEFORE_GENERATE, new PageEvent($this));
        $pieces = array();

        $sections = $this->sections;
        uasort($sections, function (Section $a, Section $b) {
            return $a->priority > $b->priority;
        });
        foreach ($sections as $key => $section) {
            $item = $section->getMeta();
            $item['generated'] = $section->generate($options);
            $pieces[$key] = $this->commerce->view()->render('admin/section.twig', $item);
        }

        $pieces = implode("\n\n", $pieces);
        return $pieces;
    }

    public function getTitle()
    {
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

    public function getSubmenu(array $menu)
    {
        $submenu = [];
        if (array_key_exists($this->key, $menu) && array_key_exists('submenu', $menu[$this->key])) {
            $submenu = $menu[$this->key]['submenu'];
        } else {
            $parentKey = explode('/', $this->key);
            $parentKey = $parentKey[0];
            if (array_key_exists($parentKey, $menu) && array_key_exists('submenu', $menu[$parentKey])) {
                $submenu = $menu[$parentKey]['submenu'];
            }
        }
        return $submenu;
    }

    public function getTopMenuActiveKey()
    {
        $parentKey = explode('/', $this->key);
        $parentKey = $parentKey[0];
        return $parentKey;
    }

    public function getSubMenuActiveKey()
    {
        return $this->key;
    }

    /**
     * @param $message
     * @return $this
     * @throws \modmore\Commerce\Exceptions\ViewException
     */
    public function returnError($message)
    {
        $section = new SimpleSection($this->commerce, [
            'title' => $this->getTitle()
        ]);
        $html = $this->commerce->view()->render('admin/widgets/messages/failure.twig', [
            'message' => $message
        ]);
        $section->addWidget(new HtmlWidget($this->commerce, [
            'html' => $html,
        ]));
        $this->addSection($section);

        return $this;
    }

    /**
     * @param $message
     * @return $this
     * @throws \modmore\Commerce\Exceptions\ViewException
     */
    public function returnSuccess($message)
    {
        $section = new SimpleSection($this->commerce, [
            'title' => $this->getTitle()
        ]);
        $html = $this->commerce->view()->render('admin/widgets/messages/success.twig', [
            'message' => $message
        ]);
        $section->addWidget(new HtmlWidget($this->commerce, [
            'html' => $html,
        ]));
        $this->addSection($section);

        return $this;
    }
}
