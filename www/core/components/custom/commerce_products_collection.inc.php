<?php
if ($_REQUEST['limit']) {
	$limit = $_REQUEST['limit'];
} else {
	$limit = '120';
}
// Set pagination page number
if(!isset($_GET['page'])){
    $page = 1;
} else {
    $page = $_GET['page'];
}

$span = 10;

$offset = ($page*$limit)-$limit;

$status = 1;

include_once(MODX_CORE_PATH.'components/custom/common.inc.php');



echo'
<div class="g-mr-60">
  <h2 class="h6 align-middle d-inline-block g-font-weight-400 text-uppercase g-pos-rel g-top-1 mb-0">Sort by:</h2>

  <div class="d-inline-block btn-group g-line-height-1_2">
	<button type="button" class="btn btn-secondary dropdown-toggle h6 align-middle g-brd-none g-color-gray-dark-v5 g-color-black--hover g-bg-transparent text-uppercase g-font-weight-300 g-font-size-12 g-pa-0 g-pl-10 g-ma-0" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">';

		if($_GET['sort'] =="pop"){
		echo'Popularity';
		}
		else if($_GET['sort'] =="low"){
		echo'Price low to high';
		}
		else if($_GET['sort'] =="high"){
		echo'Price high to low';
		}
		else
		{
		echo'Default';
		}

	echo'</button>
	<div class="dropdown-menu rounded-0">
	  <a class="dropdown-item g-color-gray-dark-v4 g-font-weight-300" href="[[~[[*id]]]]">Default</a>
	  <a class="dropdown-item g-color-gray-dark-v4 g-font-weight-300" href="[[~[[*id]]]]?sort=pop">Popularity</a>
	  <a class="dropdown-item g-color-gray-dark-v4 g-font-weight-300" href="[[~[[*id]]]]?sort=low">Price low to high</a>
	  <a class="dropdown-item g-color-gray-dark-v4 g-font-weight-300" href="[[~[[*id]]]]?sort=high">Price high to low</a>
	</div>
  </div>
</div>
<div class="row g-pt-30 g-mb-50">';

#############

$c = $modx->newQuery('modResource');
// $c->select($modx->getSelectColumns('msProductData','Prod'));
// $c->innerJoin('msProductData','Prod','modResource.id=Prod.id');

if($modx->resource->id =="830"){  ######### ALL PRODUCTS

$c1 = $modx->newQuery('modResource');
$c1->where(array('parent' => '830','published' => '1'));
$c1->sortby('pagetitle','ASC');
$superCats = $modx->getCollection('modResource',$c1); 

foreach($superCats as $superCat) {

	$c2 = $modx->newQuery('modResource');
	$c2->where(array('parent' => $superCat->get('id'),'published' => '1'));
	$c2->sortby('pagetitle','ASC');
	$cats = $modx->getCollection('modResource',$c2); 

	foreach($cats as $cat) {
		$all_cat_parents_array[]=$cat->get('id');
	}

}



$c->where(array(
   'modResource.parent:IN' => $all_cat_parents_array,'published' => '1'
));
}
else if($modx->resource->get('parent') =="830"){  ######### SUPER CATS

	$c1 = $modx->newQuery('modResource');
	$c1->where(array('parent' => $modx->resource->id,'published' => '1'));
	$c1->sortby('pagetitle','ASC');
	$cats = $modx->getCollection('modResource',$c1); 

	foreach($cats as $cat) {
		$all_cat_parents_array[]=$cat->get('id');
	}
	
$c->where(array(
   'modResource.parent:IN' => $all_cat_parents_array,'published' => '1'
));
}
else
{
$c->where(array(
   'modResource.parent' => $modx->resource->id,'published' => '1'
));
}

if($_GET['prod_s']){	
	$c->where(array(
	   'modResource.content:LIKE' => '%'.$_GET['prod_s'].'%'
	));
}


if($_GET['s']){	
// 	$c->where(array(
// 	   'Prod.prod_'.$_GET['s'] => '1'
// 	));
}

