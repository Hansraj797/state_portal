<!doctype html>
<html lang="en">

<?php require 'head.php'; ?>
<style>
    .table-scroll {
        /* max-height: 700px; */
        overflow-y: auto;
        position: relative;
    }

    .blink {
        color: #dc3545;
        font-weight: bold;
        animation: blinker 1s linear infinite;
    }

    @keyframes blinker {
        50% {
            opacity: 0;
        }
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
                                                <i class="ri-user-follow-fill"></i>
                                            </span>
                                        </div>
                                        <div class="flex-grow-1 overflow-hidden ms-4">
                                            <h3 class="fs-4 flex-grow-1 mb-3">Employees Salary Details Project Wise</h3>
                                        </div>
                                    </div>

                                    <div class="form-container">
                                        <form action="" method="POST">
                                            <div class="row">
                                                <div class="col-md-8 offset-md-2">
                                                    <div class="row">

                                                        <div class="col-md-6 mt-2">
                                                            <label class="form-label">Choose
                                                                Financial Year</label>
                                                            <select class="form-control" id="fin_year" name="fin_year"
                                                                required>
                                                                <option value="" selected disabled>Select Year</option>
                                                                <option value="2024-25">2024-25</option>
                                                                <option value="2025-26">2025-26</option>
                                                            </select>
                                                        </div>
                                                        <div class="col-md-6 mt-2">
                                                            <label class="form-label">Choose
                                                                Month</label>
                                                            <select class="form-control" id="month" name="month"
                                                                required>
                                                                <option value="" selected disabled>Select Month</option>
                                                                <option value="January">January</option>
                                                                <option value="February">February</option>
                                                                <option value="March">March</option>
                                                                <option value="April">April</option>
                                                                <option value="May">May</option>
                                                                <option value="June">June</option>
                                                                <option value="July">July</option>
                                                                <option value="August">August</option>
                                                                <option value="September">September</option>
                                                                <option value="October">October</option>
                                                                <option value="November">November</option>
                                                                <option value="December">December</option>
                                                            </select>
                                                        </div>
                                                    </div><br>
                                                    <center>
                                                        <button type="submit" name="search_details"
                                                            class="btn btn-submit btn-success waves-effect waves-light">
                                                            Search
                                                        </button>
                                                    </center>
                                                </div>

                                            </div>
                                        </form>
                                    </div>
                                    <?php
                                    if (isset($_POST['search_details'])) {
                                        // Store form data in session variables
                                        $_SESSION['month'] = $_POST['month'];
                                        $_SESSION['fin_year'] = $_POST['fin_year'];
                                    }
                                    // If session variables are set, use them to populate the table
                                    $month = $_SESSION['month'] ?? '';
                                    $fin_year = $_SESSION['fin_year'] ?? '';

                                    if (!empty($month) && !empty($fin_year)) {


                                    ?>
                                        <div class="table-responsive mt-5">
                                            <div class="table-scroll">
                                                <table id="datatable-buttons" class="table table-bordered mb-0">
                                                    <h3 class="text-center text-danger">Salary Report of Month :
                                                        <?= $month ?> || Year : <?= $fin_year ?>
                                                    </h3>
                                                    <thead>
                                                        <tr>
                                                            <th>S.no</th>
                                                            <th>District</th>
                                                            <th>Project</th>
                                                            <th>Month</th>
                                                            <th>Financial Year</th>
                                                            <th>Status</th>
                                                            <th>ड्राइवर संख्या</th>
                                                            <th>ड्राइवर वेतन</th>
                                                            <th>पिओन (4th क्लास) संख्या</th>
                                                            <th>पिओन (4th क्लास) वेतन</th>
                                                            <th>कनिष्ठ सहायक संख्या</th>
                                                            <th>कनिष्ठ सहायक वेतन</th>
                                                            <th>वरिष्ठ सहायक संख्या</th>
                                                            <th>वरिष्ठ सहायक वेतन</th>
                                                            <th>प्रधान सहायक संख्या</th>
                                                            <th>प्रधान सहायक वेतन</th>
                                                            <th>सुपरवाइजर संख्या</th>
                                                            <th>सुपरवाइजर वेतन</th>
                                                            <th>सांख्यिकी सहायक संख्या</th>
                                                            <th>सांख्यिकी सहायक वेतन</th>
                                                            <th>प्रशासनिक अधिकारी संख्या</th>
                                                            <th>प्रशासनिक अधिकारी वेतन</th>
                                                            <th>वरिष्ठ प्रशासनिक अधिकारी संख्या</th>
                                                            <th>वरिष्ठ प्रशासनिक अधिकारी वेतन</th>
                                                            <th>मुख्य प्रशासनिक अधिकारी संख्या</th>
                                                            <th>मुख्य प्रशासनिक अधिकारी वेतन</th>
                                                            <th>बाल विकास परियोजना अधिकारी संख्या</th>
                                                            <th>बाल विकास परियोजना अधिकारी वेतन</th>
                                                            <th>कुल स्थायी कर्मचारी</th>
                                                            <th>Innersheet</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <?php
                                                        $rt = 1;

                                                        // TOTAL VARIABLES (for tfoot)
                                                        $tot_driver = $tot_peon = $tot_junior = $tot_senior = $tot_head = $tot_super = 0;
                                                        $tot_stat = $tot_admin = $tot_senior_admin = $tot_chief_admin = $tot_bvpo = 0;
                                                        $tot_total_emp = 0;

                                                        $tot_driver_sal = $tot_peon_sal = $tot_junior_sal = $tot_senior_sal = $tot_head_sal = 0;
                                                        $tot_super_sal = $tot_stat_sal = $tot_admin_sal = $tot_senior_admin_sal = 0;
                                                        $tot_chief_admin_sal = $tot_bvpo_sal = 0;

                                                        $sqly = "SELECT * from cdpo_login";
                                                        $resulty = mysqli_query($con, $sqly) or die("Error:database not connected");

                                                        while ($rowy = mysqli_fetch_array($resulty)) {

                                                            $project = $rowy['project_code'];
                                                            $district = $rowy['district_new'];

                                                            $sql = "SELECT * FROM employee_salary_project WHERE month = '$month' AND fin_year = '$fin_year' AND project = '$project' AND district = '$district'";

                                                            $result = mysqli_query($con, $sql) or die("Error: database not connected 123");

                                                            // Default values
                                                            $driver_emp = $peon_emp = $junior_emp = $senior_emp = $head_emp = $super_emp = $stat_emp = $admin_emp = $senior_admin_emp = $chief_admin_emp = $bvpo_emp = $total_employees = 0;


                                                            $driver_sal = $peon_sal = $junior_sal = $senior_sal = $head_sal = $super_sal = $stat_sal = $admin_sal = $senior_admin_sal = $chief_admin_sal = $bvpo_sal = 0;

                                                            $status = '';

                                                            if ($row = mysqli_fetch_assoc($result)) {

                                                                $status             = $row['status'];
                                                                $district             = $row['district'];
                                                                $project              = $row['project'];
                                                                $driver_emp           = $row['driver_emp'];
                                                                $peon_emp             = $row['peon_emp'];
                                                                $junior_emp           = $row['junior_emp'];
                                                                $senior_emp           = $row['senior_emp'];
                                                                $head_emp             = $row['head_emp'];
                                                                $super_emp            = $row['super_emp'];
                                                                $stat_emp             = $row['stat_emp'];
                                                                $admin_emp            = $row['admin_emp'];
                                                                $senior_admin_emp     = $row['senior_admin_emp'];
                                                                $chief_admin_emp      = $row['chief_admin_emp'];
                                                                $bvpo_emp             = $row['bvpo_emp'];
                                                                $total_employees      = $row['total_employees'];


                                                                $driver_sal           = $row['driver_sal'];
                                                                $peon_sal             = $row['peon_sal'];
                                                                $junior_sal           = $row['junior_sal'];
                                                                $senior_sal           = $row['senior_sal'];
                                                                $head_sal             = $row['head_sal'];
                                                                $super_sal            = $row['super_sal'];
                                                                $stat_sal             = $row['stat_sal'];
                                                                $admin_sal            = $row['admin_sal'];
                                                                $senior_admin_sal     = $row['senior_admin_sal'];
                                                                $chief_admin_sal      = $row['chief_admin_sal'];
                                                                $bvpo_sal             = $row['bvpo_sal'];

                                                                // ADD TO TOTALS
                                                                $tot_driver        += $driver_emp;
                                                                $tot_peon          += $peon_emp;
                                                                $tot_junior        += $junior_emp;
                                                                $tot_senior        += $senior_emp;
                                                                $tot_head          += $head_emp;
                                                                $tot_super         += $super_emp;
                                                                $tot_stat          += $stat_emp;
                                                                $tot_admin         += $admin_emp;
                                                                $tot_senior_admin  += $senior_admin_emp;
                                                                $tot_chief_admin   += $chief_admin_emp;
                                                                $tot_bvpo          += $bvpo_emp;
                                                                $tot_total_emp     += $total_employees;


                                                                $tot_driver_sal        += $driver_sal;
                                                                $tot_peon_sal          += $peon_sal;
                                                                $tot_junior_sal        += $junior_sal;
                                                                $tot_senior_sal        += $senior_sal;
                                                                $tot_head_sal          += $head_sal;
                                                                $tot_super_sal         += $super_sal;
                                                                $tot_stat_sal          += $stat_sal;
                                                                $tot_admin_sal         += $admin_sal;
                                                                $tot_senior_admin_sal  += $senior_admin_sal;
                                                                $tot_chief_admin_sal   += $chief_admin_sal;
                                                                $tot_bvpo_sal          += $bvpo_sal;
                                                            }
                                                        ?>
                                                            <tr>
                                                                <td><?php echo $rt++; ?></td>
                                                                <td><?php echo $district ?></td>
                                                                <td><?php echo $project ?></td>
                                                                <td><?php echo $month ?></td>
                                                                <td><?php echo $fin_year ?></td>
                                                                <td class="text-center"><?php echo !empty($status) ? $status : '<span class="blink">!</span>'; ?></td>
                                                                <td><?php echo $driver_emp ?></td>
                                                                <td><?php echo $driver_sal ?></td>
                                                                <td><?php echo $peon_emp ?></td>
                                                                <td><?php echo $peon_sal ?></td>
                                                                <td><?php echo $junior_emp ?></td>
                                                                <td><?php echo $junior_sal ?></td>
                                                                <td><?php echo $senior_emp ?></td>
                                                                <td><?php echo $senior_sal ?></td>
                                                                <td><?php echo $head_emp ?></td>
                                                                <td><?php echo $head_sal ?></td>
                                                                <td><?php echo $super_emp ?></td>
                                                                <td><?php echo $super_sal ?></td>
                                                                <td><?php echo $stat_emp ?></td>
                                                                <td><?php echo $stat_sal ?></td>
                                                                <td><?php echo $admin_emp ?></td>
                                                                <td><?php echo $admin_sal ?></td>
                                                                <td><?php echo $senior_admin_emp ?></td>
                                                                <td><?php echo $senior_admin_sal ?></td>
                                                                <td><?php echo $chief_admin_emp ?></td>
                                                                <td><?php echo $chief_admin_sal ?></td>
                                                                <td><?php echo $bvpo_emp ?></td>
                                                                <td><?php echo $bvpo_sal ?></td>
                                                                <td style="font-weight:bold;"><?php echo $total_employees; ?></td>
                                                                <td>
                                                                    <a href="../assets/innersheet/project/<?php echo $row['innersheet']; ?>" target="_blank">
                                                                        View <i class="fa fa-external-link" aria-hidden="true"></i>
                                                                    </a>
                                                                </td>
                                                            </tr>
                                                        <?php } ?>
                                                    </tbody>

                                                    <!-- TFOOT TOTALS -->
                                                    <tfoot style="font-weight:bold; background:#f0f0f0;">
                                                        <tr>
                                                            <td colspan="6" align="right">TOTAL :</td>

                                                            <td><?php echo $tot_driver; ?></td>
                                                            <td><?php echo $tot_driver_sal; ?></td>

                                                            <td><?php echo $tot_peon; ?></td>
                                                            <td><?php echo $tot_peon_sal; ?></td>

                                                            <td><?php echo $tot_junior; ?></td>
                                                            <td><?php echo $tot_junior_sal; ?></td>

                                                            <td><?php echo $tot_senior; ?></td>
                                                            <td><?php echo $tot_senior_sal; ?></td>

                                                            <td><?php echo $tot_head; ?></td>
                                                            <td><?php echo $tot_head_sal; ?></td>

                                                            <td><?php echo $tot_super; ?></td>
                                                            <td><?php echo $tot_super_sal; ?></td>

                                                            <td><?php echo $tot_stat; ?></td>
                                                            <td><?php echo $tot_stat_sal; ?></td>

                                                            <td><?php echo $tot_admin; ?></td>
                                                            <td><?php echo $tot_admin_sal; ?></td>

                                                            <td><?php echo $tot_senior_admin; ?></td>
                                                            <td><?php echo $tot_senior_admin_sal; ?></td>

                                                            <td><?php echo $tot_chief_admin; ?></td>
                                                            <td><?php echo $tot_chief_admin_sal; ?></td>

                                                            <td><?php echo $tot_bvpo; ?></td>
                                                            <td><?php echo $tot_bvpo_sal; ?></td>

                                                            <td><?php echo $tot_total_emp; ?></td>
                                                            <td></td>
                                                        </tr>
                                                    </tfoot>
                                                </table>
                                            </div>
                                        </div>
                                    <?php  } ?>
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