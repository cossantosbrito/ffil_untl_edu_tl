<?php
$lang = $_GET['lang'];
if ($lang=='en') {

?>
  <div class="section-title">
    <h2>Departments</h2>
  </div>
  <div class="row">
    <div class="col-lg-3">
      <ul class="nav nav-tabs flex-column">
      <?php
      $no = 1;
      $array=$department->viewDepartment();
      foreach($array as $r) {
      echo "<li class='nav-item'>
          <a class='nav-link active show' data-bs-toggle='tab' href='#tab-$no'>$r[name_en]</a>
        </li>";
      } ?>
      </ul>
    </div>
    <div class="col-lg-9 mt-4 mt-lg-0">
      <div class="tab-content">
      <?php
      $no = 1;
      $array=$department->viewDepartment();
      foreach($array as $r) { 
        $profile=$department->viewDepAboutEdit('profile_en',$r['id']);
        $image=$department->viewDepAboutEdit('image',$r['id']);
        ?>
        <div class="tab-pane active show" id="tab-<?php echo $no;?>">
          <div class="row">
            <div class="col-lg-8 details order-2 order-lg-1">
              <h3><?php echo "$r[name_en]"; ?></h3>
              <p class="fst-italic"><?php echo $profile; ?></p>
            </div>
            <div class="col-lg-4 text-center order-1 order-lg-2">
              <img src="media/about/<?php echo "$image";?>" alt="" class="img-fluid">
            </div>
          </div>
        </div>
      <?php } ?>
      </div>
    </div>
  </div>
<?php
} else {
?>
  <div class="section-title">
    <h2>Departamentos</h2>
  </div>
  <div class="row">
    <div class="col-lg-3">
      <ul class="nav nav-tabs flex-column">
      <?php
      $no = 1;
      $array=$department->viewDepartment();
      foreach($array as $r) {
      echo "<li class='nav-item'>
          <a class='nav-link active show' data-bs-toggle='tab' href='#tab-$no'>$r[name_pt]</a>
        </li>";
      } ?>
      </ul>
    </div>
    <div class="col-lg-9 mt-4 mt-lg-0">
      <div class="tab-content">
      <?php
      $no = 1;
      $array=$department->viewDepartment();
      foreach($array as $r) { 
        $profile=$department->viewDepAboutEdit('profile_pt',$r['id']);
        $image=$department->viewDepAboutEdit('image',$r['id']);
        ?>
        <div class="tab-pane active show" id="tab-<?php echo $no;?>">
          <div class="row">
            <div class="col-lg-8 details order-2 order-lg-1">
              <h3><?php echo "$r[name_pt]"; ?></h3>
              <p class="fst-italic"><?php echo $profile; ?></p>
            </div>
            <div class="col-lg-4 text-center order-1 order-lg-2">
              <img src="media/about/<?php echo "$image";?>" alt="" class="img-fluid">
            </div>
          </div>
        </div>
      <?php } ?>
      </div>
    </div>
  </div>
<?php
}
?>
    
