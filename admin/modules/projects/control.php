<?php
error_reporting(0);
session_start();
include_once '../../include/class.php';
include_once '../../include/class2.php';
include_once '../../include/f_seo.php';
include_once '../../include/f_thumb.php';
include_once '../../include/f_date.php';

$login 		= new Login();
$projects= new Projects();
$injection 	= new Injection();

$userid	= $_SESSION['userid'];


if (!$login->get_sesi())
{
header("location:index.html");
}
	
$module=$_GET['module'];
$act=$_GET['act'];

if ($module=='projects' AND $act=='input'){
	$lastid 		= $injection->anti_injection($_POST['lastid']);
	$hashed			= md5($lastid);
	$title_pt 		= $injection->anti_injection($_POST['title_pt']);
	$title_seo		= seo_title($title_pt);
	$title_en 		= $injection->anti_injection($_POST['title_en']);
	$content_pt 		= $injection->anti_injection($_POST['content_pt']);
	$content_en 		= $injection->anti_injection($_POST['content_en']);
	$datecreated		= date("Y-m-d");
	
	$projects->inputProjects($lastid,$title_pt,$title_seo,$title_en,$content_pt,$content_en,$datecreated,$userid,$hashed);
	header('location:../../'.$module.'-detail-'.$hashed.'.html');
}
elseif ($module=='projects' AND $act=='update'){
	$hashed 		= $injection->anti_injection($_POST['hashed']);
	$title_pt 		= $injection->anti_injection($_POST['title_pt']);
	$title_en 		= $injection->anti_injection($_POST['title_en']);
	$content_pt 		= $injection->anti_injection($_POST['content_pt']);
	$content_en 		= $injection->anti_injection($_POST['content_en']);
	$datecreated		= date("Y-m-d");
	$projects->updateProjects($hashed,$title_pt,$title_en,$content_pt,$content_en,$datecreated,$userid);
	header('location:../../'.$module.'-detail-'.$hashed.'.html');
}
elseif ($module=='projects' AND $act=='image'){
	$hashed 		= $injection->anti_injection($_POST['hashed']);
	$image			= $projects->viewProjectsEdit('image',$hashed);
	$file_location 	= $_FILES['fupload']['tmp_name'];
	$file_type 		= $_FILES['fupload']['type'];
	$file_name 		= $_FILES['fupload']['name'];
	$extension 		= pathinfo($file_name, PATHINFO_EXTENSION);
	$time 			= time();
	$unique_fname 	= $hashed.'-image-'.$time.'.'.$extension;
	if (!empty($file_location)){
		unlink ("../../../media/projects_research/$image");
		uploadProjectsImage($unique_fname);
		$projects->updateProjectsImage($hashed,$unique_fname);
	} else {
		$projects->updateProjectsImage($hashed,$image);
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