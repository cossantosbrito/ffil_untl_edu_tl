<?php
include_once 'admin/include/class_visitor.php';
// $news = new News();
$hashed = $_GET['hashed'];
$lang  = $_GET['lang'];
if ($lang=='en') {
	if (ISSET($_GET['hashed'])){
		$title=$news->viewNewsEdit('title',$hashed);
		echo "$title";
	}
	else{ echo "Faculty of Philosophy - UNTL"; }
}
else {
	if (ISSET($_GET['hashed'])){
		$title=$news->viewNewsEdit('title',$hashed);
		echo "$title";
	}
	else{ echo "Faculdade de Filósofia - UNTL"; }
}
?>
