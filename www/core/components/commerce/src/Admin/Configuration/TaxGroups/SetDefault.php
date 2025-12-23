<?php

namespace modmore\Commerce\Admin\Configuration\TaxGroups;

use modmore\Commerce\Admin\Page;
use MODX\Revolution\modSystemSetting;

class SetDefault extends Page
{
    public $key = 'configuration/tax_groups/set_default';
    public $title = 'commerce.set_default_tax_group';
    public static $permissions = ['commerce', 'commerce_config', 'commerce_config_tax_groups'];

    public function setUp()
    {
        $taxGroupId = (int)$this->getOption('tax_group');

        /** @var \comTaxGroup $taxGroup */
        if ($taxGroup = $this->adapter->getObject('comTaxGroup', $taxGroupId)) {
            $setting = $this->adapter->getObject('modSystemSetting', ['key' => 'commerce.default_tax_group']);
            if ($setting instanceof \modSystemSetting || $setting instanceof modSystemSetting) {
                $setting->set('value', $taxGroup->get('id'));
                if ($setting->save()) {
                    $setting->xpdo->getCacheManager()->refresh(); // @todo move to adapter?
                    return $this->returnSuccess($this->adapter->lexicon(
                        'commerce.set_default_tax_group.updated',
                        ['tax_group' => $taxGroup->get('name')]
                    ));
                }
            }
            return $this->returnError($this->adapter->lexicon('commerce.setting_not_found'));
        }
        return $this->returnError($this->adapter->lexicon('commerce.tax_group_not_found'));
    }
}
