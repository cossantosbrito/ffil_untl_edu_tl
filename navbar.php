<?php
$lang = $_GET['lang'];
if ($lang == 'en') { ?>
    <button type="button" class="navbar-toggler me-4" data-bs-toggle="collapse" data-bs-target="#navbarCollapse">
        <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarCollapse">
        <div class="navbar-nav ms-auto p-4 p-lg-0">
            <a href="home-en.html" class="nav-item nav-link">Home</a>
            
            <div class="nav-item dropdown">
                <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown">About</a>
                <div class="dropdown-menu fade-down m-0">
                    <a href="about-en.html" class="dropdown-item">Profile of Faculty</a>
                    <a href="faculty_structure-en.html" class="dropdown-item">Faculty Board</a>
                    <a href="administrative-en.html" class="dropdown-item">Administrative Staff</a>
                    <a href="legaldoc-en.html" class="dropdown-item">Legal Documents</a>
                    <a href="infrastructure-en.html" class="dropdown-item">Infrastructures</a>
                </div>
            </div>

            <div class="nav-item dropdown">
                <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown">Study</a>
                <div class="dropdown-menu fade-down m-0">
                    <div class="dropdown-submenu">
                        <a href="#" class="dropdown-item dropdown-toggle">Departments</a>
                        <div class="dropdown-menu">
                            <?php foreach ($dep_list as $r) { ?>
                                <a href="department-id-<?php echo $r['id']?>-en.html" class="dropdown-item"><?php echo $r['name_en']?></a>
                            <?php } ?>
                        </div>
                    </div>
                    <a href="lecturer-en.html" class="dropdown-item">Lecturers</a>
                    <a href="student-en.html" class="dropdown-item">Students</a>
                    <a href="alumni-en.html" class="dropdown-item">Alumni</a>
                    <a href="academiccal-en.html" class="dropdown-item">Academic Calendar</a>
                </div>
            </div>

            <div class="nav-item dropdown">
                <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown">Scientific Investigation</a>
                <div class="dropdown-menu fade-down m-0">
                    <a href="projectsresearch-en.html" class="dropdown-item">Projects & Research</a>
                    <a href="publication-en.html" class="dropdown-item">Publication</a>
                </div>
            </div>

            <a href="announce-lang-en.html" class="nav-item nav-link">Announcements</a>

            <div class="nav-item dropdown">
                <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown">Other Information</a>
                <div class="dropdown-menu fade-down m-0">
                    <a href="program-lang-en.html" class="dropdown-item">Programs</a>
                    <a href="news-en.html" class="dropdown-item">Activities</a>
                    <a href="communityservice-en.html" class="dropdown-item">Community Service</a>
                    <a href="cooperation-lang-en.html" class="dropdown-item">Cooperation</a>
                </div>
            </div>

            <a href="contact-en.html" class="nav-item nav-link">Contact</a>
        </div>
    </div>
<?php } else { ?>
    <button type="button" class="navbar-toggler me-4" data-bs-toggle="collapse" data-bs-target="#navbarCollapse">
        <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarCollapse">
        <div class="navbar-nav ms-auto p-4 p-lg-0">
            <a href="home-pt.html" class="nav-item nav-link">Início</a>
            
            <div class="nav-item dropdown">
                <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown">Sobre</a>
                <div class="dropdown-menu fade-down m-0">
                    <a href="about-pt.html" class="dropdown-item">Perfil</a>
                    <a href="faculty_structure-pt.html" class="dropdown-item">Liderança e Gestão</a>
                    <a href="administrative-pt.html" class="dropdown-item">Pessoal Administrativo</a>
                    <a href="legaldoc-pt.html" class="dropdown-item">Documentos Legais e Estratégico</a>
                    <a href="infrastructure-pt.html" class="dropdown-item">Infraestrutura</a>
                </div>
            </div>

			<div class="nav-item dropdown">
			<a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown">Ensino</a>
			<div class="dropdown-menu fade-down m-0">
				<div class="dropdown-submenu">
					<a href="#" class="dropdown-item dropdown-toggle" data-bs-toggle="dropdown">Departamento</a>
					<div class="dropdown-menu">
						<?php foreach ($dep_list as $r) { ?>
							<a href="department-id-<?php echo $r['id']?>-pt.html" class="dropdown-item"><?php echo $r['name_pt']?></a>
						<?php } ?>
					</div>
				</div>
				<a href="lecturer-pt.html" class="dropdown-item">Docente</a>
				<a href="student-pt.html" class="dropdown-item">Estudantes</a>
				<a href="alumni-pt.html" class="dropdown-item">Alumni</a>
				<a href="academiccal-pt.html" class="dropdown-item">Calendário Académico</a>
			</div>
		</div>

            <div class="nav-item dropdown">
                <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown">Investigação Científica</a>
                <div class="dropdown-menu fade-down m-0">
                    <a href="projectsresearch-pt.html" class="dropdown-item">Projetos e Pesquisa</a>
                    <a href="publication-pt.html" class="dropdown-item">Publicação</a>
                </div>
            </div>

            <a href="announce-lang-pt.html" class="nav-item nav-link">Anúncios</a>

            <div class="nav-item dropdown">
                <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown">Outras Informações</a>
                <div class="dropdown-menu fade-down m-0">
                    <a href="program-lang-pt.html" class="dropdown-item">Programas</a>
                    <a href="news-pt.html" class="dropdown-item">Actividades</a>
                    <a href="communityservice-pt.html" class="dropdown-item">Serviço à Comunidade</a>
                    <a href="cooperation-lang-pt.html" class="dropdown-item">Cooperação</a>
                </div>
            </div>

            <a href="contact-pt.html" class="nav-item nav-link">Contacto</a>
        </div>
    </div>
<?php } ?>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<style>
.dropdown-submenu {
    position: relative;
}

.dropdown-submenu .dropdown-menu {
    top: 0;
    right: 100%; 
    left: auto;
    margin-top: -1px;
    display: none;
}


.dropdown-menu {
    margin: 0;
}
</style>


<script>
document.addEventListener('DOMContentLoaded', function() {

    $('.dropdown-submenu > a').on("click", function(e) {
        e.preventDefault();
        e.stopPropagation();
        

        $('.dropdown-submenu .dropdown-menu').not($(this).next()).hide();
        

        $(this).next('.dropdown-menu').toggle();
    });
    

    $(document).on('click', function(e) {
        if (!$(e.target).closest('.dropdown-submenu').length) {
            $('.dropdown-submenu .dropdown-menu').hide();
        }
    });
});
</script>