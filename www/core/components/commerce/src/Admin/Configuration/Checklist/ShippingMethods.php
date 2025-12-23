<?php

namespace modmore\Commerce\Admin\Configuration\Checklist;

class ShippingMethods extends Check
{
    protected $title = 'commerce.checklist.shipping_methods';
    /**
     * Runs the check. This should update $this->title/message/status appropriately.
     *
     * @return void
     */
    public function run()
    {
        if (
            $this->adapter->getCount('comShippingMethod', [
            'enabled_in_live' => true,
            'removed' => false,
            ]) < 1
        ) {
            $this->status = 'error';
            $this->message = 'commerce.checklist.shipping_methods_failed';
            return;
        }

        $messages = [];
        foreach ($this->adapter->getIterator('comDeliveryType', ['removed' => false]) as $deliveryType) {
            $minAmount = null;
            $maxAmount = null;
            $unlimitedMax = false;

            foreach (
                $this->adapter->getIterator('comShippingMethod', [
                'delivery_type' => $deliveryType->get('id'),
                'enabled_in_live' => true,
                'removed' => false]) as $shippingMethod
            ) {
                $min = $shippingMethod->get('minimum_order_total');
                $max = $shippingMethod->get('maximum_order_total');

                if ($min >= 0 && ($minAmount === null || $min < $minAmount)) {
                    $minAmount = $min;
                }

                if ($max === 0) {
                    $unlimitedMax = true;
                } elseif ($maxAmount === null || $max < $maxAmount) {
                    $maxAmount = $max;
                }
            }

            if ($minAmount === null && $maxAmount === null) {
                $messages[] = $this->adapter->lexicon('commerce.checklist.shipping_methods_none', [
                    'delivery_type' => $deliveryType->get('name'),
                ]);
            } elseif ($minAmount > 0) {
                $messages[] = $this->adapter->lexicon('commerce.checklist.shipping_methods_none_under_total', [
                    'delivery_type' => $deliveryType->get('name'),
                    'total' => $this->commerce->formatValue($minAmount, 'financial'),
                ]);
            }

            if ($maxAmount !== null && $unlimitedMax === false) {
                $messages[] = $this->adapter->lexicon('commerce.checklist.shipping_methods_none_over_total', [
                    'delivery_type' => $deliveryType->get('name'),
                    'total' => $this->commerce->formatValue($maxAmount, 'financial'),
                ]);
            }
        }

        if (count($messages) > 0) {
            $this->message = implode('<br>', $messages);
            $this->status = 'error';
        }
    }

    public function isRequiredForLive()
    {
        return true;
    }
}
