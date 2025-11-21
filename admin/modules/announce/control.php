<?php
error_reporting(0);
session_start();
include_once '../../include/class.php';
include_once '../../include/class2.php';
include_once '../../include/f_seo.php';
include_once '../../include/f_thumb.php';

$login 		= new Login();
$announce	= new Announce();
$injection 	= new Injection();

$userid	= $_SESSION['userid'];


if (!$login->get_sesi())
{
header("location:index.html");
}
	
$module=$_GET['module'];
$act=$_GET['act'];

if ($module=='announce' AND $act=='input'){
	$lastid 		= $injection->anti_injection($_POST['lastid']);
	$hashed			= md5($lastid);
	$language 		= $injection->anti_injection($_POST['language']);
	$title 			= $injection->anti_injection($_POST['title']);
	$titleseo 		= seo_title($title);
	$content 		= $injection->anti_injection($_POST['content']);
	$dateposted		= $_POST['tinan'].'-'.$_POST['fulan'].'-'.$_POST['loron'];
	
	$file_location 	= $_FILES['fupload']['tmp_name'];
	$file_type 		= $_FILES['fupload']['type'];
	$file_name 		= $_FILES['fupload']['name'];
	$extension 		= pathinfo($file_name, PATHINFO_EXTENSION);
	$time 			= time();
	$unique_fname	= None;
	if (!empty($file_location)){
		$unique_fname 	= $hashed.'-'.$time.'.'.$extension;
		uploadAnnounce($unique_fname);
	}

	$announce->inputAnnounce($lastid,$language,$title,$titleseo,$content,$dateposted,$unique_fname,$userid,$hashed);
	echo "test";
	header('location:../../'.$module.'-detail-'.$hashed.'.html');
}
elseif ($module=='announce' AND $act=='update'){
	$hashed 		= $injection->anti_injection($_POST['hashed']);
	$language 		= $injection->anti_injection($_POST['language']);
	$language 		= $injection->anti_injection($_POST['language']);
	$title 			= $injection->anti_injection($_POST['title']);
	$titleseo 		= seo_title($title);
	$content 		= $injection->anti_injection($_POST['content']);
	$dateposted		= $_POST['tinan'].'-'.$_POST['fulan'].'-'.$_POST['loron'];
	$file			= $announce->viewAnnounceEdit('file',$hashed);
	
	$file_location 	= $_FILES['fupload']['tmp_name'];
	$file_type 		= $_FILES['fupload']['type'];
	$file_name 		= $_FILES['fupload']['name'];
	$extension 		= pathinfo($file_name, PATHINFO_EXTENSION);
	$time 			= time();
	$unique_fname 	= $hashed.'-file-'.$time.'.'.$extension;
	if (!empty($file_location)){
		unlink ("../../../media/announce/$file");
		uploadAnnounce($unique_fname);
		$announce->updateAnnounce($hashed,$language,$title,$titleseo,$content,$dateposted,$unique_fname,$userid);
	} else {
		$announce->updateAnnounce($hashed,$language,$title,$titleseo,$content,$dateposted,$file,$userid);
	}
	header('location:../../'.$module.'-detail-'.$hashed.'.html');
}
elseif ($module=='announce' AND $act=='enable'){
	$hashed 	= $injection->anti_injection($_GET['hashed']);
	$announce->enableAnnounce($hashed);
	header('location:../../'.$module.'-detail-'.$hashed.'.html');
}
elseif ($module=='announce' AND $act=='disable'){
	$hashed 	= $injection->anti_injection($_GET['hashed']);
	$announce->disableAnnounce($hashed);
	header('location:../../'.$module.'-detail-'.$hashed.'.html');
}
elseif ($module=='announce' AND $act=='publish'){
	$hashed 	= $injection->anti_injection($_GET['hashed']);
	$announce->publishAnnounce($hashed);
	header('location:../../'.$module.'-detail-'.$hashed.'.html');
}
?>