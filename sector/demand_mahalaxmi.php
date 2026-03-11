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
        <!-- Start right Content here ------>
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
                                            <h3 class="fs-4 flex-grow-1 mb-3 text-center">Mahalaxmi Kit Demand 2024-25
                                            </h3><br>
                                        </div>

                                    </div>
                                    <div class="table-responsive">
                                        <?php
                                        $district = $_SESSION['district'];
                                        $db_name = $_SESSION['sdname'];
                                        $sector = $_SESSION['sector'];
                                        $bene = 0;
                                        $req_kit = 0;
                                        $count = 0;

                                        $r = 0;
                                        $sql = "select * from mahalaxmi_demand where sector='$sector' and district='$district'";
                                        $result = mysqli_query($con, $sql) or die("Error:database not connected");
                                        if (mysqli_num_rows($result) > 0) {
                                            while ($row = mysqli_fetch_array($result)) {
                                                $bene += $row['bene'];

                                                $req_kit += $row['req_kit'];

                                            }



                                            ?>
                                            <h3 class="text-center text-danger">Mahalaxmi Current Demand by Sector</h3>
                                            <hr>
                                            <div class="row">

                                                <div class="col-md-4">
                                                    <h5 class="text-center text-info">लाभार्थियों की सं0</h5>
                                                    <p class="text-center"><strong><?= $bene; ?></strong></p>
                                                </div>
                                                <div class="col-md-4">
                                                    <h5 class="text-center text-info">किटो की संख्या</h5>
                                                    <p class="text-center"><strong><?= $req_kit; ?></strong></p>
                                                </div>
                                                <div class="col-md-4">
                                                    <button type="button" style="float:right;"
                                                        class="btn btn-primary waves-effect waves-light"
                                                        data-bs-toggle="modal" data-bs-target=".bs-example-modal-lg"><i
                                                            class="fa fa-list"></i> View Log</button>
                                                </div>
                                            </div>
                                            <?php

                                        } else {
                                            ?>
                                            <div class="row">

                                                <div class="col-md-4 p-4">
                                                    <h5 class="text-center text-info">लाभार्थियों की सं0</h5>
                                                    <p class="text-center"><strong><?= $bene; ?></strong></p>
                                                </div>
                                                <div class="col-md-4 p-4">
                                                    <h5 class="text-center text-info">किटो की संख्या</h5>
                                                    <p class="text-center"><strong><?= $req_kit; ?></strong></p>
                                                </div>
                                                <div class="col-md-4 p-4">
                                                    <button type="button" style="float:right;"
                                                        class="btn btn-primary waves-effect waves-light"
                                                        data-bs-toggle="modal" data-bs-target=".bs-example-modal-lg"><i
                                                            class="fa fa-list"></i> View Log</button>
                                                </div>
                                            </div>
                                            <?php
                                        }
                                        ?>

                                        <hr>

                                        <div class="row" style="min-height:550px;">
                                            <form method="POST" action="form_posting.php">
                                                <div class="row">
                                                    <div class="col-md-2">
                                                    </div>
                                                    <div class="col-md-8 row"
                                                        style="border:2px solid blue; border-radius:5px; padding:10px 0px;">
                                                        <h5 class="text-center text-success">Enter the 2024-25 Mahalaxmi
                                                            Kits Demand<i class="mdi mdi-stack-overflow"></i></h5>
                                                        <div class="col-md-4">
                                                            <h5 class="text-center text-info">लाभार्थियों की सं0</h5>
                                                            <p class="text-center text-info"><input type="number"
                                                                    min="0" name="bene" class="form-control"
                                                                    placeholder="Enter Beneficiary no." required></p>
                                                        </div>
                                                        <div class="col-md-4">
                                                            <h5 class="text-center text-info">किटो की संख्या</h5>
                                                            <p class="text-center text-info"><input type="number"
                                                                    name="req_kit" class="form-control" min="0"
                                                                    placeholder="Enter no. of kit Demand" required></p>
                                                        </div>

                                                        <div class="col-md-4">
                                                            <h5 class="text-center text-info"> Demand Quarter</h5>
                                                            <select name="quarter" class="form-control" required="">
                                                                <option selected disabled value=""> Select Any One
                                                                </option>
                                                                <option value="Apr-May-June">First Quarter(Apr/May/June)
                                                                </option>
                                                                <option value="July-Aug-Sept">Second
                                                                    Quarter(July/Aug/Sept)</option>
                                                                <option value="Oct-Nov-Dec">Third Quarter(Oct/Nov/Dec)
                                                                </option>
                                                                <option value="Jan-Feb-March">Fourth
                                                                    Quarter(Jan/Feb/March)</option>

                                                            </select>
                                                        </div>
                                                        <div class="col-md-12">
                                                            <p class="text-danger text-center"
                                                                style="font-size:12px; font-weight:600;">Note: Enter the
                                                                Remaining balance carried forward from Financial Year
                                                                2023-24 !!! </p>
                                                            <center> <input type="submit" class="btn btn-info"
                                                                    name="mahalaxmi_demand"></center>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-2">
                                                    </div>
                                                </div>
                                            </form>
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
                                    <h5 class="modal-title" id="myLargeModalLabel">Mahalaxmi kit Demand Log</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"
                                        aria-label="Close"></button>
                                </div>
                                <div class="modal-body">
                                    <div class="table-responsive">
                                        <table class="table table-bordered dt-responsive nowrap"
                                            style="border-collapse: collapse; border-spacing: 0; font-size: 11px;  width: 100%;">
                                            <thead>
                                                <tr>
                                                    <th>S.no</th>
                                                    <th>Sector</th>
                                                    <th>Quarter</th>
                                                    <th>Beneficiary(in No.)</th>
                                                    <th>Kits(in No.)</th>
                                                    <th>Status</th>
                                                    <th>Edit</th>
                                                    <th>Delete</th>



                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php
                                                $rt = 1;
                                                $sqler = "SELECT * FROM mahalaxmi_demand where sector='$sector'";
                                                $resulter = mysqli_query($con, $sqler) or die("Error:databaase not conected 123");
                                                while ($rower = mysqli_fetch_array($resulter)) {
                                                    $stat = $rower['sec_status'];
                                                    $cstat = $rower['cdpo_status'];
                                                    if ($stat == 'Pending') {
                                                        $f = 'table-warning';
                                                    } else if ($stat == 'Disapproved') {
                                                        $f = 'table-danger';
                                                    }else if ($stat == 'Approved') {
                                                        $f = 'table-success';
                                                    }
                                                    ?>
                                                    <tr class="<?= $f ?>">
                                                        <td><?php echo $rt++; ?></td>
                                                        <td><?php echo $rower['sector'] ?></td>
                                                        <td><?php echo $rower['quarter'] ?></td>
                                                        <td><?php echo $rower['bene'] ?></td>
                                                        <td><?php echo $rower['req_kit'] ?></td>
                                                        <td><?php echo $rower['sec_status'] ?></td>
                                                        <?php
                                                        if ($stat == 'Pending' || $stat == 'Disapproved') {
                                                            ?>
                                                            <td><a href="demand_edit_mahalaxmi.php?id=<?php echo $rower['id']; ?>"
                                                                    class="edit-link switch-modal">Edit</a></td>
                                                           
                                                        <?php } ?><?php
                                                        if ($stat == 'Pending' && $cstat=='') {
                                                            ?>
                                                            <td><a href="demand_edit_mahalaxmi.php?delete=<?php echo $rower['id']; ?>"
                                                            class="edit-link switch-modal">Delete</a></td>
                                                            
                                                        <?php } 
                                                        else if($stat == 'Approved')
                                                        {
                                                            ?>
                                                            <td><small style="color:grey;">-</small></td>
                                                            <td><small style="color:grey;">-</small></td>
                                                            <?php
                                                        }
                                                        else{?>
                                                            <td><small style="color:grey;">-</small></td>
                                                            <?php } ?>
                                                    </tr>
                                                <?php } ?>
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

            <!-- /Right-bar -->

            <?php include 'bottom_links.php'; ?>
</body>

</html>