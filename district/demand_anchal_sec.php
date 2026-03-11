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
                                            <h3 class="fs-4 flex-grow-1 mb-3">District Wise Stock Demand : Anchal Amrit
                                                Yojana</h3>

                                        </div>

                                    </div>
                                    <form class="row align-items-center g-3 mt-2" action="" method="post">
                                        <div class="col-md-3">
                                            <select name="fin_year" class="form-select" required>
                                                <option selected disabled value="">Select Financial Year</option>
                                                <option value="2024-25">2024-2025</option>
                                                <option value="2025-26">2025-2026</option>
                                                <option value="2026-27">2026-2027</option>
                                            </select>
                                        </div>

                                        <div class="col-md-3">
                                            <select name="quarter_filter" class="form-control">
                                                <option selected disabled value=""> Select Any One
                                                </option>
                                                <option value="All">All Quarters</option>
                                                <option value="Apr-May-June">First Quarter(Apr/May/June)
                                                </option>
                                                <option value="July-Aug-Sept">Second
                                                    Quarter(July/Aug/Sept)</option>
                                                <option value="Oct-Nov-Dec">Third
                                                    Quarter(Oct/Nov/Dec)
                                                </option>
                                                <option value="Jan-Feb-March">Fourth
                                                    Quarter(Jan/Feb/March)</option>
                                            </select>
                                        </div>

                                        <div class="col-md-auto">
                                            <button type="submit" name="filter_m" class="btn btn-primary">View Demand</button>
                                        </div>
                                    </form>
                                    <?php
                                    if (isset($_POST['filter_m'])) {
                                        $quarter_filter = $_POST['quarter_filter'];
                                        $_SESSION['quarter_filter'] = $quarter_filter;

                                        $_SESSION['fin_year'] = $fin_year = $_POST['fin_year'];
                                    } else {
                                        $_SESSION['quarter_filter'] = 'All';
                                        $_SESSION['fin_year'] = $fin_year = '2025-26';
                                    }
                                    ?>
                                    <h4 class="text-center mb-4 mt-4">For the year : <span style="color:red"><?= $fin_year; ?></span> and Quarter : <span style="color:red"><?= $_SESSION['quarter_filter'] ?></span></h4>

                                    <div class="table-responsive">
                                        <?php
                                        $quarter_filter1 = isset($_SESSION['quarter_filter']) ? $_SESSION['quarter_filter'] : '';
                                        if ($quarter_filter1 == 'All') { ?>
                                            <table id="datatable-buttons"
                                                class="table table-striped table-bordered dt-responsive nowrap"
                                                style="border-collapse: collapse; border-spacing: 0; width: 100%;">
                                                <thead>

                                                    <tr>
                                                        <th>S.no</th>
                                                        <th>District</th>
                                                        <th>Project</th>
                                                        <th>Sector</th>
                                                        <th>Quarter</th>
                                                        <th>Beneficiary</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <?php
                                                    $district1 = $_SESSION['district'];
                                                    $rt = 1;
                                                    $t_bene = 0;

                                                    $sqler = "SELECT * FROM sector_login where district='$district1'";
                                                    $resulter = mysqli_query($con, $sqler) or die("Error:databaase not conected");
                                                    while ($rower = mysqli_fetch_array($resulter)) {
                                                        $sdname = $rower['district'];
                                                        $project_name = $rower['project_name'];
                                                        $sector = $rower['sector'];
                                                        $beneficiary = 0;
                                                        $milk = 0;
                                                        $avl_month = '-';
                                                        $sqler1 = "SELECT * FROM a_m_demand where district='$sdname' and project_name='$project_name' and sector='$sector' and fin_yr='$fin_year'";

                                                        $resulter1 = mysqli_query($con, $sqler1) or die("Error:databaase not conected 123");
                                                        while ($rower1 = mysqli_fetch_array($resulter1)) {
                                                            $beneficiary += $rower1['milk_bene'];
                                                            $milk += $rower1['avl_milk'];
                                                            $avl_month = $rower1['avl_month'];
                                                        }
                                                        $t_bene += $beneficiary;
                                                        ?>
                                                        <tr>
                                                            <td><?php echo $rt++; ?></td>
                                                            <td><?php echo $district1; ?></td>
                                                            <td><?php echo $rower['project_name'] ?></td>
                                                            <td><?php echo $sector;?></td>
                                                            <td><?php echo $quarter_filter1 ?></td>

                                                            <td>
                                                                <?php
                                                                if ($beneficiary != 0) {
                                                                    ?>
                                                                    <strong style="color:blue;"><?= $beneficiary; ?></strong>
                                                                <?php } else {
                                                                    echo '-';
                                                                } ?>
                                                            </td>
                                                        </tr>
                                                    <?php } ?>
                                                </tbody>
                                                <tfoot>
                                                    <tr style="font-weight: bold;">
                                                        <td colspan="5" style="text-align:center;">Total</td>
                                                        <td><?php echo $t_bene; ?></td>
                                                    </tr>
                                                </tfoot>
                                            </table>

                                        <?php } else { ?>
                                            <table id="datatable-buttons"
                                                class="table table-striped table-bordered dt-responsive nowrap"
                                                style="border-collapse: collapse; border-spacing: 0; width: 100%;">
                                                <thead>

                                                    <tr>
                                                        <th>S.no</th>
                                                        <th>District</th>
                                                        <th>Project</th>
                                                        <th>Sector</th>
                                                        <th>Available quantity of last Quarter (In kg)</th>
                                                        <th>Quarter</th>
                                                        <th>Beneficiary</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <?php
                                                    $district1 = $_SESSION['district'];
                                                    $quarter_filter1 = isset($_SESSION['quarter_filter']) ? $_SESSION['quarter_filter'] : '';
                                                    $rt = 1;
                                                    $t_bene = 0;
                                                    $t_milk = 0;

                                                    $sqler = "SELECT * FROM sector_login where district='$district1'";
                                                    $resulter = mysqli_query($con, $sqler) or die("Error:databaase not conected");
                                                    while ($rower = mysqli_fetch_array($resulter)) {
                                                        $sdname = $rower['district'];
                                                        $project_name = $rower['project_name'];
                                                        $sector = $rower['sector'];
                                                        $beneficiary = 0;
                                                        $milk = 0;
                                                        $avl_month = '-';
                                                            $sqler1 = "SELECT * FROM a_m_demand where district='$sdname' and project_name='$project_name' and sector='$sector' and qtr_dmd='$quarter_filter1' and fin_yr='$fin_year'";
                                                        
                                                        $resulter1 = mysqli_query($con, $sqler1) or die("Error:databaase not conected 123");
                                                        while ($rower1 = mysqli_fetch_array($resulter1)) {
                                                            $beneficiary += $rower1['milk_bene'];
                                                            $milk += $rower1['avl_milk'];
                                                            $avl_month = $rower1['avl_month'];
                                                        }
                                                        $t_bene += $beneficiary;
                                                        $t_milk += $milk;
                                                        ?>
                                                        <tr>
                                                            <td><?php echo $rt++; ?></td>
                                                            <td><?php echo $district1; ?></td>
                                                            <td><?php echo $rower['project_name'] ?></td>
                                                            <td><?php echo $sector ; ?></td>

                                                            <td> <strong style="color:blue;"><?= $milk; ?></strong></td>
                                                            <td><?php echo $quarter_filter1 ?></td>

                                                            <td>
                                                                <?php
                                                                if ($beneficiary != 0) {
                                                                    ?>
                                                                    <strong style="color:blue;"><?= $beneficiary; ?></strong>
                                                                <?php } else {
                                                                    echo '-';
                                                                } ?>
                                                            </td>
                                                        </tr>
                                                    <?php } ?>
                                                </tbody>
                                                <tfoot>
                                                    <tr style="font-weight: bold;">
                                                        <td colspan="4" style="text-align:center;">Total</td>
                                                        <td><?php echo $t_milk; ?></td>
                                                        <td></td>
                                                        <td><?php echo $t_bene; ?></td>
                                                    </tr>
                                                </tfoot>
                                            </table>
                                        <?php }
                                        ?>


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