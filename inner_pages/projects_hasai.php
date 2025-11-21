<?php
$projectsresearch = new ProjectsResearch();
$projects = new Projects();
$lang = $_GET['lang'];
switch($_GET['act']){
default:
?>

  <!-- ======= Breadcrumbs Section ======= -->
  <section class="breadcrumbs">
    <div class="container">
      <div class="d-flex justify-content-between align-items-center">
        <h2><?php echo LANG_PROJECTS; ?></h2>
        <ol>
        <?php if ($lang=="en") {
          echo "<li><a href='home-en.html'>Home</a></li>";
        } else { echo "<li><a href='home-pt.html'>In&#237;cio</a></li>"; } ?>
          <li><?php echo LANG_PROJECTS; ?></li>
        </ol>
      </div>

    </div>
  </section><!-- End Breadcrumbs Section -->

  <!-- ======= Frequently Asked Questions Section ======= -->
  <section id="faq" class="faq section-bg">
    <div class="container-fluid">
      <div class="row">
        <div class="col-lg-12">
        <div class="faq-list">
            <ul>
				<!--national publication -->
              <li data-aos="fade-up" data-aos-delay="200">
              <i class="bx bx-help-circle icon-help"></i> <a data-bs-toggle="collapse" data-bs-target="#faq-list-1" class="collapsed">Projects <i class="bx bx-chevron-down icon-show"></i><i class="bx bx-chevron-up icon-close"></i></a>
              <div id="faq-list-1" class="collapse" data-bs-parent=".faq-list">
                <p><?php echo ""; ?></p>
				<table class="table table-bordered table-striped">
					<!--tr><th>Nu.</th><th>Title</th><th>Place</th><th>Year</th><th>Author</th></tr-->
		<div class='row'>
		<?php
          $array=$projects->viewProjects();
		  $no=1;
          foreach($array as $r) {
            ?>
			<div class='col-lg-3'>
				<img src="media/projects_research/<?php echo $r['image'];?>">
			</div>
			<div class='col-lg-9'>
				<h5><?php echo $r['title_pt'];?></h5>
				<p><?php echo $r['content_pt'];?></p>
			</div>
		<?php
          }
		  ?>
		  </div>

					</table>
			  </div>
            </li>
			
			<!--international publication -->
              <li data-aos="fade-up" data-aos-delay="200">
              <i class="bx bx-help-circle icon-help"></i> <a data-bs-toggle="collapse" data-bs-target="#faq-list-2" class="collapsed">Research <i class="bx bx-chevron-down icon-show"></i><i class="bx bx-chevron-up icon-close"></i></a>
              <div id="faq-list-2" class="collapse" data-bs-parent=".faq-list">
                <p><?php echo ""; ?></p>
				<table class="table table-bordered table-striped">
					<?php
						  $array=$projectsresearch->viewProjectsResearch();
						  $no=1;
						  foreach($array as $r) {
							echo "<tr>
							  <td><a class='public' href='detailresearch-$r[title_seo]-$r[hashed]-$lang.html'>$r[theme]</a>
							  <p></p>
							  <div class='block'>
								  $r[author] 
								</div>
							  </td>
							</tr>";
							$no++;
						  }
						  ?>

					</table>
			  </div>
            </li>

            </ul>
          </div>
        </div>
      </div>
    </div>
  </section><!-- End Frequently Asked Questions Section -->
<?php
break;

case "detail":
  $hashed = $_GET['id'];
  $title=$publication->viewPublicationEdit('title',$hashed);
  $abstract=$publication->viewPublicationEdit('abstract',$hashed);
  $publish_place=$publication->viewPublicationEdit('publish_place',$hashed);
  $publish_year=$publication->viewPublicationEdit('publish_year',$hashed);
  $author=$publication->viewPublicationEdit('author',$hashed);
  
  $file=$publication->viewPublicationEdit('file',$hashed);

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
        <h2><?php echo $tema; ?></h2>
      </div>
      <div class="row">
        <div class="col-xl-5 col-lg-6 d-flex justify-content-center align-items-stretch position-relative">
          <img src="media/program/<?php echo "$image"; ?>" width="100%" height="100%">
        </div>

        <div class="col-xl-7 col-lg-6 d-flex flex-column align-items-stretch py-0 px-lg-5">
          <?php echo "<h5><small>$lbl_place : </small> $place</h5>"; ?>
          <?php 
            echo "<h5><small>$lbl_date : </small> $startdt"; 
            if ($startdate<>$enddate){ echo " $lbl_to $enddt";
              }
          echo "</h5>";
          echo "<h5><small>$lbl_time : </small>"; 
            if (!empty($starttime)) { echo "$starttime HTL";
                if ($starttime<>$endtime) { echo " $lbl_to $endtime HTL"; }
              } else { echo "<i>None</i>"; }
          echo "</h5>"; ?>

        </div>
      </div>
      <hr/>
      <?php if (!empty($file)) { ?>
      <div class="row">
        <div class="col-lg-12 align-items-center">
          <object data="media/program/<?php echo $file;?>" type="application/pdf" style="min-height:100vh;width:100%"></object>
        </div>
      </div>
    <?php } ?>
    </div>
  </section><!-- End About Section -->
<?php
break;
}
?>
