<!doctype html>
<html lang="en">


<?php require 'head.php'; ?>

<body data-sidebar="colored">

    <!-- <body data-layout="horizontal" data-topbar="dark"> -->

    <!-- Begin page -->
    <div id="layout-wrapper">
        <?php require 'navbar.php'; ?>
        <?php require 'sidebar.php'; ?>



        <div class="main-content">
            <div class="page-content">
                <div class="container-fluid">
                    <?php
                    $district = $_SESSION['district'];
                    $awc_code = $_SESSION['awc_code'];

                    $sqler = "SELECT * FROM $district where awc_code='$awc_code'";
                    $resulter = mysqli_query($con, $sqler) or die("Error:databaase not conected");
                    while ($rower = mysqli_fetch_array($resulter)) {
                        $pass = $rower['code2'];
                    ?>
                        <div class="row">
                            <div class="col-md-2"></div>
                            <div class="col-md-8">
                                <div class="card">
                                    <div class="card-body">
                                        <h2 class="text-center text-warning">Worker / Helper Profile Page</h2><br>
                                        <?php if ($pass == 'center123') { ?>
                                            <h4 class="mt-3 mb-2 text-danger fw-bold">Note :- "सबसे पहले अपना पासवर्ड बदल लें, फिर आगे बढ़ें। पासवर्ड बदलने के बाद नए पासवर्ड को किसी सुरक्षित डायरी में अवश्य लिख लें।"</h4>
                                        <?php } ?>
                                        <h4 class="card-title">Login Type | Anganwadi Center</h4><br>

                                        <form class="custom-validation" action="form_posting.php" method="POST">
                                            <div class="mb-3 row">
                                                <div class="form-group col-md-6">
                                                    <h4>District : <small
                                                            class="text-info"><?php echo $_SESSION['district_new']; ?></small>
                                                    </h4>

                                                </div>
                                                <div class="form-group col-md-6">
                                                    <h4>Project Name : <small
                                                            class="text-info"><?php echo $rower['project']; ?></small>
                                                    </h4>

                                                </div>

                                            </div>
                                            <div class="mb-3 row">
                                                <div class="form-group col-md-6">
                                                    <h4>Sector : <small
                                                            class="text-info"><?php echo $rower['sector']; ?></small></h4>

                                                </div>
                                                <div class="form-group col-md-6">
                                                    <h4>Center : <small
                                                            class="text-info"><?php echo $rower['awc'] . '(' . $rower['awc_code'] . ')'; ?></small>
                                                    </h4>

                                                </div>
                                                <input type="hidden" name="edi_id" value="<?= $rower['id'] ?>">
                                            </div>
                                            <div class="mb-3 row">
                                                <div class="form-group col-md-6">
                                                    <label>Please Enter New Password</label>
                                                    <input type="text" name="new_pass"
                                                        class="form-control" required>
                                                </div>
                                                <div class="form-group col-md-6">
                                                    <label>Confirm Password</label>
                                                    <input type="text" name="conf_pass" value=""
                                                        class="form-control" required>
                                                </div>
                                            </div>

                                            <div class="mb-0">
                                                <center>
                                                    <button type="submit" name="update_profile"
                                                        class="btn btn-primary waves-effect waves-light me-1">
                                                        Update
                                                    </button>
                                                    <button type="reset" class="btn btn-secondary waves-effect">
                                                        Cancel
                                                    </button>
                                                </center>
                                            </div>
                                        </form>

                                    </div>
                                </div>
                            </div> <!-- end col -->
                            <div class="col-md-2"></div>

                        </div>

                    <?php } ?>
                    <!-- profile contant section -->

                    <!-- end user profile section -->
                </div>
            </div>
        </div>
    </div>

    <?php include 'bottom_links.php'; ?>
</body>

</html>