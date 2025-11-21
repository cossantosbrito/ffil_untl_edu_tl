<?php
error_reporting(0);
ob_start();
include_once 'admin/include/class_visitor_graph.php';
#
$studentGraph = new Student_Graph();
$data = $studentGraph->viewStudent();
$jsonData = json_encode($data);

#
$alumniGraph = new Alumni_Graph();
$data2 = $alumniGraph->viewAlumni();
$jsonData2 = json_encode($data2);

#
$staffGraph = new Staff_Graph();
$data3 = $staffGraph->viewStaff();
$jsonData3 = json_encode($data3);
#
$data4 = $staffGraph->viewStaffPositions();
$jsonData4 = json_encode($data4);
#
$data5 = $staffGraph->viewStaffEducationLevels();
$jsonData5 = json_encode($data5);
?>

<!-- Section 1: Distribution Lecturer -->
<section class="container-xxl py-5 wow fadeInUp" data-wow-delay="0.1s">
    <div class="container shadow">
        <div class="text-center">
            <h4 class="mb-4"><?php echo LANG_DIST_LEC ?></h4>
        </div>
        <div class="row g-4">
            <div class="col-sm-6 col-md-4 col-12 wow fadeInUp" data-wow-delay="0.3s">
                <div class="service-item text-center pt-3">
                    <div class="p-4">
                        <h5 class="mb-3"><?php echo LANG_MUN ?></h5>
                        <canvas class="centered-canvas" id="barChart" width="200" height="200"></canvas>
                    </div>
                </div>
            </div>
            <div class="col-sm-6 col-md-4 col-12 wow fadeInUp" data-wow-delay="0.5s">
                <div class="service-item text-center pt-3">
                    <div class="p-4">
                        <h5 class="mb-3"><?php echo LANG_POS ?></h5>
                        <canvas class="centered-canvas" id="pieChart" width="200" height="200"></canvas>
                    </div>
                </div>
            </div>
            <div class="col-sm-6 col-md-4 col-12 wow fadeInUp" data-wow-delay="0.7s">
                <div class="service-item text-center pt-3">
                    <div class="p-4">
                        <h5 class="mb-3"><?php echo LANG_EDULEVEL ?></h5>
                        <canvas class="centered-canvas" id="donutChart" width="200" height="200"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Section 2: Distribution Students -->
<section class="container-xxl py-5 wow fadeInUp" data-wow-delay="0.1s">
    <div class="container shadow">
        <div class="text-center">
            <h4 class="mb-4"><?php echo LANG_DIST_STUD ?></h4>
        </div>
        <div class="row justify-content-center">
            <div class="col-lg-12 wow fadeInUp" data-wow-delay="0.3s">
                <div class="service-item text-center pt-3">
                    <div class="p-4">
                        <canvas id="histogramChart" width="400" height="140"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Section 3: Distribution Graduates -->
<section class="container-xxl py-5 wow fadeInUp" data-wow-delay="0.1s">
    <div class="container shadow">
        <div class="text-center">
            <h4 class="mb-4"><?php echo LANG_DIST_GRAD ?></h4>
        </div>
        <div class="row justify-content-center">
            <div class="col-lg-12 wow fadeInUp" data-wow-delay="0.3s">
                <div class="service-item text-center pt-3">
                    <div class="p-4">
                        <canvas id="histogramChart2" width="400" height="140"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Optional: Add this CSS for better styling -->
<style>
.service-item {
    background: #FFFFFF;
    transition: .5s;
}

.service-item:hover {
    margin-top: -10px;
    box-shadow: 0 .5rem 1.5rem rgba(0, 0, 0, .08);
}

.centered-canvas {
    margin: auto;
    display: block;
}
</style>

<!-- Make sure these scripts are included -->
<script src="lib/wow/wow.min.js"></script>
<script>
    // Initialize WOW
    new WOW().init();
</script>

<script>
    var jsonData = <?php echo $jsonData; ?>;
    var jsonData2 = <?php echo $jsonData2; ?>;
    var jsonData3 = <?php echo $jsonData3; ?>;
    var jsonData4 = <?php echo $jsonData4; ?>;
    var jsonData5 = <?php echo $jsonData5; ?>;
</script>

<script src="static/assets/js/chart.js"></script>