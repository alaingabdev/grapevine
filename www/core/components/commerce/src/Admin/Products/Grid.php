<?php

namespace modmore\Commerce\Admin\Products;

use modmore\Commerce\Admin\Util\Action;
use modmore\Commerce\Admin\Util\Column;
use modmore\Commerce\Admin\Widgets\GridWidget;

class Grid extends GridWidget
{
    public $key = 'products-grid';
    public $title = '';

    public function getItems(array $options = array())
    {
        $items = [];

        $c = $this->adapter->newQuery('comProduct');
        $c->where([
            'removed' => false,
        ]);
        $c->select($this->adapter->getSelectColumns('comProduct', 'comProduct'));

        if ($this->getOption('bundles', false)) {
            $descendants = $this->adapter->getDescendants('comProductBundle');
            $descendants[] = 'comProductBundle';
            $c->where([
                'class_key:IN' => $descendants
            ]);
        }

        if (array_key_exists('search_by_sku', $options) && !empty($options['search_by_sku'])) {
            $options['search_by_sku'] = trim($options['search_by_sku']);
            $where = [
                'sku' => $options['search_by_sku'],
                'OR:sku:LIKE' => '%' . $options['search_by_sku'] . '%',
            ];
            if (is_numeric($options['search_by_sku'])) {
                $where['OR:barcode:='] = $options['search_by_sku'];
            }
            $c->where($where);
        }

        if (array_key_exists('search_by_name', $options) && !empty($options['search_by_name'])) {
            $options['search_by_name'] = trim($options['search_by_name']);
            foreach (array_filter(explode(' ', $options['search_by_name'])) as $searchByNamePart) {
                $c->where(['name:LIKE' => "%$searchByNamePart%"]);
            }
        }

        if (array_key_exists('search_by_delivery_type', $options) && $options['search_by_delivery_type'] > 0) {
            $options['search_by_delivery_type'] = (int)$options['search_by_delivery_type'];
            $c->where([
                'delivery_type' => $options['search_by_delivery_type'],
            ]);
        }

        $sortby = array_key_exists('sortby', $options) && !empty($options['sortby']) ? $this->adapter->escape($options['sortby']) : $this->defaultSort;
        $sortdir = array_key_exists('sortdir', $options) && strtoupper($options['sortdir']) === 'DESC' ? 'DESC' : 'ASC';
        $c->sortby($sortby, $sortdir);

        $count = $this->adapter->getCount('comProduct', $c);
        $this->setTotalCount($count);

        $c->limit($options['limit'], $options['start']);
        /** @var \comProduct[] $collection */
        $collection = $this->adapter->getCollection('comProduct', $c);

        foreach ($collection as $product) {
            $items[] = $this->prepareItem($product);
        }

        return $items;
    }

    public function getColumns(array $options = array())
    {
        return [
            new Column('sku', $this->adapter->lexicon('commerce.sku'), true, true),
            new Column('name', $this->adapter->lexicon('commerce.name'), true, true),
            new Column('pricing', $this->adapter->lexicon('commerce.price'), true),
            new Column('tax_group', $this->adapter->lexicon('commerce.tax_group')),
            new Column('weight', $this->adapter->lexicon('commerce.weight'), true),
            new Column('stock', $this->adapter->lexicon('commerce.stock'), true, true),
            new Column('total_sold', $this->adapter->lexicon('commerce.total_sold'), true),
        ];
    }

    public function prepareItem(\comProduct $product)
    {
        $item = $product->toArray();

        $editLink = $product->getEditLink();
        $item['sku'] = '<a href="' . $editLink . '" class="commerce-ajax-modal"><nobr>' . $this->encode($product->get('sku')) . '</nobr></a>';
        $item['name'] = $this->encode($item['name']) . ' <nobr style="color: #6a6a6a;">(#' . $item['id'] . ')</nobr>';

        $item['price'] = $product->get('price_formatted');
        $item['weight'] = (string)$product->getWeight();
        if ($taxGroup = $product->getTaxGroup()) {
            $item['tax_group'] = $taxGroup->get('name');
        }
        $item['total_sold'] = $product->getTotalSaleQuantity();

        $item['stock'] = $product->hasInfiniteStock() ? '&infin;' : (int)$item['stock'];

        $basePrices = [];
        foreach ($this->commerce->getEnabledCurrencies() as $currency) {
            $pricing = $product->getPricing($currency);
            $basePrices[] = $pricing->getRegularPrice()->format();
        }
        $item['pricing'] = implode(' | ', $basePrices);

        $item['actions'] = [];

        $viewLink = $this->adapter->makeAdminUrl('product', ['product' => $item['id']]);
        $item['actions'][] = (new Action())
            ->setUrl($viewLink)
            ->setTitle($this->adapter->lexicon('commerce.product.view_details'))
            ->setIcon('icon-search');

        if ($catalogEditLink = $product->getEditCatalogLink()) {
            $item['actions'][] = (new Action())
                ->setUrl($catalogEditLink)
                ->setTitle($this->adapter->lexicon('commerce.product.edit_in_catalog'))
                ->setNewWindow(true)
                ->setModal(false)
                ->setIcon('icon-edit');
        }

        if ($catalogLink = $product->getLink()) {
            $item['actions'][] = (new Action())
                ->setUrl($catalogLink)
                ->setTitle($this->adapter->lexicon('commerce.product.view'))
                ->setNewWindow(true)
                ->setModal(false)
                ->setIcon('icon-search');
        }

        $item['actions'][] = (new Action())
            ->setUrl($editLink)
            ->setTitle($this->adapter->lexicon('commerce.product.edit'))
            ->setIcon('icon-edit');

        $item['actions'][] = (new Action())
            ->setUrl($this->adapter->makeAdminUrl('product/duplicate', ['id' => $item['id'], 'class_key' => $product->get('class_key')]))
            ->setTitle($this->adapter->lexicon('commerce.product.duplicate'))
            ->setIcon('icon-copy');

        $item['actions'][] = (new Action())
            ->setUrl($this->adapter->makeAdminUrl('product/delete', ['id' => $item['id']]))
            ->setTitle($this->adapter->lexicon('commerce.product.delete'))
            ->setIcon('icon-trash');

        return $item;
    }


