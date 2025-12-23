<?php
use modmore\Commerce\Services\Scheduler\Handler;

define('MODX_REQP',false);
$_REQUEST['ctx'] = 'web';

require_once dirname(__DIR__, 3) . '/config.core.php';
require_once MODX_CORE_PATH . 'config/' . MODX_CONFIG_KEY . '.inc.php';
require_once MODX_CONNECTORS_PATH . 'index.php';

$corePath = $modx->getOption('commerce.core_path', null, $modx->getOption('core_path') . 'components/commerce/');
require_once $corePath . 'model/commerce/commerce.class.php';
$mode = $modx->getOption('commerce.mode', null, Commerce::MODE_TEST);
$commerce = new Commerce($modx, [
    'mode' => $mode
]);

$modx->lexicon->load('commerce:default');

$handler = new Handler($commerce);
$handler->handle();

@session_write_close();
exit();