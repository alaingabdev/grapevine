<?php

namespace modmore\Commerce\Admin\Matrix;

use modmore\Commerce\Admin\Widgets\Form\CheckboxField;
use modmore\Commerce\Admin\Widgets\Form\DeliveryTypeField;
use modmore\Commerce\Admin\Widgets\Form\HiddenField;
use modmore\Commerce\Admin\Widgets\Form\NumberField;
use modmore\Commerce\Admin\Widgets\Form\PricingField;
use modmore\Commerce\Admin\Widgets\Form\TaxGroupField;
use modmore\Commerce\Admin\Widgets\Form\TextareaField;
use modmore\Commerce\Admin\Widgets\Form\TextField;
use modmore\Commerce\Admin\Widgets\Form\Validation\Length;
use modmore\Commerce\Admin\Widgets\Form\Validation\Required;
use modmore\Commerce\Admin\Widgets\Form\WeightUnitField;
use modmore\Commerce\Admin\Widgets\FormWidget;
use modmore\Commerce\Pricing\Interfaces\ItemPricingInterface;
use modmore\Commerce\TVs\Matrix;

/**
 * Class Form
 * @package modmore\Commerce\Admin\Configuration\ShippingMethods
 *
 * @property \comProductMatrix $record
 */
class Form extends FormWidget
{
    protected $classKey = 'comProductMatrix';
    public $key = 'product-matrix-form';
    public $title = '';

    public function getFields(array $options = array())
    {
        $fields = [];

        $fields[] = new HiddenField($this->commerce, [
            'name' => 'principal',
        ]);
        $fields[] = new HiddenField($this->commerce, [
            'name' => 'principal_id',
        ]);
        $fields[] = new HiddenField($this->commerce, [
            'name' => 'principal_field',
        ]);

        $fields[] = new TextField($this->commerce, [
            'name' => 'column_name',
            'label' => $this->adapter->lexicon('commerce.matrix.column_name'),
            'validation' => [
                new Required(),
                new Length(1, 190),
            ]
        ]);

        $fields[] = new TextField($this->commerce, [
            'name' => 'row_name',
            'label' => $this->adapter->lexicon('commerce.matrix.row_name'),
            'validation' => [
                new Required(),
                new Length(1, 190),
            ]
        ]);

        $fields[] = new CheckboxField($this->commerce, [
            'name' => 'overwrite_sku',
            'label' => $this->adapter->lexicon('commerce.matrix.overwrite_sku'),
            'description' => $this->adapter->lexicon('commerce.matrix.overwrite_sku.desc'),
        ]);

        $fields[] = new CheckboxField($this->commerce, [
            'name' => 'overwrite_name',
            'label' => $this->adapter->lexicon('commerce.matrix.overwrite_name'),
            'description' => $this->adapter->lexicon('commerce.matrix.overwrite_name.desc'),
        ]);

        $fields[] = new CheckboxField($this->commerce, [
            'name' => 'overwrite_description',
            'label' => $this->adapter->lexicon('commerce.matrix.overwrite_description'),
            'description' => $this->adapter->lexicon('commerce.matrix.overwrite_description.desc'),
        ]);

        $fields[] = new TextField($this->commerce, [
            'name' => 'sku_template',
            'label' => $this->adapter->lexicon('commerce.matrix.sku_template'),
            'description' => $this->adapter->lexicon('commerce.matrix.sku_template_desc'),
            'validation' => [
                new Required(),
                new Length(1, 190),
            ]
        ]);

        $fields[] = new TextField($this->commerce, [
            'name' => 'name_template',
            'label' => $this->adapter->lexicon('commerce.matrix.name_template'),
            'description' => $this->adapter->lexicon('commerce.matrix.name_template_desc'),
            'validation' => [
                new Required(),
                new Length(1, 190),
            ]
        ]);

        $fields[] = new TextField($this->commerce, [
            'name' => 'description_template',
            'label' => $this->adapter->lexicon('commerce.matrix.description_template'),
            'description' => $this->adapter->lexicon('commerce.matrix.description_template_desc'),
            'validation' => [
                new Required(),
                new Length(1, 190),
            ],
            'default' => '{{ column.description }} {{ row.description }}'
        ]);

        $fields[] = new TextareaField($this->commerce, [
            'name' => 'description',
            'label' => $this->adapter->lexicon('commerce.description'),
        ]);

        $enabledCurrencies = $this->commerce->getEnabledCurrencies();
        /** @var ItemPricingInterface $pricing */
        $pricing = [];
        foreach ($enabledCurrencies as $currencyCode => $currency) {
            $pricing[$currencyCode] = $this->record->getPricing($currency);
        }

        $fields[] = new PricingField($this->commerce, [
            'name' => 'pricing',
            'label' => $this->adapter->lexicon('commerce.matrix.base_price'),
            'description' => $this->adapter->lexicon('commerce.matrix.base_pricing_desc'),
            'pricing' => $pricing,
        ]);

        $fields[] = new NumberField($this->commerce, [
            'name' => 'base_weight',
            'label' => $this->adapter->lexicon('commerce.matrix.base_weight'),
            'description' => $this->adapter->lexicon('commerce.matrix.base_weight_desc')
        ]);

        $fields[] = new WeightUnitField($this->commerce, [
            'name' => 'weight_unit',
            'label' => $this->adapter->lexicon('commerce.weight_unit'),
        ]);

        $fields[] = new TaxGroupField($this->commerce, [
            'name' => 'tax_group',
            'label' => $this->adapter->lexicon('commerce.tax_group'),
        ]);

        $fields[] = new DeliveryTypeField($this->commerce, [
            'name' => 'delivery_type',
            'label' => $this->adapter->lexicon('commerce.delivery_type')
        ]);

        return $fields;
    }

