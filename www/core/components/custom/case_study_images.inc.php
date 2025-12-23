<?php
$doc = $modx->getObject('modResource', $modx->resource->get('id'));


echo'<div class="col-lg-12 g-mb-50 g-mb-0--lg g-mt-30">
<div id="carouselCus1" class="js-carousel text-center g-mb-20" data-infinite="true" data-lazy-load="progressive" data-arrows-classes="u-arrow-v1 g-absolute-centered--y g-width-50 g-height-50 g-font-size-20 g-bg-white g-color-gray-dark-v5 g-color-primary--hover g-mt-minus-10" data-arrow-left-classes="fa fa-angle-left g-left-0 rounded-right" data-arrow-right-classes="fa fa-angle-right g-right-0 rounded-left" data-nav-for="#carouselCus2">';

for ($x = 1; $x <= 6; $x++) {

$url='';
$Image = $doc->getTVValue('Image'.$x);
$Caption = $doc->getTVValue('Caption'.$x);
$VideoURL = $doc->getTVValue('VideoURL'.$x);

if($Image){

$options = "h=600&w=800";  
$resizeImage = $modx->runSnippet("pthumb",array('input' => $Image, 'options' => $options));

$url = $resizeImage;
if($VideoURL){
$url = $VideoURL;
}

echo'<div class="js-slide">
<a class="js-fancybox d-block g-pos-rel" data-fancybox="images-gallery" data-caption="'.$Caption.'" data-rel="lightbox-gallery--08-1" href="'.$url.'" title="'.$Caption.'" data-open-effect="bounceInDown" data-close-effect="bounceOutDown" data-open-speed="1000" data-close-speed="1000"
data-blur-bg="true">
  <img class="img-fluid w-100 rounded" data-lazy="'.$resizeImage.'" alt="'.$Caption.'">
</a>
</div>';


$carousel_thumb .='<div class="js-slide g-px-10">
                <img class="img-fluid g-cursor-pointer rounded" data-lazy="'.$resizeImage.'" alt="'.$Caption.'">
              </div>';
        
}

}


echo'</div>
<div id="carouselCus2" class="js-carousel text-center u-carousel-v3 g-mx-minus-10" data-infinite="true" data-center-mode="true" data-lazy-load="progressive" data-slides-show="4" data-is-thumbs="true" data-nav-for="#carouselCus1">';

echo $carousel_thumb;
echo'</div>
</div>';