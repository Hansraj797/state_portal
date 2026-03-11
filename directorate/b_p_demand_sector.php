<!doctype html>
<html lang="en">


<?php require 'head.php'; ?>
<style>
    /* Button styles */
    .export-button {
        width: 120px;
        padding: 5px 10px;
        background-color: #0e2a3abf;
        /* Green background */
        color: white;
        /* White text */
        border: none;
        /* Remove default border */
        border-radius: 5px;
        /* Rounded corners */
        font-size: 14px;
        /* Font size */
        cursor: pointer;
        /* Pointer cursor on hover */
        transition: background-color 0.3s ease;
        /* Smooth transition */
    }

    /* Hover effect */
    .export-button:hover {
        background-color: #b8dbefbf;
        color: black;
        /* Darker green on hover */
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
                                                <i class="mdi mdi-human-male-child"></i>
                                            </span>
                                        </div>

                                        <div class="flex-grow-1 overflow-hidden ms-4">
                                            <h3 class="fs-4 flex-grow-1 mb-3 text-center">Bal Poshan Demand Data | Sector Wise
                                            </h3>
                                        </div>
                                    </div>

                                    <br>
                                    <form method="POST" action="" class="form-inline">
                                        <!-- <label>District-wise</label> -->
                                        <div class="row">
                                            <div class="row col-md-12">
                                                <div class="col-md-3">
                                                    <label>Choose Financial Year</label>
                                                    <select name="fin_year" class="form-select" required>
                                                        <option selected disabled value="">Select Year</option>
                                                        <option value="2024-25">2024-2025</option>
                                                        <option value="2025-26">2025-2026</option>
                                                        <option value="2026-27">2026-2027</option>
                                                    </select>
                                                </div>
                                                <div class="col-md-3">
                                                    <label>Choose Quarter</label>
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
                                    } else {
                                        $_SESSION['quarter_filter'] = 'All';
                                        $_SESSION['fin_year'] = $fin_year = '2025-26';
                                    }
                                    ?>
                                    <br>
                                    <h4 class="text-center mb-4">For the year : <span style="color:red"><?= $fin_year; ?></span> and Quarter : <span style="color:red"><?= $_SESSION['quarter_filter'] ?></span></h4>
                                    <table id="datatable-buttons"
                                        class="table table-striped table-bordered dt-responsive nowrap"
                                        style="border-collapse: collapse; border-spacing: 0; width: 100%; font-size:11px;">
                                        <thead>
                                            <tr>
                                                <th>S.no</th>
                                                <th>District</th>
                                                <th>Project</th>
                                                <th>Sector</th>
                                                <th>Financial Year</th>
                                                <th>Quarter</th>
                                                <th>Total Beneficiary</th>
                                                <th>Egg Beneficiary</th>
                                                <th>Non Egg Eating Beneficiary</th>
                                                <th>Status</th>
                                                <th>Status(CDPO)</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                            $quarter_filter1 = isset($_SESSION['quarter_filter']) ? $_SESSION['quarter_filter'] : '';
                                            $rt = 0;
                                            $grand_total_kela = 0;
                                            $grand_total_egg = 0;
                                            $grand_total_no_egg = 0;

                                            $district_query = "SELECT DISTINCT district FROM sector_login";
                                            $district_result = mysqli_query($con, $district_query) or die("Error: database not connected");

                                            while ($district_row = mysqli_fetch_array($district_result)) {
                                                $district = $district_row['district'];
                                                $district_kela = 0;
                                                $district_egg = 0;
                                                $district_no_egg = 0;

                                                $project_query = "SELECT DISTINCT project_name FROM sector_login WHERE district='$district'";
                                                $project_result = mysqli_query($con, $project_query) or die("Error: database not connected");

                                                while ($project_row = mysqli_fetch_array($project_result)) {
                                                    $project_name = $project_row['project_name'];
                                                    $project_kela = 0;
                                                    $project_egg = 0;
                                                    $project_no_egg = 0;

                                                    $sector_query = "SELECT * FROM sector_login WHERE project_name='$project_name' AND district='$district'";
                                                    $sector_result = mysqli_query($con, $sector_query) or die("Error: database not connected");

                                                    while ($sector_row = mysqli_fetch_array($sector_result)) {
                                                        $sector = $sector_row['sector'];
                                                        $kela_bene = 0;
                                                        $egg_bene = 0;
                                                        $not_egg_bene = 0;
                                                        $sec_status = '-';
                                                        $cdpo_status = '-';

                                                        if ($quarter_filter1 == 'All') {
                                                            $demand_query = "SELECT * FROM b_p_demand WHERE sector='$sector' and fin_yr='$fin_year'";
                                                        } else {
                                                            $demand_query = "SELECT * FROM b_p_demand WHERE qtr_dmd = '$quarter_filter1' AND sector='$sector' and fin_yr='$fin_year'";
                                                        }
                                                        $demand_result = mysqli_query($con, $demand_query) or die("Error: database not connected");

                                                        while ($demand_row = mysqli_fetch_array($demand_result)) {
                                                            $kela_bene += $demand_row['kela_chips_bene'];
                                                            $egg_bene += $demand_row['egg_bene'];
                                                            $not_egg_bene += $demand_row['not_eat_egg_bene'];
                                                            $sec_status = $demand_row['sec_status'];
                                                            $cdpo_status = $demand_row['cdpo_status'];
                                                            $fin_year = $demand_row['fin_yr'];
                                                        }

                                                        $project_kela += $kela_bene;
                                                        $project_egg += $egg_bene;
                                                        $project_no_egg += $not_egg_bene;
                                                        $rt++;

                                                        echo "<tr>
    <td>$rt</td>
    <td>$district</td>
    <td>$project_name</td>
    <td>$sector</td>
    <td>$fin_year</td>
    <td>$quarter_filter1</td>
    <td>" . ($sec_status == '-' ? "<span style='color:red;'>Pending</span>" : $kela_bene) . "</td>
    <td>" . ($sec_status == '-' ? "<span style='color:red;'>Pending</span>" : $egg_bene) . "</td>
    <td>" . ($sec_status == '-' ? "<span style='color:red;'>Pending</span>" : $not_egg_bene) . "</td>
    <td>$sec_status</td>
    <td>$cdpo_status</td>
</tr>";
                                                    }

                                                    echo "<tr style='font-weight:bold; background-color:#d0d0d0;'>
                    <td>$rt</td>
                    <td>Total for Project: $project_name</td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td>$project_kela</td>
                    <td>$project_egg</td>
                    <td>$project_no_egg</td>
                    <td></td>
                    <td></td>
                </tr>";

                                                    $district_kela += $project_kela;
                                                    $district_egg += $project_egg;
                                                    $district_no_egg += $project_no_egg;
                                                }

                                                echo "<tr style='font-weight:bold; background-color:#c0c0c0;'>
                <td>$rt</td>
                <td>Total for District: $district</td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td>$district_kela</td>
                <td>$district_egg</td>
                <td>$district_no_egg</td>
                <td></td>
                <td></td>
            </tr>";

                                                $grand_total_kela += $district_kela;
                                                $grand_total_egg += $district_egg;
                                                $grand_total_no_egg += $district_no_egg;
                                            }

                                            echo "<tr style='font-weight:bold; background-color:#b0b0b0;'>
            <td>$rt</td>
            <td>Grand Total</td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td>$grand_total_kela</td>
            <td>$grand_total_egg</td>
            <td>$grand_total_no_egg</td>
            <td></td>
            <td></td>
        </tr>";
                                            ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>

                        <!-- END ROW -->

                    </div>
                    <!-- container-fluid -->
                </div>
            </div>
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
                            data-bsStyle="assets/css/bootstrap-dark.min.css"
                            data-appStyle="assets/css/app-dark.min.html">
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
        <script>
            function exportTableToExcel(tableID, filename = '') {
                var downloadLink;
                var dataType = 'application/vnd.ms-excel';
                var tableSelect = document.getElementById(tableID);
                var tableHTML = tableSelect.outerHTML.replace(/ /g, '%20');

                // Specify file name
                filename = filename ? filename + '.xls' : 'POSHAN_Abhiyaan_Project_Report.xls';

                // Create download link element
                downloadLink = document.createElement("a");

                document.body.appendChild(downloadLink);

                if (navigator.msSaveOrOpenBlob) {
                    var blob = new Blob(['\ufeff', tableHTML], {
                        type: dataType
                    });
                    navigator.msSaveOrOpenBlob(blob, filename);
                } else {
                    // Create a link to the file
                    downloadLink.href = 'data:' + dataType + ', ' + tableHTML;

                    // Setting the file name
                    downloadLink.download = filename;

                    //triggering the function
                    downloadLink.click();
                }
            }
        </script>
</body>

</html>