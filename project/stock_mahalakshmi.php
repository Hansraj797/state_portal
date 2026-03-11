<!doctype html>
<html lang="en">


<?php require 'head.php'; ?>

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
                                                <i class="ri-stack-fill"></i>
                                            </span>
                                        </div>
                                        <div class="flex-grow-1 overflow-hidden ms-4">
                                            <h3 class="fs-4 flex-grow-1 mb-3">Sector Wise Distribution : Mahalakshmi kit
                                                Yojana</h3>

                                        </div>

                                    </div><br>
                                    <form method="POST" action="" class="form-inline">
                                        <!-- <label>District-wise</label> -->
                                        <div class="row">
                                            <div class="row col-md-12">

                                                <div class="col-md-3">
                                                    <label>Choose Financial Year</label>
                                                    <select name="fin_year" class="form-control">
                                                        <option selected disabled value=""> Select Any One
                                                        </option>
                                                        <option value="2024-2025">2024-2025</option>
                                                        <option value="2025-2026">2025-2026</option>
                                                    </select>
                                                </div>
                                                <div class="col-md-3">
                                                    <label>Choose Quarter</label>
                                                    <select name="quarter_filter" class="form-control">
                                                        <option selected disabled value=""> Select Any One
                                                        </option>
                                                        <option value="All">All Quarters</option>
                                                        <option value="Apr-May-Jun">First Quarter(Apr/May/June)
                                                        </option>
                                                        <option value="Jul-Aug-Sep">Second
                                                            Quarter(July/Aug/Sept)</option>

                                                        <option value="Oct-Nov-Dec">Third
                                                            Quarter(Oct/Nov/Dec)
                                                        </option>
                                                        <option value="Jan-Feb-Mar">Fourth
                                                            Quarter(Jan/Feb/March)</option>

                                                    </select>
                                                </div>

                                                <div class="col-md-3">
                                                    <label>&nbsp;</label><br>
                                                    <input type="submit" class="btn btn-warning" name="date_filter"
                                                        value="Filter Now">
                                                </div>

                                            </div>
                                        </div>
                                    </form>

                                    <?php
                                    if (isset($_POST['date_filter']) && isset($_POST['quarter_filter'])) {
                                        $quarter_filter = $_POST['quarter_filter'];
                                        $_SESSION['quarter_filter'] = $quarter_filter;

                                        $fin_year = $_POST['fin_year'];
                                        $_SESSION['fin_year'] = $fin_year;
                                    } else {
                                        $_SESSION['quarter_filter'] = 'All';
                                        $_SESSION['fin_year'] = '2025-2026';
                                    }
                                    ?>
                                    <br>
                                    <h4 style="text-align:center; color:blue;">For the financial year of
                                        <?= $_SESSION['fin_year']; ?> and Quarter of -
                                        <?= $_SESSION['quarter_filter']; ?>
                                    </h4>
                                    <div class="table-responsive">
                                        <table class="table table-striped table-bordered dt-responsive nowrap"
                                            style="border-collapse: collapse; border-spacing: 0; width: 100%;">
                                            <thead>

                                                <tr>
                                                    <th>S.no</th>
                                                    <th>District</th>
                                                    <th>Project name</th>
                                                    <th>Sector</th>
                                                    <th>Quarter</th>
                                                    <th>Distributed Kits</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php
                                                $quarter = isset($_SESSION['quarter_filter']) ? $_SESSION['quarter_filter'] : '';
                                                
                                                $fin_year = isset($_SESSION['fin_year']) ? $_SESSION['fin_year'] : '';
                                                $rt = 1;
                                                $tchild = 0;
                                                $pc = $_SESSION['project_code'];
                                                $sqler = "SELECT * FROM sector_login WHERE project_code='$pc'";
                                                $resulter = mysqli_query($con, $sqler) or die("Error: Database not connected");

                                                while ($rower = mysqli_fetch_array($resulter)) {
                                                    $sector = $rower['sector'];
                                                    $child = 0;

                                                    if ($quarter == 'All') {
                                                        $sqler1 = "SELECT * FROM maha_ben_2024 WHERE sector='$sector' and fin_year='$fin_year'";
                                                    } else {
                                                        $months = [];
                                                        if ($quarter == 'Apr-May-Jun') {
                                                            $months = ['Apr', 'May', 'Jun'];
                                                        } else if ($quarter == 'Jul-Aug-Sep') {
                                                            $months = ['Jul', 'Aug', 'Sep'];
                                                        } else if ($quarter == 'Oct-Nov-Dec') {
                                                            $months = ['Oct', 'Nov', 'Dec'];
                                                        } else if ($quarter == 'Jan-Feb-Mar') {
                                                            $months = ['Jan', 'Feb', 'Mar'];
                                                        }

                                                        // Convert month array to SQL IN() format
                                                        $month_list = "'" . implode("','", $months) . "'";

                                                        $sqler1 = "SELECT * FROM maha_ben_2024 WHERE sector = '$sector' AND month IN ($month_list) and fin_year='$fin_year'";
                                                    }

                                                    $resulter1 = mysqli_query($con, $sqler1) or die("Error: Database not connected 123");
                                                    while ($rower1 = mysqli_fetch_array($resulter1)) {
                                                        $child += $rower1['child_born'];
                                                    }

                                                    $tchild += $child;
                                                    ?>

                                                    <tr>
                                                        <td><?php echo $rt++; ?></td>
                                                        <td><?php echo $rower['district'] ?></td>
                                                        <td><?php echo $rower['project_name'] ?></td>
                                                        <td><?php echo $rower['sector'] ?></td>
                                                        <td><?php echo $quarter; ?></td>
                                                        <td>
                                                            <?php
                                                            if ($child != 0) {
                                                                ?>
                                                                <strong style="color:blue;"><?= $child; ?> kits</strong>
                                                            <?php } else {
                                                                echo '-';
                                                            } ?>
                                                        </td>

                                                    </tr>
                                                <?php } ?>
                                                <tr>
                                                    <td colspan="5" style="text-align:center;"><b>Total</b></td>
                                                    <td><b><?= $tchild ?></b></td>
                                                </tr>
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
            // if (isset($_POST['fac_sub'])) {
            //     $fc_name = $_POST['fc_name'];
            //     $fc_id = $_POST['fc_id'];
            //     $fc_district = $_POST['fc_district'];
            //     $fc_block = $_POST['fc_block'];
            //     $fc_address = $_POST['fc_address'];
            
            //     date_default_timezone_set('Asia/Kolkata');
            //     $added_on = date('d M,Y H:i:s a');
            //     $ip = $_SERVER['REMOTE_ADDR'];
            
            //     $sqler = "INSERT INTO factory VALUES('', '$fc_name', '$fc_id', '$fc_district', '$fc_block', '$fc_address', 'Active', '$ip', '$added_on', '')";
            //     $resulter = mysqli_query($con, $sqler) or die("Error:database not connected");
            //     if ($resulter) {
            //         // Success message with SweetAlert
            //         echo "<script>
            //             Swal.fire({
            //                 title: 'New Factory Added Successfully',
            //                 icon: 'success',
            //                 timer: 5000
            //             }).then((result) => {
            //                 if (result.isConfirmed) {
            //                     window.open('factory.php', '_self');
            //                 }
            //             });
            //         </script>";
            //         echo "<script>window.open('factory.php','_self')</script>";
            //     } else {
            //         // Error message with SweetAlert
            //         echo "<script>
            //             Swal.fire({
            //                 title: 'Something went wrong',
            //                 text: 'Error: 527',
            //                 icon: 'error'
            //             }).then((result) => {
            //                 if (result.isConfirmed) {
            //                     window.open('factory.php', '_self');
            //                 }
            //             });
            //         </script>";
            //     }
            // }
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