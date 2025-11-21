<?php
$alumni    = new Alumni();
$lang = $_GET['lang'];
?>


<!-- Breadcrumb Start -->
<div class="container-fluid bg-primary">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-4 text-center">
            <h5 class="display-2 text-white fs-1 animated slideInDown">
            <?php echo LANG_ALUMNI; ?>
            </h5>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb justify-content-center">
                    <?php if ($lang == "en") {
                      echo "<li class='breadcrumb-item text-white active ><a href='home-en.html'><span class='breadcrumb-item text-white active'>Home</span></a></li>";
                    } else {
                      echo "<li class='breadcrumb-item text-white active'><a href='home-pt.html'><span class='breadcrumb-item text-white active'>In&#237;cio</span></a></>";
                    } ?>
                        <li class="breadcrumb-item text-white active" aria-current="page"><?php echo LANG_ALUMNI; ?></li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
</div>
<!-- Breadcrumb End -->
<br>

<section class="inner-page">
  <div class="container shadow">
    <table class="table table-bordered table-striped">
      <?php
      if ($lang == "en") {
        echo "<tr><th>Year</th><th>Male</th><th>Female</th><th>Total</th></tr>";
      } else {
        echo "<tr><th>Ano</th><th>Masculino</th><th>Feminino</th><th>Total</th></tr>";
      }
      $arraydep = $department->viewDepartment();
      foreach ($arraydep as $rdep) {
        if ($lang == "en") {
          echo "<tr><th colspan='4' style='background-color: wheat;'>$rdep[name_en]</th></tr>";
        } else {
          echo "<tr><th colspan='4' style='background-color: wheat;'>$rdep[name_pt]</th></tr>";
        }

        $array = $alumni->viewAlumniDep($rdep['id']);
        foreach ($array as $r) {
          echo "<tr>
              <td>$r[period]</td>
              <td>$r[male]</td>
              <td>$r[female]</td>
              <td>$r[total]</td>
            </tr>";
        }
        $total = $alumni->viewAlumniDepSum('total', $rdep['id']);
        $totmale = $alumni->viewAlumniDepSum('totmale', $rdep['id']);
        $totfemale = $alumni->viewAlumniDepSum('totfemale', $rdep['id']);
        echo "<tr><th>Total</th><th>$totmale</th><th>$totfemale</th><th>$total</th></tr>";
      }
      // $total2=$alumni->viewAlumniSum('total');
      // $totmale2=$alumni->viewAlumniSum('totmale');
      // $totfemale2=$alumni->viewAlumniSum('totfemale');
      // echo "<tr><th>TOTAL</th><th>$totmale2</th><th>$totfemale2</th><th>$total2</th></tr>";
      ?>

    </table>
  </div>
</section>