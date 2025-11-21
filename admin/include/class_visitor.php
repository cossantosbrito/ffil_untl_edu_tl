<?php
global $con;

//Users
class Users {
	function __construct(){
		include_once dirname(__FILE__).'/DbConnect.php';
		$db = new DbConnect();
		$this->con = $db->connect();
	}
	function viewUserEdit($field,$userid) {
      $query=mysqli_query($this->con,"SELECT * FROM t_user WHERE id='$userid'") or die ("".mysql_error());
	  $data=mysqli_fetch_array($query);
	  if ($field == 'username') return $data['username'];
	  elseif ($field == 'name') return $data['name'];
	}
}

//Banner
class Banner {
	function __construct(){
		include_once dirname(__FILE__).'/DbConnect.php';
		$db = new DbConnect();
		$this->con = $db->connect();
	}
	function viewBannerActive($field) {
      $query=mysqli_query($this->con,"SELECT * FROM t_banner WHERE is_active=True") or die ("".mysql_error());
	  $data=mysqli_fetch_array($query);
	  if ($field == 'image') return $data['image'];
	}
}

//AboutF
class AboutF {
	function __construct(){
		include_once dirname(__FILE__).'/DbConnect.php';
		$db = new DbConnect();
		$this->con = $db->connect();
	}
	function viewAboutFEdit($field,$id) {
      $query=mysqli_query($this->con,"SELECT * FROM t_about_faculty WHERE id='$id'") or die ("".mysql_error());
	  $data=mysqli_fetch_array($query);
	  if ($field == 'vision_pt') return $data['vision_pt'];
	  elseif ($field == 'mission_pt') return $data['mission_pt'];
	  elseif ($field == 'profile_pt') return $data['profile_pt'];
	  elseif ($field == 'objcetive_pt') return $data['objcetive_pt'];
	  elseif ($field == 'history_pt') return $data['history_pt'];
	  elseif ($field == 'vision_en') return $data['vision_en'];
	  elseif ($field == 'mission_en') return $data['mission_en'];
	  elseif ($field == 'profile_en') return $data['profile_en'];
	  elseif ($field == 'objcetive_en') return $data['objcetive_en'];
	  elseif ($field == 'history_en') return $data['history_en'];
	  elseif ($field == 'image') return $data['image'];
	  elseif ($field == 'org_chart') return $data['org_chart'];
	}
	function viewContactEdit($field,$id) {
      $query=mysqli_query($this->con,"SELECT * FROM t_contact WHERE id='$id'") or die ("".mysql_error());
	  $data=mysqli_fetch_array($query);
	  if ($field == 'email') return $data['email'];
	  elseif ($field == 'phone') return $data['phone'];
	  elseif ($field == 'address') return $data['address'];
	  elseif ($field == 'location') return $data['location'];
	}
}

