<?php
//About
function uploadAboutImage($fupload_name,$filetype){
  $vdir_upload = "../../../media/about/";
  $vfile_upload = $vdir_upload . $fupload_name;
  
  if (!file_exists($vdir_upload)) {
    mkdir($vdir_upload, 0777, true);
  }
  move_uploaded_file($_FILES["fupload"]["tmp_name"], $vfile_upload);

  if ($filetype=='image/jpeg'){
    $im_src = imagecreatefromjpeg($vfile_upload);
  } else {
    $im_src = imagecreatefrompng($vfile_upload);
  }
  $src_width = imageSX($im_src);
  $src_height = imageSY($im_src);

  $dst_width = 500;
  $dst_height = ($dst_width/$src_width)*$src_height;

  $im = imagecreatetruecolor($dst_width,$dst_height);
  imagecopyresampled($im, $im_src, 0, 0, 0, 0, $dst_width, $dst_height, $src_width, $src_height);

  imagejpeg($im,$vdir_upload . "_" . $fupload_name);
  
  imagedestroy($im_src);
  imagedestroy($im);
}

//Lecturer
function uploadStaffImage($fupload_name,$filetype){
  $vdir_upload = "../../../media/staff/";
  $vfile_upload = $vdir_upload . $fupload_name;
  
  if (!file_exists($vdir_upload)) {
    mkdir($vdir_upload, 0777, true);
  }
  move_uploaded_file($_FILES["fupload"]["tmp_name"], $vfile_upload);

  if ($filetype=='image/jpeg'){
    $im_src = imagecreatefromjpeg($vfile_upload);
  } else {
    $im_src = imagecreatefrompng($vfile_upload);
  }
  $src_width = imageSX($im_src);
  $src_height = imageSY($im_src);

  $dst_width = 200;
  $dst_height = ($dst_width/$src_width)*$src_height;

  $im = imagecreatetruecolor($dst_width,$dst_height);
  imagecopyresampled($im, $im_src, 0, 0, 0, 0, $dst_width, $dst_height, $src_width, $src_height);

  imagejpeg($im,$vdir_upload . "_" . $fupload_name);
  
  imagedestroy($im_src);
  imagedestroy($im);
}

//News
function uploadNewsImage($fupload_name,$filetype,$year,$month){
  $vdir_upload = "../../../media/news/$year/$month/";
  $vfile_upload = $vdir_upload . $fupload_name;
  
  if (!file_exists($vdir_upload)) {
    mkdir($vdir_upload, 0777, true);
  }
  move_uploaded_file($_FILES["fupload"]["tmp_name"], $vfile_upload);

  if ($filetype=='image/jpeg'){
    $im_src = imagecreatefromjpeg($vfile_upload);
  } else {
    $im_src = imagecreatefrompng($vfile_upload);
  }
  $src_width = imageSX($im_src);
  $src_height = imageSY($im_src);

  $dst_width = 300;
  $dst_height = ($dst_width/$src_width)*$src_height;

  $im = imagecreatetruecolor($dst_width,$dst_height);
  imagecopyresampled($im, $im_src, 0, 0, 0, 0, $dst_width, $dst_height, $src_width, $src_height);

  imagejpeg($im,$vdir_upload . "_" . $fupload_name);
  
  imagedestroy($im_src);
  imagedestroy($im);
}
//Program
function uploadProgramFile($fupload_name){
  $vdir_upload = "../../../media/program/";
  $vfile_upload = $vdir_upload . $fupload_name;
  move_uploaded_file($_FILES["fupload"]["tmp_name"], $vfile_upload);
}
function uploadProgramImage($fupload_name,$filetype){
  $vdir_upload = "../../../media/program/";
  $vfile_upload = $vdir_upload . $fupload_name;
  
  if (!file_exists($vdir_upload)) {
    mkdir($vdir_upload, 0777, true);
  }
  move_uploaded_file($_FILES["fupload"]["tmp_name"], $vfile_upload);

  if ($filetype=='image/jpeg'){
    $im_src = imagecreatefromjpeg($vfile_upload);
  } else {
    $im_src = imagecreatefrompng($vfile_upload);
  }
  $src_width = imageSX($im_src);
  $src_height = imageSY($im_src);

  $dst_width = 300;
  $dst_height = ($dst_width/$src_width)*$src_height;

  $im = imagecreatetruecolor($dst_width,$dst_height);
  imagecopyresampled($im, $im_src, 0, 0, 0, 0, $dst_width, $dst_height, $src_width, $src_height);

  imagejpeg($im,$vdir_upload . "_" . $fupload_name);
  
  imagedestroy($im_src);
  imagedestroy($im);
}
//Announce
function uploadAnnounce($fupload_name){
  $vdir_upload = "../../../media/announce/";
  $vfile_upload = $vdir_upload . $fupload_name;
  move_uploaded_file($_FILES["fupload"]["tmp_name"], $vfile_upload);
}

//Infras
function uploadInfras($fupload_name,$filetype){
  $vdir_upload = "../../../media/infras/";
  $vfile_upload = $vdir_upload . $fupload_name;
  
  if (!file_exists($vdir_upload)) {
    mkdir($vdir_upload, 0777, true);
  }
  move_uploaded_file($_FILES["fupload"]["tmp_name"], $vfile_upload);

  if ($filetype=='image/jpeg'){
    $im_src = imagecreatefromjpeg($vfile_upload);
  } else {
    $im_src = imagecreatefrompng($vfile_upload);
  }
  $src_width = imageSX($im_src);
  $src_height = imageSY($im_src);

  $dst_width = 500;
  $dst_height = ($dst_width/$src_width)*$src_height;

  $im = imagecreatetruecolor($dst_width,$dst_height);
  imagecopyresampled($im, $im_src, 0, 0, 0, 0, $dst_width, $dst_height, $src_width, $src_height);

  imagejpeg($im,$vdir_upload . "_" . $fupload_name);
  
  imagedestroy($im_src);
  imagedestroy($im);
}

//Legaldoc
function uploadLegaldoc($fupload_name){
  $vdir_upload = "../../../media/legaldoc/";
  $vfile_upload = $vdir_upload . $fupload_name;
  move_uploaded_file($_FILES["fupload"]["tmp_name"], $vfile_upload);
}

//AcademicCal
function uploadAcademicCal($fupload_name){
  $vdir_upload = "../../../media/academiccal/";
  $vfile_upload = $vdir_upload . $fupload_name;
  move_uploaded_file($_FILES["fupload"]["tmp_name"], $vfile_upload);
}

//Banner
function uploadBanner($fupload_name){
  $vdir_upload = "../../../media/banner/";
  $vfile_upload = $vdir_upload . $fupload_name;
  move_uploaded_file($_FILES["fupload"]["tmp_name"], $vfile_upload);
}

//Cooperation
function uploadCooperation($fupload_name){
  $vdir_upload = "../../../media/cooperation/";
  $vfile_upload = $vdir_upload . $fupload_name;
  move_uploaded_file($_FILES["fupload"]["tmp_name"], $vfile_upload);
}

//Publication
function uploadPublicationFile($fupload_name){
  $vdir_upload = "../../../media/publication/";
  $vfile_upload = $vdir_upload . $fupload_name;
  move_uploaded_file($_FILES["fupload"]["tmp_name"], $vfile_upload);
}

//Projects and Research
function uploadProjectsFile($fupload_name){
  $vdir_upload = "../../../media/projects_research/";
  $vfile_upload = $vdir_upload . $fupload_name;
  move_uploaded_file($_FILES["fupload"]["tmp_name"], $vfile_upload);
}
?>
