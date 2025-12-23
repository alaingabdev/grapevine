<?php

namespace modmore\Commerce\Admin\Order;

class SetStatus extends Overview
{
    public $key = 'order/messages/set_status';
    public $title = 'commerce.statuschange';
    public static $permissions = ['commerce', 'commerce_order', 'commerce_order_change_status'];

    public function setUp()
    {
        $changeId = (int)$this->getOption('id', 0);

        $this->commerce->setWorkingContext($this->order->get('context'), true);
        $status = $this->order->getStatus();
        if ($status && $availableChanges = $status->getAvailableChanges()) {
            foreach ($availableChanges as $change) {
                if ($change->get('id') === $changeId) {
                    return $this->handle($status, $change);
                }
            }
        }
        $this->commerce->switchLanguage($this->adapter->getOption('manager_language'));

        return $this->returnError($this->adapter->lexicon('commerce.statuschange.notavailable'));
    }

    public function handle(\comStatus $status, \comStatusChange $change)
    {
        if ($change->processChange($this->order)) {
            return $this->returnSuccess($this->adapter->lexicon('commerce.status_changed', [
                'from' => $status->get('name'),
                'to' => $change->getTargetStatus()->get('name'),
            ]));
        } else {
            return $this->returnError($this->adapter->lexicon('commerce.status_not_changed_error'));
        }
    }
}
