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
            include // 'footer.php';

                $db_name = $_SESSION['sdname'];
            $sector = $_SESSION['sector'];
            $district = $_SESSION['district'];
            $project_code = $_SESSION['project_code'];
            $project_name = $_SESSION['project_name'];
            $sector_incharge = $_SESSION['sector_incharge'];



            if (isset($_POST['update_profile'])) {
                $sector_incharge = $_POST['sector_incharge'];
                $password = $_POST['password'];
                $conf_pass = $_POST['conf_pass'];
                $incharge_mob = $_POST['incharge_mob'];

                $user_ip = $_SERVER['REMOTE_ADDR'];
                date_default_timezone_set("Asia/Calcutta");
                $date = date('Y-m-d H:i:s');
                if ($password == $conf_pass) {
                    $sqler = "update sector_login set sector_incharge='$sector_incharge', password='$password',incharge_mob='$incharge_mob', updated_on='$date' where sector='$sector'";
                    $result = mysqli_query($con, $sqler) or die("Error:database not connected");
                    if ($result) {
                        // $_SESSION['act_sub'] = 'Actual Report Submitted Successfully!.';
                        echo "<script>
            Swal.fire({
                title: 'Profile details updated for Sector : $sector',
                icon: 'success',
                timer: 5000
            }).then((result) => {
                if (result.isConfirmed) {
                    window.open('profile.php', '_self');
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
                    // Error message with SweetAlert
                    echo "<script>
            Swal.fire({
                title: 'Password and Confirm password do not match',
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

            if (isset($_POST['add_helper'])) {

                $district = $_SESSION['district'];
                $sdname = $_SESSION['sdname'];
                $project_name = $_SESSION['project_name'];
                $project_code = $_SESSION['project_code'];
                $sector = $_SESSION['sector'];

                $code2 = "center123";
                $rts = 0;

                $awc_name = $_POST['awc_name'];
                $awc_code = $_POST['awc_code'];
                $filer_name = $_POST['filer_name'];
                $filer_mob = $_POST['filer_mob'];
                $adhar_no = $_POST['adhar_no'];

                $sqler = "SELECT MAX(CAST(SUBSTRING(form_id, 6) AS UNSIGNED)) AS max_id FROM awh_step1";
                $resulter = mysqli_query($con, $sqler) or die("Error 101: Database not connected");

                $row = mysqli_fetch_assoc($resulter);
                $last_form_number = isset($row['max_id']) ? (int) $row['max_id'] : 0;

                $next_form_number = $last_form_number + 1;
                $form_id = 'AWH/' . str_pad($next_form_number, 6, '0', STR_PAD_LEFT);

                $sql1 = "INSERT INTO awh_step1 (form_id, adhar_no, filer_name, filer_mob, work_type, awc_name, awc_code, district, project_name, sector, status, added_on) VALUES ('$form_id','$adhar_no', '$filer_name', '$filer_mob', 'AWH', '$awc_name', '$awc_code', '$district', '$project_code', '$sector', 'Active', CURRENT_TIMESTAMP)";

                $sql2 = "INSERT INTO awh_step2 (form_id, adhar_no, awc_name, awc_code) VALUES ('$form_id', '$adhar_no', '$awc_name', '$awc_code')";

                $sql3 = "INSERT INTO awh_step3 (form_id, adhar_no, awc_name, awc_code) VALUES ('$form_id', '$adhar_no', '$awc_name', '$awc_code')";

                // $result = mysqli_query($con, $sql);
                $result1 = mysqli_query($con, $sql1);
                $result2 = mysqli_query($con, $sql2);
                $result3 = mysqli_query($con, $sql3);
                if ($result1 && $result2 && $result3) {
                    echo "<script>
                        Swal.fire({
                            title: 'Angwadi Helper Added Successfully',
                            icon: 'success'
                        }).then((result) => {
                            if (result.isConfirmed) {
                                window.open('our_awh.php', '_self');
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
                                window.open('our_awh.php', '_self');
                            }
                        });
                    </script>";
                }
            }

            if (isset($_POST['add_worker'])) {

                $district = $_SESSION['district'];
                $sdname = $_SESSION['sdname'];
                $project_name = $_SESSION['project_name'];
                $project_code = $_SESSION['project_code'];
                $sector = $_SESSION['sector'];

                $code2 = "center123";
                $rts = 0;

                $awc_name = $_POST['awc_name'];
                $awc_code = $_POST['awc_code'];
                $filer_name = $_POST['filer_name'];
                $filer_mob = $_POST['filer_mob'];
                $adhar_no = $_POST['adhar_no'];

                $sqler = "SELECT MAX(CAST(SUBSTRING(form_id, 6) AS UNSIGNED)) AS max_id FROM aww_step1";
                $resulter = mysqli_query($con, $sqler) or die("Error 101: Database not connected");

                $row = mysqli_fetch_assoc($resulter);
                $last_form_number = isset($row['max_id']) ? (int) $row['max_id'] : 0;

                $next_form_number = $last_form_number + 1;
                $form_id = 'AWW/' . str_pad($next_form_number, 6, '0', STR_PAD_LEFT);

                $sql1 = "INSERT INTO aww_step1 (form_id, adhar_no, filer_name, filer_mob, work_type, awc_name, awc_code, district, project_name, sector, status, added_on) VALUES ('$form_id','$adhar_no', '$filer_name', '$filer_mob', 'AWW', '$awc_name', '$awc_code', '$district', '$project_code', '$sector', 'Active', CURRENT_TIMESTAMP)";

                $sql2 = "INSERT INTO aww_step2 (form_id, adhar_no, awc_name, awc_code) VALUES ('$form_id', '$adhar_no', '$awc_name', '$awc_code')";

                $sql3 = "INSERT INTO aww_step3 (form_id, adhar_no, awc_name, awc_code) VALUES ('$form_id', '$adhar_no', '$awc_name', '$awc_code')";

                // $result = mysqli_query($con, $sql);
                $result1 = mysqli_query($con, $sql1);
                $result2 = mysqli_query($con, $sql2);
                $result3 = mysqli_query($con, $sql3);
                if ($result1 && $result2 && $result3) {
                    echo "<script>
                        Swal.fire({
                            title: 'Angwadi Worker Added Successfully',
                            icon: 'success'
                        }).then((result) => {
                            if (result.isConfirmed) {
                                window.open('our_aww.php', '_self');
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
                                window.open('our_aww.php', '_self');
                            }
                        });
                    </script>";
                }
            }



            if (isset($_GET['del_anchal'])) {
                $del_anchal = $_GET['del_anchal'];
                $sqler = "DELETE FROM anchal_allotment WHERE id='$del_anchal'";
                $result = mysqli_query($con, $sqler) or die("Error:database not connected");

                if ($result) {
                    echo "<script>
            Swal.fire({
                title: 'प्रविष्टि स्थायी रूप से सफलतापूर्वक हटा दी गई...',
                icon: 'success',
                timer: 5000
            }).then((result) => {
                window.location.href = 'anchal_amrit_stock.php';
            });
        </script>";
                } else {
                    echo "<script>
            Swal.fire({
                title: 'Something went wrong',
                text: 'Error: 527',
                icon: 'error'
            }).then((result) => {
                window.location.href = 'anchal_amrit_stock.php';
            });
        </script>";
                }
            }

            if (isset($_POST['anchal_amrit_demand'])) {
                $district = $_SESSION['district'];
                $sdname = $_SESSION['sdname'];
                $sector = $_SESSION['sector'];
                $beneficiary = $_POST['beneficiary'];
                $milk = $_POST['milk'];
                $month = $_POST['month'];
                $sql = "insert into anchal_amrit_demand values(NULL,'$district','$sdname','$sector','$beneficiary','$milk','$month')";
                $result = mysqli_query($con, $sql) or die("Error:database not connected");
                if ($result) {

                    echo "<script>
                                                    Swal.fire({
                                                        title: 'Information Submitted Successfully',
                                                        icon: 'success'
                                                    }).then((result) => {
                                                        if (result.isConfirmed) {
                                                            window.open('demand_anchal_amrit.php', '_self');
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
                                                            window.open('demand_anchal_amrit.php', '_self');
                                                        }
                                                    });
                                                </script>";
                }
            }


            /*** Update Code ***/
            if (isset($_POST['ben_update_women'])) {

                $fin_year = $_POST['fin_year'];
                $ben_id = $_POST['ben_id'];
                $name = $_POST['name'];
                $dob = $_POST['dob'];
                $kit_date = $_POST['kit_date'];
                $caste_category = $_POST['caste_category'];
                $ben_mob = $_POST['ben_mob'];
                $adhar_num = $_POST['adhar_num'];
                $del_date = $_POST['del_date'];
                $del_no = $_POST['del_no'];
                $awc_code = $_POST['awc_code'];
                $address = $_POST['address'];

                $child_born = $_POST["child_born"];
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
                $sqler = "SELECT * FROM maha_ben_2024 where adhar_num='$adhar_num'";
                $resulter = mysqli_query($con, $sqler) or die("Error:databaase not conected 123");
                while ($rower = mysqli_fetch_array($resulter)) {
                    $adh_wom++;
                }
                $sqler = "SELECT * FROM ben_child where adhar_num='$adhar_num'";
                $resulter = mysqli_query($con, $sqler) or die("Error:databaase not conected 123");
                while ($rower = mysqli_fetch_array($resulter)) {
                    $adh_chd++;
                }

                if ($adh_wom <= 1 & $adh_chd <= 1) {

                    $user_ip = $_SERVER['REMOTE_ADDR'];
                    date_default_timezone_set("Asia/Calcutta");
                    $date = date('Y-m-d H:i:s');

                    $kit_month1 = date("M", strtotime($kit_date));

                    $sqler = "update maha_ben_2024 set name='$name', dob='$dob', fin_year='$fin_year', month='$kit_month1', kit_date='$kit_date',caste_category='$caste_category',ben_mob='$ben_mob',adhar_num='$adhar_num',del_date='$del_date',del_no='$del_no', child_born='$numChildren', child_gender='$concatenatedGenders' ,awc_type='$awc_type',awc_name='$awc_name',awc_code='$awc_code',address='$address', updated_on='$date', status='Pending' where id='$ben_id'";

                    $resulter = mysqli_query($con, $sqler) or die("Error:database not connected");
                    if ($resulter) {
                        // Success message with SweetAlert
                        // $_SESSION['ben_add_mess'] = 'New Beneficiary Added for Women Schemes.';
                        echo "<script>
                        Swal.fire({
                            title: 'Beneficiary details for Mahalakshmi kit Distribution Updated Successfully',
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
            /** End Update Code ***/

            if (isset($_GET['del_maha_ben'])) {
                $del_maha_ben = $_GET['del_maha_ben'];
                $sqler = "DELETE FROM maha_ben WHERE id='$del_maha_ben'";
                $result = mysqli_query($con, $sqler) or die("Error:database not connected");

                if ($result) {
                    echo "<script>
                        Swal.fire({
                            title: 'प्रविष्टि स्थायी रूप से सफलतापूर्वक हटा दी गई...',
                            icon: 'success',
                            timer: 5000
                        }).then((result) => {
                            window.location.href = 'our_ben_w.php';
                        });
                    </script>";
                } else {
                    echo "<script>
                        Swal.fire({
                            title: 'Something went wrong',
                            text: 'Error: 527',
                            icon: 'error'
                        }).then((result) => {
                            window.location.href = 'our_ben_w.php';
                        });
                    </script>";
                }
            }
            if (isset($_POST['add_visit'])) {
                $district = $_POST['district'];
                $project = $_POST['project'];
                $sector = $_POST['sector'];
                $supervisor = $_POST['supervisor'];
                $source = $_POST['source'];
                $destination = $_POST['destination'];
                $from_date = $_POST['from_date'];
                $to_date = $_POST['to_date'];
                $purpose = $_POST['purpose'];
                $no_days = $_POST['no_days'];
                $expense = $_POST['expense'];
                $activity = $_POST['activity'];


                $allowTypes = array('jpg', 'xls', 'xlsx', 'pdf');
                $disallowed_types = array("bat", "exe", "cmd");
                $targetDir = '../tour_img/';
                $imgPdf_arr = array();
                foreach ($_FILES['file']['name'] as $key => $val) {
                    $file = $_FILES['file']['name'][$key];
                    $temp = $_FILES['file']['tmp_name'][$key];
                    $file_size = $_FILES['file']['size'][$key];
                    $file_type = $_FILES['file']['type'][$key];
                    $error = $_FILES['file']['error'][$key];
                    $fileName = basename($_FILES['file']['name'][$key]);

                    $tempimg4 = explode(".", $fileName);
                    $fileName = rand(100, 9999) . '.' . end($tempimg4);
                    $targetFilePath = $targetDir . $fileName;

                    $file_extension = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
                    if (!in_array($file_extension, $allowTypes)) {
                        echo "Invalid file type. Allowed types: " . implode(", ", $allowTypes);
                    } elseif (in_array($file_extension, $disallowed_types)) {
                        echo "File type not allowed.";
                    } else {
                        $fileType = pathinfo($targetFilePath, PATHINFO_EXTENSION);
                        if (in_array($fileType, $allowTypes)) {
                            if (move_uploaded_file($_FILES['file1']['tmp_name'][$key], $targetFilePath)) {
                                $imgPdf_arr[] = $targetFilePath;

                                date_default_timezone_set('Asia/Kolkata');
                                $added_on = date('d M,Y H:i:s a');
                                $ip = $_SERVER['REMOTE_ADDR'];

                                $sqler = "INSERT INTO visit_log VALUES(NULL, '$district', '$project', '$sector', '$supervisor', '$source', '$destination','$from_date','$to_date', '$purpose','file', '$no_days', '$expense', '$activity','show','$ip', '$added_on', NULL)";
                                $resulter = mysqli_query($con, $sqler) or die("Error:database not connected");
                                if ($resulter) {
                                    $_SESSION['visit_log_add'] = 'New Visit / Tour Log ';
                                    echo "<script>
                        Swal.fire({
                            title: 'New Visit / Tour Log of 2024-25 submitted',
                            icon: 'success'
                        }).then((result) => {
                            if (result.isConfirmed) {
                                window.open('report2.php', '_self');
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
                                window.open('report2.php', '_self');
                            }
                        });
                    </script>";
                                }
                            }
                        }
                    }
                }
            }






            if (isset($_POST['maha_allot'])) {
                $alo_date = $_POST['alo_date'];
                $kits = $_POST['kits'];
                $quarter = $_POST['quarter'];

                date_default_timezone_set('Asia/Kolkata');
                $added_on = date('d M,Y H:i:s a');
                $ip = $_SERVER['REMOTE_ADDR'];

                $sqler = "INSERT INTO maha_allotment VALUES(NULL, '$district', '$project_code', '$sector', '$alo_date', '$kits', '$quarter','allotment','$ip', '$added_on', NULL)";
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

                $sqler = "INSERT INTO maha_allotment VALUES(NULL, '$district', '$project_code', '$sector', '2024-03-31', '$kits', NULL,'balance','$ip', '$added_on', NULL)";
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

                $sqler = "insert into sector_report values(NULL,'$district','$sector','$project_code','$total_ben','$pregnant','$lactating','$anchal','$bal_poshan','$total_kits','$mahila_poshan','$user_ip','$date')";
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

                $sqler = "INSERT INTO anchal_allotment VALUES(NULL, '$district', '$project_code', '$sector', '$alo_date', '$qty', '$quarter','allotment','$ip', '$added_on', NULL)";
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

                $sqler = "INSERT INTO anchal_allotment VALUES(NULL, '$district', '$project_code', '$sector', NULL, '$qty', '$month','consumption','$ip', '$added_on', NULL)";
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

                $sqler = "INSERT INTO anchal_allotment VALUES(NULL, '$district', '$project_code', '$sector', '2024-03-31', '$qty', NULL,'balance','$ip', '$added_on', NULL)";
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


/*if (isset($_POST['ben_reg_women'])) {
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
                $sqler = "SELECT * FROM maha_ben_2024 where adhar_num='$adhar_num'";
                $resulter = mysqli_query($con, $sqler) or die("Error:databaase not conected 123");
                while ($rower = mysqli_fetch_array($resulter)) {
                    $adh_wom++;
                }
                $sqler = "SELECT * FROM ben_child where adhar_num='$adhar_num'";
                $resulter = mysqli_query($con, $sqler) or die("Error:databaase not conected 123");
                while ($rower = mysqli_fetch_array($resulter)) {
                    $adh_chd++;
                }

                if ($adh_wom <= 1 & $adh_chd <= 1) {
                    date_default_timezone_set('Asia/Kolkata');
                    $added_on = date('d M,Y H:i:s a');
                    $ip = $_SERVER['REMOTE_ADDR'];

                    $sqler = "INSERT INTO maha_ben_2024 VALUES(NULL, '$name', '$dob', '$kit_date', '$caste_category', '$ben_mob', '$adhar_num','$del_no', '$del_date', '$numChildren', '$concatenatedGenders', '$address', '$awc_name', '$awc_code', '$awc_type', '$sector', '$project', '$district', 'Active', '$ip', '$added_on', NULL)";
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
}*/
            /*** Update Code ***/

            if (isset($_POST['ben_reg_women'])) {
                // $kit_month = $_POST['kit_month'];
                $fin_year = $_POST['fin_year'];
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
                $sqler = "SELECT * FROM maha_ben_2024 where adhar_num='$adhar_num'";
                $resulter = mysqli_query($con, $sqler) or die("Error:databaase not conected 123");
                while ($rower = mysqli_fetch_array($resulter)) {
                    $adh_wom++;
                }
                $sqler = "SELECT * FROM ben_child where adhar_num='$adhar_num'";
                $resulter = mysqli_query($con, $sqler) or die("Error:databaase not conected 123");
                while ($rower = mysqli_fetch_array($resulter)) {
                    $adh_chd++;
                }

                if ($adh_wom <= 1 & $adh_chd <= 1) {
                    date_default_timezone_set('Asia/Kolkata');
                    $added_on = date('d M,Y H:i:s a');
                    $ip = $_SERVER['REMOTE_ADDR'];

                    $kit_month1 = date("M", strtotime($kit_date));

                    $sqler = "INSERT INTO maha_ben_2024 VALUES(NULL, '$name', '$dob', '$kit_month1', '$fin_year', '$kit_date', '$caste_category', '$ben_mob', '$adhar_num','$del_no', '$del_date', '$numChildren', '$concatenatedGenders', '$address', '$awc_name', '$awc_code', '$awc_type', '$sector', '$project', '$district', 'Active', '$ip', '$added_on', '')";
                    $resulter = mysqli_query($con, $sqler) or die("Error:database not connected");
                    if ($resulter) {
                        // Success message with SweetAlert
                        $_SESSION['ben_add_mess'] = 'New Beneficiary Added for Women Schemes.';
                        echo "<script>
                        Swal.fire({
                            title: 'New Beneficiary Added for Mahalakshmi Kit Scheme Successfully',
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
            /** End of Update Code ***/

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

                    $sqler = "INSERT INTO ben_child VALUES(NULL, '$name', '$dob', '$caste_category', '$gender', '$mobile', '$adhar_num','$schemesString', '$address', '$awc_name', '$awc_code', '$awc_type', '$sector', '$project', '$district', 'Active', '$ip', '$added_on', NULL)";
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
                        $sqler = "INSERT INTO sch_amrit_anchal VALUES(NULL, '$name', '$dob', '$caste_category', '$gender', '$mobile', '$adhar_num', '$address', '$awc_name', '$awc_code', '$awc_type', '$sector', '$project', '$district', 'Active', '$ip', '$added_on', NULL)";
                    $resulter = mysqli_query($con, $sqler) or die("Error:database not connected");

                    $sqler1 = "INSERT INTO sch_bal_poshan VALUES(NULL, '$name', '$dob', '$caste_category', '$gender', '$mobile', '$adhar_num', '$address', '$awc_name', '$awc_code', '$awc_type', '$sector', '$project', '$district', 'Active', '$ip', '$added_on', NULL)";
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
            if (isset($_POST['actual_sub'])) {
                $sch_id = $_POST['sch_id'];
                if (isset($_POST['extra'])) {
                    $extra = $_POST['extra'];
                } else {
                    $extra = '-';
                }
                $remark = $_POST['remarks'];
                $tempup_photo = explode(".", $_FILES["up_photo"]["name"]);
                $exten = end($tempup_photo);

                if (isset($_FILES["up_photo"]) && $_FILES["up_photo"]["error"] == UPLOAD_ERR_OK) {
                    $tempup_photo = explode('.', $_FILES["up_photo"]["name"]);
                    $up_photo = rand(1000, 99999999999) . '.' . end($tempup_photo);
                    move_uploaded_file($_FILES["up_photo"]["tmp_name"], "assets/doc/" . $up_photo);
                } else {
                    $up_photo = '-';
                }
                $sql1 = "update super_schedule set up_photo='$up_photo',remarks='$remark',extra='$extra',status='Completed' where id='$sch_id'";

                if (mysqli_query($con, $sql1)) {
                    $_SESSION['act_sub'] = 'Actual Report Submitted Successfully!.';
                    echo "<script>
            Swal.fire({
                title: 'Actual Tour/Visit Entry Added Successfully',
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

            if (isset($_POST['sub_schedule'])) {
                $month = $_POST['month'];
                date_default_timezone_set('Asia/Kolkata');
                $added_on = date('d M,Y H:i:s a');
                $ip = $_SERVER['REMOTE_ADDR'];
                $status = 'Pending';

                foreach ($_POST['purpose'] as $day => $purpose) {
                    $visit_to = $_POST['visit_to'][$day];
                    $description = $_POST['descrip'][$day];
                    $formattedDate = $_POST['visit_date'][$day];

                    // Make sure these variables are set correctly
                    // $district = ...;
                    // $project_name = ...;
                    // $sector = ...;
                    // $sector_incharge = ...;

                    $stmt = $con->prepare("INSERT INTO super_schedule (district, project, sector, super_inc, visit_date, month, purpose, visit_to, descrip, status, ip, added_on) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");

                    if ($stmt === false) {
                        die('Prepare failed: ' . htmlspecialchars($con->error));
                    }

                    $stmt->bind_param("ssssssssssss", $district, $project_name, $sector, $sector_incharge, $formattedDate, $month, $purpose, $visit_to, $description, $status, $ip, $added_on);

                    if ($stmt->execute() === false) {
                        die('Execute failed: ' . htmlspecialchars($stmt->error));
                    }
                }

                if ($stmt) {
                    $stmt->close();
                    $con->close();

                    $_SESSION['tour_add_mess'] = 'New Factory Added.';
                    echo "<script>
        Swal.fire({
            title: 'New Tour/Visit Entry Added Successfully',
            icon: 'success',
            timer: 5000
        }).then((result) => {
            if (result.isConfirmed) {
                window.open('report1.php', '_self');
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
                window.open('report1.php', '_self');
            }
        });
        </script>";
                }
            }


            ?>


            <!--- Custom Code by vishal -------->
            <?php
            /**************Mahila Poshan  demand/distribution****************************** */

            if (isset($_POST['m_p_demand'])) {

                $district = $_SESSION['district'];
                $sdname = $_SESSION['sdname'];
                $project_name = $_SESSION['project_name'];
                $sector = $_SESSION['sector'];
                $fin_yr = $_POST['fin_yr'];
                $qtr_dmd = $_POST['qtr_dmd'];
                $old_bal = $_POST['old_bal'];

                $khajur_bene = $_POST['khajur_bene'];
                $egg_bene = $_POST['egg_bene'];
                $tot_noteat_egg_bene = $_POST['tot_noteat_egg_bene'];
                $sec_status = "Pending";
                $rts = 0;
                date_default_timezone_set("Asia/Calcutta");

                $date = date('Y-m-d H:i:s');

                $sql = "select * from m_p_demand where project_name='$project_name' and sector='$sector' and qtr_dmd='$qtr_dmd' and fin_yr='$fin_yr'";
                $result = mysqli_query($con, $sql) or die("Error:database not connected");
                if (mysqli_num_rows($result) > 0) {
                    while ($row = mysqli_fetch_array($result)) {
                        $qtr = $row['qtr_dmd'];
                        $rts++;
                    }

                    if ($qtr == $qtr_dmd && $rts != 0) {
                        echo "<script>alert('This Qtr Demand already submitted')</script>";
                        echo "<script>window.open('demand_mahila_poshan_final.php', '_self')</script>";
                    }
                } else {
                    $sql = "INSERT INTO m_p_demand ( id, district, sdname, project_name, sector, fin_yr, qtr_dmd, old_bal, khajur_bene, egg_bene, tot_noteat_egg_bene, sec_status, remark_cdpo, cdpo_status, remark_dpo, dir_status, dir_remark, curr_date ) VALUES ( NULL, '$district', '$sdname', '$project_name', '$sector', '$fin_yr', '$qtr_dmd', '$old_bal', '$khajur_bene', '$egg_bene', '$tot_noteat_egg_bene', '$sec_status', NULL, 'Pending', NULL, 'Pending',NULL,'$date')";
                    $result = mysqli_query($con, $sql) or die('Error:database not connected');
                    if ($result) {

                        echo "<script>
                        Swal.fire({
                            title: 'Information Submitted Successfully',
                            icon: 'success'
                        }).then((result) => {
                            if (result.isConfirmed) {
                                window.open('demand_mahila_poshan_final.php', '_self');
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
                                window.open('demand_mahila_poshan_final.php', '_self');
                            }
                        });
                    </script>";
                    }
                }
            }
            /// #########----- Bal Poshan Demand ----------################///

            if (isset($_POST['b_p_demand'])) {

                $district = $_SESSION['district'];
                $sdname = $_SESSION['sdname'];
                $project_name = $_SESSION['project_name'];
                $sector = $_SESSION['sector'];
                $fin_yr = $_POST['fin_yr'];
                $qtr_dmd = $_POST['qtr_dmd'];
                $old_bal = $_POST['old_bal'];
                $kela_chips_bene = $_POST['kela_chips_bene'];
                $egg_bene = $_POST['egg_bene'];
                $not_eat_egg_bene = $_POST['not_eat_egg_bene'];
                date_default_timezone_set("Asia/Calcutta");

                $date = date('Y-m-d H:i:s');
                $sec_status = "Pending";
                $rts = 0;
                $sql = "select * from b_p_demand where project_name='$project_name' and sector='$sector' and qtr_dmd='$qtr_dmd' and fin_yr='$fin_yr'";
                $result = mysqli_query($con, $sql) or die("Error:database not connected");
                if (mysqli_num_rows($result) > 0) {
                    while ($row = mysqli_fetch_array($result)) {
                        $qtr = $row['qtr_dmd'];
                        $rts++;
                    }
                    if ($qtr == $qtr_dmd and $rts != 0 and $fin_yr == $fin_year) {
                        echo "<script>alert('इस महीने या वर्ष का वितरण पहले ही जमा किया जा चुका है! कृपया महीना या वर्ष बदलें।')</script>";
                        echo "<script>window.open('demand_bal_poshan.php', '_self')</script>";
                    }
                } else {
                    $sql = "INSERT INTO b_p_demand ( id, district, sdname, project_name, sector, fin_yr, qtr_dmd, old_bal, kela_chips_bene, egg_bene, not_eat_egg_bene, sec_status, remark_cdpo, cdpo_status, remark_dpo, dir_status, dir_remark, curr_date ) VALUES ( NULL, '$district', '$sdname', '$project_name', '$sector', '$fin_yr', '$qtr_dmd', '$old_bal', '$kela_chips_bene', '$egg_bene', '$not_eat_egg_bene', '$sec_status', NULL, 'Pending', NULL, 'Pending',NULL,'$date')";
                    $result = mysqli_query($con, $sql) or die('Error:database not connected');
                    if ($result) {

                        echo "<script>
                    Swal.fire({
                        title: 'Information Submitted Successfully',
                        icon: 'success'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            window.open('demand_bal_poshan.php', '_self');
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
                            window.open('demand_bal_poshan.php', '_self');
                        }
                    });
                </script>";
                    }
                }
            }

            ///---#######----- End of Bal Poshan -------#######------//

            //custom code of mahila posh distribution     
            if (isset($_POST['m_p_distribution'])) {
                // Initialize session variables
                $district = $_SESSION['district'];
                $sdname = $_SESSION['sdname'];
                $project_name = $_SESSION['project_name'];
                $sector = $_SESSION['sector'];

                // Initialize form inputs
                $fin_yr = $_POST['fin_yr'];
                $qtr_dmd = $_POST['qtr_dmd'];
                $alot_khajur = $_POST['alot_khajur'];
                $alot_egg = $_POST['alot_egg'];
                $alot_noteat_egg = $_POST['alot_noteat_egg'];


                $khajur_bene = $_POST['khajur_bene'];
                $egg_bene = $_POST['egg_bene'];
                $tot_noteat_egg_bene = $_POST['tot_noteat_egg_bene'];

                $awc_no = $_POST['awc_no'];
                $tot_bene = $_POST['tot_bene'];
                $khajur_disti_bene = $_POST['khajur_disti'];
                $egg_disti_bene = $_POST['egg_disti'];
                $tot_noteat_egg_disti_bene = $_POST['tot_noteat_egg_disti'];

                $khajur_disti = (2 * 12 * $_POST['khajur_disti']) / 3;
                $egg_disti = (2 * 12 * $_POST['egg_disti']) / 3;
                $tot_noteat_egg_disti = (2 * 12 * $_POST['tot_noteat_egg_disti']) / 3;

                // Check if 'month' is set and not empty
                if (isset($_POST['month']) && !empty($_POST['month'])) {
                    $month = $_POST['month'];
                } else {
                    echo "<script>alert('Month is not set or empty');</script>";
                    exit();  // Stop execution if month is not set
                }

                // Rest of your logic for checking if the record exists and inserting new records
                $sql1 = "SELECT * FROM m_p_distribution 
                         WHERE project_name = ? 
                         AND sector = ? 
                         AND fin_yr = ? 
                         AND month = ?";
                $stmt1 = $con->prepare($sql1);
                $stmt1->bind_param("ssss", $project_name, $sector, $fin_yr, $month);
                $stmt1->execute();
                $result1 = $stmt1->get_result();

                if ($result1->num_rows > 0) {
                    echo "<script>alert('इस महीने या वर्ष का वितरण पहले ही जमा किया जा चुका है! कृपया महीना या वर्ष बदलें।')</script>";
                    echo "<script>window.open('distribution_mahila_posh_final.php', '_self')</script>";
                } else {
                    // Insert new record
                    $sql = "INSERT INTO m_p_distribution (
    district, sdname, project_name, sector, fin_yr, qtr_dmd,
    alot_khajur, alot_egg, alot_noteat_egg,
    khajur_bene, egg_bene, tot_noteat_egg_bene,
    khajur_disti_bene, egg_disti_bene, tot_noteat_egg_disti_bene,
    awc_no, tot_bene,
    khajur_disti, egg_disti, tot_noteat_egg_disti, `month`
) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)";

                    $stmt = $con->prepare($sql);

                    $stmt->bind_param(
                        "sssssssssssssssssssss",
                        $district,
                        $sdname,
                        $project_name,
                        $sector,
                        $fin_yr,
                        $qtr_dmd,
                        $alot_khajur,
                        $alot_egg,
                        $alot_noteat_egg,
                        $khajur_bene,
                        $egg_bene,
                        $tot_noteat_egg_bene,
                        $khajur_disti_bene,
                        $egg_disti_bene,
                        $tot_noteat_egg_disti_bene,
                        $awc_no,
                        $tot_bene,
                        $khajur_disti,
                        $egg_disti,
                        $tot_noteat_egg_disti,
                        $month
                    );

                    if ($stmt->execute()) {
                        echo "<script>
                            Swal.fire({
                                title: 'Information Submitted Successfully',
                                icon: 'success'
                            }).then((result) => {
                                if (result.isConfirmed) {
                                    window.open('distribution_mahila_posh_final.php', '_self');
                                }
                            });
                        </script>";
                    } else {
                        echo "<script>
                            Swal.fire({
                                title: 'Something went wrong',
                                text: 'Error: 677',
                                icon: 'error'
                            }).then((result) => {
                                if (result.isConfirmed) {
                                    window.open('distribution_mahila_posh_final.php', '_self');
                                }
                            });
                        </script>";
                    }
                }

                // Close statements
                $stmt1->close();
                $stmt->close();
                $con->close();
            }


            ?>
            <!---- End of Bal Poshan ------------->

            <!--- Mahalaxmi Kit Data --------->
            <?php
            if (isset($_POST['mahalaxmi_demand'])) {
                $district = $_SESSION['district'];
                $sdname = $_SESSION['sdname'];
                $sector = $_SESSION['sector'];
                $bene = $_POST['bene'];
                $req_kit = $_POST['req_kit'];
                $quarter = $_POST['quarter'];
                $sec_status = "Pending";
                $sql = "insert into mahalaxmi_demand values(NULL,'$district','$sdname','$project_code','$sector','$bene','$req_kit','$quarter','$sec_status',NULL,NULL,NULL,NULL,NULL, CURRENT_TIMESTAMP)";
                $result = mysqli_query($con, $sql) or die("Error:database not connected");
                if ($result) {

                    echo "<script>
                Swal.fire({
                    title: 'Information Submitted Successfully',
                    icon: 'success'
                }).then((result) => {
                    if (result.isConfirmed) {
                        window.open('demand_mahalaxmi.php', '_self');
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
                        window.open('demand_mahalaxmi.php', '_self');
                    }
                });
            </script>";
                }
            }
            if (isset($_GET['remove_pra_id'])) {
                $remove_pra_id = $_GET['remove_pra_id'];
                $sqler = "DELETE FROM super_schedule WHERE id='$remove_pra_id'";
                $result = mysqli_query($con, $sqler) or die("Error:database not connected");

                if ($result) {
                    echo "<script>
                        Swal.fire({
                            title: 'Entry successfully deleted...',
                            icon: 'success',
                            timer: 5000
                        }).then((result) => {
                            window.location.href = 'report1.php';
                        });
                    </script>";
                } else {
                    echo "<script>
                        Swal.fire({
                            title: 'Something went wrong',
                            text: 'Error: 527',
                            icon: 'error'
                        }).then((result) => {
                            window.location.href = 'report1.php';
                        });
                    </script>";
                }
            }
            ?>
            <!----- End of custom code --------->

            <!----- Custom Code Hansraj--- Amrit Anchal ------------------>
            <?php
            if (isset($_POST['a_m_demand'])) {

                // Session values
                $district      = $_SESSION['district'];
                $sdname        = $_SESSION['sdname'];
                $project_name  = $_SESSION['project_name'];
                $sector        = $_SESSION['sector'];

                // Post values
                $fin_yr        = $_POST['fin_yr'];
                $qtr_dmd       = $_POST['qtr_dmd'];
                $month         = $_POST['month'];
                $milk_bene     = $_POST['milk_bene'];
                $avl_milk      = $_POST['avl_milk'];

                // Status
                $sec_status    = "Pending";

                // CHECK IF DEMAND ALREADY EXISTS
                $sql = "SELECT qtr_dmd FROM a_m_demand 
            WHERE project_name='$project_name' 
            AND sector='$sector' 
            AND qtr_dmd='$qtr_dmd' 
            AND fin_yr='$fin_yr'";

                $result = mysqli_query($con, $sql) or die("Error: database not connected");

                if (mysqli_num_rows($result) > 0) {

                    // Quarter already exists → alert + redirect
                    echo "
        <script>
            Swal.fire({
                title: 'इस त्रिमास की डिमांड पहले ही दर्ज है।',
                icon: 'warning'
            }).then(() => {
                window.open('demand_anchal_amrit.php', '_self');
            });
        </script>";
                } else {

                    // INSERT NEW RECORD
                    $sql = "INSERT INTO a_m_demand 
                VALUES (NULL,'$district','$sdname','$project_name','$sector',
                        '$fin_yr','$qtr_dmd','$month','$milk_bene','$avl_milk',
                        '$sec_status',NULL,NULL,NULL,NULL,NULL,
                        CURRENT_TIMESTAMP,NULL)";

                    $result = mysqli_query($con, $sql) or die("Error: database not connected");

                    if ($result) {

                        // Success Alert
                        echo "
            <script>
                Swal.fire({
                    title: 'Information Submitted Successfully',
                    icon: 'success'
                }).then(() => {
                    window.open('demand_anchal_amrit.php', '_self');
                });
            </script>";
                    } else {

                        // Error Alert
                        echo "
            <script>
                Swal.fire({
                    title: 'Something went wrong',
                    text: 'Error: 527',
                    icon: 'error'
                }).then(() => {
                    window.open('demand_anchal_amrit.php', '_self');
                });
            </script>";
                    }
                }
            }
            ?>


            <!------ End of Amirt Anchal Code hansraj -------------------->
        </div>
        <!-- end main content-->

    </div>


    <?php include 'bottom_links.php'; ?>
</body>

</html>