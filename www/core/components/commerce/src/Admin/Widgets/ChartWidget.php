<?php

namespace modmore\Commerce\Admin\Widgets;

class ChartWidget extends Widget
{
    public $key = '';
    public $title = '';

    public function getHtml(array $options = [])
    {
        $options = array_merge($this->getMeta(), $this->getOptions(), $options);
//        if (!array_key_exists('width', $options)) { $options['width'] = 600; }
//        if (!array_key_exists('height', $options)) { $options['height'] = 300; }
        $options['type'] = $options['chart']->getType();
        $options['datasets'] = json_encode($options['chart']->getDataSets());
        $options['options'] = json_encode($options['chart']->getTypeOptions());
        return $this->commerce->view()->render('admin/widgets/chart.twig', $options);
    }

    public function generate(array $options = [])
    {
        return $this->getHtml($options);
    }
}
