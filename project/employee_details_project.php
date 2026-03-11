<!doctype html>
<html lang="en">
<style>
    table td.tada {
        min-width: 130px;
    }
</style>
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
                                            <h3 class="fs-4 flex-grow-1 mb-3 text-center">Employees Details</h3>
                                        </div>
                                    </div><br>
                                    <div class="form-container">
                                        <form action="" method="POST">
                                            <div class="row">
                                                <div class="col-md-2"></div>
                                                <div class="col-md-8">
                                                    <div class="row">

                                                        <div class="col-md-6 mb-3">
                                                            <label class="form-label">Choose Financial Year</label>
                                                            <select class="form-control" id="fin_year" name="fin_year"
                                                                required>
                                                                <option <?php if (isset($_POST['fin_year']) && $_POST['fin_year'] == '') echo 'disabled' . 'selected'; ?>>Choose Financial Year</option>
                                                                <option value="2024-25" <?php if (isset($_POST['fin_year']) && $_POST['fin_year'] == '2024-25')
                                                                                            echo 'selected'; ?>>
                                                                    2024-25</option>
                                                                <option value="2025-26" <?php if (isset($_POST['fin_year']) && $_POST['fin_year'] == '2025-26')
                                                                                            echo 'selected'; ?>>
                                                                    2025-26</option>

                                                            </select>
                                                        </div>
                                                        <div class="col-md-6 mb-3">
                                                            <label class="form-label">Choose Month</label>
                                                            <select class="form-control" id="month" name="month"
                                                                required>
                                                                <option <?php if (isset($_POST['month']) && $_POST['month'] == '') echo 'disabled' . 'selected'; ?>>Choose Month</option>
                                                                <option value="January" <?php if (isset($_POST['month']) && $_POST['month'] == 'January')
                                                                                            echo 'selected'; ?>>
                                                                    January</option>
                                                                <option value="February" <?php if (isset($_POST['month']) && $_POST['month'] == 'February')
                                                                                                echo 'selected'; ?>>
                                                                    February</option>
                                                                <option value="March" <?php if (isset($_POST['month']) && $_POST['month'] == 'March')
                                                                                            echo 'selected'; ?>>
                                                                    March</option>
                                                                <option value="April" <?php if (isset($_POST['month']) && $_POST['month'] == 'April')
                                                                                            echo 'selected'; ?>>
                                                                    April</option>
                                                                <option value="May" <?php if (isset($_POST['month']) && $_POST['month'] == 'May')
                                                                                        echo 'selected'; ?>>May
                                                                </option>
                                                                <option value="June" <?php if (isset($_POST['month']) && $_POST['month'] == 'June')
                                                                                            echo 'selected'; ?>>June
                                                                </option>
                                                                <option value="July" <?php if (isset($_POST['month']) && $_POST['month'] == 'July')
                                                                                            echo 'selected'; ?>>July
                                                                </option>
                                                                <option value="August" <?php if (isset($_POST['month']) && $_POST['month'] == 'August')
                                                                                            echo 'selected'; ?>>
                                                                    August</option>
                                                                <option value="September" <?php if (isset($_POST['month']) && $_POST['month'] == 'September')
                                                                                                echo 'selected'; ?>>
                                                                    September</option>
                                                                <option value="October" <?php if (isset($_POST['month']) && $_POST['month'] == 'October')
                                                                                            echo 'selected'; ?>>
                                                                    October</option>
                                                                <option value="November" <?php if (isset($_POST['month']) && $_POST['month'] == 'November')
                                                                                                echo 'selected'; ?>>
                                                                    November</option>
                                                                <option value="December" <?php if (isset($_POST['month']) && $_POST['month'] == 'December')
                                                                                                echo 'selected'; ?>>
                                                                    December</option>
                                                            </select>
                                                        </div>
                                                        <div class="col-md-12 mb-3">
                                                            <center>
                                                                <button type="submit" name="search_details"
                                                                    class="btn btn-submit btn-success waves-effect waves-light">
                                                                    Search
                                                                </button>
                                                            </center>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-md-2"></div>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- END ROW -->
                    </div>
                    <!-- container-fluid -->
                </div>

                <!-------- Table data start  --------------------->
                <?php
                if (isset($_POST['search_details'])) {
                    // Store form data in session variables
                    $_SESSION['month'] = $_POST['month'];
                    $_SESSION['fin_year'] = $_POST['fin_year'];
                }
                // If session variables are set, use them to populate the table
                $month = $_SESSION['month'] ?? '';
                $fin_year = $_SESSION['fin_year'] ?? '';

                if ((!empty($month)) && (!empty($fin_year))) {
                ?>
                    <?php
                    $project_code = $_SESSION['project_code'];
                    $district     = $_SESSION['district'];

                    $sql = "SELECT * FROM employee_salary_project 
        WHERE district='$district' 
        AND project='$project_code' 
        AND month='$month' 
        AND fin_year='$fin_year'";

                    $res = mysqli_query($con, $sql) or die("Error: DB connection failed");
                    $data = mysqli_fetch_assoc($res);

                    $exists  = $data ? 1 : 0;
                    $status  = $data['status'] ?? '';
                    $id_check = $data['id'] ?? '';

                    $to_emp  = $data['total_employees'] ?? 0;
                    $innersheet = $data['innersheet'] ?? '';

                    // -------- category list ---------
                    $categories = [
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
                        "बाल विकास परियोजना अधिकारी"
                    ];

                    // employee count & salary retrieved dynamically
                    $emp_keys = [
                        'driver',
                        'peon',
                        'junior',
                        'senior',
                        'head',
                        'super',
                        'stat',
                        'admin',
                        'senior_admin',
                        'chief_admin',
                        'bvpo'
                    ];

                    ?>
                    <div class="container-fluid">
                        <div class="row">
                            <div class="col-xl-12 col-md-12">
                                <div class="card">
                                    <div class="card-body">

                                        <h4 class="text-center mb-3">
                                            Enter salary of <u><?= $fin_year ?></u> Year & <u><?= $month ?></u> Month
                                        </h4>

                                        <form method="POST" enctype="multipart/form-data" style="border: 2px solid #ddd; padding: 15px;">
                                            <div class="row justify-content-center">

                                                <!-- Total Employee -->
                                                <div class="col-md-4 mb-3">
                                                    <label>Total No. of Permanent Employees</label>
                                                    <input type="number" name="employee_no" min="0" class="form-control"
                                                        value="<?= $to_emp ?>" required>

                                                    <!-- hidden fields -->
                                                    <input type="hidden" name="months" value="<?= $month ?>">
                                                    <input type="hidden" name="fin_year" value="<?= $fin_year ?>">
                                                    <input type="hidden" name="edit_id1" value="<?= $id_check ?>">
                                                    <input type="hidden" name="districts" value="<?= $district ?>">
                                                    <input type="hidden" name="projects" value="<?= $project_code ?>">
                                                </div>

                                                <!-- Innersheet Upload / View -->
                                                <div class="col-md-4 mb-3">

                                                    <?php if ($status == 'Active' || $status == 'Request'): ?>

                                                        <!-- View Existing File -->
                                                        <label>Uploaded Innersheet:</label><br>
                                                        <a href="../assets/innersheet/project/<?= $innersheet ?>" target="_blank">
                                                            Click here to view <i class="fa fa-external-link"></i>
                                                        </a>

                                                    <?php elseif ($status == 'Pending'): ?>

                                                        <!-- Pending: Show old file + optional upload -->
                                                        <label>Existing Innersheet (Optional):</label><br>

                                                        <?php if (!empty($innersheet)): ?>
                                                            <a href="../assets/innersheet/project/<?= $innersheet ?>" target="_blank">
                                                                View Current File <i class="fa fa-external-link"></i>
                                                            </a><br><br>
                                                        <?php else: ?>
                                                            <span style="color:orange;">No file uploaded earlier.</span><br><br>
                                                        <?php endif; ?>

                                                        <label>Upload New Innersheet (Optional):</label>
                                                        <input type="hidden" name="sheet_old" value="<?= $innersheet ?>">
                                                        <input type="file" name="innersheet" class="form-control" accept=".pdf" onchange="validatePDF(this)">
                                                        <span style="color:blue;font-size:13px;">* Upload only if you want to replace the existing file</span><br>
                                                        <span style="color:red;">[Valid Size : 1 KB to 500 KB]</span>

                                                    <?php else: ?>

                                                        <!-- New entry: Required -->
                                                        <label>Upload Innersheet (PDF only [Size : 1 KB to 500 KB]):</label>
                                                        <input type="file" name="innersheet" class="form-control" accept=".pdf" onchange="validatePDF(this)" required>
                                                        <span style="color:red;">[Valid Size : 1 KB to 500 KB]</span>

                                                    <?php endif; ?>

                                                </div>
                                                <script>
                                                    function validatePDF(input) {
                                                        let file = input.files[0];

                                                        if (!file) return;

                                                        // Size limits
                                                        let minSize = 1 * 1024; // 1 KB
                                                        let maxSize = 500 * 1024; // 500 KB

                                                        // Check file type
                                                        if (file.type !== "application/pdf") {
                                                            alert("Only PDF files are allowed.");
                                                            input.value = "";
                                                            return;
                                                        }

                                                        // Check size
                                                        if (file.size < minSize || file.size > maxSize) {
                                                            alert("PDF size must be between 1 KB and 500 KB.");
                                                            input.value = "";
                                                            return;
                                                        }
                                                    }
                                                </script>

                                                <div class="col-md-10 mt-3">
                                                    <div class="table-responsive">
                                                        <table class="table table-bordered table-striped">
                                                            <thead class="thead-dark">
                                                                <tr>
                                                                    <th>S.N.</th>
                                                                    <th>Category</th>
                                                                    <th>Total No. of Employees</th>
                                                                    <th>Employee's One Month Total Salary</th>
                                                                </tr>
                                                            </thead>

                                                            <tbody>
                                                                <?php foreach ($categories as $i => $cat):
                                                                    $key = $emp_keys[$i];

                                                                    $emp_count = $data[$key . '_emp'] ?? 0;
                                                                    $emp_sal   = $data[$key . '_sal'] ?? 0;
                                                                ?>
                                                                    <tr>
                                                                        <td><b><?= $i + 1 ?>.</b></td>
                                                                        <td class="tada">
                                                                            <?= $cat ?>
                                                                            <!-- <input type="text" class="form-control"
                                                                                value="<?= $cat ?>" disabled>
                                                                            <input type="hidden" name="category_<?= $key ?>" value="<?= $cat ?>"> -->
                                                                        </td>
                                                                        <td class="tada">
                                                                            <input type="number" class="form-control"
                                                                                name="employees_<?= $key ?>"
                                                                                value="<?= $emp_count ?>" min="0" required>
                                                                        </td>
                                                                        <td class="tada">
                                                                            <input type="number" class="form-control"
                                                                                name="salary_<?= $key ?>"
                                                                                value="<?= $emp_sal ?>" min="0" required>
                                                                        </td>
                                                                    </tr>
                                                                <?php endforeach; ?>
                                                            </tbody>
                                                        </table>
                                                    </div>

                                                    <div class="text-center">
                                                        <?php if (!$exists): ?>
                                                            <button type="submit" name="submit_details" class="btn btn-success">Submit</button>

                                                        <?php elseif ($status == 'Active'): ?>
                                                            <a href="employee_details_project.php?edit_rqst=<?= $id_check ?>"
                                                                class="btn btn-primary">Request For Edit</a>

                                                        <?php elseif ($status == 'Request'): ?>
                                                            <button type="submit" name="sent_rqst" class="btn btn-primary">Request Sent</button>

                                                        <?php elseif ($status == 'Pending'): ?>
                                                            <button type="submit" name="update_details" class="btn btn-warning">Update</button>

                                                        <?php endif; ?>
                                                    </div>

                                                </div>

                                            </div>
                                        </form>

                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php } ?>
                <!-------- Table data end  --------------------->

            </div>
        </div>
        <!-- END layout-wrapper -->
        <?php
        if (isset($_POST['submit_details'])) {

            $district   = $_POST['districts'];
            $project    = $_POST['projects'];
            $fin_year   = $_POST['fin_year'];
            $month      = $_POST['months'];
            $total_emp  = $_POST['employee_no'];

            // Employees & Salaries
            $driver_emp = $_POST['employees_driver'];
            $driver_sal = $_POST['salary_driver'];

            $peon_emp = $_POST['employees_peon'];
            $peon_sal = $_POST['salary_peon'];

            $junior_emp = $_POST['employees_junior'];
            $junior_sal = $_POST['salary_junior'];

            $senior_emp = $_POST['employees_senior'];
            $senior_sal = $_POST['salary_senior'];

            $head_emp = $_POST['employees_head'];
            $head_sal = $_POST['salary_head'];

            $super_emp = $_POST['employees_super'];
            $super_sal = $_POST['salary_super'];

            $stat_emp = $_POST['employees_stat'];
            $stat_sal = $_POST['salary_stat'];

            $admin_emp = $_POST['employees_admin'];
            $admin_sal = $_POST['salary_admin'];

            $senior_admin_emp = $_POST['employees_senior_admin'];
            $senior_admin_sal = $_POST['salary_senior_admin'];

            $chief_admin_emp = $_POST['employees_chief_admin'];
            $chief_admin_sal = $_POST['salary_chief_admin'];

            $bvpo_emp = $_POST['employees_bvpo'];
            $bvpo_sal = $_POST['salary_bvpo'];

            // === DUPLICATE CHECK ===
            $check = mysqli_query(
                $con,
                "SELECT id FROM employee_salary_project 
         WHERE fin_year='$fin_year' 
         AND month='$month' 
         AND project='$project' 
         AND district='$district'"
            );

            if (mysqli_num_rows($check) > 0) {

                echo "<script>
            Swal.fire({
                title: 'Duplicate Entry Found',
                text: 'Salary details already exist for this District, Project, Month & Financial Year.',
                icon: 'warning'
            }).then(() => {
                window.location = 'employee_details_project.php';
            });
        </script>";

                exit();
            }

            // Upload
            $file = $_FILES["innersheet"]["name"];
            $tmp = $_FILES["innersheet"]["tmp_name"];
            $ext = pathinfo($file, PATHINFO_EXTENSION);
            $newName = rand(100000, 999999) . "." . $ext;
            move_uploaded_file($tmp, "../assets/innersheet/project/" . $newName);

            date_default_timezone_set("Asia/Calcutta");
            $date = date('Y-m-d H:i:s');
            $user_ip = $_SERVER['REMOTE_ADDR'];

            // Insert Query
            $sql = "INSERT INTO employee_salary_project (

        district, project, fin_year, month, total_employees,

        driver_emp, driver_sal,
        peon_emp, peon_sal,
        junior_emp, junior_sal,
        senior_emp, senior_sal,
        head_emp, head_sal,
        super_emp, super_sal,
        stat_emp, stat_sal,
        admin_emp, admin_sal,
        senior_admin_emp, senior_admin_sal,
        chief_admin_emp, chief_admin_sal,
        bvpo_emp, bvpo_sal,

        innersheet, user_ip, status, added_on, updated_on, app_rqst_date

    ) VALUES (

        '$district', '$project', '$fin_year', '$month', '$total_emp',

        '$driver_emp', '$driver_sal',
        '$peon_emp', '$peon_sal',
        '$junior_emp', '$junior_sal',
        '$senior_emp', '$senior_sal',
        '$head_emp', '$head_sal',
        '$super_emp', '$super_sal',
        '$stat_emp', '$stat_sal',
        '$admin_emp', '$admin_sal',
        '$senior_admin_emp', '$senior_admin_sal',
        '$chief_admin_emp', '$chief_admin_sal',
        '$bvpo_emp', '$bvpo_sal',

        '$newName', '$user_ip', 'Active', '$date',
        '0000-00-00 00:00:00', '0000-00-00 00:00:00'
    )";

            $result = mysqli_query($con, $sql);

            if ($result) {
                echo "<script>
            Swal.fire({ title: 'Salary Added Successfully', icon: 'success', timer: 3000 })
            .then(() => window.location='employee_details_project.php');
        </script>";
            } else {
                echo "<script>
            Swal.fire({ title: 'Something went wrong', icon: 'error' });
        </script>";
            }
        }


        if (isset($_POST['update_details'])) {

            $edi_id = $_POST['edit_id1'];

            $month      = $_POST['months'];
            $fin_year   = $_POST['fin_year'];
            $district   = $_POST['districts'];
            $project    = $_POST['projects'];
            $employee_no = $_POST['employee_no'];

            // EMPLOYEE COUNTS
            $driver_emp = $_POST['employees_driver'];
            $peon_emp   = $_POST['employees_peon'];
            $junior_emp = $_POST['employees_junior'];
            $senior_emp = $_POST['employees_senior'];
            $head_emp   = $_POST['employees_head'];
            $super_emp  = $_POST['employees_super'];
            $stat_emp   = $_POST['employees_stat'];
            $admin_emp  = $_POST['employees_admin'];
            $senior_admin_emp = $_POST['employees_senior_admin'];
            $chief_admin_emp  = $_POST['employees_chief_admin'];
            $bvpo_emp   = $_POST['employees_bvpo'];

            // SALARIES
            $driver_sal = $_POST['salary_driver'];
            $peon_sal   = $_POST['salary_peon'];
            $junior_sal = $_POST['salary_junior'];
            $senior_sal = $_POST['salary_senior'];
            $head_sal   = $_POST['salary_head'];
            $super_sal  = $_POST['salary_super'];
            $stat_sal   = $_POST['salary_stat'];
            $admin_sal  = $_POST['salary_admin'];
            $senior_admin_sal = $_POST['salary_senior_admin'];
            $chief_admin_sal  = $_POST['salary_chief_admin'];
            $bvpo_sal   = $_POST['salary_bvpo'];

            date_default_timezone_set("Asia/Calcutta");
            $date = date('Y-m-d H:i:s');


            /* ---------------------------------------------------
       FILE UPLOAD (NO VALIDATION) + DELETE OLD FILE
       --------------------------------------------------- */

            $filename1 = $_FILES["innersheet"]["name"];
            $tempnamego = $_FILES["innersheet"]["tmp_name"];
            $oldFile    = $_POST['sheet_old'];

            if ($filename1 != "") {

                // Get extension + new random filename
                $ext = pathinfo($filename1, PATHINFO_EXTENSION);
                $newName = rand(100000, 999999) . "." . $ext;

                // Upload new file
                move_uploaded_file($tempnamego, "../assets/innersheet/project/" . $newName);

                // Delete old file if exists
                if (!empty($oldFile) && file_exists("../assets/innersheet/project/" . $oldFile)) {
                    unlink("../assets/innersheet/project/" . $oldFile);
                }
            } else {
                // keep old file
                $newName = $oldFile;
            }


            /* ---------------------------
       UPDATE QUERY
       --------------------------- */

            $sql = "
    UPDATE employee_salary_project SET

        total_employees = '$employee_no',

        driver_emp='$driver_emp', driver_sal='$driver_sal',
        peon_emp='$peon_emp', peon_sal='$peon_sal',
        junior_emp='$junior_emp', junior_sal='$junior_sal',
        senior_emp='$senior_emp', senior_sal='$senior_sal',
        head_emp='$head_emp', head_sal='$head_sal',
        super_emp='$super_emp', super_sal='$super_sal',
        stat_emp='$stat_emp', stat_sal='$stat_sal',
        admin_emp='$admin_emp', admin_sal='$admin_sal',
        senior_admin_emp='$senior_admin_emp', senior_admin_sal='$senior_admin_sal',
        chief_admin_emp='$chief_admin_emp', chief_admin_sal='$chief_admin_sal',
        bvpo_emp='$bvpo_emp', bvpo_sal='$bvpo_sal',

        innersheet='$newName',
        status='Active',
        updated_on='$date'

    WHERE id='$edi_id' 
      AND fin_year='$fin_year' 
      AND project='$project' 
      AND month='$month'
    ";

            $res = mysqli_query($con, $sql);

            if ($res) {
                echo "<script>
            Swal.fire({
                title: 'Salary Updated Successfully!',
                icon: 'success',
                timer: 3000
            }).then(() => {
                window.open('employee_details_project.php','_self');
            });
        </script>";
            } else {
                echo "<script>
            Swal.fire({
                title: 'Update Failed',
                text: 'Database Error',
                icon: 'error'
            });
        </script>";
            }
        }


        if (isset($_GET['edit_rqst'])) {
            $edi_id = $_GET['edit_rqst'];
            date_default_timezone_set("Asia/Calcutta");
            $date = date('Y-m-d H:i:s');

            $sqler = "update employee_salary_project set status='Request', app_rqst_date='$date' where id='$edi_id'";
            $result = mysqli_query($con, $sqler) or die("Error:database not connected");
            if ($result) {
                echo "<script>alert('Request Sent Successfully to Directorate Panel... Please wait for Approval...')</script>";
                echo "<script>window.open('employee_details_project.php','_self')</script>";
            } else {
                echo "<script>alert('Something went Wrong...')</script>";
                echo "<script>window.open('employee_details_project.php','_self')</script>";
            }
        }
        ?>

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
</body>

</html>