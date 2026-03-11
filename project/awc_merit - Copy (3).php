<!doctype html>
<html lang="en">

<?php require 'head.php'; ?>
<style>
    .table-scroll {
        /* max-height: 700px; */
        overflow-y: auto;
        position: relative;
    }

    td {
        min-width: 80px;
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
<?php $fc_project = $_SESSION['project_code']; ?>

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

                                    <div class="row justify-content-center mb-3">
                                        <div class="col-12 col-sm-10 col-md-8 col-lg-6 col-xl-5">
                                            <div class="card mt-3 shadow-lg border">
                                                <form class="p-3" id="docUploadForm">
                                                    <label class="form-label fw-semibold">
                                                        Upload Document (Only after all forms are verified)
                                                    </label>

                                                    <input type="file"
                                                        class="form-control"
                                                        id="docFile"
                                                        required>

                                                    <button type="submit"
                                                        class="btn btn-primary mt-3 w-100"
                                                        id="docSubmitBtn">
                                                        Submit
                                                    </button>

                                                    <div id="docWarningMsg"
                                                        style="display:none; color:red; font-weight:bold; margin-top:10px;">
                                                        ⚠ सभी आवेदन सत्यापित होने के बाद ही दस्तावेज़ अपलोड किया जा सकता है।
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>

                                    <script>
                                        document.addEventListener("DOMContentLoaded", function() {

                                            // Check if any status has blink class
                                            if (document.querySelector('table .blink')) {

                                                // Disable form
                                                document.getElementById('docFile').disabled = true;
                                                document.getElementById('docSubmitBtn').disabled = true;

                                                // Show warning
                                                document.getElementById('docWarningMsg').style.display = 'block';

                                            } else {

                                                // Enable form
                                                document.getElementById('docFile').disabled = false;
                                                document.getElementById('docSubmitBtn').disabled = false;

                                                // Hide warning
                                                document.getElementById('docWarningMsg').style.display = 'none';
                                            }
                                        });
                                    </script>

                                    <hr>

                                    <?php
                                    $fc_cat = '';
                                    $fc_caste = '';

                                    ?>
                                    <div class="table-responsive">
                                        <div class="table-scroll">
                                            <?php

                                            // $sql_vacancy = "SELECT SUM(tot_vacancy) AS tot_vacancy FROM aww_vacancy_details;";
                                            $sql_vacancy = "SELECT * FROM aww_vacancy_details";
                                            $res_vacancy = mysqli_query($con, $sql_vacancy);

                                            $tot_vacancy = 0;
                                            $ur = 0;
                                            $ews = 0;

                                            while ($row_vacancy = mysqli_fetch_assoc($res_vacancy)) {
                                                // Total vacancies (all categories)
                                                $tot_vacancy += (int)$row_vacancy['tot_vacancy'] * 5; // if you want to multiply each by 5

                                                // Assign per category
                                                if ($row_vacancy['category'] == 'UR') {
                                                    $ur = (int)$row_vacancy['tot_vacancy'];
                                                } elseif ($row_vacancy['category'] == 'EWS') {
                                                    $ews = (int)$row_vacancy['tot_vacancy'];
                                                } elseif ($row_vacancy['category'] == 'OBC') {
                                                    $obc = (int)$row_vacancy['tot_vacancy'];
                                                } elseif ($row_vacancy['category'] == 'SC') {
                                                    $sc = (int)$row_vacancy['tot_vacancy'];
                                                } elseif ($row_vacancy['category'] == 'ST') {
                                                    $st = (int)$row_vacancy['tot_vacancy'];
                                                }
                                            }

                                            $sql = "
                                                                        SELECT *
                                                                        FROM (
                                                                        SELECT 
                                                                        t1.form_id,
                                                                        t1.district,
                                                                        t1.project_name,
                                                                        t1.sector,
                                                                        t1.awc_name,
                                                                        t1.awc_code,
                                                                        t1.filer_name,
                                                                        t1.filer_mob,
                                                                        t1.dob,
                                                                        t1.doj,
                                                                        t1.adhar_no,
                                                                        t1.caste_cat,
                                                                        t1.status,

                                                                        t2.high_per,
                                                                        t2.int_per,
                                                                        t2.grad_per,
                                                                        t2.pgrad_per,

                                                                        t3.status AS status3,

                                                                        t4.senani,
                                                                        t4.andolan,
                                                                        t4.divyang,
                                                                        t4.sociology,
                                                                        t4.state_award,
                                                                        t4.national_award,

                                                                        t5.form_id AS final_form_exists,

                                                                        (
                                                                            CASE t2.high_div
                                                                                WHEN 'First'  THEN 3
                                                                                WHEN 'Second' THEN 2
                                                                                WHEN 'Third'  THEN 1
                                                                                ELSE 0
                                                                            END +
                                                                            CASE t2.int_div
                                                                                WHEN 'First'  THEN 3
                                                                                WHEN 'Second' THEN 2
                                                                                WHEN 'Third'  THEN 1
                                                                                ELSE 0
                                                                            END +
                                                                            CASE t2.grad_div
                                                                                WHEN 'First'  THEN 3
                                                                                WHEN 'Second' THEN 2
                                                                                WHEN 'Third'  THEN 1
                                                                                ELSE 0
                                                                            END +
                                                                            CASE t2.pgrad_div
                                                                                WHEN 'First'  THEN 3
                                                                                WHEN 'Second' THEN 2
                                                                                WHEN 'Third'  THEN 1
                                                                                ELSE 0
                                                                            END +
                                                                            IF(t4.sociology = 'Yes', 1, 0) +
                                                                            IF(t4.state_award = 'Yes', 4, 0) +
                                                                            IF(t4.national_award = 'Yes', 6, 0) +
                                                                            GREATEST(TIMESTAMPDIFF(YEAR, t1.doj, '2025-07-01') - 10, 0)
                                                                        ) AS merit_point

                                                                    FROM aww_step1 t1
                                                                    JOIN aww_step3 t3 
                                                                    ON t3.form_id = t1.form_id 
                                                                    AND t3.status IN ('Final', 'Step3')
                                                                    LEFT JOIN aww_step2 t2 ON t2.form_id = t1.form_id
                                                                    LEFT JOIN aww_step1_other t4 ON t4.form_id = t1.form_id
                                                                    LEFT JOIN aww_final_step t5 ON t5.form_id = t1.form_id

                                                                    WHERE t2.grad_per IS NOT NULL
                                                                    AND t2.grad_per NOT IN ('','0','0.00')
                                                                    AND t1.status != 'Hide'
                                                                    AND t1.doj <= '2015-07-01'
                                                                    AND t1.dob BETWEEN DATE_SUB('2025-07-01', INTERVAL 59 YEAR)
                                                                    AND DATE_SUB('2025-07-01', INTERVAL 31 YEAR)
                                                                ";

                                            $sql .= "ORDER BY merit_point DESC, t1.dob ASC, 
                                                                CASE t2.pgrad_div
                                                                        WHEN 'First' THEN 3
                                                                        WHEN 'Second' THEN 2
                                                                        WHEN 'Third' THEN 1
                                                                        ELSE 0
                                                                    END DESC,
                                                                    CASE t2.grad_div
                                                                        WHEN 'First' THEN 3
                                                                        WHEN 'Second' THEN 2
                                                                        WHEN 'Third' THEN 1
                                                                        ELSE 0
                                                                    END DESC,
                                                                    t2.pgrad_per DESC,
                                                                    t2.grad_per DESC
                                                                    LIMIT $tot_vacancy) AS merit_list ORDER BY sector ASC, filer_name ASC";

                                            $res = mysqli_query($con, $sql);
                                            ?>

                                            <!-- MAIN TABLE -->
                                            <div class="table-responsive">
                                                <table id="datatable-buttons" class="table table-bordered table-striped align-middle text-center">
                                                    <thead class="table-primary">

                                                        <tr>
                                                            <th>S.No</th>
                                                            <th>Status</th>
                                                            <th>Verify Form</th>
                                                            <th>District</th>
                                                            <th>Project</th>
                                                            <th>Sector</th>
                                                            <th>AWC Name</th>
                                                            <th>AWC Code</th>
                                                            <th>Worker Name</th>
                                                            <th>Mobile</th>
                                                            <th>Age<br><small style="color:blue">(as on 1-July-2025)</small></th>
                                                            <th>DOJ<br><small style="color:blue">(as on 1-July-2025)</small></th>
                                                            <th>Aadhar</th>
                                                            <th>Caste</th>
                                                            <th>View Form</th>
                                                            <!-- <th>Points</th> -->
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <?php
                                                        $sn = 1;
                                                        $state_rank = 1;

                                                        while ($row = mysqli_fetch_assoc($res)):

                                                            /* ============================
                                                                PROJECT FILTER (DISPLAY ONLY)
                                                                ============================ */
                                                            if ($row['project_name'] !== $fc_project) {
                                                                $state_rank++;
                                                                continue;
                                                            }


                                                            /* ============================
                                                                    AGE CALCULATION
                                                                    ============================ */
                                                            $ageText = '';
                                                            if (!empty($row['dob']) && $row['dob'] != '0000-00-00') {
                                                                $dob = new DateTime($row['dob']);
                                                                $asOn = new DateTime('2025-07-01');
                                                                $age = $dob->diff($asOn);
                                                                $ageText = $row['dob'] . "<br><small style='color:green;'>({$age->y} Yr {$age->m} Mo {$age->d} Dy)</small>";
                                                            }

                                                            /* ============================
                                                                DOJ / JOINING POINTS
                                                                ============================ */
                                                            $doj = new DateTime($row['doj']);
                                                            $asOn = new DateTime('2025-07-01');
                                                            $dojDiff = $doj->diff($asOn);
                                                            $joining_points = max($dojDiff->y - 10, 0);

                                                            /* ============================
                                                                MERIT POINT CALC
                                                                ============================ */
                                                            $high_point  = ($row['high_per'] >= 60) ? 3 : (($row['high_per'] >= 45) ? 2 : (($row['high_per'] > 0) ? 1 : 0));
                                                            $int_point   = ($row['int_per'] >= 60)  ? 3 : (($row['int_per'] >= 45)  ? 2 : (($row['int_per'] > 0)  ? 1 : 0));
                                                            $grad_point  = ($row['grad_per'] >= 60) ? 3 : (($row['grad_per'] >= 48) ? 2 : (($row['grad_per'] > 0) ? 1 : 0));
                                                            $pgrad_point = ($row['pgrad_per'] >= 60) ? 3 : (($row['pgrad_per'] >= 48) ? 2 : (($row['pgrad_per'] > 0) ? 1 : 0));
                                                            $soc_point   = ($row['sociology'] == 'Yes') ? 1 : 0;
                                                            $state_award = ($row['state_award'] == 'Yes') ? 4 : 0;
                                                            $national_award = ($row['national_award'] == 'Yes') ? 6 : 0;

                                                            $merit_point = $high_point + $int_point + $grad_point + $pgrad_point
                                                                + $joining_points + $soc_point + $state_award + $national_award;
                                                        ?>

                                                            <tr>

                                                                <td><?= $sn++ ?></td>
                                                                <td class="text-danger blink">Pending !!!</td>
                                                                <td>
                                                                    <a href="aww_step1_verify.php?form_id=<?php echo $row['form_id'] ?>" class="btn btn-primary">
                                                                        Verify Form <i class="fa fa-external-link" aria-hidden="true"></i>
                                                                    </a>
                                                                </td>
                                                                <td><?= htmlspecialchars($row['district']) ?></td>
                                                                <td><?= htmlspecialchars($row['project_name']) ?></td>
                                                                <td><?= htmlspecialchars($row['sector']) ?></td>
                                                                <td><?= htmlspecialchars($row['awc_name']) ?></td>
                                                                <td><?= htmlspecialchars($row['awc_code']) ?></td>
                                                                <!-- <td>abc</td>
                                                                <td>123</td> -->
                                                                <td><?= htmlspecialchars($row['filer_name']) ?></td>
                                                                <td><?= htmlspecialchars($row['filer_mob']) ?></td>
                                                                <td><?= $ageText ?></td>
                                                                <td><?= htmlspecialchars($row['doj']) ?> <br>
                                                                    <small style='color:green;'>(<?= $dojDiff->y ?> Yr <?= $dojDiff->m ?> Mo <?= $dojDiff->d ?> Dy) </small>

                                                                </td>
                                                                <td><?= htmlspecialchars($row['adhar_no']) ?></td>
                                                                <td><?= htmlspecialchars($row['caste_cat']) ?></td>

                                                                <td>
                                                                    <a href="aww_preview_final.php?form_id=<?= urlencode($row['form_id']) ?>"
                                                                        target="_blank"
                                                                        class="btn btn-sm btn-primary">
                                                                        <i class="fa fa-external-link"></i>
                                                                    </a>
                                                                </td>
                                                                <!-- <td><strong><?= $merit_point ?></strong></td> -->
                                                                <!-- <td><strong><?= $row['merit_point'] ?></strong></td> -->

                                                            </tr>

                                                        <?php
                                                            $state_rank++;
                                                        endwhile;
                                                        ?>
                                                    </tbody>

                                                </table>
                                            </div>

                                        </div>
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