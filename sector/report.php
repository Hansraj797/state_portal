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
                                            <h3 class="fs-4 flex-grow-1 mb-3 text-center">वित्तीय वर्ष 2024-25 का डेटा</h3>
                                        </div>
                                    </div>

                                    <form action="form_posting.php" Method="POST">
                                        <div class="row">
                                            <div class="col-md-3"></div>
                                            <?php
                                            $sector = $_SESSION['sector'];
                                            $count = 0;
                                            $sqler = "SELECT * FROM sector_report where sector='$sector'";
                                            $resulter = mysqli_query($con, $sqler) or die("Error:databaase not conected 123");
                                            while ($rower = mysqli_fetch_array($resulter)) {
                                                $count++;
                                                $tben=$rower['total_ben'];
                                                $preg=$rower['pregnant'];
                                                $lact=$rower['lactating'];
                                                $anch=$rower['anchal'];
                                                $bal=$rower['bal_poshan'];
                                                $kits=$rower['total_kits'];
                                                $mahila=$rower['mahila_poshan'];
                                            }
                                            if ($count != 0) {
                                            ?>
                                                <div class="row col-md-6">
                                                    <div class="col-md-4 mb-3 position-relative">
                                                        <label>बच्चा 03-06 वर्ष</label>
                                                        <input type="number" class="form-control" value="<?php echo $tben;?>" name="total_ben" placeholder="यहां नंबर दर्ज करें" min="0" />
                                                    </div>
                                                    <div class="col-md-4 mb-3 position-relative">
                                                        <label>गर्भवती महिला</label>
                                                        <input type="number" class="form-control" value="<?php echo $preg;?>" name="pregnant" required placeholder="यहां नंबर दर्ज करें" min="0" />
                                                    </div>
                                                    <div class="col-md-4 mb-3 position-relative">
                                                        <label>स्तनपान वाली महिलाएं</label>
                                                        <input type="number" class="form-control" value="<?php echo $lact;?>" name="lactating" required placeholder="यहां नंबर दर्ज करें" min="0" />
                                                    </div>
                                                    <div class="col-md-6 mb-3 position-relative">
                                                        <label>आंचल अमृत योजना लाभार्थी</label>
                                                        <input type="number" class="form-control" value="<?php echo $anch;?>" name="anchal" required placeholder="यहां नंबर दर्ज करें" min="0" />
                                                    </div>
                                                    <div class="col-md-6 mb-3 position-relative">
                                                        <label>बाल पोषण योजना लाभार्थी</label>
                                                        <input type="number" class="form-control" value="<?php echo $bal;?>" name="bal_poshan" required placeholder="यहां नंबर दर्ज करें" min="0" />
                                                    </div>
                                                    <div class="col-md-6 mb-3 position-relative">
                                                        <label>महालक्ष्मी किट लाभार्थी</label>
                                                        <input type="number" class="form-control" value="<?php echo $kits;?>" name="total_kits" required placeholder="यहां नंबर दर्ज करें" min="0" />
                                                    </div>
                                                    <div class="col-md-6 mb-3 position-relative">
                                                        <label>महिला पोषण लाभार्थी</label>
                                                        <input type="number" class="form-control" value="<?php echo $mahila;?>" name="mahila_poshan" required placeholder="यहां नंबर दर्ज करें" min="0" />
                                                    </div>
                                                </div>
                                            
                                            <div class="col-md-3"></div>
                                        </div><br>
                                        <center>
                                            <button type="submit" name="Update_report" class="btn btn-success waves-effect waves-light me-1">
                                            रिपोर्ट अपडेट करें
                                            </button>
                                        </center>                                        
                                    </form>
                                    <?php } else {
                                        ?>
                                        <form action="form_posting.php" Method="POST">
                                        <div class="row">
                                            <div class="col-md-3"></div>                                            
                                                <div class="row col-md-6">
                                                    <div class="col-md-4 mb-3 position-relative">
                                                        <label>बच्चा 03-06 वर्ष</label>
                                                        <input type="number" class="form-control" value="0" name="total_ben" required placeholder="यहां नंबर दर्ज करें" min="0" />
                                                    </div>
                                                    <div class="col-md-4 mb-3 position-relative">
                                                    <label>गर्भवती महिला</label>
                                                        <input type="number" class="form-control" value="0" name="pregnant" required placeholder="यहां नंबर दर्ज करें" min="0" />
                                                    </div>
                                                    <div class="col-md-4 mb-3 position-relative">
                                                    <label>स्तनपान वाली महिलाएं</label>
                                                        <input type="number" class="form-control" value="0" name="lactating" required placeholder="यहां नंबर दर्ज करें" min="0" />
                                                    </div>
                                                    <div class="col-md-6 mb-3 position-relative">
                                                        <label>आंचल अमृत योजना लाभार्थी</label>
                                                        <input type="number" class="form-control" value="0" name="anchal" required placeholder="यहां नंबर दर्ज करें" min="0" />
                                                    </div>
                                                    <div class="col-md-6 mb-3 position-relative">
                                                        <label>बाल पोषण योजना लाभार्थी</label>
                                                        <input type="number" class="form-control" value="0" name="bal_poshan" required placeholder="यहां नंबर दर्ज करें" min="0" />
                                                    </div>
                                                    <div class="col-md-6 mb-3 position-relative">
                                                        <label>महालक्ष्मी किट लाभार्थी</label>
                                                        <input type="number" class="form-control" value="0" name="total_kits" required placeholder="यहां नंबर दर्ज करें" min="0" />
                                                    </div>
                                                    <div class="col-md-6 mb-3 position-relative">
                                                        <label>महिला पोषण लाभार्थी</label>
                                                        <input type="number" class="form-control" value="0" name="mahila_poshan" required placeholder="यहां नंबर दर्ज करें" min="0" />
                                                    </div>
                                                </div>
                                            
                                            <div class="col-md-3"></div>
                                        </div><br>
                                        <center>
                                            <button type="submit" name="report" class="btn btn-success waves-effect waves-light me-1">
                                            रिपोर्ट सबमिट करें
                                            </button>
                                        </center>                                        
                                    </form>
                                    <?php }?>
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
                                <h5 class="modal-title" id="myLargeModalLabel">Register New Shop</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body">
                                <form action="form_posting.php" Method="POST">

                                    <div class="mb-3 row">
                                        <div class="col-md-6">
                                            <label>Child Name</label>
                                            <input type="text" class="form-control" value="" name="name" required placeholder="Enter Name Here" />
                                        </div>
                                        <div class="col-md-6">
                                            <label>DOB</label>
                                            <?php
                                            $max_date = (new DateTime('-3 years'))->format('Y-m-d');
                                            $min_date = (new DateTime('-6 years'))->format('Y-m-d');
                                            ?>
                                            <input type="date" id="dob" onchange="validateDOB()" max="<?= $max_date; ?>" min="<?= $min_date; ?>" class="form-control" name="dob" required placeholder="Enter DOB" />
                                            <span id="dobError" style="color: red;"></span>
                                        </div>
                                    </div>
                                    <div class="mb-3 row">
                                        <div class="col-md-6">
                                            <label>Caste Category</label>
                                            <select name="caste_category" class="form-control" required="">
                                                <option value="" selected disabled>--Choose Caste Category--</option>
                                                <option value="GEN">GEN</option>
                                                <option value="SC">SC</option>
                                                <option value="ST">ST</option>
                                            </select>
                                        </div>
                                        <div class="col-md-6">
                                            <label>Gender</label><br>
                                            <input type="radio" id="male" name="gender" value="male" required>
                                            <label for="male">Male</label>

                                            <input type="radio" id="female" name="gender" value="female" required>
                                            <label for="female">Female</label>

                                        </div>
                                    </div>
                                    <div class="mb-3 row">
                                        <div class="col-md-6">
                                            <label>Mobile</label>
                                            <input type="text" class="form-control" value="" name="mobile" required placeholder="Enter 10 digit Mobile Number" />
                                        </div>
                                        <div class="col-md-6">
                                            <label>Child Adhar Num</label>
                                            <input type="text" class="form-control" name="adhar_num" required placeholder="Enter 12 digit Adhar Number" />
                                        </div>
                                    </div>
                                    <div class="mb-3 row">

                                        <div class="col-md-6">
                                            <label>Anganwadi Center</label>

                                            <select name="awc_code" class="form-control" required>
                                                <option selected disabled value="">----Choose Anganwadi Center(code)----</option>
                                                <?php
                                                $rt = 1;
                                                $db_name = $_SESSION['sdname'];
                                                $sector = $_SESSION['sector'];
                                                $sqler = "SELECT * FROM $db_name where sector='$sector'";
                                                $resulter = mysqli_query($con, $sqler) or die("Error:databaase not conected 123");
                                                while ($rower = mysqli_fetch_array($resulter)) {
                                                ?>

                                                    <option value="<?= $rower['awc_code'] ?>"><?= $rower['awc'] . '(' . $rower['awc_code'] . ')' ?></option>

                                                <?php } ?>
                                            </select>
                                        </div>

                                        <div class="col-md-6">
                                            <label>Address</label>
                                            <textarea name="address" class="form-control"> </textarea>
                                        </div>
                                    </div>

                                    <div class="mb-0">
                                        <div>
                                            <center>
                                                <label><input type="checkbox" name="" required>All Information is entered correctly</label><br>
                                                <button type="submit" name="ben_reg_child" class="btn btn-primary waves-effect waves-light me-1">
                                                    Register Beneficiary
                                                </button>
                                            </center>

                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div><!-- /.modal-content -->
                    </div><!-- /.modal-dialog -->
                </div><!-- /.modal -->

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