<?php

namespace modmore\Commerce\Admin\Widgets;

class TextWidget extends Widget
{
    public $key = '';
    public $title = '';

    public function generate(array $options = [])
    {
        return $this->commerce->view()->render('admin/widgets/text.twig', array_merge($this->getOptions(), $options));
    }
}
