<!doctype html>
<html lang="en">

<?php require 'head.php'; ?>
<style>
    .table-scroll {
        /* max-height: 700px; */
        overflow-y: auto;
        position: relative;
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
                                    <form class="row gy-2 gx-3 align-items-center mb-4" action="" method="post">

                                        <div class="col-auto">
                                            <label class="visually-hidden">Choose Caste</label>
                                            <input class="form-control" name="awc_code" placeholder="Enter anganwadi code">
                                        </div>

                                        <div class="col-auto">
                                            <button type="submit" name="filter_d"
                                                class="btn btn-primary">Submit</button>
                                        </div>
                                    </form>
                                    <?php
                                    $awc_code = '';

                                    if (isset($_POST['filter_d'])) {
                                        $awc_code = $_POST['awc_code'];
                                    } else if (isset($_GET['awc_code'])) {
                                        $awc_code = $_GET['awc_code'];
                                    }
                                    if ($awc_code != '') {

                                    ?>
                                        <div class="table-responsive">
                                            <div class="table-scroll">
                                                <?php

                                                // Main query
                                                $sql = "
SELECT 
    t1.form_id, 
    t1.awc_name, 
    t1.awc_code, 
    t1.filer_name, 
    t1.filer_mob,
    t1.adhar_no, 
    t1.project_name, 
    t1.district, 
    t1.sector, 
    t1.status AS status1, 
    t2.status AS status2,
    t3.status AS status3,
    t4.status AS status1_other,
    t5.status AS status2_other
FROM aww_step1 AS t1
JOIN aww_step3 AS t3 
    ON t3.form_id = t1.form_id 
LEFT JOIN aww_step2 AS t2 
    ON t2.form_id = t1.form_id
LEFT JOIN aww_step1_other AS t4 
    ON t4.form_id = t1.form_id
LEFT JOIN aww_step2_other AS t5 
    ON t5.form_id = t1.form_id
WHERE t1.awc_code = '$awc_code'
";



                                                $res = mysqli_query($con, $sql) or die('MySQL Error: ' . mysqli_error($con));
                                                ?>

                                                <!-- MAIN TABLE -->
                                                <div class="table-responsive">
                                                    <table id="datatable-buttons" class="table table-bordered table-striped align-middle text-center">
                                                        <thead class="table-primary">
                                                            <tr>
                                                                <th>S.No</th>
                                                                <th>Form ID</th>
                                                                <th>District</th>
                                                                <th>Project</th>
                                                                <th>Sector</th>
                                                                <th>AWC Name</th>
                                                                <th>AWC Code</th>
                                                                <th>Worker Name</th>
                                                                <th>Mobile</th>
                                                                <th>Aadhar</th>
                                                                <th>View</th>
                                                                <th>Step1</th>
                                                                <th>Step1 Other</th>
                                                                <th>Step2</th>
                                                                <th>Step2 Other</th>
                                                                <th>Step3</th>
                                                                <th>Action</th>
                                                                <th>Delete Form</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            <?php
                                                            $rt = 1;
                                                            while ($row = mysqli_fetch_assoc($res)):
                                                            ?>
                                                                <tr>
                                                                    <td><?= $rt++ ?></td>
                                                                    <td>
                                                                        <a target="_blank" href="aww_preview.php?form_id=<?php echo $row['form_id']; ?>">
                                                                            <?= htmlspecialchars($row['form_id']) ?>
                                                                        </a>
                                                                    </td>
                                                                    <td><?= htmlspecialchars($row['district']) ?></td>
                                                                    <td><?= htmlspecialchars($row['project_name']) ?></td>
                                                                    <td><?= htmlspecialchars($row['sector']) ?></td>
                                                                    <td><?= htmlspecialchars($row['awc_name']) ?></td>
                                                                    <td><?= htmlspecialchars($row['awc_code']) ?></td>

                                                                    <td><?= htmlspecialchars($row['filer_name']) ?></td>
                                                                    <td><?= htmlspecialchars($row['filer_mob']) ?></td>
                                                                    <td><?= htmlspecialchars($row['adhar_no']) ?></td>
                                                                    <td>
                                                                        <a target="_blank" href="aww_preview.php?form_id=<?= $row['form_id'] ?>">
                                                                            view Form
                                                                        </a>
                                                                    </td>
                                                                    <td><?= htmlspecialchars($row['status1']) ?></td>
                                                                    <td><?= htmlspecialchars($row['status1_other']) ?></td>
                                                                    <td><?= htmlspecialchars($row['status2']) ?></td>
                                                                    <td><?= htmlspecialchars($row['status2_other']) ?></td>
                                                                    <td><?= htmlspecialchars($row['status3']) ?></td>
                                                                    <td>
                                                                        <a class="btn btn-primary"
                                                                            href="view_form_awc.php?form_id=<?= $row['form_id'] ?>&awc_code=<?= urlencode($awc_code) ?>">
                                                                            Form Return
                                                                        </a>
                                                                    </td>

                                                                    <td>
                                                                        <a class="btn btn-danger" target="_blank" href="remove_aww.php?form_id=<?= $row['form_id'] ?>">
                                                                            Form Delete
                                                                        </a>
                                                                    </td>
                                                                </tr>
                                                            <?php endwhile; ?>
                                                        </tbody>
                                                    </table>
                                                </div>

                                            </div>
                                        </div>

                                    <?php } ?>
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

    <?php
    if (isset($_GET['form_id'])) {
        $form_id = $_GET['form_id'];
        $sql = "UPDATE aww_step1 SET status='Active' WHERE form_id='$form_id'";
        $sql1 = "UPDATE aww_step1_other SET status='' WHERE form_id='$form_id'";
        $sql2 = "UPDATE aww_step2 SET status='' WHERE form_id='$form_id'";
        $sql3 = "UPDATE aww_step2_other SET status='' WHERE form_id='$form_id'";
        $sql4 = "UPDATE aww_step3 SET status='' WHERE form_id='$form_id'";


        if (mysqli_query($con, $sql) && mysqli_query($con, $sql1) && mysqli_query($con, $sql2) && mysqli_query($con, $sql3) && mysqli_query($con, $sql4)) {
            echo "<script>alert('Form Returned from Delete Successfully')</script>";
            echo "<script>window.open('view_form_awc.php?awc_code=$awc_code','_self')</script>";
        } else {
            echo "<script>alert('Something went Wrong... please logout and try again')</script>";
            echo "<script>window.open('view_form_awc.php','_self')</script>";
        }
    }
    ?>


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