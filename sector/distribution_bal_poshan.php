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
                                            <h3 class="fs-4 flex-grow-1 mb-3 text-center">वितरण पैनल </h3>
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
                                        <h3 class="text-center text-danger"> मुख्यमंत्री बाल पोषण योजना हेतु </h3>




                                    </div>
                                    <hr>
                                    <div class="row">
                                        <form method="POST" action="">
                                            <div class="row">
                                                <div class="col-md-1">
                                                </div>
                                                <div class="col-md-10 row" style="border:2px solid blue; border-radius:5px; padding:10px 0px;">
                                                    <h5 class="text-center text-success">सैक्टर वितरण <i class="mdi mdi-stack-overflow"></i></h5>
                                                    <!---- add New fields------------------>
                                                    <div class="col-md-4">
                                                        <label class="text-center text-info">वित्तीय वर्ष</label>
                                                        <select name="fin_yr" class="form-control mb-3">
                                                            <option disabled> वित्तीय वर्ष चुनें</option>
                                                            <option value="2024-25">2024-25</option>
                                                            <option selected value="2025-26">2025-26</option>
                                                            <option value="2026-27">2026-27</option>



                                                        </select>
                                                    </div>

                                                    <div class="col-md-4">
                                                        <!-- Blank Div--->
                                                    </div>


                                                    <div class="col-md-4">
                                                        <label class="text-info">त्रैमासिक मांग</label>
                                                        <select name="qtr_dmd" class="form-control mb-3">
                                                            <option selected disabled>त्रैमास चुनें</option>
                                                            <?php

                                                            $sqler = "SELECT distinct qtr_dmd FROM b_p_demand WHERE sector='$sector' AND sec_status='Approve'";
                                                            $resulter = mysqli_query($con, $sqler) or die("Error: " . mysqli_error($con));

                                                            if (mysqli_num_rows($resulter) > 0) {
                                                                while ($row = mysqli_fetch_array($resulter)) {
                                                                    $qtr_dmd = $row['qtr_dmd'];
                                                            ?>
                                                                    <option value="<?php echo $qtr_dmd; ?>"><?php echo $qtr_dmd; ?></option>
                                                            <?php
                                                                }
                                                            } else {
                                                                echo "<option disabled>No data found</option>";
                                                            }
                                                            ?>
                                                        </select>
                                                    </div>


                                                    <div class="col-md-12 p-4">

                                                        <center> <input type="submit" class="btn btn-info" name="search" value="Search"></center>
                                                    </div>
                                                </div>
                                                <div class="col-md-1">
                                                </div>
                                            </div>
                                        </form><br>
                                        <!------ Search ------------Custom code ----------->
                                        <?php
                                        if (isset($_POST['search'])) {
                                            $fin_yr = $_POST['fin_yr'];
                                            $qtr_dmd = $_POST['qtr_dmd'];

                                            $sqler = "SELECT * FROM b_p_demand where sector='$sector' and sec_status='Approve' and qtr_dmd='$qtr_dmd' and fin_yr='$fin_yr'";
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

                                                    $egg_bene = $row['egg_bene'];
                                                    $tot_egg = 2 * 12 * $egg_bene;

                                                    $kela_chips_bene = $row['kela_chips_bene'];
                                                    $tot_kela_chips = 2 * 12 * $kela_chips_bene;

                                                    $not_eat_egg_bene = $row['not_eat_egg_bene'];
                                                    $tot_noteat_egg = 2 * 12 * $not_eat_egg_bene;


                                        ?>
                                                    <form method="POST" action="">
                                                        <div class="row mb-3 p-4">
                                                            <div class="col-md-1">
                                                            </div>
                                                            <div class="col-md-10 row" style="border:2px solid blue; border-radius:5px; padding:10px 0px;">
                                                                <div class="col-md-6">
                                                                    <p class="text-info">Distribution Year:</p><input type="text" name="fin_yr" value="<?php echo $fin_yr ?>" class="form-control bg-info" readonly>
                                                                </div>
                                                                <div class="col-md-6">
                                                                    <p class="text-info">Quarter Demand:</p><input type="text" name="qtr_dmd" value="<?php echo $qtr_dmd ?>" class="form-control bg-info" readonly>
                                                                </div>
                                                                <div class="col-md-4 mt-2 mb-2">
                                                                    <label class="text-center text-info">Total Allot Kela Chips</label>
                                                                    <input type="number" min="0" name="allot_kela" value="<?php echo $tot_kela_chips ?>" class="form-control mb-3" required>
                                                                </div>

                                                                <div class="col-md-4 mt-2 mb-2">
                                                                    <label class="text-center text-info">Total Allot Egg</label>
                                                                    <input type="number" min="0" name="allot_egg" value="<?php echo $tot_egg ?>" class="form-control mb-3" required>
                                                                </div>

                                                                <div class="col-md-4 mt-2 mb-2">
                                                                    <label class="text-center text-info">Total Allot Khajur</label>
                                                                    <input type="number" name="allot_khajur" value="<?php echo $tot_noteat_egg ?>" class="form-control" readonly min="0" required>
                                                                </div>

                                                                <div class="col-md-4">
                                                                    <p class="text-info">Total Kela Beneficiary(per Month).</p>
                                                                    <input type="number" name="kela_bene" value="<?php echo $kela_chips_bene ?>" class="form-control" readonly min="0" style="background-color: #e3dddd;" required>
                                                                </div>
                                                                <div class="col-md-4">
                                                                    <p class="text-info">Total Egg Beneficiary (per Month)</p>
                                                                    <input type="number" name="egg_bene" value="<?php echo $egg_bene ?>" class="form-control" readonly min="0" style="background-color: #e3dddd;" required>
                                                                </div>
                                                                <div class="col-md-4">
                                                                    <p class="text-info">Total Khajur Bene (per Month)</p>
                                                                    <input type="number" name="khajur_bene" value="<?php echo $not_eat_egg_bene ?>" readonly class="form-control"  style="background-color: #e3dddd;" min="0">
                                                                </div>

                                                                <?php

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
                                                                <p class="text-info p-4">Month wise Distribution (<?php echo $qtr_dmd; ?>)</p>
                                                                <div class="col-md-4">
                                                                    <label>Select Month</label>
                                                                    <select name="month" id="month" class="form-control mb-3" required>
                                                                        <option selected disabled value="">Select Month</option>
                                                                        <?php foreach ($available_months as $month): ?>
                                                                            <option value="<?php echo $month; ?>"><?php echo $month; ?></option>
                                                                        <?php endforeach; ?>
                                                                    </select>
                                                                </div>
                                                                <div class="col-md-4">
                                                                    <label>केला चिप्स खाने वाले लाभार्थियों की संख्यां (20 ग्राम) </label>
                                                                    <input type="number" name="kela_disti_bene" class="form-control mb-3" min="0" value="0" required>
                                                                </div>
                                                                <div class="col-md-4">
                                                                    <label>अंडा खाने वाले लाभार्थियों की संख्या </label>
                                                                    <input type="number" name="egg_disti_bene" class="form-control mb-3" min="0" value="0" required>
                                                                </div>
                                                                <div class="col-md-6 mb-2">
                                                                    <label>अंडे के स्थान पर केला चिप्स खाने वाले लाभार्थियों की संख्यां (30 ग्राम)</label>
                                                                    <input type="number" name="khajur_disti_bene" class="form-control mb-3" min="0" value="0">
                                                                </div>

                                                                <!--- End of monthwise distribution ------->
                                                                <div class="col-md-1">
                                                                </div>
                                                                <center> <input type="submit" class="btn btn-info mb-3" name="b_p_distribution" value="Submit"></center>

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
                                            <p class="text-center text-info">Monthly Distribution</p>
                                            <table class="table table-bordered dt-responsive nowrap" style="border-collapse: collapse; border-spacing: 0; font-size:11px; width: 100%;">
                                                <?php

                                                $sqler = "select * from b_p_distribution where project_name='$project_name' and sector='$sector'";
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
                                                            <th>Kela Bene (Dmd)</th>
                                                            <th>Egg Bene (Dmd) </th>
                                                            <th>Khajur Bene (Dmd)</th>
                                                            <th class="bg-primary-subtle text-dark">Allot Kela (for Qtr)</th>
                                                            <th class="bg-primary-subtle text-dark">Allot Egg(for Qtr)</th>
                                                            <th class="bg-primary-subtle text-dark">Allot Khajur(for Qtr)</th>

                                                            <th class="bg-success-subtle text-dark">Kela Bene(D)</th>
                                                            <th class="bg-success-subtle text-dark">Egg Bene(D)</th>
                                                            <th class="bg-success-subtle text-dark">Khajur Bene(D)</th>

                                                            <<th class="bg-warning-subtle text-dark">Distribute Kela (M)</th>
                                                                <th class="bg-warning-subtle text-dark">Distribut Egg(M)</th>
                                                                <th class="bg-warning-subtle text-dark">Distribut Khajur(M)</th>

                                                                <th>Delete</th>

                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <?php
                                                        $rt = 1;

                                                        while ($rower = mysqli_fetch_array($resulter)) {
                                                            $khajur_bene = $rower['khajur_bene'];
                                                        ?>
                                                            <tr>
                                                                <td><?php echo $rt++; ?></td>
                                                                <td><?php echo $rower['fin_yr'] ?></td>
                                                                <td><?php echo $rower['month'] ?></td>
                                                                <td><?php echo $rower['kela_bene'] ?></td>
                                                                <td><?php echo $rower['egg_bene'] ?></td>
                                                                <td><?php echo $rower['khajur_bene'] ?></td>



                                                                <td class="bg-primary-subtle text-dark"><?php echo $rower['allot_kela'] ?></td>
                                                                <td class="bg-primary-subtle text-dark"><?php echo $rower['allot_egg'] ?></td>
                                                                <td class="bg-primary-subtle text-dark"><?php echo $rower['allot_khajur'] ?></td>

                                                                <td class="bg-success-subtle text-dark"><?php echo $rower['kela_disti_bene']; ?></td>

                                                                <td class="bg-success-subtle text-dark"><?php echo $rower['egg_disti_bene'] ?></td>
                                                                <td class="bg-success-subtle text-dark"><?php echo $rower['khajur_disti_bene'] ?></td>

                                                                <td class="bg-warning-subtle text-dark"><?php echo $rower['kela_disti'] ?></td>
                                                                <td class="bg-warning-subtle text-dark"><?php echo $rower['egg_disti'] ?></td>
                                                                <td class="bg-warning-subtle text-dark"><?php echo $rower['khajur_disti'] ?></td>

                                                                <!--  <td><a href="distribution_edit.php?edit=<?php //echo $rower['id']; 
                                                                                                                ?>" class="edit-link switch-modal">Edit</a></td> --->

                                                                <td><a href="distribution_bal_poshan.php?delete_disti=<?php echo $rower['id']; ?>" class="edit-link switch-modal">Delete</a></td>
                                                            </tr>
                                                    <?php

                                                        }
                                                    }

                                                    ?>

                                                    </tbody>
                                            </table>
                                        </div>

                                    </div>


                                    <!--- End of Edit Form ---------------->
                                    <?php
                                    if (isset($_POST['b_p_distribution'])) {
                                        // Initialize session variables
                                        $district = $_SESSION['district'];
                                        $sdname = $_SESSION['sdname'];
                                        $project_name = $_SESSION['project_name'];
                                        $sector = $_SESSION['sector'];

                                        // Initialize form inputs
                                        $fin_yr = $_POST['fin_yr'];
                                        $qtr_dmd = $_POST['qtr_dmd'];

                                        $allot_kela = $_POST['allot_kela'];
                                        $allot_egg = $_POST['allot_egg'];
                                        $allot_khajur = $_POST['allot_khajur'];


                                        $kela_bene = $_POST['kela_bene'];
                                        $egg_bene = $_POST['egg_bene'];
                                        $khajur_bene = $_POST['khajur_bene'];

                                        $kela_disti_bene = $_POST['kela_disti_bene'];
                                        $egg_disti_bene = $_POST['egg_disti_bene'];
                                        $khajur_disti_bene = $_POST['khajur_disti_bene'];


                                        $kela_disti = (2 * 12 * $_POST['kela_disti_bene']) / 3;
                                        $egg_disti = (2 * 12 * $_POST['egg_disti_bene']) / 3;
                                        $khajur_disti = (2 * 12 * $_POST['khajur_disti_bene']) / 3;

                                        $month = $_POST['month'];

                                        // Rest of your logic for checking if the record exists and inserting new records
                                        $sql1 = "SELECT * FROM b_p_distribution 
                                                 WHERE project_name = ? 
                                                 AND sector = ? 
                                                 AND fin_yr = ? 
                                                 AND month = ?";
                                        $stmt1 = $con->prepare($sql1);
                                        $stmt1->bind_param("ssss", $project_name, $sector, $fin_yr, $month);
                                        $stmt1->execute();
                                        $result1 = $stmt1->get_result();

                                        if ($result1->num_rows > 0) {
                                            echo "<script>alert('Distribution already submitted! Kindly change the month or year.')</script>";
                                            echo "<script>window.open('distribution_bal_poshan.php', '_self')</script>";
                                        } else {
                                            // Insert new record
                                            $sql = "INSERT INTO b_p_distribution 
                                                    (district, sdname, project_name, sector, fin_yr, qtr_dmd, allot_kela, allot_egg, allot_khajur, kela_bene, egg_bene, khajur_bene, kela_disti_bene,egg_disti_bene,khajur_disti_bene, kela_disti, egg_disti, khajur_disti, month, added_on) 
                                                    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, CURRENT_TIMESTAMP())";

                                            $stmt = $con->prepare($sql);
                                            $stmt->bind_param("sssssssssssssssssss", $district, $sdname, $project_name, $sector, $fin_yr, $qtr_dmd, $allot_kela, $allot_egg, $allot_khajur, $kela_bene, $egg_bene, $khajur_bene, $kela_disti_bene, $egg_disti_bene, $khajur_disti_bene, $kela_disti, $egg_disti, $khajur_disti, $month);

                                            if ($stmt->execute()) {
                                                echo "<script>
                                                    Swal.fire({
                                                        title: 'Information Submitted Successfully',
                                                        icon: 'success'
                                                    }).then((result) => {
                                                        if (result.isConfirmed) {
                                                            window.open('distribution_bal_poshan.php', '_self');
                                                        }
                                                    });
                                                </script>";
                                            } else {
                                                echo "<script>
                                                    Swal.fire({
                                                        title: 'Something went wrong',
                                                        text: 'Error: 677',
                                                        icon: 'error'
                                                    }).then((result) => {
                                                        if (result.isConfirmed) {
                                                            window.open('distribution_bal_poshan.php', '_self');
                                                        }
                                                    });
                                                </script>";
                                            }
                                        }

                                        // Close statements
                                        $stmt1->close();
                                        $stmt->close();
                                        $con->close();
                                    }

                                    if (isset($_GET['delete_disti'])) {
                                        $delete = $_GET['delete_disti'];
                                        $sql = "delete from b_p_distribution where id='$delete'";
                                        $result = mysqli_query($con, $sql) or die("Error:database not connected");

                                        if ($result) {

                                            echo "<script>
                                            Swal.fire({
                                                title: 'Information deleted Successfully',
                                                icon: 'success'
                                            }).then((result) => {
                                                if (result.isConfirmed) {
                                                    window.open('distribution_bal_poshan.php', '_self');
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
                                                    window.open('distribution_bal_poshan.php', '_self');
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

                </div>
                <!-- end main content-->

            </div>
            <!-- END layout-wrapper -->

            <!-- Right Sidebar -->

            <!-- /Right-bar -->

            <?php include 'bottom_links.php'; ?>
</body>

</html>