<?php
$control = "modules/projects_research/control.php";
include_once 'include/f_combobox.php';
include_once 'include/f_date.php';

$tgl_sekarang = date("Ymd");
$tgl_skrg     = date("d");
$bln_sekarang = date("m");
$thn_sekarang = date("Y");
$jam_sekarang = date("H:i:s");

$users 	= new Users();
$projects = new Projects();
if (!$login->get_sesi()) {
	header("location:login.html");
}

switch ($_GET['act']) {

	default: ?>
		<div class="row">
			<div class="col-sm-12">
				<div class="card shadow-lg pt-1 rounded">
					<div class="card-header bg-steel">Projeto
						<i class="fa fa-long-arrow-right"></i>
						<a class="btn btn-sm btn-info" href="projects-add.html">Aumenta <i class="fa fa-plus"></i></a>
					</div>
					<div class="card-body">
						<section id='no-more-tables'>
							<table class="table table-sm" id="example" width="100%" cellspacing="0">
								<thead>
									<tr>
										<th>Nu.</th>
										<th>Title</th>
										<th>Content</th>
									</tr>
								</thead>
								<tbody>
									<?php
									$no = 1;
									$array = $projects->viewProjects();
									foreach ($array as $r) {
									?>
										<tr>
											<td data-title="Nu."><?php echo "$no"; ?></td>
											<td data-title="Title"><?php echo "<a href='projects-detail-$r[hashed].html'>$r[title_pt]</a>"; ?></td>
											<td data-title="Content"><?php echo "$r[content_pt]"; ?></td>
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
			</div>
			<!--end col-->
		</div>
		<!--end row-->
	<?php
		break;

	case "add": ?>
		<ol class="breadcrumb mb-2 mt-1">
			<li class="breadcrumb-item"><a href="projects.html">Projetos</a></li>
		</ol>
		<div class="row">
			<div class="col-sm-12">
				<div class="card shadow-lg pt-1 rounded">
					<div class="card-header bg-steel">Aumenta Projetos</div>
					<div class="card-body">
						<form method="POST" action="<?php echo "$control?module=projects&act=input"; ?>">
							<?php
							$lastid1 = $projects->viewProjectsLast('lastid');
								$lastid = $lastid1 + 1;
								echo "<input type='hidden' name='lastid' value='$lastid'>";
							
							?>
							<div class='form-group row'>
								<label class='col-sm-3 col-form-label' for='Com'>Titulo </label>
								<div class='col-sm-9'>
									<input type="text" class="form-control" id="title" name="title_pt" placeholder="Titulo" required="required" />
								</div>
							</div>
							<div class='form-group row'>
								<label class='col-sm-3 col-form-label' for='Com'>Title </label>
								<div class='col-sm-9'>
									<input type="text" class="form-control" id="title" name="title_en" placeholder="Title" />
								</div>
							</div>
							<div class='form-group row'>
								<label class='col-sm-3 col-form-label' for='Com'>Content PT </label>
								<div class='col-sm-9'>
									<input type="text" class="form-control" id="content_pt" name="content_pt" placeholder="Content" required="required" />
								</div>
							</div>
							<div class='form-group row'>
								<label class='col-sm-3 col-form-label' for='Com'>Content EN </label>
								<div class='col-sm-9'>
									<input type="text" class="form-control" id="content_en" name="content_en" placeholder="Content EN" required="required" />
								</div>
							</div>

							<div class="form-group align-items-center justify-content-between mt-4 mb-0">
								<a class="btn btn-secondary btn-sm" href="projects.html"><i class="fa fa-close"></i> Cancela</a>
								<button class="btn btn-sm btn-info" type="submit">Guarda <i class="fa fa-save"></i></button>
							</div>
						</form>
					</div>
					<!--end card-body-->
				</div>
				<!--end card-->
			</div>
			<!--end col-->
		</div>
		<!--end row-->
	<?php
		break;

	case "edit":
		$hashed = $_GET['hashed'];
		$project_id = $projects->viewProjectsEdit('id', $hashed);
		$title_pt = $projects->viewProjectsEdit('title_pt', $hashed);
		$title_en = $projects->viewProjectsEdit('title_en', $hashed);
		$content_pt = $projects->viewProjectsEdit('content_pt', $hashed);
		$content_en = $projects->viewProjectsEdit('content_en', $hashed);
		$date_created = $projects->viewProjectsEdit('date_created', $hashed);
		$image = $projects->viewProjectsEdit('image', $hashed);
		$isactive = $projects->viewProjectsEdit('is_active', $hashed);
	?>
		<ol class="breadcrumb mb-2 mt-1">
			<li class="breadcrumb-item"><a href="cooperation.html">Projetos</a></li>
		</ol>
		<div class="row">
			<div class="col-sm-12">
				<div class="card shadow-lg pt-1 rounded">
					<div class="card-header bg-steel">Altera Projetos</div>
					<div class="card-body">
						<form method="POST" action="<?php echo "$control?module=projects&act=update"; ?>" enctype="multipart/form-data">
							<?php echo "<input type='hidden' name='hashed' value='$hashed'>"; ?>

							<div class='form-group row'>
								<label class='col-sm-3 col-form-label' for='Com'>Titulo </label>
								<div class='col-sm-9'>
									<input type="text" class="form-control" id="title" name="title_pt" placeholder="Titulo" required="required" value="<?php echo "$title_pt"; ?>" />
								</div>
							</div>
							<div class='form-group row'>
								<label class='col-sm-3 col-form-label' for='Com'>Title </label>
								<div class='col-sm-9'>
									<input type="text" class="form-control" id="title" name="title_en" placeholder="Title" required="required" value="<?php echo "$title_en"; ?>" />
								</div>
							</div>
							<div class='form-group row'>
								<label class='col-sm-3 col-form-label' for='Com'>Content PT </label>
								<div class='col-sm-9'>
									<input type="text" class="form-control" id="content_pt" name="content_pt" placeholder="Content" required="required" value="<?php echo "$content_pt"; ?>" />
								</div>
							</div>
							<div class='form-group row'>
								<label class='col-sm-3 col-form-label' for='Com'>Content EN </label>
								<div class='col-sm-9'>
									<input type="text" class="form-control" id="content_en" name="content_en" placeholder="Content EN" required="required" value="<?php echo "$content_en"; ?>" />
								</div>
							</div>
							
							<div class="form-group align-items-center justify-content-between mt-4 mb-0">
								<a class="btn btn-secondary btn-sm" href="projects.html"><i class="fa fa-close"></i> Cancel</a>
								<button class="btn btn-sm btn-info" type="submit">Save <i class="fa fa-save"></i></button>
							</div>
						</form>
					</div>
					<!--end card-body-->
				</div>
				<!--end card-->
			</div>
			<!--end col-->
		</div>
		<!--end row-->
	<?php
		break;

	case "detail":
		$hashed = $_GET['hashed'];
		$project_id = $projects->viewProjectsEdit('id', $hashed);
		$title_pt = $projects->viewProjectsEdit('title_pt', $hashed);
		$title_en = $projects->viewProjectsEdit('title_en', $hashed);
		$content_pt = $projects->viewProjectsEdit('content_pt', $hashed);
		$content_en = $projects->viewProjectsEdit('content_en', $hashed);
		$date_created = $projects->viewProjectsEdit('date_created', $hashed);
		$image = $projects->viewProjectsEdit('image', $hashed);
		$isactive = $projects->viewProjectsEdit('is_active', $hashed);
		
		$year3 = substr($date_created, 0, 4);
		$month3 = getMonthPt(substr($date_created, 5, 2));
		$date3 = substr($date_created, 8, 2);
		if ($isactive == True) {
			$status = "Ativo";
		} else {
			$status = "Desativo";
		}
	?>
		<ol class="breadcrumb mb-2 mt-1">
			<li class="breadcrumb-item"><a href="cooperation.html">Projetos</a></li>
		</ol>
		<div class="row">
			<div class="col-sm-12">
				<div class="card shadow-lg pt-1 rounded">
					<div class="card-header bg-steel">Detalha Projeto e Pesquisa
						<i class="fa fa-long-arrow-right"></i>
						<a class="btn btn-sm btn-info" href="projects-edit-<?php echo "$hashed"; ?>.html">Altera <i class="fa fa-edit"></i></a>
						<a class="btn btn-sm btn-success" href="<?php echo "$control?module=projects&act=enable&hashed=$hashed" ?>">Ativa <i class="fa fa-check"></i></a>
						<a class="btn btn-sm btn-danger" href="<?php echo "$control?module=projects&act=disable&hashed=$hashed" ?>">Desativa <i class="fa fa-ban"></i></a>
					</div>
					<div class="card-body">
						<div class="row">
							<div class="col-sm-8">
								<h5><small><strong> </strong></small></h5>
								<h4><?php echo "$title_pt"; ?></h4>
								<p><small><strong></strong> <?php echo "$content_pt"; ?></small></p>
<p><small>Status :</small> <?php echo $status; ?> | Created : <?php echo $date3 .' de '. $month3 .' de '. $year3; ?></p>
								<hr />
							</div>
							<!--end col-->
							<div class="col-sm-4">
								<h6>LOGO <a href="projects-image-<?php echo "$hashed"; ?>.html"><i class="fa fa-edit"></i></a></h6>
								<hr />
								<?php echo "<img src='../media/projects_research/$image' class='img-rounded mb-2'>"; ?>
							</div>
							<!--end col-->
						</div>
						<!--end row-->
					</div>
					<!--end card-body-->
				</div>
				<!--end card-->
			</div>
			<!--end col-->
		</div>
		<!--end row-->
	<?php
		break;

	case "image":
		$hashed = $_GET['hashed'];
		$title_pt = $projects->viewProjectsEdit('title_pt', $hashed);
		$image = $projects->viewProjectsEdit('image', $hashed);
	?>
		<ol class="breadcrumb mb-2 mt-1">
			<li class="breadcrumb-item"><a href="projects.html">Projeto</a></li>
			<li class="breadcrumb-item"><a href="projects-detail-<?php echo "$hashed"; ?>.html">Detalha</a></li>
		</ol>
		<div class="row">
			<div class="col-sm-12">
				<?php if ($_SESSION['level'] == 'admin') { ?>
					<div class="card shadow-lg pt-1 rounded">
						<div class="card-header bg-steel">Altera Imagen</div>
						<div class="card-body">
							<h4><?php echo "$title_pt"; ?></h4>
							<hr />
							<form method="POST" action="<?php echo "$control?module=projects&act=image"; ?>" enctype='multipart/form-data'>
								<?php
								echo "<input type='hidden' name='hashed' value='$hashed'>";
								?>
								<div class='form-group row'>
									<label class='col-sm-3 col-form-label' for='Select Image'>Select Image</label>
									<div class='col-sm-9'>
										<input type='file' id='fupload' name='fupload' class='form-control' multiple='' required="required">
									</div>
								</div>
								<div class='form-group row'>
									<div class='col-sm-6'>
										<img src='<?php echo "../media/projects_research/$image"; ?>'>
									</div>
									<div class='col-sm-6'>
										<img id="output" />
									</div>
								</div>

								<div class="form-group align-items-center justify-content-between mt-4 mb-0">
									<?php
									echo "<a class='btn btn-secondary btn-sm' href='projects-detail-$hashed.html'><i class='fa fa-close'></i> Cancela</a>";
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