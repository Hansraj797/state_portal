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
                                        <h3 class="text-center">OTP Authentication</h3>
<p class="text-center text-primary">Verify with OTP to view Applications Received</p>

<div class="container mt-4">
    <div class="row justify-content-center">
        <div class="col-lg-8 col-md-10">

        <?php
        $project = $_SESSION['project_name'];
        $sql = mysqli_query($con, "select * from cdpo_login where project_name='$project'");
        while ($row = mysqli_fetch_array($sql)) {
            $_SESSION['cdpo_mob']  = $row['cdpo_mob'];
            $_SESSION['cdpo_email'] = $row['cdpo_email'];
        ?>

        <div class="card shadow-sm">
            <div class="card-body">

                <!-- Project -->
                <div class="mb-3 row">
                    <label class="col-lg-3 col-form-label">Project</label>
                    <div class="col-lg-9">
                        <input type="text" class="form-control" value="<?=$row['project_name']?>" readonly>
                    </div>
                </div>

                <!-- CDPO -->
                <div class="mb-3 row">
                    <label class="col-lg-3 col-form-label">CDPO Incharge</label>
                    <div class="col-lg-9">
                        <input type="text" class="form-control" value="<?=$row['cdpo_incharge']?>" readonly>
                    </div>
                </div>

                <!-- Mobile -->
                <div class="mb-3 row">
                    <label class="col-lg-3 col-form-label">Mobile Number</label>
                    <div class="col-lg-9">
                        <input type="text" class="form-control" value="<?=$row['cdpo_mob']?>" readonly>
                    </div>
                </div>

                <?php if($_SESSION['otp']=='restart'){ ?>
                <!-- Send OTP -->
                <div class="row">
                    <div class="offset-lg-3 col-lg-9">
                        <a href="otp_val.php?send_otp" class="btn btn-info">
                            Send OTP <i class="fa fa-comment"></i>
                        </a>
                    </div>
                </div>
                <?php } ?>

                <?php if($_SESSION['otp']=='start'){ ?>
                <!-- Verify OTP -->
                <div class="row">
                    <div class="offset-lg-3 col-lg-9">
                        <form method="POST">
                            <input type="text" name="otp_by" class="form-control mb-2"
                                   placeholder="Enter OTP received" required>

                            <button type="submit" name="validate_otp" class="btn btn-warning w-100">
                                Submit OTP
                            </button>
                        </form>

                        <a href="otp_val.php?send_otp" class="btn btn-link mt-2">
                            Resend OTP
                        </a>
                    </div>
                </div>
                <?php } ?>

                <?php
                if(isset($_GET['send_otp'])){

                    $num     = $_SESSION['cdpo_mob'];
                    $project = $_SESSION['project_name'];
                    $cdpo_email = $_SESSION['cdpo_email'];

                    $otp = rand(100000,999999);
                    $_SESSION['otp'] = 'start';

                    $sqlv = "update cdpo_login set otp='$otp' where project_name='$project'";
                    $sql1 = "INSERT INTO cdpo_login_details ( id, project_name, mob, otp, user_ip, date ) VALUES(NULL, '$project', '$num', '$otp', '$user_ip', '$date')";
                    if((mysqli_query($con,$sqlv)) && (mysqli_query($con,$sql1))){

                        $message = urlencode("Your onetime OTP is $otp Regards-ICDS Technical");

                        $ch = curl_init();
                        curl_setopt($ch, CURLOPT_URL,
                        "http://bulksms.saakshisoftware.com/api/mt/SendSMS?user=Brainrock&password=123456&senderid=BCSINF&channel=trans&DCS=0&flashsms=0&number=$num&text=$message&route=04&DLTTemplateId=1207163827265054435&PEID=1201163222226675668");
                        curl_setopt($ch, CURLOPT_HEADER, 0);
                        curl_exec($ch);
                        curl_close($ch);

                        echo "<script>alert('OTP sent successfully');</script>";
                        echo "<script>window.location='otp_val.php';</script>";
                    }
                }
                ?>

                <div class="row mt-4">
                    <div class="offset-lg-3 col-lg-9">
                        <a href="index.php" class="btn btn-danger">
                            Go Back <i class="fa fa-arrow-left"></i>
                        </a>
                    </div>
                </div>

            </div>
        </div>

        <?php } ?>
        </div>
    </div>
</div>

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
    if(isset($_POST['validate_otp']))
        {
          $otp_by=$_POST['otp_by'];
          $num = $_SESSION['cdpo_mob'];
          $project = $_SESSION['project_name'];

          $sql = "select * from cdpo_login where project_name='$project' AND otp='$otp_by'";
    $result = mysqli_query($con, $sql) or die("Error:query not execute proper");
    $row = mysqli_fetch_array($result);
    if (mysqli_num_rows($result) > 0) {
        $_SESSION['otp_val_status']='Validated';
        echo "<script>alert('Otp Validated successfully...')</script>";
        echo "<script>window.open('awc_merit_final.php','_self')</script>";
        }else {
            echo "<script>alert('Otp invalid...')</script>";
        echo "<script>window.open('otp_val.php','_self')</script>";
        }

        }
    ?>

    <?php include 'bottom_links.php'; ?>
</body>

</html>