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

                        <div class="col-xl-12 col-md-12">
                            <div class="card">
                                <div class="card-body">
                                    <div class="d-flex align-items-center">
                                        <div class="avatar-md flex-shrink-0">
                                            <span class="avatar-title bg-subtle-primary text-primary rounded fs-2">
                                                <i class="ri-stack-fill"></i>
                                            </span>
                                        </div>
                                        <div class="flex-grow-1 overflow-hidden ms-4">
                                            <h3 class="fs-4 flex-grow-1 mb-3">Sector Wise Demand : Mahalakshmi kit
                                                Yojana</h3>

                                        </div>

                                    </div>

                                    <div class="table-responsive">
                                        <form class="row gy-2 gx-3 align-items-center" action="" method="post">

                                            <div class="col-auto">

                                                <select name="quarter" class="form-control" required="">
                                                    <option selected disabled value=""> Select Quarter to view report
                                                    </option>
                                                    <option value="Apr-May-Jun">First Quater(Apr/May/June)</option>
                                                    <option value="Jul-Aug-Sep">Second Quater(July/Aug/Sept)</option>
                                                    <option value="Oct-Nov-Dec">Third Quater(Oct/Nov/Dec)</option>
                                                    <option value="Jan-Feb-Mar">Fourth Quater(Jan/Feb/March)</option>

                                                </select>
                                            </div>

                                            <div class="col-auto">
                                                <button type="submit" name="filter_m" class="btn btn-primary">View
                                                    Demand for this Quarter</button>
                                            </div>
                                        </form>
                                        <?php
                                        if (isset($_POST['filter_m'])) {
                                            $_SESSION['quarter'] = $quarter = $_POST['quarter'];
                                        } else {
                                            $_SESSION['quarter'] = $quarter = 'July-Aug-Sept';
                                        }
                                        ?>
                                        <br>
                                        <h2 class="text-center">Demand for the quarter : <?= $quarter ?></h2>
                                        <table class="table table-striped table-bordered dt-responsive nowrap"
                                            style="border-collapse: collapse; border-spacing: 0; width: 100%;">
                                            <thead>

                                                <tr>
                                                    <th>S.no</th>
                                                    <th>District</th>
                                                    <th>Project name</th>
                                                    <th>Sector</th>
                                                    <th>No. of Beneficiary</th>
                                                    <th>No. of Required Kit</th>
                                                    <th>Status</th>
                                                    <th>action</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php
                                                $rt = 1;
                                                $pc = $_SESSION['project_code'];
                                                $t1 = 0;
                                                $t2 = 0;
                                                $sqler = "SELECT * FROM sector_login where project_code='$pc'";
                                                $resulter = mysqli_query($con, $sqler) or die("Error:databaase not conected");
                                                while ($rower = mysqli_fetch_array($resulter)) {
                                                    $sector = $rower['sector'];
                                                    $ben = 0;
                                                    $kit = 0;
                                                    $gh = 0;
                                                    $sqler1 = "SELECT * FROM mahalaxmi_demand where sector='$sector' and quarter='$quarter'";
                                                    $resulter1 = mysqli_query($con, $sqler1) or die("Error:databaase not conected 123");
                                                    while ($rower1 = mysqli_fetch_array($resulter1)) {
                                                        $gh++;
                                                        $ben += $rower1['bene'];
                                                        $kit += $rower1['req_kit'];
                                                        $status = $rower1['sec_status'];

                                                    }
                                                    $t1 += $ben;
                                                    $t2 += $kit;
                                                    ?>
                                                    <tr>
                                                        <td><?php echo $rt++; ?></td>
                                                        <td><?php echo $rower['district'] ?></td>
                                                        <td><?php echo $rower['project_name'] ?></td>
                                                        <td><?php echo $rower['sector'] ?></td>
                                                        <?php
                                                        if ($gh == 0) {
                                                            ?>
                                                            <td>-</td>
                                                            <td>-</td>
                                                            <td><small class="text-danger">No Entry found</small></td>
                                                            <td>-</td>
                                                            <?php
                                                        } else {
                                                            ?>
                                                            <td><?php echo $ben ?></td>
                                                            <td><?php echo $kit ?></td>
                                                            <?php
                                                            if ($status == 'Pending') {

                                                                ?>
                                                                <td class="text-warning"><strong><?php echo $status ?></strong> <i
                                                                        class="fa fa-exclamation"></i></td>
                                                                <td>
                                                                    <a href="form_posting.php?maha_id=<?= $rower['sector'] ?>"
                                                                        class="btn btn-danger btn-sm">Disapprove</a>

                                                                    <a href="form_posting.php?maha_id_app=<?= $rower['sector'] ?>"
                                                                        class="btn btn-success btn-sm">Approve</a>
                                                                </td>
                                                                <?php
                                                            } else if($status == 'Approved'){
                                                                ?>
                                                                <td class="text-success"><strong><?php echo $status ?></strong> <i
                                                                        class="fa fa-check"></i></td>
                                                                <td><small>Already forwarded to DPO</small></td>
                                                                <?php
                                                            }else {
                                                                ?>
                                                                <td class="text-danger"><strong><?php echo $status ?></strong> <i
                                                                        class="fa fa-times"></i></td>
                                                                <td><small>Waiting for updated Demand Entry</small></td>
                                                                <?php
                                                            }
                                                        }
                                                        ?>


                                                    </tr>
                                                <?php } ?>
                                                <tr>
                                                    <td colspan="4" style="text-align:center;"><b>Total</b></td>
                                                    <td><b><?= $t1 ?></b></td>
                                                    <td><b><?= $t2 ?></b></td>
                                                </tr>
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