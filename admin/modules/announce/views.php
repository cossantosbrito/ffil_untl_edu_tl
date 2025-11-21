<?php
$control="modules/announce/control.php";
include_once 'include/f_combobox.php';
include_once 'include/f_date.php';

$tgl_sekarang = date("Ymd");
$tgl_skrg     = date("d");
$bln_sekarang = date("m");
$thn_sekarang = date("Y");
$jam_sekarang = date("H:i:s");

$users 		= new Users();
$announce 	= new Announce();
if (!$login->get_sesi())
{
header("location:login.html");
}

switch($_GET['act']){
	
default: ?>
	<div class="row">
		<div class="col-sm-12">
			<div class="card shadow-lg pt-1 rounded">
				<div class="card-header bg-steel">An&uacute;ncio
					<i class="fa fa-long-arrow-right"></i>
					<a class="btn btn-sm btn-info" href="announce-add.html">Aumenta <i class="fa fa-plus"></i></a>
				</div>
				<div class="card-body">
					<section id='no-more-tables'>
						<table class="table table-sm" id="example" width="100%" cellspacing="0">
							<thead>
								<tr>
									<th>Nu.</th>
									<th>Lingua</th>
									<th>Titulu</th>
									<th>Data Publica</th>
									<th>Status</th>
									<th>Publicado</th>
									<th>#</th>
								</tr>
							</thead>
							<tbody>
						<?php
						$no=1;
						$array=$announce->viewAnnounce();
						foreach($array as $r) {							
							$title = substr($r['title'], 0,60);
							$year = substr($r['date_posted'], 0,4);
							$month = getMonthPt(substr($r['date_posted'], 5,2));
							$date = substr($r['date_posted'], 8,2);
							?>
							<tr>
								<td data-title="Nu."><?php echo "$no"; ?></td>
								<td data-title="Lingua"><?php echo "$r[language]"; ?></td>
								<td data-title="Titulu">
									<?php 
									echo "<a href='announce-detail-$r[hashed].html'>$title</a>"; ?>
										
								</td>
								<td data-title="Data Publica">
									<?php 
									echo "$date de $month de $year";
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
									echo "<a class='btn btn-sm btn-info' href='$control?module=announce&act=publish&hashed=$r[hashed]'><i class='fa fa-send'></i></a> ";
								if($r['is_active']==1){
									echo "<a class='btn btn-sm btn-danger' href='$control?module=announce&act=disable&hashed=$r[hashed]'><i class='fa fa-ban'></i></a>";
								} else {
									echo "<a class='btn btn-sm btn-primary' href='$control?module=announce&act=enable&hashed=$r[hashed]'><i class='fa fa-check'></i></a>";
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
		<li class="breadcrumb-item"><a href="announce.html">An&uacute;ncio</a></li>
	</ol>
	<div class="row">
		<div class="col-sm-12">
			<div class="card shadow-lg pt-1 rounded">
				<div class="card-header bg-steel">Aumenta An&uacute;ncio</div>
				<div class="card-body">
					<form method="POST" action="<?php echo"$control?module=announce&act=input"; ?>"enctype="multipart/form-data">
					<?php 
					$array=$announce->viewAnnounceLast();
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
                    <div class="form-group row">
                    	<label class='col-sm-3 col-form-label' for="Data Publica">Data Publica</label>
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
					<div class='form-group row'>
						<label class='col-sm-3 col-form-label' for='Select File'>Select File</label>
						<div class='col-sm-9'>
							<input type='file' id='fupload' name='fupload' class='form-control' multiple='' >
						</div>
					</div>

                    <div class="form-group align-items-center justify-content-between mt-4 mb-0">
						<a class="btn btn-secondary btn-sm" href="announce.html"><i class="fa fa-close"></i> Cancela</a>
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
	$language=$announce->viewAnnounceEdit('language',$hashed);
	$title=$announce->viewAnnounceEdit('title',$hashed);
	$titleseo=$announce->viewAnnounceEdit('titleseo',$hashed);
	$content=html_entity_decode($announce->viewAnnounceEdit('content',$hashed));
	$place=$announce->viewAnnounceEdit('place',$hashed);
	$dateposted=$announce->viewAnnounceEdit('dateposted',$hashed);
	$file=$announce->viewAnnounceEdit('file',$hashed);
	?>
	<ol class="breadcrumb mb-2 mt-1">
		<li class="breadcrumb-item"><a href="announce.html">An&uacute;ncio</a></li>
	</ol>
	<div class="row">
		<div class="col-sm-12">
			<div class="card shadow-lg pt-1 rounded">
				<div class="card-header bg-steel">Altera An&uacute;ncio</div>
				<div class="card-body">
				<form method="POST" action="<?php echo"$control?module=announce&act=update"; ?>"enctype="multipart/form-data">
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
                    <div class="form-group row">
                    	<label class='col-sm-3 col-form-label' for="Data Publica">Data Publica</label>
                    	<div class='col-sm-9'>
                    		<div class="row">
                    			<div class="col-sm-2">
                    				<?php 
                    					$get_date=substr($dateposted,8,2);
										combotgl(1,31,'loron',$get_date);
									?>
                    			</div>
                    			<div class="col-sm-3">
                    				<?php 
                    					$get_month=substr($dateposted,5,2);
                    					combomonth(1,12,'fulan',$get_month);
                    				?>
                    			</div>
                    			<div class="col-sm-2">
                    				<?php 
                    					$get_year=substr($dateposted,0,4);
                    					combothn(1960,$thn_sekarang,'tinan',$get_year);
                    				?>
                    			</div>
                    		</div>
	                    </div>
                    </div>
					<div class='form-group row'>
						<label class='col-sm-3 col-form-label' for='Select File'>Select File</label>
						<div class='col-sm-9'>
							<small><strong>Atual ficheiro:</strong> </small><?php echo "$file <a href='announce-pdf-$hashed.html'><i class='fa fa-eye'></i></a>"; ?>
							<hr/>
							<input type='file' id='fupload' name='fupload' class='form-control' multiple=''>
						</div>
					</div>

					<div class="form-group align-items-center justify-content-between mt-4 mb-0">
						<a class="btn btn-secondary btn-sm" href="announce.html"><i class="fa fa-close"></i> Cancela</a>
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
	$announceid=$announce->viewAnnounceEdit('id',$hashed);
	$language=$announce->viewAnnounceEdit('language',$hashed);
	$title=$announce->viewAnnounceEdit('title',$hashed);
	$titleseo=$announce->viewAnnounceEdit('titleseo',$hashed);
	$content=html_entity_decode($announce->viewAnnounceEdit('content',$hashed));
	$place=$announce->viewAnnounceEdit('place',$hashed);
	$dateposted=$announce->viewAnnounceEdit('dateposted',$hashed);
	$file=$announce->viewAnnounceEdit('file',$hashed);
	$ispublish=$announce->viewAnnounceEdit('ispublish',$hashed);
	$isactive=$announce->viewAnnounceEdit('isactive',$hashed);
	$userid=$announce->viewAnnounceEdit('userid',$hashed);
	$username=strtoupper($users->viewUserEdit2('username',$userid));
	$year = substr($dateposted, 0,4);
	$month = getMonthPt(substr($dateposted, 5,2));
	$date = substr($dateposted, 8,2);
	if($isactive==True){ $status="Ativo"; }
	else { $status="Desativo"; }
	?>
	<ol class="breadcrumb mb-2 mt-1">
		<li class="breadcrumb-item"><a href="announce.html">An&uacute;ncio</a></li>
	</ol>
	<div class="row">
		<div class="col-sm-12">
			<div class="card shadow-lg pt-1 rounded">
				<div class="card-header bg-steel">Detalha An&uacute;ncio
					<i class="fa fa-long-arrow-right"></i>
					<a class="btn btn-sm btn-info" href="announce-edit-<?php echo "$hashed"; ?>.html">Altera <i class="fa fa-edit"></i></a>
					<a class="btn btn-sm btn-info" href="<?php echo "$control?module=announce&act=publish&hashed=$hashed"?>">Publica <i class="fa fa-send"></i></a>
					<a class="btn btn-sm btn-success" href="<?php echo "$control?module=announce&act=enable&hashed=$hashed"?>">Ativa <i class="fa fa-check"></i></a>
					<a class="btn btn-sm btn-danger" href="<?php echo "$control?module=announce&act=disable&hashed=$hashed"?>">Desativa <i class="fa fa-ban"></i></a>
				</div>
				<div class="card-body">
					<h5><?php echo "$title"; ?></h5>
					<hr/>
					<table class="table table-sm">
						<tr><th>Data Publica</th><th>Pelo</th><th>Status</th><th>Publicado</th></tr>
						<tr>
							<td><?php echo "$date de $month de $year"; ?></td>					
							<td><?php echo "$username"; ?></td>
							<td><?php echo "$status"; ?></td>
							<td><?php if ($ispublish==True) { echo "<i class='fa fa-check'></i>"; } else { echo "<i class='fa fa-ban'></i>"; } ?></td>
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
					 echo "<script>PDFObject.embed('../media/announce/$file#toolbar=0', '#pdfviewer');</script>"; ?>
				</div><!--end card-body-->
			</div><!--end card-->
		</div><!--end col-->
	</div><!--end row-->
<?php
break;

case "pdf": 
	$hashed=$_GET['hashed'];
	$file=$announce->viewAnnounceEdit('file',$hashed);
	?>
	<div class="row">
		<div class="col-sm-12">
			<div id="pdfviewer"></div>
			<?php
			echo "<script src='static/js/pdfobject.js'></script>";
			echo "<script>PDFObject.embed('../media/announce/$file#toolbar=0', '#pdfviewer');</script>"; 
			?>
		</div>
	</div>
<?php
break;
}
?>