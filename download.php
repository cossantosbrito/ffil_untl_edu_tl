<?php
include_once 'admin/include/class_visitor.php';
include_once 'admin/include/class_visitor2.php';
$legaldoc = new Legaldoc();
$hashed = $_GET['hashed'];
$filename=$legaldoc->viewLegaldocEdit('file',$hashed);
$download=$legaldoc->viewLegaldocEdit('download',$hashed);
$directory = "media/legaldoc/";
$file_extension = strtolower(substr(strrchr($filename,"."),1));

switch($file_extension){
  case "pdf": $ctype="application/pdf"; break;
  case "exe": $ctype="application/octet-stream"; break;
  case "zip": $ctype="application/zip"; break;
  case "rar": $ctype="application/rar"; break;
  case "doc": $ctype="application/msword"; break;
  case "xls": $ctype="application/vnd.ms-excel"; break;
  case "ppt": $ctype="application/vnd.ms-powerpoint"; break;
  case "gif": $ctype="image/gif"; break;
  case "png": $ctype="image/png"; break;
  case "jpeg":
  case "jpg": $ctype="image/jpg"; break;
  default: $ctype="application/proses";
}

if ($file_extension=='php'){
  echo "<h1>Access forbidden!</h1>
        <p>Desculpa, documento nebe ita boot atu download laiha ou nian file halo tiha ona proteksaun.<br />
        Favor kontakto <a href='mailto:redaksi@bukulokomedia.com'>webadministrador</a>.</p>";
  exit;
}
else{
  $legaldoc->downloadLegaldoc($hashed,$download+1);

  header("Content-Type: octet/stream");
  header("Pragma: private"); 
  header("Expires: 0");
  header("Cache-Control: must-revalidate, post-check=0, pre-check=0");
  header("Cache-Control: private",false); 
  header("Content-Type: $ctype");
  header("Content-Disposition: attachment; filename=\"".basename($filename)."\";" );
  header("Content-Transfer-Encoding: binary");
  header("Content-Length: ".filesize($directory.$filename));
  readfile("$directory$filename");
  exit();   
}
?>
