<?php
include_once(MODX_CORE_PATH.'components/custom/common.inc.php');


if($_GET['id']){
$editID = $_GET['id'];
}

if($_POST['id']){
$editID = $_POST['id'];
}


if($_POST['caption']){

if(!$action){

$option = $modx->getObject('msOption',array('id'=>$editID)); 
$option->set('caption',$_POST['caption']);
$option->save();


echo'<script>
$(\'.alert-success\').show();
$(\'#success_message\').html(\'Options Menu Updated.\');
setTimeout(function() { $(\'.alert-success\').fadeOut(); }, 5000);
</script>';

}
else
{


$c = $modx->newQuery('msOption');
$c->sortby('id','ASC');
$options = $modx->getCollection('msOption',$c); 

foreach($options as $option) {
$new_option_id = $option->get('id') + 1;
}

$option = $modx->newObject('msOption');
$option->set('id',$new_option_id);
$option->set('key',str_replace(" ","_",$_POST['caption'])); 
$option->set('caption',$_POST['caption']);
$option->save();

$cat_option = $modx->newObject('msCategoryOption');
$cat_option->set('option_id',$option->get('id')); 
$cat_option->set('active','1'); 
$cat_option->save();

$color_added ='1';	

echo'<script>
$(\'.alert-success\').show();
$(\'#success_message\').html(\'Options Menu Added.\');
setTimeout(function() { $(\'.alert-success\').fadeOut(); }, 5000);
</script>';

echo'<a class="btn btn-success btn-sm" href="[[~101]]">Back to Additional Options</a>';


}


}


$button_action ="Save";
if(!$action){
$size = $modx->getObject('msOption',array('id'=>$editID)); 
$caption =  $size->get('caption');



$button_action ="Update";
}


if(!$color_added ){
?>

<div class="h-100 g-brd-around g-brd-gray-light-v7 g-rounded-4 g-pa-15 g-pa-20--md">
                  <form class="js-validate" method="post" >
                      <input type="hidden" name="action" value="add" />
                      <input type="hidden" name="editID" value="<?php echo $editID; ?>" />
                    <header>
                      <h2 class="text-uppercase g-font-size-12 g-font-size-default--md g-color-black mb-0"><?php echo $print_name; ?> Details</h2>
                    </header>

                    <hr class="d-flex g-brd-gray-light-v7 g-my-15 g-my-30--md">



                    <div class="row g-mb-20">
                      <div class="col-md-3 align-self-center g-mb-5 g-mb-0--md">
                        <label class="mb-0" >Option Name</label>
                      </div>

                      <div class="col-md-9 align-self-center">
                        <div class="form-group g-pos-rel mb-0">

                          <input id="caption" name="caption" class="form-control form-control-md   g-rounded-4 g-px-20 g-py-12" type="text" value="<?php echo $caption; ?>" required="required" data-msg="Location name"
                          data-error-class="u-has-error-v3" data-success-class="has-success" aria-required="true">
                        </div>
                      </div>
                    </div>



                    <div>
                      <button class="btn btn-md btn-xl--md u-btn-lightblue-v3 g-width-160--md g-font-size-12 g-font-size-default--md g-mb-10" type="submit">Save Changes</button>
                   <!--   <button class="btn btn-md btn-xl--md u-btn-outline-gray-dark-v6 g-font-size-12 g-font-size-default--md g-mr-10 g-mb-10" type="reset">Cancel</button> -->
                    </div>
                  </form>
                </div>

<?php

}