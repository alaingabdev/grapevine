<?php

namespace modmore\Commerce\Admin\Configuration\Statuses;

use modmore\Commerce\Admin\Sections\SimpleSection;
use modmore\Commerce\Admin\Page;
use modmore\Commerce\Admin\Widgets\TextWidget;
use MODX\Revolution\modSystemSetting;

class SetPaidChange extends Page
{
    public $key = 'configuration/statuses/set_paid_change';
    public $title = 'commerce.set_paid_change';
    public static $permissions = ['commerce', 'commerce_config', 'commerce_config_statuses'];

    public function setUp()
    {
        $section = new SimpleSection($this->commerce, [
            'title' => $this->getTitle(),
        ]);

        $changeId = (int)$this->getOption('change');

        /** @var \comStatus $statusObj */
        if ($changeObj = $this->adapter->getObject('comStatusChange', $changeId)) {
            // Make sure this is a status in the new state
            if ($changeObj->get('source') !== (int)$this->commerce->getOption('commerce.draft_status')) {
                $section->addWidget((new TextWidget($this->commerce, ['text' => $this->adapter->lexicon('commerce.set_paid_change.wrong_source')]))->setUp());
            } else {
                $setting = $this->adapter->getObject('modSystemSetting', ['key' => 'commerce.paid_status_change']);
                if ($setting instanceof \modSystemSetting || $setting instanceof modSystemSetting) {
                    $setting->set('value', $changeId);
                    if ($setting->save()) {
                        $section->addWidget((new TextWidget(
                            $this->commerce,
                            ['text' => $this->adapter->lexicon(
                                'commerce.set_paid_change.updated',
                                ['change' => $changeObj->get('name')]
                            )]
                        ))->setUp());
                        $setting->xpdo->getCacheManager()->refresh(); // @todo move to adapter?
                    }
                } else {
                    $section->addWidget((new TextWidget($this->commerce, ['text' => $this->adapter->lexicon('commerce.setting_not_found')]))->setUp());
                }
            }
            $this->addSection($section);
            return $this;
        }

        return $this->returnError($this->adapter->lexicon('commerce.item_not_found'));
    }
}
