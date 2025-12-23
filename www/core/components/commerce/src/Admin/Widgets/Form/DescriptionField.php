<?php

namespace modmore\Commerce\Admin\Widgets\Form;

class DescriptionField extends TextField
{
    private $raw = false;

    public function __construct(\Commerce $commerce, array $options = [])
    {
        parent::__construct($commerce, $options);
        if (array_key_exists('raw', $options) && (bool)$options['raw']) {
            $this->raw = true;
        }
    }

    public function getHTML()
    {
        if ($this->raw) {
            return $this->commerce->view()->render('admin/widgets/fields/description_raw.twig', ['field' => $this]);
        }
        return $this->commerce->view()->render('admin/widgets/fields/description.twig', ['field' => $this]);
    }
}
