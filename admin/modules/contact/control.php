<?php
error_reporting(0);
session_start();
include_once '../../include/class.php';
include_once '../../include/f_seo.php';
include_once '../../include/f_thumb.php';

$login 		=  new Login();
$contact	= new Contact();
$injection 	= new Injection();

$userid	= $_SESSION['userid'];


if (!$login->get_sesi())
{
header("location:index.html");
}
	
$module=$_GET['module'];
$act=$_GET['act'];

if ($module=='contact' AND $act=='update'){
	$id 		= $injection->anti_injection($_POST['id']);
	$email 		= $injection->anti_injection($_POST['email']);
	$phone 		= $injection->anti_injection($_POST['phone']);
	$address 	= $injection->anti_injection($_POST['address']);
	$location 	= $injection->anti_injection($_POST['location']);
	$contact->updateContact($id,$email,$phone,$address,$location);
	header('location:../../'.$module.'.html');
}
?>