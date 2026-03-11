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
            include 'footer.php';
            if (isset($_POST['fac_sub'])) {
                $fc_name = $_POST['fc_name'];
                $fc_id = $_POST['fc_id'];
                $fc_district = $_POST['fc_district'];
                $fc_block = $_POST['fc_block'];
                $fc_address = $_POST['fc_address'];

                date_default_timezone_set('Asia/Kolkata');
                $added_on = date('d M,Y H:i:s a');
                $ip = $_SERVER['REMOTE_ADDR'];

                $sqler = "INSERT INTO factory VALUES('', '$fc_name', '$fc_id', '$fc_district', '$fc_block', '$fc_address', 'Active', '$ip', '$added_on', '')";
                $resulter = mysqli_query($con, $sqler) or die("Error:database not connected");
                if ($resulter) {
                    // Success message with SweetAlert
                    $_SESSION['factory_add_mess'] = 'New Factory Added.';
                    echo "<script>
                        Swal.fire({
                            title: 'New Factory Added Successfully',
                            icon: 'success',
                            timer: 5000
                        }).then((result) => {
                            if (result.isConfirmed) {
                                window.open('factory.php', '_self');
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
                                window.open('factory.php', '_self');
                            }
                        });
                    </script>";
                }
            }

            if (isset($_POST['warehouse_sub'])) {
                $fc_name = $_POST['fc_name'];
                $fc_id = $_POST['fc_id'];
                $fc_district = $_POST['fc_district'];
                $fc_block = $_POST['fc_block'];
                $fc_address = $_POST['fc_address'];

                date_default_timezone_set('Asia/Kolkata');
                $added_on = date('d M,Y H:i:s a');
                $ip = $_SERVER['REMOTE_ADDR'];

                $sqler = "INSERT INTO warehouse VALUES('', '$fc_name', '$fc_id', '$fc_district', '$fc_block', '$fc_address', 'Active', '$ip', '$added_on', '')";
                $resulter = mysqli_query($con, $sqler) or die("Error:database not connected");
                if ($resulter) {
                    // Success message with SweetAlert
                    $_SESSION['warehouse_add_mess'] = 'New Warehouse Added.';
                    echo "<script>
                        Swal.fire({
                            title: 'New Warehouse Added Successfully',
                            icon: 'success',
                            timer: 5000
                        }).then((result) => {
                            if (result.isConfirmed) {
                                window.open('warehouse.php', '_self');
                            }
                        });
                    </script>";
                } else {
                    // Error message with SweetAlert
                    echo "<script>
                        Swal.fire({
                            title: 'Something went wrong',
                            text: 'Error: 527',
                            icon: 'error'
                        }).then((result) => {
                            if (result.isConfirmed) {
                                window.open('warehouse.php', '_self');
                            }
                        });
                    </script>";
                }
            }if (isset($_POST['add_nnm'])) {
                $district = $_POST['district'];
                $project_name = $_POST['project'];
                $iec_dl = $_POST['iec_dl'];
                $cbe_dl = $_POST['cbe_dl'];

                $poshan_dl = $_POST['poshan_dl'];

                date_default_timezone_set('Asia/Kolkata');
                $added_on = date('Y-m-d H:i:s');
                $ip = $_SERVER['REMOTE_ADDR'];

                $sqler = "INSERT INTO nnm_log VALUES('', '$district', '$project_name', '$iec_dl','$cbe_dl','$poshan_dl', '$ip', '$added_on')";
                $resulter = mysqli_query($con, $sqler) or die("Error:database not connected");
                if ($resulter) {
                    // Success message with SweetAlert
                    $_SESSION['warehouse_add_mess'] = 'Details Added.';
                    echo "<script>
                        Swal.fire({
                            title: 'Details Added Successfully',
                            icon: 'success',
                            timer: 5000
                        }).then((result) => {
                            if (result.isConfirmed) {
                                window.open('nnm_reports.php', '_self');
                            }
                        });
                    </script>";
                } else {
                    // Error message with SweetAlert
                    echo "<script>
                        Swal.fire({
                            title: 'Something went wrong',
                            text: 'Error: 527',
                            icon: 'error'
                        }).then((result) => {
                            if (result.isConfirmed) {
                                window.open('nnm_reports.php', '_self');
                            }
                        });
                    </script>";
                }
            }
            ?>

        </div>
        <!-- end main content-->

    </div>


    <?php include 'bottom_links.php'; ?>
</body>

</html>