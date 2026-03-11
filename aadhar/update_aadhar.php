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
                                            <h3 class="fs-4 flex-grow-1 mb-3 text-center">Update Aadhar Log 2024-25</h3>
                                        </div>
                                        <button type="button" style="float:right;"
                                            class="btn btn-primary waves-effect waves-light" data-bs-toggle="modal"
                                            data-bs-target=".bs-example-modal-lg"><i class="fa fa-plus"></i> Register
                                            Update
                                            Aadhar Log</button>
                                    </div>
                                    <?php
                                    if (isset($_SESSION['visit_log_update'])) {
                                        // Display flash message
                                        ?>
                                        <div class="alert alert-success alert-solid" role="alert">
                                            <span class="fw-medium"><?= $_SESSION['visit_log_update'] ?> <span
                                                    class="fw-medium">Successfully !!!</span>
                                        </div>

                                        <?php


                                        // Clear the flash data
                                        unset($_SESSION['visit_log_update']);
                                    }
                                    ?>

                                    <div class="table-responsive">

                                        <?php

                                        // $district = $_SESSION['district'];
                                        // $db_name = $_SESSION['sdname'];
                                        // $sector = $_SESSION['sector'];
                                        ?>
                                        <table id="datatable-buttons"
                                            class="table table-striped table-bordered dt-responsive nowrap"
                                            style="border-collapse: collapse; border-spacing: 0; width: 100%;">
                                            <thead>
                                                <tr>
                                                    <th>S.no</th>
                                                    <th>Name</th>
                                                    <th>Mobile <br>Number</th>
                                                    <th>District</th>
                                                    <th>Project</th>
                                                    <th>Sector</th>
                                                    <th>Aadhar <br>Number</th>
                                                    <th>Amount</th>
                                                    <th>Category</th>
                                                    <th>Date</th>
                                                    <th>Remark</th>
                                                    <th>Status</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php
                                                $rt = 1;
                                                $sqler = "SELECT * FROM update_aadhar";
                                                $resulter = mysqli_query($con, $sqler) or die("Error:databaase not conected 123");
                                                while ($rower = mysqli_fetch_array($resulter)) {

                                                    ?>
                                                    <tr>
                                                        <td><?php echo $rt++; ?></td>
                                                        <td><?php echo $rower['name'] ?></td>

                                                        <td><?php echo $rower['mob'] ?></td>
                                                        <td><?php echo $rower['district'] ?></td>
                                                        <td><?php echo $rower['project'] ?></td>
                                                        <td><?php echo $rower['sector'] ?></td>
                                                        <td><?php echo $rower['aadhar'] ?></td>
                                                        <td><?php echo $rower['amount'] ?></td>
                                                        <td><?php echo $rower['cat'] ?></td>
                                                        <td><?php echo date("d-M-Y", strtotime($rower['a_date'])) ?></td>
                                                        <td><?php echo $rower['remark'] ?></td>
                                                        <td><?php echo $rower['status'] ?></td>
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
                                <h5 class="modal-title" id="myLargeModalLabel">Register Update Aadhar Details</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"
                                    aria-label="Close"></button>
                            </div>
                            <div class="modal-body">
                                <form action="form_posting.php" Method="POST"
                                    action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>"
                                    enctype="multipart/form-data">
                                    <div class="row">

                                        <div class="row col-md-12">
                                            <div class="col-md-6 mb-3 position-relative">
                                                <label>Name</label>
                                                <input type="text" class="form-control" name="name"
                                                    placeholder="Enter Name Here" min="0" />
                                            </div>

                                            <div class="col-md-6 mb-3 position-relative">
                                                <label>Mobile Number</label>
                                                <input type="text" class="form-control" name="mob" required
                                                    placeholder="Enter Number Here" min="0" maxlength="10" />
                                            </div>
                                            <div class="col-md-6 mb-3 position-relative">
                                                <label for="text">District Name:</label>
                                                <select name="district" class="form-control"
                                                    onChange="getSector(this.value);">
                                                    <option selected="" disabled="">Choose District Name</option>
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
                                            <script>
                                                function getSector(val) {
                                                    $.ajax({
                                                        type: 'post',
                                                        url: '../sect_choose.php',
                                                        data: 'district=' + val,
                                                        success: function (data) {
                                                            console.log(data);
                                                            $("#sect-list").html(data);
                                                        }
                                                    });
                                                }
                                            </script>
                                            <div class="col-md-6 mb-3 position-relative">
                                                <label style="color:#000000;">Choose Sector</label>
                                                <select name="sector" required="" id="sect-list" class="form-control">
                                                    <option>Choose district to show Sector List</option>

                                                </select>
                                                <input type="hidden" name="project">
                                            </div>
                                            <div class="col-md-6 mb-3 position-relative">
                                                <label for="ctt">Choose Category Of Updation:</label>
                                                <select class="form-control" id="ctt" name="cat" required="">
                                                    <option selected="" disabled="">Choose Category</option>
                                                    <option value="Mandatory Biometric Update (05 to 07 years and 15 to 17 years)">Mandatory Biometric Update (05 to 07 years and 15 to 17 years)
                                                    </option>
                                                    <option value="Mandatory Biometric Update (07 to 15 years & more than 17 years)">Mandatory Biometric Update (07 to 15 years & more than 17 years)
                                                    </option>
                                                    <option value="Other Biometric Update (with or without Demographic updates)">Other Biometric Update (with or without Demographic updates)
                                                    </option>
                                                    <option value="Demographic update in online mode or at Aadhaar Enrolment Centre using ECMP/UCL /CELC">Demographic update in online mode or at Aadhaar Enrolment Centre using ECMP/UCL /CELC
                                                    </option>
                                                    <option value="PoA/ PoI Document Update at Aadhaar Enrolment Centre">PoA/ PoI Document Update at Aadhaar Enrolment Centre
                                                    </option>
                                                    <option value="PoA/ PoI Document Update through SSUP Portal">PoA/ PoI Document Update through SSUP Portal
                                                    </option>
                                                </select>
                                            </div>
                                            <div class="col-md-6 mb-3 position-relative">
                                                <label>Aadhar Number</label>
                                                <input type="text" class="form-control" name="aadhar" required
                                                    placeholder="Enter Aadhar Number" maxlength="12" minlength="12" />

                                            </div>
                                            <div class="col-md-6 mb-3 position-relative">
                                                <label>Amount</label>
                                                <input type="text" class="form-control" name="amount" required
                                                    placeholder="Enter Amount" />
                                            </div>

                                            <div class="col-md-6 mb-3 position-relative">
                                                <label>Date</label>
                                                <input type="date" class="form-control" name="a_date" required />
                                            </div>

                                            <div class="col-md-6 mb-3 position-relative">
                                                <label for="sts">Choose current Status:</label>
                                                <select class="form-control" id="sts" name="status" required="">
                                                    <option selected="" disabled="">Choose Status</option>
                                                    <option value="Pending">Pending</option>
                                                    <option value="Completed">Completed</option>
                                                </select>
                                            </div>
                                            <div class="col-md-6 mb-3 position-relative">
                                                <label>Remark</label>
                                                <textarea type="text" class="form-control" name="remark" required
                                                    placeholder="Enter Remark Here" rows="1" min="0"></textarea>
                                            </div>
                                        </div>
                                    </div><br>
                                    <center>
                                        <button type="submit" name="upadte_aadhar"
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