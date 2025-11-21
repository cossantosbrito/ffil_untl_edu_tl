<?php
error_reporting(0);
session_start();
include_once '../../include/class.php';
include_once '../../include/class2.php';
include_once '../../include/f_seo.php';
include_once '../../include/f_thumb.php';
include_once '../../include/f_date.php';

$login 		= new Login();
$projects	= new Projects();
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
	$tema 		= $injection->anti_injection($_POST['tema']);
	$temaseo 		= seo_title($tema);
	$abstract 		= $injection->anti_injection($_POST['abstract']);
	$anopesquisa 			= $injection->anti_injection($_POST['anopesquisa']);
	$areapesquisa 			= $injection->anti_injection($_POST['areapesquisa']);
	$autor1 		= $injection->anti_injection($_POST['author1']);
	$autor2 		= $injection->anti_injection($_POST['author2']);
	$autor3		= $injection->anti_injection($_POST['author3']);
	$autor4 		= $injection->anti_injection($_POST['author4']);
	$datecreated		= date("Y-m-d");
	
	$file_location 	= $_FILES['fupload']['tmp_name'];
	$file_type 		= $_FILES['fupload']['type'];
	$file_name 		= $_FILES['fupload']['name'];
	$extension 		= pathinfo($file_name, PATHINFO_EXTENSION);
	$time 			= time();
	$unique_fname 	= $hashed.'-file-'.$time.'.'.$extension;
	if (!empty($file_location)){
		uploadProjectsFile($unique_fname,$file_type);
		$projects->inputProjects($lastid,$tema,$temaseo,$abstract,$anopesquisa,$autor1,$autor2,$autor3,$autor4,$areapesquisa,$unique_fname,$datecreated,$userid,$hashed);
	} else {
		$projects->inputProjects1($lastid,$tema,$temaseo,$abstract,$anopesquisa,$autor1,$autor2,$autor3,$autor4,$areapesquisa,$datecreated,$userid,$hashed);
	}
	//echo "$lastid,$tema,$temaseo,$abstract,$anopesquisa,$autor1,$autor2,$autor3,$autor4,$areapesquisa,$unique_fname,$datecreated,$userid,$hashed";
	header('location:../../'.$module.'.html');
}
elseif ($module=='projects' AND $act=='update'){
	$hashed 		= $injection->anti_injection($_POST['hashed']);
	$tema 			= $injection->anti_injection($_POST['tema']);
	$temaseo 		= seo_title($tema);
	$abstract 		= $injection->anti_injection($_POST['abstract']);
	$anopesquisa 	= $injection->anti_injection($_POST['anopesquisa']);
	$areapesquisa 	= $injection->anti_injection($_POST['areapesquisa']);
	$autor1 			= $injection->anti_injection($_POST['author1']);
	$autor2 			= $injection->anti_injection($_POST['author2']);
	$autor3 			= $injection->anti_injection($_POST['author3']);
	$autor4 			= $injection->anti_injection($_POST['author4']);
	
	$datecreated		= date("Y-m-d");
	$projects->updateProjects($hashed,$tema,$temaseo,$abstract,$anopesquisa,$areapesquisa,$autor1,$autor2,$autor3,$autor4,$datecreated,$userid);
	header('location:../../'.$module.'-detail-'.$hashed.'-'.$temaseo.'.html');
}
elseif ($module=='projects' AND $act=='file'){
	$hashed 		= $injection->anti_injection($_POST['hashed']);
	$temaseo		= $projects->viewProjectsEdit('themeseo',$hashed);
	$file			= $projects->viewProjectsEdit('file',$hashed);
	$file_location 	= $_FILES['fupload']['tmp_name'];
	$file_type 		= $_FILES['fupload']['type'];
	$file_name 		= $_FILES['fupload']['name'];
	$extension 		= pathinfo($file_name, PATHINFO_EXTENSION);
	$time 			= time();
	$unique_fname 	= $hashed.'-file-'.$time.'.'.$extension;
	if (!empty($file_location)){
		unlink ("../../../media/projects_research/$file");
		uploadProjectsFile($unique_fname,$file_type);
		$projects->updateProjectsFile($hashed,$unique_fname);
	} else {
		$program->updateProjectsFile($hashed,$file);
	}
	header('location:../../'.$module.'-detail-'.$hashed.'-'.$temaseo.'.html');
}
elseif ($module=='projects' AND $act=='enable'){
	$hashed 	= $injection->anti_injection($_GET['hashed']);
	$temaseo	= $projects->viewProjectsEdit('themeseo',$hashed);
	$projects->enableProjects($hashed);
	header('location:../../'.$module.'-detail-'.$hashed.'-'.$temaseo.'.html');
}
elseif ($module=='projects' AND $act=='disable'){
	$hashed 	= $injection->anti_injection($_GET['hashed']);
	$temaseo	= $projects->viewProjectsEdit('themeseo',$hashed);
	$projects->disableProjects($hashed);
	header('location:../../'.$module.'-detail-'.$hashed.'-'.$temaseo.'.html');
}
elseif ($module=='projects' AND $act=='publish'){
	$hashed 	= $injection->anti_injection($_GET['hashed']);
	$temaseo	= $projects->viewProjectsEdit('themeseo',$hashed);
	$projects->publishProjects($hashed);
	header('location:../../'.$module.'-detail-'.$hashed.'-'.$temaseo.'.html');
}
?>