//Department
class Department {
	function __construct(){
		include_once dirname(__FILE__).'/DbConnect.php';
		$db = new DbConnect();
		$this->con = $db->connect();
	}
	function viewDepartment() {   
	$query=mysqli_query($this->con,"SELECT * FROM t_department ORDER BY id ASC") or die ("".mysql_error());
	    while($row=mysqli_fetch_array($query))
		    $data[]=$row;
	      return $data;
	}
	function viewDepartmentEdit($field,$id) {
      $query=mysqli_query($this->con,"SELECT * FROM t_department WHERE id='$id'") or die ("".mysql_error());
	  $data=mysqli_fetch_array($query);
	  if ($field == 'hashed') return $data['hashed'];
	  elseif ($field == 'name_pt') return $data['name_pt'];
	  elseif ($field == 'name_en') return $data['name_en'];
	  elseif ($field == 'alias_pt') return $data['alias_pt'];
	  elseif ($field == 'alias_en') return $data['alias_en'];
	}
	function viewDepAboutEdit($field,$depid) {
      $query=mysqli_query($this->con,"SELECT * FROM t_department_about WHERE department_id='$depid'") or die ("".mysql_error());
	  $data=mysqli_fetch_array($query);
	  if ($field == 'id') return $data['id'];
	  elseif ($field == 'vision_pt') return $data['vision_pt'];
	  elseif ($field == 'mission_pt') return $data['mission_pt'];
	  elseif ($field == 'profile_pt') return $data['profile_pt'];
	  elseif ($field == 'objcetive_pt') return $data['objcetive_pt'];
	  elseif ($field == 'history_pt') return $data['history_pt'];
	  elseif ($field == 'vision_en') return $data['vision_en'];
	  elseif ($field == 'mission_en') return $data['mission_en'];
	  elseif ($field == 'profile_en') return $data['profile_en'];
	  elseif ($field == 'objcetive_en') return $data['objcetive_en'];
	  elseif ($field == 'history_en') return $data['history_en'];
	  elseif ($field == 'image') return $data['image'];
	}
	function viewDepContactEdit($field,$depid) {
      $query=mysqli_query($this->con,"SELECT * FROM t_department_contact WHERE department_id='$depid'") or die ("".mysql_error());
	  $data=mysqli_fetch_array($query);	  
	  if ($field == 'id') return $data['id'];
	  elseif ($field == 'email') return $data['email'];
	  elseif ($field == 'phone') return $data['phone'];
	  elseif ($field == 'address') return $data['address'];
	}
	function viewDepStructureEdit($field,$depid) {
      $query=mysqli_query($this->con,"SELECT * FROM t_department_structure WHERE department_id='$depid'") or die ("".mysql_error());
	  $data=mysqli_fetch_array($query);	  
	  if ($field == 'id') return $data['id'];
	  elseif ($field == 'file') return $data['file'];
	}
}


//Municipio
class Mun {
	function __construct(){
		include_once dirname(__FILE__).'/DbConnect.php';
		$db = new DbConnect();
		$this->con = $db->connect();
	}
	function viewMunEdit($field, $id)
	{
		$query = mysqli_query($this->con, "SELECT * FROM t_municipality WHERE id='$id'") or die("" . mysql_error());
		$data = mysqli_fetch_array($query);
		if ($field == 'code') return $data['code'];
		elseif ($field == 'name') return $data['name'];
		elseif ($field == 'hckey') return $data['hckey'];
	}
}


//News
class News {
	function __construct(){
		include_once dirname(__FILE__).'/DbConnect.php';
		$db = new DbConnect();
		$this->con = $db->connect();
	}
	function viewNewsTitle($hashed) {   
	$query=mysqli_query($this->con,"SELECT title FROM t_news WHERE hashed='$hashed'") or die ("".mysql_error());
	   $data=mysqli_fetch_array($query);
	  if ($field == 'title') return $data['title'];
	}
	function viewNewsHeadline($field,$language) {   
	$query=mysqli_query($this->con,"SELECT * FROM t_news WHERE is_active=True AND is_publish=True AND language='$language' ORDER BY date_posted DESC, id DESC LIMIT 1") or die ("".mysql_error());
	    $data=mysqli_fetch_array($query);
	  	if ($field == 'title') return $data['title'];
	  	elseif ($field == 'titleseo') return $data['title_seo'];
	  	elseif ($field == 'headline') return $data['headline'];
	  	elseif ($field == 'author') return $data['author'];
	  	elseif ($field == 'dateposted') return $data['date_posted'];
	  	elseif ($field == 'author') return $data['author'];
	  	elseif ($field == 'image') return $data['image'];
	  	elseif ($field == 'hashed') return $data['hashed'];
	}
	function viewNewsLatest($language) {   
	$query=mysqli_query($this->con,"SELECT * FROM t_news WHERE is_active=True AND is_publish=True AND language='$language' ORDER BY date_posted DESC, id DESC LIMIT 1,3") or die ("".mysql_error());
	    while($row=mysqli_fetch_array($query))
		    $data[]=$row;
	      return $data;
	}
	function viewNewsImageHome($field,$newsid) {   
	$query=mysqli_query($this->con,"SELECT * FROM t_news_images WHERE news_id='$newsid' LIMIT 1") or die ("".mysql_error());
	  $data=mysqli_fetch_array($query);
	  if ($field == 'filepath') return $data['file_path'];
	  elseif ($field == 'file') return $data['file'];
	}
	function viewNewsListHome($language) {   
		$query=mysqli_query($this->con,"SELECT * FROM t_news WHERE is_active=True AND is_publish=True AND language='$language' AND cat_id<>7 ORDER BY date_posted DESC, id DESC limit 3") or die ("".mysql_error());
			while($row=mysqli_fetch_array($query))
				$data[]=$row;
			  return $data;
	}

