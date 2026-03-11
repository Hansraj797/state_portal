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
                                            <a href="demand_mahalaxmi.php"
                                                class="btn btn-primary waves-effect waves-light"><i
                                                    class="fa fa-arrow-left" aria-hidden="true"></i> Back
                                            </a>
                                            <h3 class="fs-4 flex-grow-1 mb-3 text-center">Mahalaxmi Kit Demand 2024-25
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
                                        $result = mysqli_query($con, $sql) or die("Error:database not connected 101");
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
                                            <?php
                                            $district = $_SESSION['district'];
                                            $project_code = $_SESSION['project_code'];
                                            if (isset($_GET['id'])) {
                                                $id = $_GET['id'];
                                                $_SESSION['id'] = $id;
                                                $edit_id = $_SESSION['id'];
                                                $sql = "SELECT * FROM mahalaxmi_demand where project='$project_code' and id='$id' and fin_year='$fin_year'";
                                                $result = mysqli_query($con, $sql) or die("Error:databaase not conected 123");
                                                while ($row = mysqli_fetch_array($result)) {
                                                    // Database connection
                                                    // Fetch item data from the database

                                            ?>
                                                    <form method="POST" action="">
                                                        <div class="row">
                                                            <div class="col-md-2">
                                                            </div>
                                                            <div class="col-md-8 row"
                                                                style="border:2px solid blue; border-radius:5px; padding:10px 0px;">
                                                                <!-- <h5 class="text-center text-success">Enter the 2024-25 Mahalaxmi
                                                            Kits Demand<i class="mdi mdi-stack-overflow"></i></h5> -->
                                                                <div class="col-md-4"><br>
                                                                    <h5 class="text-center text-info">अनुमानित लाभार्थियों की
                                                                        सं0</h5>
                                                                    <p class="text-center text-info"><input type="number"
                                                                            min="0" name="bene" class="form-control"
                                                                            value="<?php echo $row['bene']; ?>"
                                                                            placeholder="Enter Beneficiary no." required></p>
                                                                </div>
                                                                <div class="col-md-4"><br>
                                                                    <h5 class="text-center text-info">अनुमानित किटो की संख्या
                                                                    </h5>
                                                                    <p class="text-center text-info"><input type="number"
                                                                            name="req_kit" class="form-control" min="0"
                                                                            value="<?php echo $row['req_kit']; ?>"
                                                                            placeholder="Enter no. of kit Demand" required></p>
                                                                </div>
                                                                <div class="col-md-4"><br>
                                                                    <h5 class="text-center text-info"> Demand Quarter</h5>
                                                                    <select name="quarter" class="form-control" required="">
                                                                        <option disabled value=""> Select Any One
                                                                        </option>
                                                                        <option value="Apr-May-Jun" <?php if ($row['quarter'] == 'Apr-May-June') { ?> selected="" <?php } ?>>First Quarter(Apr/May/June)
                                                                        </option>
                                                                        <option value="Jul-Aug-Sep" <?php if ($row['quarter'] == 'July-Aug-Sept') { ?> selected="" <?php } ?>>Second
                                                                            Quarter(July/Aug/Sept)</option>
                                                                        <option value="Oct-Nov-Dec" <?php if ($row['quarter'] == 'Oct-Nov-Dec') { ?> selected="" <?php } ?>>Third
                                                                            Quarter(Oct/Nov/Dec)
                                                                        </option>
                                                                        <option value="Jan-Feb-Mar" <?php if ($row['quarter'] == 'Jan-Feb-March') { ?> selected="" <?php } ?>>Fourth
                                                                            Quarter(Jan/Feb/March)</option>

                                                                    </select>
                                                                </div>
                                                                <div class="col-md-12">
                                                                    <p class="text-danger text-center"
                                                                        style="font-size:12px; font-weight:600;">नोट: वित्तीय वर्ष
                                                                        2024-25 की डिमांड किट एवं लाभार्थियों की सख्यां दर्ज करें !!! </p>
                                                                    <center> <input type="submit" class="btn btn-info"
                                                                            name="save"></center>
                                                                </div>
                                                            </div>
                                                            <div class="col-md-2">
                                                            </div>
                                                        </div>
                                                    </form>
                                            <?php }
                                            } ?>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <?php
                            if (isset($_POST['save'])) {
                                $edit_id = $_SESSION['id'];
                                $bene = $_POST['bene'];
                                $req_kit = $_POST['req_kit'];
                                $quarter = $_POST['quarter'];
                                date_default_timezone_set("Asia/Calcutta");
                                $date = date('Y-m-d H:i:s');
                                $sql = "update mahalaxmi_demand set bene='$bene', quarter='$quarter', req_kit='$req_kit', dpo_status='Pending', update_on='$date' where id='$edit_id'";
                                $result = mysqli_query($con, $sql) or die("Error:database not connected:Edited info");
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
                                                        title: 'Something went wrong:Edit only Pending Status',
                                                        text: 'Error: 527',
                                                        icon: 'error'
                                                    }).then((result) => {
                                                        if (result.isConfirmed) {
                                                            window.open('demand_mahalaxmi.php', '_self');
                                                        }
                                                    });
                                                </script>";
                                }
                            }


                            if (isset($_GET['delete'])) {
                                $id = $_GET['delete'];
                                $sql = "delete from mahalaxmi_demand where id='$id'";
                                $result = mysqli_query($con, $sql) or die("Error:database not connected");
                                if ($result) {

                                    echo "
                            <script>
                                Swal.fire({
                                    title: 'Deleted Submitted Successfully',
                                    icon: 'success'
                                }).then((result) => {
                                    if (result.isConfirmed) {
                                        window.open('demand_mahalaxmi.php', '_self');
                                    }
                                });
                            </script>";
                                } else {

                                    echo "
                            <script>
                                Swal.fire({
                                    title: 'Something went wrong:Delete only Pending Status',
                                    text: 'Error: 527',
                                    icon: 'error'
                                }).then((result) => {
                                    if (result.isConfirmed) {
                                        window.open('demand_mahalaxmi.php', '_self');
                                    }
                                });
                            </script>";
                                }
                            }
                            ?>
                            <!-- END ROW -->

                        </div>
                        <!-- container-fluid -->
                    </div>

                </div>
                <!-- end main content-->

            </div>
            <!-- END layout-wrapper -->

            <!-- Right Sidebar -->

            <!-- /Right-bar -->
            <?php include 'bottom_links.php'; ?>

</body>

</html>