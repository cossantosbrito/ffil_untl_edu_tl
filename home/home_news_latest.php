<?php
$lang = $_GET['lang'];
if ($lang == 'en') { ?>
  <div class="container">
    <div class="text-center wow fadeInUp" data-wow-delay="0.1s">
      <h6 class="section-title bg-white text-center text-primary px-3">Latest News</h6>
      <h1 class="mb-5">Latest News</h1> 
    </div>
    <div class="row g-3">
      <?php
      $language = "English";
      $array = $news->viewNewsLatest($language);
      foreach ($array as $r) {
        $year = substr($r["date_posted"], 0, 4);
        $month = getMonthPt(substr($r["date_posted"], 5, 2));
        $month2 = substr($r["date_posted"], 5, 2);
        $date = substr($r["date_posted"], 8, 2);
        $author = $r['author'];
      ?>
        <div class="col-lg-4 col-md-6 wow zoomIn" data-wow-delay="0.1s">
          <a class="position-relative d-block overflow-hidden" href="news_detail-<?php echo "$year-$month2-{$r['hashed']}-{$r['title_seo']}-$lang.html"; ?>">
            <img class="img-fluid" src="media/news/<?php echo "$year/$month2/_$r[image]"; ?>" alt="" style="object-fit: cover; width: 100%;">
            <div class="bg-white text-center position-absolute bottom-0 end-0 py-2 px-3" style="margin: 1px;">
              <h5 class="m-0"><?php echo $r['title']; ?></h5>
              <small class="text-primary"><?php echo "$author, $date de $month de $year"; ?></small>
            </div>
          </a>
        </div>
      <?php } ?>
    </div>
  </div>
<?php } else { ?>
  <div class="container">
    <div class="text-center wow fadeInUp" data-wow-delay="0.1s">
      <h6 class="section-title bg-white text-center text-primary px-3">Últimas Notícias</h6>
      <h1 class="mb-5">Últimas Notícias</h1> <!-- Judul Section -->
    </div>
    <div class="row g-3">
      <?php
      $language = "Portugues";
      $array = $news->viewNewsLatest($language);
      foreach ($array as $r) {
        $year = substr($r["date_posted"], 0, 4);
        $month = getMonthPt(substr($r["date_posted"], 5, 2));
        $month2 = substr($r["date_posted"], 5, 2);
        $date = substr($r["date_posted"], 8, 2);
        $author = $r['author'];
      ?>
        <div class="col-lg-6 col-md-12 wow zoomIn" data-wow-delay="0.1s">
          <a class="position-relative d-block overflow-hidden" href="news_detail-<?php echo "$year-$month2-{$r['hashed']}-{$r['title_seo']}-$language.html"; ?>">
            <img class="img-fluid" src="media/news/<?php echo "$year/$month2/_$r[image]"; ?>" alt="" style="object-fit: cover; width: 100%;">
            <div class="bg-white text-center position-absolute bottom-0 end-0 py-2 px-3" style="margin: 1px;">
              <h5 class="m-0"><?php echo $r['title']; ?></h5>
              <small class="text-primary"><?php echo "$author, $date de $month de $year"; ?></small>
            </div>
          </a>
        </div>
      <?php } ?>
    </div>
  </div>
<?php } ?>
