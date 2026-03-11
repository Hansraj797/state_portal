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
                                            <h3 class="fs-4 flex-grow-1 mb-3 text-center">Mahila Poshan Distribution Data | District wise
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
                                                    <label>Choose Month</label>
                                                    <select name="month_filter" class="form-control">
                                                        <option selected disabled value=""> Select Any One
                                                        </option>
                                                        <option value="All">All Months</option>
                                                        <option value="April">April</option>
                                                        <option value="May">May</option>
                                                        <option value="June">June</option>
                                                        <option value="July">July</option>
                                                        <option value="August">August</option>
                                                        <option value="September">September</option>
                                                        <option value="October">October</option>
                                                        <option value="November">November</option>
                                                        <option value="December">December</option>
                                                        <option value="January">January</option>
                                                        <option value="February">February</option>
                                                        <option value="March">March</option>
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
                                    if (isset($_POST['date_filter']) && isset($_POST['month_filter'])) {
                                        $month_filter = $_POST['month_filter'];
                                        $_SESSION['month_filter'] = $month_filter;

                                        $_SESSION['fin_year'] = $fin_year = $_POST['fin_year'];
                                    } else {
                                        $_SESSION['month_filter'] = 'All';
                                        $_SESSION['fin_year'] = $fin_year = '2025-26';
                                    }
                                    ?>

                                    <br>
                                    <h4 class="text-center mb-4">For the year : <span style="color:red"><?= $fin_year; ?></span> and Month : <span style="color:red"><?= $_SESSION['month_filter'] ?></span></h4>

                                    <table id="datatable-buttons"
                                        class="table table-striped table-bordered dt-responsive nowrap"
                                        style="border-collapse: collapse; border-spacing: 0; width: 100%;">
                                        <thead>
                                            <tr>
                                                <th>S.no</th>
                                                <th>District</th>
                                                <th>Month</th>
                                                <th>Total Demand</th>
                                                <th>Total Distribution</th>
                                            </tr>
                                        </thead>

                                        <tbody>
                                            <?php
                                            function getQuarterFromMonth($month)
                                            {
                                                $map = [
                                                    'April'     => 'Apr-May-June',
                                                    'May'       => 'Apr-May-June',
                                                    'June'      => 'Apr-May-June',

                                                    'July'      => 'July-Aug-Sept',
                                                    'August'    => 'July-Aug-Sept',
                                                    'September' => 'July-Aug-Sept',

                                                    'October'   => 'Oct-Nov-Dec',
                                                    'November'  => 'Oct-Nov-Dec',
                                                    'December'  => 'Oct-Nov-Dec',

                                                    'January'   => 'Jan-Feb-March',
                                                    'February'  => 'Jan-Feb-March',
                                                    'March'     => 'Jan-Feb-March',
                                                ];

                                                return $map[$month] ?? '';
                                            }

                                            $month_filter = $_SESSION['month_filter'] ?? '';
                                            $quarter = ($month_filter !== 'All') ? getQuarterFromMonth($month_filter) : '';

                                            $rt = 1;

                                            /* Grand totals */
                                            $tkhajur_disti_bene = 0;
                                            $tegg_disti_bene = 0;
                                            $ttot_noteat_egg_disti_bene = 0;

                                            $tkhajur_demand = 0;
                                            $tegg_demand = 0;
                                            $ttot_noteat_egg_demand = 0;

                                            $sql_district = "SELECT * FROM district";
                                            $res_district = mysqli_query($con, $sql_district);

                                            while ($dist = mysqli_fetch_assoc($res_district)) {

                                                $sdname = $dist['sdname'];

                                                /* District totals */
                                                $khajur_disti_bene = 0;
                                                $egg_disti_bene = 0;
                                                $tot_noteat_egg_disti_bene = 0;

                                                $khajur_demand = 0;
                                                $egg_demand = 0;
                                                $tot_noteat_egg_demand = 0;

                                                /* ---------- DISTRIBUTION QUERY ---------- */
                                                if ($month_filter == 'All') {
                                                    $sql_dist = "SELECT * FROM m_p_distribution 
                     WHERE sdname='$sdname' AND fin_yr='$fin_year'";
                                                } else {
                                                    $sql_dist = "SELECT * FROM m_p_distribution 
                     WHERE month='$month_filter' 
                     AND sdname='$sdname' AND fin_yr='$fin_year'";
                                                }

                                                $res_dist = mysqli_query($con, $sql_dist);
                                                while ($row = mysqli_fetch_assoc($res_dist)) {
                                                    $khajur_disti_bene += (int)$row['khajur_disti_bene'];
                                                    $egg_disti_bene += (int)$row['egg_disti_bene'];
                                                    $tot_noteat_egg_disti_bene += (int)$row['tot_noteat_egg_disti_bene'];
                                                }

                                                /* ---------- DEMAND QUERY (QUARTER BASED) ---------- */
                                                if ($month_filter == 'All') {
                                                    $sql_dmd = "SELECT * FROM m_p_demand 
                    WHERE sdname='$sdname' AND fin_yr='$fin_year'";
                                                } else {
                                                    $sql_dmd = "SELECT * FROM m_p_demand 
                    WHERE qtr_dmd='$quarter' 
                    AND sdname='$sdname' AND fin_yr='$fin_year'";
                                                }

                                                $res_dmd = mysqli_query($con, $sql_dmd);
                                                while ($row1 = mysqli_fetch_assoc($res_dmd)) {
                                                    $khajur_demand += (int)$row1['khajur_bene'];
                                                    $egg_demand += (int)$row1['egg_bene'];
                                                    $tot_noteat_egg_demand += (int)$row1['tot_noteat_egg_bene'];
                                                }

                                                $tot_distribution = $khajur_disti_bene + $egg_disti_bene + $tot_noteat_egg_disti_bene;
                                                $tot_demand = $khajur_demand + $egg_demand + $tot_noteat_egg_demand;

                                                /* Grand totals */
                                                $tkhajur_disti_bene += $khajur_disti_bene;
                                                $tegg_disti_bene += $egg_disti_bene;
                                                $ttot_noteat_egg_disti_bene += $tot_noteat_egg_disti_bene;

                                                $tkhajur_demand += $khajur_demand;
                                                $tegg_demand += $egg_demand;
                                                $ttot_noteat_egg_demand += $tot_noteat_egg_demand;

                                                $ttot_distribution = $tkhajur_disti_bene + $tegg_disti_bene + $ttot_noteat_egg_disti_bene;

                                                $ttot_demand = $tkhajur_demand + $tegg_demand + $ttot_noteat_egg_demand;
                                            ?>
                                                <tr>
                                                    <td><?= $rt++; ?></td>
                                                    <td><?= htmlspecialchars($dist['district']); ?></td>
                                                    <td><?= $month_filter; ?></td>
                                                    <td><?= $tot_demand; ?></td>
                                                    <td><?= $tot_distribution; ?></td>
                                                </tr>
                                            <?php } ?>
                                        </tbody>

                                        <tfoot style="font-weight:bold;">
                                            <td></td>
                                            <td></td>
                                            <td>Total -></td>
                                            <td><?php echo $ttot_demand; ?></td>
                                            <td><?php echo $ttot_distribution; ?></td>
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