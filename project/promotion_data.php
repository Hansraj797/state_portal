<!doctype html>
<html lang="en">
<?php require 'head.php'; ?>
<body data-sidebar="colored">

    <!-- <body data-layout="horizontal" data-topbar="dark"> -->

    <!-- Begin page -->
    <div id="layout-wrapper">
        <?php require 'navbar.php'; ?>
        <style>
            .editable {
                cursor: pointer;
            }

            .edit-input {
                width: 100%;
                box-sizing: border-box;
            }
        </style>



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
                                                <i class="ri-building-line"></i>
                                            </span>
                                        </div>
                                        <div class="flex-grow-1 overflow-hidden ms-4">
                                            <h3 class="fs-4 flex-grow-1 mb-3">Sector | Anganwadi Worker Verification Stats</h3>

                                        </div>
                                    </div>

                                    <div class="table-responsive">
                                        <table id="datatable-buttons"
                                            class="table table-striped table-bordered dt-responsive nowrap"
                                            style="border-collapse: collapse; border-spacing: 0; width: 100%;">
                                            <thead>
                                                <tr>
                                                    <th>Sector</th>
                                                    <th>AWC Center</th>
                                                    <th>Verified Forms</th>
                                                    <th>Unverified by supervisor</th>
                                                    <th>Unfilled Forms</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php
                                                $project_code = $_SESSION['project_code'];
                                                $district = $_SESSION['district'];
                                                $db_n = strtolower($district);
                                                $db_name = $db_n;
                                                $project_code = mysqli_real_escape_string($con, $project_code);

                                                $sql4 = "SELECT DISTINCT sector FROM $db_name WHERE project='$project_code'";
                                                $result4 = mysqli_query($con, $sql4) or die("Error: database not connected");

                                                while ($row4 = mysqli_fetch_array($result4)) {
                                                    $sector = $row4['sector'];


                                                    $awc = 0;
                                                    
 $final = 0;
                                                    $unverified = 0;
                                                    $unfilled = 0;
                                                    $sql = "SELECT * FROM $db_name WHERE sector='$sector' AND project='$project_code'";
                                                    $result = mysqli_query($con, $sql) or die("Error: database not connected");

                                                    while ($row = mysqli_fetch_array($result)) {
                                                       
                                                        $awc_code = $row['awc_code'];

                                                        if ($awc_code != '') {
                                                            $awc++;
                                                        }


                                                        $sql2 = "SELECT * FROM aww_step3 WHERE awc_code='$awc_code'";
                                                        $result2 = mysqli_query($con, $sql2) or die("Error: database not connected");

                                                        while ($row2 = mysqli_fetch_array($result2)) {
                                                            $status = $row2['status'];
                                                             $fill_by = $row2['fill_by'];
                                                            if ($status == 'Final' && ($fill_by == 'Supervisor' || $fill_by == 'Verified')) {
                                                                $final++;
                                                            }
                                                            else if ($fill_by == 'Center') {
                                                                $unverified++;
                                                            } else if ($fill_by == '') {
                                                                $unfilled++;
                                                            }
                                                        }

                                                    }
                                                    ?>
                                                    <tr>
                                                        <td><?= $sector; ?></td>
                                                        <td><?= $awc; ?></td>
                                                        <td><?= $final; ?></td>
                                                        <td><?= $unverified; ?></td>
                                                        <td><?= $unfilled; ?></td>
                                                    </tr>
                                                <?php } ?>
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
</body>

</html>