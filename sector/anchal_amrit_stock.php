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
                                            <h3 class="fs-4 flex-grow-1 mb-3 text-center">अंचल अमृत स्टॉक उपलब्धता 2024-25</h3>
                                        </div>
                                        <!-- <button type="button" style="float:right;" class="btn btn-primary waves-effect waves-light" data-bs-toggle="modal" data-bs-target=".bs-example-modal-lg"><i class="fa fa-plus"></i> Register New Child</button> -->
                                    </div>
                                    <div class="table-responsive">
                                        <?php
                                        $district = $_SESSION['district'];
                                        $db_name = $_SESSION['sdname'];
                                        $sector = $_SESSION['sector'];
                                        $qty = 0;
                                        $count = 0;
                                        $sqler = "SELECT * FROM anchal_allotment where sector='$sector'";
                                        $resulter = mysqli_query($con, $sqler) or die("Error:databaase not conected 123");
                                        while ($rower = mysqli_fetch_array($resulter)) {
                                            if ($rower['status'] == 'balance' || $rower['status'] == 'allotment') {
                                                $qty += $rower['qty'];
                                            } else {
                                                $qty -= $rower['qty'];
                                            }
                                            $count++;
                                        }
                                        $_SESSION['curr_qty'] = $qty;
                                        if ($count != 0) {
                                        ?>
                                            <h3 class="text-center text-danger">सेक्टर वर्तमान शेष राशि</h3>
                                            <hr>
                                            <div class="row">
                                                <div class="col-md-3">
                                                </div>
                                                <div class="col-md-6">
                                                    <h4 class="text-center text-info">उपलब्ध मात्रा (किलोग्राम में)</h4>
                                                    <p class="text-center"><strong><?= $qty; ?> किलोग्राम</strong></p>
                                                </div>

                                                <div class="col-md-3">
                                                    <button type="button" style="float:right;" class="btn btn-primary waves-effect waves-light" data-bs-toggle="modal" data-bs-target=".bs-example-modal-lg"><i class="fa fa-list"></i> लॉग देखें</button>
                                                </div>
                                            </div>
                                    </div>
                                    <hr>
                                    <div class="row">
                                        <div class="row col-md-6" style="padding-left:60px; padding-right:60px;">

                                            <h5 class="text-center text-success">आबंटन प्रविष्टि</h5>

                                            <?php
                                            if (isset($_SESSION['anchal_allot'])) {
                                                // Display flash message
                                            ?>

                                                <span class="text-success"><?= $_SESSION['anchal_allot'] ?> सफलतापूर्वक !!!</span>

                                            <?php
                                                // Clear the flash data
                                                unset($_SESSION['anchal_allot']);
                                            }
                                            ?>
                                            <?php $r = 1; ?>
                                            <form method="POST" action="form_posting.php">
                                                <div class="mb-3 position-relative">
                                                    <label for="validationTooltip01" class="form-label"><small><?= $r++; ?>.)</small> आबंटन तिथि</label>
                                                    <input type="date" name="alo_date" class="form-control" required>
                                                </div>
                                                <div class="mb-3 position-relative">
                                                    <label><small><?= $r++; ?>.)</small> आवंटित मात्रा (किलोग्राम में)</label>
                                                    <input type="text" pattern="^\d*(\.\d{0,3})?$" name="qty" class="form-control" required placeholder="उपलब्ध आवंटित मात्रा दर्ज करें">
                                                </div>
                                                <div class="mb-3 position-relative">
                                                    <label for="validationTooltip01" class="form-label"><small><?= $r++; ?>.)</small> क्वार्टर चुनें</label>
                                                    <select name="quarter" class="form-control" required>
                                                        <option value="" selected disabled>--क्वार्टर चुनें--</option>
                                                        <option value="Apr-May-June">अप्रैल-मई-जून</option>
                                                        <option value="Jul-Aug-Sep">जुलाई-अगस्त-सितंबर</option>
                                                        <option value="Oct-Nov-Dec">अक्तूबर-नवंबर-दिसंबर</option>
                                                        <option value="Jan-Feb-Mar">जनवरी-फरवरी-मार्च</option>
                                                    </select>
                                                </div>
                                                <center><button class="btn btn-success" type="submit" name="anchal_allot">आवंटन जमा करें</button></center>
                                            </form>
                                        </div>
                                        <div class="col-md-6" style="padding-left:60px; padding-right:60px;">

                                            <?php $r = 1; ?>
                                            <h5 class="text-center text-danger">उपभोग प्रविष्टि</h5>
                                            <?php
                                            if (isset($_SESSION['anchal_consum'])) {
                                                // Display flash message
                                            ?>

                                                <span class="text-danger"><?= $_SESSION['anchal_consum'] ?> सफलतापूर्वक !!!</span>

                                            <?php
                                                // Clear the flash data
                                                unset($_SESSION['anchal_consum']);
                                            }
                                            ?>
                                            <form method="POST" action="form_posting.php">

                                                <div class="mb-3 position-relative">
                                                    <label for="validationTooltip01" class="form-label"><small><?= $r++; ?>.)</small> उपभोग माह</label>
                                                    <select name="month" id="month" class="form-control" required>
                                                        <?php
                                                        // Get the current month
                                                        $currentMonth = date('n');

                                                        // Start the loop from April
                                                        for ($i = 4; $i <= 12; $i++) {
                                                            $month = date('F', mktime(0, 0, 0, $i, 1));
                                                            echo "<option value='$month 2024'>$month 2024</option>";
                                                        }

                                                        // Start the loop from January and end at the current month
                                                        for ($i = 1; $i <= $currentMonth; $i++) {
                                                            $month = date('F', mktime(0, 0, 0, $i, 1));
                                                            echo "<option value='$month 2024'>$month 2024</option>";
                                                        }
                                                        ?>
                                                    </select>
                                                </div>

                                                <div class="mb-3 position-relative">
                                                    <label><small><?= $r++; ?>.)</small> कुल उपस्थिति की संख्या</label>
                                                    <input type="number" id="attendance" name="attend" min="0" class="form-control" placeholder="इस माह उपस्थिति की कुल संख्या दर्ज करें" required>
                                                </div>
                                                <div class="mb-3 position-relative">
                                                    <label><small><?= $r++; ?>.)</small> खपत मात्रा (किलोग्राम में)</label>
                                                    <input type="number" id="quantity" max="<?= $_SESSION['curr_qty'] ?>" name="qty" class="form-control" style="background-color:#f8eeee;" placeholder="उपलब्ध उपभोग मात्रा दर्ज करें" required readonly>
                                                </div>

                                                <script>
                                                    // Function to calculate quantity based on attendance
                                                    function calculateQuantity() {
                                                        // Get the attendance input value
                                                        var attendance = parseInt(document.getElementById('attendance').value);

                                                        // Get the maximum quantity allowed
                                                        var maxQuantity = parseInt('<?= $_SESSION['curr_qty'] ?>');

                                                        // Calculate quantity
                                                        var quantity = (attendance * 10)/1000;

                                                        // Check if quantity exceeds the maximum
                                                        if (quantity > maxQuantity) {
                                                            // If exceeds, set quantity to the maximum
                                                            quantity = maxQuantity;
                                                            // Also update the attendance value to reflect the maximum possible value
                                                            attendance = maxQuantity / 10;
                                                            document.getElementById('attendance').value = attendance;
                                                        }

                                                        // Update the quantity input value
                                                        document.getElementById('quantity').value = quantity;
                                                    }

                                                    // Call the function initially to set the initial value
                                                    calculateQuantity();

                                                    // Add an event listener to the attendance input field
                                                    document.getElementById('attendance').addEventListener('input', calculateQuantity);
                                                </script>



                                                <center><button class="btn btn-danger" type="submit" name="anchal_consum">उपभोग सबमिट करें</button></center>

                                            </form>

                                        </div>
                                    </div>

                                <?php } else {
                                ?>
                                    <form method="POST" action="form_posting.php">
                                        <div class="row">
                                            <div class="col-md-3">
                                            </div>
                                            <div class="col-md-6 row" style="border:2px solid blue; border-radius:5px; padding:10px 0px;">
                                                <h5 class="text-center text-success">आगे बढ़ने के लिए 2023-24 शेष स्टॉक दर्ज करें <i class="mdi mdi-stack-overflow"></i></h5>
                                                <div class="col-md-12">
                                                    <h4 class="text-center text-info">शेष मात्रा (किलोग्राम में)</h4>
                                                    <p class="text-center text-info"><input type="text" pattern="^\d*(\.\d{0,3})?$" name="qty" class="form-control" placeholder="शेष राशि दर्ज करें उपलब्ध मात्रा" required></p>
                                                </div>

                                                <div class="col-md-12">
                                                    <p class="text-danger text-center" style="font-size:12px; font-weight:600;">नोट: वित्तीय वर्ष 2023-24 से आगे ले जाई गई शेष राशि दर्ज करें!!! </p>
                                                    <center> <input type="submit" class="btn btn-info" name="anchal_stats" value="जमा करें"></center>
                                                </div>
                                            </div>
                                            <div class="col-md-3">
                                            </div>
                                        </div>
                                    </form>
                                <?php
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
                <div class="modal fade bs-example-modal-lg" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true">
                    <div class="modal-dialog modal-lg">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="myLargeModalLabel">अंचल अमृत आवंटन/उपभोग प्रविष्टि का लॉग</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body">
                                <div class="table-responsive">
                                    <table class="table table-bordered dt-responsive nowrap" style="border-collapse: collapse; border-spacing: 0; width: 100%;">
                                        <thead>
                                            <tr>
                                                <th>क्रम संख्या</th>
                                                <th>सेक्टर</th>
                                                <th>आबंटन तिथि</th>
                                                <th>तिमाही/माह</th>
                                                <th>आवंटित मात्रा (किलोग्राम में)</th>

                                                <th colspan="2">स्टेटस</th>

                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                            $rt = 1;

                                            $sqler = "SELECT * FROM anchal_allotment where sector='$sector'";
                                            $resulter = mysqli_query($con, $sqler) or die("Error:databaase not conected 123");
                                            while ($rower = mysqli_fetch_array($resulter)) {
                                                $as = '#ffc4c4';
                                                $sign = '-';
                                                if ($rower['status'] == 'balance') {
                                                    $as = '#d4d4f7';
                                                    $sign = '+';
                                                } else if ($rower['status'] == 'allotment') {
                                                    $as = '#d6ffd6';
                                                    $sign = '+';
                                                }
                                            ?>
                                                <tr style="background-color:<?= $as ?>;">
                                                    <td><?php echo $rt++; ?></td>
                                                    <td><?php echo $rower['sector'] ?></td>
                                                    <td>
                                                        <?php
                                                        if ($rower['date'] != '0000-00-00') {
                                                            ?>
                                                            <?php echo date('d-M-Y', strtotime($rower['date'])); ?>
                                                            <?php } ?>
                                                        </td>
                                                        <td><?php echo $rower['quarter'] ?></td>
                                                    <td><?php echo $sign . $rower['qty'] ?></td>
                                                    <td><?php echo $rower['status'] ?></td>
<td> <a href="javascript:void(0);" class="btn btn-danger"
                                                                onclick="confirmDelete(<?php echo $rower['id']; ?>)">
                                                                <i class="fa fa-trash"></i>
                                                            </a></td>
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
                                                                        window.location.href = 'form_posting.php?del_anchal=' + id;
                                                                    }
                                                                });
                                                            }
                                                        </script>
                                                </tr>
                                            <?php }  ?>
                                        </tbody>
                                    </table>
                                </div>

                            </div>
                        </div><!-- /.modal-content -->
                    </div><!-- /.modal-dialog -->
                </div><!-- /.modal -->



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
                        <input class="form-check-input theme-choice" type="checkbox" id="dark-mode-switch" data-bsStyle="assets/css/bootstrap-dark.min.css" data-appStyle="assets/css/app-dark.min.html">
                        <label class="form-check-label" for="dark-mode-switch">Dark Mode</label>
                    </div>

                    <div class="mb-2">
                        <img src="assets/images/layouts/layout-3.jpg" class="img-fluid img-thumbnail" alt="layout-3">
                    </div>
                    <div class="form-check form-switch mb-5">
                        <input class="form-check-input theme-choice" type="checkbox" id="rtl-mode-switch" data-appStyle="assets/css/app-rtl.min.css">
                        <label class="form-check-label" for="rtl-mode-switch">RTL Mode</label>
                    </div>


                </div>

            </div> <!-- end slimscroll-menu-->
        </div>
        <!-- /Right-bar -->

        <?php include 'bottom_links.php'; ?>
</body>

</html>