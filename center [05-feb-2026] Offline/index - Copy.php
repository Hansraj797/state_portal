<!doctype html>
<html lang="en">

<?php require 'head.php'; ?>
<style>
    .blink {
        font-weight: bold;
        animation: blinker 1s linear infinite;
    }

    @keyframes blinker {
        50% {
            opacity: 0;
        }
    }
</style>
<?php
$sdname = $_SESSION['district'];
$awc_code = $_SESSION['awc_code'];
$db_use = $_SESSION['db_use'];

$form_id_aww = '';
$aww_name = '';
$aww_dob = '';
$aww_doj = '';
$status_aww = '';
$grad_per = '';
$pgrad_per = '';

$sqler = "SELECT * FROM aww_step1 WHERE awc_code='$awc_code' AND status!='Hide'";
$resulter = mysqli_query($con, $sqler) or die("Error: database not connected 2");

while ($rower = mysqli_fetch_assoc($resulter)) {
    $aww_id = $rower['id'];
    $_SESSION['aww_name'] = $aww_name = $rower['filer_name'];
    $_SESSION['aww_mob'] = $aww_mob = $rower['filer_mob'];
    $aww_adh = $rower['adhar_no'];
    $aww_dob = $rower['dob'];
    $aww_doj = $rower['doj'];

    $form_id_aww = $rower['form_id'];

    $sql12 = "SELECT * FROM aww_step3 WHERE form_id='$form_id_aww'";
    $result12 = mysqli_query($con, $sql12) or die("Error: database not connected 3");

    while ($row12 = mysqli_fetch_assoc($result12)) {
        if ($rower['work_type'] == 'AWW') {
            $status_aww = $row12['status'];
        }
    }

    $sql123 = "SELECT * FROM aww_step1_other WHERE form_id='$form_id_aww'";
    $result123 = mysqli_query($con, $sql123) or die("Error: database not connected 4");

    while ($row123 = mysqli_fetch_assoc($result123)) {
        $status_aww_other = $row123['status'];
    }

    $sql1234 = "SELECT grad_marks , grad_tot, grad_board, grad_year, pgrad_marks , pgrad_tot, pgrad_board, pgrad_year FROM aww_step2 WHERE form_id='$form_id_aww'";
    $result1234 = mysqli_query($con, $sql1234) or die("Error: database not connected 5");

    while ($row1234 = mysqli_fetch_assoc($result1234)) {
        $grad_marks = (float)$row1234['grad_marks'];
        $grad_tot   = (float)$row1234['grad_tot'];
        $grad_board  = $row1234['grad_board'];
        $grad_year   = $row1234['grad_year'];
        
        $pgrad_marks = (float)$row1234['pgrad_marks'];
        $pgrad_tot   = (float)$row1234['pgrad_tot'];
        $pgrad_board  = $row1234['pgrad_board'];
        $pgrad_year   = $row1234['pgrad_year'];

        if ($grad_tot > 0) {
            $grad_per = round(($grad_marks / $grad_tot) * 100, 2);
        } else {
            $grad_per = 0;
        }
        
        if ($pgrad_tot > 0) {
            $pgrad_per = round(($pgrad_marks / $pgrad_tot) * 100, 2);
        } else {
            $pgrad_per = 0;
        }
    }
}

$form_id_awh = '';
$awh_name = '';
$awh_dob = '';
$awh_doj = '';
$status_awh = '';

$sqli = "SELECT * FROM awh_step1 WHERE awc_code='$awc_code' AND status!='Hide'";
$resulti = mysqli_query($con, $sqli) or die("Error: database not connected 122");

while ($rowi = mysqli_fetch_assoc($resulti)) {
    $awh_id = $rowi['id'];
    $_SESSION['awh_name'] = $awh_name = $rowi['filer_name'];
    $_SESSION['awh_mob'] = $awh_mob = $rowi['filer_mob'];
    $awh_adh = $rowi['adhar_no'];
    $awh_dob = $rowi['dob'];
    $awh_doj = $rowi['doj'];
    $form_id_awh = $rowi['form_id'];

    $sqli1 = "SELECT * FROM awh_step3 WHERE form_id='$form_id_awh'";
    $resulti1 = mysqli_query($con, $sqli1) or die("Error: database not connected 122");

    while ($rowi1 = mysqli_fetch_assoc($resulti1)) {
        if ($rowi['work_type'] == 'AWH') {
            $status_awh = $rowi1['status'];
        }
    }
    $sqli123 = "SELECT * FROM awh_step1_other WHERE form_id='$form_id_awh'";
    $resulti123 = mysqli_query($con, $sqli123) or die("Error: database not connected 122");

    while ($rowi123 = mysqli_fetch_assoc($resulti123)) {
        $status_awh_other = $rowi123['status'];
    }
}
?>

