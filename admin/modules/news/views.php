<?php
$control="modules/news/control.php";
include_once 'include/f_combobox.php';
include_once 'include/f_date.php';

$tgl_sekarang = date("Ymd");
$tgl_skrg     = date("d");
$bln_sekarang = date("m");
$thn_sekarang = date("Y");
$jam_sekarang = date("H:i:s");

$users 	= new Users();
$news 	= new News();
$newsimage 	= new NewsImage();
$newscategory 	= new NewsCategory();
if (!$login->get_sesi())
{
header("location:login.html");
}

switch($_GET['act']){
	
default: ?>
	<div class="row">
		<div class="col-sm-12">
			<div class="card shadow-lg pt-1 rounded">
				<div class="card-header bg-steel">Actividade
					<i class="fa fa-long-arrow-right"></i>
					<a class="btn btn-sm btn-info" href="news-add.html">Aumenta <i class="fa fa-plus"></i></a>
				</div>
				<div class="card-body">
					<section id='no-more-tables'>
						<table class="table table-sm" id="example" width="100%" cellspacing="0">
							<thead>
								<tr>
									<th>Nu.</th>
									<th>Lingua</th>
									<th>Titulu</th>
									<th>Autor</th>
									<th>P&#250;blica (Por & Data)</th>
									<th>Status</th>
									<th>Publicado</th>
									<th>#</th>
								</tr>
							</thead>
							<tbody>
						<?php
						$no=1;
						$array=$news->viewNews();
						foreach($array as $r) {							
							$title = substr($r['title'], 0,60);
							$year = substr($r['date_posted'], 0,4);
							$month = substr($r['date_posted'], 5,2);
							?>
							<tr>
								<td data-title="Nu."><?php echo "$no"; ?></td>
								<td data-title="Lingua"><?php echo "$r[language]"; ?></td>
								<td data-title="Title">
									<?php 
									echo "<a href='news-detail-$r[hashed].html'>$title ...</a>"; ?>
										
								</td>
								<td data-title="Autor"><?php echo "$r[author]"; ?></td>
								<td data-title="Posted (By & Date)">
									<?php 
									$username=$users->viewUserEdit2('username',$r['user_id']);
									echo strtoupper($username); 
									echo " on $r[date_posted]";
									?>
								</td>
								<td data-title="Status">
									<?php if($r['is_active']==1){
										echo "Ativo";
									} else { echo "Desativo"; }
									?>
								</td>
								<td data-title="Publicado">
									<?php if($r['is_publish']==True){
										echo "<i class='fa fa-check'></i>";
									} else { echo "<i class='fa fa-ban'></i>"; }
									?>
								</td>
								<td data-title="#">
								<?php
									echo "<a class='btn btn-sm btn-info' href='$control?module=news&act=publish&hashed=$r[hashed]'><i class='fa fa-send'></i></a> ";
								if($r['is_active']==1){
									echo "<a class='btn btn-sm btn-danger' href='$control?module=news&act=disable&hashed=$r[hashed]'><i class='fa fa-ban'></i></a>";
								} else {
									echo "<a class='btn btn-sm btn-primary' href='$control?module=news&act=enable&hashed=$r[hashed]'><i class='fa fa-check'></i></a>";
								} ?>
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

case "add": ?>
	<ol class="breadcrumb mb-2 mt-1">
		<li class="breadcrumb-item"><a href="news.html">Actividades</a></li>
	</ol>
	<div class="row">
		<div class="col-sm-12">
			<div class="card shadow-lg pt-1 rounded">
				<div class="card-header bg-steel">Aumenta Actividade</div>
				<div class="card-body">
					<form method="POST" action="<?php echo"$control?module=news&act=input"; ?>"enctype="multipart/form-data">
					<?php 
					$array=$news->viewNewsLast();
					foreach($array as $rid) { $lastid=$rid['lastid']+1; echo "<input type='hidden' name='lastid' value='$lastid'>"; }
					?>
					<div class='form-group row'>
						<label class='col-sm-3 col-form-label' for='L&#237;ngua'>L&#237;ngua</label>
						<div class='col-sm-3'>
							<select name='language' class='form-control' required>
	                		<option value="">---</option>
							<option value="Portugues">Portugues</option>
							<option value="English">English</option>
	                	</select>
						</div>
					</div>
					<div class='form-group row'>
						<label class='col-sm-3 col-form-label' for='L&#237;ngua'>Categoria</label>
						<div class='col-sm-3'>
							<select name='category' class='form-control' required>
							<?php
							$array=$newscategory->viewNewsCategory();
							foreach($array as $r){
								echo"<option value='$r[id]'>$r[name_pt]</option>";
							}
							?>
	                	</select>
						</div>
					</div>
					<div class='form-group row'>
						<label class='col-sm-3 col-form-label' for='Title'>Title</label>
						<div class='col-sm-9'>
							<input type="text" class="form-control" id="title" name="title" placeholder="Title" required="required"/>
						</div>
					</div>
					<div class='form-group row'>
						<label class='col-sm-3 col-form-label' for='Headline'>Headline</label>
						<div class='col-sm-9'>
							<textarea class='form-control' name='headline' id='headline' rows='5'></textarea>
						</div>
					</div>
					<div class='form-group row'>
						<label class='col-sm-3 col-form-label' for='Conteudo'>Conteudo</label>
						<div class='col-sm-9'>
							<textarea class='form-control' name='content' id='content' rows='5'></textarea>
						</div>
					</div>
					<div class='form-group row'>
						<label class='col-sm-3 col-form-label' for='Autor'>Autor</label>
						<div class='col-sm-6'>
							<input type="text" class="form-control" id="author" name="author" placeholder="Autor" required="required"/>
						</div>
					</div>
					<div class='form-group row'>
						<label class='col-sm-3 col-form-label' for='Data Publica'>Data Publica</label>
						<div class='col-sm-6'>
							<input type="date" class="form-control" id="dateposted" name="dateposted" placeholder="Data Publica" required="required"/>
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
						<a class="btn btn-secondary btn-sm" href="news.html"><i class="fa fa-close"></i> Cancela</a>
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
	$language=$news->viewNewsEdit('language',$hashed);
	$catid=$news->viewNewsEdit('catid',$hashed);
	$title=$news->viewNewsEdit('title',$hashed);
	$headline=html_entity_decode($news->viewNewsEdit('headline',$hashed));
	$content=html_entity_decode($news->viewNewsEdit('content',$hashed));
	$author=$news->viewNewsEdit('author',$hashed);
	$dateposted=$news->viewNewsEdit('dateposted',$hashed);
	$image=$news->viewNewsEdit('image',$hashed);
	$year = substr($dateposted, 0,4);
	$month = substr($dateposted, 5,2);
	?>
	<ol class="breadcrumb mb-2 mt-1">
		<li class="breadcrumb-item"><a href="news.html">Actividades</a></li>
	</ol>
	<div class="row">
		<div class="col-sm-12">
			<div class="card shadow-lg pt-1 rounded">
				<div class="card-header bg-steel">Altera Actividade</div>
				<div class="card-body">
				<form method="POST" action="<?php echo"$control?module=news&act=update"; ?>"enctype="multipart/form-data">
					<?php echo "<input type='hidden' name='hashed' value='$hashed'>"; ?>
					
					<div class='form-group row'>
						<label class='col-sm-3 col-form-label' for='L&#237;ngua'>L&#237;ngua</label>
						<div class='col-sm-3'>
							<select name='language' class='form-control' required>
	                		<option value="">---</option>
							<?php
                    		if ($language=='Portugues'){
							echo "<option value='Portugues' selected>Portugues</option>";
							echo "<option value='English'>English</option>";
							} else {
							echo "<option value='Portugues'>Portugues</option>";
							echo "<option value='English' selected>English</option>";
							}
						?>
	                	</select>
						</div>
					</div>
					<div class='form-group row'>
						<label class='col-sm-3 col-form-label' for='L&#237;ngua'>Categoria</label>
						<div class='col-sm-3'>
							<select name='category' class='form-control' required>
							<?php
							$array=$newscategory->viewNewsCategory();
							foreach($array as $r){
								if($catid==$r['id']){
								echo"<option value='$r[id]'>$r[name_pt]</option>";
								}
								else{
								echo"<option value='$r[id]'>$r[name_pt]</option>";
								}
							}
							?>
	                	</select>
						</div>
					</div>
					<div class='form-group row'>
						<label class='col-sm-3 col-form-label' for='Title'>Title</label>
						<div class='col-sm-9'>
							<input type="text" class="form-control" id="title" name="title" placeholder="Title" required="required" value="<?php echo "$title";?>" />
						</div>
					</div>
					<div class='form-group row'>
						<label class='col-sm-3 col-form-label' for='Headline'>Headline</label>
						<div class='col-sm-9'>
							<textarea class='form-control' name='headline' id='headline' rows='5'><?php echo $headline; ?></textarea>
						</div>
					</div>
					<div class='form-group row'>
						<label class='col-sm-3 col-form-label' for='Content'>Content</label>
						<div class='col-sm-9'>
							<textarea class='form-control' name='content' id='content' name='content' rows='5'><?php echo $content; ?></textarea>
						</div>
					</div>
					<div class='form-group row'>
						<label class='col-sm-3 col-form-label' for='Autor'>Autor</label>
						<div class='col-sm-6'>
							<input type="text" class="form-control" id="author" name="author" placeholder="Autor" required="required" value="<?php echo "$author"; ?>" />
						</div>
					</div>
					<div class='form-group row'>
						<label class='col-sm-3 col-form-label' for='Data Publica'>Data Publica</label>
						<div class='col-sm-6'>
							<input type="date" class="form-control" id="dateposted" name="dateposted" placeholder="Data Publica" required="required" value="<?php echo "$dateposted"; ?>" />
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
							<img src='<?php echo "../media/news/$year/$month/_$image"; ?>'width="100">
						</div>
						<div class='col-sm-6'>
							<img id="output" width="100"/>
						</div>
					</div>

					<div class="form-group align-items-center justify-content-between mt-4 mb-0">
						<a class="btn btn-secondary btn-sm" href="news.html"><i class="fa fa-close"></i> Cancela</a>
						<button class="btn btn-sm btn-info" type="submit">Guarda <i class="fa fa-save"></i></button>
					</div>
				</form>
				</div><!--end card-body-->
			</div><!--end card-->
		</div><!--end col-->
	</div><!--end row-->
<?php
break;

case "detail": 
	$hashed=$_GET['hashed'];
	$newsid=$news->viewNewsEdit('id',$hashed);
	$language=$news->viewNewsEdit('language',$hashed);
	$title=html_entity_decode($news->viewNewsEdit('title',$hashed));
	$headline=html_entity_decode($news->viewNewsEdit('headline',$hashed));
	$content=html_entity_decode($news->viewNewsEdit('content',$hashed));
	$author=$news->viewNewsEdit('author',$hashed);
	$dateposted=$news->viewNewsEdit('dateposted',$hashed);
	$image=$news->viewNewsEdit('image',$hashed);
	$ispublish=$news->viewNewsEdit('ispublish',$hashed);
	$isactive=$news->viewNewsEdit('isactive',$hashed);
	$userid=$news->viewNewsEdit('userid',$hashed);
	$username=$users->viewUserEdit2('username',$userid);
	$year = substr($dateposted, 0,4);
	$month = getMonthPt(substr($dateposted, 5,2));
	$month2 = substr($dateposted, 5,2);
	$date = substr($dateposted, 8,2);
	if($isactive==True){ $status="Ativo"; }
	else { $status="Desativo"; }
	?>
	<ol class="breadcrumb mb-2 mt-1">
		<li class="breadcrumb-item"><a href="news.html">Actividades</a></li>
	</ol>
	<div class="row">
		<div class="col-sm-12">
			<div class="card shadow-lg pt-1 rounded">
				<div class="card-header bg-steel">Detalha Actividade</div>
				<div class="card-body">
					<div class="row">
						<div class="col-sm-12">
							<div class="card shadow-lg rounded">
								<div class="card-header">Informa&#231;&#227;o
									<i class="fa fa-long-arrow-right"></i>
									<a class="btn btn-sm btn-info" href="news-edit-<?php echo "$hashed"; ?>.html">Altera <i class="fa fa-edit"></i></a>
									<a class="btn btn-sm btn-info" href="<?php echo "$control?module=news&act=publish&hashed=$hashed"?>">Publica <i class="fa fa-send"></i></a>
									<a class="btn btn-sm btn-success" href="<?php echo "$control?module=news&act=enable&hashed=$hashed"?>">Ativa <i class="fa fa-check"></i></a>
									<a class="btn btn-sm btn-danger" href="<?php echo "$control?module=news&act=disable&hashed=$hashed"?>">Desativa <i class="fa fa-ban"></i></a>
								</div>
								<div class="card-body">
									<div class="row">
										<div class="col-sm-8">
											<h5><?php echo $title; ?></h5>
											<table class="table table-sm">
												<tr><th>L&#237;ngua</th><th>Autor</th><th>Data Publica&#231;&#227;o</th><th>Status</th><th>Publicado</th></tr>
												<tr>
													<td><?php echo "$language"; ?></td>
													<td><?php echo "$author"; ?></td>
													<td><?php echo "$date de $month de $year"; ?></td>
													<td><?php echo "$status"; ?></td>
													<td><?php if ($ispublish==True) { echo "<i class='fa fa-check'></i>"; } else { echo "<i class='fa fa-ban'></i>"; } ?></td>
												</tr>
											</table>
											<p><small><strong>Headline:</strong> </small><br/><?php echo "$headline"; ?></p>
											<p><small><strong>Content:</strong> </small><br/><?php echo "$content"; ?></p>
										</div><!--end col-->
										<div class="col-sm-4">
										<?php echo "<img src='../media/news/$year/$month2/_$image' class='img-rounded mb-2' width='100%'>"; ?>
										</div><!--end col-->
									</div><!--end row-->
								</div>
							</div><!--end card-->
						</div><!--end col-->						
					</div><!--end row-->
					<hr>
					<div class="row">
						<div class="col-sm-12">
							<div class="card shadow-lg rounded">
								<div class="card-header">Mais imagens <i class="fa fa-long-arrow-right"></i>
									<a class="btn btn-sm btn-info" href="news_images-add-<?php echo "$hashed";?>.html">Enviar Imagem <i class="fa fa-image"></i></a>
								</div>
								<div class="card-body">
									<div class="row">
									<?php
									$no=1;
									$array=$newsimage->viewNewsImage2($newsid);
									foreach($array as $r) { 
										echo "<div class='col-sm-4 mb-2'>
											<a href='../media/$r[file_path]/$r[file]' target='_blank'>
											<img src='../media/$r[file_path]/_$r[file]' class='img-rounded mb-2' width='100%' alt='$r[description]'></a>
												<p align='center'>$r[description]</p>
										</div>";
									}
									?>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div><!--end card-body-->
			</div><!--end card-->
		</div><!--end col-->
	</div><!--end row-->
<?php
break;
}
?>