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
                                            <h3 class="fs-4 flex-grow-1 mb-3">Project Wise Demand Log : Mahalakshmi Kit
                                            </h3>

                                        </div>

                                    </div>

                                    <form class="row align-items-center g-3 mt-2" action="" method="post">
                                        <div class="col-md-3">

                                            <select name="fin_year" class="form-select" required>
                                                <option selected disabled value="">Select Financial Year</option>
                                                <option value="2024-2025">2024-2025</option>
                                                <option value="2025-2026">2025-2026</option>
                                                <option value="2026-2027">2026-2027</option>
                                            </select>
                                        </div>

                                        <!-- <div class="col-md-auto">
                                            <button type="submit" name="sub_year" class="btn btn-primary">View</button>
                                        </div> -->

                                        <div class="col-md-3">
                                            <select name="quarter" class="form-select" required>
                                                <option selected disabled value="">Select Quarter to view report</option>
                                                <option value="All">All Quarter</option>
                                                <option value="Apr-May-Jun">First Quarter (Apr/May/June)</option>
                                                <option value="Jul-Aug-Sep">Second Quarter (July/Aug/Sept)</option>
                                                <option value="Oct-Nov-Dec">Third Quarter (Oct/Nov/Dec)</option>
                                                <option value="Jan-Feb-Mar">Fourth Quarter (Jan/Feb/March)</option>
                                            </select>
                                        </div>

                                        <div class="col-md-auto">
                                            <button type="submit" name="filter_m" class="btn btn-primary">View Request</button>
                                        </div>
                                    </form>

                                    <?php
                                    if (isset($_POST['filter_m'])) {
                                        $_SESSION['quarter'] = $quarter = $_POST['quarter'];
                                        $_SESSION['fin_year'] = $fin_year = $_POST['fin_year'];
                                    } else {
                                        $_SESSION['quarter'] = $quarter = 'All';
                                        $_SESSION['fin_year'] = $fin_year = '2025-2026';
                                    }
                                    ?>
                                    <div class="table-responsive mb-2 mt-4">
                                        <h4 class="text-center mb-4">Demand for the year : <span style="color:red"><?= $fin_year; ?></span> and Quarter : <span style="color:red"><?= $quarter ?></span></h4>
                                        <table class="table table-bordered dt-responsive nowrap"
                                            style="border-collapse: collapse; border-spacing: 0; width: 100%;">
                                            <thead>

                                                <tr>
                                                    <th>S.no</th>
                                                    <th>District</th>
                                                    <th>Project name</th>
                                                    <th>No. of Beneficiary</th>
                                                    <th>No. of Required Kit</th>
                                                    <th>Quarter</th>
                                                    <th>Current Status</th>
                                                    <th>Action</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php
                                                $t_bene = 0;
                                                $t_req_kit = 0;
                                                $district = $_SESSION['district'];
                                                $rt = 1;
                                                if ($quarter == 'All') {
                                                    $sqler = "SELECT * FROM mahalaxmi_demand where district='$district' and fin_year='$fin_year'";
                                                } else {
                                                    $sqler = "SELECT * FROM mahalaxmi_demand where district='$district' and quarter='$quarter' and fin_year='$fin_year'";
                                                }

                                                $resulter = mysqli_query($con, $sqler) or die("Error:databaase not conected");
                                                while ($rower = mysqli_fetch_array($resulter)) {

                                                    $bene = 0;
                                                    $req_kit = 0;
                                                    $bene = $rower['bene'];
                                                    $req_kit = $rower['req_kit'];
                                                ?>
                                                    <tr>
                                                        <td><?php echo $rt++; ?></td>
                                                        <td><?php echo $rower['district'] ?></td>
                                                        <td><?php echo $rower['project'] ?></td>
                                                        <td><?php echo $rower['bene'] ?></td>
                                                        <td><?php echo $rower['req_kit'] ?></td>
                                                        <td><?php echo $rower['quarter'] ?></td>
                                                        <td><?php echo $rower['dpo_status'] ?></td>
                                                        <td>
                                                            <?php if ($rower['dpo_status'] == "Pending") { ?>
                                                                <a href='demand_mahalakshmi.php?update=<?php echo $rower['id'] ?>'
                                                                    class="btn btn-success">Click to Approve</a>
                                                            <?php } else { ?>
                                                                <center><i class="fa fa-check" aria-hidden="true"
                                                                        style="color: Green;"></i></center>
                                                            <?php } ?>
                                                        </td>


                                                    </tr>
                                                <?php
                                                    $t_bene += $bene;
                                                    $t_req_kit += $req_kit;
                                                }
                                                ?>
                                            <tfoot style="font-weight:bold;">
                                                <td></td>
                                                <td></td>
                                                <td>Total -></td>
                                                <td><?php echo $t_bene; ?></td>
                                                <td><?php echo $t_req_kit; ?></td>
                                            </tfoot>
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
            include 'footer.php'; ?>
            <?php
            if (isset($_GET['update'])) {
                $id = $_GET['update'];
                date_default_timezone_set("Asia/Calcutta");
                $dpo_date = date('Y-m-d H:i:s');
                $sqler = "UPDATE mahalaxmi_demand  SET dpo_status='Approved', dpo_date='$dpo_date' where id='$id'";
                $resulter = mysqli_query($con, $sqler) or die("Error:database not connected");
                if ($resulter) {
                    // Success message with SweetAlert
                    echo "<script>
                        Swal.fire({
                            title: 'Information Updated',
                            icon: 'success',
                            timer: 5000
                        }).then((result) => {
                            if (result.isConfirmed) {
                                window.open('demand_mahalakshmi.php', '_self');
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
                                window.open('demand_mahalakshmi.php', '_self');
                            }
                        });
                    </script>";
                }
            }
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