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
                                            <h3 class="fs-4 flex-grow-1 mb-3 text-center">डिमांड पैनल </h3>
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
                                        <h3 class="text-center text-danger"> मुख्यमंत्री महिला पोषण योजना हेतु </h3>
                                    </div>
                                    <hr>
                                    <div class="row">
                                        <form method="POST" action="">
                                            <div class="row">
                                                <div class="col-md-1">
                                                </div>
                                                <div class="col-md-10 row"
                                                    style="border:2px solid blue; border-radius:5px; padding:10px 0px;">
                                                    <h5 class="text-center text-success">सैक्टर वितरण <i
                                                            class="mdi mdi-stack-overflow"></i></h5>
                                                    <!---- add New fields------------------>
                                                    <div class="col-md-4">
                                                        <label class="text-center text-info">वित्तीय वर्ष</label>
                                                        <select name="fin_yr" class="form-control mb-3" required>
                                                            <option selected disabled> वित्तीय वर्ष चुनें</option>

                                                            <option value="2024-25">2024-25</option>
                                                            <option value="2025-26" selected>2025-26</option>
                                                            <option value="2026-27">2026-27</option>


                                                        </select>
                                                    </div>

                                                    <div class="col-md-4">

                                                    </div>


                                                    <div class="col-md-4">
                                                        <label class="text-info">त्रैमासिक मांग</label>
                                                        <select name="qtr_dmd" class="form-control mb-3" required>
                                                            <option selected disabled>त्रैमास चुनें</option>
                                                            <?php
                                                            // Make sure $sector is defined
                                                            // Ensure it's defined before this block
                                                            $sqler = "SELECT * FROM m_p_demand WHERE sector='$sector' AND sec_status='Approve'";
                                                            $resulter = mysqli_query($con, $sqler) or die("Error: " . mysqli_error($con));

                                                            if (mysqli_num_rows($resulter) > 0) {
                                                                while ($row = mysqli_fetch_array($resulter)) {
                                                                    $qtr_dmd = $row['qtr_dmd'];
                                                                    ?>
                                                                    <option value="<?php echo $qtr_dmd; ?>">
                                                                        <?php echo $qtr_dmd; ?>
                                                                    </option>
                                                                    <?php
                                                                }
                                                            } else {
                                                                echo "<option disabled>No data found</option>";
                                                            }
                                                            ?>
                                                        </select>
                                                    </div>


                                                    <div class="col-md-12 p-4">

                                                        <center> <input type="submit" class="btn btn-info" name="search"
                                                                value="Search"></center>
                                                    </div>
                                                </div>
                                                <div class="col-md-1">
                                                </div>
                                            </div>
                                        </form><br>
                                        <!------ Search ------------Custom code ----------->
                                        <?php
                                        if (isset($_POST['search'])) {
                                            $fin_yr ='';
                                            $fin_yr = $_POST['fin_yr'];
                                            $qtr_dmd = $_POST['qtr_dmd'];

                                            $sqler = "SELECT * FROM m_p_demand where sector='$sector' and sec_status='Approve' and qtr_dmd='$qtr_dmd' and fin_yr='$fin_yr'";
                                            $resulter = mysqli_query($con, $sqler);
                                            if (!$resulter) {
                                                die("Error: " . mysqli_error($con));  // Improved error reporting
                                            } elseif (mysqli_num_rows($resulter) == 0) {
                                                echo "No data found";
                                            } elseif (mysqli_num_rows($resulter)) {
                                                $rt = 1;

                                                while ($row = mysqli_fetch_array($resulter)) {

                                                    $fin_yr = $row['fin_yr'];
                                                    $qtr_dmd = $row['qtr_dmd'];


                                                    $khajur_bene = $row['khajur_bene'];
                                                    $tot_khajur = 3 * $khajur_bene;

                                                    $egg_bene = $row['egg_bene'];
                                                    $tot_egg = 3 * 8 * $egg_bene;

                                                    $tot_noteat_egg_bene = $row['tot_noteat_egg_bene'];
                                                    $tot_noteat_egg = 3 * $tot_noteat_egg_bene;
                                                    ?>
                                        <form method="POST" action="form_posting.php">
                                            <div class="row mb-3 p-4">
                                                <div class="col-md-1">
                                                </div>
                                                <div class="col-md-10 row"
                                                    style="border:2px solid blue; border-radius:5px; padding:10px 0px;">
                                                    <div class="col-md-6">
                                                        <p class="text-info">Distribution Year:</p><input type="text"
                                                            name="fin_yr" value="<?php echo $fin_yr ?>"
                                                            class="form-control bg-info" readonly>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <p class="text-info">Quater Demand:</p><input type="text"
                                                            name="qtr_dmd" value="<?php echo $qtr_dmd ?>"
                                                            class="form-control bg-info" readonly>
                                                    </div>
                                                    <div class="col-md-4">
                                                        <label class="text-center text-info">Total Alloted Khajur (As
                                                            per
                                                            Quaterly Demand) (25 Gram)</label>
                                                        <input type="number" min="0" name="alot_khajur"
                                                            value="<?php echo $tot_khajur ?>" class="form-control mb-3"
                                                            required>
                                                    </div>

                                                    <div class="col-md-4">
                                                        <label class="text-center text-info">Total Alloted Egg (As per
                                                            Quaterly Demand)</label>
                                                        <input type="number" min="0" name="alot_egg"
                                                            value="<?php echo $tot_egg ?>" class="form-control mb-3"
                                                            required>
                                                    </div>

                                                    <div class="col-md-4">
                                                        <label class="text-center text-info">Total Alloted Khajur Cat2
                                                            (As per Quaterly Demand) (35 Gram)</label>
                                                        <input type="number" min="0" name="alot_noteat_egg"
                                                            value="<?php echo $tot_noteat_egg ?>"
                                                            class="form-control mb-3" required>
                                                    </div>



                                                    <div class="col-md-4">
                                                        <p class="text-info">Total Beneficiary(per Month)</p>
                                                        <input type="number" name="khajur_bene"
                                                            value="<?php echo $khajur_bene ?>" class="form-control"
                                                            readonly min="0" required>
                                                    </div>
                                                    <div class="col-md-4">
                                                        <p class="text-info">Total Egg Beneficiary (per Month)</p>
                                                        <input type="number" name="egg_bene"
                                                            value="<?php echo $egg_bene ?>" class="form-control"
                                                            readonly min="0" required>
                                                    </div>
                                                    <div class="col-md-4">
                                                        <p class="text-info">Total Khajur Cat.2 Bene (per Month)</p>
                                                        <input type="number" name="tot_noteat_egg_bene"
                                                            value="<?php echo $tot_noteat_egg_bene ?>" readonly
                                                            class="form-control" min="0">
                                                    </div>

                                                    <?php
                                                    // $qtr_dmd = isset($qtr_dmd) ? $qtr_dmd : ''; 
                                                    // Ensure $qtr_dmd is set
                                        
                                                    $months_by_quarter = [
                                                        "Apr-May-June" => ["April", "May", "June"],
                                                        "July-Aug-Sept" => ["July", "August", "September"],
                                                        "Oct-Nov-Dec" => ["October", "November", "December"],
                                                        "Jan-Feb-March" => ["January", "February", "March"]
                                                    ];

                                                    // Determine the months to display based on $qtr_dmd
                                                    $available_months = $months_by_quarter[$qtr_dmd] ?? [];
                                                    ?>

                                                    <!--- Month wise distribution -------->
                                                                <p class="text-info p-4">Month wise Distribution
                                                                    (<?php echo $qtr_dmd; ?>)</p>
                                                                <div class="col-md-4">
                                                                    <label>Select Month</label>
                                                                    <select name="month" id="month" class="form-control mb-3"
                                                                        required>
                                                                        <option selected disabled value="">Select Month</option>
                                                                        <?php foreach ($available_months as $month): ?>
                                                                            <option value="<?php echo $month; ?>"><?php echo $month; ?>
                                                                            </option>
                                                                        <?php endforeach; ?>
                                                                    </select>

                                                                </div>
                                                                <div class="col-md-4">
                                                                    <label>खजूर खाने वाले लाभार्थियों की संख्या (25 ग्राम)</label>
                                                                    <input type="number" name="khajur_disti" class="form-control"
                                                                        min="0" value="0"
                                                                        max="<?php echo htmlspecialchars($khajur_bene, ENT_QUOTES, 'UTF-8'); ?>"
                                                                        required>
                                                                </div>
                                                                <div class="col-md-4">
                                                                    <label>अंडा खाने वाले लाभार्थियों की संख्या</label>
                                                                    <input type="number" name="egg_disti" class="form-control"
                                                                        min="0" value="0"
                                                                        max="<?php echo htmlspecialchars($egg_bene, ENT_QUOTES, 'UTF-8'); ?>"
                                                                        required>
                                                                </div>
                                                                <div class="col-md-6">
                                                                    <label>अंडे के स्थान पर खजूर खाने वाले लाभार्थियों की संख्यां
                                                                        (35 ग्राम)</label>
                                                                    <input type="number" name="tot_noteat_egg_disti"
                                                                        class="form-control mb-2" min="0" value="0"
                                                                        max="<?php echo htmlspecialchars($tot_noteat_egg_bene, ENT_QUOTES, 'UTF-8'); ?>">
                                                                </div>
                                                                <div class="col-md-6">
                                                                    <label>जिस महीने तक का राशन उपलब्ध है वो चुनिए </label>
                                                                    <?php
                                                                    $ration_month = '';
                                                                    $sqler = "select * from m_p_distribution where project_name='$project_name' and sector='$sector' and qtr_dmd='$qtr_dmd' and fin_yr='$fin_yr' order by id desc limit 1";
                                                                    $resulter = mysqli_query($con, $sqler) or die("Error:databaase not conected 123");
                                                                    if (mysqli_num_rows($resulter)) {
                                                                        while ($rower1 = mysqli_fetch_array($resulter)) {
                                                                            $ration_month = $rower1['ration_month'];
                                                                        }

                                                                    }
                                                                    if ($ration_month == '') {
                                                                        ?>
                                                                        <select id="rationMonth" name="rationMonth"
                                                                            class="form-control mb-3" required>
                                                                            <option value="">-- Select Month --</option>
                                                                            <option value="January">January</option>
                                                                            <option value="February">February</option>
                                                                            <option value="March">March</option>
                                                                            <option value="April">April</option>
                                                                            <option value="May">May</option>
                                                                            <option value="June">June</option>
                                                                            <option value="July">July</option>
                                                                            <option value="August">August</option>
                                                                            <option value="September">September</option>
                                                                            <option value="October">October</option>
                                                                            <option value="November">November</option>
                                                                            <option value="December">December</option>
                                                                        </select>
                                                                        <?php
                                                                    } else { ?>
                                                                        <input type="text" id="ration_month" name="rationMonth"
                                                                            class="form-control mb-3"
                                                                            value="<?php echo $ration_month; ?>" readonly
                                                                            style="background-color: antiquewhite;">
                                                                    <?php } ?>
                                                                </div>

                                                                <!--- End of monthwise distribution ------->
                                                    <div class="col-md-1">
                                                    </div>
                                                    <center> <input type="submit" class="btn btn-info mb-3"
                                                            name="m_p_distribution" value="submit"></center>
                                                </div>
                                            </div>
                                        </form>
                                        <?php

                                                }
                                            }
                                        }
                                        ?>
                                        <!----- Search Custom Code ----------->
                                    </div>

                                    <!---- Edit form -------------------->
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

                                    <!---- Display the demand layout------------->
                                    <div class="row">
                                        <div class="col-md-12">
                                            <p class="text-center text-info mt-4">Monthly Distribution</p>
                                            <table class="table table-bordered dt-responsive nowrap"
                                                style="border-collapse: collapse; border-spacing: 0; font-size:11px; width: 100%;">
                                                <?php

                                                $sqler = "select * from m_p_distribution where project_name='$project_name' and sector='$sector' and qtr_dmd='$qtr_dmd' and fin_yr='$fin_yr' order by id desc";
                                                $resulter = mysqli_query($con, $sqler) or die("Error:databaase not conected 123");
                                                if (empty($resulter)) {
                                                    echo "Data found";
                                                } else
                                                    if (mysqli_num_rows($resulter)) {


                                                        ?>
                                                <thead>
                                                    <tr>
                                                        <th>S.No</th>
                                                        <th>Fin. Yr</th>
                                                        <th>Month</th>
                                                        <th class="bg-success-subtle text-dark">Khajur (25Gram)
                                                            Beneficiary</th>
                                                        <th class="bg-success-subtle text-dark">Egg Beneficiary</th>
                                                        <th class="bg-success-subtle text-dark">Khajur (35Gram)
                                                            Beneficiary</th>

                                                        <th class="bg-warning-subtle text-dark">Distributed Khajur
                                                            (25Gram)</th>
                                                        <th class="bg-warning-subtle text-dark">Distributed Egg</th>
                                                        <th class="bg-warning-subtle text-dark">Distributed Khajur
                                                            (35Gram)
                                                        </th>

                                                        <th>Delete</th>

                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <?php
                                                    $rt = 1;

                                                    while ($rower = mysqli_fetch_array($resulter)) {


                                                        $tot_noteat_egg_bene = $rower['tot_noteat_egg_bene'];
                                                        ?>
                                                    <tr>
                                                        <td>
                                                            <?php echo $rt++; ?>
                                                        </td>
                                                        <td>
                                                            <?php echo $rower['fin_yr'] ?>
                                                        </td>
                                                        <td>
                                                            <?php echo $rower['month'] ?>
                                                        </td>
                                                        <td class="bg-success-subtle text-dark">
                                                            <?php echo $rower['khajur_disti_bene'] ?>
                                                        </td>
                                                        <td class="bg-success-subtle text-dark">
                                                            <?php echo $rower['egg_disti_bene'] ?>
                                                        </td>
                                                        <td class="bg-success-subtle text-dark">
                                                            <?php echo $rower['tot_noteat_egg_disti_bene'] ?>
                                                        </td>

                                                        <td class="bg-warning-subtle text-dark">
                                                            <?php echo $rower['khajur_disti'] ?>
                                                        </td>
                                                        <td class="bg-warning-subtle text-dark">
                                                            <?php echo $rower['egg_disti'] ?>
                                                        </td>
                                                        <td class="bg-warning-subtle text-dark">
                                                            <?php echo $rower['tot_noteat_egg_disti'] ?>
                                                        </td>

                                                        <!--  <td><a href="distribution_edit.php?edit=<?php //echo $rower['id']; 
                                                                    ?>" class="edit-link switch-modal">Edit</a></td> --->
                                                        <td><a href="distribution_mahila_posh_final.php?delete_disti=<?php echo $rower['id']; ?>"
                                                                class="edit-link switch-modal">Delete</a></td>
                                                    </tr>

                                                    <?php
                                                    }
                                                    }
                                                ?>
                                                </tbody>
                                            </table>
                                            <table class="table table-bordered dt-responsive nowrap"
                                                style="border-collapse: collapse; border-spacing: 0; font-size:11px; width: 100%;">
                                                <?php
                                                // Assume $project_name, $sector, $qtr_dmd are defined before this block
                                               $sqler = " SELECT project_name, sector, fin_yr, qtr_dmd, alot_khajur, alot_egg, alot_noteat_egg, SUM(khajur_disti) AS total_khajur_disti, SUM(egg_disti) AS total_egg_disti, SUM(tot_noteat_egg_disti) AS total_noteat_egg_disti, (alot_khajur - SUM(khajur_disti)) AS remaining_khajur, (alot_egg - SUM(egg_disti)) AS remaining_egg, (alot_noteat_egg - SUM(tot_noteat_egg_disti)) AS remaining_noteat_egg FROM m_p_distribution WHERE project_name = '$project_name' AND sector = '$sector' AND qtr_dmd = '$qtr_dmd' GROUP BY project_name, sector, fin_yr, qtr_dmd ";

                                                $resulter = mysqli_query($con, $sqler) or die("Error: Database not connected.");

                                                if (mysqli_num_rows($resulter)) {
                                                    ?>
                                                <thead>
                                                    <tr>
                                                        <th>S.No</th>
                                                        <th>Fin. Yr</th>
                                                        <th>Quarter</th>
                                                        <th class="bg-primary-subtle text-dark">Alloted Khajur (25Gram)
                                                        </th>
                                                        <th class="bg-primary-subtle text-dark">Alloted Egg</th>
                                                        <th class="bg-primary-subtle text-dark">Alloted Khajur (35Gram)
                                                        </th>

                                                        <th class="bg-warning-subtle text-dark">Distributed
                                                            Khajur(Month)</th>
                                                        <th class="bg-warning-subtle text-dark">Distributed Egg(Month)
                                                        </th>
                                                        <th class="bg-warning-subtle text-dark">Distributed Khajur
                                                            Cat2(Month)</th>

                                                        <th class="bg-danger-subtle text-dark">Remaining Khajur</th>
                                                        <th class="bg-danger-subtle text-dark">Remaining Egg</th>
                                                        <th class="bg-danger-subtle text-dark">Remaining Khajur Cat2
                                                        </th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <?php
                                                    $rower = mysqli_fetch_assoc($resulter);
                                                    ?>
                                                    <tr>
                                                        <td>1</td>
                                                        <td>
                                                            <?php echo $rower['fin_yr']; ?>
                                                        </td>
                                                        <td>
                                                            <?php echo $rower['qtr_dmd']; ?>
                                                        </td>

                                                        <td class="bg-primary-subtle text-dark">
                                                            <?php echo $rower['alot_khajur']; ?>
                                                        </td>
                                                        <td class="bg-primary-subtle text-dark">
                                                            <?php echo $rower['alot_egg']; ?>
                                                        </td>
                                                        <td class="bg-primary-subtle text-dark">
                                                            <?php echo $rower['alot_noteat_egg']; ?>
                                                        </td>

                                                        <td class="bg-warning-subtle text-dark">
                                                            <?php echo $rower['total_khajur_disti']; ?>
                                                        </td>
                                                        <td class="bg-warning-subtle text-dark">
                                                            <?php echo $rower['total_egg_disti']; ?>
                                                        </td>
                                                        <td class="bg-warning-subtle text-dark">
                                                            <?php echo $rower['total_noteat_egg_disti']; ?>
                                                        </td>

                                                        <td class="bg-danger-subtle text-dark">
                                                            <?php echo $rower['remaining_khajur']; ?>
                                                        </td>
                                                        <td class="bg-danger-subtle text-dark">
                                                            <?php echo $rower['remaining_egg']; ?>
                                                        </td>
                                                        <td class="bg-danger-subtle text-dark">
                                                            <?php echo $rower['remaining_noteat_egg']; ?>
                                                        </td>
                                                    </tr>
                                                </tbody>
                                                <?php
                                                } else {
                                                    echo "<tbody><tr><td colspan='15'>No data found.</td></tr></tbody>";
                                                }
                                                ?>
                                            </table>

                                        </div>
                                    </div>

                                    <!--- Start of delete button ---------------->
                                    <?php
                                    if (isset($_GET['delete_disti'])) {
                                        $delete = $_GET['delete_disti'];
                                        $sql = "delete from m_p_distribution where id='$delete'";
                                        $result = mysqli_query($con, $sql) or die("Error:database not connected");

                                        if ($result) {

                                            echo "<script>
                                            Swal.fire({
                                                title: 'Information deleted Successfully',
                                                icon: 'success'
                                            }).then((result) => {
                                                if (result.isConfirmed) {
                                                    window.open('distribution_mahila_posh_final.php', '_self');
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
                                                    window.open('distribution_mahila_posh_final.php', '_self');
                                                }
                                            });
                                        </script>";
                                        }
                                    }

                                    ?>




                                </div>
                            </div>

                            <!-- END ROW -->

                        </div>
                        <!-- container-fluid -->
                    </div>
                    <!-- End Page-content -->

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