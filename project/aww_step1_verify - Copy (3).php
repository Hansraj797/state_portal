<!doctype html>
<html lang="en">

<?php require 'head.php'; ?>
<style>
    .table-scroll {
        /* max-height: 700px; */
        overflow-y: auto;
        position: relative;
    }

    /* td iframe {
        pointer-events: none;
        position: absolute;
        left: -9999px;
    } */

    td .tada {
        min-width: 150px;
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
    <!-- Begin page -->
    <div id="layout-wrapper">
        <?php require 'navbar.php'; ?>

        <!-- ========== Left Sidebar Start ========== -->
        <?php require 'sidebar.php';
        ?>

        <?php
        if (isset($_GET['form_id']) && $_GET['form_id'] !== '') {
            $_SESSION['form_id'] = trim($_GET['form_id']);
        }
        $form_id = $_SESSION['form_id'] ?? null;
        ?>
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
                                            <h3 class="fs-4 flex-grow-1 mb-3">Anganwadi Worker Document Verification</h3>
                                        </div>
                                    </div>
                                    <a href="awc_merit.php" class="btn btn-primary mt-2">Back</a>

                                    <?php

                                    $a = 1;
                                    /* STEP 1 */
                                    $sql1 = "SELECT * FROM aww_step1 WHERE form_id='$form_id'";
                                    $res1 = mysqli_query($con, $sql1);
                                    $step1 = mysqli_fetch_assoc($res1) ?? [];

                                    /* STEP 1 OTHER */
                                    $sql_other1 = "SELECT * FROM aww_step1_other WHERE form_id='$form_id'";
                                    $res_other1 = mysqli_query($con, $sql_other1);
                                    $step1_other = mysqli_fetch_assoc($res_other1) ?? [];

                                    /* DOCUMENT VERIFICATION */
                                    $sql_cdpo = "SELECT * FROM aww_doc_verify WHERE form_id='$form_id'";
                                    $res_cdpo = mysqli_query($con, $sql_cdpo);
                                    if ($res_cdpo && mysqli_num_rows($res_cdpo) > 0) {
                                        $doc_verify = mysqli_fetch_assoc($res_cdpo);
                                    } else {
                                        $doc_verify = [];
                                    }

                                    $doc_status = $doc_verify['status'] ?? '';

                                    /* STEP 3 */
                                    $sql3 = "SELECT * FROM aww_step3 WHERE form_id='$form_id'";
                                    $res3 = mysqli_query($con, $sql3);
                                    $step3 = mysqli_fetch_assoc($res3) ?? [];


                                    $statusOptions = [
                                        'पूर्णतः सही' => 'text-success',
                                        'अपठनीय' => 'text-warning',
                                        // 'जाँच योग्य'  => 'text-warning',
                                        'त्रुटिपूर्ण' => 'text-danger',

                                    ];
                                    ?>
                                    <h4 class="mt-4 text-center" style="background-color: lightblue;">1. Verify Personal Details First</h4>
                                    <div class="table-responsive mt-2 border border-dark py-3">
                                        <div class="table-scroll">
                                            <div class="table-responsive">
                                                <form action="" method="POST">
                                                    <table class="table table-striped table-bordered dt-responsive nowrap"
                                                        style="border-collapse: collapse; border-spacing: 0; width: 100%; text-align: center;">
                                                        <thead>
                                                            <tr>
                                                                <th>S.no</th>
                                                                <th>Category Name</th>
                                                                <th>Details Enter By AWW</th>
                                                                <th>Current Status</th>
                                                                <th>Add Status</th>
                                                                <th>Remark</th>
                                                            </tr>
                                                        </thead>

                                                        <tbody>

                                                            <!-- NAME ROW -->
                                                            <tr>
                                                                <td><?= $a++; ?></td>
                                                                <td>
                                                                    कार्यकर्त्री का नाम <br>
                                                                    माता का नाम <br>
                                                                    पिता का नाम <br>
                                                                    <?php if (!empty($step1['husb_name'])) { ?>
                                                                        पति का नाम
                                                                    <?php } ?>
                                                                </td>

                                                                <td>
                                                                    <input type="hidden" name="form_id" value="<?= $form_id; ?>">
                                                                    <input type="hidden" name="awc_code" value="<?= $step1['awc_code'] ?? ''; ?>">
                                                                    <input type="hidden" name="awc_name" value="<?= $step1['awc_name'] ?? ''; ?>">

                                                                    <input type="hidden" name="filer_name" value="<?= $step1['filer_name'] ?? ''; ?>">

                                                                    <?= htmlspecialchars($step1['filer_name'] ?? ''); ?><br>
                                                                    <?= htmlspecialchars($step1['moth_name'] ?? ''); ?><br>
                                                                    <?= htmlspecialchars($step1['fath_name'] ?? ''); ?><br>

                                                                    <?php
                                                                    if (!empty($step1['husb_name'])) {
                                                                        echo htmlspecialchars($step1['husb_name']);
                                                                    }
                                                                    ?>
                                                                </td>

                                                                <td>
                                                                    <?php if (!empty($doc_verify['filer_name_status'])) { ?>
                                                                        <?= htmlspecialchars($doc_verify['filer_name_status']); ?>
                                                                    <?php } else { ?>
                                                                        <span class="blink">! Not Filled</span>
                                                                    <?php } ?>
                                                                </td>

                                                                <td>
                                                                    <fieldset class="border-0">
                                                                        <?php foreach ($statusOptions as $label => $color) { ?>
                                                                            <label>
                                                                                <input type="radio" name="filer_name_status"
                                                                                    value="<?= $label ?>" required
                                                                                    <?= (($doc_verify['filer_name_status'] ?? '') === $label) ? 'checked' : '' ?>>
                                                                                <?= $label ?>
                                                                                <i class="fa fa-circle <?= $color ?>" aria-hidden="true"></i>
                                                                            </label><br>
                                                                        <?php } ?>
                                                                    </fieldset>

                                                                </td>

                                                                <td>
                                                                    <textarea name="filer_name_remark"
                                                                        class="form-control mb-1 js-remark"
                                                                        rows="2"><?= $doc_verify['filer_name_remark'] ?? ''; ?></textarea>
                                                                </td>
                                                            </tr>

                                                            <!-- DOB ROW -->
                                                            <tr>
                                                                <td><?= $a++; ?></td>
                                                                <td>जन्म तिथि</td>

                                                                <td>
                                                                    <input type="hidden" name="dob" value="<?= $step1['dob'] ?? ''; ?>">
                                                                    <?= htmlspecialchars($step1['dob'] ?? ''); ?><br>

                                                                    <span style="color: blue;">
                                                                        Age:
                                                                        <strong>
                                                                            <?php
                                                                            if (!empty($step1['dob']) && $step1['dob'] !== '0000-00-00') {
                                                                                $dobDate  = new DateTime($step1['dob']);
                                                                                $asOnDate = new DateTime('2025-07-01');
                                                                                $diff = $dobDate->diff($asOnDate);
                                                                                echo $diff->y . " वर्ष, " . $diff->m . " माह, " . $diff->d . " दिन";
                                                                            } else {
                                                                                echo "N/A";
                                                                            }
                                                                            ?>
                                                                        </strong><br>
                                                                        (as on 1-July-2025)
                                                                    </span>
                                                                </td>

                                                                <td>
                                                                    <?php if (!empty($doc_verify['dob_status'])) { ?>
                                                                        <?= htmlspecialchars($doc_verify['dob_status']); ?>
                                                                    <?php } else { ?>
                                                                        <span class="blink">! Not Filled</span>
                                                                    <?php } ?>
                                                                </td>

                                                                <td>
                                                                    <fieldset class="border-0">
                                                                        <?php foreach ($statusOptions as $label => $color) { ?>
                                                                            <label>
                                                                                <input type="radio" name="dob_status"
                                                                                    value="<?= $label ?>" required
                                                                                    <?= (($doc_verify['dob_status'] ?? '') === $label) ? 'checked' : '' ?>>
                                                                                <?= $label ?>
                                                                                <i class="fa fa-circle <?= $color ?>" aria-hidden="true"></i>
                                                                            </label><br>
                                                                        <?php } ?>
                                                                    </fieldset>
                                                                </td>

                                                                <td>
                                                                    <textarea name="dob_remark"
                                                                        class="form-control mb-1 js-remark"
                                                                        rows="2"><?= $doc_verify['dob_remark'] ?? ''; ?></textarea>

                                                                    <input type="date"
                                                                        name="cdpo_dob"
                                                                        class="form-control js-correction d-none"
                                                                        value="<?= $doc_verify['cdpo_dob'] ?? ''; ?>">
                                                                </td>
                                                            </tr>

                                                            <!-- DOJ ROW -->
                                                            <tr>
                                                                <td><?= $a++; ?></td>
                                                                <td>योगदान तिथि</td>

                                                                <td>
                                                                    <input type="hidden" name="doj" value="<?= $step1['doj'] ?? ''; ?>">
                                                                    <?= htmlspecialchars($step1['doj'] ?? ''); ?><br>

                                                                    <span style="color: blue;">
                                                                        Age:
                                                                        <strong>
                                                                            <?php
                                                                            if (!empty($step1['doj']) && $step1['doj'] !== '0000-00-00') {
                                                                                $dojDate  = new DateTime($step1['doj']);
                                                                                $asOnDate = new DateTime('2025-07-01');
                                                                                $diff = $dojDate->diff($asOnDate);
                                                                                echo $diff->y . " वर्ष, " . $diff->m . " माह, " . $diff->d . " दिन";
                                                                            } else {
                                                                                echo "N/A";
                                                                            }
                                                                            ?>
                                                                        </strong><br>
                                                                        (as on 1-July-2025)
                                                                    </span>
                                                                </td>

                                                                <td>
                                                                    <?php if (!empty($doc_verify['doj_status'])) { ?>
                                                                        <?= htmlspecialchars($doc_verify['doj_status']); ?>
                                                                    <?php } else { ?>
                                                                        <span class="blink">! Not Filled</span>
                                                                    <?php } ?>
                                                                </td>

                                                                <td>
                                                                    <fieldset class="border-0">
                                                                        <?php foreach ($statusOptions as $label => $color) { ?>
                                                                            <label>
                                                                                <input type="radio" name="doj_status"
                                                                                    value="<?= $label ?>" required
                                                                                    <?= (($doc_verify['doj_status'] ?? '') === $label) ? 'checked' : '' ?>>
                                                                                <?= $label ?>
                                                                                <i class="fa fa-circle <?= $color ?>" aria-hidden="true"></i>
                                                                            </label><br>
                                                                        <?php } ?>
                                                                    </fieldset>
                                                                </td>

                                                                <td>
                                                                    <textarea name="doj_remark"
                                                                        class="form-control mb-1 js-remark"
                                                                        rows="2"><?= $doc_verify['doj_remark'] ?? ''; ?></textarea>

                                                                    <input type="date"
                                                                        name="cdpo_doj"
                                                                        class="form-control js-correction d-none"
                                                                        value="<?= $doc_verify['cdpo_doj'] ?? ''; ?>">
                                                                </td>
                                                            </tr>
                                                            <script>
                                                                document.addEventListener('DOMContentLoaded', function() {

                                                                    function handleStatusChange(radio) {
                                                                        const row = radio.closest('tr') || radio.closest('fieldset') || radio.closest('form');

                                                                        if (!row) return;

                                                                        const corrections = row.querySelectorAll('.js-correction');
                                                                        const remark = row.querySelector('.js-remark');

                                                                        // RESET ALL
                                                                        corrections.forEach(el => {
                                                                            el.classList.add('d-none');
                                                                            el.required = false;
                                                                        });

                                                                        if (remark) {
                                                                            remark.classList.add('d-none');
                                                                            remark.required = false;
                                                                        }

                                                                        /* =========================
                                                                           त्रुटिपूर्ण
                                                                        ========================= */
                                                                        if (radio.value === 'त्रुटिपूर्ण') {

                                                                            corrections.forEach(el => el.classList.remove('d-none'));

                                                                            function enforceOneRequired() {
                                                                                let filled = false;

                                                                                corrections.forEach(el => {
                                                                                    if (
                                                                                        (el.type === 'file' && el.files && el.files.length > 0) ||
                                                                                        (el.tagName === 'SELECT' && el.value !== '') ||
                                                                                        (el.value && el.value.trim() !== '')
                                                                                    ) {
                                                                                        filled = true;
                                                                                    }
                                                                                });

                                                                                corrections.forEach(el => el.required = false);

                                                                                if (!filled && corrections.length > 0) {
                                                                                    corrections[0].required = true; // ⭐ ONLY ONE REQUIRED
                                                                                }
                                                                            }

                                                                            corrections.forEach(el => {
                                                                                el.addEventListener('input', enforceOneRequired);
                                                                                el.addEventListener('change', enforceOneRequired);
                                                                            });

                                                                            enforceOneRequired();
                                                                        }

                                                                        /* =========================
                                                                           जाँच योग्य
                                                                        ========================= */
                                                                        else if (radio.value === 'जाँच योग्य') {
                                                                            if (remark) {
                                                                                remark.classList.remove('d-none');
                                                                                remark.required = true;
                                                                            }
                                                                        }

                                                                        /* =========================
                                                                           पूर्णतः सही
                                                                        ========================= */
                                                                        else {
                                                                            if (remark) {
                                                                                remark.classList.remove('d-none');
                                                                                remark.required = false;
                                                                            }
                                                                        }
                                                                    }

                                                                    /* 🔹 ALL radios */
                                                                    document.querySelectorAll('input[type="radio"]').forEach(radio => {
                                                                        radio.addEventListener('change', function() {
                                                                            handleStatusChange(this);
                                                                        });
                                                                    });

                                                                    /* 🔹 Page load (pre-selected radios) */
                                                                    document.querySelectorAll('input[type="radio"]:checked').forEach(radio => {
                                                                        handleStatusChange(radio);
                                                                    });

                                                                });
                                                            </script>

                                                        </tbody>


                                                    </table>

                                                    <center>
                                                        <?php if ($doc_status == '') { ?>
                                                            <button type="submit" name="add_ver" class="btn btn-primary">Submit</button>
                                                        <?php } else { ?>
                                                            <button type="submit" name="add_ver" class="btn btn-warning">Update</button>
                                                        <?php } ?>
                                                    </center>

                                                </form>
                                            </div>
                                        </div>
                                    </div>

                                    <hr>
                                    <?php
                                    if ($doc_status == 'Active') {
                                    ?>
                                        <h4 class="mt-4 text-center" style="background-color: lightblue;">2. Verify Reservation Details</h4>
                                        <div class="table-responsive mt-2 border border-dark py-3">

                                            <table class="table table-striped table-bordered dt-responsive nowrap"
                                                style="border-collapse: collapse; border-spacing: 0; width: 100%; text-align: center;">
                                                <thead>
                                                    <tr>
                                                        <th>S.no</th>
                                                        <th>Category Name</th>
                                                        <th>Current Status</th>
                                                        <th>Details Enter By AWW</th>
                                                        <th>DOC By AWW</th>
                                                        <th>Add Status</th>
                                                        <th>Details By CDPO</th>
                                                        <th>Enter Details</th>
                                                        <th>Action</th>
                                                    </tr>
                                                </thead>

                                                <tbody>
                                                    <?php
                                                    $a = 1;
                                                    ?>

                                                    <!-- EWS -->
                                                    <form action="" method="POST" enctype="multipart/form-data">
                                                        <tr>
                                                            <td><?= $a++; ?></td>

                                                            <td>आर्थिक रूप से कमजोर वर्ग</td>

                                                            <td>
                                                                <?php if (!empty($doc_verify['ews_status'])) { ?>
                                                                    <?= htmlspecialchars($doc_verify['ews_status']); ?>
                                                                <?php } else { ?>
                                                                    <span class="blink">! Not Filled</span>
                                                                <?php } ?>
                                                            </td>

                                                            <td><?= $step3['is_ews']; ?>
                                                                <br>
                                                                <?php if ($step3['is_ews'] == 'Yes') {
                                                                    echo $step3['ews_date'];
                                                                } ?>
                                                            </td>

                                                            <td>
                                                                <?php if ($step3['is_ews'] == 'Yes') { ?>
                                                                    <iframe src="../assets/aww_doc/<?= $step3['ews_img']; ?>"
                                                                        style="width:100%;height:100%;border:none;"></iframe>
                                                                    <a href="../assets/aww_doc/<?= htmlspecialchars($step3['ews_img']); ?>"
                                                                        target="_blank" class="d-block text-center small mt-1">
                                                                        View Full <i class="fa fa-external-link"></i>
                                                                    </a>
                                                                <?php } else {
                                                                    echo "NA";
                                                                } ?>
                                                            </td>

                                                            <!-- STATUS -->
                                                            <td>
                                                                <fieldset class="border-0">
                                                                    <?php foreach ($statusOptions as $label => $color) { ?>
                                                                        <label>
                                                                            <input type="radio" name="ews_status"
                                                                                value="<?= $label ?>" required
                                                                                <?= (($doc_verify['ews_status'] ?? '') === $label) ? 'checked' : '' ?>>
                                                                            <?= $label ?>
                                                                            <i class="fa fa-circle <?= $color ?>" aria-hidden="true"></i>
                                                                        </label><br>
                                                                    <?php } ?>
                                                                </fieldset>
                                                            </td>
                                                            <!-- CDPO PREVIEW -->
                                                            <td>
                                                                <?php
                                                                if ($doc_verify['ews_status'] == 'त्रुटिपूर्ण') {
                                                                    if (empty($doc_verify['cdpo_is_ews']) && empty($doc_verify['ews_img']) && empty($doc_verify['ews_date'])) {
                                                                        echo "NA";
                                                                    } else {
                                                                        echo htmlspecialchars($doc_verify['cdpo_is_ews'] ?? '') . "<br>";
                                                                        if (!empty($doc_verify['ews_date'])) {
                                                                            echo htmlspecialchars($doc_verify['ews_date'] ?? '') . "<br>";
                                                                        }
                                                                        if (!empty($doc_verify['ews_img'])) { ?>

                                                                            <iframe src="../assets/aww_doc/<?= htmlspecialchars($doc_verify['ews_img']); ?>"
                                                                                style="width:100%;height:100%;border:none;"></iframe>

                                                                            <a href="../assets/aww_doc/<?= htmlspecialchars($doc_verify['ews_img']); ?>"
                                                                                target="_blank" class="d-block text-center small mt-1">
                                                                                View Full <i class="fa fa-external-link"></i>
                                                                            </a>
                                                                <?php }
                                                                    }
                                                                } else {
                                                                    echo "NA";
                                                                }
                                                                ?>
                                                            </td>

                                                            <!-- CDPO INPUT -->
                                                            <td>
                                                                <!-- REMARK -->
                                                                <textarea name="ews_remark"
                                                                    class="form-control mb-1 js-remark"
                                                                    rows="2"><?= $doc_verify['ews_remark'] ?></textarea>

                                                                <select name="cdpo_is_ews" class="form-select js-correction d-none">
                                                                    <option value="" disabled <?= empty($doc_verify['cdpo_is_ews']) ? 'selected' : '' ?>>
                                                                        चुनें
                                                                    </option>
                                                                    <option value="No" <?= ($doc_verify['cdpo_is_ews'] ?? '') === 'No' ? 'selected' : '' ?>>
                                                                        No
                                                                    </option>

                                                                    <option value="Yes" <?= ($doc_verify['cdpo_is_ews'] ?? '') === 'Yes' ? 'selected' : '' ?>>
                                                                        Yes
                                                                    </option>
                                                                </select>

                                                                <input type="date" name="ews_issue_date" class="form-control js-correction d-none mt-1" value="<?php echo $doc_verify['ews_issue_date'] ?>">

                                                                <?php
                                                                if ($doc_verify['ews_img'] == '') {
                                                                ?>
                                                                    <input type="file"
                                                                        name="ews_img"
                                                                        accept=".jpg,.jpeg,.png"
                                                                        class="form-control js-file-validate js-correction d-none mt-1"
                                                                        data-min="100"
                                                                        data-max="1024">
                                                                <?php } else { ?>
                                                                    <br>
                                                                    <a href="aww_step1_verify.php?rem_ews_img=<?php echo $form_id; ?>"
                                                                        class="btn btn-danger btn-sm">
                                                                        <small>Click here to remove uploaded Image</small>
                                                                    </a>
                                                                <?php } ?>

                                                            </td>

                                                            <td align="center">
                                                                <input type="submit" name="sub_ews_img"
                                                                    class="btn btn-primary" value="Submit">
                                                            </td>

                                                        </tr>
                                                        <?php
                                                        if (isset($_POST['sub_ews_img'])) {

                                                            $cdpo_is_ews = $_POST['cdpo_is_ews'] ?? '';
                                                            $ews_remark = $_POST['ews_remark'] ?? '';
                                                            $ews_status = $_POST['ews_status'] ?? '';

                                                            $user_ip = $_SERVER['REMOTE_ADDR'];
                                                            date_default_timezone_set("Asia/Calcutta");
                                                            $date = date('Y-m-d H:i:s');

                                                            /* =========================
                                                                IMAGE UPLOAD (OPTIONAL)
                                                                ========================= */
                                                            $ews_img_sql = "";

                                                            if (!empty($_FILES['ews_img']['name'])) {

                                                                $originalName = $_FILES['ews_img']['name'];
                                                                $ext = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));

                                                                $allowed = ['jpg', 'jpeg', 'png'];

                                                                if (in_array($ext, $allowed)) {

                                                                    $ews_img = rand(1000, 999999999) . '.' . $ext;

                                                                    move_uploaded_file(
                                                                        $_FILES['ews_img']['tmp_name'],
                                                                        "../assets/aww_doc/" . $ews_img
                                                                    );

                                                                    // update image only if uploaded
                                                                    $ews_img_sql = ", ews_img='$ews_img'";
                                                                }
                                                            }

                                                            /* =========================
                                                                UPDATE QUERY
                                                                ========================= */
                                                            $sql1 = " UPDATE aww_doc_verify SET cdpo_is_ews='$cdpo_is_ews', ews_status='$ews_status', ews_remark='$ews_remark' $ews_img_sql WHERE form_id='$form_id' ";

                                                            $sql2 = "INSERT INTO aww_log ( id, form_id, action, fill_by, user_ip, date ) VALUES(NULL, '$form_id', 'EWS Image Submitted', 'CDPO', '$user_ip', '$date')";
                                                            if (mysqli_query($con, $sql1) && mysqli_query($con, $sql2)) {

                                                                echo "<script>alert('EWS Details is Submitted Successfully...')</script>";
                                                                echo "<script>window.open('aww_step1_verify.php','_self')</script>";
                                                            } else {
                                                                echo "<script>alert('Something went Wrong... please logout and try again')</script>";
                                                                echo "<script>window.open('aww_step1_verify.php','_self')</script>";
                                                            }
                                                        }

                                                        if (isset($_GET['rem_ews_img'])) {
                                                            $form_id = $_GET['rem_ews_img'];

                                                            // Fetch old Joining Letter file
                                                            $queryOldJoin = "SELECT ews_img FROM aww_doc_verify WHERE form_id='$form_id'";
                                                            $resultOldJoin = mysqli_query($con, $queryOldJoin);

                                                            if ($resultOldJoin && mysqli_num_rows($resultOldJoin) > 0) {
                                                                $rowOldJoin = mysqli_fetch_assoc($resultOldJoin);
                                                                $oldFile = $rowOldJoin['ews_img'];
                                                                $oldFilePath = "../assets/aww_doc/" . $oldFile;
                                                            }

                                                            $user_ip = $_SERVER['REMOTE_ADDR'];
                                                            date_default_timezone_set("Asia/Calcutta");
                                                            $date = date('Y-m-d H:i:s');
                                                            // Remove Joining Letter from DB
                                                            $sql = "UPDATE aww_doc_verify SET ews_img='' WHERE form_id='$form_id'";

                                                            $sql2 = "INSERT INTO aww_log ( id, form_id, action, fill_by, user_ip, date ) VALUES(NULL, '$form_id', 'EWS Image Removed', 'CDPO', '$user_ip', '$date')";
                                                            if (mysqli_query($con, $sql) && mysqli_query($con, $sql2)) {
                                                                // Delete file from folder if it exists
                                                                if (!empty($oldFile) && file_exists($oldFilePath)) {
                                                                    unlink($oldFilePath);
                                                                }
                                                                echo "<script>alert('EWS Image is removed. You can reupload it now...')</script>";
                                                                echo "<script>window.open('aww_step1_verify.php','_self')</script>";
                                                            } else {
                                                                echo "<script>alert('Something went Wrong...')</script>";
                                                                echo "<script>window.open('aww_step1_verify.php','_self')</script>";
                                                            }
                                                        }
                                                        ?>
                                                    </form>

                                                    <!-- Caste ROW -->
                                                    <form action="" method="POST" enctype="multipart/form-data">
                                                        <tr>
                                                            <td><?= $a++; ?></td>

                                                            <td>आरक्षित वर्ग</td>

                                                            <td>
                                                                <?php if (!empty($doc_verify['caste_status'])) { ?>
                                                                    <?= htmlspecialchars($doc_verify['caste_status']); ?>
                                                                <?php } else { ?>
                                                                    <span class="blink">! Not Filled</span>
                                                                <?php } ?>
                                                            </td>

                                                            <td><?= $step1['caste_cat']; ?>
                                                                <br>
                                                                <?php if ($step1['caste_cat'] != 'UN') {
                                                                    echo $step3['obc_date'];
                                                                } ?>
                                                            </td>

                                                            <td>
                                                                <?php if ($step1['caste_cat'] != 'UN') { ?>
                                                                    <iframe src="../assets/aww_doc/<?= $step3['caste_img']; ?>"
                                                                        style="width:100%;height:100%;border:none;"></iframe>
                                                                    <a href="../assets/aww_doc/<?= htmlspecialchars($step3['caste_img']); ?>"
                                                                        target="_blank" class="d-block text-center small mt-1">
                                                                        View Full <i class="fa fa-external-link"></i>
                                                                    </a>
                                                                <?php } else {
                                                                    echo "NA";
                                                                } ?>
                                                            </td>

                                                            <!-- STATUS -->
                                                            <td>
                                                                <fieldset class="border-0">
                                                                    <?php foreach ($statusOptions as $label => $color) { ?>
                                                                        <label>
                                                                            <input type="radio" name="caste_status"
                                                                                value="<?= $label ?>" required
                                                                                <?= (($doc_verify['caste_status'] ?? '') === $label) ? 'checked' : '' ?>>
                                                                            <?= $label ?>
                                                                            <i class="fa fa-circle <?= $color ?>" aria-hidden="true"></i>
                                                                        </label><br>
                                                                    <?php } ?>
                                                                </fieldset>
                                                            </td>
                                                            <!-- CDPO PREVIEW -->
                                                            <td>

                                                                <?php
                                                                if ($doc_verify['caste_status'] == 'त्रुटिपूर्ण') {
                                                                    if (empty($doc_verify['cdpo_caste_cat']) && empty($doc_verify['cdpo_caste_img'])) {
                                                                        echo "NA";
                                                                    } else {
                                                                        echo htmlspecialchars($doc_verify['cdpo_caste_cat'] ?? '') . "<br>";
                                                                        if (!empty($doc_verify['cdpo_caste_img'])) { ?>

                                                                            <iframe src="../assets/aww_doc/<?= htmlspecialchars($doc_verify['cdpo_caste_img']); ?>"
                                                                                style="width:100%;height:100%;border:none;"></iframe>

                                                                            <a href="../assets/aww_doc/<?= htmlspecialchars($doc_verify['cdpo_caste_img']); ?>"
                                                                                target="_blank" class="d-block text-center small mt-1">
                                                                                View Full <i class="fa fa-external-link"></i>
                                                                            </a>
                                                                <?php }
                                                                    }
                                                                } else {
                                                                    echo "NA";
                                                                }
                                                                ?>
                                                            </td>

                                                            <!-- CDPO INPUT -->
                                                            <td>
                                                                <!-- REMARK -->
                                                                <textarea name="caste_remark"
                                                                    class="form-control mb-1 js-remark"
                                                                    rows="2"><?= $doc_verify['caste_remark'] ?></textarea>
                                                                <select name="cdpo_caste_cat" class="form-select js-correction d-none">
                                                                    <option value="" disabled <?= empty($doc_verify['cdpo_caste_cat']) ? 'selected' : '' ?>>
                                                                        आरक्षित श्रेणी चुनें
                                                                    </option>

                                                                    <option value="UN" <?= ($doc_verify['cdpo_caste_cat'] ?? '') === 'UN' ? 'selected' : '' ?>>
                                                                        अनारक्षित
                                                                    </option>

                                                                    <option value="SC" <?= ($doc_verify['cdpo_caste_cat'] ?? '') === 'SC' ? 'selected' : '' ?>>
                                                                        अनुसूचित जाति
                                                                    </option>

                                                                    <option value="ST" <?= ($doc_verify['cdpo_caste_cat'] ?? '') === 'ST' ? 'selected' : '' ?>>
                                                                        अनुसूचित जनजाति
                                                                    </option>

                                                                    <option value="OBC" <?= ($doc_verify['cdpo_caste_cat'] ?? '') === 'OBC' ? 'selected' : '' ?>>
                                                                        अन्य पिछड़ा वर्ग
                                                                    </option>
                                                                </select>
                                                                <input type="date" name="obc_issue_date" class="form-control js-correction d-none mt-1" value="<?php echo $doc_verify['obc_issue_date'] ?>">

                                                                <?php
                                                                if ($doc_verify['cdpo_caste_img'] == '') {
                                                                ?>
                                                                    <input type="file"
                                                                        name="cdpo_caste_img"
                                                                        accept=".jpg,.jpeg,.png"
                                                                        class="form-control js-file-validate js-correction d-none mt-1"
                                                                        data-min="100"
                                                                        data-max="1024">
                                                                <?php } else { ?>
                                                                    <br>
                                                                    <a href="aww_step1_verify.php?rem_cdpo_caste_img=<?php echo $form_id; ?>"
                                                                        class="btn btn-danger btn-sm">
                                                                        <small>Click here to remove uploaded Image</small>
                                                                    </a>
                                                                <?php } ?>

                                                            </td>

                                                            <td align="center">
                                                                <input type="submit" name="sub_cdpo_caste_img"
                                                                    class="btn btn-primary" value="Submit">
                                                            </td>

                                                        </tr>
                                                        <?php
                                                        if (isset($_POST['sub_cdpo_caste_img'])) {

                                                            $cdpo_caste_cat = $_POST['cdpo_caste_cat'] ?? '';
                                                            $caste_remark = $_POST['caste_remark'] ?? '';
                                                            $caste_status = $_POST['caste_status'] ?? '';

                                                            $user_ip = $_SERVER['REMOTE_ADDR'];
                                                            date_default_timezone_set("Asia/Calcutta");
                                                            $date = date('Y-m-d H:i:s');

                                                            /* =========================
                                                                IMAGE UPLOAD (OPTIONAL)
                                                                ========================= */
                                                            $cdpo_caste_img_sql = "";

                                                            if (!empty($_FILES['cdpo_caste_img']['name'])) {

                                                                $originalName = $_FILES['cdpo_caste_img']['name'];
                                                                $ext = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));

                                                                $allowed = ['jpg', 'jpeg', 'png'];

                                                                if (in_array($ext, $allowed)) {

                                                                    $cdpo_caste_img = rand(1000, 999999999) . '.' . $ext;

                                                                    move_uploaded_file(
                                                                        $_FILES['cdpo_caste_img']['tmp_name'],
                                                                        "../assets/aww_doc/" . $cdpo_caste_img
                                                                    );

                                                                    // update image only if uploaded
                                                                    $cdpo_caste_img_sql = ", cdpo_caste_img='$cdpo_caste_img'";
                                                                }
                                                            }

                                                            /* =========================
                                                                UPDATE QUERY
                                                                ========================= */

                                                            $sql1 = " UPDATE aww_doc_verify SET cdpo_caste_cat='$cdpo_caste_cat', caste_status='$caste_status', caste_remark='$caste_remark' $cdpo_caste_img_sql WHERE form_id='$form_id' ";

                                                            $sql2 = "INSERT INTO aww_log ( id, form_id, action, fill_by, user_ip, date ) VALUES(NULL, '$form_id', 'Caste Image Submitted', 'CDPO', '$user_ip', '$date')";
                                                            if (mysqli_query($con, $sql1) && mysqli_query($con, $sql2)) {

                                                                echo "<script>alert('Caste category Details is Submitted Successfully...')</script>";
                                                                echo "<script>window.open('aww_step1_verify.php','_self')</script>";
                                                            } else {
                                                                echo "<script>alert('Something went Wrong... please logout and try again')</script>";
                                                                echo "<script>window.open('aww_step1_verify.php','_self')</script>";
                                                            }
                                                        }

                                                        if (isset($_GET['rem_cdpo_caste_img'])) {
                                                            $form_id = $_GET['rem_cdpo_caste_img'];

                                                            // Fetch old Joining Letter file
                                                            $queryOldJoin = "SELECT cdpo_caste_img FROM aww_doc_verify WHERE form_id='$form_id'";
                                                            $resultOldJoin = mysqli_query($con, $queryOldJoin);

                                                            if ($resultOldJoin && mysqli_num_rows($resultOldJoin) > 0) {
                                                                $rowOldJoin = mysqli_fetch_assoc($resultOldJoin);
                                                                $oldFile = $rowOldJoin['cdpo_caste_img'];
                                                                $oldFilePath = "../assets/aww_doc/" . $oldFile;
                                                            }

                                                            $user_ip = $_SERVER['REMOTE_ADDR'];
                                                            date_default_timezone_set("Asia/Calcutta");
                                                            $date = date('Y-m-d H:i:s');
                                                            // Remove Joining Letter from DB
                                                            $sql = "UPDATE aww_doc_verify SET cdpo_caste_img='' WHERE form_id='$form_id'";

                                                            $sql2 = "INSERT INTO aww_log ( id, form_id, action, fill_by, user_ip, date ) VALUES(NULL, '$form_id', 'Caste Image Removed', 'CDPO', '$user_ip', '$date')";
                                                            if (mysqli_query($con, $sql) && mysqli_query($con, $sql2)) {
                                                                // Delete file from folder if it exists
                                                                if (!empty($oldFile) && file_exists($oldFilePath)) {
                                                                    unlink($oldFilePath);
                                                                }
                                                                echo "<script>alert('Caste Image is removed. You can reupload it now...')</script>";
                                                                echo "<script>window.open('aww_step1_verify.php','_self')</script>";
                                                            } else {
                                                                echo "<script>alert('Something went Wrong...')</script>";
                                                                echo "<script>window.open('aww_step1_verify.php','_self')</script>";
                                                            }
                                                        }
                                                        ?>
                                                    </form>

                                                    <!-- Senani -->
                                                    <form action="" method="POST" enctype="multipart/form-data">
                                                        <tr>
                                                            <td><?= $a++; ?></td>

                                                            <td>स्वतंत्रता संग्राम सेनानी</td>

                                                            <td>
                                                                <?php if (!empty($doc_verify['senani_status'])) { ?>
                                                                    <?= htmlspecialchars($doc_verify['senani_status']); ?>
                                                                <?php } else { ?>
                                                                    <span class="blink">! Not Filled</span>
                                                                <?php } ?>
                                                            </td>

                                                            <td><?= $step1_other['senani']; ?></td>

                                                            <td>
                                                                <?php if ($step1_other['senani'] == 'Yes') { ?>
                                                                    <iframe src="../assets/aww_doc/<?= $step3['senani_img']; ?>"
                                                                        style="width:100%;height:100%;border:none;"></iframe>
                                                                    <a href="../assets/aww_doc/<?= htmlspecialchars($step3['senani_img']); ?>"
                                                                        target="_blank" class="d-block text-center small mt-1">
                                                                        View Full <i class="fa fa-external-link"></i>
                                                                    </a>
                                                                <?php } else {
                                                                    echo "NA";
                                                                } ?>
                                                            </td>

                                                            <!-- STATUS -->
                                                            <td>
                                                                <fieldset class="border-0">
                                                                    <?php foreach ($statusOptions as $label => $color) { ?>
                                                                        <label>
                                                                            <input type="radio" name="senani_status"
                                                                                value="<?= $label ?>" required
                                                                                <?= (($doc_verify['senani_status'] ?? '') === $label) ? 'checked' : '' ?>>
                                                                            <?= $label ?>
                                                                            <i class="fa fa-circle <?= $color ?>" aria-hidden="true"></i>
                                                                        </label><br>
                                                                    <?php } ?>
                                                                </fieldset>
                                                            </td>
                                                            <!-- CDPO PREVIEW -->
                                                            <td>
                                                                <?php
                                                                if ($doc_verify['senani_status'] == 'त्रुटिपूर्ण') {
                                                                    if (empty($doc_verify['cdpo_senani']) && empty($doc_verify['cdpo_senani_img'])) {
                                                                        echo "NA";
                                                                    } else {
                                                                        echo htmlspecialchars($doc_verify['cdpo_senani'] ?? '') . "<br>";
                                                                        if (!empty($doc_verify['cdpo_senani_img'])) { ?>

                                                                            <iframe src="../assets/aww_doc/<?= htmlspecialchars($doc_verify['cdpo_senani_img']); ?>"
                                                                                style="width:100%;height:100%;border:none;"></iframe>

                                                                            <a href="../assets/aww_doc/<?= htmlspecialchars($doc_verify['cdpo_senani_img']); ?>"
                                                                                target="_blank" class="d-block text-center small mt-1">
                                                                                View Full <i class="fa fa-external-link"></i>
                                                                            </a>
                                                                <?php }
                                                                    }
                                                                } else {
                                                                    echo "NA";
                                                                }
                                                                ?>
                                                            </td>

                                                            <!-- CDPO INPUT -->
                                                            <td>
                                                                <!-- REMARK -->
                                                                <textarea name="senani_remark"
                                                                    class="form-control mb-1 js-remark"
                                                                    rows="2"><?= $doc_verify['senani_remark'] ?></textarea>

                                                                <select name="cdpo_senani" class="form-select js-correction d-none">
                                                                    <option value="" disabled <?= empty($doc_verify['cdpo_senani']) ? 'selected' : '' ?>>
                                                                        चुनें
                                                                    </option>
                                                                    <option value="No" <?= ($doc_verify['cdpo_senani'] ?? '') === 'No' ? 'selected' : '' ?>>
                                                                        No
                                                                    </option>

                                                                    <option value="Yes" <?= ($doc_verify['cdpo_senani'] ?? '') === 'Yes' ? 'selected' : '' ?>>
                                                                        Yes
                                                                    </option>
                                                                </select>

                                                                <?php
                                                                if ($doc_verify['cdpo_senani_img'] == '') {
                                                                ?>
                                                                    <input type="file"
                                                                        name="cdpo_senani_img"
                                                                        accept=".jpg,.jpeg,.png"
                                                                        class="form-control js-file-validate js-correction d-none mt-1"
                                                                        data-min="100"
                                                                        data-max="1024">
                                                                <?php } else { ?>
                                                                    <br>
                                                                    <a href="aww_step1_verify.php?rem_cdpo_senani_img=<?php echo $form_id; ?>"
                                                                        class="btn btn-danger btn-sm">
                                                                        <small>Click here to remove uploaded Image</small>
                                                                    </a>
                                                                <?php } ?>

                                                            </td>

                                                            <td align="center">
                                                                <input type="submit" name="sub_cdpo_senani_img"
                                                                    class="btn btn-primary" value="Submit">
                                                            </td>

                                                        </tr>
                                                        <?php
                                                        if (isset($_POST['sub_cdpo_senani_img'])) {

                                                            $cdpo_senani = $_POST['cdpo_senani'] ?? '';
                                                            $senani_remark = $_POST['senani_remark'] ?? '';
                                                            $senani_status = $_POST['senani_status'] ?? '';

                                                            $user_ip = $_SERVER['REMOTE_ADDR'];
                                                            date_default_timezone_set("Asia/Calcutta");
                                                            $date = date('Y-m-d H:i:s');

                                                            /* =========================
                                                                IMAGE UPLOAD (OPTIONAL)
                                                                ========================= */
                                                            $cdpo_senani_img_sql = "";

                                                            if (!empty($_FILES['cdpo_senani_img']['name'])) {

                                                                $originalName = $_FILES['cdpo_senani_img']['name'];
                                                                $ext = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));

                                                                $allowed = ['jpg', 'jpeg', 'png'];

                                                                if (in_array($ext, $allowed)) {

                                                                    $cdpo_senani_img = rand(1000, 999999999) . '.' . $ext;

                                                                    move_uploaded_file(
                                                                        $_FILES['cdpo_senani_img']['tmp_name'],
                                                                        "../assets/aww_doc/" . $cdpo_senani_img
                                                                    );

                                                                    // update image only if uploaded
                                                                    $cdpo_senani_img_sql = ", cdpo_senani_img='$cdpo_senani_img'";
                                                                }
                                                            }

                                                            /* =========================
                                                                UPDATE QUERY
                                                                ========================= */
                                                            $sql1 = " UPDATE aww_doc_verify SET cdpo_senani='$cdpo_senani', senani_status='$senani_status', senani_remark='$senani_remark' $cdpo_senani_img_sql WHERE form_id='$form_id' ";

                                                            $sql2 = "INSERT INTO aww_log ( id, form_id, action, fill_by, user_ip, date ) VALUES(NULL, '$form_id', 'Senani Image Submitted', 'CDPO', '$user_ip', '$date')";
                                                            if (mysqli_query($con, $sql1) && mysqli_query($con, $sql2)) {

                                                                echo "<script>alert('Senani Details is Submitted Successfully...')</script>";
                                                                echo "<script>window.open('aww_step1_verify.php','_self')</script>";
                                                            } else {
                                                                echo "<script>alert('Something went Wrong... please logout and try again')</script>";
                                                                echo "<script>window.open('aww_step1_verify.php','_self')</script>";
                                                            }
                                                        }

                                                        if (isset($_GET['rem_cdpo_senani_img'])) {
                                                            $form_id = $_GET['rem_cdpo_senani_img'];

                                                            // Fetch old Joining Letter file
                                                            $queryOldJoin = "SELECT cdpo_senani_img FROM aww_doc_verify WHERE form_id='$form_id'";
                                                            $resultOldJoin = mysqli_query($con, $queryOldJoin);

                                                            if ($resultOldJoin && mysqli_num_rows($resultOldJoin) > 0) {
                                                                $rowOldJoin = mysqli_fetch_assoc($resultOldJoin);
                                                                $oldFile = $rowOldJoin['cdpo_senani_img'];
                                                                $oldFilePath = "../assets/aww_doc/" . $oldFile;
                                                            }

                                                            $user_ip = $_SERVER['REMOTE_ADDR'];
                                                            date_default_timezone_set("Asia/Calcutta");
                                                            $date = date('Y-m-d H:i:s');
                                                            // Remove Joining Letter from DB
                                                            $sql = "UPDATE aww_doc_verify SET cdpo_senani_img='' WHERE form_id='$form_id'";

                                                            $sql2 = "INSERT INTO aww_log ( id, form_id, action, fill_by, user_ip, date ) VALUES(NULL, '$form_id', 'Senani Image Removed', 'CDPO', '$user_ip', '$date')";
                                                            if (mysqli_query($con, $sql) && mysqli_query($con, $sql2)) {
                                                                // Delete file from folder if it exists
                                                                if (!empty($oldFile) && file_exists($oldFilePath)) {
                                                                    unlink($oldFilePath);
                                                                }
                                                                echo "<script>alert('Senani Image is removed. You can reupload it now...')</script>";
                                                                echo "<script>window.open('aww_step1_verify.php','_self')</script>";
                                                            } else {
                                                                echo "<script>alert('Something went Wrong...')</script>";
                                                                echo "<script>window.open('aww_step1_verify.php','_self')</script>";
                                                            }
                                                        }
                                                        ?>
                                                    </form>

                                                    <!-- andolan -->



                                                    <script>
                                                        document.addEventListener('change', function(e) {
                                                            if (!e.target.classList.contains('js-file-validate')) return;

                                                            const input = e.target;
                                                            if (!input.files || input.files.length === 0) return;

                                                            const fileSizeKB = Math.round(input.files[0].size / 1024);

                                                            const minSize = parseInt(input.dataset.min || 100, 10);
                                                            const maxSize = parseInt(input.dataset.max || 1024, 10);

                                                            if (fileSizeKB > maxSize) {
                                                                alert(`File too big. Max allowed size is ${maxSize} KB`);
                                                                input.value = '';
                                                                return;
                                                            }

                                                            if (fileSizeKB < minSize) {
                                                                alert(`File too small. Minimum size is ${minSize} KB`);
                                                                input.value = '';
                                                                return;
                                                            }
                                                        });
                                                    </script>
                                                </tbody>
                                            </table>
                                            <center>
                                                <a href="aww_step2_verify.php?form_id=<?php echo $form_id; ?>" class="btn btn-primary text-center">Verify Education Details <i class="fa fa-external-link" aria-hidden="true"></i>
                                                </a>
                                            </center>


                                        </div>
                                    <?php } ?>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- END ROW -->

                </div>
                <!-- container-fluid -->
            </div>
            <!-- End Page-content -->

            <?php include 'footer.php';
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


    <?php
    if (isset($_POST['add_ver'])) {

        $form_id = $_POST['form_id'];
        $awc_code = $_POST['awc_code'];
        $awc_name = $_POST['awc_name'];
        $filer_name = $_POST['filer_name'];
        $filer_name_status = $_POST['filer_name_status'];
        $filer_name_remark = $_POST['filer_name_remark'];
        $cdpo_filer_name = $_POST['cdpo_filer_name'];

        $dob = $_POST['dob'];
        $dob_status = $_POST['dob_status'];
        $dob_remark = $_POST['dob_remark'];
        $cdpo_dob = $_POST['cdpo_dob'];

        $doj = $_POST['doj'];
        $doj_status = $_POST['doj_status'];
        $doj_remark = $_POST['doj_remark'];
        $cdpo_doj = $_POST['cdpo_doj'];

        $user_ip = $_SERVER['REMOTE_ADDR'];
        date_default_timezone_set("Asia/Calcutta");
        $date = date('Y-m-d H:i:s');

        $sql = "INSERT INTO aww_doc_verify (form_id, awc_code, awc_name, filer_name, filer_name_status, filer_name_remark, cdpo_filer_name, dob, dob_status, dob_remark, cdpo_dob, doj, doj_status, doj_remark, cdpo_doj, status, user_ip, added_on)
                VALUES ('$form_id', '$awc_code', '$awc_name', '$filer_name', '$filer_name_status', '$filer_name_remark', '$cdpo_filer_name', '$dob', '$dob_status', '$dob_remark', '$cdpo_dob', '$doj', '$doj_status', '$doj_remark', '$cdpo_doj','Active', '$user_ip', '$date')";

        $sql2 = "INSERT INTO aww_log (id, form_id, action, fill_by, user_ip, date ) VALUES(NULL, '$form_id', 'Step1 Submit', 'CDPO', '$user_ip', '$date')";

        if ((mysqli_query($con, $sql)) && (mysqli_query($con, $sql2))) {
            echo "<script>
    Swal.fire({
        title: 'Verification Details Saved Successfully',
        icon: 'success',
        timer: 5000
    }).then((result) => {
        if (result.isConfirmed) {
            window.open('aww_step1_verify.php?form_id=$form_id', '_self', '_self');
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
            window.open('aww_step1_verify.php?form_id=$form_id', '_self', '_self');
        }
    });
</script>";
        }
    }
    ?>


</body>

</html>