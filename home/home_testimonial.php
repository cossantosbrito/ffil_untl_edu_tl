  
<div class="testimonials-slider swiper-container" data-aos="fade-up" data-aos-delay="100">
  <div class="swiper-wrapper">
<?php
$lang = $_GET['lang'];
if ($lang=='en') {
  $no = 1;
  $array=$testimony->viewTestimony();
  foreach($array as $r) {
    $content=html_entity_decode($r['content_en']);
  ?>
  <div class="swiper-slide">
      <div class="testimonial-wrap">
        <div class="testimonial-item">
          <h3><?php echo "$r[name]"; ?></h3>
          <h4><?php echo "$r[position]"; ?></h4>
          <p>
            <i class="bx bxs-quote-alt-left quote-icon-left"></i>
            <?php echo "$content"; ?>
            <i class="bx bxs-quote-alt-right quote-icon-right"></i>
          </p>
        </div>
      </div>
    </div><!-- End testimonial item -->

<?php
} } else {
  $no = 1;
  $array=$testimony->viewTestimony();
  foreach($array as $r) {
    $content=html_entity_decode($r['content_pt']);
?>
    <div class="swiper-slide">
      <div class="testimonial-wrap">
        <div class="testimonial-item">
          <h3><?php echo "$r[name]"; ?></h3>
          <h4><?php echo "$r[position]"; ?></h4>
          <p>
            <i class="bx bxs-quote-alt-left quote-icon-left"></i>
            <?php echo "$content"; ?>
            <i class="bx bxs-quote-alt-right quote-icon-right"></i>
          </p>
        </div>
      </div>
    </div><!-- End testimonial item -->
<?php
} }
?>
  </div>
  <div class="swiper-pagination"></div>
</div