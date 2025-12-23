<?php


// read this:  http://benfoster.io/blog/stripe-failed-payments-how-to
// Contents of core/components/tutorial/processors/ajax/hello.class.php
class orderProcessor extends modProcessor {
    public function checkPermissions() { return true; }
 
    public function process() {

 include_once(MODX_CORE_PATH.'components/custom/common.inc.php');       


$path = MODX_CORE_PATH . 'components/custom/';
$result = $this->modx->addPackage('custom',$path.'model/','modx_cust_');



// Retrieve the request's body and parse it as JSON
$body = @file_get_contents('php://input');
$event_json = json_decode($body);

// Do something with $event_json



if($_POST['teamOrder']){

$menuindex ='1';
foreach ($_POST['teamOrder'] as $position => $item) :

$slide = $this->modx->getObject('Team',array('id'=>$item)); 

	if($slide){

	$slide->set('display_order',$menuindex);
	$slide->save();

	$menuindex = $menuindex + 10;
	$answer['status'] = 'OK';
	}
	else
	{
	$answer['status'] = 'error';
	}

endforeach;


clearDocsCache('151');

    return $this->outputArray(array('action' => $_POST['do'],'new_id' =>$new_id), 1);
}


if($_POST['slideOrder']){

$menuindex ='1';
foreach ($_POST['slideOrder'] as $position => $item) :

$slide = $this->modx->getObject('Slider',array('slideID'=>$item)); 

	if($slide){

	$slide->set('display_order',$menuindex);
	$slide->save();

	$menuindex = $menuindex + 10;
	$answer['status'] = 'OK';
	}
	else
	{
	$answer['status'] = 'error';
	}

endforeach;


clearDocsCache('1');

    return $this->outputArray(array('action' => $_POST['do'],'new_id' =>$new_id), 1);
}






   
    }
}



return 'orderProcessor';
