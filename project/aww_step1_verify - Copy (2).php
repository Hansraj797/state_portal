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
                                                            <?php
                                                            $a = 1;

                                                            $sql1 = "SELECT * FROM aww_step1 WHERE form_id='$form_id'";
                                                            $res1 = mysqli_query($con, $sql1);
                                                            if ($row1 = mysqli_fetch_assoc($res1)) {
                                                                $dob = $row1['dob'];
                                                                $doj = $row1['doj'];
                                                                $caste_cat = $row1['caste_cat'];
                                                                $awc_code = $row1['awc_code'];
                                                                $awc_name = $row1['awc_name'];
                                                            }

                                                            $sql_other1 = "SELECT * FROM aww_step1_other WHERE form_id='$form_id'";
                                                            $res_other1 = mysqli_query($con, $sql_other1);
                                                            if ($row_other1 = mysqli_fetch_assoc($res_other1)) {
                                                                $divyang = $row_other1['divyang'];
                                                            }

                                                            $filer_name_status = '';
                                                            $filer_name_remark = '';

                                                            $dob_status = '';
                                                            $dob_remark = '';
                                                            $cdpo_dob = '';

                                                            $doj_status = '';
                                                            $doj_remark = '';
                                                            $cdpo_doj = '';

                                                            $count = 0;
                                                            $sql_cdpo = "SELECT * FROM aww_doc_verify WHERE form_id='$form_id'";
                                                            $res_cdpo = mysqli_query($con, $sql_cdpo);
                                                            if ($row_cdpo = mysqli_fetch_assoc($res_cdpo)) {
                                                                $count++;

                                                                $filer_name_status = $row_cdpo['filer_name_status'];
                                                                $filer_name_remark = $row_cdpo['filer_name_remark'];

                                                                $dob_status = $row_cdpo['dob_status'];
                                                                $dob_remark = $row_cdpo['dob_remark'];
                                                                $cdpo_dob = $row_cdpo['cdpo_dob'];

                                                                $doj_status = $row_cdpo['doj_status'];
                                                                $cdpo_doj = $row_cdpo['cdpo_doj'];
                                                                $doj_remark = $row_cdpo['doj_remark'];
                                                            }

                                                            /* Fetch Step 3 */
                                                            $sql3 = "SELECT * FROM aww_step3 WHERE form_id='$form_id'";
                                                            $res3 = mysqli_query($con, $sql3);

                                                            while ($row3 = mysqli_fetch_assoc($res3)) {
                                                            }
                                                            ?>

                                                            <!--  Name ROW -->
                                                            <tr>
                                                                <td><?= $a++; ?></td>
                                                                <td>
                                                                    कार्यकर्त्री का नाम <br>
                                                                    माता का नाम <br>
                                                                    पिता का नाम <br>
                                                                    <?php
                                                                    if (!empty($row1['husb_name'])) {
                                                                    ?>
                                                                        पति का नाम
                                                                    <?php } ?>
                                                                </td>
                                                                <td>
                                                                    <input type="hidden" name="form_id" value="<?= $form_id; ?>">
                                                                    <input type="hidden" name="awc_code" value="<?= $awc_code; ?>">
                                                                    <input type="hidden" name="awc_name" value="<?= $awc_name; ?>">

                                                                    <input type="hidden" name="filer_name" value="<?php echo $row1['filer_name']; ?>">
                                                                    <?= htmlspecialchars($row1['filer_name']); ?><br>
                                                                    <?= htmlspecialchars($row1['moth_name']); ?><br>
                                                                    <?= htmlspecialchars($row1['fath_name']); ?><br>
                                                                    <?php
                                                                    if (!empty($row1['husb_name'])) {
                                                                        echo htmlspecialchars($row1['husb_name']);
                                                                    } ?>
                                                                </td>
                                                                <td>
                                                                    <?php if (!empty($filer_name_status)) { ?>
                                                                        <?= htmlspecialchars($filer_name_status); ?>
                                                                    <?php } else { ?>
                                                                        <span class="blink">! Not Filled</span>
                                                                    <?php } ?>
                                                                </td>
                                                                <td>
                                                                    <fieldset class="border-0">
                                                                        <label>
                                                                            <input type="radio" name="filer_name_status" value="पूर्णतः सही" required
                                                                                <?= ($filer_name_status === 'पूर्णतः सही') ? 'checked' : ''; ?>>
                                                                            पूर्णतः सही <i class="fa fa-circle text-success" aria-hidden="true"></i>
                                                                        </label><br>

                                                                        <label>
                                                                            <input type="radio" name="filer_name_status" value="जाँच योग्य"
                                                                                <?= ($filer_name_status === 'जाँच योग्य') ? 'checked' : ''; ?>>
                                                                            जाँच योग्य <i class="fa fa-circle text-warning" aria-hidden="true"></i>
                                                                        </label><br>

                                                                        <label>
                                                                            <input type="radio" name="filer_name_status" value="त्रुटिपूर्ण"
                                                                                <?= ($filer_name_status === 'त्रुटिपूर्ण') ? 'checked' : ''; ?>>
                                                                            त्रुटिपूर्ण <i class="fa fa-circle text-danger" aria-hidden="true"></i>
                                                                        </label>
                                                                    </fieldset>
                                                                </td>

                                                                <td>
                                                                    <textarea name="filer_name_remark"
                                                                        class="form-control mb-1 filer-remark"
                                                                        rows="3"><?= $filer_name_remark ?></textarea>

                                                                    <!-- <input type="text"
                                                                    name="cdpo_filer_name"
                                                                    class="form-control cdpo-filer-name d-none"
                                                                    value="<?php //echo $cdpo_filer_name 
                                                                            ?>"> -->
                                                                </td>
                                                            </tr>
                                                            <script>
                                                                document.addEventListener('DOMContentLoaded', function() {

                                                                    function handleChange(radio) {
                                                                        const row = radio.closest('tr');
                                                                        const remark = row.querySelector('.filer-remark');
                                                                        // const filerInput = row.querySelector('.cdpo-filer-name');

                                                                        if (radio.value === 'जाँच योग्य') {
                                                                            remark.required = true;
                                                                        } else if (radio.value === 'त्रुटिपूर्ण') {
                                                                            remark.required = true;
                                                                            // filerInput.classList.remove('d-none');
                                                                            // filerInput.required = true;
                                                                        } else {
                                                                            remark.required = false;
                                                                            // filerInput.classList.add('d-none');
                                                                            // filerInput.required = false;
                                                                            // filerInput.value = '';
                                                                        }
                                                                    }

                                                                    // On change
                                                                    document.querySelectorAll('input[name="filer_name_status"]').forEach(radio => {
                                                                        radio.addEventListener('change', function() {
                                                                            handleChange(this);
                                                                        });
                                                                    });

                                                                    // 🔥 On page load (when value already stored)
                                                                    document.querySelectorAll('input[name="filer_name_status"]:checked')
                                                                        .forEach(radio => handleChange(radio));

                                                                });
                                                            </script>

                                                            <!-- DOB ROW -->
                                                            <tr>
                                                                <td><?= $a++; ?></td>
                                                                <td>
                                                                    जन्म तिथि
                                                                </td>
                                                                <td>
                                                                    <input type="hidden" name="dob" value="<?= $dob; ?>">
                                                                    <?= htmlspecialchars($dob); ?><br>
                                                                    <span style="color: blue;">
                                                                        Age:
                                                                        <strong>
                                                                            <?php
                                                                            if (!empty($dob) && $dob !== '0000-00-00') {

                                                                                $dobDate  = new DateTime($dob);
                                                                                $asOnDate = new DateTime('2025-07-01');

                                                                                $diff = $dobDate->diff($asOnDate);

                                                                                echo $diff->y . " वर्ष, " . $diff->m . " माह, " . $diff->d . " दिन";
                                                                            } else {
                                                                                echo "N/A";
                                                                            }
                                                                            ?>
                                                                        </strong>
                                                                        <br>
                                                                        (as on 1-July-2025)
                                                                    </span>
                                                                </td>
                                                                <td>
                                                                    <?php if (!empty($dob_status)) { ?>
                                                                        <?= htmlspecialchars($dob_status); ?>
                                                                    <?php } else { ?>
                                                                        <span class="blink">! Not Filled</span>
                                                                    <?php } ?>
                                                                </td>
                                                                <td>
                                                                    <fieldset class="border-0">
                                                                        <label>
                                                                            <input type="radio" name="dob_status" value="पूर्णतः सही" required
                                                                                <?= ($dob_status === 'पूर्णतः सही') ? 'checked' : ''; ?>>
                                                                            पूर्णतः सही <i class="fa fa-circle text-success" aria-hidden="true"></i>
                                                                        </label><br>

                                                                        <label>
                                                                            <input type="radio" name="dob_status" value="जाँच योग्य"
                                                                                <?= ($dob_status === 'जाँच योग्य') ? 'checked' : ''; ?>>
                                                                            जाँच योग्य <i class="fa fa-circle text-warning" aria-hidden="true"></i>
                                                                        </label><br>

                                                                        <label>
                                                                            <input type="radio" name="dob_status" value="त्रुटिपूर्ण"
                                                                                <?= ($dob_status === 'त्रुटिपूर्ण') ? 'checked' : ''; ?>>
                                                                            त्रुटिपूर्ण <i class="fa fa-circle text-danger" aria-hidden="true"></i>
                                                                        </label>
                                                                    </fieldset>
                                                                </td>

                                                                <td>
                                                                    <textarea name="dob_remark"
                                                                        class="form-control mb-1 dob-remark"
                                                                        rows="3"><?= $dob_remark ?></textarea>

                                                                    <input type="date"
                                                                        name="cdpo_dob"
                                                                        class="form-control cdpo-dob-name d-none"
                                                                        value="<?= $cdpo_dob ?>">
                                                                </td>
                                                            </tr>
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


                                                            <!-- DOJ ROW -->
                                                            <tr>
                                                                <td><?= $a++; ?></td>
                                                                <td>
                                                                    योगदान तिथि
                                                                </td>
                                                                <td>
                                                                    <input type="hidden" name="doj" value="<?= $doj; ?>">
                                                                    <?= htmlspecialchars($doj); ?><br>
                                                                    <span style="color: blue;">
                                                                        Age:
                                                                        <strong>
                                                                            <?php
                                                                            if (!empty($doj) && $doj !== '0000-00-00') {

                                                                                $dojDate  = new DateTime($doj);
                                                                                $asOnDate = new DateTime('2025-07-01');

                                                                                $diff = $dojDate->diff($asOnDate);

                                                                                echo $diff->y . " वर्ष, " . $diff->m . " माह, " . $diff->d . " दिन";
                                                                            } else {
                                                                                echo "N/A";
                                                                            }
                                                                            ?>
                                                                        </strong>
                                                                        <br>
                                                                        (as on 1-July-2025)
                                                                    </span>
                                                                </td>
                                                                <td>
                                                                    <?php if (!empty($doj_status)) { ?>
                                                                        <?= htmlspecialchars($doj_status); ?>
                                                                    <?php } else { ?>
                                                                        <span class="blink">! Not Filled</span>
                                                                    <?php } ?>
                                                                </td>
                                                                <td>
                                                                    <fieldset class="border-0">
                                                                        <label>
                                                                            <input type="radio" name="doj_status" value="पूर्णतः सही" required
                                                                                <?= ($doj_status === 'पूर्णतः सही') ? 'checked' : ''; ?>>
                                                                            पूर्णतः सही <i class="fa fa-circle text-success" aria-hidden="true"></i>
                                                                        </label><br>

                                                                        <label>
                                                                            <input type="radio" name="doj_status" value="जाँच योग्य"
                                                                                <?= ($doj_status === 'जाँच योग्य') ? 'checked' : ''; ?>>
                                                                            जाँच योग्य <i class="fa fa-circle text-warning" aria-hidden="true"></i>
                                                                        </label><br>

                                                                        <label>
                                                                            <input type="radio" name="doj_status" value="त्रुटिपूर्ण"
                                                                                <?= ($doj_status === 'त्रुटिपूर्ण') ? 'checked' : ''; ?>>
                                                                            त्रुटिपूर्ण <i class="fa fa-circle text-danger" aria-hidden="true"></i>
                                                                        </label>
                                                                    </fieldset>
                                                                </td>
                                                                <td>
                                                                    <textarea name="doj_remark"
                                                                        class="form-control mb-1 doj-remark"
                                                                        rows="3"><?= $doj_remark ?></textarea>

                                                                    <input type="date"
                                                                        name="cdpo_doj"
                                                                        class="form-control cdpo-doj-name d-none"
                                                                        value="<?= $cdpo_doj ?>">
                                                                </td>
                                                            </tr>
                                                            <script>
                                                                document.addEventListener('DOMContentLoaded', function() {

                                                                    function handleChange(radio) {
                                                                        const row = radio.closest('tr');
                                                                        const remark = row.querySelector('.doj-remark');
                                                                        const dojInput = row.querySelector('.cdpo-doj-name');

                                                                        if (radio.value === 'जाँच योग्य') {
                                                                            remark.required = true;

                                                                            // 🔴 HIDE input box here
                                                                            dojInput.classList.add('d-none');
                                                                            dojInput.required = false;
                                                                            dojInput.value = '';

                                                                        } else if (radio.value === 'त्रुटिपूर्ण') {
                                                                            remark.required = true;

                                                                            dojInput.classList.remove('d-none');
                                                                            dojInput.required = true;

                                                                        } else {
                                                                            remark.required = false;

                                                                            dojInput.classList.add('d-none');
                                                                            dojInput.required = false;
                                                                            dojInput.value = '';
                                                                        }
                                                                    }

                                                                    // On change
                                                                    document.querySelectorAll('input[name="doj_status"]').forEach(radio => {
                                                                        radio.addEventListener('change', function() {
                                                                            handleChange(this);
                                                                        });
                                                                    });

                                                                    // On page load
                                                                    document.querySelectorAll('input[name="doj_status"]:checked')
                                                                        .forEach(radio => handleChange(radio));

                                                                });
                                                            </script>

                                                        </tbody>
                                                    </table>

                                                    <center>
                                                        <?php if ($count == 0) { ?>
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

                                    <?php if ($count != 0) { ?>
                                        <h4 class="mt-4 text-center" style="background-color: lightblue;">2. Verify Reservation Details</h4>
                                        <div class="table-responsive mt-2 border border-dark py-3">

                                            <table class="table table-striped table-bordered dt-responsive nowrap"
                                                style="border-collapse: collapse; border-spacing: 0; width: 100%; text-align: center;">
                                                <thead>
                                                    <tr>
                                                        <th>S.no</th>
                                                        <th>Category Name</th>
                                                        <th>Details Enter By AWW</th>
                                                        <th>DOC By AWW</th>
                                                        <th>DOC By CDPO</th>
                                                        <th>Current Status</th>
                                                        <th>Add Status</th>
                                                        <th>Remark</th>
                                                        <th>Action</th>
                                                    </tr>
                                                </thead>

                                                <tbody>
                                                    <?php
                                                    $a = 1;

                                                    $sql1 = "SELECT * FROM aww_step1 WHERE form_id='$form_id'";
                                                    $res1 = mysqli_query($con, $sql1);
                                                    if ($row1 = mysqli_fetch_assoc($res1)) {
                                                        $dob = $row1['dob'];
                                                        $doj = $row1['doj'];
                                                        $caste_cat = $row1['caste_cat'];
                                                        $awc_code = $row1['awc_code'];
                                                        $awc_name = $row1['awc_name'];
                                                    }

                                                    $sql_other1 = "SELECT * FROM aww_step1_other WHERE form_id='$form_id'";
                                                    $res_other1 = mysqli_query($con, $sql_other1);
                                                    if ($row_other1 = mysqli_fetch_assoc($res_other1)) {
                                                        $divyang = $row_other1['divyang'];
                                                        $senani = $row_other1['senani'];
                                                        $andolan = $row_other1['andolan'];
                                                        $state_award = $row_other1['state_award'];
                                                        $national_award = $row_other1['national_award'];
                                                    }

                                                    $filer_name_status = '';
                                                    $filer_name_remark = '';

                                                    $caste_status = '';
                                                    $caste_remark = '';
                                                    $cdpo_caste_img = '';

                                                    $doj_status = '';
                                                    $doj_remark = '';
                                                    $cdpo_doj = '';

                                                    $count = 0;
                                                    $sql_cdpo = "SELECT * FROM aww_doc_verify WHERE form_id='$form_id'";
                                                    $res_cdpo = mysqli_query($con, $sql_cdpo);
                                                    if ($row_cdpo = mysqli_fetch_assoc($res_cdpo)) {
                                                        $count++;

                                                        $filer_name_status = $row_cdpo['filer_name_status'];
                                                        $filer_name_remark = $row_cdpo['filer_name_remark'];

                                                        $caste_status = $row_cdpo['caste_status'];
                                                        $caste_remark = $row_cdpo['caste_remark'];
                                                        $cdpo_caste_img = $row_cdpo['cdpo_caste_img'];

                                                        $doj_status = $row_cdpo['doj_status'];
                                                        $cdpo_doj = $row_cdpo['cdpo_doj'];
                                                        $doj_remark = $row_cdpo['doj_remark'];
                                                    }

                                                    /* Fetch Step 3 */
                                                    $sql3 = "SELECT * FROM aww_step3 WHERE form_id='$form_id'";
                                                    $res3 = mysqli_query($con, $sql3);

                                                    while ($row3 = mysqli_fetch_assoc($res3)) {
                                                        $caste_img = $row3['caste_img'];
                                                        $senani_img = $row3['senani_img'];
                                                        $andolan_img = $row3['andolan_img'];
                                                        $state_award_img = $row3['state_award_img'];
                                                        $national_award_img = $row3['national_award_img'];
                                                    }
                                                    ?>
                                                    <!-- Caste ROW -->
                                                    <form action="" method="POST" enctype="multipart/form-data">
                                                        <tr>
                                                            <td><?= $a++; ?></td>
                                                            <td>
                                                                आरक्षित वर्ग
                                                            </td>
                                                            <td>
                                                                <select name="caste_category" class="form-select" required>
                                                                    <option value="" disabled <?php echo empty($caste_cat) ? 'selected' : ''; ?>>आरक्षित श्रेणी चुनें</option>
                                                                    <option value="UN" <?php echo ($caste_cat == 'UN') ? 'selected' : ''; ?>>अनारक्षित</option>
                                                                    <option value="SC" <?php echo ($caste_cat == 'SC') ? 'selected' : ''; ?>>अनुसूचित जाति</option>
                                                                    <option value="ST" <?php echo ($caste_cat == 'ST') ? 'selected' : ''; ?>>अनुसूचित जनजाति</option>
                                                                    <option value="OBC" <?php echo ($caste_cat == 'OBC') ? 'selected' : ''; ?>>अन्य पिछड़ा वर्ग</option>
                                                                </select>
                                                                <!-- <input type="hidden" name="caste_cat" value="<?= $caste_cat; ?>">
                                                                <?= htmlspecialchars($caste_cat); ?><br> -->
                                                            </td>
                                                            <td>
                                                                <?php
                                                                if ($caste_cat != 'UN') { ?>
                                                                    <iframe src="../assets/aww_doc/<?php echo $caste_img; ?>" style="width: 100%; height: 100%; border: none;"></iframe>
                                                                    <a href="../assets/aww_doc/<?= htmlspecialchars($caste_img); ?>" target="_blank" class="d-block text-center small mt-1"> View Full <i class="fa fa-external-link"></i>
                                                                    <?php
                                                                } else {
                                                                    echo "NA";
                                                                } ?>
                                                            </td>

                                                            <td>
                                                                <?php
                                                                if ($caste_cat != 'UN' && $cdpo_caste_img != '') { ?>
                                                                    <iframe src="../assets/aww_doc/<?php echo $cdpo_caste_img; ?>" style="width: 100%; height: 100%; border: none;"></iframe>
                                                                    <a href="../assets/aww_doc/<?= htmlspecialchars($cdpo_caste_img); ?>" target="_blank" class="d-block text-center small mt-1"> View Full <i class="fa fa-external-link"></i>
                                                                    <?php } else {
                                                                    echo "NA";
                                                                } ?>
                                                            </td>
                                                            <td>
                                                                <?php if (!empty($caste_status)) { ?>
                                                                    <?= htmlspecialchars($caste_status); ?>
                                                                <?php } else { ?>
                                                                    <span class="blink">! Not Filled</span>
                                                                <?php } ?>
                                                            </td>
                                                            <td>
                                                                <fieldset class="border-0">
                                                                    <label>
                                                                        <input type="radio" name="caste_status" value="पूर्णतः सही" required
                                                                            <?= ($caste_status === 'पूर्णतः सही') ? 'checked' : ''; ?>>
                                                                        पूर्णतः सही <i class="fa fa-circle text-success" aria-hidden="true"></i>
                                                                    </label><br>

                                                                    <label>
                                                                        <input type="radio" name="caste_status" value="जाँच योग्य"
                                                                            <?= ($caste_status === 'जाँच योग्य') ? 'checked' : ''; ?>>
                                                                        जाँच योग्य <i class="fa fa-circle text-warning" aria-hidden="true"></i>
                                                                    </label><br>

                                                                    <label>
                                                                        <input type="radio" name="caste_status" value="त्रुटिपूर्ण"
                                                                            <?= ($caste_status === 'त्रुटिपूर्ण') ? 'checked' : ''; ?>>
                                                                        त्रुटिपूर्ण <i class="fa fa-circle text-danger" aria-hidden="true"></i>
                                                                    </label>
                                                                </fieldset>
                                                            </td>

                                                            <td>
                                                                <textarea name="caste_remark"
                                                                    class="form-control mb-1 caste-remark"
                                                                    rows="3"><?= $caste_remark ?></textarea>

                                                                <input type="file" accept=".jpg,.jpeg,.png,image/jpeg,image/png" name="cdpo_caste_img"
                                                                    id="cdpo_caste_img" onchange="cdpo_caste_img_val()"
                                                                    class="form-control cdpo-caste-img d-none">
                                                            </td>
                                                            <td>
                                                                <center>
                                                                    <input type="submit" class="btn btn-primary"
                                                                        value="Submit" name="sub_cdpo_caste_img">
                                                                </center>
                                                            </td>
                                                        </tr>
                                                        <?php
                                                        if (isset($_POST['sub_cdpo_caste_img'])) {

                                                            $caste_remark = $_POST['caste_remark'];
                                                            $caste_status = $_POST['caste_status'];

                                                            $user_ip = $_SERVER['REMOTE_ADDR'];
                                                            date_default_timezone_set("Asia/Calcutta");
                                                            $date = date('Y-m-d H:i:s');

                                                            $originalName = $_FILES["cdpo_caste_img"]["name"];
                                                            $ext = pathinfo($originalName, PATHINFO_EXTENSION); // safer than explode
                                                            $cdpo_caste_img = rand(1000, 99999999999) . '.' . strtolower($ext);
                                                            move_uploaded_file($_FILES["cdpo_caste_img"]["tmp_name"], "../assets/aww_doc/" . $cdpo_caste_img);


                                                            $sql1 = "update aww_doc_verify set caste_status='$caste_status', caste_remark='$caste_remark', cdpo_caste_img='$cdpo_caste_img' where form_id='$form_id'";
                                                            // $sql2 = "INSERT INTO aww_log ( id, form_id, action, fill_by, user_ip, date ) VALUES(NULL, '$form_id', 'Appointment Image Submit', 'Center', '$user_ip', '$date')";

                                                            if (mysqli_query($con, $sql1)) {
                                                                echo "<script>alert('Your! Appointmnet Letter is Uploaded Successfully...')</script>";
                                                                echo "<script>window.open('aww_step1_verify.php','_self')</script>";
                                                            } else {
                                                                echo "<script>alert('Something went Wrong... please logout and try again')</script>";
                                                                echo "<script>window.open('aww_step1_verify.php','_self')</script>";
                                                            }
                                                        }
                                                        ?>
                                                        <script>
                                                            cdpo_caste_img_val = () => {
                                                                const fi = document.getElementById('cdpo_caste_img');
                                                                // Check if any file is selected.
                                                                if (fi.files.length > 0) {
                                                                    for (const i = 0; i <= fi.files.length - 1; i++) {

                                                                        const fsize = fi.files.item(i).size;
                                                                        const file = Math.round((fsize / 1024));
                                                                        // The size of the file.
                                                                        if (file >= 1024) {
                                                                            alert(
                                                                                "File too Big, please select a file less than 1MB");
                                                                            window.location.replace("aww_step1_verify.php");
                                                                        } else if (file < 100) {
                                                                            alert(
                                                                                "File too small, please select a file greater than 100 kb");
                                                                            window.location.replace("aww_step1_verify.php");
                                                                        } else {
                                                                            document.getElementById('size').innerHTML = '<b>' +
                                                                                file + '</b> KB';
                                                                        }
                                                                    }
                                                                }
                                                            }
                                                        </script>
                                                        <script>
                                                            document.addEventListener('DOMContentLoaded', function() {

                                                                function handleChange(radio) {
                                                                    const row = radio.closest('tr');
                                                                    const remark = row.querySelector('.caste-remark');
                                                                    const dobInput = row.querySelector('.cdpo-caste-img');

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
                                                                document.querySelectorAll('input[name="caste_status"]').forEach(radio => {
                                                                    radio.addEventListener('change', function() {
                                                                        handleChange(this);
                                                                    });
                                                                });

                                                                // On page load (saved value)
                                                                document.querySelectorAll('input[name="caste_status"]:checked')
                                                                    .forEach(radio => handleChange(radio));

                                                            });
                                                        </script>
                                                    </form>
                                                    <form action="" method="POST" enctype="multipart/form-data">
                                                        <tr>
                                                            <td><?= $a++; ?></td>
                                                            <td>
                                                                दिव्यांग श्रेणी
                                                            </td>
                                                            <td>
                                                                <select name="divyang" class="form-select" id="divyangSelect" required
                                                                    onchange="toggleDivyangCategory()">
                                                                    <option value="" disabled <?php echo empty($divyang) ? 'selected' : ''; ?>>चुनें</option>
                                                                    <option value="Yes" <?php echo ($divyang != 'No' && $divyang != '') ? 'selected' : ''; ?>>Yes</option>
                                                                    <option value="No" <?php echo ($divyang == 'No') ? 'selected' : ''; ?>>No</option>
                                                                </select><br>
                                                                <select name="divyang_ment" class="form-select" id="divyangCategoryRow">
                                                                    <option value="" selected disabled>Choose Divyang category/दिव्यांग
                                                                        श्रेणी चुनें</option>
                                                                    <option value="PB" <?php echo ($divyang == 'PB') ? 'selected' : ''; ?>>P.B./पी0बी0</option>
                                                                    <option value="PD" <?php echo ($divyang == 'PD') ? 'selected' : ''; ?>>P.D./पी0डी0</option>
                                                                    <option value="OA" <?php echo ($divyang == 'OA') ? 'selected' : ''; ?>>O.A./ओ0ए0</option>
                                                                    <option value="OL" <?php echo ($divyang == 'OL') ? 'selected' : ''; ?>>O.L./ओ0एल0</option>
                                                                    <option value="BL" <?php echo ($divyang == 'BL') ? 'selected' : ''; ?>>B.L./बी0एल0</option>
                                                                    <option value="Bahu-Divyang" <?php echo ($divyang == 'Bahu-Divyang') ? 'selected' : ''; ?>>बहु
                                                                        दिव्यांगता (आंशिक बधिर, आंशिक दृष्टिहीनता, थैलीसीमिया,
                                                                        हीमोफिलिया)</option>
                                                                </select>
                                                                <!-- <input type="hidden" name="caste_cat" value="<?= $caste_cat; ?>">
                                                                <?= htmlspecialchars($caste_cat); ?><br> -->
                                                                <script>
                                                                    function toggleDivyangCategory() {
                                                                        var divyangValue = document.getElementById('divyangSelect').value;
                                                                        var categoryValue = document.getElementById('divyangCategoryRow');
                                                                        categoryValue.style.display = (divyangValue === 'Yes') ? 'flex' : 'none';
                                                                    }

                                                                    // Auto-show on page load if already selected "Yes"
                                                                    window.onload = toggleDivyangCategory;
                                                                </script>
                                                            </td>
                                                            <td>
                                                                <?php
                                                                if ($caste_cat != 'UN') { ?>
                                                                    <iframe src="../assets/aww_doc/<?php echo $caste_img; ?>" style="width: 100%; height: 100%; border: none;"></iframe>
                                                                    <a href="../assets/aww_doc/<?= htmlspecialchars($caste_img); ?>" target="_blank" class="d-block text-center small mt-1"> View Full <i class="fa fa-external-link"></i>
                                                                    <?php
                                                                } else {
                                                                    echo "NA";
                                                                } ?>
                                                            </td>

                                                            <td>
                                                                <?php
                                                                if ($caste_cat != 'UN' && $cdpo_caste_img != '') { ?>
                                                                    <iframe src="../assets/aww_doc/<?php echo $cdpo_caste_img; ?>" style="width: 100%; height: 100%; border: none;"></iframe>
                                                                    <a href="../assets/aww_doc/<?= htmlspecialchars($cdpo_caste_img); ?>" target="_blank" class="d-block text-center small mt-1"> View Full <i class="fa fa-external-link"></i>
                                                                    <?php } else {
                                                                    echo "NA";
                                                                } ?>
                                                            </td>
                                                            <td>
                                                                <?php if (!empty($caste_status)) { ?>
                                                                    <?= htmlspecialchars($caste_status); ?>
                                                                <?php } else { ?>
                                                                    <span class="blink">! Not Filled</span>
                                                                <?php } ?>
                                                            </td>
                                                            <td>
                                                                <fieldset class="border-0">
                                                                    <label>
                                                                        <input type="radio" name="caste_status" value="पूर्णतः सही" required
                                                                            <?= ($caste_status === 'पूर्णतः सही') ? 'checked' : ''; ?>>
                                                                        पूर्णतः सही <i class="fa fa-circle text-success" aria-hidden="true"></i>
                                                                    </label><br>

                                                                    <label>
                                                                        <input type="radio" name="caste_status" value="जाँच योग्य"
                                                                            <?= ($caste_status === 'जाँच योग्य') ? 'checked' : ''; ?>>
                                                                        जाँच योग्य <i class="fa fa-circle text-warning" aria-hidden="true"></i>
                                                                    </label><br>

                                                                    <label>
                                                                        <input type="radio" name="caste_status" value="त्रुटिपूर्ण"
                                                                            <?= ($caste_status === 'त्रुटिपूर्ण') ? 'checked' : ''; ?>>
                                                                        त्रुटिपूर्ण <i class="fa fa-circle text-danger" aria-hidden="true"></i>
                                                                    </label>
                                                                </fieldset>
                                                            </td>

                                                            <td>
                                                                <textarea name="caste_remark"
                                                                    class="form-control mb-1 caste-remark"
                                                                    rows="3"><?= $caste_remark ?></textarea>

                                                                <input type="file" accept=".jpg,.jpeg,.png,image/jpeg,image/png" name="cdpo_caste_img"
                                                                    id="cdpo_caste_img" onchange="cdpo_caste_img_val()"
                                                                    class="form-control cdpo-caste-img d-none">
                                                            </td>
                                                            <td>
                                                                <center>
                                                                    <input type="submit" class="btn btn-primary"
                                                                        value="Submit" name="sub_cdpo_caste_img">
                                                                </center>
                                                            </td>
                                                        </tr>
                                                        <?php
                                                        if (isset($_POST['sub_cdpo_caste_img'])) {

                                                            $caste_remark = $_POST['caste_remark'];
                                                            $caste_status = $_POST['caste_status'];

                                                            $user_ip = $_SERVER['REMOTE_ADDR'];
                                                            date_default_timezone_set("Asia/Calcutta");
                                                            $date = date('Y-m-d H:i:s');

                                                            $originalName = $_FILES["cdpo_caste_img"]["name"];
                                                            $ext = pathinfo($originalName, PATHINFO_EXTENSION); // safer than explode
                                                            $cdpo_caste_img = rand(1000, 99999999999) . '.' . strtolower($ext);
                                                            move_uploaded_file($_FILES["cdpo_caste_img"]["tmp_name"], "../assets/aww_doc/" . $cdpo_caste_img);


                                                            $sql1 = "update aww_doc_verify set caste_status='$caste_status', caste_remark='$caste_remark', cdpo_caste_img='$cdpo_caste_img' where form_id='$form_id'";
                                                            // $sql2 = "INSERT INTO aww_log ( id, form_id, action, fill_by, user_ip, date ) VALUES(NULL, '$form_id', 'Appointment Image Submit', 'Center', '$user_ip', '$date')";

                                                            if (mysqli_query($con, $sql1)) {
                                                                echo "<script>alert('Your! Appointmnet Letter is Uploaded Successfully...')</script>";
                                                                echo "<script>window.open('aww_step1_verify.php','_self')</script>";
                                                            } else {
                                                                echo "<script>alert('Something went Wrong... please logout and try again')</script>";
                                                                echo "<script>window.open('aww_step1_verify.php','_self')</script>";
                                                            }
                                                        }
                                                        ?>
                                                        <script>
                                                            cdpo_caste_img_val = () => {
                                                                const fi = document.getElementById('cdpo_caste_img');
                                                                // Check if any file is selected.
                                                                if (fi.files.length > 0) {
                                                                    for (const i = 0; i <= fi.files.length - 1; i++) {

                                                                        const fsize = fi.files.item(i).size;
                                                                        const file = Math.round((fsize / 1024));
                                                                        // The size of the file.
                                                                        if (file >= 1024) {
                                                                            alert(
                                                                                "File too Big, please select a file less than 1MB");
                                                                            window.location.replace("aww_step1_verify.php");
                                                                        } else if (file < 100) {
                                                                            alert(
                                                                                "File too small, please select a file greater than 100 kb");
                                                                            window.location.replace("aww_step1_verify.php");
                                                                        } else {
                                                                            document.getElementById('size').innerHTML = '<b>' +
                                                                                file + '</b> KB';
                                                                        }
                                                                    }
                                                                }
                                                            }
                                                        </script>
                                                        <script>
                                                            document.addEventListener('DOMContentLoaded', function() {

                                                                function handleChange(radio) {
                                                                    const row = radio.closest('tr');
                                                                    const remark = row.querySelector('.caste-remark');
                                                                    const dobInput = row.querySelector('.cdpo-caste-img');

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
                                                                document.querySelectorAll('input[name="caste_status"]').forEach(radio => {
                                                                    radio.addEventListener('change', function() {
                                                                        handleChange(this);
                                                                    });
                                                                });

                                                                // On page load (saved value)
                                                                document.querySelectorAll('input[name="caste_status"]:checked')
                                                                    .forEach(radio => handleChange(radio));

                                                            });
                                                        </script>
                                                    </form>
                                                    <form action="" method="POST" enctype="multipart/form-data">
                                                        <tr>
                                                            <td><?= $a++; ?></td>
                                                            <td>
                                                                स्वतंत्रता संग्राम सेनानी
                                                            </td>
                                                            <td>
                                                                <select name="senani" class="form-select" required>
                                                                    <option value="" disabled <?php echo empty($senani) ? 'selected' : ''; ?>>चुनें</option>
                                                                    <option value="Yes" <?php echo ($senani == 'Yes') ? 'selected' : ''; ?>>Yes</option>
                                                                    <option value="No" <?php echo ($senani == 'No') ? 'selected' : ''; ?>>No</option>
                                                                </select>
                                                                <!-- <input type="hidden" name="caste_cat" value="<?= $caste_cat; ?>">
                                                                <?= htmlspecialchars($caste_cat); ?><br> -->
                                                            </td>
                                                            <td>
                                                                <?php
                                                                if ($senani == 'Yes') { ?>
                                                                    <iframe src="../assets/aww_doc/<?php echo $senani_img; ?>" style="width: 100%; height: 100%; border: none;"></iframe>
                                                                    <a href="../assets/aww_doc/<?= htmlspecialchars($senani_img); ?>" target="_blank" class="d-block text-center small mt-1"> View Full <i class="fa fa-external-link"></i>
                                                                    <?php
                                                                } else {
                                                                    echo "NA";
                                                                } ?>
                                                            </td>

                                                            <td>
                                                                <?php
                                                                if ($caste_cat != 'UN' && $cdpo_caste_img != '') { ?>
                                                                    <iframe src="../assets/aww_doc/<?php echo $cdpo_caste_img; ?>" style="width: 100%; height: 100%; border: none;"></iframe>
                                                                    <a href="../assets/aww_doc/<?= htmlspecialchars($cdpo_caste_img); ?>" target="_blank" class="d-block text-center small mt-1"> View Full <i class="fa fa-external-link"></i>
                                                                    <?php } else {
                                                                    echo "NA";
                                                                } ?>
                                                            </td>
                                                            <td>
                                                                <?php if (!empty($caste_status)) { ?>
                                                                    <?= htmlspecialchars($caste_status); ?>
                                                                <?php } else { ?>
                                                                    <span class="blink">! Not Filled</span>
                                                                <?php } ?>
                                                            </td>
                                                            <td>
                                                                <fieldset class="border-0">
                                                                    <label>
                                                                        <input type="radio" name="caste_status" value="पूर्णतः सही" required
                                                                            <?= ($caste_status === 'पूर्णतः सही') ? 'checked' : ''; ?>>
                                                                        पूर्णतः सही <i class="fa fa-circle text-success" aria-hidden="true"></i>
                                                                    </label><br>

                                                                    <label>
                                                                        <input type="radio" name="caste_status" value="जाँच योग्य"
                                                                            <?= ($caste_status === 'जाँच योग्य') ? 'checked' : ''; ?>>
                                                                        जाँच योग्य <i class="fa fa-circle text-warning" aria-hidden="true"></i>
                                                                    </label><br>

                                                                    <label>
                                                                        <input type="radio" name="caste_status" value="त्रुटिपूर्ण"
                                                                            <?= ($caste_status === 'त्रुटिपूर्ण') ? 'checked' : ''; ?>>
                                                                        त्रुटिपूर्ण <i class="fa fa-circle text-danger" aria-hidden="true"></i>
                                                                    </label>
                                                                </fieldset>
                                                            </td>

                                                            <td>
                                                                <textarea name="caste_remark"
                                                                    class="form-control mb-1 caste-remark"
                                                                    rows="3"><?= $caste_remark ?></textarea>

                                                                <input type="file" accept=".jpg,.jpeg,.png,image/jpeg,image/png" name="cdpo_caste_img"
                                                                    id="cdpo_caste_img" onchange="cdpo_caste_img_val()"
                                                                    class="form-control cdpo-caste-img d-none">
                                                            </td>
                                                            <td>
                                                                <center>
                                                                    <input type="submit" class="btn btn-primary"
                                                                        value="Submit" name="sub_cdpo_caste_img">
                                                                </center>
                                                            </td>
                                                        </tr>
                                                        <?php
                                                        if (isset($_POST['sub_cdpo_caste_img'])) {

                                                            $caste_remark = $_POST['caste_remark'];
                                                            $caste_status = $_POST['caste_status'];

                                                            $user_ip = $_SERVER['REMOTE_ADDR'];
                                                            date_default_timezone_set("Asia/Calcutta");
                                                            $date = date('Y-m-d H:i:s');

                                                            $originalName = $_FILES["cdpo_caste_img"]["name"];
                                                            $ext = pathinfo($originalName, PATHINFO_EXTENSION); // safer than explode
                                                            $cdpo_caste_img = rand(1000, 99999999999) . '.' . strtolower($ext);
                                                            move_uploaded_file($_FILES["cdpo_caste_img"]["tmp_name"], "../assets/aww_doc/" . $cdpo_caste_img);


                                                            $sql1 = "update aww_doc_verify set caste_status='$caste_status', caste_remark='$caste_remark', cdpo_caste_img='$cdpo_caste_img' where form_id='$form_id'";
                                                            // $sql2 = "INSERT INTO aww_log ( id, form_id, action, fill_by, user_ip, date ) VALUES(NULL, '$form_id', 'Appointment Image Submit', 'Center', '$user_ip', '$date')";

                                                            if (mysqli_query($con, $sql1)) {
                                                                echo "<script>alert('Your! Appointmnet Letter is Uploaded Successfully...')</script>";
                                                                echo "<script>window.open('aww_step1_verify.php','_self')</script>";
                                                            } else {
                                                                echo "<script>alert('Something went Wrong... please logout and try again')</script>";
                                                                echo "<script>window.open('aww_step1_verify.php','_self')</script>";
                                                            }
                                                        }
                                                        ?>
                                                        <script>
                                                            cdpo_caste_img_val = () => {
                                                                const fi = document.getElementById('cdpo_caste_img');
                                                                // Check if any file is selected.
                                                                if (fi.files.length > 0) {
                                                                    for (const i = 0; i <= fi.files.length - 1; i++) {

                                                                        const fsize = fi.files.item(i).size;
                                                                        const file = Math.round((fsize / 1024));
                                                                        // The size of the file.
                                                                        if (file >= 1024) {
                                                                            alert(
                                                                                "File too Big, please select a file less than 1MB");
                                                                            window.location.replace("aww_step1_verify.php");
                                                                        } else if (file < 100) {
                                                                            alert(
                                                                                "File too small, please select a file greater than 100 kb");
                                                                            window.location.replace("aww_step1_verify.php");
                                                                        } else {
                                                                            document.getElementById('size').innerHTML = '<b>' +
                                                                                file + '</b> KB';
                                                                        }
                                                                    }
                                                                }
                                                            }
                                                        </script>
                                                        <script>
                                                            document.addEventListener('DOMContentLoaded', function() {

                                                                function handleChange(radio) {
                                                                    const row = radio.closest('tr');
                                                                    const remark = row.querySelector('.caste-remark');
                                                                    const dobInput = row.querySelector('.cdpo-caste-img');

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
                                                                document.querySelectorAll('input[name="caste_status"]').forEach(radio => {
                                                                    radio.addEventListener('change', function() {
                                                                        handleChange(this);
                                                                    });
                                                                });

                                                                // On page load (saved value)
                                                                document.querySelectorAll('input[name="caste_status"]:checked')
                                                                    .forEach(radio => handleChange(radio));

                                                            });
                                                        </script>
                                                    </form>
                                                    <form action="" method="POST" enctype="multipart/form-data">
                                                        <tr>
                                                            <td><?= $a++; ?></td>
                                                            <td>
                                                                राज्य आंदोलनकारी
                                                            </td>
                                                            <td>
                                                                <select name="andolan" class="form-select" required>
                                                                    <option value="" disabled <?php echo empty($andolan) ? 'selected' : ''; ?>>चुनें</option>
                                                                    <option value="Yes" <?php echo ($andolan == 'Yes') ? 'selected' : ''; ?>>Yes</option>
                                                                    <option value="No" <?php echo ($andolan == 'No') ? 'selected' : ''; ?>>No</option>
                                                                </select>
                                                                <!-- <input type="hidden" name="caste_cat" value="<?= $caste_cat; ?>">
                                                                <?= htmlspecialchars($caste_cat); ?><br> -->
                                                            </td>
                                                            <td>
                                                                <?php
                                                                if ($andolan == 'Yes') { ?>
                                                                    <iframe src="../assets/aww_doc/<?php echo $andolan_img; ?>" style="width: 100%; height: 100%; border: none;"></iframe>
                                                                    <a href="../assets/aww_doc/<?= htmlspecialchars($andolan_img); ?>" target="_blank" class="d-block text-center small mt-1"> View Full <i class="fa fa-external-link"></i>
                                                                    <?php
                                                                } else {
                                                                    echo "NA";
                                                                } ?>
                                                            </td>

                                                            <td>
                                                                <?php
                                                                if ($caste_cat != 'UN' && $cdpo_caste_img != '') { ?>
                                                                    <iframe src="../assets/aww_doc/<?php echo $cdpo_caste_img; ?>" style="width: 100%; height: 100%; border: none;"></iframe>
                                                                    <a href="../assets/aww_doc/<?= htmlspecialchars($cdpo_caste_img); ?>" target="_blank" class="d-block text-center small mt-1"> View Full <i class="fa fa-external-link"></i>
                                                                    <?php } else {
                                                                    echo "NA";
                                                                } ?>
                                                            </td>
                                                            <td>
                                                                <?php if (!empty($caste_status)) { ?>
                                                                    <?= htmlspecialchars($caste_status); ?>
                                                                <?php } else { ?>
                                                                    <span class="blink">! Not Filled</span>
                                                                <?php } ?>
                                                            </td>
                                                            <td>
                                                                <fieldset class="border-0">
                                                                    <label>
                                                                        <input type="radio" name="caste_status" value="पूर्णतः सही" required
                                                                            <?= ($caste_status === 'पूर्णतः सही') ? 'checked' : ''; ?>>
                                                                        पूर्णतः सही <i class="fa fa-circle text-success" aria-hidden="true"></i>
                                                                    </label><br>

                                                                    <label>
                                                                        <input type="radio" name="caste_status" value="जाँच योग्य"
                                                                            <?= ($caste_status === 'जाँच योग्य') ? 'checked' : ''; ?>>
                                                                        जाँच योग्य <i class="fa fa-circle text-warning" aria-hidden="true"></i>
                                                                    </label><br>

                                                                    <label>
                                                                        <input type="radio" name="caste_status" value="त्रुटिपूर्ण"
                                                                            <?= ($caste_status === 'त्रुटिपूर्ण') ? 'checked' : ''; ?>>
                                                                        त्रुटिपूर्ण <i class="fa fa-circle text-danger" aria-hidden="true"></i>
                                                                    </label>
                                                                </fieldset>
                                                            </td>

                                                            <td>
                                                                <textarea name="caste_remark"
                                                                    class="form-control mb-1 caste-remark"
                                                                    rows="3"><?= $caste_remark ?></textarea>

                                                                <input type="file" accept=".jpg,.jpeg,.png,image/jpeg,image/png" name="cdpo_caste_img"
                                                                    id="cdpo_caste_img" onchange="cdpo_caste_img_val()"
                                                                    class="form-control cdpo-caste-img d-none">
                                                            </td>
                                                            <td>
                                                                <center>
                                                                    <input type="submit" class="btn btn-primary"
                                                                        value="Submit" name="sub_cdpo_caste_img">
                                                                </center>
                                                            </td>
                                                        </tr>
                                                        <?php
                                                        if (isset($_POST['sub_cdpo_caste_img'])) {

                                                            $caste_remark = $_POST['caste_remark'];
                                                            $caste_status = $_POST['caste_status'];

                                                            $user_ip = $_SERVER['REMOTE_ADDR'];
                                                            date_default_timezone_set("Asia/Calcutta");
                                                            $date = date('Y-m-d H:i:s');

                                                            $originalName = $_FILES["cdpo_caste_img"]["name"];
                                                            $ext = pathinfo($originalName, PATHINFO_EXTENSION); // safer than explode
                                                            $cdpo_caste_img = rand(1000, 99999999999) . '.' . strtolower($ext);
                                                            move_uploaded_file($_FILES["cdpo_caste_img"]["tmp_name"], "../assets/aww_doc/" . $cdpo_caste_img);


                                                            $sql1 = "update aww_doc_verify set caste_status='$caste_status', caste_remark='$caste_remark', cdpo_caste_img='$cdpo_caste_img' where form_id='$form_id'";
                                                            // $sql2 = "INSERT INTO aww_log ( id, form_id, action, fill_by, user_ip, date ) VALUES(NULL, '$form_id', 'Appointment Image Submit', 'Center', '$user_ip', '$date')";

                                                            if (mysqli_query($con, $sql1)) {
                                                                echo "<script>alert('Your! Appointmnet Letter is Uploaded Successfully...')</script>";
                                                                echo "<script>window.open('aww_step1_verify.php','_self')</script>";
                                                            } else {
                                                                echo "<script>alert('Something went Wrong... please logout and try again')</script>";
                                                                echo "<script>window.open('aww_step1_verify.php','_self')</script>";
                                                            }
                                                        }
                                                        ?>
                                                        <script>
                                                            cdpo_caste_img_val = () => {
                                                                const fi = document.getElementById('cdpo_caste_img');
                                                                // Check if any file is selected.
                                                                if (fi.files.length > 0) {
                                                                    for (const i = 0; i <= fi.files.length - 1; i++) {

                                                                        const fsize = fi.files.item(i).size;
                                                                        const file = Math.round((fsize / 1024));
                                                                        // The size of the file.
                                                                        if (file >= 1024) {
                                                                            alert(
                                                                                "File too Big, please select a file less than 1MB");
                                                                            window.location.replace("aww_step1_verify.php");
                                                                        } else if (file < 100) {
                                                                            alert(
                                                                                "File too small, please select a file greater than 100 kb");
                                                                            window.location.replace("aww_step1_verify.php");
                                                                        } else {
                                                                            document.getElementById('size').innerHTML = '<b>' +
                                                                                file + '</b> KB';
                                                                        }
                                                                    }
                                                                }
                                                            }
                                                        </script>
                                                        <script>
                                                            document.addEventListener('DOMContentLoaded', function() {

                                                                function handleChange(radio) {
                                                                    const row = radio.closest('tr');
                                                                    const remark = row.querySelector('.caste-remark');
                                                                    const dobInput = row.querySelector('.cdpo-caste-img');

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
                                                                document.querySelectorAll('input[name="caste_status"]').forEach(radio => {
                                                                    radio.addEventListener('change', function() {
                                                                        handleChange(this);
                                                                    });
                                                                });

                                                                // On page load (saved value)
                                                                document.querySelectorAll('input[name="caste_status"]:checked')
                                                                    .forEach(radio => handleChange(radio));

                                                            });
                                                        </script>
                                                    </form>
                                                    <form action="" method="POST" enctype="multipart/form-data">
                                                        <tr>
                                                            <td><?= $a++; ?></td>
                                                            <td>
                                                                राज्य आंगनवाड़ी कार्यकर्त्री पुरस्कार
                                                            </td>
                                                            <td>
                                                                <select name="state_award" class="form-select" required>
                                                                    <option value="" disabled <?php echo empty($state_award) ? 'selected' : ''; ?>>चुनें</option>
                                                                    <option value="Yes" <?php echo ($state_award == 'Yes') ? 'selected' : ''; ?>>Yes</option>
                                                                    <option value="No" <?php echo ($state_award == 'No') ? 'selected' : ''; ?>>No</option>
                                                                </select>
                                                                <!-- <input type="hidden" name="caste_cat" value="<?= $caste_cat; ?>">
                                                                <?= htmlspecialchars($caste_cat); ?><br> -->
                                                            </td>
                                                            <td>
                                                                <?php
                                                                if ($state_award == 'Yes') { ?>
                                                                    <iframe src="../assets/aww_doc/<?php echo $state_award_img; ?>" style="width: 100%; height: 100%; border: none;"></iframe>
                                                                    <a href="../assets/aww_doc/<?= htmlspecialchars($state_award_img); ?>" target="_blank" class="d-block text-center small mt-1"> View Full <i class="fa fa-external-link"></i>
                                                                    <?php
                                                                } else {
                                                                    echo "NA";
                                                                } ?>
                                                            </td>

                                                            <td>
                                                                <?php
                                                                if ($caste_cat != 'UN' && $cdpo_caste_img != '') { ?>
                                                                    <iframe src="../assets/aww_doc/<?php echo $cdpo_caste_img; ?>" style="width: 100%; height: 100%; border: none;"></iframe>
                                                                    <a href="../assets/aww_doc/<?= htmlspecialchars($cdpo_caste_img); ?>" target="_blank" class="d-block text-center small mt-1"> View Full <i class="fa fa-external-link"></i>
                                                                    <?php } else {
                                                                    echo "NA";
                                                                } ?>
                                                            </td>
                                                            <td>
                                                                <?php if (!empty($caste_status)) { ?>
                                                                    <?= htmlspecialchars($caste_status); ?>
                                                                <?php } else { ?>
                                                                    <span class="blink">! Not Filled</span>
                                                                <?php } ?>
                                                            </td>
                                                            <td>
                                                                <fieldset class="border-0">
                                                                    <label>
                                                                        <input type="radio" name="caste_status" value="पूर्णतः सही" required
                                                                            <?= ($caste_status === 'पूर्णतः सही') ? 'checked' : ''; ?>>
                                                                        पूर्णतः सही <i class="fa fa-circle text-success" aria-hidden="true"></i>
                                                                    </label><br>

                                                                    <label>
                                                                        <input type="radio" name="caste_status" value="जाँच योग्य"
                                                                            <?= ($caste_status === 'जाँच योग्य') ? 'checked' : ''; ?>>
                                                                        जाँच योग्य <i class="fa fa-circle text-warning" aria-hidden="true"></i>
                                                                    </label><br>

                                                                    <label>
                                                                        <input type="radio" name="caste_status" value="त्रुटिपूर्ण"
                                                                            <?= ($caste_status === 'त्रुटिपूर्ण') ? 'checked' : ''; ?>>
                                                                        त्रुटिपूर्ण <i class="fa fa-circle text-danger" aria-hidden="true"></i>
                                                                    </label>
                                                                </fieldset>
                                                            </td>

                                                            <td>
                                                                <textarea name="caste_remark"
                                                                    class="form-control mb-1 caste-remark"
                                                                    rows="3"><?= $caste_remark ?></textarea>

                                                                <input type="file" accept=".jpg,.jpeg,.png,image/jpeg,image/png" name="cdpo_caste_img"
                                                                    id="cdpo_caste_img" onchange="cdpo_caste_img_val()"
                                                                    class="form-control cdpo-caste-img d-none">
                                                            </td>
                                                            <td>
                                                                <center>
                                                                    <input type="submit" class="btn btn-primary"
                                                                        value="Submit" name="sub_cdpo_caste_img">
                                                                </center>
                                                            </td>
                                                        </tr>
                                                        <?php
                                                        if (isset($_POST['sub_cdpo_caste_img'])) {

                                                            $caste_remark = $_POST['caste_remark'];
                                                            $caste_status = $_POST['caste_status'];

                                                            $user_ip = $_SERVER['REMOTE_ADDR'];
                                                            date_default_timezone_set("Asia/Calcutta");
                                                            $date = date('Y-m-d H:i:s');

                                                            $originalName = $_FILES["cdpo_caste_img"]["name"];
                                                            $ext = pathinfo($originalName, PATHINFO_EXTENSION); // safer than explode
                                                            $cdpo_caste_img = rand(1000, 99999999999) . '.' . strtolower($ext);
                                                            move_uploaded_file($_FILES["cdpo_caste_img"]["tmp_name"], "../assets/aww_doc/" . $cdpo_caste_img);


                                                            $sql1 = "update aww_doc_verify set caste_status='$caste_status', caste_remark='$caste_remark', cdpo_caste_img='$cdpo_caste_img' where form_id='$form_id'";
                                                            // $sql2 = "INSERT INTO aww_log ( id, form_id, action, fill_by, user_ip, date ) VALUES(NULL, '$form_id', 'Appointment Image Submit', 'Center', '$user_ip', '$date')";

                                                            if (mysqli_query($con, $sql1)) {
                                                                echo "<script>alert('Your! Appointmnet Letter is Uploaded Successfully...')</script>";
                                                                echo "<script>window.open('aww_step1_verify.php','_self')</script>";
                                                            } else {
                                                                echo "<script>alert('Something went Wrong... please logout and try again')</script>";
                                                                echo "<script>window.open('aww_step1_verify.php','_self')</script>";
                                                            }
                                                        }
                                                        ?>
                                                        <script>
                                                            cdpo_caste_img_val = () => {
                                                                const fi = document.getElementById('cdpo_caste_img');
                                                                // Check if any file is selected.
                                                                if (fi.files.length > 0) {
                                                                    for (const i = 0; i <= fi.files.length - 1; i++) {

                                                                        const fsize = fi.files.item(i).size;
                                                                        const file = Math.round((fsize / 1024));
                                                                        // The size of the file.
                                                                        if (file >= 1024) {
                                                                            alert(
                                                                                "File too Big, please select a file less than 1MB");
                                                                            window.location.replace("aww_step1_verify.php");
                                                                        } else if (file < 100) {
                                                                            alert(
                                                                                "File too small, please select a file greater than 100 kb");
                                                                            window.location.replace("aww_step1_verify.php");
                                                                        } else {
                                                                            document.getElementById('size').innerHTML = '<b>' +
                                                                                file + '</b> KB';
                                                                        }
                                                                    }
                                                                }
                                                            }
                                                        </script>
                                                        <script>
                                                            document.addEventListener('DOMContentLoaded', function() {

                                                                function handleChange(radio) {
                                                                    const row = radio.closest('tr');
                                                                    const remark = row.querySelector('.caste-remark');
                                                                    const dobInput = row.querySelector('.cdpo-caste-img');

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
                                                                document.querySelectorAll('input[name="caste_status"]').forEach(radio => {
                                                                    radio.addEventListener('change', function() {
                                                                        handleChange(this);
                                                                    });
                                                                });

                                                                // On page load (saved value)
                                                                document.querySelectorAll('input[name="caste_status"]:checked')
                                                                    .forEach(radio => handleChange(radio));

                                                            });
                                                        </script>
                                                    </form>
                                                    <form action="" method="POST" enctype="multipart/form-data">
                                                        <tr>
                                                            <td><?= $a++; ?></td>
                                                            <td>
                                                                राज्य आंगनवाड़ी कार्यकर्त्री पुरस्कार
                                                            </td>
                                                            <td>
                                                                <select name="national_award" class="form-select" required>
                                                                    <option value="" disabled <?php echo empty($national_award) ? 'selected' : ''; ?>>चुनें</option>
                                                                    <option value="Yes" <?php echo ($national_award == 'Yes') ? 'selected' : ''; ?>>Yes</option>
                                                                    <option value="No" <?php echo ($national_award == 'No') ? 'selected' : ''; ?>>No</option>
                                                                </select>
                                                                <!-- <input type="hidden" name="caste_cat" value="<?= $caste_cat; ?>">
                                                                <?= htmlspecialchars($caste_cat); ?><br> -->
                                                            </td>
                                                            <td>
                                                                <?php
                                                                if ($national_award == 'Yes') { ?>
                                                                    <iframe src="../assets/aww_doc/<?php echo $national_award_img; ?>" style="width: 100%; height: 100%; border: none;"></iframe>
                                                                    <a href="../assets/aww_doc/<?= htmlspecialchars($national_award_img); ?>" target="_blank" class="d-block text-center small mt-1"> View Full <i class="fa fa-external-link"></i>
                                                                    <?php
                                                                } else {
                                                                    echo "NA";
                                                                } ?>
                                                            </td>

                                                            <td>
                                                                <?php
                                                                if ($caste_cat != 'UN' && $cdpo_caste_img != '') { ?>
                                                                    <iframe src="../assets/aww_doc/<?php echo $cdpo_caste_img; ?>" style="width: 100%; height: 100%; border: none;"></iframe>
                                                                    <a href="../assets/aww_doc/<?= htmlspecialchars($cdpo_caste_img); ?>" target="_blank" class="d-block text-center small mt-1"> View Full <i class="fa fa-external-link"></i>
                                                                    <?php } else {
                                                                    echo "NA";
                                                                } ?>
                                                            </td>
                                                            <td>
                                                                <?php if (!empty($caste_status)) { ?>
                                                                    <?= htmlspecialchars($caste_status); ?>
                                                                <?php } else { ?>
                                                                    <span class="blink">! Not Filled</span>
                                                                <?php } ?>
                                                            </td>
                                                            <td>
                                                                <fieldset class="border-0">
                                                                    <label>
                                                                        <input type="radio" name="caste_status" value="पूर्णतः सही" required
                                                                            <?= ($caste_status === 'पूर्णतः सही') ? 'checked' : ''; ?>>
                                                                        पूर्णतः सही <i class="fa fa-circle text-success" aria-hidden="true"></i>
                                                                    </label><br>

                                                                    <label>
                                                                        <input type="radio" name="caste_status" value="जाँच योग्य"
                                                                            <?= ($caste_status === 'जाँच योग्य') ? 'checked' : ''; ?>>
                                                                        जाँच योग्य <i class="fa fa-circle text-warning" aria-hidden="true"></i>
                                                                    </label><br>

                                                                    <label>
                                                                        <input type="radio" name="caste_status" value="त्रुटिपूर्ण"
                                                                            <?= ($caste_status === 'त्रुटिपूर्ण') ? 'checked' : ''; ?>>
                                                                        त्रुटिपूर्ण <i class="fa fa-circle text-danger" aria-hidden="true"></i>
                                                                    </label>
                                                                </fieldset>
                                                            </td>

                                                            <td>
                                                                <textarea name="caste_remark"
                                                                    class="form-control mb-1 caste-remark"
                                                                    rows="3"><?= $caste_remark ?></textarea>

                                                                <input type="file" accept=".jpg,.jpeg,.png,image/jpeg,image/png" name="cdpo_caste_img"
                                                                    id="cdpo_caste_img" onchange="cdpo_caste_img_val()"
                                                                    class="form-control cdpo-caste-img d-none">
                                                            </td>
                                                            <td>
                                                                <center>
                                                                    <input type="submit" class="btn btn-primary"
                                                                        value="Submit" name="sub_cdpo_caste_img">
                                                                </center>
                                                            </td>
                                                        </tr>
                                                        <?php
                                                        if (isset($_POST['sub_cdpo_caste_img'])) {

                                                            $caste_remark = $_POST['caste_remark'];
                                                            $caste_status = $_POST['caste_status'];

                                                            $user_ip = $_SERVER['REMOTE_ADDR'];
                                                            date_default_timezone_set("Asia/Calcutta");
                                                            $date = date('Y-m-d H:i:s');

                                                            $originalName = $_FILES["cdpo_caste_img"]["name"];
                                                            $ext = pathinfo($originalName, PATHINFO_EXTENSION); // safer than explode
                                                            $cdpo_caste_img = rand(1000, 99999999999) . '.' . strtolower($ext);
                                                            move_uploaded_file($_FILES["cdpo_caste_img"]["tmp_name"], "../assets/aww_doc/" . $cdpo_caste_img);


                                                            $sql1 = "update aww_doc_verify set caste_status='$caste_status', caste_remark='$caste_remark', cdpo_caste_img='$cdpo_caste_img' where form_id='$form_id'";
                                                            // $sql2 = "INSERT INTO aww_log ( id, form_id, action, fill_by, user_ip, date ) VALUES(NULL, '$form_id', 'Appointment Image Submit', 'Center', '$user_ip', '$date')";

                                                            if (mysqli_query($con, $sql1)) {
                                                                echo "<script>alert('Your! Appointmnet Letter is Uploaded Successfully...')</script>";
                                                                echo "<script>window.open('aww_step1_verify.php','_self')</script>";
                                                            } else {
                                                                echo "<script>alert('Something went Wrong... please logout and try again')</script>";
                                                                echo "<script>window.open('aww_step1_verify.php','_self')</script>";
                                                            }
                                                        }
                                                        ?>
                                                        <script>
                                                            cdpo_caste_img_val = () => {
                                                                const fi = document.getElementById('cdpo_caste_img');
                                                                // Check if any file is selected.
                                                                if (fi.files.length > 0) {
                                                                    for (const i = 0; i <= fi.files.length - 1; i++) {

                                                                        const fsize = fi.files.item(i).size;
                                                                        const file = Math.round((fsize / 1024));
                                                                        // The size of the file.
                                                                        if (file >= 1024) {
                                                                            alert(
                                                                                "File too Big, please select a file less than 1MB");
                                                                            window.location.replace("aww_step1_verify.php");
                                                                        } else if (file < 100) {
                                                                            alert(
                                                                                "File too small, please select a file greater than 100 kb");
                                                                            window.location.replace("aww_step1_verify.php");
                                                                        } else {
                                                                            document.getElementById('size').innerHTML = '<b>' +
                                                                                file + '</b> KB';
                                                                        }
                                                                    }
                                                                }
                                                            }
                                                        </script>
                                                        <script>
                                                            document.addEventListener('DOMContentLoaded', function() {

                                                                function handleChange(radio) {
                                                                    const row = radio.closest('tr');
                                                                    const remark = row.querySelector('.caste-remark');
                                                                    const dobInput = row.querySelector('.cdpo-caste-img');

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
                                                                document.querySelectorAll('input[name="caste_status"]').forEach(radio => {
                                                                    radio.addEventListener('change', function() {
                                                                        handleChange(this);
                                                                    });
                                                                });

                                                                // On page load (saved value)
                                                                document.querySelectorAll('input[name="caste_status"]:checked')
                                                                    .forEach(radio => handleChange(radio));

                                                            });
                                                        </script>
                                                    </form>
                                                </tbody>
                                            </table>
                                            <center>
                                                <a href="aww_step2_verify.php?form_id=<?php echo $form_id; ?>" class="btn btn-primary text-center">Verify Education Details</a>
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

        $sql = "INSERT INTO aww_doc_verify (form_id, awc_code, awc_name, filer_name, filer_name_status, filer_name_remark, cdpo_filer_name, dob, dob_status, dob_remark, cdpo_dob, doj, doj_status, doj_remark, cdpo_doj, user_ip, added_on)
                VALUES ('$form_id', '$awc_code', '$awc_name', '$filer_name', '$filer_name_status', '$filer_name_remark', '$cdpo_filer_name', '$dob', '$dob_status', '$dob_remark', '$cdpo_dob', '$doj', '$doj_status', '$doj_remark', '$cdpo_doj', '$user_ip', '$date')";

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