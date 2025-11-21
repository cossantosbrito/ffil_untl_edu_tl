<?php
$control="modules/banner/control.php";

$users 	= new Users();
$banner = new Banner();
if (!$login->get_sesi())
{
header("location:login.html");
}

switch($_GET['act']){
	
default: ?>
	<div class="row">
		<div class="col-sm-12">
			<div class="card shadow-lg pt-1 rounded">
				<div class="card-header bg-steel">Banner
					<i class="fa fa-long-arrow-right"></i>
					<a class="btn btn-sm btn-info" href="banner-add.html">Aumenta <i class="fa fa-plus"></i></a>
				</div>
				<div class="card-body">
					<div class="row">
					<?php
						$no=1;
						$array=$banner->viewBanner();
						foreach($array as $r) {
						echo "<div class='col-sm-12'><center>";
						echo "<img src='../media/banner/$r[image]' width='80%' class='mb-2'><br/>";
						if ($r['is_active']==True) {
							echo "<i class='fa fa-check' color='green'></i>";
						}
						echo "<a class='btn btn-sm btn-info' href='$control?module=banner&act=enable&id=$r[id]' title='Enable'><i class='fa fa-check'></i></a> ";
						echo "<a class='btn btn-sm btn-danger' href='$control?module=banner&act=delete&id=$r[id]' title='Apaga'><i class='fa fa-close'></i></a> ";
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
		<li class="breadcrumb-item"><a href="banner.html">Banner</a></li>
	</ol>
	<div class="row">
		<div class="col-sm-12">
			<div class="card shadow-lg pt-1 rounded">
				<div class="card-header bg-steel">Aumenta</div>
				<div class="card-body">
					<form method="POST" action="<?php echo"$control?module=banner&act=input"; ?>"enctype="multipart/form-data">
					<?php 
					$array=$banner->viewBannerLast();
					foreach($array as $rid) { $lastid=$rid['lastid']+1; echo "<input type='hidden' name='lastid' value='$lastid'>"; }
					?>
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
						<a class="btn btn-secondary btn-sm" href="banner.html"><i class="fa fa-close"></i> Cancela</a>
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