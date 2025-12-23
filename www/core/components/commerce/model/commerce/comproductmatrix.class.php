<?php

use modmore\Commerce\Pricing\Exceptions\InvalidPriceTypeException;
use modmore\Commerce\Pricing\Interfaces\ItemPricingInterface;
use modmore\Commerce\Pricing\Price;
use modmore\Commerce\Pricing\ProductPricing;

/**
 * Commerce
 *
 * Copyright 2014-2015 by Mark Hamstra <mark@modmore.com>
 *
 * This file is part of Commerce, developed for modmore.
 *
 * It is built to be used with the MODX Revolution CMS.
 *
 * @category commerce
 * @package commerce
 * @author Mark Hamstra <mark@modmore.com>
 * @license See core/components/commerce/docs/license.txt
 * @link https://www.modmore.com/commerce/
 */
class comProductMatrix extends comSimpleObject
{
    /**
     * Returns a link to where the matrix can be edited (on the principal, e.g. resource)
     *
     * @return false|string
     */
    public function getPrincipalManagerLink()
    {
        if ($this->get('principal') === 'modResource') {
            $url = $this->commerce->getOption('manager_url');
            $url .= '?a=resource/update&id=' . $this->get('principal_id');
            return $url;
        }

        return false;
    }

    public function getPrincipalViewLink()
    {
        if ($this->get('principal') === 'modResource') {
            return $this->adapter->makeResourceUrl($this->get('principal_id'));
        }
        return false;
    }

    public function duplicate(array $options = [])
    {
        if ($newMatrix = parent::duplicate($options)) {
            if (array_key_exists('principal', $options) && $options['principal'] !== '') {
                $newMatrix->set('principal', (string)$options['principal']);
            }
            if (array_key_exists('principal_id', $options) && $options['principal_id'] > 0) {
                $newMatrix->set('principal_id', (int)$options['principal_id']);
            }
            if (array_key_exists('principal_field', $options) && $options['principal_field'] !== '') {
                $newMatrix->set('principal_field', (string)$options['principal_field']);
            }

            $newMatrix->save();

            if (array_key_exists('copy_products', $options) && $options['copy_products'] === true) {
                $rows = [];
                $columns = [];
                $oldMatrixId = (int)$this->get('id');
                $newMatrixId = (int)$newMatrix->get('id');

                /** @var comProductMatrixRow $oldRow */
                foreach ($this->adapter->getIterator('comProductMatrixRow', ['matrix' => $oldMatrixId]) as $oldRow) {
                    $newRow = $this->adapter->newObject('comProductMatrixRow');
                    $newRow->fromArray($oldRow->toArray('', true));
                    $newRow->set('matrix', $newMatrixId);
                    $newRow->save();

                    $rows[$oldRow->get('id')] = $newRow->get('id');
                }

                /** @var comProductMatrixColumn $oldColumn */
                foreach ($this->adapter->getIterator('comProductMatrixColumn', ['matrix' => $oldMatrixId]) as $oldColumn) {
                    $newColumn = $this->adapter->newObject('comProductMatrixColumn');
                    $newColumn->fromArray($oldColumn->toArray('', true));
                    $newColumn->set('matrix', $newMatrixId);
                    $newColumn->save();

                    $columns[$oldColumn->get('id')] = $newColumn->get('id');
                }

                $c = [
                    'class_key' => 'comProductMatrixProduct',
                    'matrix' => $oldMatrixId
                ];
                /** @var comProductMatrixProduct $oldProduct */
                foreach ($this->adapter->getIterator('comProductMatrixProduct', $c) as $oldProduct) {
                    $newProduct = $this->adapter->newObject('comProductMatrixProduct');
                    $newProduct->fromArray($oldProduct->toArray('', true));
                    $newProduct->set('matrix', $newMatrixId);
                    $newProduct->set('row', $rows[$oldProduct->get('row')]);
                    $newProduct->set('column', $columns[$oldProduct->get('column')]);

                    $newProduct->save();
                }
            }

            return $newMatrix;
        }
        return false;
    }

    /**
     * @param comCurrency $currency
     * @return ItemPricingInterface
     */
    final public function getPricing(comCurrency $currency): ItemPricingInterface
    {
        $raw = $this->get('pricing');
        $raw = json_decode($raw, true) ?: [];
        $currencyCode = $currency->get('alpha_code');

        $instance = null;
        if (array_key_exists($currencyCode, $raw)) {
            try {
                $instance = ProductPricing::unserialize(
                    $currency,
                    $raw[$currencyCode]
                );
            } catch (InvalidPriceTypeException $e) {
                $this->adapter->log(1, 'Could not create Pricing instance for comProductMatrix ' . $this->get('id') . ' with currency ' . $currencyCode . ', received ' . get_class($e) . ' with message: ' . $e->getMessage() . ' // ' . $e->getTraceAsString());
            }
        }

        /**
         * When we could not create a pricing instance, that means one of two things:
         *
         * - The pricing data is not valid. Details will be logged, but we can't easily recover automatically.
         * - There is no Pricing data for this currency yet. In that case, we should create it. Because pricing
         *   per currency was only introduced in 1.0, it's possible a legacy product price is available
         *   through the getPrice method. That's also relevant for custom product types and the resource product
         *   which manage product pricing separately. Ideally such integrations migrate to defining getPricing
         *   instead.
         */
        if (!($instance instanceof ItemPricingInterface)) {
            $legacyPrice = $this->get('base_price');
            $newPrice = new Price($currency, $legacyPrice);
            $instance = new ProductPricing($currency, $newPrice);
        }

        return $instance;
    }
}
