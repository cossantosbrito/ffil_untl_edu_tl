<?php
error_reporting(0);
ob_start();
include_once 'admin/include/class_visitor.php';
include_once 'admin/include/class_visitor2.php';
include_once 'admin/include/f_date.php';

$aboutf     = new AboutF();
$department = new Department();
$news       = new News();
$staff      = new Staff();
$acalevel   = new AcademicLevel();
$student    = new Student();


$email = $aboutf->viewContactEdit('email', "1");
$phone = $aboutf->viewContactEdit('phone', "1");
$address = $aboutf->viewContactEdit('address', "1");

$dep_list = $department->viewDepartment();

session_start();
header('Cache-control: private'); // IE 6 FIX
if (isset($_GET['lang'])) {
  $lang = $_GET['lang'];
  $_SESSION['lang'] = $lang;
  setcookie('lang', $lang, time() + (3600 * 24 * 30));
} else if (isset($_SESSION['lang'])) {
  $lang = $_SESSION['lang'];
} else if (isset($_COOKIE['lang'])) {
  $lang = $_COOKIE['lang'];
} else {
  $lang = 'en';
}

switch ($lang) {
  default:
    $lang_file = 'lang.pt.php';
    break;
  case 'en':
    $lang_file = 'lang.en.php';
    break;
  case 'tt':
    $lang_file = 'lang.pt.php';
    break;
}
include_once $lang_file;
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">

  <title><?php include "dynamic_titel.php"; ?></title>
  <meta content="" name="description">
  <meta content="" name="keywords">

<!-- Favicon -->
<link href="template/img/favicon.ico" rel="icon">

<!-- Google Web Fonts -->
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Heebo:wght@400;500;600&family=Nunito:wght@600;700;800&display=swap" rel="stylesheet">

<!-- Icon Font Stylesheet -->
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css" rel="stylesheet">

<!-- Libraries Stylesheet -->
<link href="template/lib/animate/animate.min.css" rel="stylesheet">
<link href="template/lib/owlcarousel/assets/owl.carousel.min.css" rel="stylesheet">

<!-- Customized Bootstrap Stylesheet -->
<link href="template/css/bootstrap.min.css" rel="stylesheet">

<!-- Template Stylesheet -->
<link href="template/css/style.css" rel="stylesheet">

  <!-- DataTables CSS -->
  <link href="https://cdn.datatables.net/1.11.3/css/dataTables.bootstrap5.min.css" rel="stylesheet">

  <script src="https://cdn.jsdelivr.net/npm/chart.js@3.7.0/dist/chart.min.js"></script>

  <style>
    .block {
      font-size: 10px;
      font-family: Arial, Helvetica, sans-serif;
      color: #FB4D4D;
    }
  </style>

</head>

<body>
  <!-- ======= Top Bar ======= -->
  <?php include("topbar.php"); ?>

     <!-- Navbar Start -->
     <nav class="navbar navbar-expand-lg bg-white navbar-light shadow sticky-top p-0">
        <a href="index.html" class="navbar-brand d-flex align-items-center px-4 px-lg-5">
            <h2 class="m-0 text-primary"><i class="fa fa-book me-3"></i><?php echo LANG_PAGE_FNAME; ?></h2>
        </a>
        <?php include("navbar.php"); ?>
    </nav>
    <!-- Navbar End -->

  <main id="main">
    <?php include_once("content.php"); ?>
  </main><!-- End #main -->

  <!-- ======= Footer ======= -->
  <footer id="footer">
    <?php include("footer.php"); ?>
  </footer><!-- End Footer -->

  <!-- Vendor JS Files -->
  <script src="static/assets/vendor/purecounter/purecounter_vanilla.js"></script>
  <script src="static/assets/vendor/aos/aos.js"></script>
  <script src="static/assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
  <script src="static/assets/vendor/glightbox/js/glightbox.min.js"></script>
  <script src="static/assets/vendor/isotope-layout/isotope.pkgd.min.js"></script>
  <script src="static/assets/vendor/swiper/swiper-bundle.min.js"></script>
  <script src="static/assets/vendor/waypoints/noframework.waypoints.js"></script>
  <script src="static/assets/vendor/php-email-form/validate.js"></script>

  <!-- Template Main JS File -->
  <script src="static/assets/js/main.js"></script>
  <!-- jQuery -->
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
  <!-- Bootstrap Bundle with Popper -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
  <!-- DataTables JS -->
  <script src="https://cdn.datatables.net/1.11.3/js/jquery.dataTables.min.js"></script>
  <script src="https://cdn.datatables.net/1.11.3/js/dataTables.bootstrap5.min.js"></script>
  <script>
    $(document).ready(function() {
      $('#example').DataTable();
    });
  </script>

</body>

</html>