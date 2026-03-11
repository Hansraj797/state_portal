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
                                                <i class="mdi mdi-human-male-child"></i>
                                            </span>
                                        </div>

                                        <div class="flex-grow-1 overflow-hidden ms-4">
                                            <h3 class="fs-4 flex-grow-1 mb-3 text-center">Visit/Tour Log 2024-25</h3>
                                        </div>
                                        <button type="button" style="float:right;"
                                        class="btn btn-primary waves-effect waves-light" data-bs-toggle="modal"
                                        data-bs-target=".bs-example-modal-lg"><i class="fa fa-plus"></i> Register New
                                        Tour/Visit</button>
                                    </div>
                                    <?php
                                    if (isset($_SESSION['visit_log_add'])) {
                                        // Display flash message
                                        ?>
                                        <div class="alert alert-success alert-solid" role="alert">
                                            <span class="fw-medium"><?= $_SESSION['visit_log_add'] ?> <span
                                                    class="fw-medium">Successfully !!!</span>
                                        </div>

                                        <?php


                                        // Clear the flash data
                                        unset($_SESSION['visit_log_add']);
                                    }
                                    ?>
                                   
                                    <div class="table-responsive">

                                        <?php

                                        $district = $_SESSION['district'];
                                        $db_name = $_SESSION['sdname'];
                                        $sector = $_SESSION['sector'];
                                        ?>
                                        <table id="datatable-buttons" class="table table-striped table-bordered dt-responsive nowrap"
                                            style="border-collapse: collapse; border-spacing: 0; width: 100%;">
                                            <thead>
                                                <tr>
                                                    <th>S.no</th>
                                                    <th>Name</th>
                                                    <th>Source</th>
                                                    <th>Destination</th>
                                                    <th>From Date</th>
                                                    <th>To Date</th>
                                                    <th>Purpose</th>
                                                    <th>No of Days</th>
                                                    <th>Activity</th>
                                                    <th>Upload Doc</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php
                                                $rt = 1;
                                                $sqler = "SELECT * FROM visit_log where sector='$sector'";
                                                $resulter = mysqli_query($con, $sqler) or die("Error:databaase not conected 123");
                                                while ($rower = mysqli_fetch_array($resulter)) {

                                                    ?>
                                                    <tr>
                                                        <td><?php echo $rt++; ?></td>
                                                        <td><?php echo $rower['supervisor'] ?></td>
                                                        
                                                        <td><?php echo $rower['source'] ?></td>
                                                        <td><?php echo $rower['destination'] ?></td>

                                                        <td><?php echo $rower['from_date'] ?></td>
                                                        <td><?php echo $rower['to_date'] ?></td>
                                                        <td><?php echo $rower['purpose'] ?></td>
                                                        <td><?php echo $rower['no_days'] ?></td>
                                                       
                                                        <td><?php echo $rower['activity'] ?></td>
                                                        <td><?php echo $rower['file'] ?></td>
                                                    </tr>
                                                <?php } ?>
                                            </tbody>
                                        </table>
                                    </div>

                                </div>
                            </div>
                        </div>

                        <!-- END ROW -->

                    </div>
                    <!-- container-fluid -->
                </div>
                <!-- End Page-content -->
                <div class="modal fade bs-example-modal-lg" tabindex="-1" role="dialog"
                    aria-labelledby="myLargeModalLabel" aria-hidden="true">
                    <div class="modal-dialog modal-lg">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="myLargeModalLabel">Register New Tour/Visit Detail</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"
                                    aria-label="Close"></button>
                            </div>
                            <div class="modal-body">
                                <form action="form_posting.php" Method="POST" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" enctype="multipart/form-data">
                                    <div class="row">

                                        <div class="row col-md-12">

                                            <div class="col-md-4 mb-3 position-relative"><label>District : <span
                                                        style="color:blue"><?= $_SESSION['district'] ?></span></label>
                                            </div>
                                            <div class="col-md-4 mb-3 position-relative"><label>Project : <span
                                                        style="color:blue"><?= $_SESSION['project_name'] ?></span></label>
                                            </div>
                                            <div class="col-md-4 mb-3 position-relative"><label>Sector : <span
                                                        style="color:blue"><?= $_SESSION['sector'] ?></span></label>
                                            </div>
                                            <div class="col-md-12 mb-3 position-relative">
                                                <label>Supervisor Name</label>
                                                <input type="text" class="form-control"
                                                    value="<?= $_SESSION['sector_incharge'] ?>" name="supervisor"
                                                    readonly style="background-color:#f8eeee;"
                                                    placeholder="Enter No. Here" min="0" />
                                                <input type="hidden" name="district"
                                                    value="<?= $_SESSION['district'] ?>">
                                                <input type="hidden" name="project"
                                                    value="<?= $_SESSION['project_name'] ?>">
                                                <input type="hidden" name="sector" value="<?= $_SESSION['sector'] ?>">
                                            </div>

                                            <div class="col-md-6 mb-3 position-relative">
                                                <label>Source</label>
                                                <input type="text" class="form-control" name="source" required
                                                    placeholder="Enter Source Here" min="0" />
                                            </div>
                                            <div class="col-md-6 mb-3 position-relative">
                                                <label>Destination</label>
                                                <input type="text" class="form-control" name="destination" required
                                                    placeholder="Enter Destination Here" min="0" />
                                            </div>
                                            <div class="col-md-6 mb-3 position-relative">
                                                <label>From Date</label>
                                                <input type="date" class="form-control" name="from_Date" required
                                                    />
                                            </div>

                                            <div class="col-md-6 mb-3 position-relative">
                                                <label>To Date</label>
                                                <input type="date" class="form-control" name="to_Date" required
                                                     />
                                            </div>
                                            
                                            <div class="col-md-6 mb-3 position-relative">
                                                <label>Purpose</label>
                                                <input type="text" class="form-control" 
                                                    name="purpose" required placeholder="Enter purpose detail" />
                                            </div>

                                            <div class="col-md-6 mb-3 position-relative">
                                                <label>No. of days</label>
                                                <input type="number" class="form-control" min="1" value="0"
                                                    name="no_days" required placeholder="Enter Source Here" min="0" />
                                            </div>
                                           
                                            <div class="col-md-6 mb-3 position-relative">
                                                <label>Activity Description</label>
                                                <textarea type="text" class="form-control" name="activity" required
                                                    placeholder="Enter Activity Here" min="0"></textarea>
                                            </div>

                                            <div class="col-md-6 mb-3 position-relative">
                                                <label>Upload releated Document</label>
                                               <input type="file" class="form-control" name="file" required>

                                            </div>
                                        </div>

                                       
                                    </div><br>
                                    <center>
                                        <button type="submit" name="add_visit"
                                            class="btn btn-success waves-effect waves-light me-1">
                                            Add Visit/Tour Log
                                        </button>
                                    </center>
                                </form>
                            </div>
                        </div><!-- /.modal-content -->
                    </div><!-- /.modal-dialog -->
                </div><!-- /.modal -->


            </div>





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
                            data-bsStyle="assets/css/bootstrap-dark.min.css"
                            data-appStyle="assets/css/app-dark.min.html">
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