<?php
$legaldoc = new Legaldoc();
$lang = $_GET['lang'];
?>

  <!-- Breadcrumb Start -->
  <div class="container-fluid bg-primary">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-4 text-center">
            <h5 class="display-2 text-white fs-1 animated slideInDown">
            <?php echo LANG_LEGAL; ?>
            </h5>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb justify-content-center">
                    <?php if ($lang == "en") {
                      echo "<li class='breadcrumb-item text-white active ><a href='home-en.html'><span class='breadcrumb-item text-white active'>Home</span></a></li>";
                    } else {
                      echo "<li class='breadcrumb-item text-white active'><a href='home-pt.html'><span class='breadcrumb-item text-white active'>In&#237;cio</span></a></>";
                    } ?>
                        <li class="breadcrumb-item text-white active" aria-current="page"><?php echo LANG_LEGAL; ?></li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
</div>
<!-- Breadcrumb End -->


<section class="container">
  <div class="row">
    <?php
    $no = 1;
    $array = $legaldoc->viewLegaldoc();
    foreach ($array as $r) {
      $content = html_entity_decode($r['content']);
     
      $delay = $no * 0.2; 
    ?>
      <div class="col-md-3 p-3">
        <div class="card text-center h-100 animate-card" style="animation-delay: <?php echo $delay; ?>s;">
          <div class="card-body shadow-lg">
            <i class="bi bi-filetype-pdf" style="font-size: 50px;"></i>
            <div class="card-title">
              <?php echo $r['title']; ?>
            </div>
          </div>
          <div class="card-footer">
            <?php echo "<a style='background-color:#ed7d31; color:white;' class='btn btn-sm' href='download-$r[title_seo]-$r[hashed]-$lang.html' target=''>Download</a>"; ?>
          </div>
        </div>
      </div>
    <?php $no++;
    } ?>
  </div>
</section>

<style>

.animate-card {
  animation: fadeInUp 0.8s ease forwards;
  opacity: 0;
}

@keyframes fadeInUp {
  from {
    opacity: 0;
    transform: translateY(30px);
  }
  to {
    opacity: 1;
    transform: translateY(0);
  }
}
</style>
