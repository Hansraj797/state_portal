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
                    $sector = $_SESSION['sector'];

                    $sqler = "SELECT * FROM sector_login where sector='$sector'";
                    $resulter = mysqli_query($con, $sqler) or die("Error:databaase not conected");
                    while ($rower = mysqli_fetch_array($resulter)) {

                        ?>
                        <div class="row">
                            <div class="col-md-2"></div>
                            <div class="col-md-8">
                                <div class="card">
                                    <div class="card-body">
                                        <h4 class="card-title">Login Type | Sector</h4><br>

                                        <form class="custom-validation" action="form_posting.php" method="POST">
                                            <div class="mb-3 row">
                                                <div class="form-group col-md-6">
                                                    <h4>District : <small class="text-info"><?php echo $rower['district']; ?></small></h4>

                                                </div>
                                                <div class="form-group col-md-6">
                                                    <h4>Sector : <small class="text-info"><?php echo $rower['sector']; ?></small></h4>

                                                </div>

                                            </div>
                                            <div class="mb-3 row">
                                                <div class="form-group col-md-6">
                                                    <h4>Project Name : <small class="text-info"><?php echo $rower['project_name']; ?></small></h4>
                                                    
                                                </div>
                                                <div class="form-group col-md-6">
                                                <h4>Project Code : <small class="text-info"><?php echo $rower['project_code']; ?></small></h4>
                                                    
                                                </div>

                                            </div>

                                            <div class="mb-3">

                                            </div>
                                            <div class="mb-3">

                                            </div>
                                            <div class="mb-3">
                                                <label>Sector Incharge Name</label>
                                                <input type="text" class="form-control" Name="sector_incharge"
                                                    value="<?php echo $rower['sector_incharge']; ?>"
                                                    placeholder="Type something" />
                                            </div>

                                            <div class="mb-3">
                                                <label>Password</label>
                                                <div>
                                                    <input type="password" id="pass2" class="form-control" name="password"
                                                        value="<?php echo $rower['password']; ?>" placeholder="Password" />
                                                </div>
                                            </div>
                                            <div class="mb-3">
                                                <label>Confirm Password</label>
                                                <div class="mt-2">
                                                    <input type="password" class="form-control"
                                                        data-parsley-equalto="#pass2" name="conf_pass"
                                                        value="<?php echo $rower['password']; ?>"
                                                        placeholder="Re-Type Password" />
                                                </div>
                                            </div>

                                            <div class="mb-3">
                                                <label>Mobile</label>
                                                <div>
                                                    <input type="text" class="form-control" parsley-type="mob"
                                                        name="incharge_mob" value="<?php echo $rower['incharge_mob']; ?>"
                                                        placeholder="Enter a valid Mobile Number" />
                                                </div>
                                            </div>
                                            <div class="mb-0">
                                                <div>
                                                    <button type="submit" name="update_profile"
                                                        class="btn btn-primary waves-effect waves-light me-1">
                                                        Update
                                                    </button>
                                                    <button type="reset" class="btn btn-secondary waves-effect">
                                                        Cancel
                                                    </button>
                                                </div>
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
    if (isset($_POST['update'])) {

        $sector_incharge = $_POST['sector_incharge'];
        $password = $_POST['password'];
        $incharge_mob = $_POST['incharge_mob'];

        $user_ip = $_SERVER['REMOTE_ADDR'];
        date_default_timezone_set("Asia/Calcutta");
        $date = date('Y-m-d H:i:s');

        $sqler = "update sector_login set sector_incharge='$sector_incharge', password='$password',incharge_mob='$incharge_mob', updated_on='$date' where id='$edi_id'";

        $result = mysqli_query($con, $sqler) or die("Error:database not connected");
        if ($result) {
            echo "<script>alert('Mahalakshmi Kit Data Updated Successfully...')</script>";
            echo "<script>window.open('mahalakshmi_stock.php','_self')</script>";
        } else {
            echo "<script>alert('Something went Wrong...')</script>";
            echo "<script>window.open('mahalakshmi_stock.php','_self')</script>";
        }
    }
    ?>

    <?php include 'bottom_links.php'; ?>
</body>

</html>