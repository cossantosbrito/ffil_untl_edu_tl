<?php
error_reporting(0);
session_start();
include_once '../../include/class.php';
include_once '../../include/f_seo.php';
include_once '../../include/f_thumb.php';

$login 			= new Login();
$department		= new Department();
$depabout		= new DepAbout();
$depcontact		= new DepContact();
$depstructure	= new DepStructure();
$injection 		= new Injection();

$userid	= $_SESSION['userid'];


if (!$login->get_sesi())
{
header("location:index.html");
}
	
$module=$_GET['module'];
$act=$_GET['act'];

if ($module=='department' AND $act=='input'){
	$lastid 		= $injection->anti_injection($_POST['lastid']);
	$hashed			= md5($lastid);
	$name_pt 		= $injection->anti_injection($_POST['name_pt']);
	$alias_pt 		= $injection->anti_injection($_POST['alias_pt']);
	$name_en 		= $injection->anti_injection($_POST['name_en']);
	$alias_en 		= $injection->anti_injection($_POST['alias_en']);
	$department->inputDepartment($lastid,$name_pt,$alias_pt,$name_en,$alias_en,$hashed);
	$depabout->inputDepAbout($lastid);
	$depcontact->inputDepContact($lastid);
	$depstructure->inputDepStructure($lastid);
	header('location:../../'.$module.'.html');
	//echo"$lastid";
}
elseif ($module=='department' AND $act=='update'){
	$hashed 	= $injection->anti_injection($_POST['hashed']);
	$name_pt 		= $injection->anti_injection($_POST['name_pt']);
	$alias_pt 		= $injection->anti_injection($_POST['alias_pt']);
	$name_en 		= $injection->anti_injection($_POST['name_en']);
	$alias_en 		= $injection->anti_injection($_POST['alias_en']);
	$department->updateDepartment($hashed,$name_pt,$alias_pt,$name_en,$alias_en);
	header('location:../../'.$module.'.html');
}
?>