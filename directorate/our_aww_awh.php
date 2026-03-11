<!doctype html>
<html lang="en">


<?php 

$localhost="localhost";
$root="root";
$password="";
$db="state_portal";
$con = mysqli_connect($localhost,$root,$password,$db);

// Check connection
if (mysqli_connect_errno())
  {
  echo "Failed to connect to MySQL: " . mysqli_connect_error();
  }
  
    $timeout = 1800;
    ini_set("session.gc_maxlifetime", $timeout);
    ini_set("session.cookie_lifetime", $timeout);
    session_start();
    $s_name = session_name();
    if (isset($_COOKIE[$s_name])) {
        setcookie($s_name, $_COOKIE[$s_name], time() + $timeout, '/');
    } else {
        session_destroy();
        echo "<script>alert('Session is expired.')</script>";
        echo "<script>window.open('../index.php','_self')</script>";
    }

    if (empty($_SESSION['type'])) {
        echo "
<script>
    document.addEventListener('DOMContentLoaded', function() {
        Swal.fire({
            icon: 'warning',
            title: 'Login to proceed',
            showConfirmButton: false,
            timer: 1500
        }).then(function() {
            window.open('../index.php', '_self');
        });
    });
</script>";
    } else if ($_SESSION['type'] != 'Directorate') {
        echo "
<script>
    document.addEventListener('DOMContentLoaded', function() {
        Swal.fire({
            icon: 'warning',
            title: 'Login to this panel to access its Contents',
            showConfirmButton: false,
            timer: 1500
        }).then(function() {
            window.open('../index.php', '_self');
        });
    });
</script>";
    }
    ?>

    <head>

        <meta charset="utf-8" />
        <title>Dashboard </title>
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <meta content="Premium Multipurpose Admin & Dashboard Template" name="description" />
        <meta content="Themesdesign" name="author" />
        <!-- App favicon -->
        <link rel="shortcut icon" href="assets/images/favicon.ico">

        <!-- plugin css -->
        <link href="assets/libs/jsvectormap/css/jsvectormap.min.css" rel="stylesheet" type="text/css" />
        <!-- Sweet Alert-->
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
        <link href="assets/libs/sweetalert2/sweetalert2.min.css" rel="stylesheet" type="text/css" />
        <!-- DataTables -->
        <link href="assets/libs/datatables.net-bs4/css/dataTables.bootstrap4.min.css" rel="stylesheet" type="text/css" />
        <link href="assets/libs/datatables.net-autoFill-bs4/css/autoFill.bootstrap4.min.html" rel="stylesheet" type="text/css" />
        <link href="assets/libs/datatables.net-keytable-bs4/css/keyTable.bootstrap4.min.css" rel="stylesheet" type="text/css" />

        <!-- Responsive datatable examples -->
        <link href="assets/libs/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css" rel="stylesheet" type="text/css" />
        <!-- Layout Js -->
        <script src="assets/js/layout.js"></script>
        <!-- Bootstrap Css -->
        <link href="assets/css/bootstrap.min.css" id="bootstrap-style" rel="stylesheet" type="text/css" />
        <!-- Icons Css -->
        <link href="assets/css/icons.min.css" rel="stylesheet" type="text/css" />
        <!-- App Css-->
        <link href="assets/css/app.min.css" id="app-style" rel="stylesheet" type="text/css" />


        <script type="text/javascript" src="https://www.gstatic.com/charts/loader.js"></script>

    </head>
