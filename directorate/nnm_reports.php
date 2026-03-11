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
                                            <h3 class="fs-4 flex-grow-1 mb-3 text-center">NNM Data</h3>
                                        </div>
                                        <button type="button" style="float:right;"
                                            class="btn btn-primary waves-effect waves-light" data-bs-toggle="modal"
                                            data-bs-target=".bs-example-modal-lg"><i class="fa fa-plus"></i> Allot
                                            DL</button>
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


                                        <table class="table table-striped table-bordered dt-responsive nowrap"
                                            style="border-collapse: collapse; border-spacing: 0; width: 100%;">
                                            <thead>
                                                <tr>
                                                    <th rowspan="2">Sr.</th>
                                                    <th rowspan="2">District</th>
                                                    <th rowspan="2">Project</th>
                                                </tr>
                                                <tr>
                                                    <th> IEC DL</th>
                                                    <th>CBE DL</th>
                                                    <th>Poshan Maah & Pakhwada DL</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php
                                                $rt = 1;
                                                $sqler = "SELECT * FROM nnm_log";
                                                $no_days = 0;
                                                $expense = 0;
                                                $resulter = mysqli_query($con, $sqler) or die("Error:databaase not conected 123");
                                                while ($rower = mysqli_fetch_array($resulter)) {

                                                    ?>
                                                    <tr>
                                                        <td><?php echo $rt++; ?></td>
                                                        <td><?php echo $rower['district'] ?></td>

                                                        <td><?php echo $rower['project'] ?></td>
                                                        <td><?php echo $rower['iec_dl'] ?></td>
                                                        <td><?php echo $rower['cbe_dl'] ?></td>
                                                        <td><?php echo $rower['poshan_dl'] ?></td>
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
                                <h5 class="modal-title" id="myLargeModalLabel">Allot new DL</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"
                                    aria-label="Close"></button>
                            </div>
                            <div class="modal-body">
                                <form action="form_posting.php" Method="POST">
                                    <div class="row">

                                        <div class="row col-md-12">
                                            <div class="col-md-6 mb-3 position-relative">
                                                <label for="text">Choose District:</label>
                                                <select name="district" class="form-control">
                                                    <option selected="" disabled="">Choose District Name
                                                    </option>
                                                    <?php
                                                    $sql = mysqli_query($con, "select * from district");
                                                    while ($row = mysqli_fetch_array($sql)) {
                                                        ?>
                                                        <option value="<?php echo $row['sdname']; ?>">
                                                            <?php echo $row['district']; ?>
                                                        </option>
                                                    <?php } ?>
                                                </select>
                                            </div>
                                            <div class="col-md-6 mb-3 position-relative">
                                                <label for="text">Project Name:</label>
                                                <select name="project" class="form-control">
                                                    <option selected="" disabled="">Choose project Name
                                                    </option>
                                                    <?php
                                                    $sql = mysqli_query($con, "select * from district");
                                                    while ($row = mysqli_fetch_array($sql)) {
                                                        $distc = $row['district'];
                                                        $dists = $row['bill_use'];
                                                        ?>
                                                        <optgroup label="<?php echo $distc; ?>">
                                                            <?php
                                                            $sqla = mysqli_query($con, "select * from cdpo_login where bill_use='$dists'");
                                                            while ($rowa = mysqli_fetch_array($sqla)) {
                                                                ?>
                                                                <option value="<?php echo $rowa['project_name']; ?>">
                                                                    <?php echo $rowa['project_name']; ?>
                                                                </option>
                                                            <?php } ?>
                                                        </optgroup>
                                                    <?php } ?>
                                                </select>
                                            </div>
                                            <div class="col-md-4 mb-3 position-relative">
                                                <label>IEC Drawing Limit</label>
                                                <input type="number" class="form-control" name="iec_dl" required
                                                    placeholder="Enter Drawing Limit" min="0" />                                                
                                            </div>
                                            <div class="col-md-4 mb-3 position-relative">
                                                <label>CBE Drawing Limit</label><br>
                                                <input type="number" class="form-control" name="cbe_dl" required
                                                    placeholder="Enter Drawing Limit" min="0" />
                                            </div>
                                            <div class="col-md-4 mb-3 position-relative">
                                                <label>Poshan Maah & Pakhwada DL</label>
                                                <input type="number" class="form-control" name="poshan_dl" required
                                                    placeholder="Enter Drawing Limit" min="0" />
                                            </div>
                                        </div>

                                    </div><br>
                                    <center>
                                        <button type="submit" name="add_nnm"
                                            class="btn btn-success waves-effect waves-light me-1">
                                            Add Details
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