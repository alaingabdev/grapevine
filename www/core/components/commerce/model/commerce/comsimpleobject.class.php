<?php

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
class comSimpleObject extends xPDOSimpleObject
{
    public static $visibleType = true;

    /**
     * Settings/configuration options are stored in the config array. Use $this->getConfig() to read a value.
     *
     * @var array
     */
    protected $config = array();

    /**
     * The Commerce object is available here. This can cont
     * @var Commerce $commerce
     */

    public $commerce;
    /**
     * Adapter instance that allows talking to the implementation (i.e. MODX)
     *
     * @var modmore\Commerce\Adapter\AdapterInterface $adapter
     */
    public $adapter;

    /**
     * @var comCurrency
     */
    public $currency;

    /**
     * Fields that can be translated. This should be overridden by derivative classes.
     * @var array
     */
    public static $translatableFields = [];

    /**
     * Automatically loads configuration into the object for easy access.
     *
     * @param xPDO $xpdo
     */
    public function __construct(xPDO &$xpdo)
    {
        parent::__construct($xpdo);
        $this->commerce =& $xpdo->commerce;
        $this->adapter =& $this->commerce->adapter;

        // Set the class_key value always, to make sure it can be identified
        $this->set('class_key', $this->_class);
    }

    /**
     * Overrides xPDOObject.toArray to automatically format values with $this->formatValue.
     *
     * @param string $keyPrefix
     * @param bool $rawValues
     * @param bool $excludeLazy
     * @param bool $includeRelated
     * @return array
     */
    public function toArray($keyPrefix = '', $rawValues = false, $excludeLazy = false, $includeRelated = false)
    {
        // First we let xPDOObject.toArray do the hard work, parsing through all the values.
        $array = parent::toArray($keyPrefix, $rawValues, $excludeLazy, $includeRelated);

        // If rawValues were requested, we halt here. We don't want to format raw values, now do we?
        if ($rawValues) {
            return $array;
        }

        // Include any translatable fields in array output, if i18n is active.
        if ($activeLang = $this->commerce->i18n()->active()) {
            foreach (static::$translatableFields as $tField) {
                if (isset($array[$tField])) {
                    // Include the primary language as a translation
                    $translations = $this->getTranslations($tField, true);
                    foreach ($translations as $lang => $translation) {
                        $array[$tField . '_' . $lang] = $translation['value'] ?? '';

                        // Output the currently active language to placeholders
                        if (
                            $lang === $activeLang
                            && !empty($translation['value'])
                            && $this->commerce->modx->context->key !== 'mgr'
                        ) {
                            $array[$tField] = $translation['value'];
                        }
                    }
                }
            }
        }

        // Loop over each element in the array to see if we need to do additional formatting
        foreach ($array as $prefixedKey => $value) {
            // As the key may be prefixed, we use substr to get rid of that prefix here. That way we have the raw key
            $key = substr($prefixedKey, strlen($keyPrefix));
            // Check the fieldMeta (which comes from the schema) to see if we have meta for this field (we might not if
            // it is a joined field, for example) and if there is a formatter defined.
            if (isset($this->_fieldMeta[$key]) && !empty($this->_fieldMeta[$key]['formatter'])) {
                // We set the key to {originalkey_formatted} with the formatted value
                $array[$prefixedKey . '_formatted'] = $this->formatValue($value, $this->_fieldMeta[$key]['formatter']);
            }
        }
        return $array;
    }

    /**
     * Overrides xPDOObject.get to automatically apply formatters when requested.
     *
     * @param array|string $k
     * @param null $format
     * @param null $formatTemplate
     * @return mixed|string
     */
    public function get($k, $format = null, $formatTemplate = null)
    {
        if (!is_array($k) && substr($k, -strlen('_formatted')) === '_formatted') {
            $key = substr($k, 0, -strlen('_formatted'));
            if (isset($this->_fieldMeta[$key]) && !empty($this->_fieldMeta[$key]['formatter'])) {
                $value = parent::get($key);
                return $this->formatValue($value, $this->_fieldMeta[$key]['formatter']);
            }
        }

        return parent::get($k, $format, $formatTemplate);
    }

    /**
     * @return comCurrency
     */
    public function getCurrency()
    {
        if (!$this->currency) {
            $currency = $this->get('currency');
            $this->currency = $this->commerce->getCurrency($currency);
        }
        if (!$this->currency) {
            // $this->set automatically updates $this->currency.
            $this->set('currency', $this->commerce->currency->get('alpha_code'));
        }
        return $this->currency;
    }

