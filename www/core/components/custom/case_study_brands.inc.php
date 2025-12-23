<?php
$doc = $modx->getObject('modResource', $modx->resource->get('id'));

$Brand1 = $doc->getTVValue('Brand1');
$Brand2 = $doc->getTVValue('Brand2');
$Brand3 = $doc->getTVValue('Brand3');
$Brand4 = $doc->getTVValue('Brand4');
$Brand5 = $doc->getTVValue('Brand5');

if($Brand1 || $Brand2 || $Brand3 || $Brand4 || $Brand5){
echo'<div class="mb-5">
            <h3 class="h5 g-color-black mb-3">Brands:</h3>
            <ul class="list-unstyled">';

if($Brand1){
echo'<li class="my-3">'.$Brand1.'</li>';
}

if($Brand2){
echo'<li class="my-3">'.$Brand2.'</li>';
}

if($Brand3){
echo'<li class="my-3">'.$Brand3.'</li>';
}

if($Brand4){
echo'<li class="my-3">'.$Brand4.'</li>';
}

if($Brand5){
echo'<li class="my-3">'.$Brand5.'</li>';
}

echo'</ul>
</div>';
          
}