<?php

namespace modmore\Commerce\Services\Scheduler\Interfaces;

use DateTimeImmutable;

/**
 * Interface IntervalInterface
 * @package modmore\Commerce\Services\Scheduler\Interfaces
 */
interface IntervalInterface
{
    /**
     * @param DateTimeImmutable $now
     * @return bool
     */
    public function shouldRun(DateTimeImmutable $now): bool;

    /**
     * @return DateTimeImmutable|null
     */
    public function getNextRunDate(): ?DateTimeImmutable;
}
