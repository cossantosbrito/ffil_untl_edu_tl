<?php
$cooperation = new Cooperation();
$lang = $_GET['lang'];
if ($lang == "en") {
  $period = "Period";
  $readmore = "Read More";
  $lbl_place = "Place";
  $lbl_date = "Publish Date ";
} else {
  $period = "Periodo";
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
            <?php echo LANG_COOP; ?>
            </h5>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb justify-content-center">
                    <?php if ($lang == "en") {
                      echo "<li class='breadcrumb-item text-white active ><a href='home-en.html'><span class='breadcrumb-item text-white active'>Home</span></a></li>";
                    } else {
                      echo "<li class='breadcrumb-item text-white active'><a href='home-pt.html'><span class='breadcrumb-item text-white active'>In&#237;cio</span></a></>";
                    } ?>
                        <li class="breadcrumb-item text-white active" aria-current="page"><?php echo LANG_COOP; ?></li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
</div>
<!-- Breadcrumb End -->

    <!-- ======= Frequently Asked Questions Section ======= -->
    <section>
      <div class="container">
        <div class="row">
          <div class="col-lg-12">
            <div class="row">
              <?php
              $no = 1;
              $array = $cooperation->viewCooperation();
              foreach ($array as $r) {
                if ($lang == "en") {
                  if ($r['coop_type'] == "Nacional") {
                    $cooptype = "National";
                  } else {
                    $cooptype = "International";
                  }
                } else {
                  $cooptype = $r['coop_type'];
                }
                $year1 = substr($r['start_date'], 0, 4);
                $month1_pt = getMonthPt(substr($r['start_date'], 5, 2));
                $month1_en = getMonthEn(substr($r['start_date'], 5, 2));
                $date1 = substr($r['start_date'], 8, 2);
                $year2 = substr($r['end_date'], 0, 4);
                $month2_pt = getMonthPt(substr($r['end_date'], 5, 2));
                $month2_en = getMonthEn(substr($r['end_date'], 5, 2));
                $date2 = substr($r['end_date'], 8, 2);
                $content = html_entity_decode($r['content']);
              ?>
                <div class="col-md-3 p-3">
                  <div class="card h-100">
                    <div class="card-header">
                      <img src="media/cooperation/<?php echo $r['image']; ?>" class="card-img-top img-fluid">
                    </div>
                    <div class="card-body">
                      <?php echo $r['coop_with']; ?> (<?php echo $cooptype; ?>)
                    </div>
                    <div class="card-footer" style="font-size: 10px;">
                      <?php echo "<h5><small>$period : </small>";
                      if ($lang == "en") {
                        echo "$month1_en $date1, $year1 to $month2_en $date2, $year2";
                      } else {
                        echo "$date1 de $month1_pr de $year1 at&#233; $date2 de $month2_pt de $year2";
                      }
                      echo "</h5>
					            <p>$content</p>";
                      ?>
                    </div>
                  </div>
                </div>
              <?php
              }
              ?>
            </div>
          </div>
        </ </section><!-- End Frequently Asked Questions Section -->

    <?php
    break;
}
    ?>