<?php
$control="modules/program/control.php";
include_once 'include/f_combobox.php';
include_once 'include/f_date.php';

$tgl_sekarang = date("Ymd");
$tgl_skrg     = date("d");
$bln_sekarang = date("m");
$thn_sekarang = date("Y");
$jam_sekarang = date("H:i:s");

$users 	= new Users();
$program = new Program();
if (!$login->get_sesi())
{
header("location:login.html");
}

switch($_GET['act']){
	
default: ?>
	<div class="row">
		<div class="col-sm-12">
			<div class="card shadow-lg pt-1 rounded">
				<div class="card-header bg-steel">Programas
					<i class="fa fa-long-arrow-right"></i>
					<a class="btn btn-sm btn-info" href="program-add.html">Aumenta <i class="fa fa-plus"></i></a>
				</div>
				<div class="card-body">
					<section id='no-more-tables'>
						<table class="table table-sm" id="example" width="100%" cellspacing="0">
							<thead>
								<tr>
									<th>Nu.</th>
									<th>Lingua</th>
									<th>Tema</th>
									<th>Lugar</th>
									<th>Data Programa</th>
									<th>Status</th>
									<th>Publicado</th>
									<th>#</th>
								</tr>
							</thead>
							<tbody>
						<?php
						$no=1;
						$array=$program->viewProgram();
						foreach($array as $r) {							
							$tema = substr($r['tema'], 0,60);
							$year1 = substr($r['start_date'], 0,4);
							$month1 = getMonthPt(substr($r['start_date'], 5,2));
							$date1 = substr($r['start_date'], 8,2);
							$year2 = substr($r['end_date'], 0,4);
							$month2 = getMonthPt(substr($r['end_date'], 5,2));
							$date2 = substr($r['end_date'], 8,2);
							?>
							<tr>
								<td data-title="Nu."><?php echo "$no"; ?></td>
								<td data-title="Lingua"><?php echo "$r[language]"; ?></td>
								<td data-title="Tema">
									<?php 
									echo "<a href='program-detail-$r[hashed]-$r[tema_seo].html'>$tema</a>"; ?>
										
								</td>
								<td data-title="Lugar"><?php echo "$r[place]"; ?></td>
								<td data-title="Data Come&#231;ar">
									<?php 
									echo "$date1 de $month1 de $year1<br/>";
									if ($r['start_date']<>$r['end_date']) {
									echo " ate $date2 de $month2 de $year2";
									}
									?>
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
									echo "<a class='btn btn-sm btn-info' href='$control?module=program&act=publish&hashed=$r[hashed]'><i class='fa fa-send'></i></a> ";
								if($r['is_active']==1){
									echo "<a class='btn btn-sm btn-danger' href='$control?module=program&act=disable&hashed=$r[hashed]'><i class='fa fa-ban'></i></a>";
								} else {
									echo "<a class='btn btn-sm btn-primary' href='$control?module=program&act=enable&hashed=$r[hashed]'><i class='fa fa-check'></i></a>";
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
		<li class="breadcrumb-item"><a href="program.html">Programas</a></li>
	</ol>
	<div class="row">
		<div class="col-sm-12">
			<div class="card shadow-lg pt-1 rounded">
				<div class="card-header bg-steel">Aumenta Programa</div>
				<div class="card-body">
					<form method="POST" action="<?php echo"$control?module=program&act=input"; ?>"enctype="multipart/form-data">
					<?php 
					$array=$program->viewProgramLast();
					foreach($array as $rid) { $lastid=$rid['lastid']+1; echo "<input type='hidden' name='lastid' value='$lastid'>"; }
					?>
					<div class='form-group row'>
						<label class='col-sm-3 col-form-label' for='L&#237;ngua'>L&#237;ngua</label>
						<div class='col-sm-3'>
							<select name='language' class='form-control' required>
	                		<option value="">---</option>
							<option value="Portugues">Portugues</option>
							<option value="English">English</option>
	                	</select>
						</div>
					</div>
					<div class='form-group row'>
						<label class='col-sm-3 col-form-label' for='Tema'>Tema</label>
						<div class='col-sm-9'>
							<input type="text" class="form-control" id="tema" name="tema" placeholder="Tema" required="required"/>
						</div>
					</div>
					<div class='form-group row'>
						<label class='col-sm-3 col-form-label' for='Conteudo'>Conteudo</label>
						<div class='col-sm-9'>
							<textarea class='form-control' name='content' id='content' rows='5'></textarea>
						</div>
					</div>
					<div class='form-group row'>
						<label class='col-sm-3 col-form-label' for='Lugar'>Lugar</label>
						<div class='col-sm-9'>
							<input type="text" class="form-control" id="place" name="place" placeholder="Lugar"/>
						</div>
					</div>
                    <div class="form-group row">
                    	<label class='col-sm-3 col-form-label' for="Data Come&#231;a">Data Come&#231;a</label>
                    	<div class='col-sm-9'>
                    		<div class="row">
                    			<div class="col-sm-2">
                    				<?php combotgl(1,31,'loron',$tgl_skrg); ?>
                    			</div>
                    			<div class="col-sm-3">
                    				<?php combomonth(1,12,'fulan',$bln_sekarang); ?>
                    			</div>
                    			<div class="col-sm-2">
                    				<?php combothn(1960,$thn_sekarang,'tinan',$thn_sekarang); ?>
                    			</div>
                    		</div>
	                    </div>
                    </div>
                    <div class="form-group row">
                    	<label class='col-sm-3 col-form-label' for="Data Remata">Data Remata</label>
                    	<div class='col-sm-9'>
                    		<div class="row">
                    			<div class="col-sm-2">
                    				<?php combotgl(1,31,'loron2',$tgl_skrg); ?>
                    			</div>
                    			<div class="col-sm-3">
                    				<?php combomonth(1,12,'fulan2',$bln_sekarang); ?>
                    			</div>
                    			<div class="col-sm-2">
                    				<?php combothn(1960,$thn_sekarang,'tinan2',$thn_sekarang); ?>
                    			</div>
                    		</div>
	                    </div>
                    </div>
					<div class='form-group row'>
						<label class='col-sm-3 col-form-label' for='Horas'>Horas</label>
						<div class='col-sm-8'>
							<div class="row">
								<div class="col-sm-4">
									<input type="time" class="form-control" id="start_time" name="start_time" placeholder="Horas Come&#231;a"/>
								</div>
								<div class="col-sm-4">
									<input type="time" class="form-control" id="end_time" name="end_time" placeholder="Horas Remata"/>
								</div>
							</div>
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
	$language=$program->viewProgramEdit('language',$hashed);
	$tema=$program->viewProgramEdit('tema',$hashed);
	$temaseo=$program->viewProgramEdit('temaseo',$hashed);
	$content=html_entity_decode($program->viewProgramEdit('content',$hashed));
	$place=$program->viewProgramEdit('place',$hashed);
	$startdate=$program->viewProgramEdit('startdate',$hashed);
	$enddate=$program->viewProgramEdit('enddate',$hashed);
	$starttime=$program->viewProgramEdit('starttime',$hashed);
	$endtime=$program->viewProgramEdit('endtime',$hashed);
	?>
	<ol class="breadcrumb mb-2 mt-1">
		<li class="breadcrumb-item"><a href="program.html">Programas</a></li>
	</ol>
	<div class="row">
		<div class="col-sm-12">
			<div class="card shadow-lg pt-1 rounded">
				<div class="card-header bg-steel">Altera Actividade</div>
				<div class="card-body">
				<form method="POST" action="<?php echo"$control?module=program&act=update"; ?>"enctype="multipart/form-data">
					<?php echo "<input type='hidden' name='hashed' value='$hashed'>"; ?>
					
					<div class='form-group row'>
						<label class='col-sm-3 col-form-label' for='L&#237;ngua'>L&#237;ngua</label>
						<div class='col-sm-3'>
							<select name='language' class='form-control' required>
	                		<option value="">---</option>
							<?php
                    		if ($language=='Portugues'){
							echo "<option value='Portugues' selected>Portugues</option>";
							echo "<option value='English'>English</option>";
							} else {
							echo "<option value='Portugues'>Portugues</option>";
							echo "<option value='English' selected>English</option>";
							}
						?>
	                	</select>
						</div>
					</div>
					<div class='form-group row'>
						<label class='col-sm-3 col-form-label' for='Tema'>Tema</label>
						<div class='col-sm-9'>
							<input type="text" class="form-control" id="tema" name="tema" placeholder="Tema" required="required" value="<?php echo "$tema";?>" />
						</div>
					</div>
					<div class='form-group row'>
						<label class='col-sm-3 col-form-label' for='Conteudo'>Conteudo</label>
						<div class='col-sm-9'>
							<textarea class='form-control' name='content' id='content' name='content' rows='5'><?php echo $content; ?></textarea>
						</div>
					</div>
					<div class='form-group row'>
						<label class='col-sm-3 col-form-label' for='Lugar'>Lugar</label>
						<div class='col-sm-6'>
							<input type="text" class="form-control" id="place" name="place" placeholder="Lugar" required="required" value="<?php echo "$place"; ?>" />
						</div>
					</div>
                    <div class="form-group row">
                    	<label class='col-sm-3 col-form-label' for="Data Come&#231;a">Data Come&#231;a</label>
                    	<div class='col-sm-9'>
                    		<div class="row">
                    			<div class="col-sm-2">
                    				<?php 
                    					$get_date=substr("$startdate",8,2);
										combotgl(1,31,'loron',$get_date);
									?>
                    			</div>
                    			<div class="col-sm-3">
                    				<?php 
                    					$get_month=substr("$startdate",5,2);
                    					combomonth(1,12,'fulan',$get_month);
                    				?>
                    			</div>
                    			<div class="col-sm-2">
                    				<?php 
                    					$get_year=substr("$startdate",0,4);
                    					combothn(1960,$thn_sekarang,'tinan',$get_year);
                    				?>
                    			</div>
                    		</div>
	                    </div>
                    </div>
                    <div class="form-group row">
                    	<label class='col-sm-3 col-form-label' for="Data Remata">Data Remata</label>
                    	<div class='col-sm-9'>
                    		<div class="row">
                    			<div class="col-sm-2">
                    				<?php 
                    					$get_date=substr("$enddate",8,2);
										combotgl(1,31,'loron2',$get_date);
									?>
                    			</div>
                    			<div class="col-sm-3">
                    				<?php 
                    					$get_month=substr("$enddate",5,2);
                    					combomonth(1,12,'fulan2',$get_month);
                    				?>
                    			</div>
                    			<div class="col-sm-2">
                    				<?php 
                    					$get_year=substr("$enddate",0,4);
                    					combothn(1960,$thn_sekarang,'tinan2',$get_year);
                    				?>
                    			</div>
                    		</div>
	                    </div>
                    </div>
					<div class='form-group row'>
						<label class='col-sm-3 col-form-label' for='Horas'>Horas</label>
						<div class='col-sm-8'>
							<div class="row">
								<div class="col-sm-4">
									<input type="time" class="form-control" id="start_time" name="start_time" placeholder="Horas Come&#231;a" value="<?php echo "$starttime"; ?>" />
								</div>
								<div class="col-sm-4">
									<input type="time" class="form-control" id="end_time" name="end_time" placeholder="Horas Remata" value="<?php echo "$endtime"; ?>" />
								</div>
							</div>
						</div>
					</div>

					<div class="form-group align-items-center justify-content-between mt-4 mb-0">
						<a class="btn btn-secondary btn-sm" href="program.html"><i class="fa fa-close"></i> Cancel</a>
						<button class="btn btn-sm btn-info" type="submit">Save <i class="fa fa-save"></i></button>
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
	$programid=$program->viewProgramEdit('id',$hashed);
	$language=$program->viewProgramEdit('language',$hashed);
	$tema=strtoupper($program->viewProgramEdit('tema',$hashed));
	$temaseo=$program->viewProgramEdit('temaseo',$hashed);
	$content=html_entity_decode($program->viewProgramEdit('content',$hashed));
	$place=$program->viewProgramEdit('place',$hashed);
	$startdate=$program->viewProgramEdit('startdate',$hashed);
	$enddate=$program->viewProgramEdit('enddate',$hashed);
	$starttime=$program->viewProgramEdit('starttime',$hashed);
	$endtime=$program->viewProgramEdit('endtime',$hashed);
	$dateposted=$program->viewProgramEdit('dateposted',$hashed);
	$ispublish=$program->viewProgramEdit('ispublish',$hashed);
	$isactive=$program->viewProgramEdit('isactive',$hashed);
	$userid=$program->viewProgramEdit('userid',$hashed);
	$username=strtoupper($users->viewUserEdit2('username',$userid));
	$image=$program->viewProgramEdit('image',$hashed);
	$year1 = substr($startdate, 0,4);
	$month1 = getMonthPt(substr($startdate, 5,2));
	$date1 = substr($startdate, 8,2);
	$year2 = substr($enddate, 0,4);
	$month2 = getMonthPt(substr($enddate, 5,2));
	$date2 = substr($enddate, 8,2);
	$year3 = substr($dateposted, 0,4);
	$month3 = getMonthPt(substr($dateposted, 5,2));
	$date3 = substr($dateposted, 8,2);
	$image=$program->viewProgramEdit('image',$hashed);
	$file=$program->viewProgramEdit('file',$hashed);
	if($isactive==True){ $status="Ativo"; }
	else { $status="Desativo"; }
	?>
	<ol class="breadcrumb mb-2 mt-1">
		<li class="breadcrumb-item"><a href="program.html">Programas</a></li>
	</ol>
	<div class="row">
		<div class="col-sm-12">
			<div class="card shadow-lg pt-1 rounded">
				<div class="card-header bg-steel">Detalha Programa
					<i class="fa fa-long-arrow-right"></i>
					<a class="btn btn-sm btn-info" href="program-edit-<?php echo "$hashed"; ?>.html">Altera <i class="fa fa-edit"></i></a>
					<a class="btn btn-sm btn-info" href="<?php echo "$control?module=program&act=publish&hashed=$hashed"?>">Publica <i class="fa fa-send"></i></a>
					<a class="btn btn-sm btn-success" href="<?php echo "$control?module=program&act=enable&hashed=$hashed"?>">Ativa <i class="fa fa-check"></i></a>
					<a class="btn btn-sm btn-danger" href="<?php echo "$control?module=program&act=disable&hashed=$hashed"?>">Desativa <i class="fa fa-ban"></i></a>
				</div>
				<div class="card-body">
					<h5><?php echo "$tema"; ?></h5>
					<hr/>
					<table class="table table-sm">
						<tr><th>Data Programa</th><th>Horas</th><th>Lugar</th><th>Status</th><th>Publicado</th></tr>
						<tr>
							<td>
							<?php echo "$date1 de $month1 de $year1";
							if ($startdate<>$enddate){
								echo "at&#233; $date2 de $month2 de $year2";
							}
							?>
							</td>
							<td>
							<?php 
							if (!empty($starttime)) {
								echo "$starttime HTL";
								if ($starttime<>$endtime) {
									echo " at&#233; $endtime HTL";
								}
							} else { echo "<i>None</i>"; }
							?>	
							</td>
							<td><?php echo "$place"; ?></td>
							<td><?php echo "$status"; ?></td>
							<td><?php if ($ispublish==True) { echo "<i class='fa fa-check'></i>"; } else { echo "<i class='fa fa-ban'></i>"; } ?></td>
						</tr>
					</table>
					<p><small><strong>Conteudo: </strong></small> <?php echo "$content"; ?></p>
					<p><small><strong>Publicar pelo </strong> <?php echo "$username no dia $date3 de $month3 de $year3"; ?></small></p>
					<hr/>
					<div class="row">
						<div class="col-sm-7">
							<h6>PDF <a href="program-file-<?php echo "$hashed"; ?>.html"><i class="fa fa-edit"></i></a></h6>
							<hr/>
							<div id="pdfviewer"></div>
						</div><!--end col-->
						<div class="col-sm-5">
							<h6>IMAGEN <a href="program-image-<?php echo "$hashed"; ?>.html"><i class="fa fa-edit"></i></a></h6>
							<hr/>
							<?php echo "<img src='../media/program/_$image' class='img-rounded mb-2' width='100%'>"; ?>
						</div><!--end col-->						
					</div><!--end row-->
					<?php
					echo "<script src='static/js/pdfobject.js'></script>";
					 echo "<script>PDFObject.embed('../media/program/$file#toolbar=0', '#pdfviewer');</script>"; ?>
				</div><!--end card-body-->
			</div><!--end card-->
		</div><!--end col-->
	</div><!--end row-->
<?php
break;

case "image": 
	$hashed=$_GET['hashed'];
	$temaseo=$program->viewProgramEdit('temaseo',$hashed);
	$image=$program->viewProgramEdit('image',$hashed);
	?>
	<ol class="breadcrumb mb-2 mt-1">
		<li class="breadcrumb-item"><a href="program.html">Programas</a></li>
		<li class="breadcrumb-item"><a href="program-detail-<?php echo "$hashed-$temaseo";?>.html">Detalha</a></li>
	</ol>
	<div class="row">
		<div class="col-sm-12">
	<?php if ($_SESSION['level']=='admin'){ ?>
			<div class="card shadow-lg pt-1 rounded">
				<div class="card-header bg-steel">Altera Imagen Programa</div>
				<div class="card-body">
					<h4><?php echo "$title";?></h4>
					<hr/>
				<form method="POST" action="<?php echo"$control?module=program&act=image"; ?>"enctype='multipart/form-data'>
				<?php 
				echo "<input type='hidden' name='hashed' value='$hashed'>";
				?>
				<div class='form-group row'>
					<label class='col-sm-3 col-form-label' for='Select Image'>Select Image</label>
					<div class='col-sm-9'>
						<input type='file' id='fupload' name='fupload' class='form-control' multiple='' required="required">
					</div>
				</div>
				<div class='form-group row'>
					<div class='col-sm-6'>
						<img src='<?php echo "../media/about/_$image"; ?>'>
					</div>
					<div class='col-sm-6'>
						<img id="output" width="400"/>
					</div>
				</div>

                <div class="form-group align-items-center justify-content-between mt-4 mb-0">
				<?php
				echo "<a class='btn btn-secondary btn-sm' href='program-detail-$hashed-$temaseo.html'><i class='fa fa-close'></i> Cancela</a>";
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

case "file": 
	$hashed=$_GET['hashed'];
	$tema=$program->viewProgramEdit('tema',$hashed);
	$temaseo=$program->viewProgramEdit('temaseo',$hashed);
	$file=$program->viewProgramEdit('file=',$hashed);
	?>
	<ol class="breadcrumb mb-2 mt-1">
		<li class="breadcrumb-item"><a href="program.html">Programas</a></li>
		<li class="breadcrumb-item"><a href="program-detail-<?php echo "$hashed-$temaseo";?>.html">Detalha</a></li>
	</ol>
	<div class="row">
		<div class="col-sm-12">
	<?php if ($_SESSION['level']=='admin'){ ?>
			<div class="card shadow-lg pt-1 rounded">
				<div class="card-header bg-steel">Altera Ficheiro da Programa</div>
				<div class="card-body">
					<h4><?php echo "$tema";?></h4>
					<hr/>
				<form method="POST" action="<?php echo"$control?module=program&act=file"; ?>"enctype='multipart/form-data'>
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
				echo "<a class='btn btn-secondary btn-sm' href='program-detail-$hashed-$temaseo.html'><i class='fa fa-close'></i> Cancela</a>";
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