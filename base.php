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


<!-- Template Stylesheet -->
<link href="template/css/style.css" rel="stylesheet">


<div class="owl-carousel-item position-relative">
    <img class="img-fluid" src="media/banner/<?php echo $imgbaner; ?>" alt="">
    <div class="position-absolute top-0 start-0 w-100 h-100 d-flex align-items-center"
        style="background: rgba(24, 29, 56, .7);">
        <div class="container position-relative" data-aos="fade-up" data-aos-delay="100">
            <div class="row justify-content-start">
                <div class="col-sm-10 col-lg-8">
                    <h5 class="text-primary text-uppercase mb-3 animated slideInDown"><?php echo LANG_WELCOME; ?></h5>
                    <h1 class="display-3 text-white animated slideInDown"><?php echo LANG_WELCOME_SUB; ?></h1>
                </div>
            </div>
        </div>
    </div>
</div>
</div>
</div>
<!-- Carousel End -->


<!-- Service Start -->
<div class="container-xxl py-5">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-3 col-sm-6 shadow wow fadeInUp" data-wow-delay="0.1s">
                <div class="service-item text-center pt-3">
                    <div class="p-4">
                        <i class="bi bi-person fa-3x text-primary mb-4"></i>
                        <h5 class="mb-3">
                            <span data-purecounter-start="0" data-purecounter-end="" class="purecounter">
                                <?php echo $sum_lec ?>
                            </span>
                        </h5>
                        <p><?php echo LANG_LECTURER; ?></p>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-sm-6 shadow wow fadeInUp" data-wow-delay="0.3s">
                <div class="service-item text-center pt-3">
                    <div class="p-4">
                        <i class="fa fa-3x fa-home text-primary mb-4"></i>
                        <h5 class="mb-3">
                            <span data-purecounter-start="0" data-purecounter-end="" class="purecounter">
                                <?php echo $sum_adm ?>
                            </span>
                        </h5>
                        <p><?php echo LANG_ADM; ?></p>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-sm-6 shadow wow fadeInUp" data-wow-delay="0.5s">
                <div class="service-item text-center pt-3">
                    <div class="p-4">
                        <i class="bi bi-people-fill fa-3x text-primary mb-4"></i>
                        <h5 class="mb-3">
                            <span data-purecounter-start="0" data-purecounter-end="" class="purecounter">
                                <?php echo $sum_stud ?>
                            </span>
                        </h5>
                        <p><?php echo LANG_STUDENT; ?></p>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-sm-6 shadow wow fadeInUp" data-wow-delay="0.7s">
                <div class="service-item text-center pt-3">
                    <div class="p-4">
                        <i class="fa fa-3x fa-book-open text-primary mb-4"></i>
                        <h5 class="mb-3">
                            <span><?php echo $sum_grad ?></span>
                        </h5>
                        <p><?php echo LANG_ALUMNI; ?></p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Service End -->


<!-- About Start -->
<div class="container-xxl py-5">
    <div class="text-center wow fadeInUp" data-wow-delay="0.1s">
        <h1 class="mb-5"><?php echo LANG_NEWS_R ?></h1>
    </div>
    <?php include("home/home_news_headline.php"); ?>
</div>
<!-- About End -->


<!-- Categories Start -->
<div class="container-xxl py-5 category">
    <?php include("home/home_news_latest.php"); ?>
</div>
<!-- Categories Start -->


