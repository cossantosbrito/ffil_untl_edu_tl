<?php
function combotgl($awal, $akhir, $var, $terpilih){
  echo "<select name='$var' class='form-control'>";
  for ($i=$awal; $i<=$akhir; $i++){
    $lebar=strlen($i);
    switch($lebar){
      case 1:
      {
        $g="0".$i;
        break;     
      }
      case 2:
      {
        $g=$i;
        break;     
      }      
    }  
    if ($i==$terpilih)
      echo "<option value=$g selected>$g</option>";
    else
      echo "<option value=$g>$g</option>";
  }
  echo "</select> ";
}

function combobln($awal, $akhir, $var, $terpilih){
  echo "<select name='$var' class='form-control'>";
  for ($bln=$awal; $bln<=$akhir; $bln++){
    $lebar=strlen($bln);
    switch($lebar){
      case 1:
      {
        $b="0".$bln;
        break;     
      }
      case 2:
      {
        $b=$bln;
        break;     
      }      
    }  
      if ($bln==$terpilih)
         echo "<option value='$b' selected>$b</option>";
      else
        echo "<option value='$b'>$b</option>";
  }
  echo "</select> ";
}

function combothn($awal, $akhir, $var, $terpilih){
  echo "<select name='$var' class='form-control'>";
  for ($i=$awal; $i<=$akhir; $i++){
    if ($i==$terpilih)
      echo "<option value=$i selected>$i</option>";
    else
      echo "<option value=$i>$i</option>";
  }
  echo "</select> ";
}
function comboloron($awal, $akhir, $var, $terpilih){
  $nama_bln=array(1=> "Segunda", "Tersa", "Kuarta", "Quinta", "Sesta", 
                      "Sabado", "Domingu");
  echo "<select name=$var>";
  for ($bln=$awal; $bln<=$akhir; $bln++){
      if ($bln==$terpilih)
         echo "<option value=$bln selected>$nama_bln[$bln]</option>";
      else
        echo "<option value=$bln>$nama_bln[$bln]</option>";
  }
  echo "</select> ";
}
function combomonth($start, $end, $var, $selected){
  $month_name=array(1=> "Janeiro", "Fevereiro", "Março", "Abril", "Maio", 
                      "Junho", "Julho", "Agosto", "Setembro", 
                      "Outubro", "Novembro", "Desembro");
  echo "<select name='$var' class='form-control'>";
  for ($mon=$start; $mon<=$end; $mon++){
      if ($mon==$selected)
         echo "<option value=$mon selected>$month_name[$mon]</option>";
      else
        echo "<option value=$mon>$month_name[$mon]</option>";
  }
  echo "</select> ";
}

function combonamabln2($awal, $akhir, $var, $terpilih){
  $nama_bln=array(1=> "January", "February", "March", "April", "May", 
                      "June", "July", "August", "September", 
                      "October", "November", "December");
  echo "<select name='$var' class='form-control'>";
  for ($bln=$awal; $bln<=$akhir; $bln++){
      if ($bln==$terpilih)
         echo "<option value=$bln selected>$nama_bln[$bln]</option>";
      else
        echo "<option value=$bln>$nama_bln[$bln]</option>";
  }
  echo "</select> ";
}

?>
