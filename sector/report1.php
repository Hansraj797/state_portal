<!doctype html>
<html lang="en">
<?php require 'head.php';

mysqli_set_charset($con, "UTF8");
?>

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
                                            <h3 class="fs-4 flex-grow-1 mb-3 text-center">प्रस्तावित यात्रा/भ्रमण लॉग
                                                2024-25
                                            </h3>
                                        </div>
                                        <!-- <button type="button" style="float:right;"
                                            class="btn btn-primary waves-effect waves-light" data-bs-toggle="modal"
                                            data-bs-target=".bs-example-modal-lg"><i class="fa fa-plus"></i> Register
                                            New
                                            Tour/Visit</button> -->
                                    </div>
                                    <?php
                                    if (isset($_SESSION['visit_log_add'])) {
                                        // Display flash message
                                        ?>
                                        <div class="alert alert-success alert-solid" role="alert">
                                            <span class="fw-medium"><?= $_SESSION['visit_log_add'] ?> <span
                                                    class="fw-medium">सफलतापूर्वक !!!</span>
                                        </div>

                                        <?php


                                        // Clear the flash data
                                        unset($_SESSION['visit_log_add']);
                                    }
                                    ?>

                                    <form action="" Method="POST">
                                        <div class="row">
                                            <div class="col-md-2"></div>

                                            <div class="row col-md-8">
                                                <div class="col-md-12 mb-3 position-relative">
                                                    <label>महीना चुनें</label>
                                                    <select name="month" class="form-control" required>
                                                        <option value="">--महीने का चयन करें--</option>
                                                        <?php

                                                        $sqler = "SELECT * FROM month where status='show'";
                                                        $resulter = mysqli_query($con, $sqler) or die("Error:databaase not conected 123");
                                                        while ($rower = mysqli_fetch_array($resulter)) {
                                                            ?>
                                                            <option value="<?= $rower['show_name'] ?>">
                                                                <?= $rower['month_name'] ?>
                                                            </option>
                                                        <?php } ?>
                                                    </select>
                                                </div>

                                                <center>
                                                    <button type="submit" name="sub_month"
                                                        class="btn btn-success waves-effect waves-light me-1">
                                                        इस महीने के लिए शेड्यूल बनाएं
                                                    </button>
                                                </center>
                                    </form>
                                    <?php
                                    if (isset($_POST['sub_month'])) {
                                        $_SESSION['month'] = $month = $_POST['month'];


                                        // Convert the month name to a numeric value
                                    

                                    }
                                    if (!empty($_SESSION['month'])) {
                                        $year = date('Y');
                                        $month = $_SESSION['month'];
                                        $monthNum = date('m', strtotime($month));

                                        // Get the number of days in the month
                                        $numDays = cal_days_in_month(CAL_GREGORIAN, $monthNum, $year);
                                        ?>
                                        <form action="form_posting.php" method="POST">
                                            <h3>माह का नाम : <small><?= $_SESSION['month'] . ' ' . date('Y') ?> </small>
                                            </h3>
                                            <table class="table table-responsive table-bordered">
                                                <thead>
                                                    <tr style="text-align:center;">
                                                        <th>क्रम संख्या</th>
                                                        <th>विवरण हटाएं</th>
                                                        <th>दिनांक</th>
                                                        <th>उद्देश्य</th>
                                                        <th>क्षेत्र भ्रमण</th>
                                                        <th>विवरण</th>
                                                        <th>स्टेटस</th>
                                                        
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <?php
                                                    $sector = $_SESSION['sector'];
                                                    // Loop through all days of the month and create a row for each day
                                                    for ($day = 1; $day <= $numDays; $day++) {
                                                        $date = sprintf("%04d-%02d-%02d", $year, $monthNum, $day);
                                                        $formattedDate = date('d-M-Y', strtotime($date));
                                                        $formattedDate1 = date('Y-m-d', strtotime($date));
                                                        $dayOfWeek = date('w', strtotime($date));

                                                        // Check if the day is Sunday (0 = Sunday)
                                                        if ($dayOfWeek == 0) {
                                                            ?>
                                                            <tr style="background-color:lightgrey; text-align:center;">
                                                                <td><?= $day ?></td>
                                                                <td></td>
                                                                <td><?= $formattedDate ?></td>
                                                                <td colspan="4">Sunday</td>
                                                            </tr>
                                                            <?php
                                                            continue;
                                                        }

                                                        $gh = 0;
                                                        $sqler = "SELECT * FROM super_schedule WHERE sector='$sector' AND month='$month' AND visit_date='$formattedDate1'";
                                                        $resulter = mysqli_query($con, $sqler) or die("Error: database not connected 123");
                                                        while ($rower = mysqli_fetch_array($resulter)) {
                                                            $gh++;
                                                            ?>
                                                            <tr style="background-color:antiquewhite; text-align:center;">
                                                                <td><?= $day ?></td>
                                                                <td><a href="javascript:void(0);" class="btn btn-danger"
                                                                        onclick="confirmDelete(<?= $rower['id'] ?>)">
                                                                        <i class="fa fa-trash"></i>
                                                                    </a></td>
                                                                <td><?= $formattedDate ?></td>
                                                                <td><?= $rower['purpose'] ?></td>
                                                                <td><?= $rower['visit_to'] ?></td>
                                                                <td><?= $rower['descrip'] ?></td>
                                                                <td><small>Scheduled <i
                                                                            class="fa fa-check text-success"></i></small></td>
                                                                
                                                            </tr>
                                                            <script>
                                                                function confirmDelete(id) {
                                                                    Swal.fire({
                                                                        title: 'Are you sure you want to delete this entry?',
                                                                        icon: 'warning',
                                                                        showCancelButton: true,
                                                                        confirmButtonText: 'Yes, delete it!',
                                                                        cancelButtonText: 'No, keep it'
                                                                    }).then((result) => {
                                                                        if (result.isConfirmed) {
                                                                            window.location.href = 'form_posting.php?remove_pra_id=' + id;
                                                                        }
                                                                    });
                                                                }
                                                            </script>
                                                            <?php
                                                        }
                                                        if ($gh == 0) {
                                                            ?>
                                                            <tr style='text-align:center;'>
                                                                <td><?= $day ?></td>
                                                                <td></td>
                                                                <td><?= $formattedDate ?>
                                                                    <input type="hidden" name="visit_date[<?= $day ?>]"
                                                                        value="<?= $formattedDate1 ?>">
                                                                    <input type="hidden" name="month"
                                                                        value="<?= $_SESSION['month'] ?>">
                                                                </td>
                                                                <td>
                                                                    <select name="purpose[<?= $day ?>]" class="form-control">
                                                                        <option selected value="" disabled>--उद्देश्य चुनें--
                                                                        </option>
                                                                        <option>छुट्टी पर है</option>
                                                                        <option>वीएचएसएनडी</option>
                                                                        <option>पोषण दिवस</option>
                                                                        <option>गोद भराई</option>
                                                                        <option>सीबीई</option>
                                                                        <option>सत्यापन</option>
                                                                        <option>निरीक्षण</option>
                                                                        <option>प्रशिक्षण</option>
                                                                        <option>अनुश्रवण</option>
                                                                        <option>कार्यालय दिवस</option>
                                                                        <option>सार्वजनिक अवकाश</option>
                                                                        <option>शासकीय कार्य</option>
                                                                        <option>अन्य</option>
                                                                    </select>
                                                                </td>
                                                                <td>
                                                                    <select name="visit_to[<?= $day ?>]" class="form-control">
                                                                        <option selected value="" disabled>--क्षेत्र चुनें--
                                                                        </option>
                                                                        <option>डीपीओ कार्यालय</option>
                                                                        <option>सीडीपीओ कार्यालय</option>
                                                                        <option>आंगनवाड़ी केंद्र</option>
                                                                        <option>लाभार्थी</option>
                                                                        <option>कोई नहीं</option>

                                                                        <option>अन्य</option>
                                                                    </select>
                                                                </td>
                                                                <td><textarea name="descrip[<?= $day ?>]" class="form-control"
                                                                        placeholder="अन्य विवरण यहां दर्ज करें"></textarea></td>
                                                                <td><small>अनिर्धारित <i class="fa fa-exclamation"></i></small></td>
                                                                
                                                            </tr>
                                                            <?php
                                                        }
                                                    }
                                                    ?>
                                                </tbody>
                                            </table>
                                            <center><input type="submit" name="sub_schedule"
                                                    value="इस महीने के लिए शेड्यूल सेव करें" class="btn btn-info"></center>
                                        </form>
                                    <?php } ?>

                                </div>

                                <div class="col-md-2"></div>
                            </div><br>
                        </div>
                    </div>
                </div>

                <!-- END ROW -->

            </div>
            <!-- container-fluid -->
        </div>
        <!-- End Page-content -->
        <div class="modal fade bs-example-modal-lg" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel"
            aria-hidden="true">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="myLargeModalLabel">Register New Tour/Visit Detail</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <form action="form_posting.php" Method="POST"
                            action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>"
                            enctype="multipart/form-data">
                            <div class="row">

                                <div class="row col-md-12">

                                    <div class="col-md-4 mb-3 position-relative"><label>District : <span
                                                style="color:blue"><?= $_SESSION['district'] ?></span></label>
                                    </div>
                                    <div class="col-md-4 mb-3 position-relative"><label>Project : <span
                                                style="color:blue"><?= $_SESSION['project_name'] ?></span></label>
                                    </div>
                                    <div class="col-md-4 mb-3 position-relative"><label>Sector : <span
                                                style="color:blue"><?= $_SESSION['sector'] ?></span></label>
                                    </div>
                                    <div class="col-md-12 mb-3 position-relative">
                                        <label>Supervisor Name</label>
                                        <input type="text" class="form-control"
                                            value="<?= $_SESSION['sector_incharge'] ?>" name="supervisor" readonly
                                            style="background-color:#f8eeee;" placeholder="Enter No. Here" min="0" />
                                        <input type="hidden" name="district" value="<?= $_SESSION['district'] ?>">
                                        <input type="hidden" name="project" value="<?= $_SESSION['project_name'] ?>">
                                        <input type="hidden" name="sector" value="<?= $_SESSION['sector'] ?>">
                                    </div>

                                    <div class="col-md-6 mb-3 position-relative">
                                        <label>Source</label>
                                        <input type="text" class="form-control" name="source" required
                                            placeholder="Enter Source Here" min="0" />
                                    </div>
                                    <div class="col-md-6 mb-3 position-relative">
                                        <label>Destination</label>
                                        <input type="text" class="form-control" name="destination" required
                                            placeholder="Enter Destination Here" min="0" />
                                    </div>
                                    <div class="col-md-6 mb-3 position-relative">
                                        <label>From Date</label>
                                        <input type="date" class="form-control" name="from_Date" required />
                                    </div>

                                    <div class="col-md-6 mb-3 position-relative">
                                        <label>To Date</label>
                                        <input type="date" class="form-control" name="to_Date" required />
                                    </div>

                                    <div class="col-md-6 mb-3 position-relative">
                                        <label>Purpose</label>
                                        <input type="text" class="form-control" name="purpose" required
                                            placeholder="Enter purpose detail" />
                                    </div>

                                    <div class="col-md-6 mb-3 position-relative">
                                        <label>No. of days</label>
                                        <input type="number" class="form-control" min="1" value="0" name="no_days"
                                            required placeholder="Enter Source Here" min="0" />
                                    </div>

                                    <div class="col-md-6 mb-3 position-relative">
                                        <label>Activity Description</label>
                                        <textarea type="text" class="form-control" name="activity" required
                                            placeholder="Enter Activity Here" min="0"></textarea>

                                    </div>

                                    <div class="col-md-6 mb-3 position-relative">
                                        <label>Upload releated Document</label>
                                        <input type="file" class="form-control" name="file" required>

                                    </div>
                                </div>


                            </div><br>
                            <center>
                                <button type="submit" name="add_visit"
                                    class="btn btn-success waves-effect waves-light me-1">
                                    Add Visit/Tour Log
                                </button>
                            </center>
                        </form>
                    </div>
                </div><!-- /.modal-content -->
            </div><!-- /.modal-dialog -->
        </div><!-- /.modal -->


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
</body>

</html>