<?php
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



if($_GET['del']){


$delete_store_doc = $modx->getObject('modResource', array('id'=>$_GET['del']));
//echo $delete_this->get('docID');

if($delete_store_doc){
$delete_store_doc->remove();
$modx->cacheManager->refresh();
}


echo'<script>
$(\'.alert-success\').show();
$(\'#success_message\').html(\'Category deleted.\');
setTimeout(function() { $(\'.alert-success\').fadeOut(); }, 5000);
</script>';


}
else
{


if($_POST['action'] =="add"){


$alias = aliasFromName($_POST['pagetitle']);

$dup_alias_check = $modx->getObject('modResource', array('alias'=>$alias,'parent'=>$_POST['parent']));

if($dup_alias_check){
echo'<script>
$(\'.alert-danger\').show();
$(\'#danger_message\').html(\'Category with that name already exist\');

</script>';
}
else
{


$template='23';


 ############ CREATE TEST ALIAS
$add_category_doc = $modx->newObject('modResource');
$add_category_doc->set('publishedon',time());
$add_category_doc->set('published',$published);
$add_category_doc->set('searchable',$published);

$add_category_doc->set('alias',$alias);

$add_category_doc->set('pagetitle',$_POST['pagetitle']);
$add_category_doc->set('pub_date','0');
$add_category_doc->set('editedon',time());
$add_category_doc->set('content',$_POST['content']);
$add_category_doc->set('parent',$_POST['parent']);
$add_category_doc->set('template',$template);
$add_category_doc->set('hidemenu','0');
$add_category_doc->save();


echo'<script>
$(\'.alert-success\').show();
$(\'#success_message\').html(\'Category Added.\');
setTimeout(function() { $(\'.alert-success\').fadeOut(); }, 5000);
</script>';

$category_added ='1';
}

$modx->cacheManager->refresh();

}

################################# UPDATE

if($_POST['action'] =="update"){

$up_doc = $modx->getObject('modResource', $_REQUEST['id']);

if($up_doc){

$up_doc->set('publishedon',$publish_time);
$up_doc->set('published',$published);
$up_doc->set('searchable',$published);

if($_POST['parent']){
$up_doc->set('parent',$_POST['parent']);
}

$up_doc->set('content',$_POST['content']);
$up_doc->set('pagetitle',$_POST['pagetitle']);
$up_doc->save();

$modx->cacheManager->refresh();

$form_updated ='1';

echo'<script>
$(\'.alert-success\').show();
$(\'#success_message\').html(\'Category updated.\');
setTimeout(function() { $(\'.alert-success\').fadeOut(); }, 5000);
</script>';
}

}



if($type =="supercat"){
$parent ='83';
}

if($action =="update"){
$doc = $modx->getObject('modResource', $_REQUEST['id']);

if($doc){
$docID = $_REQUEST['id'];

$pagetitle = $doc->get('pagetitle');
$longtitle = $doc->get('longtitle');
$content = $doc->get('content');
$published = $doc->get('published');
$introtext = $doc->get('introtext');
$parent = $doc->get('parent');
$content = $doc->get('content');

 $c = $modx->newQuery('modResource');
$c->where(array('parent' => $_REQUEST['id']));
$total_products = $modx->getCount('modResource',$c);


}

}


if($category_added){
echo'<a href="[[~130]]" class="btn btn-md btn-xl--md u-btn-lightblue-v3 g-width-260--md g-font-size-12 g-font-size-default--md g-mb-10" >Back to Resources Categories</a>';
}
else
{
?>



<style>
[aria-labelledby] {
    opacity: 1;
}

</style>


<div class="h-100 g-brd-around g-brd-gray-light-v7 g-rounded-4 g-pa-15 g-pa-20--md">
                  <form class="js-validate" method="post" >
                  <input type="hidden" name="id" value="<?php echo $_REQUEST['id']; ?>" />
                      <input type="hidden" name="action" value="<?php echo $action; ?>" />
                    <header>
                      <h2 class="text-uppercase g-font-size-12 g-font-size-default--md g-color-black mb-0">[[*pagetitle]]</h2>
                    </header>

                    <hr class="d-flex g-brd-gray-light-v7 g-my-15 g-my-30--md">


<?php
if($parent != "83"){

echo'<div class="row g-mb-20">
  <div class="col-md-3 align-self-center g-mb-5 g-mb-0--md">
	<label class="mb-0" >Category</label>
  </div>

  <div class="col-md-9 align-self-center">
	<div class="form-group g-pos-rel mb-0">
<select name="parent" id="prod-cat" class="form-control">';

echo'<option value="88">Resources</option>';
$c = $modx->newQuery('modResource');
$c->where(array('parent' => '88'));
$c->sortby('pagetitle','ASC');
$cats = $modx->getCollection('modResource',$c); 
foreach($cats as $cat) {
$selected ='';

if($cat->get('id') == $parent){
$selected =' selected ';
}

echo'<option value="'.$cat->get('id').'" '.$selected.' >'.$cat->get('pagetitle').'</option>';


$c = $modx->newQuery('modResource');
$c->where(array('template' => '23','parent' => $cat->get('id')));
$c->sortby('pagetitle','ASC');
$sub_cats = $modx->getCollection('modResource',$c); 
foreach($sub_cats as $sub_cat) {

$selected ='';

if($sub_cat->get('id') == $parent){
$selected =' selected ';
}

echo'<option value="'.$sub_cat->get('id').'" '.$selected.' >&nbsp;&nbsp;-'.$sub_cat->get('pagetitle').'</option>';

}


}

echo'</select> 
 	</div>
  </div>
</div>';

}

?>
           
<div class="row g-mb-20">
  <div class="col-md-3 align-self-center g-mb-5 g-mb-0--md">
	<label class="mb-0" >Name</label>
  </div>

  <div class="col-md-9 align-self-center">
	<div class="form-group g-pos-rel mb-0">

	  <input id="pagetitle" name="pagetitle" class="form-control form-control-md   g-rounded-4 g-px-20 g-py-12" type="text" value="<?php echo $pagetitle; ?>" required="required" data-msg="Location name"
	  data-error-class="u-has-error-v3" data-success-class="has-success" aria-required="true">
	</div>
  </div>
</div>


               


<div class="row g-mb-20">
  <div class="col-md-3  g-mb-5 g-mb-0--md">
	<label class="mb-0" >Text</label>
  </div>

  <div class="col-md-9 align-self-center">
	<div class="form-group g-pos-rel mb-0">
		<textarea id="content" name="content" class="texteditor form-control form-control-md  g-rounded-4 g-px-20 g-py-12" rows="5"><?php echo $content; ?></textarea>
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
                      <button class="btn btn-md btn-xl--md u-btn-lightblue-v3 g-width-160--md g-font-size-12 g-font-size-default--md g-mb-10" type="submit">Save Changes</button>
<?php
if($_REQUEST['id']){

if($total_products =="0"){
echo'&nbsp;&nbsp;&nbsp;<a class="btn btn-md btn-xl--md g-bg-lightred-v2 g-width-160--md g-font-size-12 g-font-size-default--md g-mb-10 g-color-white deleteconf" id="'.$_REQUEST['id'].'" data-toggle="modal" href="#">
	Delete <i class="hs-admin-trash"></i>
  </a>';
}

}

?>                
 
                 
                
                
                    </div>
                  </form>
                </div>


[[$alertModal]]

       

<?php
}

}