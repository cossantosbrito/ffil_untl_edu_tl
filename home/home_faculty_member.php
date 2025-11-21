<?php
$langg = $_GET['lang'];
switch ($langg) {
    case 'en':
        $lang = 'en';
        break;
    case 'pt':
        $lang = 'pt';
        break;
    default:
        $lang = 'pt';
        break;
}
?>


<section id="faculty" class="faculty section">
    <div class="container">
        <div class="row g-4">
            <?php
            $array = $staff->viewStaffFac();
            $delay = 0.1;
            foreach ($array as $r) {
                $year = substr($r["dob"], 0, 4);
                $month = getMonthPt(substr($r["dob"], 5, 2));
                $date = substr($r["dob"], 8, 2);
            ?>
                <div class="col-lg-3 col-md-6 shadow wow fadeInUp" data-wow-delay="<?php echo $delay; ?>s">
                    <div class="team-item bg-light">
                        <div class="overflow-hidden">
                            <center>
                            <img class="img-fluid" src="media/staff/_<?php echo $r['image']; ?>" alt="">
                            </center>
                        </div>
                        <div class="text-center p-4">
                            <h5 class="mb-0"><?php echo "<a href='detail-lec-$r[hashed]-$lang.html'>$r[name]</a>"; ?></h5>
                            <small>
                                <?php 
                                if ($_GET['lang'] == "en") {
                                    echo $r['name_en'];
                                } else {
                                    if ($r['sex'] == 'Femenino') {
                                        echo $r['name_pt2'];
                                    } else {
                                        echo $r['name_pt'];
                                    }
                                } 
                                ?>
                            </small>
                        </div>
                    </div>
                </div>
            <?php 
                $delay += 0.2; // Increment delay for the next element
            } 
            ?>
        </div>
    </div>
</section>

<!-- <style>
        .shadow-container {
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
            border-radius: 50%;
            overflow: hidden;
            width: 200px; 
            height: 200px;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .shadow-container img {
            width: 200%;
            height: auto;
            border-radius: 50%;
        }
    </style> -->