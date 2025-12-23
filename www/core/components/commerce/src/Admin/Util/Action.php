<?php

namespace modmore\Commerce\Admin\Util;

final class Action
{
    protected $url = '';
    protected $title = '';
    protected $modal = true;
    protected $modalTitle = '';
    protected $newWindow = false;
    protected $callback = false;
    protected $icon = '';
    protected $refreshOnClose = false;

    /**
     * @param string $url
     * @return Action
     */
    public function setUrl($url)
    {
        $this->url = $url;

        return $this;
    }

    /**
     * @return string
     */
    public function getUrl()
    {
        return $this->url;
    }

    /**
     * @param string $title
     * @return Action
     */
    public function setTitle($title)
    {
        $this->title = $title;

        return $this;
    }

    /**
     * @return string
     */
    public function getTitle()
    {
        return $this->title;
    }

    /**
     * @param boolean $modal
     * @return Action
     */
    public function setModal($modal)
    {
        $this->modal = $modal;

        return $this;
    }

    /**
     * @return boolean
     */
    public function isModal()
    {
        return $this->modal;
    }

    /**
     * @param string $modalTitle
     * @return Action
     */
    public function setModalTitle($modalTitle)
    {
        $this->modalTitle = $modalTitle;

        return $this;
    }

    /**
     * @return string
     */
    public function getModalTitle()
    {
        return $this->modalTitle;
    }

    /**
     * @param string $icon
     * @return Action
     */
    public function setIcon($icon)
    {
        $this->icon = $icon;

        return $this;
    }

    /**
     * @return string
     */
    public function getIcon()
    {
        return $this->icon;
    }

    /**
     * @param boolean $newWindow
     * @return Action
     */
    public function setNewWindow($newWindow)
    {
        $this->newWindow = $newWindow;

        return $this;
    }

    /**
     * @return boolean
     */
    public function isNewWindow()
    {
        return $this->newWindow;
    }

    /**
     * @param boolean $callback
     * @return Action
     */
    public function setCallback($callback)
    {
        $this->callback = $callback;

        return $this;
    }

    /**
     * @return boolean
     */
    public function isCallback()
    {
        return $this->callback;
    }

    /**
     * @param bool $refreshOnClose
     * @return Action
     */
    public function setRefreshOnClose(bool $refreshOnClose): Action
    {
        $this->refreshOnClose = $refreshOnClose;
        return $this;
    }

    /**
     * @return bool
     */
    public function isRefreshOnClose(): bool
    {
        return $this->refreshOnClose;
    }
}
