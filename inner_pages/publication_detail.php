<?php
$publication = new Publication();
  $hashed = $_GET['id'];
  $title=$publication->viewPublicationEdit('title',$hashed);
  $abstract=$publication->viewPublicationEdit('abstract',$hashed);
  $publish_place=$publication->viewPublicationEdit('publish_place',$hashed);
  $publish_year=$publication->viewPublicationEdit('publish_year',$hashed);
  $author1=$publication->viewPublicationEdit('author1',$hashed);
  $author2=$publication->viewPublicationEdit('author2',$hashed);
  $author3=$publication->viewPublicationEdit('author3',$hashed);
  $author4=$publication->viewPublicationEdit('author4',$hashed);
  $link=$publication->viewPublicationEdit('link',$hashed);
  $file=$publication->viewPublicationEdit('file',$hashed);
	$a1=$author1;
	$a2=$author2;
	$a3=$author3;
	$a4=$author4;
	if($a1==''){$a='';}else{$a=$a1;}
	if($a2==''){$b='';}else{$b=', '. $a2;}
	if($a3==''){$c='';}else{$c=', '. $a3;}
	if($a4==''){$d='';}else{$d=', '. $a4;}
$lang=$_GET['lang'];
	if($lang=='pt'){
	$det='Publica&#231&#227o';
}
else{$det='Publication';}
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
  <?php
if($lang=='pt'){
	$labelano='Ano Publica&#231&#227;o';
	$labelautor='Autores';
	$labelfatin='Lugar Publica&#231&#227o';
	$link1='Endere&#231;o';
}
else{$labelano='Publish Year';
	$labelautor='Author(s)';
	$labelfatin='Publish Place';
	$link1='Link';
}
?>
  <!-- ======= About Section ======= -->
  <section id="about" class="about">
    <div class="container">

        <h2><?php echo $title; ?></h2>

      <div class="row">
        <!--div class="col-xl-5 col-lg-6 d-flex justify-content-center align-items-stretch position-relative">
          <img src="media/program/<?php //echo "$image"; ?>" width="100%" height="100%">
        </div-->

        <div class="col-xl-12 col-lg-6 d-flex flex-column align-items-stretch py-0 px-lg-5">
          <table border='0' width='100%'>
			<tr><td width='15%'><?php echo"$labelfatin"; ?></td><td width='5%' align='center'>:</td><td><?php echo "$publish_place"; ?></td></tr>
			<tr><td><?php echo"$labelano"; ?></td><td width='5%' align='center'>:</td><td><?php echo "$publish_year"; ?></td></tr>
			<tr><td><?php echo"$labelautor"; ?></td><td width='5%' align='center'>:</td><td><?php echo "$a$b$c$d"; ?></td></tr>
			<tr><td><?php echo"$link1"; ?></td><td width='5%' align='center'>:</td><td><a href='<?php echo $link; ?>' target='_blank'><?php echo "$link"; ?></td></tr>
		  </table>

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