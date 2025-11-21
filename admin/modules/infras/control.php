<?php
error_reporting();
session_start();
include_once '../../include/class.php';
include_once '../../include/class2.php';
include_once '../../include/f_thumb.php';

$login 		= new Login();
$infras		= new Infras();
$injection 	= new Injection();

$userid	= $_SESSION['userid'];


if (!$login->get_sesi())
{
header("location:index.html");
}
	
$module=$_GET['module'];
$act=$_GET['act'];

if ($module=='infras' AND $act=='input'){
	$lastid 		= $injection->anti_injection($_POST['lastid']);
	$hashed			= md5($lastid);
	$description_pt = $injection->anti_injection($_POST['description_pt']);
	$description_en = $injection->anti_injection($_POST['description_en']);
	$datetime		= date("Y-m-d H:i:s");
	
	$file_location 	= $_FILES['fupload']['tmp_name'];
	$file_type 		= $_FILES['fupload']['type'];
	$file_name 		= $_FILES['fupload']['name'];
	$extension 		= pathinfo($file_name, PATHINFO_EXTENSION);
	$time 			= time();
	$unique_fname 	= $hashed.'-'.$time.'.'.$extension;

	uploadInfras($unique_fname,$file_type);
	$infras->inputInfras($lastid,$description_pt,$description_en,$unique_fname,$datetime,$userid,$hashed);
	header('location:../../'.$module.'.html');
}
elseif ($module=='infras' AND $act=='update'){
	$hashed 		= $injection->anti_injection($_POST['hashed']);
	$description_pt = $injection->anti_injection($_POST['description_pt']);
	$description_en = $injection->anti_injection($_POST['description_en']);
	$image			= $infras->viewInfrasEdit('image',$hashed);
	$datetime		= date("Y-m-d H:i:s");
	echo "test";
	$file_location 	= $_FILES['fupload']['tmp_name'];
	$file_type 		= $_FILES['fupload']['type'];
	$file_name 		= $_FILES['fupload']['name'];
	$extension 		= pathinfo($file_name, PATHINFO_EXTENSION);
	$time 			= time();
	$unique_fname 	= $hashed.'-'.$time.'.'.$extension;
	if (!empty($file_location)){
		unlink ("../../../media/infras/$image");
		unlink ("../../../media/infras/_$image");
		uploadInfras($unique_fname,$file_type);
		$infras->updateInfras($hashed,$description_pt,$description_en,$unique_fname,$datetime,$userid);
	} else {
		$infras->updateInfras($hashed,$description_pt,$description_en,$image,$datetime,$userid);
	}
	header('location:../../'.$module.'.html');
}
elseif ($module=='infras' AND $act=='delete'){
	$hashed 	= $injection->anti_injection($_GET['hashed']);
	$infras->deleteInfras($hashed);
	header('location:../../'.$module.'.html');
}
?>