<?php

namespace modmore\Commerce\Admin\Configuration\Statuses;

use modmore\Commerce\Admin\Sections\SimpleSection;
use modmore\Commerce\Admin\Page;
use modmore\Commerce\Admin\Widgets\TextWidget;
use MODX\Revolution\modSystemSetting;

class SetDraftStatus extends Page
{
    public $key = 'configuration/statuses/set_draft_status';
    public $title = 'commerce.status_set_default_draft';
    public static $permissions = ['commerce', 'commerce_config', 'commerce_config_statuses'];

    public function setUp()
    {
        $section = new SimpleSection($this->commerce, [
            'title' => $this->getTitle(),
        ]);

        $statusId = (int)$this->getOption('status');

        /** @var \comStatus $statusObj */
        if ($statusObj = $this->adapter->getObject('comStatus', ['id' => $statusId, 'removed' => false])) {
            // Make sure this is a status in the new state
            if (!$statusObj->isDraftState()) {
                $section->addWidget((new TextWidget($this->commerce, ['text' => $this->adapter->lexicon('commerce.status_set_default_draft.wrong_state')]))->setUp());
            } else {
                $setting = $this->adapter->getObject('modSystemSetting', ['key' => 'commerce.draft_status']);
                if ($setting instanceof \modSystemSetting || $setting instanceof modSystemSetting) {
                    $setting->set('value', $statusId);
                    if ($setting->save()) {
                        $section->addWidget((new TextWidget(
                            $this->commerce,
                            ['text' => $this->adapter->lexicon(
                                'commerce.status_set_default_draft.updated',
                                ['status' => $statusObj->get('name')]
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

        return $this->returnError($this->adapter->lexicon('commerce.status_not_found'));
    }
}
