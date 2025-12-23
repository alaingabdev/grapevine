<?php
$doc = $modx->getObject('modResource', $modx->resource->get('id'));




if($doc->getTVValue('PDFCallToActionText') && $doc->getTVValue('PDFCallToActionFile')){ 

	$website_url = $doc->getTVValue('PDFCallToActionFile');
	$pos = strpos($doc->getTVValue('PDFCallToActionFile'), 'http');

	// if ($pos === false) {
	// $website_url = 'http://'.$doc->getTVValue('PDFCallToActionFile');
	// }

	echo'<a class="btn btn-md u-btn-outline-red g-font-size-default mr-2  g-px-30 g-py-12 g-font-weight-600 g-mb-10" href="'.$website_url.'" target="_blank">';
		echo $doc->getTVValue('PDFCallToActionText');
	echo'</a>';

}



if($doc->getTVValue('WhiteCallToActionText') && $doc->getTVValue('WhiteCallToActionURL')){ 

	$website_url = $doc->getTVValue('WhiteCallToActionURL');
	$pos = strpos($doc->getTVValue('WhiteCallToActionURL'), 'http');

	if ($pos === false) {
	$website_url = 'http://'.$doc->getTVValue('WhiteCallToActionURL');
	}

	echo'<a class="btn btn-md u-btn-outline-black g-font-size-default mr-2  g-px-30 g-py-12 g-font-weight-600 g-mb-10" href="'.$website_url.'" target="_blank">';
		echo $doc->getTVValue('WhiteCallToActionText');
	echo'</a>';

}



if($doc->getTVValue('CallToActionText') && $doc->getTVValue('CallToActionURL')){ 

	$website_url = $doc->getTVValue('CallToActionURL');
	$pos = strpos($doc->getTVValue('CallToActionURL'), 'http');

	if ($pos === false) {
	$website_url = 'http://'.$doc->getTVValue('CallToActionURL');
	}

	echo'<a class="btn btn-md u-btn-primary g-font-size-default  g-px-30 g-py-12 g-font-weight-600 g-mb-10"  href="'.$website_url.'" target="_blank">';
		echo $doc->getTVValue('CallToActionText');
	echo'</a>';

}