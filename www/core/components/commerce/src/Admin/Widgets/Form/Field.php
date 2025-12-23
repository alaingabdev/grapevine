<?php

namespace modmore\Commerce\Admin\Widgets\Form;

use modmore\commerce\Admin\Widgets\Form\Validation\Rule;

abstract class Field
{
    protected $commerce;
    protected $adapter;
    protected $id;
    protected $name;
    protected $label;
    protected $description;
    protected $value;
    protected $default;
    protected $inputClass;
    protected $i18n;
    protected $isTranslatable = false;
    protected $primaryLang;
    protected $primaryLangIcon;
    /** @var array $translations */
    protected $translations;
    /** @var Rule[] */
    protected $validationRules = [];
    /** @var string[] */
    public $validationErrors = [];
    protected $events = [];

    public function __construct(\Commerce $commerce, array $options = [])
    {
        $this->commerce = $commerce;
        $this->adapter = $commerce->adapter;

        // Set primary language and icon
        $this->i18n = $this->commerce->i18n();
        $this->primaryLang = $this->i18n->getPrimaryLang();
        $this->primaryLangIcon = $this->i18n->getPrimaryLangIcon();

        // Determine if this field is translatable
        if (
            !empty($this->primaryLang) && !empty($options['translations'])
            && !empty($this->adapter->getOption('commerce.translation_langs'))
        ) {
            $this->isTranslatable = true;
        }

        if (array_key_exists('name', $options)) {
            $this->setName($options['name']);
        }
        if (array_key_exists('label', $options)) {
            $this->setLabel($options['label']);
        }
        if (array_key_exists('description', $options)) {
            $this->setDescription($options['description']);
        }
        if (array_key_exists('value', $options)) {
            $this->setValue($options['value']);
        }
        if (array_key_exists('default', $options)) {
            $this->setDefault($options['default']);
        }
        if (array_key_exists('input_class', $options)) {
            $this->setInputClass($options['input_class']);
        }
        if (array_key_exists('translations', $options)) {
            $this->setTranslations($options['translations']);
        }
        if (array_key_exists('validation', $options)) {
            $this->setValidationRules($options['validation']);
        }
        if (array_key_exists('events', $options)) {
            $this->setEvents($options['events']);
        }
    }

    abstract public function isValidValue($value);
    abstract public function getHTML();

    public function setValue($value)
    {
        if ($this->isValidValue($value)) {
            $this->value = (string)$value;
        }
        return $this;
    }

    /**
     * Create an optional id attribute from the field name
     * @param $name
     * @return $this
     */
    public function setId($name)
    {
        // Brackets in the id attribute can cause issues loading Redactor.
        // Here we're replacing the opening brackets with a '-' and removing closing brackets.
        $name = str_replace(['[', ']'], ['-', ''], $name);
        $this->id = (string)$name;
        return $this;
    }

    public function setName($name)
    {
        $this->name = (string)$name;
        $this->setId($name);
        return $this;
    }

    public function setTranslations($translations)
    {
        $this->translations = $translations;
        return $this;
    }

    public function setLabel($label)
    {
        $this->label = (string)$label;
        return $this;
    }

    public function setDescription($description)
    {
        $this->description = (string)$description;
        return $this;
    }

    public function setDefault($default)
    {
        $this->default = (string)$default;
        return $this;
    }

    public function setInputClass($class)
    {
        $this->inputClass = $class;
        return $this;
    }

    public function setEvents(array $events)
    {
        $this->events = $events;
        return $this;
    }

    public function getId()
    {
        return $this->id;
    }

    public function getName()
    {
        return $this->name;
    }

    public function getLabel()
    {
        return $this->label;
    }

    public function getDescription()
    {
        return $this->description;
    }

    public function getValue()
    {
        return $this->value !== null ? $this->value : $this->default;
    }

    public function getDefault()
    {
        return $this->default;
    }

    public function getInputClass()
    {
        return $this->inputClass;
    }

    public function getTranslations()
    {
        return $this->translations;
    }

    public function getPrimaryLang()
    {
        return $this->primaryLang;
    }

    public function getPrimaryLangIcon()
    {
        return $this->primaryLangIcon;
    }

    public function isTranslatable()
    {
        return $this->isTranslatable;
    }

    public function getEvents()
    {
        return $this->events;
    }

    /**
     * @param Rule[] $rules
     * @return $this
     */
    public function setValidationRules(array $rules)
    {
        foreach ($rules as $rule) {
            if ($rule instanceof Rule) {
                $this->validationRules[] = $rule;
            }
        }
        return $this;
    }

    /**
     * @return bool
     */
    public function runValidationRules()
    {
        $success = true;
        foreach ($this->validationRules as $rule) {
            // Validate the primary field value
            $valid = $rule->isValid($this->getValue());
            if (true !== $valid) {
                $success = false;

                $this->validationErrors[] = $this->isTranslatable
                    ? $this->commerce->view()->render(
                        'admin/widgets/messages/invalid_translation.twig',
                        [
                            'icon_code' => $this->primaryLangIcon,
                            'lang_code' => $this->primaryLang,
                            'invalid_msg' => $this->adapter->lexicon($valid),
                        ]
                    )
                    : $valid;
            }

            if ($this->isTranslatable) {
                foreach ($this->translations as $lang => $translation) {
                    // Skip validation on translations, but only if a value was provided. Translations are always
                    // optional, even if the field has a Required validator, because they transparently fall back
                    // to the primary value.
                    if (empty($translation['value'])) {
                        continue;
                    }

                    $valid = $rule->isValid($translation['value']);
                    if ($valid !== true) {
                        $success = false;
                        $this->validationErrors[] = $this->commerce->view()->render(
                            'admin/widgets/messages/invalid_translation.twig',
                            [
                                'icon_code' => $translation['icon'],
                                'lang_code' => $lang,
                                'invalid_msg' => $this->adapter->lexicon($valid),
                            ]
                        );
                    }
                }
            }
        }
        return $success;
    }

    public function getErrors()
    {
        return $this->validationErrors;
    }

    public function hasErrors()
    {
        return count($this->validationErrors) !== 0;
    }
}
