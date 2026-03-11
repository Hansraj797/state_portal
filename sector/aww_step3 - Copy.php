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

        <!-- Start right Content here -->
        <div class="main-content">
            <div class="page-content">
                <div class="container-fluid">
                    <div class="row">
                        <div class="col-12">
                            <div class="card">
                                <div class="card-body">
                                    <h4 class="card-title">Upload Documents</h4>
                                    <hr>
                                    <?php
                                    if (isset($_GET['awc_code'])) {
                                        $_SESSION['awc_code'] = $_GET['awc_code'];
                                    }
                                    $awc_code = $_SESSION['awc_code'];
                                    ?>
                                    <?php
                                    $x = 1;
                                    $e = 1;
                                    $sql = "SELECT * FROM aww_step3 where awc_code='$awc_code'";
                                    $result = mysqli_query($con, $sql) or die("Error:databaase not conected :104");
                                    while ($row = mysqli_fetch_array($result)) {
                                    ?>
                                        <div class="table-responsive">
                                            <table class="table table-striped table-bordered dt-responsive nowrap" style="border-collapse: collapse; border-spacing: 0; width: 100%;">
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
                                                            <td><?php echo $x++ . '.) '; ?>फोटो</td>

                                                            <?php if ($row['pp_img'] == '') { ?>
                                                                <td>
                                                                    <input type="file" accept="image/*" name="photo" id="photo" onchange="photo_val()" required class="form-control">
                                                                    <small>Upload size up to 10KB to 100KB (File Format: jpg, png)</small>
                                                                </td>
                                                                <td>
                                                                    <center>
                                                                        <input type="submit" class="btn btn-warning" value="Upload Document" name="sub_photo">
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
                                                                        <img src="assets/aww_doc/<?php echo $row['pp_img']; ?>" class="img-responsive img-thumbnail" style="width:100px; height:100px;">
                                                                    <?php } else if (strtolower($ext) == 'pdf') { ?>
                                                                        <a href="assets/aww_doc/<?php echo $pp_img; ?>" target="_blank">
                                                                            <div class="card" style="width:500px;">
                                                                                <iframe src="assets/aww_doc/<?php echo $pp_img; ?>" style="width: 100%; height: 100%; border: none;"></iframe>
                                                                            </div>
                                                                        </a>
                                                                    <?php } ?>
                                                                </td>
                                                                <td>
                                                                    <span>Passport size image uploaded successfully <i class="fa fa-check text-success"></i></span><br>
                                                                    <a href="aww_step3.php?rem_photo=<?php echo $awc_code; ?>" class="btn btn-danger btn-sm">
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
                                                                    if (file >= 100) {
                                                                        alert(
                                                                            "File too Big, please select a file less than 100 kb");
                                                                        window.location.replace("aww_step3.php");
                                                                    } else if (file < 10) {
                                                                        alert(
                                                                            "File too small, please select a file greater than 10 kb");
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
                                                        move_uploaded_file($_FILES["photo"]["tmp_name"], "assets/aww_doc/" . $photo);


                                                        $sql1 = "update aww_step3 set pp_img='$photo', status='Step3' where awc_code='$awc_code'";

                                                        if (mysqli_query($con, $sql) && mysqli_query($con, $sql1)) {
                                                            echo "<script>alert('Your! Passport size Photograph is Uploaded Successfully...')</script>";
                                                            echo "<script>window.open('aww_step3.php','_self')</script>";
                                                        } else {
                                                            echo "<script>alert('Something went Wrong... please logout and try again')</script>";
                                                            echo "<script>window.open('aww_step3.php','_self')</script>";
                                                        }
                                                    }

                                                    if (isset($_GET['rem_photo'])) {
                                                        $awc_code = $_GET['rem_photo'];

                                                        $queryOldPhoto = "SELECT pp_img FROM aww_step3 WHERE awc_code='$awc_code'";
                                                        $resultOldPhoto = mysqli_query($con, $queryOldPhoto);
                                                        if ($resultOldPhoto && mysqli_num_rows($resultOldPhoto) > 0) {
                                                            $rowOldPhoto = mysqli_fetch_assoc($resultOldPhoto);
                                                            $oldFile = $rowOldPhoto['pp_img'];
                                                            $oldFilePath = "assets/aww_doc/" . $oldFile;
                                                        }
                                                        $sql = "update aww_step3 set pp_img='' where awc_code='$awc_code'";
                                                        if (mysqli_query($con, $sql)) {
                                                            if (!empty($oldFile) && file_exists($oldFilePath)) {
                                                                unlink($oldFilePath);
                                                            }
                                                            echo "<script>alert('Your Passport size photo is removed You can reupload it now...')</script>";
                                                            echo "<script>window.open('aww_step3.php','_self')</script>";
                                                        } else {
                                                            echo "<script>alert('Something went Wrong...')</script>";
                                                            echo "<script>window.open('aww_step3.php','_self')</script>";
                                                        }
                                                    }
                                                    ?>
                                                    <form method="POST" enctype="multipart/form-data" action="">
                                                        <tr <?php if ($row['sign_img'] != '') { ?> class="success" <?php } ?>>
                                                            <td><?php echo $x++ . '.) '; ?>हस्ताक्षर</td>

                                                            <?php if ($row['sign_img'] == '') { ?>
                                                                <td>
                                                                    <input type="file" accept="image/*" name="sign" id="sign" onchange="sign_val()" required class="form-control">
                                                                    <small>Upload size up to 10KB to 100KB (File Format: jpg, png)</small>
                                                                </td>
                                                                <td>
                                                                    <center>
                                                                        <input type="submit" class="btn btn-warning" value="Upload Document" name="sub_sign">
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
                                                                        <img src="assets/aww_doc/<?php echo $row['sign_img']; ?>" class="img-responsive img-thumbnail" style="width:100px; height:100px;">
                                                                    <?php } else if (strtolower($ext) == 'pdf') { ?>
                                                                        <a href="assets/aww_doc/<?php echo $sign_img; ?>" target="_blank">
                                                                            <div class="card" style="width:500px;">
                                                                                <iframe src="assets/aww_doc/<?php echo $sign_img; ?>" style="width: 100%; height: 100%; border: none;"></iframe>
                                                                            </div>
                                                                        </a>
                                                                    <?php } ?>
                                                                </td>
                                                                <td>
                                                                    <span>Signature image uploaded successfully <i class="fa fa-check text-success"></i></span><br>
                                                                    <a href="aww_step3.php?rem_sign=<?php echo $adhar_id; ?>" class="btn btn-danger btn-sm">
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
                                                                    if (file >= 100) {
                                                                        alert(
                                                                            "File too Big, please select a file less than 100 kb");
                                                                        window.location.replace("aww_step3.php");
                                                                    } else if (file < 10) {
                                                                        alert(
                                                                            "File too small, please select a file greater than 10 kb");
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
                                                        move_uploaded_file($_FILES["sign"]["tmp_name"], "assets/aww_doc/" . $sign);


                                                        $sql1 = "update aww_step3 set sign_img='$sign', status='Step3' where awc_code='$awc_code'";

                                                        if (mysqli_query($con, $sql) && mysqli_query($con, $sql1)) {
                                                            echo "<script>alert('Your! signature is Uploaded Successfully...')</script>";
                                                            echo "<script>window.open('aww_step3.php','_self')</script>";
                                                        } else {
                                                            echo "<script>alert('Something went Wrong... please logout and try again')</script>";
                                                            echo "<script>window.open('aww_step3.php','_self')</script>";
                                                        }
                                                    }
                                                    ?>

                                                    <form method="POST" enctype="multipart/form-data" action="">
                                                        <tr <?php if ($row['niwas_img'] != '') { ?> class="success" <?php } ?>>
                                                            <td><?php echo $x++ . '.) '; ?>स्थाई निवास प्रमाण पत्र</td>

                                                            <?php if ($row['niwas_img'] == '') { ?>
                                                                <td>
                                                                    <input type="file" accept="image/*" name="niwas" id="niwas" onchange="niwas_val()" required class="form-control">
                                                                    <small>Upload size up to 10KB to 100KB (File Format: jpg, png)</small>
                                                                </td>
                                                                <td>
                                                                    <center>
                                                                        <input type="submit" class="btn btn-warning" value="Upload Document" name="sub_niwas">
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
                                                                        <img src="assets/aww_doc/<?php echo $row['niwas_img']; ?>" class="img-responsive img-thumbnail" style="width:100px; height:100px;">
                                                                    <?php } else if (strtolower($ext) == 'pdf') { ?>
                                                                        <a href="assets/aww_doc/<?php echo $niwas_img; ?>" target="_blank">
                                                                            <div class="card" style="width:500px;">
                                                                                <iframe src="assets/aww_doc/<?php echo $niwas_img; ?>" style="width: 100%; height: 100%; border: none;"></iframe>
                                                                            </div>
                                                                        </a>
                                                                    <?php } ?>
                                                                </td>
                                                                <td>
                                                                    <span>Niwas Praman Patra image uploaded successfully <i class="fa fa-check text-success"></i></span><br>
                                                                    <a href="aww_step3.php?rem_niwas=<?php echo $adhar_id; ?>" class="btn btn-danger btn-sm">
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
                                                                    if (file >= 100) {
                                                                        alert(
                                                                            "File too Big, please select a file less than 100 kb");
                                                                        window.location.replace("aww_step3.php");
                                                                    } else if (file < 10) {
                                                                        alert(
                                                                            "File too small, please select a file greater than 10 kb");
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
                                                        move_uploaded_file($_FILES["niwas"]["tmp_name"], "assets/aww_doc/" . $niwas);


                                                        $sql1 = "update aww_step3 set niwas_img='$niwas', status='Step3' where awc_code='$awc_code'";

                                                        if (mysqli_query($con, $sql) && mysqli_query($con, $sql1)) {
                                                            echo "<script>alert('Your! Niwas Praman Patra is Uploaded Successfully...')</script>";
                                                            echo "<script>window.open('aww_step3.php','_self')</script>";
                                                        } else {
                                                            echo "<script>alert('Something went Wrong... please logout and try again')</script>";
                                                            echo "<script>window.open('aww_step3.php','_self')</script>";
                                                        }
                                                    }
                                                    ?>

                                                    <form method="POST" enctype="multipart/form-data" action="">
                                                        <tr <?php if ($row['ten_img'] != '') { ?> class="success" <?php } ?>>
                                                            <td><?php echo $x++ . '.) '; ?>हाई स्कूल</td>

                                                            <?php if ($row['ten_img'] == '') { ?>
                                                                <td>
                                                                    <input type="file" accept="image/*" name="tenth" id="tenth" onchange="tenth_val()" required class="form-control">
                                                                    <small>Upload size up to 10KB to 100KB (File Format: jpg, png)</small>
                                                                </td>
                                                                <td>
                                                                    <center>
                                                                        <input type="submit" class="btn btn-warning" value="Upload Document" name="sub_tenth">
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
                                                                        <img src="assets/aww_doc/<?php echo $row['ten_img']; ?>" class="img-responsive img-thumbnail" style="width:100px; height:100px;">
                                                                    <?php } else if (strtolower($ext) == 'pdf') { ?>
                                                                        <a href="assets/aww_doc/<?php echo $ten_img; ?>" target="_blank">
                                                                            <div class="card" style="width:500px;">
                                                                                <iframe src="assets/aww_doc/<?php echo $ten_img; ?>" style="width: 100%; height: 100%; border: none;"></iframe>
                                                                            </div>
                                                                        </a>
                                                                    <?php } ?>
                                                                </td>
                                                                <td>
                                                                    <span>HighSchool Marksheet uploaded successfully <i class="fa fa-check text-success"></i></span><br>
                                                                    <a href="aww_step3.php?rem_tenth=<?php echo $adhar_id; ?>" class="btn btn-danger btn-sm">
                                                                        <small>Click here to remove this document</small>
                                                                    </a>
                                                                </td>
                                                            <?php } ?>
                                                        </tr>
                                                    </form>
                                                    <script>
                                                        tenth_val = () => {
                                                            const fi = document.getElementById('tenth');
                                                            // Check if any file is selected.
                                                            if (fi.files.length > 0) {
                                                                for (const i = 0; i <= fi.files.length - 1; i++) {

                                                                    const fsize = fi.files.item(i).size;
                                                                    const file = Math.round((fsize / 1024));
                                                                    // The size of the file.
                                                                    if (file >= 100) {
                                                                        alert(
                                                                            "File too Big, please select a file less than 100 kb");
                                                                        window.location.replace("aww_step3.php");
                                                                    } else if (file < 10) {
                                                                        alert(
                                                                            "File too small, please select a file greater than 10 kb");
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
                                                        move_uploaded_file($_FILES["tenth"]["tmp_name"], "assets/aww_doc/" . $tenth);


                                                        $sql1 = "update aww_step3 set ten_img='$tenth', status='Step3' where awc_code='$awc_code'";

                                                        if (mysqli_query($con, $sql) && mysqli_query($con, $sql1)) {
                                                            echo "<script>alert('Your! HighSchool Marksheet is Uploaded Successfully...')</script>";
                                                            echo "<script>window.open('aww_step3.php','_self')</script>";
                                                        } else {
                                                            echo "<script>alert('Something went Wrong... please logout and try again')</script>";
                                                            echo "<script>window.open('aww_step3.php','_self')</script>";
                                                        }
                                                    }
                                                    ?>

                                                    <form method="POST" enctype="multipart/form-data" action="">
                                                        <tr <?php if ($row['twel_img'] != '') { ?> class="success" <?php } ?>>
                                                            <td><?php echo $x++ . '.) '; ?>इण्टर मीडियट</td>

                                                            <?php if ($row['twel_img'] == '') { ?>
                                                                <td>
                                                                    <input type="file" accept="image/*" name="twelvth" id="twelvth" onchange="twelvth_val()" required class="form-control">
                                                                    <small>Upload size up to 10KB to 100KB (File Format: jpg, png)</small>
                                                                </td>
                                                                <td>
                                                                    <center>
                                                                        <input type="submit" class="btn btn-warning" value="Upload Document" name="sub_twelvth">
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
                                                                        <img src="assets/aww_doc/<?php echo $row['twel_img']; ?>" class="img-responsive img-thumbnail" style="width:100px; height:100px;">
                                                                    <?php } else if (strtolower($ext) == 'pdf') { ?>
                                                                        <a href="assets/aww_doc/<?php echo $twel_img; ?>" target="_blank">
                                                                            <div class="card" style="width:500px;">
                                                                                <iframe src="assets/aww_doc/<?php echo $twel_img; ?>" style="width: 100%; height: 100%; border: none;"></iframe>
                                                                            </div>
                                                                        </a>
                                                                    <?php } ?>
                                                                </td>
                                                                <td>
                                                                    <span>Twelfth Marksheet uploaded successfully <i class="fa fa-check text-success"></i></span><br>
                                                                    <a href="aww_step3.php?rem_twelvth=<?php echo $adhar_id; ?>" class="btn btn-danger btn-sm">
                                                                        <small>Click here to remove this document</small>
                                                                    </a>
                                                                </td>
                                                            <?php } ?>
                                                        </tr>
                                                    </form>
                                                    <script>
                                                        twelvth_val = () => {
                                                            const fi = document.getElementById('twelvth');
                                                            // Check if any file is selected.
                                                            if (fi.files.length > 0) {
                                                                for (const i = 0; i <= fi.files.length - 1; i++) {

                                                                    const fsize = fi.files.item(i).size;
                                                                    const file = Math.round((fsize / 1024));
                                                                    // The size of the file.
                                                                    if (file >= 100) {
                                                                        alert(
                                                                            "File too Big, please select a file less than 100 kb");
                                                                        window.location.replace("aww_step3.php");
                                                                    } else if (file < 10) {
                                                                        alert(
                                                                            "File too small, please select a file greater than 10 kb");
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
                                                        move_uploaded_file($_FILES["twelvth"]["tmp_name"], "assets/aww_doc/" . $twelvth);


                                                        $sql1 = "update aww_step3 set twel_img='$twelvth', status='Step3' where awc_code='$awc_code'";

                                                        if (mysqli_query($con, $sql) && mysqli_query($con, $sql1)) {
                                                            echo "<script>alert('Your! Twelfth Marksheet is Uploaded Successfully...')</script>";
                                                            echo "<script>window.open('aww_step3.php','_self')</script>";
                                                        } else {
                                                            echo "<script>alert('Something went Wrong... please logout and try again')</script>";
                                                            echo "<script>window.open('aww_step3.php','_self')</script>";
                                                        }
                                                    }
                                                    ?>

                                                    <form method="POST" enctype="multipart/form-data" action="">
                                                        <tr <?php if ($row['grad_img'] != '') { ?> class="success" <?php } ?>>
                                                            <td><?php echo $x++ . '.) '; ?>स्नातक</td>

                                                            <?php if ($row['grad_img'] == '') { ?>
                                                                <td>
                                                                    <input type="file" accept="image/*" name="grad" id="grad" onchange="grad_val()" required class="form-control">
                                                                    <small>Upload size up to 10KB to 100KB (File Format: jpg, png)</small>
                                                                </td>
                                                                <td>
                                                                    <center>
                                                                        <input type="submit" class="btn btn-warning" value="Upload Document" name="sub_grad">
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
                                                                        <img src="assets/aww_doc/<?php echo $row['grad_img']; ?>" class="img-responsive img-thumbnail" style="width:100px; height:100px;">
                                                                    <?php } else if (strtolower($ext) == 'pdf') { ?>
                                                                        <a href="assets/aww_doc/<?php echo $grad_img; ?>" target="_blank">
                                                                            <div class="card" style="width:500px;">
                                                                                <iframe src="assets/aww_doc/<?php echo $grad_img; ?>" style="width: 100%; height: 100%; border: none;"></iframe>
                                                                            </div>
                                                                        </a>
                                                                    <?php } ?>
                                                                </td>
                                                                <td>
                                                                    <span>Graduation Marksheet uploaded successfully <i class="fa fa-check text-success"></i></span><br>
                                                                    <a href="aww_step3.php?rem_grad=<?php echo $adhar_id; ?>" class="btn btn-danger btn-sm">
                                                                        <small>Click here to remove this document</small>
                                                                    </a>
                                                                </td>
                                                            <?php } ?>
                                                        </tr>
                                                    </form>
                                                    <script>
                                                        grad_val = () => {
                                                            const fi = document.getElementById('grad');
                                                            // Check if any file is selected.
                                                            if (fi.files.length > 0) {
                                                                for (const i = 0; i <= fi.files.length - 1; i++) {

                                                                    const fsize = fi.files.item(i).size;
                                                                    const file = Math.round((fsize / 1024));
                                                                    // The size of the file.
                                                                    if (file >= 100) {
                                                                        alert(
                                                                            "File too Big, please select a file less than 100 kb");
                                                                        window.location.replace("aww_step3.php");
                                                                    } else if (file < 10) {
                                                                        alert(
                                                                            "File too small, please select a file greater than 10 kb");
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
                                                        move_uploaded_file($_FILES["grad"]["tmp_name"], "assets/aww_doc/" . $grad);


                                                        $sql1 = "update aww_step3 set grad_img='$grad', status='Step3' where awc_code='$awc_code'";

                                                        if (mysqli_query($con, $sql) && mysqli_query($con, $sql1)) {
                                                            echo "<script>alert('Your! Graduation Marksheet is Uploaded Successfully...')</script>";
                                                            echo "<script>window.open('aww_step3.php','_self')</script>";
                                                        } else {
                                                            echo "<script>alert('Something went Wrong... please logout and try again')</script>";
                                                            echo "<script>window.open('aww_step3.php','_self')</script>";
                                                        }
                                                    }
                                                    ?>

                                                    <form method="POST" enctype="multipart/form-data" action="">
                                                        <tr <?php if ($row['pgrad_img'] != '') { ?> class="success" <?php } ?>>
                                                            <td><?php echo $x++ . '.) '; ?>स्नातकोत्तर</td>

                                                            <?php if ($row['pgrad_img'] == '') { ?>
                                                                <td>
                                                                    <input type="file" accept="image/*" name="pgrad" id="pgrad" onchange="pgrad_val()" required class="form-control">
                                                                    <small>Upload size up to 10KB to 100KB (File Format: jpg, png)</small>
                                                                </td>
                                                                <td>
                                                                    <center>
                                                                        <input type="submit" class="btn btn-warning" value="Upload Document" name="sub_pgrad">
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
                                                                        <img src="assets/aww_doc/<?php echo $row['pgrad_img']; ?>" class="img-responsive img-thumbnail" style="width:100px; height:100px;">
                                                                    <?php } else if (strtolower($ext) == 'pdf') { ?>
                                                                        <a href="assets/aww_doc/<?php echo $pgrad_img; ?>" target="_blank">
                                                                            <div class="card" style="width:500px;">
                                                                                <iframe src="assets/aww_doc/<?php echo $pgrad_img; ?>" style="width: 100%; height: 100%; border: none;"></iframe>
                                                                            </div>
                                                                        </a>
                                                                    <?php } ?>
                                                                </td>
                                                                <td>
                                                                    <span>Post Graduation Marksheet uploaded successfully <i class="fa fa-check text-success"></i></span><br>
                                                                    <a href="aww_step3.php?rem_pgrad=<?php echo $adhar_id; ?>" class="btn btn-danger btn-sm">
                                                                        <small>Click here to remove this document</small>
                                                                    </a>
                                                                </td>
                                                            <?php } ?>
                                                        </tr>
                                                    </form>
                                                    <script>
                                                        pgrad_val = () => {
                                                            const fi = document.getElementById('pgrad');
                                                            // Check if any file is selected.
                                                            if (fi.files.length > 0) {
                                                                for (const i = 0; i <= fi.files.length - 1; i++) {

                                                                    const fsize = fi.files.item(i).size;
                                                                    const file = Math.round((fsize / 1024));
                                                                    // The size of the file.
                                                                    if (file >= 100) {
                                                                        alert(
                                                                            "File too Big, please select a file less than 100 kb");
                                                                        window.location.replace("aww_step3.php");
                                                                    } else if (file < 10) {
                                                                        alert(
                                                                            "File too small, please select a file greater than 10 kb");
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
                                                        move_uploaded_file($_FILES["pgrad"]["tmp_name"], "assets/aww_doc/" . $pgrad);


                                                        $sql1 = "update aww_step3 set pgrad_img='$pgrad', status='Step3' where awc_code='$awc_code'";

                                                        if (mysqli_query($con, $sql) && mysqli_query($con, $sql1)) {
                                                            echo "<script>alert('Your! Post Graduation Marksheet is Uploaded Successfully...')</script>";
                                                            echo "<script>window.open('aww_step3.php','_self')</script>";
                                                        } else {
                                                            echo "<script>alert('Something went Wrong... please logout and try again')</script>";
                                                            echo "<script>window.open('aww_step3.php','_self')</script>";
                                                        }
                                                    }
                                                    ?>

                                                    <form method="POST" enctype="multipart/form-data" action="">
                                                        <tr <?php if ($row['workexp_img'] != '') { ?> class="success" <?php } ?>>
                                                            <td><?php echo $x++ . '.) '; ?>अनुभव प्रमाण पत्र</td>

                                                            <?php if ($row['workexp_img'] == '') { ?>
                                                                <td>
                                                                    <input type="file" accept="image/*" name="work_exp" id="work_exp" onchange="work_exp_val()" required class="form-control">
                                                                    <small>Upload size up to 10KB to 100KB (File Format: jpg, png)</small>
                                                                </td>
                                                                <td>
                                                                    <center>
                                                                        <input type="submit" class="btn btn-warning" value="Upload Document" name="sub_work_exp">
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
                                                                        <img src="assets/aww_doc/<?php echo $row['workexp_img']; ?>" class="img-responsive img-thumbnail" style="width:100px; height:100px;">
                                                                    <?php } else if (strtolower($ext) == 'pdf') { ?>
                                                                        <a href="assets/aww_doc/<?php echo $workexp_img; ?>" target="_blank">
                                                                            <div class="card" style="width:500px;">
                                                                                <iframe src="assets/aww_doc/<?php echo $workexp_img; ?>" style="width: 100%; height: 100%; border: none;"></iframe>
                                                                            </div>
                                                                        </a>
                                                                    <?php } ?>
                                                                </td>
                                                                <td>
                                                                    <span>Work Experience Certificate uploaded successfully <i class="fa fa-check text-success"></i></span><br>
                                                                    <a href="aww_step3.php?rem_work_exp=<?php echo $adhar_id; ?>" class="btn btn-danger btn-sm">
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
                                                                    if (file >= 100) {
                                                                        alert(
                                                                            "File too Big, please select a file less than 100 kb");
                                                                        window.location.replace("aww_step3.php");
                                                                    } else if (file < 10) {
                                                                        alert(
                                                                            "File too small, please select a file greater than 10 kb");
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
                                                        move_uploaded_file($_FILES["work_exp"]["tmp_name"], "assets/aww_doc/" . $work_exp);


                                                        $sql1 = "update aww_step3 set workexp_img='$work_exp', status='Step3' where awc_code='$awc_code'";

                                                        if (mysqli_query($con, $sql) && mysqli_query($con, $sql1)) {
                                                            echo "<script>alert('Your! Work Experience Certificate is Uploaded Successfully...')</script>";
                                                            echo "<script>window.open('aww_step3.php','_self')</script>";
                                                        } else {
                                                            echo "<script>alert('Something went Wrong... please logout and try again')</script>";
                                                            echo "<script>window.open('aww_step3.php','_self')</script>";
                                                        }
                                                    }
                                                    ?>
                                                </tbody>
                                            </table>
                                        </div>
                                    <?php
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
    <?php
    if (isset($_POST['step2'])) {

        $high_board = $_POST['high_board'];
        $high_year = $_POST['high_year'];
        $high_marks = $_POST['high_marks'];
        $high_tot = $_POST['high_tot'];
        $high_per = $_POST['high_per'];

        $int_board = $_POST['int_board'];
        $int_year = $_POST['int_year'];
        $int_marks = $_POST['int_marks'];
        $int_tot = $_POST['int_tot'];
        $int_per = $_POST['int_per'];

        $grad_board = $_POST['grad_board'];
        $grad_year = $_POST['grad_year'];
        $grad_marks = $_POST['grad_marks'];
        $grad_tot = $_POST['grad_tot'];
        $grad_per = $_POST['grad_per'];

        $pgrad_board = $_POST['pgrad_board'];
        $pgrad_year = $_POST['pgrad_year'];
        $pgrad_marks = $_POST['pgrad_marks'];
        $pgrad_tot = $_POST['pgrad_tot'];
        $pgrad_per = $_POST['pgrad_per'];

        $sql1 = "update aww_step2 set high_board='$high_board',high_year='$high_year',high_marks='$high_marks',high_tot='$high_tot',high_per='$high_per',int_board='$int_board',int_year='$int_year',int_marks='$int_marks',int_tot='$int_tot',int_per='$int_per',grad_board='$grad_board',grad_year='$grad_year',grad_marks='$grad_marks',grad_tot='$grad_tot',grad_per='$grad_per',pgrad_board='$pgrad_board',pgrad_year='$pgrad_year',pgrad_marks='$pgrad_marks',pgrad_tot='$pgrad_tot',pgrad_per='$pgrad_per', status='Step2' where awc_code='$awc_code'";

        if (mysqli_query($con, $sql1)) {
            echo "<script>
    Swal.fire({
        title: 'Step 2 Submitted Successfully',
        icon: 'success',
        timer: 5000
    }).then((result) => {
        if (result.isConfirmed) {
            window.open('aww_step2.php', '_self');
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
            window.open('report2.php', '_self');
        }
    });
</script>";
        }
    }
    ?>

</body>

</html>