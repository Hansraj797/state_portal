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
                                                <i class="mdi mdi-human-pregnant"></i>
                                            </span>
                                        </div>

                                        <div class="flex-grow-1 overflow-hidden ms-4">
                                            <h3 class="fs-4 flex-grow-1 mb-3 text-center" style="margin-top:1rem;">Requests From Project For Edit</h3>

                                        </div>
                                    </div>


                                    <div class="table-responsive">
                                        <table id="datatable-buttons"
                                            class="table table-striped table-bordered dt-responsive nowrap"
                                            style="border-collapse: collapse; border-spacing: 0; width: 100%;">
                                            <thead>
                                                <tr>
                                                    <th>S.N.</th>
                                                    <th>Request</th>
                                                    <th>District</th>
                                                    <th>Project Name</th>
                                                    <th>Month</th>
                                                    <th>Total Employees</th>
                                                    <th>IFMS Innersheet</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php
                                                $rt = 1;
                                                $sqler = "SELECT * FROM employee_salary_project where status='Request'";
                                                $resulter = mysqli_query($con, $sqler) or die("Error:databaase not conected 123");
                                                while ($rower = mysqli_fetch_array($resulter)) {
                                                    ?>
                                                    <tr>
                                                        <td><?php echo $rt++; ?></td>
                                                        <td><a href="emp_sal_rqst_proj.php?edit_req=<?php echo $rower['id']; ?>"
                                                                class="btn btn-info">Approve</a></td>
                                                        <td><?php echo $rower['district'] ?></td>
                                                        <td><?php echo $rower['project'] ?></td>
                                                        <td><?php echo $rower['month'] ?></td>
                                                        <td><?php echo $rower['total_employees'] ?></td>
                                                        <td><?php echo $rower['innersheet'] ?></td>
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



        </div>
        <!-- end main content-->

    </div>
    <?php if (isset($_GET['edit_req'])) {
        $edi_id = $_GET['edit_req'];

        $sqler = "update employee_salary_project set status='Pending', app_rqst_date=CURRENT_TIMESTAMP where id='$edi_id'";
        $result = mysqli_query($con, $sqler) or die("Error:database not connected");
        if ($result) {
            echo "<script>alert('Request Approved Successfully...')</script>";
            echo "<script>window.open('emp_sal_rqst_proj.php','_self')</script>";
        } else {
            echo "<script>alert('Something went Wrong...')</script>";
            echo "<script>window.open('emp_sal_rqst_proj.php','_self')</script>";
        }
    } ?>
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