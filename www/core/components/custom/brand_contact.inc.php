<?php
$doc = $modx->getObject('modResource', $modx->resource->get('id'));

$BrandContactTitle = $doc->getTVValue('BrandContactTitle');
$BrandContactSubTitle = $doc->getTVValue('BrandContactSubTitle');
$BrandContactSubTitle = $doc->getTVValue('BrandContactSubTitle');


if($doc->getTVValue('BrandLogo')){
echo'<img src="'.$doc->getTVValue('BrandLogo').'" alt="'.$doc->get('pagetitle').'" class="img-fluid- g-pb-10" style="width:70%" />';
}

echo'<h2 class="h5 g-color-gray-dark-v2 g-font-weight-600">'.$BrandContactTitle.'</h2>';
 
if($doc->getTVValue('BrandContactSubTitle')){ 
echo'<div class="g-color-gray-dark-v4 g-font-size-16 g-mb-10">'.nl2br($doc->getTVValue('BrandContactSubTitle')).'</div>';
}
  
if($doc->getTVValue('BrandContactPhone')){ 
echo'<div class="g-mb-5">
	<div class="g-color-gray-dark-v4"><i class="fa fa-phone"></i> <a class="g-color-gray-dark-v2" href="tel:'.preg_replace("/[^0-9]/", "",$doc->getTVValue('BrandContactPhone')).'"><b>'.$doc->getTVValue('BrandContactPhone').'</b></a>
	</div>
</div>';
}

if($doc->getTVValue('BrandContactFax')){ 
echo'<div class="g-mb-5">
	<div class="g-color-gray-dark-v4"><i class="fa fa-fax"></i> <span class="g-color-gray-dark-v2" >'.$doc->getTVValue('BrandContactFax').'</span>
	</div>
</div>';
}


if($doc->getTVValue('BrandContactMobile')){ 
echo'<div class="g-mb-5">
	<div class="g-color-gray-dark-v4" ><i class="fa fa-mobile" style="font-size:22px"></i> <a class="g-color-gray-dark-v2" href="tel:'.preg_replace("/[^0-9]/", "",$doc->getTVValue('BrandContactMobile')).'">'.$doc->getTVValue('BrandContactMobile').'</a>
	</div>
</div>';
}

echo'<div class="">&nbsp;</div>';

if($doc->getTVValue('BrandContactEmail')){ 
echo'<div class="g-mb-5">
	<div class="g-color-gray-dark-v4"><i class="fa fa-envelope"></i> <a class="g-color-gray-dark-v2" href="mailto:'.$doc->getTVValue('BrandContactEmail').'">'.$doc->getTVValue('BrandContactEmail').'</a>
	</div>
</div>';
}

if($doc->getTVValue('BrandContactWebsite')){ 

$website_url = $doc->getTVValue('BrandContactWebsite');
$pos = strpos($doc->getTVValue('BrandContactWebsite'), 'http');

if ($pos === false) {
$website_url = 'http://'.$doc->getTVValue('BrandContactWebsite');
}

echo'<div class="g-mb-5">
	<div class="g-color-gray-dark-v4"><i class="fa fa-globe"></i> <a class="g-color-gray-dark-v2" href="'.$website_url.'" target="_blank"><b>'.$doc->getTVValue('BrandContactWebsite').'</b></a>
	</div>
</div>';
}

echo'<div class="">&nbsp;</div>';

if($doc->getTVValue('BrandContactMisc')){ 
echo'<div class="g-mb-5">
	<div class="g-color-gray-dark-v4">'.nl2br($doc->getTVValue('BrandContactMisc')).'</div>
</div>';
}