<?php

namespace modmore\Commerce\Admin\Widgets\Form;

class HiddenField extends TextField
{
    public function getHTML()
    {
        return $this->commerce->view()->render('admin/widgets/fields/hidden.twig', ['field' => $this]);
    }
}
