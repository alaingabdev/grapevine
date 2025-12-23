<?php
if(!$_SESSION['authtoken']){
$path = MODX_CORE_PATH . 'components/custom/';
$result = $modx->addPackage('custom',$path.'model/','modx_cust_');


$uid =$modx->user->get('id');

$memberData = $modx->getObject('Extuser',array('internalKey'=>$uid));

include_once(MODX_CORE_PATH.'components/custom/forum_sso_functions.php');

//mail('alain.gabelle@gmail.com','login test '.$uid,$firstname);


if($memberData){
//$firstname = $memberData->get('firstname');

$user = array();
// After successful login to your website, assign the same logged-in username which also stored in the websitetoolbox forum.
// You can also login using an email address. For example: $user['user'] = 'john@gmail.com';
$user['user'] = $memberData->get('firstname').' '.$memberData->get('lastname');

// You can also pass the user's email address (optional). It will automatically create the forum account in cases where the specified forum account doesn't already exist.
$user['email'] = $memberData->get('email');

// You can also pass the plain-text password (Optional) to set the account's password in cases where a new account needs to be created because it doesn't already exist.
// If you choose not to pass the plain-text password with your request and a new account needs to be created, it would be created without a password.
// In that case the user would not be able to login directly into the forum unless they first reset their password on the login page. 
// SSO login would work smoothly even without the user's account having a password.
$user['pw'] = $memberData->get('password');

// This is optional. It is useful if an email address is being used as the user's username and the forum is creating a new user account because it doesn't already exist.
//$user['name'] = 'John Smith';

// function called for sign in on the websitetoolbox forum if username exist on user's site as well as on Website Toolbox forum.
// The function will print an IMG tag to get login on websitetoolbox forum.
// You can also get authtoken $_SESSION['authtoken'] that can be further used for hiding "login" page after successful login and displaying "logout" page on your website.
// The function will return login status as "Login Successful" / Logout Failed Message from websitetoolbox forum.
$login_status = forumSignin($user);
if($login_status == 'Login Successful') {
//echo'success';
//mail('alain.gabelle@gmail.com','login success',$firstname);
	// Redirect to secure members-only area since login was successful.
}
else
{
//echo'failed';
//mail('alain.gabelle@gmail.com','login failed',$firstname);
}
$partnerAdminUrl = $modx->makeUrl('59');
//$modx->sendRedirect($partnerAdminUrl);
}
//print_r($_SESSION);
}