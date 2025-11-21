<?php
error_reporting(0);
session_start();
include_once '../../include/class.php';
include_once '../../include/class2.php';
include_once '../../include/f_seo.php';
include_once '../../include/f_thumb.php';
include_once '../../include/f_date.php';

$login 		= new Login();
$news		= new News();
$newsimage	= new NewsImage();
$injection 	= new Injection();

$userid	= $_SESSION['userid'];


if (!$login->get_sesi()) {
	header("location:index.html");
}

$module = $_GET['module'];
$act = $_GET['act'];

if ($module == 'news' and $act == 'input') {
	$lastid 	= $injection->anti_injection($_POST['lastid']);
	$language 	= $injection->anti_injection($_POST['language']);
	$category 	= $injection->anti_injection($_POST['category']);
	$title 		= $injection->anti_injection($_POST['title']);
	$titleseo 	= seo_title($title);
	$headline 	= $injection->anti_injection($_POST['headline']);
	$content 	= $injection->anti_injection($_POST['content']);
	#$content 	= $_POST['content'];
	$author 	= $injection->anti_injection($_POST['author']);
	$dateposted = $injection->anti_injection($_POST['dateposted']);
	$year 		= substr($dateposted, 0, 4);
	$month 		= substr($dateposted, 5, 2);
	$hashed		= md5($lastid);
	$file_location 	= $_FILES['fupload']['tmp_name'];
	$file_type 		= $_FILES['fupload']['type'];
	$file_name 		= $_FILES['fupload']['name'];
	$extension 		= pathinfo($file_name, PATHINFO_EXTENSION);
	$time 			= time();
	$unique_fname 	= $hashed . '-image-' . $time . '.' . $extension;
	uploadNewsImage($unique_fname, $file_type, $year, $month);
	// echo "$lastid,$language,$title,$titleseo,$headline,$content,$author,$dateposted,$userid,$hashed";
	$news->inputNews($lastid, $language, $category, $title, $titleseo, $headline, $content, $author, $dateposted, $unique_fname, $userid, $hashed);
	header('location:../../' . $module . '-detail-' . $hashed . '.html');
} elseif ($module == 'news' and $act == 'update') {
	$hashed 		= $injection->anti_injection($_POST['hashed']);
	$language 		= $injection->anti_injection($_POST['language']);
	$title 			= $injection->anti_injection($_POST['title']);
	$category 	= $injection->anti_injection($_POST['category']);
	$titleseo 		= seo_title($title);
	$headline 		= $injection->anti_injection($_POST['headline']);
	#$content 		= $injection->anti_injection($_POST['content']);
	$content 		= $_POST['content'];
	$author 		= $injection->anti_injection($_POST['author']);
	$dateposted 	= $injection->anti_injection($_POST['dateposted']);
	$year 			= substr($dateposted, 0, 4);
	$month 			= substr($dateposted, 5, 2);
	$image			= $news->viewNewsEdit('image', $hashed);
	$datepost		= $news->viewNewsEdit('dateposted', $hashed);
	$year2 			= substr($datepost, 0, 4);
	$month2			= substr($datepost, 5, 2);
	$file_location 	= $_FILES['fupload']['tmp_name'];
	$file_type 		= $_FILES['fupload']['type'];
	$file_name 		= $_FILES['fupload']['name'];
	$extension 		= pathinfo($file_name, PATHINFO_EXTENSION);
	$time 			= time();
	$unique_fname 	= $hashed . '-image-' . $time . '.' . $extension;
	if (!empty($file_location)) {
		unlink("../../../media/news/$year2/$month2/$image");
		unlink("../../../media/news/$year2/$month2/_$image");
		uploadNewsImage($unique_fname, $file_type, $year, $month);
		$news->updateNews($hashed, $language, $title, $titleseo, $category, $headline, $content, $author, $dateposted, $unique_fname, $userid);
	} else {
		$news->updateNews($hashed, $language, $title, $titleseo, $category, $headline, $content, $author, $dateposted, $image, $userid);
	}
	header('location:../../' . $module . '-detail-' . $hashed . '.html');
} elseif ($module == 'news' and $act == 'enable') {
	$hashed 	= $injection->anti_injection($_GET['hashed']);
	$news->enableNews($hashed);
	header('location:../../' . $module . '-detail-' . $hashed . '.html');
} elseif ($module == 'news' and $act == 'disable') {
	$hashed 	= $injection->anti_injection($_GET['hashed']);
	$news->disableNews($hashed);
	header('location:../../' . $module . '-detail-' . $hashed . '.html');
} elseif ($module == 'news' and $act == 'publish') {
	$hashed 	= $injection->anti_injection($_GET['hashed']);
	$news->publishNews($hashed);
	header('location:../../' . $module . '-detail-' . $hashed . '.html');
} elseif ($module == 'news' and $act == 'imageadd') {
	$newsid 		= $injection->anti_injection($_POST['newsid']);
	$hashed 		= $injection->anti_injection($_POST['hashed']);
	$lastid 		= $injection->anti_injection($_POST['lastid']);
	$hashed2		= md5($lastid);
	$description 	= $injection->anti_injection($_POST['description']);
	$file_location 	= $_FILES['fupload']['tmp_name'];
	$file_type 		= $_FILES['fupload']['type'];
	$file_name 		= $_FILES['fupload']['name'];
	$extension 		= pathinfo($file_name, PATHINFO_EXTENSION);
	$time 			= time();
	$unique_fname 	= $hashed . '-' . $imageid . '-' . $time . '.' . $extension;
	$dtime 			= date("Y-m-d H:i:s");
	$dateposted		= $news->viewNewsEdit('dateposted', $hashed);
	$year 			= substr($dateposted, 0, 4);
	$month 			= substr($dateposted, 5, 2);

	$filepath 		= 'news/' . $year . '/' . $month;
	uploadNewsImage($unique_fname, $file_type, $year, $month);
	$newsimage->inputNewsImage($lastid, $newsid, $description, $filepath, $unique_fname, $file_type, $dtime, $userid, $hashed2);
	header('location:../../news_images-add-' . $hashed . '.html');
} elseif ($module == 'news' and $act == 'imageupdate') {
	$newshashed 	= $injection->anti_injection($_POST['newshashed']);
	$hashed 		= $injection->anti_injection($_POST['hashed']);
	$imageid 		= $injection->anti_injection($_POST['imageid']);
	$description 	= $injection->anti_injection($_POST['description']);
	$file 			= $injection->anti_injection($_POST['file']);
	$file_location 	= $_FILES['fupload']['tmp_name'];
	$file_type 		= $_FILES['fupload']['type'];
	$file_name 		= $_FILES['fupload']['name'];
	$extension 		= pathinfo($file_name, PATHINFO_EXTENSION);
	$time 			= time();
	$unique_fname 	= $newshashed . '-' . $imageid . '-' . $time . '.' . $extension;
	$dtime 			= date("Y-m-d H:i:s");
	$dateposted		= $news->viewNewsEdit('dateposted', $newshashed);
	$year 			= substr($dateposted, 0, 4);
	$month 			= substr($dateposted, 5, 2);

	$filepath 		= 'news/' . $year . '/' . $month;
	if (!empty($file_location)) {
		unlink("../../../media/$filepath/$file");
		unlink("../../../media/$filepath/_$file");
		uploadNewsImage($unique_fname, $file_type, $year, $month);
		$newsimage->updateNewsImage($hashed, $description, $filepath, $unique_fname, $file_type, $dtime, $userid);
	} else {
		$newsimage->updateNewsImage2($hashed, $description);
	}
	header('location:../../news_images-add-' . $newshashed . '.html');
} elseif ($module == 'news' and $act == 'imagedelete') {
	$newshashed 	= $injection->anti_injection($_GET['newshashed']);
	$hashed 		= $injection->anti_injection($_GET['hashed']);
	$filepath 		= $newsimage->viewNewsImageEdit('filepath', $hashed);
	$file 			= $newsimage->viewNewsImageEdit('file', $hashed);
	unlink("../../../$filepath/$file");
	unlink("../../../$filepath/_$file");
	$newsimage->deleteNewsImage($hashed);
	header('location:../../news_images-add-' . $newshashed . '.html');
}
