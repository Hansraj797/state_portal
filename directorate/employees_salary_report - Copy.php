<!doctype html>
<html lang="en">

<?php require 'head.php'; ?>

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
                                            <h3 class="fs-4 flex-grow-1 mb-3 text-center">Employees Salary Details
                                                2024-2025
                                            </h3>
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
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-------- Form data end  --------------------->


                <!-------- Table data start  --------------------->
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
                    <div class="container-fluid">
                        <div class="row">
                            <div class="col-xl-12 col-md-12">
                                <div class="card">
                                    <div class="card-body">
                                        <div class="d-flex align-items-center">
                                            <div class="flex-grow-1 overflow-hidden ms-4">
                                                <h3 class="fs-4 flex-grow-1 mb-3 text-center">Salary report of ->

                                                    <?php echo  $districts . ' /' . $projects . ' / ' . $fin_year . '/' . $month; ?>
                                                    Month
                                                </h3>
                                            </div>
                                        </div><br>
                                        <?php if ($districts == 'All') {

                                            // Categories & their names
                                            $categories = [
                                                'ड्राइवर',
                                                'पिओन (4th क्लास)',
                                                'कनिष्ठ सहायक',
                                                'वरिष्ठ सहायक',
                                                'प्रधान सहायक',
                                                'सुपरवाइजर',
                                                'सांख्यिकी सहायक',
                                                'प्रशासनिक अधिकारी',
                                                'वरिष्ठ प्रशासनिक अधिकारी',
                                                'मुख्य प्रशासनिक अधिकारी',
                                                'बाल विकास परियोजना अधिकारी',
                                                'जिला कार्यक्रम अधिकारी'
                                            ];

                                            // Initialize totals
                                            $emp = array_fill(0, 12, 0);
                                            $sal = array_fill(0, 12, 0);
                                            $to_emp = 0;
                                            $tg = 1;

                                            // Tables to query
                                            $tables = ['employee_salary_district', 'employee_salary_project'];

                                            foreach ($tables as $table) {
                                                $sql = "SELECT * FROM $table WHERE fin_year='$fin_year' AND month='$month'";
                                                $res = mysqli_query($con, $sql) or die("Error: database not connected");

                                                while ($r = mysqli_fetch_assoc($res)) {
                                                    $to_emp += $r['total_employees'] ?? 0;

                                                    // Accumulate employee & salary counts
                                                    $emp[0] += $r['driver_emp'] ?? 0;
                                                    $emp[1] += $r['peon_emp'] ?? 0;
                                                    $emp[2] += $r['junior_emp'] ?? 0;
                                                    $emp[3] += $r['senior_emp'] ?? 0;
                                                    $emp[4] += $r['head_emp'] ?? 0;
                                                    $emp[5] += $r['super_emp'] ?? $r['supervisor_emp'] ?? 0;
                                                    $emp[6] += $r['stat_emp'] ?? 0;
                                                    $emp[7] += $r['admin_emp'] ?? 0;
                                                    $emp[8] += $r['senior_admin_emp'] ?? 0;
                                                    $emp[9] += $r['chief_admin_emp'] ?? 0;
                                                    $emp[10] += $r['bvpo_emp'] ?? 0;
                                                    $emp[11] += $r['dpo_emp'] ?? 0;

                                                    $sal[0] += $r['driver_sal'] ?? 0;
                                                    $sal[1] += $r['peon_sal'] ?? 0;
                                                    $sal[2] += $r['junior_sal'] ?? 0;
                                                    $sal[3] += $r['senior_sal'] ?? 0;
                                                    $sal[4] += $r['head_sal'] ?? 0;
                                                    $sal[5] += $r['super_sal'] ?? $r['supervisor_sal'] ?? 0;
                                                    $sal[6] += $r['stat_sal'] ?? 0;
                                                    $sal[7] += $r['admin_sal'] ?? 0;
                                                    $sal[8] += $r['senior_admin_sal'] ?? 0;
                                                    $sal[9] += $r['chief_admin_sal'] ?? 0;
                                                    $sal[10] += $r['bvpo_sal'] ?? 0;
                                                    $sal[11] += $r['dpo_sal'] ?? 0;
                                                }
                                            }
                                        ?>
                                            <div class="form-container">
                                                <form method="POST" enctype="multipart/form-data">
                                                    <div class="row">
                                                        <div class="col-md-2"></div>
                                                        <div class="col-md-8">
                                                            <div class="mb-3">
                                                                <label>Total No. of Permanent Employees</label>
                                                                <input type="number" class="form-control" name="employee_no" value="<?= $to_emp ?>" required>
                                                            </div>

                                                            <div class="table-responsive">
                                                                <table class="table table-bordered">
                                                                    <thead>
                                                                        <tr>
                                                                            <th>S.N.</th>
                                                                            <th>Category</th>
                                                                            <th>No. of Employees</th>
                                                                            <th>One Month Salary</th>
                                                                        </tr>
                                                                    </thead>
                                                                    <tbody>
                                                                        <?php foreach ($categories as $i => $name): ?>
                                                                            <tr>
                                                                                <td><?= $tg++ ?></td>
                                                                                <td><?= $name ?></td>
                                                                                <td><input type="number" class="form-control" name="emp_<?= $i ?>" value="<?= $emp[$i] ?>" required></td>
                                                                                <td><input type="number" class="form-control" name="sal_<?= $i ?>" value="<?= $sal[$i] ?>" required></td>
                                                                            </tr>
                                                                        <?php endforeach; ?>
                                                                    </tbody>
                                                                </table>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-2"></div>
                                                    </div>
                                                </form>
                                            </div>
                                        <?php } else if ($districts != '') {

                                            $tg = 1;
                                            $to_emp = 0;

                                            // Categories & mapping fields
                                            $categories = [
                                                ['name' => 'ड्राइवर', 'emp' => 'driver_emp', 'sal' => 'driver_sal'],
                                                ['name' => 'पिओन (4th क्लास)', 'emp' => 'peon_emp', 'sal' => 'peon_sal'],
                                                ['name' => 'कनिष्ठ सहायक', 'emp' => 'junior_emp', 'sal' => 'junior_sal'],
                                                ['name' => 'वरिष्ठ सहायक', 'emp' => 'senior_emp', 'sal' => 'senior_sal'],
                                                ['name' => 'प्रधान सहायक', 'emp' => 'head_emp', 'sal' => 'head_sal'],
                                                ['name' => 'सुपरवाइजर', 'emp' => 'super_emp', 'sal' => 'super_sal'],
                                                ['name' => 'सांख्यिकी सहायक', 'emp' => 'stat_emp', 'sal' => 'stat_sal'],
                                                ['name' => 'प्रशासनिक अधिकारी', 'emp' => 'admin_emp', 'sal' => 'admin_sal'],
                                                ['name' => 'वरिष्ठ प्रशासनिक अधिकारी', 'emp' => 'senior_admin_emp', 'sal' => 'senior_admin_sal'],
                                                ['name' => 'मुख्य प्रशासनिक अधिकारी', 'emp' => 'chief_admin_emp', 'sal' => 'chief_admin_sal'],
                                                ['name' => 'बाल विकास परियोजना अधिकारी', 'emp' => 'bvpo_emp', 'sal' => 'bvpo_sal'],
                                                ['name' => 'जिला कार्यक्रम अधिकारी', 'emp' => 'dpo_emp', 'sal' => 'dpo_sal']
                                            ];

                                            // Initialize totals
                                            $emp = array_fill(0, count($categories), 0);
                                            $sal = array_fill(0, count($categories), 0);

                                            // Query based on project selection
                                            if ($projects == 'all_project') {
                                                $sql = "SELECT * FROM employee_salary_project WHERE district='$districts' AND month='$month' AND fin_year='$fin_year'";
                                            } else {
                                                $sql = "SELECT * FROM employee_salary_project WHERE district='$districts' AND project='$projects' AND month='$month' AND fin_year='$fin_year'";
                                            }

                                            $res = mysqli_query($con, $sql) or die("Error: database not connected");

                                            while ($row = mysqli_fetch_assoc($res)) {
                                                $to_emp += $row['total_employees'] ?? 0;

                                                foreach ($categories as $i => $cat) {
                                                    $emp[$i] += $row[$cat['emp']] ?? 0;
                                                    $sal[$i] += $row[$cat['sal']] ?? 0;
                                                }
                                            }
                                        ?>
                                            <div class="form-container">
                                                <form method="POST" enctype="multipart/form-data">
                                                    <div class="row">
                                                        <div class="col-md-2"></div>
                                                        <div class="col-md-8">
                                                            <div class="mb-3">
                                                                <label>Total No. of Permanent Employees</label>
                                                                <input type="number" class="form-control" name="employee_no" value="<?= $to_emp ?>" required>
                                                            </div>

                                                            <div class="table-responsive">
                                                                <table class="table table-bordered">
                                                                    <thead>
                                                                        <tr>
                                                                            <th>S.N.</th>
                                                                            <th>Category</th>
                                                                            <th>No. of Employees</th>
                                                                            <th>One Month Salary</th>
                                                                        </tr>
                                                                    </thead>
                                                                    <tbody>
                                                                        <?php foreach ($categories as $i => $cat): ?>
                                                                            <tr>
                                                                                <td><?= $tg++ ?></td>
                                                                                <td><?= $cat['name'] ?></td>
                                                                                <td><input type="number" class="form-control" name="emp_<?= $i ?>" value="<?= $emp[$i] ?>" required></td>
                                                                                <td><input type="number" class="form-control" name="sal_<?= $i ?>" value="<?= $sal[$i] ?>" required></td>
                                                                            </tr>
                                                                        <?php endforeach; ?>
                                                                    </tbody>
                                                                </table>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-2"></div>
                                                    </div>
                                                </form>
                                            </div>
                                        <?php } ?>

                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php } ?>
                <!-------- Table data end  --------------------->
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

    <?php
    if (isset($_POST['submit_limit_project'])) {

        $allot_limit = $_POST['allot_limit'];

        $component = $_POST['component'];
        $project = $_POST['project'];
        $district = $_POST['district'];

        $user_ip = $_SERVER['REMOTE_ADDR'];
        date_default_timezone_set("Asia/Calcutta");
        $date = date('Y-m-d H:i:s');

        $sqler = "INSERT INTO poshan_limit_project VALUES('', '$district', '$project', '$component', '$allot_limit', '$date')";

        $result = mysqli_query($con, $sqler) or die("Error:database not connected");
        if ($result) {
            // $_SESSION['act_sub'] = 'Actual Report Submitted Successfully!.';
            echo "<script>
            Swal.fire({
                title: 'Limit Updated Successfully',
                icon: 'success',
                timer: 5000
            }).then((result) => {
                if (result.isConfirmed) {
                    window.open('allot_poshan.php', '_self');
                }
            });
        </script>";
            // echo "<script>window.open('factory.php','_self')</script>";
        } else {
            // Error message with SweetAlert
            echo "<script>
            Swal.fire({
                title: 'Something went wrong',
                text: 'Error: 527',
                icon: 'error'
            }).then((result) => {
                if (result.isConfirmed) {
                    window.open('allot_poshan.php', '_self');
                }
            });
        </script>";
        }
    }

    if (isset($_POST['submit_limit_project1'])) {

        $allot_limit = $_POST['allot_limit'];

        $component = $_POST['component'];
        $project = $_POST['project'];
        $district = $_POST['district'];

        $user_ip = $_SERVER['REMOTE_ADDR'];
        date_default_timezone_set("Asia/Calcutta");
        $date = date('Y-m-d H:i:s');

        $sqler = "INSERT INTO poshan_limit_project VALUES('', '$district', '$project', '$component', '$allot_limit', '$date')";
        $result = mysqli_query($con, $sqler) or die("Error:database not connected");
        if ($result) {
            // $_SESSION['act_sub'] = 'Actual Report Submitted Successfully!.';
            echo "<script>
            Swal.fire({
                title: 'Limit Updated Successfully',
                icon: 'success',
                timer: 5000
            }).then((result) => {
                if (result.isConfirmed) {
                    window.open('allot_poshan.php', '_self');
                }
            });
        </script>";
            // echo "<script>window.open('factory.php','_self')</script>";
        } else {
            // Error message with SweetAlert
            echo "<script>
            Swal.fire({
                title: 'Something went wrong',
                text: 'Error: 527',
                icon: 'error'
            }).then((result) => {
                if (result.isConfirmed) {
                    window.open('allot_poshan.php', '_self');
                }
            });
        </script>";
        }
    }

    if (isset($_POST['submit_limit_district1'])) {

        $allot_limit = $_POST['allot_limit'];

        $component = $_POST['component'];
        $district = $_POST['district'];

        $user_ip = $_SERVER['REMOTE_ADDR'];
        date_default_timezone_set("Asia/Calcutta");
        $date = date('Y-m-d H:i:s');

        $sqler = "INSERT INTO poshan_limit_district VALUES('', '$district', '$component', '$allot_limit', '$date')";
        $result = mysqli_query($con, $sqler) or die("Error:database not connected");
        if ($result) {
            // $_SESSION['act_sub'] = 'Actual Report Submitted Successfully!.';
            echo "<script>
            Swal.fire({
                title: 'Limit Updated Successfully',
                icon: 'success',
                timer: 5000
            }).then((result) => {
                if (result.isConfirmed) {
                    window.open('allot_poshan.php', '_self');
                }
            });
        </script>";
            // echo "<script>window.open('factory.php','_self')</script>";
        } else {
            // Error message with SweetAlert
            echo "<script>
            Swal.fire({
                title: 'Something went wrong',
                text: 'Error: 527',
                icon: 'error'
            }).then((result) => {
                if (result.isConfirmed) {
                    window.open('allot_poshan.php', '_self');
                }
            });
        </script>";
        }
    }

    if (isset($_POST['submit_limit_district'])) {

        $allot_limit = $_POST['allot_limit'];

        $component = $_POST['component'];
        $district = $_POST['district'];

        $user_ip = $_SERVER['REMOTE_ADDR'];
        date_default_timezone_set("Asia/Calcutta");
        $date = date('Y-m-d H:i:s');

        $sqler = "INSERT INTO poshan_limit_district VALUES('', '$district', '$component', '$allot_limit', '$date')";
        $result = mysqli_query($con, $sqler) or die("Error:database not connected");
        if ($result) {
            // $_SESSION['act_sub'] = 'Actual Report Submitted Successfully!.';
            echo "<script>
            Swal.fire({
                title: 'Limit Updated Successfully',
                icon: 'success',
                timer: 5000
            }).then((result) => {
                if (result.isConfirmed) {
                    window.open('allot_poshan.php', '_self');
                }
            });
        </script>";
            // echo "<script>window.open('factory.php','_self')</script>";
        } else {
            // Error message with SweetAlert
            echo "<script>
            Swal.fire({
                title: 'Something went wrong',
                text: 'Error: 527',
                icon: 'error'
            }).then((result) => {
                if (result.isConfirmed) {
                    window.open('allot_poshan.php', '_self');
                }
            });
        </script>";
        }
    }
    ?>

</body>

</html>