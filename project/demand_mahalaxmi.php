<!doctype html>
<html lang="en">


<?php require 'head.php'; 
$fin_year = $_SESSION['fin_year'];
?>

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
                                            <a href="mahalakshmi_stock.php"
                                                class="btn btn-primary waves-effect waves-light"><i
                                                    class="fa fa-arrow-left" aria-hidden="true"></i> Back
                                            </a>
                                            <h3 class="fs-4 flex-grow-1 mb-3 text-center">Mahalaxmi Kit Demand <?= $fin_year;?>
                                            </h3><br>
                                        </div>

                                    </div>
                                    <div class="table-responsive">
                                        <?php
                                        $district = $_SESSION['district'];
                                        $project = $_SESSION['project_code'];
                                        $bene = 0;
                                        $req_kit = 0;
                                        $count = 0;

                                        $r = 0;
                                        $sql = "select * from mahalaxmi_demand where project='$project' and fin_year='$fin_year'";
                                        $result = mysqli_query($con, $sql) or die("Error:database not connected");
                                        if (mysqli_num_rows($result) > 0) {
                                            while ($row = mysqli_fetch_array($result)) {
                                                $bene += $row['bene'];

                                                $req_kit += $row['req_kit'];
                                            }
                                        ?>
                                            <h3 class="text-center text-danger">Mahalaxmi Current Demand by Project</h3>
                                            <hr>
                                            <div class="row">

                                                <div class="col-md-2"></div>
                                                <div class="col-md-4">
                                                    <h5 class="text-center text-info"> लाभार्थियों की सं0</h5>
                                                    <p class="text-center"><strong><?= $bene; ?></strong></p>
                                                </div>
                                                <div class="col-md-4">
                                                    <h5 class="text-center text-info"> किटो की संख्या</h5>
                                                    <p class="text-center"><strong><?= $req_kit; ?></strong></p>
                                                </div>
                                                <div class="col-md-2"></div>
                                                <!-- <div class="col-md-4">
                                                    <button type="button" style="float:right;"
                                                        class="btn btn-primary waves-effect waves-light"
                                                        data-bs-toggle="modal" data-bs-target=".bs-example-modal-lg"><i
                                                            class="fa fa-list"></i> View Log</button>
                                                </div> -->
                                            </div>
                                        <?php

                                        } else {
                                        ?>
                                            <div class="row">
                                                <div class="col-md-2"></div>
                                                <div class="col-md-4 p-4">
                                                    <h5 class="text-center text-info"> लाभार्थियों की सं0</h5>
                                                    <p class="text-center"><strong><?= $bene; ?></strong></p>
                                                </div>
                                                <div class="col-md-4 p-4">
                                                    <h5 class="text-center text-info"> किटो की संख्या</h5>
                                                    <p class="text-center"><strong><?= $req_kit; ?></strong></p>
                                                </div>
                                                <div class="col-md-2"></div>
                                            </div>
                                        <?php
                                        }
                                        ?>
                                        <hr>
                                        <div class="row" style="min-height:250px;">
                                            <form method="POST" action="">
                                                <div class="row">
                                                    <div class="col-md-2">
                                                    </div>
                                                    <div class="col-md-8 row"
                                                        style="border:2px solid blue; border-radius:5px; padding:10px 0px;">
                                                       
                                                        <div class="col-md-4 mt-3">
                                                            <h5 class="text-center text-info">अनुमानित लाभार्थियों की
                                                                सं0</h5>
                                                            <p class="text-center text-info"><input type="number"
                                                                    min="0" name="bene" class="form-control"
                                                                    placeholder="Enter Beneficiary no." required></p>
                                                        </div>
                                                        <div class="col-md-4 mt-3">
                                                            <h5 class="text-center text-info">अनुमानित किटो की संख्या
                                                            </h5>
                                                            <p class="text-center text-info"><input type="number"
                                                                    name="req_kit" class="form-control" min="0"
                                                                    placeholder="Enter no. of kit Demand" required></p>
                                                        </div>
                                                        <?php
                                                        $district = $_SESSION['district'];
                                                        $project_code = $_SESSION['project_code'];
                                                        // Fetch quarters from the "mahalaxmi_demand" table
                                                        $query = "SELECT quarter FROM mahalaxmi_demand where district='$district' and project='$project_code' and fin_year='$fin_year'";
                                                        $resulter = mysqli_query($con, $query) or die("Error:databaase not conected 123");
                                                        if (mysqli_num_rows($resulter) > 0) {
                                                            while ($rower = mysqli_fetch_array($resulter)) {
                                                                $existing_quarters[] = $rower['quarter'];
                                                            }
                                                            $all_quarters = [
                                                                "Apr-May-Jun" => "First Quarter (Apr/May/June)",
                                                                "Jul-Aug-Sep" => "Second Quarter (July/Aug/Sept)",
                                                                "Oct-Nov-Dec" => "Third Quarter (Oct/Nov/Dec)",
                                                                "Jan-Feb-Mar" => "Fourth Quarter (Jan/Feb/March)"
                                                            ];
                                                        ?>
                                                            <div class="col-md-4 mt-3">
                                                                <h5 class="text-center text-info"> Demand Quarter</h5>
                                                                <select name="quarter" class="form-control" required="">
                                                                    <option selected disabled value=""> Select Any One
                                                                    </option>
                                                                    <?php
                                                                    // Display quarters that are not in the database
                                                                    foreach ($all_quarters as $value => $label) {
                                                                        if (!in_array($value, $existing_quarters)) {
                                                                            echo "<option value='$value'>$label</option>";
                                                                        }
                                                                    }
                                                                    ?>
                                                                </select>
                                                            </div>
                                                        <?php } else { ?>
                                                            <div class="col-md-4 mt-3">
                                                                <h5 class="text-center text-info"> Demand Quarter</h5>
                                                                <select name="quarter" class="form-control" required="">
                                                                    <option selected disabled value=""> Select Any One
                                                                    </option>
                                                                    <option selected disabled value=""> Select Any One
                                                                    </option>
                                                                    <option value="Apr-May-Jun">First Quarter(Apr/May/June)
                                                                    </option>
                                                                    <option value="Jul-Aug-Sep">Second
                                                                        Quarter(July/Aug/Sept)</option>
                                                                    <option value="Oct-Nov-Dec">Third
                                                                        Quarter(Oct/Nov/Dec)
                                                                    </option>
                                                                    <option value="Jan-Feb-Mar">Fourth
                                                                        Quarter(Jan/Feb/Mar)</option>

                                                                </select>
                                                            </div>
                                                        <?php } ?>
                                                        <div class="col-md-12 mt-3">
                                                            <p class="text-danger text-center"
                                                                style="font-size:12px; font-weight:600;">नोट: वित्तीय
                                                                वर्ष <?= $fin_year;?> की डिमांड किट एवं लाभार्थियों की सख्यां दर्ज करें !!!</p>
                                                            <center> <input type="submit" class="btn btn-info" name="mahalaxmi_demand"></center>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-2">
                                                    </div>
                                                </div>
                                            </form>
                                        </div>
                                    </div><br>
                                    <?php

                                    if (isset($_POST['mahalaxmi_demand'])) {
                                        $district1 = $_SESSION['district'];

                                        if ($district1 == 'Tehri') {
                                            $district = 'Tehri Garhwal';
                                        } else if ($district1 == 'Pauri') {
                                            $district = 'Pauri Garhwal';
                                        } else {
                                            $district = $district1;
                                        }
                                        $project_code = $_SESSION['project_code'];
                                        $bene = $_POST['bene'];
                                        $req_kit = $_POST['req_kit'];
                                        $quarter = $_POST['quarter'];
                                        $sec_status = "Pending";
                                        $sql = "insert into mahalaxmi_demand values('','$district','$project_code','$fin_year','$bene','$req_kit','$quarter','Pending', CURRENT_TIMESTAMP,'','')";
                                        $result = mysqli_query($con, $sql) or die("Error:database not connected");
                                        if ($result) {

                                            echo "<script>
                                        Swal.fire({
                                            title: 'Information Submitted Successfully',
                                            icon: 'success'
                                        }).then((result) => {
                                            if (result.isConfirmed) {
                                                window.open('demand_mahalaxmi.php', '_self');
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
                                                window.open('demand_mahalaxmi.php', '_self');
                                            }
                                        });
                                    </script>";
                                        }
                                    } ?>
                                    <div class="table-responsive">
                                        <?php
                                        $project_code = $_SESSION['project_code'];
                                        $district = $_SESSION['district'];
                                        $db_n = strtolower($district);
                                        $db_name = $db_n;
                                        ?>
                                        <table id="datatable-buttons"
                                            class="table table-striped table-bordered dt-responsive nowrap"
                                            style="border-collapse: collapse; border-spacing: 0; width: 100%;">
                                            <h3 class="text-center text-danger">Mahalaxmi
                                                Kits Demand Log of <?= $project_code ?>
                                            </h3>
                                            <thead>
                                                <tr>
                                                    <th>S.no</th>
                                                    <th>Project</th>
                                                    <th>Financial Year</th>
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
                                                $bene = 0;
                                                $req_kit = 0;
                                                $sqler = "SELECT * FROM mahalaxmi_demand where project='$project' and fin_year='$fin_year'";
                                                $resulter = mysqli_query($con, $sqler) or die("Error:databaase not conected 123");
                                                while ($rower = mysqli_fetch_array($resulter)) {
                                                    $bene += $rower['bene'];
                                                    $req_kit += $rower['req_kit'];

                                                ?>
                                                    <tr class="<?= $f ?>">
                                                        <td><?php echo $rt++; ?></td>
                                                        <td><?php echo $rower['project'] ?></td>
                                                        <td><?php echo $rower['fin_year'] ?></td>
                                                        <td><?php echo $rower['quarter'] ?></td>
                                                        <td><?php echo $rower['bene'] ?></td>
                                                        <td><?php echo $rower['req_kit'] ?></td>
                                                        <td><?php echo $rower['dpo_status'] ?></td>

                                                        <td><a href="demand_edit_mahalaxmi.php?id=<?php echo $rower['id']; ?>"
                                                                class="edit-link switch-modal">Edit</a></td>

                                                        <td><a href="demand_edit_mahalaxmi.php?delete=<?php echo $rower['id']; ?>"
                                                                class="edit-link switch-modal">Delete</a></td>
                                                    </tr>
                                                <?php } ?>
                                            </tbody>
                                            <!-- <tfoot style="font-weight:bold;">
                                                <tr>
                                                    <td></td>
                                                    <td></td>
                                                    <td>Total -></td>
                                                    <td><?php //echo $bene; 
                                                        ?></td>
                                                    <td><?php //echo $req_kit; 
                                                        ?></td>
                                                </tr>
                                            </tfoot> -->
                                        </table>
                                    </div>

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