<?php
$control="modules/users/control.php";

$users 	= new Users();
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
				<div class="card-header bg-primary" style="color:white;">Lista Utilizadores
					<i class="fa fa-long-arrow-right"></i>
					<a class="btn btn-sm btn-info" href="users-add.html">AUMENTA <i class="fa fa-plus"></i></a>
				</div>
				<div class="card-body">
					<section id='no-more-tables'>
						<table class="table table-sm" id="example" width="100%" cellspacing="0">
							<thead>
								<tr>
									<th>NU.</th>
									<th>Nome Pr&#243;pio</th>
									<th>Usu&#225;rio</th>
									<th>N&#237;vel</th>
									<th>Ativa</th>
									<th>&#218;ltimo Login</th>
									<th>#</th>
								</tr>
							</thead>
							<tbody>
						<?php
						$no=1;
						$array=$users->viewUser();
						foreach($array as $r) { ?>
							<tr>
								<td data-title="Nu."><?php echo "$no"; ?></td>
								<td data-title="Nome Pr&#243;pio"><?php echo "$r[name]"; ?></td>
								<td data-title="Usu&#225;rio"><?php echo "$r[username]"; ?></td>
								<td data-title="N&#237;vel"><?php echo "$r[level]";?></td>
								<td data-title="Ativa">
									<?php if($r['is_active']==1){
										echo "Activo";
									} else { echo "Desativo"; }
									?>
								</td>
								<td data-title="&#218;ltimo Login"><?php echo "$r[last_log]"; ?></td>
								<td data-title="#">
								<?php
									echo "<a class='btn btn-sm btn-info' href='users-edit-$r[hashed].html'><i class='fa fa-edit'></i></a> ";
								if($r['is_active']==1){
									echo "<a class='btn btn-sm btn-danger' href='$control?module=users&act=disable&hashed=$r[hashed]'><i class='fa fa-ban'></i></a>";
								} else {
									echo "<a class='btn btn-sm btn-primary' href='$control?module=users&act=enable&hashed=$r[hashed]'><i class='fa fa-check'></i></a>";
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
		<li class="breadcrumb-item"><a href="users.html">Lista de Usu&#225;rios</a></li>
	</ol>
	<div class="row">
		<div class="col-sm-12">
	<?php if ($_SESSION['level']=='admin'){ ?>
			<div class="card shadow-lg pt-1 rounded">
				<div class="card-header bg-steel">Aumenta Usu&#225;rio</div>
				<div class="card-body">
					<div class="row">
						<div class="col-sm-6">
							<form method="POST" action="<?php echo"$control?module=users&act=input"; ?>">
							<?php 
							$array=$users->viewUserLast();
							foreach($array as $rid) { $lastid=$rid['lastid']+1; echo "<input type='hidden' name='lastid' value='$lastid'>"; }
							?>
								<div class="form-group">
	                                <label for="Username">Usu&#225;rio</label>
	                                <input type="text" class="form-control" id="username" name="username" placeholder="Usu&#225;rio ..." required="required"/>
	                            </div>
	                            <div class="form-group">
	                                <label for="pwd">Senha</label>
	                                <input type="password" class="form-control" id="password" name="password" placeholder="Senha ..." required="required"/>
	                            </div>
	                            <div class="form-group">
	                            	<label for="level">N&#237;vel</label>
	                            	<select name='level' class='form-control' required>
	                            		<option value="">---</option>
										<option value="admin">admin</option>
										<option value="media">media</option>
	                            	</select>
	                            </div>
	                            <div class="form-group">
	                                <label for="Name">Nome Utilizador</label>
	                                <input type="text" class="form-control" id="name" name="name" placeholder="Nome Utilizador" required="required"/>
	                            </div>
								<div class="form-group align-items-center justify-content-between mt-4 mb-0">
									<a class="btn btn-secondary btn-sm" href="users.html"><i class="fa fa-close"></i> Cancela</a>
									<button class="btn btn-sm btn-info" type="submit">Guardar <i class="fa fa-save"></i></button>
								</div>
							</form>
						</div><!--end col-->
					</div><!--end row-->
				</div><!--end card-body-->
			</div><!--end card-->
	<?php } else { echo "<h1>You don't have permission to access this page (403)</h1> <p>Please verify your account by contact the system administrator!</p>";  } ?>
		</div><!--end col-->
	</div><!--end row-->
<?php
break;

case "edit": 
	$hashed=$_GET['hashed'];
	$username=$users->viewUserEdit('username',$hashed);
	$level=$users->viewUserEdit('level',$hashed);
	$name=$users->viewUserEdit('name',$hashed);
	?>
	<ol class="breadcrumb mb-2 mt-1">
		<li class="breadcrumb-item"><a href="users.html">Lista de Usu&#225;rios</a></li>
	</ol>
	<div class="row">
		<div class="col-sm-12">
	<?php if ($_SESSION['level']=='admin'){ ?>
			<div class="card shadow-lg pt-1 rounded">
				<div class="card-header bg-steel">Altera Usu&#225;rio</div>
				<div class="card-body">
					<div class="row">
						<div class="col-sm-6">
							<form method="POST" action="<?php echo"$control?module=users&act=update"; ?>">
							<?php echo "<input type='hidden' name='hashed' value='$hashed'>"; ?>
								<div class="form-group">
	                                <label for="Username">Usu&#225;rio</label>
	                                <input type="text" class="form-control" id="username" name="username" placeholder="Usu&#225;rio ..." required="required" value="<?php echo $username; ?>" disabled/>
	                            </div>
	                            <div class="form-group">
	                            	<label for="level">N&#237;vel</label>
	                            	<select name='level' class='form-control' required>
	                            		<option value="">---</option>
	                            	<?php
	                            		if ($level=='admin'){
										echo "<option value='admin' selected>admin</option>";
										echo "<option value='media'>media</option>";
										} elseif ($level=='media') {
										echo "<option value='admin'>admin</option>";
										echo "<option value='media' selected>media</option>";
										}
									?>
	                            	</select>
	                            </div>
	                            <div class="form-group">
	                                <label for="Name">Nome Utilizador</label>
	                                <input type="text" class="form-control" id="name" name="name" placeholder="Nome Utilizador" required="required" value="<?php echo $name; ?>"/>
	                            </div>
								<div class="form-group align-items-center justify-content-between mt-4 mb-0">
									<a class="btn btn-secondary btn-sm" href="users.html"><i class="fa fa-close"></i> Cancela</a>
									<button class="btn btn-sm btn-info" type="submit">Guardar <i class="fa fa-save"></i></button>
								</div>
							</form>
						</div><!--end col-->
					</div><!--end row-->
				</div><!--end card-body-->
			</div><!--end card-->
	<?php } else { echo "<h1>You don't have permission to access this page (403)</h1> <p>Please verify your account by contact the system administrator!</p>";  } ?>
		</div><!--end col-->
	</div><!--end row-->
<?php
break;

case "edit2": 
	$username=$users->viewUserEdit2('username',$userid);
	$name=$users->viewUserEdit2('name',$userid);
	?>
	<div class="row">
		<div class="col-sm-12">
	
			<div class="card shadow-lg pt-1 rounded">
				<div class="card-header bg-steel">Altera Conta</div>
				<div class="card-body">
					<div class="row">
						<div class="col-sm-6">
							<form method="POST" action="<?php echo"$control?module=users&act=update2"; ?>">
							<?php echo "<input type='hidden' name='userid' value='$userid'>"; ?>
								<div class="form-group">
	                                <label for="Username">Usu&#225;rio</label>
	                                <input type="text" class="form-control" id="username" name="username" placeholder="Usu&#225;rio ..." required="required" value="<?php echo $username; ?>"/>
	                            </div>
	                            <div class="form-group">
	                                <label for="Name">Nome Utilizador</label>
	                                <input type="text" class="form-control" id="name" name="name" placeholder="Nome Utilizador" required="required" value="<?php echo $name; ?>"/>
	                            </div>
								<div class="form-group align-items-center justify-content-between mt-4 mb-0">
									<a class="btn btn-secondary btn-sm" href="home.html"><i class="fa fa-close"></i> Cancela</a>
									<button class="btn btn-sm btn-info" type="submit">Guarda <i class="fa fa-save"></i></button>
								</div>
							</form>
						</div><!--end col-->
					</div><!--end row-->
				</div><!--end card-body-->
			</div><!--end card-->
	
		</div><!--end col-->
	</div><!--end row-->
<?php
break;

case "changepassword":
	$passuser=$_GET['passuser'];
	$username=$users->viewUserEdit2('username',$userid);
	$password=$users->viewUserEdit2('password',$userid);
	$message = $_SESSION['message'];
	echo $message;
	unset($_SESSION["message"]);
	echo "<div class='col-md-12'>
	<div class='card shadow-lg pt-1 rounded'>
	<div class='card-header bg-steel'>Troca Senha</div>
	<div class='card-body'>";
	echo "<form class='form-horizontal' role='form' method='POST' action='$control?module=users&act=changepass'>
	<input type='hidden' name='userid' value='$userid'><input type='hidden' name='password' value='$password'>
		<div class='form-group'>
			<label class='control-label col-sm-2' for='Senha Antiga'>Senha Antiga:</label>
			<div class='col-sm-4'><input type='password' class='form-control' name='oldpassword' required></div>
		</div>
		<div class='form-group'>
			<label class='control-label col-sm-2' for='Nova Senha'>Nova Senha:</label>
			<div class='col-sm-4'><input type='password' class='form-control' name='newpassword'></div>
		</div>

		<div class='form-group'>
			<label class='control-label col-sm-2' for='Repete Nova Senha'>Repete Nova Senha:</label>
			<div class='col-sm-4'><input type='password' class='form-control' name='confirmpassword'></div>
		</div>
		<div class='form-group'>
			<div class='col-sm-offset-2 col-sm-10'>
			<button type='submit' class='btn btn-primary'>Troca</button>
		</div></div>
	</form>
	</div></div></div>";
break;
}
?>