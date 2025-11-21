<?php
$infras     = new Infras();
$lang = $_GET['lang'];
?>

  <!-- Breadcrumb Start -->
<div class="container-fluid bg-primary">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-4 text-center">
            <h5 class="display-2 text-white fs-1 animated slideInDown">
            <?php echo LANG_INFRAS; ?>
            </h5>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb justify-content-center">
                    <?php if ($lang == "en") {
                      echo "<li class='breadcrumb-item text-white active ><a href='home-en.html'><span class='breadcrumb-item text-white active'>Home</span></a></li>";
                    } else {
                      echo "<li class='breadcrumb-item text-white active'><a href='home-pt.html'><span class='breadcrumb-item text-white active'>In&#237;cio</span></a></>";
                    } ?>
                        <li class="breadcrumb-item text-white active" aria-current="page"><?php echo LANG_INFRAS; ?></li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
</div>
<!-- Breadcrumb End -->
 <br>

  <!-- ======= Gallery Section ======= -->
  <section id="gallery" class="gallery">
    <div class="container">

    <div class="container-fluid">
      <div class="row no-gutters">
      <?php 
      $array=$infras->viewInfras();
      foreach($array as $r) {
      ?>
        <div class="col-lg-4 col-md-4 shadow-lg">
          <div class="gallery-item">
            <a href="media/infras/<?php echo $r['image'] ?>" class="galery-lightbox">
            <img src="media/infras/_<?php echo $r['image'] ?>" alt="" class="img-fluid">
            </a>
          <?php if ($lang=='en') { echo "<p align='center'><small>$r[description_en]</small></p>"; }
          else { echo "<p align='center'><small>$r[description_pt]</small></p>"; } ?>
          </div>
        </div>
      <?php } ?>
      </div>

    </div>
  </section><!-- End Gallery Section -->