<?php
$control = "modules/staff/control.php";
$control2 = "modules/staff/control_academic.php";
include_once 'include/f_combobox.php';
include_once 'include/f_date.php';

$tgl_sekarang = date("Ymd");
$tgl_skrg     = date("d");
$bln_sekarang = date("m");
$thn_sekarang = date("Y");
$jam_sekarang = date("H:i:s");

$staff 			= new Staff();
$staffpos 		= new StaffPos();
$staffdep 		= new StaffDep();
$staffaca 		= new StaffAca();
$staffgrade		= new StaffGrade();
$department 	= new Department();
$mun			= new Mun();
$position		= new Position();
$acalevel		= new AcademicLevel();
$grade			= new Grade();
if (!$login->get_sesi()) {
	header("location:login.html");
}

switch ($_GET['act']) {

	default: ?>
		<div class="row">
			<div class="col-sm-12">
				<?php if ($_SESSION['level'] == 'admin') { ?>
					<div class="card shadow-lg pt-1 rounded">
						<div class="card-header">Docentes & Pessoal Administrativos
							<i class="fa fa-long-arrow-right"></i>
							<a class="btn btn-sm btn-success" href="staff-add.html">Aumenta <i class="fa fa-plus"></i></a>
						</div>
						<div class="card-body">
							<a class="btn btn-sm btn-info" href="staff.html">Geral</a>
							<a class="btn btn-sm btn-info" href="staff-lecturer.html">Pessoal Docentes</a>
							<a class="btn btn-sm btn-info" href="staff-administrative.html">Pessoal Administrativos</a>
							<hr />
							<section id='no-more-tables'>
								<table class="table table-sm" id="example" width="100%" cellspacing="0">
									<thead>
										<tr>
											<th>NU.</th>
											<th>Nome</th>
											<th>Sexo</th>
											<th>Departamento</th>
											<th>Posis&#227;o</th>
											<th>#</th>
										</tr>
									</thead>
									<tbody>
										<?php
										$no = 1;
										$array = $staff->viewStaff();
										foreach ($array as $r) {
											$posid = $staffpos->viewStaffPosEdit('position_id', $r['id']);
											$posname = $position->viewPosEdit('name_pt', $posid);
											// $depname = $department->viewDepartmentEdit2('name_pt',$r['department_id']);

											$depid = $staffdep->viewStaffDepEdit('dep_id', $r['id']);
											$depname = $department->viewDepartmentEdit2('name_pt', $depid);
										?>
											<tr>
												<td data-title="Nu."><?php echo "$no"; ?></td>
												<td data-title="Nome">
													<?php
													echo "<a href='staff-detail-$r[hashed].html'>$r[name]</a>"; ?>
												</td>
												<td data-title="Sexo"><?php echo "$r[sex]"; ?></td>
												<td data-title="Departamento"><?php echo "$depname"; ?></td>
												<td data-title="Posis&#227;o"><?php echo "$posname"; ?></td>
												<td data-title="#">
													<?php
													echo "<a class='btn btn-sm btn-info' href='staff-edit-$r[hashed].html'><i class='fa fa-edit'></i></a> ";
													if ($r['is_active'] == 1) {
														echo "<a class='btn btn-sm btn-danger' href='$control?module=staff&act=disable&hashed=$r[hashed]'><i class='fa fa-ban'></i></a>";
													} else {
														echo "<a class='btn btn-sm btn-primary' href='$control?module=staff&act=enable&hashed=$r[hashed]'><i class='fa fa-check'></i></a>";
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

	case "lecturer": ?>
		<div class="row">
			<div class="col-sm-12">
				<?php if ($_SESSION['level'] == 'admin') { ?>
					<div class="card shadow-lg pt-1 rounded">
						<div class="card-header">Docentes
							<i class="fa fa-long-arrow-right"></i>
							<a class="btn btn-sm btn-info" href="staff-add.html">Aumenta <i class="fa fa-plus"></i></a>
						</div>
						<div class="card-body">
							<a class="btn btn-sm btn-info" href="staff.html">Geral</a>
							<a class="btn btn-sm btn-info" href="staff-lecturer.html">Pessoal Docentes</a>
							<a class="btn btn-sm btn-info" href="staff-administrative.html">Pessoal Administrativos</a>
							<hr />
							<section id='no-more-tables'>
								<table class="table table-sm" id="example" width="100%" cellspacing="0">
									<thead>
										<tr>
											<th>NU.</th>
											<th>Nome</th>
											<th>Sexo</th>
											<th>Departamento</th>
											<th>Posis&#227;o</th>
											<th>#</th>
										</tr>
									</thead>
									<tbody>
										<?php
										$no = 1;

										$array = $staff->viewStaffPosLec(8);
										foreach ($array as $r) {
											$posname = $position->viewPosEdit('name_pt', $r['position_id']);
											$depname = $department->viewDepartmentEdit2('name_pt', $r['department_id']);
										?>
											<tr>
												<td data-title="Nu."> <?php echo "$no"; ?></td>
												<td data-title="Nome">
													<?php

													echo "<a href='staff-detail-$r[hashed].html'>$r[name]</a>"; ?>
												</td>
												<td data-title="Sexo"><?php echo "$r[sex]"; ?></td>
												<td data-title="Departamento"><?php echo "$depname"; ?></td>
												<td data-title="Posis&#227;o"><?php echo "$posname"; ?></td>
												<td data-title="#">
													<?php
													echo "<a class='btn btn-sm btn-info' href='staff-edit-$r[hashed].html'><i class='fa fa-edit'></i></a> ";
													if ($r['is_active'] == 1) {
														echo "<a class='btn btn-sm btn-danger' href='$control?module=staff&act=disable&hashed=$r[hashed]'><i class='fa fa-ban'></i></a>";
													} else {
														echo "<a class='btn btn-sm btn-primary' href='$control?module=staff&act=enable&hashed=$r[hashed]'><i class='fa fa-check'></i></a>";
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

	case "administrative": ?>
		<div class="row">
			<div class="col-sm-12">
				<?php if ($_SESSION['level'] == 'admin') { ?>
					<div class="card shadow-lg pt-1 rounded">
						<div class="card-header bg-steel">Pessoal Administrativos
							<i class="fa fa-long-arrow-right"></i>
							<a class="btn btn-sm btn-info" href="staff-add.html">Aumenta <i class="fa fa-plus"></i></a>
						</div>
						<div class="card-body">
							<a class="btn btn-sm btn-info" href="staff.html">Geral</a>
							<a class="btn btn-sm btn-info" href="staff-lecturer.html">Pessoal Docentes</a>
							<a class="btn btn-sm btn-info" href="staff-administrative.html">Pessoal Administrativos</a>
							<hr />
							<section id='no-more-tables'>
								<table class="table table-sm" id="example" width="100%" cellspacing="0">
									<thead>
										<tr>
											<th>NU.</th>
											<th>Nome</th>
											<th>Sexo</th>
											<th>Posis&#227;o</th>
											<th>#</th>
										</tr>
									</thead>
									<tbody>
										<?php
										$no = 1;
										$array = $staff->viewStaffPosAdm(9);
										foreach ($array as $r) {
											$posname = $position->viewPosEdit('name_pt', $r['position_id']);
										?>
											<tr>
												<td data-title="Nu."><?php echo " $no"; ?></td>
												<td data-title="Nome">
													<?php
													echo "<a href='staff-detail-$r[hashed].html'>$r[name]</a>"; ?>
												</td>
												<td data-title="Sexo"><?php echo "$r[sex]"; ?></td>
												<td data-title="Posis&#227;o"><?php echo "$posname"; ?></td>
												<td data-title="#">
													<?php
													echo "<a class='btn btn-sm btn-info' href='staff-edit-$r[hashed].html'><i class='fa fa-edit'></i></a> ";
													if ($r['is_active'] == 1) {
														echo "<a class='btn btn-sm btn-danger' href='$control?module=staff&act=disable&hashed=$r[hashed]'><i class='fa fa-ban'></i></a>";
													} else {
														echo "<a class='btn btn-sm btn-primary' href='$control?module=staff&act=enable&hashed=$r[hashed]'><i class='fa fa-check'></i></a>";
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

	case "add": ?>
		<ol class="breadcrumb mb-2 mt-1">
			<li class="breadcrumb-item"><a href="staff.html">Docentes</a></li>
		</ol>
		<div class="row">
			<div class="col-sm-12">
				<?php if ($_SESSION['level'] == 'admin') { ?>
					<div class="card shadow-lg pt-1 rounded">
						<div class="card-header">Aumenta Docente</div>
						<div class="card-body">
							<form method="POST" action="<?php echo "$control?module=staff&act=input"; ?>" enctype="multipart/form-data">
								<?php
								$array = $staff->viewStaffLast();
								foreach ($array as $rid) {
									$lastid = $rid['lastid'] + 1;
									echo "<input type='hidden' name='lastid' value='$lastid'>";
								}
								?>
								<div class='form-group row'>
									<label class='col-sm-3 col-form-label' for='Nome'>Nome</label>
									<div class='col-sm-9'>
										<input type="text" class="form-control" id="name" name="name" placeholder="Nome" required="required" />
									</div>
								</div>
								<div class="form-group row">
									<label class='col-sm-3 col-form-label' for="Sexo">Sexo</label>
									<div class='col-sm-2'>
										<select name='sex' class='form-control' required>
											<option value="">---</option>
											<option value="Masculino">Masculino</option>
											<option value="Femenino">Femenino</option>
										</select>
									</div>
								</div>
								<div class="form-group row">
									<label class='col-sm-3 col-form-label' for="Lugar do Nacimento">Lugar do Nacimento</label>
									<div class='col-sm-9'>
										<input type="text" class="form-control" id="pob" name="pob" placeholder="Lugar do Nacimento" required="required" />
									</div>
								</div>
								<div class="form-group row">
									<label class='col-sm-3 col-form-label' for="Data do Nacimento">Data do Nacimento</label>
									<div class='col-sm-9'>
										<div class="row">
											<div class="col-sm-2">
												<?php combotgl(1, 31, 'loron', $tgl_skrg); ?>
											</div>
											<div class="col-sm-3">
												<?php combomonth(1, 12, 'fulan', $bln_sekarang); ?>
											</div>
											<div class="col-sm-2">
												<?php combothn(1960, $thn_sekarang, 'tinan', $thn_sekarang); ?>
											</div>
										</div>
									</div>
								</div>
								<div class='form-group row'>
									<label class='col-sm-3 col-form-label' for='Email'>Email</label>
									<div class='col-sm-3'>
										<input type="email" class="form-control" id="email" name="email" placeholder="Email" />
									</div>
								</div>
								<div class='form-group row'>
									<label class='col-sm-3 col-form-label' for='Nu. Telemovel'>Nu. Telemovel</label>
									<div class='col-sm-3'>
										<input type="text" class="form-control" id="phone" name="phone" placeholder="Nu. Telemovel" />
									</div>
								</div>
								<div class='form-group row'>
									<label class='col-sm-3 col-form-label' for='Endere&#231;o'>Endere&#231;o</label>
									<div class='col-sm-9'>
										<input type="text" class="form-control" id="address" name="address" placeholder="Endere&#231;o" />
									</div>
								</div>
								<div class='form-group row'>
									<label class='col-sm-3 col-form-label' for='Municipio'>Municipio</label>
									<div class='col-sm-4'>
										<select id='munid' name='munid' class='form-control' required>
											<option value="">---</option>
											<?php
											$arraymun = $mun->viewMun();
											foreach ($arraymun as $rmun) {
												echo "<option value='$rmun[id]'>$rmun[name]</option>";
											}
											?>
										</select>
									</div>
								</div>
								<div class='form-group row'>
									<label class='col-sm-3 col-form-label' for='Select Image'>Select Image</label>
									<div class='col-sm-9'>
										<input type='file' id='fupload' name='fupload' class='form-control' multiple='' required="required">
									</div>
								</div>
								<div class='form-group row'>
									<div class='col-sm-6'>

									</div>
									<div class='col-sm-6'>
										<img id="output" width="150" />
									</div>
								</div>

								<div class="form-group align-items-center justify-content-between mt-4 mb-0">
									<a class="btn btn-secondary btn-sm" href="staff.html"><i class="fa fa-close"></i> Cancela</a>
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

	case "edit":
		$hashed = $_GET['hashed'];
		$munid = $staff->viewStaffEdit('munid', $hashed);
		$name = $staff->viewStaffEdit('name', $hashed);
		$name_seo = $staff->viewStaffEdit('name_seo', $hashed);
		$sex = $staff->viewStaffEdit('sex', $hashed);
		$pob = $staff->viewStaffEdit('pob', $hashed);
		$dob = $staff->viewStaffEdit('dob', $hashed);
		$email = $staff->viewStaffEdit('email', $hashed);
		$phone = $staff->viewStaffEdit('phone', $hashed);
		$address = $staff->viewStaffEdit('address', $hashed);
		$image = $staff->viewStaffEdit('image', $hashed);
	?>
		<ol class="breadcrumb mb-2 mt-1">
			<li class="breadcrumb-item"><a href="staff.html">Docentes</a></li>
		</ol>
		<div class="row">
			<div class="col-sm-12">
				<?php if ($_SESSION['level'] == 'admin') { ?>
					<div class="card shadow-lg pt-1 rounded">
						<div class="card-header bg-steel">Altera Docente</div>
						<div class="card-body">
							<form method="POST" action="<?php echo "$control?module=staff&act=update"; ?>" enctype="multipart/form-data">
								<?php echo "<input type='hidden' name='hashed' value='$hashed'>"; ?>
								<div class='form-group row'>
									<label class='col-sm-3 col-form-label' for='Nome'>Nome</label>
									<div class='col-sm-9'>
										<input type="text" class="form-control" id="name" name="name" placeholder="Nome" required="required" value="<?php echo "$name"; ?>" />
									</div>
								</div>
								<div class="form-group row">
									<label class='col-sm-3 col-form-label' for="Sexo">Sexo</label>
									<div class='col-sm-2'>
										<select class="form-control" name="sex" required>
											<?php
											$sex2 = array("Masculino", "Femenino");
											$tot = count($sex2);
											for ($l = 0; $l < $tot; $l++) {
												if ($sex == $sex2[$l]) {
													echo "<option value='$sex2[$l]' selected>$sex2[$l]</option>";
												} else {
													echo "<option value='$sex2[$l]'>$sex2[$l]</option>";
												}
											} ?>
										</select>
									</div>
								</div>
								<div class="form-group row">
									<label class='col-sm-3 col-form-label' for="Lugar do Nacimento">Lugar do Nacimento</label>
									<div class='col-sm-9'>
										<input type="text" class="form-control" id="pob" name="pob" placeholder="Lugar do Nacimento" required="required" value="<?php echo "$pob"; ?>" />
									</div>
								</div>
								<div class="form-group row">
									<label class='col-sm-3 col-form-label' for="Data do Nacimento">Data do Nacimento</label>
									<div class='col-sm-9'>
										<div class="row">
											<div class="col-sm-2">
												<?php
												$get_date = substr("$dob", 8, 2);
												combotgl(1, 31, 'loron', $get_date);
												?>
											</div>
											<div class="col-sm-3">
												<?php
												$get_month = substr("$dob", 5, 2);
												combomonth(1, 12, 'fulan', $get_month);
												?>
											</div>
											<div class="col-sm-2">
												<?php
												$get_year = substr("$dob", 0, 4);
												combothn(1960, $thn_sekarang, 'tinan', $get_year);
												?>
											</div>
										</div>
									</div>
								</div>
								<div class='form-group row'>
									<label class='col-sm-3 col-form-label' for='Email'>Email</label>
									<div class='col-sm-3'>
										<input type="email" class="form-control" id="email" name="email" placeholder="Email" value="<?php echo "$email"; ?>" />
									</div>
								</div>
								<div class='form-group row'>
									<label class='col-sm-3 col-form-label' for='Nu. Telemovel'>Nu. Telemovel</label>
									<div class='col-sm-3'>
										<input type="text" class="form-control" id="phone" name="phone" placeholder="Nu. Telemovel" value="<?php echo "$phone"; ?>" />
									</div>
								</div>
								<div class='form-group row'>
									<label class='col-sm-3 col-form-label' for='Endere&#231;o'>Endere&#231;o</label>
									<div class='col-sm-9'>
										<input type="text" class="form-control" id="address" name="address" placeholder="Endere&#231;o" value="<?php echo "$address"; ?>" />
									</div>
								</div>
								<div class='form-group row'>
									<label class='col-sm-3 col-form-label' for='Municipio'>Municipio</label>
									<div class='col-sm-4'>
										<select id='munid' name='munid' class='form-control' required>
											<option value="">---</option>
											<?php
											$arraymun = $mun->viewMun();
											foreach ($arraymun as $r2) {
												if ($munid == $r2['id']) {
													echo "<option value='$r2[id]' selected>$r2[name]</option>";
												} else {
													echo "<option value='$r2[id]'>$r2[name]</option>";
												}
											}
											?>
										</select>
									</div>
								</div>
								<div class='form-group row'>
									<label class='col-sm-3 col-form-label' for='Select Image'>Select Image</label>
									<div class='col-sm-9'>
										<input type='file' id='fupload' name='fupload' class='form-control' multiple=''>
									</div>
								</div>
								<div class='form-group row'>
									<div class='col-sm-6'>
										<img src='<?php echo "../media/staff/_$image"; ?>' width="100">
									</div>
									<div class='col-sm-6'>
										<img id="output" width="100" />
									</div>
								</div>

								<div class="form-group align-items-center justify-content-between mt-4 mb-0">
									<a class="btn btn-secondary btn-sm" href="viewStaffEdit.html"><i class="fa fa-close"></i> Cancela</a>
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

	case "detail":
		$hashed = $_GET['hashed'];
		$munid = $staff->viewStaffEdit('munid', $hashed);
		$staffid = $staff->viewStaffEdit('id', $hashed);
		$name = $staff->viewStaffEdit('name', $hashed);
		$name_seo = $staff->viewStaffEdit('name_seo', $hashed);
		$sex = $staff->viewStaffEdit('sex', $hashed);
		$pob = $staff->viewStaffEdit('pob', $hashed);
		$dob = $staff->viewStaffEdit('dob', $hashed);
		$email = $staff->viewStaffEdit('email', $hashed);
		$phone = $staff->viewStaffEdit('phone', $hashed);
		$address = $staff->viewStaffEdit('address', $hashed);
		$image = $staff->viewStaffEdit('image', $hashed);
		$isactive = $staff->viewStaffEdit('is_active', $hashed);
		$year = substr($dob, 0, 4);
		$month = getMonthPt(substr($dob, 5, 2));
		$date = substr($dob, 8, 2);
		
		$munname = $mun->viewMunEdit('name', $munid);
		$staffposid = $staffpos->viewStaffPosEdit('id', $staffid);
		$posid = $staffpos->viewStaffPosEdit('position_id', $staffid);
		$posname = $position->viewPosEdit('name_pt', $posid);
		$staffdepid = $staffdep->viewStaffDepEdit('id', $staffid);
		$depid = $staffdep->viewStaffDepEdit('dep_id', $staffid);
		$depname = $department->viewDepartmentEdit2('name_pt', $depid);
		$depname = $department->viewDepartmentEdit2('name_pt', $depid);
		
		$staffgradeid = $staffgrade->viewStaffGradeEdit('id', $staffid);
		$gradeid = $staffgrade->viewStaffGradeEdit('grade_id', $staffid);
		$gradename = $grade->viewGradeEdit('name_pt', $gradeid);
	?>
		<ol class="breadcrumb mb-2 mt-1">
			<li class="breadcrumb-item"><a href="staff.html">Staff/Docente</a></li>
		</ol>
		<div class="row">
			<div class="col-sm-12">
				<?php if ($_SESSION['level'] == 'admin') { ?>
					<div class="card shadow-lg pt-1 rounded">
						<div class="card-header bg-steel">Informa&#231;&#227;o Detalha
							<i class="fa fa-long-arrow-right"></i>
							<a class="btn btn-sm btn-info" href="staff-edit-<?php echo "$hashed"; ?>.html">Altera <i class="fa fa-edit"></i></a>
							<?php if ($isactive == False) {
								echo "<a class='btn btn-sm btn-warning' href='$control?module=staff&act=enable&hashed=$hashed'>Ativa <i class='fa fa-check'></i></a>";
							} else {
								echo "<a class='btn btn-sm btn-danger' href='$control?module=staff&act=disable&hashed=$hashed'>Desativa <i class='fa fa-ban'></i></a>";
							} ?>
						</div>
						<div class="card-body">
							<div class="row">
								<div class="col-sm-8">
									<h3><small>Nome: </small><?php echo $name; ?> <small>(<?php echo $sex; ?>)</small></h3>
									<p><small>Lugar e Data do Nacimento:</small> <strong><?php echo "$pob, $date de $month de $year"; ?></strong></p>
									<p><small>Email:</small> <strong><?php echo "$email"; ?></strong> |
										<small>N&#250;. Telemovel:</small> <strong><?php echo "$phone"; ?></strong> |
										<small>Endere&#231;o:</small> <strong><?php echo "$address"; ?></strong>
									</p>
									<p><small>Munic&#237;pio de </small> <strong><?php echo "$munname"; ?></strong></p>
									<?php if ($posid <> 6) { ?>
										<p><small>Departamento de </small> <strong><?php echo "$depname"; ?></strong> <?php echo "<a href='staff-department-$hashed-$staffdepid.html'>"; ?><i class="fa fa-edit"></i></a></p>
									<?php } ?>
									<p><small>Posi&#231;&#227;o como </small> <strong><?php echo "$posname"; ?></strong> <?php echo "<a href='staff-position-$hashed-$staffposid.html'>"; ?><i class="fa fa-edit"></i></a></p>
									<p><small>Com Grau de </small> <strong><?php echo "$gradename"; ?></strong> <?php echo "<a href='staff-grade-$hashed-$staffgradeid.html'>"; ?><i class="fa fa-edit"></i></a></p>
									<p><small>Status: </small> <?php if ($isactive == True) {
																	echo "ATIVA";
																} else {
																	echo "DESATIVA";
																} ?></p>
								</div>
								<div class="col-sm-4">
									<?php
									echo "<a href='../media/staff/$image' target='_blank'>
								<img src='../media/staff/_$image' class='img-rounded mb-2' alt='$name' align='center'></a>";
									?>
								</div>
							</div>
							<!--end row-->
							<hr />
							<div class="row">
								<div class="col-sm-12">
									<h5>Habilita&#231;&#227;o Liter&#225;ria <i class="fa fa-long-arrow-right"></i>
										<a class="btn btn-sm btn-info" href="staffacademic-add-<?php echo "$hashed"; ?>.html">Aumenta <i class="fa fa-plus"></i></a>
									</h5>
									<table class="table table-sm table-striped">
										<tr>
											<th>N&#237;vel</th>
											<th>Universidade</th>
											<th>Data Come&#231;a</th>
											<th>Data Remata</th>
											<th>Area</th>
											<th>#</th>
										</tr>
										<?php
										$array = $staffaca->viewStaffAca($staffid);
										foreach ($array as $r) {
											$levelname = $acalevel->viewAcademicLevelEdit('name_pt', $r['level_id']);
											$startyear = substr($r['start_date'], 0, 4);
											$startmonth = getMonthPt(substr($r['start_date'], 5, 2));
											$startdate = substr($r['start_date'], 8, 2);
											$endyear = substr($r['end_date'], 0, 4);
											$endmonth = getMonthPt(substr($r['end_date'], 5, 2));
											$enddate = substr($r['end_date'], 8, 2);
										?>
											<tr>
												<td><?php echo "$levelname"; ?></td>
												<td><?php echo "$r[university]"; ?></td>
												<td><?php echo "$startdate de $startmonth de $startyear"; ?></td>
												<td><?php echo "$enddate de $endmonth de $endyear"; ?></td>
												<td><?php echo "$r[area]"; ?></td>
												<td>
													<a href="staffacademic-edit-<?php echo "$hashed-$r[id]"; ?>.html" title="Editar"><i class="fa fa-edit"></i></a>
													<?php echo "<a href='$control2?module=staffacademic&act=delete&hashed=$hashed&staffhashed=$r[hashed]'' title='Apagar'><i class='fa fa-close'></i></a>"; ?>
												</td>
											</tr>
										<?php } ?>
									</table>
								</div>
							</div>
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

	case "position":
		$hashed = $_GET['hashed'];
		$staffposid = $_GET['staffposid'];
		$name = $staff->viewStaffEdit('name', $hashed);
		$posid = $staffpos->viewStaffPosEdit('position_id', $staffposid);
	?>
		<ol class="breadcrumb mb-2 mt-1">
			<li class="breadcrumb-item"><a href="staff.html">Docentes</a></li>
			<li class="breadcrumb-item"><a href="staff-detail-<?php echo $hashed; ?>.html"><?php echo "$name"; ?></a></li>
		</ol>
		<div class="row">
			<div class="col-sm-12">
				<?php if ($_SESSION['level'] == 'admin') { ?>
					<div class="card shadow-lg pt-1 rounded">
						<div class="card-header bg-steel">ALtera Posi&#231;&#227;o</div>
						<div class="card-body">
							<h4><?php echo "$name"; ?></h4>
							<hr />
							<form method="POST" action="<?php echo "$control?module=staff&act=position"; ?>">
								<?php
								echo "<input type='hidden' name='hashed' value='$hashed'><input type='hidden' name='staffposid' value='$staffposid'>";
								?>
								<div class='form-group row'>
									<label class='col-sm-2 col-form-label' for='Posi&#231;&#227;o'>Posi&#231;&#227;o</label>
									<div class='col-sm-3'>
										<select id='posid' name='posid' class='form-control' required>
											<option value="">---</option>
											<?php
											$array = $position->viewPos();
											foreach ($array as $r) {
												if ($posid == $r['id']) {
													echo "<option value='$r[id]' selected>$r[name_pt]</option>";
												} else {
													echo "<option value='$r[id]'>$r[name_pt]</option>";
												}
											}
											?>
										</select>
									</div>
								</div>

								<div class="form-group align-items-center justify-content-between mt-4 mb-0">
									<?php
									echo "<a class='btn btn-secondary btn-sm' href='staff-detail-$hashed.html'><i class='fa fa-close'></i> Cancela</a>";
									?>
									<button class="btn btn-sm btn-info" type="submit">Save <i class="fa fa-save"></i></button>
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

	case "department":
		$hashed = $_GET['hashed'];
		$staffdepid = $_GET['staffdepid'];
		$name = $staff->viewStaffEdit('name', $hashed);
		$depid = $staffdep->viewStaffDepEdit('dep_id', $staffdepid);
	?>
		<ol class="breadcrumb mb-2 mt-1">
			<li class="breadcrumb-item"><a href="staff.html">Docentes</a></li>
			<li class="breadcrumb-item"><a href="staff-detail-<?php echo $hashed; ?>.html"><?php echo "$name"; ?></a></li>
		</ol>
		<div class="row">
			<div class="col-sm-12">
				<?php if ($_SESSION['level'] == 'admin') { ?>
					<div class="card shadow-lg pt-1 rounded">
						<div class="card-header bg-steel">ALtera Departamento</div>
						<div class="card-body">
							<h4><?php echo "$name"; ?></h4>
							<hr />
							<form method="POST" action="<?php echo "$control?module=staff&act=department"; ?>">
								<?php
								echo "<input type='hidden' name='hashed' value='$hashed'><input type='hidden' name='staffdepid' value='$staffdepid'>";
								?>
								<div class='form-group row'>
									<label class='col-sm-2 col-form-label' for='Departamento'>Departamento</label>
									<div class='col-sm-6'>
										<select id='depid' name='depid' class='form-control' required>
											<option value="">---</option>
											<?php
											$array = $department->viewDepartment();
											foreach ($array as $r) {
												if ($depid == $r['id']) {
													echo "<option value='$r[id]' selected>$r[name_pt]</option>";
												} else {
													echo "<option value='$r[id]'>$r[name_pt]</option>";
												}
											}
											?>
										</select>
									</div>
								</div>

								<div class="form-group align-items-center justify-content-between mt-4 mb-0">
									<?php
									echo "<a class='btn btn-secondary btn-sm' href='staff-detail-$hashed.html'><i class='fa fa-close'></i> Cancela</a>";
									?>
									<button class="btn btn-sm btn-info" type="submit">Save <i class="fa fa-save"></i></button>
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

	case "grade":
		$hashed = $_GET['hashed'];
		$staffgradeid = $_GET['staffgradeid'];
		$staffid = $staff->viewStaffEdit('id', $hashed);
		$name = $staff->viewStaffEdit('name', $hashed);
		$gradeid = $staffgrade->viewStaffGradeEdit('grade_id', $staffid);
	?>
		<ol class="breadcrumb mb-2 mt-1">
			<li class="breadcrumb-item"><a href="staff.html">Docentes</a></li>
			<li class="breadcrumb-item"><a href="staff-detail-<?php echo $hashed; ?>.html"><?php echo "$name"; ?></a></li>
		</ol>
		<div class="row">
			<div class="col-sm-12">
				<?php if ($_SESSION['level'] == 'admin') { ?>
					<div class="card shadow-lg pt-1 rounded">
						<div class="card-header bg-steel">ALtera Grau</div>
						<div class="card-body">
							<h4><?php echo "$name"; ?></h4>
							<hr />
							<form method="POST" action="<?php echo "$control?module=staff&act=grade"; ?>">
								<?php
								echo "<input type='hidden' name='hashed' value='$hashed'><input type='hidden' name='staffgradeid' value='$staffgradeid'>";
								?>
								<div class='form-group row'>
									<label class='col-sm-2 col-form-label' for='Grau'>Grau</label>
									<div class='col-sm-6'>
										<select id='gradeid' name='gradeid' class='form-control' required>
											<option value="">---</option>
											<?php
											$array = $grade->viewGrade();
											foreach ($array as $r) {
												if ($gradeid == $r['id']) {
													echo "<option value='$r[id]' selected>$r[name_pt]</option>";
												} else {
													echo "<option value='$r[id]'>$r[name_pt]</option>";
												}
											}
											?>
										</select>
									</div>
								</div>

								<div class="form-group align-items-center justify-content-between mt-4 mb-0">
									<?php
									echo "<a class='btn btn-secondary btn-sm' href='staff-detail-$hashed.html'><i class='fa fa-close'></i> Cancela</a>";
									?>
									<button class="btn btn-sm btn-info" type="submit">Save <i class="fa fa-save"></i></button>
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