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
                        <?php  //$project_code = $_SESSION['project_code'];
                        // $project_name=$_SESSION['project_name'];
                        $district = $_SESSION['district'];
                        $sdname = $_SESSION['sdname'];
                        ?>
                        <div class="col-xl-12 col-md-12">
                            <div class="card">
                                <div class="card-body" style="min-height:600px;">
                                    <div class="d-flex align-items-center">
                                        <div class="avatar-md flex-shrink-0">
                                            <span class="avatar-title bg-subtle-primary text-primary rounded fs-2">
                                                <i class="ri-building-line"></i>
                                            </span>
                                        </div>
                                        <div class="flex-grow-1 overflow-hidden ms-4">
                                            <h4 class="fs-4 flex-grow-1 mb-3 py-3">मुख्यमंत्री अमृत अंचल योजना
                                                अवलोकन(डिमांड पेनल)<br> <small><?php echo $district; ?></small>
                                                <hr>
                                            </h4>

                                        </div>
                                    </div>
                                    <form class="row align-items-center g-3 mb-4" action="" method="post">
                                        <div class="col-md-3">

                                            <select name="fin_year" class="form-select" required>
                                                <option selected disabled value="">Select Financial Year</option>
                                                <option value="2024-25">2024-25</option>
                                                <option value="2025-26">2025-26</option>
                                                <option value="2026-27">2026-27</option>
                                            </select>
                                        </div>

                                        <div class="col-md-3">
                                            <select name="quarter" class="form-select" required>
                                                <option selected disabled value="">Select Quarter to view report</option>
                                                <option value="All">All Quarters</option>
                                                <option value="Apr-May-June">First Quarter(Apr/May/June)</option>
                                                <option value="July-Aug-Sept">Second Quarter(July/Aug/Sept)</option>
                                                <option value="Oct-Nov-Dec">Third Quarter(Oct/Nov/Dec)</option>
                                                <option value="Jan-Feb-March">Fourth Quarter(Jan/Feb/March)</option>
                                            </select>
                                        </div>

                                        <div class="col-md-auto">
                                            <button type="submit" name="filter_m" class="btn btn-primary">View Request</button>
                                        </div>
                                    </form>

                                    <?php
                                    if (isset($_POST['filter_m'])) {
                                        $_SESSION['quarter'] = $quarter = $_POST['quarter'];
                                        $_SESSION['fin_year'] = $fin_year = $_POST['fin_year'];
                                    } else {
                                        $_SESSION['quarter'] = $quarter = 'All';
                                        $_SESSION['fin_year'] = $fin_year = '2025-26';
                                    }
                                    ?>
                                    <h4 class="text-center mb-4">Demand for the year : <span style="color:red"><?= $fin_year; ?></span> and Quarter : <span style="color:red"><?= $quarter ?></span></h4>

                                    <!----Pending List--->
                                    <div class="table-responsive">
                                        <table id="datatable-buttons" class="table table responsive nowrap"
                                            style="border-collapse: collapse; border-spacing: 0; font-size:12px; width: 100%;">
                                            <thead>
                                                <tr>
                                                    <th>S.no</th>
                                                    <th>District</th>
                                                    <th>Project</th>
                                                    <th>Sector</th>
                                                    <th>Financial Year</th>
                                                    <th>Available quantity (In kg)</th>
                                                    <th>Available up to (Month)</th>
                                                    <th>Qtr Demand</th>
                                                    <th>Beneficiary</th>
                                                    <th>CDPO Status</th>
                                                    <th>Action</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php
                                                $rt = 1;

                                                if ($quarter == 'All') {
                                                    $sqler = "SELECT * FROM a_m_demand where sdname='$sdname' and sec_status='Approve' and cdpo_status='Pending' and fin_yr='$fin_year'";
                                                } else {
                                                    $sqler = "SELECT * FROM a_m_demand where sdname='$sdname' and sec_status='Approve' and cdpo_status='Pending' and fin_yr='$fin_year' and qtr_dmd='$quarter'";
                                                }

                                                $resulter = mysqli_query($con, $sqler) or die("Error:databaase not conected");
                                                while ($rower = mysqli_fetch_array($resulter)) {
                                                    if ($rower) {
                                                ?>
                                                        <tr>
                                                            <td>
                                                                <?php echo $rt++; ?>
                                                            </td>
                                                            <td>
                                                                <?php echo $rower['district'] ?>
                                                            </td>
                                                            <td>
                                                                <?php echo $rower['project_name'] ?>
                                                            </td>
                                                            <td>
                                                                <?php echo $rower['sector'] ?>
                                                            </td>
                                                            <td><?php echo $rower['fin_yr'] ?></td>
                                                            <td>
                                                                <?php echo $rower['avl_milk'] ?>
                                                            </td>
                                                            <td>
                                                                <?php echo $rower['avl_month'] ?>
                                                            </td>
                                                            <td>
                                                                <?php echo $rower['qtr_dmd'] ?>
                                                            </td>
                                                            <td>
                                                                <?php echo $rower['milk_bene'] ?>
                                                            </td>

                                                            <!-- <td><?php // echo $rower['sec_status'] 
                                                                        ?></td> --->
                                                            <td>
                                                                <?php echo $rower['sec_status'] ?>
                                                            </td>
                                                            <td>
                                                                <a href='demand_amrit_anchal_district.php?update=<?php echo $rower['id'] ?>'
                                                                    class="btn btn-success">Click to Approv</a>
                                                            </td>


                                                        </tr>

                                                    <?php } else {
                                                    ?>
                                                        <tr>
                                                            <td colspan="11" style="text-align:center;">no data found</td>


                                                        </tr>
                                                <?php
                                                    }
                                                } ?>
                                            </tbody>
                                        </table>

                                    </div><!----End of Pending List--->

                                    <!----#####----- Approve list -------->
                                    <strong>
                                        <p class="text-info px-3">Approve List By DPO</p>
                                    </strong>
                                    <div class="table-responsive bg-subtle-primary">
                                        <table id="datatable-buttons" class="table table responsive nowrap" style="border-collapse: collapse; border-spacing: 0; font-size:12px; width: 100%;">
                                            <thead>
                                                <tr>
                                                    <th>S.no</th>
                                                    <th>District</th>
                                                    <th>Project</th>
                                                    <th>Sector</th>
                                                    <th>Financial Year</th>
                                                    <th>Available quantity (In kg)</th>
                                                    <th>Available up to (Month)</th>
                                                    <th>Qtr Demand</th>
                                                    <th>Beneficiary</th>
                                                    <th>CDPO Status</th>
                                                    <th>DPO Status</th>
                                                    <th>डिमांड भरने की तिथि</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php
                                                $rt = 1;
                                                if ($quarter == 'All') {
                                                    $sqler = "SELECT * FROM a_m_demand WHERE sdname='$sdname' AND sec_status='Approve' AND cdpo_status='Approve' AND fin_yr='$fin_year'";
                                                } else {
                                                    $sqler = "SELECT * FROM a_m_demand WHERE sdname='$sdname' AND sec_status='Approve' AND cdpo_status='Approve' AND fin_yr='$fin_year' AND qtr_dmd='$quarter'";
                                                }

                                                $resulter = mysqli_query($con, $sqler) or die("Error: database not connected");

                                                if (mysqli_num_rows($resulter) > 0) {
                                                    while ($rower = mysqli_fetch_assoc($resulter)) {
                                                ?>
                                                        <tr>
                                                            <td><?= $rt++; ?></td>
                                                            <td><?= htmlspecialchars($rower['district']); ?></td>
                                                            <td><?= htmlspecialchars($rower['project_name']); ?></td>
                                                            <td><?= htmlspecialchars($rower['sector']); ?></td>
                                                            <td><?= htmlspecialchars($rower['fin_yr']); ?></td>
                                                            <td><?= htmlspecialchars($rower['avl_milk']); ?></td>
                                                            <td><?= htmlspecialchars($rower['avl_month']); ?></td>
                                                            <td><?= htmlspecialchars($rower['qtr_dmd']); ?></td>
                                                            <td><?= htmlspecialchars($rower['milk_bene']); ?></td>
                                                            <td><?= htmlspecialchars($rower['sec_status']); ?></td>
                                                            <td><?= htmlspecialchars($rower['cdpo_status']); ?></td>
                                                            <td><?= date('d-M-Y', strtotime($rower['curr_date'])); ?></td>
                                                        </tr>
                                                    <?php
                                                    }
                                                } else {
                                                    ?>
                                                    <tr>
                                                        <td colspan="12" style="text-align:center;">No data found</td>
                                                    </tr>
                                                <?php
                                                }
                                                ?>
                                            </tbody>
                                        </table>
                                    </div>

                                    <!---- End of Approve List ---------->
                                </div>
                            </div>
                        </div>
                        <?php
                        if (isset($_GET['update'])) {
                            $id = $_GET['update'];
                            $sqler = "UPDATE a_m_demand  SET sec_status='Approve',cdpo_status='Approve', dir_status='Approve' where id='$id'";
                            $resulter = mysqli_query($con, $sqler) or die("Error:database not connected");
                            if ($resulter) {
                                // Success message with SweetAlert
                                echo "<script>
                                    Swal.fire({
                                        title: 'Information Updated',
                                        icon: 'success',
                                        timer: 5000
                                    }).then((result) => {
                                        if (result.isConfirmed) {
                                            window.open('demand_amrit_anchal_district.php', '_self');
                                        }
                                    });
                                </script>";
                            } else {
                                // Error message with SweetAlert
                                echo "<script>
                                    Swal.fire({
                                        title: 'Something went wrong',
                                        text: 'Error: 527',
                                        icon: 'error'
                                    }).then((result) => {
                                        if (result.isConfirmed) {
                                            window.open('demand_amrit_anchal_district.php', '_self');
                                        }
                                    });
                                </script>";
                            }
                        }
                        ?>
                    </div>

                    <!-- END ROW -->

                </div>
                <!-- container-fluid -->
            </div>
            <!-- End Page-content -->

            <?php
            include 'footer.php';

            ?>

        </div>
        <!-- end main content-->

    </div>
    <!-- END layout-wrapper -->

    <!-- Right Sidebar -->

    <!-- /Right-bar -->

    <?php include 'bottom_links.php'; ?>
</body>

</html>