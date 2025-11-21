<?php
$certified      = new Certified();

?>
    <!-- ======= Breadcrumbs ======= -->
    <section class="breadcrumbs">
      <div class="container">

        <div class="d-flex justify-content-between align-items-center">
          <h2>Certified Page</h2>
          <ol>
            <li><a href="home.html">Home</a></li>
            <li>Certified</li>
          </ol>
        </div>

      </div>
    </section><!-- End Breadcrumbs -->

    <!-- ======= Skills Section ======= -->
    <section id="skills" class="skills">
      <div class="container" data-aos="fade-up">
        <div class="section-title">
          <h2>Certified in</h2>
          <p>Ut possimus qui ut temporibus culpa velit eveniet modi omnis est adipisci expedita at voluptas atque vitae autem.</p>
        </div>
        <div class="row skills-content">
          <?php
            $array=$certified->viewCertified();
            foreach($array as $r) { ?>
              <div class="col-lg-4">
                <div class="section-title">
                  <h2><?php echo "$r[certified]"; ?></h2>
                </div>
              </div>
          <?php } ?>

        </div>

      </div>
    </section><!-- End Skills Section -->