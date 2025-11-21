<?php
$id=1;
$lang = $_GET['lang'];
if ($lang=='en') {
  $vision_en=$aboutf->viewAboutFEdit('vision_en',$id);
?>
  <div class="row">
    <div class="col-lg-6 d-flex align-items-stretch">
      <div class="content">
        <h3>Vision of FCE</h3>
        <p><?php echo "$vision_en"; ?></p>
        <div class="text-center">
          <a href="about-en.html" class="more-btn">See More <i class="bx bx-chevron-right"></i></a>
        </div>
      </div>
    </div>
    <div class="col-lg-6 d-flex align-items-stretch">
      <div class="icon-boxes d-flex flex-column justify-content-center">
        <div class="row">
  
          <?php
          $language = "English";
          $tema=strtoupper($program->viewProgramLimit('tema',$language));
          $temaseo=$program->viewProgramLimit('temaseo',$language);
          $dateposted_p=$program->viewProgramLimit('dateposted',$language);
          $year1 = substr($dateposted_p, 0,4);
          $month1 = getMonthPt(substr($dateposted_p, 5,2));
          $date1 = substr($dateposted_p, 8,2);

          $title=strtoupper($announce->viewAnnounceLimit('title',$language));
          $titleseo=$announce->viewAnnounceLimit('titleseo',$language);
          $dateposted_a=$announce->viewAnnounceLimit('dateposted',$language);
          $year2 = substr($dateposted_a, 0,4);
          $month2 = getMonthPt(substr($dateposted_a, 5,2));
          $date2 = substr($dateposted_a, 8,2);
          ?>
          <div class="col-xl-6 d-flex align-items-stretch">
            <div class="icon-box mt-4 mt-xl-0">
              <h4>New Program</h4>
              <?php if ($tema) { 
              echo "<p><a href='program-detail-$temaseo-$hashedp-$lang.html'>$tema</a></p>
              <small>Publicar no dia $date1 de $month1 de $year1</small>";
              } else {
              echo "<span class='badge bg-danger'>No program</span>";
              } ?>
            </div>
          </div>

          <div class="col-xl-6 d-flex align-items-stretch">
            <div class="icon-box mt-4 mt-xl-0">
              <h4>New Announcement</h4>
              <?php if ($title) { 
              echo "<p><a href='announce-detail-$titleseo-$hashed-$lang.html'>$title</a></p>
              <small>Publicar no dia $date2 de $month2 de $year2</small>";
              } else {
              echo "<span class='badge bg-danger'>No announcement</span>";
              } ?>
            </div>
          </div>

        </div>
      </div><!-- End .content-->
    </div>
  </div>
<?php
 } else {
  $vision_pt=$aboutf->viewAboutFEdit('vision_pt',$id);
?>
  <div class="row">
    <div class="col-lg-6 d-flex align-items-stretch">
      <div class="content">
        <h3>Vis&#227;o</h3>
        <p><?php echo "$vision_pt"; ?></p>
        <div class="text-center">
          <a href="about-pt.html" class="more-btn">Ver Mais <i class="bx bx-chevron-right"></i></a>
        </div>
      </div>
    </div>
    <div class="col-lg-6 d-flex align-items-stretch">
      <div class="icon-boxes d-flex flex-column justify-content-center">
        <div class="row">
          <?php
          $language = "Portugues";
          $tema=strtoupper($program->viewProgramLimit('tema',$language));
          $temaseo=$program->viewProgramLimit('temaseo',$language);
		  $hashedp=$program->viewProgramLimit('hashed',$language);
          $dateposted_p=$program->viewProgramLimit('dateposted',$language);
          $year1 = substr($dateposted_p, 0,4);
          $month1 = getMonthPt(substr($dateposted_p, 5,2));
          $date1 = substr($dateposted_p, 8,2);

          $title=strtoupper($announce->viewAnnounceLimit('title',$language));
          $titleseo=$announce->viewAnnounceLimit('titleseo',$language);
          $dateposted_a=$announce->viewAnnounceLimit('dateposted',$language);
          $hashed=$announce->viewAnnounceLimit('hashed',$language);
          $year2 = substr($dateposted_a, 0,4);
          $month2 = getMonthPt(substr($dateposted_a, 5,2));
          $date2 = substr($dateposted_a, 8,2);
          ?>
          <div class="col-xl-6 d-flex align-items-stretch">
            <div class="icon-box mt-4 mt-xl-0">
              <h4>Novo Programa</h4>
              <?php if ($tema) { 
              echo "<p><a href='program-detail-$temaseo-$hashedp-$lang.html'>$tema</a></p>
              <small>Publicar no dia $date1 de $month1 de $year1</small>";
              } else {
              echo "<span class='badge bg-danger'>Nenhum programa publicado</span>";
              } ?>
            </div>
          </div>

          <div class="col-xl-6 d-flex align-items-stretch">
            <div class="icon-box mt-4 mt-xl-0">
              <h4>Novo An&#250;ncio</h4>
              <?php if ($title) { 
              echo "<p><a href='announce-detail-$titleseo-$hashed-$lang.html'>$title</a></p>
              <small>Publicar no dia $date2 de $month2 de $year2</small>";
              } else {
              echo "<span class='badge bg-danger'>Nenhum an&#250;ncio publicado</span>";
              } ?>
            </div>
          </div>
        
        </div>
      </div><!-- End .content-->
    </div>
  </div>
<?php
}
?>