<body data-sidebar="colored">

    <!-- <body data-layout="horizontal" data-topbar="dark"> -->

    <!-- Begin page -->
    <div id="layout-wrapper">
        <?php require 'navbar.php'; ?>

        <!-- ========== Left Sidebar Start ========== -->
        <?php require 'sidebar.php';
        ?>

        <!-- Left Sidebar End -->



        <!-- ============================================================== -->
        <!-- Start right Content here -->
        <!-- ============================================================== -->
        <div class="main-content">

            <div class="page-content">
                <div class="container-fluid">

                    <div class="row">
                        <div class="col-xl-12 col-md-12">
                            <h4 style="text-align:center;"> District : <?php echo $_SESSION['district_new']; ?> ||
                                Project : <?php echo $_SESSION['project_code']; ?> || Sector :
                                <?php echo $_SESSION['sector']; ?> || Center :
                                <?= $_SESSION['awc'] . ' (' . $_SESSION['awc_code'] . ')' ?>
                            </h4>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-xl-6 col-md-6">
                            <div class="card">
                                <div class="card-body">
                                    <div class="d-flex align-items-center">
                                        <div class="avatar-md flex-shrink-0">
                                            <span class="avatar-title bg-subtle-primary text-primary rounded fs-2">
                                                <i class="ri-user-line" style="font-size:42px;"></i>
                                            </span>
                                        </div>

                                        <!-- Worker Details Section -->
                                        <div class="flex-grow-1 overflow-hidden ms-4">
                                            <p class="text-primary text-truncate font-size-15 mb-2">आंगनवाड़ी कार्यकर्त्री</p>
                                            <h3 class="fs-4 flex-grow-1 mb-3"><?= htmlspecialchars($aww_name) ?></h3>

                                            <h3 class="fs-4 flex-grow-1"> <span
                                                    class="text-primary font-size-16"><small>DOB</small> -
                                                    <?= $aww_dob ?></span></h3>
                                            <h3 class="fs-4 flex-grow-1"> <span
                                                    class="text-primary font-size-16"><small>DOJ</small> -
                                                    <?= $aww_doj ?></span></h3><br>

                                            <!-- Conditional Buttons -->

                                            <?php
                                            $dob      = new DateTime($aww_dob);        // yyyy-mm-dd
                                            $asOnDate = new DateTime('2025-07-01');    // cutoff date

                                            $diff = $dob->diff($asOnDate);

                                            $varsh = $diff->y; // years
                                            $maah  = $diff->m; // months
                                            $din   = $diff->d; // days

                                            $varsh . ' वर्ष ' . $maah . ' माह ' . $din . ' दिन';

                                            if (
                                                ((($grad_per !== null && (float)$grad_per > 0) || $grad_board !== '' || $grad_board !== 'NULL' || $grad_year !== 'NULL' || $grad_year !== '') ||
                                                    (($pgrad_per !== null && (float)$pgrad_per > 0) || $pgrad_board !== '' || $pgrad_board !== 'NULL' || $pgrad_year !== 'NULL' || $pgrad_year !== '')) &&
                                                ($aww_doj <= '2015-07-01') &&
                                                ($varsh >= 31 && $varsh <= 59)
                                            ) {


                                                $status_new = '';
                                                $sql_new = "select status from aww_final_step where form_id='$form_id_aww'";
                                                $result_new = mysqli_query($con, $sql_new) or die("Error:databaase not conected 105");
                                                while ($row_new = mysqli_fetch_array($result_new)) {
                                                    $status_new = $row_new['status'];
                                                }

                                                if ($status_new == 'Final') {
                                            ?>
                                                    <p class="text-success">आपके द्वारा आवेदन को पूर्ण रूप से फाइनल सबमिट कर दिया गया है।</p>
                                                    <a href="aww_preview_final.php?form_id=<?= urlencode($form_id_aww) ?>" class="btn btn-primary btn-sm d-inline-flex align-items-center">
                                                        Form Preview
                                                        <i class="fa fa-external-link-alt ms-1 blink"></i>
                                                    </a>

                                                <?php } else { ?>

                                                    <a href="aww_ews.php?form_id=<?= urlencode($form_id_aww) ?>" class="btn btn-primary btn-sm d-inline-flex align-items-center">
                                                        सुपरवाइजर पद पर चयन हेतु आवेदन करें
                                                        <i class="fa fa-external-link-alt ms-1 blink"></i>
                                                    </a>
                                                <?php }
                                            } else { ?>
                                                <?php if ($form_id_aww == ''): ?>
                                                    <p>There are no Worker details available. Please contact your Supervisor to add the details.</p>
                                                    <p>हमारे पास कार्यकर्त्री का कोई विवरण नहीं है। कार्यकर्त्री विवरण जोड़ने के लिए अपने Supervisor से संपर्क करें।</p>

                                                <?php elseif ($status_aww != 'Final'): ?>
                                                    <a href="redirect_aww.php?form_id=<?= urlencode($form_id_aww) ?>" target="_blank"
                                                        class="btn btn-primary btn-sm">
                                                        Fill Form <i class="fa fa-external-link-alt ms-1"></i>
                                                    </a>

                                                <?php elseif ($status_aww == 'Final' && $status_aww_other != ''): ?>
                                                    <p class="text-danger">आपके द्वारा अपलोड की गई सूचना के आधार पर आप सुपरवाइजर पद पर चयन हेतु अर्ह नहीं हैं।</p>
                                                    <a href="aww_preview.php?form_id=<?= urlencode($form_id_aww) ?>" target="_blank"
                                                        class="btn btn-primary btn-sm">
                                                        View Form <i class="fa fa-external-link-alt ms-1"></i>
                                                    </a>

                                                <?php elseif ($status_aww == 'Final' && $status_aww_other == ''): ?>
                                                    <a href="redirect_aww.php?form_id=<?= urlencode($form_id_aww) ?>" target="_blank"
                                                        class="btn btn-primary btn-sm">
                                                        Fill Form <i class="fa fa-external-link-alt ms-1"></i>
                                                    </a>
                                            <?php endif;
                                            } ?>
                                        </div>

                                        <?php //
                                        //if (($grad_per !== null && (float)$grad_per > 0) && ($aww_doj < '2015-07-01')) {
                                        ?>
                                        <!-- EWS Upload Section -->
                                        <!-- <div class="text-danger d-flex flex-column align-items-start"
                                                style="max-width:230px;">
                                                <p class="mb-2">
                                                    अगर आपके पास <strong>ई० डब्लू० एस० दस्तावेज (EWS Certificate)</strong> है तो दस्तावेज़ को अपलोड करने के लिए नीचे दिए गए बटन पर क्लिक करें।
                                                </p>
                                                <a href="aww_ews.php?form_id=<?php // urlencode($form_id_aww) 
                                                                                ?>"
                                                    target="_blank"
                                                    class="btn btn-primary btn-sm d-inline-flex align-items-center">
                                                    <i class="fa fa-upload me-2"></i> Upload EWS
                                                    <i class="fa fa-external-link-alt ms-1"></i>
                                                </a>
                                            </div> -->
                                        <?php //} 
                                        ?>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-xl-6 col-md-6">
                            <div class="card">
                                <div class="card-body">
                                    <div class="d-flex align-items-center">
                                        <div class="avatar-md flex-shrink-0">
                                            <span class="avatar-title bg-subtle-primary text-primary rounded fs-2">
                                                <i class="ri-user-line" style="font-size:42px;"></i>
                                            </span>
                                        </div>
                                        <div class="flex-grow-1 overflow-hidden ms-4">
                                            <p class="text-primary text-truncate font-size-15 mb-2"> आंगनवाड़ी सहायिका
                                            </p>
                                            <h3 class="fs-4 flex-grow-1 mb-3"><?= $awh_name ?> </h3>
                                            <h3 class="fs-4 flex-grow-1"> <span
                                                    class="text-primary font-size-16"><small>DOB</small> -
                                                    <?= $awh_dob ?></span></h3>
                                            <h3 class="fs-4 flex-grow-1"> <span
                                                    class="text-primary font-size-16"><small>DOJ</small> -
                                                    <?= $awh_doj ?></span></h3><br>
                                            <?php
                                            if ($status_awh != 'Final' && $form_id_awh != '') { ?>
                                                <a href="redirect_awh.php?form_id=<?php echo $form_id_awh; ?>"
                                                    target="_blank" class="btn btn-primary btn-sm">
                                                    Fill Form <i class="fa fa-external-link-alt"></i>
                                                </a>
                                            <?php } elseif ($status_awh == 'Final' && $status_awh_other != '') { ?>
                                                <a href="awh_preview.php?form_id=<?php echo $form_id_awh; ?>"
                                                    target="_blank" class="btn btn-primary btn-sm">
                                                    View Form <i class="fa fa-external-link-alt"></i>
                                                </a>
                                            <?php } elseif ($status_awh == 'Final' && $status_awh_other == '') { ?>
                                                <a href="redirect_awh.php?form_id=<?php echo $form_id_awh; ?>"
                                                    target="_blank" class="btn btn-primary btn-sm">
                                                    Fill Form <i class="fa fa-external-link-alt"></i>
                                                </a>
                                            <?php } elseif ($form_id_awh == '') { ?>
                                                <p>There are no Helper details we have. Contact your Supervisor to add
                                                    Helper Details.</p>
                                                <p>हमारे पास हेल्पर का कोई विवरण नहीं है। हेल्पर विवरण जोड़ने के लिए अपने
                                                    Supervisor से संपर्क करें।</p>
                                            <?php } ?>

                                        </div>

                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- END ROW -->
                </div>
                <!-- container-fluid -->
            </div>
            <!-- End Page-content -->
            <?php include 'footer.php'; ?>
        </div>
        <!-- end main content-->

    </div>
    <!-- END layout-wrapper -->

    <!-- Right Sidebar -->
    <div class="right-bar">
        <div data-simplebar class="h-100">
            <div class="rightbar-title d-flex align-items-center px-3 py-4">

                <h5 class="m-0 me-2">Settings</h5>

                <a href="javascript:void(0);" class="right-bar-toggle ms-auto">
                    <i class="mdi mdi-close noti-icon"></i>
                </a>
            </div>

            <!-- Settings -->
            <hr class="mt-0" />
            <h6 class="text-center mb-0">Choose Layouts</h6>

            <div class="p-4">
                <div class="mb-2">
                    <img src="assets/images/layouts/layout-1.jpg" class="img-fluid img-thumbnail" alt="layout-1">
                </div>

                <div class="form-check form-switch mb-3">
                    <input class="form-check-input theme-choice" type="checkbox" id="light-mode-switch" checked>
                    <label class="form-check-label" for="light-mode-switch">Light Mode</label>
                </div>

                <div class="mb-2">
                    <img src="assets/images/layouts/layout-2.jpg" class="img-fluid img-thumbnail" alt="layout-2">
                </div>
                <div class="form-check form-switch mb-3">
                    <input class="form-check-input theme-choice" type="checkbox" id="dark-mode-switch"
                        data-bsStyle="assets/css/bootstrap-dark.min.css" data-appStyle="assets/css/app-dark.min.html">
                    <label class="form-check-label" for="dark-mode-switch">Dark Mode</label>
                </div>

                <div class="mb-2">
                    <img src="assets/images/layouts/layout-3.jpg" class="img-fluid img-thumbnail" alt="layout-3">
                </div>
                <div class="form-check form-switch mb-5">
                    <input class="form-check-input theme-choice" type="checkbox" id="rtl-mode-switch"
                        data-appStyle="assets/css/app-rtl.min.css">
                    <label class="form-check-label" for="rtl-mode-switch">RTL Mode</label>
                </div>


            </div>

        </div> <!-- end slimscroll-menu-->
    </div>
    <!-- /Right-bar -->

    <?php include 'bottom_links.php'; ?>
</body>

</html>