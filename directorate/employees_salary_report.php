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
                                            <h3 class="fs-4 flex-grow-1 mb-3">Employees Salary Details</h3>
                                        </div>
                                    </div>

                                    <div class="form-container">
                                        <form action="" method="POST">
                                            <div class="row">
                                                <div class="col-md-8 offset-md-2">
                                                    <div class="row">
                                                        <div class="col-md-6 mt-2">
                                                            <label class="form-label">Choose District</label>
                                                            <select class="form-control" name="district"
                                                                onChange="getSector(this.value);" required>
                                                                <option value="" selected disabled>Choose District
                                                                    Name
                                                                </option>
                                                                <option value="All">All District
                                                                </option>
                                                                <?php
                                                                $sql = mysqli_query($con, "select * from district");
                                                                while ($row = mysqli_fetch_array($sql)) {
                                                                    $dists = $row['bill_use'];
                                                                ?>
                                                                    <option value="<?php echo $row['district']; ?>">
                                                                        <?php echo $row['district']; ?>
                                                                    </option>
                                                                <?php } ?>
                                                            </select>
                                                        </div>
                                                        <script>
                                                            function getSector(val) {
                                                                $.ajax({
                                                                    type: 'post',
                                                                    url: 'choose_proj.php',
                                                                    data: 'district=' + val,
                                                                    success: function(data) {
                                                                        console.log(data);
                                                                        $("#sect-list").html(data);
                                                                    }
                                                                });
                                                            }
                                                        </script>
                                                        <div class="col-md-6 mt-2">
                                                            <label class="form-label">Choose Project</label>
                                                            <select name="project" required id="sect-list"
                                                                class="form-control">
                                                                <option value="" selected disabled>Choose district to
                                                                    show Project List
                                                                </option>

                                                            </select>
                                                        </div>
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
                                        $_SESSION['projects'] = $_POST['project'];
                                        $_SESSION['districts'] = $_POST['district'];
                                        $_SESSION['fin_year'] = $_POST['fin_year'];
                                    }
                                    // If session variables are set, use them to populate the table
                                    $month = $_SESSION['month'] ?? '';
                                    $projects = $_SESSION['projects'] ?? '';
                                    $districts = $_SESSION['districts'] ?? '';
                                    $fin_year = $_SESSION['fin_year'] ?? '';

                                    if (!empty($month) && !empty($fin_year)) {

                                    ?>
                                        <div class="table-responsive">
                                            <table id="datatable-buttons" class="table table-bordered mb-0">
                                                <h3 class="text-center text-danger mt-2">Centers of District :
                                                    <?= $districts ?> || Project : <?= $projects ?>
                                                </h3>
                                                <?php
                                                $posts = [
                                                    "ड्राइवर",
                                                    "पिओन (4th क्लास)",
                                                    "कनिष्ठ सहायक",
                                                    "वरिष्ठ सहायक",
                                                    "प्रधान सहायक",
                                                    "सुपरवाइजर",
                                                    "सांख्यिकी सहायक",
                                                    "प्रशासनिक अधिकारी",
                                                    "वरिष्ठ प्रशासनिक अधिकारी",
                                                    "मुख्य प्रशासनिक अधिकारी",
                                                    "बाल विकास परियोजना अधिकारी",
                                                    "जिला कार्यक्रम अधिकारी"
                                                ];
                                                ?>

                                                <thead class="text-center">
                                                    <tr>
                                                        <th rowspan="2">S.no</th>
                                                        <th rowspan="2">District</th>
                                                        <th rowspan="2">Project</th>
                                                        <th rowspan="2">Total Employees</th>

                                                        <?php foreach ($posts as $p): ?>
                                                            <th colspan="2"><?= $p ?></th>
                                                        <?php endforeach; ?>
                                                    </tr>

                                                    <tr>
                                                        <?php foreach ($posts as $p): ?>
                                                            <th>Emp</th>
                                                            <th>Sal</th>
                                                        <?php endforeach; ?>
                                                    </tr>
                                                </thead>
                                                <?php
                                                $month = $_POST['month'];
                                                $district = $_POST['district'];
                                                $project  = $_POST['project'];

                                                $sql = "
SELECT 
    district,
    project,
    fin_year,
    month,
    SUM(total_employees) AS total_employees,

    SUM(driver_emp) AS driver_emp,
    SUM(driver_sal) AS driver_sal,

    SUM(peon_emp) AS peon_emp,
    SUM(peon_sal) AS peon_sal,

    SUM(junior_emp) AS junior_emp,
    SUM(junior_sal) AS junior_sal,

    SUM(senior_emp) AS senior_emp,
    SUM(senior_sal) AS senior_sal,

    SUM(head_emp) AS head_emp,
    SUM(head_sal) AS head_sal,

    SUM(super_emp) AS super_emp,
    SUM(super_sal) AS super_sal,

    SUM(stat_emp) AS stat_emp,
    SUM(stat_sal) AS stat_sal,

    SUM(admin_emp) AS admin_emp,
    SUM(admin_sal) AS admin_sal,

    SUM(senior_admin_emp) AS senior_admin_emp,
    SUM(senior_admin_sal) AS senior_admin_sal,

    SUM(chief_admin_emp) AS chief_admin_emp,
    SUM(chief_admin_sal) AS chief_admin_sal,

    SUM(bvpo_emp) AS bvpo_emp,
    SUM(bvpo_sal) AS bvpo_sal
FROM employee_salary_project
WHERE fin_year='$fin_year'
";

                                                // Filter by project
                                                if ($project !== "All") {
                                                    $sql .= " AND project = '$project' ";
                                                }

                                                // Filter by month
                                                if ($month !== "All") {
                                                    $sql .= " AND month = '$month' ";
                                                }

                                                // GROUP BY
                                                if ($month === "All") {
                                                    // All months = SUM month-wise → group district + project only
                                                    $sql .= " GROUP BY district, project ";
                                                } else {
                                                    // Single month → group district + project + month
                                                    $sql .= " GROUP BY district, project, month ";
                                                }

                                                $sql .= " ORDER BY project ASC, month ASC";

                                                $result = mysqli_query($con, $sql);

                                                // If SQL fails
                                                if (!$result) {
                                                    die("<b>SQL Error:</b> " . mysqli_error($con));
                                                }

                                                ?>
                                                <tbody>
                                                    <?php
                                                    $sr = 1;

                                                    // Grand totals initialize
                                                    $grand = [
                                                        'total_employees' => 0,
                                                        'driver_emp' => 0,
                                                        'driver_sal' => 0,
                                                        'peon_emp' => 0,
                                                        'peon_sal' => 0,
                                                        'junior_emp' => 0,
                                                        'junior_sal' => 0,
                                                        'senior_emp' => 0,
                                                        'senior_sal' => 0,
                                                        'head_emp' => 0,
                                                        'head_sal' => 0,
                                                        'super_emp' => 0,
                                                        'super_sal' => 0,
                                                        'stat_emp' => 0,
                                                        'stat_sal' => 0,
                                                        'admin_emp' => 0,
                                                        'admin_sal' => 0,
                                                        'senior_admin_emp' => 0,
                                                        'senior_admin_sal' => 0,
                                                        'chief_admin_emp' => 0,
                                                        'chief_admin_sal' => 0,
                                                        'bvpo_emp' => 0,
                                                        'bvpo_sal' => 0,
                                                    ];

                                                    while ($row = mysqli_fetch_assoc($result)) {

                                                        // Convert NULL to 0
                                                        foreach ($row as $key => $v) {
                                                            if ($v === null || $v === "") $row[$key] = 0;
                                                        }

                                                        // Add to grand totals
                                                        foreach ($grand as $key => $v) {
                                                            $grand[$key] += $row[$key];
                                                        }
                                                    ?>
                                                        <tr>
                                                            <td><?= $sr++ ?></td>
                                                            <td><?= $row['district'] ?></td>
                                                            <td><?= $row['project'] ?></td>

                                                            <td><?= $row['total_employees'] ?></td>

                                                            <td><?= $row['driver_emp'] ?></td>
                                                            <td><?= $row['driver_sal'] ?></td>

                                                            <td><?= $row['peon_emp'] ?></td>
                                                            <td><?= $row['peon_sal'] ?></td>

                                                            <td><?= $row['junior_emp'] ?></td>
                                                            <td><?= $row['junior_sal'] ?></td>

                                                            <td><?= $row['senior_emp'] ?></td>
                                                            <td><?= $row['senior_sal'] ?></td>

                                                            <td><?= $row['head_emp'] ?></td>
                                                            <td><?= $row['head_sal'] ?></td>

                                                            <td><?= $row['super_emp'] ?></td>
                                                            <td><?= $row['super_sal'] ?></td>

                                                            <td><?= $row['stat_emp'] ?></td>
                                                            <td><?= $row['stat_sal'] ?></td>

                                                            <td><?= $row['admin_emp'] ?></td>
                                                            <td><?= $row['admin_sal'] ?></td>

                                                            <td><?= $row['senior_admin_emp'] ?></td>
                                                            <td><?= $row['senior_admin_sal'] ?></td>

                                                            <td><?= $row['chief_admin_emp'] ?></td>
                                                            <td><?= $row['chief_admin_sal'] ?></td>

                                                            <td><?= $row['bvpo_emp'] ?></td>
                                                            <td><?= $row['bvpo_sal'] ?></td>
                                                        </tr>
                                                    <?php } ?>
                                                </tbody>


                                            </table>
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