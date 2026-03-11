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
                                            <h3 class="fs-4 flex-grow-1 mb-3 mt-2">आंगनवाड़ी कार्यकर्ता</h3>
                                        </div>
                                    </div>
                                    <?php
                                    if (isset($_GET['form_id'])) {
                                        $form_id = $_GET['form_id'];
                                    }
                                    ?>
                                    <div class="row offset-md-2">
                                        <div class="col-md-8">
                                            <form action="" method="POST">
                                                <input type="hidden" name="form_id" value="<?php echo $form_id; ?>">

                                                <!-- Reason Dropdown -->
                                                <div class="mb-3 mt-4">
                                                    <label for="reason" class="form-label">
                                                        रिकॉर्ड हटाने का कारण <span style="color:red">*</span>
                                                    </label>
                                                    <select class="form-select" name="reason" id="reason" required>
                                                        <option value="">-- कारण चुनें --</option>
                                                        <option value="Retired">सेवानिवृत्त</option>
                                                        <option value="Fired">निलंबित</option>
                                                        <option value="Promoted">पदोन्नत</option>
                                                        <option value="Resign">त्यागपत्र</option>
                                                        <option value="Death">स्वर्गवास</option>
                                                        <option value="Double Entry">Double Entry</option>
                                                    </select>
                                                </div>

                                                <!-- Remark Input -->
                                                <div class="mb-3">
                                                    <label for="remark" class="form-label">
                                                        टिप्पणी <span style="color:red">*</span>
                                                    </label>
                                                    <textarea class="form-control" name="remark" id="remark" rows="3"
                                                        required></textarea>
                                                </div>

                                                <!-- Submit Button -->
                                                <div class="text-center">
                                                    <button type="submit" name="rem_aww"
                                                        class="btn btn-danger waves-effect waves-light">
                                                        Submit
                                                    </button>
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
    if (isset($_POST['rem_aww'])) {

        date_default_timezone_set("Asia/Calcutta");
        $date = date('Y-m-d H:i:s');
        $user_ip = $_SERVER['REMOTE_ADDR'];
        $rem_reason = mysqli_real_escape_string($con, $_POST['reason']);
        $remark = mysqli_real_escape_string($con, $_POST['remark']);
        $form_id = $_POST['form_id'];

        $sql5 = "INSERT INTO aww_log ( id, form_id, action, fill_by, user_ip, date ) VALUES ( NULL, '$form_id', 'AWW Removed', 'IT Cell', '$user_ip', '$date' )";
        $sqler = "UPDATE aww_step1 SET status='Hide', rem_reason='$rem_reason', remark='$remark', deleted_on='$date' WHERE form_id='$form_id'";

        $sql1 = "UPDATE aww_step1_other SET status='Hide' WHERE form_id='$form_id'";
        $sql2 = "UPDATE aww_step2 SET status='Hide' WHERE form_id='$form_id'";
        $sql3 = "UPDATE aww_step3 SET status='Hide' WHERE form_id='$form_id'";
        $sql4 = "UPDATE aww_step2_other SET status='Hide' WHERE form_id='$form_id'";

        $result = (mysqli_query($con, $sqler) && mysqli_query($con, $sql1) && mysqli_query($con, $sql2) && mysqli_query($con, $sql3) && mysqli_query($con, $sql4) && mysqli_query($con, $sql5)) or die("Error: " . mysqli_error($con));

        if ($result) {
            echo "<script>
            Swal.fire({
                title: 'Entry Removed successfully!',
                icon: 'success',
                timer: 5000
            }).then(() => {
                window.location.href = 'view_form_awc.php';
            });
        </script>";
        } else {
            echo "<script>
            Swal.fire({
                title: 'Something went wrong',
                text: 'Error: 527',
                icon: 'error'
            }).then(() => {
                window.location.href = 'remove_aww.php';
            });
        </script>";
        }
    }
    ?>

</body>

</html>