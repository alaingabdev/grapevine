<?php
include_once(MODX_CORE_PATH.'components/custom/common.inc.php');

$path = MODX_CORE_PATH . 'components/custom/';
$result = $modx->addPackage('custom',$path.'model/','modx_cust_');

$state_array = getState();


$uid =$modx->user->get('id');



include_once(MODX_CORE_PATH.'components/custom/forum_sso_functions.php');

///$string = 'https://api.websitetoolbox.com/v1/api/users?x-api-key=Few0OZCmxeUAXC8AiQhLaPdo4xAwBDRGoXEU8Q30';
//echo"OID".$orderid;
// create a new curl resource



//Mub3g0bZGl4V8B4HD2KNF9k9tvCVMuxmaWjKit3T

/*

### GET USERS
$ch = curl_init('https://api.websitetoolbox.com/v1/api/users');                                                                      

curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);                                                                      

curl_setopt($ch, CURLOPT_HTTPHEADER, array(                                                                          

'x-api-key: '.API_KEY.'', 
'Content-Type: application/json',                                                                                
'Content-Length: ' . strlen($data_string))                                                                       

);                                                                                                                   

$result = curl_exec($ch);
print_r($result);



$userID ='5904524';
$data = array("username" => "algabupdated22");                                                                    
$data_string = json_encode($data);                                                                                   

$ch = curl_init('https://api.websitetoolbox.com/v1/api/users/'.$userID);                                                                      

curl_setopt($ch, CURLOPT_POSTFIELDS, $data_string);                                                                  

curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);                                                                      

curl_setopt($ch, CURLOPT_HTTPHEADER, array(                                                                          

'x-api-key: '.API_KEY.'', 
'Content-Type: application/json',                                                                                
'Content-Length: ' . strlen($data_string))                                                                       

);                                                                                                                   

$result = curl_exec($ch);



   print_r($result);

*/

if($_POST['email']){

$current_profile = $modx->getObject('Extuser',array('internalKey'=>$uid));

$user = $modx->getObject('modUser',$uid);
$user->set('username',$_POST['email']);
$user->save();

$user_profile = $modx->getObject('modUserProfile',array('internalKey' =>$uid));
$user_profile->set('email',$_POST['email']);
$user_profile->save();

$partner_up = $modx->getObject('Extuser',array('internalKey' =>$uid));
$partner_up->set('email',$_POST['email']);
$partner_up->save();
		

		
		if($_POST['password']){
			//$sql_up = "UPDATE modx_web_users SET  password='".md5($_POST['password'])."' WHERE id='".$uid."'";
			//echo $sql_up;
			$user->set('password',$_POST['password']);
			$user->save();
	
		
		}



if($_POST['forumUserID']){

if($current_profile->get('email') != $_POST['email']){
$data = array("email" => $_POST['email']);                                                                    
$data_string = json_encode($data);                                                                                   

$ch = curl_init('https://api.websitetoolbox.com/v1/api/users/'.$_POST['forumUserID']);                                                                      

curl_setopt($ch, CURLOPT_POSTFIELDS, $data_string);                                                                  

curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);                                                                      

curl_setopt($ch, CURLOPT_HTTPHEADER, array(                                                                          

'x-api-key: '.API_KEY.'', 
'Content-Type: application/json',                                                                                
'Content-Length: ' . strlen($data_string))                                                                       

);                                                                                                                   

$result = curl_exec($ch);

}

}
	
			
		
echo'<script>
document.getElementsByClassName("alert-success")[0].style.display ="block";
document.getElementById("success_message").innerHTML ="Login Information Updated.";

setTimeout(function() { document.getElementsByClassName("alert-success")[0].style.display ="none"; }, 5000);
</script>';		

$loginUpdated = 1;
}



