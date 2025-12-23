<?php
$uid =$modx->user->get('id');

if($uid){

//echo $uid;

$usergroups = $modx->user->getUserGroupNames();
//print_r($usergroups);
	if($usergroups){

		if(in_array('Administrator', $usergroups)){
		//echo'Administrator';
		}
		else if(in_array('SuperAdmin', $usergroups)){
		//echo'SuperAdmin';
		}
		else
		{
		$partnerAdminUrl = $modx->makeUrl('1');
		$modx->sendRedirect($partnerAdminUrl);
		}


	}
	else
	{
	$partnerAdminUrl = $modx->makeUrl('1');
	$modx->sendRedirect($partnerAdminUrl);
	}

}
else
{
$partnerAdminUrl = $modx->makeUrl('61');
$modx->sendRedirect($partnerAdminUrl);
}

