<?php

include_once(MODX_CORE_PATH.'components/custom/common.inc.php');



class signupProcessor extends modProcessor {
    public function checkPermissions() { return true; }
 
    public function process() {

  
$path = MODX_CORE_PATH . 'components/custom/';
$result = $this->modx->addPackage('custom',$path.'model/','modx_cust_');


############################# CANCEL ACCOUNT
if($_POST['cancelAccount']){



include_once(MODX_CORE_PATH.'components/custom/common.inc.php');


//if (!class_exists('S3')) require_once MODX_CORE_PATH.'components/custom/S3.php';
		
$modUserData = $this->modx->getObject('modUser',array('id'=>$_POST['uid'])); 

######### GET USER
if($modUserData){
$error_message ='has user';
######### GET EXTENDED USER
$customerData = $this->modx->getObject('Extuser',array('internalKey'=>$_POST['uid']));

############ UPDATE EXTENDED USER
if($customerData){
$customerData->set('cancel_time',time());
$customerData->set('user_type','C');
$customerData->save();
//$customerData->remove();

}

############ UPDATE USER PROFILE
$user_profile = $this->modx->getObject('modUserProfile',array('internalKey' =>$_POST["uid"]));

if($user_profile){
$user_profile->set('blocked','1');
$user_profile->set('email','cancel-'.$modUserData->get('username'));
$user_profile->save();
}

$modUserData->set('username','cancel-'.$modUserData->get('username'));
$modUserData->save();
//$modUserData->remove();



}

  return $this->outputArray(array('status' => 'ok','account_canceled'=>$error_message), 1);
}



############################# SEND VERIFY EMAIL
if($_POST['sendVerify']){

$user= $this->modx->getObject('Extuser',array('internalKey'=>$_POST['uid'])); 

if($user){



$email = $user->get('email');
				
	#### EMAIL TEMPLATE
	$template = $this->modx->getObject('modTemplate',$this->modx->getOption('email_template_id'));
	$template_html = $template->get('content');


	#### EMAIL TEXT FROM CHUNK
	$chunk = $this->modx->getObject('modChunk','34');
	$message = nl2br($chunk->get('snippet'));
	$subject = $chunk->get('description');


	$verificationLink ='<a class="button" href="'.$this->modx->makeUrl(171).'?v='.$user->get('verify_code').'">CLICK HERE VERIFY YOUR EMAIL ADDRESS</a>';

	$message = str_replace('[[+first_name]]',$user->get('firstname'),$message);
	$message = str_replace('[[+last_name]]',$user->get('lastname'),$message);
	$message = str_replace('[[+verificationLink]]',$verificationLink,$message);

$text_message = $message;

	$template_html = str_replace('[[+emailTitle]]',$subject,$template_html); 
	$template_html = str_replace('[[+emailContent]]',$message,$template_html);
$template_html = str_replace('[[+listing_subscription_links]]','',$template_html);
$template_html = str_replace('[[+copy_year]]',date('Y'),$template_html);


$emailsender = $this->modx->getOption('from_email');


$this->modx->getService('mail', 'mail.modPHPMailer');
$this->modx->mail->set(modMail::MAIL_BODY,$template_html);
$this->modx->mail->set(modMail::MAIL_BODY_TEXT,$text_message);
$this->modx->mail->set(modMail::MAIL_FROM,$emailsender);
$this->modx->mail->set(modMail::MAIL_FROM_NAME,'Visit South California');
$this->modx->mail->set(modMail::MAIL_SENDER,$emailsender);
$this->modx->mail->set(modMail::MAIL_SUBJECT,$subject);
$this->modx->mail->address('to',$email);
$this->modx->mail->address('reply-to',$emailsender);
$this->modx->mail->setHTML(true);
if (!$this->modx->mail->send()) {
$error = $this->modx->mail->mailer->ErrorInfo;
	$this->modx->log(modX::LOG_LEVEL_ERROR,'An error occurred while trying to send the email: '.$this->modx->mail->mailer->ErrorInfo);
}
$this->modx->mail->reset();




}
       return $this->outputArray(array('status' => 'ok','mail'=>$email ), 1);

}





if($_POST['userSignup']){



$user_name_check = $this->modx->getObject('modUser',array('username' => $_POST['sign_user_name']));

$email_status = 'ok';
$account_created = '';
$email_status = '';
//$user_name_check = "1";


if($user_name_check){

$errors_message = 'Email already used';
	$email_status = 'used';
	$account_created = '';
	$answer['errors'] = $errors_message;
	$error ='1';

}
else
{



$email = $_POST['sign_user_name'];
$password = $_POST['sign_password'];
$name = $_POST['sign_first_name'].' '.$_POST['sign_last_name'];

$remote_key ="";
$remote_data ="";


$random_hash = substr(md5(uniqid(rand(), true)), 16, 16);


$contexts = empty($contexts) ? array($this->modx->context->get('key')) : explode(',', $contexts);	

 				$moduser = $this->modx->newObject('modUser');
				$moduser->fromArray(array('username' => $email,'active' => true,'remote_key' => $random_hash,'remote_data' => $random_hash ));
 				$moduser->set("password", $password);
 				$profile = $this->modx->newObject('modUserProfile');
				$profile->fromArray(array('email' => $email,'fullname' => $name,'photo'=> '','comment'=> '','dob'=>time(),'blocked'=>'0'));
				$moduser->addOne($profile, 'Profile');
 				//$usergroups = $this->modx->getOption('fbLogin_usergroups',$scriptProperties,'');
				if (!empty($usergroups)) {
		    		$usergroups = explode(',',$usergroups);
					foreach ($usergroups as $usergroupMeta) {
						$usergroupMeta = trim($usergroupMeta);
						$usergroupMeta = explode(':',$usergroupMeta);
						if (empty($usergroupMeta[0])) continue;
 						$pk = array();
						$pk[intval($usergroupMeta[0]) > 0 ? 'id' : 'name'] = $usergroupMeta[0];
						$usergroup = $this->modx->getObject('modUserGroup',$pk);
						if (!$usergroup) continue;
 						$rolePk = !empty($usergroupMeta[1]) ? $usergroupMeta[1] : 'Member';
						$role = $this->modx->getObject('modUserGroupRole',array('name' => $rolePk));
 						$member = $this->modx->newObject('modUserGroupMember');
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





if($moduser->get('id')){

$verify_code = uniqid(mt_rand(), true);


$extended_user = $this->modx->newObject('Extuser');
$extended_user->set('internalKey',$moduser->get('id'));
$extended_user->set('user_type','R');
$extended_user->set('firstname',$_POST['firstname']);
$extended_user->set('email',$email);
$extended_user->set('lastname',$_POST['lastname']);
$extended_user->save();

########### LOG USER
$this->modx->getService('error','error.modError');
		$response =  $this->modx->runProcessor('security/login', array(
					'login_context' => 'web',
					'username' => $_POST['sign_user_name'], /*$username*/
					'password' => $_POST['sign_password'] /*$password */
				));
				
				

#### EMAIL TEMPLATE
$template = $this->modx->getObject('modTemplate',$this->modx->getOption('email_template_id'));
$template_html = $template->get('content');


	#### EMAIL TEXT FROM CHUNK
	$chunk = $this->modx->getObject('modChunk','54');
	$message = nl2br($chunk->get('snippet'));
	$subject = $chunk->get('description');



$verificationLink ='<a class="button" href="'.$this->modx->makeUrl(171).'?v='.$verify_code.'">CLICK HERE VERIFY YOUR EMAIL ADDRESS</a>';

$message = str_replace('[[+first_name]]',$_POST['sign_first_name'],$message);
$message = str_replace('[[+last_name]]',$_POST['sign_last_name'],$message);
$message = str_replace('[[+verificationLink]]',$verificationLink,$message);

$text_message = $message;

	$template_html = str_replace('[[+emailTitle]]',$subject,$template_html); 
	$template_html = str_replace('[[+emailContent]]',$message,$template_html);
$template_html = str_replace('[[+listing_subscription_links]]','',$template_html);
$template_html = str_replace('[[+copy_year]]',date('Y'),$template_html);



$emailsender = $this->modx->getOption('from_email');

$this->modx->getService('mail', 'mail.modPHPMailer');
$this->modx->mail->set(modMail::MAIL_BODY,$template_html);
$this->modx->mail->set(modMail::MAIL_BODY_TEXT,$text_message);
$this->modx->mail->set(modMail::MAIL_FROM,$emailsender);
$this->modx->mail->set(modMail::MAIL_FROM_NAME,'Pacific Slalom');
$this->modx->mail->set(modMail::MAIL_SENDER,$emailsender);
$this->modx->mail->set(modMail::MAIL_SUBJECT,$subject);
$this->modx->mail->address('to',$email);
$this->modx->mail->address('reply-to',$emailsender);
$this->modx->mail->setHTML(true);
if (!$this->modx->mail->send()) {
$error = $this->modx->mail->mailer->ErrorInfo;
	$this->modx->log(modX::LOG_LEVEL_ERROR,'An error occurred while trying to send the email: '.$this->modx->mail->mailer->ErrorInfo);
}
$this->modx->mail->reset();




include_once(MODX_CORE_PATH.'components/custom/MCAPI.class.php');

$api = new MCAPI($this->modx->getOption('mailchimp_api_key'));
	
$list_id = $this->modx->getOption('mailchimp_customers_list_id');

$mergeVars = array('FNAME'=>'','LNAME'=>'');

if($api->listSubscribe($list_id, $_POST['sign_user_name'], $mergeVars) === true) {

}


$account_created = '1';




}
else
{
$account_created='';
	$email_status = 'failed';
	$answer['errors'] = $errors_message;
	$error ='1';
}



}





       return $this->outputArray(array('status' => 'ok','account_created'=>$account_created,'email_status'=>$email_status), 1); 
    }
    
    }
    
}



return 'signupProcessor';