    public function getFormAction(array $options = array())
    {
        if ($this->record->get('id')) {
            return $this->adapter->makeAdminUrl('matrix/update', ['id' => $this->record->get('id')]);
        }
        return $this->adapter->makeAdminUrl('matrix/create', ['id' => $this->record->get('id')]);
    }

    public function afterSave()
    {
        $matrix = new Matrix($this->commerce, $this->record);

        $cc = $this->adapter->newQuery('comProductMatrixColumn');
        $cc->where([
            'matrix' => $this->record->get('id'),
        ]);

        /** @var \comProductMatrixColumn[] $columns */
        $columns = $this->adapter->getCollection('comProductMatrixColumn', $cc);

        $cr = $this->adapter->newQuery('comProductMatrixRow');
        $cr->where([
            'matrix' => $this->record->get('id'),
        ]);
        foreach ($this->adapter->getIterator('comProductMatrixRow', $cr) as $row) {
            $cp = $this->adapter->newQuery('comProductMatrixProduct');
            $cp->where([
                'class_key' => 'comProductMatrixProduct',
                'removed' => false,
                'row' => $row->get('id')
            ]);

            foreach ($this->adapter->getIterator('comProductMatrixProduct', $cp) as $product) {
                $colId = $product->get('column');
                if (!array_key_exists($colId, $columns)) {
                    continue;
                }

                if ($this->record->get('overwrite_sku')) {
                    $product->set('sku', $matrix->getProductSku($columns[$colId], $row));
                }

                if ($this->record->get('overwrite_name')) {
                    $product->set('name', $matrix->getProductName($columns[$colId], $row));
                    foreach ($this->commerce->i18n()->getTranslationLangs() as $tLang) {
                        $value = $matrix->getMergedValue('name', $columns[$colId], $row, $tLang);
                        $product->setTranslation('name', $tLang, $value);
                    }
                }

                if ($this->record->get('overwrite_description')) {
                    $product->set('description', $matrix->getProductDescription($columns[$colId], $row));
                    foreach ($this->commerce->i18n()->getTranslationLangs() as $tLang) {
                        $value = $matrix->getMergedValue('description', $columns[$colId], $row, $tLang);
                        $product->setTranslation('description', $tLang, $value);
                    }
                }
                $product->set('price', $matrix->getProductPrice($columns[$colId], $row));
                $product->set('pricing', $matrix->getProductPricing($columns[$colId], $row));
                $product->set('weight', (float)$this->record->get('base_weight'));
                $product->set('weight_unit', $this->record->get('weight_unit'));
                $product->set('tax_group', (int)$this->record->get('tax_group'));
                $product->set('delivery_type', (int)$this->record->get('delivery_type'));
                $product->save();
            }
        }
    }
}
