<!doctype html>
<html lang="en">

<?php require 'head.php'; ?>

<body data-sidebar="colored">

    <!-- <body data-layout="horizontal" data-topbar="dark"> -->

    <!-- Begin page -->
    <div id="layout-wrapper">
        <?php require 'navbar.php'; ?>

        <?php
        $kit_dis = 0;
        $sqler = "SELECT * FROM maha_ben";
        $resulter = mysqli_query($con, $sqler) or die("Error:databaase not conected 123");
        while ($rower = mysqli_fetch_array($resulter)) {
            $kit_dis += $rower['child_born'];

        }
        ?>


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
                                            <h3 class="fs-4 flex-grow-1 mb-3 text-center">Our Beneficiaries : Mahalaxmi Kit</h3>
                                            <h4 class="fs-4 flex-grow-1 mb-3 text-center text-info" ><span style="background-color:yellow">Total Kits Distributed : <?=$kit_dis?></span><br>
                                        <small class="text-danger" style="font-size:12px;">Note: Kits are distributed per Child Born</small></h4>

                                        </div>

                                    </div>

                                    <div class="table-responsive">
                                        <table id="datatable-buttons"
                                            class="table table-striped table-bordered dt-responsive nowrap"
                                            style="border-collapse: collapse; border-spacing: 0; width: 100%;">
                                            <!-- <h3 class="text-center text-danger">Centers of District : <?= $district ?></h3> -->
                                            <thead>
                                                <tr>
                                                    <th>S.no</th>
                                                    <th>Name</th>
                                                    <th>DOB</th>
                                                    <th>Kit Date</th>
                                                    <th>Caste Category</th>
                                                    <th>Mobile</th>
                                                    <th>Adhar Num</th>
                                                    <th>Delivery No.</th>
                                                    <th>Delivery date</th>
                                                    <th>No. of Child born</th>
                                                    <th>Child Gender</th>
                                                    <th>Address</th>
                                                    <th>AWC Name</th>
                                                    <th>AWC Code</th>
                                                    <th>AWC Type</th>
                                                    <th>Sector</th>
                                                    <th>Project</th>
                                                    <th>District</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php
                                                $rt = 1;
                                                $kit_dis = 0;
                                                $sqler = "SELECT * FROM maha_ben";
                                                $resulter = mysqli_query($con, $sqler) or die("Error:databaase not conected 123");
                                                while ($rower = mysqli_fetch_array($resulter)) {
                                                    $kit_dis += $rower['child_born'];
                                                    ?>
                                                    <tr>
                                                        <td><?php echo $rt++; ?></td>
                                                        <td><?php echo $rower['name'] ?></td>
                                                        <td><?php echo $rower['dob'] ?></td>
                                                        <td><?php echo $rower['kit_date'] ?></td>
                                                        <td><?php echo $rower['caste_category'] ?></td>
                                                        <td>
                                                            <?php if ($rower['ben_mob']) {
                                                                ?>
                                                                XXXXXX<?php echo substr($rower['ben_mob'], -4) ?>
                                                            <?php } ?>
                                                        </td>

                                                        <td>
                                                            <?php if ($rower['adhar_num']) {
                                                                ?>
                                                                XXXX-XXXX-<?php echo substr($rower['adhar_num'], -4) ?>
                                                            <?php } ?>
                                                        </td>
                                                        <td><?php echo $rower['del_no'] ?></td>
                                                        <td><?php echo $rower['del_date'] ?></td>
                                                        <td><?php echo $rower['child_born'] ?></td>
                                                        <td><?php echo $rower['child_gender'] ?></td>
                                                        <td><?php echo $rower['address'] ?></td>
                                                        <td><?php echo $rower['awc_name'] ?></td>
                                                        <td><?php echo $rower['awc_code'] ?></td>
                                                        <td><?php echo $rower['awc_type'] ?></td>
                                                        <td><?php echo $rower['sector'] ?></td>
                                                        <td><?php echo $rower['project'] ?></td>
                                                        <td><?php echo $rower['district'] ?></td>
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