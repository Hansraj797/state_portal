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
                                            $(document).ready(function() {
                                                $('#district').change(function() {
                                                    var district = $(this).val();
                                                    $.ajax({
                                                        url: "get_projects.php",
                                                        method: "POST",
                                                        data: {
                                                            fc_district: district
                                                        },
                                                        success: function(data) {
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
                                        <div class="table-responsive">
                                            <div class="table-scroll">
                                                <?php
                                                // Fetch caste list dynamically
                                                $caste_sql = "SELECT DISTINCT caste_cat FROM aww_step1 WHERE caste_cat!='' ORDER BY caste_cat ASC";
                                                $caste_res = mysqli_query($con, $caste_sql);

                                                // Main query
                                                $sql = "
SELECT 
    t1.form_id, 
    t1.awc_name, 
    t1.awc_code, 
    t1.filer_name, 
    t1.filer_mob,
    t1.adhar_no, 
    t1.dob, 
    t1.doj, 
    t1.caste_cat, 
    t1.project_name, 
    t1.district, 
    t1.sector, 
    t1.dom_no,
    t1.status, 
    t2.pgrad_board, 
    t2.pgrad_per, 
    t2.grad_board, 
    t2.grad_per,
    t2.int_board, 
    t2.int_per, 
    t2.high_board, 
    t2.high_per,
    t2.eighth_board, 
    t2.eighth_per, 
    t2.fifth_board, 
    t2.fifth_per,
    t3.status AS status3, 
    t4.senani, 
    t4.andolan, 
    t4.divyang, 
    t4.sociology,
    t4.state_award,
    t4.national_award,

    TIMESTAMPDIFF(YEAR, t1.doj, '2025-07-01') AS total_years,

    (
        IF(IFNULL(t2.high_per,0)>=60,3,IF(IFNULL(t2.high_per,0)>=45,2,IF(IFNULL(t2.high_per,0)>0,1,0))) +
        IF(IFNULL(t2.int_per,0)>=60,3,IF(IFNULL(t2.int_per,0)>=45,2,IF(IFNULL(t2.int_per,0)>0,1,0))) +
        IF(IFNULL(t2.grad_per,0)>=60,3,IF(IFNULL(t2.grad_per,0)>=48,2,IF(IFNULL(t2.grad_per,0)>0,1,0))) +
        IF(IFNULL(t2.pgrad_per,0)>=60,3,IF(IFNULL(t2.pgrad_per,0)>=48,2,IF(IFNULL(t2.pgrad_per,0)>0,1,0))) +
        IF(t4.sociology='Yes',2,0) +
        IF(t4.state_award='Yes',4,0) +
        IF(t4.national_award='Yes',6,0) +
        GREATEST(TIMESTAMPDIFF(YEAR, t1.doj, '2025-07-01') - 10, 0)
    ) AS merit_point

FROM aww_step1 AS t1
JOIN aww_step3 AS t3 
    ON t3.form_id = t1.form_id 
    AND t3.status = 'Final'
LEFT JOIN aww_step2 AS t2 
    ON t2.form_id = t1.form_id
LEFT JOIN aww_step1_other AS t4 
    ON t4.form_id = t1.form_id

WHERE t1.project_name='$fc_project'
AND t1.status != 'Hide'
    AND t1.doj <= '2015-07-01'
    AND TIMESTAMPDIFF(YEAR, t1.dob, t1.doj) BETWEEN 18 AND 60

ORDER BY 
    merit_point DESC, 
    t1.doj ASC, 
    t1.dob ASC
LIMIT 1000;
";

                                                $res = mysqli_query($con, $sql) or die('MySQL Error: ' . mysqli_error($con));

                                                // Qualification function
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
                                                ?>

                                                <!-- FILTERS -->
                                                <div class="d-flex justify-content-start mb-3 flex-wrap gap-3 align-items-center">

                                                    <!-- CASTE FILTER -->
                                                    <div class="d-flex align-items-center">
                                                        <label for="casteFilter" class="me-2 fw-bold text-primary">Caste Category:</label>
                                                        <select id="casteFilter" class="form-select w-auto border-primary">
                                                            <option value="">All</option>
                                                            <?php while ($caste = mysqli_fetch_assoc($caste_res)): ?>
                                                                <option value="<?= htmlspecialchars($caste['caste_cat']) ?>">
                                                                    <?= htmlspecialchars($caste['caste_cat']) ?>
                                                                </option>
                                                            <?php endwhile; ?>
                                                        </select>
                                                    </div>

                                                    <!-- EDUCATION FILTER -->
                                                    <div class="d-flex align-items-center">
                                                        <label for="eduFilter" class="me-2 fw-bold text-primary">Education:</label>
                                                        <select id="eduFilter" class="form-select w-auto border-primary">
                                                            <option value="">All</option>
                                                            <option value="Post Graduate">Post Graduate</option>
                                                            <option value="Graduate">Graduate</option>
                                                            <option value="Intermediate">Intermediate</option>
                                                            <option value="High School">High School</option>
                                                            <option value="Eighth">Eighth</option>
                                                            <option value="Fifth">Fifth</option>
                                                            <option value="Pending">Pending</option>
                                                        </select>
                                                    </div>

                                                    <!-- SPECIAL FILTER -->
                                                    <div class="d-flex align-items-center mb-3">
                                                        <label for="specialFilter" class="me-2 fw-bold text-primary">Special Category:</label>
                                                        <select id="specialFilter" class="form-select w-auto border-primary">
                                                            <option value="">All</option>
                                                            <option value="divyang">Divyang</option>
                                                            <option value="senani">Senani</option>
                                                            <option value="andolan">Andolan</option>
                                                        </select>
                                                    </div>

                                                    <!-- Reset Button -->
                                                    <button id="resetFilter" class="btn btn-outline-secondary btn-sm">Reset Filter</button>
                                                </div>

                                                <!-- MAIN TABLE -->
                                                <div class="table-responsive">
                                                    <table class="table table-bordered table-striped align-middle text-center">
                                                        <thead class="table-primary">
                                                            <tr>
                                                                <td colspan="20">Candidate Details</td>
                                                                <td colspan="9">Merit</td>
                                                            </tr>
                                                            <tr>
                                                                <th>S.No</th>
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
                                                                <th>Domicile No</th>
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
                                                                <th>Points</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            <?php
                                                            $rt = 1;
                                                            while ($row = mysqli_fetch_assoc($res)):
                                                                $qualification = getQualification($row);
                                                            ?>
                                                                <tr
                                                                    data-caste="<?= htmlspecialchars($row['caste_cat']) ?>"
                                                                    data-education="<?= htmlspecialchars($qualification) ?>"
                                                                    data-divyang="<?= htmlspecialchars($row['divyang']) ?>"
                                                                    data-senani="<?= htmlspecialchars($row['senani']) ?>"
                                                                    data-andolan="<?= htmlspecialchars($row['andolan']) ?>"
                                                                    <?= ($row['status3'] !== 'Final') ? "style='background-color:#f8d7da;'" : "" ?>>
                                                                    <td><?= $rt++ ?></td>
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
                                                                    <td><?= (!empty($row['dom_no'])) ? htmlspecialchars($row['dom_no']) : "Not Filled" ?></td>
                                                                    <td><?= htmlspecialchars($row['caste_cat']) ?></td>
                                                                    <td><?= $qualification ?></td>
                                                                    <td><?= (!empty($row['divyang'])) ? htmlspecialchars($row['divyang']) : "Not Filled" ?></td>
                                                                    <td><?= htmlspecialchars($row['senani']) ?></td>
                                                                    <td><?= htmlspecialchars($row['andolan']) ?></td>
                                                                    <td>
                                                                        <?php if ($row['status3'] == 'Final'): ?>
                                                                            <a href="aww_preview.php?form_id=<?= urlencode($row['form_id']) ?>" class="btn btn-primary btn-sm" target="_blank">
                                                                                <i class="fa fa-external-link"></i>
                                                                            </a>
                                                                        <?php else: ?>
                                                                            <span class="text-danger fw-bold">Not Final Submitted</span>
                                                                        <?php endif; ?>
                                                                    </td>
                                                                    <?php
                                                                    $high_point = ($row['high_per'] >= 60) ? 3 : (($row['high_per'] >= 45) ? 2 : (($row['high_per'] > 0) ? 1 : 0));
                                                                    $int_point  = ($row['int_per'] >= 60) ? 3 : (($row['int_per'] >= 45) ? 2 : (($row['int_per'] > 0) ? 1 : 0));
                                                                    $grad_point = ($row['grad_per'] >= 60) ? 3 : (($row['grad_per'] >= 48) ? 2 : (($row['grad_per'] > 0) ? 1 : 0));
                                                                    $pgrad_point = ($row['pgrad_per'] >= 60) ? 3 : (($row['pgrad_per'] >= 48) ? 2 : (($row['pgrad_per'] > 0) ? 1 : 0));
                                                                    $soc_point  = ($row['sociology'] == 'Yes') ? 2 : 0;
                                                                    $state_award  = ($row['state_award'] == 'Yes') ? 4 : 0;
                                                                    $national_award  = ($row['national_award'] == 'Yes') ? 6 : 0;
                                                                    $merit_point = $high_point + $int_point + $grad_point + $pgrad_point + $j_point + $soc_point + $state_award + $national_award;
                                                                    ?>
                                                                    <td><?= $row['high_per'] ?>% <small style="color:red;">(<?= $high_point ?>)</small></td>
                                                                    <td><?= $row['int_per'] ?>% <small style="color:red;">(<?= $int_point ?>)</small></td>
                                                                    <td><?= $row['grad_per'] ?>% <small style="color:red;">(<?= $grad_point ?>)</small></td>
                                                                    <td><?= $row['pgrad_per'] ?>% <small style="color:red;">(<?= $pgrad_point ?>)</small></td>
                                                                    <td><?= $row['sociology'] ?> <small style="color:red;">(<?= $soc_point ?>)</small></td>
                                                                    <td><?= $row['state_award'] ?> <small style="color:red;">(<?= $state_award ?>)</small></td>
                                                                    <td><?= $row['national_award'] ?> <small style="color:red;">(<?= $national_award ?>)</small></td>
                                                                    <td><small style="color:red;"><?= $j_point ?></small></td>
                                                                    <td><?= $merit_point ?></td>
                                                                </tr>
                                                            <?php endwhile; ?>
                                                        </tbody>
                                                    </table>
                                                </div>

                                                <!-- WORKING FILTER SCRIPT -->
                                                <script>
                                                    document.addEventListener("DOMContentLoaded", function() {
                                                        const table = document.querySelector(".table-responsive table.table-bordered");
                                                        const casteFilter = document.getElementById("casteFilter");
                                                        const eduFilter = document.getElementById("eduFilter");
                                                        const specialFilter = document.getElementById("specialFilter");
                                                        const resetBtn = document.getElementById("resetFilter");

                                                        if (!table) {
                                                            console.error("⚠️ Table not found! Check selector.");
                                                            return;
                                                        }

                                                        // Normalize values (case-insensitive)
                                                        function normalize(v) {
                                                            return (v || "").toString().trim().toLowerCase();
                                                        }

                                                        function applyFilters() {
                                                            const casteVal = normalize(casteFilter?.value);
                                                            const eduVal = normalize(eduFilter?.value);
                                                            const specialVal = normalize(specialFilter?.value);

                                                            const rows = table.querySelectorAll("tbody tr");

                                                            rows.forEach(row => {
                                                                const rowCaste = normalize(row.dataset.caste);
                                                                const rowEdu = normalize(row.dataset.education);
                                                                const divyang = normalize(row.dataset.divyang);
                                                                const senani = normalize(row.dataset.senani);
                                                                const andolan = normalize(row.dataset.andolan);

                                                                let show = true;

                                                                // Combine filters logically (AND logic)
                                                                if (casteVal && rowCaste !== casteVal) show = false;
                                                                if (eduVal && rowEdu !== eduVal) show = false;

                                                                if (specialVal) {
                                                                    const isDivyang = divyang === "yes";
                                                                    const isSenani = senani === "yes";
                                                                    const isAndolan = andolan === "yes";

                                                                    if (
                                                                        (specialVal === "divyang" && !isDivyang) ||
                                                                        (specialVal === "senani" && !isSenani) ||
                                                                        (specialVal === "andolan" && !isAndolan)
                                                                    ) {
                                                                        show = false;
                                                                    }
                                                                }

                                                                row.style.display = show ? "" : "none";
                                                            });
                                                        }

                                                        // Attach listeners
                                                        [casteFilter, eduFilter, specialFilter].forEach(el => {
                                                            if (el) el.addEventListener("change", applyFilters);
                                                        });

                                                        // Reset all filters
                                                        resetBtn?.addEventListener("click", function() {
                                                            if (casteFilter) casteFilter.value = "";
                                                            if (eduFilter) eduFilter.value = "";
                                                            if (specialFilter) specialFilter.value = "";
                                                            table.querySelectorAll("tbody tr").forEach(row => row.style.display = "");
                                                        });
                                                    });
                                                </script>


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