<?php
error_reporting(0);
session_start();
include_once '../../include/class.php';
include_once '../../include/f_seo.php';
include_once '../../include/f_thumb.php';

$login 		= new Login();
$staff		= new Staff();
$staffdep 	= new StaffDep();
$staffpos 	= new StaffPos();
$staffgrade = new StaffGrade();
$injection 	= new Injection();

$userid	= $_SESSION['userid'];


if (!$login->get_sesi()) {
	header("location:index.html");
}

$module = $_GET['module'];
$act = $_GET['act'];

if ($module == 'staff' and $act == 'input') {
	$lastid 		= $injection->anti_injection($_POST['lastid']);
	$hashed			= md5($lastid);
	$munid 			= $injection->anti_injection($_POST['munid']);
	$name 			= $injection->anti_injection($_POST['name']);
	$nameseo 		= seo_title($name);
	$sex 			= $injection->anti_injection($_POST['sex']);
	$pob 			= $injection->anti_injection($_POST['pob']);
	$dob			= $_POST['tinan'] . '-' . $_POST['fulan'] . '-' . $_POST['loron'];
	$email 			= $injection->anti_injection($_POST['email']);
	$phone 			= $injection->anti_injection($_POST['phone']);
	$address 		= $injection->anti_injection($_POST['address']);
	$file_location 	= $_FILES['fupload']['tmp_name'];
	$file_type 		= $_FILES['fupload']['type'];
	$file_name 		= $_FILES['fupload']['name'];
	$extension 		= pathinfo($file_name, PATHINFO_EXTENSION);
	$time 			= time();
	$unique_fname 	= $nameseo . '-' . $time . '.' . $extension;
	//$positionid		= 6;
	uploadStaffImage($unique_fname, $file_type);
	//echo "$positionid,$lastid,$munid,$name,$nameseo,$sex,$pob,$dob,$email,$phone,$address,$unique_fname,$hashed";
	$staff->inputStaff($lastid, $munid, $name, $nameseo, $sex, $pob, $dob, $email, $phone, $address, $unique_fname, $hashed);
	$staffpos->inputStaffPos($lastid);
	$staffdep->inputStaffDep($lastid);
	$staffgrade->inputStaffGrade($lastid);
	
	header('location:../../' . $module . '-detail-' . $hashed . '.html');
} elseif ($module == 'staff' and $act == 'update') {
	$hashed 	= $injection->anti_injection($_POST['hashed']);
	$munid 			= $injection->anti_injection($_POST['munid']);
	$name 			= $injection->anti_injection($_POST['name']);
	$nameseo 		= seo_title($name);
	$sex 			= $injection->anti_injection($_POST['sex']);
	$pob 			= $injection->anti_injection($_POST['pob']);
	$dob			= $_POST['tinan'] . '-' . $_POST['fulan'] . '-' . $_POST['loron'];
	$email 			= $injection->anti_injection($_POST['email']);
	$phone 			= $injection->anti_injection($_POST['phone']);
	$address 		= $injection->anti_injection($_POST['address']);
	$image			= $staff->viewStaffEdit('image', $hashed);
	$file_location 	= $_FILES['fupload']['tmp_name'];
	$file_type 		= $_FILES['fupload']['type'];
	$file_name 		= $_FILES['fupload']['name'];
	$extension 		= pathinfo($file_name, PATHINFO_EXTENSION);
	$time 			= time();
	$unique_fname 	= $nameseo . '-' . $time . '.' . $extension;
	if (!empty($file_location)) {
		unlink("../../../media/staff/$image");
		unlink("../../../media/staff/_$image");
		uploadStaffImage($unique_fname, $file_type);
		$staff->updateStaff($hashed, $munid, $name, $name_seo, $sex, $pob, $dob, $email, $phone, $address, $unique_fname);
	} else {
		$staff->updateStaff($hashed, $munid, $name, $name_seo, $sex, $pob, $dob, $email, $phone, $address, $image);
	}
	header('location:../../' . $module . '-detail-' . $hashed . '.html');
} elseif ($module == 'staff' and $act == 'enable') {
	$hashed 	= $injection->anti_injection($_GET['hashed']);
	$staff->enableStaff($hashed);
	header('location:../../' . $module . '-detail-' . $hashed . '.html');
} elseif ($module == 'staff' and $act == 'disable') {
	$hashed 	= $injection->anti_injection($_GET['hashed']);
	$staff->disableStaff($hashed);
	header('location:../../' . $module . '-detail-' . $hashed . '.html');
} elseif ($module == 'staff' and $act == 'position') {
	$hashed 	= $injection->anti_injection($_POST['hashed']);
	$staffposid = $injection->anti_injection($_POST['staffposid']);
	$posid 		= $injection->anti_injection($_POST['posid']);
	$staffpos->updateStaffPos($staffposid, $posid);
	header('location:../../' . $module . '-detail-' . $hashed . '.html');
} elseif ($module == 'staff' and $act == 'department') {
	$hashed 	= $injection->anti_injection($_POST['hashed']);
	$staffdepid = $injection->anti_injection($_POST['staffdepid']);
	$depid 		= $injection->anti_injection($_POST['depid']);
	$staffdep->updateStaffDep($staffdepid, $depid);
	// echo "$staffdepid,$depid";
	header('location:../../' . $module . '-detail-' . $hashed . '.html');
} elseif ($module == 'staff' and $act == 'grade') {
	$hashed 	= $injection->anti_injection($_POST['hashed']);
	$staffgradeid = $injection->anti_injection($_POST['staffgradeid']);
	$gradeid 		= $injection->anti_injection($_POST['gradeid']);
	echo "$staffgradeid,$gradeid";
	$staffgrade->updateStaffGrade($staffgradeid, $gradeid);
	header('location:../../' . $module . '-detail-' . $hashed . '.html');
}
