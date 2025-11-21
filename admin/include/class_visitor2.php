<?php

//Legaldoc
class Legaldoc {
	function __construct(){
		include_once dirname(__FILE__).'/DbConnect.php';
		$db = new DbConnect();
		$this->con = $db->connect();
	}
	function viewLegaldoc() {   
	$query=mysqli_query($this->con,"SELECT * FROM t_legaldoc WHERE is_active=True") or die ("".mysql_error());
	    while($row=mysqli_fetch_array($query))
		    $data[]=$row;
	      return $data;
	}
	function viewLegaldocEdit($field,$hashed) {
      $query=mysqli_query($this->con,"SELECT * FROM t_legaldoc WHERE hashed='$hashed'") or die ("".mysql_error());
	  $data=mysqli_fetch_array($query);
	  if ($field == 'id') return $data['id'];
	  elseif ($field == 'title') return $data['title'];
	  elseif ($field == 'content') return $data['content'];
	  elseif ($field == 'file') return $data['file'];
	  elseif ($field == 'download') return $data['download'];
	  elseif ($field == 'datetime') return $data['datetime'];
	}
	function downloadLegaldoc($hashed,$download) {
		mysqli_query($this->con,"UPDATE t_legaldoc SET download='$download' WHERE hashed='$hashed'") or die ("".mysql_error());
	}
}

//AcademicCal
class AcademicCal {
	function __construct(){
		include_once dirname(__FILE__).'/DbConnect.php';
		$db = new DbConnect();
		$this->con = $db->connect();
	}
	function viewAcademicCalEdit($field) {
      $query=mysqli_query($this->con,"SELECT * FROM t_academiccal WHERE is_active=True") or die ("".mysql_error());
	  $data=mysqli_fetch_array($query);
	  if ($field == 'title') return $data['title'];
	  elseif ($field == 'file') return $data['file'];
	}
}
//Alumni
class Alumni {
	function __construct(){
		include_once dirname(__FILE__).'/DbConnect.php';
		$db = new DbConnect();
		$this->con = $db->connect();
	}
	function viewAlumni() {   
	$query=mysqli_query($this->con,"SELECT * FROM t_alumni ORDER BY period DESC") or die ("".mysql_error());
	    while($row=mysqli_fetch_array($query))
		    $data[]=$row;
	      return $data;
	}
	function viewAlumniDep($depid) {   
	$query=mysqli_query($this->con,"SELECT * FROM t_alumni WHERE department_id='$depid' ORDER BY period DESC") or die ("".mysql_error());
	    while($row=mysqli_fetch_array($query))
		    $data[]=$row;
	      return $data;
	}
	function viewAlumniSum($field) {
      $query=mysqli_query($this->con,"SELECT sum(total) as total, sum(male) as totmale, SUM(female) as totfemale FROM t_alumni") or die ("".mysql_error());
	  $data=mysqli_fetch_array($query);
	  if ($field == 'total') return $data['total'];
	  elseif ($field == 'totmale') return $data['totmale'];
	  elseif ($field == 'totfemale') return $data['totfemale'];
	}
	function viewAlumniDepSum($field,$depid) {
      $query=mysqli_query($this->con,"SELECT sum(total) as total, sum(male) as totmale, SUM(female) as totfemale FROM t_alumni WHERE department_id='$depid'") or die ("".mysql_error());
	  $data=mysqli_fetch_array($query);
	  if ($field == 'total') return $data['total'];
	  elseif ($field == 'totmale') return $data['totmale'];
	  elseif ($field == 'totfemale') return $data['totfemale'];
	}
}
//Cooperation
class Cooperation {
	function __construct(){
		include_once dirname(__FILE__).'/DbConnect.php';
		$db = new DbConnect();
		$this->con = $db->connect();
	}
	function viewCooperation() {   
	$query=mysqli_query($this->con,"SELECT * FROM t_cooperation WHERE is_active=1 ORDER BY coop_with ASC") or die ("".mysql_error());
	    while($row=mysqli_fetch_array($query))
		    $data[]=$row;
	      return $data;
	}
	function viewCooperationEdit($field,$hashed) {
      $query=mysqli_query($this->con,"SELECT * FROM t_cooperation WHERE hashed='$hashed'") or die ("".mysql_error());
	  $data=mysqli_fetch_array($query);
	  if ($field == 'id') return $data['id'];
	  elseif ($field == 'coopwith') return $data['coop_with'];
	  elseif ($field == 'cooptype') return $data['coop_type'];
	  elseif ($field == 'subject') return $data['subject'];
	  elseif ($field == 'subjectseo') return $data['subject_seo'];
	  elseif ($field == 'startdate') return $data['start_date'];
	  elseif ($field == 'enddate') return $data['end_date'];
	  elseif ($field == 'dateposted') return $data['date_posted'];
	  elseif ($field == 'image') return $data['image'];
	  elseif ($field == 'isactive') return $data['is_active'];
	  elseif ($field == 'userid') return $data['user_id'];
	}
}
//Publication
class Publication {
	function __construct(){
		include_once dirname(__FILE__).'/DbConnect.php';
		$db = new DbConnect();
		$this->con = $db->connect();
	}
	function viewPubnas() {   
	$query=mysqli_query($this->con,"SELECT * FROM t_publication WHERE publication_type='national' AND is_active=1 AND is_publish='1' ORDER BY id DESC") or die ("".mysqli_error());
	    while($row=mysqli_fetch_array($query))
		    $data[]=$row;
	      return $data;
	}
	function viewPubint() {   
	$query=mysqli_query($this->con,"SELECT * FROM t_publication WHERE publication_type='International' AND is_active=1 and is_publish='1' ORDER BY id DESC") or die ("".mysqli_error());
	    while($row=mysqli_fetch_array($query))
		    $data[]=$row;
	      return $data;
	}
	function viewPublicationEdit($field,$hashed) {
      $query=mysqli_query($this->con,"SELECT * FROM t_publication WHERE hashed='$hashed'") or die ("".mysql_error());
	  $data=mysqli_fetch_array($query);
	  if ($field == 'id') return $data['id'];
	  elseif ($field == 'title') return $data['title'];
	  elseif ($field == 'abstract') return $data['abstract'];
	  elseif ($field == 'publish_year') return $data['publish_year'];
	  elseif ($field == 'publish_place') return $data['publish_place'];
	  elseif ($field == 'author1') return $data['author1'];
	  elseif ($field == 'author2') return $data['author2'];
	  elseif ($field == 'author3') return $data['author3'];
	  elseif ($field == 'author4') return $data['author4'];
	  elseif ($field == 'link') return $data['link'];
	  elseif ($field == 'file') return $data['file'];
	  elseif ($field == 'isactive') return $data['is_active'];
	  elseif ($field == 'userid') return $data['user_id'];
	}
}

