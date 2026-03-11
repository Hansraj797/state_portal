<!doctype html>
<html lang="en">

<?php require 'head.php'; ?>
<style>
    .table-scroll {
        /* max-height: 700px; */
        overflow-y: auto;
        position: relative;
    }

    td {
        min-width: 80px;
    }

    .blink {
        color: #dc3545;
        font-weight: bold;
        animation: blinker 1s linear infinite;
    }

    @keyframes blinker {
        50% {
            opacity: 0;
        }
    }
</style>

<body data-sidebar="colored">

    <!-- <body data-layout="horizontal" data-topbar="dark"> -->

    <!-- Begin page -->
    <div id="layout-wrapper">
        <?php require 'navbar.php'; ?>

        <!-- ========== Left Sidebar Start ========== -->
        <?php require 'sidebar.php'; ?>

        <!-- Left Sidebar End -->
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
                                            <h3 class="fs-4 flex-grow-1 mb-3">Anganwadi Worker</h3>
                                        </div>
                                    </div>
                                    <hr>

                                    <?php
                                    $fc_cat = '';
                                    $fc_caste = '';

                                    ?>
                                    <div class="table-responsive">
                                        <div class="table-scroll">

                                            <!-- MAIN TABLE -->
                                            <div class="table-responsive">
                                                <table id="datatable-buttons"
                                                    class="table table-bordered table-striped align-middle text-center">
                                                    <thead class="table-primary">

                                                        <tr>
                                                            <th>S.No</th>
                                                            <th>Status</th>
                                                            <th>District</th>
                                                            <th>Project</th>
                                                            <th>Sector</th>
                                                            <th>AWC Name</th>
                                                            <th>AWC Code</th>
                                                            <th>Worker Name</th>
                                                            <th>Mobile</th>
                                                            <th>View Form</th>
                                                            <th>View CDPO Verification</th>
                                                            <th>Objection</th>
                                                            <th style="min-width: 140px;">Answer</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <?php
                                                        $sn = 1;
                                                        $sql = "SELECT * FROM aww_objection where status='Pending'";
                                                        $result = mysqli_query($con, $sql) or die("Error:databaase not conected :101");
                                                        while ($row = mysqli_fetch_array($result)) {
                                                        ?>
                                                            <tr>
                                                                <td>
                                                                    <?= $sn++ ?>
                                                                </td>
                                                                <td>
                                                                    <?= htmlspecialchars($row['status']) ?>
                                                                </td>
                                                                <td>
                                                                    <?= htmlspecialchars($row['district']) ?>
                                                                </td>
                                                                <td>
                                                                    <?= htmlspecialchars($row['project_name']) ?>
                                                                </td>
                                                                <td>
                                                                    <?= htmlspecialchars($row['sector']) ?>
                                                                </td>
                                                                <td>
                                                                    <?= htmlspecialchars($row['awc_name']) ?>
                                                                </td>
                                                                <td>
                                                                    <?= htmlspecialchars($row['awc_code']) ?>
                                                                </td>
                                                                <!-- <td>abc</td>
                                                                <td>123</td> -->
                                                                <td>
                                                                    <?= htmlspecialchars($row['filer_name']) ?>
                                                                </td>
                                                                <td>
                                                                    <?= htmlspecialchars($row['filer_mob']) ?>
                                                                </td>

                                                                <td>
                                                                    <?= htmlspecialchars($row['objection']) ?>
                                                                </td>
                                                                <td>
                                                                    <a href="aww_preview_final.php?form_id=<?= urlencode($row['form_id']) ?>"
                                                                        class="btn btn-primary btn-sm" target="_blank">
                                                                        view form <i class="fa fa-external-link"></i>
                                                                    </a>
                                                                </td>
                                                                <td>
                                                                    <a href="step1_static_verify.php?form_id=<?php echo $row['form_id'] ?>"
                                                                        class="btn btn-primary" target="_blank">
                                                                        View verification remark
                                                                        <i class="fa fa-external-link" aria-hidden="true"></i>
                                                                    </a>
                                                                </td>
                                                                <td>
                                                                    <?php if (empty($row['objection_answer'])) { ?>
                                                                        <form action="" method="POST">
                                                                            <input type="hidden" value="<?php echo $row['form_id']; ?>" name="form_id">
                                                                            <textarea name="objection_answer" id="" rows="4" class="form-control"></textarea>
                                                                            <button type="submit" name="submit_answer" class="btn btn-sm btn-primary w-100 mt-1">
                                                                                Submit
                                                                            </button>
                                                                        </form>
                                                                    <?php } else { ?>
                                                                        <p><?php echo $row['objection_answer']; ?></p>
                                                                    <?php } ?>
                                                                </td>
                                                            </tr>
                                                        <?php } ?>
                                                    </tbody>

                                                </table>
                                            </div>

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

            <?php
            include 'footer.php';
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

    <?php

    if (isset($_POST['submit_answer'])) {


        $form_id = mysqli_real_escape_string($con, $_POST['form_id']);
        $objection_answer = mysqli_real_escape_string($con, $_POST['objection_answer']);


        date_default_timezone_set("Asia/Calcutta");
        $date = date('Y-m-d H:i:s');
        $user_ip = $_SERVER['REMOTE_ADDR'];

        $sql = "UPDATE aww_objection SET objection_answer='$objection_answer', answer_submit_on='$date' WHERE form_id='$form_id'";

        $sql1 = "INSERT INTO aww_log ( id, form_id, action, fill_by, user_ip, date ) VALUES ( NULL, '$form_id', 'Answer Submit = $objection_answer', 'IT Cell', '$user_ip', '$date' )";

        $result = (mysqli_query($con, $sql) && mysqli_query($con, $sql1)) or die("Error: " . mysqli_error($con));

        if ($result) {
            echo "<script>
                Swal.fire({
                    title: 'Answer Submitted Successfully',
                    icon: 'success',
                    timer: 5000
                }).then(() => {
                    window.location.href = 'aww_objection_answer.php';
                });
            </script>";
        } else {
            echo "<script>
                Swal.fire({
                    title: 'Something went wrong',
                    text: 'Error: 527',
                    icon: 'error'
                }).then(() => {
                    window.location.href = 'aww_objection_answer.php';
                });
            </script>";
        }
    }
    ?>
</body>

</html>