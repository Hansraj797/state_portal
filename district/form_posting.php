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
            }
            
            ///Custom Code By Hansraj 
            
            if (isset($_POST['submit_expenditure_details'])) {
                $district = $_POST['district'];
                $iec_dl = $_POST['iec_dl'];
                $iec_exp = $_POST['iec_exp'];
                $iec_sanction_date = $_POST['iec_sanction_date'];
                $iec_sanction_letter_no = $_POST['iec_sanction_letter_no'];

                $cbe_dl = $_POST['cbe_dl'];
                $cbe_exp = $_POST['cbe_exp'];
                $cbe_sanction_date = $_POST['cbe_sanction_date'];
                $cbe_sanction_letter_no = $_POST['cbe_sanction_letter_no'];

                $poshan_dl = $_POST['poshan_dl'];
                $poshan_exp = $_POST['poshan_exp'];
                $poshan_sanction_date = $_POST['poshan_sanction_date'];
                $poshan_sanction_letter_no = $_POST['poshan_sanction_letter_no'];

                $expenditure_iec = $_POST['expenditure_iec'];
                $final_iec = $expenditure_iec + $iec_exp;

                $expenditure_cbe = $_POST['expenditure_cbe'];
                $final_cbe = $expenditure_cbe + $cbe_exp;

                $expenditure_poshan = $_POST['expenditure_poshan'];
                $final_poshan = $expenditure_poshan + $poshan_exp;

                if ($poshan_sanction_date != "") {
                    $component = "Poshan";
                    $sanction_date = $_POST['poshan_sanction_date'];
                    $sanction_letter_no = $_POST['poshan_sanction_letter_no'];

                } else if ($cbe_sanction_date != "") {
                    $component = "CBE";
                    $sanction_date = $_POST['cbe_sanction_date'];
                    $sanction_letter_no = $_POST['cbe_sanction_letter_no'];
                } else {
                    $component = "IEC";
                    $sanction_date = $_POST['iec_sanction_date'];
                    $sanction_letter_no = $_POST['iec_sanction_letter_no'];
                }

                date_default_timezone_set('Asia/Kolkata');
                $added_on = date('Y-m-d H:i:s');
                $ip = $_SERVER['REMOTE_ADDR'];

                $sqler = "INSERT INTO poshan_abhiyan_district_details VALUES('', '$district', '$component','$iec_dl', '$iec_exp',  '$cbe_dl', '$cbe_exp', '$poshan_dl', '$poshan_exp', '$sanction_letter_no','$sanction_date', '$ip', '$added_on')";

                $sqler1 = "update poshan_abhiyan_district set IEC_expenditure='$final_iec',CBE_expenditure='$final_cbe', Poshan_expenditure='$final_poshan' where district= '$district'";

                $resulter = mysqli_query($con, $sqler) && mysqli_query($con, $sqler1) or die("Error:database not connected");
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
                                window.open('poshan_abhiyan_district.php', '_self');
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
                                window.open('poshan_abhiyan_district.php', '_self');
                            }
                        });
                    </script>";
                }
            }
            
            ///End of Custom Code by Hansraj
            ?>

        </div>
        <!-- end main content-->

    </div>


    <?php include 'bottom_links.php'; ?>
</body>

</html>