	function viewNewsList($language) {   
	$query=mysqli_query($this->con,"SELECT * FROM t_news WHERE is_active=True AND is_publish=True AND language='$language' AND cat_id<>7 ORDER BY date_posted DESC, id DESC") or die ("".mysql_error());
	    while($row=mysqli_fetch_array($query))
		    $data[]=$row;
	      return $data;
	}
	function viewNewsList1($language) {   
	$query=mysqli_query($this->con,"SELECT * FROM t_news WHERE is_active=True AND is_publish=True AND language='$language' AND cat_id='7' ORDER BY date_posted DESC, id DESC LIMIT 10") or die ("".mysql_error());
	    while($row=mysqli_fetch_array($query))
		    $data[]=$row;
	      return $data;
	}
	function viewNewsListEdit($field,$hashed) {
      $query=mysqli_query($this->con,"SELECT * FROM t_news WHERE hashed='$hashed'") or die ("".mysql_error());
	  $data=mysqli_fetch_array($query);
	  if ($field == 'id') return $data['id'];
	  elseif ($field == 'title') return $data['title'];
	  elseif ($field == 'titleseo') return $data['title_seo'];
	  elseif ($field == 'content') return $data['content'];
	  elseif ($field == 'dateposted') return $data['date_posted'];
	  elseif ($field == 'author') return $data['author'];
	  elseif ($field == 'image') return $data['image'];
	  elseif ($field == 'userid') return $data['user_id'];
	  elseif ($field == 'idcat') return $data['cat_id'];
	}
	function viewNewsDetailImage($newsid) {   
	$query=mysqli_query($this->con,"SELECT * FROM t_news_images WHERE news_id='$newsid' LIMIT 5") or die ("".mysql_error());
	    while($row=mysqli_fetch_array($query))
		    $data[]=$row;
	      return $data;
	}
	function viewNewsImageLimit() {   
	$query=mysqli_query($this->con,"SELECT * FROM t_news ORDER BY RAND() LIMIT 6") or die ("".mysql_error());
	    while($row=mysqli_fetch_array($query))
		    $data[]=$row;
	      return $data;
	}
}
//Testimony
class Testimony {
	function __construct(){
		include_once dirname(__FILE__).'/DbConnect.php';
		$db = new DbConnect();
		$this->con = $db->connect();
	}
	function viewTestimony() {   
	$query=mysqli_query($this->con,"SELECT * FROM t_testimony WHERE is_active=True ORDER BY RAND() LIMIT 5") or die ("".mysql_error());
	    while($row=mysqli_fetch_array($query))
		    $data[]=$row;
	      return $data;
	}
}
//Student
class Student {
	function __construct(){
		include_once dirname(__FILE__).'/DbConnect.php';
		$db = new DbConnect();
		$this->con = $db->connect();
	}
	function viewStudent() {   
	$query=mysqli_query($this->con,"SELECT * FROM t_student ORDER BY period DESC") or die ("".mysql_error());
	    while($row=mysqli_fetch_array($query))
		    $data[]=$row;
	      return $data;
	}
	function viewStudentDep($depid) {   
	$query=mysqli_query($this->con,"SELECT * FROM t_student WHERE department_id='$depid' ORDER BY period DESC") or die ("".mysql_error());
	    while($row=mysqli_fetch_array($query))
		    $data[]=$row;
	      return $data;
	}
	function viewStudentSum($field) {
      $query=mysqli_query($this->con,"SELECT sum(total) as total, sum(male) as totmale, SUM(female) as totfemale FROM t_student") or die ("".mysql_error());
	  $data=mysqli_fetch_array($query);
	  if ($field == 'total') return $data['total'];
	  elseif ($field == 'totmale') return $data['totmale'];
	  elseif ($field == 'totfemale') return $data['totfemale'];
	}
	function viewStudentDepSum($field,$depid) {
      $query=mysqli_query($this->con,"SELECT sum(total) as total, sum(male) as totmale, SUM(female) as totfemale FROM t_student WHERE department_id='$depid'") or die ("".mysql_error());
	  $data=mysqli_fetch_array($query);
	  if ($field == 'total') return $data['total'];
	  elseif ($field == 'totmale') return $data['totmale'];
	  elseif ($field == 'totfemale') return $data['totfemale'];
	}
}
//Staff
class Staff {
	function __construct(){
		include_once dirname(__FILE__).'/DbConnect.php';
		$db = new DbConnect();
		$this->con = $db->connect();
	}
	function viewStaff() {
		$query=mysqli_query($this->con,"SELECT * FROM t_staff ORDER BY name ASC");
	     while($row=mysqli_fetch_array($query))
		    $data[]=$row;
	      return $data;
	}
	function viewStaffFac() {
		$query=mysqli_query($this->con,"SELECT a.hashed,a.name,a.sex,a.pob,a.dob,a.image,c.department_id,d.name_pt,d.name_pt2,d.name_en FROM t_staff a, t_staff_position b, t_staff_dep c, t_position d WHERE a.id=b.staff_id AND a.id=c.staff_id AND b.position_id=d.id AND b.position_id BETWEEN 1 and 6 ORDER BY b.position_id ASC");
		// $query=mysqli_query($this->con,"SELECT a.name,a.sex,a.pob,a.dob,a.image,c.department_id,d.name_pt,d.name_en FROM t_staff a, t_staff_position b, t_staff_dep c, t_position d WHERE a.id=b.staff_id AND a.id=c.staff_id AND b.position_id=d.id AND b.position_id BETWEEN 1 and 4 ORDER BY b.position_id ASC");
	     while($row=mysqli_fetch_array($query))
		    $data[]=$row;
	      return $data;
	}
	function viewStaffLec($adminid) {
		$query=mysqli_query($this->con,"SELECT a.id,a.name,a.sex,a.pob,a.dob,a.image,a.hashed,c.department_id,d.name_pt,d.name_en FROM t_staff a, t_staff_position b, t_staff_dep c, t_position d WHERE a.id=b.staff_id AND a.id=c.staff_id AND b.position_id=d.id AND a.is_active='1' AND b.position_id<>'$adminid' ORDER BY c.department_id, a.name ASC");
	     while($row=mysqli_fetch_array($query))
		    $data[]=$row;
	      return $data;
	}
	function viewStaffLecInactive($adminid) {
		$query=mysqli_query($this->con,"SELECT a.id,a.name,a.sex,a.pob,a.dob,a.image,a.hashed,c.department_id,d.name_pt,d.name_en FROM t_staff a, t_staff_position b, t_staff_dep c, t_position d WHERE a.id=b.staff_id AND a.id=c.staff_id AND b.position_id=d.id AND a.is_active='0' AND b.position_id<>'$adminid' ORDER BY c.department_id, a.name ASC");
	     while($row=mysqli_fetch_array($query))
		    $data[]=$row;
	      return $data;
	}
	function viewStaffLecDep($adminid,$depid) {
		$query=mysqli_query($this->con,"SELECT a.name,a.sex,a.pob,a.dob,a.image,c.department_id,d.name_pt,d.name_en FROM t_staff a, t_staff_position b, t_staff_dep c, t_position d WHERE a.id=b.staff_id AND a.id=c.staff_id AND b.position_id=d.id AND b.position_id<>'$adminid' AND c.department_id='$depid' ORDER BY a.name ASC");
	     while($row=mysqli_fetch_array($query))
		    $data[]=$row;
	      return $data;
	}
	function viewStaffAdm($adminid) {
		$query=mysqli_query($this->con,"SELECT a.hashed,a.name,a.sex,a.pob,a.dob,a.image,c.department_id,d.name_pt,d.name_en FROM t_staff a, t_staff_position b, t_staff_dep c, t_position d WHERE a.id=b.staff_id AND a.id=c.staff_id AND b.position_id=d.id AND b.position_id='$adminid' ORDER BY a.name ASC");
	     while($row=mysqli_fetch_array($query))
		    $data[]=$row;
	      return $data;
	}
	function viewStaffEdit($field,$hashed) {
      $query=mysqli_query($this->con,"SELECT * FROM t_staff WHERE hashed='$hashed'") or die ("".mysql_error());
	  $data=mysqli_fetch_array($query);
	  if ($field == 'id') return $data['id'];
	  elseif ($field == 'munid') return $data['municipality_id'];
	  elseif ($field == 'name') return $data['name'];
	  elseif ($field == 'name_seo') return $data['name_seo'];
	  elseif ($field == 'sex') return $data['sex'];
	  elseif ($field == 'pob') return $data['pob'];
	  elseif ($field == 'dob') return $data['dob'];
	  elseif ($field == 'email') return $data['email'];
	  elseif ($field == 'phone') return $data['phone'];
	  elseif ($field == 'address') return $data['address'];
	  elseif ($field == 'image') return $data['image'];
		elseif ($field == 'anoinicio') return $data['ano_inicio'];
		elseif ($field == 'anofim') return $data['ano_fim'];
	  elseif ($field == 'is_active') return $data['is_active'];
	}
	function viewStaffAca($staffid)
	{
		$query = mysqli_query($this->con, "SELECT * FROM t_staff_academic WHERE staff_id='$staffid' ORDER BY level_id ASC") or die("" . mysql_error());
		while ($row = mysqli_fetch_array($query))
			$data[] = $row;
		return $data;
	}
	function viewLecCount($field) {
      $query=mysqli_query($this->con,"SELECT count(*) as total FROM t_staff a, t_staff_position b WHERE a.id=b.staff_id AND b.position_id<>9") or die ("".mysql_error());
	  $data=mysqli_fetch_array($query);
	  if ($field == 'total') return $data['total'];
	}
	
