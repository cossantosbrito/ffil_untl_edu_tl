<?php
error_reporting(0);
session_start();
include_once '../../include/class.php';
include_once '../../include/class2.php';
include_once '../../include/f_seo.php';
include_once '../../include/f_thumb.php';
include_once '../../include/f_date.php';

$login 		= new Login();
$publication	= new Publication();
$injection 	= new Injection();

$userid	= $_SESSION['userid'];


if (!$login->get_sesi())
{
header("location:index.html");
}
	
$module=$_GET['module'];
$act=$_GET['act'];

if ($module=='publication' AND $act=='input'){
	$lastid 		= $injection->anti_injection($_POST['lastid']);
	$hashed			= md5($lastid);
	$title 		= $injection->anti_injection($_POST['title']);
	$titleseo 		= seo_title($title);
	$abstract 		= $injection->anti_injection($_POST['abstract']);
	$place 			= $injection->anti_injection($_POST['place']);
	$year 			= $injection->anti_injection($_POST['year']);
	$author1 		= $injection->anti_injection($_POST['author1']);
	$author2 		= $injection->anti_injection($_POST['author2']);
	$author3 		= $injection->anti_injection($_POST['author3']);
	$author4 		= $injection->anti_injection($_POST['author4']);
	$isbn 		= $injection->anti_injection($_POST['isbn']);
	$link 		= $injection->anti_injection($_POST['link']);
	$pubtype 		= $injection->anti_injection($_POST['pubtype']);
	
	$file_location 	= $_FILES['fupload']['tmp_name'];
	$file_type 		= $_FILES['fupload']['type'];
	$file_name 		= $_FILES['fupload']['name'];
	$extension 		= pathinfo($file_name, PATHINFO_EXTENSION);
	$time 			= time();
	$unique_fname 	= $hashed.'-file-'.$time.'.'.$extension;
	if (!empty($file_location)){
		uploadPublicationFile($unique_fname,$file_type);
		$publication->inputPublication($lastid,$pubtype,$title,$titleseo,$abstract,$place,$year,$author1,$author2,$author3,$author4,$isbn,$link,$unique_fname,$userid,$hashed);
	} else {
		$publication->inputPublication($lastid,$pubtype,$title,$titleseo,$abstract,$place,$year,$author1,$author2,$author3,$author4,$isbn,$link,$userid,$hashed);
	}
	//echo "test";
	header('location:../../'.$module.'.html');
}
elseif ($module=='publication' AND $act=='update'){
	$hashed 		= $injection->anti_injection($_POST['hashed']);
	$title 		= $injection->anti_injection($_POST['title']);
	$titleseo 		= seo_title($title);
	$abstract 		= $injection->anti_injection($_POST['abstract']);
	$place 			= $injection->anti_injection($_POST['place']);
	$year 			= $injection->anti_injection($_POST['year']);
	$author1 		= $injection->anti_injection($_POST['author1']);
	$author2 		= $injection->anti_injection($_POST['author2']);
	$author3 		= $injection->anti_injection($_POST['author3']);
	$author4 		= $injection->anti_injection($_POST['author4']);
	$file 		= $injection->anti_injection($_POST['file']);
	$pubtype 		= $injection->anti_injection($_POST['pubtype']);
	$isbn 		= $injection->anti_injection($_POST['isbn']);
	$link 		= $injection->anti_injection($_POST['link']);
	
	/*$file_location 	= $_FILES['fupload']['tmp_name'];
	$file_type 		= $_FILES['fupload']['type'];
	$file_name 		= $_FILES['fupload']['name'];
	$extension 		= pathinfo($file_name, PATHINFO_EXTENSION);
	$time 			= time();
	$unique_fname 	= $hashed.'-file-'.$time.'.'.$extension;
	if (!empty($file_location)){
		//unlink ("../../../media/publication/$file");
		//uploadPublicationFile($unique_fname,$file_type);
		*/
		$publication->updatePublication($pubtype,$title,$titleseo,$abstract,$place,$year,$author1,$author2,$author3,$author4,$isbn,$link,$userid,$hashed);
	//}
	header('location:../../'.$module.'-detail-'.$hashed.'.html');
}
elseif ($module=='publication' AND $act=='file'){
	$hashed 		= $injection->anti_injection($_POST['hashed']);
	$titleseo		= $publication->viewPublicationEdit('temaseo',$hashed);
	$file			= $publication->viewPublicationEdit('file',$hashed);
	$file_location 	= $_FILES['fupload']['tmp_name'];
	$file_type 		= $_FILES['fupload']['type'];
	$file_name 		= $_FILES['fupload']['name'];
	$extension 		= pathinfo($file_name, PATHINFO_EXTENSION);
	$time 			= time();
	$unique_fname 	= $hashed.'-file-'.$time.'.'.$extension;
	if (!empty($file_location)){
		unlink ("../../../media/publication/$file");
		uploadPublicationFile($unique_fname,$file_type);
		$publication->updatePublicationFile($hashed,$unique_fname);
	} 
	header('location:../../'.$module.'-detail-'.$hashed.'.html');
}
elseif ($module=='publication' AND $act=='enable'){
	$hashed 	= $injection->anti_injection($_GET['hashed']);
	$ttitleseo	= $publication->viewPublicationEdit('titleseo',$hashed);
	$publication->enablePublication($hashed);
	header('location:../../'.$module.'-detail-'.$hashed.'.html');
}
elseif ($module=='publication' AND $act=='disable'){
	$hashed 	= $injection->anti_injection($_GET['hashed']);
	$titleseo	= $publication->viewPublicationEdit('titleseo',$hashed);
	$publication->disablePublication($hashed);
	header('location:../../'.$module.'-detail-'.$hashed.'.html');
}
elseif ($module=='publication' AND $act=='publish'){
	$hashed 	= $injection->anti_injection($_GET['hashed']);
	$titleseo	= $publication->viewPublicationEdit('titleseo',$hashed);
	$publication->publishPublication($hashed);
	header('location:../../'.$module.'-detail-'.$hashed.'.html');
}
?>