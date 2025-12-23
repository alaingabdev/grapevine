<?php

namespace modmore\Commerce\Order\Field;

class Link extends AbstractField
{
    protected $link;
    protected $title;

    public function __construct(\Commerce $commerce, $name, $value)
    {
        parent::__construct($commerce, $name, $value);

        if (!is_array($value)) {
            $value = json_decode($value, true);
        }

        if (is_array($value)) {
            if (array_key_exists('link', $value)) {
                $this->link = (string)$value['link'];
            }
            if (array_key_exists('title', $value)) {
                $this->title = (string)$value['title'];
            }
        }
    }

    public function setLink($link)
    {
        $this->link = $link;
    }
    public function setTitle($title)
    {
        $this->title = $title;
    }

    public function getStoredValue()
    {
        return json_encode([
            'link' => $this->link,
            'title' => $this->title,
        ]);
    }

    public function renderForAdmin()
    {
        return '<a href="' . htmlentities($this->link) . '">' . htmlentities($this->title) . '</a>';
    }

    public function renderForCustomer()
    {
        return $this->renderForAdmin();
    }
}
