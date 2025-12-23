<?php
echo'<div class="ms-overlay-layers-template" id="slider1-wrapper">
        <!-- masterslider -->
        <div class="master-slider ms-skin-default" id="masterslider">';

$c = $modx->newQuery('modResource');
$c->where(array('parent' => $parent,'published'=>'1'));
$c->sortby('menuindex','ASC');
$sliders = $modx->getCollection('modResource',$c); 
$numSiders = $modx->getCount('modResource',$c);

if($numSiders){
	foreach($sliders  as $slider){

$slider_title = $slider->getTVValue('slider_title');
$slider_sub_title = $slider->getTVValue('slider_sub_title');
$slider_call_to_action = $slider->getTVValue('slider_call_to_action');
$slider_call_to_action_url = $slider->getTVValue('slider_call_to_action_url');
$slider_position  = $slider->getTVValue('slider_position');
$slider_image  = $slider->getTVValue('slider_image');

$position ='tl';
$x_offfset='97';
if($slider_position =="center"){
$position ='tc';
$x_offfset='0';
}

echo'<div class="ms-slide" data-delay="5" data-fill-mode="fill" data-id="slide1">
  <img src="assets/templates/img/blank.gif" alt="" title="'.$slider_title.'" data-src="'.$slider_image.'" />';

if($slider_title){
  echo'<div class="ms-layer slider-title"
	   style=""
	   data-duration="2000"
	   data-delay="800"
	   data-ease="easeOutQuint"
	   data-offset-x="'.$x_offfset.'"
	   data-offset-y="197"
	   data-origin="'.$position.'"
	   data-position="normal">'.$slider_title.'
  </div>';
 } 
if($slider_sub_title){
  echo'<div class="ms-layer slider-sub-title"
	   style=""
	   data-duration="2000"
	   data-delay="1200"
	   data-ease="easeOutQuint"
	   data-offset-x="'.$x_offfset.'"
	   data-offset-y="270"
	   data-origin="'.$position.'"
	   data-position="normal">'.$slider_sub_title.'</div>';
}

if($slider_call_to_action  && $slider_call_to_action_url){     

######## IF MODX DOC
if (is_numeric($slider_call_to_action_url)) {
$slider_call_to_action_url = $modx->makeUrl($slider_call_to_action_url);
}

  echo'<div class="ms-layer slider-call"
	   style=""
	   data-duration="2000"
	   data-delay="1600"
	   data-ease="easeOutQuint"
	   data-offset-x="'.$x_offfset.'"
	   data-offset-y="404"
	   data-origin="'.$position.'"
	   data-position="normal"><a class="btn u-btn-primary g-brd-2  g-font-size-18  g-pl-20 g-pr-15 g-py-9" href="'.$slider_call_to_action_url.'">'.$slider_call_to_action.'</a>
  </div>';
}          
          
echo'</div>';
        
	}
}

echo'</div>
</div>';