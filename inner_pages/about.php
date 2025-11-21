<?php
$id = 1;
$lang = $_GET['lang'];
if ($lang == 'en') {
  $vision_en = $aboutf->viewAboutFEdit('vision_en', $id);
  $mission_en = $aboutf->viewAboutFEdit('mission_en', $id);
  $profile_en = $aboutf->viewAboutFEdit('profile_en', $id);
  $objcetive_en = $aboutf->viewAboutFEdit('objcetive_en', $id);
  $history_en = $aboutf->viewAboutFEdit('history_en', $id);
  $image = $aboutf->viewAboutFEdit('image', $id);
?>
<!-- Breadcrumb Start -->
<div class="container-fluid bg-primary">
    <div class="container py-2">
        <div class="row justify-content-center">
            <div class="col-lg-5 text-center">
                <h1 class="display-3 text-white animated slideInDown">Profile</h1>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb justify-content-center">
                        <li class="breadcrumb-item"><a class="text-white" href="home-tp.html">Home</a></li>
                        <li class="breadcrumb-item text-white active" aria-current="page">Profile Faculty</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
</div>
<!-- Breadcrumb End -->

  <!-- ======= About Section ======= -->
  <section id="about" class="about">
    <div class="container shadow-lg">

      <div class="row">
        <div class="col-xl-5 col-lg-6 d-flex justify-content-center align-items-stretch position-relative p-5">
          <img src="media/about/<?php echo "$image"; ?>" width="100%" height="260px">
        </div>

        <div class="col-xl-7 col-lg-6 d-flex flex-column align-items-stretch py-0 px-lg-5 p-5">
          <hr>
          <p><?php echo $profile_en; ?></p>
        </div>

        <div class='row'>
          <div class="col-lg-12 align-items-center p-5 shadow-lg">
            <div class="icon-box">
              <h3>Mission</h3>
              <hr>
              <p class="description"><?php echo $mission_en; ?></p>
            </div>

            <div class="icon-box">
              <h3>Vission</h3>
              <hr>
              <p class="description"><?php echo $vision_en; ?></p>
            </div>

            <div class="icon-box">
              <h3>Objective</h3>
              <hr>
              <p class="description"><?php echo $objcetive_en; ?></p>
            </div>

          </div>
        </div>
      </div>
      <hr />
      <div class="row">
        <div class="col-lg-12 align-items-center p-5">
          <div class="icon-box">
            <h3>Hist&#243;ry</h3>
            <hr>
            <p class="description"><?php echo $history_en; ?></p>
          </div>
        </div>
      </div>
      <hr />
      <div class="row">
        <?php
        include "chart.php";
        ?>
      </div>
    </div>
  </section><!-- End About Section -->
<?php
} else {
  $vision_pt = $aboutf->viewAboutFEdit('vision_pt', $id);
  $mission_pt = $aboutf->viewAboutFEdit('mission_pt', $id);
  $profile_pt = $aboutf->viewAboutFEdit('profile_pt', $id);
  $objcetive_pt = $aboutf->viewAboutFEdit('objcetive_pt', $id);
  $history_pt = $aboutf->viewAboutFEdit('history_pt', $id);
  $image = $aboutf->viewAboutFEdit('image', $id);
?>
<!-- Breadcrumb Start -->
<div class="container-fluid bg-primary">
    <div class="container py-2">
        <div class="row justify-content-center">
            <div class="col-lg-5 text-center">
                <h4 class="display-3 text-white fs-1 animated slideInDown">Perfil</h4>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb justify-content-center">
                        <li class="breadcrumb-item"><a class="text-white" href="home-tp.html">Início</a></li>
                        <li class="breadcrumb-item text-white active" aria-current="page">Perfil Faculdade</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
</div>
<!-- Breadcrumb End -->

  <!-- ======= About Section ======= -->
  <section id="about" class="about">
    <div class="container">

      <div class="row">
        <div class="col-xl-5 col-lg-6 d-flex justify-content-center align-items-stretch position-relative p-5">
          <img src="media/about/<?php echo "$image"; ?>" width="100%" height="260px">
        </div>

        <div class="col-xl-7 col-lg-6 d-flex flex-column align-items-stretch py-0 px-lg-5 p-5">
          <hr>
          <p><?php echo $profile_pt; ?></p>
        </div>

        <div class='row'>
          <div class="col-lg-12 align-items-center p-5">
            <div class="icon-box">
              <h3>Miss&#227;o</h3>
              <hr>
              <p class="description"><?php echo $mission_pt; ?></p>
            </div>

            <div class="icon-box">
              <h3>Vis&#227;o</h3>
              <hr>
              <p class="description"><?php echo $vision_pt; ?></p>
            </div>

            <div class="icon-box">
              <h3>Objetivo</h3>
              <hr>
              <p class="description"><?php echo $objcetive_pt; ?></p>
            </div>

          </div>
        </div>
      </div>
      <hr />
      <div class="row">
        <div class="col-lg-12 align-items-center p-5">
          <div class="icon-box">
            <h3>Hist&#243;ria</h3>
            <hr>
            <p class="description"><?php echo $history_pt; ?></p>
          </div>
        </div>
      </div>
      <hr />
    </div>
    <div class="row">
      <?php
      include "chart.php";
      ?>
    </div>
  </section><!-- End About Section -->

<?php }
?>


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