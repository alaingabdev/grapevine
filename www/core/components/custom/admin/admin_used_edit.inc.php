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


$show_hide ='0';
if($_POST['show_hide'] =="1"){
$show_hide ='1';
}


if($_POST['used_name']){

if(!$action){

$color = $modx->getObject('Used',array('id'=>$editID)); 
$color->set('used_name',$_POST['used_name']);
$color->set('used_image',str_replace("/assets/","assets/",str_replace("//","/",$_POST['used_image'])));
$color->set('used_image_2',str_replace("/assets/","assets/",str_replace("//","/",$_POST['used_image_2'])));
$color->set('used_desc',$_POST['used_desc']);
$color->set('used_brand',$_POST['used_brand']);
$color->set('used_model',$_POST['used_model']);
$color->set('used_size',$_POST['used_size']);
$color->set('used_price',$_POST['used_price']);
$color->set('show_hide',$show_hide);
$color->save();

clearDocsCache('52');
?>
<script>
 showAndDismissAlert('success', 'Company Updated');
	</script>
<?php
}
else
{

$color = $modx->newObject('Used'); 
$color->set('used_name',$_POST['used_name']);
$color->set('used_image',str_replace("/assets/","assets/",str_replace("//","/",$_POST['used_image'])));
$color->set('used_image_2',str_replace("/assets/","assets/",str_replace("//","/",$_POST['used_image_2'])));
$color->set('used_desc',$_POST['used_desc']);
$color->set('used_brand',$_POST['used_brand']);
$color->set('used_model',$_POST['used_model']);
$color->set('used_size',$_POST['used_size']);
$color->set('used_price',$_POST['used_price']);
$color->set('show_hide',$show_hide);
$color->save();

clearDocsCache('52');
$color_added ='1';	
?>
<script>
 showAndDismissAlert('success', 'Used Added');
	</script>
<?php
}
echo'<a class="btn btn-success btn-sm" href="[[~77]]">Back to Used </a>';

}



$button_action ="Save";
if(!$action){
$color = $modx->getObject('Used',array('id'=>$editID)); 
$used_name =  $color->get('used_name');
$used_image =  $color->get('used_image');
$used_image_2 =  $color->get('used_image_2');
$used_desc =  $color->get('used_desc');
$used_brand =  $color->get('used_brand');
$used_model =  $color->get('used_model');
$used_size =  $color->get('used_size');
$used_price =  $color->get('used_price');
$show_hide =  $color->get('show_hide');
if(!$color_code){
$color_code ="#000";
}

$button_action ="Update";
}


if(!$color_added ){
?>

       <div class="row">
                        <!-- left column -->
                        <div class="col-md-8">
<div class="box box-primary">
	<div class="box-header">
		<h3 class="box-title"><? echo $company_name; ?> Details</h3>
	</div><!-- /.box-header -->
	<!-- form start -->
	<form role="form" method="post"  id="save_used_form"  name="save_used_form"  enctype="multipart/form-data">
	<input type="hidden" name="editID" value="<? echo $editID; ?>" />
		<div class="box-body">
			<div class="form-group">
				<label for="exampleInputEmail1">Name</label>
				<input  class="form-control" name="used_name" id="used_name" placeholder="Enter Name" value="<? echo $used_name; ?>" >
			</div>

<div class="form-group">
	<label for="exampleInputEmail1">Brand</label>
	<input  class="form-control" name="used_brand" id="used_brand" placeholder="Enter Brand" value="<? echo $used_brand; ?>" >
</div>

<div class="form-group">
	<label for="exampleInputEmail1">Model</label>
	<input  class="form-control" name="used_model" id="used_model" placeholder="Enter Model" value="<? echo $used_model; ?>" >
</div>

<div class="form-group">
	<label for="exampleInputEmail1">Size</label>
	<input  class="form-control" name="used_size" id="used_size" placeholder="Enter Size" value="<? echo $used_size; ?>" >
</div>

<div class="form-group">
	<label for="exampleInputEmail1">Price</label>
	<input  class="form-control" name="used_price" id="used_price" placeholder="Enter Price" value="<? echo $used_price; ?>" >
</div>

			
<?  

if($used_image){
echo'<img height="150" src="'.$used_image.'" /><br />';
}

echo'<div class="form-group">
	<label for="exampleInputEmail1">Image</label>
		
<br /><input  type="text" type="text" style="width:300px;display: inline-block;" id="used_image" name="used_image"  value="'.$used_image.'">
<a class="btn btn-default" type="button" href="javascript:open_popup(\'assets/filemanager/dialog.php??type=3&popup=1&field_id=used_image&relative_url=0&fldr=images/used\')"><span class="glyphicon glyphicon-picture"></span></a></div>';


if($used_image_2){
echo'<img height="150" src="'.$used_image_2.'" /><br />';
}

echo'<div class="form-group">
	<label for="exampleInputEmail1">Image</label>
		
<br /><input  type="text" type="text" style="width:300px;display: inline-block;" id="used_image_2" name="used_image_2"  value="'.$used_image_2.'">
<a class="btn btn-default" type="button" href="javascript:open_popup(\'assets/filemanager/dialog.php??type=3&popup=1&field_id=used_image_2&relative_url=0&fldr=images/used\')"><span class="glyphicon glyphicon-picture"></span></a></div>';



?>
	
  <div class="form-group">
	<label for="exampleInputEmail1 ">Description</label>
	<textarea class="form-control " rows="6" name="used_desc" id="used_desc" placeholder="Enter Description"><? echo $used_desc; ?></textarea>
</div>        


<div class="form-group">
<label for="exampleInputEmail1">Status</label><br />
	<input  type="checkbox" class="form-control" name="show_hide" id="show_hide" value="1" <? if($show_hide =="1"){ echo 'checked'; } ?> > Active
	</div>
</div>					

        
			
			
		</div><!-- /.box-body -->

		<div class="box-footer">
			<button type="submit" id="save_used_form" class="btn btn-primary"><? echo $button_action; ?></button>
		</div>
	</form>
</div>
</div>
</div>



<script>
$(function(){

    $('.demo1').colorpicker();
});
</script>
        
        
        
<?

}