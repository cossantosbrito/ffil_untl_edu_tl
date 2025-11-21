<?php
error_reporting(0);
session_start();
include_once '../../include/class.php';
include_once '../../include/f_seo.php';
include_once '../../include/f_thumb.php';

$login 		= new Login();
$department = new Department();
$depabout	= new DepAbout();
$injection 	= new Injection();

$userid	= $_SESSION['userid'];


if (!$login->get_sesi())
{
header("location:index.html");
}
	
$module=$_GET['module'];
$act=$_GET['act'];

if ($module=='depabout' AND $act=='update'){
	$id 			= $injection->anti_injection($_POST['id']);
	$hashed 		= $injection->anti_injection($_POST['hashed']);
	$vision_pt 		= $injection->anti_injection(html_entity_decode(strip_tags($_POST['vision_pt'])));
	$mission_pt 	= $injection->anti_injection(html_entity_decode(($_POST['mission_pt'])));
	$profile_pt 	= $injection->anti_injection(html_entity_decode(strip_tags($_POST['profile_pt'])));
	$objcetive_pt 	= $injection->anti_injection(html_entity_decode(strip_tags($_POST['objcetive_pt'])));
	$history_pt 	= $injection->anti_injection(html_entity_decode(strip_tags($_POST['history_pt'])));
	$vision_en 		= $injection->anti_injection(html_entity_decode(strip_tags($_POST['vision_en'])));
	$mission_en	 	= $injection->anti_injection(html_entity_decode(strip_tags($_POST['mission_en'])));
	$profile_en 	= $injection->anti_injection(html_entity_decode(strip_tags($_POST['profile_en'])));
	$objcetive_en 	= $injection->anti_injection(html_entity_decode(strip_tags($_POST['objcetive_en'])));
	$history_en 	= $injection->anti_injection(html_entity_decode(strip_tags($_POST['history_en'])));
	$depabout->updateDepAbout($id,$vision_pt,$mission_pt,$profile_pt,$objcetive_pt,$history_pt,$vision_en,$mission_en,$profile_en,$objcetive_en,$history_en);
	header('location:../../department-detail-'.$hashed.'.html');
}
elseif ($module=='depabout' AND $act=='image'){
	$id 			= $injection->anti_injection($_POST['id']);
	$hashed 		= $injection->anti_injection($_POST['hashed']);
	$depid			= $department->viewDepartmentEdit('id',$hashed);
	$image			= $depabout->viewDepAboutEdit('image',$depid);
	
	$file_location 	= $_FILES['fupload']['tmp_name'];
	$file_type 		= $_FILES['fupload']['type'];
	$file_name 		= $_FILES['fupload']['name'];
	if (!empty($file_location)){
		unlink ("../../../media/about/$image");
		unlink ("../../../media/about/_$image");
	}
	uploadAboutImage($file_name,$file_type);
	$depabout->updateDepAboutImage($id,$file_name);
	
	header('location:../../department-detail-'.$hashed.'.html');
}
?>