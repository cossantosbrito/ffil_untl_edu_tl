<?php
global $con;

//News
class News
{
	function __construct()
	{
		include_once dirname(__FILE__) . '/DbConnect.php';
		$db = new DbConnect();
		$this->con = $db->connect();
	}
	function viewNewsLast()
	{
		$query = mysqli_query($this->con, "SELECT max(id) as lastid FROM t_news");
		while ($row = mysqli_fetch_array($query))
			$data[] = $row;
		return $data;
	}
	function viewNews()
	{
		$query = mysqli_query($this->con, "SELECT * FROM t_news ORDER BY date_posted DESC, id DESC") or die("" . mysql_error());
		while ($row = mysqli_fetch_array($query))
			$data[] = $row;
		return $data;
	}
	function viewNewsEdit($field, $hashed)
	{
		$query = mysqli_query($this->con, "SELECT * FROM t_news WHERE hashed='$hashed'") or die("" . mysqli_error());
		$data = mysqli_fetch_array($query);
		if ($field == 'id') return $data['id'];
		elseif ($field == 'language') return $data['language'];
		elseif ($field == 'catid') return $data['cat_id'];
		elseif ($field == 'title') return $data['title'];
		elseif ($field == 'titleseo') return $data['title_seo'];
		elseif ($field == 'headline') return $data['headline'];
		elseif ($field == 'content') return $data['content'];
		elseif ($field == 'author') return $data['author'];
		elseif ($field == 'dateposted') return $data['date_posted'];
		elseif ($field == 'image') return $data['image'];
		elseif ($field == 'ispublish') return $data['is_publish'];
		elseif ($field == 'isactive') return $data['is_active'];
		elseif ($field == 'userid') return $data['user_id'];
	}
	function inputNews($id, $language, $category, $title, $titleseo, $headline, $content, $author, $dateposted, $image, $userid, $hashed)

	{

		#echo "$content <br>";
		mysqli_query($this->con, "INSERT INTO t_news(id,language,cat_id,title,title_seo,headline,content,author,date_posted,image,user_id,hashed)
		          VALUES ('$id','$language','$category','$title','$titleseo','$headline','$content','$author','$dateposted','$image','$userid','$hashed')") or die("" . mysqli_error());
	}
	function updateNews($hashed, $language, $title, $titleseo, $category, $headline, $content, $author, $dateposted, $image, $userid)
	{
		mysqli_query($this->con, "UPDATE t_news SET language='$language',title='$title',title_seo='$titleseo',cat_id='$category',headline='$headline',content='$content',author='$author',date_posted='$dateposted',image='$image',user_id='$userid' WHERE hashed='$hashed'") or die("" . mysqli_error($this->con));
	}
	function enableNews($hashed)
	{
		mysqli_query($this->con, "UPDATE t_news SET is_active=True WHERE hashed='$hashed'") or die("" . mysql_error());
	}
	function disableNews($hashed)
	{
		mysqli_query($this->con, "UPDATE t_news SET is_active=False WHERE hashed='$hashed'") or die("" . mysql_error());
	}
	function publishNews($hashed)
	{
		mysqli_query($this->con, "UPDATE t_news SET is_publish=True WHERE hashed='$hashed'") or die("" . mysql_error());
	}
	function hitsLegalDoc($hashed, $hits)
	{
		mysqli_query($this->con, "UPDATE t_news SET hits='$hits' WHERE hashed='$hashed'") or die("" . mysql_error());
	}
	function downloadLegalDoc($hashed, $download)
	{
		mysqli_query($this->con, "UPDATE t_news SET download='$download' WHERE hashed='$hashed'") or die("" . mysql_error());
	}
}

//News-Image
class NewsImage
{
	function __construct()
	{
		include_once dirname(__FILE__) . '/DbConnect.php';
		$db = new DbConnect();
		$this->con = $db->connect();
	}
	function viewNewsImageLast()
	{
		$query = mysqli_query($this->con, "SELECT max(id) as lastid FROM t_news_images");
		while ($row = mysqli_fetch_array($query))
			$data[] = $row;
		return $data;
	}
	function viewNewsImage()
	{
		$query = mysqli_query($this->con, "SELECT * FROM t_news_images ORDER BY news_id DESC, id ASC") or die("" . mysql_error());
		while ($row = mysqli_fetch_array($query))
			$data[] = $row;
		return $data;
	}
	function viewNewsImage2($newsid)
	{
		$query = mysqli_query($this->con, "SELECT * FROM t_news_images WHERE news_id='$newsid' ORDER BY id ASC") or die("" . mysql_error());
		while ($row = mysqli_fetch_array($query))
			$data[] = $row;
		return $data;
	}
	function viewNewsImageEdit($field, $hashed)
	{
		$query = mysqli_query($this->con, "SELECT * FROM t_news_images WHERE hashed='$hashed'") or die("" . mysql_error());
		$data = mysqli_fetch_array($query);
		if ($field == 'id') return $data['id'];
		elseif ($field == 'newsid') return $data['news_id'];
		elseif ($field == 'description') return $data['description'];
		elseif ($field == 'filepath') return $data['file_path'];
		elseif ($field == 'file') return $data['file'];
		elseif ($field == 'userid') return $data['user_id'];
	}
	function inputNewsImage($id, $newsid, $description, $filepath, $file, $filetype, $dtime, $userid, $hashed)
	{
		mysqli_query($this->con, "INSERT INTO t_news_images(id,news_id,description,file_path,file,file_type,dtime,user_id,hashed)
		          VALUES ('$id','$newsid','$description','$filepath','$file','$filetype','$dtime','$userid','$hashed')") or die("" . mysql_error());
	}
	function updateNewsImage($hashed, $description, $filepath, $file, $filetype, $dtime, $userid)
	{
		mysqli_query($this->con, "UPDATE t_news_images SET description='$description',file_path='$filepath',file='$file',file_type='$filetype',dtime='$dtime', user_id='$userid' WHERE hashed='$hashed'") or die("" . mysql_error());
	}
	function updateNewsImage2($hashed, $description)
	{
		mysqli_query($this->con, "UPDATE t_news_images SET description='$description' WHERE hashed='$hashed'") or die("" . mysql_error());
	}
	function deleteNewsImage($hashed)
	{
		mysqli_query($this->con, "DELETE FROM t_news_images WHERE hashed='$hashed'") or die("" . mysqli_error());
	}
}

//Program
class Program
{
	function __construct()
	{
		include_once dirname(__FILE__) . '/DbConnect.php';
		$db = new DbConnect();
		$this->con = $db->connect();
	}
	function viewProgramLast()
	{
		$query = mysqli_query($this->con, "SELECT max(id) as lastid FROM t_program");
		while ($row = mysqli_fetch_array($query))
			$data[] = $row;
		return $data;
	}

