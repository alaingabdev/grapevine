<?php

namespace modmore\Commerce\Reports;

use modmore\Commerce\Admin\Widgets\Form\CheckboxField;
use modmore\Commerce\Admin\Widgets\Form\DateField;
use modmore\Commerce\Reports\Charts\BaseChart;
use modmore\Commerce\Reports\Data\Header;
use modmore\Commerce\Reports\Data\Row;

class Coupons extends BaseReport
{
    public function getName()
    {
        return $this->adapter->lexicon('commerce.report.coupons');
    }

    public function getDescription()
    {
        return $this->adapter->lexicon('commerce.report.coupons.description');
    }

    public function getGroup()
    {
        return 'discounts';
    }

    public function getOptions()
    {
        $fields = [];

        $fields[] = new DateField($this->commerce, [
            'name' => 'created_after',
            'label' => $this->adapter->lexicon('commerce.report.created_after'),
        ]);
        $fields[] = new DateField($this->commerce, [
            'name' => 'created_before',
            'label' => $this->adapter->lexicon('commerce.report.created_before'),
        ]);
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
        $headers[] = new Header('code', $this->adapter->lexicon('commerce.code'), true);
        $headers[] = new Header('max_uses', $this->adapter->lexicon('commerce.max_uses'), true);
        $headers[] = new Header('times_used', $this->adapter->lexicon('commerce.times_used'), true);
        $headers[] = new Header('active', $this->adapter->lexicon('commerce.active'), true);
        $headers[] = new Header('discount', $this->adapter->lexicon('commerce.discount'), true);
        $headers[] = new Header('discount_percentage', $this->adapter->lexicon('commerce.discount_percentage'), true);
        $headers[] = new Header('minimum_order_total', $this->adapter->lexicon('commerce.minimum_order_total'), true);
        $headers[] = new Header('maximum_order_total', $this->adapter->lexicon('commerce.maximum_order_total'), true);
        $headers[] = new Header('available_from', $this->adapter->lexicon('commerce.available_from'), true);
        $headers[] = new Header('available_until', $this->adapter->lexicon('commerce.available_until'), true);
        $headers[] = new Header('last_used', $this->adapter->lexicon('commerce.last_used'), true);
        $headers[] = new Header('created_on', $this->adapter->lexicon('commerce.created_on'), true);
        $headers[] = new Header('created_by', $this->adapter->lexicon('commerce.created_by'), true);
        $headers[] = new Header('removed', $this->adapter->lexicon('commerce.removed'), true);
        $headers[] = new Header('removed_on', $this->adapter->lexicon('commerce.removed_on'), true);
        $headers[] = new Header('removed_by', $this->adapter->lexicon('commerce.removed_by'), true);

        return $headers;
    }

    /**
     * @return Row[]
     */
    public function getDataRows()
    {
        $rows = [];

        $c = $this->adapter->newQuery('comCoupon');
        $from = false;
        $fromVal = $this->getOption('created_after', []);
        if ($fromVal !== '') {
            $from = strtotime($fromVal . ' 00:00:00');
        }
        if ($from !== false) {
            $c->where([
                'created_on:>=' => $from,
            ]);
        }

        if (!$this->getOption('include_removed', false)) {
            $c->where([
                'removed' => false
            ]);
        }

        // Add the date until to the query
        $until = false;
        $untilVal = $this->getOption('created_before', []);
        if ($untilVal !== '') {
            $until = strtotime($untilVal . ' 23:59:59');
        }
        if ($until !== false) {
            $c->where([
                'created_on:<=' => $until
            ]);
        }

        /** @var \comOrder $object */
        foreach ($this->adapter->getIterator('comCoupon', $c) as $object) {
            $data = $object->toArray();
            $data['times_used'] = $this->adapter->getCount('comCouponUsage', ['coupon' => $object->get('id')]);
            $data['created_on'] = date(DATE_ATOM, $data['created_on']);
            $data['available_from'] = $data['available_from'] > 0 ? date(DATE_ATOM, $data['available_from']) : '';
            $data['available_until'] = $data['available_until'] > 0 ? date(DATE_ATOM, $data['available_until']) : '';
            $data['discount'] = round($data['discount'] / 2, 2);
            $data['min_order_total'] = $data['min_order_total'] > 0 ? round($data['min_order_total'] / 2, 2) : '';
            $data['max_order_total'] = $data['max_order_total'] > 0 ? round($data['max_order_total'] / 2, 2) : '';
            $rows[] = new Row($data);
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
