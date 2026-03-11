<!doctype html>
<html lang="en">


<?php require 'head.php'; ?>
<script>
    function updateGenderFields() {
        const numChildren = document.querySelector('input[name="child_born"]').value;
        const genderFields = document.getElementById('genderFields');

        genderFields.innerHTML = '';

        for (let i = 1; i <= numChildren; i++) {
            genderFields.innerHTML += `
                    <select name="gender_${i}" class="form-control mt-2" required>
                        <option value="" selected disabled>${i} बच्चे का लिंग चुनें</option>
                        <option value="male">Male</option>
                        <option value="female">Female</option>
                    </select>`;
        }
    }
</script>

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
                                                <i class="ri-user-follow-fill"></i>
                                            </span>
                                        </div>
                                        <div class="flex-grow-1 overflow-hidden ms-4">
                                            <h3 class="fs-4 flex-grow-1 mb-3">आंगनवाड़ी कार्यकर्ता/सहायिका/मिनी
                                                कार्यकर्ता</h3>
                                        </div>
                                    </div>
                                    <?php
                                    $district = $_SESSION['district'];
                                    $db_name = $_SESSION['db_use'];
                                    $sdname = $_SESSION['sdname'];
                                    $sector = $_SESSION['sector'];
                                    ?>
                                    <?php


                                    if (isset($_GET['edit_maha_ben'])) {
                                        $edi_id = $_GET['edit_maha_ben'];
                                        $r = 1;

                                        $sqler = "SELECT * FROM maha_ben_2024 where id='$edi_id'";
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
                                            ?><br><br><br>
                                            <div class="row">
                                                <div class="col-md-2"></div>
                                                <div class="col-md-8">
                                                    <form Method="POST" action="form_posting.php">

                                                        <div class="mb-3 row">
                                                            <div class="col-md-6 mb-3">
                                                                <label>वित्तीय वर्ष</label>
                                                                <select name="fin_year" class="form-select" required="">
                                                                    <option value="" selected disabled>--वित्तीय वर्ष चुनें--
                                                                    </option>

                                                                    <?php
                                                                    $selectedYear = $rower['fin_year'] ?? '';
                                                                    $years = ["2024-2025", "2025-2026", "2026-2027"];

                                                                    if ($selectedYear) {
                                                                        echo "<option value='$selectedYear' selected>$selectedYear</option>";
                                                                    }

                                                                    foreach ($years as $year) {
                                                                        if ($year !== $selectedYear) {
                                                                            echo "<option value='$year'>$year</option>";
                                                                        }
                                                                    }
                                                                    ?>
                                                                </select>
                                                            </div>

                                                            <div class="col-md-6">
                                                                <label>लाभार्थी का नाम</label>
                                                                <input type="text" class="form-control" name="name"
                                                                    value="<?php echo $rower['name']; ?>"
                                                                    placeholder="यहाँ नाम दर्ज करें" required />
                                                                <input type="hidden" name="ben_id"
                                                                    value="<?php echo $rower['id']; ?>">
                                                            </div>

                                                            <div class="col-md-6">
                                                                <label>जन्म तिथि</label>
                                                                <?php
                                                                $max_date = (new DateTime('-18 years'))->format('Y-m-d');
                                                                $min_date = (new DateTime('-60 years'))->format('Y-m-d');
                                                                ?>

                                                                <input type="date" class="form-control"
                                                                    value="<?php echo $rower['dob']; ?>" name="dob" id="dob"
                                                                    max="<?= $max_date; ?>" min="<?= $min_date; ?>"
                                                                    placeholder="जन्म तिथि दर्ज करें" required />
                                                                <span id="dobError" style="color: red;"></span>

                                                                <script>
                                                                    // Function to validate date of birth
                                                                    function validateDOB() {
                                                                        var dobInput = document.getElementById('dob').value;
                                                                        var dob = new Date(dobInput);
                                                                        var today = new Date();
                                                                        var age = today.getFullYear() - dob.getFullYear();
                                                                        var monthDiff = today.getMonth() - dob.getMonth();
                                                                        if (monthDiff < 0 || (monthDiff === 0 && today.getDate() < dob.getDate())) {
                                                                            age--;
                                                                        }
                                                                        if (age < 18) {
                                                                            document.getElementById('dobError').innerHTML = 'Beneficiary must be 18 years old.';
                                                                            return false;
                                                                        } else {
                                                                            document.getElementById('dobError').innerHTML = '';
                                                                            return true;
                                                                        }
                                                                    }

                                                                    // Attach event listener to the date of birth input field
                                                                    document.getElementById('dob').addEventListener('change', validateDOB);
                                                                </script>
                                                            </div>
                                                            <div class="col-md-6">
                                                                <label>किट वितरण तिथि</label>
                                                                <?php $date = date('Y-m-d'); ?>
                                                                <input type="date" class="form-control"
                                                                    value="<?php echo $rower['kit_date']; ?>"
                                                                    max="<?= $date; ?>" min="2024-04-01" name="kit_date"
                                                                    required />
                                                            </div>
                                                        </div>
                                                        <div class="mb-3 row">
                                                            <div class="col-md-6">
                                                                <label>जाति वर्ग</label>
                                                                <select name="caste_category" class="form-control" required="">
                                                                    <option value="" disabled="">--जाति वर्ग चुनें--</option>
                                                                    <option value="GEN" <?php if ($rower['caste_category'] == 'GEN') { ?> selected="" <?php } ?>>जनरल</option>
                                                                    <option value="SC" <?php if ($rower['caste_category'] == 'SC') { ?> selected="" <?php } ?>>अनुसूचित जाति</option>
                                                                    <option value="ST" <?php if ($rower['caste_category'] == 'ST') { ?> selected="" <?php } ?>>अनुसूचित जनजाति</option>
                                                                    <option value="OBC" <?php if ($rower['caste_category'] == 'OBC') { ?> selected="" <?php } ?>>अन्य पिछड़ा वर्ग</option>
                                                                    <option value="Other" <?php if ($rower['caste_category'] == 'Other') { ?> selected=""
                                                                        <?php } ?>>अन्य</option>
                                                                </select>
                                                            </div>
                                                            <div class="col-md-6">
                                                                <label>लिंग</label>
                                                                <input type="text" class="form-control"
                                                                    style="background-color:#f8eeee;" name="gender"
                                                                    value="Female" required />
                                                            </div>
                                                        </div>
                                                        <div class="mb-3 row">
                                                            <div class="col-md-6">
                                                                <label>लाभार्थी का मोबाइल नंबर</label>
                                                                <input type="text" class="form-control"
                                                                    value="<?php echo $rower['ben_mob']; ?>" name="ben_mob"
                                                                    pattern="\d{10}"
                                                                    placeholder="10 अंकों का मोबाइल नंबर दर्ज करें" required />
                                                            </div>
                                                            <div class="col-md-6">
                                                                <label>लाभार्थी का आधार नंबर</label>
                                                                <input type="text" class="form-control"
                                                                    value="<?php echo $rower['adhar_num']; ?>" name="adhar_num"
                                                                    pattern="\d{12}"
                                                                    placeholder="12 अंकों का आधार नंबर दर्ज करें" required />
                                                            </div>
                                                        </div>
                                                        <div class="mb-3 row">
                                                            <div class="col-md-6">
                                                                <?php
                                                                $dte = date('Y-m-d');
                                                                ?>

                                                                <label>डिलीवरी तिथि</label>
                                                                <input type="date" class="form-control"
                                                                    value="<?php echo $rower['del_date']; ?>" name="del_date"
                                                                    placeholder="Enter DOB" max="<?= $dte ?>" required />
                                                            </div>
                                                            <div class="col-md-6">
                                                                <label>डिलीवरी संख्या</label><br>
                                                                <select name="del_no" class="form-control" required="">
                                                                    <option value="" disabled="">--डिलीवरी नंबर चुनें--</option>
                                                                    <option value="First" <?php if ($rower['del_no'] == 'First') { ?> selected="" <?php } ?>>प्रथम</option>
                                                                    <option value="Second" <?php if ($rower['del_no'] == 'Second') { ?> selected="" <?php } ?>>द्वितीय</option>
                                                                </select>
                                                            </div>
                                                        </div>

                                                        <div class="mb-3 row">
                                                            <div class="col-md-6 mb-3">
                                                                <label for="child_born">जन्मे बच्चों की संख्या:</label>
                                                                <input type="number" id="child_born" class="form-control"
                                                                    name="child_born" value="<?php echo $rower['child_born']; ?>"
                                                                    min="1" max="3" required>
                                                            </div>

                                                            <?php
// Example data when editing
// $rower['child_born'] = 2;
// $rower['child_gender'] = 'female,male'; // stored as comma-separated string

$child_born = (int)($rower['child_born'] ?? 0);
$child_gender_csv = $rower['child_gender'] ?? '';
$gender_values = explode(',', $child_gender_csv); // Convert to array for JS
?>

<div class="col-md-6 mb-3">
    <div id="child_gender_section"></div>

    <script>
    let currentGenders = []; // Keeps user input between changes

    function generateGenderFields(numChild) {
        const section = document.getElementById('child_gender_section');

        // Save current selections before clearing
        for (let i = 1; i <= currentGenders.length; i++) {
            const selected = document.querySelector(`input[name="gender_${i}"]:checked`);
            currentGenders[i - 1] = selected ? selected.value : currentGenders[i - 1] || '';
        }

        section.innerHTML = ''; // Clear old fields

        for (let i = 1; i <= numChild; i++) {
            const gender = currentGenders[i - 1] || ''; // Keep previous value if available

            const childDiv = document.createElement('div');
            childDiv.className = 'child-gender mb-2';

            const childLabel = document.createElement('label');
            childLabel.textContent = "Gender for Child " + i + ":";

            const maleId = `child_${i}_male`;
            const femaleId = `child_${i}_female`;

            const maleInput = document.createElement('input');
            maleInput.type = 'radio';
            maleInput.id = maleId;
            maleInput.name = `gender_${i}`;
            maleInput.value = 'male';
            maleInput.required = true;
            if (gender === 'male') maleInput.checked = true;

            const maleLabel = document.createElement('label');
            maleLabel.setAttribute('for', maleId);
            maleLabel.textContent = ' Male ';

            const femaleInput = document.createElement('input');
            femaleInput.type = 'radio';
            femaleInput.id = femaleId;
            femaleInput.name = `gender_${i}`;
            femaleInput.value = 'female';
            femaleInput.required = true;
            if (gender === 'female') femaleInput.checked = true;

            const femaleLabel = document.createElement('label');
            femaleLabel.setAttribute('for', femaleId);
            femaleLabel.textContent = ' Female ';

            childDiv.appendChild(childLabel);
            childDiv.appendChild(maleInput);
            childDiv.appendChild(maleLabel);
            childDiv.appendChild(femaleInput);
            childDiv.appendChild(femaleLabel);

            section.appendChild(childDiv);
        }

        // Trim array if child count is reduced
        currentGenders.length = numChild;
    }

    // On input change
    document.getElementById('child_born').addEventListener('input', function () {
        const count = parseInt(this.value);
        if (!isNaN(count) && count >= 1 && count <= 3) {
            generateGenderFields(count);
        }
    });

    // On page load (for update mode)
    window.addEventListener('load', function () {
        const existingGenders = <?= json_encode($gender_values) ?>;
        const existingChildCount = <?= (int)$child_born ?>;

        if (existingChildCount > 0) {
            currentGenders = existingGenders; // Prefill from DB
            generateGenderFields(existingChildCount);
        }
    });
</script>

</div>
                                                        </div>
                                                        


                                                        <div class="mb-3 row">
                                                            <div class="col-md-6">
                                                                <label>आंगनवाड़ी केंद्र</label>
                                                                <select name="awc_code" class="form-control" required="">
                                                                    <option disabled="true" value="">----आंगनवाड़ी केंद्र
                                                                        चुनें(कोड)----
                                                                    </option>
                                                                    <option selected value="<?php echo $rower['awc_code']; ?>">
                                                                        <?php echo $rower['awc_name'] . "(" . $rower['awc_code'] . ")"; ?>
                                                                    </option>
                                                                    <?php
                                                                    $rt = 1;
                                                                    $db_name = $_SESSION['sdname'];
                                                                    $sector = $_SESSION['sector'];
                                                                    $sqlerl = "SELECT * FROM $db_name where sector='$sector'";
                                                                    $resulterl = mysqli_query($con, $sqlerl) or die("Error:databaase not conected 123");
                                                                    while ($rowerl = mysqli_fetch_array($resulterl)) {
                                                                        ?>
                                                                        <option value="<?= $rowerl['awc_code'] ?>" <?php if ($rowerl['awc'] == 'awc_code') { ?> selected="" <?php } ?>>
                                                                            <?= $rowerl['awc'] . '(' . $rowerl['awc_code'] . ')' ?>
                                                                        </option>
                                                                    <?php } ?>
                                                                </select>
                                                            </div>
                                                            <div class="col-md-6">
                                                                <label>पता</label>
                                                                <textarea name="address" class="form-control"
                                                                    required=""><?php echo $rower['address']; ?></textarea>
                                                            </div>
                                                        </div>
                                                        <div class="mb-0">
                                                            <div>
                                                                <center>
                                                                    <!-- <label><input type="checkbox" name="">सभी जानकारी सही ढंग से दर्ज की गई है</label> -->
                                                                    <br>
                                                                    <button type="submit" name="ben_update_women"
                                                                        class="btn btn-primary waves-effect waves-light me-1">
                                                                        लाभार्थी पंजीकरण अपडेट करें
                                                                    </button>
                                                                </center>
                                                            </div>
                                                        </div>
                                                    </form>
                                                </div><?php }
                                    } ?>
                                        <div class="col-md-2"></div>
                                    </div>
                                </div>
                            </div>
                        </div>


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