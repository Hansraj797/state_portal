<!doctype html>
<html lang="en">


<?php require 'head.php'; ?>
<?php require 'counter.php'; ?>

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


                        <div class="col-xl-6 col-md-6">
                            <div class="card">
                                <div class="card-body">
                                    <div class="d-flex align-items-center">
                                        <div class="flex-grow-1 overflow-hidden ms-4 text-center">
                                            <p class="text-muted text-truncate font-size-15 mb-2"><a
                                                    href="our_cdpo.php"> Total Project</a></p>
                                            <h3 class="fs-4 flex-grow-1 mb-3"><a
                                                    href="our_cdpo.php"><?= $proj ?></a><span
                                                    class="text-muted font-size-16"></span></h3>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-xl-6 col-md-6">
                            <div class="card">
                                <div class="card-body">
                                    <div class="d-flex align-items-center">
                                        <div class="flex-grow-1 overflow-hidden ms-4 text-center">
                                            <p class="text-muted text-truncate font-size-15 mb-2"><a
                                                    href="our_sector.php"> Total Sector</a></p>
                                            <h3 class="fs-4 flex-grow-1 mb-3"><a
                                                    href="our_sector.php"><?= $sect ?></a><span
                                                    class="text-muted font-size-16"></span></h3>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- END ROW -->

                    <div class="page-title-box align-self-center d-none d-md-block">
                        <h4 class="page-title mb-0" style="text-align:center;">Our Schemes & Beneficiaries</h4><br>
                    </div>

                    <div class="row">
                        <?php
                        $tot_ben_2025 = 0;
                        $district = $_SESSION['district'];

                        $sql = "SELECT SUM(child_born) AS total_child_born FROM maha_ben_2024 WHERE fin_year = '2025-2026' AND district = '$district'";

                        $result = mysqli_query($con, $sql) or die("Error: Database not connected");

                        if ($row = mysqli_fetch_assoc($result)) {
                            $tot_ben_2025 = $row['total_child_born'] ?? 0;
                        }

                        $tot_ben_2024 = 0;
                        $sql1 = "SELECT SUM(child_born) AS total_child_born FROM maha_ben_2024 WHERE fin_year = '2024-2025' AND district = '$district'";

                        $result1 = mysqli_query($con, $sql1) or die("Error: Database not connected");

                        if ($row1 = mysqli_fetch_assoc($result1)) {
                            $tot_ben_2024 = $row1['total_child_born'] ?? 0;
                        }
                        ?>
                        <div class="col-xl-4 col-md-4">
                            <div class="card">
                                <div class="card-body">
                                    <div class="d-flex align-items-center">
                                        <div class="flex-grow-1 overflow-hidden ms-4 text-center">
                                            <p class="text-muted text-truncate font-size-15 mb-2">
                                                <a>Distributed Mahalakshmi Kit (2024-2025)</a>
                                            </p>
                                            <h3 class="fs-4 flex-grow-1 mb-3">
                                                <a href="distri_kit_project.php"><?php echo $tot_ben_2024; ?></a>
                                                <span class="text-muted font-size-16"></span>
                                            </h3>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-xl-4 col-md-4">
                            <div class="card">
                                <div class="card-body">
                                    <div class="d-flex align-items-center">
                                        <div class="flex-grow-1 overflow-hidden ms-4 text-center">
                                            <p class="text-muted text-truncate font-size-15 mb-2">
                                                <a>Distributed Mahalakshmi Kit (2025-2026)</a>
                                            </p>
                                            <h3 class="fs-4 flex-grow-1 mb-3">
                                                <a href="distri_kit_project.php"><?php echo $tot_ben_2025; ?></a>
                                                <span class="text-muted font-size-16"></span>
                                            </h3>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-xl-4 col-md-4">
                            <div class="card">
                                <div class="card-body">
                                    <div class="d-flex align-items-center">
                                        <div class="flex-grow-1 overflow-hidden ms-4 text-center">
                                            <p class="text-muted text-truncate font-size-15 mb-2">
                                                <a>Anganwadi Establishment Stats</a>
                                            </p>
                                            <p class="fs-4 flex-grow-1 mb-3">
                                                <a href="verification_aw.php" title="View Establishment Data">
                                                    View <i class="fa fa-external-link" aria-hidden="true"></i>
                                                </a>
                                            </p>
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