<?php
global $con;

class Database
{

	function __construct()
	{
		include_once dirname(__FILE__) . '/DbConnect.php';
		$db = new DbConnect();
		$this->con = $db->connect();
	}
}

class Injection
{
	function __construct()
	{
		include_once dirname(__FILE__) . '/DbConnect.php';
		$db = new DbConnect();
		$this->con = $db->connect();
	}
	function anti_injection($data)
	{
		$filter = mysqli_real_escape_string($this->con, stripslashes(strip_tags(htmlentities($data, ENT_QUOTES))));
		return $filter;
	}

	function anti_injectionlog($data)
	{
		$filter = mysqli_real_escape_string($this->con, stripslashes(strip_tags(htmlspecialchars($data, ENT_QUOTES))));
		return $filter;
	}
}
class Login
{

	function __construct()
	{
		include_once dirname(__FILE__) . '/DbConnect.php';
		$db = new DbConnect();
		$this->con = $db->connect();
	}

	function cek_login($user, $password)
	{


		//Utiliza ba regitu user manual karik seidauk iha

		//$password = "admin";
		$password = sha1(md5($password));

		//$hashed		= md5(1);
		//mysqli_query($this->con,"INSERT INTO t_user(id,username,password,level,name,hashed)
		//         VALUES ('1','admin','$password','admin','Emilio','$hashed')") or die ("".mysql_error());




		$result = mysqli_query($this->con, "SELECT * FROM t_user WHERE username='$user' AND password='$password' AND is_active = True") or die("" . mysql_error());
		$user_data = mysqli_fetch_array($result);
		$no_rows = mysqli_num_rows($result);
		if ($no_rows == 1) {
			$_SESSION['username'] 	= TRUE;
			$_SESSION['password'] 	= TRUE;
			$_SESSION['userid']		= $user_data['id'];
			$_SESSION['username']	= $user_data['username'];
			$_SESSION['level']  	= $user_data['level'];
			$_SESSION['hashed']  	= $user_data['hashed'];

			return TRUE;
		} else {
			return FALSE;
		}
	}

	function get_sesi()
	{
		return $_SESSION['username'];
	}
	function user_logout()
	{
		$_SESSION['username'] = FALSE;
		session_destroy();
	}
	function updatesession($username, $session_id, $last_log)
	{
		mysqli_query($this->con, "UPDATE t_user SET session_id='$session_id',last_log='$last_log' WHERE username='$username'") or die("" . mysql_error());
	}
}

