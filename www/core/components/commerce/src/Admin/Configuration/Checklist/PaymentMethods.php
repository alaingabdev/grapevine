<?php

namespace modmore\Commerce\Admin\Configuration\Checklist;

class PaymentMethods extends Check
{
    protected $title = 'commerce.checklist.payment_methods';
    /**
     * Runs the check. This should update $this->title/message/status appropriately.
     *
     * @return void
     */
    public function run()
    {
        if ($this->adapter->getCount('comPaymentMethod', ['enabled_in_live' => true]) < 1) {
            $this->status = 'error';
            $this->message = 'commerce.checklist.payment_methods_failed';
        }
    }

    public function isRequiredForLive()
    {
        return true;
    }
}
