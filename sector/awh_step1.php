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
                                        $form_id = $_SESSION['form_id'];
                                        $district = $_SESSION['district'];
                                        $project_name = $_SESSION['project_code'];
                                        $sector = $_SESSION['sector'];
                                        ?>
                                        <?php

                                        $sql = "SELECT * FROM awh_step1 where form_id='$form_id' and work_type='AWH'";
                                        $result = mysqli_query($con, $sql) or die("Error:databaase not conected :104");
                                        while ($row = mysqli_fetch_array($result)) {
                                        ?>
                                            <form method="POST" enctype="multipart/form-data">
                                                <div class="row mb-3">
                                                    <label class="col-sm-2 col-form-label">पद का नाम :</label>
                                                    <div class="col-sm-10">
                                                        <input type="text" name="vacancy_name" value="आंगनवाड़ी सहायिका"
                                                            readonly class="form-control" style="background-color:LightGray;" />
                                                    </div>
                                                </div>

                                                <div class="row mb-3">
                                                    <label class="col-sm-2 col-form-label">सहायिका का नाम : <span
                                                            style="color:red">*</span></label>
                                                    <div class="col-sm-10">
                                                        <input type="text" name="filer_name"
                                                            value="<?php echo $row['filer_name']; ?>" class="form-control" />
                                                    </div>
                                                </div>

                                                <div class="row mb-3">
                                                    <label class="col-sm-2 col-form-label">माता का नाम : <span
                                                            style="color:red">*</span></label>
                                                    <div class="col-sm-10">
                                                        <input type="text" name="moth_name" class="form-control"
                                                            placeholder="माता का नाम" value="<?php echo $row['moth_name']; ?>"
                                                            required />
                                                    </div>
                                                </div>

                                                <div class="row mb-3">
                                                    <label class="col-sm-2 col-form-label">पिता का नाम : <span
                                                            style="color:red">*</span></label>
                                                    <div class="col-sm-10">
                                                        <input type="text" name="fath_name" class="form-control"
                                                            placeholder="पिता का नाम" value="<?php echo $row['fath_name']; ?>"
                                                            required />
                                                    </div>
                                                </div>

                                                <div class="row mb-3">
                                                    <label class="col-sm-2 col-form-label">वैवाहिक प्रस्थिति : <span
                                                            style="color:red">*</span></label>
                                                    <div class="col-sm-10">
                                                        <select name="marital" id="marital-status" class="form-select" required
                                                            onchange="toggleHusbandName()">
                                                            <option value="" disabled <?= empty($row['marital']) ? 'selected' : ''; ?>>वैवाहिक प्रस्थिति चुनें</option>
                                                            <option value="विवाहित" <?= ($row['marital'] == 'विवाहित') ? 'selected' : ''; ?>>विवाहित</option>
                                                            <option value="अविवाहित" <?= ($row['marital'] == 'अविवाहित') ? 'selected' : ''; ?>>अविवाहित</option>
                                                            <option value="विधवा" <?= ($row['marital'] == 'विधवा') ? 'selected' : ''; ?>>विधवा</option>
                                                            <option value="तलाकशुदा" <?= ($row['marital'] == 'तलाकशुदा') ? 'selected' : ''; ?>>तलाकशुदा</option>
                                                        </select>
                                                    </div>
                                                </div>

                                                <div class="row mb-3">
                                                    <label class="col-sm-2 col-form-label">पति का नाम :</label>
                                                    <div class="col-sm-10">
                                                        <input type="text" name="husb_name" id="husband-name"
                                                            class="form-control" placeholder="पति का नाम"
                                                            value="<?= $row['husb_name']; ?>" />
                                                        <small style="color:red;">पति का नाम (सिर्फ विवाहित या विधवा होने की स्थिति
                                                            में)</small>
                                                    </div>
                                                </div>

                                                <script>
                                                    function toggleHusbandName() {
                                                        var maritalStatus = document.getElementById('marital-status').value;
                                                        var husbandNameInput = document.getElementById('husband-name');

                                                        if (maritalStatus === 'अविवाहित' || maritalStatus === 'तलाकशुदा') {
                                                            husbandNameInput.disabled = true;
                                                            husbandNameInput.value = ''; // Optional: clear the input
                                                        } else {
                                                            husbandNameInput.disabled = false;
                                                        }
                                                    }

                                                    // Run once on page load to set initial state
                                                    window.onload = toggleHusbandName;
                                                </script>


                                                <div class="row mb-3">
                                                    <label class="col-sm-2 col-form-label">जन्म तिथि : <span
                                                            style="color:red">*</span></label>
                                                    <div class="col-sm-4">
                                                        <?php
                                                        $dob = !empty($row['dob']) ? date("Y-m-d", strtotime($row['dob'])) : '';
                                                        ?>
                                                        <input type="date" id="dob" name="dob" class="form-control"
                                                            value="<?php echo $dob; ?>" required />
                                                    </div>
                                                    <label class="col-sm-2 col-form-label">आयु (01 जुलाई 2025 तक):</label>
                                                    <div class="col-sm-4">
                                                        <input type="text" id="calculated_age" name="age" class="form-control"
                                                            readonly />
                                                    </div>
                                                </div>

                                                <script>
                                                    function calculateAgeOnFixedDate(dobStr, fixedDateStr = '2025-07-01') { // <-- changed here
                                                        if (!dobStr) return '';

                                                        const dob = new Date(dobStr);
                                                        const fixedDate = new Date(fixedDateStr);

                                                        let age = fixedDate.getFullYear() - dob.getFullYear();
                                                        const m = fixedDate.getMonth() - dob.getMonth();

                                                        if (m < 0 || (m === 0 && fixedDate.getDate() < dob.getDate())) {
                                                            age--;
                                                        }

                                                        return age;
                                                    }

                                                    document.getElementById("dob").addEventListener("change", function() {
                                                        const dob = this.value;
                                                        const age = calculateAgeOnFixedDate(dob);
                                                        document.getElementById("calculated_age").value = age ? age + " वर्ष" : '';
                                                    });

                                                    // Trigger on page load if DOB exists
                                                    window.addEventListener('load', function() {
                                                        const dobField = document.getElementById("dob");
                                                        if (dobField.value) {
                                                            const age = calculateAgeOnFixedDate(dobField.value);
                                                            document.getElementById("calculated_age").value = age ? age + " वर्ष" : '';
                                                        }
                                                    });
                                                </script>


                                                <div class="row mb-3">
                                                    <label class="col-sm-2 col-form-label">योगदान तिथि : <span
                                                            style="color:red">*</span></label>
                                                    <div class="col-sm-4">
                                                        <?php
                                                        $doj = !empty($row['doj']) ? date("Y-m-d", strtotime($row['doj'])) : '';
                                                        ?>
                                                        <input type="date" id="doj" name="doj" class="form-control"
                                                            value="<?php echo $doj; ?>" required />
                                                    </div>
                                                    <label class="col-sm-2 col-form-label">सेवा अवधि (01 जुलाई 2025 तक):</label>
                                                    <div class="col-sm-4">
                                                        <input type="text" id="calculated_service" name="d_age"
                                                            class="form-control" readonly />
                                                    </div>
                                                </div>

                                                <script>
                                                    function calculateServiceDuration(startDateStr, fixedDateStr = '2025-07-01') { // <-- changed here
                                                        if (!startDateStr) return '';

                                                        const startDate = new Date(startDateStr);
                                                        const endDate = new Date(fixedDateStr);

                                                        let years = endDate.getFullYear() - startDate.getFullYear();
                                                        let months = endDate.getMonth() - startDate.getMonth();
                                                        let days = endDate.getDate() - startDate.getDate();

                                                        if (days < 0) {
                                                            months--;
                                                            days += new Date(endDate.getFullYear(), endDate.getMonth(), 0).getDate(); // previous month days
                                                        }

                                                        if (months < 0) {
                                                            years--;
                                                            months += 12;
                                                        }

                                                        return `${years} वर्ष ${months} माह`;
                                                    }

                                                    document.getElementById("doj").addEventListener("change", function() {
                                                        const doj = this.value;
                                                        const service = calculateServiceDuration(doj);
                                                        document.getElementById("calculated_service").value = service;
                                                    });

                                                    // Trigger on page load if DOJ exists
                                                    window.addEventListener('load', function() {
                                                        const dojField = document.getElementById("doj");
                                                        if (dojField.value) {
                                                            const service = calculateServiceDuration(dojField.value);
                                                            document.getElementById("calculated_service").value = service;
                                                        }
                                                    });
                                                </script>


                                                <div class="row mb-3">
                                                    <label class="col-sm-2 col-form-label">सहायिका का मोबाइल नंबर : <span
                                                            style="color:red">*</span></label>
                                                    <div class="col-sm-10">
                                                        <input type="text" name="filer_mob" class="form-control" required pattern="^[0-9]{10}$" minlength="10" maxlength="10" title="Mobile number must be exactly 10 digits with no spaces" value="<?php echo htmlspecialchars($row['filer_mob']); ?>" oninput="this.value = this.value.replace(/\D/g,'').slice(0,10)" />
                                                    </div>
                                                </div>

                                                <div class="row mb-3">
                                                    <label class="col-sm-2 col-form-label">सहायिका का आधार नंबर : <span
                                                            style="color:red">*</span></label>
                                                    <div class="col-sm-10">
                                                        <input type="text" name="filer_adhar" class="form-control" required pattern="^[0-9]{12}$" maxlength="12" minlength="12" title="Aadhaar number must be exactly 12 digits with no spaces" value="<?php echo htmlspecialchars($row['adhar_no']); ?>" oninput="this.value = this.value.replace(/\D/g,'').slice(0,12)" />
                                                    </div>
                                                </div>

                                                <div class="row mb-3">
                                                    <label class="col-sm-2 col-form-label">वर्तमान पता : <span
                                                            style="color:red">*</span></label>
                                                    <div class="col-sm-10">
                                                        <input type="text" name="address" class="form-control"
                                                            placeholder="अपना वर्तमान घर का पता लिखें" value="<?php echo $row['address']; ?>"
                                                            required />
                                                    </div>
                                                </div>

                                                <div class="row mb-3">
                                                    <label class="col-sm-2 col-form-label">स्थायी पता : <span
                                                            style="color:red">*</span></label>
                                                    <div class="col-sm-10">
                                                        <input type="text" name="perm_address" class="form-control"
                                                            placeholder="अपना स्थायी घर का पता लिखें" value="<?php echo $row['perm_address']; ?>"
                                                            required />
                                                    </div>
                                                </div>

                                                <div class="row mb-3">
                                                    <label class="col-sm-2 col-form-label">निवास प्रमाण पत्र संख्या :</label>
                                                    <div class="col-sm-10">
                                                        <input type="text" name="dom_no" class="form-control"
                                                            placeholder="निवास प्रमाण पत्र संख्या लिखिए"
                                                            value="<?php echo $row['dom_no']; ?>" />
                                                        <input type="hidden" name="form_id" class="form-control" value="<?php echo $row['form_id']; ?>" required />
                                                    </div>
                                                </div>
                                                <div class="row mb-3">
                                                    <label class="col-sm-2 col-form-label">आरक्षित वर्ग : <span
                                                            style="color:red">*</span></label>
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

                                                <div class="text-center">
                                                    <button type="submit" name="step1" class="btn btn-primary">सबमिट
                                                        करें</button>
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
        if (isset($_POST['step1'])) {
            $filer_name = $_POST['filer_name'];
            $moth_name = $_POST['moth_name'];
            $fath_name = $_POST['fath_name'];
            $husb_name = $_POST['husb_name'];
            $marital = $_POST['marital'];
            $dob = $_POST['dob'];
            $doj = $_POST['doj'];
            $age = $_POST['age'];
            $d_age = $_POST['d_age'];
            $filer_mob = $_POST['filer_mob'];

            $dob_date = new DateTime($dob);
            $doj_date = new DateTime($doj);

            // Calculate age difference in years
            $age_diff = $dob_date->diff($doj_date)->y;

            // ✅ Validation: DOJ must be between 18 and 60 years after DOB
            if ($age_diff < 18 || $age_diff > 60) {
                echo "<script>alert('योगदान तिथि जन्म तिथि से 18 से 60 वर्ष के बीच होनी चाहिए।'); window.history.back();</script>";
                exit();
            }
            $filer_adhar = $_POST['filer_adhar'];
            $address = $_POST['address'];
            $perm_address = $_POST['perm_address'];
            $dom_no = $_POST['dom_no'];

            $caste_category = $_POST['caste_category'];
            $form_id = $_POST['form_id'];

            date_default_timezone_set("Asia/Calcutta");
            $date = date('Y-m-d H:i:s');
            $user_ip = $_SERVER['REMOTE_ADDR'];

            $sql1 = "update awh_step1 set adhar_no='$filer_adhar',filer_name='$filer_name',moth_name='$moth_name',fath_name='$fath_name',marital='$marital',husb_name='$husb_name',filer_mob='$filer_mob',caste_cat='$caste_category',dob='$dob',doj='$doj',age='$age',d_age='$d_age',address='$address',perm_address='$perm_address',dom_no='$dom_no', status='Step1', updated_on= '$date' where form_id='$form_id'";

            $sql2 = "INSERT INTO awh_log ( id, form_id, action, fill_by, user_ip, date ) VALUES ( NULL, '$form_id', 'Step1 Submit', 'Supervisor', '$user_ip', '$date' )";

            if (mysqli_query($con, $sql1) && mysqli_query($con, $sql2)) {
                $_SESSION['form_id'] = $form_id;
                echo "<script>
    Swal.fire({
        title: 'Personal Details Submitted Successfully',
        icon: 'success',
        timer: 5000
    }).then((result) => {
        if (result.isConfirmed) {
            window.open('awh_step1_other.php', '_self');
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
            window.open('index.php', '_self');
        }
    });
</script>";
            }
        }
        ?>

</body>

</html>