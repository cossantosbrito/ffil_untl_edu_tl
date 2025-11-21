<?php
error_reporting(0);
session_start();
include_once '../../include/class.php';

$login 		=  new Login();
$users		= new Users();
$injection 	= new Injection();

$userid	= $_SESSION['userid'];


if (!$login->get_sesi())
{
header("location:index.html");
}
	
$module=$_GET['module'];
$act=$_GET['act'];

if ($module=='users' AND $act=='input'){
	$lastid 	= $injection->anti_injection($_POST['lastid']);
	$username 	= $injection->anti_injection($_POST['username']);
	$password 	= sha1(md5($injection->anti_injection($_POST['password'])));
	$level 		= $injection->anti_injection($_POST['level']);
	$name 		= $injection->anti_injection($_POST['name']);
	$hashed		= md5($lastid);
	/**/echo "$lastid,$username,$password,$level,$name,$hashed";
	$users->inputUser($lastid,$username,$password,$level,$name,$hashed);
	header('location:../../'.$module.'.html');
}
elseif ($module=='users' AND $act=='update'){
	$hashed 	= $injection->anti_injection($_POST['hashed']);
	$username 	= $injection->anti_injection($_POST['username']);
	$level 		= $injection->anti_injection($_POST['level']);
	$name 		= $injection->anti_injection($_POST['name']);
	$users->updateUser($hashed,$username,$level,$name);
	header('location:../../'.$module.'.html');
}
elseif ($module=='users' AND $act=='update2'){
	$userid 	= $injection->anti_injection($_POST['userid']);
	$username 	= $injection->anti_injection($_POST['username']);
	$name 		= $injection->anti_injection($_POST['name']);
	$users->updateUser2($userid,$username,$name);
	header('location:../../'.$module.'-update.html');
}
elseif ($module=='users' AND $act=='enable'){
	$hashed 	= $injection->anti_injection($_GET['hashed']);
	$users->enableUser($hashed);
	header('location:../../'.$module.'.html');
}
elseif ($module=='users' AND $act=='disable'){
	$hashed 	= $injection->anti_injection($_GET['hashed']);
	$users->disableUser($hashed);
	header('location:../../'.$module.'.html');
}
elseif ($module=='users' AND $act=='changepass'){
	$userid 	= $injection->anti_injection($_POST['userid']);
	$password 	= $injection->anti_injection($_POST['password']);
	$oldpassword 	= sha1(md5($injection->anti_injection($_POST['oldpassword'])));
	$newpassword 	= sha1(md5($injection->anti_injection($_POST['newpassword'])));
	$confirmpassword= sha1(md5($injection->anti_injection($_POST['confirmpassword'])));
	echo "$password|$oldpassword";
	if ($password<>$oldpassword){
		$_SESSION['message'] 	= "<div class='alert alert-danger p-2'>Your old password was entered incorrectly. Please enter it again.</div>";
		header('location:../../'.$module.'-changepassword.html');
	} elseif ($newpassword<>$confirmpassword) {
		$_SESSION['message'] 	= "<div class='alert alert-danger p-2'>The two password fields didn't match.</div>";
		header('location:../../'.$module.'-changepassword.html');
	} else {
		$_SESSION['message'] 	= "<div class='alert alert-success p-2'>Password changed successfully.</div>";
		$users->updatePassword($userid,$confirmpassword);
		header('location:../../'.$module.'-changepassword.html');
	}
	// echo "$_SESSION[message]";
}
?>