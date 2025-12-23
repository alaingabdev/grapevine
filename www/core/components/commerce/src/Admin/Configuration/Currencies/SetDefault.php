<?php

namespace modmore\Commerce\Admin\Configuration\Currencies;

use modmore\Commerce\Admin\Page;
use MODX\Revolution\modSystemSetting;

class SetDefault extends Page
{
    public $key = 'configuration/currencies/set_default';
    public $title = 'commerce.set_default_currency';
    public static $permissions = ['commerce', 'commerce_config', 'commerce_config_currencies'];

    public function setUp()
    {
        $currencyId = (int)$this->getOption('currency');

        /** @var \comStatus $currencyObj */
        if ($currencyObj = $this->adapter->getObject('comCurrency', $currencyId)) {
            $setting = $this->adapter->getObject('modSystemSetting', ['key' => 'commerce.currency']);
            if ($setting instanceof \modSystemSetting || $setting instanceof modSystemSetting) {
                $setting->set('value', $currencyObj->get('alpha_code'));
                if ($setting->save()) {
                    $setting->xpdo->getCacheManager()->refresh(); // @todo move to adapter?
                    return $this->returnSuccess($this->adapter->lexicon(
                        'commerce.set_default_currency.updated',
                        ['currency' => $currencyObj->get('name')]
                    ));
                }
            }
            return $this->returnError($this->adapter->lexicon('commerce.setting_not_found'));
        }
        return $this->returnError($this->adapter->lexicon('commerce.currency_not_found'));
    }
}
