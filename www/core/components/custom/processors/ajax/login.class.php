<?php

include_once(MODX_CORE_PATH.'components/custom/common.inc.php');

//$path = MODX_CORE_PATH . 'components/extendeduser/';
//$result = $modx->addPackage('extendeduser',$path.'model/','modx_extended_');

class loginProcessor extends modProcessor {
    public function checkPermissions() { return true; }
 
    public function process() {
   
  $member_check = $this->modx->getObject('modUser',array('username'=>trim($_POST['log_user_name']))); 



if($_POST['adminLogin']){

if($member_check){

	if($member_check->isMember('Administrator')){
	$member_admin ='yes';
	}
	else
	{
	$member_admin ='no';
	$member_check ='';
	}

}

}


if($member_check && $member_admin !="no"){
$profile = $member_check->getOne('Profile');

	if($profile->get('blocked') == "1"){
	
		if($profile->get('remote_data') == ""){
		$logged_status = "blocked_spam";
		}
		else
		{
		$logged_status = "blocked_activation";
		}
	
	}
	else
	{

	$log_url = $this->modx->makeUrl(163);
	
		$this->modx->getService('error','error.modError');
		$response =  $this->modx->runProcessor('security/login', array(	
		            'login_context' => 'web',
					'username' => $_POST['log_user_name'], /*$username*/
					'password' => $_POST['log_password'] /*$password */
				));
				
				if (($response instanceof modProcessorResponse) && !$response->isError()) {
		
				$logged_status = 'success';
				} else {
				$errors = $response->getAllErrors();
				$error_message = implode("\n",$errors);
				$logged_status = 'failed-'.$error_message;
		
				} 
	}  
}
else{
	$logged_status = 'failed -'.md5($_POST['log_password']).'-';
}

	

       return $this->outputArray(array('status' => 'ok','logged_status' =>$logged_status,'log_url' =>$log_url,'member_admin' =>$member_admin), 1); 
    }
}



return 'loginProcessor';
