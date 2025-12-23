<?php

namespace modmore\Commerce\Admin\Widgets\Form;

class TextareaField extends TextField
{
    public function getHTML()
    {
        return $this->commerce->view()->render('admin/widgets/fields/textarea.twig', ['field' => $this]);
    }
}
