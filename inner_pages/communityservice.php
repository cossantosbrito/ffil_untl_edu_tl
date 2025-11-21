<?php
$id=1;
$lang = $_GET['lang'];
if ($lang=='en') {
  
?>
<!-- Breadcrumb Start -->
<div class="container-fluid bg-primary">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-4 text-center">
            <h5 class="display-2 text-white fs-1 animated slideInDown">
            <?php echo LANG_COMMUNITYSERVICE; ?>
            </h5>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb justify-content-center">
                    <?php if ($lang == "en") {
                      echo "<li class='breadcrumb-item text-white active ><a href='home-en.html'><span class='breadcrumb-item text-white active'>Home</span></a></li>";
                    } else {
                      echo "<li class='breadcrumb-item text-white active'><a href='home-pt.html'><span class='breadcrumb-item text-white active'>In&#237;cio</span></a></>";
                    } ?>
                        <li class="breadcrumb-item text-white active" aria-current="page"><?php echo LANG_COMMUNITYSERVICE; ?></li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
</div>
<!-- Breadcrumb End -->
<br>
  <div class="container mb-4 shadow">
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
        $array = $news->viewNewsList1($language);
        foreach ($array as $r) {
          $headline = html_entity_decode($r['headline']);
          $year = substr($r["date_posted"], 0, 4);
          $month = substr($r["date_posted"], 5, 2);
        ?>
          <tr>
            <td>
              <img src="media/news/<?php echo "$year/$month/_$r[image]" ?>" alt="" width="80%">
            </td>
            <td class="align-middle"> 
              <h3><strong><?php echo $r['title']; ?></strong></h3>
              <p><?php echo $headline ?></p>
              <button class="btn btn-secondary btn-sm">
              <a style="color: white;" href="communityservice_detail-<?php echo "$year-$month-$r[hashed]-$r[title_seo]-$lang"; ?>.html">Ler Mais</a>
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
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-4 text-center">
            <h5 class="display-2 text-white fs-1 animated slideInDown">
            <?php echo LANG_COMMUNITYSERVICE; ?>
            </h5>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb justify-content-center">
                    <?php if ($lang == "en") {
                      echo "<li class='breadcrumb-item text-white active ><a href='home-en.html'><span class='breadcrumb-item text-white active'>Home</span></a></li>";
                    } else {
                      echo "<li class='breadcrumb-item text-white active'><a href='home-pt.html'><span class='breadcrumb-item text-white active'>In&#237;cio</span></a></>";
                    } ?>
                        <li class="breadcrumb-item text-white active" aria-current="page"><?php echo LANG_COMMUNITYSERVICE; ?></li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
</div>
<!-- Breadcrumb End -->
<br>
  <div class="container mb-4 shadow">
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
        $array = $news->viewNewsList1($language);
        foreach ($array as $r) {
          $headline = html_entity_decode($r['headline']);
          $year = substr($r["date_posted"], 0, 4);
          $month = substr($r["date_posted"], 5, 2);
        ?>
          <tr>
            <td>
              <img src="media/news/<?php echo "$year/$month/_$r[image]" ?>" alt="" width="80%">
            </td>
            <td class="align-middle"> 
              <h3><strong><?php echo $r['title']; ?></strong></h3>
              <p><?php echo $headline ?></p>
              <button class="btn btn-secondary btn-sm">
              <a style="color: white;" href="communityservice_detail-<?php echo "$year-$month-$r[hashed]-$r[title_seo]-$lang"; ?>.html">Ler Mais</a>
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