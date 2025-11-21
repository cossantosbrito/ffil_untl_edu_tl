<?php
$id = 1;
$lang = $_GET['lang'];
if ($lang == 'en') {

?>
 <!-- Breadcrumb Start -->
<div class="container-fluid bg-primary">
    <div class="container py-2">
        <div class="row justify-content-center">
            <div class="col-lg-5 text-center">
                <h1 class="display-3 text-white animated slideInDown">Activities</h1>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb justify-content-center">
                        <li class="breadcrumb-item"><a class="text-white" href="home-tp.html">Home</a></li>
                        <li class="breadcrumb-item text-white active" aria-current="page">Activities Faculty</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
</div>
<!-- Breadcrumb End -->
 <br>
  <div class="container table-responsive mb-4 shadow">
    <table id="example" class="table table-striped">
      <thead style="display: none;">
        <tr>
          <th></th>
          <th></th>
        </tr>
      </thead>
      <tbody>
        <?php
        $no = 1;
        $language = "English";
        $array = $news->viewNewsList($language);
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
              <h3><strong><?php echo $r['title']; ?></strong></h3>
              <p><?php echo $headline ?></p>
              <button class="btn btn-secondary btn-sm">
                <a style="color: white;" href="news_detail-<?php echo "$year-$month-$r[hashed]-$r[title_seo]-$lang"; ?>.html">Ler Mais</a>
              </button>
            </td>
          </tr>
        <?php $no++;
        } ?>
      </tbody>
    </table>
  </div>
<?php
} else {

?>
  <!-- Breadcrumb Start -->
<div class="container-fluid bg-primary">
    <div class="container py-2">
        <div class="row justify-content-center">
            <div class="col-lg-5 text-center">
                <h5 class="display-3 fs-1 text-white animated slideInDown">Actividades</h5>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb justify-content-center">
                        <li class="breadcrumb-item"><a class="text-white" href="home-tp.html">In&#237;cio</a></li>
                        <li class="breadcrumb-item text-white active" aria-current="page">Actividades</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
</div>
<!-- Breadcrumb End -->
<br>
  <div class="container table-responsive mb-4 shadow">
    <table id="example" class="table table-striped">
      <thead style="display: none;">
        <tr>
          <th></th>
          <th></th>
        </tr>
      </thead>
      <tbody>
        <?php
        $no = 1;
        $language = "Portugues";
        $array = $news->viewNewsList($language);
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
              <h3><strong><?php echo $r['title']; ?></strong></h3>
              <p><?php echo $headline ?></p>
              <button class="btn btn-secondary btn-sm">
                <a style="color: white;" href="news_detail-<?php echo "$year-$month-$r[hashed]-$r[title_seo]-$lang"; ?>.html">Ler Mais</a>
              </button>
            </td>
          </tr>
        <?php $no++;
        } ?>
      </tbody>
    </table>
  </div>
<?php }
?>