<?php

namespace modmore\Commerce\Admin\Widgets\Form;

class SectionField extends TextField
{
    public function getHTML()
    {
        return $this->commerce->view()->render('admin/widgets/fields/section.twig', ['field' => $this]);
    }
}