//Publication
class ProjectsResearch {
	function __construct(){
		include_once dirname(__FILE__).'/DbConnect.php';
		$db = new DbConnect();
		$this->con = $db->connect();
	}
	function viewProjectsResearch() {   
	$query=mysqli_query($this->con,"SELECT * FROM t_projects_research WHERE is_publish='1' ORDER BY id DESC") or die ("".mysqli_error());
	    while($row=mysqli_fetch_array($query))
		    $data[]=$row;
	      return $data;
	}
	function viewProjectsResearchEdit($field,$hashed) {
      $query=mysqli_query($this->con,"SELECT * FROM t_projects_research WHERE hashed='$hashed'") or die ("".mysql_error());
	  $data=mysqli_fetch_array($query);
	  if ($field == 'id') return $data['id'];
	  elseif ($field == 'theme') return $data['theme'];
	  elseif ($field == 'abstract') return $data['abstract'];
	  elseif ($field == 'author1') return $data['author1'];
	  elseif ($field == 'author2') return $data['author2'];
	  elseif ($field == 'author3') return $data['author3'];
	  elseif ($field == 'author4') return $data['author4'];
	  elseif ($field == 'research_year') return $data['research_year'];
	  elseif ($field == 'research_field') return $data['research_field'];
	  elseif ($field == 'file') return $data['file'];
	  elseif ($field == 'isactive') return $data['is_active'];
	  elseif ($field == 'userid') return $data['user_id'];
	}
}
//Projects
class Projects {
	function __construct(){
		include_once dirname(__FILE__).'/DbConnect.php';
		$db = new DbConnect();
		$this->con = $db->connect();
	}
	function viewProjects() {   
	$query=mysqli_query($this->con,"SELECT * FROM t_projects_research2 ORDER BY id DESC") or die ("".mysqli_error());
	    while($row=mysqli_fetch_array($query))
		    $data[]=$row;
	      return $data;
	}
	function viewProjectsEdit($field,$hashed) {
      $query=mysqli_query($this->con,"SELECT * FROM t_projects_research WHERE hashed='$hashed'") or die ("".mysql_error());
	  $data=mysqli_fetch_array($query);
	  if ($field == 'id') return $data['id'];
	  elseif ($field == 'coopwith') return $data['coop_with'];
	  elseif ($field == 'cooptype') return $data['coop_type'];
	  elseif ($field == 'subject') return $data['subject'];
	  elseif ($field == 'subjectseo') return $data['subject_seo'];
	  elseif ($field == 'startdate') return $data['start_date'];
	  elseif ($field == 'enddate') return $data['end_date'];
	  elseif ($field == 'dateposted') return $data['date_posted'];
	  elseif ($field == 'image') return $data['image'];
	  elseif ($field == 'isactive') return $data['is_active'];
	  elseif ($field == 'userid') return $data['user_id'];
	}
}
?>
