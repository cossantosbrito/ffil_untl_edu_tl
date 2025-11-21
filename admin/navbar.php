<header class="site-header">
	<nav class="navbar navbar-expand-md navbar-dark fixed-top" style="background-color:  #28a745;">
		<a class="navbar-brand" href="home.html">
		<img src="#" alt="" style="width:40px;"> UNTL-FILOSOFIA
		</a>
		<button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarsExampleDefault" aria-controls="navbarsExampleDefault" aria-expanded="false" aria-label="Toggle navigation">
			<span class="navbar-toggler-icon"></span>
		</button>
		<div class="collapse navbar-collapse" id="navbarsExampleDefault">
			<ul class="navbar-nav ml-auto">
				<li class="nav-item"><a class="nav-link" href="home.html">IN&#205;CIO <i class="fa fa-home"></i></a></li>
				<?php
				if ($_SESSION['level'] == 'admin'){
					include_once('navbar_admin.php');
				} elseif ($_SESSION['level'] == 'media') {
					include_once('navbar_media.php');
				}				
				?>
				<li class="nav-item dropdown">
					<a class="nav-link dropdown-toggle" href="#" id="dropdown02" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"><?php echo $usernameCap; ?></a>
					<div class="dropdown-menu" aria-labelledby="dropdown02">
						<a class="dropdown-item" href="users-update.html"><i class="fa fa-user"></i> Minha Conta</a>
						<a class="dropdown-item" href="users-changepassword.html"><i class="fa fa-gear"></i> Trocar Senha</a>
						<div class="dropdown-divider"></div>
						<a class="dropdown-item" href="logout.php"><i class="fa fa-sign-out"></i> Sair</a>
					</div>
				</li>
			</ul>
		</div>
	</nav>
</header>
<hr/>