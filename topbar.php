<!-- Top Bar -->
<div class="top-bar d-flex justify-content-between align-items-center">
  <div class="container d-flex justify-content-between">
    <!-- Logo Sekolah Hukum -->
    <div class="law-school-symbol d-flex align-items-center me-3">
      <i class="bi bi-scale text-white me-2" style="font-size: 1.2rem;"></i>
      <span class="text-white fw-bold" style="font-family: 'Times New Roman', serif;"><i class="bi bi-envelope text-white"></i> <a href="mailto:<?php echo $email; ?>" class="text-white">  <?php echo $email; ?></a>      <span class="text-white"><?php echo $phone; ?></span></span>
    </div>
  
    <div class="social-links align-items-center">
      <a href="home-pt.html" class="twitter" title="Portugues">
        <img src="static/assets/img/POR-16.png" alt="Portugues">
      </a>
      <a href="home-en.html" class="facebook" title="English">
        <img src="static/assets/img/ENG-16.png" alt="English">
      </a>
    </div>
  </div>
</div>

<!-- Tambahkan CSS berikut -->
<style>
.top-bar {
  background: #00BFFF;  /* Deep Sky Blue */
    padding: 8px 0;
}

.law-school-symbol {
    border-right: 1px solid rgba(255,255,255,0.3);
    padding-right: 15px;
}

.law-school-symbol i {
    transition: transform 0.3s ease;
}

.law-school-symbol:hover i {
    transform: scale(1.1);
}

.contact-info {
    margin-left: 15px;
}

.social-links img {
    transition: transform 0.3s ease;
}

.social-links img:hover {
    transform: scale(1.1);
}
</style>