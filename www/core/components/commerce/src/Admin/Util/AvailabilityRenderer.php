<?php

namespace modmore\Commerce\Admin\Util;

final class AvailabilityRenderer
{
    /**
     * @var \modmore\Commerce\Adapter\AdapterInterface|\modmore\Commerce\Adapter\Revolution
     */
    private $adapter;
    /**
     * @var \Commerce
     */
    private $commerce;

    public function __construct(\Commerce $commerce)
    {
        $this->commerce = $commerce;
        $this->adapter = $commerce->adapter;
    }

    public function renderOrderOptions($minTotal = 0, $maxTotal = 0, $minItems = 0, $maxItems = 0, $contexts = null): string
    {
        $output = $this->commerce->formatValue($minTotal, 'financial');
        if ($maxTotal > 0) {
            $output .= ' - ' . $this->commerce->formatValue($maxTotal, 'financial');
        } else {
            $output .= ' ' . $this->adapter->lexicon('commerce.and_up');
        }

        if (!empty($contexts)) {
            $output .= ' | ' . $this->adapter->lexicon('commerce.in_contexts') . ' ' . $contexts;
        }

        $quantity = '';
        if ($minItems > 0 && $maxItems > 0) {
            $quantity = $minItems . '-' . $maxItems . ' ' . $this->adapter->lexicon('commerce.items_in_order');
        } elseif ($minItems > 0) {
            $quantity = $minItems . '+ ' . $this->adapter->lexicon('commerce.items_in_order');
        } elseif ($maxItems > 0) {
            $quantity = $this->adapter->lexicon('commerce.up_to') . ' ' . $maxItems . ' ' . $this->adapter->lexicon('commerce.items_in_order');
        }
        if (!empty($quantity)) {
            $output .= ' | ' . $quantity;
        }

        return $output;
    }
}
