<?php
$control="modules/news/control.php";
include_once 'include/f_date.php';

$news 		= new News();
$newsimage 	= new NewsImage();
$users 		= new Users();
if (!$login->get_sesi())
{
header("location:login.html");
}

switch($_GET['act']){
	
default: ?>
	<ol class="breadcrumb mb-2 mt-1">
		<li class="breadcrumb-item"><a href="news.html">Actividades</a></li>
	</ol>
	<div class="row">
		<div class="col-sm-12">
			<div class="card shadow-lg pt-1 rounded">
				<div class="card-header bg-steel">Imagens das Actividades</div>
				<div class="card-body">
					<section id='no-more-tables'>
						<table class="table table-sm" id="example" width="100%" cellspacing="0">
							<thead>
								<tr>
									<th rowspan="2">NU.</th>
									<th rowspan="2">T&#237;tulu</th>
									<th colspan="2">Publicado</th>
								</tr>
								<tr>
									<th>Pelo</th><th>Data</th>
								</tr>
							</thead>
							<tbody>
						<?php
						$no=1;
						$array=$news->viewNews();
						foreach($array as $r) {
							$title = substr($r['title'], 0,60);
							$year = substr($r['date_posted'], 0,4);
							$month = getMonthPt(substr($r['date_posted'], 5,2));
							$date = substr($r['date_posted'], 8,2);
							?>
							<tr>
								<td data-title="Nu."><?php echo "$no"; ?></td>
								<td data-title="Title">
									<?php 
									echo "<a href='news_images-add-$r[hashed].html'>$title ...</a>"; ?>
										
								</td>
								<td data-title="Publicado pelo">
									<?php 
									$username=$users->viewUserEdit2('username',$r['user_id']);
									echo strtoupper($username);
									?>
								</td>
								<td data-title="Data Publicado">
									<?php 
									echo "Dia $date de $month de $year";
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
		</div><!--end col-->
	</div><!--end row-->
<?php
break;

case "add": 
	$hashed=$_GET['hashed'];
	$newsid=$news->viewNewsEdit('id',$hashed);
	$title=$news->viewNewsEdit('title',$hashed);
	$titleseo=$news->viewNewsEdit('titleseo',$hashed);
	$content=$news->viewNewsEdit('content',$hashed);
	$dateposted=$news->viewNewsEdit('dateposted',$hashed);
	$year = substr($dateposted, 0,4);
	$month = substr($dateposted, 5,2);
	?>
	<ol class="breadcrumb mb-2 mt-1">
		<li class="breadcrumb-item"><a href="news.html">Actividades</a></li>
		<li class="breadcrumb-item"><a href="news-detail-<?php echo "$hashed"; ?>.html">Detalha</a></li>
	</ol>
	<div class="row">
		<div class="col-sm-12">
			<div class="card shadow-lg pt-1 rounded">
				<div class="card-header bg-steel">Imagens da Actividade</div>
				<div class="card-body">
					<h5><?php echo "$title"; ?></h5>
					<hr/>
						
					<form method="POST" action="<?php echo"$control?module=news&act=imageadd"; ?>"enctype='multipart/form-data'>
						<?php 
						echo "<input type='hidden' name='newsid' value='$newsid'>";
						echo "<input type='hidden' name='hashed' value='$hashed'>";
						$array=$newsimage->viewNewsImageLast();
						foreach($array as $rid) { $lastid=$rid['lastid']+1; echo "<input type='hidden' name='lastid' value='$lastid'>"; }
						?>
						<div class='form-group row'>
							<label class='col-sm-3 col-form-label' for='Description'>Description</label>
							<div class='col-sm-9'>
								<input type="text" class="form-control" id="description" name="description" placeholder="Description" required="required"/>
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
						<?php
						echo "<a class='btn btn-secondary btn-sm' href='news-detail-$hashed.html'><i class='fa fa-close'></i> Cancela</a>";
						?>
							<button class="btn btn-sm btn-info" type="submit">Guarda <i class="fa fa-save"></i></button>
						</div>
					</form>
					<hr/>
					<div class="row">
						<?php
						$no=1;
						$array=$newsimage->viewNewsImage2($newsid);
						foreach($array as $r) { 
							echo "<div class='col-sm-4 mb-2'>
								<a href='../media/$r[file_path]/$r[file]' target='_blank'><img src='../media/$r[file_path]/_$r[file]' class='img-rounded mb-1' width='100%' alt='$r[description]'></a>
								<p>$r[description]
								<a class='btn btn-sm btn-info' href='news_images-edit-$hashed-$r[hashed].html'><i class='fa fa-edit'></i></a>
								<a class='btn btn-sm btn-danger' href='#deleteModal$r[id]' data-toggle='modal'><i class='fa fa-trash'></i></a></p>
								</div>";
							require("modules/news/delete_modal.php");
						}
						?>
					</div><!--end row-->
				</div><!--end card-body-->
			</div><!--end card-->
		</div><!--end col-->
	</div><!--end row-->
<?php
break;

case "edit": 
	$newshashed=$_GET['newshashed'];
	$hashed=$_GET['hashed'];
	$newsid=$news->viewNewsEdit('id',$newshashed);
	$imageid=$newsimage->viewNewsImageEdit('id',$hashed);
	$description=$newsimage->viewNewsImageEdit('description',$hashed);
	$filepath=$newsimage->viewNewsImageEdit('filepath',$hashed);
	$file=$newsimage->viewNewsImageEdit('file',$hashed);
	?>
	<ol class="breadcrumb mb-2 mt-1">
		<li class="breadcrumb-item"><a href="news.html">Actividades</a></li>
		<li class="breadcrumb-item"><a href="news-detail-<?php echo "$hashed"; ?>.html">Detalha</a></li>
		<li class="breadcrumb-item"><a href="news_images-add-<?php echo $newshashed;?>.html">Imagen</a></li>
	</ol>
	<div class="row">
		<div class="col-sm-12">
			<div class="card shadow-lg pt-1 rounded">
				<div class="card-header bg-steel">Altera Imagen</div>
				<div class="card-body">
				<form method="POST" action="<?php echo"$control?module=news&act=imageupdate"; ?>"enctype='multipart/form-data'>
				<?php 
				echo "<input type='hidden' name='hashed' value='$hashed'>";
				echo "<input type='hidden' name='imageid' value='$imageid'>";
				echo "<input type='hidden' name='newshashed' value='$newshashed'>";
				echo "<input type='hidden' name='file' value='$file'>";
				?>
				<div class='form-group row'>
					<label class='col-sm-3 col-form-label' for='Description'>Description</label>
					<div class='col-sm-9'>
						<input type="text" class="form-control" id="description" name="description" placeholder="Description" required="required" value="<?php echo $description; ?>" />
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
						<img src='<?php echo "../media/$filepath/_$file"; ?>'>
					</div>
					<div class='col-sm-6'>
						<img id="output" width="400"/>
					</div>
				</div>

                <div class="form-group align-items-center justify-content-between mt-4 mb-0">
					<a class="btn btn-secondary btn-sm" href="news_images-add-<?php echo $newshashed;?>.html"><i class="fa fa-close"></i> Cancela</a>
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