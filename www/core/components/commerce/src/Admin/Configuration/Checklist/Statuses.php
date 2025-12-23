<?php

namespace modmore\Commerce\Admin\Configuration\Checklist;

class Statuses extends Check
{
    protected $title = 'commerce.checklist.statuses';
    /**
     * Runs the check. This should update $this->title/message/status appropriately.
     *
     * @return void
     */
    public function run()
    {
        if ($this->adapter->getCount('comStatus', ['removed' => false]) < 1) {
            $this->status = 'error';
            $this->message = 'commerce.checklist.statuses_failed';
            return;
        }

        $draftStatusId = (int)$this->commerce->getOption('commerce.draft_status');
        if (!$draftStatus = $this->adapter->getObject('comStatus', ['id' => $draftStatusId, 'state' => \comStatus::STATE_DRAFT, 'removed' => false])) {
            $this->status = 'error';
            $this->message = 'commerce.checklist.statuses_draft_failed';
            return;
        }

        $paidStatusChangeId = (int)$this->commerce->getOption('commerce.paid_status_change');
        if (!$paidStatusChange = $this->adapter->getObject('comStatusChange', ['id' => $paidStatusChangeId, 'source' => $draftStatusId])) {
            $this->status = 'error';
            $this->message = 'commerce.checklist.statuses_paid_change_failed';
            return;
        }

        $targetStatusId = $paidStatusChange->get('target');
        $targetStatus = $this->adapter->getObject('comStatus', ['id' => $targetStatusId, 'state' => \comStatus::STATE_PROCESSING, 'removed' => false]);
        if (!$targetStatus) {
            $this->status = 'error';
            $this->message = 'commerce.checklist.statuses_paid_status_failed';
            return;
        }
    }

    public function isRequiredForLive()
    {
        return true;
    }
}
