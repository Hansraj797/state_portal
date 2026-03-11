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
                                                <i class="mdi mdi-human-pregnant"></i>
                                            </span>
                                        </div>

                                        <div class="flex-grow-1 overflow-hidden ms-4">
                                            <h3 class="fs-4 flex-grow-1 mb-3 text-center">Our Beneficiaries : Mahalaxmi
                                                Kit</h3>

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
                                        <table id="datatable-buttons"
                                            class="table table-striped table-bordered dt-responsive nowrap"
                                            style="border-collapse: collapse; border-spacing: 0; width: 100%;">
                                            <!-- <h3 class="text-center text-danger">Centers of District : <?= $district ?></h3> -->
                                            <thead>
                                                <tr>
                                                    <th>S.no</th>
                                                    <th>Name</th>
                                                    <th>Kit Date</th>
                                                    <th>Caste Category</th>
                                                    <th>Mobile</th>
                                                    <th>Adhar Num</th>
                                                    <th>Delivery No.</th>
                                                    <th>Delivery date</th>
                                                    <th>No. of Child born</th>
                                                    <th>Sector</th>
                                                    <th>Project</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php
                                                $quarter = isset($_SESSION['quarter_filter']) ? $_SESSION['quarter_filter'] : '';

                                                $fin_year = isset($_SESSION['fin_year']) ? $_SESSION['fin_year'] : '';

                                                $d = $_SESSION['district'];
                                                $rt = 1;

                                                if ($quarter == 'All') {
                                                    $sqler = "SELECT * FROM maha_ben_2024 WHERE district='$d' and fin_year='$fin_year'";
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

                                                    $sqler = "SELECT * FROM maha_ben_2024 WHERE district = '$d' AND month IN ($month_list) and fin_year='$fin_year'";
                                                }
                                                 $total_childborn=0;
                                                $resulter = mysqli_query($con, $sqler) or die("Error:databaase not conected 123");
                                                while ($rower = mysqli_fetch_array($resulter)) {
                                                    $total_childborn += $rower['child_born'];
                                                    ?>
                                                    <tr>
                                                        <td><?php echo $rt++; ?></td>
                                                        <td><?php echo $rower['name'] ?></td>
                                                        <td><?php echo $rower['kit_date'] ?></td>
                                                        <td><?php echo $rower['caste_category'] ?></td>
                                                        <td>
                                                            <?php echo $rower['ben_mob']; ?>
                                                        </td>
                                                        <td>
                                                            <?php echo $rower['adhar_num']; ?>
                                                        </td>

                                                        <td><?php echo $rower['del_no'] ?></td>
                                                        <td><?php echo $rower['del_date'] ?></td>
                                                        <td><?php echo $rower['child_born'] ?></td>

                                                        <td><?php echo $rower['sector'] ?></td>
                                                        <td><?php echo $rower['project'] ?></td>
                                                    </tr>
                                                <?php } ?>
                                            </tbody>
                                        </table>
                                        
                                    </div>
                                    <h4 class="text-center text-danger">Total Number of Distributed Kits in this Quarter :
                                        <?= $total_childborn; ?></h4>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- END ROW -->

                </div>
                <!-- container-fluid -->
            </div>
            <!-- End Page-content -->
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