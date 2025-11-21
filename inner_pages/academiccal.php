<?php 
$lang = $_GET['lang'];
$academiccal = new AcademicCal();
$title=$academiccal->viewAcademicCalEdit('title');
$file=$academiccal->viewAcademicCalEdit('file');
?>

  <!-- Breadcrumb Start -->
<div class="container-fluid bg-primary">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-4 text-center">
            <h5 class="display-2 text-white fs-1 animated slideInDown">
            Calendario
            </h5>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb justify-content-center">
                    <?php if ($lang == "en") {
                      echo "<li class='breadcrumb-item text-white active ><a href='home-en.html'><span class='breadcrumb-item text-white active'>Home</span></a></li>";
                    } else {
                      echo "<li class='breadcrumb-item text-white active'><a href='home-pt.html'><span class='breadcrumb-item text-white active'>In&#237;cio</span></a></>";
                    } ?>
                        <li class="breadcrumb-item text-white active" aria-current="page"><?php echo LANG_CAL; ?></li>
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
      <?php
      if ($file) {
        echo '<object data="media/academiccal/<?php echo $file;?>" type="application/pdf" style="min-height:100vh;width:100%"></object>';
      }else{
        if ($lang = 'en') {
          echo 'No Document Found!';
        }else{
          echo '"Documento não encontrado';
        }
      }
      ?>
    </div>
  </section>