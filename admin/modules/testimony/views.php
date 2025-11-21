<?php
$control="modules/testimony/control.php";

$testimony 	= new Testimony();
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
				<div class="card-header bg-steel">Prova
					<i class="fa fa-long-arrow-right"></i>
					<a class="btn btn-sm btn-info" href="testimony-add.html">Aumenta <i class="fa fa-plus"></i></a>
				</div>
				<div class="card-body">
					<section id='no-more-tables'>
						<table class="table table-sm" id="example" width="100%" cellspacing="0">
							<thead>
								<tr>
									<th>NU.</th>
									<th>Name</th>
									<th>Posi&#231;&#227;o</th>
									<th>Status</th>
									<th>#</th>
								</tr>
							</thead>
							<tbody>
						<?php
						$no=1;
						$array=$testimony->viewTestimony();
						foreach($array as $r) {
							?>
							<tr>
								<td data-title="Nu."><?php echo "$no"; ?></td>
								<td data-title="Nome">
									<?php 
									echo "<a href='testimony-detail-$r[hashed].html'>$r[name]</a>"; ?>
								</td>
								<td data-title="Posi&#231;&#227;o"><?php echo "$r[position_pt]"; ?></td>
								<td data-title="Status">
									<?php if($r["is_active"]==1){
										echo "Ativo";
									} else { echo "Desativo"; }
									?>
								</td>
								<td data-title="#">
								<?php
									echo "<a class='btn btn-sm btn-info' href='testimony-edit-$r[hashed].html'><i class='fa fa-edit'></i></a> ";
								if($r["is_active"]==1){
									echo "<a class='btn btn-sm btn-danger' href='$control?module=testimony&act=disable&hashed=$r[hashed]'><i class='fa fa-ban'></i></a>";
								} else {
									echo "<a class='btn btn-sm btn-primary' href='$control?module=testimony&act=enable&hashed=$r[hashed]'><i class='fa fa-check'></i></a>";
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
	<?php } else { echo "<h1>You don't have permission to access this page (403)</h1> <p>Please verify your account by contact the system administrator!</p>";  } ?>
		</div><!--end col-->
	</div><!--end row-->
<?php
break;

case "add": ?>
	<ol class="breadcrumb mb-2 mt-1">
		<li class="breadcrumb-item"><a href="testimony.html">Provas</a></li>
	</ol>
	<div class="row">
		<div class="col-sm-12">
	<?php if ($_SESSION['level']=='admin'){ ?>
			<div class="card shadow-lg pt-1 rounded">
				<div class="card-header bg-steel">Aumenta Prova</div>
				<div class="card-body">
					<form method="POST" action="<?php echo"$control?module=testimony&act=input"; ?>">
					<?php 
					$array=$testimony->viewTestimonyLast();
					foreach($array as $rid) { $lastid=$rid['lastid']+1; echo "<input type='hidden' name='lastid' value='$lastid'>"; }
					?>
					<div class='form-group row'>
						<label class='col-sm-3 col-form-label' for='Nome'>Nome</label>
						<div class='col-sm-9'>
							<input type="text" class="form-control" id="name" name="name" placeholder="Nome" required="required"/>
						</div>
					</div>
					<div class='form-group row'>
						<label class='col-sm-3 col-form-label' for='Posi&#231;&#227;o'>Posi&#231;&#227;o (PT)</label>
						<div class='col-sm-9'>
							<input type="text" class="form-control" id="positionpt" name="positionpt" placeholder="Posi&#231;&#227;o" required="required"/>
						</div>
					</div>
					<div class='form-group row'>
						<label class='col-sm-3 col-form-label' for='Comment&#225;rio'>Comment&#225;rio (PT)</label>
						<div class='col-sm-9'>
							<textarea class='form-control' id='contentpt' name='contentpt' rows='5'></textarea>
						</div>
					</div>
					<div class='form-group row'>
						<label class='col-sm-3 col-form-label' for='Position'>Position (EN)</label>
						<div class='col-sm-9'>
							<input type="text" class="form-control" id="positionen" name="positionen" placeholder="Position" required="required"/>
						</div>
					</div>
					<div class='form-group row'>
						<label class='col-sm-3 col-form-label' for='Comments'>Comments (EN)</label>
						<div class='col-sm-9'>
							<textarea class='form-control' id='contenten' name='contenten' rows='5'></textarea>
						</div>
					</div>

                    <div class="form-group align-items-center justify-content-between mt-4 mb-0">
						<a class="btn btn-secondary btn-sm" href="testimony.html"><i class="fa fa-close"></i> Cancela</a>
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
	$language=$testimony->viewTestimonyEdit('language',$hashed);
	$name=$testimony->viewTestimonyEdit('name',$hashed);
	$positionpt=$testimony->viewTestimonyEdit('positionpt',$hashed);
	$contentpt=$testimony->viewTestimonyEdit('contentpt',$hashed);
	$positionen=$testimony->viewTestimonyEdit('positionen',$hashed);
	$contenten=$testimony->viewTestimonyEdit('contenten',$hashed);
	?>
	<ol class="breadcrumb mb-2 mt-1">
		<li class="breadcrumb-item"><a href="testimony.html">Provas</a></li>
	</ol>
	<div class="row">
		<div class="col-sm-12">
	<?php if ($_SESSION['level']=='admin'){ ?>
			<div class="card shadow-lg pt-1 rounded">
				<div class="card-header bg-steel">Altera Prova</div>
				<div class="card-body">
				<form method="POST" action="<?php echo"$control?module=testimony&act=update"; ?>">
					<?php echo "<input type='hidden' name='hashed' value='$hashed'>"; ?>
					<div class='form-group row'>
						<label class='col-sm-3 col-form-label' for='Nome'>Nome</label>
						<div class='col-sm-9'>
							<input type="text" class="form-control" id="name" name="name" placeholder="Nome" required="required" value="<?php echo "$name";?>" />
						</div>
					</div>
					<div class='form-group row'>
						<label class='col-sm-3 col-form-label' for='Posi&#231;&#227;o'>Posi&#231;&#227;o (PT)</label>
						<div class='col-sm-9'>
							<input type="text" class="form-control" id="positionpt" name="positionpt" placeholder="Posi&#231;&#227;o" required="required" value="<?php echo "$positionpt";?>" />
						</div>
					</div>
					<div class='form-group row'>
						<label class='col-sm-3 col-form-label' for='Comment&#225;rio'>Comment&#225;rio (PT)</label>
						<div class='col-sm-9'>
							<textarea class='form-control' id='contentpt' name='contentpt' rows='5'><?php echo $contentpt; ?></textarea>
						</div>
					</div>
					<div class='form-group row'>
						<label class='col-sm-3 col-form-label' for='Position'>Position (EN)</label>
						<div class='col-sm-9'>
							<input type="text" class="form-control" id="positionen" name="positionen" placeholder="Position" required="required" value="<?php echo "$positionen";?>" />
						</div>
					</div>
					<div class='form-group row'>
						<label class='col-sm-3 col-form-label' for='Comments'>Comments (EN)</label>
						<div class='col-sm-9'>
							<textarea class='form-control' id='contenten' name='contenten' rows='5'><?php echo $contenten; ?></textarea>
						</div>
					</div>

					<div class="form-group align-items-center justify-content-between mt-4 mb-0">
						<a class="btn btn-secondary btn-sm" href="testimony.html"><i class="fa fa-close"></i> Cancela</a>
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

case "detail": 
	$hashed=$_GET['hashed'];
	$language=$testimony->viewTestimonyEdit('language',$hashed);
	$name=$testimony->viewTestimonyEdit('name',$hashed);
	$positionpt=$testimony->viewTestimonyEdit('positionpt',$hashed);
	$contentpt=html_entity_decode($testimony->viewTestimonyEdit('contentpt',$hashed));
	$positionen=$testimony->viewTestimonyEdit('positionen',$hashed);
	$contenten=html_entity_decode($testimony->viewTestimonyEdit('contenten',$hashed));
	$isactive=$testimony->viewTestimonyEdit('isactive',$hashed);
	if($isactive==True){ $status="Active"; }
	else { $status="Inactive"; }
	?>
	<ol class="breadcrumb mb-2 mt-1">
		<li class="breadcrumb-item"><a href="testimony.html">Provas</a></li>
	</ol>
	<div class="row">
		<div class="col-sm-12">
	<?php if ($_SESSION['level']=='admin'){ ?>
			<div class="card shadow-lg pt-1 rounded">
				<div class="card-header bg-steel">Detail Prova</div>
				<div class="card-body">
					<h3><?php echo $name; ?></h3>
					<small><i>Status <?php echo $status; ?></i></small>
					<hr/>	
					<div class="row">
						<div class="col-sm-6">
							<p><small><strong>Posi&#231;&#227;o: </strong></small><?php echo $positionpt; ?></p>
							<p><small><strong>Comment&#225;rio: </strong></small><?php echo "<i>$contentpt</i>"; ?></p>
						</div>
						<div class="col-sm-6">
							<p><small><strong>Position: </strong></small><?php echo $positionen; ?></p>
							<p><small><strong>Comments: </strong></small><?php echo "<i>$contenten</i>"; ?></p>
						</div>
					</div>
				</div><!--end card-body-->
			</div><!--end card-->
	<?php } else { echo "<h1>You don't have permission to access this page (403)</h1> <p>Please verify your account by contact the system administrator!</p>";  } ?>
		</div><!--end col-->
	</div><!--end row-->
<?php
break;
}
?>