	function viewLecDepCount($field,$id) {
		$query=mysqli_query($this->con,"SELECT count(*) as total FROM t_staff a, t_staff_position b, t_staff_dep c WHERE a.id=b.staff_id AND b.position_id<>9 AND c.staff_id=a.id AND c.department_id='$id'") or die ("".mysql_error());
		$data=mysqli_fetch_array($query);
		if ($field == 'total') return $data['total'];
	  }

	function viewAdmCount($field) {
      $query=mysqli_query($this->con,"SELECT count(*) as total FROM t_staff a, t_staff_position b WHERE a.id=b.staff_id AND b.position_id=9") or die ("".mysql_error());
	  $data=mysqli_fetch_array($query);
	  if ($field == 'total') return $data['total'];
	}
}

//Position
class Position
{
	function __construct()
	{
		include_once dirname(__FILE__) . '/DbConnect.php';
		$db = new DbConnect();
		$this->con = $db->connect();
	}
	function viewPos()
	{
		$query = mysqli_query($this->con, "SELECT * FROM t_position ORDER BY id ASC") or die("" . mysql_error());
		while ($row = mysqli_fetch_array($query))
			$data[] = $row;
		return $data;
	}
	function viewPosEdit($field, $id)
	{
		$query = mysqli_query($this->con, "SELECT * FROM t_position WHERE id='$id'") or die("" . mysql_error());
		$data = mysqli_fetch_array($query);
		if ($field == 'name_pt') return $data['name_pt'];
		elseif ($field == 'name_en') return $data['name_en'];
	}
}

