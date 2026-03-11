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
                                            <h3 class="fs-4 flex-grow-1 mb-3 text-center">Mahalaxmi Kit Demand Data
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
                                    <br>
                                    <form method="POST" action="" class="form-inline">
                                        <!-- <label>District-wise</label> -->
                                        <div class="row">
                                            <div class="row col-md-12">
                                                <div class="col-md-3">
                                                    <label>Choose Quarter</label>
                                                    <select name="quarter_filter" class="form-control">
                                                        <option selected disabled value=""> Select Any One
                                                        </option>
                                                        <option value="">All Quarters</option>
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
                                    }
                                    ?>

                                    <?php if (isset($_GET['dist'])) {
                                        $dist = $_GET['dist'];
                                        $_SESSION['dist'] = $dist;
                                        $distt = $_SESSION['dist'];
                                    } ?>
                                    <br>
                                    <!-- <button onclick="exportTableToExcel('tableID')" class="export-button">Export To
                                        Excel</button> -->
                                    <table id="datatable-buttons"
                                        class="table table-striped table-bordered dt-responsive nowrap"
                                        style="border-collapse: collapse; border-spacing: 0; width: 100%;">
                                        <thead>
                                            <tr>
                                                <th>S.no</th>
                                                <th>District</th>
                                                <th>Quarter</th>
                                                <th>Beneficiary</th>
                                                <th>Demand Kits</th>
                                                <th>Recieved Kits</th>
                                                <th>Balance entry</th>
                                                <th>Distributed Kits</th>
                                                <th>Available balance</th>
                                            </tr>
                                            <tr>
                                                 <th>a</th>
                                                <th>b</th>
                                                <th>c</th>
                                                <th>d</th>
                                                <th>e</th>
                                                <th>f</th>
                                                <th>g</th>
                                                <th>h</th>
                                                <th>(f+g)-h</th>
                                            </tr>
                                        </thead>

                                        <tbody>
                                            <?php
                                            $quarter_filter1 = isset($_SESSION['quarter_filter']) ? $_SESSION['quarter_filter'] : '';
                                            $rt = 1;
                                            $bene = 0;
                                            $req_kit = 0;

                                            if ($quarter_filter1 == '') {

                                                $sqler = "SELECT district, quarter, SUM(bene) AS total_bene, SUM(req_kit) AS total_req_kit FROM mahalaxmi_demand  GROUP BY district, quarter";

                                            } else {
                                                // Select and group by district, project, and quarter
                                                $sqler = "SELECT district, quarter, SUM(bene) AS total_bene, SUM(req_kit) AS total_req_kit FROM mahalaxmi_demand where quarter ='$quarter_filter1' GROUP BY district, quarter";
                                            }

                                            $resulter = mysqli_query($con, $sqler) or die("Error:database not connected");

                                            while ($rower = mysqli_fetch_array($resulter)) {
                                                // Get the summed values for bene and req_kit
                                                $district = $rower['district'];
                                                // $project = $rower['project'];
                                                $quarter = $rower['quarter'];
                                                $bene = $rower['total_bene'];
                                                $req_kit = $rower['total_req_kit'];
                                                $alo_kits=0;
                                                $bal_kits=0;
                                                $sql = "SELECT * from maha_allotment_2024 WHERE district = '$district' and quarter ='$quarter' and status='allotment'";
                                                $result = mysqli_query($con, $sql) or die("Error:database not connected");
                                                while ($row = mysqli_fetch_array($result)) {
                                                    
                                                    $alo_kits += $row['kits'];
                                                    
                                                }
                                                
                                                $sql = "SELECT * from maha_allotment_2024 WHERE district = '$district' and status ='balance'";
                                                $result = mysqli_query($con, $sql) or die("Error:database not connected");
                                                while ($row = mysqli_fetch_array($result)) {
                                                    
                                                        $bal_kits += $row['kits'];
                                                    
                                                }

                                                $child_born = 0;
                                                $from_date = '';
                                                $to_date = '';
                                                if ($quarter == 'Apr-May-Jun') {
                                                    $from_date = '2024-04-01';
                                                    $to_date = '2024-06-30';
                                                } else if ($quarter == 'Jul-Aug-Sep') {
                                                    $from_date = '2024-07-01';
                                                    $to_date = '2024-09-30';
                                                } else if ($quarter == 'Oct-Nov-Dec') {
                                                    $from_date = '2024-10-01';
                                                    $to_date = '2024-12-31';
                                                } else if ($quarter == 'Jan-Feb-Mar') {
                                                    $from_date = '2025-01-01';
                                                    $to_date = '2025-03-31';
                                                }
                                                $sqly = "SELECT * from maha_ben_2024 WHERE district = '$district' and kit_date between '$from_date' and '$to_date'";
                                                $resulty = mysqli_query($con, $sqly) or die("Error:database not connected");
                                                while ($rowy = mysqli_fetch_array($resulty)) {
                                                    $child_born += $rowy['child_born'];
                                                }

                                                ?>
                                                <tr class="<?= $f ?>">
                                                    <td><?php echo $rt++; ?></td>
                                                    <td><?php echo $district; ?></td>
                                                    <td><?php echo $quarter; ?></td>
                                                    <td><?php echo $bene; ?></td>
                                                    <td><?php echo $req_kit; ?></td>
                                                    <td><?php echo $alo_kits; ?></td>
                                                    <td><?=$bal_kits?></td>
                                                    <td><?php echo $child_born; ?></td>
                                                    <td><?=($alo_kits+$bal_kits)-$child_born?></td>
                                                    
                                                </tr>
                                            <?php } ?>

                                        </tbody>
                                        <!-- <tfoot style="font-weight:bold;">
                                                <tr>
                                                    <td></td>
                                                    <td></td>
                                                    <td>Total -></td>
                                                    <td><?php //echo $bene; ?></td>
                                                    <td><?php //echo $req_kit; ?></td>
                                                </tr>
                                            </tfoot> -->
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