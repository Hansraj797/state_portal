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
                                                <i class="ri-building-line"></i>
                                            </span>
                                        </div>
                                        <div class="flex-grow-1 overflow-hidden ms-4">
                                            <h3 class="fs-4 flex-grow-1 mb-3">Anganwadi Centers</h3>

                                        </div>

                                    </div>
                                    <form method="POST" action="" class="form-inline">
                                        <div class="row mt-2 mb-4">
                                            <div class="row col-md-12">
                                                <div class="col-md-3">
                                                    <label>Choose Type</label>
                                                    <select name="aw_type" class="form-select" required>
                                                        <option selected disabled value="">Select Type
                                                        </option>
                                                        <option value="Worker">Worker</option>
                                                        <option value="Helper">Helper</option>
                                                    </select>
                                                </div>

                                                <div class="col-md-5">
                                                    <label>&nbsp;</label><br>
                                                    <input type="submit" class="btn btn-warning" name="type_filter"
                                                        value="Filter Now">
                                                </div>
                                                <div class="col-md-4">
                                                    <label>&nbsp;</label><br>
                                                    <center>
                                                        <a href="verification_aw_project.php" type="button"
                                                            class="btn btn-primary waves-effect waves-light"><i
                                                                class="fa fa-list"></i> Project Wise</a>
                                                    </center>
                                                </div>

                                            </div>
                                        </div>
                                    </form>

                                    <?php
                                    if (isset($_POST['type_filter'])) {
                                        $_SESSION['aw_type'] = $type1 = $_POST['aw_type'];
                                    } else {
                                        $_SESSION['aw_type'] = 'Worker';
                                    }
                                    ?>
                                    <h4 class="text-center mb-4">View Data of : <span
                                            style="color:red"><?= $_SESSION['aw_type'] ?></span></h4>

                                    <div class="table-responsive">
                                        <table id="datatable-buttons"
                                            class="table table-striped table-bordered dt-responsive nowrap"
                                            style="border-collapse: collapse; border-spacing: 0; width: 100%;">
                                            <thead class="text-center">
                                                <tr>
                                                    <th>SN</th>
                                                    <th>District</th>
                                                    <th>AWC Center</th>
                                                    <th>Total <?= $_SESSION['aw_type']?></th>
                                                    <th>Uploaded Forms</th>
                                                    <th>Pending Forms</th>
                                                    <th>Verified Forms</th>
                                                    <th>Pending for Supervisor</th>
                                                    
                                                </tr>
                                            </thead>
                                            <tbody class="text-center">
                                                <?php
                                                $aw_type = $_SESSION['aw_type'];
                                                $i = 0;
                                                $tawc = 0;
                                                        $taww = 0;
                                                        $tuploaded = 0;
                                                        $tfinal = 0;
                                                        $tunverified = 0;
                                                        $tpending = 0;
                                                $sql3 = "SELECT district, sdname FROM district";
                                                $result3 = mysqli_query($con, $sql3);

                                                if (!$result3) {
                                                    die("Error fetching districts: " . mysqli_error($con));
                                                }

                                                while ($row3 = mysqli_fetch_assoc($result3)) {
                                                    $district = $row3['district'];
                                                    $db_name = $row3['sdname'];

                                                    // Get all AWC codes from the district's table
                                                    $sql4 = "SELECT awc_code FROM $db_name WHERE awc_code IS NOT NULL AND awc_code != ''";
                                                    $result4 = mysqli_query($con, $sql4);

                                                    if (!$result4) {
                                                        die("Error fetching AWC codes: " . mysqli_error($con));
                                                    }
                                                    $i++;
                                                    $awc_codes = [];
                                                    while ($row4 = mysqli_fetch_assoc($result4)) {
                                                        $awc_codes[] = "'" . mysqli_real_escape_string($con, $row4['awc_code']) . "'";
                                                    }

                                                    $awc = count($awc_codes);
                                                    $uploaded = $final = $unverified = $pending = 0;
                                                    $fill_by='';

                                                    if ($awc > 0) {
                                                        $awc_list = implode(",", $awc_codes);

                                                        if ($aw_type == 'Worker') {
                                                            $sql2 = "SELECT status, fill_by FROM aww_step3 WHERE awc_code IN ($awc_list)";
                                                        } else {
                                                            $sql2 = "SELECT status, fill_by FROM awh_step3 WHERE awc_code IN ($awc_list)";
                                                        }
                                                        $result2 = mysqli_query($con, $sql2);

                                                        if (!$result2) {
                                                            die("Error fetching aww_step3 data: " . mysqli_error($con));
                                                        }
                                                        $aww = 0;
                                                        
                                                        while ($row2 = mysqli_fetch_assoc($result2)) {
                                                            $aww++;
                                                            $status = $row2['status'];
                                                            $fill_by = $row2['fill_by'];

                                                            if ($fill_by == 'Supervisor' || $fill_by == 'Verified') {
                                                                $final++;
                                                            } elseif ($fill_by == 'Center') {
                                                                $unverified++;
                                                            } elseif ($fill_by == '') {
                                                                $pending++;
                                                            }
                                                            
                                                            if ($fill_by != '') {
                                                                $uploaded++;
                                                            }
                                                        }
                                                        $tawc += (int) $awc;
                                                        $taww += (int) $aww;
                                                        $tfinal += (int) $final;
                                                        $tunverified += (int) $unverified;
                                                        $tpending += (int) $pending;
                                                        $tuploaded += (int) $uploaded;
                                                    }

                                                    echo "<tr>
                                                    <td>$i</td>
                                                    <td>$district</td>
                                                    <td>$awc</td>
                                                    <td>$aww</td>
                                                    <td>$uploaded</td>
                                                    <td>$pending</td>
                                                    <td>$final</td>
                                                    <td>$unverified</td>
                                                </tr>";
                                                }
                                                ?>
                                            </tbody>
                                            <tfoot style="font-weight:bold;" class="text-center">
                                                <tr>
                                                    <td></td>
                                                    <td>Total -></td>
                                                    <td><?php echo $tawc; ?></td>
                                                    <td><?php echo $taww; ?></td>
                                                    <td><?php echo $tuploaded; ?></td>
                                                    <td><?php echo $tpending; ?></td>
                                                    <td><?php echo $tfinal; ?></td>
                                                    <td><?php echo $tunverified; ?></td>
                                                </tr>
                                            </tfoot>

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