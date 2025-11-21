<?php
if ($_GET['module']=='home'){
   include "home.php";
}
elseif ($_GET['module']=='users'){
   include "modules/users/views.php";
}
elseif ($_GET['module']=='about'){
   include "modules/about/views.php";
}
elseif ($_GET['module']=='contact'){
   include "modules/contact/views.php";
}
elseif ($_GET['module']=='department'){
   include "modules/department/views.php";
}
elseif ($_GET['module']=='depabout'){
   include "modules/department/views_about.php";
}
elseif ($_GET['module']=='depcontact'){
   include "modules/department/views_contact.php";
}
elseif ($_GET['module']=='staff'){
   include "modules/staff/views.php";
}
elseif ($_GET['module']=='staffacademic'){
   include "modules/staff/views_academic.php";
}
elseif ($_GET['module']=='student'){
   include "modules/student/views.php";
}
elseif ($_GET['module']=='infras'){
   include "modules/infras/views.php";
}
elseif ($_GET['module']=='news'){
   include "modules/news/views.php";
}
elseif ($_GET['module']=='news_images'){
   include "modules/news/images.php";
}
elseif ($_GET['module']=='program'){
   include "modules/program/views.php";
}
elseif ($_GET['module']=='announce'){
   include "modules/announce/views.php";
}
elseif ($_GET['module']=='testimony'){
   include "modules/testimony/views.php";
}
elseif ($_GET['module']=='legaldoc'){
   include "modules/legaldoc/views.php";
}
elseif ($_GET['module']=='academiccal'){
   include "modules/academiccal/views.php";
}
elseif ($_GET['module']=='banner'){
   include "modules/banner/views.php";
}
elseif ($_GET['module']=='alumni'){
   include "modules/alumni/views.php";
}
elseif ($_GET['module']=='cooperation'){
   include "modules/cooperation/views.php";
}
elseif ($_GET['module']=='publication'){
   include "modules/publication/views.php";
}
elseif ($_GET['module']=='projects'){
   include "modules/projects_research/views.php";
}
else{
  echo "<p><b>NO MODULE AVAILABLE</b></p>";
} 
?>
