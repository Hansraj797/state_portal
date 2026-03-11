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
                                                <i class="ri-building-line"></i>
                                            </span>
                                        </div>
                                        <div class="flex-grow-1 overflow-hidden ms-4">
                                            <h3 class="fs-4 flex-grow-1 mb-3">आंगनवाड़ी केंद्र</h3>

                                        </div>

                                    </div>

                                    <div class="table-responsive">

                                        <?php

                                        $district = $_SESSION['district'];
                                        $db_name = $_SESSION['sdname'];
                                        $sector = $_SESSION['sector'];
                                        ?>
                                        <table id="datatable-buttons" class="table table-striped table-bordered dt-responsive nowrap" style="border-collapse: collapse; border-spacing: 0; width: 100%;">
                                            <h3 class="text-center text-danger">Center of Sector : <?= $sector ?></h3>
                                            <thead>

                                                <tr>
                                                    <th>क्रम संख्या</th>
                                                    <th>Password Reset</th>
                                                    <th>आंगनवाड़ी केंद्र कोड</th>
                                                    <th>आंगनवाड़ी</th>
                                                    <th>आंगनवाड़ी प्रकार</th>
                                                    <th>अनुदान</th>
                                                    <th>सेक्टर का नाम</th>
                                                    <th>प्रोजेक्ट का नाम</th>
                                                    <th>जिला</th>
                                                </tr>
                                            </thead>


                                            <tbody>
                                                <?php
                                                $rt = 1;

                                                $sqler = "SELECT * FROM $db_name where sector='$sector'";
                                                $resulter = mysqli_query($con, $sqler) or die("Error:databaase not conected 123");
                                                while ($rower = mysqli_fetch_array($resulter)) {
                                                ?>
                                                    <tr>
                                                        <td><?php echo $rt++; ?></td>
                                                        <td>
                                                            <form method="POST" action="" id="resetForm_<?php echo $rower['awc_code']; ?>">

                                                                <input type="hidden" name="reset_pass_code" value="1">

                                                                <input type="hidden" name="awc_code" value="<?php echo htmlspecialchars($rower['awc_code']); ?>">

                                                                <input type="hidden" name="awc" value="<?php echo htmlspecialchars($rower['awc']); ?>">
                                                                <input type="hidden" name="sector" value="<?php echo htmlspecialchars($rower['sector']); ?>">
                                                                <input type="hidden" name="project" value="<?php echo htmlspecialchars($rower['project']); ?>">
                                                                <input type="hidden" name="district" value="<?php echo htmlspecialchars($district); ?>">

                                                                <button type="button" class="btn btn-danger" onclick="confirmReset(
       '<?php echo htmlspecialchars($rower['awc_code'], ENT_QUOTES); ?>',
       '<?php echo htmlspecialchars($rower['awc'], ENT_QUOTES); ?>'
   )">
                                                                    Reset
                                                                </button>
                                                            </form>

                                                            <script>
                                                                function confirmReset(awcCode, awc) {
                                                                    Swal.fire({
                                                                        title: 'Are you sure?',
                                                                        html: '<b>AWC:</b> ' + awc +
                                                                            '<br><b>AWC Code:</b> ' + awcCode + '<br><br>Do you want to reset password?',
                                                                        icon: 'warning',
                                                                        showCancelButton: true,
                                                                        confirmButtonText: 'Yes, Reset',
                                                                        cancelButtonText: 'No',
                                                                        confirmButtonColor: '#d33'
                                                                    }).then((result) => {
                                                                        if (result.isConfirmed) {
                                                                            // ✅ SUBMIT FORM VIA POST
                                                                            document.getElementById('resetForm_' + awcCode).submit();
                                                                        }
                                                                    });
                                                                }
                                                            </script>

                                                        </td>
                                                        <td><?php echo $rower['awc_code'] ?></td>
                                                        <td><?php echo $rower['awc'] ?></td>
                                                        <td><?php echo $rower['awc_type'] ?></td>
                                                        <td><?php echo $rower['code1'] ?></td>
                                                        <td><?php echo $rower['sector'] ?></td>
                                                        <td><?php echo $rower['project'] ?></td>
                                                        <td><?php echo $district ?></td>
                                                    </tr>
                                                <?php }  ?>
                                            </tbody>
                                        </table>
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

            if (isset($_POST['reset_pass_code'])) {

                date_default_timezone_set("Asia/Calcutta");
                $date = date('Y-m-d H:i:s');
                $user_ip = $_SERVER['REMOTE_ADDR'];

                $awc_code = $_POST['awc_code'];
                $awc = $_POST['awc'];
                $sector = $_POST['sector'];
                $project = $_POST['project'];
                $district = $_POST['district'];
                $password = $_POST['password'];

                $sql = "UPDATE $db_name SET code2='center123' WHERE awc_code='$awc_code'";
                $sql2 = "INSERT INTO pass_log ( id, awc_code, awc_name, sector, project_code, district, password, fill_by, user_ip, date ) VALUES ( NULL, '$awc_code','$awc','$sector','$project', '$district', 'Reset of Center', 'Sector', '$user_ip', '$date' )";

                if ((mysqli_query($con, $sql)) && (mysqli_query($con, $sql2))) {
                    echo "<script>alert('Default Password (center123) Set Successfully')</script>";
                    echo "<script>window.open('our_awc.php','_self')</script>";
                } else {
                    echo "<script>alert('Something went Wrong... please logout and try again')</script>";
                    echo "<script>window.open('our_awc.php','_self')</script>";
                }
            }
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
                    <input class="form-check-input theme-choice" type="checkbox" id="dark-mode-switch" data-bsStyle="assets/css/bootstrap-dark.min.css" data-appStyle="assets/css/app-dark.min.html">
                    <label class="form-check-label" for="dark-mode-switch">Dark Mode</label>
                </div>

                <div class="mb-2">
                    <img src="assets/images/layouts/layout-3.jpg" class="img-fluid img-thumbnail" alt="layout-3">
                </div>
                <div class="form-check form-switch mb-5">
                    <input class="form-check-input theme-choice" type="checkbox" id="rtl-mode-switch" data-appStyle="assets/css/app-rtl.min.css">
                    <label class="form-check-label" for="rtl-mode-switch">RTL Mode</label>
                </div>


            </div>

        </div> <!-- end slimscroll-menu-->
    </div>
    <!-- /Right-bar -->

    <?php include 'bottom_links.php'; ?>
</body>

</html>