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
                                            <h3 class="fs-4 flex-grow-1 mb-3 text-center">Mahalaxmi Kit Distribution
                                                Data
                                            </h3>
                                        </div>
                                    </div>
                                    <?php
                                    if (isset($_SESSION['visit_log_add'])) {
                                        // Display flash message
                                        ?>
                                        <div class="alert alert-success alert-solid" role="alert">
                                            <span class="fw-medium"><?= $_SESSION['visit_log_add'] ?> <span
                                                    class="fw-medium">Successfully !!!</span>
                                        </div>

                                        <?php


                                        // Clear the flash data
                                        unset($_SESSION['visit_log_add']);
                                    }
                                    ?>

                                    <form method="POST" action="" class="form-inline">
                                        <!-- <label>District-wise</label> -->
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
                                        $_SESSION['fin_year'] = $fin_year = $_POST['fin_year'];
                                    } else {
                                        $_SESSION['quarter_filter'] = 'All';
                                        $_SESSION['fin_year'] = $fin_year = '2025-2026';
                                    }
                                    ?>
                                    <br>
                                    <h4 class="text-center mb-4">Demand for the year : <span
                                            style="color:red"><?= $fin_year; ?></span> and Quarter : <span
                                            style="color:red"><?= $_SESSION['quarter_filter'] ?></span></h4>
                                    </h2>
                                    <!-- <button onclick="exportTableToExcel('tableID')" class="export-button">Export To
                                        Excel</button> -->
                                    <?php if ($_SESSION['quarter_filter'] == 'All') { ?>

                                        <table id="datatable-buttons"
                                            class="table table-striped table-bordered dt-responsive nowrap"
                                            style="border-collapse: collapse; border-spacing: 0; width: 100%;">
                                            <thead>
                                                <tr>
                                                    <th>S.no</th>
                                                    <th>District</th>
                                                    <th>Project</th>
                                                    <th>Quarter</th>
                                                    <th>Beneficiary</th>
                                                    <th>Demand Kits</th>
                                                    <th>Recieved Kits</th>
                                                    <th>Balance (पिछला वित्तीय वर्ष)</th>
                                                    <th>Distributed Kits</th>
                                                    <th>Available Balance</th>
                                                </tr>
                                                <tr>
                                                    <th>a</th>
                                                    <th>b</th>
                                                    <th>c</th>
                                                    <th>d</th>
                                                    <th>e</th>
                                                    <th>f</th>
                                                    <th>g </th>
                                                    <th>h</th>
                                                    <th>i</th>
                                                    <th>j=(g+h)-i</th>
                                                </tr>
                                            </thead>

                                            <tbody>
                                                <?php

                                                $quarter_filter1 = isset($_SESSION['quarter_filter']) ? $_SESSION['quarter_filter'] : '';
                                                $tbene = 0;
                                                $treq_kit = 0;
                                                $trecieve_kits = 0;
                                                $tbal_kits = 0;
                                                $tchild_born = 0;
                                                $tavl_kit = 0;
                                                $rt = 1;
                                                $quarter = '';
                                                $sqlg = "SELECT * from cdpo_login ";
                                                $resultg = mysqli_query($con, $sqlg) or die("Error:database not connected");
                                                while ($rowg = mysqli_fetch_array($resultg)) {
                                                    $pr_code = $rowg['project_code'];
                                                    $dis = $rowg['district'];
                                                    if ($dis == 'Tehri') {
                                                        $district = 'Tehri Garhwal';
                                                    } else if ($dis == 'Pauri') {
                                                        $district = 'Pauri Garhwal';
                                                    } else {
                                                        $district = $dis;
                                                    }
                                                    $pro = $rowg['project_name'];
                                                    $bene = 'Pending';
                                                    $req_kit = 'Pending';
                                                    $recieve_kits = 0;
                                                    $child_born = 0;
                                                    $bal_kits = 0;
                                                    $sqler = "SELECT district, project, SUM(bene) AS total_bene, SUM(req_kit) AS total_req_kit FROM mahalaxmi_demand WHERE project='$pr_code' and fin_year='$fin_year' GROUP BY district, project";
                                                    $resulter = mysqli_query($con, $sqler) or die("Error:database not connected");

                                                    while ($rower = mysqli_fetch_array($resulter)) {
                                                        // Get the summed values for bene and req_kit
                                                        $bene = 0;
                                                        $req_kit = 0;

                                                        $district = $rower['district'];
                                                        $project = $rower['project'];
                                                        $bene = $rower['total_bene'];
                                                        $req_kit = $rower['total_req_kit'];
                                                    }

                                                    $sql = "SELECT * from maha_allotment_2024 WHERE district = '$district' and project='$pr_code' and fin_year='$fin_year' and status='allotment'";
                                                    $result = mysqli_query($con, $sql) or die("Error:database not connected");
                                                    while ($row = mysqli_fetch_array($result)) {
                                                        $recieve_kits += $row['kits'];
                                                    }

                                                    $sql = "SELECT * from maha_allotment_2024 WHERE district = '$district' and project='$pr_code' and fin_year='$fin_year' and status='balance'";
                                                    $result = mysqli_query($con, $sql) or die("Error:database not connected");
                                                    while ($row = mysqli_fetch_array($result)) {
                                                        $bal_kits += $row['kits'];
                                                    }


                                                    $sqly = "SELECT * from maha_ben_2024 WHERE district = '$district' and project='$pr_code' and fin_year='$fin_year'";
                                                    $resulty = mysqli_query($con, $sqly) or die("Error:database not connected");
                                                    while ($rowy = mysqli_fetch_array($resulty)) {
                                                        $child_born += $rowy['child_born'];
                                                    }

                                                    $tbene += (int)$bene;
                                                    $treq_kit += (int)$req_kit;
                                                    $trecieve_kits += (int)$recieve_kits;
                                                    $tbal_kits += (int)$bal_kits;
                                                    $tchild_born += (int)$child_born;
                                                    $tavl_kit += (int)($recieve_kits + $bal_kits) - $child_born
                                                        ?>
                                                    <tr class="<?= $f ?>">
                                                        <td><?php echo $rt++; ?></td>
                                                        <td><?php echo $district; ?></td>
                                                        <td><?php echo $pro; ?></td>
                                                        <td><?php echo $quarter_filter1; ?></td>
                                                        <td><?php echo $bene; ?></td>
                                                        <td><?php echo $req_kit; ?></td>
                                                        <td><?php echo $recieve_kits; ?></td>
                                                        <td><?= $bal_kits ?></td>
                                                        <td><?php echo $child_born; ?></td>
                                                        <td><?= ($recieve_kits + $bal_kits) - $child_born ?></td>
                                                    </tr>
                                                    <?php
                                                } ?>

                                            </tbody>
                                            <tfoot style="font-weight:bold;">
                                                <tr>
                                                    <td></td>
                                                    <td></td>
                                                    <td></td>
                                                    <td>Total -></td>
                                                    <td><?php echo $tbene; ?></td>
                                                    <td><?php echo $treq_kit; ?></td>
                                                    <td><?php echo $trecieve_kits; ?></td>
                                                    <td><?php echo $tbal_kits; ?></td>
                                                    <td><?php echo $tchild_born; ?></td>
                                                    <td><?php echo $tavl_kit; ?></td>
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
                                                    <th>Quarter</th>
                                                    <th>Beneficiary</th>
                                                    <th>Demand Kits</th>
                                                    <th>Recieved Kits</th>
                                                    <!-- <th>Balance Entry</th> -->
                                                    <th>Distributed Kits</th>
                                                    <th>Available Balance</th>
                                                </tr>
                                                <tr>
                                                    <th>a</th>
                                                    <th>b</th>
                                                    <th>c</th>
                                                    <th>d</th>
                                                    <th>e</th>
                                                    <th>f</th>
                                                    <th>g </th>
                                                    <!-- <th>h</th> -->
                                                    <th>i</th>
                                                    <th>j=(g-i)</th>
                                                </tr>
                                            </thead>

                                            <tbody>
                                                <?php

                                                $quarter_filter1 = isset($_SESSION['quarter_filter']) ? $_SESSION['quarter_filter'] : '';
                                                $rt = 1;
                                                $quarter = '';
                                                $district = '';
                                                $tbene = 0;
                                                $treq_kit = 0;
                                                $trecieve_kits = 0;
                                                $tchild_born = 0;
                                                $tavl_kits = 0;
                                                $sqlg = "SELECT * from cdpo_login ";
                                                $resultg = mysqli_query($con, $sqlg) or die("Error:database not connected");
                                                while ($rowg = mysqli_fetch_array($resultg)) {
                                                    $pr_code = $rowg['project_code'];
                                                    $dis = $rowg['district'];
                                                    if ($dis == 'Tehri') {
                                                        $district = 'Tehri Garhwal';
                                                    } else if ($dis == 'Pauri') {
                                                        $district = 'Pauri Garhwal';
                                                    } else {
                                                        $district = $dis;
                                                    }
                                                    $pro = $rowg['project_name'];
                                                    $bene = 'Pending';
                                                    $req_kit = 'Pending';
                                                    $recieve_kits = 0;
                                                    $child_born = 0;
                                                    $bal_kits = 0;
                                                    $avl_kits = 0;
                                                    $sqler = "SELECT district, project, quarter, SUM(bene) AS total_bene, SUM(req_kit) AS total_req_kit FROM mahalaxmi_demand WHERE quarter ='$quarter_filter1' and fin_year='$fin_year' AND project='$pr_code' GROUP BY district, project, quarter";

                                                    $resulter = mysqli_query($con, $sqler) or die("Error:database not connected");

                                                    while ($rower = mysqli_fetch_array($resulter)) {
                                                        // Get the summed values for bene and req_kit
                                                        $bene = 0;
                                                        $req_kit = 0;

                                                        // $district = $rower['district'];
                                                        $project = $rower['project'];
                                                        $quarter = $rower['quarter'];
                                                        $bene = $rower['total_bene'];
                                                        $req_kit = $rower['total_req_kit'];
                                                    }
                                                    $sql = "SELECT * from maha_allotment_2024 WHERE district = '$district' and project='$pr_code' and quarter ='$quarter_filter1' and fin_year='$fin_year' and status='allotment'";
                                                    $result11 = mysqli_query($con, $sql) or die("Error:database not connected");
                                                    while ($row = mysqli_fetch_array($result11)) {
                                                        $recieve_kits += $row['kits'];
                                                    }

                                                    $sql = "SELECT * from maha_allotment_2024 WHERE district = '$district' and project='$pr_code' and status='balance' and fin_year='$fin_year'";
                                                    $result2 = mysqli_query($con, $sql) or die("Error:database not connected");
                                                    while ($row = mysqli_fetch_array($result2)) {
                                                        $bal_kits += $row['kits'];
                                                    }

                                                   $months = [];

                                                    if ($quarter_filter1 == 'Apr-May-Jun') {
                                                        $months = ['Apr', 'May', 'Jun'];
                                                    } else if ($quarter_filter1 == 'Jul-Aug-Sep') {
                                                        $months = ['Jul', 'Aug', 'Sep'];
                                                    } else if ($quarter_filter1 == 'Oct-Nov-Dec') {
                                                        $months = ['Oct', 'Nov', 'Dec'];
                                                    } else if ($quarter_filter1 == 'Jan-Feb-Mar') {
                                                        $months = ['Jan', 'Feb', 'Mar'];
                                                    }
                                                    $month_list = "'" . implode("','", $months) . "'";

                                                    $sqly = "SELECT * from maha_ben_2024 WHERE district = '$district' and project='$pr_code' and month IN ($month_list)  and fin_year='$fin_year'";
                                                    $resulty = mysqli_query($con, $sqly) or die("Error:database not connected");
                                                    while ($rowy = mysqli_fetch_array($resulty)) {
                                                        $child_born += $rowy['child_born'];
                                                    }
                                                    $avl_kits = $recieve_kits - $child_born;

                                                    $tbene += (int) $bene;
                                                    $treq_kit += (int) $req_kit;
                                                    $trecieve_kits += (int) $recieve_kits;
                                                    // $tbal_kits += (int) $bal_kits;
                                                    $tchild_born += (int) $child_born;
                                                    $tavl_kits += (int) $avl_kits;

                                                    ?>
                                                    <tr class="<?= $f ?>">
                                                        <td><?php echo $rt++; ?></td>
                                                        <td><?php echo $district; ?></td>
                                                        <td><?php echo $pro; ?></td>
                                                        <td><?php echo $quarter_filter1; ?></td>
                                                        <td><?php echo $bene; ?></td>
                                                        <td><?php echo $req_kit; ?></td>
                                                        <td><?php echo $recieve_kits; ?></td>
                                                        <?php // <!-- <td> echo $bal_kits; </td> --> ?>

                                                        <td><?php echo $child_born; ?></td>
                                                        <td><?= $recieve_kits - $child_born ?></td>
                                                    </tr>
                                                    <?php
                                                } ?>

                                            </tbody>
                                            <tfoot style="font-weight:bold;">
                                                <tr>
                                                    <td></td>
                                                    <td></td>
                                                    <td></td>
                                                    <td>Total -></td>
                                                    <td><?php echo $tbene; ?></td>
                                                    <td><?php echo $treq_kit; ?></td>
                                                    <td><?php echo $trecieve_kits; ?></td>
                                                    <td><?php echo $tchild_born; ?></td>
                                                    <td><?php echo $tavl_kits; ?></td>
                                                </tr>
                                            </tfoot>
                                        </table>
                                    <?php } ?>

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