<?php
$totlec=$staff->viewLecCount('total');
$totadm=$staff->viewAdmCount('total');
$totest=$student->viewStudentSum('total');
?>

<div class="row">

  <div class="col-lg-4 col-md-6">
    <div class="count-box">
      <i class="fas fa-users"></i>
      <span data-purecounter-start="0" data-purecounter-end="<?php echo "$totlec"; ?>" data-purecounter-duration="1" class="purecounter"></span>
      <p><?php echo LANG_LECTURER; ?></p>
    </div>
  </div>

  <div class="col-lg-4 col-md-6 mt-5 mt-md-0">
    <div class="count-box">
      <i class="fas fa-users"></i>
      <span data-purecounter-start="0" data-purecounter-end="<?php echo "$totadm"; ?>" data-purecounter-duration="1" class="purecounter"></span>
      <p><?php echo LANG_ADM; ?></p>
    </div>
  </div>

  <div class="col-lg-4 col-md-6 mt-5 mt-lg-0">
    <div class="count-box">
      <i class="fas fa-users"></i>
      <span data-purecounter-start="0" data-purecounter-end="<?php echo "$totest"; ?>" data-purecounter-duration="1" class="purecounter"></span>
      <p><?php echo LANG_STUDENT; ?></p>
    </div>
  </div>

</div>