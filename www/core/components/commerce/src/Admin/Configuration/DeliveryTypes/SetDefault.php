<?php

namespace modmore\Commerce\Admin\Configuration\DeliveryTypes;

use modmore\Commerce\Admin\Page;
use MODX\Revolution\modSystemSetting;

class SetDefault extends Page
{
    public $key = 'configuration/delivery_types/set_default';
    public $title = 'commerce.set_default_delivery_type';
    public static $permissions = ['commerce', 'commerce_config', 'commerce_config_delivery_types'];

    public function setUp()
    {
        $deliveryTypeId = (int)$this->getOption('delivery_type');

        /** @var \comDeliveryType $deliveryTypeObj */
        if (
            $deliveryTypeObj = $this->adapter->getObject('comDeliveryType', [
            'id' => $deliveryTypeId,
            'removed' => false
            ])
        ) {
            $setting = $this->adapter->getObject('modSystemSetting', ['key' => 'commerce.default_delivery_type']);
            if ($setting instanceof \modSystemSetting || $setting instanceof modSystemSetting) {
                $setting->set('value', $deliveryTypeObj->get('id'));
                if ($setting->save()) {
                    $setting->xpdo->getCacheManager()->refresh(); // @todo move to adapter?
                    return $this->returnSuccess($this->adapter->lexicon(
                        'commerce.set_default_delivery_type.updated',
                        ['delivery_type' => $deliveryTypeObj->get('name')]
                    ));
                }
            }
            return $this->returnError($this->adapter->lexicon('commerce.setting_not_found'));
        }
        return $this->returnError($this->adapter->lexicon('commerce.delivery_type_not_found'));
    }
}
