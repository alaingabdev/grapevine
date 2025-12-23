<?php
include_once(MODX_CORE_PATH.'components/custom/common.inc.php');


if($_GET['id']){
$editID = $_GET['id'];
}

if($_POST['id']){
$editID = $_POST['id'];
}




if($_POST['size']){

if(!$action){

$size = $modx->getObject('msSizes',array('id'=>$editID)); 
$size->set('size',$_POST['size']);
$size->save();

?>
<script>
 showAndDismissAlert('success', 'Option Updated');
	</script>
<?php
}
else
{

$size = $modx->newObject('msSizes'); 
$size->set('size',$_POST['size']);
$size->save();

$size_added ='1';	
?>
<script>
 showAndDismissAlert('success', 'Option Added');
	</script>
<?php
}


}


$button_action ="Save";
if(!$action){
$size = $modx->getObject('msSizes',array('id'=>$editID)); 
$size_name =  $size->get('size');

$button_action ="Update";
}


if(!$size_added ){
?>

       <div class="row">
                        <!-- left column -->
                        <div class="col-md-8">
<div class="box box-primary">
	<div class="box-header">
		<h3 class="box-title"><? echo $size_name; ?> Details</h3>
	</div><!-- /.box-header -->
	<!-- form start -->
	<form role="form" method="post" name="save_option_form" id="save_option_form" enctype="multipart/form-data">
	<input type="hidden" name="editID" value="<? echo $editID; ?>" />
		<div class="box-body">
			<div class="form-group">
				<label for="exampleInputEmail1">Option Name</label>
				<input  class="form-control" name="size" id="size" placeholder="Enter Size Name" value="<? echo $size_name; ?>" >
			</div>


    
			
			
		</div><!-- /.box-body -->

		<div class="box-footer">
			<button type="submit" id="save_size_form" class="btn btn-primary"><? echo $button_action; ?></button>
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