    /**
     * Given a value, and a supported formatter, this will make it look all nice and tidy.
     *
     * @param $value
     * @param $formatter
     * @return string
     */
    public function formatValue($value, $formatter)
    {
        if ($formatter === 'financial') {
            if (!$this->currency && array_key_exists('currency', $this->_fieldMeta)) {
                $currencyCode = $this->get('currency');
                if (!empty($currencyCode)) {
                    $this->currency = $this->commerce->getCurrency($currencyCode);
                }
            }

            if ($this->currency) {
                return $this->currency->format($value);
            }
        }

        return $this->commerce->formatValue($value, $formatter);
    }

    public function set($k, $v = null, $vType = '')
    {
        $rt = parent::set($k, $v, $vType);
        if ($k === 'currency') {
            $this->currency = $this->commerce->getCurrency($v);
        }
        return $rt;
    }

    /*   ____                            _   _
        |  _ \ _ __ ___  _ __   ___ _ __| |_(_) ___  ___
        | |_) | '__/ _ \| '_ \ / _ \ '__| __| |/ _ \/ __|
        |  __/| | | (_) | |_) |  __/ |  | |_| |  __/\__ \
        |_|   |_|  \___/| .__/ \___|_|   \__|_|\___||___/
                        |_|                                 */

    /**
     * Gets an extended property on the object. Use this instead of interacting with the `properties` value directly.
     *
     * @param $key
     * @param null $default
     * @return mixed
     */
    public function getProperty($key, $default = null)
    {
        $properties = $this->getProperties();
        if (isset($properties[$key])) {
            return $properties[$key];
        }
        return $default;
    }

    /**
     * Returns all saved properties
     *
     * @return array
     */
    public function getProperties()
    {
        $properties = $this->get('properties');
        if (!is_array($properties)) {
            $properties = array();
        }
        return $properties;
    }

    /**
     * Sets an extended property on the object. Use this instead of interacting with the `properties` value directly.
     *
     * @param string $key
     * @param null $value
     */
    public function setProperty($key, $value = null)
    {
        $properties = $this->getProperties();
        if (!is_array($properties)) {
            $properties = array();
        }
        $properties[$key] = $value;
        $this->setProperties($properties);
    }

    /**
     * Sets an array of properties on the object. If $merge is true, it will do an array_merge with the current data first
     * and otherwise it will overwrite it completely.
     *
     * @param $properties
     * @param bool $merge
     */
    public function setProperties($properties, $merge = true)
    {
        if ($merge) {
            $properties = array_merge($this->getProperties(), $properties);
        }
        $this->set('properties', $properties);
    }

    /**
     * Unsets the property specified by $key, and returns its value (if any).
     *
     * @param $key
     * @return mixed
     */
    public function unsetProperty($key)
    {
        $properties = $this->getProperties();
        if (array_key_exists($key, $properties)) {
            $value = $properties[$key];
            unset($properties[$key]);
            $this->setProperties($properties, false);
            return $value;
        }
        return null;
    }

    /**
     * Unsets all properties defined in $keys. Returns an array of $key => $oldValue values.
     *
     * @param array $keys
     * @return array
     */
    public function unsetProperties(array $keys = array())
    {
        $values = array();
        foreach ($keys as $key) {
            $values[$key] = $this->unsetProperty($key);
        }
        return $values;
    }

    /**
     * Define model-specific fields that should be added to the create/edit panels for this object.
     *
     * @return \modmore\Commerce\Admin\Widgets\Form\Field[]
     */
    public function getModelFields()
    {
        return [];
    }

    /**
     * Creates a copy of the current object.
     *
     * @param array $options
     * @return bool|comSimpleObject
     */
    public function duplicate(array $options = [])
    {
        $new = $this->adapter->newObject($this->get('class_key'));
        $values = $this->toArray();
        unset($values['id']);
        $new->fromArray($values);

        if ($new->save()) {
            // On save, check for any related translations and duplicate those too.
            $tFields = self::$translatableFields;

            if (empty($tFields)) {
                return $new;
            }

            foreach ($tFields as $tField) {
                $translations = $this->getTranslations($tField);
                if (!empty($translations)) {
                    foreach ($translations as $tValues) {
                        $newTranslation = $this->adapter->newObject(comI18n::class);
                        unset($tValues['id']);
                        $tValues['principal_id'] = $new->get('id');
                        $newTranslation->fromArray($tValues);
                        $newTranslation->save();
                    }
                }
            }

            return $new;
        }
        return false;
    }

