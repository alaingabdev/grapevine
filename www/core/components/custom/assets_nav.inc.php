<?php
include_once(MODX_CORE_PATH.'components/custom/common.inc.php');

$parent=$modx->resource->get('parent');
$docID=$modx->resource->get('id');

$parentIds = $modx->getParentIds($docID);

$parant_num = count($parentIds); 



$c = $modx->newQuery('modResource');
$c->where(array('parent' => '88','template' => '23','published' => '1'));
$c->sortby('pagetitle','ASC');
$pages = $modx->getCollection('modResource',$c); 

$colapse_num ='1';
foreach($pages as $page) {

$colapse_expanded ='false';
$colapse_show ='';
if($docID =="88" && $colapse_num =="1"){
//$colapse_expanded ='true';
//$colapse_show ='show';
}



$parent_folder_icon ='fa-folder-o';

if($docID == $page->get('id') || $parent == $page->get('id') || ($parant_num =="4" && $page->get('id') == $parentIds[1]) ){
$parent_folder_icon ='fa-folder-open-o';
$colapse_expanded ='true';
$colapse_show ='show';
}


$c = $modx->newQuery('modResource');
$c->where(array('parent' => $page->get('id'),'template' => '23','published' => '1'));
$c->sortby('pagetitle','ASC');
$sub_pages = $modx->getCollection('modResource',$c); 



echo'<div>
    <div class="" id="headingOne">
      <h5 class="mb-0">
        <a  data-toggle="collapse" class="asset-top" style="cursor: pointer" rel="'.$page->get('id').'" data-target="#collapse'.$page->get('pagetitle').'" aria-expanded="'.$colapse_expanded .'" aria-controls="collapse'.$page->get('pagetitle').'">
      <h3 class="h5 g-color-black g-font-weight-600 "><span class="top-dir" id="dir'.$page->get('id').'"><i class="mr-2 fa '.$parent_folder_icon.'"></i></span>'.$page->get('pagetitle').' <span style="color:#00843D"><i  class="mr-2 fa fa-angle-right"></i></span></h3>
        </a>
      </h5>
    </div>
<div id="collapse'.$page->get('pagetitle').'" class="collapse '.$colapse_show.'" aria-labelledby="heading'.$page->get('pagetitle').'" data-parent="#accordionExample">';


if($sub_pages){
echo'<ul  class="list-unstyled">';
}

foreach($sub_pages as $sub_page) {

if($docID == $page->get('id') ||$parent == $page->get('id')){
$parent_folder_icon ='fa-folder-open-o';
$colapse_expanded ='true';
$colapse_show ='show';
}


$c = $modx->newQuery('modResource');
$c->where(array('parent' => $sub_page->get('id'),'template' => '23','published' => '1'));
$c->sortby('pagetitle','ASC');
$sub_sub_pages = $modx->getCollection('modResource',$c); 


$c = $modx->newQuery('modResource',array('template' => '25','parent'=>$sub_page->get('id')));
$assets_num = $modx->getCount('modResource',$c);

$folder_icon ='fa-folder-o';

if($docID == $sub_page->get('id') || $parent == $sub_page->get('id')){
$folder_icon ='fa fa-folder-open-o';
}

echo'<li class="my-3">
<a class="d-block u-link-v5 g-color-gray-dark-v4 g-color-primary--hover" href="[[~'.$sub_page->get('id').']]">&nbsp;&nbsp;&nbsp;<i  class="mr-2 fa '.$folder_icon.'"></i>'.$sub_page->get('pagetitle').'<span class="float-right g-font-size-12">'.$assets_num.'</span></a>';

if($sub_sub_pages){

echo'<ul class="list-unstyled">';
foreach($sub_sub_pages as $sub_sub_page) {


$folder_icon ='fa-folder-o';

if($docID == $sub_sub_page->get('id')){
$folder_icon ='fa fa-folder-open-o';
}

$c = $modx->newQuery('modResource',array('template' => '25','parent'=>$sub_sub_page->get('id')));
$assets_num = $modx->getCount('modResource',$c);

echo'<li class="my-3">
<a class="d-block u-link-v5 g-color-gray-dark-v4 g-color-primary--hover" href="[[~'.$sub_sub_page->get('id').']]">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<i class="mr-2 fa '.$folder_icon.'"></i>'.$sub_sub_page->get('pagetitle').'<span class="float-right g-font-size-12">'.$assets_num.'</span></a>
</li>';

}
echo'</ul>';
}

echo'</li>';

}



if($sub_pages){
echo'</ul>';
}


echo'</div>
</div>';

$colapse_num++;
}