<!doctype html>
<html lang="en">
<?php require 'head.php'; ?>

<body data-sidebar="colored">
    <!-- <body data-layout="horizontal" data-topbar="dark"> -->
    <!-- Begin page -->
    <div id="layout-wrapper">
        <?php require 'navbar.php'; ?>
        <?php require 'sidebar.php'; ?>
        <div class="main-content">

            <div class="page-content">
                <div class="container-fluid">
                    <div class="row">
                        <div class="col-xl-12 col-md-12">
                            <div class="card">
                                <div class="card-body">
                                    <div class="d-flex align-items-center">
                                        <div class="flex-grow-1 overflow-hidden ms-4">
                                            <h3 class="fs-4 flex-grow-1 mb-3 text-center" style="margin-top:1rem;">
                                                महालक्ष्मी स्टॉक उपलब्धता </h3>
                                        </div>
                                    </div>
                                    <div class="">
                                        <form method="POST">
                                            <div class="row">
                                                <div class="col-md-3">
                                                </div>
                                                <div class="col-md-6 row" style="border:2px solid blue; border-radius:5px; padding:10px 0px;">
                                                    <div class="col-md-12 mt-2 mb-2">
                                                        <h5 class="text-center text-info">वित्तीय वर्ष चुनें</h5>
                                                        <select name="fin_year" class="form-control" required="">
                                                            <option selected disabled value=""> Select Any One
                                                            </option>
                                                            <option value="2024-2025">2024-2025</option>
                                                            <option value="2025-2026">2025-2026</option>
                                                            <option value="2026-2027">2026-2027</option>
                                                        </select>
                                                    </div>

                                                    <div class="col-md-12">
                                                        <p class="text-danger text-center"
                                                            style="font-size:12px; font-weight:600;"> नोट: सम्बंधित प्रयोजन वित्तीय वर्ष चुनिए !!! </p>
                                                        <center> <input type="submit" class="btn btn-info"
                                                                name="sub_year"></center>
                                                    </div>
                                                </div>
                                                <div class="col-md-3">
                                                </div>
                                            </div>
                                        </form>
                                    </div>

                                    <?php
                                    if (isset($_POST['sub_year'])) {
                                        $fin_year = $_POST['fin_year'];
                                    ?>
                                        <hr>
                                        <div class="mt-5">
                                            <?php
                                            $district = $_SESSION['district'];
                                            $project_code = $_SESSION['project_code'];
                                            $kits = 0;
                                            $kits1 = 0;
                                            $count = 0;
                                            $count1 = 0;
                                            $sqler = "SELECT * FROM maha_allotment_2024 where project='$project_code' and fin_year='$fin_year'";
                                            $resulter = mysqli_query($con, $sqler) or die("Error:databaase not conected 1234");
                                            while ($rower = mysqli_fetch_array($resulter)) {

                                                $kits += $rower['kits'];

                                                $count++;
                                            }
                                            $sqler = "SELECT * FROM maha_ben_2024 where project='$project_code'";
                                            $resulter = mysqli_query($con, $sqler) or die("Error:databaase not conected 1235");
                                            while ($rower = mysqli_fetch_array($resulter)) {

                                                $kits1 += $rower['child_born'];

                                                $count1++;
                                            }
                                            //   echo $count.'-'.$kits;
                                            if ($count == 0 & $kits == 0) {
                                            ?>
                                                <form method="POST" action="form_posting.php">
                                                    <div class="row">
                                                        <div class="col-md-3">
                                                        </div>
                                                        <div class="col-md-6 row"
                                                            style="border:2px solid blue; border-radius:5px; padding:10px 0px;">
                                                            <h5 class="text-center text-success">सर्वप्रथम <?= $fin_year; ?> से पिछले वित्तीय वर्ष की शेष किटों की सख्यां दर्ज़ करे तब आगे बढ़ें। <i class="mdi mdi-stack-overflow"></i>
                                                            </h5>
                                                            <div class="col-md-12"><br>
                                                                <!-- <h4 class="text-center text-info">शेष किटों की संख्या लिखें </h4> -->
                                                                <p class="text-center text-info">
                                                                    <input type="number" name="kits" class="form-control" placeholder="शेष किटों की संख्या लिखें" required>
                                                                    <input type="hidden" name="fin_year" value="<?= $fin_year; ?>">
                                                                </p>

                                                            </div>

                                                            <div class="col-md-12">

                                                                <center> <input type="submit" class="btn btn-info"
                                                                        name="maha_stats"></center>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-3">
                                                        </div>
                                                    </div>
                                                </form>
                                            <?php
                                            }

                                            // else if($count != 0 && $kits >= 0) {
                                            // echo 'hey';
                                            else {
                                                $_SESSION['fin_year'] = $fin_year;
                                                echo "<script>
                                                    window.open('mahalakshmi_stock.php', '_self');
                                                </script>";
                                            }
                                            ?>

                                        </div>
                                    <?php } ?>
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