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
                                    <form class="row gy-2 gx-3 align-items-center mb-4" action="" method="post">

                                        <div class="col-auto">
                                            <label class="visually-hidden">Choose Caste</label>
                                            <select name="fc_caste" id="caste" class="form-control">
                                                <option selected disabled>Filter Caste</option>
                                                <option value="">All (UN + SC + ST + OBC + EWS)</option>
                                                <option value="EWS">EWS</option>
                                                <option value="OBC">OBC</option>
                                                <option value="SC">SC</option>
                                                <option value="ST">ST</option>
                                            </select>
                                        </div>

                                        <div class="col-auto">
                                            <label class="visually-hidden">Choose Category</label>
                                            <select name="fc_cat" id="cat" class="form-control">
                                                <option selected disabled>Filter Category</option>
                                                <option value="">All</option>
                                                <option value="Divyang">Divyang</option>
                                                <option value="Senani">Senani</option>
                                                <option value="Andolan">Andolan</option>
                                            </select>
                                        </div>
                                        <div class="col-auto">
                                            <label class="visually-hidden">Choose Limit</label>
                                            <select name="fc_limit" id="limit" class="form-control">
                                                <option selected disabled>Filter Limit</option>
                                                <option value="0-1500">0-1500</option>
                                                <option value="1500-3000">1500-3000</option>
                                                <option value="3000-4500">3000-4500</option>
                                                <option value="4500-6000">4500-6000</option>
                                                <option value="6000-7500">6000-7500</option>
                                                <option value="7500-9000">7500-9000</option>
                                            </select>
                                        </div>

                                        <div class="col-auto">
                                            <button type="submit" name="filter_d"
                                                class="btn btn-primary">Submit</button>
                                        </div>
                                    </form>
                                    <?php
                                    if (isset($_POST['filter_d'])) {
                                        $fc_cat = $_POST['fc_cat'];
                                        $fc_caste = $_POST['fc_caste'];
                                        $fc_limit = $_POST['fc_limit'];
                                        // list($offset, $limit) = explode('-', $fc_limit);

                                        list($start, $end) = explode('-', $fc_limit);
                                        $offset = (int)$start;
                                        $limit  = (int)$end - (int)$start;

                                    ?>
                                        <div class="table-responsive">
                                            <div class="table-scroll">
                                                <?php
                                                if ($fc_caste == '') {
                                                    // All categories
                                                    $sql_vacancy = "SELECT SUM(tot_vacancy) AS tot_vacancy FROM initial_aww_vacancy_details";
                                                } else {
                                                    // Specific caste
                                                    $fc_caste_safe = mysqli_real_escape_string($con, $fc_caste);
                                                    $sql_vacancy = "
                                                        SELECT SUM(tot_vacancy) AS tot_vacancy 
                                                        FROM initial_aww_vacancy_details 
                                                        WHERE category = '$fc_caste_safe'
                                                    ";
                                                }


                                                $result_vacancy = mysqli_query($con, $sql_vacancy) or die('MySQL Error: ' . mysqli_error($con));
                                                while ($row_vacancy = mysqli_fetch_array($result_vacancy)) {
                                                    $tot_vacancy = (int)($row_vacancy['tot_vacancy'] * 5);
                                                }

                                                $sql_final = "select form_id, new_form_id from initial_aww_final_step";
                                                $result_final = mysqli_query($con, $sql_final) or die('MySQL Error: ' . mysqli_error($con));
                                                while ($row_final = mysqli_fetch_array($result_final)) {
                                                    $form_id_final = $row_final['form_id'];
                                                    $new_form_id = $row_final['new_form_id'];
                                                }



                                                // Step 2: Build main query
                                                $sql = "
        SELECT t1.form_id, t1.awc_name, t1.awc_code, t1.filer_name, t1.filer_mob,
            t1.adhar_no, t1.dob, t1.doj, t1.caste_cat, t1.project_name, t1.district,
            t1.sector, t1.dom_no, t1.status, t2.pgrad_board, t2.pgrad_per, t2.grad_board,
            t2.grad_per, t2.int_board, t2.int_per, t2.high_board, t2.high_per,
            t2.eighth_board, t2.eighth_per, t2.fifth_board, t2.fifth_per, t2.high_div, t2.int_div, t2.grad_div, t2.pgrad_div,
            t3.status AS status3,t3.is_sup AS is_sup, t4.senani, t4.andolan, t4.divyang, t4.sociology,
            t4.state_award, t4.national_award, t5.form_id AS final_form_exists,
            (
                IF(IFNULL(t2.high_per,0)>=60,3,IF(IFNULL(t2.high_per,0)>=45,2,IF(IFNULL(t2.high_per,0)>0,1,0))) +
                IF(IFNULL(t2.int_per,0)>=60,3,IF(IFNULL(t2.int_per,0)>=45,2,IF(IFNULL(t2.int_per,0)>0,1,0))) +
                IF(IFNULL(t2.grad_per,0)>=60,3,IF(IFNULL(t2.grad_per,0)>=48,2,IF(IFNULL(t2.grad_per,0)>0,1,0))) +
                IF(IFNULL(t2.pgrad_per,0)>=60,3,IF(IFNULL(t2.pgrad_per,0)>=48,2,IF(IFNULL(t2.pgrad_per,0)>0,1,0))) +
                IF(t4.sociology='Yes',1,0) +
                IF(t4.state_award='Yes',4,0) +
                IF(t4.national_award='Yes',6,0) +
                GREATEST(TIMESTAMPDIFF(YEAR, t1.doj, '2025-07-01') - 10, 0)
            ) AS merit_point_per,
             (
            CASE t2.high_div WHEN 'First' THEN 3 WHEN 'Second' THEN 2 WHEN 'Third' THEN 1 ELSE 0 END +
            CASE t2.int_div  WHEN 'First' THEN 3 WHEN 'Second' THEN 2 WHEN 'Third' THEN 1 ELSE 0 END +
            CASE t2.grad_div WHEN 'First' THEN 3 WHEN 'Second' THEN 2 WHEN 'Third' THEN 1 ELSE 0 END +
            CASE t2.pgrad_div WHEN 'First' THEN 3 WHEN 'Second' THEN 2 WHEN 'Third' THEN 1 ELSE 0 END +
            IF(t4.sociology='Yes',1,0) +
            IF(t4.state_award='Yes',4,0) +
            IF(t4.national_award='Yes',6,0) +
            GREATEST(TIMESTAMPDIFF(YEAR,t1.doj,'2025-07-01')-10,0)
        ) AS merit_point_div
        FROM initial_aww_step1 AS t1
        JOIN initial_aww_step3 t3 
        ON t3.form_id = t1.form_id 
    AND t3.status IN ('Final', 'Step3')
        LEFT JOIN initial_aww_step2 AS t2 ON t2.form_id = t1.form_id
        LEFT JOIN initial_aww_step1_other AS t4 ON t4.form_id = t1.form_id
        LEFT JOIN initial_aww_final_step AS t5 ON t5.form_id = t1.form_id
        WHERE t2.grad_per IS NOT NULL
        AND t2.grad_per NOT IN ('', '0', '0.00')
        AND t1.status != 'Hide'
        AND t1.doj <= '2015-07-01'
        AND t1.dob BETWEEN 
            DATE_SUB('2025-07-01', INTERVAL 59 YEAR)
            AND DATE_SUB('2025-07-01', INTERVAL 31 YEAR)
    ";

                                                // Step 3: Apply caste filter if exists
                                                if ($fc_caste !== '') {
                                                    $fc_caste_safe = mysqli_real_escape_string($con, $fc_caste);

                                                    if ($fc_caste === 'EWS') {
                                                        // EWS requires both caste + EWS flag
                                                        $sql .= " AND t3.is_ews = 'Yes'";
                                                    } else {
                                                        // Normal caste filter
                                                        $sql .= " AND t1.caste_cat = '$fc_caste_safe'";
                                                    }
                                                }


                                                // Step 4: Apply special category filter
                                                if ($fc_cat !== '') {
                                                    switch ($fc_cat) {
                                                        case 'Divyang':
                                                            $sql .= " AND t4.divyang != 'No' AND t4.senani = 'No' AND t4.andolan = 'No'";
                                                            break;
                                                        case 'Senani':
                                                            $sql .= " AND t4.senani = 'Yes' AND t4.divyang = 'No' AND t4.andolan = 'No'";
                                                            break;
                                                        case 'Andolan':
                                                            $sql .= " AND t4.andolan = 'Yes' AND t4.divyang = 'No' AND t4.senani = 'No'";
                                                            break;
                                                    }
                                                }

                                                // Step 6: Final ordering and limit
                                                //                                             $sql .= " ORDER BY
                                                // merit_point DESC,
                                                // t1.dob ASC,
                                                // CASE t2.pgrad_div
                                                //     WHEN 'First' THEN 3
                                                //     WHEN 'Second' THEN 2
                                                //     WHEN 'Third' THEN 1
                                                //     ELSE 0
                                                // END DESC,
                                                // CASE t2.grad_div
                                                //     WHEN 'First' THEN 3
                                                //     WHEN 'Second' THEN 2
                                                //     WHEN 'Third' THEN 1
                                                //     ELSE 0
                                                // END DESC,
                                                // t2.pgrad_per DESC,
                                                // t2.grad_per DESC LIMIT $offset,$limit";


                                                $sql .= " ORDER BY
    merit_point_per DESC,
    t1.dob ASC LIMIT $offset,$limit";

                                                // Step 7: Execute safely
                                                $res = mysqli_query($con, $sql);
                                                if (!$res) {
                                                    die("Main Query Error: " . mysqli_error($con) . "<br>Query: " . $sql);
                                                }

                                                // Qualification function
                                                function getQualification($row)
                                                {
                                                    if (!empty($row['pgrad_per']) && $row['pgrad_per'] > 0)
                                                        return "Post Graduate";

                                                    if (!empty($row['grad_per']) && $row['grad_per'] > 0)
                                                        return "Graduate";

                                                    if (!empty($row['int_per']) && $row['int_per'] > 0)
                                                        return "Intermediate";

                                                    if (!empty($row['high_per']) && $row['high_per'] > 0)
                                                        return "High School";

                                                    if (!empty($row['eighth_per']) && $row['eighth_per'] > 0)
                                                        return "Eighth";

                                                    if (!empty($row['fifth_per']) && $row['fifth_per'] > 0)
                                                        return "Fifth";

                                                    return "Pending";
                                                }
                                                ?>

                                                <h4 class="text-center text-danger mt-3 mb-3">
                                                    Filter By Caste Category : <?= (!empty($fc_caste) ? $fc_caste : 'All Categories'); ?>
                                                    and Special Category : <?= ($fc_cat != '' ? $fc_cat : 'All'); ?>
                                                    and limit set from <?= $start; ?> To <?= $end; ?>
                                                </h4>

                                                <h5 class="text-center mt-2 mb-4 d-flex justify-content-center align-items-center gap-4 flex-wrap">
                                                    <span class="d-flex align-items-center gap-2">
                                                        <strong>Denied To promotion</strong>
                                                        <span style="width:18px;height:14px;background-color:#0000ff2b;border:1px solid #0000ff2b;display:inline-block;"></span>
                                                    </span>
                                                    <span class="d-flex align-items-center gap-2">
                                                        <strong>Application Received with Declaration</strong>
                                                        <span style="width:18px;height:14px;background-color:#ffe5b4;border:1px solid #e0b873;display:inline-block;"></span>
                                                    </span>

                                                    <span class="d-flex align-items-center gap-2">
                                                        <strong>Application without Declaration</strong>
                                                        <span style="width:18px;height:14px;background-color:#f8d7da;border:1px solid #e0b873;display:inline-block;"></span>
                                                    </span>

                                                    <span class="d-flex align-items-center gap-2">
                                                        <strong>Application not in 5%</strong>
                                                        <span style="width:18px;height:14px;background-color:#e0e0e0;border:1px solid #bdbdbd;display:inline-block;"></span>
                                                    </span>
                                                </h5>



                                                <!-- MAIN TABLE -->
                                                <div class="table-responsive">
                                                    <table id="datatable-buttons" class="table table-bordered table-striped align-middle text-center">
                                                        <thead class="table-primary">
                                                            <tr>
                                                                <td colspan="20">Candidate Details</td>
                                                                <td colspan="10">Merit</td>
                                                            </tr>
                                                            <tr>
                                                                <th>S.No</th>
                                                                <th>Status</th>
                                                                <th>District</th>
                                                                <th>Project</th>
                                                                <th>Sector</th>
                                                                <th>AWC Name</th>
                                                                <th>AWC Code</th>
                                                                <th>Form ID</th>
                                                                <th>Worker Name</th>
                                                                <th>Mobile</th>
                                                                <th>Age<br><small style="color:blue">(as on 1-July-2025)</small></th>
                                                                <th>DOJ</th>
                                                                <th>Joining Time Period<br><small style="color:blue">(as on 1-July-2025)</small></th>
                                                                <th>Aadhar</th>
                                                                <th>Caste Category</th>
                                                                <th>Highest Qualification</th>
                                                                <th>Disabled Category</th>
                                                                <th>Senani</th>
                                                                <th>Andolan</th>
                                                                <th>View Form</th>
                                                                <th>10th % (points)</th>
                                                                <th>12th % (points)</th>
                                                                <th>Graduation (points)</th>
                                                                <th>Post-Graduation (points)</th>
                                                                <th>Sociology</th>
                                                                <th>State Award</th>
                                                                <th>National Award</th>
                                                                <th>Joining Points</th>
                                                                <th>Points Per</th>
                                                                <th>Points Div</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            <?php
                                                            $rt = 1;

                                                            if (!$res) {
                                                                die("MySQL Query Error: " . mysqli_error($con) . "<br>Query: " . $sql);
                                                            }
                                                            while ($row = mysqli_fetch_assoc($res)):
                                                                $qualification = getQualification($row);
                                                            ?>
                                                                <?php
                                                                $rowColor = "";
                                                                $statusText = "";

                                                                // Rule 3: after 415 rows → GREY
                                                                if ($rt > 415) {
                                                                    $rowColor = "style='background-color:#e0e0e0;'";
                                                                    $statusText = "Count: $rt (After 415)";
                                                                }
                                                                // Rule 1: form_id exists in aww_final_step → ORANGE
                                                                elseif (!empty($row['final_form_exists'])) {
                                                                    $rowColor = "style='background-color:#ffe5b4;'";
                                                                    $statusText = "Count: $rt (Final Step Done)";
                                                                } elseif ($row['is_sup'] == 'No') {
                                                                    $rowColor = "style='background-color:#0000ff2b;'";
                                                                    $statusText = "Count: $rt (Denied To Promotion)";
                                                                }
                                                                // Rule 2: form_id NOT in aww_final_step → RED
                                                                else {
                                                                    $rowColor = "style='background-color:#f8d7da;'";
                                                                    $statusText = "Count: $rt (Final Step Pending)";
                                                                }
                                                                ?>

                                                                <tr <?= $rowColor ?>>

                                                                    <td><?= $rt++ ?></td>
                                                                    <td><?= $statusText ?></td>
                                                                    <td><?= htmlspecialchars($row['district']) ?></td>
                                                                    <td><?= htmlspecialchars($row['project_name']) ?></td>
                                                                    <td><?= htmlspecialchars($row['sector']) ?></td>
                                                                    <td><?= htmlspecialchars($row['awc_name']) ?></td>
                                                                    <td><?= htmlspecialchars($row['awc_code']) ?></td>
                                                                    <td><?= htmlspecialchars($row['form_id']) ?></td>
                                                                    <td><?= htmlspecialchars($row['filer_name']) ?></td>
                                                                    <td><?= htmlspecialchars($row['filer_mob']) ?></td>
                                                                    <td>
                                                                        <?php
                                                                        if (!empty($row['dob']) && $row['dob'] != '0000-00-00') {
                                                                            $dob = new DateTime($row['dob']);
                                                                            $asOnDate = new DateTime('2025-07-01');
                                                                            $ageInterval = $dob->diff($asOnDate);
                                                                            echo htmlspecialchars($row['dob']) . "<br>";
                                                                            echo "<small style='color:green;'>(" . $ageInterval->y . " Yr " . $ageInterval->m . " Mo " . $ageInterval->d . " Dy)</small>";
                                                                        }
                                                                        ?>
                                                                    </td>
                                                                    <td><?= htmlspecialchars($row['doj']) ?></td>
                                                                    <td>
                                                                        <?php
                                                                        $doj = new DateTime($row['doj']);
                                                                        $as_on = new DateTime('2025-07-01');
                                                                        $diff = $doj->diff($as_on);
                                                                        $j_point = $diff->y - 10;
                                                                        echo $diff->y . " years " . $diff->m . " months " . $diff->d . " days";
                                                                        ?>
                                                                    </td>
                                                                    <td><?= htmlspecialchars($row['adhar_no']) ?></td>
                                                                    <td><?= htmlspecialchars($row['caste_cat']) ?></td>
                                                                    <td><?= $qualification ?></td>
                                                                    <td><?= htmlspecialchars($row['divyang']) ?></td>
                                                                    <td><?= htmlspecialchars($row['senani']) ?></td>
                                                                    <td><?= htmlspecialchars($row['andolan']) ?></td>
                                                                    <td>
                                                                        <a href="aww_preview_final.php?form_id=<?= urlencode($row['form_id']) ?>" class="btn btn-primary btn-sm" target="_blank">
                                                                            <i class="fa fa-external-link"></i>
                                                                        </a>
                                                                        <!-- <?php if ($row['status3'] == 'Final'): ?>
                                                                                <a href="aww_preview_final.php?form_id=<?= urlencode($row['form_id']) ?>" class="btn btn-primary btn-sm" target="_blank">
                                                                                    <i class="fa fa-external-link"></i>
                                                                                </a>
                                                                            <?php else: ?>
                                                                                <span class="text-danger fw-bold">Not Final Submitted</span>
                                                                            <?php endif; ?> -->
                                                                    </td>
                                                                    <?php
                                                                    $high_point = ($row['high_per'] >= 60) ? 3 : (($row['high_per'] >= 45) ? 2 : (($row['high_per'] > 0) ? 1 : 0));
                                                                    $int_point  = ($row['int_per'] >= 60) ? 3 : (($row['int_per'] >= 45) ? 2 : (($row['int_per'] > 0) ? 1 : 0));
                                                                    $grad_point = ($row['grad_per'] >= 60) ? 3 : (($row['grad_per'] >= 48) ? 2 : (($row['grad_per'] > 0) ? 1 : 0));
                                                                    $pgrad_point = ($row['pgrad_per'] >= 60) ? 3 : (($row['pgrad_per'] >= 48) ? 2 : (($row['pgrad_per'] > 0) ? 1 : 0));
                                                                    $soc_point  = ($row['sociology'] == 'Yes') ? 1 : 0;
                                                                    $state_award  = ($row['state_award'] == 'Yes') ? 4 : 0;
                                                                    $national_award  = ($row['national_award'] == 'Yes') ? 6 : 0;
                                                                    $merit_point = $high_point + $int_point + $grad_point + $pgrad_point + $j_point + $soc_point + $state_award + $national_award;
                                                                    ?>
                                                                    <td><?= $row['high_per'] ?>% <small style="color:red;">(<?= $high_point ?>)</small><br>
                                                                        [<?= $row['high_div'] ?>]
                                                                    </td>
                                                                    <td><?= $row['int_per'] ?>% <small style="color:red;">(<?= $int_point ?>)</small><br>
                                                                        [<?= $row['int_div'] ?>]
                                                                    </td>
                                                                    <td><?= $row['grad_per'] ?>% <small style="color:red;">(<?= $grad_point ?>)</small><br>
                                                                        [<?= $row['grad_div'] ?>]
                                                                    </td>
                                                                    <td><?= $row['pgrad_per'] ?>% <small style="color:red;">(<?= $pgrad_point ?>)</small><br>
                                                                        [<?= $row['pgrad_div'] ?>]
                                                                    </td>
                                                                    <td><?= $row['sociology'] ?> <small style="color:red;">(<?= $soc_point ?>)</small></td>
                                                                    <td><?= $row['state_award'] ?> <small style="color:red;">(<?= $state_award ?>)</small></td>
                                                                    <td><?= $row['national_award'] ?> <small style="color:red;">(<?= $national_award ?>)</small></td>
                                                                    <td><small style="color:red;"><?= $j_point ?></small></td>
                                                                    <td><?= $merit_point ?></td>
                                                                    <td><?= $row['merit_point_div']; ?></td>
                                                                </tr>
                                                            <?php endwhile; ?>
                                                        </tbody>
                                                    </table>
                                                </div>

                                            </div>
                                        </div>

                                    <?php } ?>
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