<!DOCTYPE html>
<html lang="en">

<head>
	<!-- Required meta tags -->
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
	<title>FILOSOFIA - ADMIN</title>
	<!-- Bootstrap CSS -->
	<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/css/bootstrap.min.css" integrity="sha384-Gn5384xqQ1aoWXA+058RXPxPg6fy4IWvTNh0E263XmFcJlSAwiGgFAW/dAiS6JXm" crossorigin="anonymous">
	<link rel="stylesheet" href="static/font-awesome/css/font-awesome.min.css">
	<!-- Bootstrap core CSS -->
	<link href="static/css/main.css" rel="stylesheet">
	<!--link href="static/css/bootstrap.min.css" rel="stylesheet"-->


	<link rel="icon" href="static/images/untl.png">
	<link rel="stylesheet" href="static/font-awesome/css/font-awesome.min.css">

</head>

<body>
	<main role="main" class="container">
		<div class="row">
			<div class="col-md-12">
				<div class="row justify-content-center">
					<div class="col-sm-7">
						<center>
							<h3>Faculdade de Filósofia</h3>
							<h5>Universidade Nacional Timor Lorosa'e</h5>
							<img src="static/images/untl.png" height="200">
						</center>
					</div>
					<div class="col-sm-5">
						<div class="card border-info shadow-lg pt-1">
							<div class="card-header" style="color: white; background-color: #dc3545;">
								Favor Prinxe Username no Password
							</div>
							<div class="card-body">
								<form method="POST" action="auth.html">
									<div class="form-group">
										<label for="Username">Username</label>
										<input type="text" class="form-control" id="username" name="username" placeholder="Username ..." required="required" />
									</div>
									<div class="form-group">
										<label for="pwd">Password</label>
										<input type="password" class="form-control" id="password" name="password" placeholder="Password ..." required="required" />
									</div>
									<div class="form-group d-flex align-items-center justify-content-between mt-4 mb-0">
										<button class="btn btn-sm btn-outline-info" type="submit">Log In <i class="fa fa-sign-in"></i></button>
									</div>
								</form>
							</div> <!--end card-body-->
						</div> <!--end card-->
					</div> <!--end col-->
				</div> <!--end row-->
			</div>
		</div>
	</main>
	<!-- Footer -->
	<footer class="page-footer font-small blue">
		<!-- Copyright -->
		<div class="footer-copyright text-center py-3">© 2024 Copyright:
			<a href="#"> UNTL-FILOSOFIA</a>
		</div>
		<!-- Copyright -->

	</footer>
	<!-- Footer -->

	<!-- Optional JavaScript -->
	<!-- jQuery first, then Popper.js, then Bootstrap JS -->
	<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
	<script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/js/bootstrap.min.js" integrity="sha384-JZR6Spejh4U02d8jOt6vLEHfe/JQGiRRSQQxSfFWpi1MquVdAyjUar5+76PVCmYl" crossorigin="anonymous"></script>
</body>

</html>