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
						<div class="card-header">Docentes
							<i class="fa fa-long-arrow-right"></i>
							<a class="btn btn-sm btn-success" href="staff-add.html">Aumenta <i class="fa fa-plus"></i></a>
						</div>
						<div class="card-body">
							<a class="btn btn-sm btn-info" href="#">Geral</a>
							<a class="btn btn-sm btn-info" href="#">Pessoal Docentes</a>
							<a class="btn btn-sm btn-info" href="#">Pessoal Administrativos</a>
							<hr />
							<section id='no-more-tables'>
								<table class="table table-sm" id="example" width="100%" cellspacing="0">
									<thead>
										<tr>
											<th> c NU.</th>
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
}
?>