    public function getTopToolbar(array $options = array())
    {
        $toolbar = [];

        $root = 'comProduct';
        if ($this->getOption('bundles', false)) {
            $root = 'comProductBundle';
        }
        $default = $this->adapter->getOption('commerce.default_product', null, $root, true);

        $addButton = [
            'name' => 'add-product',
            'title' => $this->adapter->lexicon('commerce.add_' . $root),
            'type' => 'button',
            'link' => $this->adapter->makeAdminUrl('product/create', ['class_key' => $default]),
            'button_class' => 'commerce-ajax-modal',
            'icon_class' => 'plus',
            'modal_title' => $this->adapter->lexicon('commerce.add_' . $root),
            'position' => 'top',
        ];

        $descendants = $this->adapter->getDescendants($root);
        if (count($descendants) > 0) {
            $addButton['menu'] = [];
            $addButton['menu'][] = [
                'url' => $this->adapter->makeAdminUrl('product/create', ['class_key' => $root]),
                'title' => $this->adapter->lexicon('commerce.add_' . $root),
                'modal' => true,
            ];

            foreach ($descendants as $descClass) {
                if (class_exists($descClass) && property_exists($descClass, 'visibleType') && $descClass::$visibleType) {
                    $addButton['menu'][] = [
                        'url' => $this->adapter->makeAdminUrl('product/create', ['class_key' => $descClass]),
                        'title' => $this->adapter->lexicon('commerce.add_' . $descClass),
                        'modal' => true,
                    ];
                }
            }
        }
        $toolbar[] = $addButton;

        $toolbar[] = [
            'name' => 'search_by_sku',
            'title' => $this->adapter->lexicon('commerce.search_by_sku'),
            'type' => 'textfield',
            'value' => array_key_exists('search_by_sku', $options) ? (string)$options['search_by_sku'] : '',
            'position' => 'top',
        ];

        $toolbar[] = [
            'name' => 'search_by_name',
            'title' => $this->adapter->lexicon('commerce.search_by_name'),
            'type' => 'textfield',
            'value' => array_key_exists('search_by_name', $options) ? (string)$options['search_by_name'] : '',
            'position' => 'top',
        ];


        $delTypeOptions = $this->getDeliveryTypeOptions();
        if (count($delTypeOptions) > 0) {
            $toolbar[] = [
                'name' => 'search_by_delivery_type',
                'title' => $this->adapter->lexicon('commerce.search_by_delivery_type'),
                'type' => 'select',
                'value' => array_key_exists('search_by_delivery_type', $options) ? (int)$options['search_by_delivery_type'] : '',
                'options' => $delTypeOptions,
                'position' => 'top',
            ];
        }

        $toolbar[] = [
            'name' => 'limit',
            'title' => $this->adapter->lexicon('commerce.limit'),
            'type' => 'textfield',
            'value' => ((int)$options['limit'] === 10) ? '' : (int)$options['limit'],
            'position' => 'bottom',
        ];
        return $toolbar;
    }

    private function getDeliveryTypeOptions()
    {
        $c = $this->adapter->newQuery('comDeliveryType');
        $c->where([
            'removed' => false,
        ]);
        $c->sortby('name', 'ASC');

        $options = [];
        foreach ($this->adapter->getIterator('comDeliveryType', $c) as $delType) {
            $options[] = [
                'value' => $delType->get('id'),
                'label' => $delType->get('name'),
            ];
        }
        return $options;
    }
}
