<?php

namespace modmore\Commerce\Admin\Configuration\Checklist;

use modmore\Commerce\Admin\Configuration\Checklist;
use modmore\Commerce\Admin\Sections\SimpleSection;
use modmore\Commerce\Admin\Page;

class SetMode extends Page
{
    public $key = 'configuration/checklist/set_mode';
    public $title = 'commerce.set_mode';

    public function setUp()
    {
        // Validate the mode
        $mode = (string)$this->getOption('mode', 'live');
        if (!in_array($mode, [\Commerce::MODE_TEST, \Commerce::MODE_LIVE, \Commerce::MODE_DISABLED], true)) {
            return $this->returnError('Invalid mode');
        }
        $this->title = 'commerce.set_to_' . $mode;
        if ($mode === 'live') {
            $checklist = new Checklist($this->commerce);
            $checklist->runChecks();
            $launchable = $checklist->getOption('launchable');
            if (!$launchable) {
                return $this->returnError($this->adapter->lexicon('commerce.not_ready_to_launch'));
            }
        }

        $setting = $this->adapter->getObject('modSystemSetting', ['key' => 'commerce.mode']);
        if (!$setting) {
            return $this->returnError($this->adapter->lexicon('commerce.setting_not_found'));
        }

        $setting->set('value', $mode);
        if (!$setting->save()) {
            return $this->returnError($this->adapter->lexicon('commerce.setting_not_found'));
        }
        $setting->xpdo->getCacheManager()->refresh(); // @todo move to adapter?

        return $this->returnSuccess($this->adapter->lexicon('commerce.set_to_' . $mode . '.success'));
    }
}
