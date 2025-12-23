<?php

namespace modmore\Commerce\Reports;

use modmore\Commerce\Admin\Widgets\Form\CheckboxField;
use modmore\Commerce\Reports\Charts\BaseChart;
use modmore\Commerce\Reports\Data\Header;
use modmore\Commerce\Reports\Data\Row;

class Products extends BaseReport
{
    public function getName()
    {
        return $this->adapter->lexicon('commerce.report.products');
    }

    public function getDescription()
    {
        return $this->adapter->lexicon('commerce.report.products.description');
    }

    public function getGroup()
    {
        return 'products';
    }

    public function getOptions()
    {
        $fields[] = new CheckboxField($this->commerce, [
            'name' => 'include_removed',
            'label' => $this->adapter->lexicon('commerce.report.include_removed'),
        ]);

        return $fields;
    }

    public function getDataHeaders()
    {
        $headers = [];

        $headers[] = new Header('id', $this->adapter->lexicon('commerce.id'), true);
        $headers[] = new Header('sku', $this->adapter->lexicon('commerce.sku'), true);
        $headers[] = new Header('barcode', $this->adapter->lexicon('commerce.barcode'), true);
        $headers[] = new Header('name', $this->adapter->lexicon('commerce.name'), true);
        $headers[] = new Header('description', $this->adapter->lexicon('commerce.description'), true);
        foreach ($this->commerce->getEnabledCurrencies() as $currency) {
            $headers[] = new Header('regular_price_' . strtolower($currency->get('alpha_code')), $this->adapter->lexicon('commerce.price') . ' (' . $currency->get('name') . ')', true);
        }
        $headers[] = new Header('stock', $this->adapter->lexicon('commerce.stock'), true);
        $headers[] = new Header('stock_infinite', $this->adapter->lexicon('commerce.stock_infinite'), true);
        $headers[] = new Header('weight', $this->adapter->lexicon('commerce.weight'), true);
        $headers[] = new Header('weight_unit', $this->adapter->lexicon('commerce.weight_unit'), true);
        $headers[] = new Header('image', $this->adapter->lexicon('commerce.image'), true);
        $headers[] = new Header('tax_group', $this->adapter->lexicon('commerce.tax_group'), true);
        $headers[] = new Header('delivery_type', $this->adapter->lexicon('commerce.delivery_type'), true);
        $headers[] = new Header('class_key', $this->adapter->lexicon('commerce.class_key'), true);
        $headers[] = new Header('target', $this->adapter->lexicon('commerce.target'), true);
        $headers[] = new Header('properties', $this->adapter->lexicon('commerce.properties'), false);
        $headers[] = new Header('pricing', $this->adapter->lexicon('commerce.price'), false);

        return $headers;
    }

    /**
     * @return Row[]
     */
    public function getDataRows()
    {
        $rows = [];

        $c = $this->adapter->newQuery('comProduct');
        if (!$this->getOption('include_removed', false)) {
            $c->where([
                'removed' => false
            ]);
        }

        /** @var \comProduct $prod */
        foreach ($this->adapter->getIterator('comProduct', $c) as $prod) {
            $ta = $prod->toArray();

            foreach ($this->commerce->getEnabledCurrencies() as $currency) {
                $ta['regular_price_' . strtolower($currency->get('alpha_code'))] = $prod->getPricing($currency)->getRegularPrice()->getInteger();
            }
            $rows[] = new Row($ta);
        }

        return $rows;
    }

    /**
     * @return BaseChart[]
     */
    public function getAvailableCharts()
    {
        return [];
    }
}