//Users
class Users
{
	function __construct()
	{
		include_once dirname(__FILE__) . '/DbConnect.php';
		$db = new DbConnect();
		$this->con = $db->connect();
	}
	function viewUserLast()
	{
		$query = mysqli_query($this->con, "SELECT max(id) as lastid FROM t_user");
		while ($row = mysqli_fetch_array($query))
			$data[] = $row;
		return $data;
	}
	function viewUser()
	{
		$query = mysqli_query($this->con, "SELECT * FROM t_user ORDER BY id ASC, level ASC") or die("" . mysql_error());
		while ($row = mysqli_fetch_array($query))
			$data[] = $row;
		return $data;
	}
	function viewUserEdit($field, $hashed)
	{
		$query = mysqli_query($this->con, "SELECT * FROM t_user WHERE hashed='$hashed'") or die("" . mysql_error());
		$data = mysqli_fetch_array($query);
		if ($field == 'username') return $data['username'];
		elseif ($field == 'level') return $data['level'];
		elseif ($field == 'name') return $data['name'];
	}
	function viewUserEdit2($field, $userid)
	{
		$query = mysqli_query($this->con, "SELECT * FROM t_user WHERE id='$userid'") or die("" . mysql_error());
		$data = mysqli_fetch_array($query);
		if ($field == 'username') return $data['username'];
		elseif ($field == 'level') return $data['level'];
		elseif ($field == 'name') return $data['name'];
		elseif ($field == 'password') return $data['password'];
	}
	function inputUser($id, $username, $password, $level, $name, $hashed)
	{
		mysqli_query($this->con, "INSERT INTO t_user(id,username,password,level,name,hashed)
		          VALUES ('$id','$username','$password','$level','$name','$hashed')") or die("" . mysql_error());
	}
	function updateUser($hashed, $username, $level, $name)
	{
		mysqli_query($this->con, "UPDATE t_user SET username='$username',level='$level',name='$name' WHERE hashed='$hashed'") or die("" . mysql_error());
	}
	function updateUser2($id, $username, $name)
	{
		mysqli_query($this->con, "UPDATE t_user SET username='$username',name='$name' WHERE id='$id'") or die("" . mysql_error());
	}
	function updatePassword($id, $password)
	{
		mysqli_query($this->con, "UPDATE t_user SET password='$password' WHERE id='$id'") or die("" . mysql_error());
	}
	function enableUser($hashed)
	{
		mysqli_query($this->con, "UPDATE t_user SET is_active=True WHERE hashed='$hashed'") or die("" . mysql_error());
	}
	function disableUser($hashed)
	{
		mysqli_query($this->con, "UPDATE t_user SET is_active=False WHERE hashed='$hashed'") or die("" . mysql_error());
	}
}

//Mun
class Mun
{
	function __construct()
	{
		include_once dirname(__FILE__) . '/DbConnect.php';
		$db = new DbConnect();
		$this->con = $db->connect();
	}
	function viewMun()
	{
		$query = mysqli_query($this->con, "SELECT * FROM t_municipality ORDER BY id ASC") or die("" . mysql_error());
		while ($row = mysqli_fetch_array($query))
			$data[] = $row;
		return $data;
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


//About_F
class AboutF
{
	function __construct()
	{
		include_once dirname(__FILE__) . '/DbConnect.php';
		$db = new DbConnect();
		$this->con = $db->connect();
	}
	function viewAboutFEdit($field, $id)
	{
		$query = mysqli_query($this->con, "SELECT * FROM t_about_faculty WHERE id='$id'") or die("" . mysql_error());
		$data = mysqli_fetch_array($query);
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
	public function updateAboutF($id, $vision_pt, $mission_pt, $profile_pt, $objcetive_pt, $history_pt, $vision_en, $mission_en, $profile_en, $objcetive_en, $history_en) {
        $query = "
            UPDATE t_about_faculty 
            SET 
                vision_pt = '$vision_pt', 
                mission_pt = '$mission_pt', 
                profile_pt = '$profile_pt', 
                objcetive_pt = '$objcetive_pt', 
                history_pt = '$history_pt', 
                vision_en = '$vision_en', 
                mission_en = '$mission_en', 
                profile_en = '$profile_en', 
                objcetive_en = '$objcetive_en', 
                history_en = '$history_en' 
            WHERE id = '$id'
        ";

        if (!mysqli_query($this->con, $query)) {
            die("Error updating record: " . mysqli_error($this->con));
        }
    }
	function updateAboutFImage($id, $image)
	{
		mysqli_query($this->con, "UPDATE t_about_faculty SET image='$image' WHERE id='$id'") or die("" . mysql_error());
	}
	function updateAboutFOrgChart($id, $orgchart)
	{
		mysqli_query($this->con, "UPDATE t_about_faculty SET org_chart='$orgchart' WHERE id='$id'") or die("" . mysql_error());
	}
}
//Contact
class Contact
{
	function __construct()
	{
		include_once dirname(__FILE__) . '/DbConnect.php';
		$db = new DbConnect();
		$this->con = $db->connect();
	}
	function viewContactEdit($field, $id)
	{
		$query = mysqli_query($this->con, "SELECT * FROM t_contact WHERE id='$id'") or die("" . mysql_error());
		$data = mysqli_fetch_array($query);
		if ($field == 'email') return $data['email'];
		elseif ($field == 'phone') return $data['phone'];
		elseif ($field == 'address') return $data['address'];
		elseif ($field == 'location') return $data['location'];
	}
	function updateContact($id, $email, $phone, $address, $location)
	{
		mysqli_query($this->con, "UPDATE t_contact SET email='$email',phone='$phone',address='$address',location='$location' WHERE id='$id'") or die("" . mysql_error());
	}
}

//Department
class Department
{
	function __construct()
	{
		include_once dirname(__FILE__) . '/DbConnect.php';
		$db = new DbConnect();
		$this->con = $db->connect();
	}
	function viewDepartmentLast()
	{
		$query = mysqli_query($this->con, "SELECT max(id) as lastid FROM t_department");
		while ($row = mysqli_fetch_array($query))
			$data[] = $row;
		return $data;
	}
	function viewDepartment()
	{
		$query = mysqli_query($this->con, "SELECT * FROM t_department ORDER BY id ASC") or die("" . mysql_error());
		while ($row = mysqli_fetch_array($query))
			$data[] = $row;
		return $data;
	}
	function viewDepartmentEdit($field, $hashed)
	{
		$query = mysqli_query($this->con, "SELECT * FROM t_department WHERE hashed='$hashed'") or die("" . mysql_error());
		$data = mysqli_fetch_array($query);
		if ($field == 'id') return $data['id'];
		elseif ($field == 'name_pt') return $data['name_pt'];
		elseif ($field == 'name_en') return $data['name_en'];
		elseif ($field == 'alias_pt') return $data['alias_pt'];
		elseif ($field == 'alias_en') return $data['alias_en'];
	}
	function viewDepartmentEdit2($field, $id)
	{
		$query = mysqli_query($this->con, "SELECT * FROM t_department WHERE id='$id'") or die("" . mysql_error());
		$data = mysqli_fetch_array($query);
		if ($field == 'hashed') return $data['hashed'];
		elseif ($field == 'name_pt') return $data['name_pt'];
		elseif ($field == 'name_en') return $data['name_en'];
		elseif ($field == 'alias_pt') return $data['alias_pt'];
		elseif ($field == 'alias_en') return $data['alias_en'];
	}
	function inputDepartment($id, $name_pt, $alias_pt, $name_en, $alias_en, $hashed)
	{
		mysqli_query($this->con, "INSERT INTO t_department(id,name_pt,alias_pt,name_en,alias_en,hashed)
		    VALUES ('$id','$name_pt','$alias_pt','$name_en','$alias_en','$hashed')") or die("" . mysql_error());
	}
	function updateDepartment($hashed, $name_pt, $alias_pt, $name_en, $alias_en)
	{
		mysqli_query($this->con, "UPDATE t_department SET name_pt='$name_pt',alias_pt='$alias_pt',name_en='$name_en',alias_en='$alias_en' WHERE hashed='$hashed'") or die("" . mysql_error());
	}
}
//DepAbout
class DepAbout
{
	function __construct()
	{
		include_once dirname(__FILE__) . '/DbConnect.php';
		$db = new DbConnect();
		$this->con = $db->connect();
	}
	function inputDepAbout($department_id)
	{
		mysqli_query($this->con, "INSERT INTO t_department_about(department_id)
		    VALUES ('$department_id')") or die("" . mysqli_error());
	}
	function viewDepAboutEdit($field, $depid)
	{
		$query = mysqli_query($this->con, "SELECT * FROM t_department_about WHERE department_id='$depid'") or die("" . mysql_error());
		$data = mysqli_fetch_array($query);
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
	function updateDepAbout($id, $vision_pt, $mission_pt, $profile_pt, $objcetive_pt, $history_pt, $vision_en, $mission_en, $profile_en, $objcetive_en, $history_en)
	{
		mysqli_query($this->con, "UPDATE t_department_about SET vision_pt='$vision_pt',mission_pt='$mission_pt', profile_pt='$profile_pt',objcetive_pt='$objcetive_pt',history_pt='$history_pt', vision_en='$vision_en',mission_en='$mission_en',profile_en='$profile_en',objcetive_en='$objcetive_en',history_en='$history_en' WHERE id='$id'") or die("" . mysql_error());
	}
	function updateDepAboutImage($id, $image)
	{
		mysqli_query($this->con, "UPDATE t_department_about SET image='$image' WHERE id='$id'") or die("" . mysql_error());
	}
}
//DepContact
class DepContact
{
	function __construct()
	{
		include_once dirname(__FILE__) . '/DbConnect.php';
		$db = new DbConnect();
		$this->con = $db->connect();
	}
	function inputDepContact($department_id)
	{
		mysqli_query($this->con, "INSERT INTO t_department_contact(department_id)
		    VALUES ('$department_id')") or die("" . mysql_error());
	}
	function viewDepContactEdit($field, $depid)
	{
		$query = mysqli_query($this->con, "SELECT * FROM t_department_contact WHERE department_id='$depid'") or die("" . mysql_error());
		$data = mysqli_fetch_array($query);
		if ($field == 'id') return $data['id'];
		elseif ($field == 'email') return $data['email'];
		elseif ($field == 'phone') return $data['phone'];
		elseif ($field == 'address') return $data['address'];
	}
	function updateDepContact($id, $email, $phone, $address)
	{
		mysqli_query($this->con, "UPDATE t_department_contact SET email='$email',phone='$phone',address='$address' WHERE id='$id'") or die("" . mysql_error());
	}
}
//DepStructure
class DepStructure
{
	function __construct()
	{
		include_once dirname(__FILE__) . '/DbConnect.php';
		$db = new DbConnect();
		$this->con = $db->connect();
	}
	function inputDepStructure($department_id)
	{
		mysqli_query($this->con, "INSERT INTO t_department_structure(department_id)
		    VALUES ('$department_id')") or die("" . mysql_error());
	}
	function viewDepStructureEdit($field, $depid)
	{
		$query = mysqli_query($this->con, "SELECT * FROM t_department_structure WHERE department_id='$depid'") or die("" . mysql_error());
		$data = mysqli_fetch_array($query);
		if ($field == 'id') return $data['id'];
		elseif ($field == 'file') return $data['file'];
	}
	function updateDepStructureFile($id, $file)
	{
		mysqli_query($this->con, "UPDATE t_department_structure SET file='$file' WHERE id='$id'") or die("" . mysql_error());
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

//Staff
class Staff
{
	function __construct()
	{
		include_once dirname(__FILE__) . '/DbConnect.php';
		$db = new DbConnect();
		$this->con = $db->connect();
	}
	function viewStaffLast()
	{
		$query = mysqli_query($this->con, "SELECT max(id) as lastid FROM t_staff");
		while ($row = mysqli_fetch_array($query))
			$data[] = $row;
		return $data;
	}
	function viewStaff()
	{
		$query = mysqli_query($this->con, "SELECT * FROM t_staff ORDER BY name ASC");
		while ($row = mysqli_fetch_array($query))
			$data[] = $row;
		return $data;
	}
	function viewStaffPosLec($adminid)
	{
		$query = mysqli_query($this->con, "SELECT a.hashed,a.name,a.sex,b.position_id,c.department_id FROM t_staff a, t_staff_position b, t_staff_dep c WHERE a.id=b.staff_id AND a.id=c.staff_id AND NOT b.position_id='$adminid' ORDER BY c.department_id ASC");
		while ($row = mysqli_fetch_array($query))
			$data[] = $row;
		return $data;
	}
	function viewStaffPosAdm($adminid)
	{
		$query = mysqli_query($this->con, "SELECT a.name,a.sex,a.hashed,b.position_id FROM t_staff a, t_staff_position b WHERE a.id=b.staff_id AND b.position_id='$adminid' ORDER BY a.name ASC");
		while ($row = mysqli_fetch_array($query))
			$data[] = $row;
		return $data;
	}
	function viewStaffEdit($field, $hashed)
	{
		$query = mysqli_query($this->con, "SELECT * FROM t_staff WHERE hashed='$hashed'") or die("" . mysqli_error());
		$data = mysqli_fetch_array($query);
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
		elseif ($field == 'is_active') return $data['is_active'];
	}
	function inputStaff($id, $munid, $name, $name_seo, $sex, $pob, $dob, $email, $phone, $address, $image, $hashed)
	{
		mysqli_query($this->con, "INSERT INTO t_staff(id,municipality_id,name,name_seo,sex,pob,dob,email,phone,address,image,hashed)
		VALUES ('$id','$munid','$name','$name_seo','$sex','$pob','$dob','$email','$phone','$address','$image','$hashed')") or die("" . mysqli_error());
	}
	function updateStaff($hashed, $munid, $name, $name_seo, $sex, $pob, $dob, $email, $phone, $address, $image)
	{
		mysqli_query($this->con, "UPDATE t_staff SET municipality_id='$munid',name='$name',name_seo='$name_seo',sex='$sex',pob='$pob',dob='$dob',email='$email',phone='$phone',address='$address',image='$image' WHERE hashed='$hashed'") or die("" . mysql_error());
	}
	function enableStaff($hashed)
	{
		mysqli_query($this->con, "UPDATE t_staff SET is_active=True WHERE hashed='$hashed'") or die("" . mysql_error());
	}
	function disableStaff($hashed)
	{
		mysqli_query($this->con, "UPDATE t_staff SET is_active=False WHERE hashed='$hashed'") or die("" . mysql_error());
	}
	function updateStaffImage($id, $image)
	{
		mysqli_query($this->con, "UPDATE t_staff SET image='$image' WHERE id='$id'") or die("" . mysql_error());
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

//StaffDep
class StaffDep
{
	function __construct()
	{
		include_once dirname(__FILE__) . '/DbConnect.php';
		$db = new DbConnect();
		$this->con = $db->connect();
	}
	function inputStaffDep($staffid)
	{
		mysqli_query($this->con, "INSERT INTO t_staff_dep(staff_id)
		    VALUES ('$staffid')") or die("" . mysql_error());
	}
	function viewStaffDepEdit($field, $staffid)
	{
		$query = mysqli_query($this->con, "SELECT * FROM t_staff_dep WHERE staff_id='$staffid'") or die("" . mysql_error());
		$data = mysqli_fetch_array($query);
		if ($field == 'id') return $data['id'];
		elseif ($field == 'dep_id') return $data['department_id'];
	}
	function updateStaffDep($id, $depid)
	{
		mysqli_query($this->con, "UPDATE t_staff_dep SET department_id='$depid' WHERE id='$id'") or die("" . mysql_error());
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
	function inputStaffGrade($staffid)
	{
		mysqli_query($this->con, "INSERT INTO t_staff_grade(staff_id)
		    VALUES ('$staffid')") or die("" . mysql_error());
	}
	function viewStaffGradeEdit($field, $staffid)
	{
		$query = mysqli_query($this->con, "SELECT * FROM t_staff_grade WHERE staff_id='$staffid'") or die("" . mysql_error());
		$data = mysqli_fetch_array($query);
		if ($field == 'id') return $data['id'];
		elseif ($field == 'grade_id') return $data['grade_id'];
	}
	function updateStaffGrade($id, $gradeid)
	{
		mysqli_query($this->con, "UPDATE t_staff_grade SET grade_id='$gradeid' WHERE id='$id'") or die("" . mysql_error());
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
	function viewAcademicLevel()
	{
		$query = mysqli_query($this->con, "SELECT * FROM t_academic_level ORDER BY id ASC") or die("" . mysql_error());
		while ($row = mysqli_fetch_array($query))
			$data[] = $row;
		return $data;
	}
	function viewAcademicLevelEdit($field, $id)
	{
		$query = mysqli_query($this->con, "SELECT * FROM t_academic_level WHERE id='$id'") or die("" . mysql_error());
		$data = mysqli_fetch_array($query);
		if ($field == 'name_pt') return $data['name_pt'];
		elseif ($field == 'name_en') return $data['name_en'];
	}
}

//StaffAca
class StaffAca
{
	function __construct()
	{
		include_once dirname(__FILE__) . '/DbConnect.php';
		$db = new DbConnect();
		$this->con = $db->connect();
	}
	function viewStaffAcaLast()
	{
		$query = mysqli_query($this->con, "SELECT max(id) as lastid FROM t_staff_academic");
		while ($row = mysqli_fetch_array($query))
			$data[] = $row;
		return $data;
	}
	function viewStaffAca($staffid)
	{
		$query = mysqli_query($this->con, "SELECT * FROM t_staff_academic WHERE staff_id='$staffid' ORDER BY level_id ASC") or die("" . mysql_error());
		while ($row = mysqli_fetch_array($query))
			$data[] = $row;
		return $data;
	}
	function viewStaffAcaEdit($field, $id)
	{
		$query = mysqli_query($this->con, "SELECT * FROM t_staff_academic WHERE id='$id'") or die("" . mysql_error());
		$data = mysqli_fetch_array($query);
		if ($field == 'staff_id') return $data['staff_id'];
		elseif ($field == 'level_id') return $data['level_id'];
		elseif ($field == 'university') return $data['university'];
		elseif ($field == 'start_date') return $data['start_date'];
		elseif ($field == 'end_date') return $data['end_date'];
		elseif ($field == 'area') return $data['area'];
		elseif ($field == 'hashed') return $data['hashed'];
	}
	function inputStaffAca($id, $staffid, $levelid, $university, $startdate, $enddate, $area, $hashed)
	{
		mysqli_query($this->con, "INSERT INTO t_staff_academic(id,staff_id,level_id,university,start_date,end_date,area,hashed)
		    VALUES ('$id','$staffid','$levelid','$university','$startdate','$enddate','$area','$hashed')") or die("" . mysql_error());
	}
	function updateStaffAca($hashed, $levelid, $university, $startdate, $enddate, $area)
	{
		mysqli_query($this->con, "UPDATE t_staff_academic SET level_id='$levelid',university='$university',start_date='$startdate',end_date='$enddate',area='$area' WHERE hashed='$hashed'") or die("" . mysql_error());
	}
	function deleteStaffAca($hashed)
	{
		mysqli_query($this->con, "DELETE FROM t_staff_academic WHERE hashed='$hashed'") or die("" . mysql_error());
	}
}
