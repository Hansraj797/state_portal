<!doctype html>
<html lang="en">


<?php require 'head.php'; ?>
<?php $fc_project = $_SESSION['project_code']; ?>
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

            if (isset($_POST['submit_cdpo_ghoshna'])) {

                $user_ip = $_SERVER['REMOTE_ADDR'];
                date_default_timezone_set("Asia/Calcutta");
                $date = date('Y-m-d H:i:s');

                /* =========================
        IMAGE UPLOAD (OPTIONAL)
    ========================= */

                if (!empty($_FILES['cdpo_ghoshna']['name'])) {

                    $originalName = $_FILES['cdpo_ghoshna']['name'];
                    $ext = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));

                    $allowed = ['jpg', 'jpeg', 'png', 'pdf'];

                    if (in_array($ext, $allowed)) {

                        $cdpo_ghoshna = rand(1000, 999999999) . '.' . $ext;

                        move_uploaded_file(
                            $_FILES['cdpo_ghoshna']['tmp_name'],
                            "../assets/aww_doc/" . $cdpo_ghoshna
                        );
                    }
                }

                /* =========================
      UPDATE QUERY
     ========================= */
                $sql1 = " UPDATE aww_doc_verify SET final_ghoshna_by_cdpo_img='$cdpo_ghoshna' WHERE project_name='$fc_project' ";

                $sql2 = "INSERT INTO aww_log ( id, form_id, action, fill_by, user_ip, date ) VALUES(NULL, '$fc_project', 'Final Ghoshna by CDPO', 'CDPO', '$user_ip', '$date')";
                if (mysqli_query($con, $sql1) && mysqli_query($con, $sql2)) {

                    echo "<script>alert('Ghoshna Letter Submitted Successfully...')</script>";
                    echo "<script>window.open('awc_merit_final.php','_self')</script>";
                } else {
                    echo "<script>alert('Something went Wrong... please logout and try again')</script>";
                    echo "<script>window.open('awc_merit_final.php','_self')</script>";
                }
            }

            if (isset($_POST['maha_allot'])) {
                $district = $_SESSION['district'];
                $project_code = $_SESSION['project_code'];
                $fin_year = $_SESSION['fin_year'];
                $alo_date = $_POST['alo_date'];
                $kits = $_POST['kits'];
                $quarter = $_POST['quarter'];

                date_default_timezone_set('Asia/Kolkata');
                $added_on = date('d M,Y H:i:s a');
                $ip = $_SERVER['REMOTE_ADDR'];

                $sqler = "INSERT INTO maha_allotment_2024 VALUES('', '$district', '$project_code', '$alo_date','$fin_year', '$kits', '$quarter','allotment','$ip', '$added_on', '')";
                $resulter = mysqli_query($con, $sqler) or die("Error:database not connected");
                if ($resulter) {
                    $_SESSION['maha_allot'] = 'New Allotment Added for 2024-25 submitted.';
                    echo "<script>
                        Swal.fire({
                            title: 'Mahalakshmi Kit Allotment of $fin_year submitted',
                            icon: 'success'
                        }).then((result) => {
                            if (result.isConfirmed) {
                                window.open('mahalakshmi_stock.php', '_self');
                            }
                        });
                    </script>";
                } else {

                    echo "<script>
                        Swal.fire({
                            title: 'Something went wrong',
                            text: 'Error: 527',
                            icon: 'error'
                        }).then((result) => {
                            if (result.isConfirmed) {
                                window.open('mahalakshmi_stocks.php', '_self');
                            }
                        });
                    </script>";
                }
            }


            if (isset($_POST['maha_stats'])) {
                $district = $_SESSION['district'];
                $project_code = $_SESSION['project_code'];
                $kits = $_POST['kits'];
                $fin_year = $_POST['fin_year'];

                date_default_timezone_set('Asia/Kolkata');
                $added_on = date('d M,Y H:i:s a');
                $ip = $_SERVER['REMOTE_ADDR'];

                $sqler = "INSERT INTO maha_allotment_2024 VALUES('', '$district', '$project_code', '', '$fin_year', '$kits', '','balance','$ip', '$added_on', '')";
                $resulter = mysqli_query($con, $sqler) or die("Error:database not connected");
                if ($resulter) {
                    $_SESSION['anchal_mess'] = 'Balance submitted.';
                    $_SESSION['fin_year'] = $fin_year;
                    echo "<script>
                        Swal.fire({
                            title: 'Balance of $fin_year submitted',
                            icon: 'success'
                        }).then((result) => {
                            if (result.isConfirmed) {
                                window.open('mahalakshmi_stock.php', '_self');
                            }
                        });
                    </script>";
                } else {

                    echo "<script>
                        Swal.fire({
                            title: 'Something went wrong',
                            text: 'Error: 527',
                            icon: 'error'
                        }).then((result) => {
                            if (result.isConfirmed) {
                                window.open('mahalakshmi_stock.php', '_self');
                            }
                        });
                    </script>";
                }
            }
            if (isset($_GET['maha_id_app'])) {

                $id = $_GET['maha_id_app'];
                $quart = $_SESSION['quarter'];
                $user_ip = $_SERVER['REMOTE_ADDR'];
                date_default_timezone_set("Asia/Calcutta");
                $date = date('Y-m-d H:i:s');

                $sqler = "update mahalaxmi_demand set sec_status='Approved',cdpo_status='Approved', curr_date='$date' where sector='$id' and quarter='$quart'";

                $result = mysqli_query($con, $sqler) or die("Error:database not connected");
                if ($result) {
                    // $_SESSION['act_sub'] = 'Actual Report Submitted Successfully!.';
                    echo "<script>
            Swal.fire({
                title: 'Demand Approved ',
                icon: 'success',
                timer: 5000
            }).then((result) => {
                if (result.isConfirmed) {
                    window.open('demand_mahalakshmi.php', '_self');
                }
            });
        </script>";
                } else {

                    echo "<script>
            Swal.fire({
                title: 'Something went wrong',
                text: 'Error: 527',
                icon: 'error'
            }).then((result) => {
                if (result.isConfirmed) {
                    window.open('demand_mahalakshmi.php', '_self');
                }
            });
        </script>";
                }
            }
            if (isset($_GET['maha_id'])) {

                $id = $_GET['maha_id'];
                $quart = $_SESSION['quarter'];
                $user_ip = $_SERVER['REMOTE_ADDR'];
                date_default_timezone_set("Asia/Calcutta");
                $date = date('Y-m-d H:i:s');

                $sqler = "update mahalaxmi_demand set sec_status='Disapproved',cdpo_status='Disapproved', curr_date='$date' where sector='$id' and quarter='$quart'";

                $result = mysqli_query($con, $sqler) or die("Error:database not connected");
                if ($result) {
                    // $_SESSION['act_sub'] = 'Actual Report Submitted Successfully!.';
                    echo "<script>
            Swal.fire({
                title: 'Demand Disapproved ',
                icon: 'success',
                timer: 5000
            }).then((result) => {
                if (result.isConfirmed) {
                    window.open('demand_mahalakshmi.php', '_self');
                }
            });
        </script>";
                } else {

                    echo "<script>
            Swal.fire({
                title: 'Something went wrong',
                text: 'Error: 527',
                icon: 'error'
            }).then((result) => {
                if (result.isConfirmed) {
                    window.open('demand_mahalakshmi.php', '_self');
                }
            });
        </script>";
                }
            }
            if (isset($_POST['add_visit'])) {
                $name = $_POST['name'];
                $district = $_POST['district'];
                $project = $_POST['project'];
                $visit_date = $_POST['visit_date'];
                $venue = $_POST['venue'];
                $purpose = $_POST['purpose'];
                $visit_type = $_POST['visit_type'];
                $ins_detail = $_POST['ins_detail'];

                date_default_timezone_set('Asia/Kolkata');
                $added_on = date('d M,Y H:i:s a');
                $ip = $_SERVER['REMOTE_ADDR'];

                $sqler = "INSERT INTO visit_report VALUES('', '$name', '$district', '$project','', '$visit_date', '$venue', '$purpose','', '$visit_type', '$ins_detail', 'CDPO', '$ip', '$added_on', '')";
                $resulter = mysqli_query($con, $sqler) or die("Error:database not connected");
                if ($resulter) {
                    // Success message with SweetAlert
                    $_SESSION['tour_add_mess'] = 'New Factory Added.';
                    echo "<script>
                        Swal.fire({
                            title: 'New Tour/Visit Entry Added Successfully',
                            icon: 'success',
                            timer: 5000
                        }).then((result) => {
                            if (result.isConfirmed) {
                                window.open('report2.php', '_self');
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

            if (isset($_POST['update_mobile'])) {

                $inc_mob = $_POST['inc_mob'];
                $inc_name = $_POST['inc_name'];
                $sector = $_POST['sector'];

                $user_ip = $_SERVER['REMOTE_ADDR'];
                date_default_timezone_set("Asia/Calcutta");
                $date = date('Y-m-d H:i:s');

                $sqler = "update sector_login set sector_incharge='$inc_name', incharge_mob='$inc_mob', updated_on='$date' where sector='$sector'";

                $result = mysqli_query($con, $sqler) or die("Error:database not connected");
                if ($result) {
                    // $_SESSION['act_sub'] = 'Actual Report Submitted Successfully!.';
                    echo "<script>
            Swal.fire({
                title: 'Mobile Number Updated Successfully',
                icon: 'success',
                timer: 5000
            }).then((result) => {
                if (result.isConfirmed) {
                    window.open('our_sector.php', '_self');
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
                    window.open('our_sector.php', '_self');
                }
            });
        </script>";
                }
            }
            if (isset($_POST['update_data'])) {
                $district = $_SESSION['district'];
                $db_n = strtolower($district);
                $db_name = $db_n . '_edited';

                $id = $_POST['id'];
                $w_name = $_POST['w_name'];
                $w_mob = $_POST['w_mob'];

                $user_ip = $_SERVER['REMOTE_ADDR'];
                date_default_timezone_set("Asia/Calcutta");
                $date = date('Y-m-d H:i:s');

                $sqler = "update $db_name set worker_name='$w_name', worker_mob='$w_mob' where id='$id'";

                $result = mysqli_query($con, $sqler) or die("Error:database not connected");
                if ($result) {
                    // $_SESSION['act_sub'] = 'Actual Report Submitted Successfully!.';
                    echo "<script>
            Swal.fire({
                title: 'Name and Mobile Number Updated Successfully',
                icon: 'success',
                timer: 5000
            }).then((result) => {
                if (result.isConfirmed) {
                    window.open('our_aww.php', '_self');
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
                    window.open('our_aww.php', '_self');
                }
            });
        </script>";
                }
            }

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
            if (isset($_POST['add_nnm'])) {
                $district = $_POST['district'];
                $project_name = $_POST['project'];
                $iec_dl = $_POST['iec_dl'];
                $iec_exp = $_POST['iec_exp'];
                $iec_bal = $iec_dl - $iec_exp;

                $cbe_dl = $_POST['cbe_dl'];
                $cbe_exp = $_POST['cbe_exp'];
                $cbe_bal = $cbe_dl - $cbe_exp;

                $poshan_dl = $_POST['poshan_dl'];
                $poshan_exp = $_POST['poshan_exp'];
                $poshan_bal = $poshan_dl - $poshan_exp;

                date_default_timezone_set('Asia/Kolkata');
                $added_on = date('Y-m-d H:i:s');
                $ip = $_SERVER['REMOTE_ADDR'];

                $sqler = "INSERT INTO nnm_data VALUES('', '$district', '$project_name', '$iec_dl', '$iec_exp', '$iec_bal','$cbe_dl', '$cbe_exp', '$cbe_bal','$poshan_dl', '$poshan_exp', '$poshan_bal', '$ip', '$added_on')";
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


            // Custom Code by hansraj
            if (isset($_POST['submit_expenditure_details'])) {
                $district = $_POST['district'];
                $project_name = $_POST['project'];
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

                $sqler = "INSERT INTO poshan_abhiyan_project_details VALUES('', '$district', '$project_name', '$component','$iec_dl', '$iec_exp', '$cbe_dl', '$cbe_exp', '$poshan_dl', '$poshan_exp','$sanction_letter_no', '$sanction_date', '$ip', '$added_on')";

                $sqler1 = "update poshan_abhiyan_project set IEC_expenditure='$final_iec',CBE_expenditure='$final_cbe', Poshan_expenditure='$final_poshan' where project_name= '$project_name'";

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
                                window.open('poshan_abhiyan_project.php', '_self');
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
                                window.open('poshan_abhiyan_project.php', '_self');
                            }
                        });
                    </script>";
                }
            }
            //End of Custom Code

            ?>

        </div>
        <!-- end main content-->

    </div>


    <?php include 'bottom_links.php'; ?>
</body>

</html>