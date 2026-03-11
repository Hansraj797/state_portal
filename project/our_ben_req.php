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
                                            <h3 class="fs-4 flex-grow-1 mb-3 text-center" style="margin-top:1rem;">हमारे
                                                लाभार्थी: महालक्ष्मी
                                                किट</h3>

                                        </div>
                                    </div>


                                    <div class="table-responsive">
                                        <?php
                                        $district = $_SESSION['district'];
                                        $project_code = $_SESSION['project_code'];
                                        ?>
                                        <table
                                            class="table table-striped table-bordered dt-responsive nowrap"
                                            style="border-collapse: collapse; border-spacing: 0; width: 100%;">
                                            <thead>
                                                <tr>
                                                    <th>क्रम संख्या</th>
                                                    <th>अनुरोध</th>
                                                    <th>नाम</th>
                                                    <th>जन्म तिथि</th>
                                                    <th>मोबाइल नंबर</th>
                                                    <th>आधार नंबर</th>
                                                    <th>आंगनवाड़ी केंद्र का नाम</th>
                                                    <th>आंगनवाड़ी केंद्र कोड</th>
                                                    <th>पता</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php
                                                $rt = 1;
                                                $sqler = "SELECT * FROM maha_ben_2024 WHERE project = '$project_code' AND (status = 'Request' OR status = 'Delete')";
                                                $resulter = mysqli_query($con, $sqler) or die("Error:databaase not conected 123");
                                                while ($rower = mysqli_fetch_array($resulter)) {
                                                    ?>
                                                    <tr>
                                                        <td><?php echo $rt++; ?></td>
                                                        <td><?php if ($rower['status'] == 'Request') { ?><a
                                                                    href="our_ben_req.php?edit_maha_req=<?php echo $rower['id']; ?>"
                                                                    class="btn btn-info">Approve</a><?php } else if ($rower['status'] == 'Delete') { ?>
                                                                    <a href="our_ben_req.php?del_maha=<?php echo $rower['id']; ?>"
                                                                        class="btn btn-danger">Delete</a><?php } ?></td>

                                                        <td><?php echo $rower['name'] ?></td>
                                                        <td><?php echo date('d-M-Y', strtotime($rower['dob'])); ?></td>
                                                        <td><?php echo $rower['ben_mob'] ?></td>
                                                        <td><?php echo $rower['adhar_num'] ?></td>
                                                        <td><?php echo $rower['awc_name'] ?></td>
                                                        <td><?php echo $rower['awc_code'] ?></td>
                                                        <td><?php echo $rower['address'] ?></td>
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
    <?php if (isset($_GET['edit_maha_req'])) {
        $edi_id = $_GET['edit_maha_req'];

        $sqler = "update maha_ben_2024 set status='Pending' where id='$edi_id'";
        $result = mysqli_query($con, $sqler) or die("Error:database not connected");
        if ($result) {
            echo "<script>alert('Status Updated Successfully...')</script>";
            echo "<script>window.open('our_ben_req.php','_self')</script>";
        } else {
            echo "<script>alert('Something went Wrong...')</script>";
            echo "<script>window.open('our_ben_req.php','_self')</script>";
        }
    }

    if (isset($_GET['del_maha'])) {
        $del_maha = $_GET['del_maha'];
        $sql = "delete from maha_ben_2024 where id='$del_maha'";
        $result = mysqli_query($con, $sql) or die("Error:database not connected");
        if ($result) {

            echo "<script>
            Swal.fire({
                title: 'Information Deleted Successfully',
                icon: 'success'
            }).then((result) => {
                if (result.isConfirmed) {
                    window.open('our_ben_req.php', '_self');
                }
            });
        </script>";
        } else {

            echo "<script>
            Swal.fire({
                title: 'Something went wrong',
                text: 'Error: 527',
                icon: 'error'
            }).then((result) => {
                if (result.isConfirmed) {
                    window.open('our_ben_req.php', '_self');
                }
            });
        </script>";
        }
    }
    ?>
    <!-- END layout-wrapper -->
    <div class="modal fade bs-example-modal-lg" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content" style="width:1100px; margin-left:-150px">
                <div class="modal-header">
                    <h5 class="modal-title" id="myLargeModalLabel">महालक्ष्मी किट लॉग
                        प्राप्त किट लॉग</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="table-responsive">
                        <?php
                        $district = $_SESSION['district'];
                        $project_code = $_SESSION['project_code'];
                        ?>
                        <table id="datatable-buttons" class="table table-striped table-bordered dt-responsive nowrap"
                            style="border-collapse: collapse; border-spacing: 0; width: 100%;">
                            <thead>
                                <tr>
                                    <th>क्रम संख्या</th>
                                    <th>नाम</th>
                                    <th>जन्म तिथि</th>
                                    <th>किट वितरण तिथि</th>
                                    <th>जाति श्रेणी</th>
                                    <th>मोबाइल नंबर</th>
                                    <th>आधार नंबर</th>
                                    <th>वितरण संख्या</th>
                                    <th>डिलीवरी की तारीख</th>
                                    <th>बच्चों की जन्म की संख्या</th>
                                    <th>आंगनवाड़ी केंद्र का नाम</th>
                                    <th>आंगनवाड़ी केंद्र कोड</th>
                                    <th>पता</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $rt = 1;
                                $sqler = "SELECT * FROM maha_ben_2024 where project='$project_code' and status='Request'";
                                $resulter = mysqli_query($con, $sqler) or die("Error:databaase not conected 123");
                                while ($rower = mysqli_fetch_array($resulter)) {
                                    ?>
                                    <tr>
                                        <td><?php echo $rt++; ?></td>
                                        <td><?php echo $rower['name'] ?></td>
                                        <td><?php echo date('d-M-Y', strtotime($rower['dob'])); ?></td>
                                        <td><?php echo date('d-M-Y', strtotime($rower['kit_date'])); ?></td>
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
                                        <td><?php echo date('d-M-Y', strtotime($rower['del_date'])); ?></td>
                                        <td><?php echo $rower['child_born'] ?></td>
                                        <td><?php echo $rower['awc_name'] ?></td>
                                        <td><?php echo $rower['awc_code'] ?></td>
                                        <td><?php echo $rower['address'] ?></td>
                                    </tr>
                                <?php } ?>
                            </tbody>
                        </table>
                    </div>

                </div>
            </div><!-- /.modal-content -->
        </div><!-- /.modal-dialog -->
    </div>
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