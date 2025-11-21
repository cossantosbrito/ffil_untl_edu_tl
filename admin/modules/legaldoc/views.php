<?php
$control="modules/legaldoc/control.php";
include_once 'include/f_combobox.php';

$users 		= new Users();
$legaldoc 	= new Legaldoc();
if (!$login->get_sesi())
{
header("location:login.html");
}

switch($_GET['act']){
	
default: ?>
	<div class="row">
		<div class="col-sm-12">
			<div class="card shadow-lg pt-1 rounded">
				<div class="card-header bg-steel">Documentos Legais
					<i class="fa fa-long-arrow-right"></i>
					<a class="btn btn-sm btn-info" href="legaldoc-add.html">Aumenta <i class="fa fa-plus"></i></a>
				</div>
				<div class="card-body">
					<section id='no-more-tables'>
						<table class="table table-sm" id="example" width="100%" cellspacing="0">
							<thead>
								<tr>
									<th>Nu.</th>
									<th>Titulu</th>
									<th>Status</th>
									<th>Publicado</th>
									<th>#</th>
								</tr>
							</thead>
							<tbody>
						<?php
						$no=1;
						$array=$legaldoc->viewLegaldoc();
						foreach($array as $r) {							
							?>
							<tr>
								<td data-title="Nu."><?php echo "$no"; ?></td>
								<td data-title="Titulu">
									<?php 
									echo "<a href='legaldoc-detail-$r[hashed].html'>$r[title]</a>"; ?>
										
								</td>
								<td data-title="Status">
									<?php if($r['is_active']==1){
										echo "Ativo";
									} else { echo "Desativo"; }
									?>
								</td>
								<td data-title="Publicado">
									<?php if($r['is_publish']==True){
										echo "<i class='fa fa-check'></i>";
									} else { echo "<i class='fa fa-ban'></i>"; }
									?>
								</td>
								<td data-title="#">
								<?php
									echo "<a class='btn btn-sm btn-info' href='$control?module=legaldoc&act=publish&hashed=$r[hashed]'><i class='fa fa-send'></i></a> ";
								if($r['is_active']==1){
									echo "<a class='btn btn-sm btn-danger' href='$control?module=legaldoc&act=disable&hashed=$r[hashed]'><i class='fa fa-ban'></i></a>";
								} else {
									echo "<a class='btn btn-sm btn-primary' href='$control?module=legaldoc&act=enable&hashed=$r[hashed]'><i class='fa fa-check'></i></a>";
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
		<li class="breadcrumb-item"><a href="legaldoc.html">Documentos Legais</a></li>
	</ol>
	<div class="row">
		<div class="col-sm-12">
			<div class="card shadow-lg pt-1 rounded">
				<div class="card-header bg-steel">Aumenta</div>
				<div class="card-body">
					<form method="POST" action="<?php echo"$control?module=legaldoc&act=input"; ?>"enctype="multipart/form-data">
					<?php 
					$array=$legaldoc->viewLegaldocLast();
					foreach($array as $rid) { $lastid=$rid['lastid']+1; echo "<input type='hidden' name='lastid' value='$lastid'>"; }
					?>
					<div class='form-group row'>
						<label class='col-sm-3 col-form-label' for='Titulu'>Titulu</label>
						<div class='col-sm-9'>
							<input type="text" class="form-control" id="title" name="title" placeholder="Titulu" required="required"/>
						</div>
					</div>
					<div class='form-group row'>
						<label class='col-sm-3 col-form-label' for='Conteudo'>Conteudo</label>
						<div class='col-sm-9'>
							<textarea class='form-control' name='content' id='content' rows='5'></textarea>
						</div>
					</div>
					<div class='form-group row'>
						<label class='col-sm-3 col-form-label' for='Select File'>Select File</label>
						<div class='col-sm-9'>
							<input type='file' id='fupload' name='fupload' class='form-control' multiple='' required="required">
						</div>
					</div>

                    <div class="form-group align-items-center justify-content-between mt-4 mb-0">
						<a class="btn btn-secondary btn-sm" href="legaldoc.html"><i class="fa fa-close"></i> Cancela</a>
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
	$title=$legaldoc->viewLegaldocEdit('title',$hashed);
	$titleseo=$legaldoc->viewLegaldocEdit('titleseo',$hashed);
	$content=html_entity_decode($legaldoc->viewLegaldocEdit('content',$hashed));
	$detetime=$legaldoc->viewLegaldocEdit('detetime',$hashed);
	$file=$legaldoc->viewLegaldocEdit('file',$hashed);
	?>
	<ol class="breadcrumb mb-2 mt-1">
		<li class="breadcrumb-item"><a href="legaldoc.html">Documentos Legais</a></li>
	</ol>
	<div class="row">
		<div class="col-sm-12">
			<div class="card shadow-lg pt-1 rounded">
				<div class="card-header bg-steel">Altera Documentos Legais</div>
				<div class="card-body">
				<form method="POST" action="<?php echo"$control?module=legaldoc&act=update"; ?>"enctype="multipart/form-data">
					<?php echo "<input type='hidden' name='hashed' value='$hashed'>"; ?>
					
					<div class='form-group row'>
						<label class='col-sm-3 col-form-label' for='Titulu'>Titulu</label>
						<div class='col-sm-9'>
							<input type="text" class="form-control" id="title" name="title" placeholder="Titulu" required="required" value="<?php echo "$title";?>" />
						</div>
					</div>
					<div class='form-group row'>
						<label class='col-sm-3 col-form-label' for='Conteudo'>Conteudo</label>
						<div class='col-sm-9'>
							<textarea class='form-control' name='content' id='content' name='content' rows='5'><?php echo $content; ?></textarea>
						</div>
					</div>
					<div class='form-group row'>
						<label class='col-sm-3 col-form-label' for='Select File'>Select File</label>
						<div class='col-sm-9'>
							<small><strong>Atual ficheiro:</strong> </small><?php echo "$file <a href='legaldoc-pdf-$hashed.html'><i class='fa fa-eye'></i></a>"; ?>
							<hr/>
							<input type='file' id='fupload' name='fupload' class='form-control' multiple=''>
						</div>
					</div>

					<div class="form-group align-items-center justify-content-between mt-4 mb-0">
						<a class="btn btn-secondary btn-sm" href="legaldoc.html"><i class="fa fa-close"></i> Cancela</a>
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
	$title=$legaldoc->viewLegaldocEdit('title',$hashed);
	$titleseo=$legaldoc->viewLegaldocEdit('titleseo',$hashed);
	$content=html_entity_decode($legaldoc->viewLegaldocEdit('content',$hashed));
	$detetime=$legaldoc->viewLegaldocEdit('datetime',$hashed);
	$file=$legaldoc->viewLegaldocEdit('file',$hashed);
	$isactive=$legaldoc->viewLegaldocEdit('isactive',$hashed);
	$ispublish=$legaldoc->viewLegaldocEdit('ispublish',$hashed);
	$hits=$legaldoc->viewLegaldocEdit('hits',$hashed);
	$download=$legaldoc->viewLegaldocEdit('download',$hashed);
	$username=strtoupper($users->viewUserEdit2('username',$userid));
	if($isactive==True){ $status="Ativo"; }
	else { $status="Desativo"; }
	?>
	<ol class="breadcrumb mb-2 mt-1">
		<li class="breadcrumb-item"><a href="legaldoc.html">Documentos Legais</a></li>
	</ol>
	<div class="row">
		<div class="col-sm-12">
			<div class="card shadow-lg pt-1 rounded">
				<div class="card-header bg-steel">Detalha Documentos Legais
					<i class="fa fa-long-arrow-right"></i>
					<a class="btn btn-sm btn-info" href="legaldoc-edit-<?php echo "$hashed"; ?>.html">Altera <i class="fa fa-edit"></i></a>
					<a class="btn btn-sm btn-info" href="<?php echo "$control?module=legaldoc&act=publish&hashed=$hashed"?>">Publica <i class="fa fa-send"></i></a>
					<a class="btn btn-sm btn-success" href="<?php echo "$control?module=legaldoc&act=enable&hashed=$hashed"?>">Ativa <i class="fa fa-check"></i></a>
					<a class="btn btn-sm btn-danger" href="<?php echo "$control?module=legaldoc&act=disable&hashed=$hashed"?>">Desativa <i class="fa fa-ban"></i></a>
				</div>
				<div class="card-body">
					<h5><?php echo "$title"; ?></h5>
					<hr/>
					<table class="table table-sm">
						<tr><th>Data Publica</th><th>Pelo</th><th>Status</th><th>Publicado</th><th># Hits</th><th># Baixar</th></tr>
						<tr>
							<td><?php echo "$detetime"; ?></td>					
							<td><?php echo "$username"; ?></td>
							<td><?php echo "$status"; ?></td>
							<td><?php if ($ispublish==True) { echo "<i class='fa fa-check'></i>"; } else { echo "<i class='fa fa-ban'></i>"; } ?></td>
							<td><?php echo "$hits"; ?></td>
							<td><?php echo "$download"; ?></td>
						</tr>
					</table>
					<p><small><strong>Conteudo: </strong></small> <?php echo "$content"; ?></p>
					<hr/>
					<div class="row">
						<div class="col-sm-12">
							<div id="pdfviewer"></div>
						</div><!--end col-->					
					</div><!--end row-->
					<?php
					echo "<script src='static/js/pdfobject.js'></script>";
					 echo "<script>PDFObject.embed('../media/legaldoc/$file#toolbar=0', '#pdfviewer');</script>"; ?>
				</div><!--end card-body-->
			</div><!--end card-->
		</div><!--end col-->
	</div><!--end row-->
<?php
break;

case "pdf": 
	$hashed=$_GET['hashed'];
	$file=$legaldoc->viewLegaldocEdit('file',$hashed);
	?>
	<div class="row">
		<div class="col-sm-12">
			<div id="pdfviewer"></div>
			<?php
			echo "<script src='static/js/pdfobject.js'></script>";
			echo "<script>PDFObject.embed('../media/legaldoc/$file#toolbar=0', '#pdfviewer');</script>"; 
			?>
		</div>
	</div>
<?php
break;
}
?>