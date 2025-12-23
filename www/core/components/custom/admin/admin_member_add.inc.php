<?php
include_once(MODX_CORE_PATH.'components/custom/common.inc.php');
$state_array = getState();

$path = MODX_CORE_PATH . 'components/custom/';
$result = $modx->addPackage('custom',$path.'model/','modx_cust_');


?>
  
<div class="alert-box alert-messages text-center"></div>
<?php







if($_POST['username']){

$dupMember = $modx->getObject('Extuser',array('email'=>$_POST['username']));

if(!$dupMember){
include_once(MODX_CORE_PATH.'components/custom/forum_sso_functions.php');


$sessionID = session_id();
$random_hash = substr(md5(uniqid(rand(), true)), 16, 16);

$username = $_POST['username'];
$fullname = $_POST['firstname'].' '.$_POST['lastname'];

$contexts = empty($contexts) ? array($modx->context->get('key')) : explode(',', $contexts);	

$moduser = $modx->newObject('modUser');
$moduser->fromArray(array('username' => $username,'active' => true,'remote_key' => $random_hash,'remote_data' => $random_hash ));
$moduser->set("password", $_POST['password']);
$profile = $modx->newObject('modUserProfile');
$profile->fromArray(array('email' => $username,'fullname' => $fullname,'photo'=> '','comment'=> '','dob'=>time(),'blocked'=>'0'));
$moduser->addOne($profile, 'Profile');
//$usergroups = $modx->getOption('fbLogin_usergroups',$scriptProperties,'');
if (!empty($usergroups)) {
	$usergroups = explode(',',$usergroups);
	foreach ($usergroups as $usergroupMeta) {
		$usergroupMeta = trim($usergroupMeta);
		$usergroupMeta = explode(':',$usergroupMeta);
		if (empty($usergroupMeta[0])) continue;
		$pk = array();
		$pk[intval($usergroupMeta[0]) > 0 ? 'id' : 'name'] = $usergroupMeta[0];
		$usergroup = $modx->getObject('modUserGroup',$pk);
		if (!$usergroup) continue;
		$rolePk = !empty($usergroupMeta[1]) ? $usergroupMeta[1] : 'Member';
		$role = $modx->getObject('modUserGroupRole',array('name' => $rolePk));
		$member = $modx->newObject('modUserGroupMember');
		$member->set('member',0);
		$member->set('user_group',$usergroup->get('id'));
		if (!empty($role)) {
			$member->set('role',$role->get('id'));
		} else {
			$member->set('role',1);
		}
		$moduser->addMany($member,'UserGroupMembers');
	}
}

$moduser->save();

$key=$moduser->get('id');


$extuser = $modx->newObject('Extuser');
$extuser->set('internalKey',$key);
$extuser->set('password',$_POST['password']);
$extuser->set('email',$_POST['username']);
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
	


$user = array();
// After successful register to your website, assign the same user registration information to $user array to register at the websitetoolbox forum.
// For example: You can assign your register POST/GET values to user array like below:
// $user['member'] = $_POST['user'].
// Assign username that's displayed on the forum. 
// This can be an email address if your website doesn't have usernames. In this case, you should also pass in $user['name'] so that the user's name is shown everywhere on the forum. If no name is provided and the username is an email address, the first part of the email address (before the @) is shown everywhere on the forum.
$user['member'] = $fullname;
// Assign password for new registration 
$user['pw'] = $_POST['password'];
// Assign email id for new registration
$user['email'] = $_POST['username'];	
// You can assign optional registration fields to the '$user' array.
// For example: $user['name'] = 'John wright';

// You can also assign optional usergroupid field if you want to register user into any specific usergroup (Uses Registered Users or Pending Approval groups by default)
// For example: $user['usergroupid'] = '489375'; 
$user['usergroupid'] = '1158244'; 
// function called for registering a new user on websitetoolbox forum.
// Return user registeration status as "Registration Complete" / Register Failed Message.
$forumUserID = forumSignup($user);
if($forumUserID == 'Registration Incomplete') {
//echo'success';
	// Redirect to your desired page since registeration was successful.
}
else
{
$extuser->set('forumUserID',$forumUserID);
$extuser->save();
}

$firstname = $_POST['firstname'];

$email = $username;
$from='marketing@irrigear.com.au';
$from_name='Irrigear Grapevine';

#### EMAIL TEMPLATE
$template = $modx->getObject('modTemplate','17');
$template_html_base = $template->get('content');

#### EMAIL TEXT FROM CHUNK ################################################
$chunk = $modx->getObject('modChunk','84');
$message = nl2br($chunk->get('snippet'));
$subject = $chunk->get('description');

$subject = str_replace('[[+first_name]]',ucfirst($firstname),$subject);
		
$message = str_replace('[[+first_name]]',ucfirst($firstname),$message);
$message = str_replace('[[+username]]',$email,$message);
$message = str_replace('[[+password]]',$_POST['password'],$message);

$template_html = str_replace('[[+emailTitle]]',$subject,$template_html_base); 
$template_html = str_replace('[[+emailContent]]',$message.'<br /><br />'.$rsvp_url.'<br />',$template_html);
$template_html = str_replace('[[+copy_year]]',date('Y'),$template_html);
$template_html = str_replace('[[+contact_details]]',$contact_details,$template_html);

//echo $template_html;


//echo $email->get('email');
//echo $email->get('message');


$modx->getService('mail', 'mail.modPHPMailer');
$modx->mail->set(modMail::MAIL_BODY,$template_html);
$modx->mail->set(modMail::MAIL_BODY_TEXT,$message_text_only);
$modx->mail->set(modMail::MAIL_FROM,$from);
$modx->mail->set(modMail::MAIL_FROM_NAME,$from_name);
$modx->mail->set(modMail::MAIL_SENDER,$emailsender);
$modx->mail->set(modMail::MAIL_SUBJECT,$subject);
$modx->mail->address('to',$email);
$modx->mail->address('reply-to',$reply_to);

$modx->mail->setHTML(true);


if (!$modx->mail->send()) {
$error = $modx->mail->mailer->ErrorInfo;
echo $modx->mail->mailer->ErrorInfo;
	$modx->log(modX::LOG_LEVEL_ERROR,'An error occurred while trying to send the email: '.$modx->mail->mailer->ErrorInfo);
}
$modx->mail->reset();




echo'<script>
$(\'.alert-success\').show();
$(\'#success_message\').html(\'Member Added.\');
setTimeout(function() { $(\'.alert-success\').fadeOut(); }, 5000);
</script>';
}
else
{
echo'<script>
$(\'.alert-danger\').show();
$(\'#danger_message\').html(\'Member Email Already Used.\');
setTimeout(function() { $(\'.alert-danger\').fadeOut(); }, 5000);
</script>';
}


}



if(!$member_added){

?>
<script>

$(function () {


$('#add-member').submit(function(e){

$("#save-member").html("<i class='fa fa-spinner fa-spin '></i>Saving");

$("input[type=submit]").attr("disabled", "disabled");
});

});

</script>

<div class="h-100 g-brd-around g-brd-gray-light-v7 g-rounded-4 g-pa-15 g-pa-20--md">
	  <form class="js-validate" method="post" id="add-member"  >
	  <input type="hidden" name="id" value="<?php echo $_REQUEST['id']; ?>" />
		  <input type="hidden" name="action" value="<?php echo $action; ?>" />
	 
		<header>
		  <h2 class="text-uppercase g-font-size-12 g-font-size-default--md g-color-black mb-0">[[*pagetitle]]</h2>
		</header>

		<hr class="d-flex g-brd-gray-light-v7 g-my-15 g-my-30--md">



  <div class="row g-mb-20">
  <div class="col-md-3 align-self-center g-mb-5 g-mb-0--md">
	<label class="mb-0" >First Name</label>
  </div>

  <div class="col-md-9 align-self-center">
	<div class="form-group g-pos-rel mb-0">

	  <input id="firstname" name="firstname" class="form-control form-control-md   g-rounded-4 g-px-20 g-py-12" type="text" value="<?php echo $_POST['firstname']; ?>" required="required" data-msg="Email"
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

	  <input id="lastname" name="lastname" class="form-control form-control-md   g-rounded-4 g-px-20 g-py-12" type="text" value="<?php echo $_POST['lastname']; ?>" required="required" data-msg="Email"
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

	  <input id="address" name="address" class="form-control form-control-md   g-rounded-4 g-px-20 g-py-12" type="text" value="<?php echo $_POST['address']; ?>" required="required" data-msg="Email"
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

	  <input id="city" name="city" class="form-control form-control-md   g-rounded-4 g-px-20 g-py-12" type="text" value="<?php echo $_POST['city']; ?>" required="required" data-msg="Email"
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
if($key == $_POST['state'] ){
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

	  <input id="zip" name="zip" class="form-control form-control-md   g-rounded-4 g-px-20 g-py-12" type="text" value="<?php echo $_POST['zip']; ?>" required="required" data-msg="Email"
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

	  <input id="cell" name="cell" class="form-control form-control-md   g-rounded-4 g-px-20 g-py-12" type="text" value="<?php echo $_POST['cell']; ?>" required="required" data-msg="Email"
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

	  <input id="username" name="username" class="form-control form-control-md   g-rounded-4 g-px-20 g-py-12" type="email" value="<?php echo $_POST['username']; ?>" required="required" data-msg="Email"
	  data-error-class="u-has-error-v3" data-success-class="has-success" aria-required="true">
	</div>
  </div>
</div>
                    
<div class="row g-mb-20">
  <div class="col-md-3 align-self-center g-mb-5 g-mb-0--md">
	<label class="mb-0" >Password</label>
  </div>

  <div class="col-md-9 align-self-center">
	<div class="form-group g-pos-rel mb-0">

	  <input id="password" name="password" class="form-control form-control-md   g-rounded-4 g-px-20 g-py-12" type="text" value="" required="required" data-msg="LPassword"
	  data-error-class="u-has-error-v3" data-success-class="has-success" aria-required="true">
	</div>
  </div>
</div>




                    
  

                    <div>
                    

                      <button class="btn btn-md btn-xl--md u-btn-lightblue-v3 g-width-160--md g-font-size-12 g-font-size-default--md g-mb-10" id="save-member" type="submit">Save Member</button>
                   <!--   <button class="btn btn-md btn-xl--md u-btn-outline-gray-dark-v6 g-font-size-12 g-font-size-default--md g-mr-10 g-mb-10" type="reset">Cancel</button> -->
                    </div>
                  </form>
                </div>







<?php
}