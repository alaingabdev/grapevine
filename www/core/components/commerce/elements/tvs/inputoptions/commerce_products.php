<?php
$modx->lexicon->load('commerce:default');
$lang = $modx->lexicon->fetch();
$modx->smarty->assign('_lang',$lang);


$corePath = $modx->getOption('commerce.core_path', null, $modx->getOption('core_path').'components/commerce/');
$commerce = $modx->getService('commerce', 'Commerce', $corePath . 'model/commerce/');
if (!($commerce instanceof Commerce)) {
    $modx->log(modX::LOG_LEVEL_ERROR, '[Commerce] Error loading Commerce service class.');
    return 'Unable to load Commerce service class';
}
$phs = $modx->controller->getPlaceholders();
$phs['product_types'] = $modx->getDescendants('comProduct');
array_unshift($phs['product_types'], 'comProduct');
return $commerce->view()->render('admin/tvs/products/inputoptions.twig', $phs);