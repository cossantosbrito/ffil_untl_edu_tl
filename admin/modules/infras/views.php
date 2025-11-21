<?php
$control="modules/infras/control.php";

$users 	= new Users();
$infras = new Infras();
if (!$login->get_sesi())
{
header("location:login.html");
}

switch($_GET['act']){
	
default: ?>
	<div class="row">
		<div class="col-sm-12">
			<div class="card shadow-lg pt-1 rounded">
				<div class="card-header bg-steel">Infraestrutura
					<i class="fa fa-long-arrow-right"></i>
					<a class="btn btn-sm btn-info" href="infras-add.html">Aumenta <i class="fa fa-plus"></i></a>
				</div>
				<div class="card-body">
					<div class="row">
					<?php
						$no=1;
						$array=$infras->viewInfras();
						foreach($array as $r) {
						echo "<div class='col-sm-3'><center>";
						echo "<img src='../media/infras/_$r[image]' width='100%' class='mb-2'><br/>";
						echo "$r[description]<hr/>";
						echo "<a class='btn btn-sm btn-info' href='infras-edit-$r[hashed].html' title='Altera'><i class='fa fa-edit'></i></a> ";
						echo "<a class='btn btn-sm btn-danger' href='$control?module=infras&act=delete&hashed=$r[hashed]' title='Apaga'><i class='fa fa-close'></i></a> ";
						echo "</center></div>";
						}
					?>
					</div>
				</div><!--end card-body-->
			</div><!--end card-->
		</div><!--end col-->
	</div><!--end row-->
<?php
break;

case "add": ?>
	<ol class="breadcrumb mb-2 mt-1">
		<li class="breadcrumb-item"><a href="infras.html">Infraestrutura</a></li>
	</ol>
	<div class="row">
		<div class="col-sm-12">
			<div class="card shadow-lg pt-1 rounded">
				<div class="card-header bg-steel">Aumenta</div>
				<div class="card-body">
					<form method="POST" action="<?php echo"$control?module=infras&act=input"; ?>"enctype="multipart/form-data">
					<?php 
					$array=$infras->viewInfrasLast();
					foreach($array as $rid) { $lastid=$rid['lastid']+1; echo "<input type='hidden' name='lastid' value='$lastid'>"; }
					?>
					<div class='form-group row'>
						<label class='col-sm-3 col-form-label' for='Descri&#231;&#227;o'>Descri&#231;&#227;o</label>
						<div class='col-sm-9'>
							<textarea class='form-control' name='description_pt' id='description_pt' rows='3'></textarea>
						</div>
					</div>
					<div class='form-group row'>
						<label class='col-sm-3 col-form-label' for='Description'>Description</label>
						<div class='col-sm-9'>
							<textarea class='form-control' name='description_en' id='description_en' rows='3'></textarea>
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
							<img id="output" width="150"/>
						</div>
					</div>

                    <div class="form-group align-items-center justify-content-between mt-4 mb-0">
						<a class="btn btn-secondary btn-sm" href="infras.html"><i class="fa fa-close"></i> Cancela</a>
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
	$description_pt=$infras->viewInfrasEdit('description_pt',$hashed);
	$description_en=$infras->viewInfrasEdit('description_en',$hashed);
	$image=$infras->viewInfrasEdit('image',$hashed);
	?>
	<ol class="breadcrumb mb-2 mt-1">
		<li class="breadcrumb-item"><a href="infras.html">Infraestrutura</a></li>
	</ol>
	<div class="row">
		<div class="col-sm-12">
			<div class="card shadow-lg pt-1 rounded">
				<div class="card-header bg-steel">Altera</div>
				<div class="card-body">
				<form method="POST" action="<?php echo"$control?module=infras&act=update"; ?>"enctype="multipart/form-data">
					<?php echo "<input type='hidden' name='hashed' value='$hashed'>"; ?>
					
					<div class='form-group row'>
						<label class='col-sm-3 col-form-label' for='Descri&#231;&#227;o'>Descri&#231;&#227;o</label>
						<div class='col-sm-9'>
							<textarea class='form-control' name='description_pt' id='description_pt' rows='3'><?php echo $description_pt; ?></textarea>
						</div>
					</div>
					<div class='form-group row'>
						<label class='col-sm-3 col-form-label' for='Description'>Description</label>
						<div class='col-sm-9'>
							<textarea class='form-control' name='description_en' id='description_en' rows='3'><?php echo $description_en; ?></textarea>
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
							<img src='<?php echo "../media/infras/_$image"; ?>'width="100">
						</div>
						<div class='col-sm-6'>
							<img id="output" width="100"/>
						</div>
					</div>

					<div class="form-group align-items-center justify-content-between mt-4 mb-0">
						<a class="btn btn-secondary btn-sm" href="infras.html"><i class="fa fa-close"></i> Cancela</a>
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