    /**
     * Overrides the base xPDO remove() method, and additionally removes any related translations.
     * @inheritDoc
     */
    public function remove(array $ancestors = [])
    {
        $remove = parent::remove($ancestors);

        // If removed, check for translations and remove persistence for those too.
        if ($remove) {
            $tFields = static::$translatableFields;

            if (empty($tFields)) {
                return $remove;
            }

            $c = $this->adapter->newQuery(comI18n::class);
            $c->where([
                'principal' => $this->get('class_key'),
                'principal_id' => $this->get('id'),
                'field:IN' => $tFields
            ]);
            $translations = $this->adapter->getCollection(comI18n::class, $c);
            foreach ($translations as $translation) {
                if (!$translation->remove()) {
                    $this->adapter->log(modX::LOG_LEVEL_ERROR, 'Error removing translation: '
                        . print_r($translation->toArray(), true));
                }
            }
        }

        return $remove;
    }

    /**
     * Allow dumping any comSimpleObject without it running out of memory
     *
     * @return array
     */
    public function __debugInfo()
    {
        return [
            'new' => $this->isNew(),
            'dirty' => $this->_dirty,
            'fields' => $this->toArray(),
            'fieldMeta' => $this->_fieldMeta,
        ];
    }


    /*   _____                    _       _   _
        |_   _| __ __ _ _ __  ___| | __ _| |_(_) ___  _ __  ___
          | || '__/ _` | '_ \/ __| |/ _` | __| |/ _ \| '_ \/ __|
          | || | | (_| | | | \__ \ | (_| | |_| | (_) | | | \__ \
          |_||_|  \__,_|_| |_|___/_|\__,_|\__|_|\___/|_| |_|___/   */


    /**
     * Sets a translation for a field in the specified language.
     *
     * @param string $field
     * @param string $lang
     * @param string $value
     * @return void
     */
    public function setTranslation(string $field, string $lang, string $value): void
    {
        if (!$this->get('id')) {
            return;
        }

        // Don't create a record if a value wasn't provided.
        if (empty($value)) {
            return;
        }

        $props = [
            'principal_id' => $this->get('id'),
            'principal' => $this->get('class_key'),
            'lang' => $lang,
            'field' => $field,
        ];
        $translation = $this->adapter->getObject(comI18n::class, $props);
        if (!$translation) {
            $translation = $this->adapter->newObject(comI18n::class, $props);
        }

        $translation->set('value', $value);

        if (!$translation->save()) {
            $this->adapter->log(xPDO::LOG_LEVEL_ERROR, 'Unable to save translation: '
                . json_encode($props) . ' Value: ' . $value);
        }
    }

    /**
     * Returns a translation for a field in the specified language.
     *
     * @param string $field
     * @param string $lang
     * @return string|null
     */
    public function getTranslation(string $field, string $lang = ''): ?string
    {
        if ($activeLang = $this->commerce->i18n()->active()) {
            if (!$lang) {
                $lang = $activeLang;
            }

            $translation = $this->adapter->getObject(comI18n::class, [
                'principal' => $this->get('class_key'),
                'principal_id' => $this->get('id'),
                'lang' => $lang,
                'field' => $field,
            ]);
            if ($translation) {
                // Return translated value.
                return $translation->get('value');
            }
        }

        // Return primary/untranslated value.
        return $this->get($field);
    }

    /**
     * Returns all translations for a given field.
     *
     * @param string $field
     * @param bool $includePrimary
     * @return array
     */
    public function getTranslations(string $field, bool $includePrimary = false): array
    {
        $i18n = $this->commerce->i18n();
        $langs = $i18n->getTranslationLangs(true);

        $c = $this->adapter->newQuery(comI18n::class);
        $c->where([
            'field' => $field,
            'principal' => $this->get('class_key'),
            'principal_id' => $this->get('id'),
        ]);
        $translations = $this->adapter->getCollection(comI18n::class, $c);

        // Include primary language in the output if it was requested.
        if ($includePrimary && !empty($translations)) {
            $primary = $i18n->getPrimaryLang();
            if ($value = $this->get($field)) {
                $langs[$primary] = [
                    'value' => $value,
                    'lang' => $primary,
                    'principal_id' => $this->get('id'),
                    'principal' => $this->get('class_key'),
                    'field' => $field,
                ];
            }
            $langs[$primary]['icon'] = $i18n->getPrimaryLangIcon();
        }

        foreach ($langs as $lang => $icon) {
            foreach ($translations as $translation) {
                if ($lang === $translation->get('lang')) {
                    $langs[$lang] = $translation->toArray();
                    $langs[$lang]['icon'] = $icon['icon'] ?? '';
                }
            }
        }

        return $langs;
    }

