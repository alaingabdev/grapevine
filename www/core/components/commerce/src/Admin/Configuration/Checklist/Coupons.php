<?php

namespace modmore\Commerce\Admin\Configuration\Checklist;

class Coupons extends Check
{
    protected $title = 'commerce.checklist.coupons';
    /**
     * Runs the check. This should update $this->title/message/status appropriately.
     *
     * @return void
     */
    public function run()
    {
        if ($this->adapter->getCount('comCoupon', ['active' => true, 'removed' => false]) < 1) {
            $this->status = 'warning';
            $this->message = 'commerce.checklist.coupons_failed';
        }
    }

    public function isRequiredForLive()
    {
        return false;
    }
}
