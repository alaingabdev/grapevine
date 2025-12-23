<?php
$uid =$modx->user->get('id');



$user = $modx->getUser();
//echo $user->get('username');


$userGroupMember = $modx->getObject('modUserGroupMember', array('user_group'=>1, 'member'=>$uid));
if($userGroupMember){
$role = $userGroupMember->get('role');
}


//include_once(MODX_CORE_PATH.'components/custom/common.inc.php');




$docID=$modx->resource->get('id');
$currentDocID=$modx->resource->get('id');

$document=$modx->getObject('modResource',$docID);
$parent = $document->get("parent");


if($document->get("parent") != "61"){
$super_parent = $document->get("parent");
$parent2 =$modx->getObject('modResource',$super_parent);
//echo"- ".$super_parent."<br />";

	if($parent2->get("parent") != "2"){
	$docID =$parent2->get("id"); 
	$super_parent = $parent2->get("parent");
	
///	echo"-- ".$super_parent." - ".$docID."<br />";
	

	}

}



$c = $modx->newQuery('modResource');
$c->where(array('parent' => '61','hidemenu' => '0'));
$c->sortby('menuindex','ASC');
$pages = $modx->getCollection('modResource',$c); 


foreach($pages as $page) {


$c = $modx->newQuery('modResource');
$c->where(array('parent' => $page->get('id'),'hidemenu' => '0'));
$c->sortby('menuindex','ASC');
$sub_pages = $modx->getCollection('modResource',$c); 


if($page->get('id') =="69"){

############# SHOPPING CART CATEGORIES
$c = $modx->newQuery('modResource');
$c->where(array('template' => '21','hidemenu' => '0'));
$c->sortby('menuindex','ASC');
$sub_pages = $modx->getCollection('modResource',$c); 

}


$menu_title = $page->get('pagetitle');
if($page->get('menutitle')){
$menu_title = $page->get('menutitle');
}

if($sub_pages){

$tree_class="";
$arrow_class="fa-angle-left";

if($super_parent == $page->get('id')){
$arrow_class="fa-angle-down";
$tree_class="active";
}


if($page->get('id') =="126" && ($currentDocID =="129" || $currentDocID =="128" || $currentDocID =="127" || $currentDocID =="130"  || $currentDocID =="131" || $currentDocID =="132" || $currentDocID =="133")){
echo'<li class="u-sidebar-navigation-v1-menu-item u-side-nav--has-sub-menu u-side-nav--top-level-menu-item u-side-nav-opened has-active">
            <a class="media u-side-nav--top-level-menu-link u-side-nav--hide-on-hidden g-px-15 g-py-12" href="#!" data-hssm-target="#subMenuLevels1">
              <span class="d-flex align-self-center g-pos-rel g-font-size-18 g-mr-18">
      <i class="hs-admin-list-ol"></i>
    </span>
              <span class="media-body align-self-center">'.$menu_title.'</span>
              <span class="d-flex align-self-center u-side-nav--control-icon">
      <i class="hs-admin-angle-right"></i>
    </span>
              <span class="u-side-nav--has-sub-menu__indicator"></span>
            </a>';
}
else if($page->get('id') =="75" && ($currentDocID =="76" || $currentDocID =="77" || $currentDocID =="78")){
echo'<li class="u-sidebar-navigation-v1-menu-item u-side-nav--has-sub-menu u-side-nav--top-level-menu-item u-side-nav-opened has-active">
            <a class="media u-side-nav--top-level-menu-link u-side-nav--hide-on-hidden g-px-15 g-py-12" href="#!" data-hssm-target="#subMenuLevels1">
              <span class="d-flex align-self-center g-pos-rel g-font-size-18 g-mr-18">
      <i class="hs-admin-list-ol"></i>
    </span>
              <span class="media-body align-self-center">'.$menu_title.'</span>
              <span class="d-flex align-self-center u-side-nav--control-icon">
      <i class="hs-admin-angle-right"></i>
    </span>
              <span class="u-side-nav--has-sub-menu__indicator"></span>
            </a>';
}
else if($page->get('id') =="69" && ($currentDocID =="91" || $currentDocID =="71" || $currentDocID =="70" || $currentDocID =="95" || $currentDocID =="96" || $currentDocID =="97" || $currentDocID =="98")){
echo'<li class="u-sidebar-navigation-v1-menu-item u-side-nav--has-sub-menu u-side-nav--top-level-menu-item u-side-nav-opened has-active">
            <a class="media u-side-nav--top-level-menu-link u-side-nav--hide-on-hidden g-px-15 g-py-12" href="#!" data-hssm-target="#subMenuLevels1">
              <span class="d-flex align-self-center g-pos-rel g-font-size-18 g-mr-18">
      <i class="hs-admin-list-ol"></i>
    </span>
              <span class="media-body align-self-center">'.$menu_title.'</span>
              <span class="d-flex align-self-center u-side-nav--control-icon">
      <i class="hs-admin-angle-right"></i>
    </span>
              <span class="u-side-nav--has-sub-menu__indicator"></span>
            </a>';
}
else
{
$icon ='hs-admin-list-ol';
$sublevelid="subMenuLevels1";
if($page->get('id') =="75"){
$sublevelid="subMenuLevels2";
$icon ='hs-admin-layers';

}

//superadmin_only

if($page->get('id') =="126"){
$sublevelid="subMenuLevels3";
$icon ='hs-admin-folder';
}

echo'<li class="u-sidebar-navigation-v1-menu-item u-side-nav--has-sub-menu u-side-nav--top-level-menu-item">
            <a class="media u-side-nav--top-level-menu-link u-side-nav--hide-on-hidden g-px-15 g-py-12" href="#!" data-hssm-target="#'.$sublevelid.'">
              <span class="d-flex align-self-center g-pos-rel g-font-size-18 g-mr-18">
      <i class="'.$icon.'"></i>
    </span>
              <span class="media-body align-self-center">'.$menu_title.'</span>
              <span class="d-flex align-self-center u-side-nav--control-icon">
      <i class="hs-admin-angle-right"></i>
    </span>
              <span class="u-side-nav--has-sub-menu__indicator"></span>
            </a>';
}



}
else
{

$tree_class="";

if($docID == $page->get('id') ){
$tree_class= 'class="active"';
}



echo' <li class="u-sidebar-navigation-v1-menu-item u-side-nav--top-level-menu-item">
            <a class="media u-side-nav--top-level-menu-link u-side-nav--hide-on-hidden g-px-15 g-py-12" href="[[~'.$page->get('id').']]">
              <span class="d-flex align-self-center g-pos-rel g-font-size-18 g-mr-18">
      <i class="'.$page->get('link_attributes').'"></i>
    </span>
              <span class="media-body align-self-center">'.$menu_title.'</span>
            </a>
          </li>';
          
}

if($sub_pages){


$sublevelid="subMenuLevels1";
if($page->get('id') =="75"){
$sublevelid="subMenuLevels2";
}


if($page->get('id') =="126"){
$sublevelid="subMenuLevels3";
}

echo'<ul id="'.$sublevelid.'" class="u-sidebar-navigation-v1-menu u-side-nav--second-level-menu mb-0">';

$role ='1';
if($role){
if($page->get('id') =="69"){
echo'<li class="u-sidebar-navigation-v1-menu-item u-side-nav--second-level-menu-item">
	<a class="media u-side-nav--second-level-menu-link g-px-15 g-py-12" href="[[~95]]">
	  <span class="d-flex align-self-center g-mr-15 g-mt-minus-1">
<i class="hs-admin-list"></i>
</span>
	  <span class="media-body align-self-center">Categories</span>
	</a>
  </li>';
}



if($page->get('id') =="126"){
echo'<li class="u-sidebar-navigation-v1-menu-item u-side-nav--second-level-menu-item">
	<a class="media u-side-nav--second-level-menu-link g-px-15 g-py-12" href="[[~130]]">
	  <span class="d-flex align-self-center g-mr-15 g-mt-minus-1">
<i class="hs-admin-list"></i>
</span>
	  <span class="media-body align-self-center">Resources Categories</span>
	</a>
  </li>';
}

}

foreach($sub_pages as $sub_page) {

$sub_class= '';

if($sub_page->get('id') == $docID){
$sub_class= 'class="active"';
}


######## PRODUCT EDIT LINKS
if($sub_page->get('template') =="21"){


$c = $modx->newQuery('modResource',array('parent'=>$sub_page->get('id')));
$cat_products = $modx->getCount('modResource',$c);


echo'<li class="u-sidebar-navigation-v1-menu-item u-side-nav--second-level-menu-item">
	<a class="media u-side-nav--second-level-menu-link g-px-15 g-py-12" href="[[~91]]?cat='.$sub_page->get('id').'">
	  <span class="d-flex align-self-center g-mr-15 g-mt-minus-1">
<i class="hs-admin-list"></i>
</span>
	  <span class="media-body align-self-center">'.$sub_page->get('pagetitle').'  '.$sub_page->get('longtitle').' ('.$cat_products.')</span>
	</a>
  </li>';
}
else
{

echo'<li class="u-sidebar-navigation-v1-menu-item u-side-nav--second-level-menu-item">
	<a class="media u-side-nav--second-level-menu-link g-px-15 g-py-12" href="[[~'.$sub_page->get('id').']]">
	  <span class="d-flex align-self-center g-mr-15 g-mt-minus-1">
<i class="hs-admin-list"></i>
</span>
	  <span class="media-body align-self-center">'.$sub_page->get('pagetitle').' '.$sub_page->get('longtitle').'</span>
	</a>
  </li>';
}

	
	}
	
echo'</ul>';	
}


//echo'</li>';


}