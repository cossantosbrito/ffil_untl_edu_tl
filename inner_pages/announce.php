<?php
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

switch ($_GET['act']) {

  default:
    break;

  case "lang": ?> 
<!-- Breadcrumb Start -->
<div class="container-fluid bg-primary">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-4 text-center">
            <h5 class="display-2 text-white fs-1 animated slideInDown">
            <?php echo LANG_ACCOUNCE; ?>
            </h5>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb justify-content-center">
                    <?php if ($lang == "en") {
                      echo "<li class='breadcrumb-item text-white active ><a href='home-en.html'><span class='breadcrumb-item text-white active'>Home</span></a></li>";
                    } else {
                      echo "<li class='breadcrumb-item text-white active'><a href='home-pt.html'><span class='breadcrumb-item text-white active'>In&#237;cio</span></a></>";
                    } ?>
                        <li class="breadcrumb-item text-white active" aria-current="page"><?php echo LANG_ACCOUNCE; ?></li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
</div>
<!-- Breadcrumb End -->
<br>
    <!-- ======= Frequently Asked Questions Section ======= -->
<section id="faq" class="faq section-bg mb-5">
  <div class="container">
    <div class="row">
      <!-- Left side with icon -->
      <div class="col-md-4 d-flex justify-content-center align-items-center">
        <img src="media/icon/1.png" alt="Icon 1" class="img-fluid" style="max-width: 100%; height: auto;">
      </div>
      <!-- FAQ Section -->
      <div class="col-lg-8">
        <div class="faq-list">
          <ul class="list-unstyled">
            <?php
              $no = 1;
              $array = $announce->viewAnnounce($language);
              foreach ($array as $r) {
                $content = html_entity_decode($r['content']);
            ?>
              <li class="mb-3" data-aos="fade-up" data-aos-delay="200">
                <i class="bx bx-help-circle icon-help"></i> 
                <a data-bs-toggle="collapse" href="#faq-list-<?php echo $no; ?>" class="collapsed">
                  <?php echo $r['title']; ?> 
                  <i class="bx bx-chevron-down icon-show"></i>
                  <i class="bx bx-chevron-up icon-close"></i>
                </a>
                <div id="faq-list-<?php echo $no; ?>" class="collapse" data-bs-parent=".faq-list">
                  <p><?php echo $content; ?></p>
                  <a class='btn btn-info btn-sm' href='announce-detail-<?php echo $r["title_seo"]; ?>-<?php echo $r["hashed"]; ?>-<?php echo $lang; ?>.html'>
                    <?php echo $readmore; ?>
                  </a>
                </div>
              </li>
            <?php $no++; } ?>
          </ul>
        </div>
      </div>
    </div>
  </div>
</section>
<!-- End Frequently Asked Questions Section -->

<?php
  break;

case "detail":
  $hashed = $_GET['id'];
  $title = $announce->viewAnnounceEdit('title', $hashed);
  $place = $announce->viewAnnounceEdit('place', $hashed);
  $content = $announce->viewAnnounceEdit('content', $hashed);
  $dateposted = $announce->viewAnnounceEdit('dateposted', $hashed);
  $file = $announce->viewAnnounceEdit('file', $hashed);
  $year = substr($dateposted, 0, 4);
  $month_pt = getMonthPt(substr($dateposted, 5, 2));
  $month_en = getMonthEn(substr($dateposted, 5, 2));
  $date = substr($dateposted, 8, 2);

  if ($lang == "en") {
    $postdt = $month_en . ' ' . $date . ', ' . $year;
  } else {
    $postdt = $date . ' de ' . $month_pt . ' de ' . $year;
  }
?>

<!-- Breadcrumb Start -->
<div class="container-fluid bg-primary">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-4 text-center">
            <h5 class="display-2 text-white fs-1 animated slideInDown">
            <?php echo LANG_DETAIL; ?>
            </h5>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb justify-content-center">
                    <?php if ($lang == "en") {
                      echo "<li class='breadcrumb-item text-white active ><a href='home-en.html'><span class='breadcrumb-item text-white active'>Home</span></a></li>";
                    } else {
                      echo "<li class='breadcrumb-item text-white active'><a href='home-pt.html'><span class='breadcrumb-item text-white active'>In&#237;cio</span></a></>";
                    } ?>
                        <li class="breadcrumb-item text-white active" aria-current="page"><?php echo LANG_DETAIL; ?></li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
</div>
<!-- Breadcrumb End -->

<!-- ======= Detail Section ======= -->
<section id="about" class="about">
  <div class="container shadow-lg p-5 bg-white rounded">
    <div class="section-title text-center">
      <h2><?php echo $title; ?></h2>
      <p><small><?php echo "$lbl_date : $postdt"; ?></small></p>
    </div>
    <div class="row justify-content-center">
      <div class="col-lg-8">
        <object data="media/announce/<?php echo $file; ?>" type="application/pdf" class="w-100" style="min-height: 500px;">
          <p>Your browser does not support PDFs. <a href="media/announce/<?php echo $file; ?>">Download the PDF</a>.</p>
        </object>
      </div>
    </div>
  </div>
</section>
<!-- End Detail Section -->

<?php
    break;
}
?>