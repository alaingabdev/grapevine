<?php
$doc = $modx->getObject('modResource', $modx->resource->get('id'));

$c = $modx->newQuery('modResource');
$c->where(array('parent' => '28','published'=>'1'));
$c->sortby('menuindex','ASC');
$locations = $modx->getCollection('modResource',$c); 


	foreach($locations  as $location){

$carousel_image =  $location->getTVValue('Address');

echo'<div class="g-mb-20">';

echo'<h1 class="location g-font-weight-300">'.$location->get('pagetitle').'</h1>

  <div class="g-mb-10">';
  
  if($location->getTVValue('CompanyName')){
  echo'<h2 class="h5 g-color-gray-dark-v2 g-font-weight-600">'.$location->getTVValue('CompanyName').'</h2>';
  }
  
	echo'<div class="g-color-gray-dark-v4 g-font-size-16">'.nl2br($location->getTVValue('Address')).'</div>
  </div>';


  if($location->getTVValue('Phone')){
  echo'<div class="g-mb-5">
	<div class="g-color-gray-dark-v4"><i class="fa fa-phone"></i> <a class="g-color-gray-dark-v2" href="tel:'.preg_replace("/[^0-9]/", "",$location->getTVValue('Phone')).'"><b>'.$location->getTVValue('Phone').'</b></a>
	</div>
  </div>';
  }
  
  
    if($location->getTVValue('Fax')){
  echo'<div class="g-mb-5">
	<div class="g-color-gray-dark-v4"><i class="fa fa-fax"></i> <a class="g-color-gray-dark-v2" href="tel:'.preg_replace("/[^0-9]/", "",$location->getTVValue('Fax')).'">'.$location->getTVValue('Fax').'</a>
	</div>
  </div>';
  }  

if($location->getTVValue('Email')){
  echo'<div class="g-mb-5">
	<div class="g-color-gray-dark-v4"><i class="fa fa-envelope"></i> <a class="g-color-gray-dark-v2" href="mailto:'.$location->getTVValue('Email').'">'.$location->getTVValue('Email').'</a>
	</div>
  </div>';
  }



  if($location->getTVValue('Miscellaneous')){
  echo'<div class="g-mt-10">
	<div class="g-color-gray-dark-v5 g-font-weight-600 g-font-size-16"><em>'.$location->getTVValue('Miscellaneous').'</em>
	</div>
  </div>';
  }
  
  echo'</div>';
  }