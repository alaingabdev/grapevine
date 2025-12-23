<?php
include_once(MODX_CORE_PATH.'components/custom/common.inc.php');

$path = MODX_CORE_PATH . 'components/custom/';
$result = $modx->addPackage('custom',$path.'model/','modx_cust_');


$published ='0';
$publish_time ='0';
if($_POST['published'] =="1"){
$published ='1';
$publish_time =time();
}

?>
  
<div class="alert-box alert-messages text-center"></div>
<?php


if($_FILES["asset_file"]["name"]){

$target_dir =  $_SERVER['DOCUMENT_ROOT']."/assets/files/";
$asset_file = time(). basename($_FILES["asset_file"]["name"]);
$target_file = $target_dir .$asset_file;
$uploadOk = 1;
$imageFileType = strtolower(pathinfo($target_file,PATHINFO_EXTENSION));
// Check if image file is a actual image or fake image


	$asset_image ='0';
    $check = getimagesize($_FILES["asset_file"]["tmp_name"]);
    if($check !== false) {
 //       echo "File is an image - " . $check["mime"] . ".";
        $asset_image ='1';
    } 


// Check if file already exists
if (file_exists($target_file)) {
  //  echo "Sorry, file already exists.";
 //   $uploadOk = 0;
}
// Check file size
if ($_FILES["asset_file"]["size"] > 10000000  ) {  //10 MB limit
//    echo "Sorry, your file is too large.";
    $uploadOk = 0;
}
// Allow certain file formats
if($imageFileType != "jpg" && $imageFileType != "png" && $imageFileType != "jpeg"
&& $imageFileType != "gif" ) {
//    echo "Sorry, only JPG, JPEG, PNG & GIF files are allowed.";
   // $uploadOk = 0;
}


$file_size = $_FILES["asset_file"]["size"];
//echo'--'.$_FILES["asset_file"]["size"]."<br />";
//echo'--'.$_FILES["asset_file"]["name"]."<br />";


// Check if $uploadOk is set to 0 by an error
if ($uploadOk == 0) {
$file_error =  '1';
echo'<script>
$(\'.alert-danger\').show();
$(\'#danger_message\').html(\'File is too large\');
setTimeout(function() { $(\'.alert-danger\').fadeOut(); }, 5000);
</script>';

} else {
    if (move_uploaded_file($_FILES["asset_file"]["tmp_name"], $target_file)) {
 //       echo "The file ". basename( $_FILES["asset_file"]["name"]). " has been uploaded. Size=". $file_size;


if($imageFileType =="pdf"){


$image_name = 'assets/pdf-preview/'.$asset_file.'-thumb.jpg';
$file_url = $target_file;

if (!file_exists($image_name)) {
$im = new Imagick();
$im->readimage($file_url.'[0]'); 
$im->setImageFormat('jpeg');
$imgHeight =  $im -> getImageHeight();
$imgWidth = $im -> getImageWidth();
$desiredWidth = 430;
$quoient = $imgWidth/$imgHeight;
$desiredHeight = $desiredImgWidth/$quoient;

$im -> setResolution(300, 300);
$im -> resizeImage($desiredWidth, $desiredHeight,  Imagick::FILTER_POINT, 1);
$im->writeImage($image_name); 
$im->clear(); 
$im->destroy();

}


}        


$file_uploaded =  '1';


    } else {
   $file_error =  '1'; 
  
        echo "Sorry, there was an error uploading your file.";
        
echo'<script>
$(\'.alert-danger\').show();
$(\'#danger_message\').html(\'File Upload Failed.\');
setTimeout(function() { $(\'.alert-danger\').fadeOut(); }, 5000);
</script>';

    }
}

}

if($_POST['action'] =="add" &&  $file_error !="1"){

$top_dir_doc = $modx->getObject('modResource',$_POST['parent']);
        
$add_asset = $modx->newObject('modResource');
$add_asset->set('parent',$_POST['parent']);
$add_asset->set('template','25');
$add_asset->set('pagetitle',$_POST['asset_name']);
$add_asset->set('introtext',$asset_file);
$add_asset->set('link_attributes',$asset_image);
$add_asset->set('menutitle',$imageFileType);
$add_asset->set('longtitle',$file_size);
$add_asset->set('description',$_POST['asset_url']);

$add_asset->set('published',$published);
$add_asset->save();
	


echo'<script>
$(\'.alert-success\').show();
$(\'#success_message\').html(\'Asset Added.\');
setTimeout(function() { $(\'.alert-success\').fadeOut(); }, 5000);
</script>';
$asset_added ='1';
}




if($_POST['action'] =="update" && $file_error !="1"){

$up_asset = $modx->getObject('modResource', $_REQUEST['id']);

if($up_asset){

$up_asset->set('parent',$_POST['parent']);
$up_asset->set('pagetitle',$_POST['asset_name']);
$up_asset->set('description',$_POST['asset_url']);

if($file_uploaded){
$up_asset->set('longtitle',$file_size);
$up_asset->set('link_attributes',$asset_image);
$up_asset->set('menutitle',$imageFileType);
$up_asset->set('longtitle',$file_size);
}

$up_asset->set('published',$published);
$up_asset->save();

$modx->cacheManager->refresh();

$form_updated ='1';

echo'<script>
$(\'.alert-success\').show();
$(\'#success_message\').html(\'Asset updated.\');
setTimeout(function() { $(\'.alert-success\').fadeOut(); }, 5000);
</script>';
}

}


if($action =="update"){

$asset = $modx->getObject('modResource',$_REQUEST['id']);
if($asset){
$parent = $asset->get('parent');
$asset_name = $asset->get('pagetitle');
$asset_file = $asset->get('introtext');
$published = $asset->get('published');
}

$asset_url = $asset->get('description');

}

if($action =="add"){
$asset_name = $_POST['asset_name'];
$subDirID = $_POST['parent'];
$asset_file='';
$published='1';
}


if($asset_added){
echo'<a href="[[~129]]" class="btn btn-md btn-xl--md u-btn-lightblue-v3 g-width-160--md g-font-size-12 g-font-size-default--md g-mb-10" >Back to Assets</a>';
}
else
{
?>
<script>

$(function () {


$('#add-asset').submit(function(e){

$("#save-asset").html("<i class='fa fa-spinner fa-spin '></i>Saving");

$("input[type=submit]").attr("disabled", "disabled");
});

});

</script>

<div class="h-100 g-brd-around g-brd-gray-light-v7 g-rounded-4 g-pa-15 g-pa-20--md">
	  <form class="js-validate" id="add-asset" method="post" enctype="multipart/form-data">
	  <input type="hidden" name="id" value="<?php echo $_REQUEST['id']; ?>" />
		  <input type="hidden" name="action" value="<?php echo $action; ?>" />
	 
		<header>
		  <h2 class="text-uppercase g-font-size-12 g-font-size-default--md g-color-black mb-0">[[*pagetitle]]</h2>
		</header>

		<hr class="d-flex g-brd-gray-light-v7 g-my-15 g-my-30--md">



<div class="row g-mb-20">
  <div class="col-md-3 align-self-center g-mb-5 g-mb-0--md">
	<label class="mb-0" >Category</label>
  </div>

  <div class="col-md-9 align-self-center">
	<div class="form-group g-pos-rel mb-0">
<select name="parent" id="parent" class="form-control">
<?php

$top_c = $modx->newQuery('modResource');
$top_c->where(array('parent' => '88','template' => '23'));
$top_c->sortby('pagetitle','ASC');
$top_cats = $modx->getCollection('modResource',$top_c); 
foreach($top_cats as $top_cat) {

echo'<option value="'.$top_cat->get('id').'" disabled>'.$top_cat->get('pagetitle').'</option>';

$c = $modx->newQuery('modResource');
$c->where(array('template' => '23','parent' => $top_cat->get('id')));
$c->sortby('pagetitle','ASC');
$cats = $modx->getCollection('modResource',$c); 
foreach($cats as $cat) {

$selected ='';

if($cat->get('id') == $parent){
$selected =' selected ';
}

echo'<option value="'.$cat->get('id').'" '.$selected.' >&nbsp;&nbsp;-'.$cat->get('pagetitle').'</option>';

$sub_c = $modx->newQuery('modResource');
$sub_c->where(array('template' => '23','parent' => $cat->get('id')));
$sub_c->sortby('pagetitle','ASC');
$sub_cats = $modx->getCollection('modResource',$sub_c); 
	foreach($sub_cats as $sub_cat) {

		$selected ='';

		if($sub_cat->get('id') == $parent){
		$selected =' selected ';
		}
	echo'<option value="'.$sub_cat->get('id').'" '.$selected.' >&nbsp;&nbsp;&nbsp;&nbsp;--'.$sub_cat->get('pagetitle').'</option>';

	}

}


}

?>

</select> 
 	</div>
  </div>
</div>


  <div class="row g-mb-20">
  <div class="col-md-3 align-self-center g-mb-5 g-mb-0--md">
	<label class="mb-0" >Asset Name</label>
  </div>

  <div class="col-md-9 align-self-center">
	<div class="form-group g-pos-rel mb-0">

	  <input id="asset_name" name="asset_name" class="form-control form-control-md   g-rounded-4 g-px-20 g-py-12" type="text" value="<?php echo $asset_name; ?>" required="required" data-msg="Email"
	  data-error-class="u-has-error-v3" data-success-class="has-success" aria-required="true">
	</div>
  </div>
</div>


<?php
$file_required ='required="required"';
if($asset_file){
$file_required ='';
echo'<div class="row g-mb-20">
  <div class="col-md-3 align-self-center g-mb-5 g-mb-0--md">
	<label class="mb-0" >Saved File</label>
  </div>

  <div class="col-md-9 align-self-center">
	<div class="form-group g-pos-rel mb-0">
<a href="assets/files/'.$asset_file.'" target="_blank">'.$asset_file.'</a>
	</div>
  </div>
</div>';

}

echo'<div class="row g-mb-20">
  <div class="col-md-3 align-self-center g-mb-5 g-mb-0--md">
	<label class="mb-0" >File</label>
  </div>

  <div class="col-md-9 align-self-center">
	<div class="form-group g-pos-rel mb-0">
    <input type="file" class="form-control-file" id="asset_file" name="asset_file" '.$file_required.'>

	</div>
  </div>
</div>';
?>



  <div class="row g-mb-20">
  <div class="col-md-3 align-self-center g-mb-5 g-mb-0--md">
	<label class="mb-0" >Asset URL</label>
  </div>

  <div class="col-md-9 align-self-center">
	<div class="form-group g-pos-rel mb-0">

	  <input id="asset_url" name="asset_url" class="form-control form-control-md   g-rounded-4 g-px-20 g-py-12" type="text" value="<?php echo $asset_url; ?>"  data-msg="Email"
	  data-error-class="u-has-error-v3" data-success-class="has-success" aria-required="true">
	</div>
  </div>
</div>

            
 <div class="row g-mb-20">
                      <div class="col-md-3 align-self-center g-mb-5 g-mb-0--md">
                      
                      

                        
                        <label class="mb-0" for="#lastName"></label>
                      </div>

                      <div class="col-md-9 align-self-center">
                      <div class="form-group g-mb-10">
                        <label class="u-check g-pl-25">
                          <input class="g-hidden-xs-up g-pos-abs g-top-0 g-left-0" name="published" type="checkbox" value="1" <?php if($published =="1"){ echo'checked'; } ?> >
                          <div class="u-check-icon-checkbox-v4 g-absolute-centered--y g-left-0">
                            <i class="fa" data-check-icon="&#xf00c"></i>
                          </div>
                         Active
                        </label>
                      </div>
                      </div>
                    </div>            





                    
  

                    <div>
                      <button id="save-asset" class="btn btn-md btn-xl--md u-btn-lightblue-v3 g-width-160--md g-font-size-12 g-font-size-default--md g-mb-10" type="submit">Save Asset</button>
                   <!--   <button class="btn btn-md btn-xl--md u-btn-outline-gray-dark-v6 g-font-size-12 g-font-size-default--md g-mr-10 g-mb-10" type="reset">Cancel</button> -->
                    </div>
                  </form>
                </div>







<?php
}