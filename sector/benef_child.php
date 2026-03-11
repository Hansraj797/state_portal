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
                                                <i class="mdi mdi-human-male-child"></i>
                                            </span>
                                        </div>

                                        <div class="flex-grow-1 overflow-hidden ms-4">
                                            <h3 class="fs-4 flex-grow-1 mb-3 text-center">Add Beneficiaries to Child scheme</h3>

                                        </div>
                                    </div>

                                    <div class="table-responsive">

                                        <?php

                                        $district = $_SESSION['district'];
                                        $db_name = $_SESSION['sdname'];
                                        $sector = $_SESSION['sector'];
                                        ?>

                                        <table id="" class="table table-striped table-bordered dt-responsive nowrap" style="border-collapse: collapse; border-spacing: 0; width: 100%;">
                                            <!-- <h3 class="text-center text-danger">Centers of District : <?= $district ?></h3> -->
                                            <thead>

                                                <tr>
                                                    <th>S.no</th>
                                                    <th>Name</th>
                                                    <th>DOB</th>
                                                    <th>Age</th>
                                                    <th>Caste Category</th>
                                                    <th>Gender</th>
                                                    <th>Mobile</th>
                                                    <th>Adhar Num</th>
                                                    <th>Awc Name</th>
                                                    <th>Awc Code</th>
                                                    <th style="text-align:center;"> Anchal Amrit</th>
                                                    <th style="text-align:center;">Bal Poshan</th>
                                                    <th>Add Scheme</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php
                                                $rt = 1;
                                                $sqler = "SELECT * FROM ben_child where sector='$sector'";
                                                $resulter = mysqli_query($con, $sqler) or die("Error:databaase not conected 123");
                                                while ($rower = mysqli_fetch_array($resulter)) {
                                                    $dob = $rower['dob'];

                                                    $birthdate = new DateTime($dob);
                                                    $today = new DateTime();
                                                    $diff = $birthdate->diff($today);

                                                    $years = $diff->y;
                                                    $months = $diff->m;
                                                    $days = $diff->d;
                                                ?>
                                                    <form method="POST" action="form_posting.php">
                                                        <tr>
                                                            <td><?php echo $rt++; ?></td>
                                                            <td><?php echo $rower['name'] ?></td>
                                                            <td><?php echo date('d-M-Y', strtotime($rower['dob'])); ?></td>
                                                            <td><small style="color:blue;"><?php echo "$years years, $months months, and $days days"; ?></small></td>
                                                            <td><?php echo $rower['caste_category'] ?></td>
                                                            <td><?php echo $rower['gender'] ?></td>
                                                            <td><?php echo $rower['ben_mob'] ?></td>
                                                            <td><?php echo $rower['adhar_num'] ?></td>
                                                            <td><?php echo $rower['awc_name'] ?></td>
                                                            <td><?php echo $rower['awc_code'] ?></td>
                                                            <td style="text-align:center;">
                                                                <input type="checkbox" value="yes" name="anchal_amrit">
                                                            </td>
                                                            <td style="text-align:center;">
                                                                <input type="checkbox" value="yes" name="bal_poshan">
                                                            </td>
                                                            <input type="hidden" name="name" value="<?= $rower['name'] ?>">
                                                            <input type="hidden" name="dob" value="<?= $rower['dob'] ?>">
                                                            <input type="hidden" name="caste_category" value="<?= $rower['caste_category'] ?>">
                                                            <input type="hidden" name="gender" value="<?= $rower['gender'] ?>">
                                                            <input type="hidden" name="ben_mob" value="<?= $rower['ben_mob'] ?>">
                                                            <input type="hidden" name="adhar_num" value="<?= $rower['adhar_num'] ?>">
                                                            <input type="hidden" name="address" value="<?= $rower['address'] ?>">
                                                            <input type="hidden" name="awc_name" value="<?= $rower['awc_name'] ?>">
                                                            <input type="hidden" name="awc_code" value="<?= $rower['awc_code'] ?>">
                                                            <input type="hidden" name="awc_type" value="<?= $rower['awc_type'] ?>">
                                                            <input type="hidden" name="sector" value="<?= $rower['sector'] ?>">
                                                            <input type="hidden" name="project" value="<?= $rower['project'] ?>">
                                                            <input type="hidden" name="district" value="<?= $rower['district'] ?>">
                                                            <td>
                                                                <button type="submit" class="btn btn-info" name="child_ben_add">Add to Scheme</button>
                                                            </td>
                                                        </tr>
                                                    </form>
                                                <?php }  ?>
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
                    <input class="form-check-input theme-choice" type="checkbox" id="dark-mode-switch" data-bsStyle="assets/css/bootstrap-dark.min.css" data-appStyle="assets/css/app-dark.min.html">
                    <label class="form-check-label" for="dark-mode-switch">Dark Mode</label>
                </div>

                <div class="mb-2">
                    <img src="assets/images/layouts/layout-3.jpg" class="img-fluid img-thumbnail" alt="layout-3">
                </div>
                <div class="form-check form-switch mb-5">
                    <input class="form-check-input theme-choice" type="checkbox" id="rtl-mode-switch" data-appStyle="assets/css/app-rtl.min.css">
                    <label class="form-check-label" for="rtl-mode-switch">RTL Mode</label>
                </div>


            </div>

        </div> <!-- end slimscroll-menu-->
    </div>
    <!-- /Right-bar -->

    <?php include 'bottom_links.php'; ?>
</body>

</html>