<?php

namespace modmore\Commerce\Admin\Product;

use modmore\Commerce\Admin\Section;
use modmore\Commerce\Admin\Widgets\HtmlWidget;

class ProductHeader extends Section
{
    public $key = 'product_header';
    public $title = 'commerce.product_title';

    /** @var \comProduct $product */
    protected $product;

    public function setUp()
    {
        $this->product = $this->getOption('product');

        $this->addActionButtons();

        return $this;
    }

    public function getTitle()
    {
        return $this->adapter->lexicon($this->title, $this->product->toArray());
    }

    public function addActionButtons()
    {
        $actions = [];

        $actions[] = [
            'url' => $this->product->getEditLink(),
            'title' => $this->adapter->lexicon('commerce.product.edit'),
            'modal' => true
        ];

        if ($catalogEditLink = $this->product->getEditCatalogLink()) {
            $actions[] = [
                'url' => $catalogEditLink,
                'title' => $this->adapter->lexicon('commerce.product.edit_in_catalog'),
                'modal' => true,
            ];
        }

        if ($catalogLink = $this->product->getLink()) {
            $actions[] = [
                'url' => $catalogLink,
                'title' => $this->adapter->lexicon('commerce.product.view'),
                'new_window' => true,
            ];
        }

        $html = [];
        foreach ($actions as $action) {
            $html[] = $this->commerce->view()->render('admin/widgets/action-button.twig', ['action' => $action]);
        }

        $this->addWidget(new HtmlWidget($this->commerce, [
            'html' => implode('', $html),
        ]));
    }
}
