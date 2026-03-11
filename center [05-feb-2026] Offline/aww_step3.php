<!doctype html>
<html lang="en">
<?php require 'head.php'; ?>
<style>
    table td {
        min-width: 130px;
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
                                    <h4 class="card-title mb-4">Upload Documents</h4>
                                    <a href="aww_step1.php"><i class="fa fa-arrow-circle-left" aria-hidden="true"></i>
                                        Click here for Step1 (Personal Details) [व्यक्तिगत विवरण चरण के लिए यहां क्लिक
                                        करें ]</a><br>
                                    <a href="aww_step1_other.php"><i class="fa fa-arrow-circle-left"
                                            aria-hidden="true"></i>
                                        Click here for Other Personal Details [अन्य व्यक्तिगत विवरण चरण के लिए यहां
                                        क्लिक करें]</a>
                                    <br>
                                    <a href="aww_step2.php"><i class="fa fa-arrow-circle-left" aria-hidden="true"></i>
                                        Click here for Step2 (Education Details) (शिक्षा विवरण चरण के लिए यहां क्लिक
                                        करें)</a>
                                    <hr>
                                    <?php
                                    $x = 1;
                                    $e = 1;
                                    $form_id = $_SESSION['form_id'];

                                    $sql = "SELECT * FROM aww_step3 where form_id='$form_id'";
                                    $result = mysqli_query($con, $sql) or die("Error:databaase not conected :104");
                                    while ($row = mysqli_fetch_array($result)) {

                                        $sql2 = "SELECT * FROM aww_step2 where form_id='$form_id'";
                                        $result2 = mysqli_query($con, $sql2) or die("Error:databaase not conected :104");
                                        while ($row2 = mysqli_fetch_array($result2)) {

                                            $sql12 = "SELECT * FROM aww_step1 where form_id='$form_id'";
                                            $result12 = mysqli_query($con, $sql12) or die("Error:databaase not conected :101");
                                            while ($row12 = mysqli_fetch_array($result12)) {

                                                $sql123 = "SELECT * FROM aww_step1_other where form_id='$form_id'";
                                                $result123 = mysqli_query($con, $sql123) or die("Error:databaase not conected :101");
                                                while ($row123 = mysqli_fetch_array($result123)) {
                                    ?>
                                                    <div class="table-responsive">
                                                        <table class="table table-bordered table-striped align-middle text-center"
                                                            style="border-collapse: collapse; border-spacing: 0; width: 100%;">
                                                            <thead>
                                                                <tr>
                                                                    <th>Document Name </th>
                                                                    <th>अपलोड प्रमाण पत्र/दस्तावेज </th>
                                                                    <th>Action</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody>
                                                                <form method="POST" enctype="multipart/form-data" action="">
                                                                    <tr <?php if ($row['pp_img'] != '') { ?> class="success" <?php } ?>>
                                                                        <td><?php echo $x++ . '.) '; ?>फोटो <span
                                                                                style="color:red">*</span></td>

                                                                        <?php if ($row['pp_img'] == '') { ?>
                                                                            <td>
                                                                                <input type="file" accept=".jpg,.jpeg,.png,image/jpeg,image/png" name="photo" id="photo"
                                                                                    required class="form-control js-file-validate">
                                                                                <small>Upload size up to 100KB to 1MB (File Format: jpg, png)</small>
                                                                            </td>
                                                                            <td>
                                                                                <center>
                                                                                    <input type="submit" class="btn btn-warning"
                                                                                        value="Upload Document" name="sub_photo">
                                                                                </center>
                                                                            </td>

                                                                        <?php } else {
                                                                            $e++; ?>
                                                                            <td>
                                                                                <?php
                                                                                $pp_img = $row['pp_img'];
                                                                                $ext = pathinfo($pp_img, PATHINFO_EXTENSION);
                                                                                if (in_array(strtolower($ext), ['jpg', 'jpeg', 'png'])) {
                                                                                ?>
                                                                                    <img src="../assets/aww_doc/<?php echo $row['pp_img']; ?>"
                                                                                        class="img-responsive img-thumbnail"
                                                                                        style="width:100px; height:100px;">
                                                                                <?php } else if (strtolower($ext) == 'pdf') { ?>
                                                                                    <a href="../assets/aww_doc/<?php echo $pp_img; ?>"
                                                                                        target="_blank">
                                                                                        <div class="card" style="width:500px;">
                                                                                            <iframe
                                                                                                src="../assets/aww_doc/<?php echo $pp_img; ?>"
                                                                                                style="width: 100%; height: 100%; border: none;"></iframe>
                                                                                        </div>
                                                                                    </a>
                                                                                <?php } ?>
                                                                            </td>
                                                                            <td>
                                                                                <span>Passport size image uploaded successfully <i
                                                                                        class="fa fa-check text-success"></i></span><br>
                                                                                <a href="aww_step3.php?rem_photo=<?php echo $form_id; ?>"
                                                                                    class="btn btn-danger btn-sm">
                                                                                    <small>Click here to remove this document</small>
                                                                                </a>
                                                                            </td>
                                                                        <?php } ?>
                                                                    </tr>
                                                                </form>
                                                                <script>
                                                                    photo_val = () => {
                                                                        const fi = document.getElementById('photo');
                                                                        // Check if any file is selected.
                                                                        if (fi.files.length > 0) {
                                                                            for (const i = 0; i <= fi.files.length - 1; i++) {

                                                                                const fsize = fi.files.item(i).size;
                                                                                const file = Math.round((fsize / 1024));
                                                                                // The size of the file.
                                                                                if (file >= 1024) {
                                                                                    alert(
                                                                                        "File too Big, please select a file less than 1MB");
                                                                                    window.location.replace("aww_step3.php");
                                                                                } else if (file < 100) {
                                                                                    alert(
                                                                                        "File too small, please select a file greater than 100 kb");
                                                                                    window.location.replace("aww_step3.php");
                                                                                } else {
                                                                                    document.getElementById('size').innerHTML = '<b>' +
                                                                                        file + '</b> KB';
                                                                                }
                                                                            }
                                                                        }
                                                                    }
                                                                </script>
                                                                <?php
                                                                if (isset($_POST['sub_photo'])) {

                                                                    $user_ip = $_SERVER['REMOTE_ADDR'];
                                                                    date_default_timezone_set("Asia/Calcutta");
                                                                    $date = date('Y-m-d H:i:s');

                                                                    $originalName = $_FILES["photo"]["name"];
                                                                    $ext = pathinfo($originalName, PATHINFO_EXTENSION); // safer than explode
                                                                    $photo = rand(1000, 99999999999) . '.' . strtolower($ext);
                                                                    move_uploaded_file($_FILES["photo"]["tmp_name"], "../assets/aww_doc/" . $photo);


                                                                    $sql1 = "update aww_step3 set pp_img='$photo', status='Step3' where form_id='$form_id'";
                                                                    $sql2 = "INSERT INTO aww_log ( id, form_id, action, fill_by, user_ip, date ) VALUES(NULL,  '$form_id', 'Photo Image Submit', 'Center', '$user_ip', '$date')";

                                                                    if (mysqli_query($con, $sql1) && mysqli_query($con, $sql2)) {
                                                                        echo "<script>alert('Your! Passport size Photograph is Uploaded Successfully...')</script>";
                                                                        echo "<script>window.open('aww_step3.php','_self')</script>";
                                                                    } else {
                                                                        echo "<script>alert('Something went Wrong... please logout and try again')</script>";
                                                                        echo "<script>window.open('aww_step3.php','_self')</script>";
                                                                    }
                                                                }

                                                                if (isset($_GET['rem_photo'])) {
                                                                    $form_id = $_GET['rem_photo'];

                                                                    // Fetch old photo
                                                                    $queryOldPhoto = "SELECT pp_img FROM aww_step3 WHERE form_id='$form_id'";
                                                                    $resultOldPhoto = mysqli_query($con, $queryOldPhoto);
                                                                    $oldFile = "";
                                                                    $oldFilePath = "";
                                                                    if ($resultOldPhoto && mysqli_num_rows($resultOldPhoto) > 0) {
                                                                        $rowOldPhoto = mysqli_fetch_assoc($resultOldPhoto);
                                                                        $oldFile = $rowOldPhoto['pp_img'];
                                                                        $oldFilePath = "../assets/aww_doc/" . $oldFile;
                                                                    }
                                                                    $user_ip = $_SERVER['REMOTE_ADDR'];
                                                                    date_default_timezone_set("Asia/Calcutta");
                                                                    $date = date('Y-m-d H:i:s');

                                                                    $sql = "UPDATE aww_step3 SET pp_img='' WHERE form_id='$form_id'";
                                                                    $sql2 = "INSERT INTO aww_log ( id, form_id, action, fill_by, user_ip, date ) VALUES(NULL, '$form_id', 'Photo Image Removed', 'Center', '$user_ip', '$date')";
                                                                    if (mysqli_query($con, $sql) && mysqli_query($con, $sql2)) {
                                                                        // Delete file from folder if it exists
                                                                        if (!empty($oldFile) && file_exists($oldFilePath)) {
                                                                            unlink($oldFilePath);
                                                                        }
                                                                        echo "<script>alert('Your Passport size photo is removed. You can reupload it now...')</script>";
                                                                        echo "<script>window.open('aww_step3.php','_self')</script>";
                                                                    } else {
                                                                        echo "<script>alert('Something went Wrong...')</script>";
                                                                        echo "<script>window.open('aww_step3.php','_self')</script>";
                                                                    }
                                                                }
                                                                ?>
                                                                <form method="POST" enctype="multipart/form-data" action="">
                                                                    <tr <?php if ($row['sign_img'] != '') { ?> class="success" <?php } ?>>
                                                                        <td><?php echo $x++ . '.) '; ?>हस्ताक्षर <span
                                                                                style="color:red">*</span></td>

                                                                        <?php if ($row['sign_img'] == '') { ?>
                                                                            <td>
                                                                                <input type="file" accept=".jpg,.jpeg,.png,image/jpeg,image/png" name="sign" id="sign"
                                                                                    required class="form-control js-file-validate">
                                                                                <small>Upload size up to 100KB to 1MB (File Format: jpg, png)</small>
                                                                            </td>
                                                                            <td>
                                                                                <center>
                                                                                    <input type="submit" class="btn btn-warning"
                                                                                        value="Upload Document" name="sub_sign">
                                                                                </center>
                                                                            </td>

                                                                        <?php } else {
                                                                            $e++; ?>
                                                                            <td>
                                                                                <?php
                                                                                $sign_img = $row['sign_img'];
                                                                                $ext = pathinfo($sign_img, PATHINFO_EXTENSION);
                                                                                if (in_array(strtolower($ext), ['jpg', 'jpeg', 'png'])) {
                                                                                ?>
                                                                                    <img src="../assets/aww_doc/<?php echo $row['sign_img']; ?>"
                                                                                        class="img-responsive img-thumbnail"
                                                                                        style="width:100px; height:100px;">
                                                                                <?php } else if (strtolower($ext) == 'pdf') { ?>
                                                                                    <a href="../assets/aww_doc/<?php echo $sign_img; ?>"
                                                                                        target="_blank">
                                                                                        <div class="card" style="width:500px;">
                                                                                            <iframe
                                                                                                src="../assets/aww_doc/<?php echo $sign_img; ?>"
                                                                                                style="width: 100%; height: 100%; border: none;"></iframe>
                                                                                        </div>
                                                                                    </a>
                                                                                <?php } ?>
                                                                            </td>
                                                                            <td>
                                                                                <span>Signature image uploaded successfully <i
                                                                                        class="fa fa-check text-success"></i></span><br>
                                                                                <a href="aww_step3.php?rem_sign=<?php echo $form_id; ?>"
                                                                                    class="btn btn-danger btn-sm">
                                                                                    <small>Click here to remove this document</small>
                                                                                </a>
                                                                            </td>
                                                                        <?php } ?>
                                                                    </tr>
                                                                </form>
                                                                <script>
                                                                    sign_val = () => {
                                                                        const fi = document.getElementById('sign');
                                                                        // Check if any file is selected.
                                                                        if (fi.files.length > 0) {
                                                                            for (const i = 0; i <= fi.files.length - 1; i++) {

                                                                                const fsize = fi.files.item(i).size;
                                                                                const file = Math.round((fsize / 1024));
                                                                                // The size of the file.
                                                                                if (file >= 1024) {
                                                                                    alert(
                                                                                        "File too Big, please select a file less than 1MB");
                                                                                    window.location.replace("aww_step3.php");
                                                                                } else if (file < 100) {
                                                                                    alert(
                                                                                        "File too small, please select a file greater than 100 kb");
                                                                                    window.location.replace("aww_step3.php");
                                                                                } else {
                                                                                    document.getElementById('size').innerHTML = '<b>' +
                                                                                        file + '</b> KB';
                                                                                }
                                                                            }
                                                                        }
                                                                    }
                                                                </script>
                                                                <?php
                                                                if (isset($_POST['sub_sign'])) {

                                                                    $user_ip = $_SERVER['REMOTE_ADDR'];
                                                                    date_default_timezone_set("Asia/Calcutta");
                                                                    $date = date('Y-m-d H:i:s');

                                                                    $originalName = $_FILES["sign"]["name"];
                                                                    $ext = pathinfo($originalName, PATHINFO_EXTENSION); // safer than explode
                                                                    $sign = rand(1000, 99999999999) . '.' . strtolower($ext);
                                                                    move_uploaded_file($_FILES["sign"]["tmp_name"], "../assets/aww_doc/" . $sign);


                                                                    $sql1 = "update aww_step3 set sign_img='$sign', status='Step3' where form_id='$form_id'";
                                                                    $sql2 = "INSERT INTO aww_log ( id, form_id, action, fill_by, user_ip, date ) VALUES(NULL, '$form_id', 'Sign Image Submit', 'Center', '$user_ip', '$date')";

                                                                    if (mysqli_query($con, $sql1) && mysqli_query($con, $sql2)) {
                                                                        echo "<script>alert('Your! signature is Uploaded Successfully...')</script>";
                                                                        echo "<script>window.open('aww_step3.php','_self')</script>";
                                                                    } else {
                                                                        echo "<script>alert('Something went Wrong... please logout and try again')</script>";
                                                                        echo "<script>window.open('aww_step3.php','_self')</script>";
                                                                    }
                                                                }
                                                                if (isset($_GET['rem_sign'])) {
                                                                    $form_id = $_GET['rem_sign'];

                                                                    // Fetch old signature file name
                                                                    $queryOldSign = "SELECT sign_img FROM aww_step3 WHERE form_id='$form_id'";
                                                                    $resultOldSign = mysqli_query($con, $queryOldSign);

                                                                    if ($resultOldSign && mysqli_num_rows($resultOldSign) > 0) {
                                                                        $rowOldSign = mysqli_fetch_assoc($resultOldSign);
                                                                        $oldFile = $rowOldSign['sign_img'];
                                                                        $oldFilePath = "../assets/aww_doc/" . $oldFile;
                                                                    }
                                                                    $user_ip = $_SERVER['REMOTE_ADDR'];
                                                                    date_default_timezone_set("Asia/Calcutta");
                                                                    $date = date('Y-m-d H:i:s');

                                                                    // Remove signature from DB
                                                                    $sql = "UPDATE aww_step3 SET sign_img='' WHERE form_id='$form_id'";
                                                                    $sql2 = "INSERT INTO aww_log ( id, form_id, action, fill_by, user_ip, date ) VALUES(NULL, '$form_id', 'Sign Image Removed', 'Center', '$user_ip', '$date')";
                                                                    if (mysqli_query($con, $sql)  && mysqli_query($con, $sql2)) {
                                                                        // Delete file from folder if it exists
                                                                        if (!empty($oldFile) && file_exists($oldFilePath)) {
                                                                            unlink($oldFilePath);
                                                                        }
                                                                        echo "<script>alert('Your Signature photo is removed. You can reupload it now...')</script>";
                                                                        echo "<script>window.open('aww_step3.php','_self')</script>";
                                                                    } else {
                                                                        echo "<script>alert('Something went Wrong...')</script>";
                                                                        echo "<script>window.open('aww_step3.php','_self')</script>";
                                                                    }
                                                                }
                                                                ?>

                                                                <?php if ($row123['ews'] == 'Yes') { ?>
                                                                    <form method="POST" enctype="multipart/form-data" action="">
                                                                        <tr style="display:none;" <?php if ($row['ews_img'] != '') { ?>
                                                                            class="success" <?php } ?>>
                                                                            <td><?php echo $x++ . '.) '; ?>EWS प्रमाण पत्र <span
                                                                                    style="color:red">*</span></td>

                                                                            <?php if ($row['ews_img'] == '') { ?>
                                                                                <td>
                                                                                    <input type="file" accept=".jpg,.jpeg,.png,.pdf,image/jpeg,image/png,application/pdf" name="ews" id="ews"
                                                                                        required class="form-control js-file-validate">
                                                                                    <small>Upload size up to 100KB to 1MB (File Format: jpg, png, pdf)</small>
                                                                                </td>
                                                                                <td>
                                                                                    <center>
                                                                                        <input type="submit" class="btn btn-warning"
                                                                                            value="Upload Document" name="sub_ews">
                                                                                    </center>
                                                                                </td>

                                                                            <?php } else {
                                                                                $e++; ?>
                                                                                <td>
                                                                                    <?php
                                                                                    $ews_img = $row['ews_img'];
                                                                                    $ext = pathinfo($ews_img, PATHINFO_EXTENSION);
                                                                                    if (in_array(strtolower($ext), ['jpg', 'jpeg', 'png'])) {
                                                                                    ?>
                                                                                        <img src="../assets/aww_doc/<?php echo $row['ews_img']; ?>"
                                                                                            class="img-responsive img-thumbnail"
                                                                                            style="width:100px; height:100px;">
                                                                                    <?php } else if (strtolower($ext) == 'pdf') { ?>
                                                                                        <a href="../assets/aww_doc/<?php echo $ews_img; ?>"
                                                                                            target="_blank">
                                                                                            <div class="card" style="width:500px;">
                                                                                                <iframe
                                                                                                    src="../assets/aww_doc/<?php echo $ews_img; ?>"
                                                                                                    style="width: 100%; height: 100%; border: none;"></iframe>
                                                                                            </div>
                                                                                        </a>
                                                                                    <?php } ?>
                                                                                </td>
                                                                                <td>
                                                                                    <span>EWS Certificate image uploaded successfully <i
                                                                                            class="fa fa-check text-success"></i></span><br>
                                                                                    <a href="aww_step3.php?rem_ews=<?php echo $form_id; ?>"
                                                                                        class="btn btn-danger btn-sm">
                                                                                        <small>Click here to remove this document</small>
                                                                                    </a>
                                                                                </td>
                                                                            <?php } ?>
                                                                        </tr>
                                                                    </form>
                                                                <?php } ?>
                                                                <script>
                                                                    ews_val = () => {
                                                                        const fi = document.getElementById('ews');
                                                                        // Check if any file is selected.
                                                                        if (fi.files.length > 0) {
                                                                            for (const i = 0; i <= fi.files.length - 1; i++) {

                                                                                const fsize = fi.files.item(i).size;
                                                                                const file = Math.round((fsize / 1024));
                                                                                // The size of the file.
                                                                                if (file >= 1024) {
                                                                                    alert(
                                                                                        "File too Big, please select a file less than 1MB");
                                                                                    window.location.replace("aww_step3.php");
                                                                                } else if (file < 100) {
                                                                                    alert(
                                                                                        "File too small, please select a file greater than 100 kb");
                                                                                    window.location.replace("aww_step3.php");
                                                                                } else {
                                                                                    document.getElementById('size').innerHTML = '<b>' +
                                                                                        file + '</b> KB';
                                                                                }
                                                                            }
                                                                        }
                                                                    }
                                                                </script>
                                                                <?php
                                                                if (isset($_POST['sub_ews'])) {

                                                                    $user_ip = $_SERVER['REMOTE_ADDR'];
                                                                    date_default_timezone_set("Asia/Calcutta");
                                                                    $date = date('Y-m-d H:i:s');

                                                                    $originalName = $_FILES["ews"]["name"];
                                                                    $ext = pathinfo($originalName, PATHINFO_EXTENSION); // safer than explode
                                                                    $ews = rand(1000, 99999999999) . '.' . strtolower($ext);
                                                                    move_uploaded_file($_FILES["ews"]["tmp_name"], "../assets/aww_doc/" . $ews);


                                                                    $sql1 = "update aww_step3 set ews_img='$ews', status='Step3' where form_id='$form_id'";
                                                                    $sql2 = "INSERT INTO aww_log ( id, form_id, action, fill_by, user_ip, date ) VALUES(NULL, '$form_id', 'EWS Image Submit', 'Center', '$user_ip', '$date')";

                                                                    if (mysqli_query($con, $sql1) && mysqli_query($con, $sql2)) {
                                                                        echo "<script>alert('Your! EWS Certificate is Uploaded Successfully...')</script>";
                                                                        echo "<script>window.open('aww_step3.php','_self')</script>";
                                                                    } else {
                                                                        echo "<script>alert('Something went Wrong... please logout and try again')</script>";
                                                                        echo "<script>window.open('aww_step3.php','_self')</script>";
                                                                    }
                                                                }
                                                                if (isset($_GET['rem_ews'])) {
                                                                    $form_id = $_GET['rem_ews'];

                                                                    // Fetch old EWS certificate file
                                                                    $queryOldEws = "SELECT ews_img FROM aww_step3 WHERE form_id='$form_id'";
                                                                    $resultOldEws = mysqli_query($con, $queryOldEws);

                                                                    if ($resultOldEws && mysqli_num_rows($resultOldEws) > 0) {
                                                                        $rowOldEws = mysqli_fetch_assoc($resultOldEws);
                                                                        $oldFile = $rowOldEws['ews_img'];
                                                                        $oldFilePath = "../assets/aww_doc/" . $oldFile;
                                                                    }
                                                                    $user_ip = $_SERVER['REMOTE_ADDR'];
                                                                    date_default_timezone_set("Asia/Calcutta");
                                                                    $date = date('Y-m-d H:i:s');

                                                                    // Remove EWS certificate from DB
                                                                    $sql = "UPDATE aww_step3 SET ews_img='' WHERE form_id='$form_id'";
                                                                    $sql2 = "INSERT INTO aww_log ( id, form_id, action, fill_by, user_ip, date ) VALUES(NULL, '$form_id', 'EWS Image Removed', 'Center', '$user_ip', '$date')";
                                                                    if (mysqli_query($con, $sql)) {
                                                                        // Delete file from folder if it exists
                                                                        if (!empty($oldFile) && file_exists($oldFilePath)) {
                                                                            unlink($oldFilePath);
                                                                        }
                                                                        echo "<script>alert('Your EWS Certificate is removed. You can reupload it now...')</script>";
                                                                        echo "<script>window.open('aww_step3.php','_self')</script>";
                                                                    } else {
                                                                        echo "<script>alert('Something went Wrong...')</script>";
                                                                        echo "<script>window.open('aww_step3.php','_self')</script>";
                                                                    }
                                                                }
                                                                ?>

                                                                <form method="POST" enctype="multipart/form-data" action="">
                                                                    <tr <?php if ($row['niwas_img'] != '') { ?> class="success" <?php } ?>>
                                                                        <td><?php echo $x++ . '.) '; ?>स्थाई निवास प्रमाण पत्र</td>

                                                                        <?php if ($row['niwas_img'] == '') { ?>
                                                                            <td>
                                                                                <input type="file" accept=".jpg,.jpeg,.png,.pdf,image/jpeg,image/png,application/pdf" name="niwas" id="niwas"
                                                                                    class="form-control js-file-validate">
                                                                                <small>Upload size up to 100KB to 1MB (File Format: jpg, png, pdf)</small>
                                                                            </td>
                                                                            <td>
                                                                                <center>
                                                                                    <input type="submit" class="btn btn-warning"
                                                                                        value="Upload Document" name="sub_niwas">
                                                                                </center>
                                                                            </td>

                                                                        <?php } else {
                                                                            $e++; ?>
                                                                            <td>
                                                                                <?php
                                                                                $niwas_img = $row['niwas_img'];
                                                                                $ext = pathinfo($niwas_img, PATHINFO_EXTENSION);
                                                                                if (in_array(strtolower($ext), ['jpg', 'jpeg', 'png'])) {
                                                                                ?>
                                                                                    <img src="../assets/aww_doc/<?php echo $row['niwas_img']; ?>"
                                                                                        class="img-responsive img-thumbnail"
                                                                                        style="width:100px; height:100px;">
                                                                                <?php } else if (strtolower($ext) == 'pdf') { ?>
                                                                                    <a href="../assets/aww_doc/<?php echo $niwas_img; ?>"
                                                                                        target="_blank">
                                                                                        <div class="card" style="width:500px;">
                                                                                            <iframe
                                                                                                src="../assets/aww_doc/<?php echo $niwas_img; ?>"
                                                                                                style="width: 100%; height: 100%; border: none;"></iframe>
                                                                                        </div>
                                                                                    </a>
                                                                                <?php } ?>
                                                                            </td>
                                                                            <td>
                                                                                <span>Niwas Praman Patra image uploaded successfully <i
                                                                                        class="fa fa-check text-success"></i></span><br>
                                                                                <a href="aww_step3.php?rem_niwas=<?php echo $form_id; ?>"
                                                                                    class="btn btn-danger btn-sm">
                                                                                    <small>Click here to remove this document</small>
                                                                                </a>
                                                                            </td>
                                                                        <?php } ?>
                                                                    </tr>
                                                                </form>
                                                                <script>
                                                                    niwas_val = () => {
                                                                        const fi = document.getElementById('niwas');
                                                                        // Check if any file is selected.
                                                                        if (fi.files.length > 0) {
                                                                            for (const i = 0; i <= fi.files.length - 1; i++) {

                                                                                const fsize = fi.files.item(i).size;
                                                                                const file = Math.round((fsize / 1024));
                                                                                // The size of the file.
                                                                                if (file >= 1024) {
                                                                                    alert(
                                                                                        "File too Big, please select a file less than 1MB");
                                                                                    window.location.replace("aww_step3.php");
                                                                                } else if (file < 100) {
                                                                                    alert(
                                                                                        "File too small, please select a file greater than 100 kb");
                                                                                    window.location.replace("aww_step3.php");
                                                                                } else {
                                                                                    document.getElementById('size').innerHTML = '<b>' +
                                                                                        file + '</b> KB';
                                                                                }
                                                                            }
                                                                        }
                                                                    }
                                                                </script>
                                                                <?php
                                                                if (isset($_POST['sub_niwas'])) {

                                                                    $user_ip = $_SERVER['REMOTE_ADDR'];
                                                                    date_default_timezone_set("Asia/Calcutta");
                                                                    $date = date('Y-m-d H:i:s');

                                                                    $originalName = $_FILES["niwas"]["name"];
                                                                    $ext = pathinfo($originalName, PATHINFO_EXTENSION); // safer than explode
                                                                    $niwas = rand(1000, 99999999999) . '.' . strtolower($ext);
                                                                    move_uploaded_file($_FILES["niwas"]["tmp_name"], "../assets/aww_doc/" . $niwas);


                                                                    $sql1 = "update aww_step3 set niwas_img='$niwas', status='Step3' where form_id='$form_id'";
                                                                    $sql2 = "INSERT INTO aww_log ( id, form_id, action, fill_by, user_ip, date ) VALUES(NULL, '$form_id', 'Niwas Image Submit', 'Center', '$user_ip', '$date')";

                                                                    if (mysqli_query($con, $sql1) && mysqli_query($con, $sql2)) {
                                                                        echo "<script>alert('Your! Niwas Praman Patra is Uploaded Successfully...')</script>";
                                                                        echo "<script>window.open('aww_step3.php','_self')</script>";
                                                                    } else {
                                                                        echo "<script>alert('Something went Wrong... please logout and try again')</script>";
                                                                        echo "<script>window.open('aww_step3.php','_self')</script>";
                                                                    }
                                                                }
                                                                if (isset($_GET['rem_niwas'])) {
                                                                    $form_id = $_GET['rem_niwas'];

                                                                    // Fetch old Niwas Praman Patra file
                                                                    $queryOldNiwas = "SELECT niwas_img FROM aww_step3 WHERE form_id='$form_id'";
                                                                    $resultOldNiwas = mysqli_query($con, $queryOldNiwas);

                                                                    if ($resultOldNiwas && mysqli_num_rows($resultOldNiwas) > 0) {
                                                                        $rowOldNiwas = mysqli_fetch_assoc($resultOldNiwas);
                                                                        $oldFile = $rowOldNiwas['niwas_img'];
                                                                        $oldFilePath = "../assets/aww_doc/" . $oldFile;
                                                                    }
                                                                    $user_ip = $_SERVER['REMOTE_ADDR'];
                                                                    date_default_timezone_set("Asia/Calcutta");
                                                                    $date = date('Y-m-d H:i:s');

                                                                    // Remove Niwas Praman Patra from DB
                                                                    $sql = "UPDATE aww_step3 SET niwas_img='' WHERE form_id='$form_id'";
                                                                    $sql2 = "INSERT INTO aww_log ( id, form_id, action, fill_by, user_ip, date ) VALUES(NULL, '$form_id', 'Niwas Image Removed', 'Center', '$user_ip', '$date')";
                                                                    if (mysqli_query($con, $sql) && mysqli_query($con, $sql2)) {
                                                                        // Delete file from folder if it exists
                                                                        if (!empty($oldFile) && file_exists($oldFilePath)) {
                                                                            unlink($oldFilePath);
                                                                        }
                                                                        echo "<script>alert('Your Niwas Praman Patra is removed. You can reupload it now...')</script>";
                                                                        echo "<script>window.open('aww_step3.php','_self')</script>";
                                                                    } else {
                                                                        echo "<script>alert('Something went Wrong...')</script>";
                                                                        echo "<script>window.open('aww_step3.php','_self')</script>";
                                                                    }
                                                                }
                                                                ?>

                                                                <?php if (
                                                                    $row2['fifth_per'] != NULL &&
                                                                    $row2['fifth_per'] != '' &&
                                                                    $row2['fifth_per'] > 0
                                                                ) { ?>
                                                                    <form method="POST" enctype="multipart/form-data" action="">
                                                                        <tr <?php if ($row['fift_img'] != '') { ?> class="success" <?php } ?>>
                                                                            <td><?php echo $x++ . '.) '; ?>5th अंक तालिका<span
                                                                                    style="color:red">*</span></td>

                                                                            <?php if ($row['fift_img'] == '') { ?>
                                                                                <td>
                                                                                    <input type="file" accept=".jpg,.jpeg,.png,.pdf,image/jpeg,image/png,application/pdf" name="fifth" id="fifth"
                                                                                        required class="form-control js-file-validate">
                                                                                    <small>Upload size up to 100KB to 1MB (File Format: jpg, png, pdf)</small>
                                                                                </td>
                                                                                <td>
                                                                                    <center>
                                                                                        <input type="submit" class="btn btn-warning"
                                                                                            value="Upload Document" name="sub_fifth">
                                                                                    </center>
                                                                                </td>

                                                                            <?php } else {
                                                                                $e++; ?>
                                                                                <td>
                                                                                    <?php
                                                                                    $fift_img = $row['fift_img'];
                                                                                    $ext = pathinfo($fift_img, PATHINFO_EXTENSION);
                                                                                    if (in_array(strtolower($ext), ['jpg', 'jpeg', 'png'])) {
                                                                                    ?>
                                                                                        <img src="../assets/aww_doc/<?php echo $row['fift_img']; ?>"
                                                                                            class="img-responsive img-thumbnail"
                                                                                            style="width:100px; height:100px;">
                                                                                    <?php } else if (strtolower($ext) == 'pdf') { ?>
                                                                                        <a href="../assets/aww_doc/<?php echo $fift_img; ?>"
                                                                                            target="_blank">
                                                                                            <div class="card" style="width:500px;">
                                                                                                <iframe
                                                                                                    src="../assets/aww_doc/<?php echo $fift_img; ?>"
                                                                                                    style="width: 100%; height: 100%; border: none;"></iframe>
                                                                                            </div>
                                                                                        </a>
                                                                                    <?php } ?>
                                                                                </td>
                                                                                <td>
                                                                                    <span>Fifth Marksheet uploaded successfully <i
                                                                                            class="fa fa-check text-success"></i></span><br>
                                                                                    <a href="aww_step3.php?rem_fifth=<?php echo $form_id; ?>"
                                                                                        class="btn btn-danger btn-sm">
                                                                                        <small>Click here to remove this document</small>
                                                                                    </a>
                                                                                </td>
                                                                            <?php } ?>
                                                                        </tr>
                                                                    </form>

                                                                <?php } ?>
                                                                <script>
                                                                    tenth_val = () => {
                                                                        const fi = document.getElementById('fifth');
                                                                        // Check if any file is selected.
                                                                        if (fi.files.length > 0) {
                                                                            for (const i = 0; i <= fi.files.length - 1; i++) {

                                                                                const fsize = fi.files.item(i).size;
                                                                                const file = Math.round((fsize / 1024));
                                                                                // The size of the file.
                                                                                if (file >= 1024) {
                                                                                    alert(
                                                                                        "File too Big, please select a file less than 1MB");
                                                                                    window.location.replace("aww_step3.php");
                                                                                } else if (file < 100) {
                                                                                    alert(
                                                                                        "File too small, please select a file greater than 100 kb");
                                                                                    window.location.replace("aww_step3.php");
                                                                                } else {
                                                                                    document.getElementById('size').innerHTML = '<b>' +
                                                                                        file + '</b> KB';
                                                                                }
                                                                            }
                                                                        }
                                                                    }
                                                                </script>
                                                                <?php
                                                                if (isset($_POST['sub_fifth'])) {

                                                                    $user_ip = $_SERVER['REMOTE_ADDR'];
                                                                    date_default_timezone_set("Asia/Calcutta");
                                                                    $date = date('Y-m-d H:i:s');

                                                                    $originalName = $_FILES["fifth"]["name"];
                                                                    $ext = pathinfo($originalName, PATHINFO_EXTENSION); // safer than explode
                                                                    $fifth = rand(1000, 99999999999) . '.' . strtolower($ext);
                                                                    move_uploaded_file($_FILES["fifth"]["tmp_name"], "../assets/aww_doc/" . $fifth);


                                                                    $sql1 = "update aww_step3 set fift_img='$fifth', status='Step3' where form_id='$form_id'";

                                                                    $sql2 = "INSERT INTO aww_log ( id, form_id, action, fill_by, user_ip, date ) VALUES(NULL, '$form_id', 'Fifth Image Submit', 'Center', '$user_ip', '$date')";

                                                                    if (mysqli_query($con, $sql1) && mysqli_query($con, $sql2)) {
                                                                        echo "<script>alert('Your! Fifth Marksheet is Uploaded Successfully...')</script>";
                                                                        echo "<script>window.open('aww_step3.php','_self')</script>";
                                                                    } else {
                                                                        echo "<script>alert('Something went Wrong... please logout and try again')</script>";
                                                                        echo "<script>window.open('aww_step3.php','_self')</script>";
                                                                    }
                                                                }
                                                                if (isset($_GET['rem_fifth'])) {
                                                                    $form_id = $_GET['rem_fifth'];

                                                                    // Fetch old Fifth Marksheet file
                                                                    $queryOldFifth = "SELECT fift_img FROM aww_step3 WHERE form_id='$form_id'";
                                                                    $resultOldFifth = mysqli_query($con, $queryOldFifth);

                                                                    if ($resultOldFifth && mysqli_num_rows($resultOldFifth) > 0) {
                                                                        $rowOldFifth = mysqli_fetch_assoc($resultOldFifth);
                                                                        $oldFile = $rowOldFifth['fift_img'];
                                                                        $oldFilePath = "../assets/aww_doc/" . $oldFile;
                                                                    }
                                                                    $user_ip = $_SERVER['REMOTE_ADDR'];
                                                                    date_default_timezone_set("Asia/Calcutta");
                                                                    $date = date('Y-m-d H:i:s');
                                                                    // Remove Fifth Marksheet from DB
                                                                    $sql = "UPDATE aww_step3 SET fift_img='' WHERE form_id='$form_id'";
                                                                    $sql2 = "INSERT INTO aww_log ( id, form_id, action, fill_by, user_ip, date ) VALUES(NULL, '$form_id', 'Fifth Image Remove', 'Center', '$user_ip', '$date')";
                                                                    if (mysqli_query($con, $sql) && mysqli_query($con, $sql2)) {
                                                                        // Delete file from folder if it exists
                                                                        if (!empty($oldFile) && file_exists($oldFilePath)) {
                                                                            unlink($oldFilePath);
                                                                        }
                                                                        echo "<script>alert('Your Fifth Marksheet is removed. You can reupload it now...')</script>";
                                                                        echo "<script>window.open('aww_step3.php','_self')</script>";
                                                                    } else {
                                                                        echo "<script>alert('Something went Wrong...')</script>";
                                                                        echo "<script>window.open('aww_step3.php','_self')</script>";
                                                                    }
                                                                }
                                                                ?>


                                                                <?php if (
                                                                    $row2['eighth_per'] != NULL &&
                                                                    $row2['eighth_per'] != '' &&
                                                                    $row2['eighth_per'] > 0
                                                                ) { ?>
                                                                    <form method="POST" enctype="multipart/form-data" action="">
                                                                        <tr <?php if ($row['eight_img'] != '') { ?> class="success" <?php } ?>>
                                                                            <td><?php echo $x++ . '.) '; ?>8th अंक तालिका<span
                                                                                    style="color:red">*</span></td>

                                                                            <?php if ($row['eight_img'] == '') { ?>
                                                                                <td>
                                                                                    <input type="file" accept=".jpg,.jpeg,.png,.pdf,image/jpeg,image/png,application/pdf" name="eighth"
                                                                                        id="eighth" required
                                                                                        class="form-control js-file-validate">
                                                                                    <small>Upload size up to 100KB to 1MB (File Format: jpg, png, pdf)</small>
                                                                                </td>
                                                                                <td>
                                                                                    <center>
                                                                                        <input type="submit" class="btn btn-warning"
                                                                                            value="Upload Document" name="sub_eighth">
                                                                                    </center>
                                                                                </td>

                                                                            <?php } else {
                                                                                $e++; ?>
                                                                                <td>
                                                                                    <?php
                                                                                    $eight_img = $row['eight_img'];
                                                                                    $ext = pathinfo($eight_img, PATHINFO_EXTENSION);
                                                                                    if (in_array(strtolower($ext), ['jpg', 'jpeg', 'png'])) {
                                                                                    ?>
                                                                                        <img src="../assets/aww_doc/<?php echo $row['eight_img']; ?>"
                                                                                            class="img-responsive img-thumbnail"
                                                                                            style="width:100px; height:100px;">
                                                                                    <?php } else if (strtolower($ext) == 'pdf') { ?>
                                                                                        <a href="../assets/aww_doc/<?php echo $eight_img; ?>"
                                                                                            target="_blank">
                                                                                            <div class="card" style="width:500px;">
                                                                                                <iframe
                                                                                                    src="../assets/aww_doc/<?php echo $eight_img; ?>"
                                                                                                    style="width: 100%; height: 100%; border: none;"></iframe>
                                                                                            </div>
                                                                                        </a>
                                                                                    <?php } ?>
                                                                                </td>
                                                                                <td>
                                                                                    <span>Eighth Marksheet uploaded successfully <i
                                                                                            class="fa fa-check text-success"></i></span><br>
                                                                                    <a href="aww_step3.php?rem_eighth=<?php echo $form_id; ?>"
                                                                                        class="btn btn-danger btn-sm">
                                                                                        <small>Click here to remove this document</small>
                                                                                    </a>
                                                                                </td>
                                                                            <?php } ?>
                                                                        </tr>
                                                                    </form>

                                                                <?php } ?>
                                                                <script>
                                                                    eighth_val = () => {
                                                                        const fi = document.getElementById('eighth');
                                                                        // Check if any file is selected.
                                                                        if (fi.files.length > 0) {
                                                                            for (const i = 0; i <= fi.files.length - 1; i++) {

                                                                                const fsize = fi.files.item(i).size;
                                                                                const file = Math.round((fsize / 1024));
                                                                                // The size of the file.
                                                                                if (file >= 1024) {
                                                                                    alert(
                                                                                        "File too Big, please select a file less than 1MB");
                                                                                    window.location.replace("aww_step3.php");
                                                                                } else if (file < 100) {
                                                                                    alert(
                                                                                        "File too small, please select a file greater than 100 kb");
                                                                                    window.location.replace("aww_step3.php");
                                                                                } else {
                                                                                    document.getElementById('size').innerHTML = '<b>' +
                                                                                        file + '</b> KB';
                                                                                }
                                                                            }
                                                                        }
                                                                    }
                                                                </script>
                                                                <?php
                                                                if (isset($_POST['sub_eighth'])) {

                                                                    $user_ip = $_SERVER['REMOTE_ADDR'];
                                                                    date_default_timezone_set("Asia/Calcutta");
                                                                    $date = date('Y-m-d H:i:s');

                                                                    $originalName = $_FILES["eighth"]["name"];
                                                                    $ext = pathinfo($originalName, PATHINFO_EXTENSION); // safer than explode
                                                                    $eighth = rand(1000, 99999999999) . '.' . strtolower($ext);
                                                                    move_uploaded_file($_FILES["eighth"]["tmp_name"], "../assets/aww_doc/" . $eighth);


                                                                    $sql1 = "update aww_step3 set eight_img='$eighth', status='Step3' where form_id='$form_id'";
                                                                    $sql2 = "INSERT INTO aww_log ( id, form_id, action, fill_by, user_ip, date ) VALUES(NULL, '$form_id', 'Eighth Image Submit', 'Center', '$user_ip', '$date')";

                                                                    if (mysqli_query($con, $sql1) && mysqli_query($con, $sql2)) {
                                                                        echo "<script>alert('Your! Eighth Marksheet is Uploaded Successfully...')</script>";
                                                                        echo "<script>window.open('aww_step3.php','_self')</script>";
                                                                    } else {
                                                                        echo "<script>alert('Something went Wrong... please logout and try again')</script>";
                                                                        echo "<script>window.open('aww_step3.php','_self')</script>";
                                                                    }
                                                                }
                                                                if (isset($_GET['rem_eighth'])) {
                                                                    $form_id = $_GET['rem_eighth'];

                                                                    // Fetch old Eighth Marksheet file
                                                                    $queryOldEighth = "SELECT eight_img FROM aww_step3 WHERE form_id='$form_id'";
                                                                    $resultOldEighth = mysqli_query($con, $queryOldEighth);

                                                                    if ($resultOldEighth && mysqli_num_rows($resultOldEighth) > 0) {
                                                                        $rowOldEighth = mysqli_fetch_assoc($resultOldEighth);
                                                                        $oldFile = $rowOldEighth['eight_img'];
                                                                        $oldFilePath = "../assets/aww_doc/" . $oldFile;
                                                                    }
                                                                    $user_ip = $_SERVER['REMOTE_ADDR'];
                                                                    date_default_timezone_set("Asia/Calcutta");
                                                                    $date = date('Y-m-d H:i:s');

                                                                    // Remove Eighth Marksheet from DB
                                                                    $sql = "UPDATE aww_step3 SET eight_img='' WHERE form_id='$form_id'";
                                                                    $sql2 = "INSERT INTO aww_log ( id, form_id, action, fill_by, user_ip, date ) VALUES(NULL, '$form_id', 'Eighth Image Removed', 'Center', '$user_ip', '$date')";
                                                                    if (mysqli_query($con, $sql) && mysqli_query($con, $sql2)) {
                                                                        // Delete file from folder if it exists
                                                                        if (!empty($oldFile) && file_exists($oldFilePath)) {
                                                                            unlink($oldFilePath);
                                                                        }
                                                                        echo "<script>alert('Your Eighth Marksheet is removed. You can reupload it now...')</script>";
                                                                        echo "<script>window.open('aww_step3.php','_self')</script>";
                                                                    } else {
                                                                        echo "<script>alert('Something went Wrong...')</script>";
                                                                        echo "<script>window.open('aww_step3.php','_self')</script>";
                                                                    }
                                                                }
                                                                ?>

                                                                <?php if (
                                                                    $row2['high_per'] != NULL &&
                                                                    $row2['high_per'] != '' &&
                                                                    $row2['high_per'] > 0
                                                                ) { ?>
                                                                    <form method="POST" enctype="multipart/form-data" action="">
                                                                        <tr <?php if ($row['ten_img'] != '') { ?> class="success" <?php } ?>>
                                                                            <td><?php echo $x++ . '.) '; ?>हाई स्कूल अंक तालिका <span
                                                                                    style="color:red">*</span></td>

                                                                            <?php if ($row['ten_img'] == '') { ?>
                                                                                <td>
                                                                                    <input type="file" accept=".jpg,.jpeg,.png,.pdf,image/jpeg,image/png,application/pdf" name="tenth" id="tenth"
                                                                                        required class="form-control js-file-validate">
                                                                                    <small>Upload size up to 100KB to 1MB (File Format: jpg, png, pdf)</small>
                                                                                </td>
                                                                                <td>
                                                                                    <center>
                                                                                        <input type="submit" class="btn btn-warning"
                                                                                            value="Upload Document" name="sub_tenth">
                                                                                    </center>
                                                                                </td>

                                                                            <?php } else {
                                                                                $e++; ?>
                                                                                <td>
                                                                                    <?php
                                                                                    $ten_img = $row['ten_img'];
                                                                                    $ext = pathinfo($ten_img, PATHINFO_EXTENSION);
                                                                                    if (in_array(strtolower($ext), ['jpg', 'jpeg', 'png'])) {
                                                                                    ?>
                                                                                        <img src="../assets/aww_doc/<?php echo $row['ten_img']; ?>"
                                                                                            class="img-responsive img-thumbnail"
                                                                                            style="width:100px; height:100px;">
                                                                                    <?php } else if (strtolower($ext) == 'pdf') { ?>
                                                                                        <a href="../assets/aww_doc/<?php echo $ten_img; ?>"
                                                                                            target="_blank">
                                                                                            <div class="card" style="width:500px;">
                                                                                                <iframe
                                                                                                    src="../assets/aww_doc/<?php echo $ten_img; ?>"
                                                                                                    style="width: 100%; height: 100%; border: none;"></iframe>
                                                                                            </div>
                                                                                        </a>
                                                                                    <?php } ?>
                                                                                </td>
                                                                                <td>
                                                                                    <span>HighSchool Marksheet uploaded successfully <i
                                                                                            class="fa fa-check text-success"></i></span><br>
                                                                                    <a href="aww_step3.php?rem_tenth=<?php echo $form_id; ?>"
                                                                                        class="btn btn-danger btn-sm">
                                                                                        <small>Click here to remove this document</small>
                                                                                    </a>
                                                                                </td>
                                                                            <?php } ?>
                                                                        </tr>
                                                                    </form>

                                                                <?php } ?>
                                                                <script>
                                                                    tenth_val = () => {
                                                                        const fi = document.getElementById('tenth');
                                                                        // Check if any file is selected.
                                                                        if (fi.files.length > 0) {
                                                                            for (const i = 0; i <= fi.files.length - 1; i++) {

                                                                                const fsize = fi.files.item(i).size;
                                                                                const file = Math.round((fsize / 1024));
                                                                                // The size of the file.
                                                                                if (file >= 1024) {
                                                                                    alert(
                                                                                        "File too Big, please select a file less than 1MB");
                                                                                    window.location.replace("aww_step3.php");
                                                                                } else if (file < 100) {
                                                                                    alert(
                                                                                        "File too small, please select a file greater than 100 kb");
                                                                                    window.location.replace("aww_step3.php");
                                                                                } else {
                                                                                    document.getElementById('size').innerHTML = '<b>' +
                                                                                        file + '</b> KB';
                                                                                }
                                                                            }
                                                                        }
                                                                    }
                                                                </script>
                                                                <?php
                                                                if (isset($_POST['sub_tenth'])) {

                                                                    $user_ip = $_SERVER['REMOTE_ADDR'];
                                                                    date_default_timezone_set("Asia/Calcutta");
                                                                    $date = date('Y-m-d H:i:s');

                                                                    $originalName = $_FILES["tenth"]["name"];
                                                                    $ext = pathinfo($originalName, PATHINFO_EXTENSION); // safer than explode
                                                                    $tenth = rand(1000, 99999999999) . '.' . strtolower($ext);
                                                                    move_uploaded_file($_FILES["tenth"]["tmp_name"], "../assets/aww_doc/" . $tenth);


                                                                    $sql1 = "update aww_step3 set ten_img='$tenth', status='Step3' where form_id='$form_id'";
                                                                    $sql2 = "INSERT INTO aww_log ( id, form_id, action, fill_by, user_ip, date ) VALUES(NULL, '$form_id', 'HighSchool Image Submit', 'Center', '$user_ip', '$date')";

                                                                    if (mysqli_query($con, $sql1) && mysqli_query($con, $sql2)) {
                                                                        echo "<script>alert('Your! HighSchool Marksheet is Uploaded Successfully...')</script>";
                                                                        echo "<script>window.open('aww_step3.php','_self')</script>";
                                                                    } else {
                                                                        echo "<script>alert('Something went Wrong... please logout and try again')</script>";
                                                                        echo "<script>window.open('aww_step3.php','_self')</script>";
                                                                    }
                                                                }
                                                                if (isset($_GET['rem_tenth'])) {
                                                                    $form_id = $_GET['rem_tenth'];

                                                                    // Fetch old Highschool Marksheet file
                                                                    $queryOldTenth = "SELECT ten_img FROM aww_step3 WHERE form_id='$form_id'";
                                                                    $resultOldTenth = mysqli_query($con, $queryOldTenth);

                                                                    if ($resultOldTenth && mysqli_num_rows($resultOldTenth) > 0) {
                                                                        $rowOldTenth = mysqli_fetch_assoc($resultOldTenth);
                                                                        $oldFile = $rowOldTenth['ten_img'];
                                                                        $oldFilePath = "../assets/aww_doc/" . $oldFile;
                                                                    }
                                                                    $user_ip = $_SERVER['REMOTE_ADDR'];
                                                                    date_default_timezone_set("Asia/Calcutta");
                                                                    $date = date('Y-m-d H:i:s');

                                                                    // Remove Highschool Marksheet from DB
                                                                    $sql = "UPDATE aww_step3 SET ten_img='' WHERE form_id='$form_id'";
                                                                    $sql2 = "INSERT INTO aww_log ( id, form_id, action, fill_by, user_ip, date ) VALUES(NULL, '$form_id', 'HighSchool Image Removed', 'Center', '$user_ip', '$date')";

                                                                    if (mysqli_query($con, $sql) && mysqli_query($con, $sql2)) {
                                                                        // Delete file from folder if it exists
                                                                        if (!empty($oldFile) && file_exists($oldFilePath)) {
                                                                            unlink($oldFilePath);
                                                                        }
                                                                        echo "<script>alert('Your Highschool Marksheet is removed. You can reupload it now...')</script>";
                                                                        echo "<script>window.open('aww_step3.php','_self')</script>";
                                                                    } else {
                                                                        echo "<script>alert('Something went Wrong...')</script>";
                                                                        echo "<script>window.open('aww_step3.php','_self')</script>";
                                                                    }
                                                                }
                                                                ?>

                                                                <?php if (
                                                                    $row2['int_per'] != NULL &&
                                                                    $row2['int_per'] != '' &&
                                                                    $row2['int_per'] > 0
                                                                ) { ?>
                                                                    <form method="POST" enctype="multipart/form-data" action="">
                                                                        <tr <?php if ($row['twel_img'] != '') { ?> class="success" <?php } ?>>
                                                                            <td><?php echo $x++ . '.) '; ?>इण्टर मीडियट अंक तालिका <span
                                                                                    style="color:red">*</span></td>

                                                                            <?php if ($row['twel_img'] == '') { ?>
                                                                                <td>
                                                                                    <input type="file" accept=".jpg,.jpeg,.png,.pdf,image/jpeg,image/png,application/pdf" name="twelvth"
                                                                                        id="twelvth"
                                                                                        class="form-control js-file-validate" required>
                                                                                    <small>Upload size up to 100KB to 1MB (File Format: jpg, png, pdf)</small>
                                                                                </td>
                                                                                <td>
                                                                                    <center>
                                                                                        <input type="submit" class="btn btn-warning"
                                                                                            value="Upload Document" name="sub_twelvth">
                                                                                    </center>
                                                                                </td>

                                                                            <?php } else {
                                                                                $e++; ?>
                                                                                <td>
                                                                                    <?php
                                                                                    $twel_img = $row['twel_img'];
                                                                                    $ext = pathinfo($twel_img, PATHINFO_EXTENSION);
                                                                                    if (in_array(strtolower($ext), ['jpg', 'jpeg', 'png'])) {
                                                                                    ?>
                                                                                        <img src="../assets/aww_doc/<?php echo $row['twel_img']; ?>"
                                                                                            class="img-responsive img-thumbnail"
                                                                                            style="width:100px; height:100px;">
                                                                                    <?php } else if (strtolower($ext) == 'pdf') { ?>
                                                                                        <a href="../assets/aww_doc/<?php echo $twel_img; ?>"
                                                                                            target="_blank">
                                                                                            <div class="card" style="width:500px;">
                                                                                                <iframe
                                                                                                    src="../assets/aww_doc/<?php echo $twel_img; ?>"
                                                                                                    style="width: 100%; height: 100%; border: none;"></iframe>
                                                                                            </div>
                                                                                        </a>
                                                                                    <?php } ?>
                                                                                </td>
                                                                                <td>
                                                                                    <span>Twelfth Marksheet uploaded successfully <i
                                                                                            class="fa fa-check text-success"></i></span><br>
                                                                                    <a href="aww_step3.php?rem_twelvth=<?php echo $form_id; ?>"
                                                                                        class="btn btn-danger btn-sm">
                                                                                        <small>Click here to remove this document</small>
                                                                                    </a>
                                                                                </td>
                                                                            <?php } ?>
                                                                        </tr>
                                                                    </form>
                                                                <?php } ?>
                                                                <script>
                                                                    twelvth_val = () => {
                                                                        const fi = document.getElementById('twelvth');
                                                                        // Check if any file is selected.
                                                                        if (fi.files.length > 0) {
                                                                            for (const i = 0; i <= fi.files.length - 1; i++) {

                                                                                const fsize = fi.files.item(i).size;
                                                                                const file = Math.round((fsize / 1024));
                                                                                // The size of the file.
                                                                                if (file >= 1024) {
                                                                                    alert(
                                                                                        "File too Big, please select a file less than 1MB");
                                                                                    window.location.replace("aww_step3.php");
                                                                                } else if (file < 100) {
                                                                                    alert(
                                                                                        "File too small, please select a file greater than 100 kb");
                                                                                    window.location.replace("aww_step3.php");
                                                                                } else {
                                                                                    document.getElementById('size').innerHTML = '<b>' +
                                                                                        file + '</b> KB';
                                                                                }
                                                                            }
                                                                        }
                                                                    }
                                                                </script>
                                                                <?php
                                                                if (isset($_POST['sub_twelvth'])) {

                                                                    $user_ip = $_SERVER['REMOTE_ADDR'];
                                                                    date_default_timezone_set("Asia/Calcutta");
                                                                    $date = date('Y-m-d H:i:s');

                                                                    $originalName = $_FILES["twelvth"]["name"];
                                                                    $ext = pathinfo($originalName, PATHINFO_EXTENSION); // safer than explode
                                                                    $twelvth = rand(1000, 99999999999) . '.' . strtolower($ext);
                                                                    move_uploaded_file($_FILES["twelvth"]["tmp_name"], "../assets/aww_doc/" . $twelvth);


                                                                    $sql1 = "update aww_step3 set twel_img='$twelvth', status='Step3' where form_id='$form_id'";
                                                                    $sql2 = "INSERT INTO aww_log ( id, form_id, action, fill_by, user_ip, date ) VALUES(NULL, '$form_id', 'Twelfth Image Submit', 'Center', '$user_ip', '$date')";

                                                                    if (mysqli_query($con, $sql1) && mysqli_query($con, $sql2)) {
                                                                        echo "<script>alert('Your! Twelfth Marksheet is Uploaded Successfully...')</script>";
                                                                        echo "<script>window.open('aww_step3.php','_self')</script>";
                                                                    } else {
                                                                        echo "<script>alert('Something went Wrong... please logout and try again')</script>";
                                                                        echo "<script>window.open('aww_step3.php','_self')</script>";
                                                                    }
                                                                }
                                                                if (isset($_GET['rem_twelvth'])) {
                                                                    $form_id = $_GET['rem_twelvth'];

                                                                    // Fetch old Twelfth Marksheet file
                                                                    $queryOldTwelvth = "SELECT twel_img FROM aww_step3 WHERE form_id='$form_id'";
                                                                    $resultOldTwelvth = mysqli_query($con, $queryOldTwelvth);

                                                                    if ($resultOldTwelvth && mysqli_num_rows($resultOldTwelvth) > 0) {
                                                                        $rowOldTwelvth = mysqli_fetch_assoc($resultOldTwelvth);
                                                                        $oldFile = $rowOldTwelvth['twel_img'];
                                                                        $oldFilePath = "../assets/aww_doc/" . $oldFile;
                                                                    }
                                                                    $user_ip = $_SERVER['REMOTE_ADDR'];
                                                                    date_default_timezone_set("Asia/Calcutta");
                                                                    $date = date('Y-m-d H:i:s');

                                                                    // Remove Twelfth Marksheet from DB
                                                                    $sql = "UPDATE aww_step3 SET twel_img='' WHERE form_id='$form_id'";
                                                                    $sql2 = "INSERT INTO aww_log ( id, form_id, action, fill_by, user_ip, date ) VALUES(NULL, '$form_id', 'Twelfth Image Removed', 'Center', '$user_ip', '$date')";

                                                                    if (mysqli_query($con, $sql) && mysqli_query($con, $sql2)) {
                                                                        // Delete file from folder if it exists
                                                                        if (!empty($oldFile) && file_exists($oldFilePath)) {
                                                                            unlink($oldFilePath);
                                                                        }
                                                                        echo "<script>alert('Your Twelfth Marksheet is removed. You can reupload it now...')</script>";
                                                                        echo "<script>window.open('aww_step3.php','_self')</script>";
                                                                    } else {
                                                                        echo "<script>alert('Something went Wrong...')</script>";
                                                                        echo "<script>window.open('aww_step3.php','_self')</script>";
                                                                    }
                                                                }
                                                                ?>

                                                                <?php if (
                                                                    $row2['grad_per'] != NULL &&
                                                                    $row2['grad_per'] != '' &&
                                                                    $row2['grad_per'] > 0
                                                                ) { ?>
                                                                    <form method="POST" enctype="multipart/form-data" action="">
                                                                        <tr <?php if ($row['grad_img'] != '') { ?> class="success" <?php } ?>>
                                                                            <td><?php echo $x++ . '.) '; ?>स्नातक अंक तालिका<span
                                                                                    style="color:red">*</span></td>

                                                                            <?php if ($row['grad_img'] == '') { ?>
                                                                                <td>
                                                                                    <input type="file" accept=".jpg,.jpeg,.png,.pdf,image/jpeg,image/png,application/pdf" name="grad" id="grad"
                                                                                        required class="form-control js-file-validate">
                                                                                    <small>Upload size up to 100KB to 1MB (File Format: jpg, png, pdf)</small>
                                                                                </td>
                                                                                <td>
                                                                                    <center>
                                                                                        <input type="submit" class="btn btn-warning"
                                                                                            value="Upload Document" name="sub_grad">
                                                                                    </center>
                                                                                </td>

                                                                            <?php } else {
                                                                                $e++; ?>
                                                                                <td>
                                                                                    <?php
                                                                                    $grad_img = $row['grad_img'];
                                                                                    $ext = pathinfo($grad_img, PATHINFO_EXTENSION);
                                                                                    if (in_array(strtolower($ext), ['jpg', 'jpeg', 'png'])) {
                                                                                    ?>
                                                                                        <img src="../assets/aww_doc/<?php echo $row['grad_img']; ?>"
                                                                                            class="img-responsive img-thumbnail"
                                                                                            style="width:100px; height:100px;">
                                                                                    <?php } else if (strtolower($ext) == 'pdf') { ?>
                                                                                        <a href="../assets/aww_doc/<?php echo $grad_img; ?>"
                                                                                            target="_blank">
                                                                                            <div class="card" style="width:500px;">
                                                                                                <iframe
                                                                                                    src="../assets/aww_doc/<?php echo $grad_img; ?>"
                                                                                                    style="width: 100%; height: 100%; border: none;"></iframe>
                                                                                            </div>
                                                                                        </a>
                                                                                    <?php } ?>
                                                                                </td>
                                                                                <td>
                                                                                    <span>Graduation Marksheet uploaded successfully <i
                                                                                            class="fa fa-check text-success"></i></span><br>
                                                                                    <a href="aww_step3.php?rem_grad=<?php echo $form_id; ?>"
                                                                                        class="btn btn-danger btn-sm">
                                                                                        <small>Click here to remove this document</small>
                                                                                    </a>
                                                                                </td>
                                                                            <?php } ?>
                                                                        </tr>
                                                                    </form>
                                                                <?php } ?>
                                                                <script>
                                                                    grad_val = () => {
                                                                        const fi = document.getElementById('grad');
                                                                        // Check if any file is selected.
                                                                        if (fi.files.length > 0) {
                                                                            for (const i = 0; i <= fi.files.length - 1; i++) {

                                                                                const fsize = fi.files.item(i).size;
                                                                                const file = Math.round((fsize / 1024));
                                                                                // The size of the file.
                                                                                if (file >= 1024) {
                                                                                    alert(
                                                                                        "File too Big, please select a file less than 1MB");
                                                                                    window.location.replace("aww_step3.php");
                                                                                } else if (file < 100) {
                                                                                    alert(
                                                                                        "File too small, please select a file greater than 100 kb");
                                                                                    window.location.replace("aww_step3.php");
                                                                                } else {
                                                                                    document.getElementById('size').innerHTML = '<b>' +
                                                                                        file + '</b> KB';
                                                                                }
                                                                            }
                                                                        }
                                                                    }
                                                                </script>
                                                                <?php
                                                                if (isset($_POST['sub_grad'])) {

                                                                    $user_ip = $_SERVER['REMOTE_ADDR'];
                                                                    date_default_timezone_set("Asia/Calcutta");
                                                                    $date = date('Y-m-d H:i:s');

                                                                    $originalName = $_FILES["grad"]["name"];
                                                                    $ext = pathinfo($originalName, PATHINFO_EXTENSION); // safer than explode
                                                                    $grad = rand(1000, 99999999999) . '.' . strtolower($ext);
                                                                    move_uploaded_file($_FILES["grad"]["tmp_name"], "../assets/aww_doc/" . $grad);


                                                                    $sql1 = "update aww_step3 set grad_img='$grad', status='Step3' where form_id='$form_id'";
                                                                    $sql2 = "INSERT INTO aww_log ( id, form_id, action, fill_by, user_ip, date ) VALUES(NULL, '$form_id', 'Graduation Image Submit', 'Center', '$user_ip', '$date')";

                                                                    if (mysqli_query($con, $sql1) && mysqli_query($con, $sql2)) {
                                                                        echo "<script>alert('Your! Graduation Marksheet is Uploaded Successfully...')</script>";
                                                                        echo "<script>window.open('aww_step3.php','_self')</script>";
                                                                    } else {
                                                                        echo "<script>alert('Something went Wrong... please logout and try again')</script>";
                                                                        echo "<script>window.open('aww_step3.php','_self')</script>";
                                                                    }
                                                                }
                                                                if (isset($_GET['rem_grad'])) {
                                                                    $form_id = $_GET['rem_grad'];

                                                                    // Fetch old Graduation Marksheet file
                                                                    $queryOldGrad = "SELECT grad_img FROM aww_step3 WHERE form_id='$form_id'";
                                                                    $resultOldGrad = mysqli_query($con, $queryOldGrad);

                                                                    if ($resultOldGrad && mysqli_num_rows($resultOldGrad) > 0) {
                                                                        $rowOldGrad = mysqli_fetch_assoc($resultOldGrad);
                                                                        $oldFile = $rowOldGrad['grad_img'];
                                                                        $oldFilePath = "../assets/aww_doc/" . $oldFile;
                                                                    }
                                                                    $user_ip = $_SERVER['REMOTE_ADDR'];
                                                                    date_default_timezone_set("Asia/Calcutta");
                                                                    $date = date('Y-m-d H:i:s');

                                                                    // Remove Graduation Marksheet from DB
                                                                    $sql = "UPDATE aww_step3 SET grad_img='' WHERE form_id='$form_id'";
                                                                    $sql2 = "INSERT INTO aww_log ( id, form_id, action, fill_by, user_ip, date ) VALUES(NULL, '$form_id', 'Graduation Image Removed', 'Center', '$user_ip', '$date')";
                                                                    if (mysqli_query($con, $sql) && mysqli_query($con, $sql2)) {
                                                                        // Delete file from folder if it exists
                                                                        if (!empty($oldFile) && file_exists($oldFilePath)) {
                                                                            unlink($oldFilePath);
                                                                        }
                                                                        echo "<script>alert('Your Graduation Marksheet is removed. You can reupload it now...')</script>";
                                                                        echo "<script>window.open('aww_step3.php','_self')</script>";
                                                                    } else {
                                                                        echo "<script>alert('Something went Wrong...')</script>";
                                                                        echo "<script>window.open('aww_step3.php','_self')</script>";
                                                                    }
                                                                }
                                                                ?>

                                                                <?php if (
                                                                    $row2['pgrad_per'] != NULL &&
                                                                    $row2['pgrad_per'] != '' &&
                                                                    $row2['pgrad_per'] > 0
                                                                ) { ?>
                                                                    <form method="POST" enctype="multipart/form-data" action="">
                                                                        <tr <?php if ($row['pgrad_img'] != '') { ?> class="success" <?php } ?>>
                                                                            <td><?php echo $x++ . '.) '; ?>स्नातकोत्तर अंक तालिका<span
                                                                                    style="color:red">*</span></td>

                                                                            <?php if ($row['pgrad_img'] == '') { ?>
                                                                                <td>
                                                                                    <input type="file" accept=".jpg,.jpeg,.png,.pdf,image/jpeg,image/png,application/pdf" name="pgrad" id="pgrad"
                                                                                        required class="form-control js-file-validate">
                                                                                    <small>Upload size up to 100KB to 1MB (File Format: jpg, png, pdf)</small>
                                                                                </td>
                                                                                <td>
                                                                                    <center>
                                                                                        <input type="submit" class="btn btn-warning"
                                                                                            value="Upload Document" name="sub_pgrad">
                                                                                    </center>
                                                                                </td>

                                                                            <?php } else {
                                                                                $e++; ?>
                                                                                <td>
                                                                                    <?php
                                                                                    $pgrad_img = $row['pgrad_img'];
                                                                                    $ext = pathinfo($pgrad_img, PATHINFO_EXTENSION);
                                                                                    if (in_array(strtolower($ext), ['jpg', 'jpeg', 'png'])) {
                                                                                    ?>
                                                                                        <img src="../assets/aww_doc/<?php echo $row['pgrad_img']; ?>"
                                                                                            class="img-responsive img-thumbnail"
                                                                                            style="width:100px; height:100px;">
                                                                                    <?php } else if (strtolower($ext) == 'pdf') { ?>
                                                                                        <a href="../assets/aww_doc/<?php echo $pgrad_img; ?>"
                                                                                            target="_blank">
                                                                                            <div class="card" style="width:500px;">
                                                                                                <iframe
                                                                                                    src="../assets/aww_doc/<?php echo $pgrad_img; ?>"
                                                                                                    style="width: 100%; height: 100%; border: none;"></iframe>
                                                                                            </div>
                                                                                        </a>
                                                                                    <?php } ?>
                                                                                </td>
                                                                                <td>
                                                                                    <span>Post Graduation Marksheet uploaded successfully <i
                                                                                            class="fa fa-check text-success"></i></span><br>
                                                                                    <a href="aww_step3.php?rem_pgrad=<?php echo $form_id; ?>"
                                                                                        class="btn btn-danger btn-sm">
                                                                                        <small>Click here to remove this document</small>
                                                                                    </a>
                                                                                </td>
                                                                            <?php } ?>
                                                                        </tr>
                                                                    </form>
                                                                <?php } ?>
                                                                <script>
                                                                    pgrad_val = () => {
                                                                        const fi = document.getElementById('pgrad');
                                                                        // Check if any file is selected.
                                                                        if (fi.files.length > 0) {
                                                                            for (const i = 0; i <= fi.files.length - 1; i++) {

                                                                                const fsize = fi.files.item(i).size;
                                                                                const file = Math.round((fsize / 1024));
                                                                                // The size of the file.
                                                                                if (file >= 1024) {
                                                                                    alert(
                                                                                        "File too Big, please select a file less than 1MB");
                                                                                    window.location.replace("aww_step3.php");
                                                                                } else if (file < 100) {
                                                                                    alert(
                                                                                        "File too small, please select a file greater than 100 kb");
                                                                                    window.location.replace("aww_step3.php");
                                                                                } else {
                                                                                    document.getElementById('size').innerHTML = '<b>' +
                                                                                        file + '</b> KB';
                                                                                }
                                                                            }
                                                                        }
                                                                    }
                                                                </script>
                                                                <?php
                                                                if (isset($_POST['sub_pgrad'])) {

                                                                    $user_ip = $_SERVER['REMOTE_ADDR'];
                                                                    date_default_timezone_set("Asia/Calcutta");
                                                                    $date = date('Y-m-d H:i:s');

                                                                    $originalName = $_FILES["pgrad"]["name"];
                                                                    $ext = pathinfo($originalName, PATHINFO_EXTENSION); // safer than explode
                                                                    $pgrad = rand(1000, 99999999999) . '.' . strtolower($ext);
                                                                    move_uploaded_file($_FILES["pgrad"]["tmp_name"], "../assets/aww_doc/" . $pgrad);


                                                                    $sql1 = "update aww_step3 set pgrad_img='$pgrad', status='Step3' where form_id='$form_id'";
                                                                    $sql2 = "INSERT INTO aww_log ( id, form_id, action, fill_by, user_ip, date ) VALUES(NULL, '$form_id', 'Graduation Image Submit', 'Center', '$user_ip', '$date')";

                                                                    if (mysqli_query($con, $sql1) && mysqli_query($con, $sql2)) {
                                                                        echo "<script>alert('Your! Post Graduation Marksheet is Uploaded Successfully...')</script>";
                                                                        echo "<script>window.open('aww_step3.php','_self')</script>";
                                                                    } else {
                                                                        echo "<script>alert('Something went Wrong... please logout and try again')</script>";
                                                                        echo "<script>window.open('aww_step3.php','_self')</script>";
                                                                    }
                                                                }
                                                                if (isset($_GET['rem_pgrad'])) {
                                                                    $form_id = $_GET['rem_pgrad'];

                                                                    // Fetch old Post Graduation Marksheet file
                                                                    $queryOldPGrad = "SELECT pgrad_img FROM aww_step3 WHERE form_id='$form_id'";
                                                                    $resultOldPGrad = mysqli_query($con, $queryOldPGrad);

                                                                    if ($resultOldPGrad && mysqli_num_rows($resultOldPGrad) > 0) {
                                                                        $rowOldPGrad = mysqli_fetch_assoc($resultOldPGrad);
                                                                        $oldFile = $rowOldPGrad['pgrad_img'];
                                                                        $oldFilePath = "../assets/aww_doc/" . $oldFile;
                                                                    }

                                                                    $user_ip = $_SERVER['REMOTE_ADDR'];
                                                                    date_default_timezone_set("Asia/Calcutta");
                                                                    $date = date('Y-m-d H:i:s');

                                                                    // Remove Post Graduation Marksheet from DB
                                                                    $sql = "UPDATE aww_step3 SET pgrad_img='' WHERE form_id='$form_id'";
                                                                    $sql2 = "INSERT INTO aww_log ( id, form_id, action, fill_by, user_ip, date ) VALUES(NULL, '$form_id', 'Post Graduation Image Removed', 'Center', '$user_ip', '$date')";
                                                                    if (mysqli_query($con, $sql) && mysqli_query($con, $sql2)) {
                                                                        // Delete file from folder if it exists
                                                                        if (!empty($oldFile) && file_exists($oldFilePath)) {
                                                                            unlink($oldFilePath);
                                                                        }
                                                                        echo "<script>alert('Your Post Graduation Marksheet is removed. You can reupload it now...')</script>";
                                                                        echo "<script>window.open('aww_step3.php','_self')</script>";
                                                                    } else {
                                                                        echo "<script>alert('Something went Wrong...')</script>";
                                                                        echo "<script>window.open('aww_step3.php','_self')</script>";
                                                                    }
                                                                }
                                                                ?>

                                                                <?php
                                                                $sql = "SELECT * FROM aww_step2_other where form_id='$form_id'";
                                                                $result = mysqli_query($con, $sql) or die("Error: database not connected :104");

                                                                while ($row1 = mysqli_fetch_array($result)) {
                                                                    $id = $row1['id'];

                                                                    $other_board = $row1['other_board'];
                                                                    if ($other_board != '') {
                                                                ?>
                                                                        <form method="POST" enctype="multipart/form-data" action="">
                                                                            <tr <?php if ($row1['other_img'] != '') {
                                                                                    echo 'class="success"';
                                                                                } ?>>
                                                                                <td>
                                                                                    <?php echo $x++ . '.) '; ?> <?php echo $row1['edu'] ?> अंक
                                                                                    तालिका <span style="color:red">*</span>
                                                                                </td>

                                                                                <?php if ($row1['other_img'] == '') { ?>
                                                                                    <td>
                                                                                        <input type="file" accept=".jpg,.jpeg,.png,.pdf,image/jpeg,image/png,application/pdf" name="other_let"
                                                                                            id="other_let_<?php echo $id; ?>"
                                                                                            required
                                                                                            class="form-control js-file-validate">
                                                                                        <input type="hidden" name="doc_id"
                                                                                            value="<?php echo $id; ?>">
                                                                                        <small>Upload size up to 100KB to 1MB (File Format: jpg, png, pdf)</small>
                                                                                    </td>
                                                                                    <td>
                                                                                        <center>
                                                                                            <input type="submit" class="btn btn-warning"
                                                                                                value="Upload Document" name="sub_other_let">
                                                                                        </center>
                                                                                    </td>
                                                                                <?php } else {
                                                                                    $e++; ?>
                                                                                    <td>
                                                                                        <?php
                                                                                        $other_img = $row1['other_img'];
                                                                                        $ext = pathinfo($other_img, PATHINFO_EXTENSION);
                                                                                        if (in_array(strtolower($ext), ['jpg', 'jpeg', 'png'])) {
                                                                                        ?>
                                                                                            <img src="../assets/aww_doc/<?php echo $row1['other_img']; ?>"
                                                                                                class="img-responsive img-thumbnail"
                                                                                                style="width:100px; height:100px;">
                                                                                        <?php } else if (strtolower($ext) == 'pdf') { ?>
                                                                                            <a href="../assets/aww_doc/<?php echo $other_img; ?>"
                                                                                                target="_blank">
                                                                                                <div class="card" style="width:500px;">
                                                                                                    <iframe
                                                                                                        src="../assets/aww_doc/<?php echo $other_img; ?>"
                                                                                                        style="width: 100%; height: 100%; border: none;"></iframe>
                                                                                                </div>
                                                                                            </a>
                                                                                        <?php } ?>
                                                                                    </td>
                                                                                    <td>
                                                                                        <span>Your document has been uploaded successfully
                                                                                            <i class="fa fa-check text-success"></i></span><br>
                                                                                        <a href="aww_step3.php?rem_other_let=<?php echo $id; ?>"
                                                                                            class="btn btn-danger btn-sm">
                                                                                            <small>Click here to remove this document</small>
                                                                                        </a>
                                                                                    </td>
                                                                                <?php } ?>
                                                                            </tr>
                                                                        </form>
                                                                <?php
                                                                    }
                                                                }
                                                                ?>

                                                                <script>
                                                                    function other_let_val(input) {
                                                                        if (input.files.length > 0) {
                                                                            const file = input.files[0];
                                                                            const fsize = Math.round(file.size / 1024); // in KB
                                                                            if (fsize >= 1024) {
                                                                                alert("File too big, please select a file smaller than 1MB.");
                                                                                input.value = "";
                                                                            } else if (fsize < 100) {
                                                                                alert("File too small, please select a file larger than 100KB.");
                                                                                input.value = "";
                                                                            }
                                                                        }
                                                                    }
                                                                </script>

                                                                <?php
                                                                // Handle upload
                                                                if (isset($_POST['sub_other_let'])) {
                                                                    $id = $_POST['doc_id']; // current row id
                                                                    $user_ip = $_SERVER['REMOTE_ADDR'];
                                                                    date_default_timezone_set("Asia/Calcutta");
                                                                    $date = date('Y-m-d H:i:s');

                                                                    $originalName = $_FILES["other_let"]["name"];
                                                                    $ext = pathinfo($originalName, PATHINFO_EXTENSION);
                                                                    $other_let = rand(1000, 99999999999) . '.' . strtolower($ext);

                                                                    if (move_uploaded_file($_FILES["other_let"]["tmp_name"], "../assets/aww_doc/" . $other_let)) {
                                                                        $sql1 = "UPDATE aww_step2_other SET other_img='$other_let', status='Step3' WHERE id='$id'";
                                                                        $sql2 = "INSERT INTO aww_log ( id, form_id, action, fill_by, user_ip, date ) VALUES(NULL, '$form_id', 'Other Image Submit', 'Center', '$user_ip', '$date')";
                                                                        if (mysqli_query($con, $sql1) && mysqli_query($con, $sql2)) {
                                                                            echo "<script>alert('Your document has been uploaded successfully.')</script>";
                                                                        } else {
                                                                            echo "<script>alert('Database error, please try again.')</script>";
                                                                        }
                                                                    } else {
                                                                        echo "<script>alert('File upload failed.')</script>";
                                                                    }
                                                                    echo "<script>window.open('aww_step3.php','_self')</script>";
                                                                }

                                                                // Handle remove
                                                                if (isset($_GET['rem_other_let'])) {
                                                                    $id = $_GET['rem_other_let'];

                                                                    $queryOldOther = "SELECT other_img FROM aww_step2_other WHERE id='$id'";
                                                                    $resultOldOther = mysqli_query($con, $queryOldOther);

                                                                    if ($resultOldOther && mysqli_num_rows($resultOldOther) > 0) {
                                                                        $rowOldOther = mysqli_fetch_assoc($resultOldOther);
                                                                        $oldFile = $rowOldOther['other_img'];
                                                                        $oldFilePath = "../assets/aww_doc/" . $oldFile;
                                                                    }
                                                                    $user_ip = $_SERVER['REMOTE_ADDR'];
                                                                    date_default_timezone_set("Asia/Calcutta");
                                                                    $date = date('Y-m-d H:i:s');

                                                                    $sql = "UPDATE aww_step2_other SET other_img='' WHERE id='$id'";
                                                                    $sql2 = "INSERT INTO aww_log ( id, form_id, action, fill_by, user_ip, date ) VALUES(NULL, '$form_id', '$Other Image Removed', 'Center', '$user_ip', '$date')";
                                                                    if (mysqli_query($con, $sql) && mysqli_query($con, $sql2)) {
                                                                        if (!empty($oldFile) && file_exists($oldFilePath)) {
                                                                            unlink($oldFilePath);
                                                                        }
                                                                        echo "<script>alert('Your document has been removed. You can upload it again.')</script>";
                                                                    } else {
                                                                        echo "<script>alert('Something went wrong.')</script>";
                                                                    }
                                                                    echo "<script>window.open('aww_step3.php','_self')</script>";
                                                                }
                                                                ?>

                                                                <?php if ($row123['divyang'] != 'No' && $row123['divyang'] != '') { ?>
                                                                    <form method="POST" enctype="multipart/form-data" action="">
                                                                        <tr <?php if ($row['divyang_img'] != '') { ?> class="success" <?php } ?>>
                                                                            <td><?php echo $x++ . '.) '; ?>दिव्यांग श्रेणी का प्रमाणपत्र
                                                                                <span style="color:red">*</span>
                                                                            </td>

                                                                            <?php if ($row['divyang_img'] == '') { ?>
                                                                                <td>
                                                                                    <input type="file" accept=".jpg,.jpeg,.png,.pdf,image/jpeg,image/png,application/pdf" name="divyang"
                                                                                        id="divyang" required
                                                                                        class="form-control js-file-validate">
                                                                                    <small>Upload size up to 100KB to 1MB (File Format: jpg, png, pdf)</small>
                                                                                </td>
                                                                                <td>
                                                                                    <center>
                                                                                        <input type="submit" class="btn btn-warning"
                                                                                            value="Upload Document" name="sub_divyang">
                                                                                    </center>
                                                                                </td>

                                                                            <?php } else {
                                                                                $e++; ?>
                                                                                <td>
                                                                                    <?php
                                                                                    $divyang_img = $row['divyang_img'];
                                                                                    $ext = pathinfo($divyang_img, PATHINFO_EXTENSION);
                                                                                    if (in_array(strtolower($ext), ['jpg', 'jpeg', 'png'])) {
                                                                                    ?>
                                                                                        <img src="../assets/aww_doc/<?php echo $row['divyang_img']; ?>"
                                                                                            class="img-responsive img-thumbnail"
                                                                                            style="width:100px; height:100px;">
                                                                                    <?php } else if (strtolower($ext) == 'pdf') { ?>
                                                                                        <a href="../assets/aww_doc/<?php echo $divyang_img; ?>"
                                                                                            target="_blank">
                                                                                            <div class="card" style="width:500px;">
                                                                                                <iframe
                                                                                                    src="../assets/aww_doc/<?php echo $divyang_img; ?>"
                                                                                                    style="width: 100%; height: 100%; border: none;"></iframe>
                                                                                            </div>
                                                                                        </a>
                                                                                    <?php } ?>
                                                                                </td>
                                                                                <td>
                                                                                    <span>Divyang Certificate uploaded successfully <i
                                                                                            class="fa fa-check text-success"></i></span><br>
                                                                                    <a href="aww_step3.php?rem_divyang=<?php echo $form_id; ?>"
                                                                                        class="btn btn-danger btn-sm">
                                                                                        <small>Click here to remove this document</small>
                                                                                    </a>
                                                                                </td>
                                                                            <?php } ?>
                                                                        </tr>
                                                                    </form>
                                                                    <script>
                                                                        appoint_let_val = () => {
                                                                            const fi = document.getElementById('appoint_let');
                                                                            // Check if any file is selected.
                                                                            if (fi.files.length > 0) {
                                                                                for (const i = 0; i <= fi.files.length - 1; i++) {

                                                                                    const fsize = fi.files.item(i).size;
                                                                                    const file = Math.round((fsize / 1024));
                                                                                    // The size of the file.
                                                                                    if (file >= 1024) {
                                                                                        alert(
                                                                                            "File too Big, please select a file less than 1MB");
                                                                                        window.location.replace("aww_step3.php");
                                                                                    } else if (file < 100) {
                                                                                        alert(
                                                                                            "File too small, please select a file greater than 100 kb");
                                                                                        window.location.replace("aww_step3.php");
                                                                                    } else {
                                                                                        document.getElementById('size').innerHTML = '<b>' +
                                                                                            file + '</b> KB';
                                                                                    }
                                                                                }
                                                                            }
                                                                        }
                                                                    </script>
                                                                <?php
                                                                    if (isset($_POST['sub_divyang'])) {

                                                                        $user_ip = $_SERVER['REMOTE_ADDR'];
                                                                        date_default_timezone_set("Asia/Calcutta");
                                                                        $date = date('Y-m-d H:i:s');

                                                                        $originalName = $_FILES["divyang"]["name"];
                                                                        $ext = pathinfo($originalName, PATHINFO_EXTENSION); // safer than explode
                                                                        $divyang = rand(1000, 99999999999) . '.' . strtolower($ext);
                                                                        move_uploaded_file($_FILES["divyang"]["tmp_name"], "../assets/aww_doc/" . $divyang);


                                                                        $sql1 = "update aww_step3 set divyang_img='$divyang', status='Step3' where form_id='$form_id'";
                                                                        $sql2 = "INSERT INTO aww_log ( id, form_id, action, fill_by, user_ip, date ) VALUES(NULL, '$form_id', 'Divyang Image Submit', 'Center', '$user_ip', '$date')";

                                                                        if (mysqli_query($con, $sql1) && mysqli_query($con, $sql2)) {
                                                                            echo "<script>alert('Your! Divyang Certificate is Uploaded Successfully...')</script>";
                                                                            echo "<script>window.open('aww_step3.php','_self')</script>";
                                                                        } else {
                                                                            echo "<script>alert('Something went Wrong... please logout and try again')</script>";
                                                                            echo "<script>window.open('aww_step3.php','_self')</script>";
                                                                        }
                                                                    }
                                                                    if (isset($_GET['rem_divyang'])) {
                                                                        $form_id = $_GET['rem_divyang'];

                                                                        // Fetch old Divyang Certificate file
                                                                        $queryOldDivyang = "SELECT divyang_img FROM aww_step3 WHERE form_id='$form_id'";
                                                                        $resultOldDivyang = mysqli_query($con, $queryOldDivyang);

                                                                        if ($resultOldDivyang && mysqli_num_rows($resultOldDivyang) > 0) {
                                                                            $rowOldDivyang = mysqli_fetch_assoc($resultOldDivyang);
                                                                            $oldFile = $rowOldDivyang['divyang_img'];
                                                                            $oldFilePath = "../assets/aww_doc/" . $oldFile;
                                                                        }
                                                                        $user_ip = $_SERVER['REMOTE_ADDR'];
                                                                        date_default_timezone_set("Asia/Calcutta");
                                                                        $date = date('Y-m-d H:i:s');

                                                                        // Remove Divyang Certificate from DB
                                                                        $sql = "UPDATE aww_step3 SET divyang_img='' WHERE form_id='$form_id'";
                                                                        $sql2 = "INSERT INTO aww_log ( id, form_id, action, fill_by, user_ip, date ) VALUES(NULL, '$form_id', 'Divyang Image Removed', 'Center', '$user_ip', '$date')";
                                                                        if (mysqli_query($con, $sql) && mysqli_query($con, $sql1)) {
                                                                            // Delete file from folder if it exists
                                                                            if (!empty($oldFile) && file_exists($oldFilePath)) {
                                                                                unlink($oldFilePath);
                                                                            }
                                                                            echo "<script>alert('Your Divyang Certificate is removed. You can reupload it now...')</script>";
                                                                            echo "<script>window.open('aww_step3.php','_self')</script>";
                                                                        } else {
                                                                            echo "<script>alert('Something went Wrong...')</script>";
                                                                            echo "<script>window.open('aww_step3.php','_self')</script>";
                                                                        }
                                                                    }
                                                                }
                                                                ?>

                                                                <?php if ($row12['caste_cat'] != 'UN' && $row12['caste_cat'] != '') { ?>
                                                                    <form method="POST" enctype="multipart/form-data" action="">
                                                                        <tr <?php if ($row['caste_img'] != '') { ?> class="success" <?php } ?>>
                                                                            <td><?php echo $x++ . '.) '; ?>जाति प्रमाणपत्र
                                                                                <span style="color:red">*</span>
                                                                            </td>

                                                                            <?php if ($row['caste_img'] == '') { ?>
                                                                                <td>
                                                                                    <input type="file" accept=".jpg,.jpeg,.png,.pdf,image/jpeg,image/png,application/pdf" name="caste" id="caste"
                                                                                        required class="form-control js-file-validate">
                                                                                    <small>Upload size up to 100KB to 1MB (File Format: jpg, png, pdf)</small>
                                                                                </td>
                                                                                <td>
                                                                                    <center>
                                                                                        <input type="submit" class="btn btn-warning"
                                                                                            value="Upload Document" name="sub_caste">
                                                                                    </center>
                                                                                </td>

                                                                            <?php } else {
                                                                                $e++; ?>
                                                                                <td>
                                                                                    <?php
                                                                                    $caste_img = $row['caste_img'];
                                                                                    $ext = pathinfo($caste_img, PATHINFO_EXTENSION);
                                                                                    if (in_array(strtolower($ext), ['jpg', 'jpeg', 'png'])) {
                                                                                    ?>
                                                                                        <img src="../assets/aww_doc/<?php echo $row['caste_img']; ?>"
                                                                                            class="img-responsive img-thumbnail"
                                                                                            style="width:100px; height:100px;">
                                                                                    <?php } else if (strtolower($ext) == 'pdf') { ?>
                                                                                        <a href="../assets/aww_doc/<?php echo $caste_img; ?>"
                                                                                            target="_blank">
                                                                                            <div class="card" style="width:500px;">
                                                                                                <iframe
                                                                                                    src="../assets/aww_doc/<?php echo $caste_img; ?>"
                                                                                                    style="width: 100%; height: 100%; border: none;"></iframe>
                                                                                            </div>
                                                                                        </a>
                                                                                    <?php } ?>
                                                                                </td>
                                                                                <td>
                                                                                    <span>Caste Certificate uploaded successfully <i
                                                                                            class="fa fa-check text-success"></i></span><br>
                                                                                    <a href="aww_step3.php?rem_caste=<?php echo $form_id; ?>"
                                                                                        class="btn btn-danger btn-sm">
                                                                                        <small>Click here to remove this document</small>
                                                                                    </a>
                                                                                </td>
                                                                            <?php } ?>
                                                                        </tr>
                                                                    </form>
                                                                    <script>
                                                                        appoint_let_val = () => {
                                                                            const fi = document.getElementById('appoint_let');
                                                                            // Check if any file is selected.
                                                                            if (fi.files.length > 0) {
                                                                                for (const i = 0; i <= fi.files.length - 1; i++) {

                                                                                    const fsize = fi.files.item(i).size;
                                                                                    const file = Math.round((fsize / 1024));
                                                                                    // The size of the file.
                                                                                    if (file >= 1024) {
                                                                                        alert(
                                                                                            "File too Big, please select a file less than 1MB");
                                                                                        window.location.replace("aww_step3.php");
                                                                                    } else if (file < 100) {
                                                                                        alert(
                                                                                            "File too small, please select a file greater than 100 kb");
                                                                                        window.location.replace("aww_step3.php");
                                                                                    } else {
                                                                                        document.getElementById('size').innerHTML = '<b>' +
                                                                                            file + '</b> KB';
                                                                                    }
                                                                                }
                                                                            }
                                                                        }
                                                                    </script>
                                                                <?php
                                                                    if (isset($_POST['sub_caste'])) {

                                                                        $user_ip = $_SERVER['REMOTE_ADDR'];
                                                                        date_default_timezone_set("Asia/Calcutta");
                                                                        $date = date('Y-m-d H:i:s');

                                                                        $originalName = $_FILES["caste"]["name"];
                                                                        $ext = pathinfo($originalName, PATHINFO_EXTENSION); // safer than explode
                                                                        $caste = rand(1000, 99999999999) . '.' . strtolower($ext);
                                                                        move_uploaded_file($_FILES["caste"]["tmp_name"], "../assets/aww_doc/" . $caste);


                                                                        $sql1 = "update aww_step3 set caste_img='$caste', status='Step3' where form_id='$form_id'";
                                                                        $sql2 = "INSERT INTO aww_log ( id, form_id, action, fill_by, user_ip, date ) VALUES(NULL, '$form_id', 'Caste Image Submit', 'Center', '$user_ip', '$date')";

                                                                        if (mysqli_query($con, $sql1) && mysqli_query($con, $sql2)) {
                                                                            echo "<script>alert('Your! Caste Certificate is Uploaded Successfully...')</script>";
                                                                            echo "<script>window.open('aww_step3.php','_self')</script>";
                                                                        } else {
                                                                            echo "<script>alert('Something went Wrong... please logout and try again')</script>";
                                                                            echo "<script>window.open('aww_step3.php','_self')</script>";
                                                                        }
                                                                    }
                                                                    if (isset($_GET['rem_caste'])) {
                                                                        $form_id = $_GET['rem_caste'];

                                                                        // Fetch old Caste Certificate file
                                                                        $queryOldCaste = "SELECT caste_img FROM aww_step3 WHERE form_id='$form_id'";
                                                                        $resultOldCaste = mysqli_query($con, $queryOldCaste);

                                                                        if ($resultOldCaste && mysqli_num_rows($resultOldCaste) > 0) {
                                                                            $rowOldCaste = mysqli_fetch_assoc($resultOldCaste);
                                                                            $oldFile = $rowOldCaste['caste_img'];
                                                                            $oldFilePath = "../assets/aww_doc/" . $oldFile;
                                                                        }
                                                                        $user_ip = $_SERVER['REMOTE_ADDR'];
                                                                        date_default_timezone_set("Asia/Calcutta");
                                                                        $date = date('Y-m-d H:i:s');
                                                                        // Remove Caste Certificate from DB
                                                                        $sql = "UPDATE aww_step3 SET caste_img='' WHERE form_id='$form_id'";
                                                                        $sql2 = "INSERT INTO aww_log ( id, form_id, action, fill_by, user_ip, date ) VALUES(NULL, '$form_id', 'Caste Image Removed', 'Center', '$user_ip', '$date')";
                                                                        if (mysqli_query($con, $sql) && mysqli_query($con, $sql2)) {
                                                                            // Delete file from folder if it exists
                                                                            if (!empty($oldFile) && file_exists($oldFilePath)) {
                                                                                unlink($oldFilePath);
                                                                            }
                                                                            echo "<script>alert('Your Caste Certificate is removed. You can reupload it now...')</script>";
                                                                            echo "<script>window.open('aww_step3.php','_self')</script>";
                                                                        } else {
                                                                            echo "<script>alert('Something went Wrong...')</script>";
                                                                            echo "<script>window.open('aww_step3.php','_self')</script>";
                                                                        }
                                                                    }
                                                                }
                                                                ?>
                                                                <?php if ($row123['senani'] == 'Yes') { ?>
                                                                    <form method="POST" enctype="multipart/form-data" action="">
                                                                        <tr <?php if ($row['senani_img'] != '') { ?> class="success" <?php } ?>>
                                                                            <td><?php echo $x++ . '.) '; ?>स्वतंत्रता संग्राम सेनानी का
                                                                                प्रमाणपत्र <span style="color:red">*</span></td>

                                                                            <?php if ($row['senani_img'] == '') { ?>
                                                                                <td>
                                                                                    <input type="file" accept=".jpg,.jpeg,.png,.pdf,image/jpeg,image/png,application/pdf" name="senani"
                                                                                        id="senani" required
                                                                                        class="form-control js-file-validate">
                                                                                    <small>Upload size up to 100KB to 1MB (File Format: jpg, png, pdf)</small>
                                                                                </td>
                                                                                <td>
                                                                                    <center>
                                                                                        <input type="submit" class="btn btn-warning"
                                                                                            value="Upload Document" name="sub_senani">
                                                                                    </center>
                                                                                </td>

                                                                            <?php } else {
                                                                                $e++; ?>
                                                                                <td>
                                                                                    <?php
                                                                                    $senani_img = $row['senani_img'];
                                                                                    $ext = pathinfo($senani_img, PATHINFO_EXTENSION);
                                                                                    if (in_array(strtolower($ext), ['jpg', 'jpeg', 'png'])) {
                                                                                    ?>
                                                                                        <img src="../assets/aww_doc/<?php echo $row['senani_img']; ?>"
                                                                                            class="img-responsive img-thumbnail"
                                                                                            style="width:100px; height:100px;">
                                                                                    <?php } else if (strtolower($ext) == 'pdf') { ?>
                                                                                        <a href="../assets/aww_doc/<?php echo $senani_img; ?>"
                                                                                            target="_blank">
                                                                                            <div class="card" style="width:500px;">
                                                                                                <iframe
                                                                                                    src="../assets/aww_doc/<?php echo $senani_img; ?>"
                                                                                                    style="width: 100%; height: 100%; border: none;"></iframe>
                                                                                            </div>
                                                                                        </a>
                                                                                    <?php } ?>
                                                                                </td>
                                                                                <td>
                                                                                    <span>Senani Certificate uploaded successfully <i
                                                                                            class="fa fa-check text-success"></i></span><br>
                                                                                    <a href="aww_step3.php?rem_senani=<?php echo $form_id; ?>"
                                                                                        class="btn btn-danger btn-sm">
                                                                                        <small>Click here to remove this document</small>
                                                                                    </a>
                                                                                </td>
                                                                            <?php } ?>
                                                                        </tr>
                                                                    </form>
                                                                    <script>
                                                                        appoint_let_val = () => {
                                                                            const fi = document.getElementById('appoint_let');
                                                                            // Check if any file is selected.
                                                                            if (fi.files.length > 0) {
                                                                                for (const i = 0; i <= fi.files.length - 1; i++) {

                                                                                    const fsize = fi.files.item(i).size;
                                                                                    const file = Math.round((fsize / 1024));
                                                                                    // The size of the file.
                                                                                    if (file >= 1024) {
                                                                                        alert(
                                                                                            "File too Big, please select a file less than 1MB");
                                                                                        window.location.replace("aww_step3.php");
                                                                                    } else if (file < 100) {
                                                                                        alert(
                                                                                            "File too small, please select a file greater than 100 kb");
                                                                                        window.location.replace("aww_step3.php");
                                                                                    }
                                                                                    if (file >= 1024) {
                                                                                        alert(
                                                                                            "File too Big, please select a file less than 1MB");
                                                                                        window.location.replace("aww_step3.php");
                                                                                    } else if (file < 100) {
                                                                                        alert(
                                                                                            "File too small, please select a file greater than 100 kb");
                                                                                        window.location.replace("aww_step3.php");
                                                                                    } else {
                                                                                        document.getElementById('size').innerHTML = '<b>' +
                                                                                            file + '</b> KB';
                                                                                    }
                                                                                }
                                                                            }
                                                                        }
                                                                    </script>
                                                                <?php
                                                                    if (isset($_POST['sub_senani'])) {

                                                                        $user_ip = $_SERVER['REMOTE_ADDR'];
                                                                        date_default_timezone_set("Asia/Calcutta");
                                                                        $date = date('Y-m-d H:i:s');

                                                                        $originalName = $_FILES["senani"]["name"];
                                                                        $ext = pathinfo($originalName, PATHINFO_EXTENSION); // safer than explode
                                                                        $senani = rand(1000, 99999999999) . '.' . strtolower($ext);
                                                                        move_uploaded_file($_FILES["senani"]["tmp_name"], "../assets/aww_doc/" . $senani);


                                                                        $sql1 = "update aww_step3 set senani_img='$senani', status='Step3' where form_id='$form_id'";
                                                                        $sql2 = "INSERT INTO aww_log ( id, form_id, action, fill_by, user_ip, date ) VALUES(NULL, '$form_id', 'Senani Image Submit', 'Center', '$user_ip', '$date')";

                                                                        if (mysqli_query($con, $sql1) && mysqli_query($con, $sql2)) {
                                                                            echo "<script>alert('Your! Senani Certificate is Uploaded Successfully...')</script>";
                                                                            echo "<script>window.open('aww_step3.php','_self')</script>";
                                                                        } else {
                                                                            echo "<script>alert('Something went Wrong... please logout and try again')</script>";
                                                                            echo "<script>window.open('aww_step3.php','_self')</script>";
                                                                        }
                                                                    }
                                                                    if (isset($_GET['rem_senani'])) {
                                                                        $form_id = $_GET['rem_senani'];

                                                                        // Fetch old Senani Certificate file
                                                                        $queryOldSenani = "SELECT senani_img FROM aww_step3 WHERE form_id='$form_id'";
                                                                        $resultOldSenani = mysqli_query($con, $queryOldSenani);

                                                                        if ($resultOldSenani && mysqli_num_rows($resultOldSenani) > 0) {
                                                                            $rowOldSenani = mysqli_fetch_assoc($resultOldSenani);
                                                                            $oldFile = $rowOldSenani['senani_img'];
                                                                            $oldFilePath = "../assets/aww_doc/" . $oldFile;
                                                                        }
                                                                        $user_ip = $_SERVER['REMOTE_ADDR'];
                                                                        date_default_timezone_set("Asia/Calcutta");
                                                                        $date = date('Y-m-d H:i:s');

                                                                        // Remove Senani Certificate from DB
                                                                        $sql = "UPDATE aww_step3 SET senani_img='' WHERE form_id='$form_id'";
                                                                        $sql2 = "INSERT INTO aww_log ( id, form_id, action, fill_by, user_ip, date ) VALUES(NULL, '$form_id', 'Senani Image Removed', 'Center', '$user_ip', '$date')";
                                                                        if (mysqli_query($con, $sql) && mysqli_query($con, $sql2)) {
                                                                            // Delete file from folder if it exists
                                                                            if (!empty($oldFile) && file_exists($oldFilePath)) {
                                                                                unlink($oldFilePath);
                                                                            }
                                                                            echo "<script>alert('Your Senani Certificate is removed. You can reupload it now...')</script>";
                                                                            echo "<script>window.open('aww_step3.php','_self')</script>";
                                                                        } else {
                                                                            echo "<script>alert('Something went Wrong...')</script>";
                                                                            echo "<script>window.open('aww_step3.php','_self')</script>";
                                                                        }
                                                                    }
                                                                }
                                                                ?>
                                                                <?php if ($row123['andolan'] == 'Yes') { ?>
                                                                    <form method="POST" enctype="multipart/form-data" action="">
                                                                        <tr <?php if ($row['andolan_img'] != '') { ?> class="success" <?php } ?>>
                                                                            <td><?php echo $x++ . '.) '; ?>उत्तराखंड राज्य आंदोलनकारी <span
                                                                                    style="color:red">*</span></td>

                                                                            <?php if ($row['andolan_img'] == '') { ?>
                                                                                <td>
                                                                                    <input type="file" accept=".jpg,.jpeg,.png,.pdf,image/jpeg,image/png,application/pdf" name="andolan"
                                                                                        id="andolan" required
                                                                                        class="form-control js-file-validate">
                                                                                    <small>Upload size up to 100KB to 1MB (File Format: jpg, png, pdf)</small>
                                                                                </td>
                                                                                <td>
                                                                                    <center>
                                                                                        <input type="submit" class="btn btn-warning"
                                                                                            value="Upload Document" name="sub_andolan">
                                                                                    </center>
                                                                                </td>

                                                                            <?php } else {
                                                                                $e++; ?>
                                                                                <td>
                                                                                    <?php
                                                                                    $andolan_img = $row['andolan_img'];
                                                                                    $ext = pathinfo($andolan_img, PATHINFO_EXTENSION);
                                                                                    if (in_array(strtolower($ext), ['jpg', 'jpeg', 'png'])) {
                                                                                    ?>
                                                                                        <img src="../assets/aww_doc/<?php echo $row['andolan_img']; ?>"
                                                                                            class="img-responsive img-thumbnail"
                                                                                            style="width:100px; height:100px;">
                                                                                    <?php } else if (strtolower($ext) == 'pdf') { ?>
                                                                                        <a href="../assets/aww_doc/<?php echo $andolan_img; ?>"
                                                                                            target="_blank">
                                                                                            <div class="card" style="width:500px;">
                                                                                                <iframe
                                                                                                    src="../assets/aww_doc/<?php echo $andolan_img; ?>"
                                                                                                    style="width: 100%; height: 100%; border: none;"></iframe>
                                                                                            </div>
                                                                                        </a>
                                                                                    <?php } ?>
                                                                                </td>
                                                                                <td>
                                                                                    <span>Andolan Certificate uploaded successfully <i
                                                                                            class="fa fa-check text-success"></i></span><br>
                                                                                    <a href="aww_step3.php?rem_andolan=<?php echo $form_id; ?>"
                                                                                        class="btn btn-danger btn-sm">
                                                                                        <small>Click here to remove this document</small>
                                                                                    </a>
                                                                                </td>
                                                                            <?php } ?>
                                                                        </tr>
                                                                    </form>
                                                                    <script>
                                                                        appoint_let_val = () => {
                                                                            const fi = document.getElementById('appoint_let');
                                                                            // Check if any file is selected.
                                                                            if (fi.files.length > 0) {
                                                                                for (const i = 0; i <= fi.files.length - 1; i++) {

                                                                                    const fsize = fi.files.item(i).size;
                                                                                    const file = Math.round((fsize / 1024));
                                                                                    // The size of the file.
                                                                                    if (file >= 1024) {
                                                                                        alert(
                                                                                            "File too Big, please select a file less than 1MB");
                                                                                        window.location.replace("aww_step3.php");
                                                                                    } else if (file < 100) {
                                                                                        alert(
                                                                                            "File too small, please select a file greater than 100 kb");
                                                                                        window.location.replace("aww_step3.php");
                                                                                    } else {
                                                                                        document.getElementById('size').innerHTML = '<b>' +
                                                                                            file + '</b> KB';
                                                                                    }
                                                                                }
                                                                            }
                                                                        }
                                                                    </script>
                                                                <?php
                                                                    if (isset($_POST['sub_andolan'])) {

                                                                        $user_ip = $_SERVER['REMOTE_ADDR'];
                                                                        date_default_timezone_set("Asia/Calcutta");
                                                                        $date = date('Y-m-d H:i:s');

                                                                        $originalName = $_FILES["andolan"]["name"];
                                                                        $ext = pathinfo($originalName, PATHINFO_EXTENSION); // safer than explode
                                                                        $andolan = rand(1000, 99999999999) . '.' . strtolower($ext);
                                                                        move_uploaded_file($_FILES["andolan"]["tmp_name"], "../assets/aww_doc/" . $andolan);


                                                                        $sql1 = "update aww_step3 set andolan_img='$andolan', status='Step3' where form_id='$form_id'";
                                                                        $sql2 = "INSERT INTO aww_log ( id, form_id, action, fill_by, user_ip, date ) VALUES(NULL, '$form_id', 'Andolan Image Submit', 'Center', '$user_ip', '$date')";

                                                                        if (mysqli_query($con, $sql1) && mysqli_query($con, $sql2)) {
                                                                            echo "<script>alert('Your! Andolan Certificate is Uploaded Successfully...')</script>";
                                                                            echo "<script>window.open('aww_step3.php','_self')</script>";
                                                                        } else {
                                                                            echo "<script>alert('Something went Wrong... please logout and try again')</script>";
                                                                            echo "<script>window.open('aww_step3.php','_self')</script>";
                                                                        }
                                                                    }
                                                                    if (isset($_GET['rem_andolan'])) {
                                                                        $form_id = $_GET['rem_andolan'];

                                                                        // Fetch old Andolan Certificate file
                                                                        $queryOldAndolan = "SELECT andolan_img FROM aww_step3 WHERE form_id='$form_id'";
                                                                        $resultOldAndolan = mysqli_query($con, $queryOldAndolan);

                                                                        if ($resultOldAndolan && mysqli_num_rows($resultOldAndolan) > 0) {
                                                                            $rowOldAndolan = mysqli_fetch_assoc($resultOldAndolan);
                                                                            $oldFile = $rowOldAndolan['andolan_img'];
                                                                            $oldFilePath = "../assets/aww_doc/" . $oldFile;
                                                                        }
                                                                        $user_ip = $_SERVER['REMOTE_ADDR'];
                                                                        date_default_timezone_set("Asia/Calcutta");
                                                                        $date = date('Y-m-d H:i:s');
                                                                        // Remove Andolan Certificate from DB
                                                                        $sql = "UPDATE aww_step3 SET andolan_img='' WHERE form_id='$form_id'";
                                                                        $sql2 = "INSERT INTO aww_log ( id, form_id, action, fill_by, user_ip, date ) VALUES(NULL, '$form_id', 'Andolan Image Removed', 'Center', '$user_ip', '$date')";
                                                                        if (mysqli_query($con, $sql) && mysqli_query($con, $sql2)) {
                                                                            // Delete file from folder if it exists
                                                                            if (!empty($oldFile) && file_exists($oldFilePath)) {
                                                                                unlink($oldFilePath);
                                                                            }
                                                                            echo "<script>alert('Your Andolan Certificate is removed. You can reupload it now...')</script>";
                                                                            echo "<script>window.open('aww_step3.php','_self')</script>";
                                                                        } else {
                                                                            echo "<script>alert('Something went Wrong...')</script>";
                                                                            echo "<script>window.open('aww_step3.php','_self')</script>";
                                                                        }
                                                                    }
                                                                }
                                                                ?>
                                                                <?php if ($row123['state_award'] == 'Yes') { ?>
                                                                    <form method="POST" enctype="multipart/form-data" action="">
                                                                        <tr <?php if ($row['state_award_img'] != '') { ?> class="success"
                                                                            <?php } ?>>
                                                                            <td><?php echo $x++ . '.) '; ?>राज्य आंगनवाड़ी पुरस्कार <span
                                                                                    style="color:red">*</span></td>

                                                                            <?php if ($row['state_award_img'] == '') { ?>
                                                                                <td>
                                                                                    <input type="file" accept=".jpg,.jpeg,.png,.pdf,image/jpeg,image/png,application/pdf" name="state_award"
                                                                                        id="state_award" required
                                                                                        class="form-control js-file-validate">
                                                                                    <small>Upload size up to 100KB to 1MB (File Format: jpg, png, pdf)</small>
                                                                                </td>
                                                                                <td>
                                                                                    <center>
                                                                                        <input type="submit" class="btn btn-warning"
                                                                                            value="Upload Document" name="sub_state_award">
                                                                                    </center>
                                                                                </td>

                                                                            <?php } else {
                                                                                $e++; ?>
                                                                                <td>
                                                                                    <?php
                                                                                    $state_award_img = $row['state_award_img'];
                                                                                    $ext = pathinfo($state_award_img, PATHINFO_EXTENSION);
                                                                                    if (in_array(strtolower($ext), ['jpg', 'jpeg', 'png'])) {
                                                                                    ?>
                                                                                        <img src="../assets/aww_doc/<?php echo $row['state_award_img']; ?>"
                                                                                            class="img-responsive img-thumbnail"
                                                                                            style="width:100px; height:100px;">
                                                                                    <?php } else if (strtolower($ext) == 'pdf') { ?>
                                                                                        <a href="../assets/aww_doc/<?php echo $state_award_img; ?>"
                                                                                            target="_blank">
                                                                                            <div class="card" style="width:500px;">
                                                                                                <iframe
                                                                                                    src="../assets/aww_doc/<?php echo $state_award_img; ?>"
                                                                                                    style="width: 100%; height: 100%; border: none;"></iframe>
                                                                                            </div>
                                                                                        </a>
                                                                                    <?php } ?>
                                                                                </td>
                                                                                <td>
                                                                                    <span>State Award Document uploaded successfully <i
                                                                                            class="fa fa-check text-success"></i></span><br>
                                                                                    <a href="aww_step3.php?rem_state_award=<?php echo $form_id; ?>"
                                                                                        class="btn btn-danger btn-sm">
                                                                                        <small>Click here to remove this document</small>
                                                                                    </a>
                                                                                </td>
                                                                            <?php } ?>
                                                                        </tr>
                                                                    </form>
                                                                    <script>
                                                                        appoint_let_val = () => {
                                                                            const fi = document.getElementById('appoint_let');
                                                                            // Check if any file is selected.
                                                                            if (fi.files.length > 0) {
                                                                                for (const i = 0; i <= fi.files.length - 1; i++) {

                                                                                    const fsize = fi.files.item(i).size;
                                                                                    const file = Math.round((fsize / 1024));
                                                                                    // The size of the file.
                                                                                    if (file >= 1024) {
                                                                                        alert(
                                                                                            "File too Big, please select a file less than 1MB");
                                                                                        window.location.replace("aww_step3.php");
                                                                                    } else if (file < 100) {
                                                                                        alert(
                                                                                            "File too small, please select a file greater than 100 kb");
                                                                                        window.location.replace("aww_step3.php");
                                                                                    } else {
                                                                                        document.getElementById('size').innerHTML = '<b>' +
                                                                                            file + '</b> KB';
                                                                                    }
                                                                                }
                                                                            }
                                                                        }
                                                                    </script>
                                                                <?php
                                                                    if (isset($_POST['sub_state_award'])) {

                                                                        $user_ip = $_SERVER['REMOTE_ADDR'];
                                                                        date_default_timezone_set("Asia/Calcutta");
                                                                        $date = date('Y-m-d H:i:s');

                                                                        $originalName = $_FILES["state_award"]["name"];
                                                                        $ext = pathinfo($originalName, PATHINFO_EXTENSION); // safer than explode
                                                                        $state_award = rand(1000, 99999999999) . '.' . strtolower($ext);
                                                                        move_uploaded_file($_FILES["state_award"]["tmp_name"], "../assets/aww_doc/" . $state_award);


                                                                        $sql1 = "update aww_step3 set state_award_img='$state_award', status='Step3' where form_id='$form_id'";
                                                                        $sql2 = "INSERT INTO aww_log ( id, form_id, action, fill_by, user_ip, date ) VALUES(NULL, '$form_id', 'State Award Image Submit', 'Center', '$user_ip', '$date')";

                                                                        if (mysqli_query($con, $sql1) && mysqli_query($con, $sql2)) {
                                                                            echo "<script>alert('Your! State Award Document is Uploaded Successfully...')</script>";
                                                                            echo "<script>window.open('aww_step3.php','_self')</script>";
                                                                        } else {
                                                                            echo "<script>alert('Something went Wrong... please logout and try again')</script>";
                                                                            echo "<script>window.open('aww_step3.php','_self')</script>";
                                                                        }
                                                                    }
                                                                    if (isset($_GET['rem_state_award'])) {
                                                                        $form_id = $_GET['rem_state_award'];

                                                                        // Fetch old State Award file
                                                                        $queryOldStateAward = "SELECT state_award_img FROM aww_step3 WHERE form_id='$form_id'";
                                                                        $resultOldStateAward = mysqli_query($con, $queryOldStateAward);

                                                                        if ($resultOldStateAward && mysqli_num_rows($resultOldStateAward) > 0) {
                                                                            $rowOldStateAward = mysqli_fetch_assoc($resultOldStateAward);
                                                                            $oldFile = $rowOldStateAward['state_award_img'];
                                                                            $oldFilePath = "../assets/aww_doc/" . $oldFile;
                                                                        }
                                                                        $user_ip = $_SERVER['REMOTE_ADDR'];
                                                                        date_default_timezone_set("Asia/Calcutta");
                                                                        $date = date('Y-m-d H:i:s');
                                                                        // Remove State Award file from DB
                                                                        $sql = "UPDATE aww_step3 SET state_award_img='' WHERE form_id='$form_id'";
                                                                        $sql2 = "INSERT INTO aww_log ( id, form_id, action, fill_by, user_ip, date ) VALUES(NULL, '$form_id', 'State Award Image Removed', 'Center', '$user_ip', '$date')";
                                                                        if (mysqli_query($con, $sql) && mysqli_query($con, $sql2)) {
                                                                            // Delete file from folder if it exists
                                                                            if (!empty($oldFile) && file_exists($oldFilePath)) {
                                                                                unlink($oldFilePath);
                                                                            }
                                                                            echo "<script>alert('Your State Award Document is removed. You can reupload it now...')</script>";
                                                                            echo "<script>window.open('aww_step3.php','_self')</script>";
                                                                        } else {
                                                                            echo "<script>alert('Something went Wrong...')</script>";
                                                                            echo "<script>window.open('aww_step3.php','_self')</script>";
                                                                        }
                                                                    }
                                                                }
                                                                ?>
                                                                <?php if ($row123['national_award'] == 'Yes') { ?>
                                                                    <form method="POST" enctype="multipart/form-data" action="">
                                                                        <tr <?php if ($row['national_award_img'] != '') { ?> class="success"
                                                                            <?php } ?>>
                                                                            <td><?php echo $x++ . '.) '; ?>राष्ट्रीय आंगनवाड़ी पुरस्कार
                                                                                <span style="color:red">*</span>
                                                                            </td>

                                                                            <?php if ($row['national_award_img'] == '') { ?>
                                                                                <td>
                                                                                    <input type="file" accept=".jpg,.jpeg,.png,.pdf,image/jpeg,image/png,application/pdf" name="national_award"
                                                                                        id="national_award"
                                                                                        required class="form-control js-file-validate">
                                                                                    <small>Upload size up to 100KB to 1MB (File Format: jpg, png, pdf)</small>
                                                                                </td>
                                                                                <td>
                                                                                    <center>
                                                                                        <input type="submit" class="btn btn-warning"
                                                                                            value="Upload Document" name="sub_national_award">
                                                                                    </center>
                                                                                </td>

                                                                            <?php } else {
                                                                                $e++; ?>
                                                                                <td>
                                                                                    <?php
                                                                                    $national_award_img = $row['national_award_img'];
                                                                                    $ext = pathinfo($national_award_img, PATHINFO_EXTENSION);
                                                                                    if (in_array(strtolower($ext), ['jpg', 'jpeg', 'png'])) {
                                                                                    ?>
                                                                                        <img src="../assets/aww_doc/<?php echo $row['national_award_img']; ?>"
                                                                                            class="img-responsive img-thumbnail"
                                                                                            style="width:100px; height:100px;">
                                                                                    <?php } else if (strtolower($ext) == 'pdf') { ?>
                                                                                        <a href="../assets/aww_doc/<?php echo $national_award_img; ?>"
                                                                                            target="_blank">
                                                                                            <div class="card" style="width:500px;">
                                                                                                <iframe
                                                                                                    src="../assets/aww_doc/<?php echo $national_award_img; ?>"
                                                                                                    style="width: 100%; height: 100%; border: none;"></iframe>
                                                                                            </div>
                                                                                        </a>
                                                                                    <?php } ?>
                                                                                </td>
                                                                                <td>
                                                                                    <span>National Award Document uploaded successfully <i
                                                                                            class="fa fa-check text-success"></i></span><br>
                                                                                    <a href="aww_step3.php?rem_national_award=<?php echo $form_id; ?>"
                                                                                        class="btn btn-danger btn-sm">
                                                                                        <small>Click here to remove this document</small>
                                                                                    </a>
                                                                                </td>
                                                                            <?php } ?>
                                                                        </tr>
                                                                    </form>
                                                                    <script>
                                                                        appoint_let_val = () => {
                                                                            const fi = document.getElementById('appoint_let');
                                                                            // Check if any file is selected.
                                                                            if (fi.files.length > 0) {
                                                                                for (const i = 0; i <= fi.files.length - 1; i++) {

                                                                                    const fsize = fi.files.item(i).size;
                                                                                    const file = Math.round((fsize / 1024));
                                                                                    // The size of the file.
                                                                                    if (file >= 1024) {
                                                                                        alert(
                                                                                            "File too Big, please select a file less than 1MB");
                                                                                        window.location.replace("aww_step3.php");
                                                                                    } else if (file < 100) {
                                                                                        alert(
                                                                                            "File too small, please select a file greater than 100 kb");
                                                                                        window.location.replace("aww_step3.php");
                                                                                    } else {
                                                                                        document.getElementById('size').innerHTML = '<b>' +
                                                                                            file + '</b> KB';
                                                                                    }
                                                                                }
                                                                            }
                                                                        }
                                                                    </script>
                                                                <?php
                                                                    if (isset($_POST['sub_national_award'])) {

                                                                        $user_ip = $_SERVER['REMOTE_ADDR'];
                                                                        date_default_timezone_set("Asia/Calcutta");
                                                                        $date = date('Y-m-d H:i:s');

                                                                        $originalName = $_FILES["national_award"]["name"];
                                                                        $ext = pathinfo($originalName, PATHINFO_EXTENSION); // safer than explode
                                                                        $national_award = rand(1000, 99999999999) . '.' . strtolower($ext);
                                                                        move_uploaded_file($_FILES["national_award"]["tmp_name"], "../assets/aww_doc/" . $national_award);


                                                                        $sql1 = "update aww_step3 set national_award_img='$national_award', status='Step3' where form_id='$form_id'";
                                                                        $sql2 = "INSERT INTO aww_log ( id, form_id, action, fill_by, user_ip, date ) VALUES(NULL, '$form_id', 'National Award Image Submit', 'Center', '$user_ip', '$date')";

                                                                        if (mysqli_query($con, $sql1) && mysqli_query($con, $sql2)) {
                                                                            echo "<script>alert('Your! National Award Document is Uploaded Successfully...')</script>";
                                                                            echo "<script>window.open('aww_step3.php','_self')</script>";
                                                                        } else {
                                                                            echo "<script>alert('Something went Wrong... please logout and try again')</script>";
                                                                            echo "<script>window.open('aww_step3.php','_self')</script>";
                                                                        }
                                                                    }
                                                                    if (isset($_GET['rem_national_award'])) {
                                                                        $form_id = $_GET['rem_national_award'];

                                                                        // Fetch old National Award file
                                                                        $queryOldNationalAward = "SELECT national_award_img FROM aww_step3 WHERE form_id='$form_id'";
                                                                        $resultOldNationalAward = mysqli_query($con, $queryOldNationalAward);

                                                                        if ($resultOldNationalAward && mysqli_num_rows($resultOldNationalAward) > 0) {
                                                                            $rowOldNationalAward = mysqli_fetch_assoc($resultOldNationalAward);
                                                                            $oldFile = $rowOldNationalAward['national_award_img'];
                                                                            $oldFilePath = "../assets/aww_doc/" . $oldFile;
                                                                        }
                                                                        $user_ip = $_SERVER['REMOTE_ADDR'];
                                                                        date_default_timezone_set("Asia/Calcutta");
                                                                        $date = date('Y-m-d H:i:s');
                                                                        // Remove National Award file from DB
                                                                        $sql = "UPDATE aww_step3 SET national_award_img='' WHERE form_id='$form_id'";
                                                                        $sql2 = "INSERT INTO aww_log ( id, form_id, action, fill_by, user_ip, date ) VALUES(NULL, '$form_id', 'National Award Image Removed', 'Center', '$user_ip', '$date')";
                                                                        if (mysqli_query($con, $sql) && mysqli_query($con, $sql2)) {
                                                                            // Delete file from folder if it exists
                                                                            if (!empty($oldFile) && file_exists($oldFilePath)) {
                                                                                unlink($oldFilePath);
                                                                            }
                                                                            echo "<script>alert('Your National Award Document is removed. You can reupload it now...')</script>";
                                                                            echo "<script>window.open('aww_step3.php','_self')</script>";
                                                                        } else {
                                                                            echo "<script>alert('Something went Wrong...')</script>";
                                                                            echo "<script>window.open('aww_step3.php','_self')</script>";
                                                                        }
                                                                    }
                                                                }
                                                                ?>

                                                                <form method="POST" enctype="multipart/form-data" action="">
                                                                    <tr style="display:none;" <?php if ($row['workexp_img'] != '') { ?>
                                                                        class="success" <?php } ?>>
                                                                        <td><?php echo $x . '.) '; ?>अनुभव प्रमाण पत्र</td>

                                                                        <?php if ($row['workexp_img'] == '') { ?>
                                                                            <td>
                                                                                <input type="file" accept=".jpg,.jpeg,.png,.pdf,image/jpeg,image/png,application/pdf" name="work_exp"
                                                                                    id="work_exp"
                                                                                    class="form-control js-file-validate">
                                                                                <small>Upload size up to 100KB to 1MB (File Format: jpg, png, pdf)</small>
                                                                            </td>
                                                                            <td>
                                                                                <center>
                                                                                    <input type="submit" class="btn btn-warning"
                                                                                        value="Upload Document" name="sub_work_exp">
                                                                                </center>
                                                                            </td>

                                                                        <?php } else {
                                                                            $e++; ?>
                                                                            <td>
                                                                                <?php
                                                                                $workexp_img = $row['workexp_img'];
                                                                                $ext = pathinfo($workexp_img, PATHINFO_EXTENSION);
                                                                                if (in_array(strtolower($ext), ['jpg', 'jpeg', 'png'])) {
                                                                                ?>
                                                                                    <img src="../assets/aww_doc/<?php echo $row['workexp_img']; ?>"
                                                                                        class="img-responsive img-thumbnail"
                                                                                        style="width:100px; height:100px;">
                                                                                <?php } else if (strtolower($ext) == 'pdf') { ?>
                                                                                    <a href="../assets/aww_doc/<?php echo $workexp_img; ?>"
                                                                                        target="_blank">
                                                                                        <div class="card" style="width:500px;">
                                                                                            <iframe
                                                                                                src="../assets/aww_doc/<?php echo $workexp_img; ?>"
                                                                                                style="width: 100%; height: 100%; border: none;"></iframe>
                                                                                        </div>
                                                                                    </a>
                                                                                <?php } ?>
                                                                            </td>
                                                                            <td>
                                                                                <span>Work Experience Certificate uploaded successfully <i
                                                                                        class="fa fa-check text-success"></i></span><br>
                                                                                <a href="aww_step3.php?rem_work_exp=<?php echo $form_id; ?>"
                                                                                    class="btn btn-danger btn-sm">
                                                                                    <small>Click here to remove this document</small>
                                                                                </a>
                                                                            </td>
                                                                        <?php } ?>
                                                                    </tr>
                                                                </form>
                                                                <script>
                                                                    work_exp_val = () => {
                                                                        const fi = document.getElementById('work_exp');
                                                                        // Check if any file is selected.
                                                                        if (fi.files.length > 0) {
                                                                            for (const i = 0; i <= fi.files.length - 1; i++) {

                                                                                const fsize = fi.files.item(i).size;
                                                                                const file = Math.round((fsize / 1024));
                                                                                // The size of the file.
                                                                                if (file >= 1024) {
                                                                                    alert(
                                                                                        "File too Big, please select a file less than 1MB");
                                                                                    window.location.replace("aww_step3.php");
                                                                                } else if (file < 100) {
                                                                                    alert(
                                                                                        "File too small, please select a file greater than 100 kb");
                                                                                    window.location.replace("aww_step3.php");
                                                                                } else {
                                                                                    document.getElementById('size').innerHTML = '<b>' +
                                                                                        file + '</b> KB';
                                                                                }
                                                                            }
                                                                        }
                                                                    }
                                                                </script>
                                                                <?php
                                                                if (isset($_POST['sub_work_exp'])) {

                                                                    $user_ip = $_SERVER['REMOTE_ADDR'];
                                                                    date_default_timezone_set("Asia/Calcutta");
                                                                    $date = date('Y-m-d H:i:s');

                                                                    $originalName = $_FILES["work_exp"]["name"];
                                                                    $ext = pathinfo($originalName, PATHINFO_EXTENSION); // safer than explode
                                                                    $work_exp = rand(1000, 99999999999) . '.' . strtolower($ext);
                                                                    move_uploaded_file($_FILES["work_exp"]["tmp_name"], "../assets/aww_doc/" . $work_exp);


                                                                    $sql1 = "update aww_step3 set workexp_img='$work_exp', status='Step3' where form_id='$form_id'";
                                                                    $sql2 = "INSERT INTO aww_log ( id, form_id, action, fill_by, user_ip, date ) VALUES(NULL, '$form_id', 'Experience Image Submit', 'Center', '$user_ip', '$date')";

                                                                    if (mysqli_query($con, $sql1) && mysqli_query($con, $sql2)) {
                                                                        echo "<script>alert('Your! Work Experience Certificate is Uploaded Successfully...')</script>";
                                                                        echo "<script>window.open('aww_step3.php','_self')</script>";
                                                                    } else {
                                                                        echo "<script>alert('Something went Wrong... please logout and try again')</script>";
                                                                        echo "<script>window.open('aww_step3.php','_self')</script>";
                                                                    }
                                                                }
                                                                if (isset($_GET['rem_work_exp'])) {
                                                                    $form_id = $_GET['rem_work_exp'];

                                                                    // Fetch old Work Experience file
                                                                    $queryOldWorkExp = "SELECT workexp_img FROM aww_step3 WHERE form_id='$form_id'";
                                                                    $resultOldWorkExp = mysqli_query($con, $queryOldWorkExp);

                                                                    if ($resultOldWorkExp && mysqli_num_rows($resultOldWorkExp) > 0) {
                                                                        $rowOldWorkExp = mysqli_fetch_assoc($resultOldWorkExp);
                                                                        $oldFile = $rowOldWorkExp['workexp_img'];
                                                                        $oldFilePath = "../assets/aww_doc/" . $oldFile;
                                                                    }
                                                                    $user_ip = $_SERVER['REMOTE_ADDR'];
                                                                    date_default_timezone_set("Asia/Calcutta");
                                                                    $date = date('Y-m-d H:i:s');
                                                                    // Remove Work Experience file from DB
                                                                    $sql = "UPDATE aww_step3 SET workexp_img='' WHERE form_id='$form_id'";
                                                                    $sql2 = "INSERT INTO aww_log ( id, form_id, action, fill_by, user_ip, date ) VALUES(NULL, '$form_id', 'Experience Image Removed', 'Center', '$user_ip', '$date')";
                                                                    if (mysqli_query($con, $sql) && mysqli_query($con, $sql2)) {
                                                                        // Delete file from folder if it exists
                                                                        if (!empty($oldFile) && file_exists($oldFilePath)) {
                                                                            unlink($oldFilePath);
                                                                        }
                                                                        echo "<script>alert('Your Work Experience Document is removed. You can reupload it now...')</script>";
                                                                        echo "<script>window.open('aww_step3.php','_self')</script>";
                                                                    } else {
                                                                        echo "<script>alert('Something went Wrong...')</script>";
                                                                        echo "<script>window.open('aww_step3.php','_self')</script>";
                                                                    }
                                                                }
                                                                ?>

                                                                <form method="POST" enctype="multipart/form-data" action="">
                                                                    <tr <?php if ($row['appoint_img'] != '') { ?> class="success" <?php } ?>>
                                                                        <td><?php echo $x++ . '.) '; ?>नियुक्ति पत्र <span
                                                                                style="color:red">*</span></td>

                                                                        <?php if ($row['appoint_img'] == '') { ?>
                                                                            <td>
                                                                                <input type="file" accept=".jpg,.jpeg,.png,.pdf,image/jpeg,image/png,application/pdf" name="appoint_let"
                                                                                    id="appoint_let" required
                                                                                    class="form-control js-file-validate">
                                                                                <small>Upload size up to 100KB to 1MB (File Format: jpg, png, pdf)</small>
                                                                            </td>
                                                                            <td>
                                                                                <center>
                                                                                    <input type="submit" class="btn btn-warning"
                                                                                        value="Upload Document" name="sub_appoint_let">
                                                                                </center>
                                                                            </td>

                                                                        <?php } else {
                                                                            $e++; ?>
                                                                            <td>
                                                                                <?php
                                                                                $appoint_img = $row['appoint_img'];
                                                                                $ext = pathinfo($appoint_img, PATHINFO_EXTENSION);
                                                                                if (in_array(strtolower($ext), ['jpg', 'jpeg', 'png'])) {
                                                                                ?>
                                                                                    <img src="../assets/aww_doc/<?php echo $row['appoint_img']; ?>"
                                                                                        class="img-responsive img-thumbnail"
                                                                                        style="width:100px; height:100px;">
                                                                                <?php } else if (strtolower($ext) == 'pdf') { ?>
                                                                                    <a href="../assets/aww_doc/<?php echo $appoint_img; ?>"
                                                                                        target="_blank">
                                                                                        <div class="card" style="width:500px;">
                                                                                            <iframe
                                                                                                src="../assets/aww_doc/<?php echo $appoint_img; ?>"
                                                                                                style="width: 100%; height: 100%; border: none;"></iframe>
                                                                                        </div>
                                                                                    </a>
                                                                                <?php } ?>
                                                                            </td>
                                                                            <td>
                                                                                <span>Appointment Letter uploaded successfully <i
                                                                                        class="fa fa-check text-success"></i></span><br>
                                                                                <a href="aww_step3.php?rem_appoint_let=<?php echo $form_id; ?>"
                                                                                    class="btn btn-danger btn-sm">
                                                                                    <small>Click here to remove this document</small>
                                                                                </a>
                                                                            </td>
                                                                        <?php } ?>
                                                                    </tr>
                                                                </form>
                                                                <script>
                                                                    appoint_let_val = () => {
                                                                        const fi = document.getElementById('appoint_let');
                                                                        // Check if any file is selected.
                                                                        if (fi.files.length > 0) {
                                                                            for (const i = 0; i <= fi.files.length - 1; i++) {

                                                                                const fsize = fi.files.item(i).size;
                                                                                const file = Math.round((fsize / 1024));
                                                                                // The size of the file.
                                                                                if (file >= 1024) {
                                                                                    alert(
                                                                                        "File too Big, please select a file less than 1MB");
                                                                                    window.location.replace("aww_step3.php");
                                                                                } else if (file < 100) {
                                                                                    alert(
                                                                                        "File too small, please select a file greater than 100 kb");
                                                                                    window.location.replace("aww_step3.php");
                                                                                } else {
                                                                                    document.getElementById('size').innerHTML = '<b>' +
                                                                                        file + '</b> KB';
                                                                                }
                                                                            }
                                                                        }
                                                                    }
                                                                </script>
                                                                <?php
                                                                if (isset($_POST['sub_appoint_let'])) {

                                                                    $user_ip = $_SERVER['REMOTE_ADDR'];
                                                                    date_default_timezone_set("Asia/Calcutta");
                                                                    $date = date('Y-m-d H:i:s');

                                                                    $originalName = $_FILES["appoint_let"]["name"];
                                                                    $ext = pathinfo($originalName, PATHINFO_EXTENSION); // safer than explode
                                                                    $appoint_let = rand(1000, 99999999999) . '.' . strtolower($ext);
                                                                    move_uploaded_file($_FILES["appoint_let"]["tmp_name"], "../assets/aww_doc/" . $appoint_let);


                                                                    $sql1 = "update aww_step3 set appoint_img='$appoint_let', status='Step3' where form_id='$form_id'";
                                                                    $sql2 = "INSERT INTO aww_log ( id, form_id, action, fill_by, user_ip, date ) VALUES(NULL, '$form_id', 'Appointment Image Submit', 'Center', '$user_ip', '$date')";

                                                                    if (mysqli_query($con, $sql1) && mysqli_query($con, $sql2)) {
                                                                        echo "<script>alert('Your! Appointmnet Letter is Uploaded Successfully...')</script>";
                                                                        echo "<script>window.open('aww_step3.php','_self')</script>";
                                                                    } else {
                                                                        echo "<script>alert('Something went Wrong... please logout and try again')</script>";
                                                                        echo "<script>window.open('aww_step3.php','_self')</script>";
                                                                    }
                                                                }
                                                                if (isset($_GET['rem_appoint_let'])) {
                                                                    $form_id = $_GET['rem_appoint_let'];

                                                                    // Fetch old Appointment Letter file
                                                                    $queryOldAppoint = "SELECT appoint_img FROM aww_step3 WHERE form_id='$form_id'";
                                                                    $resultOldAppoint = mysqli_query($con, $queryOldAppoint);

                                                                    if ($resultOldAppoint && mysqli_num_rows($resultOldAppoint) > 0) {
                                                                        $rowOldAppoint = mysqli_fetch_assoc($resultOldAppoint);
                                                                        $oldFile = $rowOldAppoint['appoint_img'];
                                                                        $oldFilePath = "../assets/aww_doc/" . $oldFile;
                                                                    }
                                                                    $user_ip = $_SERVER['REMOTE_ADDR'];
                                                                    date_default_timezone_set("Asia/Calcutta");
                                                                    $date = date('Y-m-d H:i:s');
                                                                    // Remove Appointment Letter from DB
                                                                    $sql = "UPDATE aww_step3 SET appoint_img='' WHERE form_id='$form_id'";
                                                                    $sql2 = "INSERT INTO aww_log ( id, form_id, action, fill_by, user_ip, date ) VALUES(NULL, '$form_id', 'Appointment Image Removed', 'Center', '$user_ip', '$date')";
                                                                    if (mysqli_query($con, $sql) && mysqli_query($con, $sql2)) {
                                                                        // Delete file from folder if it exists
                                                                        if (!empty($oldFile) && file_exists($oldFilePath)) {
                                                                            unlink($oldFilePath);
                                                                        }
                                                                        echo "<script>alert('Your Appointment Letter is removed. You can reupload it now...')</script>";
                                                                        echo "<script>window.open('aww_step3.php','_self')</script>";
                                                                    } else {
                                                                        echo "<script>alert('Something went Wrong...')</script>";
                                                                        echo "<script>window.open('aww_step3.php','_self')</script>";
                                                                    }
                                                                }
                                                                ?>
                                                                <form method="POST" enctype="multipart/form-data" action="">
                                                                    <tr <?php if ($row['join_img'] != '') { ?> class="success" <?php } ?>>
                                                                        <td><?php echo $x++ . '.) '; ?>योगदान आख्या <span
                                                                                style="color:red">*</span></td>

                                                                        <?php if ($row['join_img'] == '') { ?>
                                                                            <td>
                                                                                <input type="file" accept=".jpg,.jpeg,.png,.pdf,image/jpeg,image/png,application/pdf" name="join_let"
                                                                                    id="join_let" required class="form-control js-file-validate">
                                                                                <small>Upload size up to 100KB to 1MB (File Format: jpg, png, pdf)</small>
                                                                            </td>
                                                                            <td>
                                                                                <center>
                                                                                    <input type="submit" class="btn btn-warning"
                                                                                        value="Upload Document" name="sub_join_let">
                                                                                </center>
                                                                            </td>

                                                                        <?php } else {
                                                                            $e++; ?>
                                                                            <td>
                                                                                <?php
                                                                                $join_img = $row['join_img'];
                                                                                $ext = pathinfo($join_img, PATHINFO_EXTENSION);
                                                                                if (in_array(strtolower($ext), ['jpg', 'jpeg', 'png'])) {
                                                                                ?>
                                                                                    <img src="../assets/aww_doc/<?php echo $row['join_img']; ?>"
                                                                                        class="img-responsive img-thumbnail"
                                                                                        style="width:100px; height:100px;">
                                                                                <?php } else if (strtolower($ext) == 'pdf') { ?>
                                                                                    <a href="../assets/aww_doc/<?php echo $join_img; ?>"
                                                                                        target="_blank">
                                                                                        <div class="card" style="width:500px;">
                                                                                            <iframe
                                                                                                src="../assets/aww_doc/<?php echo $join_img; ?>"
                                                                                                style="width: 100%; height: 100%; border: none;"></iframe>
                                                                                        </div>
                                                                                    </a>
                                                                                <?php } ?>
                                                                            </td>
                                                                            <td>
                                                                                <span>Joining Letter uploaded successfully <i
                                                                                        class="fa fa-check text-success"></i></span><br>
                                                                                <a href="aww_step3.php?rem_join_let=<?php echo $form_id; ?>"
                                                                                    class="btn btn-danger btn-sm">
                                                                                    <small>Click here to remove this document</small>
                                                                                </a>
                                                                            </td>
                                                                        <?php } ?>
                                                                    </tr>
                                                                </form>
                                                                <script>
                                                                    appoint_let_val = () => {
                                                                        const fi = document.getElementById('appoint_let');
                                                                        // Check if any file is selected.
                                                                        if (fi.files.length > 0) {
                                                                            for (const i = 0; i <= fi.files.length - 1; i++) {

                                                                                const fsize = fi.files.item(i).size;
                                                                                const file = Math.round((fsize / 1024));
                                                                                // The size of the file.
                                                                                if (file >= 1024) {
                                                                                    alert(
                                                                                        "File too Big, please select a file less than 1MB");
                                                                                    window.location.replace("aww_step3.php");
                                                                                } else if (file < 100) {
                                                                                    alert(
                                                                                        "File too small, please select a file greater than 100 kb");
                                                                                    window.location.replace("aww_step3.php");
                                                                                } else {
                                                                                    document.getElementById('size').innerHTML = '<b>' +
                                                                                        file + '</b> KB';
                                                                                }
                                                                            }
                                                                        }
                                                                    }
                                                                </script>
                                                                <?php
                                                                if (isset($_POST['sub_join_let'])) {

                                                                    $user_ip = $_SERVER['REMOTE_ADDR'];
                                                                    date_default_timezone_set("Asia/Calcutta");
                                                                    $date = date('Y-m-d H:i:s');

                                                                    $originalName = $_FILES["join_let"]["name"];
                                                                    $ext = pathinfo($originalName, PATHINFO_EXTENSION); // safer than explode
                                                                    $join_let = rand(1000, 99999999999) . '.' . strtolower($ext);
                                                                    move_uploaded_file($_FILES["join_let"]["tmp_name"], "../assets/aww_doc/" . $join_let);


                                                                    $sql1 = "update aww_step3 set join_img='$join_let', status='Step3' where form_id='$form_id'";
                                                                    $sql2 = "INSERT INTO aww_log ( id, form_id, action, fill_by, user_ip, date ) VALUES(NULL, '$form_id', 'Joining Image Submit', 'Center', '$user_ip', '$date')";

                                                                    if (mysqli_query($con, $sql1) && mysqli_query($con, $sql2)) {
                                                                        echo "<script>alert('Your! Joining Letter is Uploaded Successfully...')</script>";
                                                                        echo "<script>window.open('aww_step3.php','_self')</script>";
                                                                    } else {
                                                                        echo "<script>alert('Something went Wrong... please logout and try again')</script>";
                                                                        echo "<script>window.open('aww_step3.php','_self')</script>";
                                                                    }
                                                                }
                                                                if (isset($_GET['rem_join_let'])) {
                                                                    $form_id = $_GET['rem_join_let'];

                                                                    // Fetch old Joining Letter file
                                                                    $queryOldJoin = "SELECT join_img FROM aww_step3 WHERE form_id='$form_id'";
                                                                    $resultOldJoin = mysqli_query($con, $queryOldJoin);

                                                                    if ($resultOldJoin && mysqli_num_rows($resultOldJoin) > 0) {
                                                                        $rowOldJoin = mysqli_fetch_assoc($resultOldJoin);
                                                                        $oldFile = $rowOldJoin['join_img'];
                                                                        $oldFilePath = "../assets/aww_doc/" . $oldFile;
                                                                    }
                                                                    $user_ip = $_SERVER['REMOTE_ADDR'];
                                                                    date_default_timezone_set("Asia/Calcutta");
                                                                    $date = date('Y-m-d H:i:s');
                                                                    // Remove Joining Letter from DB
                                                                    $sql = "UPDATE aww_step3 SET join_img='' WHERE form_id='$form_id'";
                                                                    $sql2 = "INSERT INTO aww_log ( id, form_id, action, fill_by, user_ip, date ) VALUES(NULL, '$form_id', 'Joining Image Removed', 'Center', '$user_ip', '$date')";
                                                                    if (mysqli_query($con, $sql) && mysqli_query($con, $sql2)) {
                                                                        // Delete file from folder if it exists
                                                                        if (!empty($oldFile) && file_exists($oldFilePath)) {
                                                                            unlink($oldFilePath);
                                                                        }
                                                                        echo "<script>alert('Your Joining Letter is removed. You can reupload it now...')</script>";
                                                                        echo "<script>window.open('aww_step3.php','_self')</script>";
                                                                    } else {
                                                                        echo "<script>alert('Something went Wrong...')</script>";
                                                                        echo "<script>window.open('aww_step3.php','_self')</script>";
                                                                    }
                                                                }
                                                                ?>
                                                                <script>
                                                                    document.addEventListener('change', function(e) {
                                                                        if (!e.target.classList.contains('js-file-validate')) return;

                                                                        const input = e.target;
                                                                        if (!input.files || input.files.length === 0) return;

                                                                        const fileSizeKB = Math.round(input.files[0].size / 1024);

                                                                        const minSize = parseInt(input.dataset.min || 100, 10);
                                                                        const maxSize = parseInt(input.dataset.max || 1024, 10);

                                                                        if (fileSizeKB > maxSize) {
                                                                            alert(`फ़ाइल बहुत बड़ी है। अधिकतम आकार ${maxSize} KB होना चाहिए।`);
                                                                            input.value = '';
                                                                            return;
                                                                        }

                                                                        if (fileSizeKB < minSize) {
                                                                            alert(`फ़ाइल बहुत छोटी है। न्यूनतम आकार ${minSize} KB होना चाहिए।`);
                                                                            input.value = '';
                                                                            return;
                                                                        }
                                                                    });
                                                                </script>
                                                            </tbody>
                                                        </table>
                                                    </div>
                                                    <?php
                                                    $pp_img = $row['pp_img'];
                                                    $sign_img = $row['sign_img'];
                                                    $appoint_img = $row['appoint_img'];
                                                    $join_img = $row['join_img'];
                                                    if ($pp_img != '' && $sign_img != '' && $appoint_img != '' && $join_img != '') {

                                                        $dob = new DateTime($row12['dob']);        // yyyy-mm-dd
                                                        $asOnDate = new DateTime('2025-07-01');

                                                        $diff = $dob->diff($asOnDate);

                                                        $varsh = $diff->y; // years
                                                        $maah  = $diff->m;
                                                        $din   = $diff->d;

                                                        $doj = $row12['doj'];

                                                        $educationValid =
                                                            !empty($row2['high_board']) &&
                                                            !empty($row2['high_year']) &&
                                                            !empty($row2['high_div']) &&
                                                            !empty($row2['high_marks']) &&
                                                            !empty($row2['high_tot']) &&
                                                            !empty($row2['high_per']) &&

                                                            !empty($row2['int_board']) &&
                                                            !empty($row2['int_year']) &&
                                                            !empty($row2['int_div']) &&
                                                            !empty($row2['int_marks']) &&
                                                            !empty($row2['int_tot']) &&
                                                            !empty($row2['int_per']) &&

                                                            !empty($row2['grad_board']) &&
                                                            !empty($row2['grad_year']) &&
                                                            !empty($row2['grad_div']) &&
                                                            !empty($row2['grad_marks']) &&
                                                            !empty($row2['grad_tot']) &&
                                                            !empty($row2['grad_per']);

                                                        $ageValid =
                                                            ($varsh > 30 && $varsh < 60); // 59y 11m 30d ✔️

                                                        $dojValid =
                                                            ($doj <= '2015-07-01');

                                                        if ($educationValid && $dojValid && $ageValid && $row['is_sup']=='Yes') {
                                                    ?>

                                                            <div class="text-center">
                                                                <a href="aww_ews.php?form_id=<?= urlencode($form_id) ?>" class="btn btn-primary btn-sm d-inline-flex align-items-center">
                                                                    फॉर्म पूर्ण करने हेतु शेष विवरण एवं दस्तावेज भरें
                                                                    <i class="fa fa-external-link-alt ms-1"></i>
                                                                </a>
                                                            </div>

                                                        <?php } else { ?>

                                                            <div class="text-center">
                                                                <a href="aww_preview.php" class="btn btn-primary">
                                                                    <i class="fa fa-arrow-circle-right" aria-hidden="true"></i> Form Preview
                                                                </a>
                                                            </div>

                                                        <?php } ?>
                                    <?php
                                                    }
                                                }
                                            }
                                        }
                                    }
                                    ?>
                                    <!-- end row -->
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