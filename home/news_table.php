<div class="container" data-aos="fade-up" data-aos-delay="200">
    <div class="row">
      <div class="col-md-12 mb-4 table-responsive" data-aos="fade-up" data-aos-delay="200">
        <table class="table table-striped">
          <tbody>
            <?php
            $no = 1;
            $array = $news->viewNewsListHome($language);
            foreach ($array as $r) {
              $headline = html_entity_decode($r['headline']);
              $year = substr($r["date_posted"], 0, 4);
              $month = substr($r["date_posted"], 5, 2);
            ?>
              <tr>
                <td>
                  <img src="media/news/<?php echo "$year/$month/_$r[image]" ?>" alt="" width="200px">
                </td>
                <td class="align-middle">
                  <h3 style="color: #ed7d31;"><strong><?php echo $r['title']; ?></strong></h3>
                  <p><?php echo $headline ?></p>
                  <button class="btn btn-sm" style='background-color:#ed7d31;'>
                    <a style="color: white;" href="news_detail-<?php echo "$year-$month-$r[hashed]-$r[title_seo]-$lang"; ?>.html">Ler Mais</a>
                  </button>
                </td>
              </tr>
            <?php $no++;
            } ?>
          </tbody>
        </table>
      </div>
      <div class="col-md-6">
        <div class="col-12 section-title">
          <h2 class="text-center text-bolder"><strong><?php echo LANG_ACCOUNCE_R ?></strong></h2>
          <hr>
        </div>
        <!-- ======= Frequently Asked Questions Section ======= -->
        <section id="faq" class="faq mb-5" style="background-color: wheat;">
          <div class="container-fluid">
            <div class="row">
              <div class="col-md-12 d-flex justify-content-center">
                <img src="media/icon/1.png" alt="Icon 1" style="width: 300px;">
              </div>
              <div class="col-lg-12">
                <div class="faq-list">
                  <ul>
                    <?php
                    $no = 1;
                    $array = $announce->viewAnnounceHome($language);
                    foreach ($array as $r) {
                      $content = html_entity_decode($r['content']);
                    ?>
                      <li data-aos="fade-up" data-aos-delay="200">
                        <a data-bs-toggle="collapse" data-bs-target="#faq-list-<?php echo $no; ?>" class="collapsed"><?php echo $r['title']; ?> <i class="bx bx-chevron-down icon-show"></i><i class="bx bx-chevron-up icon-close"></i></a>
                        <div id="faq-list-<?php echo $no; ?>" class="collapse" data-bs-parent=".faq-list">
                          <p><?php echo "$content"; ?></p>
                          <?php echo "<a class='btn btn-sm mt-3 text-primary' href='announce-detail-$r[title_seo]-$r[hashed]-$lang.html'>$readmore</a>"; ?>
                        </div>
                      </li>
                    <?php $no++;
                    } ?>

                  </ul>
                </div>
              </div>
            </div>
          </div>
        </section><!-- End Frequently Asked Questions Section -->
      </div>
      <div class="col-md-6">
        <div class="col-12 section-title">
          <h2 class="text-center text-bolder"><strong><?php echo LANG_PROGRAM_R ?></strong></h2>
          <hr>
        </div>
        <!-- ======= Frequently Asked Questions Section ======= -->
        <section id="faq" class="faq mb-5" style="background-color: wheat;">
          <div class="container-fluid">
            <div class="row">
              <div class="col-md-12 d-flex justify-content-center">
                <img src="media/icon/2.png" alt="Icon 2" style="width: 300px;">
              </div>
              <div class="col-lg-12">
                <div class="faq-list">
                  <ul>
                    <?php
                    $no2 = 1;
                    $array = $program->viewProgram($language);
                    foreach ($array as $r) {
                      $content = html_entity_decode($r['content']);
                    ?>
                      <li data-aos="fade-up" data-aos-delay="200">
                        <a data-bs-toggle="collapse" data-bs-target="#faq2-list-<?php echo $no2; ?>" class="collapsed"><?php echo $r['tema']; ?> <i class="bx bx-chevron-down icon-show"></i><i class="bx bx-chevron-up icon-close"></i></a>
                        <div id="faq2-list-<?php echo $no2; ?>" class="collapse" data-bs-parent=".faq-list">
                          <p><?php echo "$content"; ?></p>
                          <?php echo "<a class='btn btn-sm text-primary' href='program-detail-$r[tema_seo]-$r[hashed]-$lang.html'>$readmore</a>"; ?>
                        </div>
                      </li>
                    <?php $no2++;
                    } ?>

                  </ul>
                </div>
              </div>
            </div>
          </div>
        </section><!-- End Frequently Asked Questions Section -->
      </div>
    </div>
  </div>