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
                                                    <th colspan="3" style="text-align:center;">IEC</th>
                                                    <th colspan="3" style="text-align:center;">CBE</th>
                                                    <th colspan="3" style="text-align:center;">Poshan Maah & Poshan
                                                        Pakhwada</th>
                                                </tr>
                                                <tr>
                                                    <th>Drawing Limit</th>
                                                    <th>Expenditure</th>
                                                    <th>Balance</th>
                                                    <th>Drawing Limit</th>
                                                    <th>Expenditure</th>
                                                    <th>Balance</th>
                                                    <th>Drawing Limit</th>
                                                    <th>Expenditure</th>
                                                    <th>Balance</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php
                                                $rt = 1;
                                                $projectName = $_SESSION['project_name'];
                                                $sqler = "SELECT * FROM poshan_abhiyan_project where project_name='$projectName'";
                                                $resulter = mysqli_query($con, $sqler) or die("Error:databaase not conected 123");
                                                while ($rower = mysqli_fetch_array($resulter)) {

                                                    $temp_iec1 = (int) $rower['IEC_limit'];
                                                    $temp_cbe1 = (int) $rower['CBE_limit'];
                                                    $temp_poshan1 = (int) $rower['Poshan_limit'];

                                                    $temp_iec2 = (int) $rower['IEC_expenditure'];
                                                    $temp_cbe2 = (int) $rower['CBE_expenditure'];
                                                    $temp_poshan2 = (int) $rower['Poshan_expenditure'];

                                                    $temp_iec3 = $temp_iec1 - $temp_iec2;
                                                    $temp_cbe3 = $temp_cbe1 - $temp_cbe2;
                                                    $temp_poshan3 = $temp_poshan1 - $temp_poshan2;

                                                    ?>
                                                    <tr>
                                                        <td><?php echo $rt++; ?></td>
                                                        <td><?php echo $rower['district'] ?></td>
                                                        <td><?php echo $rower['project_name'] ?></td>
                                                        <td><?php echo $rower['IEC_limit'] ?></td>
                                                        <td><?php echo $rower['IEC_expenditure'] ?></td>
                                                        <td><?php echo $temp_iec3 ?></td>
                                                        <td><?php echo $rower['CBE_limit'] ?></td>
                                                        <td><?php echo $rower['CBE_expenditure'] ?></td>
                                                        <td><?php echo $temp_cbe3 ?></td>
                                                        <td><?php echo $rower['Poshan_limit'] ?></td>
                                                        <td><?php echo $rower['Poshan_expenditure'] ?></td>
                                                        <td><?php echo $temp_poshan3 ?></td>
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
                                <h5 class="modal-title" id="myLargeModalLabel">Add Expenditure</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"
                                    aria-label="Close"></button>
                            </div>
                            <div class="modal-body">
                                <form action="form_posting.php" Method="POST">
                                    <div class="row">
                                        <?php
                                        $projectName = $_SESSION['project_name'];
                                        $rt = 1;
                                        $temp_iec1 = 0;
                                        $temp_cbe1 = 0;
                                        $temp_poshan1 = 0;
                                        $sqler = "SELECT * FROM nnm_log where project='$projectName'";
                                        $resulter = mysqli_query($con, $sqler) or die("Error:databaase not conected 123");
                                        while ($rower = mysqli_fetch_array($resulter)) {

                                            $temp_iec1 += (int) $rower['iec_dl'];
                                            $temp_cbe1 += (int) $rower['cbe_dl'];
                                            $temp_poshan1 += (int) $rower['poshan_dl'];
                                        } ?>
                                        <?php
                                        $projectName = $_SESSION['project_name'];
                                        $rt = 1;
                                        $temp_iec2 = 0;
                                        $temp_cbe2 = 0;
                                        $temp_poshan2 = 0;
                                        $sqler = "SELECT * FROM nnm_data where project='$projectName'";
                                        $resulter = mysqli_query($con, $sqler) or die("Error:databaase not conected 123");
                                        while ($rower = mysqli_fetch_array($resulter)) {

                                            $temp_iec2 += (int) $rower['iec_exp'];
                                            $temp_cbe2 += (int) $rower['cbe_exp'];
                                            $temp_poshan2 += (int) $rower['poshan_exp'];
                                        } ?>

                                        <?php if ($temp_iec2 === null && $temp_cbe2 === null && $temp_poshan2 === null) {
                                            $temp_iec2 = 0;
                                            $temp_cbe2 = 0;
                                            $temp_poshan2 = 0;
                                            $temp_iec = $temp_iec1 - $temp_iec2;
                                            $temp_cbe = $temp_cbe1 - $temp_cbe2;
                                            $temp_poshan = $temp_poshan1 - $temp_poshan2;

                                        } else {

                                            $temp_iec = 0;
                                            $temp_cbe = 0;
                                            $temp_poshan = 0;

                                            $temp_iec = $temp_iec1 - $temp_iec2;
                                            $temp_cbe = $temp_cbe1 - $temp_cbe2;
                                            $temp_poshan = $temp_poshan1 - $temp_poshan2;
                                        } ?>



                                        <div class="row col-md-12">
                                            <div class="col-md-6 mb-3 position-relative">
                                                <label>District:</label>
                                                <input type="text" class="form-control" name="district"
                                                    value="<?= $_SESSION['district'] ?>" readonly>
                                            </div>
                                            <div class="col-md-6 mb-3 position-relative">
                                                <label>Project:</label>
                                                <input type="text" class="form-control" name="project"
                                                    value="<?= $_SESSION['project_name'] ?>" readonly>
                                            </div><br>
                                            <h5 style="text-align:center;">IEC :</h5>
                                            <div class="col-md-6 mb-3 position-relative">
                                                <label>Drawing Limit</label>
                                                <input type="number" class="form-control" name="iec_dl"
                                                    value="<?= $temp_iec ?>" placeholder="Enter Drawing Limit" min="0"
                                                    readonly />
                                            </div>
                                            <div class="col-md-6 mb-3 position-relative">
                                                <label>Expenditure</label>
                                                <input type="number" class="form-control" name="iec_exp" required
                                                    placeholder="Enter Expenditure" min="0" max="<?= $temp_iec ?>" />
                                            </div>

                                            <br>
                                            <h5 style="text-align:center;">CBE :</h5>
                                            <div class="col-md-6 mb-3 position-relative">
                                                <label>Drawing Limit</label>
                                                <input type="number" class="form-control" name="cbe_dl"
                                                    value="<?= $temp_cbe ?>" placeholder="Enter Drawing Limit" min="0"
                                                    readonly />
                                            </div>
                                            <div class="col-md-6 mb-3 position-relative">
                                                <label>Expenditure</label>
                                                <input type="number" class="form-control" name="cbe_exp" required
                                                    placeholder="Enter Expenditure" min="0" max="<?= $temp_cbe ?>" />
                                            </div>


                                            <h5 style="text-align:center;">Poshan Maah & Poshan Pakhwada :</h5>
                                            <div class="col-md-6 mb-3 position-relative">
                                                <label>Drawing Limit</label>
                                                <input type="number" class="form-control" name="poshan_dl"
                                                    value="<?= $temp_poshan ?>" placeholder="Enter Drawing Limit"
                                                    min="0" readonly />
                                            </div>
                                            <div class="col-md-6 mb-3 position-relative">
                                                <label>Expenditure</label>
                                                <input type="number" class="form-control" name="poshan_exp" required
                                                    placeholder="Enter Expenditure" min="0" max="<?= $temp_poshan ?>" />
                                            </div>
                                        </div>
                                        <?php // } ?>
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