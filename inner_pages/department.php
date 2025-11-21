<?php
$lecturer  = new Staff() ;
$alumni    = new Alumni();
$student   = new Student();

$lang = $_GET['lang'];
$id   = $_GET['id'];
$image = $department->viewDepAboutEdit('image', $id);
$name_pt = $department->viewDepartmentEdit('name_pt', $id);
$vision_pt = $department->viewDepAboutEdit('vision_pt', $id);
$mission_pt = $department->viewDepAboutEdit('mission_pt', $id);
$profile_pt = $department->viewDepAboutEdit('profile_pt', $id);
$objcetive_pt = $department->viewDepAboutEdit('objcetive_pt', $id);
$history_pt = $department->viewDepAboutEdit('history_pt', $id);

$name_en = $department->viewDepartmentEdit('name_en', $id);
$vision_en = $department->viewDepAboutEdit('vision_en', $id);
$mission_en = $department->viewDepAboutEdit('mission_en', $id);
$profile_en = $department->viewDepAboutEdit('profile_en', $id);
$objcetive_en = $department->viewDepAboutEdit('objcetive_en', $id);
$history_en = $department->viewDepAboutEdit('history_en', $id);

$email = $department->viewDepContactEdit('email', $id);
$phone = $department->viewDepContactEdit('phone', $id);
$address = $department->viewDepContactEdit('address', $id);
$file = $department->viewDepStructureEdit('file', $id);

$sum_stud = $student->viewStudentDepSum('total', $id);
$sum_alumni = $alumni->viewAlumniDepSum('total', $id);
$sum_lec    = $lecturer->viewLecDepCount('total',$id);


