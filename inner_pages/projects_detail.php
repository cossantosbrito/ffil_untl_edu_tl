<?php
$projectsresearch = new ProjectsResearch();
  $hashed=$_GET['id'];
	$projectsid=$projectsresearch->viewProjectsResearchEdit('id',$hashed);
	$tema=$projectsresearch->viewProjectsResearchEdit('theme',$hashed);
	$tema1=strtoupper($projectsresearch->viewProjectsResearchEdit('theme',$hashed));
	$temaseo=$projectsresearch->viewProjectsResearchEdit('themeseo',$hashed);
	$abstract=html_entity_decode($projectsresearch->viewProjectsResearchEdit('abstract',$hashed));
	$anopesquisa=$projectsresearch->viewProjectsResearchEdit('research_year',$hashed);
	$areapesquisa=$projectsresearch->viewProjectsResearchEdit('research_field',$hashed);
	$autor1=$projectsresearch->viewProjectsResearchEdit('author1',$hashed);
	$autor2=$projectsresearch->viewProjectsResearchEdit('author2',$hashed);
	$autor3=$projectsresearch->viewProjectsResearchEdit('author3',$hashed);
	$autor4=$projectsresearch->viewProjectsResearchEdit('author4',$hashed);
	$ispublish=$projectsresearch->viewProjectsResearchEdit('ispublish',$hashed);
	$isactive=$projectsresearch->viewProjectsResearchEdit('isactive',$hashed);
	$userid=$projectsresearch->viewProjectsResearchEdit('userid',$hashed);
	$file=$projectsresearch->viewProjectsResearchEdit('file',$hashed);
$lang=$_GET['lang'];
	if($lang=='pt'){
	$det='Projeto e Pesquisa';
}
else{$det='Projects and Research';}
		$a1=$autor1;
		$a2=$autor2;
		$a3=$autor3;
		$a4=$autor4;
			if($a1==''){$a='';}else{$a=$a1;}
			if($a2==''){$b='';}else{$b=', '. $a2;}
			if($a3==''){$c='';}else{$c=', '. $a3;}
			if($a4==''){$d='';}else{$d=', '. $a4;}
?>

  <!-- Breadcrumb Start -->
<div class="container-fluid bg-primary">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-4 text-center">
            <h5 class="display-2 text-white fs-1 animated slideInDown">
            <?php echo LANG_DETAIL; ?>
            </h5>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb justify-content-center">
                    <?php if ($lang == "en") {
                      echo "<li class='breadcrumb-item text-white active ><a href='home-en.html'><span class='breadcrumb-item text-white active'>Home</span></a></li>";
                    } else {
                      echo "<li class='breadcrumb-item text-white active'><a href='home-pt.html'><span class='breadcrumb-item text-white active'>In&#237;cio</span></a></>";
                    } ?>
                        <li class="breadcrumb-item text-white active" aria-current="page"><?php echo LANG_DETAIL; ?></li>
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
    <div class="container">

        <h2><?php echo $tema; ?></h2>

      <div class="row">
        <!--div class="col-xl-5 col-lg-6 d-flex justify-content-center align-items-stretch position-relative">
          <img src="media/program/<?php //echo "$image"; ?>" width="100%" height="100%">
        </div-->
<?php
				
if($lang=='pt'){
	$labelano='Ano Pesquisa';
	$labelautor='Autor(s)';
	$labelarea='Area Pesquisa';
}
else{$labelano='Research Year';
	$labelautor='Author(s)';
	$labelarea='Research Field';
}
?>
        <div class="col-xl-12 col-lg-6 d-flex flex-column align-items-stretch py-0 px-lg-5">
          <table border='0' width='100%'>
			<tr><td width='10%'><?php echo"$labelano";?></td><td width='5%' align='center'>:</td><td><?php echo "$anopesquisa"; ?></td></tr>
			<tr><td><?php echo"$labelautor";?></td><td width='5%' align='center'>:</td><td><?php echo "$a$b$c$d"; ?></td></tr>
			<tr><td><?php echo"$labelarea";?></td><td width='5%' align='center'>:</td><td><?php echo "$areapesquisa"; ?></td></tr>
		</table>
		  <?php //echo "<h5><small>Publish Place : </small> $publish_place</h5>"; ?>
          <?php //echo "<h5><small>Publish Year : </small> $publish_year</h5>"; ?>
          <?php //echo "<h5><small>Author : </small> $author</h5>"; ?>

        </div>
      </div>
      <hr/>
	  <h5>Abstract</h5>
	  <p><?php echo $abstract; ?>
	  </p>
      <hr/>
      <?php if (!empty($file)) { ?>
      <div class="row">
        <div class="col-lg-12 align-items-center">
          <object data="media/projects_research/<?php echo $file;?>" type="application/pdf" style="min-height:100vh;width:100%"></object>
        </div>
      </div>
    <?php } ?>
    </div>
  </section><!-- End About Section -->