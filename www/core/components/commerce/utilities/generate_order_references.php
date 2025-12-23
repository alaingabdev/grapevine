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

$templateString = $commerce->getOption('commerce.order_reference_template', null, '#{{ increment }}');
$yearlyIncrement = $commerce->getBooleanOption('commerce.order_increment_reset_yearly', null, false);
$yearlyIncrementDisplay = $yearlyIncrement ? 'enabled' : 'disabled';
echo "Your order reference template is set to:\n\t{$templateString}\n";
echo "Resetting the order increment yearly is:\n\t{$yearlyIncrementDisplay}\n";

echo "This utility will look at all received orders in the current mode ({$mode}), and (re-)generate the order reference. This resets the increment, so your order numbering may change.\n";

echo "\nAre you sure you want to regenerate your order references? This cannot be undone. Type yes to confirm: ";
$confirmation = trim(fgets(STDIN));
sleep(1);
if (strtolower($confirmation) !== 'yes') {
    echo "Cancelling.\n";
    exit (0);
}

echo "\nWould you like to reset the increments? This will cause order numbers to be counted again. To reset increments, type yes: ";
$confirmation = trim(fgets(STDIN));
sleep(1);
if (strtolower($confirmation) === 'yes') {
    $affected = $modx->updateCollection('comOrder', [
        'reference_incr' => 0,
    ],[
        'test' => $commerce->isTestMode(),
        'reference_incr:!=' => 0
    ]);
    echo "\tReset the increment for {$affected} orders.\n";
}

echo "\nStarting generation...\n";
sleep(1);

$startTime = microtime(true);

$c = $commerce->adapter->newQuery('comOrder');
$c->where([
    'test' => $commerce->isTestMode(),
    'received_on:>' => 0
]);
$c->sortby('received_on', 'ASC');

/** @var comOrder $order */
foreach ($commerce->adapter->getIterator('comOrder', $c) as $order) {
    echo "Order {$order->get('id')} from " . date('Y-m-d H:i', $order->get('received_on')) . ":\n";
    if ($order->get('reference') || $order->get('reference_incr')) {
        echo "\tOld: increment {$order->get('reference_incr')} and reference \"{$order->get('reference')}\"\n";
        // Empty the reference so it is regenerated
        $order->set('reference', '');
    }
    else {
        echo "\tNo current reference\n";
    }

    $order->setReference();
    echo "\tNew: increment {$order->get('reference_incr')} and reference \"{$order->get('reference')}\"\n";
    if (!$order->save()) {
        echo "\tCould not save order object.\n";
    }
}

$processingTime = microtime(true) - $startTime;
echo 'Completed in ' . number_format($processingTime, 2) . "s\n";
