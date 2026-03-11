<!doctype html>
<html lang="en">


<?php require 'head.php'; ?>

<body data-sidebar="colored">

	<!-- <body data-layout="horizontal" data-topbar="dark"> -->

	<!-- Begin page -->
	<div id="layout-wrapper">
		<?php require 'navbar.php'; ?>
		<?php require 'sidebar.php'; ?>

		<div class="main-content">
			<div class="page-content">
				<div class="container-fluid">
					<?php
					$form_id1 = ''; // Initialize to avoid undefined variable notice
					
					if (isset($_GET['form_id'])) {
						$form_id1 = $_GET['form_id'];
					}

					if ($form_id1 != '') {
						$form_id = $_SESSION['form_id'] = $form_id1;
					} else {
						$form_id = isset($_SESSION['form_id']) ? $_SESSION['form_id'] : '';
					}


					$sqler = "select * from awh_step1 where form_id='$form_id'";
					$resulter = mysqli_query($con, $sqler) or die("Error:databaase not conected");
					while ($row = mysqli_fetch_array($resulter)) {

						$sql = "select * from awh_step2 where form_id='$form_id'";
						$result = mysqli_query($con, $sql) or die("Error:databaase not conected");
						while ($row2 = mysqli_fetch_array($result)) {

							$sqli = "select * from awh_step3 where form_id='$form_id'";
							$resulti = mysqli_query($con, $sqli) or die("Error:databaase not conected");
							while ($row3 = mysqli_fetch_array($resulti)) {

								?>
								<div class="row">
									<div class="col-md-1"></div>
									<div class="col-md-10">
										<div class="card">
											<div class="card-body">
												<!-- <h2 class="text-center text-warning">Worker / Helper Profile Page</h2><br> -->
												<table class="table">
													<tr>
														<td> <img src="assets/images/icds.jpg" class="img-responsive"
																style="border: 1px solid #ddd; border-radius: 4px; padding: 5px; width: 100px; height: 105px;">
														</td>
														<td class="text-center">
															<h2>महिला सशक्तिकरण एवं बाल विकास विभाग </h2>
														</td>
														<td> <img src="assets/images/icds.jpg" class="img-responsive"
																style="border: 1px solid #ddd; border-radius: 4px; padding: 5px; width: 100px; height: 105px;">
														</td>
													</tr>
												</table>
												<table class="table">
													<th colspan="3">आवेदक का विवरण:</th>
													<!-- <tr>
														<td><b>आवेदन फार्म संख्या:</b></td>
														<td><?php // echo $row['form_id']; ?></td>
														<td></td>
														<td></td>
													</tr> -->

													<tr>
														<td><b>आवेदक का नाम:</b></td>
														<td><?php echo $row['filer_name']; ?></td>
														<td></td>
														<td rowspan="3"><img src="../assets/awh_doc/<?php echo $row3['pp_img']; ?>"
																style="width:100px; height:120px;"></td>
													</tr>
													<tr>
														<td><b>जन्म तिथि:</b></td>
														<td><?php echo $row['dob']; ?></td>
														<td></td>
														<td></td>
													</tr>
													<tr>
														<td><b>योगदान तिथि:</b></td>
														<td><?php echo $row['doj']; ?></td>
														<td></td>
														<td></td>
													</tr>

													<tr>
														<td>पिता का नाम:</td>
														<td><?php echo $row['fath_name']; ?></td>
														<td><b></b></td>
														<td></td>
													</tr>
													<tr>
														<td> माता का नाम:</td>
														<td><?php echo $row['moth_name']; ?></td>
														<td><b></b></td>
														<td></td>
													</tr>
													<?php
													if ($row['husb_name'] != '') {
														?>
														<tr>
															<td> पति का नाम:</td>
															<td><?php echo $row['husb_name']; ?></td>
															<td><b></b></td>
															<td></td>
														</tr>
													<?php } ?>
													<tr>
														<td> मोबाइल नंबर :</td>
														<td><?php echo $row['filer_mob']; ?></td>
														<td><b></b></td>
														<td></td>
													</tr>
													<tr>
														<td> आधार नंबर :</td>
														<td><?php echo $row['adhar_no']; ?></td>
														<td><b></b></td>
														<td></td>
													</tr>
													<tr>
														<td> आरक्षण श्रेणी:</td>
														<td><?php echo $row['caste_cat']; ?></td>
														<td><b></b></td>
														<td></td>
													</tr>

													<tr>
														<td>आंगनबाडी केंद्र का नाम:</td>
														<td><?php echo $row['awc_name']; ?> (AWC)</td>
														<td><b></b></td>
														<td></td>
													</tr>

													<tr>
														<td> योगदान तिथि:</td>
														<td><?php echo $row['doj']; ?></td>
														<td><b></b></td>
														<td></td>
													</tr>

													<tr>
														<td> पता:</td>
														<td><?php echo $row['address']; ?></td>
														<td></td>
														<td></td>
													</tr>

													<tr>
														<td> शहर:</td>
														<td><?php echo $row['district']; ?></td>
													</tr>
												</table>
												<table>
													<tr>
														<td><label>1. यदि आपको आंगनवाड़ी राष्ट्रीय पुरस्कार प्राप्त हुआ है -
															</label></td>
														<td><?php echo $row['national_award']; ?></td>
													</tr>
													<tr>
														<td><label>2. यदि आपको आंगनवाड़ी कार्यकर्त्री राज्य स्तरीय पुरस्कार
																प्राप्त हुआ है - </label></td>
														<td><?php echo $row['state_award']; ?></td>
													</tr>
													<tr>
														<td><label>3. दिव्यांग श्रेणी - </label></td>
														<td><?php echo $row['divyang']; ?></td>
													</tr>
													<tr>
														<td><label>4. क्या आप स्वतंत्रता संग्राम सेनानी से सम्बंधित है ? -
															</label></td>
														<td><?php echo $row['senani']; ?></td>
													</tr>
													<tr>
														<td><label>5. क्या आप उत्तराखंड राज्य आंदोलनकारी से सम्बंधित है ? -
															</label></td>
														<td><?php echo $row['andolan']; ?></td>
													</tr>

												</table>
												<!----#############################- Education Detail----->
									<br><br>
									<h4><b><u>शैक्षिक सूचना के बारे में दी जानकारी</u></b></h4>
									<table class="table" border="1">
										<th>कक्षा</th>
										<th>बोर्ड/विश्वविद्यालय का नाम</th>
										<th>उत्तीर्ण वर्ष</th>
										<th>प्रप्तांक</th>
										<th>पूर्णांक</th>
										<th>प्रतिशत अंक</th>
										<th>प्रमाण पत्र</th>

										<?php
										if (($row2['fifth_board'] != '')) {
											?>
										<tr>
											<td>पांचवीं कक्षा</td>
											<td>
												<?php echo $row2['fifth_board']; ?>
											</td>
											<td>
												<?php echo $row2['fifth_year']; ?>
											</td>
											<td>
												<?php echo $row2['fifth_marks']; ?>
											</td>
											<td>
												<?php echo $row2['fifth_tot']; ?>
											</td>
											<td>
												<?php echo $row2['fifth_per']; ?>
											</td>
											<td><img src="../assets/awh_doc/<?php echo $row3['fift_img']; ?>"
													style="width:50px; height:50px;"></td>
										</tr>
										<?php } ?>

										<?php
										if (($row2['eighth_board'] != '')) {
											?>
										<tr>
											<td>आठवीं कक्षा</td>
											<td>
												<?php echo $row2['eighth_board']; ?>
											</td>
											<td>
												<?php echo $row2['eighth_year']; ?>
											</td>
											<td>
												<?php echo $row2['eighth_marks']; ?>
											</td>
											<td>
												<?php echo $row2['eighth_tot']; ?>
											</td>
											<td>
												<?php echo $row2['eighth_per']; ?>
											</td>
											<td><img src="../assets/awh_doc/<?php echo $row3['eight_img']; ?>"
													style="width:50px; height:50px;"></td>
										</tr>
										<?php } ?>

										<?php
										if (($row2['high_board'] != '')) {
											?>
										<tr>
											<td>दसवी कक्षा</td>
											<td>
												<?php echo $row2['high_board']; ?>
											</td>
											<td>
												<?php echo $row2['high_year']; ?>
											</td>
											<td>
												<?php echo $row2['high_marks']; ?>
											</td>
											<td>
												<?php echo $row2['high_tot']; ?>
											</td>
											<td>
												<?php echo $row2['high_per']; ?>
											</td>
											<td><img src="../assets/awh_doc/<?php echo $row3['ten_img']; ?>"
													style="width:50px; height:50px;"></td>
										</tr>
										<?php } ?>

										<?php
										if (($row2['int_board'] != '')) {
											?>
										<tr>
											<td>इण्टंरमीडियट</td>
											<td>
												<?php echo $row2['int_board']; ?>
											</td>
											<td>
												<?php echo $row2['int_year']; ?>
											</td>
											<td>
												<?php echo $row2['int_marks']; ?>
											</td>
											<td>
												<?php echo $row2['int_tot']; ?>
											</td>
											<td>
												<?php echo $row2['int_per']; ?>
											</td>
											<td><img src="../assets/awh_doc/<?php echo $row3['twel_img']; ?>"
													style="width:50px; height:50px;"></td>
										</tr>
										<?php } ?>

										<?php
										if (($row2['grad_board'] != '')) {
											?>
										<tr>
											<td>स्नातक</td>
											<td>
												<?php echo $row2['grad_board']; ?>
											</td>
											<td>
												<?php echo $row2['grad_year']; ?>
											</td>
											<td>
												<?php echo $row2['grad_marks']; ?>
											</td>
											<td>
												<?php echo $row2['grad_tot']; ?>
											</td>
											<td>
												<?php echo $row2['grad_per']; ?>
											</td>
											<td><img src="../assets/awh_doc/<?php echo $row3['grad_img']; ?>"
													style="width:50px; height:50px;"></td>
										</tr>
										<?php } ?>
										<?php
										if (($row2['pgrad_board'] != '')) {
											?>
										<tr>
											<td>स्नातकोत्तर</td>
											<td>
												<?php echo $row2['pgrad_board']; ?>
											</td>
											<td>
												<?php echo $row2['pgrad_year']; ?>
											</td>
											<td>
												<?php echo $row2['pgrad_marks']; ?>
											</td>
											<td>
												<?php echo $row2['pgrad_tot']; ?>
											</td>
											<td>
												<?php echo $row2['pgrad_per']; ?>
											</td>
											<td><img src="../assets/awh_doc/<?php echo $row3['pgrad_img']; ?>"
													style="width:50px; height:50px;"></td>
										</tr>
										<?php } ?>
										<?php
										$sql = "SELECT * FROM awh_step2_other where form_id='$form_id'";
										$result = mysqli_query($con, $sql) or die("Error:databaase not conected :104");
										while ($row1 = mysqli_fetch_array($result)) {
											?>
										<tr>
											<td>
												<?php echo $row1['edu']; ?>
											</td>
											<td>
												<?php echo $row1['other_board']; ?>
											</td>
											<td>
												<?php echo $row1['other_year']; ?>
											</td>
											<td>
												<?php echo $row1['other_marks']; ?>
											</td>
											<td>
												<?php echo $row1['other_tot']; ?>
											</td>
											<td>
												<?php echo $row1['other_per']; ?>
											</td>
											<td><img src="../assets/awh_doc/<?php echo $row1['other_img']; ?>"
													style="width:50px; height:50px;"></td>
										</tr>
										<?php } ?>
										<?php
										if (($row2['fifth_board'] = '') && ($row2['eighth_board'] = '') && ($row2['high_board'] = '') && ($row2['int_board'] = '') && ($row2['grad_board'] = '') && ($row2['pgrad_board'] = '') && ($row1['other_board'] = '')) {
											?>
										<tr>
											No records found.
										</tr>
										<?php } ?>

									</table>

									<!----#############################- Document Detail----->

									<h4><b><u></u>अपलोड दस्तावेजों का विवरण</u></b></h4>

									<table class="table" border="1">

										<tr>
											<td>स्थाई निवास/मूल निवास प्रमाण पत्र</td>
											<td>
												<?php if (!empty($row3['niwas_img'])) { ?>
												<img src="../assets/awh_doc/<?php echo $row3['niwas_img']; ?>"
													style="width:100px; height:100px;">
												<?php } else { ?>
												<span style="color:red;">❌ Not Applicable</span>
												<?php } ?>
											</td>

											<td>योगदान आख्या</td>
											<td>
												<?php if (!empty($row3['join_img'])) { ?>
												<img src="../assets/awh_doc/<?php echo $row3['join_img']; ?>"
													style="width:100px; height:100px;">
												<?php } else { ?>
												<span style="color:red;">❌ Not Applicable</span>
												<?php } ?>
											</td>
										</tr>

										<tr>
											<td>नियुक्ति पत्र </td>
											<td>
												<?php if (!empty($row3['appoint_img'])) { ?>
												<img src="../assets/awh_doc/<?php echo $row3['appoint_img']; ?>"
													style="width:100px; height:100px;">
												<?php } else { ?>
												<span style="color:red;">❌ Not Applicable</span>
												<?php } ?>
											</td>


											<td>राज्य स्तरीय पुरस्कार</td>
											<td>
												<?php if (!empty($row3['state_award_img'])) { ?>
												<img src="../assets/awh_doc/<?php echo $row3['state_award_img']; ?>"
													style="width:100px; height:100px;">
												<?php } else { ?>
												<span style="color:red;">❌ Not Applicable</span>
												<?php } ?>
											</td>
										</tr>

										<tr>


											<td>राष्ट्रीय पुरस्कार</td>
											<td>
												<?php if (!empty($row3['national_award_img'])) { ?>
												<img src="../assets/awh_doc/<?php echo $row3['national_award_img']; ?>"
													style="width:100px; height:100px;">
												<?php } else { ?>
												<span style="color:red;">❌ Not Applicable</span>
												<?php } ?>
											</td>
											<td>दिव्यांग प्रमाणपत्र</td>
											<td>
												<?php if (!empty($row3['divyang_img'])) { ?>
												<img src="../assets/awh_doc/<?php echo $row3['divyang_img']; ?>"
													style="width:100px; height:100px;">
												<?php } else { ?>
												<span style="color:red;">❌ Not Applicable</span>
												<?php } ?>
											</td>
										</tr>

										<tr>


											<td>स्वतंत्रता संग्राम सेनानी प्रमाणपत्र</td>
											<td>
												<?php if (!empty($row3['senani_img'])) { ?>
												<img src="../assets/awh_doc/<?php echo $row3['senani_img']; ?>"
													style="width:100px; height:100px;">
												<?php } else { ?>
												<span style="color:red;">❌ Not Applicable</span>
												<?php } ?>
											</td>
											<td>उत्तराखंड आंदोलनकारी प्रमाणपत्र</td>
											<td>
												<?php if (!empty($row3['andolan_img'])) { ?>
												<img src="../assets/awh_doc/<?php echo $row3['andolan_img']; ?>"
													style="width:100px; height:100px;">
												<?php } else { ?>
												<span style="color:red;">❌ Not Applicable</span>
												<?php } ?>
											</td>
										</tr>

										<tr>
											<td>EWS प्रमाण पत्र</td>
											<td>
												<?php if (!empty($row3['ews_img'])) { ?>
												<img src="../assets/awh_doc/<?php echo $row3['ews_img']; ?>"
													style="width:100px; height:100px;">
												<?php } else { ?>
												<span style="color:red;">❌ Not Applicable</span>
												<?php } ?>
											</td>
											<td style="display:none;">अनुभव प्रमाण पत्र</td>
											<td style="display:none;">
												<?php if (!empty($row3['workexp_img'])) { ?>
												<img src="../assets/awh_doc/<?php echo $row3['workexp_img']; ?>"
													style="width:100px; height:100px;">
												<?php } else { ?>
												<span style="color:red;">❌ Not Applicable</span>
												<?php } ?>
											</td>
											</td>
										</tr>

									</table>

									<table class="table">
										<th>घोषणा </th>
										<tr>
											<td>
												<b>उपरोक्त भरी गई समस्त जानकारी मेरे द्वारा पूर्णतयः सत्यापित है एवं मूल
													अभिलेखों से मिलान कर सही पाई गई है। यदि कोई जानकारी उपरोक्त में
													अंकित है और गलत पाई जाती है तो विभाग द्वारा नियामानुसार कार्यवाही की
													जा सकती है जिसकी सम्पूर्ण जिम्मेदारी प्रार्थी की होगी। </b>
											</td>
										</tr>
										<tr>
											<td><img src="../assets/awh_doc/<?php echo $row3['sign_img']; ?>"
													style="width:50px; height:40px;"><br>
												<?php echo $row['filer_name']; ?>
											</td>
										</tr>
									</table>

									<form method="POST">
										<?php if ($row3['status'] != 'Final') { ?>
										<div class="text-center mb-2">
											<button class="btn btn-primary" type="submit" name="final_submit">
												Click here to Final Submit
											</button>
										</div>
										<?php } else if ($row3['status'] == 'Final') { ?>
										<div class="text-end mb-2">
											<button class="btn btn-primary" type="submit" name="return_form">
												Click here to Return Form
											</button>
										</div>

										<?php if ($row3['fill_by'] == 'Center') { ?>
										<div class="text-center mb-2">
											<button class="btn btn-primary" type="submit" name="sub_verify">
												Click here to Verify
											</button>
										</div>
										<?php } ?>

										<div class="text-end mb-2">
											<button onclick="window.print()" class="btn btn-primary">
												<i class="fa fa-print" aria-hidden="true"></i> Print Preview
											</button>
										</div>
										<?php } ?>

										<div class="text-start mb-2">
											<a class="btn btn-primary" href="awh_step3.php">
												<i class="fa fa-arrow-left" aria-hidden="true"></i> Update Form
											</a>
										</div>
									</form>

								</div>
							</div>
						</div> <!-- end col -->
									<div class="col-md-1"></div>

								</div>

							<?php }
						}
					}
					?>
					<!-- profile contant section -->

					<!-- end user profile section -->
				</div>
			</div>
		</div>
	</div>
	<?php
	if (isset($_POST['final_submit'])) {

		$form_id = $_SESSION['form_id'];
		$sql1 = "update awh_step3 set status='Final', fill_by='Supervisor', updated_on= CURRENT_TIMESTAMP where form_id='$form_id'";

		if (mysqli_query($con, $sql1)) {
			echo "<script>
    Swal.fire({
        title: 'Your Form Final Submitted Successfully',
        icon: 'success',
        timer: 5000
    }).then((result) => {
        if (result.isConfirmed) {
            window.open('awh_preview.php', '_self');
        }
    });
</script>";
		} else {
			echo "<script>
    Swal.fire({
        title: 'Something went wrong',
        text: 'Error: 527',
        icon: 'error'
    }).then((result) => {
        if (result.isConfirmed) {
            window.open('our_awh.php', '_self');
        }
    });
</script>";
		}
	}

	if (isset($_POST['sub_verify'])) {

		$form_id = $_SESSION['form_id'];
		$sql1 = "update awh_step3 set fill_by='Verified', updated_on= CURRENT_TIMESTAMP where form_id='$form_id'";

		if (mysqli_query($con, $sql1)) {
			echo "<script>
    Swal.fire({
        title: 'Form Verified Successfully',
        icon: 'success',
        timer: 5000
    }).then((result) => {
        if (result.isConfirmed) {
            window.open('awh_preview.php', '_self');
        }
    });
</script>";
		} else {
			echo "<script>
    Swal.fire({
        title: 'Something went wrong',
        text: 'Error: 527',
        icon: 'error'
    }).then((result) => {
        if (result.isConfirmed) {
            window.open('our_awh.php', '_self');
        }
    });
</script>";
		}
	}

	if (isset($_POST['return_form'])) {

		$form_id = $_SESSION['form_id'];
		$sql1 = "update awh_step3 set status='Step3', fill_by='Center', updated_on= CURRENT_TIMESTAMP where form_id='$form_id'";

		if (mysqli_query($con, $sql1)) {
			echo "<script>
    Swal.fire({
        title: 'Form Returned to Center Successfully',
        icon: 'success',
        timer: 5000
    }).then((result) => {
        if (result.isConfirmed) {
            window.open('awh_preview.php', '_self');
        }
    });
</script>";
		} else {
			echo "<script>
    Swal.fire({
        title: 'Something went wrong',
        text: 'Error: 527',
        icon: 'error'
    }).then((result) => {
        if (result.isConfirmed) {
            window.open('our_awh.php', '_self');
        }
    });
</script>";
		}
	}
	?>

	<?php include 'bottom_links.php'; ?>
</body>

</html>