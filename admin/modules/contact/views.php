<?php
$control = "modules/contact/control.php";

$users 		= new Users();
$contact 	= new Contact();
if (!$login->get_sesi()) {
	header("location:login.html");
}

switch ($_GET['act']) {

	default:
		$id = 1;
		$email = $contact->viewContactEdit('email', $id);
		$phone = $contact->viewContactEdit('phone', $id);
		$address = $contact->viewContactEdit('address', $id);
		$location = $contact->viewContactEdit('location', $id);
?>
		<div class="row">
			<div class="col-sm-12">
				<?php if ($_SESSION['level'] == 'admin') { ?>
					<div class="card shadow-lg pt-1 rounded">
						<div class="card-header bg-steel">Contacto Faculdade Ci&#234;ncia Exata</div>
						<div class="card-body">
							<div class="row">
								<div class="col-sm-5">
									<p><small>Email: </small> <strong><?php echo $email; ?></strong></p>
									<p><small>Nu. Telemovel: </small> <strong><?php echo $phone; ?></strong></p>
									<p><small>Endere&#231;o: </small> <strong><?php echo $address; ?></strong></p>
								</div>
								<div class="col-sm-7">
									<form method="POST" action="<?php echo "$control?module=contact&act=update"; ?>">
										<?php echo "<input type='hidden' name='id' value='$id'>"; ?>
										<div class='form-group row'>
											<label class='col-sm-3 col-form-label' for='Email'>Email</label>
											<div class='col-sm-9'>
												<input type="text" class="form-control" id="email" name="email" placeholder="Email" required="required" value="<?php echo "$email"; ?>" />
											</div>
										</div>
										<div class='form-group row'>
											<label class='col-sm-3 col-form-label' for='Nu. Telemovel'>Nu. Telemovel</label>
											<div class='col-sm-9'>
												<input type="text" class="form-control" id="phone" name="phone" placeholder="Nu. Telemovel" required="required" value="<?php echo "$phone"; ?>" />
											</div>
										</div>
										<div class='form-group row'>
											<label class='col-sm-3 col-form-label' for='Endere&#231;o'>Endere&#231;o</label>
											<div class='col-sm-9'>
												<input type="text" class="form-control" id="address" name="address" placeholder="Endere&#231;o" required="required" value="<?php echo "$address"; ?>" />
											</div>
										</div>
										<div class='form-group row'>
											<label class='col-sm-3 col-form-label' for='Location'>Location</label>
											<div class='col-sm-9'>
												<input type="text" class="form-control" id="location" name="location" placeholder="Location" value="<?php echo "$location"; ?>" />
											</div>
										</div>
										<div class="form-group align-items-center justify-content-between mt-4 mb-0">
											<a class="btn btn-secondary btn-sm" href="contact.html"><i class="fa fa-close"></i> Cancela</a>
											<button class="btn btn-sm btn-info" type="submit">Guarda <i class="fa fa-save"></i></button>
										</div>
									</form>
								</div>
							</div>
							<!--end card-body-->
							<hr />

							<!-- <iframe src="https://www.google.com/maps/embed?pb=!1m14!1m12!1m3!1d31564.475423835887!2d125.66557511796235!3d-8.54207985700199!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!5e0!3m2!1sid!2stl!4v1631945533430!5m2!1sid!2stl" style="border:0; width: 100%; height: 290px;" allowfullscreen="" loading="lazy"></iframe> -->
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