<?php

namespace modmore\Commerce\Events\Admin;

use modmore\Commerce\Admin\Page;
use modmore\Commerce\Dispatcher\Event;

/**
 * The PageEvent is fired when rendering a page in the merchant dashboard.
 *
 * @package modmore\Commerce\Events
 */
class PageEvent extends Event
{
    protected $page;

    public function __construct(Page $page)
    {
        $this->page = $page;
    }

    public function getPage()
    {
        return $this->page;
    }
}
