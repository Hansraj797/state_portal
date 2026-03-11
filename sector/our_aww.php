<!doctype html>
<html lang="en">


<?php require 'head.php'; ?>

<body data-sidebar="colored">

    <!-- <body data-layout="horizontal" data-topbar="dark"> -->

    <!-- Begin page -->
    <div id="layout-wrapper">
        <?php require 'navbar.php'; ?>
        <!-- ========== Left Sidebar Start ========== -->
        <?php require 'sidebar.php';
        ?>

        <!-- ============================================================== -->
        <!-- Start right Content here -->
        <!-- ============================================================== -->
        <div class="main-content">

            <div class="page-content">
                <div class="container-fluid">
                    <div class="row">
                        <div class="col-xl-12 col-md-12">
                            <div class="card">
                                <div class="card-body">
                                    <div class="d-flex align-items-center">
                                        <div class="avatar-md flex-shrink-0">
                                            <span class="avatar-title bg-subtle-primary text-primary rounded fs-2">
                                                <i class="ri-user-follow-fill"></i>
                                            </span>
                                        </div>
                                        <div class="flex-grow-1 overflow-hidden ms-4">
                                            <h3 class="fs-4 flex-grow-1 mb-3">आंगनवाड़ी कार्यकर्ती</h3>

                                        </div>
                                        <a href="add_worker.php" class="btn btn-primary waves-effect waves-light" style="float:right;"><i class="fa fa-plus"></i> नई आंगनवाड़ी
                                            कार्यकर्ती पंजीकृत करें </a>
                                    </div>

                                    <div class="table-responsive">
                                        <?php

                                        $district = $_SESSION['district'];
                                        $db_name = $_SESSION['db_use'];
                                        $sdname = $_SESSION['sdname'];
                                        $sector = $_SESSION['sector'];
                                        ?>
                                        <table id="datatable-buttons"
                                            class="table table-striped table-bordered dt-responsive nowrap"
                                            style="border-collapse: collapse; border-spacing: 0; width: 100%;">
                                            <h3 class="text-center text-danger">सेक्टर के केंद्र : <?= $sector ?></h3>
                                            <thead>

                                                <tr>
                                                    <th>क्रम संख्या</th>
                                                    <th>आंगनवाड़ी केंद्र का नाम</th>
                                                    <th>आंगनवाड़ी केंद्र कोड</th>
                                                    <th>कार्यकर्ती का नाम</th>
                                                    <th>मोबाइल नंबर</th>
                                                    <th>दस्तावेज भरें</th>
                                                    <th>Status</th>
                                                    <th>Delete Entry</th>
                                                </tr>
                                            </thead>

                                            <tbody>
                                                <?php
                                                $rt = 1;

                                                $sql = "SELECT distinct awc_code FROM $sdname WHERE sector = '$sector'";
                                                $result = mysqli_query($con, $sql) or die("Error:databaase not conected 123");
                                                while ($row = mysqli_fetch_array($result)) {
                                                    $awc_code = $row['awc_code'];

                                                    $sqler = "SELECT * FROM aww_step1 WHERE awc_code = '$awc_code' and work_type='AWW' and status!='Hide'";

                                                    $resulter = mysqli_query($con, $sqler) or die("Error:databaase not conected 123");
                                                    while ($rower = mysqli_fetch_array($resulter)) {

                                                        $form_id = $rower['form_id'];

                                                        $sqli = "select * from aww_step3 where form_id='$form_id'";
                                                        $resulti = mysqli_query($con, $sqli) or die("Error:databaase not conected");
                                                        while ($row3 = mysqli_fetch_array($resulti)) {
                                                            $fill_by = $row3['fill_by'];
                                                            $status3 = $row3['status'];
                                                        }

                                                        $status_new = '';
                                                        $sql_new = "select status from aww_final_step where form_id='$form_id'";
                                                        $result_new = mysqli_query($con, $sql_new) or die("Error:databaase not conected 105");
                                                        while ($row_new = mysqli_fetch_array($result_new)) {
                                                            $status_new = $row_new['status'];
                                                        }
                                                ?>
                                                        <tr>
                                                            <td><?php echo $rt++; ?></td>
                                                            <td><?php echo $rower['awc_name'] ?></td>
                                                            <td><?php echo $rower['awc_code'] ?></td>
                                                            <td><?php echo $rower['filer_name'] ?></td>
                                                            <td><?php echo $rower['filer_mob'] ?></td>
                                                            <td>
                                                                <?php
                                                                if ($status_new == 'Final' || $status_new == 'Request') {
                                                                ?>
                                                                    <a href="aww_preview_final.php?form_id=<?= urlencode($form_id) ?>" class="btn btn-primary btn-sm d-inline-flex align-items-center">
                                                                        Form Preview
                                                                        <i class="fa fa-external-link-alt ms-1 blink"></i>
                                                                    </a>
                                                                <?php } else if ($status3 != 'Final' && $fill_by == '') { ?>
                                                                    <a href="redirect_aww.php?form_id=<?php echo $form_id; ?>">दस्तावेज
                                                                        भरें <i class="fa fa-external-link-alt"></i></a>
                                                                <?php } ?>
                                                            </td>
                                                            <td>
                                                                <?php
                                                                if ($status_new == 'Final' || $status_new == 'Request') {
                                                                ?>
                                                                    <a href="aww_preview_final.php?form_id=<?= urlencode($form_id) ?>" class="btn btn-primary btn-sm d-inline-flex align-items-center">
                                                                        Form Preview
                                                                        <i class="fa fa-external-link-alt ms-1 blink"></i>
                                                                    </a>
                                                                <?php } else if ($fill_by == 'Supervisor' || $fill_by == 'Verified') {
                                                                ?>
                                                                    <a href="aww_preview.php?form_id=<?php echo $rower['form_id']; ?>"
                                                                        target="_blank">Verified <i
                                                                            class="fa fa-external-link-alt"></i></a>
                                                                <?php } else if ($fill_by == 'Center') { ?>
                                                                    <a href="aww_preview.php?form_id=<?php echo $rower['form_id']; ?>"
                                                                        target="_blank">Click Here to Verify <i
                                                                            class="fa fa-external-link-alt"></i></a>
                                                                <?php }
                                                                ?>
                                                            </td>
                                                            <td>
                                                                <a href="remove_aww.php?form_id=<?php echo $form_id; ?>"
                                                                    class="btn btn-danger"><i class="fa fa-trash"></i></a>
                                                            </td>
                                                        </tr>
                                                <?php }
                                                } ?>
                                            </tbody>
                                        </table>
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

            <?php //  include 'footer.php';
            ?>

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