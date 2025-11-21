<?php  
error_reporting(0);
session_start();
include_once 'include/class.php';

$login 		= new Login();
$injection 	= new Injection();

$usernme	= $injection->anti_injectionlog($_POST['username']);
$pass		= $injection->anti_injectionlog($_POST['password']);

if($login->get_sesi()) {
	header("location:home.html");
}
if($_SERVER['REQUEST_METHOD']=='POST'){
	$islogin=$login->cek_login($usernme,$pass);
	if($islogin) {
		$sessionid=session_id();
		$username=$_SESSION['username'];
		$lastlog=date("Y-m-d H:i:s");
		$login->updatesession($username,$sessionid,$lastlog);
		header("location:home.html");
	}
	else {
		echo "<script language='javascript'>
		alert('Login failed. Please try again!');
		document.location='login.html';
		</script>";
	}
}
?>