?>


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

                        <div class="col-xl-12 col-md-12">
                            <div class="card">
                                <div class="card-body">
                                    <div class="d-flex align-items-center">
                                        <div class="avatar-md flex-shrink-0">
                                            <span class="avatar-title bg-subtle-primary text-primary rounded fs-2">
                                                <i class="ri-building-line"></i>
                                            </span>
                                        </div>
                                        <div class="flex-grow-1 overflow-hidden ms-4">
                                            <h3 class="fs-4 flex-grow-1 mb-3">Anganwadi Centers</h3>

                                        </div>

                                    </div>

                                    <div class="table-responsive">
                                        <!-- <form action="" method="post">
                                        <select name="fc_district" id="district" class="form-control">
                                                <option selected disabled>Choose District Name</option>
                                                <?php
                                                $sql = mysqli_query($con, "SELECT * FROM district");
                                                while ($row = mysqli_fetch_array($sql)) {
                                                    echo "<option value='" . $row['district'] . "'>" . $row['district'] . "</option>";
                                                }
                                                ?>
                                            </select>

                                        </form> -->
                                        <form class="row gy-2 gx-3 align-items-center" action="" method="post">

                                            <div class="col-auto">
                                                <label class="visually-hidden" for="autoSizingSelect">District
                                                    Name</label>
                                                <select name="fc_district" id="district" class="form-control">
                                                    <option selected disabled>filter District</option>
                                                    <?php
                                                    $sql = mysqli_query($con, "SELECT * FROM district");
                                                    while ($row = mysqli_fetch_array($sql)) {
                                                        echo "<option value='" . $row['district'] . ',' . $row['sdname'] . ',' . $row['db_use'] . "'>" . $row['district'] . "</option>";
                                                    }
                                                    ?>
                                                </select>
                                            </div>

                                            <div class="col-auto">
                                                <button type="submit" name="filter_d"
                                                    class="btn btn-primary">Submit</button>
                                            </div>
                                        </form>
                                        <?php
                                        if (isset($_POST['filter_d'])) {
                                            $fc_district = $_POST['fc_district'];
                                            $fc_district = explode(',', $fc_district);
                                            $district = $fc_district[0];
                                            $db_name = $fc_district[1];
                                            $wor_tab = $fc_district[2];
                                        } else {
                                            $district = 'Almora';
                                            $db_name = 'almora';
                                            $wor_tab = 'almora_edited';
                                        }
                                        ?>
                                        <table id="datatable-buttons"
                                            class="table table-striped table-bordered dt-responsive nowrap"
                                            style="border-collapse: collapse; border-spacing: 0; width: 100%;">
                                            <h3 class="text-center text-danger">Centers of District : <?= $district ?>
                                            </h3>
                                            <thead>

                                                <tr>
                                                    <th>S.no</th>
                                                    <th>District</th>
                                                    <th>Project name</th>
                                                    <th>Sector name</th>
                                                    <th>AWC</th>
                                                    <th>AWC Code</th>
                                                    <th>AWW/MINI Name</th>
                                                    <th>AWW/MINI DOB</th>
                                                    <th>AWH Name</th>
                                                    <th>AWH DOB</th>
                                                </tr>
                                            </thead>


                                            <tbody>
                                                <?php
                                                $rt = 1;

                                                $sqler = "SELECT * FROM $db_name";
                                                $resulter = mysqli_query($con, $sqler) or die("Error:databaase not conected 127");
                                                while ($rower = mysqli_fetch_array($resulter)) {

                                                    $awc_code = $rower['awc_code'];
                                                    $aww = '--';
                                                    $aww_dob = '--';
                                                    $awh = '--';
                                                    $awh_dob = '--';
                                                    $sqler1 = "SELECT * FROM $wor_tab where awc_code='$awc_code' and status='active'";
                                                    $resulter1 = mysqli_query($con, $sqler1) or die("Error:databaase not conected 123");
                                                    while ($rower1 = mysqli_fetch_array($resulter1)) {
                                                        if ($rower1['work_type'] == 'AWW') {
                                                            $aww = $rower1['worker_name'];
                                                            $aww_dob = $rower1['dob'];
                                                        } 
                                                        if ($rower1['work_type'] =='AWH') {
                                                            $awh = $rower1['worker_name'];
                                                            $awh_dob = $rower1['dob'];
                                                        }
                                                    }
                                                    ?>
                                                    <tr>
                                                        <td><?php echo $rt++; ?></td>
                                                        <td><?php echo $district ?></td>
                                                        <td><?php echo $rower['project'] ?></td>
                                                        <td><?php echo $rower['sector'] ?></td>
                                                        <td><?php echo $rower['awc'] ?></td>
                                                        <td><?php echo $rower['awc_code'] ?></td>
                                                        <td><?php echo $aww ?></td>
                                                        <td><?php echo $aww_dob ?></td>
                                                        <td><?php echo $awh ?></td>
                                                        <td><?php echo $awh_dob ?></td>
                                                    </tr>
                                                <?php } ?>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>


                    </div>

                    <!-- END ROW -->

                </div>
                <!-- container-fluid -->
            </div>
            <!-- End Page-content -->

            <?php
            include 'footer.php';
            // if (isset($_POST['fac_sub'])) {
            //     $fc_name = $_POST['fc_name'];
            //     $fc_id = $_POST['fc_id'];
            //     $fc_district = $_POST['fc_district'];
            //     $fc_block = $_POST['fc_block'];
            //     $fc_address = $_POST['fc_address'];
            
            //     date_default_timezone_set('Asia/Kolkata');
            //     $added_on = date('d M,Y H:i:s a');
            //     $ip = $_SERVER['REMOTE_ADDR'];
            
            //     $sqler = "INSERT INTO factory VALUES('', '$fc_name', '$fc_id', '$fc_district', '$fc_block', '$fc_address', 'Active', '$ip', '$added_on', '')";
            //     $resulter = mysqli_query($con, $sqler) or die("Error:database not connected");
            //     if ($resulter) {
            //         // Success message with SweetAlert
            //         echo "<script>
            //             Swal.fire({
            //                 title: 'New Factory Added Successfully',
            //                 icon: 'success',
            //                 timer: 5000
            //             }).then((result) => {
            //                 if (result.isConfirmed) {
            //                     window.open('factory.php', '_self');
            //                 }
            //             });
            //         </script>";
            //         echo "<script>window.open('factory.php','_self')</script>";
            //     } else {
            //         // Error message with SweetAlert
            //         echo "<script>
            //             Swal.fire({
            //                 title: 'Something went wrong',
            //                 text: 'Error: 527',
            //                 icon: 'error'
            //             }).then((result) => {
            //                 if (result.isConfirmed) {
            //                     window.open('factory.php', '_self');
            //                 }
            //             });
            //         </script>";
            //     }
            // }
            ?>

        </div>
        <!-- end main content-->

    </div>
    <!-- END layout-wrapper -->

    <!-- Right Sidebar -->
    <div class="right-bar">
        <div data-simplebar class="h-100">
            <div class="rightbar-title d-flex align-items-center px-3 py-4">

                <h5 class="m-0 me-2">Settings</h5>

                <a href="javascript:void(0);" class="right-bar-toggle ms-auto">
                    <i class="mdi mdi-close noti-icon"></i>
                </a>
            </div>

            <!-- Settings -->
            <hr class="mt-0" />
            <h6 class="text-center mb-0">Choose Layouts</h6>

            <div class="p-4">
                <div class="mb-2">
                    <img src="assets/images/layouts/layout-1.jpg" class="img-fluid img-thumbnail" alt="layout-1">
                </div>

                <div class="form-check form-switch mb-3">
                    <input class="form-check-input theme-choice" type="checkbox" id="light-mode-switch" checked>
                    <label class="form-check-label" for="light-mode-switch">Light Mode</label>
                </div>

                <div class="mb-2">
                    <img src="assets/images/layouts/layout-2.jpg" class="img-fluid img-thumbnail" alt="layout-2">
                </div>
                <div class="form-check form-switch mb-3">
                    <input class="form-check-input theme-choice" type="checkbox" id="dark-mode-switch"
                        data-bsStyle="assets/css/bootstrap-dark.min.css" data-appStyle="assets/css/app-dark.min.html">
                    <label class="form-check-label" for="dark-mode-switch">Dark Mode</label>
                </div>

                <div class="mb-2">
                    <img src="assets/images/layouts/layout-3.jpg" class="img-fluid img-thumbnail" alt="layout-3">
                </div>
                <div class="form-check form-switch mb-5">
                    <input class="form-check-input theme-choice" type="checkbox" id="rtl-mode-switch"
                        data-appStyle="assets/css/app-rtl.min.css">
                    <label class="form-check-label" for="rtl-mode-switch">RTL Mode</label>
                </div>


            </div>

        </div> <!-- end slimscroll-menu-->
    </div>
    <!-- /Right-bar -->

    <?php include 'bottom_links.php'; ?>
</body>

</html>