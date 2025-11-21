<?php
$control = "modules/about/control.php";

$users 	= new Users();
$aboutf	= new AboutF();
if (!$login->get_sesi()) {
	header("location:login.html");
}

switch ($_GET['act']) {

	default:
		$id = 1;
		$vision_pt = $aboutf->viewAboutFEdit('vision_pt', $id);
		$mission_pt = $aboutf->viewAboutFEdit('mission_pt', $id);
		$profile_pt = $aboutf->viewAboutFEdit('profile_pt', $id);
		$objcetive_pt = $aboutf->viewAboutFEdit('objcetive_pt', $id);
		$history_pt = $aboutf->viewAboutFEdit('history_pt', $id);
		$vision_en = $aboutf->viewAboutFEdit('vision_en', $id);
		$mission_en = $aboutf->viewAboutFEdit('mission_en', $id);
		$profile_en = $aboutf->viewAboutFEdit('profile_en', $id);
		$objcetive_en = $aboutf->viewAboutFEdit('objcetive_en', $id);
		$history_en = $aboutf->viewAboutFEdit('history_en', $id);
		$image = $aboutf->viewAboutFEdit('image', $id);
		$orgchart = $aboutf->viewAboutFEdit('org_chart', $id);
?>
		<div class="row">
			<div class="col-sm-12">
				<?php if ($_SESSION['level'] == 'admin') { ?>
					<div class="card shadow-lg pt-1 rounded">
						<div class="card-header bg-steel">Perfil Faculdade


							<i class="fa fa-long-arrow-right"></i>
							<a class="btn btn-sm btn-info" href="about-edit-1.html">Altera <i class="fa fa-edit"></i></a>
						</div>
						<div class="card-body">
							<div class="row">
								<div class="col-sm-6">
									<section id='no-more-tables'>
										<table class="table table-sm table-striped">
											<tr>
												<th>Vis&#227;o</th>
												<td><?php echo "$vision_pt"; ?></td>
											</tr>
											<tr>
												<th>Miss&#227;o</th>
												<td><?php echo $mission_pt; ?></td>
											</tr>
											<tr>
												<th>Perfil</th>
												<td><?php echo $profile_pt; ?></td>
											</tr>
											<tr>
												<th>Objectivo</th>
												<td><?php echo $objcetive_pt; ?></td>
											</tr>
											<tr>
												<th>Hist&#243;ria</th>
												<td><?php echo $history_pt; ?></td>
											</tr>
										</table>
									</section>
								</div>
								<div class="col-sm-6">
									<table class="table table-sm table-striped">
										<tr>
											<th>Vision</th>
											<td><?php echo $vision_en; ?></td>
										</tr>
										<tr>
											<th>Mision</th>
											<td><?php echo $mission_en; ?></td>
										</tr>
										<tr>
											<th>Profile</th>
											<td><?php echo $profile_en; ?></td>
										</tr>
										<tr>
											<th>Objective</th>
											<td><?php echo $objcetive_en; ?></td>
										</tr>
										<tr>
											<th>Hisotry</th>
											<td><?php echo $history_en; ?></td>
										</tr>
									</table>
								</div>
							</div>
							<hr />
							<div class="row">
								<div class="col-sm-6">
									<center>
										<h4>IMAGEN PERFIL</h4>
										<?php echo "<img src='../media/about/_$image' width='90%'>"; ?>
										<hr /><a class="btn btn-sm btn-info" href="about-image.html"><i class="fa fa-edit"></i></a>
									</center>
								</div>
								<!--end col-->
								<div class="col-sm-6">
									<center>
										<h4>ORGANOGRAMAS</h4>
										<?php echo "<img src='../media/about/_$orgchart' width='90%'>"; ?>
										<hr /><a class="btn btn-sm btn-info" href="about-orgchart.html"><i class="fa fa-edit"></i></a>
									</center>
								</div>
								<!--end col-->
							</div>
							<!--end row-->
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
		$id = 1;
		$vision_pt = $aboutf->viewAboutFEdit('vision_pt', $id);
		$mission_pt = $aboutf->viewAboutFEdit('mission_pt', $id);
		$profile_pt = $aboutf->viewAboutFEdit('profile_pt', $id);
		$objcetive_pt = $aboutf->viewAboutFEdit('objcetive_pt', $id);
		$history_pt = $aboutf->viewAboutFEdit('history_pt', $id);
		$vision_en = $aboutf->viewAboutFEdit('vision_en', $id);
		$mission_en = $aboutf->viewAboutFEdit('mission_en', $id);
		$profile_en = $aboutf->viewAboutFEdit('profile_en', $id);
		$objcetive_en = $aboutf->viewAboutFEdit('objcetive_en', $id);
		$history_en = $aboutf->viewAboutFEdit('history_en', $id);
	?>
		<ol class="breadcrumb mb-2 mt-1">
			<li class="breadcrumb-item"><a href="about.html">Perfil Faculdade</a></li>
		</ol>
		<div class="row">
			<div class="col-sm-12">
				<?php if ($_SESSION['level'] == 'admin') { ?>
					<div class="card shadow-lg pt-1 rounded">
						<div class="card-header bg-steel">Altera Perfil Falculdade</div>
						<div class="card-body">
							<form method="POST" action="<?php echo "$control?module=about&act=update"; ?>">
								<?php echo "<input type='hidden' name='id' value='$id'>"; ?>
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
												<textarea class='form-control' id='profile_en' name='profile_en' rows='5'><?php echo $profile_en; ?></textarea>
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
									<a class="btn btn-secondary btn-sm" href="about.html"><i class="fa fa-close"></i> Cancela</a>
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

	case "image":
		$id = 1;
		$image = $aboutf->viewAboutFEdit('image', $id);
	?>
		<ol class="breadcrumb mb-2 mt-1">
			<li class="breadcrumb-item"><a href="about.html">Perfil Faculdade</a></li>
		</ol>
		<div class="row">
			<div class="col-sm-12">
				<?php if ($_SESSION['level'] == 'admin') { ?>
					<div class="card shadow-lg pt-1 rounded">
						<div class="card-header bg-steel">Altera Imagen Perfil</div>
						<div class="card-body">
							<h4><?php echo "$title"; ?></h4>
							<hr />
							<form method="POST" action="<?php echo "$control?module=about&act=image"; ?>" enctype='multipart/form-data'>
								<?php
								echo "<input type='hidden' name='id' value='$id'>";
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
										<img id="output" width="400" />
									</div>
								</div>

								<div class="form-group align-items-center justify-content-between mt-4 mb-0">
									<?php
									echo "<a class='btn btn-secondary btn-sm' href='about.html'><i class='fa fa-close'></i> Cancela</a>";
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

	case "orgchart":
		$id = 1;
		$orgchart = $aboutf->viewAboutFEdit('org_chart', $id);
	?>
		<ol class="breadcrumb mb-2 mt-1">
			<li class="breadcrumb-item"><a href="about.html">Perfil Faculdade</a></li>
		</ol>
		<div class="row">
			<div class="col-sm-12">
				<?php if ($_SESSION['level'] == 'admin') { ?>
					<div class="card shadow-lg pt-1 rounded">
						<div class="card-header bg-steel">Altera Organograma</div>
						<div class="card-body">
							<form method="POST" action="<?php echo "$control?module=about&act=orgchart"; ?>" enctype='multipart/form-data'>
								<?php
								echo "<input type='hidden' name='id' value='$id'>";
								?>
								<div class='form-group row'>
									<label class='col-sm-3 col-form-label' for='Select File'>Select File</label>
									<div class='col-sm-9'>
										<input type='file' id='fupload' name='fupload' class='form-control' multiple='' required="required">
									</div>
								</div>
								<div class='form-group row'>
									<div class='col-sm-6'>
										<img src='<?php echo "../media/about/_$orgchart"; ?>'>
									</div>
									<div class='col-sm-6'>
										<img id="output" width="400" />
									</div>
								</div>

								<div class="form-group align-items-center justify-content-between mt-4 mb-0">
									<?php
									echo "<a class='btn btn-secondary btn-sm' href='about.html'><i class='fa fa-close'></i> Cancela</a>";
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