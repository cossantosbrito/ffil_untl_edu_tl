<?php
$id=1;
$lang = $_GET['lang'];
if ($lang=='en') { ?>
  <div class="section-title">
    <h2>Announcements</h2>
  </div>

  <div class="faq-list">
    <ul>
    <?php
    $language = "English";
    $array=$announce->viewAnnounceHome($language);
    foreach($array as $r) { ?>
      <li data-aos="fade-up">
        <i class="bx bx-help-circle icon-help"></i> <a href="announce-detail-<?php echo $r['title_seo'].'-'.$r['hashed'].'-'.$lang;?>.html"><?php echo $r['title']; ?> </a>
      </li>
    <?php } ?>

    </ul>
  </div>
<?php } else { ?>
  <div class="section-title">
    <h2>An&#250;ncios</h2>
  </div>

  <div class="faq-list">
    <ul>
    <?php
    $language = "Portugues";
    $array=$announce->viewAnnounceHome($language);
    foreach($array as $r) { ?>
      <li data-aos="fade-up">
        <i class="bx bx-help-circle icon-help"></i> <a href="announce-detail-<?php echo $r['title_seo'].'-'.$r['hashed'].'-'.$lang;?>.html"><?php echo $r['title']; ?> </a>
      </li>
    <?php } ?>

    </ul>
  </div>
<?php } ?>