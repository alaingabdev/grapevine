<?php
include_once(MODX_CORE_PATH.'components/custom/common.inc.php');



$path = MODX_CORE_PATH . 'components/custom/';
$result = $modx->addPackage('custom',$path.'model/','modx_cust_');


if($_GET['id']){
$editID = $_GET['id'];
}

if($_POST['id']){
$editID = $_POST['id'];
}



if($_GET['dup']){

$product_dup = $modx->getObject('msProduct',array('id'=>$_GET['dup'])); 

if($product_dup){
$dup_prod_name = $product_dup->get('pagetitle').' duplicate';
$alias = str_replace("/","-",$dup_prod_name);

$product = $modx->newObject('msProduct'); 

$published ='0';

$product->set('published',$published);
$product->set('searchable',$published);
$product->set('template','16');
$product->set('alias',$product->cleanAlias($alias));
$product->set('pagetitle',$dup_prod_name);
$product->set('description',$product_dup->get('description'));

/*
$product->set('image',$product_dup->get('image'));
$product->set('image_1',$product_dup->get('image_1'));
$product->set('image_2',$product_dup->get('image_2'));
$product->set('image_3',$product_dup->get('image_3'));
$product->set('image_4',$product_dup->get('image_4'));
$product->set('image_5',$product_dup->get('image_5'));
$product->set('image_6',$product_dup->get('image_6'));
$product->set('image_7',$product_dup->get('image_7'));
$product->set('image_8',$product_dup->get('image_8'));
$product->set('image_9',$product_dup->get('image_9'));
*/

$product->set('thumb',$product_dup->get('thumb'));

$product->set('inventory',$product_dup->get('inventory'));
$product->set('price',$product_dup->get('price'));
$product->set('sale_price',$product_dup->get('sale_price'));
$product->set('wholesale_price',$product_dup->get('wholesale_price'));

$product->set('size',$product_dup->get('size'));
$product->set('size_prices',$product_dup->get('size_prices'));
$product->set('additional_options',$product_dup->get('additional_options'));

$product->set('descriptions',$product_dup->get('descriptions'));
$product->set('settings',$product_dup->get('settings'));
$product->set('video_code',$product_dup->get('video_code'));

$product->set('menutitle',$dup_prod_name);
$product->set('parent',$product_dup->get('parent'));
$product->set('sizeID',$product_dup->get('sizeID'));
$product->set('companyID',$product_dup->get('companyID'));

$product->set('prod_men',$product_dup->get('prod_men'));
$product->set('prod_women',$product_dup->get('prod_women'));
$product->set('prod_kids',$product_dup->get('prod_kids'));

$product->save();


$c = $modx->newQuery('msProductOption');
$c->where(array('product_id' => $_GET['dup']));
$c->sortby('display_order');
$dup_prod_options = $modx->getCollection('msProductOption',$c); 

if($dup_prod_options){

	foreach($dup_prod_options as $dup_prod_option) {

		$prod_option_add = $modx->newObject('msProductOption');
		$prod_option_add->set('product_id',$product->get('id'));
		$prod_option_add->set('key',$dup_prod_option->get('key'));
		$prod_option_add->set('value',$dup_prod_option->get('value'));
		$prod_option_add->set('display_order',$dup_prod_option->get('display_order'));
		$prod_option_add->save();

	}

} 

$editProdUrl = $modx->makeUrl('70').'?id='.$product->get('id');
$modx->sendRedirect($editProdUrl);

}

}

$prod_parents_array[]= '1';
############ GET ALL PROD PARENTS FOR CACHE CLEARING
$c = $modx->newQuery('modResource');
$c->where(array('template' => '8'));
$prod_parents = $modx->getCollection('modResource',$c);

foreach($prod_parents as $prod_parent) {
$prod_parents_array[]= $prod_parent->get('id');
} 


$prod_parents_list = implode(",", $prod_parents_array);






