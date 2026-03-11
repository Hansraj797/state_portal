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
                                            <h3 class="fs-4 flex-grow-1 mb-3 text-center">Edit/Update Bal Poshan Demand 2024-25</h3>
                                        </div>
                                        <!-- <button type="button" style="float:right;" class="btn btn-primary waves-effect waves-light" data-bs-toggle="modal" data-bs-target=".bs-example-modal-lg"><i class="fa fa-plus"></i> Register New Child</button> -->
                                    </div>
                                    <div class="table-responsive">
                                        <?php
                                        $district = $_SESSION['district'];
                                        $db_name = $_SESSION['sdname'];
                                        $project_name = $_SESSION['project_name'];
                                        $sector = $_SESSION['sector'];

                                        ?>



                                        <!---- Edit form -------------------->
                                        <!-- Second Modal -->


                                        <div class="row" style="min-height:500px;">
                                            <div class="col-md-12">
                                                <div class="col-md-2">

                                                </div>
                                                <div class="col-md-12">
                                                    <?php
                                                    if (isset($_GET['edit'])) {
                                                        $edit = $_GET['edit'];
                                                        $edit_id = $_SESSION['edit'] = $edit;

                                                        $sql = "SELECT * FROM b_p_demand where sector='$sector' and id='$edit_id'";
                                                        $result = mysqli_query($con, $sql) or die("Error:databaase not conected 123");
                                                        while ($row = mysqli_fetch_array($result)) {
                                                            // Database connection
                                                            // Fetch item data from the database

                                                    ?>
                                                            <form method="POST" action="">
                                                                <div class="row">
                                                                    <div class="col-md-1">
                                                                    </div>
                                                                    <div class="col-md-10 row" style="border:2px solid blue; border-radius:5px; padding:10px 0px;">
                                                                        <h5 class="text-center text-success">Edit Bal Poshan Demand <i class="mdi mdi-stack-overflow"></i></h5>
                                                                        <!---- add New fields------------------>

                                                                        <div class="col-md-4">
                                                                            <h5 class="text-center text-info">वित्तीय वर्ष</h5>
                                                                            <select name="fin_yr" class="form-control">
                                                                                <?php
                                                                                $selected_fin_yr = isset($row['fin_yr']) ? $row['fin_yr'] : '';
                                                                                ?>
                                                                                <option value="" disabled>Select Financial Year</option> <!-- Placeholder -->
                                                                                <option value="2024-25" <?php echo ($selected_fin_yr == "2024-25") ? 'selected' : ''; ?>>2024-25</option>
                                                                                <option value="2025-26" <?php echo ($selected_fin_yr == "2025-26") ? 'selected' : ''; ?>>2025-26</option>
                                                                                <option value="2026-27" <?php echo ($selected_fin_yr == "2026-27") ? 'selected' : ''; ?>>2026-27</option>
                                                                            </select>
                                                                        </div>

                                                                        <div class="col-md-4">
                                                                            <h5 class="text-center text-info">त्रिमाह मांग</h5>
                                                                            <select name="qtr_dmd" class="form-control">
                                                                                <option selected value="<?php echo $row['qtr_dmd']; ?>"><?php echo $row['qtr_dmd']; ?></option>
                                                                                <option value="Apr-May-June">First Quater(Apr/May/June)</option>
                                                                                <option value="July-Aug-Sept">Second Quater(July/Aug/Sept)</option>
                                                                                <option value="Oct-Nov-Dec">Third Quater(Oct/Nov/Dec)</option>
                                                                                <option value="Jan-Feb-March">Fourth Quater(Jan/Feb/March)</option>

                                                                            </select>
                                                                        </div>
                                                                        <div class="col-md-4">
                                                                            <label class="text-info">पिछला अवशेष</label>
                                                                            <input type="number" name="old_bal" class="form-control mb-3" min="0" placeholder="Not applicable" readonly>
                                                                        </div><br>
                                                                        <hr>



                                                                        <!---- end of add new fields- --------------->

                                                                        <div class="col-md-4">
                                                                            <p class="text-info">केला खाने वाले लाभार्थियों की सं0</p>
                                                                            <input type="number" value="<?php echo $row['kela_chips_bene']; ?>" name="kela_chips_bene" class="form-control" id="input1" min="0">
                                                                        </div>

                                                                        <div class="col-md-4">
                                                                            <p class="text-info">अण्डा खाने वाले लाभार्थियों की सं0(समस्त लाभार्थी)</p>
                                                                            <input type="number" name="egg_bene" value="<?php echo $row['egg_bene']; ?>" class="form-control" id="input2" min="0" required>
                                                                        </div>


                                                                        <div class="col-md-4">
                                                                            <p class="text-info">अण्डा ना खाने वाले लाभाथियों की संख्या</p>
                                                                            <input type="number" name="not_eat_egg_bene" value="<?php echo $row['not_eat_egg_bene']; ?>" class="form-control" id="result" min="0" required>
                                                                        </div>





                                                                        <div class="col-md-12 p-4">

                                                                            <center> <input type="submit" class="btn btn-info" name="update"></center>
                                                                        </div>

                                                                    </div>
                                                                    <div class="col-md-1">
                                                                    </div>
                                                                </div>
                                                            </form>
                                                    <?php }
                                                    } ?>
                                                </div>

                                            </div>
                                        </div>



                                        <!--- End of Edit Form ---------------->
                                        <script>
                                            // Function to calculate the difference
                                            function calculateDifference() {
                                                var input1 = document.getElementById("input1").value;
                                                var input2 = document.getElementById("input2").value;

                                                // Ensure both inputs have values before calculating
                                                if (input1 !== '' && input2 !== '') {
                                                    var result = parseFloat(input1) - parseFloat(input2);
                                                    document.getElementById("result").value = result;
                                                } else {
                                                    document.getElementById("result").value = ''; // Clear result if inputs are empty
                                                }
                                            }

                                            // Add event listeners to both input boxes to trigger calculation on input
                                            document.getElementById("input1").addEventListener("input", calculateDifference);
                                            document.getElementById("input2").addEventListener("input", calculateDifference);
                                        </script>
                                        <!------###########------ Delete Query ------#################--------->
                                        <?php

                                        if (isset($_POST['update'])) {
                                            $fin_yr = $_POST['fin_yr'];
                                            $qtr_dmd = $_POST['qtr_dmd'];
                                            $egg_bene = $_POST['egg_bene'];
                                            $kela_chips_bene = $_POST['kela_chips_bene'];
                                            $not_eat_egg_bene = $_POST['not_eat_egg_bene'];

                                            $sql = "UPDATE b_p_demand SET fin_yr='$fin_yr', qtr_dmd='$qtr_dmd',kela_chips_bene='$kela_chips_bene', egg_bene='$egg_bene',not_eat_egg_bene='$not_eat_egg_bene' where id='$edit_id' and project_name='$project_name' and sector='$sector' and sec_status='Pending'";
                                            $result = mysqli_query($con, $sql) or die("Error:database not connected");
                                            if ($result) {

                                                echo "<script>
                                        Swal.fire({
                                            title: 'Update Submitted Successfully',
                                            icon: 'success'
                                        }).then((result) => {
                                            if (result.isConfirmed) {
                                                window.open('demand_bal_poshan.php', '_self');
                                            }
                                        });
                                    </script>";
                                            } else {

                                                echo "<script>
                                        Swal.fire({
                                            title: 'Error: Something went wrong:Error',
                                            text: 'Error: 527',
                                            icon: 'error'
                                        }).then((result) => {
                                            if (result.isConfirmed) {
                                           window.open('demand_bal_poshan.php', '_self');
                                            }
                                        });
                                    </script>";
                                            }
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







                    <!--- Edit Java Script ---------

!--- End of Edit Java Script --------->
                </div>
                <!-- end main content-->

            </div>
            <!-- END layout-wrapper -->

            <!-- Right Sidebar -->

            <!-- /Right-bar -->

            <?php include 'bottom_links.php'; ?>
</body>

</html>