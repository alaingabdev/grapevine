<?php

class cronProcessor extends modProcessor {
    public function checkPermissions() { return true; }
 
    public function process() {
    

$path = MODX_CORE_PATH . 'components/custom/';
$result = $this->modx->addPackage('custom',$path.'model/','modx_cust_');

$this->modx->log(modX::LOG_LEVEL_ERROR, 'Class called cron time! ' . MODX_CORE_PATH);

//mail('alain.gabelle@gmail.com','Grapevine cron','Hello this is the cron');

################ SEND EMAIL

$emailsender = $this->modx->getOption('from_email');


$c = $this->modx->newQuery('EmailThrottle');
$c->limit('10');
$emails = $this->modx->getCollection('EmailThrottle',$c); 

$emailsender='';

foreach($emails as $email) {


if($email->get('email')){

$reply_to = $emailsender;
if($email->get('from')){
$reply_to = $email->get('from');
}

$from_name =$this->modx->getOption('domain_name');

if($email->get('from_name')){
$from_name = $email->get('from_name');
}

//echo $email->get('email');
//echo $email->get('message');
$this->modx->getService('mail', 'mail.modPHPMailer');
$this->modx->mail->set(modMail::MAIL_BODY,$email->get('message'));
$this->modx->mail->set(modMail::MAIL_BODY_TEXT,$email->get('message_text_only'));
$this->modx->mail->set(modMail::MAIL_FROM,$email->get('from'));
$this->modx->mail->set(modMail::MAIL_FROM_NAME,$from_name);
$this->modx->mail->set(modMail::MAIL_SENDER,$emailsender);
$this->modx->mail->set(modMail::MAIL_SUBJECT,$email->get('subject'));
$this->modx->mail->address('to',$email->get('email'));
$this->modx->mail->address('reply-to',$reply_to);

if($email->get('email_type') =="HTML"){
$this->modx->mail->setHTML(true);
}

/*
if($email->get('file_attach')){

$mystring =  $email->get('file_attach');
$findme   = 'assets/pdf';
$pos = strpos($mystring, $findme);

	if ($pos === false) {
	echo $this->modx->getOption('base_path').'assets/'.$email->get('file_attach');
	$modx->mail->attach($modx->getOption('base_path').'assets/images/'.$email->get('file_attach'));
	}
	else
	{
	$modx->mail->attach($this->modx->getOption('base_path').$email->get('file_attach'));
	}

}
*/


if (!$this->modx->mail->send()) {
$error = $this->modx->mail->mailer->ErrorInfo;
echo $this->modx->mail->mailer->ErrorInfo;
	$this->modx->log(modX::LOG_LEVEL_ERROR,'An error occurred while trying to send the email: '.$this->modx->mail->mailer->ErrorInfo);
}
$this->modx->mail->reset();

//echo $email->get('email')."-<br />";

}

$email->remove();
sleep('3');
}

     
    }
}



return 'cronProcessor';
