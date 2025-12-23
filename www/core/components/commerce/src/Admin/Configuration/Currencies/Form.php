<?php

namespace modmore\Commerce\Admin\Configuration\Currencies;

use modmore\Commerce\Admin\Widgets\Form\CheckboxField;
use modmore\Commerce\Admin\Widgets\Form\NumberField;
use modmore\Commerce\Admin\Widgets\Form\SectionField;
use modmore\Commerce\Admin\Widgets\Form\TextField;
use modmore\Commerce\Admin\Widgets\Form\Validation\Length;
use modmore\Commerce\Admin\Widgets\Form\Validation\Required;
use modmore\Commerce\Admin\Widgets\FormWidget;
use Psr\Cache\CacheException;

/**
 * @property $record \comCurrency
 */
class Form extends FormWidget
{
    protected $classKey = 'comCurrency';
    public $key = 'currencies-form';
    public $title = '';

    public function getFields(array $options = array())
    {
        $fields = [];

        $fields[] = new TextField($this->commerce, [
            'name' => 'name',
            'label' => $this->adapter->lexicon('commerce.name'),
            'validation' => [
                new Required(),
                new Length(3, 190)
            ]
        ]);
        $fields[] = new TextField($this->commerce, [
            'name' => 'alpha_code',
            'label' => $this->adapter->lexicon('commerce.alpha_code'),
            'validation' => [
                new Required(),
                new Length(3, 3)
            ]
        ]);

        $fields[] = new NumberField($this->commerce, [
            'name' => 'numeric_code',
            'label' => $this->adapter->lexicon('commerce.numeric_code'),
        ]);

        $fields[] = new NumberField($this->commerce, [
            'name' => 'subunits',
            'label' => $this->adapter->lexicon('commerce.subunits'),
            'description' => $this->adapter->lexicon('commerce.subunits.description'),
            'default' => 2
        ]);

        $fields[] = new CheckboxField($this->commerce, [
            'name' => 'active',
            'label' => $this->adapter->lexicon('commerce.active_currency'),
            'description' => $this->adapter->lexicon('commerce.active_currency.description'),
        ]);

        $fields[] = new SectionField($this->commerce, [
            'label' => $this->adapter->lexicon('commerce.currency_formatting'),
        ]);

        $fields[] = new TextField($this->commerce, [
            'name' => 'prefix',
            'label' => $this->adapter->lexicon('commerce.currency_prefix'),
            'description' => $this->adapter->lexicon('commerce.currency_prefix.description'),
        ]);

        $fields[] = new TextField($this->commerce, [
            'name' => 'suffix',
            'label' => $this->adapter->lexicon('commerce.currency_suffix'),
            'description' => $this->adapter->lexicon('commerce.currency_suffix.description'),
        ]);

        $fields[] = new TextField($this->commerce, [
            'name' => 'decimal_point',
            'label' => $this->adapter->lexicon('commerce.decimal_point'),
            'description' => $this->adapter->lexicon('commerce.decimal_point.description'),
        ]);

        $fields[] = new TextField($this->commerce, [
            'name' => 'thousands_separator',
            'label' => $this->adapter->lexicon('commerce.thousands_separator'),
            'description' => $this->adapter->lexicon('commerce.thousands_separator.description'),
        ]);

        return $fields;
    }

    public function getFormAction(array $options = array())
    {
        if (!$this->record->isNew()) {
            return $this->adapter->makeAdminUrl('configuration/currencies/update', ['id' => $this->record->get('id')]);
        }
        return $this->adapter->makeAdminUrl('configuration/currencies/create');
    }

    public function afterSave()
    {
        $pool = $this->adapter->getCacheService('commerce_currencies');
        $cacheKey = 'enabled';
        try {
            $pool->deleteItem($cacheKey);
        } catch (CacheException $e) {
            $this->adapter->log(1, 'Could not clear enabled_currencies cache ' . get_class($e) . ' : ' . $e->getMessage());
        }

        return true;
    }
}
