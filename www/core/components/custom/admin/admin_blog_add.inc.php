<?php
$path = MODX_CORE_PATH . 'components/custom/';
$result = $modx->addPackage('custom',$path.'model/','modx_cust_');

function aliasFromName($str) {
$clean =  preg_replace('/[^a-zA-Z0-9\s]/', '', strtolower($str)); 
$clean =  preg_replace('!\s+!', '-', $clean); 
	return $clean;
}





$published ='0';
$publish_time ='0';
if($_POST['published'] =="1"){
$published ='1';
$publish_time =time();
}


$pagetitle = $_POST['pagetitle'];
$address = $_POST['address'];
$address2 = $_POST['address2'];
$city = $_POST['city'];
$state = $_POST['state'];
$zip = $_POST['zip'];



################################# ADD

if($_POST['action'] =="add"){

$alias = aliasFromName($_POST['pagetitle']);

$dup_alias_check = $modx->getObject('modResource', array('alias'=>$alias));

if($dup_alias_check){
echo'<script>
$(\'.alert-danger\').show();
$(\'#danger_message\').html(\'News with that name already exist\');

</script>';
}
else
{


 ############ CREATE TEST ALIAS
$add_location_doc = $modx->newObject('modResource');
$add_location_doc->set('publishedon',time());
$add_location_doc->set('published',$published);
$add_location_doc->set('searchable',$published);

$add_location_doc->set('hide_children_in_tree',$hide_children_in_tree);

$add_location_doc->set('alias',$alias);
$add_location_doc->set('link_attributes',$alias);
$add_location_doc->set('pagetitle',$_POST['pagetitle']);
$add_location_doc->set('pub_date','0');
$add_location_doc->set('editedon',time());
$add_location_doc->set('content',$_POST['content']);
$add_location_doc->set('description',$_POST['description']);
$add_location_doc->set('parent','80');
$add_location_doc->set('template','19');
$add_location_doc->set('hidemenu','1');
$add_location_doc->save();

$docID = $add_location_doc->get('id'); 

 


$modx->cacheManager->refresh();

$editProdUrl = $modx->makeUrl('64').'?id='.$add_location_doc->get('id');
$modx->sendRedirect($editProdUrl);



}


}


?>


<div class="h-100 g-brd-around g-brd-gray-light-v7 g-rounded-4 g-pa-15 g-pa-20--md">
                  <form class="js-validate" method="post" >
                      <input type="hidden" name="action" value="add" />
                    <header>
                      <h2 class="text-uppercase g-font-size-12 g-font-size-default--md g-color-black mb-0">[[*pagetitle]]</h2>
                    </header>

                    <hr class="d-flex g-brd-gray-light-v7 g-my-15 g-my-30--md">



                    <div class="row g-mb-20">
                      <div class="col-md-3 align-self-center g-mb-5 g-mb-0--md">
                        <label class="mb-0" >Title</label>
                      </div>

                      <div class="col-md-9 align-self-center">
                        <div class="form-group g-pos-rel mb-0">

                          <input id="pagetitle" name="pagetitle" class="form-control form-control-md   g-rounded-4 g-px-20 g-py-12" type="text" value="<?php echo $pagetitle; ?>" required="required" data-msg="Location name"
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