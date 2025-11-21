<?php
$projectsresearch = new ProjectsResearch();
  $hashed = $_GET['id'];
  $title=$publication->viewProjectsResearchEdit('title',$hashed);
  $abstract=$publication->viewProjectsResearchEdit('abstract',$hashed);
  $author=$publication->viewProjectsResearchEdit('author',$hashed);

?>
  <!-- ======= Breadcrumbs Section ======= -->
  <section class="breadcrumbs">
    <div class="container">
      <div class="d-flex justify-content-between align-items-center">
        <h2><?php echo LANG_DETAIL; ?></h2>
        <ol>
        <?php if ($lang=="en") {
          echo "<li><a href='home-en.html'>Home</a></li>";
          echo "<li><a href='program-en.html'>Publication</a></li>";
        } else { 
          echo "<li><a href='home-pt.html'>In&#237;cio</a></li>"; 
          echo "<li><a href='program-pt.html'>Publicasaun</a></li>";
        } ?>
          <li><?php echo LANG_DETAIL; ?></li>
        </ol>
      </div>

    </div>
  </section><!-- End Breadcrumbs Section -->

  <!-- ======= About Section ======= -->
  <section id="about" class="about">
    <div class="container">
      <div class="section-title">
        <h2><?php echo $title; ?></h2>
      </div>
      <div class="row">
        <!--div class="col-xl-5 col-lg-6 d-flex justify-content-center align-items-stretch position-relative">
          <img src="media/program/<?php //echo "$image"; ?>" width="100%" height="100%">
        </div-->

        <div class="col-xl-12 col-lg-6 d-flex flex-column align-items-stretch py-0 px-lg-5">
          <table border='0' width='100%'>
			<tr><td width='10%'>Publish Place</td><td width='5%' align='center'>:</td><td><?php echo "$publish_place"; ?></td></tr>
			<tr><td>Publish Year</td><td width='5%' align='center'>:</td><td><?php echo "$publish_year"; ?></td></tr>
			<tr><td>Author(s)</td><td width='5%' align='center'>:</td><td><?php echo "$author"; ?></td></tr>
			<tr><td>Link</td><td width='5%' align='center'>:</td><td><a href='<?php echo $link; ?>' target='_blank'><?php echo "$link"; ?></td></tr>
		  </table>
		  <?php //echo "<h5><small>Publish Place : </small> $publish_place</h5>"; ?>
          <?php //echo "<h5><small>Publish Year : </small> $publish_year</h5>"; ?>
          <?php //echo "<h5><small>Author : </small> $author</h5>"; ?>

        </div>
      </div>
      <hr/>
      <?php if (!empty($file)) { ?>
      <div class="row">
        <div class="col-lg-12 align-items-center">
          <object data="media/publication/<?php echo $file;?>" type="application/pdf" style="min-height:100vh;width:100%"></object>
        </div>
      </div>
    <?php } ?>
    </div>
  </section><!-- End About Section -->