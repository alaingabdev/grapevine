<?php

if (PHP_SAPI !== 'cli') {
    http_response_code(400);
    echo 'This script is meant to be run from the command line.';
    exit(1);
}

ini_set('display_errors', 1);
error_reporting(E_WARNING);

$coreConfig = dirname(dirname(dirname(dirname(__DIR__)))) . '/config.core.php';
if (!file_exists($coreConfig)) {
    echo "[error] Can't locate the config.core.php file\n";
    exit(1);
}
require_once $coreConfig;
require_once MODX_CORE_PATH . 'model/modx/modx.class.php';
$modx = new modX();
$modx->initialize('web');
$modx->getService('error','error.modError', '', '');

// Instantiate the Commerce class
$path = $modx->getOption('commerce.core_path', null, MODX_CORE_PATH . 'components/commerce/') . 'model/commerce/';
$mode = $modx->getOption('commerce.mode');
$params = ['mode' => $mode];
/** @var Commerce|null $commerce */
$commerce = $modx->getService('commerce', 'Commerce', $path, $params);
if (!($commerce instanceof Commerce)) {
    echo "[error] Can't load the Commerce service\n";
    exit(1);
}

echo "This utility will recreate PDF invoices for invoices (in {$mode} mode) that no longer exist. To determine which invoices to regenerate, delete the appropriate files in core/export/invoices/ before running this utility.\n";

echo "\nAre you sure you want to regenerate invoices now? Type yes to confirm: ";
$confirmation = trim(fgets(STDIN));
sleep(1);
if (strtolower($confirmation) !== 'yes') {
    echo "Cancelling.\n";
    exit (0);
}

echo "\nStarting generation...\n";
sleep(1);

$startTime = microtime(true);

$c = $commerce->adapter->newQuery('comInvoice');
$c->where([
    'test' => $commerce->isTestMode(),
]);
$c->sortby('created_on', 'DESC');

$i = 0;
/** @var comInvoice $invoice */
foreach ($commerce->adapter->getIterator('comInvoice', $c) as $invoice) {
    echo "Invoice {$invoice->get('reference')} ({$invoice->get('id')}) from " . date('Y-m-d H:i', $invoice->get('created_on')) . ": ";

    // Make sure context-specific templates can be used
    $commerce->setWorkingContext($invoice->get('context'));

    // Generate it
    $path = $invoice->getPDFPath();
    if ($path === false) {
        echo "failed generating invoice\n";
    }
    else {
        echo str_replace(MODX_CORE_PATH . 'export/invoices/', '', $path) . "\n";
    }

    // Minor delay to not hog server resources
    usleep(2000);
    $i++;
}

$processingTime = microtime(true) - $startTime;
echo "Completed {$i} invoices in " . number_format($processingTime, 2) . "s\n";
