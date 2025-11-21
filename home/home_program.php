<?php
$id=1;
$lang = $_GET['lang'];
if ($lang=='en') { ?>
  <div class="section-title">
    <h2>Programs</h2>
  </div>

  <div class="faq-list">
    <ul>
    <?php
    $language = "English";
    $array=$program->viewProgramHome($language);
    foreach($array as $r) { ?>
      <li data-aos="fade-up">
        <i class="bx bx-help-circle icon-help"></i> <a href="#"><?php echo $r['tema']; ?> </a>
      </li>
    <?php } ?>

    </ul>
  </div>
<?php } else { ?>
  <div class="section-title">
    <h2>Programas</h2>
  </div>

  <div class="faq-list">
    <ul>
    <?php
    $language = "Portugues";
    $array=$program->viewProgramHome($language);
    foreach($array as $r) { ?>
      <li data-aos="fade-up">
        <i class="bx bx-help-circle icon-help"></i> <a href="#"><?php echo $r['tema']; ?> </a>
      </li>
    <?php } ?>

    </ul>
  </div>
<?php } ?>