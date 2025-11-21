<?php
$projectsresearch = new ProjectsResearch();
$lang = $_GET['lang'];
?>

<!-- Breadcrumb Start -->
<div class="container-fluid bg-primary">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-4 text-center">
            <p><h5 class="display-2 text-white fs-1 animated slideInDown">
              Projects
            </h5></p>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb justify-content-center">
                    <?php if ($lang == "en") {
                      echo "<li class='breadcrumb-item text-white active ><a href='home-en.html'><span class='breadcrumb-item text-white active'>Home</span></a></li>";
                    } else {
                      echo "<li class='breadcrumb-item text-white active'><a href='home-pt.html'><span class='breadcrumb-item text-white active'>In&#237;cio</span></a></>";
                    } ?>
                        <li class="breadcrumb-item text-white active" aria-current="page"><?php echo LANG_PROJECTS; ?></li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
</div>
<!-- Breadcrumb End -->
<br>
<?php
if ($lang == 'pt') {
  $labeltheme = 'Tema';
  $labelano = 'Ano Pesquisa';
  $labelautor = 'Autor(s)';
  $labelarea = 'Area Pesquisa';
} else {
  $labelano = 'Research Year';
  $labeltheme = 'Theme';
  $labelautor = 'Author(s)';
  $labelarea = 'Research Field';
}
?>
<section class="inner-page">
  <div class="container shadow">
    <table id="example" class="table table-bordered table-striped">
      <thead>
        <tr>
          <th>Nu.</th>
          <th><?php echo $labeltheme ?> </th>
          <th><?php echo $labelautor ?></th>
          <th><?php echo $labelano ?></th>
          <th><?php echo $labelarea ?></th>
        </tr>
      </thead>
      <tbody>
        <?php
        $array = $projectsresearch->viewProjectsResearch();
        $no = 1;
        foreach ($array as $r) {
          $a1 = $r['author1'];
          $a2 = $r['author2'];
          $a3 = $r['author3'];
          $a4 = $r['author4'];
          if ($a1 == '') {
            $a = '';
          } else {
            $a = $a1;
          }
          if ($a2 == '') {
            $b = '';
          } else {
            $b = ', ' . $a2;
          }
          if ($a3 == '') {
            $c = '';
          } else {
            $c = ', ' . $a3;
          }
          if ($a4 == '') {
            $d = '';
          } else {
            $d = ', ' . $a4;
          }
          ?>
          <tr>
              <td><?php echo $no ?></td>
              <?php echo "<td><a href='detailprojectsresearch-$r[theme_seo]-$r[hashed]-pt.html'>$r[theme]</a></td>"?>
              <td><?php echo  $a.$b.$c.$d ?></td>
              <td><?php echo $r['research_year'] ?></td>
              <td><?php echo  $r['research_field'] ?></td>
          </tr>
        <?php
          $no++;
        }
        ?>
      </tbody>
    </table>
  </div>
</section>