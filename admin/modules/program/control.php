<?php
error_reporting(0);
session_start();
include_once '../../include/class.php';
include_once '../../include/class2.php';
include_once '../../include/f_seo.php';
include_once '../../include/f_thumb.php';
include_once '../../include/f_date.php';

$login 		= new Login();
$program	= new Program();
$injection 	= new Injection();

$userid	= $_SESSION['userid'];


if (!$login->get_sesi())
{
header("location:index.html");
}
	
$module=$_GET['module'];
$act=$_GET['act'];

if ($module=='program' AND $act=='input'){
	$lastid 		= $injection->anti_injection($_POST['lastid']);
	$hashed			= md5($lastid);
	$language 		= $injection->anti_injection($_POST['language']);
	$tema 			= $injection->anti_injection($_POST['tema']);
	$temaseo 		= seo_title($tema);
	$content 		= $injection->anti_injection($_POST['content']);
	$place 			= $injection->anti_injection($_POST['place']);
	$startdate		= $_POST['tinan'].'-'.$_POST['fulan'].'-'.$_POST['loron'];
	$enddate		= $_POST['tinan2'].'-'.$_POST['fulan2'].'-'.$_POST['loron2'];
	$starttime 		= $injection->anti_injection($_POST['start_time']);
	$endtime 		= $injection->anti_injection($_POST['end_time']);
	$dateposted		= date("Y-m-d");
	
	$program->inputProgram($lastid,$language,$tema,$temaseo,$content,$place,$startdate,$enddate,$starttime,$endtime,$dateposted,$userid,$hashed);
	echo "test";
	header('location:../../'.$module.'.html');
}
elseif ($module=='program' AND $act=='update'){
	$hashed 		= $injection->anti_injection($_POST['hashed']);
	$language 		= $injection->anti_injection($_POST['language']);
	$tema 			= $injection->anti_injection($_POST['tema']);
	$temaseo 		= seo_title($tema);
	$content 		= $injection->anti_injection($_POST['content']);
	$place 			= $injection->anti_injection($_POST['place']);
	$startdate		= $_POST['tinan'].'-'.$_POST['fulan'].'-'.$_POST['loron'];
	$enddate		= $_POST['tinan2'].'-'.$_POST['fulan2'].'-'.$_POST['loron2'];
	$starttime 		= $injection->anti_injection($_POST['start_time']);
	$endtime 		= $injection->anti_injection($_POST['end_time']);
	$dateposted		= date("Y-m-d");
	$program->updateProgram($hashed,$language,$tema,$temaseo,$content,$place,$startdate,$enddate,$starttime,$endtime,$dateposted,$userid);
	header('location:../../'.$module.'-detail-'.$hashed.'-'.$temaseo.'.html');
}
elseif ($module=='program' AND $act=='image'){
	$hashed 		= $injection->anti_injection($_POST['hashed']);
	$temaseo			= $program->viewProgramEdit('temaseo',$hashed);
	$image			= $program->viewProgramEdit('image',$hashed);
	$file_location 	= $_FILES['fupload']['tmp_name'];
	$file_type 		= $_FILES['fupload']['type'];
	$file_name 		= $_FILES['fupload']['name'];
	$extension 		= pathinfo($file_name, PATHINFO_EXTENSION);
	$time 			= time();
	$unique_fname 	= $hashed.'-image-'.$time.'.'.$extension;
	if (!empty($file_location)){
		unlink ("../../../media/program/$image");
		unlink ("../../../media/program/_$image");
		uploadProgramImage($unique_fname,$file_type);
		$program->updateProgramImage($hashed,$unique_fname);
	} else {
		$program->updateProgramImage($hashed,$image);
	}
	header('location:../../'.$module.'-detail-'.$hashed.'-'.$temaseo.'.html');
}
elseif ($module=='program' AND $act=='file'){
	$hashed 		= $injection->anti_injection($_POST['hashed']);
	$temaseo		= $program->viewProgramEdit('temaseo',$hashed);
	$file			= $program->viewProgramEdit('file',$hashed);
	$file_location 	= $_FILES['fupload']['tmp_name'];
	$file_type 		= $_FILES['fupload']['type'];
	$file_name 		= $_FILES['fupload']['name'];
	$extension 		= pathinfo($file_name, PATHINFO_EXTENSION);
	$time 			= time();
	$unique_fname 	= $hashed.'-file-'.$time.'.'.$extension;
	if (!empty($file_location)){
		unlink ("../../../media/program/$file");
		uploadProgramFile($unique_fname,$file_type);
		$program->updateProgramFile($hashed,$unique_fname);
	} else {
		$program->updateProgramFile($hashed,$file);
	}
	header('location:../../'.$module.'-detail-'.$hashed.'-'.$temaseo.'.html');
}
elseif ($module=='program' AND $act=='enable'){
	$hashed 	= $injection->anti_injection($_GET['hashed']);
	$temaseo	= $program->viewProgramEdit('temaseo',$hashed);
	$program->enableProgram($hashed);
	header('location:../../'.$module.'-detail-'.$hashed.'-'.$temaseo.'.html');
}
elseif ($module=='program' AND $act=='disable'){
	$hashed 	= $injection->anti_injection($_GET['hashed']);
	$temaseo	= $program->viewProgramEdit('temaseo',$hashed);
	$program->disableProgram($hashed);
	header('location:../../'.$module.'-detail-'.$hashed.'-'.$temaseo.'.html');
}
elseif ($module=='program' AND $act=='publish'){
	$hashed 	= $injection->anti_injection($_GET['hashed']);
	$temaseo	= $program->viewProgramEdit('temaseo',$hashed);
	$program->publishProgram($hashed);
	header('location:../../'.$module.'-detail-'.$hashed.'-'.$temaseo.'.html');
}
?>