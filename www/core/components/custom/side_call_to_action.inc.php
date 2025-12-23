<?php
$doc = $modx->getObject('modResource', $modx->resource->get('id'));

$SideCallToActionImage = $doc->getTVValue('SideCallToActionImage');
$SideCallToActionUrl = $doc->getTVValue('SideCallToActionUrl');


if($SideCallToActionImage){

	if($SideCallToActionUrl){

		if (is_numeric($SideCallToActionUrl)) {
		$SideCallToActionUrl = $modx->makeUrl($SideCallToActionUrl);
		}

	echo'<a href="'.$SideCallToActionUrl.'">';
	}

	echo'<img src="'.$SideCallToActionImage.'" class="img-fluid g-pb-20"  />';

	if($SideCallToActionUrl){
	echo'</a>';
	}

}
else
{


if($doc->get('template') =="12"){
	if($modx->getOption('SideCallToActionBrands')){

	
	if($modx->getOption('SideCallToActionUrlBrands')){
		$SideCallToActionUrl = $modx->getOption('SideCallToActionUrlBrands');
		if (is_numeric($modx->getOption('SideCallToActionUrlBrands'))) {
		$SideCallToActionUrl = $modx->makeUrl($modx->getOption('SideCallToActionUrlBrands'));
		}

	echo'<a href="'.$SideCallToActionUrl.'">';
	}

	echo'<img src="'.$modx->getOption('SideCallToActionBrands').'" class="img-fluid g-pb-20"  />';
	
	if($modx->getOption('SideCallToActionUrlBrands')){
	echo'</a>';
	}

	}


}


if($doc->get('template') =="7"){
	if($modx->getOption('SideCallToActionCaseStudies')){

	
	if($modx->getOption('SideCallToActionUrlCaseStudies')){
		$SideCallToActionUrl = $modx->getOption('SideCallToActionUrlCaseStudies');
		if (is_numeric($modx->getOption('SideCallToActionUrlCaseStudies'))) {
		$SideCallToActionUrl = $modx->makeUrl($modx->getOption('SideCallToActionUrlCaseStudies'));
		}

	echo'<a href="'.$SideCallToActionUrl.'">';
	}

	echo'<img src="'.$modx->getOption('SideCallToActionCaseStudies').'" class="img-fluid g-pb-20"  />';
	
	if($modx->getOption('SideCallToActionUrlCaseStudies')){
	echo'</a>';
	}
	
	}

}


if($doc->get('template') =="14"){


if($modx->getOption('SideCallToActionUrlSolutions')){
		$SideCallToActionUrl = $modx->getOption('SideCallToActionUrlSolutions');
		if (is_numeric($modx->getOption('SideCallToActionUrlSolutions'))) {
		$SideCallToActionUrl = $modx->makeUrl($modx->getOption('SideCallToActionUrlSolutions'));
		}

	echo'<a href="'.$SideCallToActionUrl.'">';
	}


	if($modx->getOption('SideCallToActionSolutions')){
	$modx->getOption('SideCallToActionUrlSolutions');
	echo'<img src="'.$modx->getOption('SideCallToActionSolutions').'" class="img-fluid g-pb-20"  />';

	if($modx->getOption('SideCallToActionUrlSolutions')){
	echo'</a>';
	}

	}
	

}


}