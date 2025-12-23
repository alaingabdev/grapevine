<?php




// Contents of core/components/tutorial/processors/ajax/hello.class.php
class profileProcessor extends modProcessor {
    public function checkPermissions() { return true; }
 
    public function process() {
    

$path = MODX_CORE_PATH . 'components/custom/';
$result = $this->modx->addPackage('custom',$path.'model/','modx_cust_');




################# CHECK IF USER ALREADY EXIST NEW PROFILE

if($_POST['checkEmail']){

	$user_dup_check = $this->modx->getObject('modUser',array('username' => $_POST['checkEmail']));
	
	
			if($user_dup_check) {
			 $status ='usedEmail';
			}

	return $this->outputArray(array('status' =>$status,'error' => $error), 1);
	
}




################# CHECK IF USER ALREADY EXIST UPDATE PROFILE

if($_POST['checkEmailAccount']){

	$user_dup_check = $this->modx->getObject('modUser',array('id:!=' =>$_POST['uid'],'username' => $_POST['checkEmailAccount']));
	
	
			if($user_dup_check) {
			 $status ='usedEmail';
			}

	return $this->outputArray(array('status' =>$status,'error' => $error), 1);
	
}





###########################  UPDATE PASSWORD
if($_POST['password']){
                          
   $user_name_check = $this->modx->getObject('modUser',$_POST['uid']);                       
    
    if($user_name_check){
    $user_name_check->set('password',$_POST['password']);
    $user_name_check->save();
    }
                          
   return $this->outputArray(array('error'=>$error), 1);                        
}
                          
###########################  UPDATE PROFILE
if($_POST['username']){
                           
$user_name_check = $this->modx->getObject('modUser',array('username' => $_POST['username']));


	
if($user_name_check){

	if($user_name_check->get('id') != $_POST["uid"]){
	$errors_message = 'Email already used';
	$email_status = 'used';
	$errors = $errors_message;
	$error ='1';
	}

}

if(!$error){

$check_user = $this->modx->getObject('modUser',$_POST["uid"]);

	$email_status = 'ok';
		
if($check_user){

	$check_user->set('username',$_POST['username']);
	$check_user->save();


		$extuser = $this->modx->getObject('Extuser',array('internalKey'=>$_POST["uid"]));
		
		if($extuser){
		$extuser->set('email',$_POST['username']);
		$extuser->set('firstname',$_POST['firstname']);
		$extuser->set('lastname',$_POST['lastname']);
		$extuser->set('about',$_POST['about']);
		$extuser->set('interestID',$_POST['interestID']);
		$extuser->set('phone',$_POST['phone1'].'-'.$_POST['phone2'].'-'.$_POST['phone3']);
		$extuser->save();
}

			$user_profile = $this->modx->getObject('modUserProfile',array('internalKey' =>$_POST["uid"]));
			$user_profile->set('fullname',$_POST['firstname'].' '.$_POST['firstname']);
			$user_profile->set('email',$_POST['username']);
			$user_profile->save();


	if($_POST['password']){
	$check_user->set('password',$_POST['password']);
	//$check_user->save();
	}


}
else
{
	$error ='1';
}


	}

 return $this->outputArray(array('email_status' => $email_status,'error'=>$error,'birthday'=>$birthday), 1);

}




      
    }
}



return 'profileProcessor';
