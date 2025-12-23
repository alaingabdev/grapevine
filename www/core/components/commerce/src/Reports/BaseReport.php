<?php

namespace modmore\Commerce\Reports;

abstract class BaseReport implements ReportInterface
{
    /** @var \Commerce  */
    protected $commerce;
    /** @var \modmore\Commerce\Adapter\AdapterInterface|\modmore\Commerce\Adapter\Revolution  */
    protected $adapter;

    protected $options = array();

    public function __construct(\Commerce $commerce)
    {
        $this->commerce = $commerce;
        $this->adapter = $commerce->adapter;
    }

    abstract public function getName();
    abstract public function getDescription();
    abstract public function getOptions();
    abstract public function getDataHeaders();
    abstract public function getDataRows();
    abstract public function getGroup();

    public function setOptions(array $options)
    {
        $this->options = array_merge($this->options, $options);
    }

    public function getOption($key, $default = null)
    {
        if (array_key_exists($key, $this->options)) {
            return $this->options[$key];
        }
        return $default;
    }


    /**
     * Applies the period filter to an integer (unixtime) field.
     *
     * @param \xPDOQuery $c
     * @param string $period
     * @param string $field
     */
    public function applyPeriodFilter(\xPDOQuery $c, $period, $field)
    {
        switch ($period) {
            case '1y':
                $c->where([$field . ':>' => strtotime('-1 year')]);
                break;
            case '6m':
                $c->where([$field . ':>' => strtotime('-6 months')]);
                break;
            case '3m':
                $c->where([$field . ':>' => strtotime('-3 months')]);
                break;
            case '1m':
                $c->where([$field . ':>' => strtotime('-1 month')]);
                break;
            case '1w':
                $c->where([$field . ':>' => strtotime('-1 week')]);
                break;
            case '3d':
                $c->where([$field . ':>' => strtotime('-72 hours')]);
                break;
            case '1d':
                $c->where([$field . ':>' => strtotime('-24 hours')]);
                break;
        }
    }


    /**
     * Applies a from-until date filter on the specified $field. This requires
     *
     * @param \xPDOQuery $c
     * @param string $field
     */
    public function applyFromUntilFilter(\xPDOQuery $c, $field)
    {
        // Add the date from to the query by filtering on the order created date
        $from = false;
        $fromVal = $this->getOption('period_from', '');
        if ($fromVal !== '') {
            $from = strtotime($fromVal . ' 00:00:00');
        }
        if ($from !== false) {
            $c->where([
                $field . ':>=' => $from,
            ]);
        }

        // Add the date until to the query, again based on order created date
        $until = false;
        $untilVal = $this->getOption('period_until', '');
        if ($untilVal !== '') {
            $until = strtotime($untilVal . ' 23:59:59');
        }
        if ($until !== false) {
            $c->where([
                $field . ':<=' => $until
            ]);
        }
    }
}