if($_POST['first_name']){
$current_profile = $modx->getObject('Extuser',array('internalKey'=>$uid));


$fullname = $_POST['first_name'].' '.$_POST['last_name'];
//$sql_up = "UPDATE modx_web_user_attributes SET  fullname='".addslashes($fullname)."' WHERE internalKey='".$uid."'";
//$result = $modx->db->query($sql_up);

$user_profile = $modx->getObject('modUserProfile',array('internalKey' =>$uid));
$user_profile->set('fullname',$fullname);
$user_profile->save();


$partner_up = $modx->getObject('Extuser',array('internalKey' =>$uid));
$partner_up->set('firstname',$_POST['first_name']);
$partner_up->set('lastname',$_POST['last_name']);
$partner_up->set('company',$_POST['company']);
$partner_up->set('phone',$_POST['phone']);
$partner_up->set('cell',$_POST['cell']);
$partner_up->set('address',$_POST['address']);
$partner_up->set('address2',$_POST['address2']);
$partner_up->set('city',$_POST['city']);
$partner_up->set('state',$_POST['state']);
$partner_up->set('zip',$_POST['zip']);
$partner_up->save();


if($_POST['forumUserID']){

$current_name = $current_profile->get('first_name').' '.$current_profile->get('first_name');

	if($current_name != $fullname){

	$data = array("name" => $_POST['first_name'].' '.$_POST['last_name'],"username" => $_POST['first_name'].' '.$_POST['last_name']);                                                                    
	$data_string = json_encode($data);                                                                                   

	$ch = curl_init('https://api.websitetoolbox.com/v1/api/users/'.$_POST['forumUserID']);                                                                      

	curl_setopt($ch, CURLOPT_POSTFIELDS, $data_string);                                                                  

	curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);                                                                      

	curl_setopt($ch, CURLOPT_HTTPHEADER, array(                                                                          

	'x-api-key: '.API_KEY.'', 
	'Content-Type: application/json',                                                                                
	'Content-Length: ' . strlen($data_string))                                                                       

	);                                                                                                                   

	$result = curl_exec($ch);
	}

}
	
		
echo'<script>
document.getElementsByClassName("alert-success")[0].style.display ="block";
document.getElementById("success_message").innerHTML ="Contact Information Updated.";

setTimeout(function() { document.getElementsByClassName("alert-success")[0].style.display ="none"; }, 5000);
</script>';		

}



$userData = $modx->getObject('Extuser',array('internalKey'=>$uid));



?>
<script type="text/javascript">



function editAccount(){

$('#editAccount').show();
}

function cancelUpdate(){
$('#editAccount').hide();
}

function validate_login_form(){
//$('profileUpdated').setStyle('display','none');

jQuery.ajax({
    type: 'POST',
    dataType:"json",
    url: "assets/components/custom/connector.php?action=profile",
    data: 'check=1&uid=<?php echo $uid; ?>&checkEmailAccount='+$('#email').val(),
    success: function(data) {

		if(data.results.status =="error"){
 
		}
		else
		{

		
		}
	
 		validate_form_final(data.results.status);
    }
}).done(function() { //use this

});
	
return false;

}



function validate_form_final(answer){

var missing_field = 0;

var all_fields = new Array("passwordconf","passwordmatch","email","emailused","emailinvalid","passwordlenght");	

	for (var i=0;i<all_fields.length;i++){		
	$('#'+all_fields[i]+'_error').hide();
	
	}	


if(answer == 'usedEmail'){
	$('#emailused_error').show();
missing_field = 1;
}


if(document.getElementById('password').value){

if($('#password').val().length < '6'){
	$('#passwordlenght_error').show();
missing_field = 1;
}
else
{
if(document.getElementById('password').value != document.getElementById('password_conf').value){
$('#passwordmatch_error').show();
missing_field = 1;
}

}

}

if(!$('#email').val()){
	$('#email_error').show();
missing_field = 1;
}
else
{

var reg = /^([A-Za-z0-9_\-\.])+\@([A-Za-z0-9_\-\.])+\.([A-Za-z]{2,4})$/;

   var address = $('#email').val();
   if(reg.test(address) == false) {
	$('#emailinvalid_error').show();
missing_field = 1;
   }
}



if(missing_field != "1"){
document.loginupfrm.submit();
}

}

function validate_form(){

var missing_field = 0;

$('.form_error').hide();

if(!$('#cell').val()){
	$('#cell_error').show();
missing_field = 1;
}

	if(!$('#first_name').val()){
	$('#firstname_error').show();
missing_field = 1;
}


	if(!$('#last_name').val()){
	$('#lastname_error').show();
missing_field = 1;
}


	if(!$('#company').val()){
	$('#company_error').show();
missing_field = 1;
}

	if(!$('#address').val()){
	$('#address_error').show();
missing_field = 1;
}

	if(!$('#city').val()){
	$('#city_error').show();
missing_field = 1;
}

	if(!$('#state').val()){
	$('#state_error').show();
missing_field = 1;
}

	if(!$('#zip').val()){
	$('#zip_error').show();
missing_field = 1;
}


if(missing_field != "1"){
document.profileupfrm.submit();
}
else
{
return false;
}

}


