<?php

namespace modmore\Commerce\Admin\Widgets\Form;

class ImageField extends TextField
{
    public function getHTML()
    {
        $thumb = '';
        $value = $this->getValue();
        if (!empty($value)) {
            $thumb = $this->commerce->getOption('connectors_url');
            $thumb .= 'system/phpthumb.php';
            $thumb .= '?src=' . $value;
            $thumb .= '&h=200'; // @todo make configurable
        }
        return $this->commerce->view()->render('admin/widgets/fields/image.twig', ['field' => $this, 'thumb' => $thumb]);
    }
}