	function viewProgramHome()
	{
		$query = mysqli_query($this->con, "SELECT * FROM t_program ORDER BY date_posted DESC, id DESC limit 3") or die("" . mysql_error());
		while ($row = mysqli_fetch_array($query))
			$data[] = $row;
		return $data;
	}

	function viewProgram()
	{
		$query = mysqli_query($this->con, "SELECT * FROM t_program ORDER BY date_posted DESC, id DESC") or die("" . mysql_error());
		while ($row = mysqli_fetch_array($query))
			$data[] = $row;
		return $data;
	}
	function viewProgramEdit($field, $hashed)
	{
		$query = mysqli_query($this->con, "SELECT * FROM t_program WHERE hashed='$hashed'") or die("" . mysql_error());
		$data = mysqli_fetch_array($query);
		if ($field == 'id') return $data['id'];
		elseif ($field == 'language') return $data['language'];
		elseif ($field == 'tema') return $data['tema'];
		elseif ($field == 'temaseo') return $data['tema_seo'];
		elseif ($field == 'content') return $data['content'];
		elseif ($field == 'place') return $data['place'];
		elseif ($field == 'startdate') return $data['start_date'];
		elseif ($field == 'enddate') return $data['end_date'];
		elseif ($field == 'dateposted') return $data['date_posted'];
		elseif ($field == 'starttime') return $data['start_time'];
		elseif ($field == 'endtime') return $data['end_time'];
		elseif ($field == 'image') return $data['image'];
		elseif ($field == 'file') return $data['file'];
		elseif ($field == 'ispublish') return $data['is_publish'];
		elseif ($field == 'isactive') return $data['is_active'];
		elseif ($field == 'userid') return $data['user_id'];
	}
	function inputProgram($id, $language, $tema, $temaseo, $content, $place, $startdate, $enddate, $starttime, $endtime, $dateposted, $userid, $hashed)
	{
		mysqli_query($this->con, "INSERT INTO t_program(id,language,tema,tema_seo,content,place,start_date,end_date,start_time,end_time,date_posted,user_id,hashed)
		          VALUES ('$id','$language','$tema','$temaseo','$content','$place','$startdate','$enddate','$starttime','$endtime','$dateposted','$userid','$hashed')") or die("" . mysql_error());
	}
	function updateProgram($hashed, $language, $tema, $temaseo, $content, $place, $startdate, $enddate, $starttime, $endtime, $dateposted, $userid)
	{
		mysqli_query($this->con, "UPDATE t_program SET language='$language',tema='$tema',tema_seo='$temaseo',content='$content',place='$place',start_date='$startdate',end_date='$enddate',start_time='$starttime',end_time='$endtime',date_posted='$dateposted',user_id='$userid' WHERE hashed='$hashed'") or die("" . mysql_error());
	}
	function updateProgramImage($hashed, $image)
	{
		mysqli_query($this->con, "UPDATE t_program SET image='$image' WHERE hashed='$hashed'") or die("" . mysql_error());
	}
	function updateProgramFile($hashed, $file)
	{
		mysqli_query($this->con, "UPDATE t_program SET file='$file' WHERE hashed='$hashed'") or die("" . mysql_error());
	}
	function enableProgram($hashed)
	{
		mysqli_query($this->con, "UPDATE t_program SET is_active=True WHERE hashed='$hashed'") or die("" . mysql_error());
	}
	function disableProgram($hashed)
	{
		mysqli_query($this->con, "UPDATE t_program SET is_active=False WHERE hashed='$hashed'") or die("" . mysql_error());
	}
	function publishProgram($hashed)
	{
		mysqli_query($this->con, "UPDATE t_program SET is_publish=True WHERE hashed='$hashed'") or die("" . mysql_error());
	}
	function viewProgramCount($field)
	{
		$query = mysqli_query($this->con, "SELECT count(*) as total FROM t_program WHERE is_active=True") or die("" . mysql_error());
		$data = mysqli_fetch_array($query);
		if ($field == 'total') return $data['total'];
	}
}

//Announce
class Announce
{
	function __construct()
	{
		include_once dirname(__FILE__) . '/DbConnect.php';
		$db = new DbConnect();
		$this->con = $db->connect();
	}
	function viewAnnounceLast()
	{
		$query = mysqli_query($this->con, "SELECT max(id) as lastid FROM t_announce");
		while ($row = mysqli_fetch_array($query))
			$data[] = $row;
		return $data;
	}
	function viewAnnounce()
	{
		$query = mysqli_query($this->con, "SELECT * FROM t_announce ORDER BY date_posted DESC, id DESC") or die("" . mysql_error());
		while ($row = mysqli_fetch_array($query))
			$data[] = $row;
		return $data;
	}
	function viewAnnounceEdit($field, $hashed)
	{
		$query = mysqli_query($this->con, "SELECT * FROM t_announce WHERE hashed='$hashed'") or die("" . mysql_error());
		$data = mysqli_fetch_array($query);
		if ($field == 'id') return $data['id'];
		elseif ($field == 'language') return $data['language'];
		elseif ($field == 'title') return $data['title'];
		elseif ($field == 'titleseo') return $data['title_seo'];
		elseif ($field == 'content') return $data['content'];
		elseif ($field == 'dateposted') return $data['date_posted'];
		elseif ($field == 'file') return $data['file'];
		elseif ($field == 'ispublish') return $data['is_publish'];
		elseif ($field == 'isactive') return $data['is_active'];
		elseif ($field == 'userid') return $data['user_id'];
	}
	function inputAnnounce($id, $language, $title, $titleseo, $content, $dateposted, $file, $userid, $hashed)
	{
		mysqli_query($this->con, "INSERT INTO t_announce(id,language,title,title_seo,content,date_posted,file,user_id,hashed)
		          VALUES ('$id','$language','$title','$titleseo','$content','$dateposted','$file','$userid','$hashed')") or die("" . mysql_error());
	}
	function updateAnnounce($hashed, $language, $title, $titleseo, $content, $dateposted, $file, $userid)
	{
		mysqli_query($this->con, "UPDATE t_announce SET language='$language',title='$title',title_seo='$titleseo',content='$content',date_posted='$dateposted',file='$file',user_id='$userid' WHERE hashed='$hashed'") or die("" . mysql_error());
	}
	function enableAnnounce($hashed)
	{
		mysqli_query($this->con, "UPDATE t_announce SET is_active=True WHERE hashed='$hashed'") or die("" . mysql_error());
	}
	function disableAnnounce($hashed)
	{
		mysqli_query($this->con, "UPDATE t_announce SET is_active=False WHERE hashed='$hashed'") or die("" . mysql_error());
	}
	function publishAnnounce($hashed)
	{
		mysqli_query($this->con, "UPDATE t_announce SET is_publish=True WHERE hashed='$hashed'") or die("" . mysql_error());
	}
	function viewAnnounceCount($field)
	{
		$query = mysqli_query($this->con, "SELECT count(*) as total FROM t_announce WHERE is_active=True") or die("" . mysql_error());
		$data = mysqli_fetch_array($query);
		if ($field == 'total') return $data['total'];
	}
}

//Testimony
class Testimony
{
	function __construct()
	{
		include_once dirname(__FILE__) . '/DbConnect.php';
		$db = new DbConnect();
		$this->con = $db->connect();
	}
	function viewTestimonyLast()
	{
		$query = mysqli_query($this->con, "SELECT max(id) as lastid FROM t_testimony");
		while ($row = mysqli_fetch_array($query))
			$data[] = $row;
		return $data;
	}
	function viewTestimony()
	{
		$query = mysqli_query($this->con, "SELECT * FROM t_testimony") or die("" . mysql_error());
		while ($row = mysqli_fetch_array($query))
			$data[] = $row;
		return $data;
	}
	function viewTestimonyEdit($field, $hashed)
	{
		$query = mysqli_query($this->con, "SELECT * FROM t_testimony WHERE hashed='$hashed'") or die("" . mysql_error());
		$data = mysqli_fetch_array($query);
		if ($field == 'id') return $data['id'];
		elseif ($field == 'name') return $data['name'];
		elseif ($field == 'positionpt') return $data['position_pt'];
		elseif ($field == 'contentpt') return $data['content_pt'];
		elseif ($field == 'positionen') return $data['position_en'];
		elseif ($field == 'contenten') return $data['content_en'];
		elseif ($field == 'isactive') return $data['is_active'];
	}
	function inputTestimony($id, $name, $positionpt, $contentpt, $positionen, $contenten, $hashed)
	{
		mysqli_query($this->con, "INSERT INTO t_testimony(id,name,position_pt,content_pt,position_en,content_en,hashed)
		  VALUES ('$id','$name','$positionpt','$contentpt','$positionen','$contenten','$hashed')") or die("" . mysql_error());
	}
	function updateTestimony($hashed, $name, $positionpt, $contentpt, $positionen, $contenten)
	{
		mysqli_query($this->con, "UPDATE t_testimony SET name='$name',position_pt='$positionpt',content_pt='$contentpt',position_en='$positionen',content_en='$contenten' WHERE hashed='$hashed'") or die("" . mysql_error());
	}
	function enableTestimony($hashed)
	{
		mysqli_query($this->con, "UPDATE t_testimony SET is_active=True WHERE hashed='$hashed'") or die("" . mysql_error());
	}
	function disableTestimony($hashed)
	{
		mysqli_query($this->con, "UPDATE t_testimony SET is_active=False WHERE hashed='$hashed'") or die("" . mysql_error());
	}
}

//Student
class Student
{
	function __construct()
	{
		include_once dirname(__FILE__) . '/DbConnect.php';
		$db = new DbConnect();
		$this->con = $db->connect();
	}
	function viewStudentLast()
	{
		$query = mysqli_query($this->con, "SELECT max(id) as lastid FROM t_student");
		while ($row = mysqli_fetch_array($query))
			$data[] = $row;
		return $data;
	}
	function viewStudent()
	{
		$query = mysqli_query($this->con, "SELECT * FROM t_student ORDER BY period DESC") or die("" . mysql_error());
		while ($row = mysqli_fetch_array($query))
			$data[] = $row;
		return $data;
	}
	function viewStudentEdit($field, $hashed)
	{
		$query = mysqli_query($this->con, "SELECT * FROM t_student WHERE hashed='$hashed'") or die("" . mysqli_error());
		$data = mysqli_fetch_array($query);
		if ($field == 'id') return $data['id'];
		elseif ($field == 'depid') return $data['department_id'];
		elseif ($field == 'period') return $data['period'];
		elseif ($field == 'total') return $data['total'];
		elseif ($field == 'male') return $data['male'];
		elseif ($field == 'female') return $data['female'];
		elseif ($field == 'userid') return $data['user_id'];
	}
	function inputStudent($id, $depid, $period, $total, $male, $female, $datetime, $userid, $hashed)
	{
		mysqli_query($this->con, "INSERT INTO t_student(id,department_id,period,total,male,female,datetime,user_id,hashed)
		          VALUES ('$id','$depid','$period','$total','$male','$female','$datetime','$userid','$hashed')") or die("" . mysql_error());
	}
	function updateStudent($hashed, $depid, $period, $total, $male, $female, $datetime, $userid)
	{
		mysqli_query($this->con, "UPDATE t_student SET department_id='$depid',period='$period',total='$total',male='$male',female='$female',datetime='$datetime',user_id='$userid' WHERE hashed='$hashed'") or die("" . mysql_error());
	}
	function deleteStudent($hashed)
	{
		mysqli_query($this->con, "DELETE FROM t_student WHERE hashed='$hashed'") or die("" . mysql_error());
	}
	function viewStudentSum($field)
	{
		$query = mysqli_query($this->con, "SELECT sum(total) as total, sum(male) as totmale, SUM(female) as totfemale FROM t_student") or die("" . mysql_error());
		$data = mysqli_fetch_array($query);
		if ($field == 'total') return $data['total'];
		elseif ($field == 'totmale') return $data['totmale'];
		elseif ($field == 'totfemale') return $data['totfemale'];
	}
}

//Infras
class Infras
{
	function __construct()
	{
		include_once dirname(__FILE__) . '/DbConnect.php';
		$db = new DbConnect();
		$this->con = $db->connect();
	}
	function viewInfrasLast()
	{
		$query = mysqli_query($this->con, "SELECT max(id) as lastid FROM t_infras");
		while ($row = mysqli_fetch_array($query))
			$data[] = $row;
		return $data;
	}
	function viewInfras()
	{
		$query = mysqli_query($this->con, "SELECT * FROM t_infras") or die("" . mysql_error());
		while ($row = mysqli_fetch_array($query))
			$data[] = $row;
		return $data;
	}
	function viewInfrasEdit($field, $hashed)
	{
		$query = mysqli_query($this->con, "SELECT * FROM t_infras WHERE hashed='$hashed'") or die("" . mysqli_error());
		$data = mysqli_fetch_array($query);
		if ($field == 'id') return $data['id'];
		elseif ($field == 'description_pt') return $data['description_pt'];
		elseif ($field == 'description_en') return $data['description_en'];
		elseif ($field == 'image') return $data['image'];
		elseif ($field == 'isactive') return $data['is_active'];
		elseif ($field == 'ispublish') return $data['is_publish'];
		elseif ($field == 'datetime') return $data['datetime'];
		elseif ($field == 'userid') return $data['user_id'];
	}
	function inputInfras($id, $description_pt, $description_enx, $imagex, $datetimex, $userid, $hashedx)
	{
		mysqli_query($this->con, "INSERT INTO t_infras(id,description_pt,description_en,image,datetime,user_id,hashed)
		          VALUES ('$id','$description_pt','$description_enx','$imagex','$datetimex','$userid','$hashedx')") or die("" . mysqli_error());
	}
	function updateInfras($hashed, $description_pt, $description_en, $image, $datetime, $userid)
	{
		mysqli_query($this->con, "UPDATE t_infras SET description_pt='$description_pt',description_en='$description_en',image='$image',datetime='$datetime',user_id='$userid' WHERE hashed='$hashed'") or die("" . mysqli_error());
	}
	function deleteInfras($hashed)
	{
		mysqli_query($this->con, "DELETE FROM t_infras WHERE hashed='$hashed'") or die("" . mysqli_error());
	}
}

//Legaldoc
class Legaldoc
{
	function __construct()
	{
		include_once dirname(__FILE__) . '/DbConnect.php';
		$db = new DbConnect();
		$this->con = $db->connect();
	}
	function viewLegaldocLast()
	{
		$query = mysqli_query($this->con, "SELECT max(id) as lastid FROM t_legaldoc");
		while ($row = mysqli_fetch_array($query))
			$data[] = $row;
		return $data;
	}
	function viewLegaldoc()
	{
		$query = mysqli_query($this->con, "SELECT * FROM t_legaldoc") or die("" . mysqli_error());
		while ($row = mysqli_fetch_array($query))
			$data[] = $row;
		return $data;
	}
	function viewLegaldocEdit($field, $hashed)
	{
		$query = mysqli_query($this->con, "SELECT * FROM t_legaldoc WHERE hashed='$hashed'") or die("" . mysqli_error());
		$data = mysqli_fetch_array($query);
		if ($field == 'id') return $data['id'];
		elseif ($field == 'title') return $data['title'];
		elseif ($field == 'content') return $data['content'];
		elseif ($field == 'file') return $data['file'];
		elseif ($field == 'isactive') return $data['is_active'];
		elseif ($field == 'ispublish') return $data['is_publish'];
		elseif ($field == 'hits') return $data['hits'];
		elseif ($field == 'download') return $data['download'];
		elseif ($field == 'datetime') return $data['datetime'];
		elseif ($field == 'userid') return $data['user_id'];
	}
	function inputLegaldoc($id, $title, $titleseo, $content, $file, $datetime, $userid, $hashed)
	{
		mysqli_query($this->con, "INSERT INTO t_legaldoc(id,title,title_seo,content,file,datetime,user_id,hashed)
		          VALUES ('$id','$title','$titleseo','$content','$file','$datetime','$userid','$hashed')") or die("" . mysqli_error());
	}
	function updateLegaldoc($hashed, $title, $titleseo, $content, $file, $datetime, $userid)
	{
		mysqli_query($this->con, "UPDATE t_legaldoc SET title='$title',title_seo='$titleseo',content='$content',file='$file',datetime='$datetime',user_id='$userid' WHERE hashed='$hashed'") or die("" . mysqli_error());
	}
	function enableLegaldoc($hashed)
	{
		mysqli_query($this->con, "UPDATE t_legaldoc SET is_active=True WHERE hashed='$hashed'") or die("" . mysqli_error());
	}
	function disableLegaldoc($hashed)
	{
		mysqli_query($this->con, "UPDATE t_legaldoc SET is_active=False WHERE hashed='$hashed'") or die("" . mysqli_error());
	}
	function publishLegaldoc($hashed)
	{
		mysqli_query($this->con, "UPDATE t_legaldoc SET is_publish=True WHERE hashed='$hashed'") or die("" . mysqli_error());
	}
}

//AcademicCal
class AcademicCal
{
	function __construct()
	{
		include_once dirname(__FILE__) . '/DbConnect.php';
		$db = new DbConnect();
		$this->con = $db->connect();
	}
	function viewAcademicCalLast()
	{
		$query = mysqli_query($this->con, "SELECT max(id) as lastid FROM t_academiccal");
		while ($row = mysqli_fetch_array($query))
			$data[] = $row;
		return $data;
	}
	function viewAcademicCal()
	{
		$query = mysqli_query($this->con, "SELECT * FROM t_academiccal") or die("" . mysqli_error());
		while ($row = mysqli_fetch_array($query))
			$data[] = $row;
		return $data;
	}
	function viewAcademicCalEdit($field, $hashed)
	{
		$query = mysqli_query($this->con, "SELECT * FROM t_academiccal WHERE hashed='$hashed'") or die("" . mysqli_error());
		$data = mysqli_fetch_array($query);
		if ($field == 'id') return $data['id'];
		elseif ($field == 'title') return $data['title'];
		elseif ($field == 'titleseo') return $data['title_seo'];
		elseif ($field == 'file') return $data['file'];
		elseif ($field == 'isactive') return $data['is_active'];
		elseif ($field == 'dtime') return $data['dtime'];
		elseif ($field == 'userid') return $data['user_id'];
	}
	function inputAcademicCal($id, $title, $titleseo, $file, $dtime, $userid, $hashed)
	{
		mysqli_query($this->con, "INSERT INTO t_academiccal(id,title,title_seo,file,dtime,user_id,hashed)
		          VALUES ('$id','$title','$titleseo','$file','$dtime','$userid','$hashed')") or die("" . mysqli_error());
	}
	function updateAcademicCal($hashed, $title, $titleseo, $file, $dtime, $userid)
	{
		mysqli_query($this->con, "UPDATE t_academiccal SET title='$title',title_seo='$titleseo',file='$file',dtime='$dtime',user_id='$userid' WHERE hashed='$hashed'") or die("" . mysqli_error());
	}
	function enableAcademicCal($hashed)
	{
		mysqli_query($this->con, "UPDATE t_academiccal SET is_active=True WHERE hashed='$hashed'") or die("" . mysqli_error());
	}
	function disableAcademicCal($hashed)
	{
		mysqli_query($this->con, "UPDATE t_academiccal SET is_active=False WHERE hashed<>'$hashed'") or die("" . mysqli_error());
	}
}

//Banner
class Banner
{
	function __construct()
	{
		include_once dirname(__FILE__) . '/DbConnect.php';
		$db = new DbConnect();
		$this->con = $db->connect();
	}
	function viewBannerLast()
	{
		$query = mysqli_query($this->con, "SELECT max(id) as lastid FROM t_banner");
		while ($row = mysqli_fetch_array($query))
			$data[] = $row;
		return $data;
	}
	function viewBanner()
	{
		$query = mysqli_query($this->con, "SELECT * FROM t_banner") or die("" . mysqli_error());
		while ($row = mysqli_fetch_array($query))
			$data[] = $row;
		return $data;
	}
	function viewBannerEdit($field, $id)
	{
		$query = mysqli_query($this->con, "SELECT * FROM t_banner WHERE id='$id'") or die("" . mysqli_error());
		$data = mysqli_fetch_array($query);
		if ($field == 'image') return $data['image'];
		elseif ($field == 'isactive') return $data['is_active'];
	}
	function inputBanner($id, $image)
	{
		mysqli_query($this->con, "INSERT INTO t_banner(id,image)
		          VALUES ('$id','$image')") or die("" . mysqli_error());
	}
	function enableBanner($id)
	{
		mysqli_query($this->con, "UPDATE t_banner SET is_active=True WHERE id='$id'") or die("" . mysqli_error());
	}
	function disableBanner($id)
	{
		mysqli_query($this->con, "UPDATE t_banner SET is_active=False WHERE NOT id='$id'") or die("" . mysqli_error());
	}
	function deleteBanner($id)
	{
		mysqli_query($this->con, "DELETE FROM t_banner WHERE id='$id'") or die("" . mysqli_error());
	}
}

//ALumni
class ALumni
{
	function __construct()
	{
		include_once dirname(__FILE__) . '/DbConnect.php';
		$db = new DbConnect();
		$this->con = $db->connect();
	}
	function viewALumniLast($field)
	{
		$query = mysqli_query($this->con, "SELECT id as lastid FROM t_alumni order by id DESC limit 1");
		$data = mysqli_fetch_array($query);
		if ($field == 'lastid') return $data['lastid'];
	}
	function viewALumni()
	{
		$query = mysqli_query($this->con, "SELECT * FROM t_alumni ORDER BY period DESC") or die("" . mysqli_error());
		while ($row = mysqli_fetch_array($query))
			$data[] = $row;
		return $data;
	}
	function viewALumniEdit($field, $hashed)
	{
		$query = mysqli_query($this->con, "SELECT * FROM t_alumni WHERE hashed='$hashed'") or die("" . mysqli_error());
		$data = mysqli_fetch_array($query);
		if ($field == 'id') return $data['id'];
		elseif ($field == 'depid') return $data['department_id'];
		elseif ($field == 'period') return $data['period'];
		elseif ($field == 'total') return $data['total'];
		elseif ($field == 'male') return $data['male'];
		elseif ($field == 'female') return $data['female'];
		elseif ($field == 'userid') return $data['user_id'];
	}
	function inputALumni($id, $depid, $period, $total, $male, $female, $datetime, $userid, $hashed)
	{
		mysqli_query($this->con, "INSERT INTO t_alumni(id,department_id,period,total,male,female,datetime,user_id,hashed)
		          VALUES ('$id','$depid','$period','$total','$male','$female','$datetime','$userid','$hashed')") or die("" . mysqli_error());
	}
	function updateALumni($hashed, $depid, $period, $total, $male, $female, $datetime, $userid)
	{
		mysqli_query($this->con, "UPDATE t_alumni SET department_id='$depid',period='$period',total='$total',male='$male',female='$female',datetime='$datetime',user_id='$userid' WHERE hashed='$hashed'") or die("" . mysqli_error());
	}
	function deleteALumni($hashed)
	{
		mysqli_query($this->con, "DELETE FROM t_alumni WHERE hashed='$hashed'") or die("" . mysqli_error());
	}
	function viewALumniSum($field)
	{
		$query = mysqli_query($this->con, "SELECT sum(total) as total, sum(male) as totmale, SUM(female) as totfemale FROM t_alumni") or die("" . mysqli_error());
		$data = mysqli_fetch_array($query);
		if ($field == 'total') return $data['total'];
		elseif ($field == 'totmale') return $data['totmale'];
		elseif ($field == 'totfemale') return $data['totfemale'];
	}
}

//Cooperation
class Cooperation
{
	function __construct()
	{
		include_once dirname(__FILE__) . '/DbConnect.php';
		$db = new DbConnect();
		$this->con = $db->connect();
	}
	function viewCooperationLast($field)
	{
		$query = mysqli_query($this->con, "SELECT id as lastid FROM t_cooperation order by id DESC limit 1");
		$data = mysqli_fetch_array($query);
		if ($field == 'lastid') return $data['lastid'];
	}
	function viewCooperation()
	{
		$query = mysqli_query($this->con, "SELECT * FROM t_cooperation ORDER BY date_posted DESC, id DESC") or die("" . mysqli_error());
		while ($row = mysqli_fetch_array($query))
			$data[] = $row;
		return $data;
	}
	function viewCooperationEdit($field, $hashed)
	{
		$query = mysqli_query($this->con, "SELECT * FROM t_cooperation WHERE hashed='$hashed'") or die("" . mysqli_error());
		$data = mysqli_fetch_array($query);
		if ($field == 'id') return $data['id'];
		elseif ($field == 'coopwith') return $data['coop_with'];
		elseif ($field == 'cooptype') return $data['coop_type'];
		elseif ($field == 'content') return $data['content'];
		elseif ($field == 'subject') return $data['subject'];
		elseif ($field == 'subjectseo') return $data['subject_seo'];
		elseif ($field == 'startdate') return $data['start_date'];
		elseif ($field == 'enddate') return $data['end_date'];
		elseif ($field == 'dateposted') return $data['date_posted'];
		elseif ($field == 'image') return $data['image'];
		elseif ($field == 'isactive') return $data['is_active'];
		elseif ($field == 'userid') return $data['user_id'];
	}
	function inputCooperation($id, $coopwith, $cooptype,$content, $startdate, $enddate, $dateposted, $userid, $hashed)
	{
		mysqli_query($this->con, "INSERT INTO t_cooperation(id,coop_with,coop_type,content,start_date,end_date,date_posted,user_id,hashed)
		          VALUES ('$id','$coopwith','$cooptype','$content','$startdate','$enddate','$dateposted','$userid','$hashed')") or die("" . mysqli_error());
	}
	function updateCooperation($hashed, $coopwith, $cooptype,$content, $startdate, $enddate, $dateposted, $userid)
	{
		mysqli_query($this->con, "UPDATE t_cooperation SET coop_with='$coopwith',coop_type='$cooptype',content='$content', start_date='$startdate',end_date='$enddate',date_posted='$dateposted',user_id='$userid' WHERE hashed='$hashed'") or die("" . mysqli_error());
	}
	function updateCooperationImage($hashed, $image)
	{
		mysqli_query($this->con, "UPDATE t_cooperation SET image='$image' WHERE hashed='$hashed'") or die("" . mysqli_error());
	}
	function enableCooperation($hashed)
	{
		mysqli_query($this->con, "UPDATE t_cooperation SET is_active=True WHERE hashed='$hashed'") or die("" . mysqli_error());
	}
	function disableCooperation($hashed)
	{
		mysqli_query($this->con, "UPDATE t_cooperation SET is_active=False WHERE hashed='$hashed'") or die("" . mysqli_error());
	}
}

//Publication
class Publication
{
	function __construct()
	{
		include_once dirname(__FILE__) . '/DbConnect.php';
		$db = new DbConnect();
		$this->con = $db->connect();
	}
	function viewPublicationLast($field)
	{
		$query = mysqli_query($this->con, "SELECT id as lastid FROM t_publication order by id DESC limit 1");
		$data = mysqli_fetch_array($query);
		if ($field == 'lastid') return $data['lastid'];
	}
	function viewPublication()
	{
		$query = mysqli_query($this->con, "SELECT * FROM t_publication ORDER BY publish_year DESC, id DESC") or die("" . mysqli_error());
		while ($row = mysqli_fetch_array($query))
			$data[] = $row;
		return $data;
	}
	function viewPublicationEdit($field, $hashed)
	{
		$query = mysqli_query($this->con, "SELECT * FROM t_publication WHERE hashed='$hashed'") or die("" . mysqli_error());
		$data = mysqli_fetch_array($query);
		if ($field == 'id') return $data['id'];
		elseif ($field == 'title') return $data['title'];
		elseif ($field == 'publication_type') return $data['publication_type'];
	  elseif ($field == 'abstract') return $data['abstract'];
	  elseif ($field == 'publish_year') return $data['publish_year'];
	  elseif ($field == 'publish_place') return $data['publish_place'];
	  elseif ($field == 'author1') return $data['author1'];
	  elseif ($field == 'author2') return $data['author2'];
	  elseif ($field == 'author3') return $data['author3'];
	  elseif ($field == 'author4') return $data['author4'];
	  elseif ($field == 'isbn') return $data['isbn'];
	  elseif ($field == 'link') return $data['link'];
	  elseif ($field == 'file') return $data['file'];
	  elseif ($field == 'isactive') return $data['is_active'];
	  elseif ($field == 'ispublish') return $data['is_publish'];
	  elseif ($field == 'userid') return $data['user_id'];
	}
	function inputPublication($lastid,$pubtype,$title,$titleseo,$abstract,$place,$year,$author1,$author2,$author3,$author4,$isbn,$link,$file,$userid,$hashed)
	{
		mysqli_query($this->con, "INSERT INTO t_publication(id,publication_type,title,title_seo,abstract,publish_place,publish_year,author1,author2,author3,author4,isbn,link,file,user_id,hashed)
		          VALUES ('$lastid','$pubtype','$title','$titleseo','$abstract','$place','$year','$author1','$author2','$author3','$author4','$isbn','$link','$file','$userid','$hashed')") or die("" . mysqli_error());
	}
	function updatePublication($pubtype,$title,$titleseo,$abstract,$place,$year,$author1,$author2,$author3,$author4,$isbn,$link,$userid,$hashed)
	{
		mysqli_query($this->con, "UPDATE t_publication SET publication_type='$pubtype',title='$title',title_seo='$titleseo',publish_place='$place',publish_year='$year',author1='$author1',author2='$author2',author3='$author3',author4='$author4',isbn='$isbn',link='$link',user_id='$userid' WHERE hashed='$hashed'") or die("" . mysqli_error());
	}
	function updatePublicationFile($hashed, $file)
	{
		mysqli_query($this->con, "UPDATE t_publication SET file='$file' WHERE hashed='$hashed'") or die("" . mysql_error());
	}
	function enablePublication($hashed)
	{
		mysqli_query($this->con, "UPDATE t_publication SET is_active=1 WHERE hashed='$hashed'") or die("" . mysqli_error());
	}
	function disablePublication($hashed)
	{
		mysqli_query($this->con, "UPDATE t_publication SET is_active=0 WHERE hashed='$hashed'") or die("" . mysqli_error());
	}
	function publishPublication($hashed)
	{
		mysqli_query($this->con, "UPDATE t_publication SET is_publish=1 WHERE hashed='$hashed'") or die("" . mysql_error());
	}
}

//Projects Research
class Projects
{
	function __construct()
	{
		include_once dirname(__FILE__) . '/DbConnect.php';
		$db = new DbConnect();
		$this->con = $db->connect();
	}
	function viewProjectsLast($field)
	{
		$query = mysqli_query($this->con, "SELECT id as lastid FROM t_projects_research order by id DESC limit 1");
		$data = mysqli_fetch_array($query);
		if ($field == 'lastid') return $data['lastid'];
	}
	function viewProjects()
	{
		$query = mysqli_query($this->con, "SELECT * FROM t_projects_research ORDER BY id DESC") or die("" . mysqli_error());
		while ($row = mysqli_fetch_array($query))
			$data[] = $row;
		return $data;
	}
	function viewProjectsEdit($field, $hashed)
	{
		$query = mysqli_query($this->con, "SELECT * FROM t_projects_research WHERE hashed='$hashed'") or die("" . mysqli_error());
		$data = mysqli_fetch_array($query);
		if ($field == 'id') return $data['id'];
		elseif ($field == 'theme') return $data['theme'];
		elseif ($field == 'themeseo') return $data['theme_seo'];
		elseif ($field == 'abstract') return $data['abstract'];
		elseif ($field == 'author1') return $data['author1'];
		elseif ($field == 'author2') return $data['author2'];
		elseif ($field == 'author3') return $data['author3'];
		elseif ($field == 'author4') return $data['author4'];
		elseif ($field == 'research_year') return $data['research_year'];
		elseif ($field == 'research_field') return $data['research_field'];
		elseif ($field == 'file') return $data['file'];
		elseif ($field == 'isactive') return $data['is_active'];
		elseif ($field == 'ispublish') return $data['is_publish'];
		elseif ($field == 'userid') return $data['user_id'];
	}
	function inputProjects($lastid,$tema,$temaseo,$abstract,$anopesquisa,$autor1,$autor2,$autor3,$autor4,$areapesquisa,$file,$datecreated,$userid,$hashed)
	{
		mysqli_query($this->con, "INSERT INTO t_projects_research(id,theme,theme_seo,abstract,research_year,author1,author2,author3,author4,research_field,file,date_created,user_id,hashed)
		          VALUES ('$lastid','$tema','$temaseo','$abstract','$anopesquisa','$autor1','$autor2','$autor3','$autor4','$areapesquisa','$file','$datecreated','$userid','$hashed')") or die("" . mysqli_error());
	}
	function inputProjects1($lastid,$tema,$temaseo,$abstract,$anopesquisa,$autor1,$autor2,$autor3,$autor4,$areapesquisa,$datecreated,$userid,$hashed)
	{
		mysqli_query($this->con, "INSERT INTO t_projects_research(id,theme,theme_seo,abstract,reasearch_year,author1,author2,author3,author4,reasearch_field,file,date_created,user_id,hashed)
		          VALUES ('$lastid','$tema','$temaseo','$abstract','$anopesquisa','$autor1','$autor2','$autor3','$autor4','$areapesquisa','$datecreated','$userid','$hashed')") or die("" . mysqli_error());
	}
	function updateProjects($hashed,$tema,$temaseo,$abstract,$anopesquisa,$areapesquisa,$autor1,$autor2,$autor3,$autor4,$datecreated,$userid)
	{
		mysqli_query($this->con, "UPDATE t_projects_research SET theme='$tema',theme_seo='$temaseo',abstract='$abstract',research_year='$anopesquisa',research_field='$areapesquisa',author1='$autor1',author2='$autor2',author3='$autor3',author4='$autor4',date_created='$datecreated',user_id='$userid' WHERE hashed='$hashed'") or die("" . mysqli_error());
	}
	function updateProjectsFile($hashed, $file)
	{
		mysqli_query($this->con, "UPDATE t_projects_research SET file='$file' WHERE hashed='$hashed'") or die("" . mysql_error());
	}
	
	function enableProjects($hashed)
	{
		mysqli_query($this->con, "UPDATE t_projects_research SET is_active=1 WHERE hashed='$hashed'") or die("" . mysqli_error());
	}
	function disableProjects($hashed)
	{
		mysqli_query($this->con, "UPDATE t_projects_research SET is_active=0 WHERE hashed='$hashed'") or die("" . mysqli_error());
	}
	function publishProjects($hashed)
	{
		mysqli_query($this->con, "UPDATE t_projects_research SET is_publish=1 WHERE hashed='$hashed'") or die("" . mysql_error());
	}
}

//Projects Research
class NewsCategory
{
	function __construct()
	{
		include_once dirname(__FILE__) . '/DbConnect.php';
		$db = new DbConnect();
		$this->con = $db->connect();
	}
	function viewNewsCategory()
	{
		$query = mysqli_query($this->con, "SELECT * FROM t_news_cat ORDER BY id DESC") or die("" . mysqli_error());
		while ($row = mysqli_fetch_array($query))
			$data[] = $row;
		return $data;
	}
}