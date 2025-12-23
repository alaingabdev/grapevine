<?php

namespace modmore\Commerce\Admin\Widgets;

use modmore\Commerce\Reports\Formatters\Csv;
use modmore\Commerce\Reports\Formatters\HtmlTable;
use modmore\Commerce\Reports\Formatters\Json;
use modmore\Commerce\Reports\Formatters\Xls;
use modmore\Commerce\Reports\Formatters\Xlsx;
use modmore\Commerce\Reports\Formatters\Xml;
use modmore\Commerce\Reports\ReportInterface;

class ReportWidget extends Widget
{
    public $key = '';
    public $title = '';
    /** @var ReportInterface */
    protected $report;

    public function generate(array $options = [])
    {
        $this->report = $this->getOption('report');
        if (!$this->report instanceof ReportInterface) {
            return 'No report instance provided.';
        }


        $values = [];
        if (array_key_exists('_widget', $options) && $options['_widget'] === $this->key) {
            $values = array_merge($values, $options);
        }

        if (array_key_exists('_handleSubmit', $values) && array_key_exists('_widget', $values) && $values['_widget'] === $this->key) {
            $this->report->setOptions($values);

            // Display the chart if that's requested
            if (array_key_exists('view_chart', $values)) {
                $requestedChart = $values['view_chart'];
                $charts = $this->report->getAvailableCharts();
                if (array_key_exists($requestedChart, $charts)) {
                    $chart = $charts[$requestedChart];
                    $headers = $this->report->getDataHeaders();
                    $rows = $this->report->getDataRows();
                    $chart->setData($headers, $rows);

                    $chartWidget = new ChartWidget($this->commerce, [
                        'chart' => $chart
                    ]);
                    $chartWidget->key = 'chart-' . $requestedChart;
                    $chartWidget->title = $chart->getTitle();

                    $generated = $chartWidget->generate($values);

                    // Output directly if requested with ajax
                    if (
                        !empty($_SERVER['HTTP_X_REQUESTED_WITH'])
                        && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest'
                    ) {
                        echo $generated;
                        @session_write_close();
                        exit();
                    }
                    // Output as placeholder if normal request
                    $options['generated_chart'] = $generated;
                }
            }
            // If we're not showing a chart, generate a report to download
            else {
                return $this->generateReport($values);
            }
        }

        // Display the report
        $options = array_merge($this->getOptions(), $this->getMeta(), $options);
        $options['title'] = $this->report->getName();
        $options['description'] = $this->report->getDescription();
        $options['action'] = $this->getOption('action');
        $options['fields'] = $this->report->getOptions();


        // Prepare chart options for display
        $options['charts'] = [];
        $availableCharts = $this->report->getAvailableCharts();
        foreach ($availableCharts as $key => $chart) {
            $options['charts'][] = [
                'key' => $key,
                'title' => $chart->getTitle(),
                'type' => $chart->getType(),
                'icon' => $chart->getIcon(),
            ];
        }

        return $this->commerce->view()->render('admin/widgets/report.twig', $options);
    }

    public function generateReport($values)
    {
        $headers = $this->report->getDataHeaders();
        $rows = $this->report->getDataRows();
        $format = array_key_exists('format', $values) ? strtolower($values['format']) : 'csv';
        $contentType = null;
        switch ($format) {
            case 'csv':
                $prepared = new Csv($this->commerce, $headers, $rows);
                $filename = $this->_filename('csv');
                $contentType = 'text/csv';
                break;

            case 'xml':
                $prepared = new Xml($this->commerce, $headers, $rows);
                $filename = $this->_filename('xml');
                $contentType = 'application/xml';
                break;

            case 'json':
                $prepared = new Json($this->commerce, $headers, $rows);
                $filename = $this->_filename('json');
                $contentType = 'application/json';
                break;

            case 'xls':
                $prepared = new Xls($this->commerce, $headers, $rows);
                $filename = $this->_filename('xls');
                $contentType = 'application/vnd.ms-excel';
                break;

            case 'xlsx':
                $prepared = new Xlsx($this->commerce, $headers, $rows);
                $filename = $this->_filename('xlsx');
                $contentType = 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet';
                break;

            case 'html':
                $prepared = new HtmlTable($this->commerce, $headers, $rows);
                $filename = $this->_filename('html');
                $contentType = 'text/html';
                break;

            default:
                echo 'Could not generate report; unsupported format.';
                @session_write_close();
                exit();
        }

        $report = $prepared->output();

        header('Content-Disposition: attachment; filename=' . $filename);
        header('Content-Length: ' . strlen($report));
        if ($contentType !== null) {
            header('Content-Type: ' . $contentType);
        }

        echo $report;

        @session_write_close();
        exit();
    }

    // phpcs:ignore PSR2.Methods.MethodDeclaration.Underscore
    public function _filename($extension)
    {
        $name = $this->report->getName();
        $name = strtolower($name);
        $name = str_replace(' ', '-', $name);
        $name = preg_replace('/[^A-Za-z0-9\-]/', '', $name);
        $name .= '-' . date('Y-m-d');
        return $name . '.' . $extension;
    }
}
