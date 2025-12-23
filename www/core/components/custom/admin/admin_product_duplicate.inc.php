<?php
include_once(MODX_CORE_PATH.'components/custom/common.inc.php');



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



$product = $modx->getObject('msProduct',array('id'=>$_REQUEST['id'])); 
$dup_pagetitle = $product->get('pagetitle');

if($_POST['pagetitle']){

$alias = str_replace("/","-",$_POST['pagetitle']);
$test_alias = $modx->newObject('modResource');

$test_alias_url = $test_alias->cleanAlias($alias);


$product_dup = $modx->getObject('modResource',array('alias'=>$test_alias_url)); 

//echo"__".$product_dup->get('pagetitle');

if($product_dup){
echo'<script>
$(\'.alert-danger\').show();
$(\'#danger_message\').html(\'Product already exist\');
</script>';
}
else
{

$product_dup = $modx->getObject('msProduct',array('id'=>$_REQUEST['id'])); 

if($product_dup){
$dup_prod_name = $_POST['pagetitle'];
$alias = str_replace("/","-",$dup_prod_name);

$product = $modx->newObject('msProduct'); 

$published ='0';

$product->set('published',$published);
$product->set('searchable',$published);
$product->set('template','16');
$product->set('alias',$product->cleanAlias($alias));
$product->set('pagetitle',$dup_prod_name);
$product->set('description',$product_dup->get('description'));
$product->set('link_attributes',$test_alias_url);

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




$filedir = $_SERVER['DOCUMENT_ROOT'].'/assets/images/products/'.$test_alias_url.'/'; // the directory for the original image
	###### CREATE PARTNER DIR IF DOESN'T EXIST
	if (!file_exists($filedir)) {
	   mkdir($filedir, 0755);
	}
}



$editProdUrl = $modx->makeUrl('70').'?id='.$product->get('id');
$modx->sendRedirect($editProdUrl);




}



$pagetitle  = $_POST['pagetitle'];
}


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

<div>Duplicate <b><?php echo $dup_pagetitle; ?> ?</b><br /><br /></div>

           
<div class="row g-mb-20">
  <div class="col-md-3 align-self-center g-mb-5 g-mb-0--md">
	<label class="mb-0" >New Product Name</label>
  </div>

  <div class="col-md-9 align-self-center">
	<div class="form-group g-pos-rel mb-0">

	  <input id="pagetitle" name="pagetitle" class="form-control form-control-md   g-rounded-4 g-px-20 g-py-12" type="text" value="<?php echo $pagetitle; ?>" required="required" data-msg="Location name"
	  data-error-class="u-has-error-v3" data-success-class="has-success" aria-required="true">
	</div>
  </div>
</div>


           

                    
  
                  
                    <div>
                      <button class="btn btn-md btn-xl--md u-btn-lightblue-v3 g-width-160--md g-font-size-12 g-font-size-default--md g-mb-10" type="submit">Create Duplicate</button>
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