if($_POST['action'] =="update"){

$product = $modx->getObject('msProduct',array('id'=>$editID)); 

if($product){

$clear_all_cache ='';
if($_POST['prod_status'] != $product->get('prod_status')){
$clear_all_cache ='1';
}

$published ='0';
$publish_time ='0';
if($_POST['prod_status'] =="1"){
$published ='1';
$publish_time =time();
}

$favorite ='0';
if($_POST['favorite'] =="1"){
$favorite ='1';
if($published =="0"){
$favorite ='0';
}
}

$hide_children_in_tree ='0';
if($_POST['hide_children_in_tree'] =="1"){
$hide_children_in_tree ='1';
}

$alias = str_replace("/","-",$_POST['prod_name']);
############ CREATE TEST ALIAS
$test_alias = $modx->newObject('modResource');
$test_alias->set('alias',$test_alias->cleanAlias($alias));

############ CHECK FOR DUP ALIAS
$c = $modx->newQuery('modResource');
$c->where(array('parent' => $_POST['parent'],'alias'=>$test_alias->get('alias'),'id:!='=>$product->get('id')));

$dup_category = $modx->getCollection('modResource',$c); 

if($dup_category){
 $alias =  $alias.'-'.count($dup_category);
}


$product->set('publishedon',$publish_time);
$product->set('published',$published);
$product->set('searchable',$published);
$product->set('favorite',$favorite);

$product->set('hide_children_in_tree',$hide_children_in_tree);

$product->set('alias',$product->cleanAlias($alias));
$product->set('pagetitle',$_POST['prod_name']);
$product->set('pub_date','0');
$product->set('editedon',time());
$product->set('content',$_POST['prod_name'].' '.$_POST['description'].' '.$_POST['descriptions']);
$product->set('description',$_POST['description']);
$product->set('parent',$_POST['parent']);

$product->set('descriptions',$_POST['descriptions']);
$product->set('settings',str_replace("/assets/","assets/",str_replace("//","/",$_POST['settings'])));
$product->set('video_code',$_POST['video_code']);

$product->set('image',str_replace("/assets/","assets/",str_replace("//","/",$_POST['prod_image'])));
$product->set('image_1',str_replace("/assets/","assets/",str_replace("//","/",$_POST['prod_image_1'])));
$product->set('image_2',str_replace("/assets/","assets/",str_replace("//","/",$_POST['prod_image_2'])));
$product->set('image_3',str_replace("/assets/","assets/",str_replace("//","/",$_POST['prod_image_3'])));
$product->set('image_4',str_replace("/assets/","assets/",str_replace("//","/",$_POST['prod_image_4'])));
$product->set('image_5',str_replace("/assets/","assets/",str_replace("//","/",$_POST['prod_image_5'])));
$product->set('image_6',str_replace("/assets/","assets/",str_replace("//","/",$_POST['prod_image_6'])));
$product->set('image_7',str_replace("/assets/","assets/",str_replace("//","/",$_POST['prod_image_7'])));
$product->set('image_8',str_replace("/assets/","assets/",str_replace("//","/",$_POST['prod_image_8'])));
$product->set('image_9',str_replace("/assets/","assets/",str_replace("//","/",$_POST['prod_image_9'])));

$product->set('image_caption',$_POST['image_caption']);
$product->set('image_caption_1',$_POST['image_caption_1']);
$product->set('image_caption_2',$_POST['image_caption_2']);
$product->set('image_caption_3',$_POST['image_caption_3']);
$product->set('image_caption_4',$_POST['image_caption_4']);
$product->set('image_caption_5',$_POST['image_caption_5']);
$product->set('image_caption_6',$_POST['image_caption_6']);
$product->set('image_caption_7',$_POST['image_caption_7']);
$product->set('image_caption_8',$_POST['image_caption_8']);
$product->set('image_caption_9',$_POST['image_caption_9']);

$product->set('thumb',str_replace("/assets/","assets/",str_replace("//","/",$_POST['prod_image_4'])));

$product->set('inventory',$_POST['inventory']);
$product->set('price',$_POST['price']);
$product->set('sale_price',$_POST['sale_price']);
$product->set('wholesale_price',$_POST['wholesale_price']);
$product->set('skew_num',$_POST['skew_num']);

$product->set('companyID',$_POST['companyID']);
$product->set('sizeID',$_POST['sizeID']);
$product->set('colorID',$_POST['colorID']);
$product->set('printID',$_POST['printID']);

$product->set('prod_men',$_POST['prod_men']);
$product->set('prod_women',$_POST['prod_women']);
$product->set('prod_kids',$_POST['prod_kids']);

$product->save();


$modx->cacheManager->refresh();

$modx->setPlaceholder('preview_url',str_replace(".html","",$modx->makeUrl($_POST['parent'])).'/'.$product->get('alias').'.html');

}

echo'<script>
$(\'.alert-success\').show();
$(\'#success_message\').html(\'Product Updated.\');
setTimeout(function() { $(\'.alert-success\').fadeOut(); }, 5000);
</script>';

}

if($_POST['action'] =="add"){

$product = $modx->newObject('msProduct'); 

$published ='0';

$product->set('published',$published);
$product->set('searchable',$published);

$hide_children_in_tree ='0';
if($_POST['hide_children_in_tree'] =="1"){
$hide_children_in_tree ='1';
}

$product->set('hide_children_in_tree',$hide_children_in_tree);

$alias = str_replace("/","-",$_POST['prod_name']);
############ CREATE TEST ALIAS
$test_alias = $modx->newObject('modResource');
$test_alias->set('alias',$test_alias->cleanAlias($alias));

############ CHECK FOR DUP ALIAS
$c = $modx->newQuery('modResource');
$c->where(array('parent' => $_POST['parent'],'alias'=>$test_alias->get('alias')));

$dup_category = $modx->getCollection('modResource',$c); 

if($dup_category){
 $alias =  $alias.'-'.count($dup_category);
}

$product->set('template','16');
$product->set('alias',$product->cleanAlias($alias));
$product->set('pagetitle',$_POST['prod_name']);

$product->set('descriptions',$_POST['descriptions']);
$product->set('settings',$_POST['settings']);
$product->set('video_code',$_POST['video_code']);

$product->set('menutitle',$_POST['prod_name']);
$product->set('parent',$_POST['parent']);
$product->set('sizeID',$_POST['sizeID']);
$product->set('colorID',$_POST['colorID']);
$product->set('companyID',$_POST['companyID']);

$product->set('prod_men',$_POST['prod_men']);
$product->set('prod_women',$_POST['prod_women']);
$product->set('prod_kids',$_POST['prod_kids']);

$product->save();

$editProdUrl = $modx->makeUrl('70').'?id='.$product->get('id');
$modx->sendRedirect($editProdUrl);

$size_added ='1';	


clearDocsCache($prod_parents_list);
//clearDocsCache($prod_parents_list);
$modx->cacheManager->refresh();
echo'<script>
$(\'.alert-success\').show();
$(\'#success_message\').html(\'Product Added.\');
setTimeout(function() { $(\'.alert-success\').fadeOut(); }, 5000);
</script>';
}



$button_action ="Save";
if($action =="update"){
$product = $modx->getObject('msProduct',array('id'=>$editID)); 
$sizes =  $product->get('size');
$size_prices =  $product->get('size_prices');
$colors =  $product->get('color');
$product_image = $product->get('image');
$image_caption = $product->get('image_caption');

if($product->get('link_attributes')){
$store_directory = $product->get('link_attributes').'/';
}
else
{

$product->set('link_attributes',$product->get('alias'));
$product->save();
$filedir = $_SERVER['DOCUMENT_ROOT'].'/assets/images/products/'.$product->get('alias').'/'; // the directory for the original image
	###### CREATE PARTNER DIR IF DOESN'T EXIST
	if (!file_exists($filedir)) {
	   mkdir($filedir, 0755);
	}
}




$prod_status = $product->get('published');
$favorite = $product->get('favorite');


$hide_children_in_tree = $product->get('hide_children_in_tree'); 
$pagetitle = $product->get('pagetitle');
$description = $product->get('description');

$descriptions = $product->get('descriptions');
$settings = $product->get('settings');
$video_code = $product->get('video_code');

$inventory = $product->get('inventory');
$price = $product->get('price');
$sale_price = $product->get('sale_price');
$wholesale_price = $product->get('wholesale_price');
$skew_num = $product->get('skew_num');

if($price =="0"){
//$price ='';
}

if($wholesale_price =="0"){
$wholesale_price ='';
}

$companyID =  $product->get('companyID');
$sizeID =  $product->get('sizeID');
$printID =  $product->get('printID');
$colorID =  $product->get('colorID');

$prod_men =  $product->get('prod_men');
$prod_women =  $product->get('prod_women');
$prod_kids =  $product->get('prod_kids');


$parent =  $product->get('parent');

########### Additional OPTIONs
$additional_options =  $product->get('additional_options');
$optionKeys = $product->getOptionKeys();
$options = $modx->call('msProductData', 'loadOptions', array(&$modx, $editID));


$c = $modx->newQuery('msOption');
$all_options = $modx->getCollection('msOption',$c); 

if($all_options){
	foreach($all_options as $all_option) {
	$caption_options_array[$all_option->get('key')] = $all_option->get('caption');
	}
}

if(!$_POST['action']){
$modx->setPlaceholder('preview_url',$modx->makeUrl($product->get('id')));
}
$button_action ="Update";
}

$store_directory = 'products/'.$store_directory;

$filedir_check = $_SERVER['DOCUMENT_ROOT'].'/assets/images/'.$store_directory; // the directory for the original image
	###### CREATE PARTNER DIR IF DOESN'T EXIST
	if (!file_exists($filedir_check)) {
	  mkdir($filedir_check, 0755);
	}



if(!$size_added){


?>
 <script src="/assets/admin-templates/js/jquery-ui-1.10.3.min.js" type="text/javascript"></script>



<style>
[aria-labelledby] {
    opacity: 1;
}



.todo-list {
  margin: 0;
  padding: 0px 0px;
  list-style: none;
}
.todo-list > li {
  -webkit-border-radius: 2px;
  -moz-border-radius: 2px;
  border-radius: 2px;
  padding: 10px;
  background: #f3f4f5;
  margin-bottom: 2px;
  border-left: 2px solid #e6e7e8;
  color: #444;
}
.todo-list > li:last-of-type {
  margin-bottom: 0;
}
.todo-list > li.danger {
  border-left-color: #f56954;
}
.todo-list > li.warning {
  border-left-color: #f39c12;
}
.todo-list > li.info {
  border-left-color: #00c0ef;
}
.todo-list > li.success {
  border-left-color: #00a65a;
}
.todo-list > li.primary {
  border-left-color: #3c8dbc;
}
.todo-list > li > input[type='checkbox'] {
  margin: 0 10px 0 5px;
}
.todo-list > li .prod_sizes {
  display: inline-block;
  margin-left: 5px;
  font-weight: 600;
  width:100px;
}
.todo-list > li .label {
  margin-left: 10px;
  font-size: 9px;
}
.todo-list > li .tools {
  display: none;
  float: right;
  color: #f56954;
}
.todo-list > li .tools > .fa,
.todo-list > li .tools > .glyphicon,
.todo-list > li .tools > .ion {
  margin-right: 5px;
  cursor: pointer;
}
.todo-list > li:hover .tools {
  display: inline-block;
}
.todo-list > li.done {
  color: #999;
}
.todo-list > li.done .text {
  text-decoration: line-through;
  font-weight: 500;
}
.todo-list > li.done .label {
  background: #eaeaec !important;
}
.todo-list .handle {
  display: inline-block;
  cursor: move;
  margin: 0 5px;
}
</style>

<div class="h-100 g-brd-around g-brd-gray-light-v7 g-rounded-4 g-pa-15 g-pa-20--md">
                  <form class="js-validate" id="save_prod_form" name="save_prod_form"  method="post" >
                  <input type="hidden" name="id" value="<?php echo $_REQUEST['id']; ?>" />
                  	<input type="hidden" name="editID" id="editID" value="<?php echo $_REQUEST['id']; ?>" />
                      <input type="hidden" name="action" value="<?php echo $action; ?>" />
                    <header>
                      <h2 class="text-uppercase g-font-size-12 g-font-size-default--md g-color-black mb-0">[[*pagetitle]]  <?php if($action =="update"){ echo'<a href="[[+preview_url]]" target="_blank" style="font-size:10px">Preview Page</a>';} ?></h2>
                    </header>

                    <hr class="d-flex g-brd-gray-light-v7 g-my-15 g-my-30--md">
 
 <div class="row g-mb-20">
  <div class="col-md-3 align-self-center g-mb-5 g-mb-0--md">
	<label class="mb-0" >Category</label>
  </div>

  <div class="col-md-9 align-self-center">
	<div class="form-group g-pos-rel mb-0">
<select name="parent" id="prod-cat">
<?php

$top_c = $modx->newQuery('modResource');
$top_c->where(array('parent' => '83'));
$top_c->sortby('pagetitle','ASC');
$top_cats = $modx->getCollection('modResource',$top_c); 
foreach($top_cats as $top_cat) {

echo'<option value="'.$top_cat->get('id').'" disabled>'.$top_cat->get('pagetitle').'</option>';

$c = $modx->newQuery('modResource');
$c->where(array('parent' => $top_cat->get('id')));
$c->sortby('pagetitle','ASC');
$cats = $modx->getCollection('modResource',$c); 
foreach($cats as $cat) {

$selected ='';

if($cat->get('id') == $parent){
$selected =' selected ';
}

echo'<option value="'.$cat->get('id').'" '.$selected.' >&nbsp;&nbsp;'.$cat->get('pagetitle').'</option>';

}


}

?>

</select> 
 	</div>
  </div>
</div>
         
 
 
 
 
                    
<div class="row g-mb-20">
  <div class="col-md-3 align-self-center g-mb-5 g-mb-0--md">
	<label class="mb-0" >Name</label>
  </div>

  <div class="col-md-9 align-self-center">
	<div class="form-group g-pos-rel mb-0">

	  <input id="prod_name" name="prod_name" class="form-control form-control-md   g-rounded-4 g-px-20 g-py-12" type="text" value="<?php echo $pagetitle; ?>" required="required" data-msg="Enter Product Name"
	  data-error-class="u-has-error-v3" data-success-class="has-success" aria-required="true">
	</div>
  </div>
</div>
                    

					
<?php if($action =="update"){ ?>			


<div class="row g-mb-20">
  <div class="col-md-3  g-mb-5 g-mb-0--md">
	<label class="mb-0" >Product Image<br /><span style="font-size:12px"><i>(600 x 600 pixels)</i></span></label>
  </div>

  <div class="col-md-9 align-self-center">
	<div class="form-group g-pos-rel mb-0">
<?php
if($product_image){
echo'<div id="prod_image_img"><img style="max-width:250px" src="assets/images/'.$product_image.'" /></div>';
}
else
{
echo'<div id="prod_image_img"></div>';
}

echo'<input  class="form-control" type="text" type="text" style="width:300px;display: inline-block;" id="prod_image" name="prod_image" required="required" value="'.str_replace('assets/images/','',$product_image).'">
<a href="#" onclick="imageBrowser(\'assets/filemanager/dialog.php?type=1&field_id=prod_image&relative_url=0&fldr='.$store_directory.'\');return false;"	 class="btn btn-sm   u-btn-lightblue-v3 g-font-size-default--sm" >Select</a> ';
?>
	</div>
  </div>
</div>


<div class="row g-mb-20">
  <div class="col-md-3 align-self-center g-mb-5 g-mb-0--md">
	<label class="mb-0" >Caption</label>
  </div>

  <div class="col-md-9 align-self-center">
	<div class="form-group g-pos-rel mb-0">

	  <input id="image_caption" name="image_caption" class="form-control form-control-md   g-rounded-4 g-px-20 g-py-12" type="text" value="<?php echo $image_caption; ?>" >
	</div>
  </div>
</div><hr > 

<?php

for ($x = 1; $x <= 9; $x++) {

$url='';

$Image = $product->get('image_'.$x);
$Caption  = $product->get('image_caption_'.$x);


echo'<div class="row g-mb-20">
  <div class="col-md-3  g-mb-5 g-mb-0--md">
  	<label class="mb-0" >Product Image '.$x.'<br /><span style="font-size:12px"><i>(600 x 600 pixels)</i></span></label>
  </div>

  <div class="col-md-9 align-self-center">
	<div class="form-group g-pos-rel mb-0">';

if($Image){
echo'<div id="Image'.$x.'_img"><img style="max-width:250px" src="assets/images/'.$Image.'" /></div>';
}
else
{
echo'<div id="Image'.$x.'_img"></div>';
}

echo'<input  class="form-control" type="text" type="text" style="width:300px;display: inline-block;" id="prod_image_'.$x.'" name="prod_image_'.$x.'"  value="'.str_replace('assets/images/','',$Image).'">
<a href="#" onclick="imageBrowser(\'assets/filemanager/dialog.php?type=1&field_id=prod_image_'.$x.'&relative_url=0&fldr='.$store_directory.'\');return false;"	 class="btn btn-sm   u-btn-lightblue-v3 g-font-size-default--sm" >Select</a> ';

	echo'</div>
  </div>
</div>';

 echo'<div class="row g-mb-20">
  <div class="col-md-3 align-self-center g-mb-5 g-mb-0--md">
	<label class="mb-0" >Caption '.$x.'</label>
  </div>

  <div class="col-md-9 align-self-center">
	<div class="form-group g-pos-rel mb-0">

	  <input id="image_caption_'.$x.'" name="image_caption_'.$x.'" class="form-control form-control-md   g-rounded-4 g-px-20 g-py-12" type="text" value="'.$Caption.'" >
	</div>
  </div>
</div><hr >';                  
}
?>





 

<div class="row g-mb-20">
  <div class="col-md-3 align-self-center g-mb-5 g-mb-0--md">
	<label class="mb-0" >Skew#</label>
  </div>

  <div class="col-md-9 align-self-center">
	<div class="form-group g-pos-rel mb-0">

	  <input id="skew_num" name="skew_num" class="form-control form-control-md   g-rounded-4 g-px-20 g-py-12" type="text" value="<?php echo $skew_num; ?>"  data-msg="Enter Product Name"
	  data-error-class="u-has-error-v3" data-success-class="has-success" >
	</div>
  </div>
</div>

<div class="row g-mb-20">
  <div class="col-md-3 align-self-center g-mb-5 g-mb-0--md">
	<label class="mb-0" >Price</label>
  </div>

  <div class="col-md-9 align-self-center">
	<div class="form-group g-pos-rel mb-0">

	  <input id="price" name="price" class="form-control form-control-md   g-rounded-4 g-px-20 g-py-12" type="text" value="<?php echo $price; ?>" required="required" data-msg="Enter Product Name"
	  data-error-class="u-has-error-v3" data-success-class="has-success" aria-required="true">
	</div>
  </div>
</div>





<!--
<div class="form-group">
<label for="exampleInputEmail1">Wholesale Price</label>
<input  class="form-control" name="wholesale_price" id="wholesale_price" placeholder="Enter Wholesale Price" value="<?php echo $wholesale_price; ?>" >
</div>
-->


<div class="row g-mb-20">
  <div class="col-md-3 align-self-center g-mb-5 g-mb-0--md">
	<label class="mb-0" >Sale Price</label>
  </div>

  <div class="col-md-9 align-self-center">
	<div class="form-group g-pos-rel mb-0">

	  <input id="sale_price" name="sale_price" class="form-control form-control-md   g-rounded-4 g-px-20 g-py-12" type="text" value="<?php echo $sale_price; ?>" required="required" data-msg="Enter Product Name"
	  data-error-class="u-has-error-v3" data-success-class="has-success" aria-required="true">
	</div>
  </div>
</div>



<div class="row g-mb-20">
  <div class="col-md-3 align-self-center g-mb-5 g-mb-0--md">
	<label class="mb-0" >Inventory</label>
  </div>

  <div class="col-md-9 align-self-center">
	<div class="form-group g-pos-rel mb-0">

	  <input id="inventory" name="inventory" class="form-control form-control-md   g-rounded-4 g-px-20 g-py-12" type="text" value="<?php echo $inventory; ?>" required="required" data-msg="Enter Product Name"
	  data-error-class="u-has-error-v3" data-success-class="has-success" aria-required="true">
	</div>
  </div>
</div>






<div class="row g-mb-20">
	  <div class="col-md-3  g-mb-5 g-mb-0--md">
		<label class="mb-0" >Description</label>
	  </div>

	  <div class="col-md-9 align-self-center">
		<div class="form-group g-pos-rel mb-0">
			<textarea id="descriptions" name="descriptions" class="texteditor form-control form-control-md  g-rounded-4 g-px-20 g-py-12" rows="5"><?php echo $descriptions; ?></textarea>
		</div>
	  </div>
	</div>



<div class="form-group">
<label for="exampleInputEmail1">Product Options</label>

<ul class="todo-list">	
<li>
	<span class="handle"></span> 
	<span class="prod_sizes">Options</span>
<span style="width:100px;  display: inline-block;"  class="prod_prices">Regular Price</span>
<span style="width:100px;  display: inline-block;"  class="prod_prices">Wholesale</span>
<span style="width:100px;  display: inline-block;" class="prod_prices" >Sales Price</span>
<span style="width:100px;  display: inline-block;" class="prod_prices" >Inventory</span>
	<div class="tools">
		
	</div>
</li>
</ul>
<ul class="todo-list size-list" id="prod-sizes"></ul>

</div>

<div class="box-footer clearfix no-border">
<button id="add_size" rel="<?php echo $editID; ?>" class="btn btn-default pull-right demo" >
<i class="fa fa-plus"></i>
Add options
</button>
</div>


<div class="form-group">
<label for="exampleInputEmail1">Additional Options Menu <a href="[[~101]]">Create New Menu</a></label>

<?php
/*
echo'<pre>';
  print_r($options);
  echo'</pre>';
  
 
 echo'<pre>';
  print_r($optionKeys);
  echo'</pre>';
   

 echo'<pre>';
  //print_r($additional_options);
  echo'</pre>';

*/


$c = $modx->newQuery('msOption');
$all_options = $modx->getCollection('msOption',$c); 

if($all_options){

echo'<div class="form-group">
<select name="additionalOptionID" id="additionalOptionID">';

	foreach($all_options as $option) {

	$additional_options_array[$option->get('id')] = $option->get('key');

		if(!in_array($option->get('id'),$additional_options)){
		echo'<option value="'.$option->get('id').'" '.$selected.' >'.$option->get('caption').'</option>';
		$option_avail ='1';
		}
	}

	if(!$option_avail){
	echo'<option value="" >No Additional Options Available</option>';
	}
echo'</select>';

	if($option_avail){
	echo' <button type="button" id="add-additional-option" class="btn btn-success btn-sm">Add</button>';
	}

echo'</div>';

}

echo'<ul id="sort_additional" class=" sort_additional ui-sortable" style="list-style: none;">';

if($additional_options){

foreach ($additional_options as $key => $value){

echo'<li id="sort_additional_'.$value.'" class="customOptions "> <div style="padding-bottom:10px"><span class="handle" style="cursor: move;">
<i class="fa fa-ellipsis-v"></i>
<i class="fa fa-ellipsis-v"></i>
</span> <b>'.$caption_options_array[$additional_options_array[$value]].'</b> <a href="#" style="color: red;" class="fa fa-trash-o  additional-option-delete" id="'.$value.'" data-id="'.$additional_options_array[$value].'" rel="'.$options[$additional_options_array[$value].'.caption'].'"></a></div>
<script>
$(function () {
$(".'.$additional_options_array[$value].'").sortable({
        placeholder: "sort-highlight",
        handle: ".handle",
        forcePlaceholderSize: true,
        zIndex: 999999,
		update : function () {
var order = $(\'.'.$additional_options_array[$value].'\').sortable(\'serialize\');
jQuery.ajax({
    type: "POST",
    dataType:"json",
    url: "assets/components/custom/connector.php?action=sizes",
    data: order+\'&prodID=\'+$("#editID").val()+\'&orderOptions='.$additional_options_array[$value].'\',
    success: function(data) {
     showAndDismissAlert(\'success\', \'Options Order Updated\');
      }
});  
		}
	}).disableSelection();
});	
</script>';

echo'<div class="form-group">

<ul class="todo-list">	
<li>
	<span class="handle"></span> 
	<span class="prod_sizes">Values</span>
	<div class="tools"></div>
</li>
</ul>
<ul class="todo-list '.$additional_options_array[$value].'" id="'.$additional_options_array[$value].'">';

$c = $modx->newQuery('msProductOption');
$c->where(array('product_id' => $editID,'key' => $additional_options_array[$value]));
$c->sortby('display_order');
$prod_options = $modx->getCollection('msProductOption',$c); 


if($prod_options){

foreach($prod_options as $prod_option) {

echo'<li id="'.$additional_options_array[$value].'_'.$prod_option->get('id').'" class="customOptions '.$additional_options_array[$value].'_'.$prod_option->get('id').'">
<span class="handle">
<i class="fa fa-ellipsis-v"></i>
<i class="fa fa-ellipsis-v"></i>
</span>
<span class="prod_sizes">'.$prod_option->get('value').'</span><div class="tools">
<i class="fa fa-trash-o option-delete" rel="'.$prod_option->get('value').'" id="'.$prod_option->get('id').'" data-key-name="'.$additional_options_array[$value].'" data-option-name="'.$options[$additional_options_array[$value].'.caption'].'" ></i>
</div>
</li>';  

}

} 

	foreach ($options[$value] as $dataKey => $dataValue) {
					$productOption[$key][] = $dataValue;      

			} 
			
echo'</ul>';

echo'<div class="box-footer clearfix no-border">
<button  rel="'.$editID.'" data-option="'.$additional_options_array[$value].'" class="btn btn-default pull-right demo add_option" data-toggle="modal">
<i class="fa fa-plus"></i>
Add option
</button>
</div>';

echo'</li>';

}

}

?>

</div>



  <div class="row g-mb-20">
                      <div class="col-md-3 align-self-center g-mb-5 g-mb-0--md">  
                        <label class="mb-0" for="#lastName"></label>
                      </div>

                      <div class="col-md-9 align-self-center">
                      <div class="form-group g-mb-10">
                        <label class="u-check g-pl-25">
                          <input class="g-hidden-xs-up g-pos-abs g-top-0 g-left-0" name="prod_status" type="checkbox" value="1" <?php if($prod_status =="1"){ echo 'checked'; } ?> >
                          <div class="u-check-icon-checkbox-v4 g-absolute-centered--y g-left-0">
                            <i class="fa" data-check-icon="&#xf00c"></i>
                          </div>
                         Active
                        </label>
                      </div>
                      </div>
                    </div>  
                 
                    
<?php } ?>    

	                    <div>
                      <button class="btn btn-md btn-xl--md u-btn-lightblue-v3 g-width-160--md g-font-size-12 g-font-size-default--md g-mb-10" type="submit">Save Changes</button>
                   <!--   <button class="btn btn-md btn-xl--md u-btn-outline-gray-dark-v6 g-font-size-12 g-font-size-default--md g-mr-10 g-mb-10" type="reset">Cancel</button> -->
                   
<?php if($action =="update"){

		echo'<a href="[[~410]]?id='.$editID.'"  class="btn btn btn-danger pull-right ">Duplicate</a>';
		                   	
			//echo'<button type="button" id="duplicate_prod" class="btn btn btn-danger pull-right duplicate_prod">Duplicate</button>';
			} ?>
			
			
                    </div>
                  </form>
                </div>



<div class="modal fade bd-example-modal-lg" tabindex="-1" id="myModal" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
    
     <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Products Images Manager</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>     
    <div class="modal-body" ></div>
    </div>
  </div>
</div> 

        <script type="text/javascript">
            $(function() {
            
$("#sort_additional").sortable({
	placeholder: "sort-highlight",
	handle: ".handle",
	forcePlaceholderSize: true,
	zIndex: 999999,
	update : function () {
var order = $('#sort_additional').sortable('serialize');
jQuery.ajax({
type: "POST",
dataType:"json",
url: "assets/components/custom/connector.php?action=sizes",
data: order+'&prodID='+$("#editID").val(),
success: function(data) {
 showAndDismissAlert('success', 'Additional Options Order Updated');
  }
});  
	}
}).disableSelection();
	  
                
		
            });
        </script>

<?php

}