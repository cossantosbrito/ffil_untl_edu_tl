<?php
// error_reporting(0);
session_start();
include_once '../../include/class.php';
include_once '../../include/f_seo.php';
include_once '../../include/f_thumb.php';

$login 		= new Login();
$aboutf		= new AboutF();
$injection 	= new Injection();

$userid	= $_SESSION['userid'];


if (!$login->get_sesi()) {
	header("location:index.html");
}

$module = $_GET['module'];
$act = $_GET['act'];

if ($module == 'about' and $act == 'update') {

	//filter fungsi injection hau hasi tamba selae paragrafu no asento balun  balun la lee from Felis
	//$vision_pt 		= $injection->anti_injection($_POST['vision_pt']);
	// $mission_pt 	= $injection->anti_injection($_POST['mission_pt']);
	// $profile_pt 	= $injection->anti_injection($_POST['profile_pt']);
	// $objcetive_pt	= $injection->anti_injection($_POST['objcetive_pt']);
	// $history_pt 	= $injection->anti_injection($_POST['history_pt']);
	// $vision_en 		= $injection->anti_injection($_POST['vision_en']);
	// $mission_en 	= $injection->anti_injection($_POST['mission_en']);
	// $profile_en 	= $injection->anti_injection($_POST['profile_en']);
	// $objcetive_en	= $injection->anti_injection($_POST['objcetive_en']);
	// $history_en		= $injection->anti_injection($_POST['history_en']);


	$id 			= $_POST['id'];
	$vision_pt 		= $_POST['vision_pt'];
	$mission_pt 	= $_POST['mission_pt'];
	$profile_pt 	= $_POST['profile_pt'];
	$objcetive_pt	= $_POST['objcetive_pt'];
	$history_pt 	= $_POST['history_pt'];
	$vision_en 		= $_POST['vision_en'];
	$mission_en 	= $_POST['mission_en'];
	$profile_en 	= $_POST['profile_en'];
	$objcetive_en	= $_POST['objcetive_en'];
	$history_en		= $_POST['history_en'];
	
	//$aboutf->updateAboutF($id,$vision_pt);
	$aboutf->updateAboutF($id, $vision_pt, $mission_pt, $profile_pt, $objcetive_pt, $history_pt, 
	$vision_en, $mission_en, $profile_en, $objcetive_en, $history_en);
	header('location:../../' . $module . '.html');
	//echo"$id, $vision_pt, $mission_pt, $profile_pt, $objcetive_pt, $history_pt, 
	//$vision_en, $mission_en, $profile_en, $objcetive_en, $history_en";
} elseif ($module == 'about' and $act == 'image') {
	$id 			= $injection->anti_injection($_POST['id']);
	$image			= $aboutf->viewAboutFEdit('image', $id);
	$file_location 	= $_FILES['fupload']['tmp_name'];
	$file_type 		= $_FILES['fupload']['type'];
	$file_name 		= $_FILES['fupload']['name'];
	if (!empty($file_location)) {
		unlink("../../../media/about/$image");
		unlink("../../../media/about/_$image");
	}
	uploadAboutImage($file_name, $file_type);
	$aboutf->updateAboutFImage($id, $file_name);

	header('location:../../' . $module . '.html');
} elseif ($module == 'about' and $act == 'orgchart') {
	$id 			= $injection->anti_injection($_POST['id']);
	$org_chart		= $aboutf->viewAboutFEdit('org_chart', $id);
	$file_location 	= $_FILES['fupload']['tmp_name'];
	$file_type 		= $_FILES['fupload']['type'];
	$file_name 		= $_FILES['fupload']['name'];
	$unique_fname 	= 'org_chart-' . $file_name;
	if (!empty($file_location)) {
		unlink("../../../media/about/$org_chart");
		unlink("../../../media/about/_$org_chart");
	}
	uploadAboutImage($unique_fname, $file_type);
	$aboutf->updateAboutFOrgChart($id, $unique_fname);

	header('location:../../' . $module . '.html');
}
