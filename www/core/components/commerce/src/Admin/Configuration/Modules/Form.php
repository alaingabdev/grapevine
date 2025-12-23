<?php

namespace modmore\Commerce\Admin\Configuration\Modules;

use modmore\Commerce\Admin\Widgets\Form\CheckboxField;
use modmore\Commerce\Admin\Widgets\Form\DescriptionField;
use modmore\Commerce\Admin\Widgets\Form\SectionField;
use modmore\Commerce\Admin\Widgets\FormWidget;
use modmore\Commerce\Modules\ModuleInterface;
use Throwable;

/**
 * Class Form
 * @package modmore\Commerce\Admin\Configuration\PaymentMethods
 *
 * @property $record \comModule
 */
class Form extends FormWidget
{
    protected $classKey = 'comModule';
    public $key = 'modules-form';
    public $title = '';

    public function getFields(array $options = array())
    {
        $fields = [];

        if ($error = $this->record->get('error')) {
            $fields[] = new DescriptionField($this->commerce, [
                'label' => $this->adapter->lexicon('commerce.module_error'),
                'description' => $this->adapter->lexicon('commerce.module_error.desc', [
                    'error' => htmlentities($error, ENT_QUOTES, 'UTF-8')
                ]),
                'raw' => true,
            ]);
        }

        try {
            $module = $this->record->loadModule();
            if ($module instanceof ModuleInterface) {
                $description = $module->getDescription();
                if (!empty($description)) {
                    $fields[] = new DescriptionField($this->commerce, [
                        'label' => $this->adapter->lexicon($module->getName()),
                        'description' => $this->adapter->lexicon($description),
                    ]);
                }

                $fields = array_merge($fields, $module->getModuleConfiguration($this->record));
            }
        } catch (Throwable $e) {
            // No need to render, already done above
        }

        $fields[] = new SectionField($this->commerce, [
            'label' => $this->adapter->lexicon('commerce.availability'),
        ]);

        $fields[] = new CheckboxField($this->commerce, [
            'name' => 'enabled_in_test',
            'label' => $this->adapter->lexicon('commerce.enabled_in_test'),
        ]);

        $fields[] = new CheckboxField($this->commerce, [
            'name' => 'enabled_in_live',
            'label' => $this->adapter->lexicon('commerce.enabled_in_live'),
        ]);
        return $fields;
    }

    public function getFormAction(array $options = array())
    {
        if (!$this->record->isNew()) {
            return $this->adapter->makeAdminUrl('configuration/modules/update', ['id' => $this->record->get('id')]);
        }
        return $this->adapter->makeAdminUrl('configuration/modules/create');
    }
}
