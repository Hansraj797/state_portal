<!doctype html>
<html lang="en">


<?php require 'head.php'; ?>

<body data-sidebar="colored">

    <!-- <body data-layout="horizontal" data-topbar="dark"> -->

    <!-- Begin page -->
    <div id="layout-wrapper">
        <?php require 'navbar.php'; ?>
        <!-- ========== Left Sidebar Start ========== -->
        <?php require 'sidebar.php';
        ?>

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
                                                <i class="ri-user-follow-fill"></i>
                                            </span>
                                        </div>
                                        <div class="flex-grow-1 overflow-hidden ms-4">
                                            <h3 class="fs-4 flex-grow-1 mb-3">आंगनवाड़ी सहायिका</h3>

                                        </div>
                                        <!-- <button type="button" style="float:right;"
                                            class="btn btn-primary waves-effect waves-light" data-bs-toggle="modal"
                                            data-bs-target=".bs-example-modal-lg"><i class="fa fa-plus"></i> नई आंगनवाड़ी
                                            सहायिका पंजीकृत करें </button> -->
                                            <a href="add_helper.php" class="btn btn-primary waves-effect waves-light" style="float:right;"><i class="fa fa-plus"></i> नई आंगनवाड़ी
                                            सहायिका पंजीकृत करें</a>
                                    </div>

                                    <!-- modal start -->
                                    <div class="modal fade bs-example-modal-lg" tabindex="-1" role="dialog"
                                        aria-labelledby="myLargeModalLabel" aria-hidden="true">
                                        <div class="modal-dialog modal-lg">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title" id="myLargeModalLabel">आंगनवाड़ी केंद्र
                                                        के लिए नये आंगनवाड़ी सहायिका का पंजीकरण करें
                                                    </h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                        aria-label="Close"></button>
                                                </div>
                                                <div class="modal-body">
                                                    <form action="form_posting.php" Method="POST">
                                                        <div class="mb-3 row">
                                                            <div class="col-md-4 mb-3">
                                                                <label class="fw-bold">आंगनवाड़ी केंद्र का नाम</label>
                                                                <input type="text" class="form-control" value=""
                                                                    name="awc_name" required
                                                                    placeholder="केंद्र का नाम दर्ज करें" />
                                                            </div>
                                                            <div class="col-md-4 mb-3">
                                                                <label class="fw-bold">आंगनवाड़ी केंद्र का कोड</label>
                                                                <input type="text" class="form-control" value=""
                                                                    name="awc_code" required
                                                                    placeholder="केंद्र का कोड दर्ज करें" />
                                                            </div>
                                                            <div class="col-md-4 mb-3">
                                                                <label class="fw-bold">सहायिका का नाम</label>
                                                                <input type="text" class="form-control" value=""
                                                                    name="filer_name" required
                                                                    placeholder="सहायिका का नाम दर्ज करें" />
                                                            </div>
                                                            <div class="col-md-4 mb-3">
                                                                <label class="fw-bold">सहायिका का मोबाइल नं0</label>
                                                                <input type="text" class="form-control" value=""
                                                                    name="filer_mob" required
                                                                    placeholder="मोबाइल नं0 दर्ज करें" />
                                                            </div>
                                                            <div class="col-md-4 mb-3">
                                                                <label class="fw-bold">सहायिका का आधार नं0</label>
                                                                <input type="text" class="form-control" value=""
                                                                    name="adhar_no" required
                                                                    placeholder="आधार नं0 दर्ज करें" />
                                                            </div>
                                                        </div>
                                                        <div class="mb-0">
                                                            <center>
                                                                <button type="submit" name="add_helper"
                                                                    class="btn btn-primary waves-effect waves-light me-1">
                                                                    सहायिका पंजीकृत करें
                                                                </button>
                                                            </center>
                                                        </div>
                                                    </form>
                                                </div>
                                            </div><!-- /.modal-content -->
                                        </div><!-- /.modal-dialog -->
                                    </div>
                                    <!-- modal end -->

                                    <div class="table-responsive">
                                        <?php

                                        $district = $_SESSION['district'];
                                        $db_name = $_SESSION['db_use'];
                                        $sdname = $_SESSION['sdname'];
                                        $sector = $_SESSION['sector'];
                                        ?>
                                        <table id="datatable-buttons"
                                            class="table table-striped table-bordered dt-responsive nowrap"
                                            style="border-collapse: collapse; border-spacing: 0; width: 100%;">
                                            <h3 class="text-center text-danger">सेक्टर के केंद्र : <?= $sector ?></h3>
                                            <thead>

                                                <tr>
                                                    <th>क्रम संख्या</th>
                                                    <th>आंगनवाड़ी केंद्र का नाम</th>
                                                    <th>आंगनवाड़ी केंद्र कोड</th>
                                                    <th>सहायिका का नाम</th>
                                                    <th>मोबाइल नंबर</th>
                                                    <th>दस्तावेज भरें</th>
                                                    <th>Status</th>
                                                    <th>Delete Entry</th>
                                                </tr>
                                            </thead>

                                            <tbody>
                                                <?php
                                                $rt = 1;

                                                $sql = "SELECT distinct awc_code FROM $sdname WHERE sector = '$sector'";
                                                $result = mysqli_query($con, $sql) or die("Error:databaase not conected 123");
                                                while ($row = mysqli_fetch_array($result)) {
                                                    $awc_code = $row['awc_code'];

                                                    $sqler = "SELECT * FROM awh_step1 WHERE awc_code = '$awc_code' and work_type='AWH' AND status!='Hide'";

                                                    $resulter = mysqli_query($con, $sqler) or die("Error:databaase not conected 123");
                                                    while ($rower = mysqli_fetch_array($resulter)) {

                                                        $form_id = $rower['form_id'];

                                                        $sqli = "select * from awh_step3 where form_id='$form_id'";
                                                        $resulti = mysqli_query($con, $sqli) or die("Error:databaase not conected");
                                                        while ($row3 = mysqli_fetch_array($resulti)) {
                                                            $fill_by = $row3['fill_by'];
                                                            $status3 = $row3['status'];
                                                        }
                                                        ?>
                                                        <tr>
                                                            <td><?php echo $rt++; ?></td>
                                                            <td><?php echo $rower['awc_name'] ?></td>
                                                            <td><?php echo $rower['awc_code'] ?></td>
                                                            <td><?php echo $rower['filer_name'] ?></td>
                                                            <td><?php echo $rower['filer_mob'] ?></td>
                                                            <td>
                                                                <?php if ($status3 != 'Final') { ?>
                                                                    <a href="redirect_awh.php?form_id=<?php echo $form_id; ?>">दस्तावेज
                                                                        भरें <i class="fa fa-external-link-alt"></i></a>
                                                                <?php } ?>
                                                            </td>
                                                            <td>
                                                                <?php
                                                                if ($fill_by == 'Supervisor' || $fill_by == 'Verified') {
                                                                    ?>
                                                                    <a href="awh_preview.php?form_id=<?php echo $rower['form_id']; ?>"
                                                                        target="_blank">Verified <i
                                                                            class="fa fa-external-link-alt"></i></a>
                                                                <?php } else if ($fill_by == 'Center') { ?>
                                                                        <a href="awh_preview.php?form_id=<?php echo $rower['form_id']; ?>"
                                                                            target="_blank">Click Here to Verify <i
                                                                                class="fa fa-external-link-alt"></i></a>
                                                                <?php }
                                                                ?>
                                                            </td>
                                                            <td>
                                                                <a href="remove_awh.php?form_id=<?php echo $form_id; ?>"
                                                                    class="btn btn-danger"><i class="fa fa-trash"></i></a>
                                                            </td>
                                                        </tr>
                                                    <?php }
                                                } ?>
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

            <?php //  include 'footer.php';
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