<!doctype html>
<html lang="en">

<?php require 'head.php'; ?>

<style>
    .table-scroll {
        /* max-height: 700px; */
        overflow-y: auto;
        position: relative;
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
                                                <i class="ri-building-line"></i>
                                            </span>
                                        </div>
                                        <div class="flex-grow-1 overflow-hidden ms-4">
                                            <h3 class="fs-4 flex-grow-1 mb-3">Anganwadi Centers</h3>

                                        </div>

                                    </div>
                                    <!-- <form method="POST" action="" class="form-inline">
                                        <div class="row mt-2 mb-4">
                                            <div class="row col-md-12">
                                                <div class="col-md-3">
                                                    <label>Choose Type</label>
                                                    <select name="aw_type" class="form-select" required>
                                                        <option selected disabled value="">Select Type
                                                        </option>
                                                        <option value="Worker">Worker</option>
                                                        <option value="Helper">Helper</option>
                                                    </select>
                                                </div>

                                                <div class="col-md-5">
                                                    <label>&nbsp;</label><br>
                                                    <input type="submit" class="btn btn-warning" name="type_filter"
                                                        value="Filter Now">
                                                </div>
                                                <div class="col-md-4">
                                                    <label>&nbsp;</label><br>
                                                    <center>
                                                        <a href="verification_aw_project.php" type="button"
                                                            class="btn btn-primary waves-effect waves-light"><i
                                                                class="fa fa-list"></i> Project Wise</a>
                                                    </center>
                                                </div>

                                            </div>
                                        </div>
                                    </form> -->

                                    <?php
                                    // if (isset($_POST['type_filter'])) {
                                    //     $_SESSION['aw_type'] = $type1 = $_POST['aw_type'];
                                    // } else {
                                    //     $_SESSION['aw_type'] = 'Worker';
                                    // }
                                    ?>
                                    <!-- <h4 class="text-center mb-4">View Data of : <span
                                            style="color:red"><?= $_SESSION['aw_type'] ?></span></h4> -->

                                    <div class="table-responsive">
                                        <div class="table-scroll">
                                            <div class="table-responsive">
                                                <table id="datatable-buttons" class="table table-bordered table-striped align-middle text-center">

                                                    <thead class="text-center">
                                                        <tr>
                                                            <th>SN</th>
                                                            <th>District</th>
                                                            <th>Center Logins</th>

                                                            <th>Total AWC Filled Form Against Center Logins</th>
                                                            <th>Total Forms Against AWC Filled Form</th>
                                                            <th>Total AWC Not Filled Forms Against Center Login</th>

                                                            <th>Total AWC Filled Form Against Center Logins</th>
                                                            <th>Total Forms Against AWC Filled Form</th>
                                                            <th>Total AWC Not Filled Forms Against Center Login</th>
                                                        </tr>
                                                        <tr>
                                                            <th colspan="3"></th>
                                                            <th colspan="3">AWW</th>
                                                            <th colspan="3">AWH</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody class="text-center">
                                                        <?php
                                                        $i = 0;

                                                        /* GRAND TOTALS */
                                                        $grand_total_centers = 0;

                                                        $grand_aww_centers_submitted = 0;
                                                        $grand_aww_total_forms = 0;
                                                        $grand_aww_not_filled = 0;

                                                        $grand_awh_centers_submitted = 0;
                                                        $grand_awh_total_forms = 0;
                                                        $grand_awh_not_filled = 0;


                                                        /* DISTRICT LIST */
                                                        $sqlDistrict = "SELECT district, sdname FROM district";
                                                        $resultDistrict = mysqli_query($con, $sqlDistrict) or die(mysqli_error($con));

                                                        while ($districtRow = mysqli_fetch_assoc($resultDistrict)) {

                                                            $i++;
                                                            $district_name = $districtRow['district'];
                                                            $table_name = $districtRow['sdname'];

                                                            /* TOTAL CENTER LOGINS */
                                                            $sqlCenters = "SELECT COUNT(awc_code) as total_centers 
                   FROM $table_name 
                   WHERE awc_code IS NOT NULL AND awc_code != ''";
                                                            $resultCenters = mysqli_query($con, $sqlCenters);
                                                            $rowCenters = mysqli_fetch_assoc($resultCenters);
                                                            $total_center_logins = $rowCenters['total_centers'] ?? 0;

                                                            /* ==================== AWW ==================== */

                                                            // Distinct AWC Submitted
                                                            $sqlAwwCenters = "SELECT COUNT(DISTINCT awc_code) as total 
                      FROM aww_step1 
                      WHERE district='$district_name' AND status!='Hide'";
                                                            $resultAwwCenters = mysqli_query($con, $sqlAwwCenters);
                                                            $rowAwwCenters = mysqli_fetch_assoc($resultAwwCenters);
                                                            $aww_centers_submitted = $rowAwwCenters['total'] ?? 0;

                                                            // Total Forms
                                                            $sqlAwwForms = "SELECT COUNT(form_id) as total 
                    FROM aww_step1 
                    WHERE district='$district_name' AND status!='Hide'";
                                                            $resultAwwForms = mysqli_query($con, $sqlAwwForms);
                                                            $rowAwwForms = mysqli_fetch_assoc($resultAwwForms);
                                                            $aww_total_forms = $rowAwwForms['total'] ?? 0;

                                                            $aww_not_filled = $total_center_logins - $aww_centers_submitted;


                                                            /* ==================== AWH ==================== */

                                                            // Distinct AWC Submitted
                                                            $sqlAwhCenters = "SELECT COUNT(DISTINCT awc_code) as total 
                      FROM awh_step1 
                      WHERE district='$district_name' AND status!='Hide'";
                                                            $resultAwhCenters = mysqli_query($con, $sqlAwhCenters);
                                                            $rowAwhCenters = mysqli_fetch_assoc($resultAwhCenters);
                                                            $awh_centers_submitted = $rowAwhCenters['total'] ?? 0;

                                                            // Total Forms
                                                            $sqlAwhForms = "SELECT COUNT(form_id) as total 
                    FROM awh_step1 
                    WHERE district='$district_name' AND status!='Hide'";
                                                            $resultAwhForms = mysqli_query($con, $sqlAwhForms);
                                                            $rowAwhForms = mysqli_fetch_assoc($resultAwhForms);
                                                            $awh_total_forms = $rowAwhForms['total'] ?? 0;

                                                            $awh_not_filled = $total_center_logins - $awh_centers_submitted;


                                                            /* ==================== GRAND TOTALS ==================== */

                                                            $grand_total_centers += $total_center_logins;

                                                            $grand_aww_centers_submitted += $aww_centers_submitted;
                                                            $grand_aww_total_forms += $aww_total_forms;
                                                            $grand_aww_not_filled += $aww_not_filled;

                                                            $grand_awh_centers_submitted += $awh_centers_submitted;
                                                            $grand_awh_total_forms += $awh_total_forms;
                                                            $grand_awh_not_filled += $awh_not_filled;


                                                            echo "<tr>
                                                                    <td>$i</td>
                                                                    <td>$district_name</td>
                                                                    <td>$total_center_logins</td>

                                                                    <td>$aww_centers_submitted</td>
                                                                    <td>$aww_total_forms</td>
                                                                    <td>$aww_not_filled</td>

                                                                    <td>$awh_centers_submitted</td>
                                                                    <td>$awh_total_forms</td>
                                                                    <td>$awh_not_filled</td>
                                                                </tr>";
                                                        }
                                                        ?>
                                                    </tbody>

                                                    <tfoot style="font-weight:bold;" class="text-center">
                                                        <tr>
                                                            <td></td>
                                                            <td>Total →</td>
                                                            <td class="text-center"><?php echo $grand_total_centers; ?></td>

                                                            <td class="text-center"><?php echo $grand_aww_centers_submitted; ?></td>
                                                            <td class="text-center"><?php echo $grand_aww_total_forms; ?></td>
                                                            <td class="text-center"><?php echo $grand_aww_not_filled; ?></td>

                                                            <td class="text-center"><?php echo $grand_awh_centers_submitted; ?></td>
                                                            <td class="text-center"><?php echo $grand_awh_total_forms; ?></td>
                                                            <td class="text-center"><?php echo $grand_awh_not_filled; ?></td>
                                                        </tr>
                                                    </tfoot>

                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                    <script>
                                        $('#datatable-buttons').DataTable({
                                            dom: 'Bfrtip',
                                            buttons: [{
                                                extend: 'pdfHtml5',
                                                text: 'Download PDF',
                                                exportOptions: {
                                                    columns: ':visible'
                                                },
                                                customize: function(doc) {
                                                    // Center table headers
                                                    doc.styles.tableHeader.alignment = 'center';

                                                    // Center all table body cells
                                                    doc.content[1].table.body.forEach(function(row) {
                                                        row.forEach(function(cell) {
                                                            cell.alignment = 'center';
                                                        });
                                                    });
                                                }
                                            }]
                                        });
                                    </script>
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