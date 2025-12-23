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


echo "\nWould you like to wipe the price index first? If so, type yes: ";
$confirmation = trim(fgets(STDIN));
sleep(1);
if (strtolower($confirmation) === 'yes') {
    $commerce->modx->removeCollection('comProductPriceIndex', []);
}

/** @var comProduct $product */
foreach ($commerce->adapter->getIterator('comProduct', ['removed' => false]) as $product) {
    echo "Processing product #{$product->get('id')} ({$product->get('sku')})..\n";
    $product->updatePriceIndex();
}
