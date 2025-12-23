<?php
include_once(MODX_CORE_PATH.'components/custom/common.inc.php');
$docID=$modx->resource->get('id');

if($_GET['del']){

$prod_del = $modx->getObject('modResource',array('id'=>$_GET['del'])); 


if($prod_del ){
$prod_del ->remove();

echo'<script>
$(\'.alert-success\').show();
$(\'#success_message\').html(\'Product deleted\');
setTimeout(function() { $(\'.alert-success\').fadeOut(); }, 5000);
</script>';

}

$modx->cacheManager->refresh();


}



$documentCat=$modx->getObject('modResource',$_GET['cat']);

//$c->prepare();
//print $c->toSQL();

$breadcrumb='<li class="active">'.$documentCat->get('pagetitle').' [[*pagetitle]]</li>';

$modx->setPlaceholder('breadcrumb',$breadcrumb);
?>
<script type="text/javascript">
<!--
function delete_this(a,b,c){
answer = confirm("Do you want to delete\n"+b)
if (answer !=0)
{
location = "[[~<?php echo $docID; ?>]]?cat=<?php echo $_GET['cat']; ?>"+c+"&del="+a;
}

}


function update_display_order(){
	document.gallery_order.submit();
}
//-->
</script>


 <h1 class="g-font-weight-300 g-font-size-28 g-color-black g-mb-30"><?php echo $documentCat->get('pagetitle'); ?> Products</h1>

            <div class="media-md align-items-center g-mb-30">
              <div class="d-flex g-mb-15 g-mb-0--md">       
              
                <a href="[[~71]]?cat=<?php echo $documentCat->get('id'); ?>" class="btn btn-md btn-xl--md u-btn-lightblue-v3 g-width-160--md g-font-size-12 g-font-size-default--md g-mb-10" >Add Product</a>
              </div>

              <div class="media d-md-flex align-items-center ml-auto">
                <div class="d-flex align-items-center">
                  
                </div>

                <div class="d-flex g-ml-15 g-ml-55--md">
                  <form >
                  <div class="input-group g-pos-rel g-width-320--md">
                <input type="hidden" name="cat" id="prod_cat" value="<?php echo $documentCat->get('id'); ?>" />
                    <input id="datatableSearch1" name="search" value="<?php echo $_REQUEST['search']; ?>" class="form-control g-font-size-default g-brd-gray-light-v7 g-brd-lightblue-v3--focus g-rounded-20 g-pl-20 g-pr-50 g-py-10" type="text" placeholder="Search products">
                    <button class="btn g-pos-abs g-top-0 g-right-0 g-z-index-2 g-width-60 h-100 g-bg-transparent g-font-size-16 g-color-lightred-v2 g-color-lightblue-v3--hover rounded-0" type="submit">
                      <i class="hs-admin-search g-absolute-centered"></i>
                    </button>
                      
                  </div>
                   </form>
                </div>
              </div>
            </div>


            <div class="g-mb-40">
              <div class="table-responsive">
                <table class="js-datatable table u-table--v3 u-editable-table--v1 g-color-black" data-dt-info="#datatableInfo1" data-dt-search="#datatableSearch1" data-dt-entries="#datatableEntries1" data-dt-pagination="datatablePagination1" data-dt-page-length="5" data-dt-is-responsive="false"
                data-dt-pagination-classes="list-inline text-right mb-0" data-dt-pagination-items-classes="list-inline-item g-hidden-sm-down" data-dt-pagination-links-classes="u-pagination-v1__item u-pagination-v1-2 g-bg-lightblue-v3--active g-color-white--active g-brd-gray-light-v7 g-brd-lightblue-v3--hover g-brd-lightblue-v3--active g-rounded-4 g-py-8 g-px-15"
                data-dt-pagination-next-classes="list-inline-item" data-dt-pagination-next-link-classes="u-pagination-v1__item u-pagination-v1-2 g-brd-gray-light-v7 g-brd-lightblue-v3--hover g-rounded-4 g-py-8 g-px-12" data-dt-pagination-next-link-markup='<span class="g-line-height-1 g-valign-middle" aria-hidden="true"><i class="hs-admin-angle-right"></i></span><span class="sr-only">Next</span>'
                data-dt-pagination-prev-classes="list-inline-item" data-dt-pagination-prev-link-classes="u-pagination-v1__item u-pagination-v1-2 g-brd-gray-light-v7 g-brd-lightblue-v3--hover g-rounded-4 g-py-8 g-px-12" data-dt-pagination-prev-link-markup='<span class="g-line-height-1 g-valign-middle" aria-hidden="true"><i class="hs-admin-angle-left"></i></span><span class="sr-only">Prev</span>'>
                  <thead>
                    <tr>
                     <th>
                        <div class="media">
                          <div class="d-flex align-self-center"></div>                        
                        </div>
                      </th>

                      <th>
                        <div class="media">
                          <div class="d-flex align-self-center">Name</div>                        
                        </div>
                      </th>
 						<th>
                        <div class="media">
                          <div class="d-flex align-self-center">Status</div>                     
                        </div>
                      </th>
               
                       <th>
                        <div class="media">
                          <div class="d-flex align-self-center">Inventory</div>                     
                        </div>
                      </th>
                      <th>
                        <div class="media">
                          <div class="d-flex align-self-center"></div>                     
                        </div>
                      </th>
                     
                       <th></th>
                 
                    </tr>
                  </thead>

                  <tbody>
                  
<?php
/*
echo'<div class="row">
<div class="col-xs-12">
	<div class="box">
		<div class="box-header">
		<h3 class="box-title"><b>'.$documentCat->get('pagetitle').'</b>
		&nbsp;&nbsp;&nbsp;&nbsp;
		<a class="btn btn-primary btn-sm" href="[[~57]]?id='.$documentCat->get('id').'">Edit<i class="fa fa-edit"></i></a>
			&nbsp;&nbsp;&nbsp;&nbsp;<a class="btn btn-success btn-sm" href="[[~5]]?cat='.$documentCat->get('id').'">Add Product <i class="fa fa-plus-circle"></i></a>
			 </h3>
						
			<div class="box-tools">
	
			</div>
		</div><!-- /.box-header -->
		<div class="box-body table-responsive no-padding">
			<table class="table table-hover">
				<tr>
					<th>Name</th>
<th>Inventrory</th>
				
				
				</tr>';


echo'<tr><td colspan="2">';

echo'<ul class="todo-list slide-list" id="products_list">';

*/


$c = $modx->newQuery('modResource');
$c->where(array('parent' => $_GET['cat']));

if($_GET['search']){
	$c->where(array(
		'pagetitle:LIKE' => '%'.$_GET['search'].'%',
		'OR:descriptions:LIKE' => '%'.$_GET['search'].'%'
	));
}


$c->sortby('pagetitle','ASC');
$products = $modx->getCollection('modResource',$c); 



	if($products){
	
		foreach($products as $product){




$new ='';
if($product->get('hide_children_in_tree') =="1"){
$new ='<i class="status text-red">New</i>';
}

$status ='<i class="status text-green" >Active</i>';
if($product->get('published') !="1"){
$status ='<i class="status text-red">Inactive</i>';
}

$sizes =  $product->get('size');
$size_prices =  $product->get('size_prices');

$prod_inventory='';

$size_prices_up ='';
if($sizes){		

	foreach ($sizes as $key => $value) {
	$price_array = explode("/",$size_prices[$key]);
	$price= $price_array[0].'/'.$price_array[1].'/'.$price_array[2];

	if($price_array[1] ==""){
	$price_array[1] ="0";
	}

	if($price_array[2] ==""){
	$price_array[2] ="0";
	}

	$size_prices_up[$key]= $price_array[0].'/'.$price_array[1].'/'.$price_array[2];

		if($price_array[3] =="0"){
		$prod_inventory .= '<span class="text-red" >'.$value.' - '.$price_array[3]."</span><br />";
		}
		else
		{
		$prod_inventory .= '<span class="text-green" >'.$value.' - '.$price_array[3]."</span><br />";
		}
		
	}

}
else
{
	if($product->get('inventory') =="0"){
		$prod_inventory .= '<span class="text-red" >'.$product->get('inventory')."</span><br />";
		}
		else
		{
		$prod_inventory .= '<span class="text-green" >'.$product->get('inventory')."</span><br />";
		}
}

$editID ="6";	
	
/* 
echo'<tr>
		<td>'.$product->get('pagetitle').' '.$status.'</td>
			<td>'.$prod_inventory.'</td>
		<td>';
		
$editID ="44";	
		echo'

		<a class="btn btn-success btn-sm" href="[[~114]]?id='.$product->get('id').'&cat='.$documentCat->get('id').'">Reviews <i class="fa fa-edit"></i></a>	
		
		
		<a class="btn btn-primary btn-sm"" href="[[~'.$editID.']]?id='.$product->get('id').'">edit <i class="fa fa-edit"></i></a> <a class="btn btn-danger btn-sm" href="#"  onclick=" delete_this('.$product->get('id').',\''.addslashes($product->get('pagetitle')).'\','.$_GET['cat'].');return false;" >delete <i class="fa fa-trash-o"></i></a></td>
	</tr>';
*/		
	$favorite ='';
	if($product->get('favorite') =="1"){
			$favorite= '<i class="status text-blue">Home display</i>';
	}
	
/*	
	 echo'<li class="customOptions productOrder_'.$product->get('id').'" id="productOrder_'.$product->get('id').'"   >
	<!-- drag handle -->
	<span class="handle">
		<i class="fa fa-ellipsis-v"></i>
		<i class="fa fa-ellipsis-v"></i>
	</span>  
              
	<!-- todo text -->
	<span style="width:300px;  display: inline-block;" class="prod_sizes">'.$product->get('pagetitle').' '.$status.' '.$new.' '.$favorite.'</span>
	<!-- Emphasis label -->
<span style="width:300px;  display: inline-block;"  class="prod_prices" >'.$prod_inventory.'</span>
<span style="width:200px;  display: inline-block;" class="prod_prices" >
<a class="btn btn-primary btn-sm"" href="[[~70]]?id='.$product->get('id').'">edit <i class="fa fa-edit"></i></a>

<a class="btn btn-danger btn-sm" href="#"  onclick="delete_this('.$product->get('id').',\''.addslashes($product->get('pagetitle')).'\');return false;" >delete <i class="fa fa-trash-o"></i></a>
</span>
<span style="width:100px;  display: inline-block;" class="prod_prices" id="price_inventory_'.$value.'">'.$price_array[2].'</span>

	<!-- General tools such as edit or delete-->
	<div class="tools">
	
	</div>
</li>';	

*/


echo'<tr>';

if($product->get('image')){
echo'<td><a href="[[~70]]?id='.$product->get('id').'"><img style="max-width:80px; max-height:80px"  src="assets/images/'.$product->get('image').'" /></a></td>';
}
else
{
 echo'<td></td>';
}
  echo'<td><a href="[[~70]]?id='.$product->get('id').'">'.$product->get('pagetitle').'</a></td>
  <td>'.$status.'</td>
 <td>'.$prod_inventory.'</td>
  <td>
<a class="js-edit u-link-v5 g-color-gray-light-v6 g-color-lightblue-v3--hover" href="[[~70]]?id='.$product->get('id').'">
	<i class="hs-admin-pencil"></i>
  </a>

	 <a class="u-link-v5 g-color-gray-light-v6 g-color-lightblue-v3--hover g-text-underline--none--hover g-ml-12 deleteconf" id="'.$product->get('id').'" data-toggle="modal" href="#">
	<i class="hs-admin-trash"></i>
  </a>
  

  </td>
</tr>';


		}
		
		



		}
	

?>


                  </tbody>
                </table>
              </div>
            </div>

[[$alertModal]]

    
            <div class="media align-items-center g-mb-45">
              <div id="datatableInfo1" class="media-body"></div>

<nav id="datatablePagination2" class="d-flex ml-auto" aria-label="Page Navigation">
<ul class="list-inline text-right mb-0">	
[[+previous]] [[+pages]]	[[+next]]
	
	</ul></nav>
 </div>
    
  
<?