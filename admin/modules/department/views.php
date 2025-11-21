<?php
$control="modules/department/control.php";

$users 	= new Users();
$department = new Department();
$depabout	= new DepAbout();
$depcontact		= new DepContact();
$depstructure	= new DepStructure();
if (!$login->get_sesi())
{
header("location:login.html");
}

switch($_GET['act']){
	
default: ?>
	<div class="row">
		<div class="col-sm-12">
	<?php if ($_SESSION['level']=='admin'){ ?>
			<div class="card shadow-lg pt-1 rounded">
				<div class="card-header bg-steel">Departamentos
					<i class="fa fa-long-arrow-right"></i>
					<a class="btn btn-sm btn-info" href="department-add.html">Aumenta <i class="fa fa-plus"></i></a>
				</div>
				<div class="card-body">
					<section id='no-more-tables'>
						<table class="table table-sm" id="example" width="100%" cellspacing="0">
							<thead>
								<tr>
									<th>NU.</th>
									<th>Nome Departamento (Portugues)</th>
									<th>Alis (Portugues)</th>
									<th>Department Name (English)</th>
									<th>Alias (Portugues)</th>
									<th>#</th>
								</tr>
							</thead>
							<tbody>
						<?php
						$no=1;
						$array=$department->viewDepartment();
						foreach($array as $r) {	
							?>
							<tr>
								<td data-title="Nu."><?php echo "$no"; ?></td>
								<td data-title="Nome Departamento"><a href="department-detail-<?php echo "$r[hashed]"; ?>.html"><?php echo "$r[name_pt]"; ?></a></td>
								<td data-title="Alias"><?php echo "$r[alias_pt]"; ?></td>
								<td data-title="Department Name"><?php echo "$r[name_en]"; ?></td>
								<td data-title="Alias"><?php echo "$r[alias_en]"; ?></td>
								<td data-title="#">
								<?php
									echo "<a class='btn btn-sm btn-info' href='department-edit-$r[hashed].html'><i class='fa fa-edit'></i></a> ";
								?>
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
	<?php } else { echo "<h1>You don't have permission to access this page (403)</h1> <p>Please verify your account by contact the system administrator!</p>";  } ?>
		</div><!--end col-->
	</div><!--end row-->
<?php
break;

case "add": ?>
	<ol class="breadcrumb mb-2 mt-1">
		<li class="breadcrumb-item"><a href="department.html">Departamentos</a></li>
	</ol>
	<div class="row">
		<div class="col-sm-12">
	<?php if ($_SESSION['level']=='admin'){ ?>
			<div class="card shadow-lg pt-1 rounded">
				<div class="card-header bg-steel">Aumenta</div>
				<div class="card-body">
					<form method="POST" action="<?php echo"$control?module=department&act=input"; ?>">
					<?php 
					$array=$department->viewDepartmentLast();
					foreach($array as $rid) { $lastid=$rid['lastid']+1; echo "<input type='hidden' name='lastid' value='$lastid'>"; }
					?>
					<div class='form-group row'>
						<label class='col-sm-3 col-form-label' for='Nome Departamento'>Nome Departamento</label>
						<div class='col-sm-9'>
							<input type="text" class="form-control" id="name_pt" name="name_pt" placeholder="Nome Departamento" required="required"/>
						</div>
					</div>
					<div class='form-group row'>
						<label class='col-sm-3 col-form-label' for='Alias'>Alias (Portugues)</label>
						<div class='col-sm-3'>
							<input type="text" class="form-control" id="alias_pt" name="alias_pt" placeholder="Alias (Portugues)" required="required"/>
						</div>
					</div>
					<div class='form-group row'>
						<label class='col-sm-3 col-form-label' for='Department Name'>Department Name</label>
						<div class='col-sm-9'>
							<input type="text" class="form-control" id="name_en" name="name_en" placeholder="Department Name" required="required"/>
						</div>
					</div>
					<div class='form-group row'>
						<label class='col-sm-3 col-form-label' for='Alias'>Alias (English)</label>
						<div class='col-sm-3'>
							<input type="text" class="form-control" id="alias_en" name="alias_en" placeholder="Alias (English)" required="required"/>
						</div>
					</div>

                    <div class="form-group align-items-center justify-content-between mt-4 mb-0">
						<a class="btn btn-secondary btn-sm" href="department.html"><i class="fa fa-close"></i> Cancela</a>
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

case "edit": 
	$hashed=$_GET['hashed'];
	$name_pt=$department->viewDepartmentEdit('name_pt',$hashed);
	$alias_pt=$department->viewDepartmentEdit('alias_pt',$hashed);
	$name_en=$department->viewDepartmentEdit('name_en',$hashed);
	$alias_en=$department->viewDepartmentEdit('alias_en',$hashed);
	?>
	<ol class="breadcrumb mb-2 mt-1">
		<li class="breadcrumb-item"><a href="department.html">Departamentos</a></li>
	</ol>
	<div class="row">
		<div class="col-sm-12">
	<?php if ($_SESSION['level']=='admin'){ ?>
			<div class="card shadow-lg pt-1 rounded">
				<div class="card-header bg-steel">Altera Departamento</div>
				<div class="card-body">
				<form method="POST" action="<?php echo"$control?module=department&act=update"; ?>">
					<?php echo "<input type='hidden' name='hashed' value='$hashed'>"; echo "<input type='hidden' name='image' value=''>"; ?>
					<div class='form-group row'>
						<label class='col-sm-3 col-form-label' for='Nome Departamento'>Nome Departamento</label>
						<div class='col-sm-9'>
							<input type="text" class="form-control" id="name_pt" name="name_pt" placeholder="Nome Departamento" required="required" value="<?php echo "$name_pt";?>"/>
						</div>
					</div>
					<div class='form-group row'>
						<label class='col-sm-3 col-form-label' for='Alias'>Alias (Portugues)</label>
						<div class='col-sm-3'>
							<input type="text" class="form-control" id="alias_pt" name="alias_pt" placeholder="Alias (Portugues)" required="required" value="<?php echo "$alias_pt";?>"/>
						</div>
					</div>
					<div class='form-group row'>
						<label class='col-sm-3 col-form-label' for='Department Name'>Department Name</label>
						<div class='col-sm-9'>
							<input type="text" class="form-control" id="name_en" name="name_en" placeholder="Department Name" required="required" value="<?php echo "$name_en";?>"/>
						</div>
					</div>
					<div class='form-group row'>
						<label class='col-sm-3 col-form-label' for='Alias'>Alias (English)</label>
						<div class='col-sm-3'>
							<input type="text" class="form-control" id="alias_en" name="alias_en" placeholder="Alias (English)" required="required" value="<?php echo "$alias_en";?>"/>
						</div>
					</div>
					<div class="form-group align-items-center justify-content-between mt-4 mb-0">
						<a class="btn btn-secondary btn-sm" href="department.html"><i class="fa fa-close"></i> Cancela</a>
						<button class="btn btn-sm btn-info" type="submit">Save <i class="fa fa-save"></i></button>
					</div>
				</form>
				</div><!--end card-body-->
			</div><!--end card-->
	<?php } else { echo "<h1>You don't have permission to access this page (403)</h1> <p>Please verify your account by contact the system administrator!</p>";  } ?>
		</div><!--end col-->
	</div><!--end row-->
<?php
break;

case "detail": 
	$hashed=$_GET['hashed'];
	$id=$department->viewDepartmentEdit('id',$hashed);
	$name_pt=$department->viewDepartmentEdit('name_pt',$hashed);
	$vision_pt=$depabout->viewDepAboutEdit('vision_pt',$id);
	$mission_pt=$depabout->viewDepAboutEdit('mission_pt',$id);
	$profile_pt=$depabout->viewDepAboutEdit('profile_pt',$id);
	$objcetive_pt=$depabout->viewDepAboutEdit('objcetive_pt',$id);
	$history_pt=$depabout->viewDepAboutEdit('history_pt',$id);
	$vision_en=$depabout->viewDepAboutEdit('vision_en',$id);
	$mission_en=$depabout->viewDepAboutEdit('mission_en',$id);
	$profile_en=$depabout->viewDepAboutEdit('profile_en',$id);
	$objcetive_en=$depabout->viewDepAboutEdit('objcetive_en',$id);
	$history_en=$depabout->viewDepAboutEdit('history_en',$id);
	$image=$depabout->viewDepAboutEdit('image',$id);
	$email=$depcontact->viewDepContactEdit('email',$id);
	$phone=$depcontact->viewDepContactEdit('phone',$id);
	$address=$depcontact->viewDepContactEdit('address',$id);
	$file=$depstructure->viewDepStructureEdit('file',$id);
	?>
	<ol class="breadcrumb mb-2 mt-1">
		<li class="breadcrumb-item"><a href="department.html">Departamentos</a></li>
	</ol>
	<div class="row">
		<div class="col-sm-12">
	<?php if ($_SESSION['level']=='admin'){ ?>
			<div class="card shadow-lg pt-1 rounded">
				<div class="card-header bg-steel">Perfil <?php echo "$name_pt"; ?>
				</div>
				<div class="card-body">
					<a class="btn btn-sm btn-info" href="depabout-edit-<?php echo "$hashed"; ?>.html">Altera Perfil <i class="fa fa-edit"></i></a>
					<a class="btn btn-sm btn-info" href="depcontact-edit-<?php echo "$hashed"; ?>.html">Altera Contacto <i class="fa fa-edit"></i></a>
					<a class="btn btn-sm btn-info" href="depcontact-file-<?php echo "$hashed"; ?>.html">Altera Organograma <i class="fa fa-edit"></i></a>
					<hr/>
					<div class="row">
						<div class="col-sm-4">
						<section id='no-more-tables'>
							<table class="table table-sm table-striped">
								<tr><th>Vis&#227;o</th></tr>
								<tr><td><?php echo $vision_pt; ?></td></tr>
								<tr><th>Miss&#227;o</th></tr>
								<tr><td><?php echo $mission_pt; ?></td></tr>
								<tr><th>Perfil</th></tr>
								<tr><td><?php echo $profile_pt; ?></td></tr>
								<tr><th>Objectivo</th></tr>
								<tr><td><?php echo $objcetive_pt; ?></td></tr>
								<tr><th>Hist&#243;ria</th></tr>
								<tr><td><?php echo $history_pt; ?></td></tr>
							</table>
						</section>
						</div>
						<div class="col-sm-4">
							<table class="table table-sm table-striped">
								<tr><th>Vision</th></tr>
								<tr><td><?php echo $vision_en; ?></td></tr>
								<tr><th>Mision</th></tr>
								<tr><td><?php echo $mission_en; ?></td></tr>
								<tr><th>Profile</th></tr>
								<tr><td><?php echo $profile_en; ?></td></tr>
								<tr><th>Objective</th></tr>
								<tr><td><?php echo $objcetive_en; ?></td></tr>
								<tr><th>Hisotry</th></tr>
								<tr><td><?php echo $history_en; ?></td></tr>
							</table>
						</div>
						<div class="col-sm-4">
							<center>
							<?php echo "<img src='../media/about/_$image' width='100%'>"; ?>
							<hr/><a class="btn btn-sm btn-info" href="depabout-image-<?php echo "$hashed";?>.html"><i class="fa fa-edit"></i></a></center>
						</div>
					</div>
					<hr/>
					<div class="row">
						<div class="col-sm-12">
							<table class="table table-sm table-striped">
								<tr><th>Email</th><th>Nu Telemovel</th><th>Endere&#231;o</th></tr>
								<tr><td><?php echo "$email"; ?></td><td><?php echo "$phone"; ?></td><td><?php echo "$address"; ?></td></tr>
							</table>
						</div>
					</div>
					<hr/>
					<div class="row">
						<div class="col-sm-12">
							<center>
							<?php echo "<img src='../media/about/_$file' width='80%'>"; ?></center>
						</div>
					</div><!--end row-->
				</div><!--end card-body-->
			</div><!--end card-->
	<?php } else { echo "<h1>You don't have permission to access this page (403)</h1> <p>Please verify your account by contact the system administrator!</p>";  } ?>
		</div><!--end col-->
	</div><!--end row-->
<?php	
break;
}
?>