<?php
error_reporting(0);
session_start();
include_once '../../include/class.php';
include_once '../../include/class2.php';

$login 		= new Login();
$testimony	= new Testimony();
$injection 	= new Injection();

$userid	= $_SESSION['userid'];


if (!$login->get_sesi())
{
header("location:index.html");
}
	
$module=$_GET['module'];
$act=$_GET['act'];

if ($module=='testimony' AND $act=='input'){
	$lastid 	= $injection->anti_injection($_POST['lastid']);
	$hashed		= md5($lastid);
	$language 	= $injection->anti_injection($_POST['language']);
	$name 		= $injection->anti_injection($_POST['name']);
	$positionpt = $injection->anti_injection($_POST['positionpt']);
	$contentpt 	= $injection->anti_injection($_POST['contentpt']);
	$positionen = $injection->anti_injection($_POST['positionen']);
	$contenten 	= $injection->anti_injection($_POST['contenten']);
	$testimony->inputTestimony($lastid,$name,$positionpt,$contentpt,$positionen,$contenten,$hashed);
	header('location:../../'.$module.'.html');
}
elseif ($module=='testimony' AND $act=='update'){
	$hashed 	= $injection->anti_injection($_POST['hashed']);
	$language 	= $injection->anti_injection($_POST['language']);
	$name 		= $injection->anti_injection($_POST['name']);
	$positionpt = $injection->anti_injection($_POST['positionpt']);
	$contentpt 	= $injection->anti_injection($_POST['contentpt']);
	$positionen = $injection->anti_injection($_POST['positionen']);
	$contenten 	= $injection->anti_injection($_POST['contenten']);
	$testimony->updateTestimony($hashed,$name,$positionpt,$contentpt,$positionen,$contenten);
	header('location:../../'.$module.'.html');
}
elseif ($module=='testimony' AND $act=='enable'){
	$hashed 	= $injection->anti_injection($_GET['hashed']);
	$testimony->enableTestimony($hashed);
	header('location:../../'.$module.'.html');
}
elseif ($module=='testimony' AND $act=='disable'){
	$hashed 	= $injection->anti_injection($_GET['hashed']);
	$testimony->disableTestimony($hashed);
	header('location:../../'.$module.'.html');
}
?>