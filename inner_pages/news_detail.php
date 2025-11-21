<?php
$lang = $_GET['lang'];
$hashed = $_GET['id'];
$newsid = $news->viewNewsListEdit('id', $hashed);
$title = $news->viewNewsListEdit('title', $hashed);
$content = html_entity_decode($news->viewNewsListEdit('content', $hashed));
$author = $news->viewNewsListEdit('author', $hashed);
$dateposted = $news->viewNewsListEdit('dateposted', $hashed);
$image = $news->viewNewsListEdit('image', $hashed);
$catid = $news->viewNewsListEdit('idcat', $hashed);
$year = substr($dateposted, 0, 4);
$month = getMonthPt(substr($dateposted, 5, 2));
$month2 = substr($dateposted, 5, 2);
$date = substr($dateposted, 8, 2);
if ($lang == 'en') {
  $date = $month2 . ' ' . $date . ', ' . $year;
  $more = "More Images";
?>
<!-- Breadcrumb Start -->
<div class="container-fluid bg-primary">
    <div class="container py-2">
        <div class="row justify-content-center">
            <div class="col-lg-5 text-center">
                <h5 class="display-3 fs-1 text-white animated slideInDown">Detail</h5>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb justify-content-center">
                        <li class="breadcrumb-item"><a class="text-white" href="home-tp.html">Home</a></li>
                        <li class="breadcrumb-item text-white active" aria-current="page">detail Activities</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
</div>
<!-- Breadcrumb End -->
<?php
} else {
  $date = $date . ' de ' . $month . ' de ' . $year;
  $more = "Mais Imagens";
?>
<!-- Breadcrumb Start -->
<div class="container-fluid bg-primary">
    <div class="container py-2">
        <div class="row justify-content-center">
            <div class="col-lg-5 text-center">
                <h5 class="display-3 fs-1 text-white animated slideInDown">Detail</h5>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb justify-content-center">
                        <li class="breadcrumb-item"><a class="text-white" href="home-tp.html">Home</a></li>
                        <li class="breadcrumb-item text-white active" aria-current="page">Detail Actividades</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
</div>
<!-- Breadcrumb End -->
<?php }
?>
<br>
<!-- ======= Departments Section ======= -->
<section id="departments" class="departments">
  <div class="container shadow">
    <div class="row">
      <div class="col-lg-12 mt-4 mt-lg-0">
        <div class="tab-content">
          <div class="tab-pane active show" id="tab-1">
            <div class="row">
              <div class="col-lg-8 details order-2 order-lg-1">
                <small class="text-muted"><?php echo "$author, $date"; ?></small>
                <h2 class="mt-2"><?php echo $title; ?></h2>
                <p class="fst-italic" style="line-height: 1.5; text-align: justify;"><?php echo $content; ?></p>
              </div>
              <div class="col-lg-4 text-center order-1 order-lg-2">
                <div class="gallery-item">
                  <a href="media/news/<?php echo "$year/$month2/$image" ?>" class="galelry-lightbox">
                    <img src="media/news/<?php echo "$year/$month2/_$image" ?>" alt="" class="img-fluid">
                  </a>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>

    </div>
  </div>
</section><!-- End Departments Section -->
<hr />
<!-- ======= Gallery Section ======= -->
<section id="gallery" class="gallery">
  <div class="container shadow">

      <h5><?php echo $more; ?></h5>

    <div class="container-fluid">
      <div class="row no-gutters">
        <?php
        $array = $news->viewNewsDetailImage($newsid);
        $delay = 0; // Initialize delay counter
        foreach ($array as $r2) {
        ?>
          <div class="col-lg-3 col-md-4">
            <div class="gallery-item" data-aos="fade-up" data-aos-delay="<?php echo $delay; ?>">
              <a href="media/<?php echo "$r2[file_path]/$r2[file]"; ?>" class="galelry-lightbox">
                <img src="media/<?php echo "$r2[file_path]/_$r2[file]"; ?>" alt="" class="img-fluid">
              </a>
              <?php if ($lang == 'en') {
                echo "<p align='center'><small>$r[description_en]</small></p>";
              } else {
                echo "<p align='center'><small>$r[description_pt]</small></p>";
              } ?>
            </div>
          </div>
        <?php 
        $delay += 100; // Increase delay for each item
        } 
        ?>
      </div>
    </div>
  </div>
</section><!-- End Gallery Section -->