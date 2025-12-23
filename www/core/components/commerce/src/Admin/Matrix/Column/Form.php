<?php

namespace modmore\Commerce\Admin\Matrix\Column;

use comProductMatrixProduct;
use modmore\Commerce\Admin\Widgets\Form\CheckboxField;
use modmore\Commerce\Admin\Widgets\Form\NumberField;
use modmore\Commerce\Admin\Widgets\Form\PricingField;
use modmore\Commerce\Admin\Widgets\Form\TextareaField;
use modmore\Commerce\Admin\Widgets\Form\TextField;
use modmore\Commerce\Admin\Widgets\Form\Validation\Length;
use modmore\Commerce\Admin\Widgets\Form\Validation\Required;
use modmore\Commerce\Admin\Widgets\FormWidget;
use modmore\Commerce\Pricing\Interfaces\ItemPricingInterface;
use modmore\Commerce\TVs\Matrix;

/**
 * Class Form
 * @package modmore\Commerce\Admin\Configuration\ShippingMethods
 *
 * @property \comProductMatrixColumn $record
 */
class Form extends FormWidget
{
    protected $classKey = 'comProductMatrixColumn';
    public $key = 'product-matrix-column-form';
    public $title = '';

    public function getFields(array $options = array())
    {
        $fields = [];

        $fields[] = new TextField($this->commerce, [
            'name' => 'sku',
            'label' => $this->adapter->lexicon('commerce.sku'),
            'description' => $this->adapter->lexicon('commerce.matrix.row_sku_description'),
            'validation' => [
                new Required(),
                new Length(1, 190),
            ]
        ]);

        $fields[] = new TextField($this->commerce, [
            'name' => 'name',
            'label' => $this->adapter->lexicon('commerce.name'),
            'translations' => $this->record->getTranslations('name'),
            'validation' => [
                new Required(),
                new Length(1, 190),
            ]
        ]);

        $fields[] = new TextareaField($this->commerce, [
            'name' => 'description',
            'label' => $this->adapter->lexicon('commerce.description'),
            'input_class' => 'matrix-column-description',
            'translations' => $this->record->getTranslations('description'),
            'validation' => [
                new Length(0, 512),
            ]
        ]);

        $enabledCurrencies = $this->commerce->getEnabledCurrencies();
        /** @var ItemPricingInterface $pricing */
        $pricing = [];
        foreach ($enabledCurrencies as $currencyCode => $currency) {
            $pricing[$currencyCode] = $this->record->getPricing($currency);
        }
        $fields[] = new PricingField($this->commerce, [
            'name' => 'pricing',
            'label' => $this->adapter->lexicon('commerce.matrix.price_change'),
            'description' => $this->adapter->lexicon('commerce.matrix.price_change_description_column'),
            'pricing' => $pricing,
        ]);

        $fields[] = new NumberField($this->commerce, [
            'name' => 'sortorder',
            'label' => $this->adapter->lexicon('commerce.sortorder'),
        ]);

        $fields[] = new CheckboxField($this->commerce, [
            'name' => 'active',
            'label' => $this->adapter->lexicon('commerce.active'),
        ]);

        return $fields;
    }

    public function getFormAction(array $options = array())
    {
        if ($this->record->get('id')) {
            return $this->adapter->makeAdminUrl('matrix/column/update', ['column' => $this->record->get('id'), 'matrix' => $this->record->get('matrix')]);
        }
        return $this->adapter->makeAdminUrl('matrix/column/create', ['matrix' => $this->record->get('matrix')]);
    }

    public function afterSave()
    {
        $columnId = $this->record->get('id');
        $c = $this->adapter->newQuery('comProductMatrixProduct');
        $c->where([
            'class_key' => 'comProductMatrixProduct',
            'column' => $columnId,
            'matrix' => $this->record->get('matrix'),
            'removed' => false,
        ]);

        $matrixObj = $this->adapter->getObject('comProductMatrix', ['id' => $this->record->get('matrix')]);
        if (!($matrixObj instanceof \comProductMatrix)) {
            return;
        }

        $matrix = new Matrix($this->commerce, $matrixObj);

        /** @var comProductMatrixProduct $product */
        foreach ($this->adapter->getIterator('comProductMatrixProduct', $c) as $product) {
            $row = $this->adapter->getObject('comProductMatrixRow', ['id' => $product->get('row')]);
            if ($row instanceof \comProductMatrixRow) {
                if ($matrixObj->get('overwrite_sku')) {
                    $product->set('sku', $matrix->getProductSku($this->record, $row));
                }
                if ($matrixObj->get('overwrite_name')) {
                    $product->set('name', $matrix->getProductName($this->record, $row));
                    foreach ($this->commerce->i18n()->getTranslationLangs() as $tLang) {
                        $value = $matrix->getMergedValue('name', $this->record, $row, $tLang);
                        $product->setTranslation('name', $tLang, $value);
                    }
                }

                if ($matrixObj->get('overwrite_description')) {
                    $product->set('description', $matrix->getProductDescription($this->record, $row));
                    foreach ($this->commerce->i18n()->getTranslationLangs() as $tLang) {
                        $value = $matrix->getMergedValue('description', $this->record, $row, $tLang);
                        $product->setTranslation('description', $tLang, $value);
                    }
                }

                $product->set('price', $matrix->getProductPrice($this->record, $row));
                $product->set('pricing', $matrix->getProductPricing($this->record, $row));
                $product->save();
            }
        }
    }
}