//StaffPos
class StaffPos
{
	function __construct()
	{
		include_once dirname(__FILE__) . '/DbConnect.php';
		$db = new DbConnect();
		$this->con = $db->connect();
	}
	function inputStaffPos($staffid)
	{
		mysqli_query($this->con, "INSERT INTO t_staff_position(staff_id) VALUES ('$staffid')") or die("" . mysqli_error());
	}
	function viewStaffPosEdit($field, $staffid)
	{
		$query = mysqli_query($this->con, "SELECT * FROM t_staff_position WHERE staff_id='$staffid'") or die("" . mysqli_error());
		$data = mysqli_fetch_array($query);
		if ($field == 'id') return $data['id'];
		elseif ($field == 'position_id') return $data['position_id'];
	}
	function updateStaffPos($id, $positionid)
	{
		mysqli_query($this->con, "UPDATE t_staff_position SET position_id='$positionid' WHERE id='$id'") or die("" . mysqli_error());
	}
}
//Grade
class Grade
{
	function __construct()
	{
		include_once dirname(__FILE__) . '/DbConnect.php';
		$db = new DbConnect();
		$this->con = $db->connect();
	}
	function viewGrade()
	{
		$query = mysqli_query($this->con, "SELECT * FROM t_grade ORDER BY id ASC") or die("" . mysql_error());
		while ($row = mysqli_fetch_array($query))
			$data[] = $row;
		return $data;
	}
	function viewGradeEdit($field, $id)
	{
		$query = mysqli_query($this->con, "SELECT * FROM t_grade WHERE id='$id'") or die("" . mysql_error());
		$data = mysqli_fetch_array($query);
		if ($field == 'name_pt') return $data['name_pt'];
		elseif ($field == 'name_en') return $data['name_en'];
	}
}
//StaffGrade
class StaffGrade
{
	function __construct()
	{
		include_once dirname(__FILE__) . '/DbConnect.php';
		$db = new DbConnect();
		$this->con = $db->connect();
	}
	function viewStaffGradeEdit($field, $staffid)
	{
		$query = mysqli_query($this->con, "SELECT * FROM t_staff_grade WHERE staff_id='$staffid'") or die("" . mysql_error());
		$data = mysqli_fetch_array($query);
		if ($field == 'id') return $data['id'];
		elseif ($field == 'grade_id') return $data['grade_id'];
	}
}

