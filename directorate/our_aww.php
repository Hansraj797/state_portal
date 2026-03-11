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
                                            <h3 class="fs-4 flex-grow-1 mb-3">Anganwadi Worker</h3>
                                        </div>
                                    </div>

                                    <div class="table-responsive">
                                        <form class="row gy-2 gx-3 align-items-center" action="" method="post">

                                            <div class="col-auto">
                                                <label class="visually-hidden">District Name</label>
                                                <select name="fc_district" id="district" class="form-control">
                                                    <option selected disabled>Filter District</option>
                                                    <?php
                                                    $sql = mysqli_query($con, "SELECT DISTINCT district_new FROM cdpo_login");
                                                    while ($row = mysqli_fetch_array($sql)) {
                                                        echo "<option value='" . $row['district_new'] . "'>" . $row['district_new'] . "</option>";
                                                    }
                                                    ?>
                                                </select>
                                            </div>

                                            <div class="col-auto">
                                                <label class="visually-hidden">Project Name</label>
                                                <select name="fc_project" id="project" class="form-control">
                                                    <option selected disabled>Filter Project</option>
                                                    <option value="All">All Project</option>
                                                </select>
                                            </div>

                                            <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
                                            <script>
                                                $(document).ready(function () {
                                                    $('#district').change(function () {
                                                        var district = $(this).val();
                                                        $.ajax({
                                                            url: "get_projects.php",
                                                            method: "POST",
                                                            data: { fc_district: district },
                                                            success: function (data) {
                                                                $('#project').html(data);
                                                            }
                                                        });
                                                    });
                                                });
                                            </script>

                                            <div class="col-auto">
                                                <button type="submit" name="filter_d"
                                                    class="btn btn-primary">Submit</button>
                                            </div>
                                        </form>

                                        <?php
                                        if (isset($_POST['filter_d'])) {
                                            $fc_district = $_POST['fc_district'];
                                            $fc_project = $_POST['fc_project'];

                                            ?>
                                            <div class="table-scroll">
                                            <table id="datatable-buttons" class="table table-bordered mb-0">
                                                    <h3 class="text-center text-danger">Centers of District :
                                                        <?= $fc_district ?> || Project : <?= $fc_project ?>
                                                    </h3>
                                                    <thead>
                                                        <tr>
                                                            <th>S.no</th>
                                                            <th>Project</th>
                                                            <th>Sector</th>
                                                            <th>AWC Name</th>
                                                            <th>AWC Code</th>
                                                            <th>Form ID</th>
                                                            <th>Worker Name</th>
                                                            <th>Mobile</th>
                                                            <th>Age</th>
                                                            <th>Aadhar</th>
                                                            <th>Domicile No</th>
                                                            <th>Ayushman Card</th>
                                                            <th>PMJJBY</th>
                                                            <th>PMSBY</th>
                                                            <th>Caste Category</th>
                                                            <th>Highest Qualification</th>
                                                            <th>Disabled Category</th>
                                                            <th>View Form</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <?php
                                                        $rt = 1;
                                                        $sql = "SELECT t1.form_id, t1.awc_name, t1.awc_code, t1.filer_name, t1.filer_mob, t1.adhar_no, t1.age, t1.caste_cat, t1.project_name, t1.sector, t1.dom_no, t1.status, t2.pgrad_board, t2.pgrad_per, t2.grad_board, t2.grad_per, t2.int_board, t2.int_per, t2.high_board, t2.high_per, t2.eighth_board, t2.eighth_per, t2.fifth_board, t2.fifth_per, t3.status AS status3, t4.ayush_no, t4.pmjjby, t4.pmsby, t4.divyang FROM aww_step1 t1 LEFT JOIN aww_step2 t2 ON t1.form_id = t2.form_id LEFT JOIN aww_step3 t3 ON t1.form_id = t3.form_id LEFT JOIN aww_step1_other t4 ON t1.form_id = t4.form_id WHERE t1.district = '$fc_district' AND t1.status!='Hide'";

                                                        if ($fc_project !== 'All') {
                                                            $sql .= " AND t1.project_name = '$fc_project'";
                                                        }

                                                        $sql .= " ORDER BY t1.project_name ASC, t1.sector ASC, t1.awc_name ASC";

                                                        $res = mysqli_query($con, $sql) or die("Error: Database not connected");

                                                        function getQualification($row)
                                                        {
                                                            if (!empty($row['pgrad_board']) && !empty($row['pgrad_per']))
                                                                return "Post Graduate";
                                                            if (!empty($row['grad_board']) && !empty($row['grad_per']))
                                                                return "Graduate";
                                                            if (!empty($row['int_board']) && !empty($row['int_per']))
                                                                return "Intermediate";
                                                            if (!empty($row['high_board']) && !empty($row['high_per']))
                                                                return "High School";
                                                            if (!empty($row['eighth_board']) && !empty($row['eighth_per']))
                                                                return "Eighth";
                                                            if (!empty($row['fifth_board']) && !empty($row['fifth_per']))
                                                                return "Fifth";
                                                            return "Pending";
                                                        }

                                                        while ($row = mysqli_fetch_assoc($res)): ?>
                                                            <tr <?= ($row['status3'] == 'Final') ? '' : "style='background-color:#f8d7da;'" ?>>
                                                                <td><?= $rt++ ?></td>
                                                                <td><?= htmlspecialchars($row['project_name']) ?></td>
                                                                <td><?= htmlspecialchars($row['sector']) ?></td>
                                                                <td><?= htmlspecialchars($row['awc_name']) ?></td>
                                                                <td><?= htmlspecialchars($row['awc_code']) ?></td>
                                                                <td><?= htmlspecialchars($row['form_id']) ?></td>
                                                                <td><?= htmlspecialchars($row['filer_name']) ?></td>
                                                                <td><?= htmlspecialchars($row['filer_mob']) ?></td>
                                                                <td><?= htmlspecialchars($row['age']) ?></td>
                                                                <td><?= htmlspecialchars($row['adhar_no']) ?></td>
                                                                <td><?= (!empty($row['dom_no'])) ? htmlspecialchars($row['dom_no']) : "Not Filled" ?>
                                                                </td>
                                                                <td><?= (!empty($row['ayush_no'])) ? htmlspecialchars($row['ayush_no']) : "Not Filled" ?>
                                                                </td>
                                                                <td><?= (!empty($row['pmjjby'])) ? htmlspecialchars($row['pmjjby']) : "Not Filled" ?>
                                                                </td>
                                                                <td><?= (!empty($row['pmsby'])) ? htmlspecialchars($row['pmsby']) : "Not Filled" ?>
                                                                </td>
                                                                <td><?= htmlspecialchars($row['caste_cat']) ?></td>
                                                                <td><?= getQualification($row) ?></td>
                                                                <td><?= (!empty($row['divyang'])) ? htmlspecialchars($row['divyang']) : "Not Filled" ?>
                                                                </td>
                                                                <td>
                                                                    <?php if ($row['status3'] == 'Final'): ?>
                                                                        <a href="aww_preview.php?form_id=<?= urlencode($row['form_id']) ?>"
                                                                            class="btn btn-primary btn-sm" target="_blank">
                                                                            <i class="fa fa-external-link"></i>
                                                                        </a>
                                                                    <?php else: ?>
                                                                        Not Final Submitted
                                                                    <?php endif; ?>
                                                                </td>
                                                            </tr>
                                                        <?php endwhile; ?>
                                                    </tbody>

                                                </table>
                                            </div>
                                        <?php } ?>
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