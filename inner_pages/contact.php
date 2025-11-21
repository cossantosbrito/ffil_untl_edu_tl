<?php
$lang = $_GET['lang'];

$email = $aboutf->viewContactEdit('email', "1");
$phone = $aboutf->viewContactEdit('phone', "1");
$address = $aboutf->viewContactEdit('address', "1");
$location = $aboutf->viewContactEdit('location', "1");
?>
<br>
<!-- ======= Contact Section ======= -->
<section id="contact" class="contact">
  <div class="container">

      <h2><?php echo LANG_CONTACT; ?></h2>

  </div>

  <div class="container">
    <div style="width: 100%"><iframe width="100%" height="600" frameborder="0" scrolling="no" marginheight="0" marginwidth="0" src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d15781.677641041364!2d125.5599185871582!3d-8.555606200000001!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2d01e79ca6bc5bed%3A0x32dc0e681d5ef1cb!2sUniversidade%20Nacional%20Timor%20Lorosa&#39;e!5e0!3m2!1sms!2stl!4v1724288140910!5m2!1sms!2stl"><a href="https://www.gps.ie/">gps trackers</a></iframe></div>
  </div>



  <div class="container">
    <div class="row mt-2">
      <div class="col-lg-4">
        <div class="info">
          <div class="email">
            <i class="bi bi-geo-alt"></i>
            <h4><?php echo LANG_ADDRESS; ?>:</h4>
            <p><?php echo $address; ?></p>
          </div>
        </div>
      </div><!--end col-->
      <div class="col-lg-4">
        <div class="info">
          <div class="email">
            <i class="bi bi-envelope"></i>
            <h4>Email:</h4>
            <p><?php echo $email; ?></p>
          </div>
        </div>
      </div><!--end col-->
      <div class="col-lg-4">
        <div class="info">
          <div class="phone">
            <i class="bi bi-phone"></i>
            <h4><?php echo LANG_PHONE; ?>:</h4>
            <p><?php echo $phone; ?></p>
          </div>
        </div>
      </div><!--end col-->
    </div><!--end row-->

  </div><!--end container-->
</section><!-- End Contact Section -->