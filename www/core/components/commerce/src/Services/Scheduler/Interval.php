<?php

namespace modmore\Commerce\Services\Scheduler;

use Cron\CronExpression;
use DateTimeImmutable;
use Exception;
use modmore\Commerce\Services\Scheduler\Interfaces\IntervalInterface;

/**
 * Class Interval
 * @package modmore\Commerce\Services\Scheduler
 */
class Interval implements IntervalInterface
{
    /**
     * @var string
     */
    protected $expression;

    /**
     * Interval constructor.
     * @param string $minute
     * @param string $hour
     * @param string $dayOfMonth
     * @param string $month
     * @param string $dayOfWeek
     */
    public function __construct($minute = '*', $hour = '*', $dayOfMonth = '*', $month = '*', $dayOfWeek = '*')
    {
        $this->expression = $minute . ' ' . $hour . ' ' . $dayOfMonth . ' ' . $month . ' ' . $dayOfWeek;
    }

    /**
     * @param $minute
     * @return IntervalInterface
     */
    public static function hourly($minute): IntervalInterface
    {
        return new Interval($minute, '*', '*', '*', '*');
    }

    /**
     * @param $hour
     * @param $minute
     * @return IntervalInterface
     */
    public static function daily($hour, $minute): IntervalInterface
    {
        return new Interval($minute, $hour, '*', '*', '*');
    }

    /**
     * @param $dayOfWeek
     * @param $hour
     * @param $minute
     * @return IntervalInterface
     */
    public static function weekly($dayOfWeek, $hour, $minute): IntervalInterface
    {
        return new Interval($minute, $hour, '*', '*', $dayOfWeek);
    }

    /**
     * @param $dayOfMonth
     * @param $hour
     * @param $minute
     * @return IntervalInterface
     */
    public static function monthly($dayOfMonth, $hour, $minute): IntervalInterface
    {
        return new Interval($minute, $hour, $dayOfMonth, '*', '*');
    }

    /**
     * @param DateTimeImmutable $now
     * @return bool
     */
    public function shouldRun(DateTimeImmutable $now): bool
    {
        $cron = new CronExpression($this->expression);
        if ($cron->isDue($now)) {
            return true;
        }

        return false;
    }

    /**
     * Returns a DateTimeImmutable of the next run
     * @return DateTimeImmutable|null
     * @throws Exception
     */
    public function getNextRunDate(): ?DateTimeImmutable
    {
        $cron = new CronExpression($this->expression);
        return DateTimeImmutable::createFromMutable($cron->getNextRunDate());
    }

    /**
     * Returns a DateTimeImmutable of the previous run
     * @return DateTimeImmutable|null
     * @throws Exception
     */
    public function getPreviousRunDate(): ?DateTimeImmutable
    {
        $cron = new CronExpression($this->expression);
        return DateTimeImmutable::createFromMutable($cron->getPreviousRunDate());
    }
}
