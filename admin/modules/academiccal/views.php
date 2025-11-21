<?php
$control="modules/academiccal/control.php";
include_once 'include/f_combobox.php';

$users 		= new Users();
$academiccal= new AcademicCal();
if (!$login->get_sesi())
{
header("location:login.html");
}

switch($_GET['act']){
	
default: ?>
	<div class="row">
		<div class="col-sm-12">
			<div class="card shadow-lg pt-1 rounded">
				<div class="card-header bg-steel">Calendario Academino
					<i class="fa fa-long-arrow-right"></i>
					<a class="btn btn-sm btn-info" href="academiccal-add.html">Aumenta <i class="fa fa-plus"></i></a>
				</div>
				<div class="card-body">
					<section id='no-more-tables'>
						<table class="table table-sm" id="example" width="100%" cellspacing="0">
							<thead>
								<tr>
									<th>Nu.</th>
									<th>Titulu</th>
									<th>Status</th>
									<th>#</th>
								</tr>
							</thead>
							<tbody>
						<?php
						$no=1;
						$array=$academiccal->viewAcademicCal();
						foreach($array as $r) {							
							?>
							<tr>
								<td data-title="Nu."><?php echo "$no"; ?></td>
								<td data-title="Titulu">
									<?php 
									echo "<a href='academiccal-detail-$r[hashed].html'>$r[title]</a>"; ?>
										
								</td>
								<td data-title="Status">
									<?php if($r['is_active']==1){
										echo "Ativo";
									} else { echo "Desativo"; }
									?>
								</td>
								<td data-title="#">
								<?php
									echo "<a class='btn btn-sm btn-info' href='$control?module=academiccal&act=enable&hashed=$r[hashed]'><i class='fa fa-check'></i></a> "; ?>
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
		<li class="breadcrumb-item"><a href="academiccal.html">Calendario Academico</a></li>
	</ol>
	<div class="row">
		<div class="col-sm-12">
			<div class="card shadow-lg pt-1 rounded">
				<div class="card-header bg-steel">Aumenta</div>
				<div class="card-body">
					<form method="POST" action="<?php echo"$control?module=academiccal&act=input"; ?>"enctype="multipart/form-data">
					<?php 
					$array=$academiccal->viewAcademicCalLast();
					foreach($array as $rid) { $lastid=$rid['lastid']+1; echo "<input type='text' name='lastid' value='$lastid'>"; }
					?>
					<div class='form-group row'>
						<label class='col-sm-3 col-form-label' for='Titulu'>Titulu</label>
						<div class='col-sm-9'>
							<input type="text" class="form-control" id="title" name="title" placeholder="Titulu" required="required"/>
						</div>
					</div>
					<div class='form-group row'>
						<label class='col-sm-3 col-form-label' for='Select File'>Select File</label>
						<div class='col-sm-9'>
							<input type='file' id='fupload' name='fupload' class='form-control' multiple='' required="required">
						</div>
					</div>

                    <div class="form-group align-items-center justify-content-between mt-4 mb-0">
						<a class="btn btn-secondary btn-sm" href="academiccal.html"><i class="fa fa-close"></i> Cancela</a>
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
	$title=$academiccal->viewAcademicCalEdit('title',$hashed);
	$titleseo=$academiccal->viewAcademicCalEdit('titleseo',$hashed);
	$detetime=$academiccal->viewAcademicCalEdit('detetime',$hashed);
	$file=$academiccal->viewAcademicCalEdit('file',$hashed);
	?>
	<ol class="breadcrumb mb-2 mt-1">
		<li class="breadcrumb-item"><a href="academiccal.html">Calendario Academico</a></li>
	</ol>
	<div class="row">
		<div class="col-sm-12">
			<div class="card shadow-lg pt-1 rounded">
				<div class="card-header bg-steel">Altera</div>
				<div class="card-body">
				<form method="POST" action="<?php echo"$control?module=academiccal&act=update"; ?>"enctype="multipart/form-data">
					<?php echo "<input type='hidden' name='hashed' value='$hashed'>"; ?>
					
					<div class='form-group row'>
						<label class='col-sm-3 col-form-label' for='Titulu'>Titulu</label>
						<div class='col-sm-9'>
							<input type="text" class="form-control" id="title" name="title" placeholder="Titulu" required="required" value="<?php echo "$title";?>" />
						</div>
					</div>
					<div class='form-group row'>
						<label class='col-sm-3 col-form-label' for='Select File'>Select File</label>
						<div class='col-sm-9'>
							<small><strong>Atual ficheiro:</strong> </small><?php echo "$file <a href='academiccal-pdf-$hashed.html'><i class='fa fa-eye'></i></a>"; ?>
							<hr/>
							<input type='file' id='fupload' name='fupload' class='form-control' multiple=''>
						</div>
					</div>

					<div class="form-group align-items-center justify-content-between mt-4 mb-0">
						<a class="btn btn-secondary btn-sm" href="academiccal.html"><i class="fa fa-close"></i> Cancela</a>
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
	$title=$academiccal->viewAcademicCalEdit('title',$hashed);
	$titleseo=$academiccal->viewAcademicCalEdit('titleseo',$hashed);
	$dtime=$academiccal->viewAcademicCalEdit('dtime',$hashed);
	$file=$academiccal->viewAcademicCalEdit('file',$hashed);
	$isactive=$academiccal->viewAcademicCalEdit('isactive',$hashed);
	$userid=$academiccal->viewAcademicCalEdit('userid',$hashed);
	$username=strtoupper($users->viewUserEdit2('username',$userid));
	if($isactive==True){ $status="Ativo"; }
	else { $status="Desativo"; }
	?>
	<ol class="breadcrumb mb-2 mt-1">
		<li class="breadcrumb-item"><a href="academiccal.html">Calendario Academico</a></li>
	</ol>
	<div class="row">
		<div class="col-sm-12">
			<div class="card shadow-lg pt-1 rounded">
				<div class="card-header bg-steel">Detalha
					<i class="fa fa-long-arrow-right"></i>
					<a class="btn btn-sm btn-info" href="academiccal-edit-<?php echo "$hashed"; ?>.html">Altera <i class="fa fa-edit"></i></a>
				</div>
				<div class="card-body">
					<h5><?php echo "$title"; ?></h5>
					<hr/>
					<table class="table table-sm">
						<tr><th>Data Publica</th><th>Pelo</th><th>Status</th></tr>
						<tr>
							<td><?php echo "$dtime"; ?></td>					
							<td><?php echo "$username"; ?></td>
							<td><?php echo "$status"; ?></td>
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
					 echo "<script>PDFObject.embed('../media/academiccal/$file#toolbar=0', '#pdfviewer');</script>"; ?>
				</div><!--end card-body-->
			</div><!--end card-->
		</div><!--end col-->
	</div><!--end row-->
<?php
break;

case "pdf": 
	$hashed=$_GET['hashed'];
	$file=$academiccal->viewAcademicCalEdit('file',$hashed);
	?>
	<div class="row">
		<div class="col-sm-12">
			<div id="pdfviewer"></div>
			<?php
			echo "<script src='static/js/pdfobject.js'></script>";
			echo "<script>PDFObject.embed('../media/academiccal/$file#toolbar=0', '#pdfviewer');</script>"; 
			?>
		</div>
	</div>
<?php
break;
}
?>