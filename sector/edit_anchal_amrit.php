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
                                            <h3 class="fs-4 flex-grow-1 mb-3 text-center">Edit/Update Anchal Amrit Demand 2024-25</h3>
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

                                                        $sql = "SELECT * FROM a_m_demand where sector='$sector' and id='$edit_id'";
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
                                                                            <label class="text-center text-info">वित्तीय वर्ष</label>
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
                                                                            <label class="text-info">अवशेष दूध पाउडर की मात्रा (किलोग्राम में)</label>
                                                                            <input type="number" name="avl_milk" value="<?php echo $row['avl_milk']; ?>" class="form-control" id="input2" min="0" required>
                                                                        </div>
                                                                        <div class="col-md-4">
                                                                            <label class="text-center text-info">अभ्युक्ति (किस माह तक का दूध पाउडर उपलब्ध है)</label>
                                                                            <select name="month" class="form-control" required>
                                                                                <option value="" disabled>Select Month</option> <!-- Placeholder -->

                                                                                <?php
                                                                                // Ensure $row['avl_month'] exists before using it
                                                                                $selected_month = isset($row['avl_month']) ? $row['avl_month'] : '';
                                                                                $months = [
                                                                                    "January",
                                                                                    "February",
                                                                                    "March",
                                                                                    "April",
                                                                                    "May",
                                                                                    "June",
                                                                                    "July",
                                                                                    "August",
                                                                                    "September",
                                                                                    "October",
                                                                                    "November",
                                                                                    "December"
                                                                                ];

                                                                                foreach ($months as $month) {
                                                                                    // Check if this month matches the selected one
                                                                                    $selected = ($month == $selected_month) ? 'selected' : '';
                                                                                    echo "<option value='$month' $selected>$month</option>";
                                                                                }
                                                                                ?>
                                                                            </select>
                                                                        </div>

                                                                        <br>
                                                                        <hr>



                                                                        <!---- end of add new fields- --------------->



                                                                        <div class="col-md-4">
                                                                            <label class="text-info">दूध पाउडर वितरित हेतु लाभार्थियों की संख्यां (एक माह)</label>
                                                                            <input type="number" value="<?php echo $row['milk_bene']; ?>" name="milk_bene" class="form-control" id="input1" min="0">
                                                                            <span style="color:red; padding-top: 5px;">Note-> केवल एक माह के
                                                                                लाभार्थियों की संख्या दर्ज़ करे </span>
                                                                        </div>
                                                                        <div class="col-md-4">
                                                                            <label class="text-info">त्रैमासिक मांग</label>
                                                                            <select name="qtr_dmd" class="form-control">
                                                                                <option selected value="<?php echo $row['qtr_dmd']; ?>"><?php echo $row['qtr_dmd']; ?></option>
                                                                                <option value="Apr-May-June">First Quater(Apr/May/June)</option>
                                                                                <option value="July-Aug-Sept">Second Quater(July/Aug/Sept)</option>
                                                                                <option value="Oct-Nov-Dec">Third Quater(Oct/Nov/Dec)</option>
                                                                                <option value="Jan-Feb-March">Fourth Quater(Jan/Feb/March)</option>

                                                                            </select>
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




                                        <!------###########------ Delete Query ------#################--------->
                                        <?php

                                        if (isset($_POST['update'])) {
                                            $fin_yr = $_POST['fin_yr'];
                                            $qtr_dmd = $_POST['qtr_dmd'];
                                            $avl_month = $_POST['month'];
                                            $milk_bene = $_POST['milk_bene'];
                                            $avl_milk = $_POST['avl_milk'];

                                            $sql = "UPDATE a_m_demand SET fin_yr='$fin_yr', qtr_dmd='$qtr_dmd', avl_month='$avl_month',milk_bene='$milk_bene', avl_milk='$avl_milk', updated_on=CURRENT_TIMESTAMP where id='$edit_id' and project_name='$project_name' and sector='$sector' and sec_status='Pending'";
                                            $result = mysqli_query($con, $sql) or die("Error:database not connected");
                                            if ($result) {

                                                echo "<script>
                                        Swal.fire({
                                            title: 'Update Submitted Successfully',
                                            icon: 'success'
                                        }).then((result) => {
                                            if (result.isConfirmed) {
                                                window.open('demand_anchal_amrit.php', '_self');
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
                                           window.open('demand_anchal_amrit.php', '_self');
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