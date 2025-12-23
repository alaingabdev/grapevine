<?php
$parent=$modx->resource->get('parent');
$docID=$modx->resource->get('id');


$c = $modx->newQuery('modResource');
$c->where(array('parent' => '830','published' => '1'));
$c->sortby('pagetitle','ASC');
$superCats = $modx->getCollection('modResource',$c); 

// $c->prepare();
//$sql = $c->toSQL();
//echo '['.$sql.']';

foreach($superCats as $superCat) {

/*
echo'<h3 class="h5 g-color-black g-font-weight-600 mb-4"><a class="g-color-black u-link-v5 g-color-primary--hover" href="[[~'.$superCat->get('id').']]">'.$superCat->get('pagetitle').'</a></h3>
  <ul class="list-unstyled">';
 */ 
 
$colapse_expanded ='false';
$colapse_show ='';

if($docID == $superCat->get('id') ||$parent == $superCat->get('id')){
$colapse_expanded ='true';
$colapse_show ='show';
}


$c = $modx->newQuery('modResource');
$c->where(array('parent' => $superCat->get('id'),'published' => '1'));
$c->sortby('pagetitle','ASC');
$cats = $modx->getCollection('modResource',$c); 

echo'<div class="card-">
    <div class="card-header-" id="headingOne">
      <h5 class="mb-0">
        <a  data-toggle="collapse" class="asset-top" style="cursor: pointer" rel="'.$superCat->get('id').'" data-target="#collapse'.$superCat->get('pagetitle').'" aria-expanded="'.$colapse_expanded .'" aria-controls="collapse'.$superCat->get('pagetitle').'">
      <h3 class="h5 g-color-black g-font-weight-600 "><span class="top-dir" id="dir'.$superCat->get('id').'">'.$superCat->get('pagetitle').' <span style="color:#00843D"><i  class="mr-2 fa fa-angle-right"></i></span></h3>
        </a>
      </h5>
    </div>
<div id="collapse'.$superCat->get('pagetitle').'" class="collapse '.$colapse_show.'" aria-labelledby="heading'.$superCat->get('pagetitle').'" data-parent="#accordionExample">';


if($cats){
echo'<ul  class="list-unstyled">';
}

foreach($cats as $cat) {

 $c = $modx->newQuery('modResource');
$c->where(array('parent' => $cat->get('id'),'published' => '1'));
$total_results = $modx->getCount('modResource',$c);


echo'<li class="my-3">
<a class="d-block u-link-v5 g-color-gray-dark-v4 g-color-primary--hover" href="[[~'.$cat->get('id').']]">&nbsp;&nbsp;&nbsp;'.$cat->get('pagetitle').'<span class="float-right g-font-size-12">'.$total_results.'</span></a>
</li>';

/*
echo'<li class="my-3">
<a class="d-block u-link-v5 g-color-gray-dark-v4 g-color-primary--hover" href="[[~'.$cat->get('id').']]">&nbsp;&nbsp;&nbsp;'.$cat->get('pagetitle').'
  <span class="float-right g-font-size-12">'.$total_results.'</span></a>
</li>';
*/
}


if($cats){
echo'</ul>';
}

  echo'</div>
</div>';

$colapse_num++;
  }