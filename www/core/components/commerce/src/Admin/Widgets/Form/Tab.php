<?php

namespace modmore\Commerce\Admin\Widgets\Form;

class Tab extends TextField
{
    public function getHTML()
    {
        return $this->commerce->view()->render('admin/widgets/fields/tab.twig', ['field' => $this]);
    }

    public function getTabKey()
    {
        return str_replace(['-', '_', ' ', '.'], '-', strtolower($this->getLabel()));
    }
}
