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
                                    <h3 class="mb-4 mt-2 text-center">यहाँ केवल आंगनवाड़ी से सुपरवाइजर पद हेतु अंतिम रूप से जमा किये गए आवेदन को वापिस करने हेतु अनुरोध किया जा सकेग।</h3>
                                    <hr>
                                    <?php
                                    $awc_code = $_SESSION['awc_code'];
                                    $sql = "SELECT * FROM aww_final_step where awc_code='$awc_code'";
                                    $result = mysqli_query($con, $sql) or die("Error:databaase not conected :101");
                                    while ($row = mysqli_fetch_array($result)) {
                                    ?>
                                        <div style="border:1px solid black; padding:15px;" class="mt-3">
                                            <form method="POST" enctype="multipart/form-data">

                                                <input type="hidden" name="new_form_id" value="<?php echo $row['new_form_id']; ?>">
                                                <input type="hidden" name="form_id" value="<?php echo $row['form_id']; ?>">
                                                <input type="hidden" name="awc_code" value="<?php echo $row['awc_code']; ?>">
                                                <input type="hidden" name="adhar_no" value="<?php echo $row['adhar_no']; ?>">
                                                <input type="hidden" name="mob_no" value="<?php echo $row['filer_mob']; ?>">
                                                <input type="hidden" name="filer_name" value="<?php echo $row['filer_name']; ?>">

                                                <div class="row mb-3">
                                                    <label class="col-sm-2 col-form-label">कार्यकर्त्री का नाम : <span
                                                            style="color:red">*</span></label>
                                                    <div class="col-sm-10">
                                                        <input type="text" name="filer_name" readonly value="<?php echo $row['filer_name']; ?>" class="form-control" style="background-color:LightGray;" />
                                                    </div>
                                                </div>

                                                <div class="row mb-3">
                                                    <label class="col-sm-2 col-form-label">Request (अनुरोध लिखें) : <span
                                                            style="color:red">*</span></label>
                                                    <div class="col-sm-10">
                                                        <textarea name="request_msg" class="form-control" placeholder="यहाँ अपना अनुरोध लिखें" required></textarea>
                                                    </div>
                                                </div>

                                                <div class="row mb-3">
                                                    <label class="col-sm-2 col-form-label">सहायक दस्तावेज या अनुरोध पत्र अपलोड करें : <span
                                                            style="color:red">*</span></label>
                                                    <div class="col-sm-10">
                                                        <input type="file" accept=".jpg,.jpeg,.png,.pdf,image/jpeg,image/png,application/pdf" name="request_pdf" id="request_pdf" onchange="request_pdf_val()" required class="form-control">
                                                        <small>Upload size up to 100KB to 1MB (File Format: jpg,
                                                            png, pdf)</small>
                                                    </div>
                                                    <script>
                                                        function request_pdf_val() {
                                                            const fi = document.getElementById('request_pdf');

                                                            if (fi.files.length > 0) {
                                                                const fileObj = fi.files[0];
                                                                const fileSizeKB = Math.round(fileObj.size / 1024);

                                                                if (fileSizeKB >= 1024) {
                                                                    alert("File too big, please select a file less than 1MB");
                                                                    fi.value = ""; // 🔥 REMOVE selected file
                                                                    return false;
                                                                }

                                                                if (fileSizeKB < 100) {
                                                                    alert("File too small, please select a file greater than 100 KB");
                                                                    fi.value = ""; // 🔥 REMOVE selected file
                                                                    return false;
                                                                }

                                                                document.getElementById('size').innerHTML =
                                                                    "<b>" + fileSizeKB + "</b> KB";
                                                            }
                                                        }
                                                    </script>
                                                </div>


                                                <div class="text-center">
                                                    <button type="submit" name="sub_request" class="btn btn-primary">सबमिट
                                                        करें</button>
                                                </div>
                                            </form>
                                        </div>

                                    <?php } ?>

                                    <hr>
                                    <hr>
                                    <h3 class="mb-4 mt-2 text-center">आपके द्वारा किये गए अनुरोध का स्टेटस </h3>
                                    <div style="border:1px solid black; padding:15px;" class="mt-3">
                                        <div class="table-responsive">
                                            <table class="table table-striped table-bordered dt-responsive nowrap"
                                                style="border-collapse: collapse; border-spacing: 0; width: 100%;">
                                                <thead>
                                                    <tr>
                                                        <th>क्रमांक</th>
                                                        <th>कार्यकर्त्री का नाम</th>
                                                        <th>कार्यकर्त्री का मोबाइल</th>
                                                        <th>अनुरोध</th>
                                                        <th>सहायक दस्तावेज या अनुरोध पत्र</th>
                                                        <th>Status</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <?php
                                                    $f = 1;
                                                    $awc_code = $_SESSION['awc_code'];
                                                    $sql1 = "SELECT * FROM aww_request_log where awc_code='$awc_code' order by id desc";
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
                                                                <iframe src="../assets/aww_doc/<?php echo $row1['request_pdf']; ?>" style="width: 100px; height: 100px; border: none;" class="text-center"></iframe>
                                                                <a href="../assets/aww_doc/<?= htmlspecialchars($row1['request_pdf']); ?>" target="_blank" class="d-block text-center small mt-1"> View Doc <i class="fa fa-external-link"></i>
                                                            </td>
                                                            <td>
                                                                <?php
                                                                if ($row1['status'] == 'Approved') {
                                                                ?>
                                                                    <a href="aww_ews.php?form_id=<?php echo $row1['form_id'] ?>" class="btn btn-primary">संशोधन करें</a>
                                                                <?php } else {
                                                                    echo $row1['status'];
                                                                } ?>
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


    if (isset($_POST['sub_request'])) {

        $adhar_no = $_POST['adhar_no'];
        $new_form_id = $_POST['new_form_id'];
        $form_id = $_POST['form_id'];
        $awc_code = $_POST['awc_code'];
        $mob_no = $_POST['mob_no'];
        $filer_name = $_POST['filer_name'];
        $request_msg = $_POST['request_msg'];

        $allowedExt = ['pdf', 'jpg', 'jpeg', 'png'];
        $allowedMime = [
            'application/pdf',
            'image/jpeg',
            'image/png'
        ];

        if (!isset($_FILES['request_pdf']) || $_FILES['request_pdf']['error'] != 0) {
            die('File upload error.');
        }

        $originalName = $_FILES["request_pdf"]["name"];
        $ext = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));
        $mime = mime_content_type($_FILES["request_pdf"]["tmp_name"]);

        // ❌ Extension check
        if (!in_array($ext, $allowedExt)) {
            echo "<script>alert('Only PDF, JPG, JPEG and PNG files are allowed.'); window.history.back();</script>";
            exit();
        }

        // ❌ MIME type check (extra security)
        if (!in_array($mime, $allowedMime)) {
            echo "<script>alert('Invalid file type.'); window.history.back();</script>";
            exit();
        }

        $request_pdf = "rqst_" . rand(1000, 99999999999) . "." . $ext;

        move_uploaded_file(
            $_FILES["request_pdf"]["tmp_name"],
            "../assets/aww_doc/" . $request_pdf
        );

        $user_ip = $_SERVER['REMOTE_ADDR'];
        date_default_timezone_set("Asia/Calcutta");
        $date = date('Y-m-d H:i:s');

        $stmt = mysqli_prepare(
            $con,
            "INSERT INTO aww_request_log 
    (new_form_id, form_id, awc_code, adhar_no, mob_no, filer_name, request_msg, request_pdf, status, user_ip, added_on) 
    VALUES (?, ?, ?, ?, ?, ?, ?, ?, 'Pending', ?, ?)"
        );

        mysqli_stmt_bind_param(
            $stmt,
            "ssssssssss",
            $new_form_id,
            $form_id,
            $awc_code,
            $adhar_no,
            $mob_no,
            $filer_name,
            $request_msg,
            $request_pdf,
            $user_ip,
            $date
        );

        if (mysqli_stmt_execute($stmt)) {
            echo "<script>
        Swal.fire({
            title: 'आपका अनुरोध सफ़लतपूर्वक हमारे पास आ गया है , कृपया किये गए अनुरोध का अनुमोदन होने की प्रतीक्षा कीजिये।',
            icon: 'success',
            timer: 5000
        }).then((result) => {
            if (result.isConfirmed) {
                window.open('aww_request.php', '_self');
            }
        });
    </script>";
        } else {
            echo mysqli_stmt_error($stmt);
        }

        mysqli_stmt_close($stmt);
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