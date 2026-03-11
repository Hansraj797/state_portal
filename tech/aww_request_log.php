<!doctype html>
<html lang="en">
<?php require 'head.php'; ?>
<style>
    table td.tada {
        min-width: 125px;
    }

    .incomplete-field {
        background-color: #ffe6e6 !important;
        /* light red */
        border-color: #ff9999;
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

        <!-- Start right Content here -->
        <div class="main-content">
            <div class="page-content">
                <div class="container-fluid">
                    <div class="row">
                        <div class="col-12">
                            <div class="card">
                                <div class="card-body">
                                    <h3 class="mb-4 mt-2 text-center">आंगनवाड़ी से सुपरवाइजर पद हेतु अंतिम रूप से जमा किये गए आवेदन को वापिस करने हेतु अनुरोध का स्टेटस।</h3>

                                    <hr>
                                    <div style="border:1px solid black; padding:15px;" class="mt-3">
                                        <div class="table-responsive">
                                            <table class="table table-striped table-bordered dt-responsive nowrap"
                                                style="border-collapse: collapse; border-spacing: 0; width: 100%;">
                                                <thead>
                                                    <tr>
                                                        <th>क्रमांक</th>
                                                        <th>कार्यकर्त्री का नाम</th>
                                                        <th>contact</th>
                                                        <th>अनुरोध</th>
                                                        <th>सहायक दस्तावेज या अनुरोध पत्र</th>
                                                        <th>Status</th>
                                                        <th>Action</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <?php
                                                    $f = 1;
                                                    $sql1 = "SELECT * FROM aww_request_log where status='Pending'";
                                                    $result1 = mysqli_query($con, $sql1) or die("Error:databaase not conected :101");
                                                    while ($row1 = mysqli_fetch_array($result1)) {
                                                    ?>
                                                        <tr>
                                                            <td><?= $f++ ?>.</td>
                                                            <td><?php echo $row1['filer_name']; ?> </td>
                                                            <td><?php echo $row1['mob_no']; ?> </td>
                                                            <td>
                                                                <?php echo $row1['request_msg']; ?>
                                                            </td>
                                                            <td>
                                                                <iframe src="../assets/aww_doc/<?php echo $row1['request_pdf']; ?>" style="width: 200px; height: 100px; border: none;" class="text-center"></iframe>
                                                                <a href="../assets/aww_doc/<?= htmlspecialchars($row1['request_pdf']); ?>" target="_blank" class="d-block text-center small mt-1"> View Doc <i class="fa fa-external-link"></i>
                                                            </td>
                                                            <td>
                                                                <?php echo $row1['status']; ?>
                                                            </td>
                                                            <td>
                                                                <a href="aww_request_log.php?id=<?= $row1['id']; ?>"
                                                                    class="btn btn-success mb-2"
                                                                    onclick="return confirm('Are you sure you want to approve this request?');">
                                                                    Approve Request
                                                                </a>

                                                            </td>
                                                        </tr>
                                                    <?php
                                                    }
                                                    ?>
                                                </tbody>

                                            </table>
                                        </div>
                                    </div>



                                </div>
                            </div>
                        </div> <!-- end col -->
                    </div>
                    <!-- end row -->
                </div> <!-- container-fluid -->
            </div>
            <!-- End Page-content -->

            <?php include 'footer.php'; ?>

        </div>
        <!-- end main content-->
    </div>
    <!-- END layout-wrapper -->

    <?php


    if (isset($_GET['id'])) {

        $id = intval($_GET['id']);

        // First get form_id & awc_code from log table
        $fetch = mysqli_query($con, "SELECT form_id, awc_code FROM aww_request_log WHERE id='$id'");
        $data  = mysqli_fetch_assoc($fetch);

        $form_id = $data['form_id'];
        $awc_code = $data['awc_code'];

        // Start transaction
        mysqli_begin_transaction($con);

        try {

            // 1. Update log table
            $q1 = "UPDATE aww_request_log 
               SET status='Approved', updated_on=NOW() 
               WHERE id='$id'";
            mysqli_query($con, $q1);

            // 2. Update final step table
            $q2 = "UPDATE aww_final_step 
               SET status='Request', updated_on=NOW() 
               WHERE form_id='$form_id' 
               AND awc_code='$awc_code'";
            mysqli_query($con, $q2);

            // Commit
            mysqli_commit($con);
    ?>
            <!DOCTYPE html>
            <html>

            <head>
                <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
            </head>

            <body>
                <script>
                    Swal.fire({
                        title: 'Request Approved Successfully',
                        text: 'Both tables have been updated.',
                        icon: 'success',
                        timer: 2500,
                        showConfirmButton: false
                    }).then(() => {
                        window.location.href = 'aww_request_log.php';
                    });
                </script>
            </body>

            </html>
    <?php
            exit();
        } catch (Exception $e) {
            mysqli_rollback($con);
            echo "Something went wrong: " . $e->getMessage();
        }
    } else {
        echo "Invalid Request";
    }




    //     if (isset($_POST['sub_request'])) {

    //         $adhar_no = $_POST['adhar_no'];
    //         $new_form_id = $_POST['new_form_id'];
    //         $form_id = $_POST['form_id'];
    //         $awc_code = $_POST['awc_code'];
    //         $filer_name = $_POST['filer_name'];
    //         $request_msg = $_POST['request_msg'];

    //         $originalName = $_FILES["request_pdf"]["name"];
    //         $ext = pathinfo($originalName, PATHINFO_EXTENSION); // safer than explode
    //         $request_pdf = "rqst_" . rand(1000, 99999999999) . "." . strtolower($ext);
    //         move_uploaded_file($_FILES["request_pdf"]["tmp_name"], "../assets/aww_doc/" . $request_pdf);

    //         $user_ip = $_SERVER['REMOTE_ADDR'];
    //         date_default_timezone_set("Asia/Calcutta");
    //         $date = date('Y-m-d H:i:s');

    //         $sql1 = "INSERT INTO aww_request_log (id, new_form_id,  form_id, awc_code, adhar_no, filer_name, request_msg, request_pdf, status, user_ip, added_on) VALUES (NULL, '$new_form_id', '$form_id', '$awc_code', '$adhar_no', '$filer_name', '$request_msg', '$request_pdf', 'Pending', '$user_ip', '$date')";


    //         if (mysqli_query($con, $sql1)) {
    //             echo "<script>
    //     Swal.fire({
    //         title: 'आपका अनुरोध सफ़लतपूर्वक हमारे पास आ गया है , कृपया किये गए अनुरोध का अनुमोदन होने की प्रतीक्षा कीजिये।',
    //         icon: 'success',
    //         timer: 5000
    //     }).then((result) => {
    //         if (result.isConfirmed) {
    //             window.open('aww_request.php', '_self');
    //         }
    //     });
    // </script>";
    //         } else {
    //             echo mysqli_error($con);
    //         }
    //     }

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