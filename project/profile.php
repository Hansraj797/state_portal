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
                    $project_code = $_SESSION['project_code'];

                    $sqler = "SELECT * FROM cdpo_login where project_code='$project_code'";
                    $resulter = mysqli_query($con, $sqler) or die("Error:databaase not conected");
                    while ($rower = mysqli_fetch_array($resulter)) {
                        $pass = $rower['password'];
                    ?>
                        <div class="row">
                            <div class="col-md-2"></div>
                            <div class="col-md-8">
                                <div class="card">
                                    <div class="card-body">
                                        <h2 class="text-center text-warning">CDPO Profile Page</h2><br>
                                        <h4 class="card-title">Login Type | Project Panel</h4><br>

                                        <form class="custom-validation" action="" method="POST">
                                            <div class="mb-3 row">
                                                <div class="form-group col-md-6">
                                                    <h4>District : <small
                                                            class="text-info"><?php echo $_SESSION['district']; ?></small>
                                                    </h4>

                                                </div>
                                                <div class="form-group col-md-6">
                                                    <h4>Project Name : <small
                                                            class="text-info"><?php echo $rower['project_code']; ?></small>
                                                    </h4>

                                                </div>

                                            </div>
                                            <div class="mb-3 row">
                                                <div class="form-group col-md-6 mt-2">
                                                    <label>CDPO Incharge</label>
                                                    <input type="text" name="cdpo_incharge"
                                                        class="form-control" value="<?php echo $rower['cdpo_incharge']; ?>" required>
                                                </div>

                                                <div class="form-group col-md-6 mt-2">
                                                    <label>CDPO Mobile</label>
                                                    <input type="text" name="cdpo_mob" class="form-control" value="<?php echo $rower['cdpo_mob']; ?>" pattern="\d{10}" maxlength="10" title="Please enter a 10-digit mobile number" required>
                                                </div>
                                            </div>
                                            <div class="mb-3 row">
                                                <div class="form-group col-md-6 mt-2">
                                                    <label>Please Enter New Password</label>
                                                    <input type="text" name="new_pass" value="<?= $pass ?>" class="form-control" required>
                                                </div>
                                                <div class="form-group col-md-6 mt-2">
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
    <?php
    if (isset($_POST['update_profile'])) {
        $new_pass = $_POST['new_pass'];
        $conf_pass = $_POST['conf_pass'];
        $cdpo_incharge = $_POST['cdpo_incharge'];
        $cdpo_mob = $_POST['cdpo_mob'];
        $user_ip = $_SERVER['REMOTE_ADDR'];
        date_default_timezone_set("Asia/Calcutta");
        $date = date('Y-m-d H:i:s');

        if ($new_pass == $conf_pass) {
            $sqler2 = "update cdpo_login set password='$new_pass', cdpo_incharge='$cdpo_incharge',cdpo_mob='$cdpo_mob', user_ip='$user_ip', updated_on='$date' where project_code='$project_code'";
            $result2 = mysqli_query($con, $sqler2) or die("Error:database not connected");

            if ($result2) {
                echo "<script>
            Swal.fire({
                title: 'New Password updated successfully!',
                icon: 'success',
                timer: 5000
            }).then((result) => {
                if (result.isConfirmed) {
                    window.open('index.php', '_self');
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
                    window.open('profile.php', '_self');
                }
            });
        </script>";
            }
        } else {
            echo "<script>
            Swal.fire({
                title: 'Password and Confirm password do not match!',
                text: 'Error: 527',
                icon: 'error'
            }).then((result) => {
                if (result.isConfirmed) {
                    window.open('profile.php', '_self');
                }
            });
        </script>";
        }
    }
    ?>

    <?php include 'bottom_links.php'; ?>
</body>

</html>