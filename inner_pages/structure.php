<?php
$lang = $_GET['lang'];
?>

<!-- Breadcrumb Start -->
<div class="container-fluid bg-primary">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-4 text-center">
            <h5 class="display-2 text-white fs-1 animated slideInDown">
            <?php echo LANG_FACMEMBER; ?>
            </h5>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb justify-content-center">
                    <?php if ($lang == "en") {
                      echo "<li class='breadcrumb-item text-white active ><a href='home-en.html'><span class='breadcrumb-item text-white active'>Home</span></a></li>";
                    } else {
                      echo "<li class='breadcrumb-item text-white active'><a href='home-pt.html'><span class='breadcrumb-item text-white active'>In&#237;cio</span></a></>";
                    } ?>
                        <li class="breadcrumb-item text-white active" aria-current="page"><?php echo LANG_FACMEMBER; ?></li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
</div>
<!-- Breadcrumb End -->

<section id="doctors" class="doctors">
  <div class="container shadow">
    <div class="row">
      <?php
      $array = $staff->viewStaffFac();
      foreach ($array as $r) {
		  $sexo=$r['sex'];
		  
        $year = substr($r['dob'], 0, 4);
        $month = getMonthPt(substr($r['dob'], 5, 2));
        $date = substr($r['dob'], 8, 2);
      ?>
        <div class="col-lg-6 p-4">
          <div class="member d-flex align-items-start">
          <div class="pic">
          <img src="media/staff/_<?php echo $r['image']; ?>" class="img-fluid rounded-circle border border-3" alt="circle">
          </div>
            <div class="member-info">
              <h4><?php echo "<a href='detail-lec-$r[hashed]-$lang.html'>$r[name]</a>"; ?></h4>
              <span>
                <?php if ($_GET['lang'] == "en") {
                  echo $r['name_en'];
                } else {
		  				if($sexo=='Masculino'){	
						  $cargo=$r['name_pt'];
					 	}
					  else{	
						  $cargo=$r['name_pt2'];
					 	}
                  echo $cargo;
                } ?>
              </span>
            </div>
          </div>
        </div>
      <?php } ?>
    </div>
  </div>
</section>

<style>
.page-header {
    background: linear-gradient(rgba(24, 29, 56, .7), rgba(24, 29, 56, .7)), url(../img/carousel-1.jpg);
    background-position: center center;
    background-repeat: no-repeat;
    background-size: cover;
}

.breadcrumb-item + .breadcrumb-item::before {
    color: rgba(255, 255, 255, .5);
}

.breadcrumb-item a:hover {
    color: var(--bs-light) !important;
}

.page-header .animated.slideInDown {
    animation-delay: .1s;
}
</style>