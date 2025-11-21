<?php
error_reporting(0);
session_start();
include_once '../../include/class.php';
include_once '../../include/class2.php';
include_once '../../include/f_seo.php';
include_once '../../include/f_thumb.php';
include_once '../../include/f_date.php';

$login 		= new Login();
$cooperation= new Cooperation();
$injection 	= new Injection();

$userid	= $_SESSION['userid'];


if (!$login->get_sesi())
{
header("location:index.html");
}
	
$module=$_GET['module'];
$act=$_GET['act'];

if ($module=='cooperation' AND $act=='input'){
	$lastid 		= $injection->anti_injection($_POST['lastid']);
	$hashed			= md5($lastid);
	$coopwith 		= $injection->anti_injection($_POST['coopwith']);
	$cooptype 		= $injection->anti_injection($_POST['cooptype']);
	$content 		= $injection->anti_injection($_POST['content']);
	$startdate		= $_POST['tinan'].'-'.$_POST['fulan'].'-'.$_POST['loron'];
	$enddate		= $_POST['tinan2'].'-'.$_POST['fulan2'].'-'.$_POST['loron2'];
	$dateposted		= date("Y-m-d");
	
	$cooperation->inputCooperation($lastid,$coopwith,$cooptype,$content,$startdate,$enddate,$dateposted,$userid,$hashed);
	header('location:../../'.$module.'-detail-'.$hashed.'.html');
}
elseif ($module=='cooperation' AND $act=='update'){
	$hashed 		= $injection->anti_injection($_POST['hashed']);
	$coopwith 		= $injection->anti_injection($_POST['coopwith']);
	$cooptype 		= $injection->anti_injection($_POST['cooptype']);
	$content 		= $injection->anti_injection($_POST['content']);
	$startdate		= $_POST['tinan'].'-'.$_POST['fulan'].'-'.$_POST['loron'];
	$enddate		= $_POST['tinan2'].'-'.$_POST['fulan2'].'-'.$_POST['loron2'];
	$dateposted		= date("Y-m-d");
	$cooperation->updateCooperation($hashed,$coopwith,$cooptype,$content,$startdate,$enddate,$dateposted,$userid);
	header('location:../../'.$module.'-detail-'.$hashed.'.html');
}
elseif ($module=='cooperation' AND $act=='image'){
	$hashed 		= $injection->anti_injection($_POST['hashed']);
	$image			= $cooperation->viewCooperationEdit('image',$hashed);
	$file_location 	= $_FILES['fupload']['tmp_name'];
	$file_type 		= $_FILES['fupload']['type'];
	$file_name 		= $_FILES['fupload']['name'];
	$extension 		= pathinfo($file_name, PATHINFO_EXTENSION);
	$time 			= time();
	$unique_fname 	= $hashed.'-image-'.$time.'.'.$extension;
	if (!empty($file_location)){
		unlink ("../../../media/cooperation/$image");
		uploadCooperation($unique_fname);
		$cooperation->updateCooperationImage($hashed,$unique_fname);
	} else {
		$cooperation->updateCooperationImage($hashed,$image);
	}
	header('location:../../'.$module.'-detail-'.$hashed.'.html');
}
elseif ($module=='cooperation' AND $act=='enable'){
	$hashed 	= $injection->anti_injection($_GET['hashed']);
	$cooperation->enableCooperation($hashed);
	header('location:../../'.$module.'-detail-'.$hashed.'.html');
}
elseif ($module=='cooperation' AND $act=='disable'){
	$hashed 	= $injection->anti_injection($_GET['hashed']);
	$cooperation->disableCooperation($hashed);
	header('location:../../'.$module.'-detail-'.$hashed.'.html');
}
?>