<!-- Announcements and Programs Section -->
<div class="container-xxl py-5">
    <div class="container">

        <div class="text-center wow fadeInUp" data-wow-delay="0.1s">
            <h6 class="section-title bg-white text-center text-primary px-3">Recents</h6>
        </div>
        <div class="row g-4 justify-content-center">

            <!-- Announcements Section -->
            <div class="col-lg-6 col-md-6 shadow wow fadeInUp" data-wow-delay="0.1s">
                <div class="course-item bg-light">
                    <div class="text-center wow fadeInUp" data-wow-delay="0.1s">
                        <h6 class="section-title bg-white text-center text-black px-3"><?php echo LANG_ACCOUNCE_R ?>
                        </h6>
                    </div>
                    <div class="position-relative overflow-hidden">
                        <img class="img-fluid" src="media/icon/1.png" alt="Announcement Icon">
                    </div>
                    <div class="text-center p-4 pb-0">
                        <ul class="faq-list">
                            <?php
                            $no = 1;
                            $array = $announce->viewAnnounceHome($language);
                            foreach ($array as $r) {
                                $content = html_entity_decode($r['content']);
                            ?>
                            <div class="mb-5" data-aos="fade-up" data-aos-delay="200">
                                <a data-bs-toggle="collapse" data-bs-target="#faq-list-<?php echo $no; ?>"
                                    class="collapsed d-block mb-2">
                                    <?php echo $r['title']; ?>
                                    <i class="bx bx-chevron-down icon-show"></i>
                                    <i class="bx bx-chevron-up icon-close"></i>
                                </a>
                                <div id="faq-list-<?php echo $no; ?>" class="collapse" data-parent=".faq-list">
                                    <p><?php echo "$content"; ?></p>
                                    <?php echo "<a class='btn btn-sm mt-3 text-primary' href='announce-detail-$r[title_seo]-$r[hashed]-$lang.html'>$readmore</a>"; ?>
                                </div>
                            </div>
                            <?php $no++; } ?>
                        </ul>
                    </div>
                </div>
            </div>

            <!-- Programs Section -->
            <div class="col-lg-6 col-md-6 shadow wow fadeInUp" data-wow-delay="0.3s">
                <div class="course-item bg-light">
                    <div class="text-center wow fadeInUp" data-wow-delay="0.1s">
                        <h6 class="section-title bg-white text-center text-black px-3"><?php echo LANG_PROGRAM_R ?></h6>
                    </div>
                    <div class="position-relative overflow-hidden">
                        <img class="img-fluid" src="media/icon/2.png" alt="Program Icon">
                    </div>
                    <div class="text-center p-4 pb-0">
                        <ul class="faq-list">
                            <?php
                            $no2 = 1;
                            $array = $program->viewProgram($language);
                            foreach ($array as $r) {
                                $content = html_entity_decode($r['content']);
                            ?>
                            <div class="mb-3" data-aos="fade-up" data-aos-delay="200">
                                <a data-bs-toggle="collapse" data-bs-target="#faq2-list-<?php echo $no2; ?>"
                                    class="collapsed d-block mb-2">
                                    <?php echo $r['tema']; ?>
                                    <i class="bx bx-chevron-down icon-show"></i>
                                    <i class="bx bx-chevron-up icon-close"></i>
                                </a>
                                <div id="faq2-list-<?php echo $no2; ?>" class="collapse" data-bs-parent=".faq-list">
                                    <p><?php echo "$content"; ?></p>
                                    <?php echo "<a class='btn btn-sm mt-3 text-primary' href='program-detail-$r[tema_seo]-$r[hashed]-$lang.html'>$readmore</a>"; ?>
                                </div>
                            </div>
                            <?php $no2++; } ?>
                        </ul>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>


<!-- Team Start -->
<div class="container-xxl py-5">

    <div class="text-center wow fadeInUp" data-wow-delay="0.1s">
        <h6 class="section-title bg-white text-center text-primary px-3"><?php echo LANG_FACMEMBER; ?></h6>
        <h1 class="mb-5"><?php echo LANG_FACMEMBER; ?></h1>
    </div>
    <?php include("home/home_faculty_member.php"); ?>
</div>
<!-- Team End -->


<!-- Testimonial Start -->
<div class="container-xxl py-5 wow fadeInUp" data-wow-delay="0.1s">
    <div class="container">

        <div class="text-center wow fadeInUp" data-wow-delay="0.1s">
            <h6 class="section-title bg-white text-center text-primary px-3"></h6>
            <h1 class="mb-5"><?php echo LANG_ADDRESS ?></h1>
        </div>
        <div style="width: 100%"><iframe width="100%" height="600" frameborder="0" scrolling="no" marginheight="0"
                marginwidth="0"
                src="https://maps.google.com/maps?width=100%25&amp;height=600&amp;hl=en&amp;q=UNTL%20Economics%20Department+(My%20Business%20Name)&amp;t=&amp;z=17&amp;ie=UTF8&amp;iwloc=B&amp;output=embed"><a
                    href="https://www.gps.ie/">gps trackers</a></iframe></div>
    </div>
</div>
<!-- Testimonial End -->


<!-- Footer End -->


<!-- Back to Top -->
<a href="#" class="btn btn-lg btn-primary btn-lg-square back-to-top"><i class="bi bi-arrow-up"></i></a>