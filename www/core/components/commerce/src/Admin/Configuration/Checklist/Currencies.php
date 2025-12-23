<?php

namespace modmore\Commerce\Admin\Configuration\Checklist;

final class Currencies extends Check
{
    protected $title = 'commerce.checklist.currencies';
    /**
     * Runs the check. This should update $this->title/message/status appropriately.
     *
     * @return void
     */
    public function run()
    {
        if ($this->adapter->getCount('comCurrency') < 1) {
            $this->status = 'error';
            $this->message = 'commerce.checklist.no_currencies';
            return;
        }
        if ($this->adapter->getCount('comCurrency', ['active' => true]) < 1) {
            $this->status = 'error';
            $this->message = 'commerce.checklist.no_active_currencies';
            return;
        }

        $default = $this->adapter->getOption('commerce.currency');
        if (empty($default) || !$this->adapter->getObject('comCurrency', ['alpha_code' => $default])) {
            $this->status = 'error';
            $this->message = $this->adapter->lexicon('commerce.checklist.default_currency_invalid', [
                'currency' => htmlentities($default, ENT_QUOTES, 'UTF-8'),
            ]);
            return;
        }

        foreach ($this->adapter->getIterator('modContextSetting', ['key' => 'commerce.currency']) as $ctxSetting) {
            $alpha = $ctxSetting->get('value');
            if (empty($alpha) || !$this->adapter->getObject('comCurrency', ['alpha_code' => $alpha])) {
                $this->status = 'error';
                $this->message = $this->adapter->lexicon('commerce.checklist.context_currency_invalid', [
                    'context' => $ctxSetting->get('context_key'),
                    'currency' => htmlentities($alpha, ENT_QUOTES, 'UTF-8'),
                ]);
                return;
            }
        }
    }

    public function isRequiredForLive()
    {
        return true;
    }
}
