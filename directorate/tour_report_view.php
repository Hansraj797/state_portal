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
                                                <i class="ri-road-map-line"></i>
                                            </span>
                                        </div>
                                        <div class="flex-grow-1 overflow-hidden ms-4">
                                            <h3 class="fs-4 flex-grow-1 mb-3">Supervisor TOUR/VISIT LOG</h3>

                                        </div>

                                    </div>

                                    <div class="table-responsive">
                                        <a href="report1.php" style="float:right;" class="btn btn-info">Go Back <i
                                                class="ri ri-arrow-go-back-line"></i></a>
                                        <form class="row row-cols-lg-auto g-3 align-items-center" action=""
                                            method="POST">
                                            <div class="col-12">
                                                <select name="month" class="form-control" required>
                                                    <option value="">--Choose Month--</option>
                                                    <?php

                                                    $sqler = "SELECT * FROM month where status='show'";
                                                    $resulter = mysqli_query($con, $sqler) or die("Error:databaase not conected 123");
                                                    while ($rower = mysqli_fetch_array($resulter)) {
                                                        ?>
                                                        <option value="<?= $rower['show_name'] ?>">
                                                            <?= $rower['month_name'] ?>
                                                        </option>
                                                    <?php } ?>
                                                </select>
                                            </div>

                                            <div class="col-12">
                                                <button type="submit" name="month_fetch" class="btn btn-primary">Fetch
                                                    Tour/Visit Report <i class="ri ri-refresh-line"></i></button>
                                            </div>
                                        </form>
                                        <?php
                                        if (isset($_POST['month_fetch'])) {
                                            $_SESSION['month'] = $month = $_POST['month'];
                                        } else {
                                            $_SESSION['month'] = $month = 'Jun';
                                        }
                                        if (isset($_GET['sector'])) {
                                            $_SESSION['sector'] = $sector = $_GET['sector'];
                                        }
                                        $month = $_SESSION['month'] = date('M');
                                        $todate = date('Y-m-d');
                                        ?>
                                        <h3 class="text-center text-warning">Report for the month :
                                            <?= $_SESSION['month'] ?> 2024 | Sector : <?= $sector ?>
                                        </h3>
                                        <table id="" class="table table-striped table-bordered dt-responsive nowrap"
                                            style="border-collapse: collapse; border-spacing: 0; width: 100%;">
                                            <thead>

                                                <tr>
                                                    <th>क्रम संख्या</th>
                                                    <th>नाम</th>
                                                    <th>यात्रा की तिथि</th>
                                                    <th>उद्देश्य</th>
                                                    <th>क्षेत्र का दौरा</th>
                                                    <th>विवरण</th>
                                                    <th style="text-align:center;"><small>टिप्पणी देखें/जोड़ें</small>
                                                    </th>
                                                    <th style="text-align:center"><small>Click to View <i
                                                                class="fa fa-external-link-alt"></i></small></th>
                                                </tr>
                                            </thead>


                                            <tbody>
                                                <?php
                                                $rt = 1;
                                                $sqler = "SELECT * FROM super_schedule WHERE sector='$sector' AND month='$month'";
                                                $resulter = mysqli_query($con, $sqler) or die("Error: database not connected");
                                                while ($rower = mysqli_fetch_array($resulter)) {


                                                    ?>
                                                    <tr>
                                                        <td><?php echo $rt++; ?></td>
                                                        <td><?php echo $rower['super_inc']; ?></td>
                                                        <td><?php echo date('d-M-Y', strtotime($rower['visit_date'])); ?>
                                                        </td>
                                                        <td><?php echo $rower['purpose']; ?></td>
                                                        <td><?php echo $rower['visit_to']; ?></td>
                                                        <td><?php echo $rower['descrip']; ?></td>

                                                        <?php if ($rower['visit_date'] <= $todate) {
                                                            if ($rower['status'] == 'Completed') {
                                                                ?>
                                                                <td style="text-align:center;"><?= $rower['remarks'] ?></td>
                                                                <td style="text-align:center;">
                                                                    <?php if ($rower['up_photo'] != '-') { ?>
                                                                        <a href="javascript:void(0);"
                                                                            onclick="showImagePopup('assets/doc/<?= $rower['up_photo'] ?>')">
                                                                            <img src="assets/doc/<?= $rower['up_photo'] ?>"
                                                                                style="width:60px;" class="img img-thumbnail">
                                                                        </a>
                                                                    <?php } else {
                                                                        ?>
                                                                        <small class="text-danger">Not Uploaded</small>
                                                                        <?php
                                                                    }
                                                                    ?>
                                                                </td>
                                                                <?php
                                                            } else {
                                                                ?>
                                                                <td colspan="2">
                                                                    <center><small class="text-danger">Report Not Submitted</small>
                                                                    </center>
                                                                </td>
                                                            <?php }
                                                        } else { ?>
                                                            <td colspan="2">
                                                                <center><small class="text-danger">----</small></center>
                                                            </td>
                                                        <?php } ?>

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