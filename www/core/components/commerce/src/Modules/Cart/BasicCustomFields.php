<?php

namespace modmore\Commerce\Modules\Cart;

use Commerce;
use comModule;
use modmore\Commerce\Admin\Widgets\Form\CustomFieldField;
use modmore\Commerce\Admin\Widgets\Form\SectionField;
use modmore\Commerce\Events\Checkout;
use modmore\Commerce\Modules\BaseModule;
use modmore\Commerce\Modules\Cart\BasicCustomFields\CustomField;
use modmore\Commerce\Order\Field\Text;
use modmore\Commerce\Dispatcher\EventDispatcher;

final class BasicCustomFields extends BaseModule
{
    public function getName(): string
    {
        return 'commerce.module.basiccustomfields';
    }

    public function getDescription(): string
    {
        return 'commerce.module.basiccustomfields.description';
    }

    public function getAuthor(): string
    {
        return 'modmore';
    }

    public function initialize(EventDispatcher $dispatcher): void
    {
        $dispatcher->addListener(Commerce::EVENT_CHECKOUT_BEFORE_STEP, [$this, 'onCheckoutBeforeStep']);
    }

    public function onCheckoutBeforeStep(Checkout $event): void
    {
        // Only fire on submissions
        if ($event->getRequestMethod() !== 'POST') {
            return;
        }

        $step = $event->getStep();
        $response = $event->getResponse();
        $order = $event->getOrder();
        $fields = $this->getConfiguredFields();

        foreach ($fields as $field) {
            if ($field->mayExistOnStep($step)) {
                $value = $event->getDataKey($field->getName());
                $value = $field->normaliseValue($value);

                if ($value !== null && $value !== 0) {
                    // @todo Consider adding different types of order fields. For now, the value normalisation
                    // should make this work just fine with all stuff added into a basic text field.
                    $order->setOrderField(
                        new Text(
                            $this->commerce,
                            $field->getName(),
                            $value
                        )
                    );
                } elseif ($value === null && $field->isRequired()) {
                    $lexKey = 'commerce.' . $field->getName();
                    $lex = $this->adapter->lexicon($lexKey);
                    $error = $this->adapter->lexicon('commerce.module.basiccustomfields.field_required', [
                        'name' => $lex !== $lexKey ? $lex : $field->getName(),
                    ]);
                    $response->addError($error);
                }
            }
        }
    }

    public function getModuleConfiguration(comModule $module): array
    {
        $fields = [];

        $fields[] = new SectionField($this->commerce, [
            'label' => $this->adapter->lexicon('commerce.module.basiccustomfields.fields'),
            'description' => $this->adapter->lexicon('commerce.module.basiccustomfields.fields.desc'),
        ]);

        $fields[] = new CustomFieldField($this->commerce, [
            'name' => 'properties[fields]',
            'label' => $this->adapter->lexicon('commerce.module.basiccustomfields.fields'),
            'description' => $this->adapter->lexicon('commerce.module.basiccustomfields.fields.bottom_desc'),
            'value' => $module->getProperty('fields'),
        ]);


        return $fields;
    }

    /**
     * @return CustomField[]
     */
    public function getConfiguredFields(): array
    {
        $fields = $this->getConfig('fields');
        if (is_string($fields) && $ar = json_decode($fields, true)) {
            $fields = $ar;
        }

        $return = [];
        foreach ($fields as $field) {
            if (!empty($field['name'])) {
                $return[] = new CustomField($field);
            }
        }

        return $return;
    }
}
