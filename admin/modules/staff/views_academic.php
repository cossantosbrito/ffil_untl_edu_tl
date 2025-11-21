<?php
$control="modules/staff/control_academic.php";
include_once 'include/f_combobox.php';
include_once 'include/f_date.php';

$tgl_sekarang = date("Ymd");
$tgl_skrg     = date("d");
$bln_sekarang = date("m");
$thn_sekarang = date("Y");
$jam_sekarang = date("H:i:s");

$users 		= new Users();
$staff 		= new Staff();
$staffaca	= new StaffAca();
$acalevel 	= new AcademicLevel();
if (!$login->get_sesi())
{
header("location:login.html");
}

switch($_GET['act']){

default:
break;

case "add": 
	$hashed=$_GET['hashed'];
	//$staffposid=$_GET['staffposid'];
	$staffid=$staff->viewStaffEdit('id',$hashed);
	$name=$staff->viewStaffEdit('name',$hashed);
	?>
	<ol class="breadcrumb mb-2 mt-1">
		<li class="breadcrumb-item"><a href="staff-detail-<?php echo $hashed;?>.html"><?php echo "$name"; ?></a></li>
	</ol>
	<div class="row">
		<div class="col-sm-12">
	<?php if ($_SESSION['level']=='admin'){ ?>
			<div class="card shadow-lg pt-1 rounded">
				<div class="card-header ">Aumenta Habilita&#231;&#227;o Liter&#225;ria</div>
				<div class="card-body">
					<h5><?php echo "$name"; ?></h5>
					<hr/>
				<form method="POST" action="<?php echo"$control?module=staffacademic&act=input"; ?>">
					<?php echo "<input type='hidden' name='staffid' value='$staffid'><input type='hidden' name='hashed' value='$hashed'>"; ?>
					<?php 
					$array=$staffaca->viewStaffAcaLast();
					foreach($array as $rid) { $lastid=$rid['lastid']+1; echo "<input type='hidden' name='lastid' value='$lastid'>"; }
					?>
					<div class='form-group row'>
						<label class='col-sm-3 col-form-label' for='N&#237;vel Academico'><strong>N&#237;vel Academico</strong></label>
						<div class='col-sm-4'>
							<select id='levelid' name='levelid' class='form-control' required>
								<option value="">---</option>
								<?php
								$array=$acalevel->viewAcademicLevel();
								foreach($array as $r) {
									echo "<option value='$r[id]'>$r[name_pt]</option>";
								}
								?>
							</select>
						</div>
					</div>
                    <div class="form-group row">
                    	<label class='col-sm-3 col-form-label' for="Universidade">Universidade</label>
                    	<div class='col-sm-9'>
	                    	<input type="text" class="form-control" id="university" name="university" placeholder="Universidade"/>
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
                    <div class="form-group row">
                    	<label class='col-sm-3 col-form-label' for="Area Especialiade">Area Especialiade</label>
                    	<div class='col-sm-9'>
	                    	<input type="text" class="form-control" id="area" name="area" placeholder="Area Especialidade"/>
	                    </div>
                    </div>

					<div class="form-group align-items-center justify-content-between mt-4 mb-0">
						<a class="btn btn-secondary btn-sm" href="staff-detail-<?php echo "$hashed";?>.html"><i class="fa fa-close"></i> Cancela</a>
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
	$staffacaid=$_GET['staffacaid'];
	$staffid=$staff->viewStaffEdit('id',$hashed);
	$name=$staff->viewStaffEdit('name',$hashed);
	$levelid=$staffaca->viewStaffAcaEdit('level_id',$staffacaid);
	$university=$staffaca->viewStaffAcaEdit('university',$staffacaid);
	$startdate=$staffaca->viewStaffAcaEdit('start_date',$staffacaid);
	$enddate=$staffaca->viewStaffAcaEdit('end_date',$staffacaid);
	$area=$staffaca->viewStaffAcaEdit('area',$staffacaid);
	$staffhashed=$staffaca->viewStaffAcaEdit('hashed',$staffacaid);
	?>
	<ol class="breadcrumb mb-2 mt-1">
		<li class="breadcrumb-item"><a href="staff-detail-<?php echo $hashed;?>.html"><?php echo "$name"; ?></a></li>
	</ol>
	<div class="row">
		<div class="col-sm-12">
	<?php if ($_SESSION['level']=='admin'){ ?>
			<div class="card shadow-lg pt-1 rounded">
				<div class="card-header bg-steel">Aumenta Habilita&#231;&#227;o Liter&#225;ria</div>
				<div class="card-body">
					<h5><?php echo "$name"; ?></h5>
					<hr/>
				<form method="POST" action="<?php echo"$control?module=staffacademic&act=update"; ?>">
					<?php echo "<input type='hidden' name='staffhashed' value='$staffhashed'><input type='hidden' name='hashed' value='$hashed'>"; ?>
					<?php 
					$array=$staffaca->viewStaffAcaLast();
					foreach($array as $rid) { $lastid=$rid['lastid']+1; echo "<input type='hidden' name='lastid' value='$lastid'>"; }
					?>
					<div class='form-group row'>
						<label class='col-sm-3 col-form-label' for='N&#237;vel Academico'><strong>N&#237;vel Academico</strong></label>
						<div class='col-sm-4'>
							<select id='levelid' name='levelid' class='form-control' required>
								<option value="">---</option>
								<?php
								$array=$acalevel->viewAcademicLevel();
								foreach($array as $r) {
									if ($levelid==$r['id']){ echo "<option value='$r[id]' selected>$r[name_pt]</option>"; }
									else{ echo "<option value='$r[id]'>$r[name_pt]</option>"; }
								}
								?>
							</select>
						</div>
					</div>
                    <div class="form-group row">
                    	<label class='col-sm-3 col-form-label' for="Universidade">Universidade</label>
                    	<div class='col-sm-9'>
	                    	<input type="text" class="form-control" id="university" name="university" placeholder="Universidade" value="<?php echo "$university"; ?>" />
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
                    <div class="form-group row">
                    	<label class='col-sm-3 col-form-label' for="Area Especialiade">Area Especialiade</label>
                    	<div class='col-sm-9'>
	                    	<input type="text" class="form-control" id="area" name="area" placeholder="Area Especialidade" value="<?php echo "$area"; ?>"/>
	                    </div>
                    </div>

					<div class="form-group align-items-center justify-content-between mt-4 mb-0">
						<a class="btn btn-secondary btn-sm" href="staff-detail-<?php echo "$hashed";?>.html"><i class="fa fa-close"></i> Cancela</a>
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