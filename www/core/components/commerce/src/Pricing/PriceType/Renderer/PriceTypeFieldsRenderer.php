<?php

namespace modmore\Commerce\Pricing\PriceType\Renderer;

use modmore\Commerce\Exceptions\ViewException;

final class PriceTypeFieldsRenderer
{
    public static function render(array $fields, \Commerce $commerce)
    {
        $output = [];
        foreach ($fields as $field) {
            try {
                $field['title'] = array_key_exists('title', $field)
                    ? $field['title']
                    : $commerce->adapter->lexicon('commerce.price_type_field.' . $field['name']);
                $output[] = $commerce->view()->render('admin/pricing/fields/' . $field['type'] . '.twig', $field);
            } catch (ViewException $e) {
                $output[] = 'Error parsing template for field type ' . $field['type'] . ': ' . $e->getMessage() . ' // ' . json_encode($field);
            }
        }
        return implode('', $output);
    }
}
