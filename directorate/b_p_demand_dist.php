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
                                            <h3 class="fs-4 flex-grow-1 mb-3 text-center">Bal Poshan Demand Data | District Wise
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
                                                <div class="col-md-3">
                                                    <label>&nbsp;</label><br>
                                                    <center>
                                                        <a href="b_p_distri_dist.php" type="button"
                                                            class="btn btn-primary waves-effect waves-light"><i
                                                                class="fa fa-list"></i> Distribution Report</a>
                                                    </center>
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
                                    <!-- <button onclick="exportTableToExcel('tableID')" class="export-button">Export To
                                        Excel</button> -->
                                    <h4 class="text-center mb-4">For the year : <span style="color:red"><?= $fin_year; ?></span> and Quarter : <span style="color:red"><?= $_SESSION['quarter_filter'] ?></span></h4>
                                    <table id="datatable-buttons"
                                        class="table table-striped table-bordered dt-responsive nowrap"
                                        style="border-collapse: collapse; border-spacing: 0; width: 100%;">
                                        <thead>
                                            <tr>
                                                <th>S.no</th>
                                                <th>District</th>
                                                <th>Quarter</th>
                                                <th>Kela chips Beneficiary</th>
                                                <th>Egg Eating Beneficiary</th>
                                                <th>Non Egg Eating Beneficiary</th>
                                            </tr>
                                        </thead>

                                        <tbody>
                                            <?php
                                            $quarter_filter1 = isset($_SESSION['quarter_filter']) ? $_SESSION['quarter_filter'] : '';
                                            $rt = 1;
                                            $bene = 0;
                                            $req_kit = 0;
                                            $tkela_chips_bene = 0;
                                            $tegg_bene = 0;
                                            $tnot_eat_egg_bene = 0;
                                            $sqly = "SELECT * from district";
                                            $resulty = mysqli_query($con, $sqly) or die("Error:database not connected");
                                            while ($rowy = mysqli_fetch_array($resulty)) {
                                                $qtr_dmd = 0;
                                                $kela_chips_bene = 0;
                                                $egg_bene = 0;
                                                $not_eat_egg_bene = 0;
                                                $sec_status = '-';
                                                $sdname = $rowy['sdname'];
                                                $jh = 0;
                                                if ($quarter_filter1 == 'All') {
                                                    $sql = "SELECT * from b_p_demand WHERE sdname='$sdname' and fin_yr='$fin_year'";
                                                } else {
                                                    $sql = "SELECT * from b_p_demand WHERE qtr_dmd = '$quarter_filter1' and sdname='$sdname' and fin_yr='$fin_year'";
                                                }
                                                $result = mysqli_query($con, $sql) or die("Error:database not connected");
                                                while ($row = mysqli_fetch_array($result)) {
                                                    $qtr_dmd = $row['qtr_dmd'];
                                                    $kela_chips_bene += $row['kela_chips_bene'];
                                                    $egg_bene += $row['egg_bene'];
                                                    $not_eat_egg_bene += $row['not_eat_egg_bene'];
                                                    $sec_status = $row['sec_status'];
                                                    $jh++;
                                                }
                                                $tkela_chips_bene += $kela_chips_bene;
                                                $tegg_bene += $egg_bene;
                                                $tnot_eat_egg_bene += $not_eat_egg_bene;
                                            ?>
                                                <tr class="<?= $f ?>">
                                                    <td><?php echo $rt++; ?></td>
                                                    <td><?php echo $rowy['district']; ?></td>
                                                    <td><?php echo $quarter_filter1; ?></td>
                                                    <?php if ($jh != 0) { ?>
                                                        <td><?php echo $kela_chips_bene; ?></td>
                                                        <td><?php echo $egg_bene; ?></td>
                                                        <td><?php echo $not_eat_egg_bene; ?></td>
                                                    <?php } else { ?>
                                                        <td style="color:red;">Entry Pending</td>
                                                        <td style="color:red;">Entry Pending</td>
                                                        <td style="color:red;">Entry Pending</td>
                                                    <?php } ?>
                                                </tr>
                                            <?php } ?>

                                        </tbody>
                                        <tfoot>
                                            <tr>
                                                <td></td>
                                                <td></td>
                                                <td></td>
                                                <td><?php echo $tkela_chips_bene; ?></td>
                                                <td><?php echo $tegg_bene; ?></td>
                                                <td><?php echo $tnot_eat_egg_bene; ?></td>
                                            </tr>
                                        </tfoot>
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