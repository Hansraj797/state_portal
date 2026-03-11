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
                                            <h3 class="fs-4 flex-grow-1 mb-3 mt-2">आंगनवाड़ी कार्यकर्त्री</h3>
                                        </div>
                                    </div>
                                    <?php
                                    if (isset($_GET['form_id'])) {
                                        $form_id = $_GET['form_id'];
                                    }
                                    ?>

                                    <div class="row offset-md-2 mt-5">
                                        <div class="col-md-8">
                                            <form action="" Method="POST">
                                                <div class="mb-3 row">
                                                    <div class="col-md-6 mb-3">
                                                        <label class="fw-bold">आंगनवाड़ी केंद्र का नाम</label>
                                                        <select name="awc_name" class="form-control" required>
                                                            <option value="" disabled selected>कृपया केंद्र का नाम चुनें
                                                            </option>
                                                            <?php
                                                            $sdname = $_SESSION['sdname'];
                                                            $sector = $_SESSION['sector'];
                                                            $sql = "SELECT distinct awc_code, awc FROM $sdname WHERE sector = '$sector'";
                                                            $result = mysqli_query($con, $sql) or die("Error:databaase not conected 123");
                                                            while ($row = mysqli_fetch_array($result)) {
                                                                $awc_code = $row['awc_code'];
                                                                $awc = $row['awc'];
                                                                echo "<option value='{$awc}|{$awc_code}'>$awc ($awc_code)</option>";
                                                            }
                                                            ?>
                                                        </select>
                                                    </div>
                                                    <div class="col-md-6 mb-3">
                                                        <label class="fw-bold">कार्यकर्त्री का नाम</label>
                                                        <input type="text" class="form-control" value=""
                                                            name="filer_name" required
                                                            placeholder="कार्यकर्त्री का नाम दर्ज करें" />
                                                    </div>
                                                    <div class="col-md-6 mb-3">
                                                        <label class="fw-bold">कार्यकर्त्री का मोबाइल नं0</label>
                                                        <input type="text" class="form-control" name="filer_mob" required placeholder="मोबाइल नं0 दर्ज करें" pattern="[0-9]{10}" maxlength="10" title="कृपया 10 अंकों का मोबाइल नंबर दर्ज करें" />
                                                    </div>

                                                    <div class="col-md-6 mb-3">
                                                        <label class="fw-bold">कार्यकर्त्री का आधार नं0</label>
                                                        <input type="text" class="form-control" name="adhar_no" required placeholder="आधार नं0 दर्ज करें" pattern="[0-9]{12}" maxlength="12" title="कृपया 12 अंकों का आधार नंबर दर्ज करें" />
                                                    </div>

                                                </div>
                                                <div class="mb-0">
                                                    <center>
                                                        <button type="submit" name="add_worker"
                                                            class="btn btn-primary waves-effect waves-light me-1">
                                                            कार्यकर्त्री पंजीकृत करें
                                                        </button>
                                                    </center>
                                                </div>
                                            </form>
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

    <?php
    if (isset($_POST['add_worker'])) {

        $district = $_SESSION['district'];
        $sdname = $_SESSION['sdname'];
        $project_name = $_SESSION['project_name'];
        $project_code = $_SESSION['project_code'];
        $sector = $_SESSION['sector'];

        $code2 = "center123";
        $rts = 0;
        list($awc_name, $awc_code) = explode('|', $_POST['awc_name']);

        $filer_name = $_POST['filer_name'];
        $filer_mob = $_POST['filer_mob'];
        $adhar_no = $_POST['adhar_no'];

        $sql = "SELECT 1 FROM aww_step1 WHERE sector = '$sector' AND awc_code= '$awc_code' AND awc_name = '$awc_name' AND status!='Hide' LIMIT 1";
        $sql1 = "SELECT 1 FROM aww_step1 WHERE adhar_no='$adhar_no' LIMIT 1";
        
        $result = mysqli_query($con, $sql) or die("Error: " . mysqli_error($con));
        $result1 = mysqli_query($con, $sql1) or die("Error: " . mysqli_error($con));

        if (mysqli_num_rows($result) > 0) {
            echo "<script>
                        Swal.fire({
                            title: 'इस आंगनवाड़ी केंद्र की एक कार्यकर्त्री पहले से ही पंजीकृत है।',
                            icon: 'error'
                        }).then((result) => {
                            if (result.isConfirmed) {
                                window.open('add_worker.php', '_self');
                            }
                        });
                    </script>";
        } else if (mysqli_num_rows($result1) > 0) {
            echo "<script>
                        Swal.fire({
                            title: 'इस आधार नंबर से एक कार्यकर्त्री पहले से ही पंजीकृत है।',
                            icon: 'error'
                        }).then((result) => {
                            if (result.isConfirmed) {
                               window.history.back();
                            }
                        });
                    </script>";
        } else {

            date_default_timezone_set("Asia/Calcutta");
            $date = date('Y-m-d H:i:s');

            $sqler = "SELECT MAX(CAST(SUBSTRING(form_id, 6) AS UNSIGNED)) AS max_id FROM aww_step1";
            $resulter = mysqli_query($con, $sqler) or die("Error 101: Database not connected");

            $row = mysqli_fetch_assoc($resulter);
            $last_form_number = isset($row['max_id']) ? (int) $row['max_id'] : 0;

            $next_form_number = $last_form_number + 1;
            $form_id = 'AWW/' . str_pad($next_form_number, 6, '0', STR_PAD_LEFT);

            $sql1 = "INSERT INTO aww_step1 (form_id, adhar_no, filer_name, filer_mob, work_type, awc_name, awc_code, district, project_name, sector, status, added_on) VALUES ('$form_id','$adhar_no', '$filer_name', '$filer_mob', 'AWW', '$awc_name', '$awc_code', '$district', '$project_code', '$sector', 'Active', '$date')";

            $sql5 = "INSERT INTO aww_step1_other (form_id, adhar_no, awc_name, awc_code) VALUES ('$form_id', '$adhar_no', '$awc_name', '$awc_code')";

            $sql2 = "INSERT INTO aww_step2 (form_id, adhar_no, awc_name, awc_code) VALUES ('$form_id', '$adhar_no', '$awc_name', '$awc_code')";

            $sql3 = "INSERT INTO aww_step3 (form_id, adhar_no, awc_name, awc_code) VALUES ('$form_id', '$adhar_no', '$awc_name', '$awc_code')";

            $sql4 = "INSERT INTO new_angan_log (form_id, type, awc_name, awc_code, sector, project, district, filer_name, filer_mob, adhar_no, added_on) VALUES ('$form_id','AWW', '$awc_name','$awc_code','$sector','$project_code','$district','$filer_name','$filer_mob', '$adhar_no', '$date')";

            // $result = mysqli_query($con, $sql);
            $result1 = mysqli_query($con, $sql1);
            $result2 = mysqli_query($con, $sql2);
            $result3 = mysqli_query($con, $sql3);
            $result4 = mysqli_query($con, $sql4);
            $result5 = mysqli_query($con, $sql5);
            if ($result1 && $result2 && $result3 && $result4 && $result5) {
                echo "<script>
                        Swal.fire({
                            title: 'Angwadi Worker Added Successfully',
                            icon: 'success'
                        }).then((result) => {
                            if (result.isConfirmed) {
                                window.open('our_aww.php', '_self');
                            }
                        });
                    </script>";
            } else {

                echo "<script>
                        Swal.fire({
                            title: 'Something went wrong',
                            text: 'Error: 527',
                            icon: 'error'
                        }).then((result) => {
                            if (result.isConfirmed) {
                                window.open('our_aww.php', '_self');
                            }
                        });
                    </script>";
            }
        }
    }
    ?>

</body>

</html>