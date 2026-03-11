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
                                    <h4 class="card-title">Fill Other Personal Details</h4>
                                    <a href="awh_step1.php"><i class="fa fa-arrow-circle-left" aria-hidden="true"></i>
                                        Click here for Step1 (Personal Details) [व्यक्तिगत विवरण चरण के लिए यहां क्लिक करें]</a><br>
                                        <hr>
                                    <h6 style="color: red;">
                                        Note -> समस्त आंगनवाड़ी कार्यकर्त्रियों एवं सहायिकाओं को उनकी आयु की पात्रता के
                                        अनुसार
                                        आयुष्मान भारत (Ayushman Bharat), प्रधानमंत्री जीवन ज्योति बीमा योजना (PMJJBY,
                                        18–50 वर्ष) तथा
                                        प्रधानमंत्री सुरक्षा बीमा योजना (PMSBY, 18-59 वर्ष) के अंतर्गत पंजीकरण कराने के
                                        बाद ही
                                        आवेदन पूर्ण रूप से जमा किया जा सकेगा।
                                    </h6>
                                    <hr>
                                    <?php
                                    // if (isset($_GET['form_id'])) {
                                    //     $_SESSION['form_id'] = $_GET['form_id'];
                                    // }
                                    $form_id = $_SESSION['form_id'];
                                    $district = $_SESSION['district'];
                                    $project_name = $_SESSION['project_code'];
                                    $sector = $_SESSION['sector'];

                                    $sql1 = "SELECT dob FROM awh_step1 WHERE form_id = '$form_id' LIMIT 1";
                                    $result1 = mysqli_query($con, $sql1) or die("Error: database not connected :101");
                                    if ($row1 = mysqli_fetch_assoc($result1)) {
                                        $dob = $row1['dob']; // e.g. "1985-06-15"
                                        if (!empty($dob)) {
                                            $dobObj = new DateTime($dob);
                                            $today = new DateTime(); // current date and time
                                            $age = $today->diff($dobObj)->y; // age in years
                                            $age;
                                        }
                                    }


                                    $sql = "SELECT * FROM awh_step1_other where form_id='$form_id'";
                                    $result = mysqli_query($con, $sql) or die("Error:databaase not conected :104");
                                    while ($row = mysqli_fetch_array($result)) {
                                        ?>

                                        <form method="POST" enctype="multipart/form-data">
                                            <div class="row mb-3">
                                                <label class="col-sm-2 col-form-label">
                                                    क्या आपके पास आयुष्मान कार्ड/ गोल्डन कार्ड अथवा समकक्ष लाभ वाला कोई अन्य कार्ड है? <span style="color:red">*</span>
                                                </label>
                                                <div class="col-sm-10">
                                                    <select name="ayushman" class="form-select" id="ayushmanSelect" required
                                                        onchange="toggleAyushmanNumber()">
                                                        <option value="" disabled <?php echo empty($row['ayush_no']) ? 'selected' : ''; ?>>चुनें</option>
                                                        <option value="Yes" <?php echo ($row['ayush_no'] != 'No' && $row['ayush_no'] != '') ? 'selected' : ''; ?>>Yes</option>
                                                        <option value="No" <?php echo ($row['ayush_no'] == 'No') ? 'selected' : ''; ?>>No</option>
                                                    </select>
                                                </div>
                                            </div>

                                            <div class="row mb-3" id="ayushmanNumberRow" style="display: none;">
                                                <label class="col-sm-2 col-form-label">आयुष्मान कार्ड/ गोल्डन कार्ड अथवा समकक्ष कार्ड संख्या : <span
                                                        style="color:red">*</span></label>
                                                <div class="col-sm-10">
                                                    <input type="text" name="ayush_no" id="ayush_no" class="form-control"
                                                        placeholder="कार्ड संख्या लिखिए"
                                                        value="<?php echo ($row['ayush_no'] != 'No') ? $row['ayush_no'] : ''; ?>" />
                                                </div>
                                            </div>

                                            <script>
                                                function toggleAyushmanNumber() {
                                                    var ayushmanValue = document.getElementById('ayushmanSelect').value;
                                                    var numberRow = document.getElementById('ayushmanNumberRow');
                                                    var input = document.getElementById('ayush_no');

                                                    if (ayushmanValue === 'Yes') {
                                                        numberRow.style.display = 'flex';
                                                        input.setAttribute('required', 'required'); // ✅ required if Yes
                                                    } else if (ayushmanValue === 'No') {
                                                        alert("कृपया पहले आयुष्मान कार्ड/ गोल्डन कार्ड अथवा समकक्ष कार्ड बनवाएं फिर फार्म भरें");
                                                        document.getElementById('ayushmanSelect').value = ""; // reset selection
                                                        numberRow.style.display = 'none';
                                                        input.removeAttribute('required');
                                                        input.value = '';
                                                    } else {
                                                        numberRow.style.display = 'none';
                                                        input.removeAttribute('required');
                                                        input.value = '';
                                                    }
                                                }

                                                // Run on page load (for edit mode)
                                                document.addEventListener("DOMContentLoaded", toggleAyushmanNumber);
                                            </script>

                                            <div class="row mb-3">
                                                <label class="col-sm-2 col-form-label">
                                                    क्या आपने (PMJJBY) प्रधानमंत्री जीवन ज्योति बीमा योजना [Premium
                                                    436/- (18-50 वर्ष)]
                                                    में पंजीकृत किया है?
                                                    <span style="color:red">*</span>
                                                </label>
                                                <div class="col-sm-10">
                                                    <select name="pmjjby" id="pmjjbySelect" class="form-select" required>
                                                        <option value="" disabled <?php echo empty($row['pmjjby']) ? 'selected' : ''; ?>>चुनें</option>
                                                        <option value="Yes" <?php echo ($row['pmjjby'] == 'Yes') ? 'selected' : ''; ?>>Yes</option>
                                                        <option value="No" <?php echo ($row['pmjjby'] == 'No') ? 'selected' : ''; ?>>No</option>
                                                    </select>
                                                </div>
                                            </div>
                                            <!-- Hidden extra fields (only for Yes) -->
                                            <div id="pmjjbyExtraFields" style="display: none;">
                                                <div class="row mb-3">
                                                    <label class="col-sm-2 col-form-label">PMJJBY पंजीकरण तिथि <span
                                                            style="color:red">*</span></label>
                                                    <div class="col-sm-10">
                                                        <input type="date" name="pmjjby_reg_date" class="form-control"
                                                            value="<?php echo !empty($row['pmjjby_reg_date']) ? htmlspecialchars($row['pmjjby_reg_date']) : ''; ?>">
                                                    </div>
                                                </div>

                                                <div class="row mb-3">
                                                    <label class="col-sm-2 col-form-label">Bank Account Number <span
                                                            style="color:red">*</span></label>
                                                    <div class="col-sm-10">
                                                        <input type="text" name="pmjjby_bank_account" class="form-control"
                                                            value="<?php echo !empty($row['pmjjby_bank_account']) ? htmlspecialchars($row['pmjjby_bank_account']) : ''; ?>">
                                                    </div>
                                                </div>

                                                <div class="row mb-3">
                                                    <label class="col-sm-2 col-form-label">Bank Name <span
                                                            style="color:red">*</span></label>
                                                    <div class="col-sm-10">
                                                        <input type="text" name="pmjjby_bank_name" class="form-control"
                                                            value="<?php echo !empty($row['pmjjby_bank_name']) ? htmlspecialchars($row['pmjjby_bank_name']) : ''; ?>">
                                                    </div>
                                                </div>
                                            </div>

                                            <script>
                                                document.addEventListener("DOMContentLoaded", function () {
                                                    const select = document.getElementById("pmjjbySelect");
                                                    const extraFields = document.getElementById("pmjjbyExtraFields");
                                                    const age = <?php echo (int) $age; ?>; // PHP age passed to JS

                                                    function toggleFields() {
                                                        if (select.value === "Yes") {
                                                            // ✅ Always show fields if Yes
                                                            extraFields.style.display = "block";
                                                            extraFields.querySelectorAll("input").forEach(input => input.required = true);
                                                        }
                                                        else if (select.value === "No") {
                                                            if (age > 18 && age < 50) {
                                                                // ✅ Show alert only for age within range
                                                                alert("कृपया पहले अपना बीमा कराएं फिर फार्म भरें");
                                                                select.value = "";
                                                            }
                                                            extraFields.style.display = "none";
                                                            extraFields.querySelectorAll("input").forEach(input => input.required = false);
                                                        }
                                                        else {
                                                            extraFields.style.display = "none";
                                                            extraFields.querySelectorAll("input").forEach(input => input.required = false);
                                                        }
                                                    }

                                                    // Run on page load
                                                    toggleFields();

                                                    // Run on change
                                                    select.addEventListener("change", toggleFields);
                                                });
                                            </script>


                                            <div class="row mb-3">
                                                <label class="col-sm-2 col-form-label">
                                                    क्या आपने (PMSBY) प्रधानमंत्री सुरक्षा बीमा योजना [Premium 20/- (18-59 वर्ष)] में
                                                    पंजीकृत किया है?
                                                    <span style="color:red">*</span>
                                                </label>
                                                <div class="col-sm-10">
                                                    <select name="pmsby" id="pmsbySelect" class="form-select" required>
                                                        <option value="" disabled <?php echo empty($row['pmsby']) ? 'selected' : ''; ?>>चुनें</option>
                                                        <option value="Yes" <?php echo ($row['pmsby'] == 'Yes') ? 'selected' : ''; ?>>Yes</option>
                                                        <option value="No" <?php echo ($row['pmsby'] == 'No') ? 'selected' : ''; ?>>No</option>
                                                    </select>
                                                </div>
                                            </div>

                                            <!-- Hidden extra fields (only for Yes) -->
                                            <div id="pmsbyExtraFields" style="display: none;">
                                                <div class="row mb-3">
                                                    <label class="col-sm-2 col-form-label">PMSBY पंजीकरण तिथि <span
                                                            style="color:red">*</span></label>
                                                    <div class="col-sm-10">
                                                        <input type="date" name="pmsby_reg_date" class="form-control"
                                                            value="<?php echo !empty($row['pmsby_reg_date']) ? htmlspecialchars($row['pmsby_reg_date']) : ''; ?>">
                                                            <input type="hidden" name="form_id" value="<?php echo $form_id; ?>">
                                                    </div>
                                                </div>

                                                <div class="row mb-3">
                                                    <label class="col-sm-2 col-form-label">Bank Account Number <span
                                                            style="color:red">*</span></label>
                                                    <div class="col-sm-10">
                                                        <input type="text" name="pmsby_bank_account" class="form-control"
                                                            value="<?php echo !empty($row['pmsby_bank_account']) ? htmlspecialchars($row['pmsby_bank_account']) : ''; ?>">
                                                    </div>
                                                </div>

                                                <div class="row mb-3">
                                                    <label class="col-sm-2 col-form-label">Bank Name <span
                                                            style="color:red">*</span></label>
                                                    <div class="col-sm-10">
                                                        <input type="text" name="pmsby_bank_name" class="form-control"
                                                            value="<?php echo !empty($row['pmsby_bank_name']) ? htmlspecialchars($row['pmsby_bank_name']) : ''; ?>">
                                                    </div>
                                                </div>
                                            </div>

                                            <script>
                                                document.addEventListener("DOMContentLoaded", function () {
                                                    const pmsbySelect = document.getElementById("pmsbySelect");
                                                    const pmsbyExtraFields = document.getElementById("pmsbyExtraFields");
                                                    const age = <?php echo (int) $age; ?>; // PHP age passed to JS

                                                    function togglePmsbyFields() {
                                                        if (pmsbySelect.value === "Yes") {
                                                            // ✅ Always show fields if Yes
                                                            pmsbyExtraFields.style.display = "block";
                                                            pmsbyExtraFields.querySelectorAll("input").forEach(input => input.required = true);
                                                        }
                                                        else if (pmsbySelect.value === "No") {
                                                            if (age > 18 && age < 59) {
                                                                // ✅ Show alert only for age within PMSBY range
                                                                alert("कृपया पहले अपना बीमा कराएं फिर फार्म भरें");
                                                                pmsbySelect.value = "";
                                                            }
                                                            pmsbyExtraFields.style.display = "none";
                                                            pmsbyExtraFields.querySelectorAll("input").forEach(input => input.required = false);
                                                        }
                                                        else {
                                                            pmsbyExtraFields.style.display = "none";
                                                            pmsbyExtraFields.querySelectorAll("input").forEach(input => input.required = false);
                                                        }
                                                    }

                                                    // Run on page load
                                                    togglePmsbyFields();

                                                    // Run on change
                                                    pmsbySelect.addEventListener("change", togglePmsbyFields);
                                                });
                                            </script>

                                            <div class="row mb-3">
                                                <label class="col-sm-2 col-form-label">
                                                    क्या आप दिव्यांग श्रेणी में आते हैं ? <span style="color:red">*</span>
                                                </label>
                                                <div class="col-sm-10">
                                                    <select name="divyang" class="form-select" id="divyangSelect" required
                                                        onchange="toggleDivyangCategory()">
                                                        <option value="" disabled <?php echo empty($row['divyang']) ? 'selected' : ''; ?>>चुनें</option>
                                                        <option value="Yes" <?php echo ($row['divyang'] != 'No' && $row['divyang'] != '') ? 'selected' : ''; ?>>Yes</option>
                                                        <option value="No" <?php echo ($row['divyang'] == 'No') ? 'selected' : ''; ?>>No</option>
                                                    </select>
                                                </div>
                                            </div>

                                            <div class="row mb-3" id="divyangCategoryRow" style="display: none;">
                                                <label class="col-sm-2 col-form-label">
                                                    दिव्यांग श्रेणी चुनें
                                                </label>
                                                <div class="col-sm-10">
                                                    <select name="divyang_ment" class="form-select">
                                                        <option value="" selected disabled>Choose Divyang category/दिव्यांग
                                                            श्रेणी चुनें</option>
                                                        <option value="PB" <?php echo ($row['divyang'] == 'PB') ? 'selected' : ''; ?>>P.B./पी0बी0</option>
                                                        <option value="PD" <?php echo ($row['divyang'] == 'PD') ? 'selected' : ''; ?>>P.D./पी0डी0</option>
                                                        <option value="OA" <?php echo ($row['divyang'] == 'OA') ? 'selected' : ''; ?>>O.A./ओ0ए0</option>
                                                        <option value="OL" <?php echo ($row['divyang'] == 'OL') ? 'selected' : ''; ?>>O.L./ओ0एल0</option>
                                                        <option value="BL" <?php echo ($row['divyang'] == 'BL') ? 'selected' : ''; ?>>B.L./बी0एल0</option>
                                                        <option value="Bahu-Divyang" <?php echo ($row['divyang'] == 'Bahu-Divyang') ? 'selected' : ''; ?>>बहु
                                                            दिव्यांगता (आंशिक बधिर, आंशिक दृष्टिहीनता, थैलीसीमिया,
                                                            हीमोफिलिया)</option>
                                                    </select>
                                                </div>
                                            </div>

                                            <script>
                                                function toggleDivyangCategory() {
                                                    var divyangValue = document.getElementById('divyangSelect').value;
                                                    var categoryRow = document.getElementById('divyangCategoryRow');
                                                    categoryRow.style.display = (divyangValue === 'Yes') ? 'flex' : 'none';
                                                }

                                                // Auto-show on page load if already selected "Yes"
                                                window.onload = toggleDivyangCategory;
                                            </script>
                                            <div class="row mb-3">
                                                <label class="col-sm-2 col-form-label">क्या आप स्वतंत्रता संग्राम सेनानी
                                                    आश्रित हैं? <span style="color:red">*</span></label>
                                                <div class="col-sm-10">
                                                    <select name="senani" class="form-select" required>
                                                        <option value="" disabled <?php echo empty($row['senani']) ? 'selected' : ''; ?>>चुनें</option>
                                                        <option value="Yes" <?php echo ($row['senani'] == 'Yes') ? 'selected' : ''; ?>>Yes</option>
                                                        <option value="No" <?php echo ($row['senani'] == 'No') ? 'selected' : ''; ?>>No</option>
                                                    </select>

                                                </div>
                                            </div>
                                            <div class="row mb-3">
                                                <label class="col-sm-2 col-form-label">क्या आप उत्तराखंड राज्य आंदोलनकारी
                                                    हैं? <span style="color:red">*</span></label>
                                                <div class="col-sm-10">
                                                    <select name="andolan" class="form-select" required>
                                                        <option value="" disabled <?php echo empty($row['andolan']) ? 'selected' : ''; ?>>चुनें</option>
                                                        <option value="Yes" <?php echo ($row['andolan'] == 'Yes') ? 'selected' : ''; ?>>Yes</option>
                                                        <option value="No" <?php echo ($row['andolan'] == 'No') ? 'selected' : ''; ?>>No</option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="row mb-3">
                                                <label class="col-sm-2 col-form-label">क्या आपको राज्य आंगनवाड़ी
                                                    कार्यकर्त्री पुरस्कार
                                                    प्राप्त है ? <span style="color:red">*</span></label>
                                                <div class="col-sm-10">
                                                    <select name="state_award" class="form-select" required>
                                                        <option value="" disabled <?php echo empty($row['state_award']) ? 'selected' : ''; ?>>चुनें</option>
                                                        <option value="Yes" <?php echo ($row['state_award'] == 'Yes') ? 'selected' : ''; ?>>Yes</option>
                                                        <option value="No" <?php echo ($row['state_award'] == 'No') ? 'selected' : ''; ?>>No</option>
                                                    </select>

                                                </div>
                                            </div>
                                            <div class="row mb-3">
                                                <label class="col-sm-2 col-form-label">क्या आपको राष्ट्रीय आंगनवाड़ी
                                                    कार्यकर्त्री
                                                    पुरस्कार प्राप्त है ? <span style="color:red">*</span></label>
                                                <div class="col-sm-10">
                                                    <select name="national_award" class="form-select" required>
                                                        <option value="" disabled <?php echo empty($row['national_award']) ? 'selected' : ''; ?>>चुनें</option>
                                                        <option value="Yes" <?php echo ($row['national_award'] == 'Yes') ? 'selected' : ''; ?>>Yes</option>
                                                        <option value="No" <?php echo ($row['national_award'] == 'No') ? 'selected' : ''; ?>>No</option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="row mb-3">
                                                <label class="col-sm-2 col-form-label">क्या आपने समाज शास्त्र अथवा समाज
                                                    कार्य अथवा गृह विज्ञान में स्नातक उपाधि प्राप्त की है ? <span
                                                        style="color:red">*</span></label>
                                                <div class="col-sm-10">
                                                    <select name="sociology" class="form-select" required>
                                                        <option value="" disabled <?php echo empty($row['sociology']) ? 'selected' : ''; ?>>चुनें</option>
                                                        <option value="Yes" <?php echo ($row['sociology'] == 'Yes') ? 'selected' : ''; ?>>Yes</option>
                                                        <option value="No" <?php echo ($row['sociology'] == 'No') ? 'selected' : ''; ?>>No</option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="row mb-3" style="display: none;">
                                                <label class="col-sm-2 col-form-label">क्या आप आर्थिक रूप से कमज़ोर आयवर्ग
                                                    (EWS) से सम्बंधित है ? <span style="color:red">*</span></label>
                                                <div class="col-sm-10">
                                                    <select name="ews" class="form-select">
                                                        <option value="" disabled <?php echo empty($row['ews']) ? 'selected' : ''; ?>>चुनें</option>
                                                        <option value="Yes" <?php echo ($row['ews'] == 'Yes') ? 'selected' : ''; ?>>Yes</option>
                                                        <option value="No" <?php echo ($row['ews'] == 'No') ? 'selected' : ''; ?>>No</option>
                                                    </select>
                                                </div>
                                            </div>



                                            <div class="text-center">
                                                <button type="submit" name="step1_other" class="btn btn-primary">सबमिट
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
            <?php
    if (isset($_POST['step1_other'])) {


        $ayushman = $_POST['ayushman'] ?? '';
        $ayush_no = $_POST['ayush_no'] ?? '';

        if ($ayushman === 'Yes') {
            if (empty($ayush_no)) {
                $ayush_no = '';
            }
        } else {
            $ayush_no = 'No';
        }
        $ews = $_POST['ews'];
        $sociology = $_POST['sociology'];
        $state_award = $_POST['state_award'];
        $national_award = $_POST['national_award'];
        $form_id = $_POST['form_id'];
        $pmsby = $_POST['pmsby'];
        $pmjjby = $_POST['pmjjby'];
        if ($pmjjby === 'Yes') {
            $pmjjby_reg_date = $_POST['pmjjby_reg_date'] ?? '';
            $pmjjby_bank_account = $_POST['pmjjby_bank_account'] ?? '';
            $pmjjby_bank_name = $_POST['pmjjby_bank_name'] ?? '';
        } else {
            $pmjjby_reg_date = '0000-00-00';
            $pmjjby_bank_account = '';
            $pmjjby_bank_name = '';
        }
        
        if ($pmsby === 'Yes') {
            $pmsby_reg_date = $_POST['pmsby_reg_date'] ?? '';
            $pmsby_bank_account = $_POST['pmsby_bank_account'] ?? '';
            $pmsby_bank_name = $_POST['pmsby_bank_name'] ?? '';
        } else {
            $pmsby_reg_date = '0000-00-00';
            $pmsby_bank_account = '';
            $pmsby_bank_name = '';
        }

        
        $senani = $_POST['senani'];
        $andolan = $_POST['andolan'];
        $divyang1 = $_POST['divyang'];
        $divyang_ment = $_POST['divyang_ment'];
        if ($divyang1 == 'Yes') {
            $divyang = $divyang_ment;
        } else {
            $divyang = 'No';
        }

        date_default_timezone_set("Asia/Calcutta");
        $date = date('Y-m-d H:i:s');
        $user_ip = $_SERVER['REMOTE_ADDR'];
        $sql1 = "update awh_step1_other set ayush_no='$ayush_no',pmjjby='$pmjjby', pmjjby_reg_date='$pmjjby_reg_date', pmjjby_bank_account='$pmjjby_bank_account', pmjjby_bank_name='$pmjjby_bank_name', pmsby='$pmsby',pmsby_reg_date='$pmsby_reg_date', pmsby_bank_account='$pmsby_bank_account', pmsby_bank_name='$pmsby_bank_name',divyang='$divyang', senani='$senani', andolan='$andolan',state_award='$state_award',national_award='$national_award', sociology='$sociology', ews='$ews', status='Step1_other', updated_on= '$date' where form_id='$form_id'";

        $sql2 = "INSERT INTO awh_log ( id, form_id, action, fill_by, user_ip, date ) VALUES(NULL, '$form_id', 'Step1_other Submit', 'Supervisor', '$user_ip', '$date')";

        if (mysqli_query($con, $sql1) && mysqli_query($con, $sql2)) {
            $_SESSION['form_id'] = $form_id;
            echo "<script>
    Swal.fire({
        title: 'Other Personal Details Submitted Successfully',
        icon: 'success',
        timer: 5000
    }).then((result) => {
        if (result.isConfirmed) {
            window.open('awh_step2.php', '_self');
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
    

</body>

</html>