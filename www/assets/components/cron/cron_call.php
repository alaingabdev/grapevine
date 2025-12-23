<?php

require_once '/paas/c0081/www/config.core.php';
$modx_core_path= '/paas/c0081/www/core/';
require_once $modx_core_path.'model/modx/modx.class.php';
$modx = new modX();
$modx->initialize('web');



$modx = new modX();
$modx->initialize('web');


$_REQUEST['action'] ='cron';


$path = $modx_core_path. 'components/custom/';
$result = $modx->addPackage('custom',$path.'model/','modx_cust_');

//mail('alain.gabelle@gmail.com','Grapevine cron','Hello this is the cron');

################ SEND EMAIL

//$emailsender = $modx->getOption('from_email');



$c = $modx->newQuery('EmailThrottle');
$c->limit('10');
$emails = $modx->getCollection('EmailThrottle',$c); 

$emailsender='';

foreach($emails as $email) {


if($email->get('email')){

$reply_to = $emailsender;
if($email->get('from')){
$reply_to = $email->get('from');
}


$from_name ='Irrigear Grapevine';

//echo $email->get('email');
//echo $email->get('message');
$modx->getService('mail', 'mail.modPHPMailer');
$modx->mail->set(modMail::MAIL_BODY,$email->get('message'));
$modx->mail->set(modMail::MAIL_BODY_TEXT,$email->get('message_text_only'));
$modx->mail->set(modMail::MAIL_FROM,$email->get('from'));
$modx->mail->set(modMail::MAIL_FROM_NAME,$from_name);
$modx->mail->set(modMail::MAIL_SENDER,$emailsender);
$modx->mail->set(modMail::MAIL_SUBJECT,$email->get('subject'));
$modx->mail->address('to',$email->get('email'));
$modx->mail->address('reply-to',$reply_to);

if($email->get('email_type') =="HTML"){
//$modx->mail->setHTML(true);
}


if (!$modx->mail->send()) {
//$error = $modx->mail->mailer->ErrorInfo;
//echo $modx->mail->mailer->ErrorInfo;
	$modx->log(modX::LOG_LEVEL_ERROR,'An error occurred while trying to send the email: '.$modx->mail->mailer->ErrorInfo);
}
$modx->mail->reset();

//echo $email->get('email')."-<br />";

}

$email->remove();
sleep('3');
}

     
echo'---';