switch ($_GET['act']) {

  default:
    break;

  case "id": ?>
    <!-- Breadcrumb Start -->
<div class="container-fluid bg-primary">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-4 text-center">
            <h5 class="display-2 text-white fs-1 animated slideInDown">
            <?php echo LANG_DEP; ?>
            </h5>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb justify-content-center">
                    <?php if ($lang == "en") {
                      echo "<li class='breadcrumb-item text-white active ><a href='home-en.html'><span class='breadcrumb-item text-white active'>Home</span></a></li>";
                    } else {
                      echo "<li class='breadcrumb-item text-white active'><a href='home-pt.html'><span class='breadcrumb-item text-white active'>In&#237;cio</span></a></>";
                    } ?>
                        <li class="breadcrumb-item text-white active" aria-current="page"><?php echo LANG_DEP; ?></li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
</div>
<!-- Breadcrumb End -->
<br>
    <!-- ======= About Section ======= -->
    <section id="about" class="about">
      <div class="container shadow-lg">

        <div class="row">
          <div class="col-xl-5 col-lg-6 d-flex justify-content-center align-items-stretch position-relative p-5">
            <img src="media/about/<?php echo "$image"; ?>" width="100%" height="260px">
          </div>

          <div class="col-xl-7 col-lg-6 d-flex flex-column align-items-stretch py-0 px-lg-5">
            <?php if ($lang == "en") {
              echo "<h3>$name_en</h3>
          <p><small>email:</small> $email, <small>phone:</small> $phone, <small>address:</small> $address</p>";
            } else {
              echo "<h3>$name_pt</h3>
          <p><small>email:</small> $email, <small>telemovel:</small> $phone, <small>endere&#231;o:</small> $address</p>";
            } ?>

            <div class="icon-box">
              <div class="icon"><i class="bx bx-fingerprint"></i></div>
              <?php if ($lang == "en") {
                echo "<h4 class='title'>Profile</h4>
            <p class='description'>$profile_en</p>";
              } else {
                echo "<h4 class='title'>Perfil</h4>
            <p class='description'>$profile_pt</p>";
              } ?>
            </div>

            <div class="icon-box">
              <div class="icon"><i class="bi bi-award-fill"></i></div>
              <?php if ($lang == "en") {
                echo "<h4 class='title'>Mission</h4>
            <p class='description'>$mission_en</p>";
              } else {
                echo "<h4 class='title'>Miss&#227;o</h4>
            <p class='description'>$mission_pt</p>";
              } ?>
            </div>

            <div class="icon-box">
              <div class="icon"><i class="bi bi-award-fill"></i></div>
              <?php if ($lang == "en") {
                echo "<h4 class='title'>Vision</h4>
            <p class='description'>$vision_en</p>";
              } else {
                echo "<h4 class='title'>Vis&#227;o</h4>
            <p class='description'>$vision_pt</p>";
              } ?>
            </div>


            <div class="icon-box">
              <div class="icon"><i class="bi bi-bullseye"></i></div>
              <?php if ($lang == "en") {
                echo "<h4 class='title'>Objective</h4>
            <p class='description'>$objcetive_en</p>";
              } else {
                echo "<h4 class='title'>Objetivo</h4>
            <p class='description'>$objcetive_pt</p>";
              } ?>
            </div>

          </div>
        </div>
        <hr />
        <div class="row m-4">
          <div class="col-lg-4 align-items-center">
            <div class="icon-box">
              <div class="icon"><i class="bi fa-3x bi-person"></i></div>
              <h4 class="title"><br><a href="department-lecturer-<?php echo "$id-$lang"; ?>.html"><?php echo LANG_LECTURER; ?></a><br>
                <span data-purecounter-start="0" data-purecounter-end="<?php echo $sum_lec ?>" class="purecounter">0</span>
              </h4>
            </div>
          </div>


          <div class="col-lg-4 align-items-center">
            <div class="icon-box">
              <div class="icon"><i class="bi fa-3x bi-people-fill"></i></div>
              <h4 class="title"><br><a href="department-student-<?php echo "$id-$lang"; ?>.html"><?php echo LANG_STUDENT; ?></a><br>
                <span data-purecounter-start="0" data-purecounter-end="<?php echo $sum_stud ?>" class="purecounter">0</span>
              </h4>
            </div>
          </div>

          <div class="col-lg-4 align-items-center">
            <div class="icon-box">
              <div class="icon"><i class="fa fa-3x fa-book-open"></i></div>
              <h4 class="title"><br><a href="department-alumni-<?php echo "$id-$lang"; ?>.html"><?php echo LANG_ALUMNI; ?></a><br>
                <span data-purecounter-start="0" data-purecounter-end="<?php echo $sum_alumni ?>" class="purecounter">0</span>
              </h4>
            </div>
          </div>

        </div>
        <!--end row-->
        <hr />
        <div class="row m-4">
          <div class="col-lg-12 align-items-center">
            <h4 class="title"><a href=""><?php echo LANG_HIST; ?></a></h4>
            <?php if ($lang == "en") {
              echo "<p>$history_en</p>";
            } else {
              echo "<p>$history_pt</p>";
            } ?>
          </div>
        </div>
        <!--end row-->
      </div>
    </section><!-- End About Section -->

  <?php
    break;

  case "lecturer": ?>

    <!-- ======= Breadcrumbs Section ======= -->
    <section class="breadcrumbs">
      <div class="container">
        <div class="d-flex justify-content-between align-items-center">
          <?php if ($lang == "en") {
            echo "<h2>$name_en</h2>";
            echo "<ol>";
            echo "<li><a href='home-en.html'>Home</a></li>";
            echo "<li><a href='department-id-$id-en.html'>$name_en</a></li>";
          } else {
            echo "<h2>$name_pt</h2>";
            echo "<ol>";
            echo "<li><a href='home-pt.html'>In&#237;cio</a></li>";
            echo "<li><a href='department-id-$id-pt.html'>$name_pt</a></li>";
          } ?>
          <li><?php echo LANG_LECTURER; ?></li>
          </ol>
        </div>

      </div>
    </section><!-- End Breadcrumbs Section -->

    <section id="doctors" class="doctors">
      <div class="container">
        <div class="row">
          <?php
          $array = $staff->viewStaffLecDep(8, $id);
          foreach ($array as $r) {
            $year = substr($r['dob'], 0, 4);
            $month = getMonthPt(substr($r['dob'], 5, 2));
            $date = substr($r['dob'], 8, 2);
          ?>
            <div class="col-lg-6 p-4">
              <div class="member d-flex align-items-start">
                <div class="pic"><img src="media/staff/_<?php echo $r['image']; ?>" class="img-fluid" alt=""></div>
                <div class="member-info">
                  <h4><?php echo $r['name']; ?></h4>
                  <span>
                    <?php if ($_GET['lang'] == "en") {
                      echo $r['name_en'];
                    } else {
                      echo $r['name_pt'];
                    } ?>
                  </span>
                  <?php if ($lang == "en") {
                    echo "<p><small>Place and date of birth: </small><br/>$r[pob], $date de $month de $year</p>";
                  } else {
                    echo "<p><small>Lugar e data do nacimento:</small><br/>$r[pob], $date de $month de $year</p>";
                  } ?>
                </div>
              </div>
            </div>
          <?php } ?>
        </div>
      </div>
    </section>
  <?php
    break;

  case "student": ?>

    <!-- ======= Breadcrumbs Section ======= -->
    <section class="breadcrumbs">
      <div class="container">
        <div class="d-flex justify-content-between align-items-center">
          <?php if ($lang == "en") {
            echo "<h2>$name_en Student</h2>";
            echo "<ol>";
            echo "<li><a href='home-en.html'>Home</a></li>";
            echo "<li><a href='department-id-$id-en.html'>$name_en</a></li>";
          } else {
            echo "<h2>Estudantes de $name_pt</h2>";
            echo "<ol>";
            echo "<li><a href='home-pt.html'>In&#237;cio</a></li>";
            echo "<li><a href='department-id-$id-pt.html'>$name_pt</a></li>";
          } ?>
          <li><?php echo LANG_STUDENT; ?></li>
          </ol>
        </div>
      </div>
    </section><!-- End Breadcrumbs Section -->

    <section class="inner-page">
      <div class="container">
        <table class="table table-bordered table-striped">
          <?php if ($lang == "en") {
            echo "<tr><th>Year</th><th>Male</th><th>Female</th><th>Total</th></tr>";
          } else {
            echo "<tr><th>Ano</th><th>Masculino</th><th>Feminino</th><th>Total</th></tr>";
          }
          $array = $student->viewStudentDep($id);
          foreach ($array as $r) {
            echo "<tr>
              <td>$r[period]</td>
              <td>$r[male]</td>
              <td>$r[female]</td>
              <td>$r[total]</td>
            </tr>";
          }
          $total = $student->viewStudentDepSum('total', $id);
          $totmale = $student->viewStudentDepSum('totmale', $id);
          $totfemale = $student->viewStudentDepSum('totfemale', $id);
          echo "<tr><th>TOTAL</th><th>$totmale</th><th>$totfemale</th><th>$total</th></tr>";
          ?>
        </table>
      </div>
    </section>
  <?php
    break;

  case "alumni": ?>
    <!-- ======= Breadcrumbs Section ======= -->
    <section class="breadcrumbs">
      <div class="container">
        <div class="d-flex justify-content-between align-items-center">
          <?php if ($lang == "en") {
            echo "<h2>$name_en Alumni</h2>";
            echo "<ol>";
            echo "<li><a href='home-en.html'>Home</a></li>";
            echo "<li><a href='department-id-$id-en.html'>$name_en</a></li>";
          } else {
            echo "<h2>Alumni de $name_pt</h2>";
            echo "<ol>";
            echo "<li><a href='home-pt.html'>In&#237;cio</a></li>";
            echo "<li><a href='department-id-$id-pt.html'>$name_pt</a></li>";
          } ?>
          <li><?php echo LANG_STUDENT; ?></li>
          </ol>
        </div>
      </div>
    </section><!-- End Breadcrumbs Section -->

    <section class="inner-page">
      <div class="container">
        <table class="table table-bordered table-striped">
          <?php if ($lang == "en") {
            echo "<tr><th>Year</th><th>Male</th><th>Female</th><th>Total</th></tr>";
          } else {
            echo "<tr><th>Ano</th><th>Masculino</th><th>Feminino</th><th>Total</th></tr>";
          }
          $array = $alumni->viewAlumniDep($id);
          foreach ($array as $r) {
            echo "<tr>
              <td>$r[period]</td>
              <td>$r[male]</td>
              <td>$r[female]</td>
              <td>$r[total]</td>
            </tr>";
          }
          $total = $alumni->viewAlumniDepSum('total', $id);
          $totmale = $alumni->viewAlumniDepSum('totmale', $id);
          $totfemale = $alumni->viewAlumniDepSum('totfemale', $id);
          echo "<tr><th>TOTAL</th><th>$totmale</th><th>$totfemale</th><th>$total</th></tr>";
          ?>
        </table>
      </div>
    </section>
<?php
    break;
}
?>