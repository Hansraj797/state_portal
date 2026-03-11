<!doctype html>
<html lang="en">


<?php require 'head.php'; ?>

<body data-sidebar="colored">

    <!-- <body data-layout="horizontal" data-topbar="dark"> -->

    <!-- Begin page -->
    <div id="layout-wrapper">
        <?php require 'navbar.php'; ?>




        <!-- ========== Left Sidebar Start ========== -->
        <?php  require 'sidebar.php'; ?>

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
                                                <i class="mdi mdi-hand-heart-outline"></i>
                                            </span>
                                        </div>
                                        <div class="flex-grow-1 overflow-hidden ms-4">
                                            <h3 class="fs-4 flex-grow-1 mb-3">महालक्ष्मी किट लॉग : प्राप्त किट संशोधन
                                            </h3>
                                        </div>
                                    </div>
                                    <?php
                                    $district = $_SESSION['district'];
                                    $db_name = $_SESSION['db_use'];
                                    $sdname = $_SESSION['sdname'];
                                    $sector = $_SESSION['sector'];
                                    ?>
                                    <?php


                                    if (isset($_GET['edit_data'])) {
                                        $_SESSION['edi_id']=$edi_id = $_GET['edit_data'];
                                        $r = 1;

                                        $sqler = "SELECT * FROM maha_allotment where id='$edi_id'";
                                        $resulter = mysqli_query($con, $sqler) or die("Error:databaase not conected 123");
                                        while ($rower = mysqli_fetch_array($resulter)) {
                                            $as = '#ffc4c4';
                                            $sign = '-';
                                            if ($rower['status'] == 'balance') {
                                                $as = '#d4d4f7';
                                                $sign = '+';
                                            } else if ($rower['status'] == 'allotment') {
                                                $as = '#d6ffd6';
                                                $sign = '+';
                                            }
                                            ?><br><br><br>
                                            <div class="row">
                                                <div class="col-md-2"></div>
                                                <div class="col-md-8">
                                                    <form method="POST" action="">
                                                        <div class="mb-3 position-relative">
                                                            <label for="validationTooltip01"
                                                                class="form-label"><small><?= $r++; ?>.)</small> प्राप्ति की
                                                                तारीख</label>
                                                            <input type="hidden" name="ch_id"
                                                                value="<?php echo $rower['id']; ?>">
                                                            <input type="date" name="alo_date" min="2024-04-01"
                                                                class="form-control" value="<?php echo $rower['date']; ?>">
                                                        </div>
                                                        <div class="mb-3 position-relative">
                                                            <label><small><?= $r++; ?>.)</small> प्राप्त किट</label>
                                                            <input type="text" pattern="^\d*(\.\d{0,3})?$" name="kits"
                                                                class="form-control" value="<?php echo $rower['kits']; ?>"
                                                                placeholder="उपलब्ध आवंटित मात्रा दर्ज करें">
                                                        </div>
                                                        <div class="mb-3 position-relative">
                                                            <label for="validationTooltip01"
                                                                class="form-label"><small><?= $r++; ?>.)</small> क्वार्टर
                                                                चुनें</label>
                                                            <select name="quarter" class="form-control">
                                                                <option value="" disabled>--क्वार्टर चुनें--</option>
                                                                <option value="Apr-May-June" <?php if ($rower['quarter'] == 'Apr-May-June') { ?> selected="" <?php } ?>>Apr-May-Jun</option>
                                                                <option value="Jul-Aug-Sep" <?php if ($rower['quarter'] == 'Jul-Aug-Sep') { ?> selected="" <?php } ?>>Jul-Aug-Sep</option>
                                                                <option value="Oct-Nov-Dec" <?php if ($rower['quarter'] == 'Oct-Nov-Dec') { ?> selected="" <?php } ?>>Oct-Nov-Dec</option>
                                                                <option value="Jan-Feb-Mar" <?php if ($rower['quarter'] == 'Jan-Feb-Mar') { ?> selected="" <?php } ?>>Jan-Feb-Mar</option>
                                                            </select>
                                                        </div>
                                                        <center><button class="btn btn-success" type="submit"
                                                                name="edit_data1">आवंटन अपडेट करें</button></center>
                                                    </form>
                                                </div><?php }
                                    } ?>
                                        <div class="col-md-2"></div>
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
            if (isset($_POST['edit_data1'])) {

                $alo_date = $_POST['alo_date'];
                $kits = $_POST['kits'];
                $quarter = $_POST['quarter'];
                $ch_id = $_SESSION['edi_id'];

                $user_ip = $_SERVER['REMOTE_ADDR'];
                date_default_timezone_set("Asia/Calcutta");
                $date = date('Y-m-d H:i:s');

                $sqler = "update maha_allotment set date='$alo_date', kits='$kits',quarter='$quarter', updated_on='$date' where id='$ch_id'";

                $result = mysqli_query($con, $sqler) or die("Error:database not connected");
                if ($result) {
                    echo "<script>alert('Mahalakshmi Kit Data Updated Successfully...')</script>";
                    echo "<script>window.open('mahalakshmi_stock.php','_self')</script>";
                } else {
                    echo "<script>alert('Something went Wrong...')</script>";
                    echo "<script>window.open('mahalakshmi_stock.php','_self')</script>";
                }
            }
            ?>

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