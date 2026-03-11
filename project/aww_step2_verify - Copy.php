<!doctype html>
<html lang="en">
<?php require 'head.php'; ?>
<style>
    table th.tada {
        min-width: 125px;
    }

    .blink {
        color: #dc3545;
        font-weight: bold;
        animation: blinker 1s linear infinite;
    }

    @keyframes blinker {
        50% {
            opacity: 0;
        }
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

        <!-- Start right Content here -->
        <div class="main-content">
            <div class="page-content">
                <div class="container-fluid">
                    <div class="row">
                        <div class="col-12">
                            <div class="card">
                                <div class="card-body">
                                    <h4 class="card-title mb-4">2. Verify Educational Details</h4>
                                    <a href="aww_step1.php"><i class="fa fa-arrow-circle-left" aria-hidden="true"></i>
                                        Click here for Step1 (Personal Details) [व्यक्तिगत विवरण चरण के लिए यहां क्लिक
                                        करें ]</a><br>

                                    <hr>
                                    <?php
                                    $form_id = $_SESSION['form_id'];
                                    $f = 1;
                                    $sql = "SELECT * FROM aww_step2 where form_id='$form_id'";
                                    $result = mysqli_query($con, $sql) or die("Error:databaase not conected :104");
                                    while ($row = mysqli_fetch_array($result)) {

                                        $sql3 = "SELECT * FROM aww_step3 where form_id='$form_id'";
                                        $result3 = mysqli_query($con, $sql3) or die("Error:databaase not conected :104");
                                        while ($row3 = mysqli_fetch_array($result3)) {

                                            $sql_verify = "SELECT * FROM aww_doc_verify where form_id='$form_id'";
                                            $result_verify = mysqli_query($con, $sql_verify) or die("Error:databaase not conected :104");
                                            while ($row_verify = mysqli_fetch_array($result_verify)) {

                                    ?>

                                                <div class="table-responsive mt-2 border border-dark py-3">
                                                    <div class="table-scroll">
                                                        <div class="table-responsive">
                                                            <table class="table table-striped table-bordered dt-responsive nowrap"
                                                                style="border-collapse: collapse; border-spacing: 0; width: 100%;">
                                                                <thead>
                                                                    <tr>
                                                                        <th>क्रमांक</th>
                                                                        <th>शिक्षा</th>
                                                                        <th class="tada">
                                                                            बोर्ड / विश्वविद्यालय
                                                                        </th>
                                                                        <th class="tada">उत्तीर्ण वर्ष</th>
                                                                        <th class="tada">Division</th>
                                                                        <th class="tada">प्राप्त अंक</th>
                                                                        <th class="tada">कुल अंक</th>
                                                                        <th class="tada">प्रतिशत %</th>
                                                                        <th class="tada">doc by Aww</th>
                                                                        <th class="tada">doc by CDPO</th>
                                                                        <th class="tada">Current Status</th>
                                                                        <th class="tada">Add Status</th>
                                                                        <th class="tada">Remark</th>
                                                                        <th>Action</th>
                                                                    </tr>
                                                                </thead>
                                                                <tbody>
                                                                    <form method="POST" onsubmit="return validateAllEducation();">
                                                                        <tr class="view-row">
                                                                            <td><?php echo $f++ ?></td>
                                                                            <td>10वीं</td>
                                                                            <td><?= htmlspecialchars($row['high_board']); ?></td>
                                                                            <td><?= htmlspecialchars($row['high_year']); ?></td>
                                                                            <td><?= htmlspecialchars($row['high_div']); ?></td>
                                                                            <td><?= htmlspecialchars($row['high_marks']); ?></td>
                                                                            <td><?= htmlspecialchars($row['high_tot']); ?></td>
                                                                            <td><?= htmlspecialchars($row['high_per']); ?>%</td>

                                                                            <td>
                                                                                <iframe src="../assets/aww_doc/<?= htmlspecialchars($row3['ten_img']); ?>" style="width:100%; height:80px; border:none;"></iframe>
                                                                                <a href="../assets/aww_doc/<?= htmlspecialchars($row3['ten_img']); ?>" target="_blank" class="d-block text-center small mt-1"> View Full <i class="fa fa-external-link"></i>
                                                                            </td>

                                                                            <!-- STATUS RADIO (CONTROLLER) -->
                                                                            <td>NA</td>
                                                                            <td><span class="blink">! Not Filled</span></td>
                                                                            <td>
                                                                                <fieldset class="border-0">
                                                                                    <label>
                                                                                        <input type="radio" name="caste_status_1"
                                                                                            value="पूर्णतः सही"
                                                                                            onchange="toggleEditRow(this)"
                                                                                            <?= ($row_verify['caste_status'] === 'पूर्णतः सही') ? 'checked' : ''; ?>>
                                                                                        पूर्णतः सही <i class="fa fa-circle text-success"></i>
                                                                                    </label><br>

                                                                                    <label>
                                                                                        <input type="radio" name="caste_status_1"
                                                                                            value="जाँच योग्य"
                                                                                            onchange="toggleEditRow(this)"
                                                                                            <?= ($row_verify['caste_status'] === 'जाँच योग्य') ? 'checked' : ''; ?>>
                                                                                        जाँच योग्य <i class="fa fa-circle text-warning"></i>
                                                                                    </label><br>

                                                                                    <label>
                                                                                        <input type="radio" name="caste_status_1"
                                                                                            value="त्रुटिपूर्ण"
                                                                                            onchange="toggleEditRow(this)"
                                                                                            <?= ($row_verify['caste_status'] === 'त्रुटिपूर्ण') ? 'checked' : ''; ?>>
                                                                                        त्रुटिपूर्ण <i class="fa fa-circle text-danger"></i>
                                                                                    </label>
                                                                                </fieldset>
                                                                            </td>
                                                                            <td>
                                                                                <textarea name="caste_remark"
                                                                                    class="form-control caste-remark"
                                                                                    rows="2"><?= htmlspecialchars($row_verify['caste_remark']); ?></textarea>

                                                                            </td>
                                                                            <td>
                                                                                <button type="submit" class="form-control btn btn-primary">
                                                                                    Submit
                                                                                </button>
                                                                            </td>
                                                                        </tr>

                                                                        <!-- 🔴 CORRECTION ROW (SAME RECORD) -->
                                                                        <tr class="edit-row d-none bg-light">
                                                                            <td></td>
                                                                            <td>10वीं</td>

                                                                            <td>
                                                                                <select name="high_board_new" class="form-select">
                                                                                    <option value="" selected disabled>बोर्ड चुनें</option>
                                                                                    <option>CBSE</option>
                                                                                    <option>ICSE</option>
                                                                                    <option>UP Board</option>
                                                                                    <option>UK Board</option>
                                                                                    <option>Other</option>
                                                                                </select>
                                                                            </td>

                                                                            <td>
                                                                                <input type="number" name="high_year_new"
                                                                                    class="form-control" placeholder="YYYY">
                                                                            </td>

                                                                            <td>
                                                                                <select name="high_div_new" class="form-select">
                                                                                    <option value="" selected disabled>Choose</option>
                                                                                    <option>First</option>
                                                                                    <option>Second</option>
                                                                                    <option>Third</option>
                                                                                </select>
                                                                            </td>

                                                                            <td>
                                                                                <input type="number" name="high_marks_new" class="form-control">
                                                                            </td>

                                                                            <td>
                                                                                <input type="number" name="high_tot_new" class="form-control">
                                                                            </td>

                                                                            <td>
                                                                                <input type="number" name="high_per_new"
                                                                                    class="form-control">
                                                                            </td>

                                                                            <td>
                                                                                <input type="file" name="ten_img_new"
                                                                                    class="form-control"
                                                                                    accept=".jpg,.jpeg,.png">
                                                                            </td>
                                                                        </tr>

                                                                        <script>
                                                                            document.addEventListener('DOMContentLoaded', function() {

                                                                                function handleCasteStatus(radio) {
                                                                                    const viewRow = radio.closest('tr');
                                                                                    const editRow = viewRow.nextElementSibling;

                                                                                    // remark textarea (must exist in same row)
                                                                                    const remark = viewRow.querySelector('.caste-remark');

                                                                                    // safety checks
                                                                                    if (!remark) return;

                                                                                    // RESET
                                                                                    remark.required = false;

                                                                                    if (radio.value === 'जाँच योग्य') {
                                                                                        // ✅ remark mandatory
                                                                                        remark.required = true;

                                                                                        // ❌ correction row hidden
                                                                                        if (editRow && editRow.classList.contains('edit-row')) {
                                                                                            editRow.classList.add('d-none');
                                                                                        }

                                                                                    } else if (radio.value === 'त्रुटिपूर्ण') {
                                                                                        // ✅ remark mandatory
                                                                                        remark.required = true;

                                                                                        // ✅ correction row visible
                                                                                        if (editRow && editRow.classList.contains('edit-row')) {
                                                                                            editRow.classList.remove('d-none');
                                                                                        }

                                                                                    } else {
                                                                                        // पूर्णतः सही
                                                                                        remark.required = false;

                                                                                        // hide correction row
                                                                                        if (editRow && editRow.classList.contains('edit-row')) {
                                                                                            editRow.classList.add('d-none');
                                                                                        }
                                                                                    }
                                                                                }

                                                                                // ON CHANGE
                                                                                document.querySelectorAll('input[name="caste_status_1"]').forEach(radio => {
                                                                                    radio.addEventListener('change', function() {
                                                                                        handleCasteStatus(this);
                                                                                    });
                                                                                });

                                                                                // ON PAGE LOAD (already saved value)
                                                                                document.querySelectorAll('input[name="caste_status_1"]:checked')
                                                                                    .forEach(radio => handleCasteStatus(radio));

                                                                            });
                                                                        </script>
                                                                    </form>
                                                                    <form method="POST" onsubmit="return validateAllEducation();">
                                                                        <tr class="view-row">
                                                                            <td><?php echo $f++ ?></td>
                                                                            <td>12वीं</td>
                                                                            <td><?= htmlspecialchars($row['int_board']); ?></td>
                                                                            <td><?= htmlspecialchars($row['int_year']); ?></td>
                                                                            <td><?= htmlspecialchars($row['int_div']); ?></td>
                                                                            <td><?= htmlspecialchars($row['int_marks']); ?></td>
                                                                            <td><?= htmlspecialchars($row['int_tot']); ?></td>
                                                                            <td><?= htmlspecialchars($row['int_per']); ?>%</td>

                                                                            <td>
                                                                                <iframe src="../assets/aww_doc/<?= htmlspecialchars($row3['twel_img']); ?>"
                                                                                    style="width:100%; height:80px; border:none;"></iframe>
                                                                                <a href="../assets/aww_doc/<?= htmlspecialchars($row3['twel_img']); ?>" target="_blank" class="d-block text-center small mt-1"> View Full <i class="fa fa-external-link"></i>
                                                                            </td>

                                                                            <!-- STATUS RADIO (CONTROLLER) -->
                                                                            <td>NA</td>
                                                                            <td><span class="blink">! Not Filled</span></td>
                                                                            <td>
                                                                                <fieldset class="border-0">
                                                                                    <label>
                                                                                        <input type="radio" name="caste_status_1"
                                                                                            value="पूर्णतः सही"
                                                                                            onchange="toggleEditRow(this)"
                                                                                            <?= ($row_verify['caste_status'] === 'पूर्णतः सही') ? 'checked' : ''; ?>>
                                                                                        पूर्णतः सही <i class="fa fa-circle text-success"></i>
                                                                                    </label><br>

                                                                                    <label>
                                                                                        <input type="radio" name="caste_status_1"
                                                                                            value="जाँच योग्य"
                                                                                            onchange="toggleEditRow(this)"
                                                                                            <?= ($row_verify['caste_status'] === 'जाँच योग्य') ? 'checked' : ''; ?>>
                                                                                        जाँच योग्य <i class="fa fa-circle text-warning"></i>
                                                                                    </label><br>

                                                                                    <label>
                                                                                        <input type="radio" name="caste_status_1"
                                                                                            value="त्रुटिपूर्ण"
                                                                                            onchange="toggleEditRow(this)"
                                                                                            <?= ($row_verify['caste_status'] === 'त्रुटिपूर्ण') ? 'checked' : ''; ?>>
                                                                                        त्रुटिपूर्ण <i class="fa fa-circle text-danger"></i>
                                                                                    </label>
                                                                                </fieldset>
                                                                            </td>
                                                                            <td>
                                                                                <textarea name="caste_remark"
                                                                                    class="form-control caste-remark"
                                                                                    rows="2"><?= htmlspecialchars($row_verify['caste_remark']); ?></textarea>

                                                                            </td>
                                                                            <td>
                                                                                <button type="submit" class="form-control btn btn-primary">
                                                                                    Submit
                                                                                </button>
                                                                            </td>
                                                                        </tr>

                                                                        <!-- 🔴 CORRECTION ROW (SAME RECORD) -->
                                                                        <tr class="edit-row d-none bg-light">
                                                                            <td></td>
                                                                            <td>12वीं</td>

                                                                            <td>
                                                                                <select name="high_board_new" class="form-select">
                                                                                    <option value="" selected disabled>बोर्ड चुनें</option>
                                                                                    <option>CBSE</option>
                                                                                    <option>ICSE</option>
                                                                                    <option>UP Board</option>
                                                                                    <option>UK Board</option>
                                                                                    <option>Other</option>
                                                                                </select>
                                                                            </td>

                                                                            <td>
                                                                                <input type="number" name="high_year_new"
                                                                                    class="form-control" placeholder="YYYY">
                                                                            </td>

                                                                            <td>
                                                                                <select name="high_div_new" class="form-select">
                                                                                    <option value="" selected disabled>Choose</option>
                                                                                    <option>First</option>
                                                                                    <option>Second</option>
                                                                                    <option>Third</option>
                                                                                </select>
                                                                            </td>

                                                                            <td>
                                                                                <input type="number" name="high_marks_new" class="form-control">
                                                                            </td>

                                                                            <td>
                                                                                <input type="number" name="high_tot_new" class="form-control">
                                                                            </td>

                                                                            <td>
                                                                                <input type="number" name="high_per_new"
                                                                                    class="form-control">
                                                                            </td>

                                                                            <td>
                                                                                <input type="file" name="ten_img_new"
                                                                                    class="form-control"
                                                                                    accept=".jpg,.jpeg,.png">
                                                                            </td>
                                                                        </tr>

                                                                        <script>
                                                                            document.addEventListener('DOMContentLoaded', function() {

                                                                                function handleCasteStatus(radio) {
                                                                                    const viewRow = radio.closest('tr');
                                                                                    const editRow = viewRow.nextElementSibling;

                                                                                    // remark textarea (must exist in same row)
                                                                                    const remark = viewRow.querySelector('.caste-remark');

                                                                                    // safety checks
                                                                                    if (!remark) return;

                                                                                    // RESET
                                                                                    remark.required = false;

                                                                                    if (radio.value === 'जाँच योग्य') {
                                                                                        // ✅ remark mandatory
                                                                                        remark.required = true;

                                                                                        // ❌ correction row hidden
                                                                                        if (editRow && editRow.classList.contains('edit-row')) {
                                                                                            editRow.classList.add('d-none');
                                                                                        }

                                                                                    } else if (radio.value === 'त्रुटिपूर्ण') {
                                                                                        // ✅ remark mandatory
                                                                                        remark.required = true;

                                                                                        // ✅ correction row visible
                                                                                        if (editRow && editRow.classList.contains('edit-row')) {
                                                                                            editRow.classList.remove('d-none');
                                                                                        }

                                                                                    } else {
                                                                                        // पूर्णतः सही
                                                                                        remark.required = false;

                                                                                        // hide correction row
                                                                                        if (editRow && editRow.classList.contains('edit-row')) {
                                                                                            editRow.classList.add('d-none');
                                                                                        }
                                                                                    }
                                                                                }

                                                                                // ON CHANGE
                                                                                document.querySelectorAll('input[name="caste_status_1"]').forEach(radio => {
                                                                                    radio.addEventListener('change', function() {
                                                                                        handleCasteStatus(this);
                                                                                    });
                                                                                });

                                                                                // ON PAGE LOAD (already saved value)
                                                                                document.querySelectorAll('input[name="caste_status_1"]:checked')
                                                                                    .forEach(radio => handleCasteStatus(radio));

                                                                            });
                                                                        </script>
                                                                    </form>
                                                                    <form method="POST" onsubmit="return validateAllEducation();">
                                                                        <tr class="view-row">
                                                                            <td><?php echo $f++ ?></td>
                                                                            <td>Graduation</td>
                                                                            <td><?= htmlspecialchars($row['grad_board']); ?></td>
                                                                            <td><?= htmlspecialchars($row['grad_year']); ?></td>
                                                                            <td><?= htmlspecialchars($row['grad_div']); ?></td>
                                                                            <td><?= htmlspecialchars($row['grad_marks']); ?></td>
                                                                            <td><?= htmlspecialchars($row['grad_tot']); ?></td>
                                                                            <td><?= htmlspecialchars($row['grad_per']); ?>%</td>

                                                                            <td>
                                                                                <iframe src="../assets/aww_doc/<?= htmlspecialchars($row3['grad_img']); ?>"
                                                                                    style="width:100%; height:80px; border:none;"></iframe>
                                                                                <a href="../assets/aww_doc/<?= htmlspecialchars($row3['grad_img']); ?>" target="_blank" class="d-block text-center small mt-1"> View Full <i class="fa fa-external-link"></i>
                                                                            </td>

                                                                            <!-- STATUS RADIO (CONTROLLER) -->
                                                                            <td>NA</td>
                                                                            <td><span class="blink">! Not Filled</span></td>
                                                                            <td>
                                                                                <fieldset class="border-0">
                                                                                    <label>
                                                                                        <input type="radio" name="caste_status_1"
                                                                                            value="पूर्णतः सही"
                                                                                            onchange="toggleEditRow(this)"
                                                                                            <?= ($row_verify['caste_status'] === 'पूर्णतः सही') ? 'checked' : ''; ?>>
                                                                                        पूर्णतः सही <i class="fa fa-circle text-success"></i>
                                                                                    </label><br>

                                                                                    <label>
                                                                                        <input type="radio" name="caste_status_1"
                                                                                            value="जाँच योग्य"
                                                                                            onchange="toggleEditRow(this)"
                                                                                            <?= ($row_verify['caste_status'] === 'जाँच योग्य') ? 'checked' : ''; ?>>
                                                                                        जाँच योग्य <i class="fa fa-circle text-warning"></i>
                                                                                    </label><br>

                                                                                    <label>
                                                                                        <input type="radio" name="caste_status_1"
                                                                                            value="त्रुटिपूर्ण"
                                                                                            onchange="toggleEditRow(this)"
                                                                                            <?= ($row_verify['caste_status'] === 'त्रुटिपूर्ण') ? 'checked' : ''; ?>>
                                                                                        त्रुटिपूर्ण <i class="fa fa-circle text-danger"></i>
                                                                                    </label>
                                                                                </fieldset>
                                                                            </td>
                                                                            <td>
                                                                                <textarea name="caste_remark"
                                                                                    class="form-control caste-remark"
                                                                                    rows="2"><?= htmlspecialchars($row_verify['caste_remark']); ?></textarea>

                                                                            </td>
                                                                            <td>
                                                                                <button type="submit" class="form-control btn btn-primary">
                                                                                    Submit
                                                                                </button>
                                                                            </td>
                                                                        </tr>

                                                                        <!-- 🔴 CORRECTION ROW (SAME RECORD) -->
                                                                        <tr class="edit-row d-none bg-light">
                                                                            <td></td>
                                                                            <td>Graduation</td>

                                                                            <td>
                                                                                <select name="high_board_new" class="form-select">
                                                                                    <option value="" selected disabled>बोर्ड चुनें</option>
                                                                                    <option>CBSE</option>
                                                                                    <option>ICSE</option>
                                                                                    <option>UP Board</option>
                                                                                    <option>UK Board</option>
                                                                                    <option>Other</option>
                                                                                </select>
                                                                            </td>

                                                                            <td>
                                                                                <input type="number" name="high_year_new"
                                                                                    class="form-control" placeholder="YYYY">
                                                                            </td>

                                                                            <td>
                                                                                <select name="high_div_new" class="form-select">
                                                                                    <option value="" selected disabled>Choose</option>
                                                                                    <option>First</option>
                                                                                    <option>Second</option>
                                                                                    <option>Third</option>
                                                                                </select>
                                                                            </td>

                                                                            <td>
                                                                                <input type="number" name="high_marks_new" class="form-control">
                                                                            </td>

                                                                            <td>
                                                                                <input type="number" name="high_tot_new" class="form-control">
                                                                            </td>

                                                                            <td>
                                                                                <input type="number" name="high_per_new"
                                                                                    class="form-control">
                                                                            </td>

                                                                            <td>
                                                                                <input type="file" name="ten_img_new"
                                                                                    class="form-control"
                                                                                    accept=".jpg,.jpeg,.png">
                                                                            </td>
                                                                        </tr>

                                                                        <script>
                                                                            document.addEventListener('DOMContentLoaded', function() {

                                                                                function handleCasteStatus(radio) {
                                                                                    const viewRow = radio.closest('tr');
                                                                                    const editRow = viewRow.nextElementSibling;

                                                                                    // remark textarea (must exist in same row)
                                                                                    const remark = viewRow.querySelector('.caste-remark');

                                                                                    // safety checks
                                                                                    if (!remark) return;

                                                                                    // RESET
                                                                                    remark.required = false;

                                                                                    if (radio.value === 'जाँच योग्य') {
                                                                                        // ✅ remark mandatory
                                                                                        remark.required = true;

                                                                                        // ❌ correction row hidden
                                                                                        if (editRow && editRow.classList.contains('edit-row')) {
                                                                                            editRow.classList.add('d-none');
                                                                                        }

                                                                                    } else if (radio.value === 'त्रुटिपूर्ण') {
                                                                                        // ✅ remark mandatory
                                                                                        remark.required = true;

                                                                                        // ✅ correction row visible
                                                                                        if (editRow && editRow.classList.contains('edit-row')) {
                                                                                            editRow.classList.remove('d-none');
                                                                                        }

                                                                                    } else {
                                                                                        // पूर्णतः सही
                                                                                        remark.required = false;

                                                                                        // hide correction row
                                                                                        if (editRow && editRow.classList.contains('edit-row')) {
                                                                                            editRow.classList.add('d-none');
                                                                                        }
                                                                                    }
                                                                                }

                                                                                // ON CHANGE
                                                                                document.querySelectorAll('input[name="caste_status_1"]').forEach(radio => {
                                                                                    radio.addEventListener('change', function() {
                                                                                        handleCasteStatus(this);
                                                                                    });
                                                                                });

                                                                                // ON PAGE LOAD (already saved value)
                                                                                document.querySelectorAll('input[name="caste_status_1"]:checked')
                                                                                    .forEach(radio => handleCasteStatus(radio));

                                                                            });
                                                                        </script>
                                                                    </form>
                                                                    <form method="POST" onsubmit="return validateAllEducation();">
                                                                        <tr class="view-row">
                                                                            <td><?php echo $f++ ?></td>
                                                                            <td>Post Graduation</td>
                                                                            <td><?= htmlspecialchars($row['pgrad_board']); ?></td>
                                                                            <td><?= htmlspecialchars($row['pgrad_year']); ?></td>
                                                                            <td><?= htmlspecialchars($row['pgrad_div']); ?></td>
                                                                            <td><?= htmlspecialchars($row['pgrad_marks']); ?></td>
                                                                            <td><?= htmlspecialchars($row['pgrad_tot']); ?></td>
                                                                            <td><?= htmlspecialchars($row['pgrad_per']); ?>%</td>

                                                                            <td>
                                                                                <iframe src="../assets/aww_doc/<?= htmlspecialchars($row3['pgrad_img']); ?>"
                                                                                    style="width:100%; height:80px; border:none;"></iframe>
                                                                                <a href="../assets/aww_doc/<?= htmlspecialchars($row3['pgrad_img']); ?>" target="_blank" class="d-block text-center small mt-1"> View Full <i class="fa fa-external-link"></i>
                                                                            </td>

                                                                            <!-- STATUS RADIO (CONTROLLER) -->
                                                                            <td>NA</td>
                                                                            <td><span class="blink">! Not Filled</span></td>
                                                                            <td>
                                                                                <fieldset class="border-0">
                                                                                    <label>
                                                                                        <input type="radio" name="caste_status_1"
                                                                                            value="पूर्णतः सही"
                                                                                            onchange="toggleEditRow(this)"
                                                                                            <?= ($row_verify['caste_status'] === 'पूर्णतः सही') ? 'checked' : ''; ?>>
                                                                                        पूर्णतः सही <i class="fa fa-circle text-success"></i>
                                                                                    </label><br>

                                                                                    <label>
                                                                                        <input type="radio" name="caste_status_1"
                                                                                            value="जाँच योग्य"
                                                                                            onchange="toggleEditRow(this)"
                                                                                            <?= ($row_verify['caste_status'] === 'जाँच योग्य') ? 'checked' : ''; ?>>
                                                                                        जाँच योग्य <i class="fa fa-circle text-warning"></i>
                                                                                    </label><br>

                                                                                    <label>
                                                                                        <input type="radio" name="caste_status_1"
                                                                                            value="त्रुटिपूर्ण"
                                                                                            onchange="toggleEditRow(this)"
                                                                                            <?= ($row_verify['caste_status'] === 'त्रुटिपूर्ण') ? 'checked' : ''; ?>>
                                                                                        त्रुटिपूर्ण <i class="fa fa-circle text-danger"></i>
                                                                                    </label>
                                                                                </fieldset>
                                                                            </td>
                                                                            <td>
                                                                                <textarea name="caste_remark"
                                                                                    class="form-control caste-remark"
                                                                                    rows="2"><?= htmlspecialchars($row_verify['caste_remark']); ?></textarea>

                                                                            </td>
                                                                            <td>
                                                                                <button type="submit" class="form-control btn btn-primary">
                                                                                    Submit
                                                                                </button>
                                                                            </td>
                                                                        </tr>

                                                                        <!-- 🔴 CORRECTION ROW (SAME RECORD) -->
                                                                        <tr class="edit-row d-none bg-light">
                                                                            <td></td>
                                                                            <td>Post Graduation</td>

                                                                            <td>
                                                                                <select name="high_board_new" class="form-select">
                                                                                    <option value="" selected disabled>बोर्ड चुनें</option>
                                                                                    <option>CBSE</option>
                                                                                    <option>ICSE</option>
                                                                                    <option>UP Board</option>
                                                                                    <option>UK Board</option>
                                                                                    <option>Other</option>
                                                                                </select>
                                                                            </td>

                                                                            <td>
                                                                                <input type="number" name="high_year_new"
                                                                                    class="form-control" placeholder="YYYY">
                                                                            </td>

                                                                            <td>
                                                                                <select name="high_div_new" class="form-select">
                                                                                    <option value="" selected disabled>Choose</option>
                                                                                    <option>First</option>
                                                                                    <option>Second</option>
                                                                                    <option>Third</option>
                                                                                </select>
                                                                            </td>

                                                                            <td>
                                                                                <input type="number" name="high_marks_new" class="form-control">
                                                                            </td>

                                                                            <td>
                                                                                <input type="number" name="high_tot_new" class="form-control">
                                                                            </td>

                                                                            <td>
                                                                                <input type="number" name="high_per_new"
                                                                                    class="form-control">
                                                                            </td>

                                                                            <td>
                                                                                <input type="file" name="ten_img_new"
                                                                                    class="form-control"
                                                                                    accept=".jpg,.jpeg,.png">
                                                                            </td>
                                                                        </tr>

                                                                        <script>
                                                                            document.addEventListener('DOMContentLoaded', function() {

                                                                                function handleCasteStatus(radio) {
                                                                                    const viewRow = radio.closest('tr');
                                                                                    const editRow = viewRow.nextElementSibling;

                                                                                    // remark textarea (must exist in same row)
                                                                                    const remark = viewRow.querySelector('.caste-remark');

                                                                                    // safety checks
                                                                                    if (!remark) return;

                                                                                    // RESET
                                                                                    remark.required = false;

                                                                                    if (radio.value === 'जाँच योग्य') {
                                                                                        // ✅ remark mandatory
                                                                                        remark.required = true;

                                                                                        // ❌ correction row hidden
                                                                                        if (editRow && editRow.classList.contains('edit-row')) {
                                                                                            editRow.classList.add('d-none');
                                                                                        }

                                                                                    } else if (radio.value === 'त्रुटिपूर्ण') {
                                                                                        // ✅ remark mandatory
                                                                                        remark.required = true;

                                                                                        // ✅ correction row visible
                                                                                        if (editRow && editRow.classList.contains('edit-row')) {
                                                                                            editRow.classList.remove('d-none');
                                                                                        }

                                                                                    } else {
                                                                                        // पूर्णतः सही
                                                                                        remark.required = false;

                                                                                        // hide correction row
                                                                                        if (editRow && editRow.classList.contains('edit-row')) {
                                                                                            editRow.classList.add('d-none');
                                                                                        }
                                                                                    }
                                                                                }

                                                                                // ON CHANGE
                                                                                document.querySelectorAll('input[name="caste_status_1"]').forEach(radio => {
                                                                                    radio.addEventListener('change', function() {
                                                                                        handleCasteStatus(this);
                                                                                    });
                                                                                });

                                                                                // ON PAGE LOAD (already saved value)
                                                                                document.querySelectorAll('input[name="caste_status_1"]:checked')
                                                                                    .forEach(radio => handleCasteStatus(radio));

                                                                            });
                                                                        </script>
                                                                    </form>
                                                                </tbody>
                                                            </table>


                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="btn-group w-100 mb-3 education-toggle" role="group">
                                                    <input type="radio" class="btn-check" name="education_level" id="edu10" value="10th" checked>
                                                    <label class="btn btn-outline-primary" for="edu10">10th</label>

                                                    <input type="radio" class="btn-check" name="education_level" id="edu12" value="12th">
                                                    <label class="btn btn-outline-primary" for="edu12">12th</label>

                                                    <input type="radio" class="btn-check" name="education_level" id="edugrad" value="Graduation">
                                                    <label class="btn btn-outline-primary" for="edugrad">Graduation</label>

                                                    <input type="radio" class="btn-check" name="education_level" id="edupg" value="Post Graduation">
                                                    <label class="btn btn-outline-primary" for="edupg">Post Graduation</label>

                                                    <input type="radio" class="btn-check" name="education_level" id="eduother" value="Other">
                                                    <label class="btn btn-outline-primary" for="eduother">Others</label>
                                                </div>
                                                <div class="education-table" id="table-10th">
                                                    <table class="table table-bordered">
                                                        <thead>
                                                            <tr>
                                                                <th>Category</th>
                                                                <th>By Aww</th>
                                                                <th>Current Status</th>
                                                                <th>Add Status</th>
                                                                <th>Remark</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            <tr>
                                                                <td>बोर्ड / विश्वविद्यालय</td>
                                                                <td><?= htmlspecialchars($row['high_board']); ?></td>
                                                                <td><span class="blink">! Not Filled</span></td>
                                                                <td>
                                                                    <fieldset class="border-0">
                                                                        <label>
                                                                            <input type="radio" name="dob_status" value="पूर्णतः सही" required
                                                                                <?= ($row_verify['dob_status'] === 'पूर्णतः सही') ? 'checked' : ''; ?>>
                                                                            पूर्णतः सही <i class="fa fa-circle text-success" aria-hidden="true"></i>
                                                                        </label><br>

                                                                        <label>
                                                                            <input type="radio" name="dob_status" value="जाँच योग्य"
                                                                                <?= ($row_verify['dob_status'] === 'जाँच योग्य') ? 'checked' : ''; ?>>
                                                                            जाँच योग्य <i class="fa fa-circle text-warning" aria-hidden="true"></i>
                                                                        </label><br>

                                                                        <label>
                                                                            <input type="radio" name="dob_status" value="त्रुटिपूर्ण"
                                                                                <?= ($row_verify['dob_status'] === 'त्रुटिपूर्ण') ? 'checked' : ''; ?>>
                                                                            त्रुटिपूर्ण <i class="fa fa-circle text-danger" aria-hidden="true"></i>
                                                                        </label>
                                                                    </fieldset>
                                                                </td>

                                                                <td>
                                                                    <textarea name="dob_remark"
                                                                        class="form-control mb-1 dob-remark"
                                                                        rows="3"><?= $row_verify['dob_remark'] ?></textarea>

                                                                    <select name="high_board" id="board-select"
                                                                        class="form-select cdpo-dob-name d-none" onchange="toggleOtherBoard(this)">
                                                                        <option value="" selected disabled>बोर्ड चुनें</option>

                                                                        <?php if (!empty($row['high_board'])): ?>
                                                                            <option
                                                                                value="<?= htmlspecialchars($row['high_board']); ?>"
                                                                                selected>
                                                                                <?= htmlspecialchars($row['high_board']); ?>
                                                                            </option>
                                                                        <?php endif; ?>

                                                                        <?php if ($row['high_board'] !== "CBSE"): ?>
                                                                            <option value="CBSE">CBSE</option>
                                                                        <?php endif; ?>

                                                                        <?php if ($row['high_board'] !== "ICSE"): ?>
                                                                            <option value="ICSE">ICSE</option>
                                                                        <?php endif; ?>

                                                                        <?php if ($row['high_board'] !== "UP Board"): ?>
                                                                            <option value="UP Board">UP Board</option>
                                                                        <?php endif; ?>

                                                                        <?php if ($row['high_board'] !== "UK Board"): ?>
                                                                            <option value="UK Board">UK Board</option>
                                                                        <?php endif; ?>

                                                                        <?php if ($row['high_board'] !== "Other"): ?>
                                                                            <option value="Other">Other</option>
                                                                        <?php endif; ?>
                                                                    </select>

                                                                    <div class="mt-2 other-board-div" style="display: none;">
                                                                        <input type="text" class="form-control"
                                                                            name="otherBoard"
                                                                            placeholder="बोर्ड का नाम लिखिए...">
                                                                    </div>
                                                                </td>
                                                            <script>
                                                                function toggleOtherBoard(selectElement) {
                                                                    var row = selectElement.closest("td");
                                                                    var otherBoardDiv = row.querySelector(".other-board-div");

                                                                    if (selectElement.value === "Other") {
                                                                        otherBoardDiv.style.display = "block";
                                                                    } else {
                                                                        otherBoardDiv.style.display = "none";
                                                                    }
                                                                }
                                                            </script>
                                                            <script>
                                                                document.addEventListener('DOMContentLoaded', function() {

                                                                    function handleChange(radio) {
                                                                        const row = radio.closest('tr');
                                                                        const remark = row.querySelector('.dob-remark');
                                                                        const dobInput = row.querySelector('.cdpo-dob-name');

                                                                        if (radio.value === 'जाँच योग्य') {
                                                                            remark.required = true;

                                                                            // 🔴 hide DOB input
                                                                            dobInput.classList.add('d-none');
                                                                            dobInput.required = false;
                                                                            dobInput.value = '';

                                                                        } else if (radio.value === 'त्रुटिपूर्ण') {
                                                                            remark.required = true;

                                                                            dobInput.classList.remove('d-none');
                                                                            dobInput.required = true;

                                                                        } else {
                                                                            remark.required = false;

                                                                            dobInput.classList.add('d-none');
                                                                            dobInput.required = false;
                                                                            dobInput.value = '';
                                                                        }
                                                                    }

                                                                    // On change
                                                                    document.querySelectorAll('input[name="dob_status"]').forEach(radio => {
                                                                        radio.addEventListener('change', function() {
                                                                            handleChange(this);
                                                                        });
                                                                    });

                                                                    // On page load (saved value)
                                                                    document.querySelectorAll('input[name="dob_status"]:checked')
                                                                        .forEach(radio => handleChange(radio));

                                                                });
                                                            </script>
                                                            </tr>
                                                            <tr>
                                                                <td>उत्तीर्ण वर्ष</td>
                                                                <td><?= htmlspecialchars($row['high_year']); ?></td>
                                                                <td><span class="blink">! Not Filled</span></td>
                                                                <td>
                                                                    <fieldset class="border-0">
                                                                        <label>
                                                                            <input type="radio" name="dob_status" value="पूर्णतः सही" required
                                                                                <?= ($row_verify['dob_status'] === 'पूर्णतः सही') ? 'checked' : ''; ?>>
                                                                            पूर्णतः सही <i class="fa fa-circle text-success" aria-hidden="true"></i>
                                                                        </label><br>

                                                                        <label>
                                                                            <input type="radio" name="dob_status" value="जाँच योग्य"
                                                                                <?= ($row_verify['dob_status'] === 'जाँच योग्य') ? 'checked' : ''; ?>>
                                                                            जाँच योग्य <i class="fa fa-circle text-warning" aria-hidden="true"></i>
                                                                        </label><br>

                                                                        <label>
                                                                            <input type="radio" name="dob_status" value="त्रुटिपूर्ण"
                                                                                <?= ($row_verify['dob_status'] === 'त्रुटिपूर्ण') ? 'checked' : ''; ?>>
                                                                            त्रुटिपूर्ण <i class="fa fa-circle text-danger" aria-hidden="true"></i>
                                                                        </label>
                                                                    </fieldset>
                                                                </td>

                                                                <td>
                                                                    <textarea name="dob_remark"
                                                                        class="form-control mb-1 dob-remark"
                                                                        rows="3"><?= $row_verify['dob_remark'] ?></textarea>

                                                                    <select name="high_board" id="board-select"
                                                                        class="form-select cdpo-dob-name d-none" onchange="toggleOtherBoard(this)">
                                                                        <option value="" selected disabled>बोर्ड चुनें</option>

                                                                        <?php if (!empty($row['high_board'])): ?>
                                                                            <option
                                                                                value="<?= htmlspecialchars($row['high_board']); ?>"
                                                                                selected>
                                                                                <?= htmlspecialchars($row['high_board']); ?>
                                                                            </option>
                                                                        <?php endif; ?>

                                                                        <?php if ($row['high_board'] !== "CBSE"): ?>
                                                                            <option value="CBSE">CBSE</option>
                                                                        <?php endif; ?>

                                                                        <?php if ($row['high_board'] !== "ICSE"): ?>
                                                                            <option value="ICSE">ICSE</option>
                                                                        <?php endif; ?>

                                                                        <?php if ($row['high_board'] !== "UP Board"): ?>
                                                                            <option value="UP Board">UP Board</option>
                                                                        <?php endif; ?>

                                                                        <?php if ($row['high_board'] !== "UK Board"): ?>
                                                                            <option value="UK Board">UK Board</option>
                                                                        <?php endif; ?>

                                                                        <?php if ($row['high_board'] !== "Other"): ?>
                                                                            <option value="Other">Other</option>
                                                                        <?php endif; ?>
                                                                    </select>

                                                                    <div class="mt-2 other-board-div" style="display: none;">
                                                                        <input type="text" class="form-control"
                                                                            name="otherBoard"
                                                                            placeholder="बोर्ड का नाम लिखिए...">
                                                                    </div>
                                                                </td>
                                                            <script>
                                                                function toggleOtherBoard(selectElement) {
                                                                    var row = selectElement.closest("td");
                                                                    var otherBoardDiv = row.querySelector(".other-board-div");

                                                                    if (selectElement.value === "Other") {
                                                                        otherBoardDiv.style.display = "block";
                                                                    } else {
                                                                        otherBoardDiv.style.display = "none";
                                                                    }
                                                                }
                                                            </script>
                                                            <script>
                                                                document.addEventListener('DOMContentLoaded', function() {

                                                                    function handleChange(radio) {
                                                                        const row = radio.closest('tr');
                                                                        const remark = row.querySelector('.dob-remark');
                                                                        const dobInput = row.querySelector('.cdpo-dob-name');

                                                                        if (radio.value === 'जाँच योग्य') {
                                                                            remark.required = true;

                                                                            // 🔴 hide DOB input
                                                                            dobInput.classList.add('d-none');
                                                                            dobInput.required = false;
                                                                            dobInput.value = '';

                                                                        } else if (radio.value === 'त्रुटिपूर्ण') {
                                                                            remark.required = true;

                                                                            dobInput.classList.remove('d-none');
                                                                            dobInput.required = true;

                                                                        } else {
                                                                            remark.required = false;

                                                                            dobInput.classList.add('d-none');
                                                                            dobInput.required = false;
                                                                            dobInput.value = '';
                                                                        }
                                                                    }

                                                                    // On change
                                                                    document.querySelectorAll('input[name="dob_status"]').forEach(radio => {
                                                                        radio.addEventListener('change', function() {
                                                                            handleChange(this);
                                                                        });
                                                                    });

                                                                    // On page load (saved value)
                                                                    document.querySelectorAll('input[name="dob_status"]:checked')
                                                                        .forEach(radio => handleChange(radio));

                                                                });
                                                            </script>
                                                            </tr>

                                                            <tr>
                                                                <td>Division</td>
                                                                <td><?= htmlspecialchars($row['high_div']); ?></td>
                                                                <td><span class="blink">! Not Filled</span></td>
                                                                <td>
                                                                    <fieldset class="border-0">
                                                                        <label>
                                                                            <input type="radio" name="dob_status" value="पूर्णतः सही" required
                                                                                <?= ($row_verify['dob_status'] === 'पूर्णतः सही') ? 'checked' : ''; ?>>
                                                                            पूर्णतः सही <i class="fa fa-circle text-success" aria-hidden="true"></i>
                                                                        </label><br>

                                                                        <label>
                                                                            <input type="radio" name="dob_status" value="जाँच योग्य"
                                                                                <?= ($row_verify['dob_status'] === 'जाँच योग्य') ? 'checked' : ''; ?>>
                                                                            जाँच योग्य <i class="fa fa-circle text-warning" aria-hidden="true"></i>
                                                                        </label><br>

                                                                        <label>
                                                                            <input type="radio" name="dob_status" value="त्रुटिपूर्ण"
                                                                                <?= ($row_verify['dob_status'] === 'त्रुटिपूर्ण') ? 'checked' : ''; ?>>
                                                                            त्रुटिपूर्ण <i class="fa fa-circle text-danger" aria-hidden="true"></i>
                                                                        </label>
                                                                    </fieldset>
                                                                </td>

                                                                <td>
                                                                    <textarea name="dob_remark"
                                                                        class="form-control mb-1 dob-remark"
                                                                        rows="3"><?= $row_verify['dob_remark'] ?></textarea>

                                                                    <select name="high_board" id="board-select"
                                                                        class="form-select cdpo-dob-name d-none" onchange="toggleOtherBoard(this)">
                                                                        <option value="" selected disabled>बोर्ड चुनें</option>

                                                                        <?php if (!empty($row['high_board'])): ?>
                                                                            <option
                                                                                value="<?= htmlspecialchars($row['high_board']); ?>"
                                                                                selected>
                                                                                <?= htmlspecialchars($row['high_board']); ?>
                                                                            </option>
                                                                        <?php endif; ?>

                                                                        <?php if ($row['high_board'] !== "CBSE"): ?>
                                                                            <option value="CBSE">CBSE</option>
                                                                        <?php endif; ?>

                                                                        <?php if ($row['high_board'] !== "ICSE"): ?>
                                                                            <option value="ICSE">ICSE</option>
                                                                        <?php endif; ?>

                                                                        <?php if ($row['high_board'] !== "UP Board"): ?>
                                                                            <option value="UP Board">UP Board</option>
                                                                        <?php endif; ?>

                                                                        <?php if ($row['high_board'] !== "UK Board"): ?>
                                                                            <option value="UK Board">UK Board</option>
                                                                        <?php endif; ?>

                                                                        <?php if ($row['high_board'] !== "Other"): ?>
                                                                            <option value="Other">Other</option>
                                                                        <?php endif; ?>
                                                                    </select>

                                                                    <div class="mt-2 other-board-div" style="display: none;">
                                                                        <input type="text" class="form-control"
                                                                            name="otherBoard"
                                                                            placeholder="बोर्ड का नाम लिखिए...">
                                                                    </div>
                                                                </td>
                                                            <script>
                                                                function toggleOtherBoard(selectElement) {
                                                                    var row = selectElement.closest("td");
                                                                    var otherBoardDiv = row.querySelector(".other-board-div");

                                                                    if (selectElement.value === "Other") {
                                                                        otherBoardDiv.style.display = "block";
                                                                    } else {
                                                                        otherBoardDiv.style.display = "none";
                                                                    }
                                                                }
                                                            </script>
                                                            <script>
                                                                document.addEventListener('DOMContentLoaded', function() {

                                                                    function handleChange(radio) {
                                                                        const row = radio.closest('tr');
                                                                        const remark = row.querySelector('.dob-remark');
                                                                        const dobInput = row.querySelector('.cdpo-dob-name');

                                                                        if (radio.value === 'जाँच योग्य') {
                                                                            remark.required = true;

                                                                            // 🔴 hide DOB input
                                                                            dobInput.classList.add('d-none');
                                                                            dobInput.required = false;
                                                                            dobInput.value = '';

                                                                        } else if (radio.value === 'त्रुटिपूर्ण') {
                                                                            remark.required = true;

                                                                            dobInput.classList.remove('d-none');
                                                                            dobInput.required = true;

                                                                        } else {
                                                                            remark.required = false;

                                                                            dobInput.classList.add('d-none');
                                                                            dobInput.required = false;
                                                                            dobInput.value = '';
                                                                        }
                                                                    }

                                                                    // On change
                                                                    document.querySelectorAll('input[name="dob_status"]').forEach(radio => {
                                                                        radio.addEventListener('change', function() {
                                                                            handleChange(this);
                                                                        });
                                                                    });

                                                                    // On page load (saved value)
                                                                    document.querySelectorAll('input[name="dob_status"]:checked')
                                                                        .forEach(radio => handleChange(radio));

                                                                });
                                                            </script>
                                                            </tr>
                                                            <tr>
                                                                <td>प्राप्त अंक</td>
                                                                <td><?= htmlspecialchars($row['high_marks']); ?></td>
                                                                <td><span class="blink">! Not Filled</span></td>
                                                                <td>
                                                                    <fieldset class="border-0">
                                                                        <label>
                                                                            <input type="radio" name="dob_status" value="पूर्णतः सही" required
                                                                                <?= ($row_verify['dob_status'] === 'पूर्णतः सही') ? 'checked' : ''; ?>>
                                                                            पूर्णतः सही <i class="fa fa-circle text-success" aria-hidden="true"></i>
                                                                        </label><br>

                                                                        <label>
                                                                            <input type="radio" name="dob_status" value="जाँच योग्य"
                                                                                <?= ($row_verify['dob_status'] === 'जाँच योग्य') ? 'checked' : ''; ?>>
                                                                            जाँच योग्य <i class="fa fa-circle text-warning" aria-hidden="true"></i>
                                                                        </label><br>

                                                                        <label>
                                                                            <input type="radio" name="dob_status" value="त्रुटिपूर्ण"
                                                                                <?= ($row_verify['dob_status'] === 'त्रुटिपूर्ण') ? 'checked' : ''; ?>>
                                                                            त्रुटिपूर्ण <i class="fa fa-circle text-danger" aria-hidden="true"></i>
                                                                        </label>
                                                                    </fieldset>
                                                                </td>

                                                                <td>
                                                                    <textarea name="dob_remark"
                                                                        class="form-control mb-1 dob-remark"
                                                                        rows="3"><?= $row_verify['dob_remark'] ?></textarea>

                                                                    <select name="high_board" id="board-select"
                                                                        class="form-select cdpo-dob-name d-none" onchange="toggleOtherBoard(this)">
                                                                        <option value="" selected disabled>बोर्ड चुनें</option>

                                                                        <?php if (!empty($row['high_board'])): ?>
                                                                            <option
                                                                                value="<?= htmlspecialchars($row['high_board']); ?>"
                                                                                selected>
                                                                                <?= htmlspecialchars($row['high_board']); ?>
                                                                            </option>
                                                                        <?php endif; ?>

                                                                        <?php if ($row['high_board'] !== "CBSE"): ?>
                                                                            <option value="CBSE">CBSE</option>
                                                                        <?php endif; ?>

                                                                        <?php if ($row['high_board'] !== "ICSE"): ?>
                                                                            <option value="ICSE">ICSE</option>
                                                                        <?php endif; ?>

                                                                        <?php if ($row['high_board'] !== "UP Board"): ?>
                                                                            <option value="UP Board">UP Board</option>
                                                                        <?php endif; ?>

                                                                        <?php if ($row['high_board'] !== "UK Board"): ?>
                                                                            <option value="UK Board">UK Board</option>
                                                                        <?php endif; ?>

                                                                        <?php if ($row['high_board'] !== "Other"): ?>
                                                                            <option value="Other">Other</option>
                                                                        <?php endif; ?>
                                                                    </select>

                                                                    <div class="mt-2 other-board-div" style="display: none;">
                                                                        <input type="text" class="form-control"
                                                                            name="otherBoard"
                                                                            placeholder="बोर्ड का नाम लिखिए...">
                                                                    </div>
                                                                </td>
                                                            <script>
                                                                function toggleOtherBoard(selectElement) {
                                                                    var row = selectElement.closest("td");
                                                                    var otherBoardDiv = row.querySelector(".other-board-div");

                                                                    if (selectElement.value === "Other") {
                                                                        otherBoardDiv.style.display = "block";
                                                                    } else {
                                                                        otherBoardDiv.style.display = "none";
                                                                    }
                                                                }
                                                            </script>
                                                            <script>
                                                                document.addEventListener('DOMContentLoaded', function() {

                                                                    function handleChange(radio) {
                                                                        const row = radio.closest('tr');
                                                                        const remark = row.querySelector('.dob-remark');
                                                                        const dobInput = row.querySelector('.cdpo-dob-name');

                                                                        if (radio.value === 'जाँच योग्य') {
                                                                            remark.required = true;

                                                                            // 🔴 hide DOB input
                                                                            dobInput.classList.add('d-none');
                                                                            dobInput.required = false;
                                                                            dobInput.value = '';

                                                                        } else if (radio.value === 'त्रुटिपूर्ण') {
                                                                            remark.required = true;

                                                                            dobInput.classList.remove('d-none');
                                                                            dobInput.required = true;

                                                                        } else {
                                                                            remark.required = false;

                                                                            dobInput.classList.add('d-none');
                                                                            dobInput.required = false;
                                                                            dobInput.value = '';
                                                                        }
                                                                    }

                                                                    // On change
                                                                    document.querySelectorAll('input[name="dob_status"]').forEach(radio => {
                                                                        radio.addEventListener('change', function() {
                                                                            handleChange(this);
                                                                        });
                                                                    });

                                                                    // On page load (saved value)
                                                                    document.querySelectorAll('input[name="dob_status"]:checked')
                                                                        .forEach(radio => handleChange(radio));

                                                                });
                                                            </script>
                                                            </tr>
                                                            <tr>
                                                                <td>कुल अंक</td>
                                                                <td><?= htmlspecialchars($row['high_tot']); ?></td>
                                                                <td><span class="blink">! Not Filled</span></td>
                                                                <td>
                                                                    <fieldset class="border-0">
                                                                        <label>
                                                                            <input type="radio" name="dob_status" value="पूर्णतः सही" required
                                                                                <?= ($row_verify['dob_status'] === 'पूर्णतः सही') ? 'checked' : ''; ?>>
                                                                            पूर्णतः सही <i class="fa fa-circle text-success" aria-hidden="true"></i>
                                                                        </label><br>

                                                                        <label>
                                                                            <input type="radio" name="dob_status" value="जाँच योग्य"
                                                                                <?= ($row_verify['dob_status'] === 'जाँच योग्य') ? 'checked' : ''; ?>>
                                                                            जाँच योग्य <i class="fa fa-circle text-warning" aria-hidden="true"></i>
                                                                        </label><br>

                                                                        <label>
                                                                            <input type="radio" name="dob_status" value="त्रुटिपूर्ण"
                                                                                <?= ($row_verify['dob_status'] === 'त्रुटिपूर्ण') ? 'checked' : ''; ?>>
                                                                            त्रुटिपूर्ण <i class="fa fa-circle text-danger" aria-hidden="true"></i>
                                                                        </label>
                                                                    </fieldset>
                                                                </td>

                                                                <td>
                                                                    <textarea name="dob_remark"
                                                                        class="form-control mb-1 dob-remark"
                                                                        rows="3"><?= $row_verify['dob_remark'] ?></textarea>

                                                                    <select name="high_board" id="board-select"
                                                                        class="form-select cdpo-dob-name d-none" onchange="toggleOtherBoard(this)">
                                                                        <option value="" selected disabled>बोर्ड चुनें</option>

                                                                        <?php if (!empty($row['high_board'])): ?>
                                                                            <option
                                                                                value="<?= htmlspecialchars($row['high_board']); ?>"
                                                                                selected>
                                                                                <?= htmlspecialchars($row['high_board']); ?>
                                                                            </option>
                                                                        <?php endif; ?>

                                                                        <?php if ($row['high_board'] !== "CBSE"): ?>
                                                                            <option value="CBSE">CBSE</option>
                                                                        <?php endif; ?>

                                                                        <?php if ($row['high_board'] !== "ICSE"): ?>
                                                                            <option value="ICSE">ICSE</option>
                                                                        <?php endif; ?>

                                                                        <?php if ($row['high_board'] !== "UP Board"): ?>
                                                                            <option value="UP Board">UP Board</option>
                                                                        <?php endif; ?>

                                                                        <?php if ($row['high_board'] !== "UK Board"): ?>
                                                                            <option value="UK Board">UK Board</option>
                                                                        <?php endif; ?>

                                                                        <?php if ($row['high_board'] !== "Other"): ?>
                                                                            <option value="Other">Other</option>
                                                                        <?php endif; ?>
                                                                    </select>

                                                                    <div class="mt-2 other-board-div" style="display: none;">
                                                                        <input type="text" class="form-control"
                                                                            name="otherBoard"
                                                                            placeholder="बोर्ड का नाम लिखिए...">
                                                                    </div>
                                                                </td>
                                                            <script>
                                                                function toggleOtherBoard(selectElement) {
                                                                    var row = selectElement.closest("td");
                                                                    var otherBoardDiv = row.querySelector(".other-board-div");

                                                                    if (selectElement.value === "Other") {
                                                                        otherBoardDiv.style.display = "block";
                                                                    } else {
                                                                        otherBoardDiv.style.display = "none";
                                                                    }
                                                                }
                                                            </script>
                                                            <script>
                                                                document.addEventListener('DOMContentLoaded', function() {

                                                                    function handleChange(radio) {
                                                                        const row = radio.closest('tr');
                                                                        const remark = row.querySelector('.dob-remark');
                                                                        const dobInput = row.querySelector('.cdpo-dob-name');

                                                                        if (radio.value === 'जाँच योग्य') {
                                                                            remark.required = true;

                                                                            // 🔴 hide DOB input
                                                                            dobInput.classList.add('d-none');
                                                                            dobInput.required = false;
                                                                            dobInput.value = '';

                                                                        } else if (radio.value === 'त्रुटिपूर्ण') {
                                                                            remark.required = true;

                                                                            dobInput.classList.remove('d-none');
                                                                            dobInput.required = true;

                                                                        } else {
                                                                            remark.required = false;

                                                                            dobInput.classList.add('d-none');
                                                                            dobInput.required = false;
                                                                            dobInput.value = '';
                                                                        }
                                                                    }

                                                                    // On change
                                                                    document.querySelectorAll('input[name="dob_status"]').forEach(radio => {
                                                                        radio.addEventListener('change', function() {
                                                                            handleChange(this);
                                                                        });
                                                                    });

                                                                    // On page load (saved value)
                                                                    document.querySelectorAll('input[name="dob_status"]:checked')
                                                                        .forEach(radio => handleChange(radio));

                                                                });
                                                            </script>
                                                            </tr>
                                                            <tr>
                                                                <td>प्रतिशत %</td>
                                                                <td><?= htmlspecialchars($row['high_per']); ?>%</td>
                                                                <td><span class="blink">! Not Filled</span></td>
                                                                <td>
                                                                    <fieldset class="border-0">
                                                                        <label>
                                                                            <input type="radio" name="dob_status" value="पूर्णतः सही" required
                                                                                <?= ($row_verify['dob_status'] === 'पूर्णतः सही') ? 'checked' : ''; ?>>
                                                                            पूर्णतः सही <i class="fa fa-circle text-success" aria-hidden="true"></i>
                                                                        </label><br>

                                                                        <label>
                                                                            <input type="radio" name="dob_status" value="जाँच योग्य"
                                                                                <?= ($row_verify['dob_status'] === 'जाँच योग्य') ? 'checked' : ''; ?>>
                                                                            जाँच योग्य <i class="fa fa-circle text-warning" aria-hidden="true"></i>
                                                                        </label><br>

                                                                        <label>
                                                                            <input type="radio" name="dob_status" value="त्रुटिपूर्ण"
                                                                                <?= ($row_verify['dob_status'] === 'त्रुटिपूर्ण') ? 'checked' : ''; ?>>
                                                                            त्रुटिपूर्ण <i class="fa fa-circle text-danger" aria-hidden="true"></i>
                                                                        </label>
                                                                    </fieldset>
                                                                </td>

                                                                <td>
                                                                    <textarea name="dob_remark"
                                                                        class="form-control mb-1 dob-remark"
                                                                        rows="3"><?= $row_verify['dob_remark'] ?></textarea>

                                                                    <select name="high_board" id="board-select"
                                                                        class="form-select cdpo-dob-name d-none" onchange="toggleOtherBoard(this)">
                                                                        <option value="" selected disabled>बोर्ड चुनें</option>

                                                                        <?php if (!empty($row['high_board'])): ?>
                                                                            <option
                                                                                value="<?= htmlspecialchars($row['high_board']); ?>"
                                                                                selected>
                                                                                <?= htmlspecialchars($row['high_board']); ?>
                                                                            </option>
                                                                        <?php endif; ?>

                                                                        <?php if ($row['high_board'] !== "CBSE"): ?>
                                                                            <option value="CBSE">CBSE</option>
                                                                        <?php endif; ?>

                                                                        <?php if ($row['high_board'] !== "ICSE"): ?>
                                                                            <option value="ICSE">ICSE</option>
                                                                        <?php endif; ?>

                                                                        <?php if ($row['high_board'] !== "UP Board"): ?>
                                                                            <option value="UP Board">UP Board</option>
                                                                        <?php endif; ?>

                                                                        <?php if ($row['high_board'] !== "UK Board"): ?>
                                                                            <option value="UK Board">UK Board</option>
                                                                        <?php endif; ?>

                                                                        <?php if ($row['high_board'] !== "Other"): ?>
                                                                            <option value="Other">Other</option>
                                                                        <?php endif; ?>
                                                                    </select>

                                                                    <div class="mt-2 other-board-div" style="display: none;">
                                                                        <input type="text" class="form-control"
                                                                            name="otherBoard"
                                                                            placeholder="बोर्ड का नाम लिखिए...">
                                                                    </div>
                                                                </td>
                                                            <script>
                                                                function toggleOtherBoard(selectElement) {
                                                                    var row = selectElement.closest("td");
                                                                    var otherBoardDiv = row.querySelector(".other-board-div");

                                                                    if (selectElement.value === "Other") {
                                                                        otherBoardDiv.style.display = "block";
                                                                    } else {
                                                                        otherBoardDiv.style.display = "none";
                                                                    }
                                                                }
                                                            </script>
                                                            <script>
                                                                document.addEventListener('DOMContentLoaded', function() {

                                                                    function handleChange(radio) {
                                                                        const row = radio.closest('tr');
                                                                        const remark = row.querySelector('.dob-remark');
                                                                        const dobInput = row.querySelector('.cdpo-dob-name');

                                                                        if (radio.value === 'जाँच योग्य') {
                                                                            remark.required = true;

                                                                            // 🔴 hide DOB input
                                                                            dobInput.classList.add('d-none');
                                                                            dobInput.required = false;
                                                                            dobInput.value = '';

                                                                        } else if (radio.value === 'त्रुटिपूर्ण') {
                                                                            remark.required = true;

                                                                            dobInput.classList.remove('d-none');
                                                                            dobInput.required = true;

                                                                        } else {
                                                                            remark.required = false;

                                                                            dobInput.classList.add('d-none');
                                                                            dobInput.required = false;
                                                                            dobInput.value = '';
                                                                        }
                                                                    }

                                                                    // On change
                                                                    document.querySelectorAll('input[name="dob_status"]').forEach(radio => {
                                                                        radio.addEventListener('change', function() {
                                                                            handleChange(this);
                                                                        });
                                                                    });

                                                                    // On page load (saved value)
                                                                    document.querySelectorAll('input[name="dob_status"]:checked')
                                                                        .forEach(radio => handleChange(radio));

                                                                });
                                                            </script>
                                                            </tr>
                                                            <tr>
                                                                <td>Document</td>
                                                                <td>
                                                                                <iframe src="../assets/aww_doc/<?= htmlspecialchars($row3['ten_img']); ?>" style="width:100%; height:80px; border:none;"></iframe>
                                                                                <a href="../assets/aww_doc/<?= htmlspecialchars($row3['ten_img']); ?>" target="_blank" class="d-block text-center small mt-1"> View Full <i class="fa fa-external-link"></i>
                                                                            </td>
                                                                <td><span class="blink">! Not Filled</span></td>
                                                                <td>
                                                                    <fieldset class="border-0">
                                                                        <label>
                                                                            <input type="radio" name="dob_status" value="पूर्णतः सही" required
                                                                                <?= ($row_verify['dob_status'] === 'पूर्णतः सही') ? 'checked' : ''; ?>>
                                                                            पूर्णतः सही <i class="fa fa-circle text-success" aria-hidden="true"></i>
                                                                        </label><br>

                                                                        <label>
                                                                            <input type="radio" name="dob_status" value="जाँच योग्य"
                                                                                <?= ($row_verify['dob_status'] === 'जाँच योग्य') ? 'checked' : ''; ?>>
                                                                            जाँच योग्य <i class="fa fa-circle text-warning" aria-hidden="true"></i>
                                                                        </label><br>

                                                                        <label>
                                                                            <input type="radio" name="dob_status" value="त्रुटिपूर्ण"
                                                                                <?= ($row_verify['dob_status'] === 'त्रुटिपूर्ण') ? 'checked' : ''; ?>>
                                                                            त्रुटिपूर्ण <i class="fa fa-circle text-danger" aria-hidden="true"></i>
                                                                        </label>
                                                                    </fieldset>
                                                                </td>

                                                                <td>
                                                                    <textarea name="dob_remark"
                                                                        class="form-control mb-1 dob-remark"
                                                                        rows="3"><?= $row_verify['dob_remark'] ?></textarea>

                                                                    <select name="high_board" id="board-select"
                                                                        class="form-select cdpo-dob-name d-none" onchange="toggleOtherBoard(this)">
                                                                        <option value="" selected disabled>बोर्ड चुनें</option>

                                                                        <?php if (!empty($row['high_board'])): ?>
                                                                            <option
                                                                                value="<?= htmlspecialchars($row['high_board']); ?>"
                                                                                selected>
                                                                                <?= htmlspecialchars($row['high_board']); ?>
                                                                            </option>
                                                                        <?php endif; ?>

                                                                        <?php if ($row['high_board'] !== "CBSE"): ?>
                                                                            <option value="CBSE">CBSE</option>
                                                                        <?php endif; ?>

                                                                        <?php if ($row['high_board'] !== "ICSE"): ?>
                                                                            <option value="ICSE">ICSE</option>
                                                                        <?php endif; ?>

                                                                        <?php if ($row['high_board'] !== "UP Board"): ?>
                                                                            <option value="UP Board">UP Board</option>
                                                                        <?php endif; ?>

                                                                        <?php if ($row['high_board'] !== "UK Board"): ?>
                                                                            <option value="UK Board">UK Board</option>
                                                                        <?php endif; ?>

                                                                        <?php if ($row['high_board'] !== "Other"): ?>
                                                                            <option value="Other">Other</option>
                                                                        <?php endif; ?>
                                                                    </select>

                                                                    <div class="mt-2 other-board-div" style="display: none;">
                                                                        <input type="text" class="form-control"
                                                                            name="otherBoard"
                                                                            placeholder="बोर्ड का नाम लिखिए...">
                                                                    </div>
                                                                </td>
                                                            <script>
                                                                function toggleOtherBoard(selectElement) {
                                                                    var row = selectElement.closest("td");
                                                                    var otherBoardDiv = row.querySelector(".other-board-div");

                                                                    if (selectElement.value === "Other") {
                                                                        otherBoardDiv.style.display = "block";
                                                                    } else {
                                                                        otherBoardDiv.style.display = "none";
                                                                    }
                                                                }
                                                            </script>
                                                            <script>
                                                                document.addEventListener('DOMContentLoaded', function() {

                                                                    function handleChange(radio) {
                                                                        const row = radio.closest('tr');
                                                                        const remark = row.querySelector('.dob-remark');
                                                                        const dobInput = row.querySelector('.cdpo-dob-name');

                                                                        if (radio.value === 'जाँच योग्य') {
                                                                            remark.required = true;

                                                                            // 🔴 hide DOB input
                                                                            dobInput.classList.add('d-none');
                                                                            dobInput.required = false;
                                                                            dobInput.value = '';

                                                                        } else if (radio.value === 'त्रुटिपूर्ण') {
                                                                            remark.required = true;

                                                                            dobInput.classList.remove('d-none');
                                                                            dobInput.required = true;

                                                                        } else {
                                                                            remark.required = false;

                                                                            dobInput.classList.add('d-none');
                                                                            dobInput.required = false;
                                                                            dobInput.value = '';
                                                                        }
                                                                    }

                                                                    // On change
                                                                    document.querySelectorAll('input[name="dob_status"]').forEach(radio => {
                                                                        radio.addEventListener('change', function() {
                                                                            handleChange(this);
                                                                        });
                                                                    });

                                                                    // On page load (saved value)
                                                                    document.querySelectorAll('input[name="dob_status"]:checked')
                                                                        .forEach(radio => handleChange(radio));

                                                                });
                                                            </script>
                                                            </tr>
                                                        </tbody>
                                                    </table>
                                                </div>
                                                <div class="education-table d-none" id="table-12th">
                                                    <table class="table table-bordered">
                                                        <thead>
                                                            <tr>
                                                                <th>Class</th>
                                                                <th>Board</th>
                                                                <th>Year</th>
                                                                <th>Division</th>
                                                                <th>Marks</th>
                                                                <th>Total</th>
                                                                <th>%</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            <tr>
                                                                <td>12वीं</td>
                                                                <td>Board</td>
                                                                <td>Year</td>
                                                                <td>Division</td>
                                                                <td>Marks</td>
                                                                <td>Total</td>
                                                                <td>Percentage</td>
                                                            </tr>
                                                        </tbody>
                                                    </table>
                                                </div>
                                                <script>
                                                    document.querySelectorAll('input[name="education_level"]').forEach(radio => {
                                                        radio.addEventListener('change', function() {

                                                            // hide all tables
                                                            document.querySelectorAll('.education-table').forEach(tbl => {
                                                                tbl.classList.add('d-none');
                                                            });

                                                            // show selected table
                                                            switch (this.value) {
                                                                case '10th':
                                                                    document.getElementById('table-10th').classList.remove('d-none');
                                                                    break;
                                                                case '12th':
                                                                    document.getElementById('table-12th').classList.remove('d-none');
                                                                    break;
                                                                case 'Graduation':
                                                                    document.getElementById('table-graduation').classList.remove('d-none');
                                                                    break;
                                                                case 'Post Graduation':
                                                                    document.getElementById('table-postgraduation').classList.remove('d-none');
                                                                    break;
                                                                case 'Other':
                                                                    document.getElementById('table-other').classList.remove('d-none');
                                                                    break;
                                                            }
                                                        });
                                                    });
                                                </script>


                                    <?php }
                                        }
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
    if (isset($_POST['step2'])) {

        mysqli_begin_transaction($con); // 🔒 Start transaction
        $ok = true;

        $user_ip = $_SERVER['REMOTE_ADDR'];
        date_default_timezone_set("Asia/Calcutta");
        $date = date('Y-m-d H:i:s');

        // =========================
        // HELPER FUNCTIONS
        // =========================
        function esc($val, $con)
        {
            return isset($val) ? mysqli_real_escape_string($con, trim($val)) : '';
        }

        function calcPercentage($marks, $total)
        {
            if ($marks === '' || $total === '') return null;
            if (!is_numeric($marks) || !is_numeric($total)) return null;
            if ($total <= 0) return null;

            $per = ($marks / $total) * 100;
            if ($per > 100) $per = 100;

            return round($per, 2);
        }

        // =========================
        // BASIC EDUCATION DETAILS
        // =========================

        // Fifth
        $fifth_board = esc($_POST['fifth_board'], $con);
        if ($fifth_board === 'Other') {
            $fifth_board = esc($_POST['otherBoard'], $con);
        }
        $fifth_year  = esc($_POST['fifth_year'], $con);
        $fifth_div   = esc($_POST['fifth_div'], $con);
        $fifth_marks = esc($_POST['fifth_marks'], $con);
        $fifth_tot   = esc($_POST['fifth_tot'], $con);
        $fifth_per   = calcPercentage($fifth_marks, $fifth_tot);

        // Eighth
        $eighth_board = esc($_POST['eighth_board'], $con);
        if ($eighth_board === 'Other') {
            $eighth_board = esc($_POST['otherBoard'], $con);
        }
        $eighth_year  = esc($_POST['eighth_year'], $con);
        $eighth_div   = esc($_POST['eighth_div'], $con);
        $eighth_marks = esc($_POST['eighth_marks'], $con);
        $eighth_tot   = esc($_POST['eighth_tot'], $con);
        $eighth_per   = calcPercentage($eighth_marks, $eighth_tot);

        // High School
        $high_board = esc($_POST['high_board'], $con);
        if ($high_board === 'Other') {
            $high_board = esc($_POST['otherBoard'], $con);
        }
        $high_year   = esc($_POST['high_year'], $con);
        $high_div    = esc($_POST['high_div'], $con);
        $high_marks  = esc($_POST['high_marks'], $con);
        $high_tot    = esc($_POST['high_tot'], $con);
        $high_per    = calcPercentage($high_marks, $high_tot);

        // Intermediate
        $int_board = esc($_POST['int_board'], $con);
        if ($int_board === 'Other') {
            $int_board = esc($_POST['otherIntBoard'], $con);
        }
        $int_year   = esc($_POST['int_year'], $con);
        $int_div    = esc($_POST['int_div'], $con);
        $int_marks  = esc($_POST['int_marks'], $con);
        $int_tot    = esc($_POST['int_tot'], $con);
        $int_per    = calcPercentage($int_marks, $int_tot);

        // Graduation
        $grad_board = esc($_POST['grad_board'], $con);
        $grad_year  = esc($_POST['grad_year'], $con);
        $grad_div   = esc($_POST['grad_div'], $con);
        $grad_marks = esc($_POST['grad_marks'], $con);
        $grad_tot   = esc($_POST['grad_tot'], $con);
        $grad_per   = calcPercentage($grad_marks, $grad_tot);

        // Post Graduation
        $pgrad_board = esc($_POST['pgrad_board'], $con);
        $pgrad_year  = esc($_POST['pgrad_year'], $con);
        $pgrad_div   = esc($_POST['pgrad_div'], $con);
        $pgrad_marks = esc($_POST['pgrad_marks'], $con);
        $pgrad_tot   = esc($_POST['pgrad_tot'], $con);
        $pgrad_per   = calcPercentage($pgrad_marks, $pgrad_tot);

        // =========================
        // GLOBAL VALIDATION
        // =========================

        if (
            ($high_marks !== '' && $high_marks > $high_tot) ||
            ($int_marks  !== '' && $int_marks  > $int_tot)  ||
            ($grad_marks !== '' && $grad_marks > $grad_tot) ||
            ($pgrad_marks !== '' && $pgrad_marks > $pgrad_tot)
        ) {
            mysqli_rollback($con);
            die("<script>alert('प्राप्त अंक कुल अंक से अधिक नहीं हो सकते');</script>");
        }

        // =========================
        // UPDATE MAIN STEP2 TABLE
        // =========================

        $sql1 = "
    UPDATE aww_step2 SET
        fifth_board='$fifth_board', fifth_year='$fifth_year', fifth_div='$fifth_div',
        fifth_marks='$fifth_marks', fifth_tot='$fifth_tot', fifth_per='$fifth_per',

        eighth_board='$eighth_board', eighth_year='$eighth_year', eighth_div='$eighth_div',
        eighth_marks='$eighth_marks', eighth_tot='$eighth_tot', eighth_per='$eighth_per',

        high_board='$high_board', high_year='$high_year', high_div='$high_div',
        high_marks='$high_marks', high_tot='$high_tot', high_per='$high_per',

        int_board='$int_board', int_year='$int_year', int_div='$int_div',
        int_marks='$int_marks', int_tot='$int_tot', int_per='$int_per',

        grad_board='$grad_board', grad_year='$grad_year', grad_div='$grad_div',
        grad_marks='$grad_marks', grad_tot='$grad_tot', grad_per='$grad_per',

        pgrad_board='$pgrad_board', pgrad_year='$pgrad_year', pgrad_div='$pgrad_div',
        pgrad_marks='$pgrad_marks', pgrad_tot='$pgrad_tot', pgrad_per='$pgrad_per',

        status='Step2',
        div_status='Done',
        updated_on='$date'
    WHERE form_id='$form_id'
    ";

        if (!mysqli_query($con, $sql1)) $ok = false;

        // =========================
        // UPDATE OTHER QUALIFICATIONS (MULTI-ROW)
        // =========================

        if (!empty($_POST['edu']) && is_array($_POST['edu'])) {

            foreach ($_POST['edu'] as $id => $edu) {

                $edu         = esc($edu, $con);
                $other_board = esc($_POST['other_board'][$id], $con);
                $other_year  = esc($_POST['other_year'][$id], $con);
                $other_div   = esc($_POST['other_div'][$id], $con);
                $other_marks = esc($_POST['other_marks'][$id], $con);
                $other_tot   = esc($_POST['other_tot'][$id], $con);
                $other_per   = calcPercentage($other_marks, $other_tot);

                if ($other_marks !== '' && $other_marks > $other_tot) {
                    mysqli_rollback($con);
                    die("<script>alert('अन्य योग्यता में प्राप्त अंक कुल अंकों से अधिक नहीं हो सकते।');</script>");
                }

                $sql2 = "
            UPDATE aww_step2_other SET
                edu='$edu',
                other_board='$other_board',
                other_year='$other_year',
                other_div='$other_div',
                other_marks='$other_marks',
                other_tot='$other_tot',
                other_per='$other_per',
                updated_on='$date'
            WHERE id='$id' AND form_id='$form_id'
            ";

                if (!mysqli_query($con, $sql2)) $ok = false;
            }
        }

        // =========================
        // LOG ENTRY
        // =========================

        $sql3 = "
    INSERT INTO aww_log (id, form_id, action, fill_by, user_ip, date)
    VALUES (NULL, '$form_id', 'Step2 Submit', 'Center', '$user_ip', '$date')
    ";

        if (!mysqli_query($con, $sql3)) $ok = false;

        // =========================
        // FINAL COMMIT / ROLLBACK
        // =========================

        if ($ok) {
            mysqli_commit($con);
            echo "<script>
        Swal.fire({
            title: 'Step 2 Submitted Successfully',
            icon: 'success',
            timer: 3000
        }).then(() => { window.open('aww_step2.php', '_self'); });
        </script>";
        } else {
            mysqli_rollback($con);
            echo "<script>
        Swal.fire({
            title: 'Something went wrong',
            icon: 'error'
        });
        </script>";
        }
    }

    if (isset($_GET['add_row'])) {
        $add_row = $_GET['add_row'];
        $user_ip = $_SERVER['REMOTE_ADDR'];
        date_default_timezone_set("Asia/Calcutta");
        $date = date('Y-m-d H:i:s');

        $sql = "INSERT INTO aww_step2_other (id, form_id) VALUES(NULL, '$add_row')";
        $sql2 = "INSERT INTO aww_log (id, form_id, action, fill_by, user_ip, date ) VALUES(NULL, '$add_row', 'Extra Row Added', 'Center', '$user_ip', '$date')";

        $result = (mysqli_query($con, $sql) && mysqli_query($con, $sql2)) or die('Error:database not connected');
        if ($result) {
            echo "<script>alert('Row Added Successfully...')</script>";
            echo "<script>window.open('aww_step2.php', '_self')</script>";
        }
    }
    ?>
</body>

</html>