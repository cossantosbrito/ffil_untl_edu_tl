<?php
$control = "modules/cooperation/control.php";
include_once 'include/f_combobox.php';
include_once 'include/f_date.php';

$tgl_sekarang = date("Ymd");
$tgl_skrg     = date("d");
$bln_sekarang = date("m");
$thn_sekarang = date("Y");
$jam_sekarang = date("H:i:s");

$users 	= new Users();
$cooperation = new Cooperation();
if (!$login->get_sesi()) {
	header("location:login.html");
}

switch ($_GET['act']) {

	default: ?>
		<div class="row">
			<div class="col-sm-12">
				<div class="card shadow-lg pt-1 rounded">
					<div class="card-header bg-steel">Coopera&#231;&#227;o
						<i class="fa fa-long-arrow-right"></i>
						<a class="btn btn-sm btn-info" href="cooperation-add.html">Aumenta <i class="fa fa-plus"></i></a>
					</div>
					<div class="card-body">
						<section id='no-more-tables'>
							<table class="table table-sm" id="example" width="100%" cellspacing="0">
								<thead>
									<tr>
										<th>Nu.</th>
										<th>Coopera&#231;&#3227;o</th>
										<th>Tipo</th>
									</tr>
								</thead>
								<tbody>
									<?php
									$no = 1;
									$array = $cooperation->viewCooperation();
									foreach ($array as $r) {
									?>
										<tr>
											<td data-title="Nu."><?php echo "$no"; ?></td>
											<td data-title="Com"><?php echo "<a href='cooperation-detail-$r[hashed].html'>$r[coop_with]</a>"; ?></td>
											<td data-title="Tipo"><?php echo "$r[coop_type]"; ?></td>
										</tr>
									<?php
										$no++;
									}
									?>
								</tbody>
							</table>
						</section>
					</div>
					<!--end card-body-->
				</div>
				<!--end card-->
			</div>
			<!--end col-->
		</div>
		<!--end row-->
	<?php
		break;

	case "add": ?>
		<ol class="breadcrumb mb-2 mt-1">
			<li class="breadcrumb-item"><a href="cooperation.html">Coopera&#231;&#227;o</a></li>
		</ol>
		<div class="row">
			<div class="col-sm-12">
				<div class="card shadow-lg pt-1 rounded">
					<div class="card-header bg-steel">Aumenta Coopera&#231;&#227;o</div>
					<div class="card-body">
						<form method="POST" action="<?php echo "$control?module=cooperation&act=input"; ?>">
							<?php
							$lastid1 = $cooperation->viewCooperationLast('lastid');
								$lastid = $lastid1 + 1;
								echo "<input type='hidden' name='lastid' value='$lastid'>";
							
							?>
							<div class='form-group row'>
								<label class='col-sm-3 col-form-label' for='Com'>Coopera&#231;&#227</label>
								<div class='col-sm-9'>
									<input type="text" class="form-control" id="coopwith" name="coopwith" placeholder="Com" required="required" />
								</div>
							</div>
							<div class='form-group row'>
								<label class='col-sm-3 col-form-label' for='Tipo'>Tipo</label>
								<div class='col-sm-3'>
									<select name='cooptype' class='form-control' required>
										<option value="">---</option>
										<option value="Nacional">Nacional</option>
										<option value="Internacional">Internacional</option>
									</select>
								</div>
							</div>
							<div class='form-group row'>
								<label class='col-sm-3 col-form-label' for='Conteudo'>Content</label>
								<div class='col-sm-9'>
									<textarea class='form-control' name='content' id='content' rows='5'></textarea>
								</div>
							</div>
							<div class="form-group row">
								<label class='col-sm-3 col-form-label' for="Data Come&#231;a">Data Come&#231;a</label>
								<div class='col-sm-9'>
									<div class="row">
										<div class="col-sm-2">
											<?php combotgl(1, 31, 'loron', $tgl_skrg); ?>
										</div>
										<div class="col-sm-3">
											<?php combomonth(1, 12, 'fulan', $bln_sekarang); ?>
										</div>
										<div class="col-sm-2">
											<?php combothn(2015, 2030, 'tinan', $thn_sekarang); ?>
										</div>
									</div>
								</div>
							</div>
							<div class="form-group row">
								<label class='col-sm-3 col-form-label' for="Data Remata">Data Remata</label>
								<div class='col-sm-9'>
									<div class="row">
										<div class="col-sm-2">
											<?php combotgl(1, 31, 'loron2', $tgl_skrg); ?>
										</div>
										<div class="col-sm-3">
											<?php combomonth(1, 12, 'fulan2', $bln_sekarang); ?>
										</div>
										<div class="col-sm-2">
											<?php combothn(2015, 2030, 'tinan2', $thn_sekarang); ?>
										</div>
									</div>
								</div>
							</div>

							<div class="form-group align-items-center justify-content-between mt-4 mb-0">
								<a class="btn btn-secondary btn-sm" href="cooperation.html"><i class="fa fa-close"></i> Cancela</a>
								<button class="btn btn-sm btn-info" type="submit">Guarda <i class="fa fa-save"></i></button>
							</div>
						</form>
					</div>
					<!--end card-body-->
				</div>
				<!--end card-->
			</div>
			<!--end col-->
		</div>
		<!--end row-->
	<?php
		break;

	case "edit":
		$hashed = $_GET['hashed'];
		$coopwith = $cooperation->viewCooperationEdit('coopwith', $hashed);
		$cooptype = $cooperation->viewCooperationEdit('cooptype', $hashed);
		$content = $cooperation->viewCooperationEdit('content', $hashed);
		$startdate = $cooperation->viewCooperationEdit('startdate', $hashed);
		$enddate = $cooperation->viewCooperationEdit('enddate', $hashed);
	?>
		<ol class="breadcrumb mb-2 mt-1">
			<li class="breadcrumb-item"><a href="cooperation.html">Coopera&#231;&#227;o</a></li>
		</ol>
		<div class="row">
			<div class="col-sm-12">
				<div class="card shadow-lg pt-1 rounded">
					<div class="card-header bg-steel">Altera Coopera&#231;&#227;o</div>
					<div class="card-body">
						<form method="POST" action="<?php echo "$control?module=cooperation&act=update"; ?>" enctype="multipart/form-data">
							<?php echo "<input type='hidden' name='hashed' value='$hashed'>"; ?>

							<div class='form-group row'>
								<label class='col-sm-3 col-form-label' for='Com'>Com</label>
								<div class='col-sm-9'>
									<input type="text" class="form-control" id="coopwith" name="coopwith" placeholder="Com" required="required" value="<?php echo "$coopwith"; ?>" />
								</div>
							</div>
							<div class='form-group row'>
								<label class='col-sm-3 col-form-label' for='L&#237;ngua'>L&#237;ngua</label>
								<div class='col-sm-3'>
									<select name='cooptype' class='form-control' required>
										<option value="">---</option>
										<?php
										if ($cooptype == 'Nacional') {
											echo "<option value='Nacional' selected>Nacional</option>";
											echo "<option value='Internacional'>Internacional</option>";
										} else {
											echo "<option value='Nacional'>Nacional</option>";
											echo "<option value='Internacional' selected>Internacional</option>";
										}
										?>
									</select>
								</div>
							</div>
							<div class='form-group row'>
								<label class='col-sm-3 col-form-label' for='Conteudo'>Content</label>
								<div class='col-sm-9'>
									<textarea class='form-control' name='content' id='content' rows='5'><?php echo $content; ?></textarea>
								</div>
							</div>
							<div class="form-group row">
								<label class='col-sm-3 col-form-label' for="Data Come&#231;a">Data Come&#231;a</label>
								<div class='col-sm-9'>
									<div class="row">
										<div class="col-sm-2">
											<?php
											$get_date = substr("$startdate", 8, 2);
											combotgl(1, 31, 'loron', $get_date);
											?>
										</div>
										<div class="col-sm-3">
											<?php
											$get_month = substr("$startdate", 5, 2);
											combomonth(1, 12, 'fulan', $get_month);
											?>
										</div>
										<div class="col-sm-2">
											<?php
											$get_year = substr("$startdate", 0, 4);
											combothn(2015, 2030, 'tinan', $get_year);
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
											$get_date = substr("$enddate", 8, 2);
											combotgl(1, 31, 'loron2', $get_date);
											?>
										</div>
										<div class="col-sm-3">
											<?php
											$get_month = substr("$enddate", 5, 2);
											combomonth(1, 12, 'fulan2', $get_month);
											?>
										</div>
										<div class="col-sm-2">
											<?php
											$get_year = substr("$enddate", 0, 4);
											combothn(2015, 2030, 'tinan2', $get_year);
											?>
										</div>
									</div>
								</div>
							</div>

							<div class="form-group align-items-center justify-content-between mt-4 mb-0">
								<a class="btn btn-secondary btn-sm" href="cooperation.html"><i class="fa fa-close"></i> Cancel</a>
								<button class="btn btn-sm btn-info" type="submit">Save <i class="fa fa-save"></i></button>
							</div>
						</form>
					</div>
					<!--end card-body-->
				</div>
				<!--end card-->
			</div>
			<!--end col-->
		</div>
		<!--end row-->
	<?php
		break;

	case "detail":
		$hashed = $_GET['hashed'];
		$coopid = $cooperation->viewCooperationEdit('id', $hashed);
		$coopwith = $cooperation->viewCooperationEdit('coopwith', $hashed);
		$cooptype = $cooperation->viewCooperationEdit('cooptype', $hashed);
		$startdate = $cooperation->viewCooperationEdit('startdate', $hashed);
		$enddate = $cooperation->viewCooperationEdit('enddate', $hashed);
		$dateposted = $cooperation->viewCooperationEdit('dateposted', $hashed);
		$image = $cooperation->viewCooperationEdit('image', $hashed);
		$isactive = $cooperation->viewCooperationEdit('isactive', $hashed);
		$userid = $cooperation->viewCooperationEdit('userid', $hashed);
		$username = strtoupper($users->viewUserEdit2('username', $userid));
		$year1 = substr($startdate, 0, 4);
		$month1 = getMonthPt(substr($startdate, 5, 2));
		$date1 = substr($startdate, 8, 2);
		$year2 = substr($enddate, 0, 4);
		$month2 = getMonthPt(substr($enddate, 5, 2));
		$date2 = substr($enddate, 8, 2);
		$year3 = substr($dateposted, 0, 4);
		$month3 = getMonthPt(substr($dateposted, 5, 2));
		$date3 = substr($dateposted, 8, 2);
		if ($isactive == True) {
			$status = "Ativo";
		} else {
			$status = "Desativo";
		}
	?>
		<ol class="breadcrumb mb-2 mt-1">
			<li class="breadcrumb-item"><a href="cooperation.html">Coopera&#231;&#227;o</a></li>
		</ol>
		<div class="row">
			<div class="col-sm-12">
				<div class="card shadow-lg pt-1 rounded">
					<div class="card-header bg-steel">Detalha Coopera&#231;&#227;o
						<i class="fa fa-long-arrow-right"></i>
						<a class="btn btn-sm btn-info" href="cooperation-edit-<?php echo "$hashed"; ?>.html">Altera <i class="fa fa-edit"></i></a>
						<a class="btn btn-sm btn-success" href="<?php echo "$control?module=cooperation&act=enable&hashed=$hashed" ?>">Ativa <i class="fa fa-check"></i></a>
						<a class="btn btn-sm btn-danger" href="<?php echo "$control?module=cooperation&act=disable&hashed=$hashed" ?>">Desativa <i class="fa fa-ban"></i></a>
					</div>
					<div class="card-body">
						<div class="row">
							<div class="col-sm-7">
								<h5><small><strong>Coopera&#231;&#227;o Com: </strong></small></h5>
								<h1><?php echo "$coopwith"; ?></h1>
								<p><small><strong>N&#237;vel </strong> <?php echo "$cooptype"; ?></small></p>
								<p><small><strong>Periodo </strong> <?php echo "$date1 de $month1 de $year1 at&#233; $date2 de $month2 de $year2"; ?></small></p>
								<p><small>Status :</small> <?php echo $status; ?></p>
								<hr />
							</div>
							<!--end col-->
							<div class="col-sm-5">
								<h6>LOGO <a href="cooperation-image-<?php echo "$hashed"; ?>.html"><i class="fa fa-edit"></i></a></h6>
								<hr />
								<?php echo "<img src='../media/cooperation/$image' class='img-rounded mb-2 img-fluid'>"; ?>
							</div>
							<!--end col-->
						</div>
						<!--end row-->
					</div>
					<!--end card-body-->
				</div>
				<!--end card-->
			</div>
			<!--end col-->
		</div>
		<!--end row-->
	<?php
		break;

	case "image":
		$hashed = $_GET['hashed'];
		$image = $cooperation->viewCooperationEdit('image', $hashed);
	?>
		<ol class="breadcrumb mb-2 mt-1">
			<li class="breadcrumb-item"><a href="cooperation.html">Coopera&#231;&#227;o</a></li>
			<li class="breadcrumb-item"><a href="cooperation-detail-<?php echo "$hashed-$temaseo"; ?>.html">Detalha</a></li>
		</ol>
		<div class="row">
			<div class="col-sm-12">
				<?php if ($_SESSION['level'] == 'admin') { ?>
					<div class="card shadow-lg pt-1 rounded">
						<div class="card-header bg-steel">Altera Imagen</div>
						<div class="card-body">
							<h4><?php echo "$title"; ?></h4>
							<hr />
							<form method="POST" action="<?php echo "$control?module=cooperation&act=image"; ?>" enctype='multipart/form-data'>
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
										<img src='<?php echo "../media/cooperation/$image"; ?>'>
									</div>
									<div class='col-sm-6'>
										<img id="output" />
									</div>
								</div>

								<div class="form-group align-items-center justify-content-between mt-4 mb-0">
									<?php
									echo "<a class='btn btn-secondary btn-sm' href='cooperation-detail-$hashed.html'><i class='fa fa-close'></i> Cancela</a>";
									?>
									<button class="btn btn-sm btn-info" type="submit">Guarda <i class="fa fa-save"></i></button>
								</div>
							</form>
						</div>
						<!--end card-body-->
					</div>
					<!--end card-->
				<?php } else {
					echo "<h1>You don't have permission to access this page (403)</h1> <p>Please verify your account by contact the system administrator!</p>";
				} ?>
			</div>
			<!--end col-->
		</div>
		<!--end row-->
<?php
		break;
}
?>