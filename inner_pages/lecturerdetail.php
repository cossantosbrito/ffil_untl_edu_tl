<?php
$staff	= new Staff();
$mun	= new Mun();
$staffpos = new StaffPos();
$position = new Position();
$grade	= new Grade();
$staffgrade = new StaffGrade();
$pos=$_GET['pos'];
?>
	<!-- Breadcrumb Start -->
<div class="container-fluid bg-primary">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-4 text-center">
            <h5 class="display-2 text-white fs-1 animated slideInDown">
			<?php if($pos=='lec'){echo LANG_LECTURER;}else{echo LANG_ADM; } ?>
            </h5>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb justify-content-center">
                    <?php if ($lang == "en") {
                      echo "<li class='breadcrumb-item text-white active ><a href='home-en.html'><span class='breadcrumb-item text-white active'>Home</span></a></li>";
                    } else {
                      echo "<li class='breadcrumb-item text-white active'><a href='home-pt.html'><span class='breadcrumb-item text-white active'>In&#237;cio</span></a></>";
                    } ?>
                        <li class="breadcrumb-item text-white active" aria-current="page"><?php 
			  if($pos=='lec'){echo LANG_LECTURER;}else{echo LANG_ADM; }?></li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
</div>
<!-- Breadcrumb End -->
<br>
	<section id="doctors" class="doctors">
		<div class="container shadow">
			<div class="row">
		<?php

			if($_GET['lang']=='en'){
				$id = $_GET['id'];
				$name=$staff->viewStaffEdit('name',$id);
				$staffid=$staff->viewStaffEdit('id',$id);
				$munid=$staff->viewStaffEdit('munid',$id);
				$sex1=$staff->viewStaffEdit('sex',$id);
				if($sex1=='Masculino'){$sex='Male';}else{$sex='Female';}
				$pob=$staff->viewStaffEdit('pob',$id);
				$dob=$staff->viewStaffEdit('dob',$id);
				$image=$staff->viewStaffEdit('image',$id);
				$address=$staff->viewStaffEdit('address',$id);
				$email=$staff->viewStaffEdit('email',$id);
				$phone=$staff->viewStaffEdit('phone',$id);
				$anoinicio=$staff->viewStaffEdit('anoinicio',$id);
				$anofim=$staff->viewStaffEdit('anofim',$id);
					
				$munname = $mun->viewMunEdit('name', $munid);
				$staffposid = $staffpos->viewStaffPosEdit('id', $staffid);
				$posid = $staffpos->viewStaffPosEdit('position_id', $staffid);
				$posname = $position->viewPosEdit('name_en', $posid);
				
				$staffgradeid = $staffgrade->viewStaffGradeEdit('id', $staffid);
				$gradeid = $staffgrade->viewStaffGradeEdit('grade_id', $staffid);
				$gradename = $grade->viewGradeEdit('name_en', $gradeid);
				
				//$data = tgl_indo($r['data_nasc']);
				echo "
					<div class='table-responsive'>
						<table class='table table-bordered table-hover table-striped'>
							<tr><td width='30%'><b>Name </b></td>
								<td width='50%'> <b>$name</b></td>
								<td rowspan='8' width='20%'>";
									if(!empty($image)) {
										echo "<a href='media/staff/_$image' rel=\"prettyPhoto\" title=\"$name\" class=\"image\">
											<img class='img' src='media/staff/_$image' alt=\"$name\"></a>";
									}
									else { echo "<img src='foto_default/kiik_logountl.jpg'>"; }
									echo "<tr><td><b>Gender</b></td>
									<td> $sex</td></tr>
									<tr><td><b>Email</b></td><td> $email</td></tr>
									<tr><td><b>Contact Number</b></td><td > $phone</td></tr>
									<tr><td><b>Address</b></td><td> $address</td></tr>
									<tr><td><b>Academic Grade</b></td><td>$gradename</td></tr>
									<tr><td><b>Position</b></td><td colspan='2'> $posname</td></tr>
									<tr><td><b>Scientific Area </b></td><td colspan='2'> $r[area_cientifiku]</td></tr>
									
								</table>
								<table class='table table-bordered table-hover table-striped'>
									<tr><th colspan='5'>Education</th></tr>
									<tr>
										<th>Study Degree</th>
										<th>University</td>
										<th>Start Date</th>
										<th>End Date</td>
										<th>Area</th>
									</tr>";
									$array = $staff->viewStaffAca($staffid);
										foreach ($array as $r) {
											$levelname = $acalevel->viewAcademicLevelEdit('name_en', $r['level_id']);
											$startyear = substr($r['start_date'], 0, 4);
											$startmonth = getMonthEn(substr($r['start_date'], 5, 2));
											$startdate = substr($r['start_date'], 8, 2);
											$endyear = substr($r['end_date'], 0, 4);
											$endmonth = getMonthEn(substr($r['end_date'], 5, 2));
											$enddate = substr($r['end_date'], 8, 2);
									echo"
										<tr>
												<td>$levelname</td>
												<td>$r[university]</td>
												<td>$startdate $startmonth, $startyear</td>
												<td>$enddate $endmonth, $endyear</td>
												<td>$r[area]</td>
											</tr>";
										 }
								echo"</table>
				</div>";
			} /*** END .Dadus Dosentes ***/
			elseif($_GET['lang']=='pt'){
				$id = $_GET['id'];
				$name=$staff->viewStaffEdit('name',$id);
				$staffid=$staff->viewStaffEdit('id',$id);
				$munid=$staff->viewStaffEdit('munid',$id);
				$sex=$staff->viewStaffEdit('sex',$id);
				$pob=$staff->viewStaffEdit('pob',$id);
				$dob=$staff->viewStaffEdit('dob',$id);
				$image=$staff->viewStaffEdit('image',$id);
				$email=$staff->viewStaffEdit('email',$id);
				$phone=$staff->viewStaffEdit('phone',$id);
				$address = $staff->viewStaffEdit('address',$id);
				$anoinicio=$staff->viewStaffEdit('anoinicio',$id);
				$anofim=$staff->viewStaffEdit('anofim',$id);
					
				$munname = $mun->viewMunEdit('name', $munid);
				$staffposid = $staffpos->viewStaffPosEdit('id', $staffid);
				$posid = $staffpos->viewStaffPosEdit('position_id', $staffid);
				$posname = $position->viewPosEdit('name_pt', $posid);
				
				$staffgradeid = $staffgrade->viewStaffGradeEdit('id', $staffid);
				$gradeid = $staffgrade->viewStaffGradeEdit('grade_id', $staffid);
				$gradename = $grade->viewGradeEdit('name_pt', $gradeid);
				
				//$data = tgl_indo($r['data_nasc']);
				echo "
					<div class='table-responsive'>
						<table class='table table-bordered table-hover table-striped'>
							<tr><td width='30%'><b>Nome </b></td>
								<td width='50%'> <b>$name</b></td>
								<td rowspan='8' width='20%'>";
									if(!empty($image)) {
										echo "<a href='media/staff/_$image' rel=\"prettyPhoto\" title=\"$name\" class=\"image\">
											<img class='img' src='media/staff/_$image' alt=\"$name\"></a>";
									}
									else { echo "<img src='foto_default/kiik_logountl.jpg'>"; }
									echo "<tr><td><b>Sexo</b></td>
									<td> $sex</td></tr>
									<tr><td><b>Email</b></td><td> $email</td></tr>
									<tr><td><b>N&uacute;mero Contacto</b></td><td > - </td></tr>
									<tr><td><b>Endere&ccedil;o</b></td><td> $address</td></tr>
									<tr><td><b>Grau Acad&eacute;mico</b></td><td>$gradename</td></tr>
									<tr><td><b>Posi&ccedil;&#227;o</b></td><td colspan='2'> $posname</td></tr>
									<tr><td><b>Area Cient&iacute;fico </b></td><td colspan='2'> $r[area_cientifiku]</td></tr>
									
								</table>
								<table class='table table-bordered table-hover table-striped'>
									<tr><th colspan='5'>Educa&ccedil;&#227;o</th></tr>
									<tr>
										<th>N&iacutevel Estudo</th>
										<th>Univesidade</td>
										<th>Data Come&ccedil;a</th>
										<th>Data Remata</td>
										<th>Area Especialidade</th>
									</tr>";
									$array = $staff->viewStaffAca($staffid);
										foreach ($array as $r) {
											$levelname = $acalevel->viewAcademicLevelEdit('name_pt', $r['level_id']);
											$startyear = substr($r['start_date'], 0, 4);
											$startmonth = getMonthPt(substr($r['start_date'], 5, 2));
											$startdate = substr($r['start_date'], 8, 2);
											$endyear = substr($r['end_date'], 0, 4);
											$endmonth = getMonthPt(substr($r['end_date'], 5, 2));
											$enddate = substr($r['end_date'], 8, 2);
									echo"
										<tr>
												<td>$levelname</td>
												<td>$r[university]</td>
												<td>$startdate de $startmonth de $startyear</td>
												<td>$enddate de $endmonth de $endyear</td>
												<td>$r[area]</td>
											</tr>";
										 }
								echo"</table>
				</div>";
			} /*** END .Dadus Dosentes   ***/
		?>
		</div>
	</div>
</div>
	