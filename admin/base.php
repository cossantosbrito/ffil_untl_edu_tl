<?php
error_reporting(0);
session_start();
include_once 'include/class.php';
include_once 'include/class2.php';

$login 		= new Login();
$username	= $_SESSION['username'];
$userhashed	= $_SESSION['hashed'];
$userid		= $_SESSION['userid'];
$userlevel 	= $_SESSION['level'];
$usernameCap = strtoupper($username);
$userlevelCapFirst = ucfirst($userlevel);
if (!$login->get_sesi()) {
	header("location:login.html");
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
	<!-- Required meta tags -->
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
	<title>FILOSOFIA ADMIN</title>
	<!-- Bootstrap CSS -->
	<!--
	<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.1/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-F3w7mX95PdgyTmZZMECAngseQB83DfGTowi0iMjiWaeVhAn4FJkqJByhZMI3AhiU" crossorigin="anonymous">
	-->
	<link href="static/css/dist/bootstrap.min.css" rel="stylesheet">
	
	<!--link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/css/bootstrap.min.css" integrity="sha384-Gn5384xqQ1aoWXA+058RXPxPg6fy4IWvTNh0E263XmFcJlSAwiGgFAW/dAiS6JXm" crossorigin="anonymous"-->
	<link href="static/css/4.0/bootstrap.min.css" rel="stylesheet">
	
	<link rel="icon" href="static/images/untl.png">
	<link rel="stylesheet" href="static/font-awesome/css/font-awesome.min.css">
	<!-- Bootstrap core CSS -->
	<link href="static/css/main.css" rel="stylesheet">
	<link href="static/css/style.css" rel="stylesheet">
	

</head>

<body>
	<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.1/dist/js/bootstrap.bundle.min.js" integrity="sha384-/bQdsTh/da6pkI1MST/rWKFNjaCP5gBSY4sEBT38Q/9RBh9AH40zEOg7Hlq2THRZ" crossorigin="anonymous"></script>

	<?php include("navbar.php"); ?>
	<main role="main" class="container">
		<div class="row">
			<div class="col-md-12">
				<?php include("content.php"); ?>
			</div>
		</div>
	</main>
	<!-- Footer -->
	<footer class="page-footer font-small blue">
		<!-- Copyright -->
		<div class="footer-copyright text-center py-3">© 2024 Copyright UNTL-FILOSOFIA
			<br />
			Desenvolvido pelo <a href="https://www.facebook.com/share/jLps4f4u47EGKYDY/?mibextid=LQQJ4d" target="_blank">PRAITDI</a>-UNTL
		</div>
		<!-- Copyright -->
	</footer>
	<!-- Footer -->

	<!-- Optional JavaScript -->
	<!-- jQuery first, then Popper.js, then Bootstrap JS -->
	<script src="static/js/jquery.tagsinput.js"></script>
	<script src="static/js/form-component.js"></script>
	<script src="static/js/jquery.js"></script>
	<script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
	<script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/js/bootstrap.min.js" integrity="sha384-JZR6Spejh4U02d8jOt6vLEHfe/JQGiRRSQQxSfFWpi1MquVdAyjUar5+76PVCmYl" crossorigin="anonymous"></script>
	<!-- Datatable -->
	<link href="https://cdn.datatables.net/1.10.24/css/dataTables.bootstrap4.min.css" rel="stylesheet" type="text/css" />
	<link href="{% static 'main/css/table-responsive.css' %}" rel="stylesheet" media="screen">
	<script src="https://cdn.datatables.net/1.10.24/js/jquery.dataTables.min.js" type="text/javascript"></script>
	<script>
		$(document).ready(function() {
			$('#example').DataTable();
		});
	</script>
	<!-- include tinymce css/js-->
	<!--script src="https://cdn.tiny.cloud/1/quj1211a5zz6j2oadwdrjboj2cf52vizxye2yv4av0bwp7d0/tinymce/5/tinymce.min.js" referrerpolicy="origin"></script-->
	<script src="static/js/tinymce.min.js" referrerpolicy="origin"></script>
	<script>
		//vision_pt, mission_pt,profile_pt,objcetive_pt,history_pt
		tinymce.init({
			selector: 'textarea#headline',
			menubar: false
		});
		tinymce.init({
			selector: 'textarea#content',
			menubar: false
		});






		tinymce.init({
			selector: 'textarea#vision_pt',
			menubar: true
		});


		tinymce.init({
			selector: 'textarea#mission_pt',
			menubar: true
		});

		tinymce.init({
			selector: 'textarea#profile_pt',
			menubar: true
		});

		tinymce.init({
			selector: 'textarea#objcetive_pt',
			menubar: true
		});

		tinymce.init({
			selector: 'textarea#history_pt',
			menubar: true
		});







		tinymce.init({
			selector: 'textarea#vision_en',
			menubar: true
		});


		tinymce.init({
			selector: 'textarea#mission_en',
			menubar: true
		});

		tinymce.init({
			selector: 'textarea#profile_en',
			menubar: true
		});

		tinymce.init({
			selector: 'textarea#objcetive_en',
			menubar: true
		});

		tinymce.init({
			selector: 'textarea#history_en',
			menubar: true
		});
	</script>



	<!-- display image after browse -->
	<script type="text/javascript">
		$("input").change(function(e) {
			var read = document.getElementById('output');
			read.src = URL.createObjectURL(event.target.files[0]);
		});
	</script>
	<style>
		.pdfobject-container {
			height: 40rem;
			border: 1rem solid rgba(0, 0, 0, .1);
		}
	</style>
</body>

</html>