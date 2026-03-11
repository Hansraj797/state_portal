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
<?php
if (isset($_GET['form_id']) && $_GET['form_id'] !== '') {
    $_SESSION['form_id'] = trim($_GET['form_id']);
}
$form_id = $_SESSION['form_id'] ?? null;
?>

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

                                    <?php
                                    $sql1 = "SELECT id FROM aww_objection WHERE form_id='$form_id'";
                                    $result1 = mysqli_query($con, $sql1) or die("Database not connected");

                                    if (mysqli_num_rows($result1) == 0) {

                                        $sql = "SELECT * FROM aww_step1 WHERE form_id='$form_id'";
                                        $result = mysqli_query($con, $sql) or die("Database not connected");

                                        if ($row = mysqli_fetch_assoc($result)) {
                                    ?>
                                            <h3 class="mb-4 mt-2 text-center">अपनी आपत्ति यहाँ से दर्ज़ कीजिए</h3>
                                            <hr>
                                            <div style="border:1px solid black; padding:15px;" class="mt-3">
                                                <form method="POST" enctype="multipart/form-data">

                                                    <input type="hidden" name="form_id" value="<?= $row['form_id']; ?>">
                                                    <input type="hidden" name="district" value="<?= $row['district']; ?>">
                                                    <input type="hidden" name="project_name" value="<?= $row['project_name']; ?>">
                                                    <input type="hidden" name="sector" value="<?= $row['sector']; ?>">
                                                    <input type="hidden" name="awc_name" value="<?= $row['awc_name']; ?>">
                                                    <input type="hidden" name="awc_code" value="<?= $row['awc_code']; ?>">
                                                    <input type="hidden" name="filer_mob" value="<?= $row['filer_mob']; ?>">
                                                    <input type="hidden" name="filer_name" value="<?= $row['filer_name']; ?>">

                                                    <div class="row mb-3">
                                                        <label class="col-sm-2 col-form-label">
                                                            कार्यकर्त्री का नाम : <span style="color:red">*</span>
                                                        </label>
                                                        <div class="col-sm-10">
                                                            <input type="text" readonly
                                                                value="<?= $row['filer_name']; ?>"
                                                                class="form-control"
                                                                style="background-color:LightGray;" />
                                                        </div>
                                                    </div>

                                                    <div class="row mb-3">
                                                        <label class="col-sm-2 col-form-label">
                                                            आपत्ति लिखें : <span style="color:red">*</span>
                                                        </label>
                                                        <div class="col-sm-10">
                                                            <textarea name="objection" class="form-control"
                                                                placeholder="यहाँ अपनी आपत्ति लिखें"
                                                                required></textarea>
                                                        </div>
                                                    </div>

                                                    <div class="row mb-3">
                                                        <label class="col-sm-2 col-form-label">
                                                            सहायक दस्तावेज (अनुरोध पत्र/ शिकायत/ प्रमाण पत्र इत्यादि) अपलोड करें :
                                                            <span style="color:red">*</span><br>
                                                            <span>सम्बंधित सभी अभिलेखों को एक ही PDF / JPG फाइल बना कर अपलोड करे।</span>
                                                        </label>
                                                        <div class="col-sm-10">
                                                            <input type="file"
                                                                accept=".jpg,.jpeg,.png,.pdf"
                                                                name="objection_doc"
                                                                id="objection_doc"
                                                                onchange="objection_doc_val()"
                                                                required
                                                                class="form-control">
                                                            <small>Upload size 100KB to 1MB (jpg, png, pdf)</small>
                                                        </div>
                                                    </div>

                                                    <div class="text-center">
                                                        <button type="submit" name="sub_objection"
                                                            class="btn btn-primary">
                                                            सबमिट करें
                                                        </button>
                                                    </div>

                                                </form>
                                            </div>
                                        <?php
                                        }
                                    } else {

                                        ?>
                                        <hr>
                                        <h3 class="mb-4 mt-2 text-center">आपके द्वारा की गयी आपत्ति का स्टेटस</h3>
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
                                                            <th>सहायक दस्तावेज</th>
                                                            <th>आपत्ति का जवाब</th>
                                                            <th>Status</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <?php
                                                        $f = 1;
                                                        $sql1 = "SELECT * FROM aww_objection where form_id='$form_id'";
                                                        $result1 = mysqli_query($con, $sql1) or die("Error:databaase not conected :101");
                                                        while ($row1 = mysqli_fetch_array($result1)) {
                                                        ?>
                                                            <tr>
                                                                <td><?= $f++ ?>.</td>
                                                                <td><?php echo $row1['filer_name']; ?> </td>
                                                                <td><?php echo $row1['filer_mob']; ?> </td>
                                                                <td>
                                                                    <?php echo $row1['objection']; ?>
                                                                </td>
                                                                <td>
                                                                    <iframe src="../assets/aww_doc/<?php echo $row1['objection_doc']; ?>" style="width: 100px; height: 100px; border: none;" class="text-center"></iframe>
                                                                    <a href="../assets/aww_doc/<?= htmlspecialchars($row1['objection_doc']); ?>" target="_blank" class="d-block text-center small mt-1"> View Doc <i class="fa fa-external-link"></i>
                                                                </td>
                                                                <td>
                                                                    <?php if (!empty($row1['objection_answer'])) {
                                                                        echo $row1['objection_answer'];
                                                                    } else {
                                                                        echo "Pending";
                                                                    } ?>
                                                                </td>
                                                                <td>
                                                                    <?php echo $row1['status']; ?>
                                                                </td>
                                                            </tr>
                                                        <?php } ?>
                                                    </tbody>

                                                </table>
                                            </div>
                                        </div>
                                    <?php } ?>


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


    if (isset($_POST['sub_objection'])) {

        $form_id = $_POST['form_id'];
        $district = $_POST['district'];
        $project_name = $_POST['project_name'];
        $sector = $_POST['sector'];
        $awc_name = $_POST['awc_name'];
        $awc_code = $_POST['awc_code'];
        $filer_mob = $_POST['filer_mob'];
        $filer_name = $_POST['filer_name'];
        $objection = $_POST['objection'];

        $allowedExt = ['pdf', 'jpg', 'jpeg', 'png'];
        $allowedMime = [
            'application/pdf',
            'image/jpeg',
            'image/png'
        ];

        if (!isset($_FILES['objection_doc']) || $_FILES['objection_doc']['error'] != 0) {
            die('File upload error.');
        }

        $originalName = $_FILES["objection_doc"]["name"];
        $ext = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));
        $mime = mime_content_type($_FILES["objection_doc"]["tmp_name"]);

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

        $objection_doc = "obj_" . rand(1000, 99999999999) . "." . $ext;

        move_uploaded_file(
            $_FILES["objection_doc"]["tmp_name"],
            "../assets/aww_doc/" . $objection_doc
        );

        $user_ip = $_SERVER['REMOTE_ADDR'];
        date_default_timezone_set("Asia/Calcutta");
        $date = date('Y-m-d H:i:s');

        $stmt = mysqli_prepare(
            $con,
            "INSERT INTO aww_objection 
    (form_id, district, project_name, sector, awc_name, awc_code, filer_name, filer_mob, objection, objection_doc, status, user_ip, date) 
    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'Pending', ?, ?)"
        );

        mysqli_stmt_bind_param(
            $stmt,
            "ssssssssssss",
            $form_id,
            $district,
            $project_name,
            $sector,
            $awc_name,
            $awc_code,
            $filer_name,
            $filer_mob,
            $objection,
            $objection_doc,
            $user_ip,
            $date
        );

        if (mysqli_stmt_execute($stmt)) {
            echo "<script>
        Swal.fire({
            title: 'आपकी आपत्ति सफ़लतपूर्वक हमारे पास आ गयी है , कृपया दर्ज़ की गयी आपत्ति के जवाब की प्रतीक्षा कीजिये।',
            icon: 'success',
            timer: 5000
        }).then((result) => {
            if (result.isConfirmed) {
                window.open('aww_objection.php', '_self');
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