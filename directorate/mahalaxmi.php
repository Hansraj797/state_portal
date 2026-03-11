<!doctype html>
<html lang="en">

<?php require 'head.php'; ?>

<body data-sidebar="colored">

    <!-- <body data-layout="horizontal" data-topbar="dark"> -->

    <!-- Begin page -->
    <div id="layout-wrapper">
        <?php require 'navbar.php'; ?>

        <?php
        $kit_dis = 0;
        $sqler = "SELECT * FROM maha_ben_2024";
        $resulter = mysqli_query($con, $sqler) or die("Error:databaase not conected 123");
        while ($rower = mysqli_fetch_array($resulter)) {
            $kit_dis += $rower['child_born'];
        }
        ?>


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
                                            <h4 class="fs-4 flex-grow-1 mb-3 text-center text-info"><span
                                                    style="background-color:yellow">Total Kits Distributed :
                                                    <?= $kit_dis ?></span><br>
                                                <small class="text-danger" style="font-size:12px;">Note: Kits are
                                                    distributed per Child Born</small>
                                            </h4>

                                        </div>

                                    </div>
                                    <form method="POST" action="" class="form-inline">
                                        <div class="row">
                                            <div class="row col-md-12">
                                                <div class="col-md-3">
                                                    <label>Choose Financial Year</label>
                                                    <select name="fin_year" class="form-select" required>
                                                        <option selected disabled value="">Select Year</option>
                                                        <option value="2024-2025">2024-2025</option>
                                                        <option value="2025-2026">2025-2026</option>
                                                        <option value="2026-2027">2026-2027</option>
                                                    </select>
                                                </div>
                                                <div class="col-md-3">
                                                    <label>Choose Quarter</label>
                                                    <select name="quarter_filter" class="form-control">
                                                        <option selected disabled value=""> Select Any One
                                                        </option>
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
                                        $_SESSION['fin_year'] = $fin_year = $_POST['fin_year'];
                                        ?>
                                        <h3 style="text-align:center;" class="mt-4">Report For Financial Year -
                                                <?php echo $fin_year; ?> || Quarter - <?php echo $quarter_filter;?>
                                            </h3>
                                        <div class="table-responsive">
                                            <table id="datatable-buttons"
                                                class="table table-striped table-bordered dt-responsive nowrap"
                                                style="border-collapse: collapse; border-spacing: 0; width: 100%;">
                                                <thead>
                                                    <tr>
                                                        <th>S.no</th>
                                                        <th>District</th>
                                                        <th>Project</th>
                                                        <th>Sector</th>
                                                        <th>AWC Name</th>
                                                        <th>Name</th>
                                                        <th>DOB</th>
                                                        <th>Mobile</th>
                                                        <th>Adhar Num</th>
                                                        <th>Delivery Date</th>
                                                        <th>Kit Distribution Date</th>
                                                        <th>No of Child Born</th>
                                                        <th>Caste Category</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <?php
                                                    $quarter_filter1 = $_SESSION['quarter_filter'] ?? '';

                                                    $quarters = [
                                                        'Apr-May-Jun' => ['Apr', 'May', 'Jun'],
                                                        'Jul-Aug-Sep' => ['Jul', 'Aug', 'Sep'],
                                                        'Oct-Nov-Dec' => ['Oct', 'Nov', 'Dec'],
                                                        'Jan-Feb-Mar' => ['Jan', 'Feb', 'Mar'],
                                                    ];

                                                    $months = $quarters[$quarter_filter1] ?? [];
                                                    $month_list = "'" . implode("','", $months) . "'";

                                                    $kit_dis = 0;
                                                    $rt = 1;

                                                   $sql = " SELECT kit_date, district, project, sector, awc_name, name, dob,  ben_mob, adhar_num, del_date, child_born, caste_category FROM maha_ben_2024 WHERE fin_year = '$fin_year' AND month IN ($month_list) ORDER BY district, project, FIELD(month,'Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec', 'Jan','Feb','Mar') ";

                                                    $res = mysqli_query($con, $sql) or die("Error:database not connected 123");

                                                    if ($res && mysqli_num_rows($res) > 0) {
                                                        $rows = mysqli_fetch_all($res, MYSQLI_ASSOC);

                                                        $output = '';
                                                        foreach ($rows as $row) {
                                                            $kit_dis += (int) $row['child_born'];
                                                            $output .= "<tr>
                                                                <td>{$rt}</td>
                                                                <td>{$row['district']}</td>
                                                                <td>{$row['project']}</td>
                                                                <td>{$row['sector']}</td>
                                                                <td>{$row['awc_name']}</td>
                                                                <td>{$row['name']}</td>
                                                                <td>{$row['dob']}</td>
                                                                <td>{$row['ben_mob']}</td>
                                                                <td>{$row['adhar_num']}</td>
                                                                <td>{$row['del_date']}</td>
                                                                <td>{$row['kit_date']}</td>
                                                                <td>{$row['child_born']}</td>
                                                                <td>{$row['caste_category']}</td>
                                                            </tr>";
                                                            $rt++;
                                                        }
                                                        echo $output;
                                                    }
                                                    ?>
                                                </tbody>
                                            </table>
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