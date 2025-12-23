<?php
include_once(MODX_CORE_PATH.'components/custom/common.inc.php');
$state_array = getState();
$path = MODX_CORE_PATH . 'components/custom/';
$result = $modx->addPackage('custom',$path.'model/','modx_cust_');



?>
  
<div class="alert-box alert-messages text-center"></div>
<?php



if($_POST['action'] =="update"){


$extuser = $modx->getObject('Extuser',array('internalKey'=>$_REQUEST['id']));
$extuser->set('phone',$_POST['phone']);
$extuser->set('firstname',$_POST['firstname']);
$extuser->set('lastname',$_POST['lastname']);
$extuser->set('address',$_POST['address']);
$extuser->set('address2',$_POST['address2']);
$extuser->set('city',$_POST['city']);
$extuser->set('state',$_POST['state']);
$extuser->set('country',$_POST['country']);
$extuser->set('country_code',$_POST['country_code']);
$extuser->set('zip',$_POST['zip']);
$extuser->set('cell',$_POST['cell']);
$extuser->save();
	

$user = $modx->getObject('modUser',$_REQUEST['id']);
$user->set('username',$_POST['email']);
$user->save();

$user_profile = $modx->getObject('modUserProfile',array('internalKey' =>$_REQUEST['id']));
$user_profile->set('email',$_POST['email']);
$user_profile->save();
	
		if($_POST['password']){
			//$sql_up = "UPDATE modx_web_users SET  password='".md5($_POST['password'])."' WHERE id='".$uid."'";
			//echo $sql_up;
			$user->set('password',$_POST['password']);
			$user->save();
	
		
		}
		
?>
<script>
 showAndDismissAlert('success', 'Profile updated');
</script>
<?php

}

$userData = $modx->getObject('modUser',$_REQUEST['id']);


$memberData = $modx->getObject('Extuser',array('internalKey'=>$_REQUEST['id']));




?>


<div class="h-100 g-brd-around g-brd-gray-light-v7 g-rounded-4 g-pa-15 g-pa-20--md">
                  <form class="js-validate" method="post" >
                  <input type="hidden" name="id" value="<?php echo $_REQUEST['id']; ?>" />
                      <input type="hidden" name="action" value="<?php echo $action; ?>" />
                 
                    <header>
                      <h2 class="text-uppercase g-font-size-12 g-font-size-default--md g-color-black mb-0">[[*pagetitle]] <?php if($docID){ echo'<a href="[[~'.$docID.']]" target="_blank" style="font-size:10px">Preview Page</a>';} ?></h2>
                    </header>

                    <hr class="d-flex g-brd-gray-light-v7 g-my-15 g-my-30--md">



 <div class="row g-mb-20">
  <div class="col-md-3 align-self-center g-mb-5 g-mb-0--md">
	<label class="mb-0" >First Name</label>
  </div>

  <div class="col-md-9 align-self-center">
	<div class="form-group g-pos-rel mb-0">

	  <input id="firstname" name="firstname" class="form-control form-control-md   g-rounded-4 g-px-20 g-py-12" type="text" value="<?php echo $memberData->get('firstname'); ?>" required="required" data-msg="Email"
	  data-error-class="u-has-error-v3" data-success-class="has-success" aria-required="true">
	</div>
  </div>
</div>

<div class="row g-mb-20">
  <div class="col-md-3 align-self-center g-mb-5 g-mb-0--md">
	<label class="mb-0" >Last Name</label>
  </div>

  <div class="col-md-9 align-self-center">
	<div class="form-group g-pos-rel mb-0">

	  <input id="lastname" name="lastname" class="form-control form-control-md   g-rounded-4 g-px-20 g-py-12" type="text" value="<?php echo $memberData->get('lastname'); ?>" required="required" data-msg="Email"
	  data-error-class="u-has-error-v3" data-success-class="has-success" aria-required="true" >
	</div>
  </div>
</div>


<div class="row g-mb-20">
  <div class="col-md-3 align-self-center g-mb-5 g-mb-0--md">
	<label class="mb-0" >Address</label>
  </div>

  <div class="col-md-9 align-self-center">
	<div class="form-group g-pos-rel mb-0">

	  <input id="address" name="address" class="form-control form-control-md   g-rounded-4 g-px-20 g-py-12" type="text" value="<?php echo $memberData->get('address'); ?>" required="required" data-msg="Email"
	  data-error-class="u-has-error-v3" data-success-class="has-success" aria-required="true" >
	</div>
  </div>
</div>  

<div class="row g-mb-20">
  <div class="col-md-3 align-self-center g-mb-5 g-mb-0--md">
	<label class="mb-0" >City</label>
  </div>

  <div class="col-md-9 align-self-center">
	<div class="form-group g-pos-rel mb-0">

	  <input id="city" name="city" class="form-control form-control-md   g-rounded-4 g-px-20 g-py-12" type="text" value="<?php echo $memberData->get('city'); ?>" required="required" data-msg="Email"
	  data-error-class="u-has-error-v3" data-success-class="has-success" aria-required="true" >
	</div>
  </div>
</div>



<div class="row g-mb-20">
  <div class="col-md-3 align-self-center g-mb-5 g-mb-0--md">
	<label class="mb-0" >State</label>
  </div>

  <div class="col-md-9 align-self-center">
	<div class="form-group g-pos-rel mb-0">
<select id="state" name="state" class="form-control">
<?php

foreach ($state_array as $key => $value){
$select='';
if($key == $memberData->get('state') ){
$select='selected';
}

echo'<option value="'.$key.'" '.$select.'>'.$value.'</option>';
}


?>

	
                    </select>

	</div>
  </div>
</div>



<div class="row g-mb-20">
  <div class="col-md-3 align-self-center g-mb-5 g-mb-0--md">
	<label class="mb-0" >Post Code</label>
  </div>

  <div class="col-md-9 align-self-center">
	<div class="form-group g-pos-rel mb-0">

	  <input id="zip" name="zip" class="form-control form-control-md   g-rounded-4 g-px-20 g-py-12" type="text" value="<?php echo $memberData->get('zip'); ?>" required="required" data-msg="Email"
	  data-error-class="u-has-error-v3" data-success-class="has-success" aria-required="true" >
	</div>
  </div>
</div>           


<div class="row g-mb-20">
  <div class="col-md-3 align-self-center g-mb-5 g-mb-0--md">
	<label class="mb-0" >Cell</label>
  </div>

  <div class="col-md-9 align-self-center">
	<div class="form-group g-pos-rel mb-0">

	  <input id="cell" name="cell" class="form-control form-control-md   g-rounded-4 g-px-20 g-py-12" type="text" value="<?php echo $memberData->get('cell'); ?>" required="required" data-msg="Email"
	  data-error-class="u-has-error-v3" data-success-class="has-success" aria-required="true" >
	</div>
  </div>
</div>


<div class="row g-mb-20">
  <div class="col-md-3 align-self-center g-mb-5 g-mb-0--md">
	<label class="mb-0" >Email</label>
  </div>

  <div class="col-md-9 align-self-center">
	<div class="form-group g-pos-rel mb-0">

	  <input id="username" name="username" class="form-control form-control-md   g-rounded-4 g-px-20 g-py-12" type="email" value="<?php echo $userData->get('username'); ?>" required="required" data-msg="Location name"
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