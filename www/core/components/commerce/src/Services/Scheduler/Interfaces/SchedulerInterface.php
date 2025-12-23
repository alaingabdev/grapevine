<?php

namespace modmore\Commerce\Services\Scheduler\Interfaces;

use DateTimeImmutable;
use modmore\Commerce\Services\Scheduler\Handler;
use modmore\Commerce\Services\Scheduler\Interval;

interface SchedulerInterface
{
    /**
     * Run a specified callback at the provided time, or as soon as possible if no time is provided.
     *
     * The recommended way to use is to provide either `Class::function` or `[Class, 'functionName']`.
     * Keep in mind that typical Scheduler implementations will run the task at a later time, in a different process.
     * So do not rely on global state or variables.
     *
     * Typically called when a certain action requires a longer action to be processed.
     *
     * The callback will receive the Commerce instance as first parameter, and the provided $data array as second parameter.
     *
     * @param callable $callback
     * @param array $data
     * @param DateTimeImmutable|null $at
     */
    public function run(callable $callback, array $data = [], DateTimeImmutable $at = null): void;

    /**
     * Repeat the provided callback automatically every so often. Provide an instance of an Interval to describe
     * how often that is. Short-hands are available like Interval::nightly().
     *
     * Typically called from a Module class in the initialize() method.
     *
     * The callback will receive the Commerce instance as first parameter, and the provided $data array as second parameter.
     *
     * @param callable $callback
     * @param Interval $interval
     */
    public function repeat(callable $callback, IntervalInterface $interval): void;

    /**
     * Return an array of tasks that ought to run at the provided time.
     *
     * This will be called by the {@see Handler}, which will then run the appropriate callbacks.
     *
     * @param DateTimeImmutable $now
     * @return array
     */
    public function fetch(DateTimeImmutable $now): array;

    /**
     * Return a boolean true/false indicating if the scheduler is currently available. Callers may use this to
     * choose between running a task asynchronously only if the scheduler is operational.
     *
     * @return bool
     */
    public function isAvailable(): bool;
}
