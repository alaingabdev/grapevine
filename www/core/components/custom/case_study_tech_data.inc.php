<?php
$doc = $modx->getObject('modResource', $modx->resource->get('id'));

$TechTitle1 = $doc->getTVValue('TechTitle1');
$TechTitle2 = $doc->getTVValue('TechTitle2');



echo'<div class="mb-5">
<h2 class="g-color-black mb-1">[[*pagetitle]]</h2>
<span class="d-block lead mb-4">[[*SubTitle]]</span>
[[*content]]';


if($doc->getTVValue('ContentListItems')){


$item_arr = explode("\n", $doc->getTVValue('ContentListItems'));

echo'<ul class="list-unstyled g-color-gray-dark-v4 mb-0">';

	foreach ($item_arr as &$value) {
		echo'<li class="d-flex g-mb-10"><i class="icon-check g-color-primary g-mt-5 g-mr-10"></i> '.$value.'</li>';
	}
 
echo'</ul>';
}



echo'</div>';


echo'[[*WhiteCallToActionText:notempty=`<a class="btn btn-md u-btn-outline-black g-font-size-default mr-2  g-px-30 g-py-12" href="[[~[[*WhiteCallToActionURL]]]]">[[*WhiteCallToActionText]]</a>`]]';

echo'[[*CallToActionText:notempty=`<a class="btn btn-md u-btn-primary g-font-size-default  g-px-30 g-py-12" href="[[~[[*CallToActionURL]]]]">[[*CallToActionText]]</a>`]]';


if($TechTitle1){
$contentTech1 ='<header class="u-heading-v2-3--bottom g-brd-primary g-mb-20">
  <h2 class="h4 u-heading-v2__title g-color-gray-dark-v2 g-font-weight-600 ">'.$TechTitle1.'</h2>
</header>

<p class="g-font-size-16 g-mb-30">'.nl2br($doc->getTVValue('TechDesc1')).'</p>';

if($doc->getTVValue('TechListItems1')){

$item_arr1 = explode("\n", $doc->getTVValue('TechListItems1'));

$contentTech1 .='<ul class="list-unstyled g-color-gray-dark-v4 mb-0">';

	foreach ($item_arr1 as &$value) {
		$contentTech1 .='<li class="d-flex g-mb-10"><i class="icon-check g-color-primary g-mt-5 g-mr-10"></i> '.$value.'</li>';
	}
 
$contentTech1 .='</ul>';
}

}



if($TechTitle2){
$contentTech2 ='<header class="u-heading-v2-3--bottom g-brd-primary g-mb-20">
  <h2 class="h4 u-heading-v2__title g-color-gray-dark-v2 g-font-weight-600 ">'.$TechTitle2.'</h2>
</header>

<p class="g-font-size-16 g-mb-30">'.nl2br($doc->getTVValue('TechDesc2')).'</p>';

if($doc->getTVValue('TechListItems2')){

$item_arr2 = explode("\n", $doc->getTVValue('TechListItems2'));

$contentTech2 .='<ul class="list-unstyled g-color-gray-dark-v4 mb-0">';

	foreach ($item_arr2 as &$value) {
		$contentTech2 .='<li class="d-flex g-mb-10"><i class="icon-check g-color-primary g-mt-5 g-mr-10"></i> '.$value.'</li>';
	}
 
$contentTech2 .='</ul>';
}

}


if($contentTech1){

echo'<div class="container g-pt-30 g-hidden-sm-down">
        <div class="row">';
        
if($contentTech1){
$column ='col-lg-12';
if($contentTech1 && $contentTech2){
$column ='col-lg-6';
}

echo'<div class="'.$column.'  g-mb-100 g-mb-0--lg">'.$contentTech1.'</div>';
}


if($contentTech2){
echo'<div class="col-lg-6  g-mb-100 g-mb-0--lg">'.$contentTech2.'</div>';
}       

echo'</div>
</div>';

}