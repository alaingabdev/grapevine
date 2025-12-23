<?php

namespace modmore\Commerce;

use Commerce;
use comOrderLock;
use comSchedulerTask;
use modX;

final class Maintenance
{
    /**
     * Called through the scheduler to clean up order locks once a minute.
     *
     * @param Commerce $commerce
     * @return void
     */
    public static function releaseOrderLocks(Commerce $commerce): void
    {
        $commerce->modx->removeCollection(comOrderLock::class, ['expires_on:<' => time()]);
    }

    /**
     * Called through the scheduler to remove finished one-off tasks and any errored out
     * repeating tasks after (by default) 30 days.
     *
     * @param Commerce $commerce
     * @return void
     */
    public static function cleanupTasks(Commerce $commerce): void
    {
        $deleteBefore = $commerce->adapter->getOption('commerce.scheduler_delete_tasks_before', null, '', true);
        $deleteBefore = !empty($deleteBefore) ? strtotime($deleteBefore) : null;
        if ($deleteBefore) {
            $count = $commerce->modx->removeCollection(comSchedulerTask::class, [
                'status:IN' => [comSchedulerTask::STATUS_FAILED, comSchedulerTask::STATUS_COMPLETE],
                'at:<' => $deleteBefore
            ]);
            $commerce->adapter->log(modX::LOG_LEVEL_INFO, '[Commerce Scheduler] Cleaned up ' . $count . ' task runs older than ' . date('Y-m-d H:i:s', $deleteBefore));
        }
    }
}
