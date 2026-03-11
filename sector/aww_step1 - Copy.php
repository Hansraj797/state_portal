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

        <!-- Start right Content here -->
        <div class="main-content">
            <div class="page-content">
                <div class="container-fluid">
                    <div class="row">
                        <div class="col-12">
                            <div class="card">
                                <div class="card-body">
                                    <h4 class="card-title">Fill Personal Details</h4>
                                    <hr>
                                    <?php
                                    // if (isset($_GET['form_id'])) {
                                    //     $_SESSION['form_id'] = $_GET['form_id'];
                                    // }
                                   echo $form_id = $_SESSION['form_id'];
                                    ?>
                                    <?php

                                    $sql = "SELECT * FROM aww_step1 where form_id='$form_id' and work_type='AWW'";
                                    $result = mysqli_query($con, $sql) or die("Error:databaase not conected :104");
                                    while ($row = mysqli_fetch_array($result)) {
                                    ?>
                                        <form method="POST" enctype="multipart/form-data">
                                            <div class="row mb-3">
                                                <label class="col-sm-2 col-form-label">पद का नाम :</label>
                                                <div class="col-sm-10">
                                                    <input type="text" name="vacancy_name" value="आंगनवाड़ी कार्यकर्त्री" readonly class="form-control" />
                                                </div>
                                            </div>

                                            <div class="row mb-3">
                                                <label class="col-sm-2 col-form-label">आवेदक का नाम :</label>
                                                <div class="col-sm-10">
                                                    <input type="text" name="filer_name" value="<?php echo $row['filer_name']; ?>" class="form-control" />
                                                </div>
                                            </div>

                                            <div class="row mb-3">
                                                <label class="col-sm-2 col-form-label">माता का नाम :</label>
                                                <div class="col-sm-10">
                                                    <input type="text" name="moth_name" class="form-control" placeholder="माता का नाम" value="<?php echo $row['moth_name']; ?>" required />
                                                </div>
                                            </div>

                                            <div class="row mb-3">
                                                <label class="col-sm-2 col-form-label">पिता का नाम :</label>
                                                <div class="col-sm-10">
                                                    <input type="text" name="fath_name" class="form-control" placeholder="पिता का नाम" value="<?php echo $row['fath_name']; ?>" required />
                                                </div>
                                            </div>

                                            <div class="row mb-3">
                                                <label class="col-sm-2 col-form-label">वैवाहिक प्रस्थिति :</label>
                                                <div class="col-sm-10">
                                                    <select name="marital" id="marital-status" class="form-select" required>
                                                        <option value="" disabled <?php echo empty($row['marital']) ? 'selected' : ''; ?>>वैवाहिक प्रस्थिति चुनें</option>
                                                        <option value="विवाहित" <?php echo ($row['marital'] == 'विवाहित') ? 'selected' : ''; ?>>विवाहित</option>
                                                        <option value="अविवाहित" <?php echo ($row['marital'] == 'अविवाहित') ? 'selected' : ''; ?>>अविवाहित</option>
                                                        <option value="विधवा" <?php echo ($row['marital'] == 'विधवा') ? 'selected' : ''; ?>>विधवा</option>
                                                        <option value="तलाकशुदा" <?php echo ($row['marital'] == 'तलाकशुदा') ? 'selected' : ''; ?>>तलाकशुदा</option>
                                                    </select>

                                                </div>
                                            </div>

                                            <div class="row mb-3">
                                                <label class="col-sm-2 col-form-label">पति का नाम :</label>
                                                <div class="col-sm-10">
                                                    <input type="text" name="husb_name" id="husband-name" class="form-control" placeholder="पति का नाम" value="<?php echo $row['husb_name']; ?>" />
                                                    <small style="color:red;">पति का नाम (विवाहित या विधवा होने की स्थिति में)</small>
                                                </div>
                                            </div>

                                            <div class="row mb-3">
                                                <label class="col-sm-2 col-form-label">जन्म तिथि :</label>
                                                <div class="col-sm-10">
                                                    <?php
                                                    $dob = !empty($row['dob']) ? date("Y-m-d", strtotime($row['dob'])) : '';
                                                    ?>
                                                    <input type="date" name="dob" class="form-control" value="<?php echo $dob; ?>" required />
                                                </div>
                                            </div>
                                            <div class="row mb-3">
                                                <label class="col-sm-2 col-form-label">जोइनिंग तिथि :</label>
                                                <div class="col-sm-10">
                                                    <?php
                                                    $doj = !empty($row['doj']) ? date("Y-m-d", strtotime($row['doj'])) : '';
                                                    ?>
                                                    <input type="date" name="doj" class="form-control" value="<?php echo $doj; ?>" required />
                                                </div>
                                            </div>

                                            <div class="row mb-3">
                                                <label class="col-sm-2 col-form-label">मोबाइल नंबर :</label>
                                                <div class="col-sm-10">
                                                    <input type="text" name="filer_mob" class="form-control" value="<?php echo $row['filer_mob']; ?>" />
                                                </div>
                                            </div>

                                            <div class="row mb-3">
                                                <label class="col-sm-2 col-form-label">आधार नंबर :</label>
                                                <div class="col-sm-10">
                                                    <input type="text" name="filer_adhar" class="form-control" value="<?php echo $row['adhar_no']; ?>" />
                                                </div>
                                            </div>

                                            <div class="row mb-3">
                                                <label class="col-sm-2 col-form-label">जनपद :</label>
                                                <div class="col-sm-10">
                                                    <input type="text" name="district" class="form-control" value="<?php echo $_SESSION['district']; ?>" readonly />
                                                </div>
                                            </div>
                                            <div class="row mb-3">
                                                <label class="col-sm-2 col-form-label">प्रोजेक्ट :</label>
                                                <div class="col-sm-10">
                                                    <input type="text" name="project_name" class="form-control" value="<?php echo $_SESSION['project_name']; ?>" readonly />
                                                </div>
                                            </div>
                                            <div class="row mb-3">
                                                <label class="col-sm-2 col-form-label">सेक्टर :</label>
                                                <div class="col-sm-10">
                                                    <input type="text" name="sector" class="form-control" value="<?php echo $_SESSION['sector']; ?>" readonly />
                                                </div>
                                            </div>

                                            <div class="row mb-3">
                                                <label class="col-sm-2 col-form-label">गांव का नाम :</label>
                                                <div class="col-sm-10">
                                                    <input type="text" name="village" class="form-control" placeholder="अपना गांव/क्षेत्र का नाम लिखें" value="<?php echo $row['village']; ?>" required />
                                                </div>
                                            </div>

                                            <div class="row mb-3">
                                                <label class="col-sm-2 col-form-label">पता :</label>
                                                <div class="col-sm-10">
                                                    <input type="text" name="address" class="form-control" placeholder="अपना पता लिखें" value="<?php echo $row['address']; ?>" required />
                                                </div>
                                            </div>

                                            <div class="row mb-3">
                                                <label class="col-sm-2 col-form-label">निवास प्रमाण पत्र संख्या :</label>
                                                <div class="col-sm-10">
                                                    <input type="text" name="dom_no" class="form-control" placeholder="आवेदन संख्या" value="<?php echo $row['dom_no']; ?>" required />
                                                    <input type="hidden" name="form_id" class="form-control" value="<?php echo $row['form_id']; ?>" required />
                                                </div>
                                            </div>

                                            <div class="row mb-3">
                                                <label class="col-sm-2 col-form-label">आरक्षित वर्ग :</label>
                                                <div class="col-sm-10">
                                                    <select name="caste_category" class="form-select" required>
                                                        <option value="" disabled <?php echo empty($row['caste_cat']) ? 'selected' : ''; ?>>आरक्षित श्रेणी चुनें</option>
                                                        <option value="UN" <?php echo ($row['caste_cat'] == 'UN') ? 'selected' : ''; ?>>अनारक्षित</option>
                                                        <option value="SC" <?php echo ($row['caste_cat'] == 'SC') ? 'selected' : ''; ?>>अनुसूचित जाति</option>
                                                        <option value="ST" <?php echo ($row['caste_cat'] == 'ST') ? 'selected' : ''; ?>>अनुसूचित जनजाति</option>
                                                        <option value="OBC" <?php echo ($row['caste_cat'] == 'OBC') ? 'selected' : ''; ?>>अन्य पिछड़ा वर्ग</option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="row mb-3">
                                                <label class="col-sm-2 col-form-label">क्या आपको राज्य आंगनवाड़ी पुरस्कार प्राप्त है ? </label>
                                                <div class="col-sm-10">
                                                    <select name="state_award" class="form-select" required>
                                                        <option value="" disabled <?php echo empty($row['state_award']) ? 'selected' : ''; ?>>चुनें</option>
                                                        <option value="Yes" <?php echo ($row['state_award'] == 'Yes') ? 'selected' : ''; ?>>Yes</option>
                                                        <option value="No" <?php echo ($row['state_award'] == 'No') ? 'selected' : ''; ?>>No</option>
                                                    </select>

                                                </div>
                                            </div>
                                            <div class="row mb-3">
                                                <label class="col-sm-2 col-form-label">क्या आपको राष्ट्रीय आंगनवाड़ी पुरस्कार प्राप्त है ? </label>
                                                <div class="col-sm-10">
                                                    <select name="national_award" class="form-select" required>
                                                        <option value="" disabled <?php echo empty($row['national_award']) ? 'selected' : ''; ?>>चुनें</option>
                                                        <option value="Yes" <?php echo ($row['national_award'] == 'Yes') ? 'selected' : ''; ?>>Yes</option>
                                                        <option value="No" <?php echo ($row['national_award'] == 'No') ? 'selected' : ''; ?>>No</option>
                                                    </select>
                                                </div>
                                            </div>

                                            <div class="text-center">
                                                <button type="submit" name="step1" class="btn btn-primary">सबमिट करें</button>
                                            </div>
                                        </form>
                                    <?php
                                    }
                                    ?>
                                    <!-- end row -->
                                </div>
                            </div>
                        </div> <!-- end col -->
                    </div>
                    <!-- end row -->
                </div> <!-- container-fluid -->
            </div>
            <!-- End Page-content -->

            <?php include 'footer.php'; ?>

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
    <?php
    if (isset($_POST['step1'])) {

        $vacancy_name = 'AWW';
        $filer_name = $_POST['filer_name'];
        $moth_name = $_POST['moth_name'];
        $fath_name = $_POST['fath_name'];
        $husb_name = $_POST['husb_name'];
        $marital = $_POST['marital'];
        $dob = $_POST['dob'];
        $filer_mob = $_POST['filer_mob'];
        $filer_adhar = $_POST['filer_adhar'];
        $district = $_POST['district'];
        $project_name = $_POST['project_name'];
        $sector = $_POST['sector'];
        $village = $_POST['village'];
        $address = $_POST['address'];
        $dom_no = $_POST['dom_no'];
        $caste_category = $_POST['caste_category'];
        $doj = $_POST['doj'];
        $state_award = $_POST['state_award'];
        $national_award = $_POST['national_award'];
        $form_id = $_POST['form_id'];

        $sql1 = "update aww_step1 set adhar_no='$filer_adhar',filer_name='$filer_name',moth_name='$moth_name',fath_name='$fath_name',marital='$marital',husb_name='$husb_name',filer_mob='$filer_mob',caste_cat='$caste_category',work_type='$vacancy_name',dob='$dob',doj='$doj',district='$district',project_name='$project_name',sector='$sector',village='$village',address='$address',dom_no='$dom_no',state_award='$state_award',national_award='$national_award', status='Step1' where form_id='$form_id'";

        if (mysqli_query($con, $sql1)) {
            $_SESSION['form_id'] = $form_id;
            echo "<script>
    Swal.fire({
        title: 'Step 1 Submitted Successfully',
        icon: 'success',
        timer: 5000
    }).then((result) => {
        if (result.isConfirmed) {
            window.open('aww_step2.php', '_self');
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
            window.open('report2.php', '_self');
        }
    });
</script>";
        }
    }
    ?>

</body>

</html>