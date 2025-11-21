<?php
$control="modules/student/control.php";
include_once 'include/f_combobox.php';
include_once 'include/f_date.php';

$users 		= new Users();
$department = new Department();
$student 	= new Student();
if (!$login->get_sesi())
{
header("location:login.html");
}

switch($_GET['act']){
	
default: ?>
	<div class="row">
		<div class="col-sm-12">
			<div class="card shadow-lg pt-1 rounded">
				<div class="card-header">Estudantes
					<i class="fa fa-long-arrow-right"></i>
					<a class="btn btn-sm btn-success" href="student-add.html">Aumenta <i class="fa fa-plus"></i></a>
				</div>
				<div class="card-body">
					<section id='no-more-tables'>
						<table class="table table-sm" id="example" width="100%" cellspacing="0">
							<thead>
								<tr>
									<th>Nu.</th>
									<th>Departamento</th>
									<th>Periodo</th>
									<th>Masculino</th>
									<th>Feminino</th>
									<th>Total</th>
									<th>#</th>
								</tr>
							</thead>
							<tbody>
						<?php
						$no=1;
						$array=$student->viewStudent();
						foreach($array as $r) {							
							$depname = $department->viewDepartmentEdit2('name_pt',$r['department_id']);
							?>
							<tr>
								<td data-title="Nu."><?php echo "$no"; ?></td>
								<td data-title="Departamento"><?php echo "$depname"; ?></td>
								<td data-title="Periodo"><?php echo "$r[period]"; ?>
								</td>
								<td data-title="Total Masculino"><?php echo "$r[male]"; ?></td>
								<td data-title="Total Feminino"><?php echo "$r[female]"; ?></td>
								<td data-title="Total"><?php echo "$r[total]"; ?></td>
								<td data-title="#">
								<?php
									echo "<a class='btn btn-sm btn-info' href='student-edit-$r[hashed].html'><i class='fa fa-edit'></i></a> ";
									echo "<a class='btn btn-sm btn-danger' href='$control?module=student&act=delete&hashed=$r[hashed]'><i class='fa fa-close'></i></a>";
								?>
								</td>
							</tr>
						<?php
						$no++;
						}
						?>
							</tbody>
							<tfoot>
							<?php
								$totmale = $student->viewStudentSum('totmale');
								$totfemale = $student->viewStudentSum('totfemale');
								$total = $student->viewStudentSum('total');
								echo "<tr><th colspan='3'><center>Total</center></th><th>$totmale</th><th>$totfemale</th><th>$total</th><th></th></tr>";
							?>
							</tfoot>						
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
		<li class="breadcrumb-item"><a href="student.html">Estudantes</a></li>
	</ol>
	<div class="row">
		<div class="col-sm-12">
			<div class="card shadow-lg pt-1 rounded">
				<div class="card-header">Aumenta Estudantes</div>
				<div class="card-body">
					<form method="POST" action="<?php echo"$control?module=student&act=input"; ?>"enctype="multipart/form-data">
					<?php 
					$array=$student->viewStudentLast();
					foreach($array as $rid) { $lastid=$rid['lastid']+1; echo "<input type='hidden' name='lastid' value='$lastid'>"; }
					?>
					<div class='form-group row'>
						<label class='col-sm-3 col-form-label' for='Departamento'>Departamento</label>
						<div class='col-sm-6'>
							<select id='depid' name='depid' class='form-control' required>
								<option value="">---</option>
								<?php
								$array=$department->viewDepartment();
								foreach($array as $r) {
								echo "<option value='$r[id]'>$r[name_pt]</option>";
								}
								?>
							</select>
						</div>
					</div>
					<div class='form-group row'>
						<label class='col-sm-3 col-form-label' for='Periodo'>Periodo</label>
						<div class='col-sm-2'>
							<input type="year" class="form-control" id="period" name="period" placeholder="Periodo" required="required"/>
						</div>
					</div>
					<div class='form-group row'>
						<label class='col-sm-3 col-form-label' for='Total Homens'>Total Masculino</label>
						<div class='col-sm-2'>
							<input type="text" class="form-control" id="male" name="male" placeholder="Total Masculino" required="required"/>
						</div>
					</div>
					<div class='form-group row'>
						<label class='col-sm-3 col-form-label' for='Total Mulheres'>Total Feminino</label>
						<div class='col-sm-2'>
							<input type="text" class="form-control" id="female" name="female" placeholder="Total Feminino" required="required"/>
						</div>
					</div>

                    <div class="form-group align-items-center justify-content-between mt-4 mb-0">
						<a class="btn btn-secondary btn-sm" href="student.html"><i class="fa fa-close"></i> Cancela</a>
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
	$depid=$student->viewStudentEdit('depid',$hashed);
	$period=$student->viewStudentEdit('period',$hashed);
	$male=$student->viewStudentEdit('male',$hashed);
	$female=$student->viewStudentEdit('female',$hashed);
	?>
	<ol class="breadcrumb mb-2 mt-1">
		<li class="breadcrumb-item"><a href="student.html">Estudantes</a></li>
	</ol>
	<div class="row">
		<div class="col-sm-12">
			<div class="card shadow-lg pt-1 rounded">
				<div class="card-header bg-steel">Altera Actividade</div>
				<div class="card-body">
				<form method="POST" action="<?php echo"$control?module=student&act=update"; ?>">
					<?php echo "<input type='hidden' name='hashed' value='$hashed'>"; ?>
					
					<div class='form-group row'>
						<label class='col-sm-3 col-form-label' for='Departamento'>Departamento</label>
						<div class='col-sm-6'>
							<select id='depid' name='depid' class='form-control' required>
								<option value="">---</option>
								<?php
								$array=$department->viewDepartment();
								foreach($array as $r) {
								if ($depid==$r['id']){ echo "<option value='$r[id]' selected>$r[name_pt]</option>"; }
								else{ echo "<option value='$r[id]'>$r[name_pt]</option>"; }
								}
								?>
							</select>
						</div>
					</div>
					<div class='form-group row'>
						<label class='col-sm-3 col-form-label' for='Periodo'>Periodo</label>
						<div class='col-sm-2'>
							<input type="year" class="form-control" id="period" name="period" placeholder="Periodo" required="required" value="<?php echo "$period"; ?>" />
						</div>
					</div>
					<div class='form-group row'>
						<label class='col-sm-3 col-form-label' for='Total Homens'>Total Masculino</label>
						<div class='col-sm-2'>
							<input type="text" class="form-control" id="male" name="male" placeholder="Total Masculino" required="required" value="<?php echo "$male"; ?>"/>
						</div>
					</div>
					<div class='form-group row'>
						<label class='col-sm-3 col-form-label' for='Total Mulheres'>Total Feminino</label>
						<div class='col-sm-2'>
							<input type="text" class="form-control" id="female" name="female" placeholder="Total Feminino" required="required" value="<?php echo "$female"; ?>" />
						</div>
					</div>

					<div class="form-group align-items-center justify-content-between mt-4 mb-0">
						<a class="btn btn-secondary btn-sm" href="student.html"><i class="fa fa-close"></i> Cancela</a>
						<button class="btn btn-sm btn-info" type="submit">Guarda <i class="fa fa-save"></i></button>
					</div>
				</form>
				</div><!--end card-body-->
			</div><!--end card-->
		</div><!--end col-->
	</div><!--end row-->
<?php
break;
}
?>