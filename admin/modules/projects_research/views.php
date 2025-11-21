<?php
$control="modules/projects_research/control.php";
include_once 'include/f_combobox.php';
include_once 'include/f_date.php';

$tgl_sekarang = date("Ymd");
$tgl_skrg     = date("d");
$bln_sekarang = date("m");
$thn_sekarang = date("Y");
$jam_sekarang = date("H:i:s");

$users 	= new Users();
$projects = new Projects();
if (!$login->get_sesi())
{
header("location:login.html");
}

switch($_GET['act']){
	
default: ?>
	<div class="row">
		<div class="col-sm-12">
			<div class="card shadow-lg pt-1 rounded">
				<div class="card-header bg-steel">Projeto e Pesquisa
					<i class="fa fa-long-arrow-right"></i>
					<a class="btn btn-sm btn-info" href="projects-add.html">Aumenta <i class="fa fa-plus"></i></a>
				</div>
				<div class="card-body">
					<section id='no-more-tables'>
						<table class="table table-sm" id="example" width="100%" cellspacing="0">
							<thead>
								<tr>
									<th>Nu.</th>
									<th>Titulo</th>
									<th>Autores</th>
									<th>Ano Pesquisa</th>
									<th>Area Pesquisa</th>
									<th>#</th>
								</tr>
							</thead>
							<tbody>
						<?php
						$no=1;
						$array=$projects->viewProjects();
						foreach($array as $r) {				
							?>
							<tr>
								<td><?php echo "$no"; ?></td>
								<td><?php echo "<a href='projects-detail-$r[hashed]-$r[theme_seo].html'>$r[theme]</a>"; ?></td>
								<td>
									<?php 
									echo "$r[author1],$r[author2],$r[author3],$r[author4]"; ?>
										
								</td>
								<td><?php echo "$r[research_year]"; ?></td>
								<td><?php echo "$r[research_field]"; ?></td>
								
								<td data-title="#">
								<?php
									echo "<a class='btn btn-sm btn-info' href='$control?module=projects&act=publish&hashed=$r[hashed]'><i class='fa fa-send'></i></a> ";
								if($r['is_active']==1){
									echo "<a class='btn btn-sm btn-danger' href='$control?module=projects&act=disable&hashed=$r[hashed]'><i class='fa fa-ban'></i></a>";
								} else {
									echo "<a class='btn btn-sm btn-primary' href='$control?module=projects&act=enable&hashed=$r[hashed]'><i class='fa fa-check'></i></a>";
								} ?>
								</td>
							</tr>
						<?php
						$no++;
						}
						?>
							</tbody>
						</table>
					</section>
				</div><!--end card-body-->
			</div><!--end card-->
		</div><!--end col-->
	</div><!--end row-->
<?php
break;

case "add": ?>
	<ol class="breadcrumb mb-2 mt-1">
		<li class="breadcrumb-item"><a href="projects.html">Projeto e Pesquisa</a></li>
	</ol>
	<div class="row">
		<div class="col-sm-12">
			<div class="card shadow-lg pt-1 rounded">
				<div class="card-header bg-steel">Aumenta Projeto e Pesquisa</div>
				<div class="card-body">
					<form method="POST" action="<?php echo"$control?module=projects&act=input"; ?>"enctype="multipart/form-data">
					<?php 
					$lastid1=$projects->viewProjectsLast('lastid');
					$lastid=$lastid1+1; echo "<input type='hidden' name='lastid' value='$lastid'>";
					?>
					
					<div class='form-group row'>
						<label class='col-sm-3 col-form-label' for='Tema'>Tema</label>
						<div class='col-sm-9'>
							<input type="text" class="form-control" name="tema" placeholder="Tema" required="required"/>
						</div>
					</div>
					<div class='form-group row'>
						<label class='col-sm-3 col-form-label' for='Conteudo'>Abstract</label>
						<div class='col-sm-9'>
							<textarea class='form-control' name='abstract' id='abstract' rows='5'></textarea>
						</div>
					</div>
					<div class='form-group row'>
						<label class='col-sm-3 col-form-label' for='Lugar'>Ano Pesquisa </label>
						<div class='col-sm-9'>
							<input type="text" class="form-control" id="ano" name="anopesquisa" placeholder="Ano Pesquisa"/>
						</div>
					</div>
                    <div class='form-group row'>
						<label class='col-sm-3 col-form-label' for='Lugar'>Autores </label>
						<div class='col-sm-5'>
							<input id="author1" class="form-control" name="author1" placeholder="autor 1"/>
							<br />
							<input id="author2" class="form-control" name="author2" placeholder="autor 2"/>
						</div>
						<div class='col-sm-4'>
							<input id="author3" class="form-control" name="author3" placeholder="autor 3"/>
							<br />
							<input id="tagsinput" class="form-control" name="author4" placeholder="autor 4"/>
						</div>
					</div>
					<div class='form-group row'>
						<label class='col-sm-3 col-form-label' for='Conteudo'>Area Pesquisa</label>
						<div class='col-sm-9'>
							<textarea class='form-control' name='areapesquisa' id='areapesquisa' rows='5'></textarea>
						</div>
					</div>
                    <div class='form-group row'>
						<label class='col-sm-3 col-form-label' for='Lugar'>File </label>
						<div class='col-sm-9'>
							<input type='file' id='fupload' name='fupload' class='form-control' multiple='' required="required">
						</div>
					</div>
                    <div class="form-group align-items-center justify-content-between mt-4 mb-0">
						<a class="btn btn-secondary btn-sm" href="projects.html"><i class="fa fa-close"></i> Cancela</a>
						<button class="btn btn-sm btn-info" type="submit">Guarda <i class="fa fa-save"></i></button>
					</div>
					
					</form>
				</div><!--end card-body-->
			</div><!--end card-->
		</div><!--end col-->
	</div><!--end row-->
<?php
break;

case "edit": 
	$hashed=$_GET['hashed'];
	$projectsid=$projects->viewProjectsEdit('id',$hashed);
	$tema=$projects->viewProjectsEdit('theme',$hashed);
	$tema1=strtoupper($projects->viewProjectsEdit('theme',$hashed));
	$temaseo=$projects->viewProjectsEdit('themeseo',$hashed);
	$abstract=html_entity_decode($projects->viewProjectsEdit('abstract',$hashed));
	$anopesquisa=$projects->viewProjectsEdit('research_year',$hashed);
	$areapesquisa=$projects->viewProjectsEdit('research_field',$hashed);
	$autor1=$projects->viewProjectsEdit('author1',$hashed);
	$autor2=$projects->viewProjectsEdit('author2',$hashed);
	$autor3=$projects->viewProjectsEdit('author3',$hashed);
	$autor4=$projects->viewProjectsEdit('author4',$hashed);
	$ispublish=$projects->viewProjectsEdit('ispublish',$hashed);
	$isactive=$projects->viewProjectsEdit('isactive',$hashed);
	$userid=$projects->viewProjectsEdit('userid',$hashed);
	$file=$projects->viewProjectsEdit('file',$hashed);
	if($isactive==True){ $status="Ativo"; }
	else { $status="Desativo"; }
	?>
	<ol class="breadcrumb mb-2 mt-1">
		<li class="breadcrumb-item"><a href="projects.html">Projeto & Pesquisa</a></li>
	</ol>
	<div class="row">
		<div class="col-sm-12">
			<div class="card shadow-lg pt-1 rounded">
				<div class="card-header bg-steel">Altera Projeto e Pesquisa</div>
				<div class="card-body">
				<form method="POST" action="<?php echo"$control?module=projects&act=update"; ?>"enctype="multipart/form-data">
					<?php echo "<input type='hidden' name='hashed' value='$hashed'>"; ?>
					
					<div class='form-group row'>
						<label class='col-sm-3 col-form-label' for='Tema'>Tema</label>
						<div class='col-sm-9'>
							<input type="text" class="form-control" name="tema" value="<?php echo $tema; ?>" placeholder="Tema" required="required"/>
						</div>
					</div>
					<div class='form-group row'>
						<label class='col-sm-3 col-form-label' for='Conteudo'>Abstract</label>
						<div class='col-sm-9'>
							<textarea class='form-control' name='abstract' id='abstract' rows='5'><?php echo $abstract; ?></textarea>
						</div>
					</div>
					<div class='form-group row'>
						<label class='col-sm-3 col-form-label' for='Lugar'>Ano Pesquisa </label>
						<div class='col-sm-9'>
							<input type="text" class="form-control" id="ano" name="anopesquisa" value="<?php echo $anopesquisa; ?>" placeholder="Ano Pesquisa"/>
						</div>
					</div>
                    <div class='form-group row'>
						<label class='col-sm-3 col-form-label' for='Lugar'>Autores </label>
						<div class='col-sm-5'>
							<input id="author1" class="form-control" name="author1" value="<?php echo $autor1; ?>" placeholder="autor 1"/>
							<br />
							<input id="author2" class="form-control" name="author2" value="<?php echo $autor2; ?>" placeholder="autor 2"/>
						</div>
						<div class='col-sm-4'>
							<input id="author3" class="form-control" name="author3" value="<?php echo $autor3; ?>" placeholder="autor 3"/>
							<br />
							<input id="author4" class="form-control" name="author4" value="<?php echo $autor4; ?>" placeholder="autor 4"/>
						</div>
					</div>
					<div class='form-group row'>
						<label class='col-sm-3 col-form-label' for='Conteudo'>Area Pesquisa</label>
						<div class='col-sm-9'>
							<textarea class='form-control' name='areapesquisa' id='areapesquisa' rows='5'><?php echo $areapesquisa; ?></textarea>
						</div>
					</div>
                    <!--div class='form-group row'>
						<label class='col-sm-3 col-form-label' for='Lugar'>File </label>
						<div class='col-sm-9'>
							<input type='file' id='fupload' name='fupload' class='form-control' multiple='' required="required">
						</div>
					</div-->

					<div class="form-group align-items-center justify-content-between mt-4 mb-0">
						<a class="btn btn-secondary btn-sm" href="projects.html"><i class="fa fa-close"></i> Cancela</a>
						<button class="btn btn-sm btn-info" type="submit">Guarda <i class="fa fa-save"></i></button>
					</div>
				</form>
				</div><!--end card-body-->
			</div><!--end card-->
		</div><!--end col-->
	</div><!--end row-->
<?php
break;

case "detail": 
	$hashed=$_GET['hashed'];
	$projectsid=$projects->viewProjectsEdit('id',$hashed);
	$tema=html_entity_decode($projects->viewProjectsEdit('theme',$hashed));
	$tema1=strtoupper($tema);
	$temaseo=$projects->viewProjectsEdit('themeseo',$hashed);
	$abstract=html_entity_decode($projects->viewProjectsEdit('abstract',$hashed));
	$anopesquisa=$projects->viewProjectsEdit('research_year',$hashed);
	$areapesquisa=$projects->viewProjectsEdit('research_field',$hashed);
	$autor1=$projects->viewProjectsEdit('author1',$hashed);
	$autor2=$projects->viewProjectsEdit('author2',$hashed);
	$autor3=$projects->viewProjectsEdit('author3',$hashed);
	$autor4=$projects->viewProjectsEdit('author4',$hashed);
	$ispublish=$projects->viewProjectsEdit('ispublish',$hashed);
	$isactive=$projects->viewProjectsEdit('isactive',$hashed);
	$userid=$projects->viewProjectsEdit('userid',$hashed);
	$file=$projects->viewProjectsEdit('file',$hashed);
	if($isactive==True){ $status="Ativo"; }
	else { $status="Desativo"; }
	?>
	<ol class="breadcrumb mb-2 mt-1">
		<li class="breadcrumb-item"><a href="projects.html">Projeto e Pesquisa</a></li>
	</ol>
	<div class="row">
		<div class="col-sm-12">
			<div class="card shadow-lg pt-1 rounded">
				<div class="card-header bg-steel">Detalha Projeto e Pesquisa
					<i class="fa fa-long-arrow-right"></i>
					<a class="btn btn-sm btn-info" href="projects-edit-<?php echo "$hashed"; ?>.html">Altera <i class="fa fa-edit"></i></a>
					<a class="btn btn-sm btn-info" href="<?php echo "$control?module=projects&act=publish&hashed=$hashed"?>">Publica <i class="fa fa-send"></i></a>
					<a class="btn btn-sm btn-success" href="<?php echo "$control?module=projects&act=enable&hashed=$hashed"?>">Ativa <i class="fa fa-check"></i></a>
					<a class="btn btn-sm btn-danger" href="<?php echo "$control?module=projects&act=disable&hashed=$hashed"?>">Desativa <i class="fa fa-ban"></i></a>
				</div>
				<div class="card-body">
					<h5><?php echo "$tema1"; ?></h5>
					<hr/>
					<table class="table table-sm">
						<tr><th>Autor</th><th>Ano</th><th>Area Pesquisa</th><th>Status</th><th>Publicado</th></tr>
						<tr>
							<td>
							<?php echo "$autor1,$autor2,$autor3,$autor4" ?>
							</td>
							<td><?php echo "$anopesquisa"; ?></td>
							<td><?php echo "$areapesquisa"; ?></td>
							<td><?php echo "$status"; ?></td>
							<td><?php if ($ispublish==1) { echo "<i class='fa fa-check'></i>"; } else { echo "<i class='fa fa-ban'></i>"; } ?></td>
						</tr>
					</table>
					<p><small><strong>Abstract: </strong></small> <?php echo "$abstract"; ?></p>
					<hr/>
					<div class="row">
						<div class="col-sm-12">
							<h6>PDF <a href="projects-file-<?php echo "$hashed"; ?>.html"><i class="fa fa-edit"></i></a></h6>
							<hr/>
							<div id="pdfviewer"></div>
						</div><!--end col-->						
					</div><!--end row-->
					<?php
					echo "<script src='static/js/pdfobject.js'></script>";
					 echo "<script>PDFObject.embed('../media/projects_research/$file#toolbar=0', '#pdfviewer');</script>"; ?>
				</div><!--end card-body-->
			</div><!--end card-->
		</div><!--end col-->
	</div><!--end row-->
<?php
break;

case "file": 
	$hashed=$_GET['hashed'];
	$tema=$projects->viewProjectsEdit('theme',$hashed);
	$temaseo=$projects->viewProjectsEdit('themeseo',$hashed);
	$file=$projects->viewProjectsEdit('file=',$hashed);
	?>
	<ol class="breadcrumb mb-2 mt-1">
		<li class="breadcrumb-item"><a href="projects.html">Projeto e Pesquisa</a></li>
		<li class="breadcrumb-item"><a href="projects-detail-<?php echo "$hashed-$temaseo";?>.html">Detalha</a></li>
	</ol>
	<div class="row">
		<div class="col-sm-12">
	<?php if ($_SESSION['level']=='admin'){ ?>
			<div class="card shadow-lg pt-1 rounded">
				<div class="card-header bg-steel">Altera Ficheiro da Projeto e Pesquisa</div>
				<div class="card-body">
					<h4><?php echo "$tema";?></h4>
					<hr/>
				<form method="POST" action="<?php echo"$control?module=projects&act=file"; ?>"enctype='multipart/form-data'>
				<?php 
				echo "<input type='hidden' name='hashed' value='$hashed'>";
				?>
				<div class='form-group row'>
					<label class='col-sm-3 col-form-label' for='Select File'>Select File</label>
					<div class='col-sm-9'>
						<input type='file' id='fupload' name='fupload' class='form-control' multiple='' required="required">
					</div>
				</div>

                <div class="form-group align-items-center justify-content-between mt-4 mb-0">
				<?php
				echo "<a class='btn btn-secondary btn-sm' href='projects-detail-$hashed-$temaseo.html'><i class='fa fa-close'></i> Cancela</a>";
				?>
					<button class="btn btn-sm btn-info" type="submit">Guarda <i class="fa fa-save"></i></button>
				</div>
			</form>
				</div><!--end card-body-->
			</div><!--end card-->
	<?php } else { echo "<h1>You don't have permission to access this page (403)</h1> <p>Please verify your account by contact the system administrator!</p>";  } ?>
		</div><!--end col-->
	</div><!--end row-->
<?php
break;
}
?>