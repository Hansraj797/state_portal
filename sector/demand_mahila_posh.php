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
                                            <h3 class="fs-4 flex-grow-1 mb-3 text-center">Mahila Poshan Demand 2024-25</h3>
                                        </div>
                                        <!-- <button type="button" style="float:right;" class="btn btn-primary waves-effect waves-light" data-bs-toggle="modal" data-bs-target=".bs-example-modal-lg"><i class="fa fa-plus"></i> Register New Child</button> -->
                                    </div>
                                    <div class="table-responsive">
                                        <?php
                                        $district = $_SESSION['district'];
                                        $db_name = $_SESSION['sdname'];
                                        $sector = $_SESSION['sector'];
                                        $eggs = 0;
                                        $khajur = 0;
                                        $count = 0;
                                        
                                        $r=0;
                                        $sql="select * from mahila_posh_demand where sector='$sector' and district='$district'";
                                        $result=mysqli_query($con, $sql)or die("Error:database not connected");
                                        if(mysqli_num_rows($result)>0)
                                        {
                                            while($row=mysqli_fetch_array($result))
                                            {
                                                $eggs += $row['eggs'];
                                                //$eggs=$row['eggs'];
                                                $khajur+=$row['khajur'];
                                                
                                            }
                                           
                                               
                                
                                        ?>
                                            <h3 class="text-center text-danger">Sector Current Demand</h3>
                                            <hr>
                                            <div class="row">
                                                
                                                <div class="col-md-4">
                                                    <h5 class="text-center text-info">अण्डा खाने वाले लाभार्थियों की सं0</h5>
                                                    <p class="text-center"><strong><?= $eggs; ?></strong></p>
                                                </div>
                                                <div class="col-md-4">
                                                    <h5 class="text-center text-info">अण्डे के स्थान पर खजूर खाने वालों की सं0</h5>
                                                    <p class="text-center"><strong><?= $khajur; ?></strong></p>
                                                </div>
                                                <div class="col-md-4">
                                                    <button type="button" style="float:right;" class="btn btn-primary waves-effect waves-light" data-bs-toggle="modal" data-bs-target=".bs-example-modal-lg"><i class="fa fa-list"></i> View Log</button>
                                                </div>
                                            </div>
                                        <?php 
                                            
                                        }
                                        else {
                                            ?>
                                            <div class="row">
                                                
                                                <div class="col-md-4">
                                                    <h5 class="text-center text-info">अण्डा खाने वाले लाभार्थियों की सं0</h5>
                                                    <p class="text-center"><strong><?= $eggs; ?></strong></p>
                                                </div>
                                                <div class="col-md-4">
                                                    <h5 class="text-center text-info">अण्डे के स्थान पर खजूर खाने वालों की सं0</h5>
                                                    <p class="text-center"><strong><?= $khajur; ?></strong></p>
                                                </div>
                                                <div class="col-md-4">
                                                    <button type="button" style="float:right;" class="btn btn-primary waves-effect waves-light" data-bs-toggle="modal" data-bs-target=".bs-example-modal-lg"><i class="fa fa-list"></i> View Log</button>
                                                </div>
                                            </div>
                                            <?php
                                        }
                                        ?>

                                            <hr>
                                           
                                            <div class="row">
                                            <form method="POST" action="form_posting.php">
                                                <div class="row">
                                                    <div class="col-md-2">
                                                    </div>
                                                    <div class="col-md-8 row" style="border:2px solid blue; border-radius:5px; padding:10px 0px;">
                                                        <h5 class="text-center text-success">Enter 2023-24 Mahila Poshan Demand <i class="mdi mdi-stack-overflow"></i></h5>
                                                        <div class="col-md-4">
                                                            <h5 class="text-center text-info">अण्डा खाने वाले लाभार्थियों की सं0</h5>
                                                            <p class="text-center text-info"><input type="number" min="0" name="eggs" class="form-control" placeholder="Enter Eggs Demand" required></p>
                                                        </div>
                                                        <div class="col-md-4">
                                                            <h5 class="text-center text-info">खजूर खाने वाले लाभार्थियों  की सं0</h5>
                                                            <p class="text-center text-info"><input type="number" name="khajur" class="form-control" min="0" placeholder="Enter Khajur Demand" required></p>
                                                        </div>

                                                        <div class="col-md-4">
                                                            <h5 class="text-center text-info">Quater Demand </h5>
                                                            <select name="quarter" class="form-control">
                                                                <option selected  disabled> Select Any One</option>
                                                            <option value="Apr-May-June">First Quater(Apr/May/June)</option>
                                                            <option value="July-Aug-Sept">Second Quater(July/Aug/Sept)</option>
                                                            <option value="Oct-Nov-Dec">Third Quater(Oct/Nov/Dec)</option>
                                                            <option value="Jan-Feb-March">Fourth Quater(Jan/Feb/March)</option>
                                                            
                                                            </select>
                                                        </div>
                                                        <div class="col-md-12">
                                                            <p class="text-danger text-center" style="font-size:12px; font-weight:600;">Note: Enter the Remaining balance carried forward from Financial Year 2023-24 !!! </p>
                                                            <center> <input type="submit" class="btn btn-info" name="mahila_posh_demand"></center>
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
                    <div class="modal fade bs-example-modal-lg" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true">
                        <div class="modal-dialog modal-lg">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title" id="myLargeModalLabel">Mahila Poshan Log of Allotment/Consumption Entry</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>
                                <div class="modal-body">
                                    <div class="table-responsive">
                                        <table class="table table-bordered dt-responsive nowrap" style="border-collapse: collapse; border-spacing: 0; font-size: 11px; width: 100%;">
                                            <thead>
                                                <tr>
                                                    <th>S.no</th>
                                                    <th>Sector</th>
                                                    <th>Quarter</th>
                                                    <th>Eggs Qty (in No)</th>
                                                    <th>Khajur Qty</th>
                                                    <th>Status</th>
                                                    <th>Edit</th>
                                                    <th>Delete</th>
                                              
                                                  

                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php
                                                $rt = 1;
                                                $sqler = "SELECT * FROM mahila_posh_demand where sector='$sector'";
                                                $resulter = mysqli_query($con, $sqler) or die("Error:databaase not conected 123");
                                                while ($rower = mysqli_fetch_array($resulter)) {
                                                    
                                                ?>
                                                    <tr>
                                                        <td><?php echo $rt++; ?></td>
                                                        <td><?php echo $rower['sector'] ?></td>
                                                        <td><?php echo $rower['quarter'] ?></td>
                                                        <td><?php echo $rower['eggs'] ?></td>
                                                        <td><?php echo $rower['khajur'] ?></td> 
                                                        <td><?php echo $rower['sec_status'] ?></td>
                                                        
                                                        <td><a href="demand_mahila_edit.php?id=<?php echo $rower['id']; ?>" class="edit-link switch-modal">Edit</a></td>
                                                        <td><a href="demand_mahila_edit.php?delete=<?php echo $rower['id']; ?>" class="edit-link switch-modal">Delete</a></td>   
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