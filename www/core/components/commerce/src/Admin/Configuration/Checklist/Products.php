<?php

namespace modmore\Commerce\Admin\Configuration\Checklist;

class Products extends Check
{
    protected $title = 'commerce.checklist.products';
    /**
     * Runs the check. This should update $this->title/message/status appropriately.
     *
     * @return void
     */
    public function run()
    {
        if ($this->adapter->getCount('comProduct', ['removed' => false]) < 1) {
            $this->status = 'error';
            $this->message = 'commerce.checklist.products_failed';
        }
    }

    public function isRequiredForLive()
    {
        return true;
    }
}
