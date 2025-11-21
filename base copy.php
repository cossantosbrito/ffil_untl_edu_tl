<?php
error_reporting(0);
ob_start();
include_once 'admin/include/class_visitor.php';
include_once 'admin/include/class_visitor2.php';
include_once 'admin/include/f_date.php';

$banner     = new Banner();
$aboutf     = new AboutF();
$department = new Department();
$news       = new News();
$staff      = new Staff();
$student    = new Student();
$alumni     = new Alumni();
$testimony  = new Testimony();
$program    = new Program();
$infras     = new Infras();

$imgbaner = $banner->viewBannerActive('image');
$email = $aboutf->viewContactEdit('email', "1");
$phone = $aboutf->viewContactEdit('phone', "1");

$dep_list = $department->viewDepartment();

#
$sum_lec = $staff->viewLecCount('total');
$sum_adm = $staff->viewAdmCount('total');
$sum_stud = $student->viewStudentSum('total');
$sum_grad = $alumni->viewALumniSum('total');

session_start();
header('Cache-control: private'); // IE 6 FIX
if (isset($_GET['lang'])) {
  $lang = $_GET['lang'];
  $_SESSION['lang'] = $lang;
  setcookie('lang', $lang, time() + (3600 * 24 * 30));
} else if (isset($_SESSION['lang'])) {
  $lang = $_SESSION['lang'];
  $language = 'Portugues';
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

$announce = new Announce();
$lang = $_GET['lang'];
if ($lang == "en") {
  $language = "English";
  $readmore = "Read More";
  $lbl_place = "Place";
  $lbl_date = "Publish Date ";
} else {
  $language = "Portugues";
  $readmore = "Ler Mais";
  $lbl_place = "Lugar";
  $lbl_date = "Data de Publica&#231;&#227;o";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">
  <title><?php include "dynamic_titel.php"; ?></title>
  <meta name="description" content="">
  <meta name="keywords" content="">

  <!-- Favicons -->
  <link href="template/assets/img/untl.png" rel="icon">
  <link href="template/assets/img/untl.png" rel="apple-touch-icon">

  <!-- Fonts -->
  <link href="https://fonts.googleapis.com" rel="preconnect">
  <link href="https://fonts.gstatic.com" rel="preconnect" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Roboto:ital,wght@0,100;0,300;0,400;0,500;0,700;0,900;1,100;1,300;1,400;1,500;1,700;1,900&family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&family=Raleway:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">

  <!-- Vendor CSS Files -->
  <link href="template/assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
  <link href="template/assets/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
  <link href="template/assets/vendor/aos/aos.css" rel="stylesheet">
  <link href="template/assets/vendor/glightbox/css/glightbox.min.css" rel="stylesheet">

  <!-- Main CSS File -->
  <link href="template/assets/css/maints.css" rel="stylesheet">
  <link href="template/topbar.css" rel="stylesheet">
  <link href="template/icon.css" rel="stylesheet">
  <link href="template/shadow.css" rel="stylesheet">
  <link href="template/iconbox.css" rel="stylesheet">
  <!-- =======================================================
  * Template Name: eStartup
  * Template URL: https://bootstrapmade.com/estartup-bootstrap-landing-page-template/
  * Updated: Aug 07 2024 with Bootstrap v5.3.3
  * Author: BootstrapMade.com
  * License: https://bootstrapmade.com/license/
  ======================================================== -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
  <link href="https://cdn.datatables.net/1.10.24/css/dataTables.bootstrap4.min.css" rel="stylesheet" type="text/css" />
  <link href="admin/static/main/css/table-responsive.css" rel="stylesheet" media="screen">
  <script src="https://cdn.datatables.net/1.10.24/js/jquery.dataTables.min.js" type="text/javascript"></script>
  <script>
    $(document).ready(function() {
      $('#example').DataTable();
    });
  </script>

  <script src="https://cdn.jsdelivr.net/npm/chart.js@3.7.0/dist/chart.min.js"></script>


</head>

<body>
  <!-- ======= Top Bar ======= -->
  <?php include("topbar.php"); ?>

  <header id="header" class="header d-flex align-items-center sticky-top">
    <div class="container-fluid container-xl position-relative d-flex align-items-center justify-content-between">

      <a href="index.html" class="logo d-flex align-items-center">
        <!-- Uncomment the line below if you also wish to use an image logo -->
        <!-- <img src="assets/img/logo.png" alt=""> -->
        <h1 class="sitename"><span></span><?php echo LANG_PAGE_FNAME; ?></h1>
      </a>

      <nav id="navmenu" class="navmenu">
      <?php include("navbar.php"); ?>
        <i class="mobile-nav-toggle d-xl-none bi bi-list"></i>
      </nav>

    </div>
  </header>

  <main class="main">

     <!-- Hero Section -->
     <section id="hero" class="hero section light-background" style="background: url('media/banner/<?php echo $imgbaner; ?>') top center; background-repeat: no-repeat; background-size: cover;">

<div class="container position-relative" data-aos="fade-up" data-aos-delay="100">
  <div class="row gy-5">
    <div class="col-lg-7 order-2 order-lg-1 d-flex flex-column justify-content-center">
      <h2><?php echo LANG_WELCOME; ?></h2>
      <p><?php echo LANG_WELCOME_SUB; ?></p>
    </div>
    <div class="col-lg-4 order-1 order-lg-2 shadow-lg">
    <img src="template/assets/img/untl.png" style="width: 50%; height: auto; display: block; margin: 0 auto;" alt="">
    </div>
  </div>
</div>

<div class="icon-boxes position-relative" data-aos="fade-up" data-aos-delay="200">
  <div class="container position-relative">
    <div class="row gy-4 mt-5">

      <div class="col-xl-3 col-md-6">
        <div class="icon-box">
          <div class="icon"><i class="bi bi-person-workspace"></i></div>
          <h4 class="title"><a href="" class="stretched-link">
            <span data-purecounter-start="0" data-purecounter-end="" class="purecounter"><?php echo $sum_lec ?></span>
            <?php echo LANG_LECTURER; ?>
          </a></h4>
        </div>
      </div><!--End Icon Box -->
     
     
     
     

      <div class="col-xl-3 col-md-6">
        <div class="icon-box">
          <div class="icon"><i class="bi bi-person-fill-gear"></i></div>
          <h4 class="title"><a href="" class="stretched-link">
            <span data-purecounter-start="0" data-purecounter-end="" class="purecounter"><?php echo $sum_adm ?></span>
            <?php echo LANG_ADM; ?>
          </a></h4>
        </div>
      </div><!--End Icon Box -->

      <div class="col-xl-3 col-md-6">
        <div class="icon-box">
          <div class="icon"><i class="bi bi-people-fill"></i></div>
          <h4 class="title"><a href="" class="stretched-link">
            <span data-purecounter-start="0" data-purecounter-end="" class="purecounter"><?php echo $sum_stud ?></span>
            <?php echo LANG_STUDENT; ?>
          </a></h4>
        </div>
      </div><!--End Icon Box -->

      <div class="col-xl-3 col-md-6">
        <div class="icon-box">
          <div class="icon"><i class="bi bi-mortarboard-fill"></i></div>
          <h4 class="title"><a href="" class="stretched-link">
            <span><?php echo $sum_grad ?></span>
            <?php echo LANG_ALUMNI; ?>
          </a></h4>
        </div>
      </div><!--End Icon Box -->

    </div>
  </div>
</div>


</section><!-- /Hero Section -->

 <!-- About Section -->
 <section id="about" class="about section">
 <div class="col-12 section-title">
        <h2 class="text-center"><strong><?php echo LANG_NEWS_R ?></strong></h2>
      </div>
 <?php include("home/home_news_headline.php"); ?>
</section><!-- /About Section -->
<hr>
<?php include("home/home_news_latest.php"); ?>
<hr>

<div class="container mt-5" data-aos="fade-up" data-aos-delay="200">
      <div class="row">
        <div class="col-md-6 shadow-lg">
          <div class="col-12 section-title">
            <h2 class="text-center text-bolder"><strong><?php echo LANG_ACCOUNCE_R ?></strong></h2>
          </div>
       
          <section id="faq" class="faq mb-5" style="background-color: wheat;">
            <div class="container-fluid">
              <div class="row">
                <div class="col-md-12 d-flex justify-content-center">
                  <img src="media/icon/1.png" alt="Icon 1" style="width: 300px;">
                </div>
                <div class="col-lg-12">
                  <div class="faq-list">
                    <ul>
                      <?php
                      $no = 1;
                      $array = $announce->viewAnnounceHome($language);
                      foreach ($array as $r) {
                        $content = html_entity_decode($r['content']);
                      ?>
                        <li data-aos="fade-up" data-aos-delay="200">
                          <a data-bs-toggle="collapse" data-bs-target="#faq-list-<?php echo $no; ?>" class="collapsed"><?php echo $r['title']; ?> <i class="bx bx-chevron-down icon-show"></i><i class="bx bx-chevron-up icon-close"></i></a>
                          <div id="faq-list-<?php echo $no; ?>" class="collapse" data-bs-parent=".faq-list">
                            <p><?php echo "$content"; ?></p>
                            <?php echo "<a class='btn btn-sm mt-3 text-primary' href='announce-detail-$r[title_seo]-$r[hashed]-$lang.html'>$readmore</a>"; ?>
                          </div>
                        </li>
                      <?php $no++;
                      } ?>

                    </ul>
                  </div>
                </div>
              </div>
            </div>
          </section>
        </div>
        <div class="col-md-6 shadow-lg">
          <div class="col-12 section-title">
            <h2 class="text-center text-bolder"><strong><?php echo LANG_PROGRAM_R ?></strong></h2>
          </div>

          <section id="faq" class="faq mb-5" style="background-color: wheat;">
            <div class="container-fluid">
              <div class="row">
                <div class="col-md-12 d-flex justify-content-center">
                  <img src="media/icon/2.png" alt="Icon 2" style="width: 300px;">
                </div>
                <div class="col-lg-12">
                  <div class="faq-list">
                    <ul>
                      <?php
                      $no2 = 1;
                      $array = $program->viewProgram($language);
                      foreach ($array as $r) {
                        $content = html_entity_decode($r['content']);
                      ?>
                        <li data-aos="fade-up" data-aos-delay="200">
                          <a data-bs-toggle="collapse" data-bs-target="#faq2-list-<?php echo $no2; ?>" class="collapsed"><?php echo $r['tema']; ?> <i class="bx bx-chevron-down icon-show"></i><i class="bx bx-chevron-up icon-close"></i></a>
                          <div id="faq2-list-<?php echo $no2; ?>" class="collapse" data-bs-parent=".faq-list">
                            <p><?php echo "$content"; ?></p>
                            <?php echo "<a class='btn btn-sm text-primary' href='program-detail-$r[tema_seo]-$r[hashed]-$lang.html'>$readmore</a>"; ?>
                          </div>
                        </li>
                      <?php $no2++;
                      } ?>

                    </ul>
                  </div>
                </div>
              </div>
            </div>
          </section>
        </div>
      </div>
    </div>

    <?php include("home/home_faculty_member.php"); ?>

    <div class="container section-title mb-4" data-aos="fade-up" data-aos-delay="200">
      <h2 class="text-center"><strong><?php echo LANG_ADDRESS ?></strong></h2>
      <hr>
      <div style="width: 100%"><iframe width="100%" height="600" frameborder="0" scrolling="no" marginheight="0" marginwidth="0" src="https://maps.google.com/maps?width=100%25&amp;height=600&amp;hl=en&amp;q=UNTL%20Economics%20Department+(My%20Business%20Name)&amp;t=&amp;z=17&amp;ie=UTF8&amp;iwloc=B&amp;output=embed"><a href="https://www.gps.ie/">gps trackers</a></iframe></div>
    </div>

  </main><!-- End #main -->

  <!-- ======= Footer ======= -->
  <footer id="footer" class="footer light-background">
    <div class="container">
      <?php include("footer.php"); ?>
    </div>
  </footer><!-- End Footer -->

    <!-- Scroll Top -->
<a href="#" id="scroll-top" class="scroll-top d-flex align-items-center justify-content-center"><i class="bi bi-arrow-up-short"></i></a>

<!-- Preloader -->
<!-- <div id="preloader"></div> -->

<!-- Vendor JS Files -->
<script src="template/assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
<script src="template/assets/vendor/php-email-form/validate.js"></script>
<script src="template/assets/vendor/aos/aos.js"></script>
<script src="template/assets/vendor/glightbox/js/glightbox.min.js"></script>

<!-- Main JS File -->
<script src="template/assets/js/main.js"></script>


<script>
document.querySelectorAll('[data-bs-toggle="collapse"]').forEach(function (element) {
    element.addEventListener('click', function () {
        const iconShow = this.querySelector('.icon-show');
        const iconClose = this.querySelector('.icon-close');
        
        if (this.classList.contains('collapsed')) {
            iconShow.style.display = 'inline'; // Show the "down" icon
            iconClose.style.display = 'none';  // Hide the "up" icon
        } else {
            iconShow.style.display = 'none';  // Hide the "down" icon
            iconClose.style.display = 'inline'; // Show the "up" icon
        }
    });
});
</script>

</body>

</html>

 