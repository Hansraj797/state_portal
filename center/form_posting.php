<!doctype html>
<html lang="en">


<?php require 'head.php'; ?>

<body data-sidebar="colored">

    <!-- <body data-layout="horizontal" data-topbar="dark"> -->

    <!-- Begin page -->
    <div id="layout-wrapper">
        <?php require 'navbar.php'; ?>




        <!-- ========== Left Sidebar Start ========== -->
        <?php // require 'sidebar.php'; 
        ?>

        <!-- Left Sidebar End -->



        <!-- ============================================================== -->
        <!-- Start right Content here -->
        <!-- ============================================================== -->
        <div class="main-content">

            <div class="page-content">
                <div class="container-fluid">



                    <div class="row">



                    </div>

                    <!-- END ROW -->

                </div>
                <!-- container-fluid -->
            </div>
            <!-- End Page-content -->
            <?php
            if (isset($_POST['submit_is_objection'])) {

                $user_ip = $_SERVER['REMOTE_ADDR'];
                date_default_timezone_set("Asia/Calcutta");
                $date = date('Y-m-d H:i:s');

                $form_id = mysqli_real_escape_string($con, $_POST['form_id']);
                $district = mysqli_real_escape_string($con, $_POST['district']);
                $project_name = mysqli_real_escape_string($con, $_POST['project_name']);
                $sector = mysqli_real_escape_string($con, $_POST['sector']);
                $awc_name = mysqli_real_escape_string($con, $_POST['awc_name']);
                $awc_code = mysqli_real_escape_string($con, $_POST['awc_code']);
                $is_objection = mysqli_real_escape_string($con, $_POST['is_objection']); // Yes / No

                /* ===== UPDATE ===== */
                $sql1 = "UPDATE aww_step3 
             SET is_objection='$is_objection'
             WHERE form_id='$form_id'";

                $sql2 = "INSERT INTO aww_log_old
            (form_id, action, fill_by, user_ip, date)
            VALUES ('$form_id','Is Objection = $is_objection','Center','$user_ip','$date')";

                if (mysqli_query($con, $sql1) && mysqli_query($con, $sql2)) {

                    if ($is_objection == 'Yes') {
                        $_SESSION['form_id'] = $form_id;
                        echo "<script>alert('Your answer is Submitted successfully')</script>";
                        echo "<script>window.open('aww_objection.php','_self')</script>";
                    } else {
                        echo "<script>alert('Your answer is Submitted successfully')</script>";
                        echo "<script>window.open('index.php','_self')</script>";
                    }
                } else {
                    echo "<script>alert('Something went wrong: " . mysqli_error($con) . "')</script>";
                    echo "<script>window.open('index.php','_self')</script>";
                }
            }
            ?>
            <?php
            include 'footer.php';

            $sector = $_SESSION['sector'];
            $project_code = $_SESSION['project_code'];
            $awc = $_SESSION['awc'];
            $awc_code = $_SESSION['awc_code'];
            $sdname = $_SESSION['sdname'];
            $db_use = $_SESSION['db_use'];
            $district = $_SESSION['district'];
            $district_new = $_SESSION['district_new'];


            if (isset($_POST['update_profile'])) {

                $edi_id = $_POST['edi_id'];
                $new_pass = $_POST['new_pass'];
                $conf_pass = $_POST['conf_pass'];

                if ($new_pass == $conf_pass) {
                    $user_ip = $_SERVER['REMOTE_ADDR'];
                    date_default_timezone_set("Asia/Calcutta");
                    $date = date('Y-m-d H:i:s');

                    $sqler2 = "update $district set code2='$new_pass', edit_time='$date' where awc_code='$awc_code'";

                    $sql2 = "INSERT INTO pass_log ( id, awc_code, awc_name, sector, project_code, district, password, fill_by, user_ip, date ) VALUES ( NULL, '$awc_code','$awc','$sector','$project_code', '$district_new', '$new_pass', 'Center', '$user_ip', '$date' )";

                    $result2 = (mysqli_query($con, $sqler2) && mysqli_query($con, $sql2)) or die("SQL Error: " . mysqli_error($con));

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

            <!----- End of custom code --------->
        </div>
        <!-- end main content-->

    </div>


    <?php include 'bottom_links.php'; ?>
</body>

</html>