function edit_login(){

$('#edit_login').show();
}

</script>


<?php
if($userData){
?>
<h2 class="h4 g-font-weight-300">Your Contact Information</h2>
<p class="g-mb-25"></p>
<form name="profileupfrm" action="[[~81]]" method="post"  onSubmit="return validate_form(this);">
<input type="hidden" name="forumUserID" value="<?php echo $userData->get('forumUserID'); ?>" />

<div class="form-group row g-mb-25">
<label class="col-sm-3 col-form-label g-color-gray-dark-v2 g-font-weight-700 text-sm-right g-mb-10">First Name*</label>
	<div class="col-sm-9">
	<div class="form_error" id='first_name_error' >Enter First Name</div>
		<input  class="form-control u-form-control rounded-0" placeholder="First Name" id="first_name" name="first_name" tabindex="1" value="<?php echo $userData->get('firstname');?>">
	
	</div>
</div>


<div class="form-group row g-mb-25">
<label class="col-sm-3 col-form-label g-color-gray-dark-v2 g-font-weight-700 text-sm-right g-mb-10">Last Name*</label>
	<div class="col-sm-9">
	<div class="form_error" id='last_name_error' >Enter Last Name</div>
		<input  class="form-control u-form-control rounded-0" placeholder="Last Name" id="last_name" name="last_name" tabindex="2" value="<?php echo $userData->get('lastname');?>">
	</div>
</div>
						
<div class="form-group row g-mb-25">
<label class="col-sm-3 col-form-label g-color-gray-dark-v2 g-font-weight-700 text-sm-right g-mb-10">Company*</label>
	<div class="col-sm-9">
	<div class="form_error" id='company_error' >Enter Company Name</div>
		<input  class="form-control u-form-control rounded-0" placeholder="Company Name" id="company" name="company" tabindex="3" value="<?php echo $userData->get('company');?>">
	</div>
</div>
												

<div class="form-group row g-mb-25">
<label class="col-sm-3 col-form-label g-color-gray-dark-v2 g-font-weight-700 text-sm-right g-mb-10">Address*</label>
	<div class="col-sm-9">
	<div class="form_error" id='address_error' >Enter Address</div>
		<input  class="form-control u-form-control rounded-0" placeholder="Address" id="address" name="address" tabindex="4" value="<?php echo $userData->get('address');?>">
	</div>
</div>

<div class="form-group row g-mb-25">
<label class="col-sm-3 col-form-label g-color-gray-dark-v2 g-font-weight-700 text-sm-right g-mb-10">City*</label>
	<div class="col-sm-9">
	<div class="form_error" id='city_error' >Enter City</div>
		<input  class="form-control u-form-control rounded-0" placeholder="City" id="city" name="city" tabindex="5" value="<?php echo $userData->get('city');?>">
	</div>
</div>

					

<div class="form-group row g-mb-25">
<label class="col-sm-3 col-form-label g-color-gray-dark-v2 g-font-weight-700 text-sm-right g-mb-10">State*</label>
	<div class="col-sm-9">
<select id="state" name="state" class="form-control u-form-control rounded-0 ">
<?php

foreach ($state_array as $key => $value){
$select='';
if($key == $userData->get('state') ){
$select='selected';
}

echo'<option value="'.$key.'" '.$select.'>'.$value.'</option>';
}


?>

	
                    </select>
	</div>
</div>	

<div class="form-group row g-mb-25">
<label class="col-sm-3 col-form-label g-color-gray-dark-v2 g-font-weight-700 text-sm-right g-mb-10">Post Code*</label>
	<div class="col-sm-9">
	<div class="form_error" id='zip_error' >Enter Post Code</div>
		<input  class="form-control u-form-control rounded-0" placeholder="Post Code" id="zip" name="zip" tabindex="6" value="<?php echo $userData->get('zip');?>">
	</div>
</div>		


<div class="form-group row g-mb-25">
<label class="col-sm-3 col-form-label g-color-gray-dark-v2 g-font-weight-700 text-sm-right g-mb-10">Cell*</label>
	<div class="col-sm-9">
	<div class="form_error" id='cell_error' >Enter Cell</div>
		<input  class="form-control u-form-control rounded-0" placeholder="Phone" id="cell" name="cell" tabindex="4" value="<?php echo $userData->get('cell');?>">
	</div>
</div>		

<div class="form-group row g-mb-25">
<label class="col-sm-3 col-form-label g-color-gray-dark-v2 g-font-weight-700 text-sm-right g-mb-10">Phone</label>
	<div class="col-sm-9">
	<div class="form_error" id='phone_error' >Enter Phone</div>
		<input  class="form-control u-form-control rounded-0" placeholder="Phone" id="phone" name="phone" tabindex="4" value="<?php echo $userData->get('phone');?>">
	</div>
</div>	


<div class="form-group row g-mb-25">
<label class="col-sm-3 col-form-label g-color-gray-dark-v2 g-font-weight-700 text-sm-right g-mb-10">*required fields</label>
	<div class="col-sm-9">
	</div>
</div>	


<div class="text-sm-right">
   <input type="submit" name="upprofile" class="btn u-btn-primary rounded-0 g-py-12 g-px-25" value="Save Changes" />             

                  </div>
</form>


<form name="loginupfrm" action="[[~81]]" method="post"  onSubmit="return validate_login_form(this);">
<input type="hidden" name="forumUserID" value="<?php $userData->get('forumUserID'); ?>" />

<h2 class="h4 g-font-weight-300">Your Login Information <!--<span class="help_link"><a href="#" onclick="edit_login();return false">Edit</a></span>--></h2>



<div id="edit_login" style="display:none-" />


               <!-- <p class="g-mb-25">Reset your password, change verifications and so on.</p> -->

                <form>


<div class="form-group row g-mb-25">
<label class="col-sm-3 col-form-label g-color-gray-dark-v2 g-font-weight-700 text-sm-right g-mb-10">Email</label>
	<div class="col-sm-9">
		<div class="form_error" id='email_error' >Enter Email</div>
<div class="form_error" id='emailinvalid_error' >Enter Valid Email</div>
<div class="form_error" id='emailused_error' >Email Already Used</div>
		<input  class="form-control u-form-control rounded-0" placeholder="Email" name="email" id="email"type="email" value="<?php echo $userData->get('email');?>" >
	</div>
</div>		

                  <!-- New Password -->
                  <div class="form-group row g-mb-25">
                    <label class="col-sm-3 col-form-label g-color-gray-dark-v2 g-font-weight-700 text-sm-right g-mb-10">New password</label>
                    <div class="col-sm-9">
                    <div class="form_error" id='passwordlenght_error' >Password 6 chars minimum</div>
                      <div class="input-group g-brd-primary--focus">
                        <input class="form-control form-control-md border-right-0 rounded-0 g-py-13 pr-0" placeholder="New password" name="password" id="password" type="password">
                        <div class="input-group-append">
                          <span class="input-group-text g-bg-white g-color-gray-light-v1 rounded-0"><i class="icon-lock"></i></span>
                        </div>
                      </div>
                    </div>
                  </div>
                  <!-- End New Password -->

                  <!-- Verify Password -->
                  <div class="form-group row g-mb-25">
                    <label class="col-sm-3 col-form-label g-color-gray-dark-v2 g-font-weight-700 text-sm-right g-mb-10">Verify password</label>
                    <div class="col-sm-9">
                    	<div class="form_error" id='passwordmatch_error' >Passwords Must Match</div>	
<div class="form_error" id='passwordconf_error' >Enter Confirm Password</div>	
                      <div class="input-group g-brd-primary--focus">
                        <input class="form-control form-control-md border-right-0 rounded-0 g-py-13 pr-0" placeholder="Verify password"  name="password_conf" id="password_conf"  type="password">
                        <div class="input-group-append">
                          <span class="input-group-text g-bg-white g-color-gray-light-v1 rounded-0"><i class="icon-lock"></i></span>
                        </div>
                      </div>
                    </div>
                  </div>
                  <!-- End Verify Password -->

  
                 
                  <hr class="g-brd-gray-light-v4 g-my-25">

                  <div class="text-sm-right">
                  <input type="submit" name="uplogin" id="more_profile" class="btn u-btn-primary rounded-0 g-py-12 g-px-25" value="Save Changes" />
           
                  </div>
                </form>
                
<?php
}
else
{
echo'<b>You are logged as Modx Admin, log as a Super Admin or regular member.</b> ';
}