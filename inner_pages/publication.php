<?php
$publication = new Publication();
$lang = $_GET['lang'];
switch ($_GET['act']) {
  default:
?>

<style>
/* Styling untuk publikasi */
.publication-section {
  padding: 60px 0;
  background-color: #f8f9fa;
}

.publication-card {
  border-radius: 15px;
  overflow: hidden;
  transition: all 0.3s ease;
}

.publication-list {
  background: white;
  padding: 30px;
  border-radius: 15px;
  box-shadow: 0 0 20px rgba(0,0,0,0.1);
}

.publication-item {
  border-bottom: 1px solid #eee;
  padding: 15px 0;
  transition: all 0.3s ease;
  opacity: 0;
  transform: translateY(20px);
}

.publication-item.show {
  opacity: 1;
  transform: translateY(0);
}

.publication-item:hover {
  transform: translateX(10px);
}

.publication-title {
  color: #2c4964;
  font-weight: 500;
  text-decoration: none;
  transition: all 0.3s ease;
}

.publication-title:hover {
  color: #3291e6;
}

.publication-meta {
  font-size: 0.9rem;
  color: #777;
  margin-top: 8px;
}

/* Tab styling */
.nav-tabs {
  border: none;
  margin-bottom: 20px;
}

.nav-tabs .nav-link {
  border: none;
  padding: 12px 25px;
  border-radius: 25px;
  color: #2c4964;
  font-weight: 500;
  transition: all 0.3s ease;
  margin-right: 10px;
}

.nav-tabs .nav-link:hover {
  background: #e9ecef;
}

.nav-tabs .nav-link.active {
  background: #3291e6;
  color: white;
}

.tab-content {
  padding: 20px 0;
}

.tab-pane {
  display: none;
}

.tab-pane.active {
  display: block;
}
</style>
    <!-- Breadcrumb Start -->
<div class="container-fluid bg-primary">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-4 text-center">
            <h5 class="display-2 text-white fs-1 animated slideInDown">
            <?php echo LANG_PUBLICATION; ?>
            </h5>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb justify-content-center">
                    <?php if ($lang == "en") {
                      echo "<li class='breadcrumb-item text-white active ><a href='home-en.html'><span class='breadcrumb-item text-white active'>Home</span></a></li>";
                    } else {
                      echo "<li class='breadcrumb-item text-white active'><a href='home-pt.html'><span class='breadcrumb-item text-white active'>In&#237;cio</span></a></>";
                    } ?>
                        <li class="breadcrumb-item text-white active" aria-current="page"><?php echo LANG_PUBLICATION; ?></li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
</div>
<!-- Breadcrumb End -->
<br>
<section class="publication-section">
  <div class="container">
    <div class="row align-items-center">
      <div class="col-md-4 mb-4 mb-md-0">
        <img src="media/icon/3.png" alt="Icon 3" class="img-fluid">
      </div>
      
      <div class="col-md-8">
        <div class="publication-list">
          <!-- Nav tabs -->
          <ul class="nav nav-tabs" role="tablist">
            <li class="nav-item" role="presentation">
              <button class="nav-link active" data-bs-toggle="tab" data-bs-target="#national" type="button">
                National
              </button>
            </li>
            <li class="nav-item" role="presentation">
              <button class="nav-link" data-bs-toggle="tab" data-bs-target="#international" type="button">
                International
              </button>
            </li>
          </ul>

          <!-- Tab panes -->
          <div class="tab-content">
            <!-- National Publications -->
            <div class="tab-pane fade show active" id="national">
              <?php
              $no = 1;
              $array = $publication->viewPubnas();
              foreach ($array as $r) {
                $authors = array_filter([$r['author1'], $r['author2'], $r['author3'], $r['author4']]);
                $authorString = implode(', ', $authors);
              ?>
                <div class="publication-item">
                  <a href="detailpublication-<?php echo "$r[title_seo]-$r[hashed]-$lang.html"; ?>" class="publication-title">
                    <?php echo $r['title']; ?>
                  </a>
                  <div class="publication-meta">
                    <?php echo $authorString; ?> | Published in: 
                    <?php echo $r['publish_place']; ?>, <?php echo $r['publish_year']; ?>
                  </div>
                </div>
              <?php 
                $no++;
              } ?>
            </div>

            <!-- International Publications -->
            <div class="tab-pane fade" id="international">
              <?php
              $no = 1;
              $array = $publication->viewPubint();
              foreach ($array as $r) {
                $authors = array_filter([$r['author1'], $r['author2'], $r['author3'], $r['author4']]);
                $authorString = implode(', ', $authors);
              ?>
                <div class="publication-item">
                  <a href="detailpublication-<?php echo "$r[title_seo]-$r[hashed]-$lang.html"; ?>" class="publication-title">
                    <?php echo $r['title']; ?>
                  </a>
                  <div class="publication-meta">
                    <?php echo $authorString; ?> | Published in: 
                    <?php echo $r['publish_place']; ?>, <?php echo $r['publish_year']; ?>
                  </div>
                </div>
              <?php 
                $no++;
              } ?>
            </div>
          </div>
          
        </div>
      </div>
    </div>
  </div>
</section>

<script>
document.addEventListener('DOMContentLoaded', function() {
  // Handle tab change animation
  const tabButtons = document.querySelectorAll('.nav-link');
  
  tabButtons.forEach(button => {
    button.addEventListener('click', (e) => {
      // Remove active class from all items
      document.querySelectorAll('.publication-item').forEach(item => {
        item.style.opacity = '0';
        item.style.transform = 'translateY(20px)';
      });
      
      // Add animation to items in active tab after a small delay
      setTimeout(() => {
        const activeTabId = e.target.getAttribute('data-bs-target');
        const activeItems = document.querySelector(activeTabId).querySelectorAll('.publication-item');
        
        activeItems.forEach((item, index) => {
          setTimeout(() => {
            item.style.opacity = '1';
            item.style.transform = 'translateY(0)';
          }, index * 100);
        });
      }, 300);
    });
  });

  // Animate initial items
  document.querySelectorAll('#national .publication-item').forEach((item, index) => {
    setTimeout(() => {
      item.style.opacity = '1';
      item.style.transform = 'translateY(0)';
    }, index * 100);
  });
});
</script>

<?php
    break;
}
?>