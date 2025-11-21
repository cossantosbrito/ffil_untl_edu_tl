
<div class="container">
  <div class="section-title">
    <h2><?php echo LANG_GALLERY; ?></h2>
  </div>
</div>

<div class="container-fluid">
  <div class="row no-gutters">

  <?php 
    $array2=$news->viewNewsImageLimit();
    foreach($array2 as $r2) {
      $year = substr($r2[date_posted], 0,4);
      $month = substr($r2[date_posted], 5,2);
    ?>
    <div class="col-lg-3 col-md-4">
      <div class="gallery-item">
        <?php echo "<a href='media/news/$year/$month/$r2[image]' class='galelry-lightbox'>";
        echo "<img src='media/news/$year/$month/_$r2[image]'' alt='' class='img-fluid'>"; ?>
        </a>
      </div>
    </div>
    <?php } ?>
    
    <?php 
    $array=$infras->viewInfrasLimit();
    foreach($array as $r) {
    ?>
    <div class="col-lg-3 col-md-4">
      <div class="gallery-item">
        <a href="media/infras/<?php echo $r['image'] ?>" class="galelry-lightbox">
          <img src="media/infras/_<?php echo $r['image'] ?>" alt="" class="img-fluid">
        </a>
      </div>
    </div>
    <?php } ?>

  </div>
</div>