<?php

namespace modmore\Commerce\Services;

use Commerce;

/**
 *
 */
class I18n
{
    public $commerce;
    public $adapter;
    private $primaryLang;
    private $primaryLangIcon;
    private $translationLangs = [];
    private $translationLangsWithIcons = [];

    /**
     * @param Commerce $commerce
     * @return void
     */
    public function __construct(Commerce $commerce)
    {
        $this->commerce = $commerce;
        $this->adapter = $commerce->adapter;
        $this->setPrimaryLang();
        $this->setPrimaryLangIcon();
        $this->setTranslationLangs();
    }

    /**
     * Determines if the multilingual capabilities of Commerce are active.
     * Typically used to avoid unnecessarily checking if field translations exist.
     *
     * @return string|bool On true, the active lang key is returned. Otherwise, false.
     */
    public function active()
    {
        if (
            !empty($this->adapter->getOption('commerce.primary_lang'))
            && !empty($this->adapter->getOption('commerce.translation_langs'))
        ) {
            return $this->adapter->getOption('cultureKey');
        }

        return false;
    }

    /**
     * Sets the primary language code to the service.
     */
    private function setPrimaryLang()
    {
        $primaryLang = $this->adapter->getOption(
            'commerce.primary_lang',
            [],
            $this->adapter->getOption('cultureKey'),
            true
        );

        if ($primaryLang) {
            $this->primaryLang = strpos($primaryLang, ':') > -1
                ? array_map('trim', explode(':', $primaryLang))[0]
                : trim($primaryLang);
        }
    }

    /**
     * Sets the icon code for the primary language.
     */
    private function setPrimaryLangIcon()
    {
        $primaryLang = $this->adapter->getOption('commerce.primary_lang');
        if ($primaryLang) {
            $this->primaryLangIcon = strpos($primaryLang, ':') > -1
                ? array_map('trim', explode(':', $primaryLang))[1]
                : trim($primaryLang);
        }
    }

    /**
     * @return void
     */
    private function setTranslationLangs(): void
    {
        $translationLangs = array_map('trim', explode(',', $this->adapter->getOption('commerce.translation_langs')));
        if (!empty($translationLangs)) {
            foreach ($translationLangs as $lang) {
                $parts = array_map('trim', explode(':', $lang));

                // Ignore language code if it's already set as primary language.
                if ($parts[0] === $this->getPrimaryLang()) {
                    continue;
                }

                // Set just the available language codes.
                $this->translationLangs[] = $parts[0];

                // Include icons with the available languages, indexed by the language codes.
                $this->translationLangsWithIcons[$parts[0]] = [
                    'lang' => $parts[0]
                ];
                if (count($parts) > 1) {
                    $this->translationLangsWithIcons[$parts[0]]['icon'] = $parts[1];
                }
            }
        }
    }

    /**
     * Returns the primary language code from the setting 'commerce.primary_lang'
     *
     * @return mixed
     */
    public function getPrimaryLang()
    {
        return $this->primaryLang;
    }

    /**
     * Returns the primary icon code from the setting 'commerce.primary_lang'
     *
     * @return mixed
     */
    public function getPrimaryLangIcon()
    {
        return $this->primaryLangIcon;
    }

    /**
     * Returns an array of language codes from the setting 'commerce.translation_langs'
     *
     * @param bool $includeIcons
     * @return array
     */
    public function getTranslationLangs(bool $includeIcons = false)
    {
        if ($includeIcons) {
            return $this->translationLangsWithIcons;
        }

        return $this->translationLangs;
    }
}
