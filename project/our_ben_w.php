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
                                        <div class="avatar-md flex-shrink-0">
                                            <span class="avatar-title bg-subtle-primary text-primary rounded fs-2">
                                                <i class="mdi mdi-human-pregnant"></i>
                                            </span>
                                        </div>

                                        <div class="flex-grow-1 overflow-hidden ms-4">
                                            <h3 class="fs-4 flex-grow-1 mb-3 text-center" style="margin-top:1rem;">हमारे
                                                लाभार्थी: महालक्ष्मी
                                                किट</h3>

                                        </div>

                                        <a href="our_ben_req.php"
                                            class="btn btn-primary">View Request for Edit</a>
                                    </div>

                                    <div class="table-responsive">

                                        <?php
                                        $district = $_SESSION['district'];
                                        $project_code = $_SESSION['project_code'];
                                        ?>
                                        <form class="row gy-2 gx-3 align-items-center" action="" method="post">

                                            <div class="col-auto">
                                                <label class="visually-hidden" for="autoSizingSelect">District
                                                    Name</label>
                                                <select name="fc_month" id="fc_month" class="form-control">
                                                    <option selected disabled>Monthwise Report</option>
                                                    <option value="All">All Months</option>
                                                    <?php
                                                    $sql = mysqli_query($con, "SELECT * FROM month");
                                                    while ($row = mysqli_fetch_array($sql)) {
                                                        echo "<option value='" . $row['show_name'] . "'>" . $row['month_name'] ."</option>";
                                                    }
                                                    ?>
                                                </select>
                                            </div>

                                            <div class="col-auto">
                                                <button type="submit" name="filter_m"
                                                    class="btn btn-primary">Submit</button>
                                            </div>
                                        </form>
                                        <?php
                                        if (isset($_POST['filter_m'])) {
                                            $_SESSION['fc_month'] = $fc_month = $_POST['fc_month'];
                                            $year = 2024;
                                            $firstDate = date("Y-m-d", strtotime("$year-$fc_month-01"));
                                            $lastDate = date("Y-m-t", strtotime("$year-$fc_month-01"));

                                            $show1 = date('d-M', strtotime($firstDate));
                                            $show2 = date('d-M', strtotime($lastDate));
                                        } else {
                                            $_SESSION['fc_month'] = 'All';
                                        }

                                        if ($_SESSION['fc_month'] != 'All') {
                                        ?>
                                            <h3 style="text-align:center;">Report For the Month - <span
                                                    class="text-danger"><?= $fc_month ?></span></h3>
                                            <h6 style="text-align:center;">From : <?= $show1 ?> | To : <?= $show2 ?></h6>
                                        <?php
                                        } else {
                                        ?>
                                            <h3 style="text-align:center;">Report For Financal Year <?= $fin_year;?></h3>
                                        <?php
                                        }
                                        ?>

                                        <table id="datatable-buttons" class="table table-striped table-bordered dt-responsive nowrap"
                                            style="border-collapse: collapse; border-spacing: 0; width: 100%;">
                                            <thead>
                                                <tr>
                                                    <th>क्रम संख्या</th>
                                                    <th>नाम</th>
                                                    <th>जन्म तिथि</th>
                                                    <th>किट वितरण तिथि</th>
                                                    <th>जाति श्रेणी</th>
                                                    <th>मोबाइल नंबर</th>
                                                    <th>आधार नंबर</th>
                                                    <th>वितरण संख्या</th>
                                                    <th>डिलीवरी की तारीख</th>
                                                    <th>बच्चों की जन्म की संख्या</th>
                                                    <th>आंगनवाड़ी केंद्र का नाम</th>
                                                    <th>आंगनवाड़ी केंद्र कोड</th>
                                                    <th>पता</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php
                                                $rt = 1;
                                                $month= $_SESSION['fc_month'];
                                                if ($_SESSION['fc_month'] == 'All') {
                                                    $sqler = "SELECT * FROM maha_ben_2024 where project='$project_code' and fin_year='$fin_year'";
                                                } else {
                                                    $sqler = "SELECT * FROM maha_ben_2024 where project='$project_code' and month='$month' and fin_year='$fin_year'";
                                                }
                                                $resulter = mysqli_query($con, $sqler) or die("Error:databaase not conected 123");
                                                while ($rower = mysqli_fetch_array($resulter)) {
                                                ?>
                                                    <tr>
                                                        <td><?php echo $rt++; ?></td>
                                                        <td><?php echo $rower['name'] ?></td>
                                                        <td><?php echo date('d-M-Y', strtotime($rower['dob'])); ?></td>
                                                        <td><?php echo date('d-M-Y', strtotime($rower['kit_date'])); ?></td>
                                                        <td><?php echo $rower['caste_category'] ?></td>
                                                        <td><?php echo $rower['ben_mob'] ?></td>
                                                        <td><?php echo $rower['adhar_num'] ?></td>
                                                        <td><?php echo $rower['del_no'] ?></td>
                                                        <td><?php echo date('d-M-Y', strtotime($rower['del_date'])); ?></td>
                                                        <td><?php echo $rower['child_born'] ?></td>
                                                        <td><?php echo $rower['awc_name'] ?></td>
                                                        <td><?php echo $rower['awc_code'] ?></td>
                                                        <td><?php echo $rower['address'] ?></td>
                                                    </tr>
                                                <?php } ?>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- END ROW -->

                </div>
                <!-- container-fluid -->
            </div>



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
</body>

</html>