<?php
$control="modules/department/control_about.php";

$users 		= new Users();
$department = new Department();
$depabout	= new DepAbout();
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
	$id=$depabout->viewDepAboutEdit('id',$depid);
	$vision_pt=$depabout->viewDepAboutEdit('vision_pt',$depid);
	$mission_pt=$depabout->viewDepAboutEdit('mission_pt',$depid);
	$profile_pt=$depabout->viewDepAboutEdit('profile_pt',$depid);
	$objcetive_pt=$depabout->viewDepAboutEdit('objcetive_pt',$depid);
	$history_pt=$depabout->viewDepAboutEdit('history_pt',$depid);
	$vision_en=$depabout->viewDepAboutEdit('vision_en',$depid);
	$mission_en=$depabout->viewDepAboutEdit('mission_en',$depid);
	$profile_en=$depabout->viewDepAboutEdit('profile_en',$depid);
	$objcetive_en=$depabout->viewDepAboutEdit('objcetive_en',$depid);
	$history_en=$depabout->viewDepAboutEdit('history_en',$depid);
	$image=$depabout->viewDepAboutEdit('image',$depid);
	?>
	<ol class="breadcrumb mb-2 mt-1">
		<li class="breadcrumb-item"><a href="department-detail-<?php echo "$hashed"; ?>.html">Perfil <?php echo "$name_pt"; ?></a></li>
	</ol>
	<div class="row">
		<div class="col-sm-12">
	<?php if ($_SESSION['level']=='admin'){ ?>
			<div class="card shadow-lg pt-1 rounded">
				<div class="card-header bg-steel">Altera Perfil <?php echo "$name_pt"; ?></div>
				<div class="card-body">
				<form method="POST" action="<?php echo"$control?module=depabout&act=update"; ?>">
					<?php echo "<input type='hidden' name='id' value='$id'><input type='hidden' name='hashed' value='$hashed'>"; ?>
				<div class="row">
				  <div class="col-sm-6">
					<div class='form-group row'>
						<label class='col-sm-3 col-form-label' for='Vis&#227;o'>Vis&#227;o </label>
						<div class='col-sm-9'>
							<textarea class='form-control' id='vision_pt' name='vision_pt' rows='5'><?php echo $vision_pt; ?></textarea>
						</div>
					</div>
					<div class='form-group row'>
						<label class='col-sm-3 col-form-label' for='Miss&#227;o'>Miss&#227;o</label>
						<div class='col-sm-9'>
							<textarea class='form-control' id='mission_pt' name='mission_pt' rows='5'><?php echo $mission_pt; ?></textarea>
						</div>
					</div>
					<div class='form-group row'>
						<label class='col-sm-3 col-form-label' for='Perfil'>Perfil</label>
						<div class='col-sm-9'>
							<textarea class='form-control' id='profile_pt' name='profile_pt' rows='5'><?php echo $profile_pt; ?></textarea>
						</div>
					</div>
					<div class='form-group row'>
						<label class='col-sm-3 col-form-label' for='Objectivo'>Objectivo</label>
						<div class='col-sm-9'>
							<textarea class='form-control' id='objcetive_pt' name='objcetive_pt' rows='5'><?php echo $objcetive_pt; ?></textarea>
						</div>
					</div>
					<div class='form-group row'>
						<label class='col-sm-3 col-form-label' for='Hist&#243;ria'>Hist&#243;ria</label>
						<div class='col-sm-9'>
							<textarea class='form-control' id='history_pt' name='history_pt' rows='5'><?php echo $history_pt; ?></textarea>
						</div>
					</div>
				  </div>
				  <div class="col-sm-6">
				  	<div class='form-group row'>
						<label class='col-sm-3 col-form-label' for='Vision'>Vision </label>
						<div class='col-sm-9'>
							<textarea class='form-control' id='vision_en' name='vision_en' rows='5'><?php echo $vision_en; ?></textarea>
						</div>
					</div>
					<div class='form-group row'>
						<label class='col-sm-3 col-form-label' for='Mission'>Mission</label>
						<div class='col-sm-9'>
							<textarea class='form-control' id='mission_en' name='mission_en' rows='5'><?php echo $mission_en; ?></textarea>
						</div>
					</div>
					<div class='form-group row'>
						<label class='col-sm-3 col-form-label' for='Profile'>Profile</label>
						<div class='col-sm-9'>
							<textarea class='form-control' id='profile_en' name='profile_en' rows='5'><?php echo $profile_pt; ?></textarea>
						</div>
					</div>
					<div class='form-group row'>
						<label class='col-sm-3 col-form-label' for='Objective'>Objective</label>
						<div class='col-sm-9'>
							<textarea class='form-control' id='objcetive_en' name='objcetive_en' rows='5'><?php echo $objcetive_en; ?></textarea>
						</div>
					</div>
					<div class='form-group row'>
						<label class='col-sm-3 col-form-label' for='History'>History</label>
						<div class='col-sm-9'>
							<textarea class='form-control' id='history_en' name='history_en' rows='5'><?php echo $history_en; ?></textarea>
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

case "image": 
	$hashed=$_GET['hashed'];
	$depid=$department->viewDepartmentEdit('id',$hashed);
	$name_pt=$department->viewDepartmentEdit('name_pt',$hashed);
	$id=$depabout->viewDepAboutEdit('id',$depid);
	$image=$depabout->viewDepAboutEdit('image',$depid);
	?>
	<ol class="breadcrumb mb-2 mt-1">
		<li class="breadcrumb-item"><a href="department-detail-<?php echo "$hashed"; ?>.html">Perfil <?php echo "$name_pt"; ?></a></li>
	</ol>
	<div class="row">
		<div class="col-sm-12">
	<?php if ($_SESSION['level']=='admin'){ ?>
			<div class="card shadow-lg pt-1 rounded">
				<div class="card-header bg-steel">Altera Imagen</div>
				<div class="card-body">
					<h4><?php echo "$title";?></h4>
					<hr/>
				<form method="POST" action="<?php echo"$control?module=depabout&act=image"; ?>"enctype='multipart/form-data'>
				<?php 
				echo "<input type='hidden' name='id' value='$id'><input type='hidden' name='hashed' value='$hashed'>";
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