<?php
error_reporting(0);
session_start();
include_once '../../include/class.php';
include_once '../../include/f_seo.php';
include_once '../../include/f_thumb.php';

$login 		= new Login();
$department 	= new Department();
$depcontact		= new DepContact();
$depstructure	= new DepStructure();
$injection 	= new Injection();

$userid	= $_SESSION['userid'];


if (!$login->get_sesi())
{
header("location:index.html");
}
	
$module=$_GET['module'];
$act=$_GET['act'];

if ($module=='depcontact' AND $act=='update'){
	$id 		= $injection->anti_injection($_POST['id']);
	$hashed 	= $injection->anti_injection($_POST['hashed']);
	$email 		= $injection->anti_injection($_POST['email']);
	$phone 		= $injection->anti_injection($_POST['phone']);
	$address 	= $injection->anti_injection($_POST['address']);
	$depcontact->updateDepContact($id,$email,$phone,$address);
	header('location:../../department-detail-'.$hashed.'.html');
}
elseif ($module=='depcontact' AND $act=='file'){
	$id 			= $injection->anti_injection($_POST['id']);
	$hashed 		= $injection->anti_injection($_POST['hashed']);
	$depid			= $department->viewDepartmentEdit('id',$hashed);
	$image			= $depstructure->viewDepStructureEdit('file',$depid);
	
	$file_location 	= $_FILES['fupload']['tmp_name'];
	$file_type 		= $_FILES['fupload']['type'];
	$file_name 		= $_FILES['fupload']['name'];
	if (!empty($file_location)){
		unlink ("../../../media/about/$image");
		unlink ("../../../media/about/_$image");
	}
	uploadAboutImage($file_name,$file_type);
	$depstructure->updateDepStructureFile($id,$file_name);
	
	header('location:../../department-detail-'.$hashed.'.html');
}
?>