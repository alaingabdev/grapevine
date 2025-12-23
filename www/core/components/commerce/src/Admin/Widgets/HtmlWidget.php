<?php

namespace modmore\Commerce\Admin\Widgets;

class HtmlWidget extends Widget
{
    public $key = '';
    public $title = '';

    public function getHtml(array $options = [])
    {
        return $this->commerce->view()->render('admin/widgets/html.twig', array_merge($this->getOptions(), $options));
    }

    public function generate(array $options = [])
    {
        return $this->getHtml($options);
    }
}
