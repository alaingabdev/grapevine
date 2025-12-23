<?php



//$path = MODX_CORE_PATH . 'components/extendeduser/';
//$result = $this->modx->addPackage('extendeduser',$path.'model/','modx_extended_');

class sizesProcessor extends modProcessor {
    public function checkPermissions() { return true; }
 
    public function process() {

$path = MODX_CORE_PATH . 'components/custom/';
$result = $this->modx->addPackage('custom',$path.'model/','modx_cust_');

$path = MODX_CORE_PATH . 'components/listingresource/';
$result = $this->modx->addPackage('listingresource',$path.'model/','modx_');

if($_POST['getCats']){

$c = $this->modx->newQuery('modResource');
$c->where(array('parent' => $_POST['getCats'],'hidemenu' => '0'));
$c->sortby('menuindex','ASC');
$cats = $this->modx->getCollection('modResource',$c); 

foreach($cats as $cat) {
$cats .='<option value="'.$cat->get('id').'" '.$selected.' >'.$cat->get('pagetitle').'</option>';
}


$answer['cats'] = $cats;
$answer['status'] = 'OK';


echo json_encode($answer);

}






############################ ADD OPTIONS ############################

if($_GET['addOptionID']){



echo'<script>


$(\'.update-option\').on(\'click\', function(){

jQuery.ajax({
    type: \'POST\',
    dataType:"json",
    url: "assets/components/custom/connector.php?action=sizes",
    data: \'addOption=\'+$(\'#optionSizeID\').val()+\'&prodID=\'+$(\'#prodID\').val()+\'&key=\'+$(\'#key\').val(),
    success: function(data) {  
if(data.status =="error"){

}
else
{

var option_key = data.key;
jQuery.ajax({
    type: \'POST\',
    dataType:"json",
    url: "assets/components/custom/connector.php?action=sizes",
    data: \'getOptions=1&option_key=\'+option_key+\'&prodID=\'+$(\'#editID\').val(),
    success: function(data) {
     
		if(data.status =="error"){

		}
		else
		{
		 
		$(\'#\'+option_key).html(data.product_options);
		$("."+option_key).sortable(\'refresh\');  
		}

    }
});


 $( ".close" ).click();

}
    }
});


});
</script>';


echo'<input type="hidden" id="prodID" value="'.$_GET['addOptionID'].'" >	
<input type="hidden" id="key" value="'.$_GET['key'].'" >	
<div><select id="optionSizeID" >';


############## GET PRODUCT CURRENT SIZES

$product = $this->modx->getObject('msProduct',array('id'=>$_GET['addOptionID'])); 


$c = $this->modx->newQuery('msProductOption');
$c->where(array('product_id' => $_GET['addOptionID'],'key' => $_GET['key']));
$prod_options = $this->modx->getCollection('msProductOption',$c); 

if($prod_options){
	foreach($prod_options as $prod_option) {
	$saved_prod_options[] = $prod_option->get('value');
	}
}


$c = $this->modx->newQuery('msProdSizes');
$sort_by ='size';
$c->sortby($sort_by,'DESC');
$sizes = $this->modx->getCollection('msProdSizes',$c); 

foreach($sizes as $size) {

######## CHECK IF PROD ALREADY USE SIZE
	if(!in_array($size->get('size'),$saved_prod_options)){
	echo'<option value="'.$size->get('size').'" >'.$size->get('size').'</option>';
	}
	
}

echo'</select></div>';
//print_r($saved_prod_options);
echo'<br /><button class="btn btn-success update-option">Add Option</button>
</div>
<div class="modal-footer">
	<button type="button" data-dismiss="modal" class="btn btn-primary">Close</button>

</div>';

}

############################ ADD SIZE MODAL ############################

if($_GET['addID']){

echo'<script>

$(\'.update\').on(\'click\', function(){
$(\'#price_error\').hide();

if($(\'#prod_price\').val()){

jQuery.ajax({
    type: \'POST\',
    dataType:"json",
    url: "assets/components/custom/connector.php?action=sizes",
    data: \'addPrice=\'+$(\'#prod_price\').val()+\'&prodID=\'+$(\'#prodID\').val()+\'&sizeID=\'+$(\'#optionSizeID\').val()+\'&addInventory=\'+$(\'#prod_inventory\').val()+\'&addWholesale=\'+$(\'#prod_price_wholesale\').val(),
    success: function(data) {  
if(data.status =="error"){

}
else
{

jQuery.ajax({
    type: \'POST\',
    dataType:"json",
    url: "assets/components/custom/connector.php?action=sizes",
    data: \'getSizes=1&prodID=\'+$(\'#prodID\').val(),
    success: function(data) {
     
		if(data.status =="error"){
 
		}
		else
		{
		$(\'#prod-sizes\').html(data.product_sizes);
		$(".size-list").sortable(\'refresh\');  
		}

    }
});

 $( ".close" ).click();

}
    }
});

}
else
{

$(\'#price_error\').show();

}
});
</script>';




echo'<input type="hidden" id="prodID" value="'.$_GET['addID'].'" >	
<div><select id="optionSizeID" >';


############## GET PRODUCT CURRENT SIZES
$prod_sizes = array();
$product = $this->modx->getObject('msProduct',array('id'=>$_GET['addID'])); 

if($product){
$prod_sizes =  $product->get('size');
$prod_size_prices =  $product->get('size_prices');
}


$c = $this->modx->newQuery('msProdSizes');
$sort_by ='size';
$c->sortby($sort_by,'DESC');
$sizes = $this->modx->getCollection('msProdSizes',$c); 

foreach($sizes as $size) {

######## CHECK IF PROD ALREADY USE SIZE

if(!in_array($size->get('size'),$prod_sizes)){
echo'<option value="'.$size->get('size').'" >'.$size->get('size').'</option>';
}

//echo'<div class="checkbox"><label><input  type="checkbox">'.$size->get('size').'<label>   </div>';
		
}

echo'</select></div>';
echo'<div class="form_error" id="price_error" >Enter Regular Price</div>';
echo'<div>Price $<input type="text" id="prod_price" value="" ></div>';
//echo'<div>Wholesale $<input type="text" id="prod_price_wholesale" value="" ></div>';
echo'<input type="hidden" id="prod_price_wholesale" value="" >';
echo'<div>Inventory<input type="text" id="prod_inventory" value="100" ></div>';

echo'<br />
<button class="btn btn-success update">Add Option</button>
</div>
<div class="modal-footer">
	<button type="button" data-dismiss="modal" class="btn btn-primary">Close</button>

</div>';

}





if($_GET['editID']){


echo'<script>

$(\'.update_price\').on(\'click\', function(){

$(\'#price_error\').hide();

if($(\'#prod_price\').val()){

jQuery.ajax({
    type: \'POST\',
    dataType:"json",
    url: "assets/components/custom/connector.php?action=sizes",
    data: \'upPrice=\'+$(\'#prod_price\').val()+\'&prodID=\'+$(\'#prodID\').val()+\'&sizeID=\'+$(\'#optionSizeID\').val()+\'&prod_price_sales=\'+$(\'#prod_price_sales\').val()+\'&prod_inventory=\'+$(\'#prod_inventory\').val()+\'&prod_price_wholesale=\'+$(\'#prod_price_wholesale\').val(),

    success: function(data) {  
if(data.status =="error"){

}
else
{

jQuery.ajax({
    type: \'POST\',
    dataType:"json",
    url: "assets/components/custom/connector.php?action=sizes",
    data: \'getSizes=1&prodID=\'+$(\'#prodID\').val(),
    success: function(data) {
     
		if(data.status =="error"){
 
		}
		else
		{
		$(\'#prod-sizes\').html(data.product_sizes);
		$(".size-list").sortable(\'refresh\');  
		}

    }
});

 $( ".close" ).click();

}
    }
});

}
else
{

$(\'#price_error\').show();

}
});
</script>';


############## GET PRODUCT CURRENT SIZES
$prod_sizes = array();
$product = $this->modx->getObject('msProduct',array('id'=>$_GET['editID'])); 

if($product){
$prod_sizes =  $product->get('size');
$prod_size_prices =  $product->get('size_prices');
}


$key = array_search($_GET['sizeID'], $prod_sizes);

$price_array = explode("/",$prod_size_prices[$key]);

echo'<h3>Edit '.$_GET['sizeID'].'</h3>
<input type="hidden" id="prodID" value="'.$_GET['editID'].'" >	
<input type="hidden" id="optionSizeID" value="'.$_GET['sizeID'].'" >';

echo'<div>Regular&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; $<input type="text" id="prod_price" value="'.$price_array[0].'" ></div>';
echo'<input type="hidden" id="prod_price_wholesale" value="0" />';
//echo'<div>Whole Sale &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; $<input type="text" id="prod_price_wholesale" value="'.$price_array[1].'" ></div>';
echo'<div>Sales &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; $<input type="text" id="prod_price_sales" value="'.$price_array[2].'" ></div>';


echo'<div>Inventory&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<input type="text" id="prod_inventory" value="'.$price_array[3].'" ></div>';


echo'<br /><button class="btn btn-success update_price">Update Option</button>
</div>
<div class="modal-footer">
	<button type="button" data-dismiss="modal" class="btn btn-primary">Close</button>

</div>';


}





############################ SAVE ADDED OPTIONS ############################

if($_POST['addOption']){

$product = $this->modx->getObject('msProduct',array('id'=>$_POST['prodID'])); 

if($product){

$prod_option_add = $this->modx->newObject('msProductOption');
$prod_option_add->set('product_id',$_POST['prodID']);
$prod_option_add->set('key',$_POST['key']);
$prod_option_add->set('value',$_POST['addOption']);
$prod_option_add->set('display_order','0');
$prod_option_add->save();

//$product->set('size',$sizes);
//$product->set('size_prices',$size_prices);
//$product->save();
$answer['status'] = 'OK';

$answer['key'] = $_POST['key'];

}
else
{
$answer['status'] = 'error';
}

echo json_encode($answer);
}



############################ SAVE ADDED SIZE ############################

if($_POST['addPrice']){

$product = $this->modx->getObject('msProduct',array('id'=>$_POST['prodID'])); 

if($product){
$sizes =  $product->get('size');
$size_prices =  $product->get('size_prices');
if($_POST['sizeID'] && $_POST['addPrice'] ){


if (empty($_POST['addPrice']) || !is_numeric($_POST['addPrice'])) {
$_POST['addPrice'] ='0';
}

if (empty($_POST['addWholesale']) || !is_numeric($_POST['addWholesale'])) {
$_POST['addWholesale'] ='0';
}

$inventory ='0';
if($_POST['addInventory']){
$inventory =$_POST['addInventory'];
}


if (!is_numeric($inventory)) {
$inventory ='0';
}


$sizes[] =$_POST['sizeID'];
$size_prices[] = $_POST['addPrice'].'/'.$_POST['addWholesale'].'/0/'.$inventory;
$product->set('size',$sizes);
$product->set('size_prices',$size_prices);
$product->save();
$answer['status'] = 'OK';

}
else
{
$answer['status'] = 'error';
}

}
else
{
$answer['status'] = 'error';
}

echo json_encode($answer);
}





############################ SAVE UPDATE SIZE ############################

if($_POST['upPrice']){

$product = $this->modx->getObject('msProduct',array('id'=>$_POST['prodID'])); 

if($product){
$prod_sizes =  $product->get('size');
$size_prices =  $product->get('size_prices');



$prod_price_sales ='0';
if($_POST['prod_price_sales']){
$prod_price_sales = $_POST['prod_price_sales'];

if (empty($_POST['prod_price_sales']) || !is_numeric($_POST['prod_price_sales'])) {
$prod_price_sales ='0';
}


}

$prod_inventory ='0';
if($_POST['prod_inventory']){
$prod_inventory = $_POST['prod_inventory'];

if (empty($_POST['prod_inventory']) || !is_numeric($_POST['prod_inventory'])) {
$prod_inventory ='0';
}

}

$prod_price_wholesale ='0';
if($_POST['prod_price_wholesale']){
$prod_price_wholesale = $_POST['prod_price_wholesale'];

if (empty($_POST['prod_price_wholesale']) || !is_numeric($_POST['prod_price_wholesale'])) {
$prod_price_wholesale ='0';
}


}




if($_POST['sizeID'] && $_POST['upPrice']){

$key = array_search($_POST['sizeID'], $prod_sizes);

$size_prices[$key] = $_POST['upPrice'].'/'.$prod_price_wholesale.'/'.$prod_price_sales.'/'.$prod_inventory;


$product->set('size_prices',$size_prices);
$product->save();
$answer['status'] = 'OK';

}
else
{
$answer['status'] = 'error';
}

}
else
{
$answer['status'] = 'error';
}

echo json_encode($answer);
}







############################ GET PROD OPTIONS ############################

if($_POST['getOptions']){

$c = $this->modx->newQuery('msProductOption');
$c->where(array('product_id' => $_POST['prodID'],'key' => $_POST['option_key']));
$c->sortby('display_order');
$prod_options = $this->modx->getCollection('msProductOption',$c); 

if($prod_options){

foreach($prod_options as $prod_option) {


$product_options .='<li id="'.$_POST['option_key'].'_'.$prod_option->get('id').'" class="customOptions '.$_POST['option_key'].'_'.$prod_option->get('id').'">
<span class="handle">
<i class="fa fa-ellipsis-v"></i>
<i class="fa fa-ellipsis-v"></i>
</span>
<span class="prod_sizes">'.$prod_option->get('value').'</span><div class="tools">
<i class="fa fa-trash-o option-delete" rel="'.$prod_option->get('value').'" id="'.$prod_option->get('id').'" data-key-name="'.$_POST['option_key'].'" data-option-name="'.$options[$additional_options_array[$value].'.caption'].'" ></i>
</div>
</li>';  

}

$answer['product_options'] = $product_options;
$answer['status'] = 'OK';

}

echo json_encode($answer);

}


############################ GET PROD SIZES ############################

if($_POST['getSizes']){

$product = $this->modx->getObject('msProduct',array('id'=>$_POST['prodID'])); 

$answer['status'] = 'error';

if($product){


$sizes =  $product->get('size');
$size_prices =  $product->get('size_prices');


if($sizes){		

foreach ($sizes as $key => $value) {

$price_array = explode("/",$size_prices[$key]);

$price= $price_array[0].'/'.$price_array[1].'/'.$price_array[2].'/'.$price_array[3];
$product_sizes .='<li class="customOptions sizeOrder_'.$value.'" id="sizeOrder_'.$value.'||'.$price.'" >
	<!-- drag handle -->
	<span class="handle">
		<i class="fa fa-ellipsis-v"></i>
		<i class="fa fa-ellipsis-v"></i>
	</span>  
              
	<!-- todo text -->
	<span class="prod_sizes">'.$value.'</span>
	<!-- Emphasis label -->
<span style="width:100px;  display: inline-block;"  class="prod_prices" id="price_'.$value.'">$'.$price_array[0].'</span>
<span style="width:100px;  display: inline-block;" class="prod_prices" id="price_sales_'.$value.'">$'.$price_array[1].'</span>
<span style="width:100px;  display: inline-block;" class="prod_prices" id="price_whole_'.$value.'">$'.$price_array[2].'</span>
<span style="width:100px;  display: inline-block;" class="prod_prices" id="price_inventory_'.$value.'">'.$price_array[3].'</span>




	<!-- General tools such as edit or delete-->
	<div class="tools">
		<i class="fa fa-edit size-edit" rel="'.$value.'"></i>
		<i class="fa fa-trash-o size-delete" rel="'.$value.'"></i>
	</div>
</li>';

		
}

}
$answer['product_sizes'] = $product_sizes;

$answer['status'] = 'OK';


}

echo json_encode($answer);

}



############################ UPDATE SIZE ORDER ############################

if($_POST['sizeOrder55']){

foreach ($_POST['sizeOrder'] as $position => $item) :

$sizePriceArray = explode("||",$item);
$size_order_update[] = $sizePriceArray[0];
$price_order_update[] = $sizePriceArray[1];
endforeach;

$product = $this->modx->getObject('msProduct',array('id'=>$item)); 

if($product){

//$product->save();
$answer['status'] = 'OK';
}
else
{
$answer['status'] = 'error';
}


echo json_encode($answer);
}

############################ UPDATE PRODUCT ORDER ############################

if($_POST['productOrder']){

$menuindex ='1';
foreach ($_POST['productOrder'] as $position => $item) :



$slide = $this->modx->getObject('modResource',array('id'=>$item)); 


if($slide){


$slide->set('menuindex',$menuindex);
$slide->save();

$menuindex = $menuindex + 10;
$answer['status'] = 'OK';
}
else
{
$answer['status'] = 'error';
}

endforeach;

$this->modx->cacheManager->refresh();

echo json_encode($answer);
}




if($_POST['sort_additional']){




foreach ($_POST['sort_additional'] as $position => $item) :
$additional_options_update[] = $item;
endforeach;

$product = $this->modx->getObject('msProduct',array('id'=>$_POST['prodID'])); 

if($product){
$product->set('additional_options',$additional_options_update);
$product->save();
$answer['status'] = 'OK';
}
else
{
$answer['status'] = 'error';
}


echo json_encode($answer);

}



############################ UPDATE ADDITIONAL OPTIONS ORDER ############################

if($_POST['orderOptions']){

$menuindex ='1';
foreach ($_POST[$_POST['orderOptions']] as $position => $item) :


$option = $this->modx->getObject('msProductOption',array('id'=>$item)); 
if($option){
$option->set('display_order',$menuindex);
//$option->set('value',$option->get('value').'--');
$option->save();

$menuindex = $menuindex + 10;
$answer['status'] = 'OK'.$item.' '.$option->get('value');
}
else
{
$answer['status'] = 'error';
}

endforeach;


echo json_encode($answer);

}


############################ UPDATE SLIDE ORDER ############################

if($_POST['slideOrder']){

$menuindex ='1';
foreach ($_POST['slideOrder'] as $position => $item) :
$slide = $this->modx->getObject('modResource',array('id'=>$item)); 
if($slide){
$slide->set('menuindex',$menuindex);
$slide->save();

$menuindex = $menuindex + 10;
$answer['status'] = 'OK';
}
else
{
$answer['status'] = 'error';
}

endforeach;


echo json_encode($answer);
}



############################ UPDATE SIZE ORDER ############################

if($_POST['sizeOrder']){

foreach ($_POST['sizeOrder'] as $position => $item) :

$sizePriceArray = explode("||",$item);
$size_order_update[] = $sizePriceArray[0];
$price_order_update[] = $sizePriceArray[1];
endforeach;

$product = $this->modx->getObject('msProduct',array('id'=>$_POST['prodID'])); 

if($product){
$product->set('size',$size_order_update);
$product->set('size_prices',$price_order_update);
$product->save();
$answer['status'] = 'OK';
}
else
{
$answer['status'] = 'error';
}


echo json_encode($answer);
}




if($_POST['addAdditionalOption']){

$product = $this->modx->getObject('msProduct',array('id'=>$_POST['prodID'])); 

$answer['status'] = 'error';

if($product){

$additional_options_saved =  $product->get('additional_options');
//print_r($additional_options_saved);
$additional_options_saved[] = $_POST['addAdditionalOption'];
//print_r($additional_options);
$product->set('additional_options',$additional_options_saved);
$product->save();

$answer['status'] = 'OK';


}

return $this->outputArray(array('status' => 'ok','logged_status' =>$logged_status,'log_url' =>$log_url), 1); 

}


############################ DELETE AdditionalO OPTION ############################

if($_POST['delAdditionalOption']){


$this->modx->removeCollection('msProductOption',array('product_id' => $_POST['prodID'],'key' => $_POST['delAdditionalOption']));

$product = $this->modx->getObject('msProduct',array('id'=>$_POST['prodID'])); 

$answer['status'] = 'error';

if($product){

$additional_options_saved =  $product->get('additional_options');
$del_key = array_search($_POST['optionID'], $additional_options_saved);

if(isset($del_key)){
unset($additional_options_saved[$del_key]);
$product->set('additional_options',$additional_options_saved);
$product->save();

$answer['status'] = 'OK';
}

}

return $this->outputArray(array('status' => 'ok','logged_status' =>$logged_status,'log_url' =>$log_url), 1); 

}


############################ DELETE OPTION ############################

if($_POST['delOption']){

$option = $this->modx->getObject('msProductOption',array('id'=>$_POST['delOption'])); 

$answer['status'] = 'error';

if($option){

$option->remove();

$answer['status'] = 'OK';


}

return $this->outputArray(array('status' => 'ok','logged_status' =>$logged_status,'log_url' =>$log_url), 1); 

}

############################ DELETE SIZE ############################

if($_POST['delSize']){

$product = $this->modx->getObject('msProduct',array('id'=>$_POST['prodID'])); 

$answer['status'] = 'error';

if($product){

$prod_sizes =  $product->get('size');
$size_prices =  $product->get('size_prices');
$del_key = array_search($_POST['delSize'], $prod_sizes);

if(isset($del_key)){
unset($prod_sizes[$del_key]);
unset($size_prices[$del_key]);
$product->set('size',$prod_sizes);
$product->set('size_prices',$size_prices);
$product->save();

$answer['status'] = 'OK';
}

}

return $this->outputArray(array('status' => 'ok','logged_status' =>$logged_status,'log_url' =>$log_url), 1); 

}



    }
}




return 'sizesProcessor';


?>