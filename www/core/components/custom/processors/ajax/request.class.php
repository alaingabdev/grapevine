<?php




// Contents of core/components/tutorial/processors/ajax/hello.class.php
class requestProcessor extends modProcessor {
    public function checkPermissions() { return true; }
 
    public function process() {
    

$path = MODX_CORE_PATH . 'components/custom/';
$result = $this->modx->addPackage('custom',$path.'model/','modx_cust_');



if($_POST['imagePostion']){

//$sql = "UPDATE ".$modx->getFullTableName('partner_images')." SET  standard_cal_position='".$_POST['postion']."',partner_image_caption='".addslashes($_POST['partner_image_caption'])."'   WHERE id='".$edit."'";
//echo $sql;
//$modx->db->query($sql);


$image_update = $this->modx->getObject('PartnerImages',array('id'=>$_POST['edit']));
$image_update->set('standard_cal_position',$_POST['postion']);
$image_update->set('partner_image_caption',$_POST['partner_image_caption']);
$image_update->save();


return $this->outputArray(array('charity_uid' => $_POST['charity_uid'],'error' => $error), 1);
}



if($_POST['checkAlias']){

		if (preg_match("/^[a-zA-Z0-9-]{1,}$/", $_POST['checkAlias'])) {

			$aliasCheckData = $this->modx->getObject('TidelinkPartners',array('alias'=>strtolower($_POST['checkAlias']),'internalKey:!='=>$_POST['uid'])); 

			if($aliasCheckData){
			$status ='usedAlias';
			}
			else
			{
			$status ='good';
			}

		}
		else
		{
		$status ='invalidAlias';
		}


return $this->outputArray(array('status' =>$status,'error' => $error), 1);
}



if($_POST['delInbox']){



$del_message = $this->modx->getObject('BookingRequests',$_POST['delInbox']); 

if($del_message){
$del_message->remove();
}




       return $this->outputArray(array('id' => $_POST['delInbox'],'error' => $error), 1);
}


 
       
    }
}



return 'requestProcessor';