//AcademicLevel
class AcademicLevel
{
	function __construct()
	{
		include_once dirname(__FILE__) . '/DbConnect.php';
		$db = new DbConnect();
		$this->con = $db->connect();
	}
	
	function viewAcademicLevelEdit($field, $id)
	{
		$query = mysqli_query($this->con, "SELECT * FROM t_academic_level WHERE id='$id'") or die("" . mysql_error());
		$data = mysqli_fetch_array($query);
		if ($field == 'name_pt') return $data['name_pt'];
		elseif ($field == 'name_en') return $data['name_en'];
	}
}
//Program
class Program {
	function __construct(){
		include_once dirname(__FILE__).'/DbConnect.php';
		$db = new DbConnect();
		$this->con = $db->connect();
	}
	function viewProgramHome($language) {   
	$query=mysqli_query($this->con,"SELECT * FROM t_program WHERE is_new=True AND is_active=True AND language='$language' ORDER BY date_posted DESC, id DESC limit 3") or die ("".mysql_error());
	    while($row=mysqli_fetch_array($query))
		    $data[]=$row;
	      return $data;
	}
	function viewProgram($language) {   
	$query=mysqli_query($this->con,"SELECT * FROM t_program WHERE is_active=True AND language='$language' ORDER BY date_posted DESC, id DESC") or die ("".mysql_error());
	    while($row=mysqli_fetch_array($query))
		    $data[]=$row;
	      return $data;
	}
	function viewProgramLimit($field,$language) {
      $query=mysqli_query($this->con,"SELECT * FROM t_program WHERE is_new=True AND language='$language' ORDER BY date_posted DESC LIMIT 1") or die ("".mysql_error());
	  $data=mysqli_fetch_array($query);
	  if ($field == 'tema') return $data['tema'];
	  elseif ($field == 'temaseo') return $data['tema_seo'];
	  elseif ($field == 'hashed') return $data['hashed'];
	  elseif ($field == 'startdate') return $data['start_date'];
	  elseif ($field == 'enddate') return $data['end_date'];
	  elseif ($field == 'image') return $data['image'];
	  elseif ($field == 'dateposted') return $data['date_posted'];
	}

