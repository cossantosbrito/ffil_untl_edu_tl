<?php
$program = new Program();
$lang = $_GET['lang'];
if ($lang == "en") {
  $language = "English";
  $readmore = "Read More";
  $lbl_place = "Place";
  $lbl_date = "Date of Implementation";
  $lbl_time = "Time";
  $lbl_to   = "to";
} else {
  $language = "Portugues";
  $readmore = "Ler Mais";
  $lbl_place = "Lugar";
  $lbl_date = "Data de Implementa&#231;&#227;o";
  $lbl_time = "Horas";
  $lbl_to   = "at&#233;";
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
            <?php echo LANG_PROGRAM; ?>
            </h5>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb justify-content-center">
                    <?php if ($lang == "en") {
                      echo "<li class='breadcrumb-item text-white active ><a href='home-en.html'><span class='breadcrumb-item text-white active'>Home</span></a></li>";
                    } else {
                      echo "<li class='breadcrumb-item text-white active'><a href='home-pt.html'><span class='breadcrumb-item text-white active'>In&#237;cio</span></a></>";
                    } ?>
                        <li class="breadcrumb-item text-white active" aria-current="page"><?php echo LANG_PROGRAM; ?></li>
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
    <!-- Search Bar Start -->
    <div class="row mb-4">
      <div class="col-lg-12 text-center">
        <input type="text" id="faqSearch" class="form-control" placeholder="Search program..." onkeyup="searchFAQ()">
      </div>
    </div>
    <!-- Search Bar End -->

    <div class="row">
      <!-- Image Icon -->
      <div class="col-md-4 d-flex justify-content-center align-items-center mb-4">
        <img src="media/icon/2.png" alt="Icon 2" class="img-fluid" style="max-width: 100%; height: auto;">
      </div>
      
      <!-- FAQ Section -->
      <div class="col-lg-8">
        <div class="faq-list">
          <ul id="faqList" class="list-unstyled">
            <?php
              $no = 1;
              $array = $program->viewProgram($language);
              foreach ($array as $r) {
                $content = html_entity_decode($r['content']);
            ?>
              <li class="mb-3 faq-item" data-aos="fade-up" data-aos-delay="200">
                <i class="bx bx-help-circle icon-help"></i> 
                <a data-bs-toggle="collapse" href="#faq-list-<?php echo $no; ?>" class="collapsed faq-link">
                  <?php echo $r['tema']; ?> 
                  <i class="bx bx-chevron-down icon-show"></i>
                  <i class="bx bx-chevron-up icon-close"></i>
                </a>
                <div id="faq-list-<?php echo $no; ?>" class="collapse" data-bs-parent=".faq-list">
                  <p><?php echo $content; ?></p>
                  <a class='btn btn-info btn-sm' href='program-detail-<?php echo $r["tema_seo"]; ?>-<?php echo $r["hashed"]; ?>-<?php echo $lang; ?>.html'>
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
    $tema = $program->viewProgramEdit('tema', $hashed);
    $place = $program->viewProgramEdit('place', $hashed);
    $startdate = $program->viewProgramEdit('startdate', $hashed);
    $enddate = $program->viewProgramEdit('enddate', $hashed);
    $starttime = $program->viewProgramEdit('starttime', $hashed);
    $endtime = $program->viewProgramEdit('endtime', $hashed);
    $image = $program->viewProgramEdit('image', $hashed);
    $file = $program->viewProgramEdit('file', $hashed);
    $year1 = substr($startdate, 0, 4);
    $month1_pt = getMonthPt(substr($startdate, 5, 2));
    $month1_en = getMonthEn(substr($startdate, 5, 2));
    $date1 = substr($startdate, 8, 2);
    $year2 = substr($enddate, 0, 4);
    $month2_pt = getMonthPt(substr($enddate, 5, 2));
    $month2_en = getMonthEn(substr($enddate, 5, 2));
    $date2 = substr($enddate, 8, 2);
    if ($lang == "en") {
      $startdt = $month1_en . ' ' . $date1 . ', ' . $year1;
      $enddt = $month2_en . ' ' . $date2 . ', ' . $year2;
    } else {
      $startdt = $date1 . ' de ' . $month1_pt . ' de ' . $year1;
      $enddt = $date2 . ' de ' . $month2_pt . ' de ' . $year2;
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

    <!-- ======= About Section ======= -->
    <section id="about" class="about">
      <div class="container">

          <h2><?php echo $tema; ?></h2>

        <div class="row">
          <?php
          if ($image != null) {
            echo "
        <div class='col-xl-5 col-lg-6 d-flex justify-content-center align-items-stretch position-relative'>
          <img src='media/program/" . $image . "' width='90%' height='70%'>
        </div>
        ";
          }
          ?>

          <div class="col-xl-7 col-lg-6 d-flex flex-column align-items-stretch py-0 px-lg-5">
            <?php echo "<h5><small>$lbl_place : </small> $place</h5>"; ?>
            <?php
            echo "<h5><small>$lbl_date : </small> $startdt";
            if ($startdate <> $enddate) {
              echo " $lbl_to $enddt";
            }
            echo "</h5>";
            echo "<h5><small>$lbl_time : </small>";
            if (!empty($starttime)) {
              echo "$starttime HTL";
              if ($starttime <> $endtime) {
                echo " $lbl_to $endtime HTL";
              }
            } else {
              echo "<i>None</i>";
            }
            echo "</h5>"; ?>

          </div>
        </div>
        <hr />
        <?php if (!empty($file)) { ?>
          <div class="row">
            <div class="col-lg-12 align-items-center">
              <object data="media/program/<?php echo $file; ?>" type="application/pdf" style="min-height:100vh;width:100%"></object>
            </div>
          </div>
        <?php } ?>
      </div>
    </section><!-- End About Section -->
<?php
    break;
}
?>


<script>
  // Search function for FAQ
  function searchFAQ() {
    var input, filter, ul, li, a, i, txtValue;
    input = document.getElementById("faqSearch");
    filter = input.value.toLowerCase();
    ul = document.getElementById("faqList");
    li = ul.getElementsByTagName("li");

    for (i = 0; i < li.length; i++) {
      a = li[i].getElementsByClassName("faq-link")[0];
      txtValue = a.textContent || a.innerText;
      if (txtValue.toLowerCase().indexOf(filter) > -1) {
        li[i].style.display = "";
      } else {
        li[i].style.display = "none";
      }
    }
  }

  // Highlight active FAQ item
  var faqItems = document.querySelectorAll('.faq-item');
  faqItems.forEach(item => {
    item.addEventListener('show.bs.collapse', function () {
      faqItems.forEach(el => el.classList.remove('active'));
      item.classList.add('active');
    });
  });
</script>