if($_GET['b']){
// $c->where(array(
//    'Prod.companyID' => $_GET['b']
// ));
}


$total_results = $modx->getCount('modResource',$c);

$c->limit($limit,$offset); 
//$c->sortby('menuindex','ASC');



if($_GET['sort'] =="pop"){
$c->sortby('total_sales','DESC');
$c->sortby('pagetitle','ASC');
}
else if($_GET['sort'] =="low"){
$c->sortby('price','ASC');
$c->sortby('pagetitle','ASC');
}
else if($_GET['sort'] =="high"){
$c->sortby('price','DESC');
$c->sortby('pagetitle','ASC');
}
else
{
$c->sortby('pagetitle','ASC');
}




$products= $modx->getCollection('modResource',$c);
// $c->prepare();
//$sql = $c->toSQL();
//echo '['.$sql.']';



$total_pages = 'ceil($total_results / $limit)';

$alias = "[[~".$modx->resource->id."]]?$query";


$prodNum ='1';
foreach($products as $product ){
	
$reminder =$prodNum % 4;
$sales_pord ='';
$price_num='';
// $price = "$".sprintf('%0.2f',$product->get('price'));

 // if($product->get('sale_price') >"0"){
 // 	$price = '<del data-was="WAS"><span class="amount">$'.sprintf('%0.2f',$product->get('price')).'</del><ins data-now="NOW"><span class="amount">$'.sprintf('%0.2f',$product->get('sale_price')).'</span></ins>';
 // }

$new = $product->get('hide_children_in_tree');
// $inventory = $product->get('inventory');
$image_1 = $product->getTVValue('ProdImage1');

// $product_size = $modx->getObject('msProduct',array('id'=>$product->get('id'))); 
// $sizes =  $product_size->get('size');
// $size_prices =  $product_size->get('size_prices');

	if($sizes){		
		$inventory ='';
		foreach ($sizes as $key => $value) {

		$price_array = explode("/",$size_prices[$key]);
		$inventory = $inventory + $price_array[2];		
		
		if(!$sales_pord){
		if(!$price_num){
	    $price = "$".sprintf('%0.2f',$price_array[0]);
	    }
				if($price_array[2] >"0"){
					$price = '<del data-was="WAS"><span class="amount">$'.sprintf('%0.2f',$price_array[0]).'</del><ins data-now="NOW"><span class="amount">$'.sprintf('%0.2f',$price_array[2]).'</span></ins>';
					$sales_pord ='1';
				 }
			}
			$price_num++;
		}

	}

$sold_out ='';

if($inventory  == "0"){
$sold_out ='<span class="bag bag-onsale">Sold Out</span>';
}
else
{

	if($new =="1"){
	$sold_out ='<span class="bag bag-onsale">New</span>';
	}

}



echo'<div class="col-6 col-lg-4 g-mb-30">
<!-- Product -->
<figure class="g-pos-rel g-mb-20">
   <a href="[[~'.$product->get('id').']]"><img class="img-fluid" src="[[pthumb? &input=`'.$image_1.'` &options=`w=400&h=400`]]" alt="'.$product->get('pagetitle').'"></a>
</figure>

<div class="media">
  <!-- Product Info -->
  <div class="d-flex flex-column">
	<h4 class="h6 g-color-black mb-1">
	  <a class="u-link-v5 g-color-black g-color-primary--hover" href="[[~'.$product->get('id').']]">
		'.$product->get('pagetitle').'
	  </a>
	</h4>
	<span class="d-block g-color-black g-font-size-17">'.$price.'</span>[[!commerce.get_product? &product=`'.$product->get('id').'`]]
	  <a class="btn u-btn-primary g-font-size-13  g-py-1 g-px-1" href="[[~'.$product->get('id').']]">Details</a>
  </div>
</div>
<!-- End Product -->
</div>';

$prodNum++;								
}

echo'</div>';