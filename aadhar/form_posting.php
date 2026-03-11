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
            include 'footer.php';

            // $db_name = $_SESSION['sdname'];
            // $sector = $_SESSION['sector'];
            // $district = $_SESSION['district'];
            // $project_code = $_SESSION['project_code'];



            if (isset($_POST['add_aadhar'])) {
                $district = $_POST['district'];
                // $project = $_POST['project'];
                $sec = $_POST['sector'];
                $sec=explode(',', $sec);
                $sector=$sec[0];
                $project=$sec[1];

                $name = $_POST['name'];
                $mob = $_POST['mob'];
                $acknowledgement = $_POST['acknowledgement'];
                $amount = $_POST['amount'];
                $a_date = $_POST['a_date'];
                $remark = $_POST['remark'];
                $status = $_POST['status'];    

                date_default_timezone_set('Asia/Kolkata');
                $added_on = date('d M,Y H:i:s a');
                $ip = $_SERVER['REMOTE_ADDR'];

                $sqler = "INSERT INTO new_aadhar VALUES('', '$district', '$project', '$sector', '$name', '$mob', '$acknowledgement','$amount','$a_date','$remark','$status','$ip', '$added_on')";
                $resulter = mysqli_query($con, $sqler) or die("Error:database not connected");
                if ($resulter) {
                    $_SESSION['visit_log_add'] = 'New Aadhar Details submitted';
                    echo "<script>
                        Swal.fire({
                            title: 'New Aadhar Details submitted Successfully...!!!',
                            icon: 'success'
                        }).then((result) => {
                            if (result.isConfirmed) {
                                window.open('new_aadhar.php', '_self');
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
                                window.open('new_aadhar.php', '_self');
                            }
                        });
                    </script>";
                }
            }
            if (isset($_POST['upadte_aadhar'])) {
                $district = $_POST['district'];
                // $project = $_POST['project'];
                $sec = $_POST['sector'];
                $sec=explode(',', $sec);
                $sector=$sec[0];
                $project=$sec[1];

                $name = $_POST['name'];
                $mob = $_POST['mob'];
                $cat = $_POST['cat'];
                $aadhar = $_POST['aadhar'];
                $amount = $_POST['amount'];
                $a_date = $_POST['a_date'];
                $remark = $_POST['remark'];
                $status = $_POST['status'];    

                date_default_timezone_set('Asia/Kolkata');
                $added_on = date('d M,Y H:i:s a');
                $ip = $_SERVER['REMOTE_ADDR'];

                $sqler = "INSERT INTO update_aadhar VALUES('','$district','$project','$sector','$name','$mob','$cat','$aadhar','$amount','$a_date','$remark','$status','$ip', '$added_on')";
                $resulter = mysqli_query($con, $sqler) or die("Error:database not connected");
                if ($resulter) {
                    $_SESSION['visit_log_update'] = 'Aadhar Details Submitted';
                    echo "<script>
                        Swal.fire({
                            title: 'Update Aadhar Details Submitted Successfully...!!!',
                            icon: 'success'
                        }).then((result) => {
                            if (result.isConfirmed) {
                                window.open('update_aadhar.php', '_self');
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
                                window.open('update_aadhar.php', '_self');
                            }
                        });
                    </script>";
                }
            }

            if (isset($_POST['maha_allot'])) {
                $alo_date = $_POST['alo_date'];
                $kits = $_POST['kits'];
                $quarter = $_POST['quarter'];

                date_default_timezone_set('Asia/Kolkata');
                $added_on = date('d M,Y H:i:s a');
                $ip = $_SERVER['REMOTE_ADDR'];

                $sqler = "INSERT INTO maha_allotment VALUES('', '$district', '$project_code', '$sector', '$alo_date', '$kits', '$quarter','allotment','$ip', '$added_on', '')";
                $resulter = mysqli_query($con, $sqler) or die("Error:database not connected");
                if ($resulter) {
                    $_SESSION['maha_allot'] = 'New Allotment Added for 2024-25 submitted.';
                    echo "<script>
                        Swal.fire({
                            title: 'Mahalakshmi Kit Allotment of 2024-25 submitted',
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
                $kits = $_POST['kits'];

                date_default_timezone_set('Asia/Kolkata');
                $added_on = date('d M,Y H:i:s a');
                $ip = $_SERVER['REMOTE_ADDR'];

                $sqler = "INSERT INTO maha_allotment VALUES('', '$district', '$project_code', '$sector', '2024-03-31', '$kits', '','balance','$ip', '$added_on', '')";
                $resulter = mysqli_query($con, $sqler) or die("Error:database not connected");
                if ($resulter) {
                    $_SESSION['anchal_mess'] = 'Balance of 2023-24 submitted.';
                    echo "<script>
                        Swal.fire({
                            title: 'Balance of 2023-24 submitted',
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


            if (isset($_POST['report'])) {
                $total_ben = $_POST['total_ben'];
                $pregnant = $_POST['pregnant'];
                $lactating = $_POST['lactating'];
                $anchal = $_POST['anchal'];
                $bal_poshan = $_POST['bal_poshan'];
                $total_kits = $_POST['total_kits'];
                $mahila_poshan = $_POST['mahila_poshan'];


                $user_ip = $_SERVER['REMOTE_ADDR'];
                date_default_timezone_set("Asia/Calcutta");
                $date = date('Y-m-d H:i:s');

                $sqler = "insert into sector_report values('','$district','$sector','$project_code','$total_ben','$pregnant','$lactating','$anchal','$bal_poshan','$total_kits','$mahila_poshan','$user_ip','$date')";
                $result = mysqli_query($con, $sqler) or die("Error:database not connected");
                if ($result) {
                    echo "<script>alert('Report Submitted Successfully...')</script>";
                    echo "<script>window.open('report.php','_self')</script>";
                } else {
                    echo "<script>alert('Something went Wrong...')</script>";
                    echo "<script>window.open('report.php','_self')</script>";
                }
            }
            if (isset($_POST['Update_report'])) {

                $total_ben = $_POST['total_ben'];
                $pregnant = $_POST['pregnant'];
                $lactating = $_POST['lactating'];
                $anchal = $_POST['anchal'];
                $bal_poshan = $_POST['bal_poshan'];
                $total_kits = $_POST['total_kits'];
                $mahila_poshan = $_POST['mahila_poshan'];


                $user_ip = $_SERVER['REMOTE_ADDR'];
                date_default_timezone_set("Asia/Calcutta");
                $date = date('Y-m-d H:i:s');

                $sqler = "update sector_report set total_ben='$total_ben',pregnant='$pregnant',lactating='$lactating',anchal='$anchal',bal_poshan='$bal_poshan',total_kits='$total_kits',mahila_poshan='$mahila_poshan' where sector='$sector'";
                $result = mysqli_query($con, $sqler) or die("Error:database not connected");
                if ($result) {
                    echo "<script>alert('Report Updated Successfully...')</script>";
                    echo "<script>window.open('report.php','_self')</script>";
                } else {
                    echo "<script>alert('Something went Wrong...')</script>";
                    echo "<script>window.open('report.php','_self')</script>";
                }
            }


            if (isset($_POST['anchal_allot'])) {
                $alo_date = $_POST['alo_date'];
                $qty = $_POST['qty'];
                $quarter = $_POST['quarter'];

                date_default_timezone_set('Asia/Kolkata');
                $added_on = date('d M,Y H:i:s a');
                $ip = $_SERVER['REMOTE_ADDR'];

                $sqler = "INSERT INTO anchal_allotment VALUES('', '$district', '$project_code', '$sector', '$alo_date', '$qty', '$quarter','allotment','$ip', '$added_on', '')";
                $resulter = mysqli_query($con, $sqler) or die("Error:database not connected");
                if ($resulter) {
                    $_SESSION['anchal_allot'] = 'New Allotment Added for 2024-25 submitted.';
                    echo "<script>
                        Swal.fire({
                            title: 'Anchal Amrit Stock Allotment of 2024-25 submitted',
                            icon: 'success'
                        }).then((result) => {
                            if (result.isConfirmed) {
                                window.open('anchal_amrit_stock.php', '_self');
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
                                window.open('anchal_amrit_stock.php', '_self');
                            }
                        });
                    </script>";
                }
            }
            if (isset($_POST['anchal_consum'])) {
                $month = $_POST['month'];
                $qty = $_POST['qty'];

                date_default_timezone_set('Asia/Kolkata');
                $added_on = date('d M,Y H:i:s a');
                $ip = $_SERVER['REMOTE_ADDR'];

                $sqler = "INSERT INTO anchal_allotment VALUES('', '$district', '$project_code', '$sector', '', '$qty', '$month','consumption','$ip', '$added_on', '')";
                $resulter = mysqli_query($con, $sqler) or die("Error:database not connected");
                if ($resulter) {
                    $_SESSION['anchal_consum'] = 'New Consumption Added for 2024-25 submitted.';
                    echo "<script>
                        Swal.fire({
                            title: 'Anchal Amrit Stock Consumption of 2024-25 submitted',
                            icon: 'success'
                        }).then((result) => {
                            if (result.isConfirmed) {
                                window.open('anchal_amrit_stock.php', '_self');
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
                                window.open('anchal_amrit_stock.php', '_self');
                            }
                        });
                    </script>";
                }
            }
            if (isset($_POST['anchal_stats'])) {
                $qty = $_POST['qty'];

                date_default_timezone_set('Asia/Kolkata');
                $added_on = date('d M,Y H:i:s a');
                $ip = $_SERVER['REMOTE_ADDR'];

                $sqler = "INSERT INTO anchal_allotment VALUES('', '$district', '$project_code', '$sector', '2024-03-31', '$qty', '','balance','$ip', '$added_on', '')";
                $resulter = mysqli_query($con, $sqler) or die("Error:database not connected");
                if ($resulter) {
                    $_SESSION['anchal_mess'] = 'Balance of 2023-24 submitted.';
                    echo "<script>
                        Swal.fire({
                            title: 'Balance of 2023-24 submitted',
                            icon: 'success'
                        }).then((result) => {
                            if (result.isConfirmed) {
                                window.open('anchal_amrit_stock.php', '_self');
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
                                window.open('anchal_amrit_stock.php', '_self');
                            }
                        });
                    </script>";
                }
            }





            if (isset($_POST['ben_reg_women'])) {
                $name = $_POST['name'];
                $dob = $_POST['dob'];
                $kit_date = $_POST['kit_date'];
                $caste_category = $_POST['caste_category'];
                $gender = $_POST['gender'];
                $ben_mob = $_POST['mobile'];
                $adhar_num = $_POST['adhar_num'];
                $del_no = $_POST['del_no'];
                $del_date = $_POST['del_date'];
                $child_born = $_POST["child_born"];
                $address = $_POST['address'];
                $awc_code = $_POST['awc_code'];
                $numChildren = $_POST["child_born"];
                $allGenders = array(); // Array to store all gender selections
            
                // Iterate over each child to retrieve their gender selection
                for ($i = 1; $i <= $numChildren; $i++) {
                    // Retrieve the gender selection for the current child
                    $genderKey = 'gender_' . $i;
                    if (isset($_POST[$genderKey])) {
                        $gender = $_POST[$genderKey]; // Gender selection (male or female)
                        $allGenders[] = $gender; // Add gender selection to the array
                    }
                }

                // Concatenate all gender selections into one value separated by commas
                $concatenatedGenders = implode(',', $allGenders);




                $sqler = "SELECT * FROM $db_name where awc_code='$awc_code'";
                $resulter = mysqli_query($con, $sqler) or die("Error:databaase not conected 123");
                while ($rower = mysqli_fetch_array($resulter)) {
                    $awc_name = $rower['awc'];
                    $awc_type = $rower['awc_type'];
                    $sector = $rower['sector'];
                    $project = $rower['project'];
                }
                $adh_wom = 0;
                $adh_chd = 0;
                $sqler = "SELECT * FROM maha_ben where adhar_num='$adhar_num'";
                $resulter = mysqli_query($con, $sqler) or die("Error:databaase not conected 123");
                while ($rower = mysqli_fetch_array($resulter)) {
                    $adh_wom++;
                }
                $sqler = "SELECT * FROM ben_child where adhar_num='$adhar_num'";
                $resulter = mysqli_query($con, $sqler) or die("Error:databaase not conected 123");
                while ($rower = mysqli_fetch_array($resulter)) {
                    $adh_chd++;
                }

                if ($adh_wom == 0 & $adh_chd == 0) {
                    date_default_timezone_set('Asia/Kolkata');
                    $added_on = date('d M,Y H:i:s a');
                    $ip = $_SERVER['REMOTE_ADDR'];

                    $sqler = "INSERT INTO maha_ben VALUES('', '$name', '$dob', '$kit_date', '$caste_category', '$ben_mob', '$adhar_num','$del_no', '$del_date', '$numChildren', '$concatenatedGenders', '$address', '$awc_name', '$awc_code', '$awc_type', '$sector', '$project', '$district', 'Active', '$ip', '$added_on', '')";
                    $resulter = mysqli_query($con, $sqler) or die("Error:database not connected");
                    if ($resulter) {
                        // Success message with SweetAlert
                        $_SESSION['ben_add_mess'] = 'New Beneficiary Added for Women Schemes.';
                        echo "<script>
                        Swal.fire({
                            title: 'New Beneficiary Added for Women Schemes Successfully',
                            icon: 'success',
                           
                        }).then((result) => {
                            if (result.isConfirmed) {
                                window.open('our_ben_w.php', '_self');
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
                                window.open('our_ben_w.php', '_self');
                            }
                        });
                    </script>";
                    }
                } else if ($adh_wom != 0 & $adh_chd == 0) {
                    echo "<script>
                    Swal.fire({
                        title: 'This Adhar Number already exists in Women Beneficiary list ',
                        text: 'Error: 527',
                        icon: 'error'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            window.open('our_ben_w.php', '_self');
                        }
                    });
                </script>";
                } else if ($adh_wom == 0 & $adh_chd != 0) {
                    echo "<script>
                    Swal.fire({
                        title: 'This Adhar Number already exists in Child Beneficiary list ',
                        text: 'Error: 528',
                        icon: 'error'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            window.open('our_ben_w.php', '_self');
                        }
                    });
                </script>";
                } else {
                    echo "<script>
                    Swal.fire({
                        title: 'This Adhar Number already exists in both Women Child Beneficiary list ',
                        text: 'Error: 529',
                        icon: 'error'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            window.open('our_ben_w.php', '_self');
                        }
                    });
                </script>";
                }
            }
            if (isset($_POST['ben_reg_child'])) {
                $name = $_POST['name'];
                $dob = $_POST['dob'];
                $caste_category = $_POST['caste_category'];
                $gender = $_POST['gender'];
                $mobile = $_POST['mobile'];
                $adhar_num = $_POST['adhar_num'];
                $address = $_POST['address'];
                $awc_code = $_POST['awc_code'];

                $selectedSchemes = $_POST['scheme']; // This is an array
                $schemesString = implode(",", $selectedSchemes); // Concatenate using a comma

                $sqler = "SELECT * FROM $db_name where awc_code='$awc_code'";
                $resulter = mysqli_query($con, $sqler) or die("Error:databaase not conected 123");
                while ($rower = mysqli_fetch_array($resulter)) {
                    $awc_name = $rower['awc'];
                    $awc_type = $rower['awc_type'];
                    $sector = $rower['sector'];
                    $project = $rower['project'];
                }
                $adh_wom = 0;
                $adh_chd = 0;
                $sqler = "SELECT * FROM ben_women where adhar_num='$adhar_num'";
                $resulter = mysqli_query($con, $sqler) or die("Error:databaase not conected 123");
                while ($rower = mysqli_fetch_array($resulter)) {
                    $adh_wom++;
                }
                $sqler = "SELECT * FROM ben_child where adhar_num='$adhar_num'";
                $resulter = mysqli_query($con, $sqler) or die("Error:databaase not conected 123");
                while ($rower = mysqli_fetch_array($resulter)) {
                    $adh_chd++;
                }
                if ($adh_wom == 0 & $adh_chd == 0) {
                    date_default_timezone_set('Asia/Kolkata');
                    $added_on = date('d M,Y H:i:s a');
                    $ip = $_SERVER['REMOTE_ADDR'];

                    $sqler = "INSERT INTO ben_child VALUES('', '$name', '$dob', '$caste_category', '$gender', '$mobile', '$adhar_num','$schemesString', '$address', '$awc_name', '$awc_code', '$awc_type', '$sector', '$project', '$district', 'Active', '$ip', '$added_on', '')";
                    $resulter = mysqli_query($con, $sqler) or die("Error:database not connected");
                    if ($resulter) {
                        // Success message with SweetAlert
                        $_SESSION['ben_add_mess'] = 'New Child Added.';
                        echo "<script>
                        Swal.fire({
                            title: 'New Child Added Successfully',
                            icon: 'success',
                            timer: 5000
                        }).then((result) => {
                            if (result.isConfirmed) {
                                window.open('our_ben.php', '_self');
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
                                window.open('our_ben.php', '_self');
                            }
                        });
                    </script>";
                    }
                } else if ($adh_wom != 0 & $adh_chd == 0) {
                    echo "<script>
                    Swal.fire({
                        title: 'This Adhar Number already exists in Women Beneficiary list ',
                        text: 'Error: 527',
                        icon: 'error'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            window.open('our_ben_w.php', '_self');
                        }
                    });
                </script>";
                } else if ($adh_wom == 0 & $adh_chd != 0) {
                    echo "<script>
                    Swal.fire({
                        title: 'This Adhar Number already exists in Child Beneficiary list ',
                        text: 'Error: 527',
                        icon: 'error'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            window.open('our_ben_w.php', '_self');
                        }
                    });
                </script>";
                }
            }
            if (isset($_POST['child_ben_add'])) {
                $name = $_POST['name'];
                $dob = $_POST['dob'];
                $caste_category = $_POST['caste_category'];
                $gender = $_POST['gender'];
                $mobile = $_POST['ben_mob'];
                $adhar_num = $_POST['adhar_num'];
                $address = $_POST['address'];
                $awc_name = $_POST['awc_name'];
                $awc_code = $_POST['awc_code'];
                $awc_type = $_POST['awc_type'];
                $sector = $_POST['sector'];
                $project = $_POST['project'];
                $district = $_POST['district'];

                $anchal_amrit = $_POST['anchal_amrit'];
                $bal_poshan = $_POST['bal_poshan'];

                $sch_anchal = 0;
                $sch_bal = 0;

                $sqler = "SELECT * FROM sch_amrit_anchal where adhar_num='$adhar_num'";
                $resulter = mysqli_query($con, $sqler) or die("Error:databaase not conected 123");
                while ($rower = mysqli_fetch_array($resulter)) {
                    $sch_anchal++;
                }
                $sqler = "SELECT * FROM sch_bal_poshan where adhar_num='$adhar_num'";
                $resulter = mysqli_query($con, $sqler) or die("Error:databaase not conected 123");
                while ($rower = mysqli_fetch_array($resulter)) {
                    $sch_bal++;
                }
                if ($sch_anchal == 0 & $sch_bal == 0) {
                    date_default_timezone_set('Asia/Kolkata');
                    $added_on = date('d M,Y H:i:s a');
                    $ip = $_SERVER['REMOTE_ADDR'];
                    if ($anchal_amrit)
                        $sqler = "INSERT INTO sch_amrit_anchal VALUES('', '$name', '$dob', '$caste_category', '$gender', '$mobile', '$adhar_num', '$address', '$awc_name', '$awc_code', '$awc_type', '$sector', '$project', '$district', 'Active', '$ip', '$added_on', '')";
                    $resulter = mysqli_query($con, $sqler) or die("Error:database not connected");

                    $sqler1 = "INSERT INTO sch_bal_poshan VALUES('', '$name', '$dob', '$caste_category', '$gender', '$mobile', '$adhar_num', '$address', '$awc_name', '$awc_code', '$awc_type', '$sector', '$project', '$district', 'Active', '$ip', '$added_on', '')";
                    $resulter1 = mysqli_query($con, $sqler1) or die("Error:database not connected");
                    if ($resulter) {
                        // Success message with SweetAlert
                        $_SESSION['cben_add_mess'] = 'New Child Beneficiary added to Scheme(s)';
                        echo "<script>
                        Swal.fire({
                            title: 'New Child Beneficiary added to Scheme Successfully',
                            icon: 'success',
                            timer: 5000
                        }).then((result) => {
                            if (result.isConfirmed) {
                                window.open('benef_child.php', '_self');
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
                                window.open('benef_child.php', '_self');
                            }
                        });
                    </script>";
                    }
                } else if ($sch_anchal != 0 & $sch_bal == 0) {
                    echo "<script>
                    Swal.fire({
                        title: 'This Adhar Number already exists in Women Beneficiary list ',
                        text: 'Error: 527',
                        icon: 'error'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            window.open('benef_child.php', '_self');
                        }
                    });
                </script>";
                } else if ($sch_anchal == 0 & $sch_bal != 0) {
                    echo "<script>
                    Swal.fire({
                        title: 'This Adhar Number already exists in Child Beneficiary list ',
                        text: 'Error: 527',
                        icon: 'error'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            window.open('benef_child.php', '_self');
                        }
                    });
                </script>";
                }
            }

            ?>


<!--- Custom Code by vishal -------->
<?php
                                           if(isset($_POST['mahila_posh_demand']))
                                           {
                                            $district=$_SESSION['district'];
                                            $sdname=$_SESSION['sdname'];
                                            $sector=$_SESSION['sector'];
                                            $eggs=$_POST['eggs'];
                                            $khajur=$_POST['khajur'];
                                            $quarter=$_POST['quarter'];
                                            $sql="insert into mahila_posh_demand values('','$district','$sdname','$sector','$eggs','$khajur','$quarter')";
                                            $result=mysqli_query($con, $sql)or die("Error:database not connected");
                                            if ($result) {
                                                
                                                echo "<script>
                                                    Swal.fire({
                                                        title: 'Information Submitted Successfully',
                                                        icon: 'success'
                                                    }).then((result) => {
                                                        if (result.isConfirmed) {
                                                            window.open('demand_mahila_posh.php', '_self');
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
                                                            window.open('demand_mahila_posh.php', '_self');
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