<?php

namespace modmore\Commerce\Admin\Widgets;

use comSimpleObject;
use modmore\Commerce\Admin\Widgets\Form\Field;
use modmore\Commerce\Admin\Widgets\Form\HiddenField;

abstract class FormWidget extends Widget
{
    protected $classKey;
    /** @var comSimpleObject */
    protected $record;
    /** @var Field[] */
    protected $_fields = [];
    protected $csrfKey = 'form';
    protected $submitToModal = true;
    protected $primaryLang = '';
    protected $translationLangs = [];
    protected $isNew = false;

    /**
     * @param array $options
     * @return Field[]
     */
    abstract public function getFields(array $options = array());
    abstract public function getFormAction(array $options = array());

    public function __construct(\Commerce $commerce, array $options = array())
    {
        parent::__construct($commerce, $options);

        $recordId = (int)$this->getOption('id');
        if ($recordId > 0) {
            $this->record = $this->adapter->getObject($this->classKey, $recordId);
        }

        $this->primaryLang = $this->commerce->i18n()->getPrimaryLang();
        $this->translationLangs = $this->commerce->i18n()->getTranslationLangs();

        if (!$this->record) {
            $classKey = $this->classKey;
            $acceptedClasses = array_merge([$this->classKey], $this->adapter->getDescendants($this->classKey));
            if (
                array_key_exists('class_key', $_REQUEST) && in_array($_REQUEST['class_key'], $acceptedClasses, true)
                && !array_key_exists('_commerce_form_reload', $_REQUEST)
            ) {
                $classKey = $_REQUEST['class_key'];
            }
            $this->isNew = true;
            $this->record = $this->adapter->newObject($classKey);
            $this->record->fromArray($options);
            $this->newRecordCreated();
        }
    }

    public function generate(array $options = [])
    {
        $inputOptions = [];
        if (array_key_exists('_widget', $options) && $options['_widget'] === $this->key) {
            $inputOptions = array_merge($inputOptions, $options);
        }

        if (array_key_exists('_handleSubmit', $options) && array_key_exists('_widget', $options) && $options['_widget'] === $this->key) {
            $csrfToken = array_key_exists('csrf_form_token', $options) ? (string)$options['csrf_form_token'] : false;
            $this->commerce->csrf->check($this->csrfKey, $csrfToken);
            $generated = $this->handleSubmit($inputOptions);
        } else {
            $generated = $this->generateForm($inputOptions);
        }

        if (
            array_key_exists('_widget', $options) && $options['_widget'] === $this->key
            && !empty($_SERVER['HTTP_X_REQUESTED_WITH'])
            && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest'
        ) {
            if (array_key_exists('_returnData', $options) && $options['_returnData']) {
                $data = [
                    'html' => $generated,
                    'meta' => $this->getMeta(),
                    'record' => $this->record->toArray(),
                ];
                echo json_encode($data);
            } else {
                echo $generated;
            }
            @session_write_close();
            exit();
        }

        return $generated;
    }

    public function validate(array $values)
    {
        // $this->_getFields will set the values on the fields
        $fields = $this->_getFields($values);

        $return = true;

        foreach ($fields as $field) {
            $isValid = $field->runValidationRules();
            if (!$isValid) {
                $return = false;
            }
        }

        return $return;
    }

    public function handleSubmit(array $values)
    {
        // Set the properties first so model-specific fields can load their values
        if (array_key_exists('properties', $values) && is_array($values['properties'])) {
            $this->record->setProperties($values['properties']);
        }

        $fields = $this->_getFields($values);
        foreach ($fields as $field) {
            $name = $field->getName();
            $value = $field->getValue();

            if (method_exists($this->record, 'setFieldValue' . ucfirst($name))) {
                $method = 'setFieldValue' . ucfirst($name);
                $this->record->{$method}($value);
            } elseif (array_key_exists($name, $this->record->_fieldMeta)) {
                // Make sure we don't set literal NULLs because a value doesn't validate if it's empty
                if ($value === null) {
                    $value = isset($this->record->_fieldMeta[$name]['default']) ? $this->record->_fieldMeta[$name]['default'] : '';
                }
                $this->record->set($name, $value);
            }
        }

        $values = $this->handleTranslations($values);

        if (!$this->validate($values)) {
            $values['hasErrors'] = 1;
            return $this->generateForm($values);
        }

        if ($this->record->save()) {
            // Reload the record and fields so we can rebuild the form with updated info
            $this->record = $this->adapter->getObject($this->classKey, $this->record->get('id'));
            $this->_fields = [];
            $values['save_success'] = 1;
            $values = $this->saveTranslations($values);
            $this->afterSave();
            return $this->generateForm($values);
        }
        $values['save_error'] = 1;
        return $this->generateForm($values);
    }

