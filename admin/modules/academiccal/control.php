<?php
error_reporting(0);
session_start();
include_once '../../include/class.php';
include_once '../../include/class2.php';
include_once '../../include/f_seo.php';
include_once '../../include/f_thumb.php';

$login 		= new Login();
$academiccal= new AcademicCal();
$injection 	= new Injection();

$userid	= $_SESSION['userid'];


if (!$login->get_sesi())
{
header("location:index.html");
}
	
$module=$_GET['module'];
$act=$_GET['act'];

if ($module=='academiccal' AND $act=='input'){
	$lastid 		= $injection->anti_injection($_POST['lastid']);
	$hashed			= md5($lastid);
	$title 			= $injection->anti_injection($_POST['title']);
	$titleseo 		= seo_title($title);
	$dtime		= date("Y-m-d H:i:s");
	$file_location 	= $_FILES['fupload']['tmp_name'];
	$file_type 		= $_FILES['fupload']['type'];
	$file_name 		= $_FILES['fupload']['name'];
	$extension 		= pathinfo($file_name, PATHINFO_EXTENSION);
	$time 			= time();
	$unique_fname	= None;
	if (!empty($file_location)){
		$unique_fname 	= $hashed.'-'.$time.'.'.$extension;
		uploadAcademicCal($unique_fname);
	}
	$academiccal->inputAcademicCal($lastid,$title,$titleseo,$unique_fname,$dtime,$userid,$hashed);
	header('location:../../'.$module.'-detail-'.$hashed.'.html');
}
elseif ($module=='academiccal' AND $act=='update'){
	$hashed 		= $injection->anti_injection($_POST['hashed']);
	$title 			= $injection->anti_injection($_POST['title']);
	$titleseo 		= seo_title($title);
	$dtime			= date("Y-m-d H:i:s");
	$file			= $academiccal->viewAcademicCalEdit('file',$hashed);
	
	$file_location 	= $_FILES['fupload']['tmp_name'];
	$file_type 		= $_FILES['fupload']['type'];
	$file_name 		= $_FILES['fupload']['name'];
	$extension 		= pathinfo($file_name, PATHINFO_EXTENSION);
	$time 			= time();
	$unique_fname 	= $hashed.'-'.$time.'.'.$extension;
	if (!empty($file_location)){
		unlink ("../../../media/academiccal/$file");
		uploadAcademicCal($unique_fname);
		$academiccal->updateAcademicCal($hashed,$title,$titleseo,$unique_fname,$dtime,$userid);
	} else {
		$academiccal->updateAcademicCal($hashed,$title,$titleseo,$file,$dtime,$userid);
	}
	header('location:../../'.$module.'-detail-'.$hashed.'.html');
}
elseif ($module=='academiccal' AND $act=='enable'){
	$hashed 	= $injection->anti_injection($_GET['hashed']);
	$academiccal->enableAcademicCal($hashed);
	$academiccal->disableAcademicCal($hashed);
	header('location:../../'.$module.'.html');
}
?>