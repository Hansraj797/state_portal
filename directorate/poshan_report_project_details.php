<!doctype html>
<html lang="en">


<?php require 'head.php'; ?>
<style>
    /* Button styles */
    .export-button {
        width: 120px;
        padding: 5px 10px;
        background-color: #0e2a3abf;
        /* Green background */
        color: white;
        /* White text */
        border: none;
        /* Remove default border */
        border-radius: 5px;
        /* Rounded corners */
        font-size: 14px;
        /* Font size */
        cursor: pointer;
        /* Pointer cursor on hover */
        transition: background-color 0.3s ease;
        /* Smooth transition */
    }

    /* Hover effect */
    .export-button:hover {
        background-color: #b8dbefbf;
        color: black;
        /* Darker green on hover */
    }
</style>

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
                                            <h3 class="fs-4 flex-grow-1 mb-3 text-center">POSHAN Abhiyaan Project Data
                                            </h3>
                                        </div>
                                    </div>
                                    <?php
                                    if (isset($_SESSION['visit_log_add'])) {
                                        // Display flash message
                                        ?>
                                        <div class="alert alert-success alert-solid" role="alert">
                                            <span class="fw-medium"><?= $_SESSION['visit_log_add'] ?> <span
                                                    class="fw-medium">Successfully !!!</span>
                                        </div>

                                        <?php


                                        // Clear the flash data
                                        unset($_SESSION['visit_log_add']);
                                    }
                                    ?>
                                    <div class="table-responsive">
                                        <table class="table table-striped table-bordered dt-responsive nowrap"
                                            style="border-collapse: collapse; border-spacing: 0; width: 100%;">
                                            <thead>
                                                <th>
                                                    <a
                                                        href="poshan_report_project_details.php?dist=<?php echo "All"; ?>">All</a>
                                                </th>
                                                <?php
                                                $rt = 1;
                                                $sqler = "SELECT * FROM district";
                                                $resulter = mysqli_query($con, $sqler) or die("Error:databaase not conected");
                                                while ($rower = mysqli_fetch_array($resulter)) {
                                                    ?>
                                                    <th>
                                                        <a
                                                            href="poshan_report_project_details.php?dist=<?php echo $rower['district'] ?>"><?php echo $rower['district'] ?></a>
                                                    </th>
                                                <?php } ?>
                                            </thead>
                                        </table>
                                    </div>

                                    <br>
                                    <form method="POST" action="" class="form-inline">
                                        <!-- <label>District-wise</label> -->
                                        <div class="row">
                                            <div class="row col-md-12">
                                                <div class="col-md-2">
                                                    <label>From Date</label>
                                                    <input type="date" name="cus_from" class="form-control">
                                                </div>
                                                <div class="col-md-2">
                                                    <label>To Date</label>
                                                    <input type="date" name="cus_to" class="form-control">
                                                </div>
                                                <div class="col-md-2">
                                                    <label>&nbsp;</label><br>
                                                    <input type="submit" class="btn btn-warning" name="date_filter"
                                                        value="Filter Now">
                                                </div>
                                                <div class="col-md-4">
                                                    <label for="component">Select Component</label>
                                                    <select id="component" name="choose_component" class="form-control">
                                                        <option selected disabled value="">Choose Component</option>
                                                        <option value="IEC">IEC</option>
                                                        <option value="CBE">CBE</option>
                                                        <option value="Poshan">Poshan</option>
                                                    </select>
                                                </div>
                                                <div class="col-md-2">
                                                    <label>&nbsp;</label><br>
                                                    <input type="submit" class="btn btn-primary" name="component_filter"
                                                        value="Filter Now">
                                                </div>
                                            </div>
                                        </div>
                                    </form>

                                    <?php
                                    if (isset($_POST['date_filter'])) {
                                        $cus_from = $_POST['cus_from'];
                                        // echo $cus_from_datetime = $cus_from . ' 00:00:00.000000';
                                        $_SESSION['cus_from'] = $cus_from;

                                        $cus_to = $_POST['cus_to'];
                                        // echo $cus_from_datetime1 = $cus_to . ' 00:00:00.000000';
                                        $_SESSION['cus_to'] = $cus_to;

                                    } else {
                                        $_SESSION['cus_from'] = $cus_from = date('Y-m-d');
                                        $_SESSION['cus_to'] = $cus_to = date('Y-m-d');
                                    }
                                    $from = date('d-M-Y', strtotime($cus_from));
                                    $to = date('d-M-Y', strtotime($cus_to));
                                    ?>

                                    <?php
                                    if (isset($_POST['component_filter'])) {
                                        $comp = $_POST['choose_component'];
                                    }
                                    ?>

                                    <?php if (isset($_GET['dist'])) {
                                        $dist = $_GET['dist'];
                                        $_SESSION['dist'] = $dist;
                                        $distt = $_SESSION['dist'];
                                    } ?>
                                    <br>
                                    <button onclick="exportTableToExcel('tableID')" class="export-button">Export To
                                        Excel</button>
                                    <div class="table-responsive">
                                        <table id="tableID"
                                            class="table table-striped table-bordered dt-responsive nowrap"
                                            style="border-collapse: collapse; border-spacing: 0; width: 100%;">
                                            <thead>
                                                <tr>
                                                    <th>Sr.</th>
                                                    <th>District</th>
                                                    <th>Project</th>
                                                    <th>Component</th>
                                                    <th>Drawing Limit</th>
                                                    <th>Expenditure</th>
                                                    <th>Balance</th>
                                                    <th>Sanction Letter No.</th>
                                                    <th>Sanction Date</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php
                                                $rt = 1;
                                                $sqler = ""; // Initialize the SQL query variable
                                                
                                                if (isset($_POST['date_filter'])) {
                                                    // Handling date filter
                                                    if ($distt == "All") {
                                                        $sqler = "SELECT * FROM poshan_abhiyan_project_details WHERE sanction_date BETWEEN '$cus_from' AND '$cus_to'";
                                                    } else {
                                                        $sqler = "SELECT * FROM poshan_abhiyan_project_details WHERE sanction_date BETWEEN '$cus_from' AND '$cus_to' AND district = '$distt'";
                                                    }
                                                }

                                                // If component filter is set, override previous query
                                                if (isset($_POST['component_filter'])) {
                                                    $comp = mysqli_real_escape_string($con, $comp); // Sanitize input
                                                    $sqler = "SELECT * FROM poshan_abhiyan_project_details WHERE component = '$comp'";
                                                } elseif ($sqler === "") { // If no previous query has been set
                                                    // Default query based on district if no filters are applied
                                                    if ($distt == "All") {
                                                        $sqler = "SELECT * FROM poshan_abhiyan_project_details";
                                                    } else {
                                                        $sqler = "SELECT * FROM poshan_abhiyan_project_details WHERE district = '$distt'";
                                                    }
                                                }

                                                // Execute the query
                                                $resulter = mysqli_query($con, $sqler) or die("Error: database not connected 123");

                                                // Fetch and process results
                                                while ($rower = mysqli_fetch_array($resulter)) {

                                                    $temp_iec1 = (int) $rower['iec_dl'];
                                                    $temp_cbe1 = (int) $rower['cbe_dl'];
                                                    $temp_poshan1 = (int) $rower['poshan_dl'];

                                                    $temp_iec2 = (int) $rower['iec_exp'];
                                                    $temp_cbe2 = (int) $rower['cbe_exp'];
                                                    $temp_poshan2 = (int) $rower['poshan_exp'];

                                                    $temp_iec3 = $temp_iec1 - $temp_iec2;
                                                    $temp_cbe3 = $temp_cbe1 - $temp_cbe2;
                                                    $temp_poshan3 = $temp_poshan1 - $temp_poshan2;
                                                    $component = $rower['component'];

                                                    ?>
                                                    <tr>
                                                        <td><?php echo $rt++; ?></td>
                                                        <td><?php echo $rower['district'] ?></td>
                                                        <td><?php echo $rower['project'] ?></td>
                                                        <td><?php echo $rower['component'] ?></td>

                                                        <?php if ($component == "IEC") { ?>
                                                            <td><?php echo $rower['iec_dl'] ?></td>
                                                            <td><?php echo $rower['iec_exp'] ?></td>
                                                            <td><?php echo $temp_iec3 ?></td>

                                                        <?php } else if ($component == "CBE") { ?>

                                                                <td><?php echo $rower['cbe_dl'] ?></td>
                                                                <td><?php echo $rower['cbe_exp'] ?></td>
                                                                <td><?php echo $temp_cbe3 ?></td>

                                                        <?php } else { ?>
                                                                <td><?php echo $rower['poshan_dl'] ?></td>
                                                                <td><?php echo $rower['poshan_exp'] ?></td>
                                                                <td><?php echo $temp_poshan3 ?></td>

                                                        <?php } ?>

                                                        <td><?php echo $rower['sanction_letter_no'] ?></td>
                                                        <td><?php echo $rower['sanction_date'] ?></td>
                                                    </tr>
                                                <?php } ?>
                                            </tbody>
                                        </table>
                                    </div>

                                </div>
                            </div>
                        </div>

                        <!-- END ROW -->

                    </div>
                    <!-- container-fluid -->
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
                            data-bsStyle="assets/css/bootstrap-dark.min.css"
                            data-appStyle="assets/css/app-dark.min.html">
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
        <script>
            function exportTableToExcel(tableID, filename = '') {
                var downloadLink;
                var dataType = 'application/vnd.ms-excel';
                var tableSelect = document.getElementById(tableID);
                var tableHTML = tableSelect.outerHTML.replace(/ /g, '%20');

                // Specify file name
                filename = filename ? filename + '.xls' : 'POSHAN_Abhiyaan_Project_Details_Report.xls';

                // Create download link element
                downloadLink = document.createElement("a");

                document.body.appendChild(downloadLink);

                if (navigator.msSaveOrOpenBlob) {
                    var blob = new Blob(['\ufeff', tableHTML], {
                        type: dataType
                    });
                    navigator.msSaveOrOpenBlob(blob, filename);
                } else {
                    // Create a link to the file
                    downloadLink.href = 'data:' + dataType + ', ' + tableHTML;

                    // Setting the file name
                    downloadLink.download = filename;

                    //triggering the function
                    downloadLink.click();
                }
            }
        </script>
</body>

</html>