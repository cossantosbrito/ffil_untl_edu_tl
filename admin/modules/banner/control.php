<?php
error_reporting(0);
session_start();
include_once '../../include/class.php';
include_once '../../include/class2.php';
include_once '../../include/f_thumb.php';

$login 		= new Login();
$banner		= new Banner();
$injection 	= new Injection();

$userid	= $_SESSION['userid'];


if (!$login->get_sesi())
{
header("location:index.html");
}
	
$module=$_GET['module'];
$act=$_GET['act'];

if ($module=='banner' AND $act=='input'){
	$lastid 		= $injection->anti_injection($_POST['lastid']);
	$hashed			= md5($lastid);
	$description 	= $injection->anti_injection($_POST['description']);
	$datetime		= date("Y-m-d H:i:s");
	
	$file_location 	= $_FILES['fupload']['tmp_name'];
	$file_type 		= $_FILES['fupload']['type'];
	$file_name 		= $_FILES['fupload']['name'];
	$extension 		= pathinfo($file_name, PATHINFO_EXTENSION);
	$time 			= time();
	$unique_fname 	= $hashed.'-'.$time.'.'.$extension;

	uploadBanner($unique_fname);
	$banner->inputBanner($lastid,$unique_fname);
	header('location:../../'.$module.'.html');
}
elseif ($module=='banner' AND $act=='enable'){
	$id 	= $injection->anti_injection($_GET['id']);
	$banner->enableBanner($id);
	$banner->disableBanner($id);
	header('location:../../'.$module.'.html');
}
elseif ($module=='banner' AND $act=='delete'){
	$id 	= $injection->anti_injection($_GET['id']);
	$banner->deleteBanner($id);
	header('location:../../'.$module.'.html');
}
?>