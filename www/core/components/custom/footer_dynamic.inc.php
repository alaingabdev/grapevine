<?php
if($modx->getOption('MapLongitude') && $modx->getOption('MapLatitude') && $modx->getOption('MapZoom')){

$c = $modx->newQuery('modResource');
$c->where(array('parent' => '28','published'=>'1'));
$c->sortby('menuindex','ASC');
$locations = $modx->getCollection('modResource',$c); 

if($locations){
$markerNum='1';
	foreach($locations  as $location){

$Longitude = $location->getTVValue('Longitude');
$Latitude = $location->getTVValue('Latitude');
$Address = $location->getTVValue('Address');

if($location_list){
$location_list.=',
';

}

$location_list .='["<b>'.$location->get('pagetitle').'</b>'.str_replace("\ns","<br />",$Address).'", '.$Longitude.','.$Latitude.', '.$markerNum.']';
$markerNum++;
}

}		

//echo json_encode($location_list);





}


if($modx->getOption('FacebookUrl')){
echo'<section class="social-facebook-gb g-color-white g-pa-30 " >
  <div class="d-md-flex justify-content-md-center text-center">
	<div class="align-self-md-center">
		<a href="'.$modx->getOption('FacebookUrl').'"><i class="fa fa-facebook-square g-font-weight-600 social-large"></i> </a>
	</div>
  </div>
</section>';
$headerSocials ='<li class="list-inline-item">
<a class="g-color-white g-color-primary--hover g-pa-3 top-bar-font" href="'.$modx->getOption('FacebookUrl').'"><i class="fa fa-facebook"></i></a>
</li>';
  
  $footerSocials ='<a href="'.$modx->getOption('FacebookUrl').'" class="footer-text-color footer-text-color-hover g-mx-10">
  <i class="fa fa-facebook g-font-size-18"></i>
</a>';               
}


if($modx->getOption('LinkedinUrl')){
echo'<section class="social-linkedin-gb g-color-white g-pa-30 " >
  <div class="d-md-flex justify-content-md-center text-center">
	<div class="align-self-md-center">
		<a href="'.$modx->getOption('LinkedinUrl').'"><i class="fa fa-linkedin-square g-font-weight-600 social-large"></i> </a>
	</div>
  </div>
</section>';

$headerSocials .='<li class="list-inline-item">
<a class="g-color-white g-color-primary--hover g-pa-3 top-bar-font" href="'.$modx->getOption('LinkedinUrl').'"><i class="fa fa-linkedin"></i></a>
</li>';

$footerSocials .='<a href="'.$modx->getOption('LinkedinUrl').'" class="footer-text-color footer-text-color-hover g-mx-10">
  <i class="fa fa-linkedin g-font-size-18"></i>
</a>
';
}

$modx->setPlaceholder('headerSocials',$headerSocials);
$modx->setPlaceholder('footerSocials',$footerSocials);


if($modx->getOption('PhoneNumber')){
$modx->setPlaceholder('PhoneNumber','<i class="fa fa-phone"></i> <a href="tel:'.preg_replace("/[^0-9]/", "",$modx->getOption('PhoneNumber')).'" class="g-color-white">'.$modx->getOption('PhoneNumber').'</a>');
}
else
{

if($modx->getOption('EmailAddress')){
$modx->setPlaceholder('PhoneNumber','<i class="fa fa-envelope"></i> <a href="mailto:'.$modx->getOption('EmailAddress').'" class="g-color-white">'.$modx->getOption('EmailAddress').'</a>');
}

}