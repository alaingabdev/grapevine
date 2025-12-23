<?php

namespace modmore\Commerce\Admin\Widgets\Form;

use modmore\Commerce\Events\Admin\PriceTypes;
use modmore\Commerce\Pricing\Exceptions\InvalidPriceTypeException;
use modmore\Commerce\Pricing\Interfaces\PricingInterface;
use modmore\Commerce\Pricing\PriceType\Interfaces\PriceTypeInterface;
use modmore\Commerce\Pricing\PriceType\Renderer\PriceTypeFieldsRenderer;
use modmore\Commerce\Pricing\ProductPricing;
use modmore\Commerce\Services\ClassUtility;

class PricingField extends Field
{
    /** @var PricingInterface[] */
    protected $pricing;

    public function __construct(\Commerce $commerce, array $options = [])
    {
        parent::__construct($commerce, $options);

        if (array_key_exists('pricing', $options)) {
            $this->pricing = $options['pricing'];
        }
    }

    public function isValidValue($value)
    {
        return (is_string($value) && is_array(json_decode($value))) || is_array($value);
    }

    public function getValueAsArray()
    {
        $value = [];
        foreach ($this->pricing as $pricing) {
            $cur = $pricing->getCurrency();
            $value[$cur->get('alpha_code')] = $pricing->serialize();
        }
        return $value;
    }

    public function getValue()
    {
        return json_encode($this->getValueAsArray());
    }

    public function setValue($value)
    {
        if (!is_array($value)) {
            return $this;
        }

        foreach ($value as $currency => $data) {
            if (!array_key_exists($currency, $this->pricing)) {
                $this->validationErrors[] = 'Currency ' . htmlentities($currency, ENT_QUOTES, 'UTF-8') . ' is not enabled.';
                continue;
            }

            $data = json_decode($data, true);
            if (!is_array($data)) {
                $this->validationErrors[] = 'Could not decode data for ' . $currency;
                continue;
            }

            $prev = $this->pricing[$currency];
            try {
                $new = ProductPricing::unserialize(
                    $prev->getCurrency(),
                    $data
                );
                $this->pricing[$currency] = $new;
            } catch (InvalidPriceTypeException $e) {
                $this->validationErrors[] = $e->getMessage();
            }
        }

        return $this;
    }

    public function getHTML()
    {
        $phs = [
            'field' => $this,
            'currencies' => $this->commerce->getEnabledCurrencies(),
            'available_types' => $this->getAvailablePriceTypes(),
        ];
        foreach ($this->pricing as $code => $pricing) {
            $pricingInfo = $pricing->serialize();
            if ($currency = $this->commerce->getCurrency($code)) {
                $pricingInfo['currency'] = $currency->toArray();
            }

            foreach ($pricingInfo['price_types'] as $i => $priceTypeInfo) {
                $typeDetails = $this->prepareTypeMeta($priceTypeInfo['type']);
                $pricingInfo['price_types'][$i] += $typeDetails;
            }

            $phs['currencies'][$code] = $pricingInfo;
        }
        return $this->commerce->view()->render('admin/widgets/fields/pricing.twig', $phs);
    }

    public function getAvailablePriceTypes()
    {
        /** @var PriceTypes $event */
        $event = $this->commerce->dispatcher->dispatch(
            \Commerce::EVENT_DASHBOARD_GET_PRICE_TYPES,
            new PriceTypes()
        );

        $types = $event->getPriceTypes();

        $values = [];
        foreach ($types as $type) {
            $values[] = [
                'type' => $type,
            ] + $this->prepareTypeMeta($type);
        }

        return $values;
    }

    /**
     * @param string $type The type class name
     * @return array
     */
    protected function prepareTypeMeta($type)
    {
        $details = [];

        if (ClassUtility::implementsInterface($type, PriceTypeInterface::class)) {
            $title = call_user_func([$type, 'getTitle']);
            $details['title'] = $this->adapter->lexicon($title) ?: $title;
            $details['fields'] = call_user_func([$type, 'getFields'], $this->commerce);
            $details['fields_repeat'] = call_user_func([$type, 'doFieldsRepeat']);
            $details['allow_multiple'] = call_user_func([$type, 'allowMultiple']);
            $details['template'] = PriceTypeFieldsRenderer::render($details['fields'], $this->commerce);
        }

        return $details;
    }
}
