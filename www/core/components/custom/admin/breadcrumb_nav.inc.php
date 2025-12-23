<?php
$docID=$modx->resource->get('id');


$document=$modx->getObject('modResource',$docID);
$parent = $document->get("parent");

$pagetitle = $document->get("pagetitle");

echo'<ul class="u-list-inline g-color-gray-dark-v6">';

//echo $parent.' '.$docID;

if($parent !="61"){

$child_document=$modx->getObject('modResource',$parent);

if($docID =="96" || $docID =="97" || $docID =="98" ){

echo'<li class="list-inline-item g-mr-10">
	<a class="u-link-v5 g-color-gray-dark-v6 g-color-lightblue-v3--hover g-valign-middle" href="[[~95]]">Categories</a>
	<i class="hs-admin-angle-right g-font-size-12 g-color-gray-light-v6 g-valign-middle g-ml-10"></i>
</li>';


}
else if($docID =="95"  || $docID =="130" || $docID =="129"){

}
else if($docID =="128" || $docID =="127"){
echo'<li class="list-inline-item g-mr-10">
	<a class="u-link-v5 g-color-gray-dark-v6 g-color-lightblue-v3--hover g-valign-middle" href="[[~129]]">Resources Manager</a>
	<i class="hs-admin-angle-right g-font-size-12 g-color-gray-light-v6 g-valign-middle g-ml-10"></i>
</li>';
}
else if($docID =="131" || $docID =="132" || $docID =="133"){
echo'<li class="list-inline-item g-mr-10">
	<a class="u-link-v5 g-color-gray-dark-v6 g-color-lightblue-v3--hover g-valign-middle" href="[[~130]]">Resources Categories</a>
	<i class="hs-admin-angle-right g-font-size-12 g-color-gray-light-v6 g-valign-middle g-ml-10"></i>
</li>';
}
else if($docID =="91"){
$cat_document=$modx->getObject('modResource',$_GET['cat']);
$pagetitle = $cat_document->get("pagetitle");
}
else if($docID =="70"){

	if($_GET['id']){  ### PRODUCT EDIT
	$prod_document=$modx->getObject('modResource',$_GET['id']);

	$child_document=$modx->getObject('modResource',$prod_document->get('parent'));

	echo'<li class="list-inline-item g-mr-10">
		<a class="u-link-v5 g-color-gray-dark-v6 g-color-lightblue-v3--hover g-valign-middle" href="[[~91]]?cat='.$prod_document->get('parent').'">'.$child_document->get('pagetitle').'</a>
		<i class="hs-admin-angle-right g-font-size-12 g-color-gray-light-v6 g-valign-middle g-ml-10"></i>
	</li>';

	}
	else
	{
	echo'<li class="list-inline-item g-mr-10">
		<a class="u-link-v5 g-color-gray-dark-v6 g-color-lightblue-v3--hover g-valign-middle" href="[[~'.$parent.']]">'.$child_document->get('pagetitle').'</a>
		<i class="hs-admin-angle-right g-font-size-12 g-color-gray-light-v6 g-valign-middle g-ml-10"></i>
	</li>';
	}

}
else
{
echo'<li class="list-inline-item g-mr-10">
	<a class="u-link-v5 g-color-gray-dark-v6 g-color-lightblue-v3--hover g-valign-middle" href="[[~'.$parent.']]">'.$child_document->get('pagetitle').'</a>
	<i class="hs-admin-angle-right g-font-size-12 g-color-gray-light-v6 g-valign-middle g-ml-10"></i>
</li>';
}

echo'<li class="list-inline-item">
	<span class="g-valign-middle">'.$pagetitle.'</span>
</li>';
}


echo'</ul>';