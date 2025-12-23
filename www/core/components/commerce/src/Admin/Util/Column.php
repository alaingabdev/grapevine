<?php

namespace modmore\Commerce\Admin\Util;

final class Column
{
    /**
     * @var string
     */
    private $name;
    /**
     * @var string
     */
    private $title;
    /**
     * @var bool
     */
    private $sortable;
    /**
     * @var bool
     */
    private $raw;

    /**
     * Column constructor.
     * @param string $name
     * @param string $title
     * @param bool $sortable
     * @param bool $raw
     */
    public function __construct($name, $title, $sortable = false, $raw = false)
    {
        $this->name = $name;
        $this->title = $title;
        $this->sortable = $sortable;
        $this->raw = $raw;
    }

    /**
     * @param string $name
     * @return Column
     */
    public function setName($name)
    {
        $this->name = $name;

        return $this;
    }

    /**
     * @param string $title
     * @return Column
     */
    public function setTitle($title)
    {
        $this->title = $title;

        return $this;
    }

    /**
     * @param bool $sortable
     * @return Column
     */
    public function setSortable($sortable)
    {
        $this->sortable = $sortable;

        return $this;
    }

    /**
     * @param bool $raw
     * @return Column
     */
    public function setRaw($raw)
    {
        $this->raw = $raw;

        return $this;
    }

    /**
     * @return string
     */
    public function getName()
    {
        return $this->name;
    }

    /**
     * @return string
     */
    public function getTitle()
    {
        return $this->title;
    }

    /**
     * @return bool
     */
    public function isSortable()
    {
        return $this->sortable;
    }

    /**
     * @return bool
     */
    public function isRaw()
    {
        return $this->raw;
    }
}