	function viewProgramEdit($field,$hashed) {
      $query=mysqli_query($this->con,"SELECT * FROM t_program WHERE hashed='$hashed'") or die ("".mysql_error());
	  $data=mysqli_fetch_array($query);
	  if ($field == 'tema') return $data['tema'];
	  elseif ($field == 'temaseo') return $data['tema_seo'];
	  elseif ($field == 'content') return $data['content'];
	  elseif ($field == 'place') return $data['place'];
	  elseif ($field == 'startdate') return $data['start_date'];
	  elseif ($field == 'enddate') return $data['end_date'];
	  elseif ($field == 'starttime') return $data['start_time'];
	  elseif ($field == 'endtime') return $data['end_time'];
	  elseif ($field == 'image') return $data['image'];
	  elseif ($field == 'file') return $data['file'];
	  elseif ($field == 'dateposted') return $data['date_posted'];
	}
	function viewProgramCount($field) {
      $query=mysqli_query($this->con,"SELECT count(*) as total FROM t_program WHERE is_active=True") or die ("".mysql_error());
	  $data=mysqli_fetch_array($query);
	  if ($field == 'total') return $data['total'];
	}
}
//Announce
class Announce {
	function __construct(){
		include_once dirname(__FILE__).'/DbConnect.php';
		$db = new DbConnect();
		$this->con = $db->connect();
	}
	function viewAnnounceHome($language) {   
	$query=mysqli_query($this->con,"SELECT * FROM t_announce WHERE is_new=True AND is_active=True AND language='$language' ORDER BY date_posted DESC, id DESC LIMIT 3") or die ("".mysql_error());
	    while($row=mysqli_fetch_array($query))
		    $data[]=$row;
	      return $data;
	}
	function viewAnnounce($language) {   
	$query=mysqli_query($this->con,"SELECT * FROM t_announce WHERE is_active=True AND language='$language' ORDER BY date_posted DESC, id DESC") or die ("".mysql_error());
	    while($row=mysqli_fetch_array($query))
		    $data[]=$row;
	      return $data;
	}
	function viewAnnounceLimit($field,$language) {
      $query=mysqli_query($this->con,"SELECT * FROM t_announce WHERE is_new=True AND language='$language' ORDER BY date_posted DESC LIMIT 1") or die ("".mysql_error());
	  $data=mysqli_fetch_array($query);
	  if ($field == 'title') return $data['title'];
	  elseif ($field == 'titleseo') return $data['title_seo'];
	  elseif ($field == 'content') return $data['content'];
	  elseif ($field == 'dateposted') return $data['date_posted'];
	  elseif ($field == 'file') return $data['file'];
	  elseif ($field == 'hashed') return $data['hashed'];
	}
	function viewAnnounceEdit($field,$hashed) {
      $query=mysqli_query($this->con,"SELECT * FROM t_announce WHERE hashed='$hashed'") or die ("".mysql_error());
	  $data=mysqli_fetch_array($query);
	  if ($field == 'id') return $data['id'];
	  elseif ($field == 'title') return $data['title'];
	  elseif ($field == 'titleseo') return $data['title_seo'];
	  elseif ($field == 'content') return $data['content'];
	  elseif ($field == 'dateposted') return $data['date_posted'];
	  elseif ($field == 'file') return $data['file'];
	}
	function viewAnnounceCount($field) {
      $query=mysqli_query($this->con,"SELECT count(*) as total FROM t_announce WHERE is_active=True") or die ("".mysql_error());
	  $data=mysqli_fetch_array($query);
	  if ($field == 'total') return $data['total'];
	}
}

//Infras
class Infras {
	function __construct(){
		include_once dirname(__FILE__).'/DbConnect.php';
		$db = new DbConnect();
		$this->con = $db->connect();
	}
	function viewInfrasLimit() {   
	$query=mysqli_query($this->con,"SELECT * FROM t_infras ORDER BY RAND() LIMIT 2") or die ("".mysql_error());
	    while($row=mysqli_fetch_array($query))
		    $data[]=$row;
	      return $data;
	}
	function viewInfras() {   
	$query=mysqli_query($this->con,"SELECT * FROM t_infras ORDER BY datetime DESC") or die ("".mysql_error());
	    while($row=mysqli_fetch_array($query))
		    $data[]=$row;
	      return $data;
	}
	function viewInfrasEdit($field,$hashed) {
      $query=mysqli_query($this->con,"SELECT * FROM t_infras WHERE hashed='$hashed'") or die ("".mysql_error());
	  $data=mysqli_fetch_array($query);
	  if ($field == 'id') return $data['id'];
	  elseif ($field == 'description') return $data['description'];
	  elseif ($field == 'image') return $data['image'];
	  elseif ($field == 'datetime') return $data['datetime'];
	  elseif ($field == 'userid') return $data['user_id'];
	}
}
