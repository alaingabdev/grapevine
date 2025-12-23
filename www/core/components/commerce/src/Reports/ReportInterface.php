<?php

namespace modmore\Commerce\Reports;

use modmore\Commerce\Admin\Widgets\Form\Field;
use modmore\Commerce\Reports\Charts\BaseChart;

interface ReportInterface
{
    public function __construct(\Commerce $commerce);

    /**
     * The name of the Report. Shown in the merchant dashboard.
     *
     * @return string
     */
    public function getName();

    /**
     * A brief description of the report. Shown in the merchant dashboard.
     *
     * @return string
     */
    public function getDescription();

    /**
     * A definition of options for the report, provided as Form widget Field objects.
     *
     * @return Field[]
     */
    public function getOptions();

    public function setOptions(array $options);
    public function getOption($key, $default = null);

    public function getDataRows();
    public function getDataHeaders();

    /**
     * Return the name of the group this report should be categorized in.
     *
     * @return string
     */
    public function getGroup();

    /**
     * Returns an array of charts based on the report data.
     *
     * @return BaseChart[]
     */
    public function getAvailableCharts();
}