    /**
     * @param xPDOQuery $c
     * @param string|array $fields
     * @param string $lang
     * @param string $principal
     * @param string $alias
     * @return xPDOQuery
     */
    public static function joinTranslation(xPDOQuery $c, $fields, string $lang, string $principal = '', string $alias = 'I18n'): xPDOQuery
    {
        if (!$principal) {
            $principal = $c->getClass();
        }

        $i = 1;
        foreach ((array)$fields as $field) {
            $c->leftJoin(comI18n::class, "{$alias}{$i}", [
                "{$alias}{$i}.principal" => $principal,
                "{$alias}{$i}.field" => $field,
                "{$alias}{$i}.lang" => $lang
            ]);
            $i++;
        }

        return $c;
    }


    /*    ____           _     _
         / ___|__ _  ___| |__ (_)_ __   __ _
        | |   / _` |/ __| '_ \| | '_ \ / _` |
        | |__| (_| | (__| | | | | | | | (_| |
         \____\__,_|\___|_| |_|_|_| |_|\__, |
                                        |___/   */

    /**
     * @var array
     * @deprecated
     */
    protected $cacheOptions = array(
        xPDO::OPT_CACHE_KEY => 'commerce'
    );

    /**
     * @var int
     * @deprecated
     */
    protected $cacheExpiry = 604800; // that's a week

    /**
     * Read stuff from cache. Either the current object, or the specified key/cacheoptions.
     *
     * @param string|bool $key
     * @param array|bool $cacheOptions
     * @return mixed
     * @deprecated Use $adapter->getCacheService() and the PSR-6 compatible pools instead
     */
    public function readCache($key = false, $cacheOptions = false)
    {
        if (!$key) {
            $key = $this->getCacheKey();
        }
        if (!$cacheOptions) {
            $cacheOptions = $this->getCacheOptions();
        }

        $pool = $this->adapter->getCacheService('commerce', $cacheOptions);

        $item = $pool->getItem($key);
        if ($item->isHit()) {
            return $item->get();
        }
        return null;
    }

    /**
     * Writes the passed data to cache. Without the last 3 options, it will write to the cache for the current object.
     * Otherwise, it can write to anything else.
     *
     * @param $data
     * @param string|bool $cacheKey
     * @param int|bool $cacheExpiry
     * @param array|bool $cacheOptions
     * @deprecated Use $adapter->getCacheService() and the PSR-6 compatible pools instead
     */
    public function writeCache($data, $cacheKey = false, $cacheExpiry = false, $cacheOptions = false)
    {
        if (!$cacheKey) {
            $cacheKey = $this->getCacheKey();
        }
        if ($cacheExpiry === false) {
            $cacheExpiry = $this->getCacheExpiry();
        }
        if (!$cacheOptions) {
            $cacheOptions = $this->getCacheOptions();
        }

        $pool = $this->adapter->getCacheService('commerce', $cacheOptions);

        $item = $pool->getItem($cacheKey);
        $item->set($data);
        $item->expiresAfter($cacheExpiry);
        if (!$pool->save($item)) {
            $this->adapter->log(1, '[Commerce] Error writing cache file ' . $cacheKey . ' with options ' . print_r($cacheOptions, true));
        }
    }

    /**
     * Grabs - or generates - the cache key for this specific cart.
     *
     * @return mixed|string
     */
    public function getCacheKey()
    {
        return $this->get('id');
    }

    /**
     * Grabs the cache options for this type of object. May be shared with other objects too!
     *
     * @return array
     */
    public function getCacheOptions()
    {
        return $this->cacheOptions;
    }

    /**
     * Gets the cache expiration time.
     *
     * @return int
     */
    public function getCacheExpiry()
    {
        return $this->cacheExpiry;
    }

    /**
     * Prepares the object to be written to cache. Basically turns the object into an array.
     *
     * @return array
     * @deprecated
     */
    protected function prepareForCache()
    {
        $array = $this->toArray('', true);
        return $array;
    }

    /**
     * Takes in an array of cached objects, and restores it to actual objects.
     *
     * @param array $cached
     * @return array
     * @deprecated
     */
    protected function restoreCollectionFromCache(array $cached = array())
    {
        $collection = array();

        foreach ($cached as $values) {
            $collection[$values['id']] = $this->restoreObjectFromCache($values);
        }

        return $collection;
    }

    /**
     * Given the fields and values for a comSimpleObject extended object, this turns it into an actual
     * object again.
     *
     * @param array $values
     * @return comSimpleObject
     * @deprecated
     */
    protected function restoreObjectFromCache(array $values)
    {
        $object = $this->adapter->newObject($values['class_key']);
        $object->fromArray($values, '', true, true);
        $object->_dirty = array();
        $object->_new = false;
        return $object;
    }
}
