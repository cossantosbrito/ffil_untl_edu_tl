<?php
$control="modules/publication/control.php";
include_once 'include/f_combobox.php';
include_once 'include/f_date.php';

$tgl_sekarang = date("Ymd");
$tgl_skrg     = date("d");
$bln_sekarang = date("m");
$thn_sekarang = date("Y");
$jam_sekarang = date("H:i:s");

$users 	= new Users();
$publication = new Publication();
if (!$login->get_sesi())
{
header("location:login.html");
}

switch($_GET['act']){
	
default: ?>
	<div class="row">
		<div class="col-sm-12">
			<div class="card shadow-lg pt-1 rounded">
				<div class="card-header bg-steel">Publica&#231;&#227;o
					<i class="fa fa-long-arrow-right"></i>
					<a class="btn btn-sm btn-info" href="publication-add.html">Aumenta <i class="fa fa-plus"></i></a>
				</div>
				<div class="card-body">
					<section id='no-more-tables'>
						<table class="table table-sm" id="example" width="100%" cellspacing="0">
							<thead>
								<tr>
									<th>Nu.</th>
									<th>Title</th>
									<th>Autores</th>
									<th>Year & Place Publish</th>
									<th>Publicado</th>
									<th>#</th>
								</tr>
							</thead>
							<tbody>
						<?php
						$no=1;
						$array=$publication->viewPublication();
						foreach($array as $r) {				
							?>
							<tr>
								<td data-title="Nu."><?php echo "$no"; ?></td>
								<td data-title="Titulo"><?php echo "<a href='publication-detail-$r[hashed].html'>$r[title]</a>"; ?></td>
								<td data-title="Abstract">
									<?php 
									echo "$r[author1],$r[author2],$r[author3],$r[author4]"; ?>
										
								</td>
								<td data-title="Lugar"><?php echo "$r[publish_place],$r[publish_year]"; ?></td>
								<td data-title="Lugar"><?php echo "$r[is_publish]"; ?></td>
								
								<td data-title="#">
								<?php
									echo "<a class='btn btn-sm btn-info' href='$control?module=publication&act=publish&hashed=$r[hashed]'><i class='fa fa-send'></i></a> ";
								if($r['is_active']==1){
									echo "<a class='btn btn-sm btn-danger' href='$control?module=publication&act=disable&hashed=$r[hashed]'><i class='fa fa-ban'></i></a>";
								} else {
									echo "<a class='btn btn-sm btn-primary' href='$control?module=publication&act=enable&hashed=$r[hashed]'><i class='fa fa-check'></i></a>";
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
		<li class="breadcrumb-item"><a href="publication.html">Publica&#231;&#227;o</a></li>
	</ol>
	<div class="row">
		<div class="col-sm-12">
			<div class="card shadow-lg pt-1 rounded">
				<div class="card-header bg-steel">Add Publica&#231;&#227;o</div>
				<div class="card-body">
					<form method="POST" action="<?php echo"$control?module=publication&act=input"; ?>"enctype="multipart/form-data">
					<?php 
					$lastid1=$publication->viewPublicationLast('lastid');
					$lastid=$lastid1+1; echo "<input type='hidden' name='lastid' value='$lastid'>";
					?>
					<div class='form-group row'>
						<label class='col-sm-3 col-form-label' for='L&#237;ngua'>Tipu Publica&#231;&#227;o</label>
						<div class='col-sm-3'>
							<select name='pubtype' class='form-control' required>
	                		<option value="" selected>---</option>
							
							<option value='national' >Nacional</option>
							<option value='international'>Internacional</option>
							</select>
						</div>
					</div>
					<div class='form-group row'>
						<label class='col-sm-3 col-form-label' for='Tema'>Titulo</label>
						<div class='col-sm-9'>
							<input type="text" class="form-control" name="title" placeholder="Titulo" required="required"/>
						</div>
					</div>
					<div class='form-group row'>
						<label class='col-sm-3 col-form-label' for='Conteudo'>Abstract</label>
						<div class='col-sm-9'>
							<textarea class='form-control' name='abstract' id='content' rows='5'></textarea>
						</div>
					</div>
					<div class='form-group row'>
						<label class='col-sm-3 col-form-label' for='Lugar'>Fatin Publica </label>
						<div class='col-sm-9'>
							<input type="text" class="form-control" id="place" name="place" placeholder="Lugar"/>
						</div>
					</div>
					<div class='form-group row'>
						<label class='col-sm-3 col-form-label' for='Lugar'>Ano Publica </label>
						<div class='col-sm-9'>
							<input type="text" class="form-control" id="ano" name="year" placeholder="Tinan"/>
						</div>
					</div>
                    <div class='form-group row'>
						<label class='col-sm-3 col-form-label' for='Lugar'>Autor(s) </label>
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
						<label class='col-sm-3 col-form-label' for='Lugar'>ISBN </label>
						<div class='col-sm-9'>
							<input type="text" class="form-control" id="isbn" name="isbn" placeholder="isbn"/>
						</div>
					</div>
					<div class='form-group row'>
						<label class='col-sm-3 col-form-label' for='Lugar'>Link </label>
						<div class='col-sm-9'>
							<input type="text" class="form-control" id="link" name="link" placeholder="link"/>
						</div>
					</div>
                    <div class='form-group row'>
						<label class='col-sm-3 col-form-label' for='Lugar'>File </label>
						<div class='col-sm-9'>
							<input type='file' id='fupload' name='fupload' class='form-control' multiple='' required="required">
						</div>
					</div>
                    <div class="form-group align-items-center justify-content-between mt-4 mb-0">
						<a class="btn btn-secondary btn-sm" href="program.html"><i class="fa fa-close"></i> Cancela</a>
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
	$title=$publication->viewPublicationEdit('title',$hashed);
  $abstract=$publication->viewPublicationEdit('abstract',$hashed);
  $publish_place=$publication->viewPublicationEdit('publish_place',$hashed);
  $publish_year=$publication->viewPublicationEdit('publish_year',$hashed);
  $author1=$publication->viewPublicationEdit('author1',$hashed);
  $author2=$publication->viewPublicationEdit('author2',$hashed);
  $author3=$publication->viewPublicationEdit('author3',$hashed);
  $author4=$publication->viewPublicationEdit('author4',$hashed);
  $file=$publication->viewPublicationEdit('file',$hashed);
  $publication_type=$publication->viewPublicationEdit('publication_type',$hashed);
  $isbn=$publication->viewPublicationEdit('isbn',$hashed);
  $link=$publication->viewPublicationEdit('link',$hashed);
	?>
	<ol class="breadcrumb mb-2 mt-1">
		<li class="breadcrumb-item"><a href="publication.html">Publica&#231;&#227;o</a></li>
	</ol>
	<div class="row">
		<div class="col-sm-12">
			<div class="card shadow-lg pt-1 rounded">
				<div class="card-header bg-steel">Altera Publica&#231;&#227;o</div>
				<div class="card-body">
				<form method="POST" action="<?php echo"$control?module=publication&act=update"; ?>"enctype="multipart/form-data">
					<?php echo "<input type='hidden' name='hashed' value='$hashed'>"; ?>
					<?php echo "<input type='hidden' name='file' value='$file'>"; ?>
					
					<div class='form-group row'>
						<label class='col-sm-3 col-form-label' for='L&#237;ngua'>Tipu Publica&#231;&#227;o</label>
						<div class='col-sm-3'>
							<select name='pubtype' class='form-control' required>
	                		<option value="">---</option>
							<?php
                    		if ($publication_type=='national'){
							echo "<option value='national' selected>Nasional</option>";
							echo "<option value='international'>Internasional</option>";
							} else {
							echo "<option value='national'>Nasional</option>";
							echo "<option value='international' selected>Internasional</option>";
							}
						?>
	                	</select>
						</div>
					</div>
					<div class='form-group row'>
						<label class='col-sm-3 col-form-label' for='Tema'>Titulo</label>
						<div class='col-sm-9'>
							<input type="text" class="form-control" id="tema" name="title" placeholder="titulo" required="required" value="<?php echo "$title";?>" />
						</div>
					</div>
					<div class='form-group row'>
						<label class='col-sm-3 col-form-label' for='Conteudo'>Abstract</label>
						<div class='col-sm-9'>
							<textarea class='form-control' name='abstract' id='content' rows='5'><?php echo $abstract; ?></textarea>
						</div>
					</div>
					<div class='form-group row'>
						<label class='col-sm-3 col-form-label' for='Lugar'>Publish Place</label>
						<div class='col-sm-6'>
							<input type="text" class="form-control" id="place" name="place" placeholder="Lugar" required="required" value="<?php echo "$publish_place"; ?>" />
						</div>
					</div>
                    <div class='form-group row'>
						<label class='col-sm-3 col-form-label' for='Lugar'>Publish Year</label>
						<div class='col-sm-6'>
							<input type="text" class="form-control" id="year" name="year" placeholder="Ano" required="required" value="<?php echo "$publish_year"; ?>" />
						</div>
					</div>
                    <div class='form-group row'>
						<label class='col-sm-3 col-form-label' for='Lugar'>Autor(s) </label>
						<div class='col-sm-5'>
							<input id="author1" class="form-control" name="author1" value="<?php echo "$author1"; ?>" placeholder="autor 1"/>
							<br />
							<input id="author2" class="form-control" name="author2" value="<?php echo "$author2"; ?>" placeholder="autor 2"/>
						</div>
						<div class='col-sm-4'>
							<input id="author3" class="form-control" name="author3" value="<?php echo "$author3"; ?>" placeholder="autor 3"/>
							<br />
							<input id="tagsinput" class="form-control" name="author4" value="<?php echo "$author4"; ?>" placeholder="autor 4"/>
						</div>
						
					</div>
					<div class='form-group row'>
						<label class='col-sm-3 col-form-label' for='Lugar'>ISBN </label>
						<div class='col-sm-9'>
							<input type="text" class="form-control" id="isbn" name="isbn" placeholder="isbn" value="<?php echo "$isbn"; ?>"/>
						</div>
					</div>
					<div class='form-group row'>
						<label class='col-sm-3 col-form-label' for='Lugar'>Link </label>
						<div class='col-sm-9'>
							<input type="text" class="form-control" id="link" name="link" placeholder="link" value="<?php echo "$link"; ?>"/>
						</div>
					</div>
					<div class="form-group align-items-center justify-content-between mt-4 mb-0">
						<a class="btn btn-secondary btn-sm" href="program.html"><i class="fa fa-close"></i> Cancel</a>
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
	$pubid=$publication->viewPublicationEdit('id',$hashed);
	$title=$publication->viewPublicationEdit('title',$hashed);
	$publication_type=$publication->viewPublicationEdit('publication_type',$hashed);
	$abstract=html_entity_decode($publication->viewPublicationEdit('abstract',$hashed));
	$publish_place=$publication->viewPublicationEdit('publish_place',$hashed);
	$publish_year=$publication->viewPublicationEdit('publish_year',$hashed);
  $author1=$publication->viewPublicationEdit('author1',$hashed);
  $author2=$publication->viewPublicationEdit('author2',$hashed);
  $author3=$publication->viewPublicationEdit('author3',$hashed);
  $author4=$publication->viewPublicationEdit('author4',$hashed);
	$file=$publication->viewPublicationEdit('file',$hashed);
	$ispublish=$publication->viewPublicationEdit('ispublish',$hashed);
	$isactive=$publication->viewPublicationEdit('isactive',$hashed);
	if($isactive==True){ $status="Ativo"; }
	else { $status="Desativo"; }
	?>
	<ol class="breadcrumb mb-2 mt-1">
		<li class="breadcrumb-item"><a href="publication.html">Publication</a></li>
	</ol>
	<div class="row">
		<div class="col-sm-12">
			<div class="card shadow-lg pt-1 rounded">
				<div class="card-header bg-steel">Detalha Publica&#231;&#227;o
					<i class="fa fa-long-arrow-right"></i>
					<a class="btn btn-sm btn-info" href="publication-edit-<?php echo "$hashed"; ?>.html">Altera <i class="fa fa-edit"></i></a>
					<a class="btn btn-sm btn-info" href="<?php echo "$control?module=publication&act=publish&hashed=$hashed"?>">Publica <i class="fa fa-send"></i></a>
					<a class="btn btn-sm btn-success" href="<?php echo "$control?module=publication&act=enable&hashed=$hashed"?>">Ativa <i class="fa fa-check"></i></a>
					<a class="btn btn-sm btn-danger" href="<?php echo "$control?module=publication&act=disable&hashed=$hashed"?>">Desativa <i class="fa fa-ban"></i></a>
				</div>
				<div class="card-body">
					<h5><?php echo "$title"; ?></h5>
					<hr/>
					<table class="table table-sm">
						<tr><th>Tipo Publicasaun</th><th>Publish Place</th><th>Publish Year</th><th>Author</th><th>Status</th><th>Publicado</th></tr>
						<tr>
							<td><?php echo "$publication_type"; ?></td>
							<td><?php echo "$publish_place"; ?></td>
							<td><?php echo "$publish_year"; ?></td>
							<td><?php echo "$author1,$author2,$author3,$author4"; ?></td>
							<td><?php echo "$status"; ?></td>
							<td><?php if ($ispublish==True) { echo "<i class='fa fa-check'></i>"; } else { echo "<i class='fa fa-ban'></i>"; } ?></td>
						</tr>
					</table>
					<p><small><strong>Abstract: </strong></small> <?php echo "$abstract"; ?></p>
					<hr/>
					<div class="row">
						<div class="col-sm-9">
							<h6>PDF <a href="publication-file-<?php echo "$hashed"; ?>.html"><i class="fa fa-edit"></i></a></h6>
							<hr/>
							<div id="pdfviewer"></div>
						</div><!--end col-->					
					</div><!--end row-->
					<?php
					echo "<script src='static/js/pdfobject.js'></script>";
					 echo "<script>PDFObject.embed('../media/publication/$file#toolbar=0', '#pdfviewer');</script>"; ?>
				</div><!--end card-body-->
			</div><!--end card-->
		</div><!--end col-->
	</div><!--end row-->
<?php
break;


case "file": 
	$hashed=$_GET['hashed'];
	$title=$publication->viewPublicationEdit('title',$hashed);
	$titleseo=$publication->viewPublicationEdit('titleseo',$hashed);
	$file=$publication->viewPublicationEdit('file=',$hashed);
	?>
	<ol class="breadcrumb mb-2 mt-1">
		<li class="breadcrumb-item"><a href="publication.html">Publication</a></li>
		<li class="breadcrumb-item"><a href="publication-detail-<?php echo "$hashed-$titleseo";?>.html">Detalha</a></li>
	</ol>
	<div class="row">
		<div class="col-sm-12">
	<?php if ($_SESSION['level']=='admin'){ ?>
			<div class="card shadow-lg pt-1 rounded">
				<div class="card-header bg-steel">Altera Ficheiro da Publicasaun</div>
				<div class="card-body">
					<h4><?php echo "$title";?></h4>
					<hr/>
				<form method="POST" action="<?php echo"$control?module=publication&act=file"; ?>"enctype='multipart/form-data'>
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
				echo "<a class='btn btn-secondary btn-sm' href='program-detail-$hashed-$titleseo.html'><i class='fa fa-close'></i> Cancela</a>";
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