    /**
     * Processes translations that may have been submitted
     * @param array $values
     * @return array
     */
    protected function handleTranslations(array $values): array
    {
        if (!$this->commerce->i18n()->active()) {
            return $values;
        }

        foreach ($values as $field => $value) {
            $primaryValue = '';

            /** @var comSimpleObject $class */
            $class = get_class($this->record);

            foreach ($class::$translatableFields as $translatableField) {
                // Some translatable values may be in an "options field" that holds serialized keys/values.
                // Options fields contain a "." after the main field name e.g. 'rate_provider_options.name'
                // Determine this now so we can handle it below.
                $optionsField = [];
                if (strpos($translatableField, '.') > -1) {
                    $optionsField = explode('.', $translatableField);
                    $translatableField = $optionsField[0];
                }

                // Ignore if this is not a translatable field
                if ($field !== $translatableField) {
                    continue;
                }

                // If this iteration contains an options field, handle differently.
                if (!empty($optionsField)) {
                    $values = array_merge($values, $this->handleOptionTranslations($optionsField, $value));
                    continue;
                }

                // Standard translatable field
                $translations = json_decode($value, true);
                foreach ($translations as $k => $translation) {
                    foreach ($this->translationLangs as $lang) {
                        if ($k === $this->primaryLang) {
                            $primaryValue = $translation;
                        } elseif ($k === $lang) {
                            $values[$field . '_' . $lang] = $translation;
                        }
                    }
                }

                // Overwrite the submitted json with the primary language value.
                $values[$field] = $primaryValue;
                $this->record->set($field, $primaryValue);
            }
        }

        return $values;
    }

    /**
     * @param array $optionsField
     * @param array $value
     * @return array
     */
    protected function handleOptionTranslations(array $optionsField, array $value): array
    {
        $translatableOption = end($optionsField);

        $translations = [];
        foreach ($value as $key => $optionValue) {
            if ($key === $translatableOption) {
                $langs = json_decode($optionValue, true);

                foreach ($langs as $lang => $translation) {
                    if ($lang === $this->primaryLang) {
                        $value[$translatableOption] = $translation;
                        continue;
                    }

                    // Example array key structure: 'rate_provider_options.name_nl'
                    $translations[$optionsField[0] . '.' . $key . '_' . $lang] = $translation;
                }
            }
        }

        // Overwrite the submitted json with the primary language value.
        $translations[$optionsField[0]] = $value;
        $this->record->set($optionsField[0], $value);

        return $translations;
    }

    /**
     * @param array $values
     * @return array
     */
    protected function saveTranslations(array $values): array
    {
        /** @var comSimpleObject $class */
        $class = get_class($this->record);

        foreach ($class::$translatableFields as $field) {
            foreach ($this->translationLangs as $lang) {
                if (array_key_exists($field . '_' . $lang, $values)) {
                    $this->record->setTranslation($field, $lang, $values[$field . '_' . $lang]);
                }
            }
        }

        return $values;
    }

    // phpcs:ignore PSR2.Methods.MethodDeclaration.Underscore
    protected function _getFields($inputOptions, $fresh = false)
    {
        // Grab the in-memory fields if we've got them
        if ($fresh || count($this->_fields) === 0) {
            $this->_fields = $this->getFields($inputOptions);

            // Add csrf token
            array_unshift($this->_fields, new HiddenField($this->commerce, [
                'name' => 'csrf_form_token',
                'value' => $this->commerce->csrf->get($this->csrfKey),
            ]));
        }
        $fields = $this->_fields;

        if ($this->record instanceof comSimpleObject) {
            foreach ($fields as $key => $field) {
                $name = $field->getName();

                /**  @var comSimpleObject $class */
                $class = get_class($this->record);

                // Account for unsaved translation values on translatable fields
                if (array_key_exists($name, $inputOptions) && in_array($name, $class::$translatableFields)) {
                    $translations = $this->record->getTranslations($name);

                    $newTranslations = [];
                    foreach ($translations as $lang => $translation) {
                        if (array_key_exists($name . '_' . $lang, $inputOptions)) {
                            $newTranslations[$lang] = $translation;
                            $newTranslations[$lang]['value'] = $inputOptions[$name . '_' . $lang];
                        }
                    }
                    $field->setTranslations($newTranslations);
                }

                if (array_key_exists($name, $inputOptions)) {
                    $field->setValue($inputOptions[$name]);
                } elseif (array_key_exists($name, $_REQUEST) && $_REQUEST[$name] !== '') {
                    $field->setValue($_REQUEST[$name]);
                } elseif (array_key_exists($name, $this->record->_fieldMeta)) {
                    // Only if the value isn't empty set it
                    $v = $this->record->get($name);
                    if (!empty($v)) {
                        $field->setValue($v);
                    }
                } else {
                    $propertyValue = $this->record->getProperty($name);
                    if ($propertyValue !== null) {
                        $field->setValue($propertyValue);
                    }
                }
            }
        } else {
            $this->adapter->log(1, 'FormWidget ' . get_class($this) . ' is unable of handling record ' . get_class($this->record) . ' as it is not an instance of comSimpleObject.');
        }
        return $fields;
    }

    /**
     * @param $inputOptions
     * @return mixed
     */
    public function generateForm($inputOptions)
    {
        $phs = array_merge($this->getMeta(), [
            'values' => $inputOptions,
            'fields' => $this->_getFields($inputOptions),
            'action' => $this->getFormAction($inputOptions),
            'submitToModal' => $this->submitToModal
        ]);

        return $this->commerce->view()->render('admin/widgets/form.twig', $phs);
    }

    /**
     * @return bool
     */
    public function afterSave()
    {
        return true;
    }

    /**
     * Method that can be used to set default values on new records that get created.
     */
    public function newRecordCreated()
    {
    }
}
