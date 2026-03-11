<!doctype html>
<html lang="en">
<style>
    .form-container {
        background-color: #ffebeb;
        border-radius: 8px;
        padding: 20px;
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
    }

    .form-label {
        color: #343a40;
        font-weight: bold;
    }

    .form-control {
        border-radius: 4px;
        border: 1px solid #ced4da;
    }

    .btn-submit {
        background-color: #28a745;
        color: #ffffff;
        border: none;
    }

    .btn-submit:hover {
        background-color: #218838;
    }

    .select-wrapper {
        position: relative;
    }

    .select-wrapper::after {
        content: "\f078";
        font-family: 'FontAwesome';
        position: absolute;
        top: 50%;
        right: 10px;
        transform: translateY(-50%);
        color: #adb5bd;
    }

    table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 20px;
    }

    th {
        background: linear-gradient(90deg, #7ca1a8, #ffffff);
        /* Teal Gradient */
        color: #ffebeb;
        padding: 10px;
        text-align: left;
        border: 1px solid #ddd;
    }

    td {
        padding: 10px;
        border: 1px solid #ddd;
    }

    th,
    td {
        text-align: center;
    }
</style>

<?php require 'head.php'; ?>

<body data-sidebar="colored">

    <!-- <body data-layout="horizontal" data-topbar="dark"> -->

    <!-- Begin page -->
    <div id="layout-wrapper">
        <?php require 'navbar.php'; ?>
        <!-- ========== Left Sidebar Start ========== -->
        <?php require 'sidebar.php'; ?>
        <!-- Left Sidebar End -->
        <div class="main-content">
            <div class="page-content">
                <div class="container-fluid">
                    <div class="row">
                        <div class="col-xl-12 col-md-12">
                            <div class="card">
                                <div class="card-body">
                                    <div class="d-flex align-items-center">
                                        <div class="avatar-md flex-shrink-0">
                                            <span class="avatar-title bg-subtle-primary text-primary rounded fs-2">
                                                <i class="mdi mdi-human-male-child"></i>
                                            </span>
                                        </div>

                                        <div class="flex-grow-1 overflow-hidden ms-4">
                                            <h3 class="fs-4 flex-grow-1 mb-3 text-center">Poshan Abhiyan
                                                2024-2025
                                            </h3>
                                        </div>
                                    </div>

                                    <div class="form-container">
                                        <form action="" method="POST">
                                            <div class="row">
                                                <div class="col-md-2"></div>
                                                <div class="col-md-8">
                                                    <div class="row">
                                                        <div class="col-md-6 mb-3">
                                                            <label class="form-label">Choose Component</label>
                                                            <select class="form-control" name="component" required>
                                                                <option value="">Select an option</option>
                                                                <option value="IEC">IEC</option>
                                                                <option value="CBE">CBE</option>
                                                                <option value="Poshan">Poshan</option>
                                                            </select>
                                                        </div>
                                                        <div class="col-md-6 mb-3">
                                                            <label class="form-label">Choose Hierarchy Level</label>
                                                            <select class="form-control" name="level" required>
                                                                <option value="">Select an option</option>
                                                                <option value="District">District</option>
                                                                <option value="Project">Project</option>
                                                            </select>
                                                        </div>
                                                        <script>
                                                            document.querySelector('select[name="level"]').addEventListener('change', function () {
                                                                const trimesterSection = document.getElementById('hierarchy_level');
                                                                if (this.value === 'Project') {
                                                                    trimesterSection.style.display = 'block';
                                                                } else {
                                                                    trimesterSection.style.display = 'none';
                                                                }
                                                            });
                                                        </script>
                                                        <div class="col-md-12 mb-3" id="hierarchy_level"
                                                            style="display: none;">
                                                            <div class="row">
                                                                <div class="col-md-6">
                                                                    <label class="form-label">Choose District</label>
                                                                    <select class="form-control" name="district"
                                                                        onChange="getSector(this.value);">
                                                                        <option selected="" disabled="">Choose District
                                                                            Name
                                                                        </option>
                                                                        <option value="All">All District
                                                                        </option>
                                                                        <?php
                                                                        $sql = mysqli_query($con, "select distinct district from poshan_abhiyan_project");
                                                                        while ($row = mysqli_fetch_array($sql)) {
                                                                            ?>
                                                                            <option value="<?php echo $row['district']; ?>">
                                                                                <?php echo $row['district']; ?>
                                                                            </option>
                                                                        <?php } ?>
                                                                    </select>
                                                                </div>
                                                                <script>
                                                                    function getSector(val) {
                                                                        $.ajax({
                                                                            type: 'post',
                                                                            url: 'sect_choose.php',
                                                                            data: 'district=' + val,
                                                                            success: function (data) {
                                                                                console.log(data);
                                                                                $("#sect-list").html(data);
                                                                            }
                                                                        });
                                                                    }
                                                                </script>
                                                                <div class="col-md-6">
                                                                    <label class="form-label">Choose Project</label>
                                                                    <select name="project" required="" id="sect-list"
                                                                        class="form-control">
                                                                        <option>Choose district to show Project List
                                                                        </option>

                                                                    </select>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <script>
                                                            // Show/hide pregnancy trimester based on status selection
                                                            document.querySelector('select[name="level"]').addEventListener('change', function () {
                                                                const trimesterSection = document.getElementById('hierarchy_level1');
                                                                if (this.value === 'District') {
                                                                    trimesterSection.style.display = 'block';
                                                                } else {
                                                                    trimesterSection.style.display = 'none';
                                                                }
                                                            });
                                                        </script>
                                                        <div class="col-md-4 mb-3" id="hierarchy_level1"
                                                            style="display: none;">
                                                            <label class="form-label">Choose District</label>
                                                            <select name="district" class="form-control">
                                                                <option selected="" disabled="">Choose District Name
                                                                </option>
                                                                <option value="All">All District</option>
                                                                <?php
                                                                $sql = mysqli_query($con, "select distinct district from poshan_abhiyan_project");
                                                                while ($row = mysqli_fetch_array($sql)) {
                                                                    ?>
                                                                    <option value="<?php echo $row['district']; ?>">
                                                                        <?php echo $row['district']; ?>
                                                                    </option>
                                                                <?php } ?>
                                                            </select>
                                                        </div>
                                                    </div>

                                                    <center>
                                                        <button type="submit" name="search_details"
                                                            class="btn btn-submit btn-success waves-effect waves-light">
                                                            Search
                                                        </button>
                                                    </center>
                                                </div>
                                                <div class="col-md-2"></div>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-------- Form data end  --------------------->


                <!-------- Table data start  --------------------->
                <?php
                if (isset($_POST['search_details'])) {
                    // Store form data in session variables
                    $_SESSION['component'] = $_POST['component'];
                    $_SESSION['level'] = $_POST['level'];
                    $_SESSION['district'] = $_POST['district'] ?? '';
                    $_SESSION['project'] = $_POST['project'] ?? '';
                }
                // If session variables are set, use them to populate the table
                $component = $_SESSION['component'] ?? '';
                $level = $_SESSION['level'] ?? '';
                $district = $_SESSION['district'] ?? '';
                $project = $_SESSION['project'] ?? '';

                if (!empty($component) && !empty($level)) {
                    ?>
                <div class="container-fluid">
                    <div class="row">
                        <div class="col-xl-12 col-md-12">
                            <div class="card">
                                <div class="card-body">
                                    <div class="d-flex align-items-center">
                                        <div class="flex-grow-1 overflow-hidden ms-4">
                                            <h3 class="fs-4 flex-grow-1 mb-3 text-center">Poshan Tracker Survey Data
                                                2024-2025</h3>
                                        </div>
                                    </div>
                                    <!-- Table start -->
                                        <?php if ($level == 'Project') { ?>
                                            <div class="table-responsive">
                                                <table class="table table-striped table-bordered dt-responsive nowrap"
                                                    style="border-collapse: collapse; border-spacing: 0; width: 100%;">
                                                    <thead>
                                                        <tr>
                                                            <th>Sr.</th>
                                                            <th>Project</th>
                                                            <th>Total Limit</th>
                                                            <th>IEC Limit</th>
                                                            <th>CBE Limit</th>
                                                            <th>Poshan Limit</th>
                                                            <th>Total Expenditure</th>
                                                            <th style="background: linear-gradient(90deg, #f07878, #ffffff);">
                                                                <?php echo htmlspecialchars($component, ENT_QUOTES, 'UTF-8') . " Limit"; ?>
                                                            </th>
                                                            <th>Submit</th>
                                                        </tr>
                                                    </thead>
                                                    <?php if ($project == 'All') { ?>
                                                        <tbody>
                                                            <?php
                                                            $total_limit = 0;
                                                            $rt = 1;
                                                            $sqler = "SELECT * FROM poshan_abhiyan_project";
                                                            $resulter = mysqli_query($con, $sqler) or die("Error: database not connected");
                                                            while ($rower = mysqli_fetch_array($resulter)) {

                                                                $project_name = $rower['project_name'];
                                                                $temp_iec1 = $rower['IEC_limit'];
                                                                $temp_cbe1 = $rower['CBE_limit'];
                                                                $temp_poshan1 = $rower['Poshan_limit'];

                                                                // Calculate the total limit
                                                                $total_limit = $temp_iec1 + $temp_cbe1 + $temp_poshan1;

                                                                $temp_iec2 = $rower['IEC_expenditure'];
                                                                $temp_cbe2 = $rower['CBE_expenditure'];
                                                                $temp_poshan2 = $rower['Poshan_expenditure'];

                                                                // Calculate the total limit
                                                                $total_expenditure = $temp_iec2 + $temp_cbe2 + $temp_poshan2;

                                                                ?>
                                                                <tr>
                                                                    <td><?php echo $rt++; ?></td>
                                                                    <td><?php echo htmlspecialchars($project_name); ?></td>
                                                                    <td><?php echo htmlspecialchars($total_limit); ?></td>
                                                                    <td><?php echo htmlspecialchars($rower['IEC_limit']); ?></td>
                                                                    <td><?php echo htmlspecialchars($rower['CBE_limit']); ?></td>
                                                                    <td><?php echo htmlspecialchars($rower['Poshan_limit']); ?></td>
                                                                    <td><?php echo htmlspecialchars($total_expenditure); ?></td>
                                                                    <td>
                                                                        <form method="POST" action="">
                                                                            <input type="number" name="limit" class="form-control"
                                                                                value="0"
                                                                                style="background: linear-gradient(90deg, #fdd2d2, #ffffff);">
                                                                            <input type="hidden" name="component"
                                                                                value="<?php echo htmlspecialchars($component . "_limit"); ?>">
                                                                            <input type="hidden" name="project"
                                                                                value="<?php echo htmlspecialchars($project_name); ?>">

                                                                            <input type="hidden" name="limit_iec"
                                                                                value="<?php echo htmlspecialchars($rower['IEC_limit']); ?>">

                                                                            <input type="hidden" name="limit_cbe"
                                                                                value="<?php echo htmlspecialchars($rower['CBE_limit']); ?>">

                                                                            <input type="hidden" name="limit_poshan"
                                                                                value="<?php echo htmlspecialchars($rower['Poshan_limit']); ?>">
                                                                    </td>
                                                                    <td>
                                                                        <input type="submit" name="submit_limit_project1"
                                                                            class="btn btn-primary" value="Submit">
                                                                        </form>
                                                                    </td>
                                                                </tr>
                                                            <?php } ?>
                                                        </tbody>
                                                    <?php } else if ($project == 'all_project') { ?>

                                                            <tbody>
                                                                <?php
                                                                $total_limit = 0;
                                                                $rt = 1;
                                                                $sqler = "SELECT DISTINCT project_name, IEC_limit, CBE_limit, IEC_expenditure, CBE_expenditure, Poshan_expenditure, Poshan_limit FROM poshan_abhiyan_project WHERE district = '$district'";
                                                                $resulter = mysqli_query($con, $sqler) or die("Error: database not connected");
                                                                while ($rower = mysqli_fetch_array($resulter)) {

                                                                    $project_name = $rower['project_name'];
                                                                    $temp_iec1 = $rower['IEC_limit'];
                                                                    $temp_cbe1 = $rower['CBE_limit'];
                                                                    $temp_poshan1 = $rower['Poshan_limit'];

                                                                    // Calculate the total limit
                                                                    $total_limit = $temp_iec1 + $temp_cbe1 + $temp_poshan1;

                                                                    $temp_iec2 = $rower['IEC_expenditure'];
                                                                    $temp_cbe2 = $rower['CBE_expenditure'];
                                                                    $temp_poshan2 = $rower['Poshan_expenditure'];

                                                                    // Calculate the total limit
                                                                    $total_expenditure = $temp_iec2 + $temp_cbe2 + $temp_poshan2;

                                                                    ?>
                                                                    <tr>
                                                                        <td><?php echo $rt++; ?></td>
                                                                        <td><?php echo htmlspecialchars($project_name); ?></td>
                                                                        <td><?php echo htmlspecialchars($total_limit); ?></td>
                                                                        <td><?php echo htmlspecialchars($rower['IEC_limit']); ?></td>
                                                                        <td><?php echo htmlspecialchars($rower['CBE_limit']); ?></td>
                                                                        <td><?php echo htmlspecialchars($rower['Poshan_limit']); ?></td>
                                                                        <td><?php echo htmlspecialchars($total_expenditure); ?></td>
                                                                        <td>
                                                                            <form method="POST" action="">
                                                                                <input type="number" name="limit" class="form-control"
                                                                                    value="0"
                                                                                    style="background: linear-gradient(90deg, #fdd2d2, #ffffff);">
                                                                                <input type="hidden" name="component"
                                                                                    value="<?php echo htmlspecialchars($component . "_limit"); ?>">
                                                                                <input type="hidden" name="project"
                                                                                    value="<?php echo htmlspecialchars($project_name); ?>">

                                                                                <input type="hidden" name="limit_iec"
                                                                                    value="<?php echo htmlspecialchars($rower['IEC_limit']); ?>">

                                                                                <input type="hidden" name="limit_cbe"
                                                                                    value="<?php echo htmlspecialchars($rower['CBE_limit']); ?>">

                                                                                <input type="hidden" name="limit_poshan"
                                                                                    value="<?php echo htmlspecialchars($rower['Poshan_limit']); ?>">
                                                                        </td>
                                                                        <td>
                                                                            <input type="submit" name="submit_limit_project1"
                                                                                class="btn btn-primary" value="Submit">
                                                                            </form>
                                                                        </td>
                                                                    </tr>
                                                            <?php } ?>
                                                            </tbody>
                                                    <?php } else { ?>
                                                            <tbody>
                                                                <?php
                                                                $total_limit = 0;
                                                                $rt = 1;
                                                                $sqler = "SELECT * FROM poshan_abhiyan_project WHERE project_name='$project'";
                                                                $resulter = mysqli_query($con, $sqler) or die("Error: database not connected");
                                                                while ($rower = mysqli_fetch_array($resulter)) {
                                                                    $temp_iec1 = $rower['IEC_limit'];
                                                                    $temp_cbe1 = $rower['CBE_limit'];
                                                                    $temp_poshan1 = $rower['Poshan_limit'];

                                                                    // Calculate the total limit
                                                                    $total_limit = $temp_iec1 + $temp_cbe1 + $temp_poshan1;

                                                                    $temp_iec2 = $rower['IEC_expenditure'];
                                                                    $temp_cbe2 = $rower['CBE_expenditure'];
                                                                    $temp_poshan2 = $rower['Poshan_expenditure'];

                                                                    // Calculate the total limit
                                                                    $total_expenditure = $temp_iec2 + $temp_cbe2 + $temp_poshan2;

                                                                    ?>
                                                                    <tr>
                                                                        <td><?php echo $rt++; ?></td>
                                                                        <td><?php echo htmlspecialchars($project); ?></td>
                                                                        <td><?php echo htmlspecialchars($total_limit); ?></td>
                                                                        <td><?php echo htmlspecialchars($rower['IEC_limit']); ?></td>
                                                                        <td><?php echo htmlspecialchars($rower['CBE_limit']); ?></td>
                                                                        <td><?php echo htmlspecialchars($rower['Poshan_limit']); ?></td>
                                                                        <td><?php echo htmlspecialchars($total_expenditure); ?></td>
                                                                        <td>
                                                                            <form method="POST" action="">
                                                                                <input type="number" name="limit" class="form-control"
                                                                                    value="0"
                                                                                    style="background: linear-gradient(90deg, #fdd2d2, #ffffff);">
                                                                                <input type="hidden" name="component"
                                                                                    value="<?php echo htmlspecialchars($component . "_limit"); ?>">
                                                                                <input type="hidden" name="project"
                                                                                    value="<?php echo htmlspecialchars($project); ?>">

                                                                                <input type="hidden" name="limit_iec"
                                                                                    value="<?php echo htmlspecialchars($rower['IEC_limit']); ?>">

                                                                                <input type="hidden" name="limit_cbe"
                                                                                    value="<?php echo htmlspecialchars($rower['CBE_limit']); ?>">

                                                                                <input type="hidden" name="limit_poshan"
                                                                                    value="<?php echo htmlspecialchars($rower['Poshan_limit']); ?>">
                                                                        </td>
                                                                        <td>
                                                                            <input type="submit" name="submit_limit_project"
                                                                                class="btn btn-primary" value="Submit">
                                                                            </form>
                                                                        </td>
                                                                    </tr>
                                                            <?php } ?>
                                                            </tbody>
                                                    <?php } ?>
                                                </table>
                                            </div>
                                        <?php } else if ($level == 'District') { ?>
                                                <div class="table-responsive">
                                                    <table class="table table-striped table-bordered dt-responsive nowrap"
                                                        style="border-collapse: collapse; border-spacing: 0; width: 100%;">
                                                        <thead>
                                                            <tr>
                                                                <th>Sr.</th>
                                                                <th>District</th>
                                                                <th>Total Limit</th>
                                                                <th>IEC Limit</th>
                                                                <th>CBE Limit</th>
                                                                <th>Poshan Limit</th>
                                                                <th>Total Expenditure</th>
                                                                <th style="background: linear-gradient(90deg, #f07878, #ffffff);">
                                                                <?php echo htmlspecialchars($component, ENT_QUOTES, 'UTF-8') . " Limit"; ?>
                                                                </th>
                                                                <th>Submit</th>
                                                            </tr>
                                                        </thead>
                                                    <?php if ($district == 'All') { ?>
                                                            <tbody>
                                                                <?php
                                                                $total_limit = 0;
                                                                $rt = 1;
                                                                $sqler = "SELECT * FROM poshan_abhiyan_district";
                                                                $resulter = mysqli_query($con, $sqler) or die("Error: database not connected");
                                                                while ($rower = mysqli_fetch_array($resulter)) {
                                                                    $district1 = $rower['district'];
                                                                    $temp_iec1 = $rower['IEC_limit'];
                                                                    $temp_cbe1 = $rower['CBE_limit'];
                                                                    $temp_poshan1 = $rower['Poshan_limit'];

                                                                    // Calculate the total limit
                                                                    $total_limit = $temp_iec1 + $temp_cbe1 + $temp_poshan1;

                                                                    ?>
                                                                    <tr>
                                                                        <td><?php echo $rt++; ?></td>
                                                                        <td><?php echo htmlspecialchars($district1); ?></td>
                                                                        <td><?php echo htmlspecialchars($total_limit); ?></td>
                                                                        <td><?php echo htmlspecialchars($rower['IEC_limit']); ?></td>
                                                                        <td><?php echo htmlspecialchars($rower['CBE_limit']); ?></td>
                                                                        <td><?php echo htmlspecialchars($rower['Poshan_limit']); ?></td>
                                                                        <td><?php echo "0"; ?></td>
                                                                        <td>
                                                                            <form method="POST" action="">
                                                                                <input type="number" name="limit" class="form-control"
                                                                                    value="0"
                                                                                    style="background: linear-gradient(90deg, #fdd2d2, #ffffff);">
                                                                                <input type="hidden" name="component"
                                                                                    value="<?php echo htmlspecialchars($component . "_limit"); ?>">
                                                                                <input type="hidden" name="district"
                                                                                    value="<?php echo htmlspecialchars($district1); ?>">

                                                                                <input type="hidden" name="limit_iec"
                                                                                    value="<?php echo htmlspecialchars($rower['IEC_limit']); ?>">

                                                                                <input type="hidden" name="limit_cbe"
                                                                                    value="<?php echo htmlspecialchars($rower['CBE_limit']); ?>">

                                                                                <input type="hidden" name="limit_poshan"
                                                                                    value="<?php echo htmlspecialchars($rower['Poshan_limit']); ?>">
                                                                        </td>
                                                                        <td>
                                                                            <input type="submit" name="submit_limit_district"
                                                                                class="btn btn-primary" value="Submit">
                                                                            </form>
                                                                        </td>
                                                                    </tr>
                                                            <?php } ?>
                                                            </tbody>
                                                    <?php } else { ?>
                                                            <tbody>
                                                                <?php
                                                                $total_limit = 0;
                                                                $rt = 1;
                                                                $sqler = "SELECT * FROM poshan_abhiyan_district WHERE district='$district'";
                                                                $resulter = mysqli_query($con, $sqler) or die("Error: database not connected");
                                                                while ($rower = mysqli_fetch_array($resulter)) {
                                                                    $temp_iec1 = $rower['IEC_limit'];
                                                                    $temp_cbe1 = $rower['CBE_limit'];
                                                                    $temp_poshan1 = $rower['Poshan_limit'];

                                                                    // Calculate the total limit
                                                                    $total_limit = $temp_iec1 + $temp_cbe1 + $temp_poshan1;

                                                                    ?>
                                                                    <tr>
                                                                        <td><?php echo $rt++; ?></td>
                                                                        <td><?php echo htmlspecialchars($district); ?></td>
                                                                        <td><?php echo htmlspecialchars($total_limit); ?></td>
                                                                        <td><?php echo htmlspecialchars($rower['IEC_limit']); ?></td>
                                                                        <td><?php echo htmlspecialchars($rower['CBE_limit']); ?></td>
                                                                        <td><?php echo htmlspecialchars($rower['Poshan_limit']); ?></td>
                                                                        <td><?php echo "0"; ?></td>
                                                                        <td>
                                                                            <form method="POST" action="">
                                                                                <input type="number" name="limit" class="form-control"
                                                                                    value="0"
                                                                                    style="background: linear-gradient(90deg, #fdd2d2, #ffffff);">
                                                                                <input type="hidden" name="component"
                                                                                    value="<?php echo htmlspecialchars($component . "_limit"); ?>">
                                                                                <input type="hidden" name="district"
                                                                                    value="<?php echo htmlspecialchars($district); ?>">

                                                                                <input type="hidden" name="limit_iec"
                                                                                    value="<?php echo htmlspecialchars($rower['IEC_limit']); ?>">

                                                                                <input type="hidden" name="limit_cbe"
                                                                                    value="<?php echo htmlspecialchars($rower['CBE_limit']); ?>">

                                                                                <input type="hidden" name="limit_poshan"
                                                                                    value="<?php echo htmlspecialchars($rower['Poshan_limit']); ?>">
                                                                        </td>
                                                                        <td>
                                                                            <input type="submit" name="submit_limit_district1"
                                                                                class="btn btn-primary" value="Submit">
                                                                            </form>
                                                                        </td>
                                                                    </tr>
                                                            <?php } ?>
                                                            </tbody>
                                                    <?php } ?>
                                                    </table>
                                                </div>
                                        <?php } ?>
                                        <!-- Table end -->
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php } ?>
                <!-------- Table data end  --------------------->
            </div>
        </div>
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
                        data-bsStyle="assets/css/bootstrap-dark.min.css" data-appStyle="assets/css/app-dark.min.html">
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

    <?php
    if (isset($_POST['submit_limit_project'])) {

        $limit = $_POST['limit'];

        $limit_iec = $_POST['limit_iec'];
        $final_iec = $limit_iec + $limit;

        $limit_cbe = $_POST['limit_cbe'];
        $final_cbe = $limit_cbe + $limit;

        $limit_poshan = $_POST['limit_poshan'];
        $final_poshan = $limit_poshan + $limit;

        $component = $_POST['component'];
        $project = $_POST['project'];

        $user_ip = $_SERVER['REMOTE_ADDR'];
        date_default_timezone_set("Asia/Calcutta");
        $date = date('Y-m-d H:i:s');

        if ($component == 'IEC_limit') {
            $sqler = "update poshan_abhiyan_project set $component='$final_iec', updated_on='$date' where project_name='$project'";
        } else if ($component == 'CBE_limit') {
            $sqler = "update poshan_abhiyan_project set $component='$final_cbe', updated_on='$date' where project_name='$project'";
        } else if ($component == 'Poshan_limit') {
            $sqler = "update poshan_abhiyan_project set $component='$final_poshan', updated_on='$date' where project_name='$project'";
        }
        $result = mysqli_query($con, $sqler) or die("Error:database not connected");
        if ($result) {
            // $_SESSION['act_sub'] = 'Actual Report Submitted Successfully!.';
            echo "<script>
            Swal.fire({
                title: 'Limit Updated Successfully',
                icon: 'success',
                timer: 5000
            }).then((result) => {
                if (result.isConfirmed) {
                    window.open('nnm_data.php', '_self');
                }
            });
        </script>";
            // echo "<script>window.open('factory.php','_self')</script>";
        } else {
            // Error message with SweetAlert
            echo "<script>
            Swal.fire({
                title: 'Something went wrong',
                text: 'Error: 527',
                icon: 'error'
            }).then((result) => {
                if (result.isConfirmed) {
                    window.open('nnm_data.php', '_self');
                }
            });
        </script>";
        }
    }

    if (isset($_POST['submit_limit_project1'])) {

        $limit = $_POST['limit'];

        $limit_iec = $_POST['limit_iec'];
        $final_iec = $limit_iec + $limit;

        $limit_cbe = $_POST['limit_cbe'];
        $final_cbe = $limit_cbe + $limit;

        $limit_poshan = $_POST['limit_poshan'];
        $final_poshan = $limit_poshan + $limit;

        $component = $_POST['component'];
        $project = $_POST['project'];

        $user_ip = $_SERVER['REMOTE_ADDR'];
        date_default_timezone_set("Asia/Calcutta");
        $date = date('Y-m-d H:i:s');

        if ($component == 'IEC_limit') {
            $sqler = "update poshan_abhiyan_project set $component='$final_iec', updated_on='$date' where project_name='$project'";
        } else if ($component == 'CBE_limit') {
            $sqler = "update poshan_abhiyan_project set $component='$final_cbe', updated_on='$date' where project_name='$project'";
        } else if ($component == 'Poshan_limit') {
            $sqler = "update poshan_abhiyan_project set $component='$final_poshan', updated_on='$date' where project_name='$project'";
        }
        $result = mysqli_query($con, $sqler) or die("Error:database not connected");
        if ($result) {
            // $_SESSION['act_sub'] = 'Actual Report Submitted Successfully!.';
            echo "<script>
            Swal.fire({
                title: 'Limit Updated Successfully',
                icon: 'success',
                timer: 5000
            }).then((result) => {
                if (result.isConfirmed) {
                    window.open('nnm_data.php', '_self');
                }
            });
        </script>";
            // echo "<script>window.open('factory.php','_self')</script>";
        } else {
            // Error message with SweetAlert
            echo "<script>
            Swal.fire({
                title: 'Something went wrong',
                text: 'Error: 527',
                icon: 'error'
            }).then((result) => {
                if (result.isConfirmed) {
                    window.open('nnm_data.php', '_self');
                }
            });
        </script>";
        }
    }

    if (isset($_POST['submit_limit_district1'])) {

        $limit = $_POST['limit'];

        $limit_iec = $_POST['limit_iec'];
        $final_iec = $limit_iec + $limit;

        $limit_cbe = $_POST['limit_cbe'];
        $final_cbe = $limit_cbe + $limit;

        $limit_poshan = $_POST['limit_poshan'];
        $final_poshan = $limit_poshan + $limit;

        $component = $_POST['component'];
        $district = $_POST['district'];

        $user_ip = $_SERVER['REMOTE_ADDR'];
        date_default_timezone_set("Asia/Calcutta");
        $date = date('Y-m-d H:i:s');

        if ($component == 'IEC_limit') {
            $sqler = "update poshan_abhiyan_district set $component='$final_iec', updated_on='$date' where district='$district'";
        } else if ($component == 'CBE_limit') {
            $sqler = "update poshan_abhiyan_district set $component='$final_cbe', updated_on='$date' where district='$district'";
        } else if ($component == 'Poshan_limit') {
            $sqler = "update poshan_abhiyan_district set $component='$final_poshan', updated_on='$date' where district='$district'";
        }
        $result = mysqli_query($con, $sqler) or die("Error:database not connected");
        if ($result) {
            // $_SESSION['act_sub'] = 'Actual Report Submitted Successfully!.';
            echo "<script>
            Swal.fire({
                title: 'Limit Updated Successfully',
                icon: 'success',
                timer: 5000
            }).then((result) => {
                if (result.isConfirmed) {
                    window.open('nnm_data.php', '_self');
                }
            });
        </script>";
            // echo "<script>window.open('factory.php','_self')</script>";
        } else {
            // Error message with SweetAlert
            echo "<script>
            Swal.fire({
                title: 'Something went wrong',
                text: 'Error: 527',
                icon: 'error'
            }).then((result) => {
                if (result.isConfirmed) {
                    window.open('nnm_data.php', '_self');
                }
            });
        </script>";
        }
    }

    if (isset($_POST['submit_limit_district'])) {

        $limit = $_POST['limit'];

        $limit_iec = $_POST['limit_iec'];
        $final_iec = $limit_iec + $limit;

        $limit_cbe = $_POST['limit_cbe'];
        $final_cbe = $limit_cbe + $limit;

        $limit_poshan = $_POST['limit_poshan'];
        $final_poshan = $limit_poshan + $limit;

        $component = $_POST['component'];
        $district = $_POST['district'];

        $user_ip = $_SERVER['REMOTE_ADDR'];
        date_default_timezone_set("Asia/Calcutta");
        $date = date('Y-m-d H:i:s');

        if ($component == 'IEC_limit') {
            $sqler = "update poshan_abhiyan_district set $component='$final_iec', updated_on='$date' where district='$district'";
        } else if ($component == 'CBE_limit') {
            $sqler = "update poshan_abhiyan_district set $component='$final_cbe', updated_on='$date' where district='$district'";
        } else if ($component == 'Poshan_limit') {
            $sqler = "update poshan_abhiyan_district set $component='$final_poshan', updated_on='$date' where district='$district'";
        }
        $result = mysqli_query($con, $sqler) or die("Error:database not connected");
        if ($result) {
            // $_SESSION['act_sub'] = 'Actual Report Submitted Successfully!.';
            echo "<script>
            Swal.fire({
                title: 'Limit Updated Successfully',
                icon: 'success',
                timer: 5000
            }).then((result) => {
                if (result.isConfirmed) {
                    window.open('nnm_data.php', '_self');
                }
            });
        </script>";
            // echo "<script>window.open('factory.php','_self')</script>";
        } else {
            // Error message with SweetAlert
            echo "<script>
            Swal.fire({
                title: 'Something went wrong',
                text: 'Error: 527',
                icon: 'error'
            }).then((result) => {
                if (result.isConfirmed) {
                    window.open('nnm_data.php', '_self');
                }
            });
        </script>";
        }
    }
    ?>

</body>

</html>