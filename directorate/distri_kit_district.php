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
                                    <br>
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

                                    <?php if (isset($_GET['dist'])) {
                                        $dist = $_GET['dist'];
                                        $_SESSION['dist'] = $dist;
                                        $distt = $_SESSION['dist'];
                                    } ?>
                                    <br>
                                    <h2 style="text-align:center;">For the Quarter | <?= $_SESSION['quarter_filter'] ?>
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

                                                $fin_year = isset($_SESSION['fin_year']) ? $_SESSION['fin_year'] : '';

                                                $rt = 1;

                                                $tbene = 0;
                                                $treq_kit = 0;
                                                $trecieve_kits = 0;
                                                $tbal_kits = 0;
                                                $tchild_born = 0;
                                                $tavl_kits = 0;

                                                $sqly = "SELECT * from district";
                                                $resulty = mysqli_query($con, $sqly) or die("Error:database not connected");
                                                while ($rowy = mysqli_fetch_array($resulty)) {
                                                    $bene = 0;
                                                    $req_kit = 0;
                                                    $recieve_kits = 0;
                                                    $bal_kits = 0;
                                                    $child_born = 0;

                                                    $sdname = $rowy['district'];
                                                    $jh = 0;

                                                    $sql = "SELECT * from mahalaxmi_demand WHERE district = '$sdname' and fin_year='$fin_year'";
                                                    $result = mysqli_query($con, $sql) or die("Error:database not connected");
                                                    while ($row = mysqli_fetch_array($result)) {
                                                        $bene += $row['bene'];
                                                        $req_kit += $row['req_kit'];

                                                        $jh++;
                                                    }

                                                    $sqler = "SELECT * from maha_allotment_2024 WHERE district = '$sdname' and status='allotment' and fin_year='$fin_year'";
                                                    $result11 = mysqli_query($con, $sqler) or die("Error:database not connected");
                                                    while ($row = mysqli_fetch_array($result11)) {
                                                        $recieve_kits += $row['kits'];
                                                    }

                                                    $sqlerr = "SELECT * from maha_allotment_2024 WHERE district = '$sdname' and status='balance' and fin_year='$fin_year'";
                                                    $result = mysqli_query($con, $sqlerr) or die("Error:database not connected");
                                                    while ($row = mysqli_fetch_array($result)) {
                                                        $bal_kits += $row['kits'];
                                                    }

                                                    $sqlerrr = "SELECT * from maha_ben_2024 WHERE district = '$sdname' and fin_year='$fin_year'";
                                                    $resultrr = mysqli_query($con, $sqlerrr) or die("Error:database not connected");
                                                    while ($rowd = mysqli_fetch_array($resultrr)) {
                                                        $child_born += $rowd['child_born'];
                                                    }
                                                    $avl_kits = ($recieve_kits + $bal_kits) - $child_born;

                                                    $tbene += (int) $bene;
                                                    $treq_kit += (int) $req_kit;
                                                    $trecieve_kits += (int) $recieve_kits;
                                                    $tbal_kits += (int) $bal_kits;
                                                    $tchild_born += (int) $child_born;
                                                    $tavl_kits += (int) $avl_kits;

                                                    ?>
                                                    <tr class="<?= $f ?>">
                                                        <td><?php echo $rt++; ?></td>
                                                        <td><?php echo $sdname; ?></td>
                                                        <!-- <td><?php //echo $pro; ?></td> -->
                                                        <td><?php echo $quarter_filter1 . "(" . $fin_year . ")"; ?></td>
                                                        <td><?php echo $bene; ?></td>
                                                        <td><?php echo $req_kit; ?></td>
                                                        <td><?php echo $recieve_kits; ?></td>
                                                        <td><?php echo $bal_kits ?></td>
                                                        <td><?php echo $child_born; ?></td>
                                                        <td><?php echo ($recieve_kits + $bal_kits) - $child_born ?></td>
                                                    </tr>
                                                    <?php
                                                } ?>

                                            </tbody>
                                            <tfoot style="font-weight:bold;">
                                                <tr>
                                                    <td></td>
                                                    <td></td>
                                                    <td>Total -></td>
                                                    <td><?php echo $tbene; ?></td>
                                                    <td><?php echo $treq_kit; ?></td>
                                                    <td><?php echo $trecieve_kits; ?></td>
                                                    <td><?php echo $tbal_kits; ?></td>
                                                    <td><?php echo $tchild_born; ?></td>
                                                    <td><?php echo $tavl_kits; ?></td>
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
                                                    <th>Quarter</th>
                                                    <th>Beneficiary</th>
                                                    <th>Demand Kits</th>
                                                    <th>Recieved Kits</th>
                                                    <!-- <th>Balance entry</th> -->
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
                                                    <!-- <th>g</th> -->
                                                    <th>h</th>
                                                    <th>(f+g)-h</th>
                                                </tr>
                                            </thead>

                                            <tbody>
                                                <?php
                                                $quarter_filter1 = isset($_SESSION['quarter_filter']) ? $_SESSION['quarter_filter'] : '';
                                                $fin_year = isset($_SESSION['fin_year']) ? $_SESSION['fin_year'] : '';
                                                $quarter = $quarter_filter1;
                                                $rt = 1;

                                                $tbene = 0;
                                                $treq_kit = 0;
                                                $trecieve_kits = 0;
                                                $tchild_born = 0;
                                                $tavl_kits = 0;

                                                $sqly = "SELECT * from district";
                                                $resulty = mysqli_query($con, $sqly) or die("Error:database not connected");
                                                while ($rowy = mysqli_fetch_array($resulty)) {
                                                    $bene = 0;
                                                    $req_kit = 0;
                                                    $recieve_kits = 0;
                                                    $bal_kits = 0;
                                                    $child_born = 0;
                                                    $avl_kits = 0;

                                                    $sdname = $rowy['district'];
                                                    $jh = 0;

                                                    $sql = "SELECT * from mahalaxmi_demand WHERE district = '$sdname' and quarter ='$quarter_filter1'";
                                                    $result = mysqli_query($con, $sql) or die("Error:database not connected");
                                                    while ($row = mysqli_fetch_array($result)) {
                                                        $bene += $row['bene'];
                                                        $req_kit += $row['req_kit'];

                                                        $jh++;
                                                    }
                                                    $sqler = "SELECT * from maha_allotment_2024 WHERE district = '$sdname' and quarter ='$quarter_filter1' and status='allotment'";
                                                    $result11 = mysqli_query($con, $sqler) or die("Error:database not connected2");
                                                    while ($row = mysqli_fetch_array($result11)) {
                                                        $recieve_kits += $row['kits'];
                                                    }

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
                                                    $sqlerrr = "SELECT * from maha_ben_2024 WHERE district = '$sdname' and kit_date between '$from_date' and '$to_date'";
                                                    $resultrr = mysqli_query($con, $sqlerrr) or die("Error:database not connected1");
                                                    while ($rowd = mysqli_fetch_array($resultrr)) {
                                                        $child_born += $rowd['child_born'];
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
                                                        <td><?php echo $sdname; ?></td>
                                                        <!-- <td><?php //echo $pro; ?></td> -->
                                                        <td><?php echo $quarter_filter1; ?></td>
                                                        <td><?php echo $bene; ?></td>
                                                        <td><?php echo $req_kit; ?></td>
                                                        <td><?php echo $recieve_kits; ?></td>
                                                        <!-- <td><?php // echo $bal_kits; ?></td> -->
                                                        <td><?php echo $child_born; ?></td>
                                                        <td><?php echo $recieve_kits - $child_born ?></td>
                                                    </tr>
                                                    <?php
                                                } ?>

                                            </tbody>
                                            <tfoot style="font-weight:bold;">
                                                <tr>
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