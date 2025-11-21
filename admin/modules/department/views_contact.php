<?php
$control="modules/department/control_contact.php";

$users 			= new Users();
$department 	= new Department();
$depcontact		= new DepContact();
$depstructure	= new DepStructure();
if (!$login->get_sesi())
{
header("location:login.html");
}

switch($_GET['act']){

default:
break;

case "edit": 
	$hashed=$_GET['hashed'];
	$depid=$department->viewDepartmentEdit('id',$hashed);
	$name_pt=$department->viewDepartmentEdit('name_pt',$hashed);
	$id=$depcontact->viewDepContactEdit('id',$depid);
	$email=$depcontact->viewDepContactEdit('email',$depid);
	$phone=$depcontact->viewDepContactEdit('phone',$depid);
	$address=$depcontact->viewDepContactEdit('address',$depid);
	?>
	<ol class="breadcrumb mb-2 mt-1">
		<li class="breadcrumb-item"><a href="department-detail-<?php echo "$hashed"; ?>.html"><?php echo "$name_pt"; ?></a></li>
	</ol>
	<div class="row">
		<div class="col-sm-12">
	<?php if ($_SESSION['level']=='admin'){ ?>
			<div class="card shadow-lg pt-1 rounded">
				<div class="card-header bg-steel">Altera Contacto <?php echo "$name_pt"; ?></div>
				<div class="card-body">
				<form method="POST" action="<?php echo"$control?module=depcontact&act=update"; ?>">
					<?php echo "<input type='hidden' name='id' value='$id'><input type='hidden' name='hashed' value='$hashed'>"; ?>
				<div class="row">
				  <div class="col-sm-6">
					<div class='form-group row'>
						<label class='col-sm-3 col-form-label' for='Email'>Email </label>
						<div class='col-sm-9'>
							<input type="text" class="form-control" id="email" name="email" placeholder="Email" required="required" value="<?php echo "$email";?>" />
						</div>
					</div>
					<div class='form-group row'>
						<label class='col-sm-3 col-form-label' for='Nu. Telemovel'>Nu. Telemovel</label>
						<div class='col-sm-9'>
							<input type="text" class="form-control" id="phone" name="phone" placeholder="Nu. Telemovel" required="required" value="<?php echo "$phone";?>" />
						</div>
					</div>
					<div class='form-group row'>
						<label class='col-sm-3 col-form-label' for='Endere&#231;o'>Endere&#231;o</label>
						<div class='col-sm-9'>
							<input type="text" class="form-control" id="address" name="address" placeholder="Endere&#231;o" required="required" value="<?php echo "$address";?>" />
						</div>
					</div>
				  </div>
				</div>
					<div class="form-group align-items-center justify-content-between mt-4 mb-0">
						<a class="btn btn-secondary btn-sm" href="department-detail-<?php echo "$hashed"; ?>.html"><i class="fa fa-close"></i> Cancela</a>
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
	$depid=$department->viewDepartmentEdit('id',$hashed);
	$name_pt=$department->viewDepartmentEdit('name_pt',$hashed);
	$id=$depcontact->viewDepContactEdit('id',$depid);
	$file=$depstructure->viewDepStructureEdit('file',$depid);
	?>
	<ol class="breadcrumb mb-2 mt-1">
		<li class="breadcrumb-item"><a href="department-detail-<?php echo "$hashed"; ?>.html">Perfil <?php echo "$name_pt"; ?></a></li>
	</ol>
	<div class="row">
		<div class="col-sm-12">
	<?php if ($_SESSION['level']=='admin'){ ?>
			<div class="card shadow-lg pt-1 rounded">
				<div class="card-header bg-steel">Altera Estrutura</div>
				<div class="card-body">
					<h4> Departamento de <?php echo "$name_pt";?></h4>
					<hr/>
				<form method="POST" action="<?php echo"$control?module=depcontact&act=file"; ?>"enctype='multipart/form-data'>
				<?php 
				echo "<input type='hidden' name='id' value='$id'><input type='hidden' name='hashed' value='$hashed'>";
				?>
				<div class='form-group row'>
					<label class='col-sm-3 col-form-label' for='Select Image'>Select file</label>
					<div class='col-sm-9'>
						<input type='file' id='fupload' name='fupload' class='form-control' multiple='' required="required">
					</div>
				</div>
				<div class='form-group row'>
					<div class='col-sm-6'>
						<img src='<?php echo "../media/about/_$file"; ?>'>
					</div>
					<div class='col-sm-6'>
						<img id="output" width="400"/>
					</div>
				</div>

                <div class="form-group align-items-center justify-content-between mt-4 mb-0">
				<?php
				echo "<a class='btn btn-secondary btn-sm' href='department-detail-$hashed.html'><i class='fa fa-close'></i> Cancela</a>";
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