<?php
error_reporting(0);
session_start();
include_once '../../include/class.php';
include_once '../../include/class2.php';

$login 		= new Login();
$student	= new Student();
$injection 	= new Injection();

$userid	= $_SESSION['userid'];


if (!$login->get_sesi())
{
header("location:index.html");
}
	
$module=$_GET['module'];
$act=$_GET['act'];

if ($module=='student' AND $act=='input'){
	$lastid 	= $injection->anti_injection($_POST['lastid']);
	$hashed		= md5($lastid);
	$depid 		= $injection->anti_injection($_POST['depid']);
	$period 	= $injection->anti_injection($_POST['period']);
	$male 		= $injection->anti_injection($_POST['male']);
	$female 	= $injection->anti_injection($_POST['female']);
	$total		= $male + $female;
	$datime		= date("Y-m-d H:i:s");
	$student->inputStudent($lastid,$depid,$period,$total,$male,$female,$datime,$userid,$hashed);
	header('location:../../'.$module.'.html');
}
elseif ($module=='student' AND $act=='update'){
	$hashed 	= $injection->anti_injection($_POST['hashed']);
	$depid 		= $injection->anti_injection($_POST['depid']);
	$period 	= $injection->anti_injection($_POST['period']);
	$male 		= $injection->anti_injection($_POST['male']);
	$female 	= $injection->anti_injection($_POST['female']);
	$total		= $male + $female;
	$datime		= date("Y-m-d H:i:s");
	$student->updateStudent($hashed,$depid,$period,$total,$male,$female,$datime,$userid);
	header('location:../../'.$module.'.html');
}
elseif ($module=='student' AND $act=='delete'){
	$hashed 	= $injection->anti_injection($_GET['hashed']);
	$student->deleteStudent($hashed);
	header('location:../../'.$module.'.html');
}
?>