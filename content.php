<?php

if ($_GET['module']=='home'){
	include "base.php";
 }
 elseif ($_GET['module']=='about'){ 
	include 'inner_pages/about.php';
}
elseif ($_GET['module']=='faculty_structure'){ 
	include 'inner_pages/structure.php';
}
elseif ($_GET['module']=='administrative'){ 
	include 'inner_pages/administrative.php';
}
elseif ($_GET['module']=='lecturer'){ 
	include 'inner_pages/lecturer.php';
}
elseif ($_GET['module']=='lecturerdetail'){ 
	include 'inner_pages/lecturerdetail.php';
}
elseif ($_GET['module']=='student'){ 
	include 'inner_pages/student.php';
}
elseif ($_GET['module']=='news'){ 
	include 'inner_pages/news.php';
}
elseif ($_GET['module']=='news_detail'){ 
	include 'inner_pages/news_detail.php';
}
elseif ($_GET['module']=='legaldoc'){ 
	include 'inner_pages/legaldoc.php';
}
elseif ($_GET['module']=='department'){ 
	include 'inner_pages/department.php';
}
elseif ($_GET['module']=='infrastructure'){ 
	include 'inner_pages/infrastructure.php';
}
elseif ($_GET['module']=='academiccal'){ 
	include 'inner_pages/academiccal.php';
}
elseif ($_GET['module']=='program'){ 
	include 'inner_pages/program.php';
}
elseif ($_GET['module']=='announce'){ 
	include 'inner_pages/announce.php';
}
elseif ($_GET['module']=='cooperation'){ 
	include 'inner_pages/cooperation.php';
}
elseif ($_GET['module']=='contact'){ 
	include 'inner_pages/contact.php';
}
elseif ($_GET['module']=='alumni'){ 
	include 'inner_pages/alumni.php';
}
elseif ($_GET['module']=='projectsresearch'){ 
	include 'inner_pages/projectsresearch.php';
}
elseif ($_GET['module']=='projects'){ 
	include 'inner_pages/projects.php';
}
elseif ($_GET['module']=='publication'){ 
	include 'inner_pages/publication.php';
}
elseif ($_GET['module']=='detailpublication'){ 
	include 'inner_pages/publication_detail.php';
}
elseif ($_GET['module']=='detailprojects'){ 
	include 'inner_pages/projects_detail.php';
}
elseif ($_GET['module']=='communityservice'){ 
	include 'inner_pages/communityservice.php';
}
