<?php
error_reporting();
session_start();
include_once '../../include/class.php';
include_once '../../include/f_seo.php';
include_once '../../include/f_thumb.php';

$login 		= new Login();
$staff		= new Staff();
$staffaca 	= new StaffAca();
$injection 	= new Injection();

$userid	= $_SESSION['userid'];


if (!$login->get_sesi())
{
header("location:index.html");
}
	
$module=$_GET['module'];
$act=$_GET['act'];

if ($module=='staffacademic' AND $act=='input'){
	$hashed 	= $injection->anti_injection($_POST['hashed']);
	$lastid 	= $injection->anti_injection($_POST['lastid']);
	$hashed2	= md5($lastid);
	$staffid 	= $injection->anti_injection($_POST['staffid']);
	$levelid 	= $injection->anti_injection($_POST['levelid']);
	$university = $injection->anti_injection($_POST['university']);
	$startdate	= $_POST['tinan'].'-'.$_POST['fulan'].'-'.$_POST['loron'];
	$enddate	= $_POST['tinan2'].'-'.$_POST['fulan2'].'-'.$_POST['loron2'];
	$area 		= $injection->anti_injection($_POST['area']);
	// echo "$lastid,$staffid,$levelid,$startdate,$enddate,$area,$hashed";
	$staffaca->inputStaffAca($lastid,$staffid,$levelid,$university,$startdate,$enddate,$area,$hashed2);
	header('location:../../staff-detail-'.$hashed.'.html');
}
elseif ($module=='staffacademic' AND $act=='update'){
	$hashed 	= $injection->anti_injection($_POST['hashed']);
	$staffhashed = $injection->anti_injection($_POST['staffhashed']);
	$levelid 	= $injection->anti_injection($_POST['levelid']);
	$university = $injection->anti_injection($_POST['university']);
	$startdate	= $_POST['tinan'].'-'.$_POST['fulan'].'-'.$_POST['loron'];
	$enddate	= $_POST['tinan2'].'-'.$_POST['fulan2'].'-'.$_POST['loron2'];
	$area 		= $injection->anti_injection($_POST['area']);

	$staffaca->updateStaffAca($staffhashed,$levelid,$university,$startdate,$enddate,$area);
	header('location:../../staff-detail-'.$hashed.'.html');
}
elseif ($module=='staffacademic' AND $act=='delete'){
	$hashed 	= $injection->anti_injection($_GET['hashed']);
	$staffhashed = $injection->anti_injection($_GET['staffhashed']);
	$staffaca->deleteStaffAca($staffhashed);
	header('location:../../staff-detail-'.$hashed.'.html');
}
