<?php

namespace modmore\Commerce\Admin\Widgets\Form;

class PasswordField extends TextField
{
    public function getHTML()
    {
        return $this->commerce->view()->render('admin/widgets/fields/password.twig', ['field' => $this]);
    }
}
