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
                                        <div class="flex-grow-1 overflow-hidden ms-4">
                                            <h3 class="fs-4 flex-grow-1 mb-3 text-center">Mahila Poshan Stock Availablity 2024-25</h3>
                                        </div>
                                        <!-- <button type="button" style="float:right;" class="btn btn-primary waves-effect waves-light" data-bs-toggle="modal" data-bs-target=".bs-example-modal-lg"><i class="fa fa-plus"></i> Register New Child</button> -->
                                    </div>
                                    <div class="table-responsive">
                                        <?php
                                        $district = $_SESSION['district'];
                                        $db_name = $_SESSION['sdname'];
                                        $sector = $_SESSION['sector'];
                                        $eggs = 0;
                                        $chips = 0;
                                        $count = 0;
                                        $sqler = "SELECT * FROM mahila_allotment where sector='$sector'";
                                        $resulter = mysqli_query($con, $sqler) or die("Error:databaase not conected 123");
                                        while ($rower = mysqli_fetch_array($resulter)) {
                                            if ($rower['status'] == 'balance' || $rower['status'] == 'allotment') {
                                                $eggs += $rower['eggs'];
                                                $chips += $rower['chips'];
                                            } else {
                                                $eggs -= $rower['eggs'];
                                                $chips -= $rower['chips'];
                                            }
                                            $count++;
                                        }
                                        if ($count != 0) {
                                        ?>
                                            <h3 class="text-center text-danger">Sector Current Balance</h3>
                                            <hr>
                                            <div class="row">
                                                <div class="col-md-3">
                                                </div>
                                                <div class="col-md-3">
                                                    <h4 class="text-center text-info">Available Eggs (in kg)</h4>
                                                    <p class="text-center"><strong><?= $eggs; ?> Kg</strong></p>
                                                </div>
                                                <div class="col-md-3">
                                                    <h4 class="text-center text-info">Available Chips Packets</h4>
                                                    <p class="text-center"><strong><?= $chips; ?> Packets</strong></p>
                                                </div>
                                                <div class="col-md-3">
                                                    <button type="button" style="float:right;" class="btn btn-primary waves-effect waves-light" data-bs-toggle="modal" data-bs-target=".bs-example-modal-lg"><i class="fa fa-list"></i> View Log</button>
                                                </div>
                                            </div>
                                            <hr>
                                            <div class="row">
                                                <div class="row col-md-6" style="padding-left:60px; padding-right:60px;">

                                                    <h5 class="text-center text-success">Allotment Entry</h5>

                                                    <?php
                                                    if (isset($_SESSION['mahposh_allot'])) {
                                                        // Display flash message
                                                    ?>
                                                        <span class="text-success"><?= $_SESSION['mahposh_allot'] ?> Successfully !!!</span>
                                                    <?php
                                                        // Clear the flash data
                                                        unset($_SESSION['mahposh_allot']);
                                                    }
                                                    ?>
                                                    <?php $r = 1; ?>
                                                    <form method="POST" action="form_posting.php">
                                                        <div class="mb-3 position-relative">
                                                            <label for="validationTooltip01" class="form-label"><small><?= $r++; ?>.)</small> Allotment Date</label>
                                                            <input type="date" name="alo_date" class="form-control">
                                                        </div>
                                                        <div class="mb-3 position-relative">
                                                            <label><small><?= $r++; ?>.)</small> Alloted Eggs (in No.)</label>
                                                            <input type="number" name="eggs" min="0" class="form-control" required placeholder="Enter Alloted Eggs in Number">
                                                        </div>
                                                        <div class="mb-3 position-relative">
                                                            <label><small><?= $r++; ?>.)</small> Alloted Chips Packets</label>
                                                            <input type="number" name="chips" min="0" class="form-control" placeholder="Enter Alloted Chips Packets" required>
                                                        </div>
                                                        <div class="mb-3 position-relative">
                                                            <label><small><?= $r++; ?>.)</small> Approx Available Date</label>
                                                            <input type="date" name="app_date" class="form-control" required>
                                                        </div>
                                                        <center><button class="btn btn-success" type="submit" name="mah_posh_allot">Submit Allotment</button></center>
                                                    </form>
                                                </div>
                                                <div class="col-md-6" style="padding-left:60px; padding-right:60px;">

                                                    <?php $r = 1; ?>
                                                    <h5 class="text-center text-danger">Consumption entry</h5>
                                                    <?php
                                                    if (isset($_SESSION['mahposh_consum'])) {
                                                        // Display flash message
                                                    ?>

                                                        <span class="text-danger"><?= $_SESSION['mahposh_consum'] ?> Successfully !!!</span>

                                                    <?php
                                                        // Clear the flash data
                                                        unset($_SESSION['mahposh_consum']);
                                                    }
                                                    ?>
                                                    <form method="POST" action="form_posting.php">

                                                        <div class="mb-3 position-relative">
                                                            <label for="validationTooltip01" class="form-label"><small><?= $r++; ?>.)</small> Consumption Date</label>
                                                            <input type="date" name="con_date" class="form-control" required>

                                                        </div>
                                                        <div class="mb-3 position-relative">
                                                            <label><small><?= $r++; ?>.)</small> Distributed Eggs (in No.)</label>
                                                            <input type="number" name="eggs" min="0" class="form-control" placeholder="Enter Alloted QTY Available" required>
                                                        </div>
                                                        <div class="mb-3 position-relative">
                                                            <label><small><?= $r++; ?>.)</small> Distributed Chips Packets (in No.)</label>
                                                            <input type="number" name="chips" min="0" class="form-control" placeholder="Enter Alloted Packets Available" required>
                                                        </div>

                                                        <center><button class="btn btn-danger" type="submit" name="mahposh_consum">Submit Consumption</button></center>

                                                    </form>

                                                </div>
                                            </div>

                                        <?php } else {
                                        ?>
                                            <form method="POST" action="form_posting.php">
                                                <div class="row">
                                                    <div class="col-md-3">
                                                    </div>
                                                    <div class="col-md-6 row" style="border:2px solid blue; border-radius:5px; padding:10px 0px;">
                                                        <h5 class="text-center text-success">Enter 2023-24 Balance Stock to Proceed <i class="mdi mdi-stack-overflow"></i></h5>
                                                        <div class="col-md-6">
                                                            <h5 class="text-center text-info">Balance No. of Eggs</h5>
                                                            <p class="text-center text-info"><input type="number" min="0" name="eggs" class="form-control" placeholder="Enter No. of Eggs Available" required></p>
                                                        </div>
                                                        <div class="col-md-6">
                                                            <h5 class="text-center text-info">Balance No. of Chips Packets</h5>
                                                            <p class="text-center text-info"><input type="number" name="chips" class="form-control" min="0" placeholder="Enter No. of Chips Packets Available" required></p>
                                                        </div>
                                                        <div class="col-md-12">
                                                            <p class="text-danger text-center" style="font-size:12px; font-weight:600;">Note: Enter the Remaining balance carried forward from Financial Year 2023-24 !!! </p>
                                                            <center> <input type="submit" class="btn btn-info" name="mah_posh_stats"></center>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-3">
                                                    </div>
                                                </div>
                                            </form>
                                        <?php
                                        }
                                        ?>
                                    </div>

                                </div>
                            </div>

                            <!-- END ROW -->

                        </div>
                        <!-- container-fluid -->
                    </div>
                    <!-- End Page-content -->
                    <div class="modal fade bs-example-modal-lg" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true">
                        <div class="modal-dialog modal-lg">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title" id="myLargeModalLabel">Mahila Poshan Log of Allotment/Consumption Entry</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>
                                <div class="modal-body">
                                    <div class="table-responsive">
                                        <table class="table table-bordered dt-responsive nowrap" style="border-collapse: collapse; border-spacing: 0; width: 100%;">
                                            <thead>
                                                <tr>
                                                    <th>S.no</th>
                                                    <th>Sector</th>
                                                    <th>Allotment/Consumption Entry Date</th>
                                                    <th>Alloted Quantity (in kg)</th>
                                                    <th>Alloted Packets</th>
                                                    <th>Approx Available Date</th>
                                                    <th>Status</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php
                                                $rt = 1;

                                                $sqler = "SELECT * FROM mahila_allotment where sector='$sector'";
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
                                                ?>
                                                    <tr style="background-color:<?= $as ?>;">
                                                        <td><?php echo $rt++; ?></td>
                                                        <td><?php echo $rower['sector'] ?></td>
                                                        <td><?php echo date('d-M-Y', strtotime($rower['date'])); ?></td>
                                                        <td><?php echo $sign . $rower['eggs'] ?></td>
                                                        <td><?php echo $sign . $rower['chips'] ?></td>
                                                        <td><?php
                                                            if ($rower['app_date'] != '0000-00-00') {
                                                                echo date('d-M-Y', strtotime($rower['app_date']));
                                                            } else {
                                                                echo '----';
                                                            }
                                                            ?></td>
                                                        <td><?php echo $rower['status'] ?></td>
                                                    </tr>
                                                <?php }  ?>
                                            </tbody>
                                        </table>
                                    </div>

                                </div>
                            </div><!-- /.modal-content -->
                        </div><!-- /.modal-dialog -->
                    </div><!-- /.modal -->


                    <script>
                        function validateDOB() {
                            var dobInput = document.getElementById("dob").value;
                            var dob = new Date(dobInput);
                            var now = new Date();
                            var minDate = new Date();
                            var maxDate = new Date();

                            // Set minDate to 3 years ago
                            minDate.setFullYear(now.getFullYear() - 6);

                            // Set maxDate to 6 years ago
                            maxDate.setFullYear(now.getFullYear() - 3);

                            if (dob < minDate || dob > maxDate) {
                                document.getElementById("dobError").textContent = "DOB must be between 3 and 6 years ago.";
                                document.getElementById("dob").value = "";
                            } else {
                                document.getElementById("dobError").textContent = "";
                            }
                        }
                    </script>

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