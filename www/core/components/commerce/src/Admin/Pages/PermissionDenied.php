<?php

namespace modmore\Commerce\Admin\Pages;

use modmore\Commerce\Admin\Page;
use modmore\Commerce\Admin\Sections\SimpleSection;
use modmore\Commerce\Admin\Widgets\HtmlWidget;

/**
 * A simple page that shows a text error message when a certain page (action) can not be found.
 *
 * Class NotFound
 * @package modmore\Commerce\Admin\Pages
 */
class PermissionDenied extends Page
{
    public $key = 'permission_denied';
    public $title = 'commerce.permission_denied';

    public function setUp()
    {
        // Create a simple section with the not found title, and a simple text widget with the error message
        $this->title = $this->getOption('title', $this->adapter->lexicon('commerce.permission_denied'));
        $section = new SimpleSection($this->commerce, [
            'title' => $this->title
        ]);
        $html = $this->commerce->view()->render('admin/widgets/messages/permission_denied.twig', [
            'message' => $this->getOption('text', $this->adapter->lexicon('commerce.permission_denied.text', ['request' => $this->getOption('request')])),
            'permissions' => $this->getOption('permissions'),
        ]);
        $section->addWidget(new HtmlWidget($this->commerce, [
            'html' => $html,
        ]));
        $this->addSection($section);
        return $this;
    }
}
