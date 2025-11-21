<?php
$lang = $_GET['lang'];
if ($lang == 'en') {
    $language = "English";
} else {
    $language = "Portugues";
}

$title = $news->viewNewsHeadline('title', $language);
$titleseo = $news->viewNewsHeadline('titleseo', $language);
$headline = html_entity_decode($news->viewNewsHeadline('headline', $language));
$author = $news->viewNewsHeadline('author', $language);
$dateposted = $news->viewNewsHeadline('dateposted', $language);
$image = $news->viewNewsHeadline('image', $language);
$hashed = $news->viewNewsHeadline('hashed', $language);
$year = substr($dateposted, 0, 4);
$month = getMonthPt(substr($dateposted, 5, 2));
$month2 = substr($dateposted, 5, 2);
$date = substr($dateposted, 8, 2);
?>



<div class="container">
    <div class="row g-5">
        <div class="col-lg-6 wow fadeInUp" data-wow-delay="0.1s" style="min-height: 400px;">
        <div class="position-relative h-100">
    <img class="img-fluid position-absolute w-100 h-100" 
         src="media/news/<?php echo "$year/$month2/_$image"; ?>" 
         alt="News Image" 
         style="object-fit: cover; cursor: pointer;"
         data-bs-toggle="modal" 
         data-bs-target="#imageModal">
      </div>

        </div>
        <div class="col-lg-6 wow fadeInUp" data-wow-delay="0.3s">
            <h6 class="section-title bg-white text-start text-primary pe-3">Recents</h6>
            <h1 class="mb-4"><?php echo $title; ?></h1>
            <p class="mb-4">
                <?php echo $headline; ?>
            </p>
            <div class="row gy-2 gx-4 mb-4">
                <div class="col-sm-12">
                    <p class="mb-0">
                        <i class="bi bi-check-circle text-primary me-2"></i>
                        Author: <?php echo $author; ?>
                    </p>
                </div>
                <div class="col-sm-12">
                    <p class="mb-0">
                        <i class="bi bi-check-circle text-primary me-2"></i>
                        Date: <?php echo "$month2 $date, $year"; ?>
                    </p>
                </div>
                <div class="col-sm-12">
                    <p class="mb-0">
                        <i class="bi bi-check-circle text-primary me-2"></i>
                        More Details: <a href="news_detail-<?php echo "$year-$month2-$hashed-$titleseo-$lang"; ?>.html">Read More</a>
                    </p>
                </div>
            </div>
            <a class="btn btn-primary py-3 px-5 mt-2" 
               href="news_detail-<?php echo "$year-$month2-$hashed-$titleseo-$lang"; ?>.html">
                Read More <i class="bi bi-arrow-right ms-2"></i>
            </a>
        </div>
    </div>
</div>

<!-- Modal untuk menampilkan gambar besar -->
<div class="modal fade" id="imageModal" tabindex="-1" aria-labelledby="imageModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-0">
                <img src="media/news/<?php echo "$year/$month2/_$image"; ?>" 
                     class="img-fluid w-100" 
                     alt="News Image Large"
                     style="max-height: 90vh; object-fit: contain;">
            </div>
        </div>
    </div>
</div>

<!-- Tambahkan JavaScript jika belum ada -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Optional: Tambahkan animasi zoom saat hover
    const image = document.querySelector('[data-bs-toggle="modal"]');
    if(image) {
        image.addEventListener('mouseenter', function() {
            this.style.transform = 'scale(1.02)';
            this.style.transition = 'transform 0.3s ease';
        });
        image.addEventListener('mouseleave', function() {
            this.style.transform = 'scale(1)';
        });
    }
});
</script>

<style>
.modal-xl {
    max-width: 90vw;
}

.modal-body {
    background-color: rgba(0,0,0,0.8);
}

.modal-header {
    border-bottom: none;
    position: absolute;
    right: 0;
    z-index: 1;
}

.btn-close {
    background-color: white;
    opacity: 0.8;
}

.btn-close:hover {
    opacity: 1;
}
</style>

