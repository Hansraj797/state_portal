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
        if (isset($_GET['form_id'])) {
            $form_id = $_GET['form_id'];
        }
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
                                    <a href="awc_merit.php" class="btn btn-primary">Back</a>
                                    <div class="table-responsive mt-5">
                                        <form action="" method="POST">

                                            <table class="table table-striped table-bordered dt-responsive nowrap"
                                                style="border-collapse: collapse; border-spacing: 0; width: 100%; text-align: center;">
                                                <thead>
                                                    <tr>
                                                        <th>S.no</th>
                                                        <th>Document Name</th>
                                                        <th>Data/Doucment Preview</th>
                                                        <th>Current Status</th>
                                                        <th>Add Status</th>
                                                        <th>Remark</th>
                                                    </tr>
                                                </thead>

                                                <tbody>
                                                    <?php
                                                    $a = 1;

                                                    /* Fetch DOB */
                                                    $dob = '';
                                                    $sql1 = "SELECT * FROM aww_step1 WHERE form_id='$form_id' LIMIT 1";
                                                    $res1 = mysqli_query($con, $sql1);
                                                    if ($row1 = mysqli_fetch_assoc($res1)) {
                                                        $dob = $row1['dob'];
                                                        $doj = $row1['doj'];
                                                        $caste_cat = $row1['caste_cat'];
                                                        $awc_code = $row1['awc_code'];
                                                        $awc_name = $row1['awc_name'];
                                                    }

                                                    $sql_other1 = "SELECT * FROM aww_step1_other WHERE form_id='$form_id' LIMIT 1";
                                                    $res_other1 = mysqli_query($con, $sql_other1);
                                                    if ($row_other1 = mysqli_fetch_assoc($res_other1)) {
                                                        $divyang = $row_other1['divyang'];
                                                    }

                                                    /* Fetch Step 3 */
                                                    $sql3 = "SELECT * FROM aww_step3 WHERE form_id='$form_id'";
                                                    $res3 = mysqli_query($con, $sql3);

                                                    while ($row3 = mysqli_fetch_assoc($res3)) {
                                                    ?>
                                                        <!-- DOB ROW -->
                                                        <tr>
                                                            <td><?= $a++; ?></td>
                                                            <td>
                                                                <input type="hidden" name="form_id" value="<?= $form_id; ?>">
                                                                <input type="hidden" name="awc_code" value="<?= $awc_code; ?>">
                                                                <input type="hidden" name="awc_name" value="<?= $awc_name; ?>">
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
                                                            <td><span class="blink">! Not Filled</span></td>
                                                            <td>
                                                                <fieldset class="border-0">
                                                                    <label>
                                                                        <input type="radio" name="dob_status" value="पूर्णतः सही"> पूर्णतः सही  <i class="fa fa-circle text-success" aria-hidden="true"></i>
                                                                    </label><br>

                                                                    <label>
                                                                        <input type="radio" name="dob_status" value="जाँच योग्य"> जाँच योग्य  <i class="fa fa-circle text-warning" aria-hidden="true"></i>
                                                                    </label><br>

                                                                    <label>
                                                                        <input type="radio" name="dob_status" value="त्रुटिपूर्ण"> त्रुटिपूर्ण <i class="fa fa-circle text-danger" aria-hidden="true"></i>
                                                                    </label>
                                                                </fieldset>
                                                            </td>
                                                            <td>
                                                                <textarea name="dob_remark" id="dob_remark" rows="3" class="form-control mb-1"></textarea>
                                                                <input type="date" name="cdpo_dob" id="cdpo_dob" class="form-control d-none">
                                                            </td>
                                                            <script>
                                                                document.querySelectorAll('input[name="dob_status"]').forEach(radio => {
                                                                    radio.addEventListener('change', function() {

                                                                        const remark = document.getElementById('dob_remark');
                                                                        const dobInput = document.getElementById('cdpo_dob');

                                                                        if (this.value === 'त्रुटिपूर्ण') {
                                                                            remark.required = true;
                                                                            dobInput.classList.remove('d-none');
                                                                            dobInput.required = true;
                                                                        } else {

                                                                            remark.required = false;
                                                                            dobInput.classList.add('d-none');
                                                                            dobInput.required = false;
                                                                            dobInput.value = '';
                                                                        }
                                                                    });
                                                                });
                                                            </script>
                                                        </tr>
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
                                                            <td><span class="blink">! Not Filled</span></td>
                                                            <td>
                                                                <fieldset class="border-0">
                                                                    <label class="text-success">
                                                                        <input type="radio" name="doj_status" value="पूर्णतः सही"> पूर्णतः सही
                                                                    </label><br>

                                                                    <label style="color:#DD571C;">
                                                                        <input type="radio" name="doj_status" value="जाँच योग्य"> जाँच योग्य
                                                                    </label><br>

                                                                    <label class="text-danger">
                                                                        <input type="radio" name="doj_status" value="त्रुटिपूर्ण"> त्रुटिपूर्ण
                                                                    </label>
                                                                </fieldset>
                                                            </td>
                                                            <td>
                                                                <textarea name="doj_remark" id="doj_remark" rows="3" class="form-control mb-1"></textarea>
                                                                <input type="date" name="cdpo_doj" id="cdpo_doj" class="form-control d-none">
                                                            </td>
                                                            <script>
                                                                document.querySelectorAll('input[name="doj_status"]').forEach(radio => {
                                                                    radio.addEventListener('change', function() {

                                                                        const remark = document.getElementById('doj_remark');
                                                                        const dojInput = document.getElementById('cdpo_doj');

                                                                        if (this.value === 'त्रुटिपूर्ण') {
                                                                            remark.required = true;
                                                                            dojInput.classList.remove('d-none');
                                                                            dojInput.required = true;
                                                                        } else {

                                                                            remark.required = false;
                                                                            dojInput.classList.add('d-none');
                                                                            dojInput.required = false;
                                                                            dojInput.value = '';
                                                                        }
                                                                    });
                                                                });
                                                            </script>
                                                        </tr>

                                                        <!-- PHOTO ROW -->
                                                        <tr>
                                                            <td><?= $a++; ?></td>
                                                            <td>फोटो</td>
                                                            <td>
                                                                <iframe src="../assets/aww_doc/<?= htmlspecialchars($row3['pp_img']); ?>"
                                                                    style="width:100%; height:300px; border:1px solid #ccc; border-radius:10px;"></iframe>

                                                                <a href="../assets/aww_doc/<?= htmlspecialchars($row3['pp_img']); ?>"
                                                                    target="_blank" class="d-block text-center small mt-1">
                                                                    View Full <i class="fa fa-external-link"></i>
                                                                </a>
                                                            </td>
                                                            <td><span class="blink">! Not Filled</span></td>
                                                            <td>
                                                                <fieldset class="border-0">
                                                                    <label class="text-success">
                                                                        <input type="radio" name="pp_img_status" value="पूर्णतः सही"> पूर्णतः सही
                                                                    </label><br>

                                                                    <label style="color:#DD571C;">
                                                                        <input type="radio" name="pp_img_status" value="जाँच योग्य"> जाँच योग्य
                                                                    </label><br>

                                                                    <label class="text-danger">
                                                                        <input type="radio" name="pp_img_status" value="त्रुटिपूर्ण"> त्रुटिपूर्ण
                                                                    </label>
                                                                </fieldset>
                                                            </td>
                                                            <td>
                                                                <textarea name="pp_img_remark" rows="3" class="form-control"></textarea>
                                                            </td>
                                                            <script>
                                                                document.querySelectorAll('input[name="pp_img_status"]').forEach(radio => {
                                                                    radio.addEventListener('change', function() {

                                                                        const remark = document.querySelector('textarea[name="pp_img_remark"]');

                                                                        if (this.value === 'पूर्णतः सही') {
                                                                            remark.required = false;
                                                                        } else {
                                                                            remark.required = true;
                                                                        }
                                                                    });
                                                                });
                                                            </script>
                                                        </tr>

                                                        <!-- Sign Area -->
                                                        <tr>
                                                            <td><?= $a++; ?></td>
                                                            <td>हस्ताक्षर</td>
                                                            <td>
                                                                <iframe src="../assets/aww_doc/<?= htmlspecialchars($row3['sign_img']); ?>"
                                                                    style="width:100%; height:300px; border:1px solid #ccc; border-radius:10px;"></iframe>

                                                                <a href="../assets/aww_doc/<?= htmlspecialchars($row3['sign_img']); ?>"
                                                                    target="_blank" class="d-block text-center small mt-1">
                                                                    View Full <i class="fa fa-external-link"></i>
                                                                </a>
                                                            </td>
                                                            <td><span class="blink">! Not Filled</span></td>
                                                            <td>
                                                                <fieldset class="border-0">
                                                                    <label class="text-success">
                                                                        <input type="radio" name="sign_img_status" value="पूर्णतः सही"> पूर्णतः सही
                                                                    </label><br>

                                                                    <label style="color:#DD571C;">
                                                                        <input type="radio" name="sign_img_status" value="जाँच योग्य"> जाँच योग्य
                                                                    </label><br>

                                                                    <label class="text-danger">
                                                                        <input type="radio" name="sign_img_status" value="त्रुटिपूर्ण"> त्रुटिपूर्ण
                                                                    </label>
                                                                </fieldset>
                                                            </td>
                                                            <td>
                                                                <textarea name="sign_img_remark" rows="3" class="form-control"></textarea>
                                                            </td>
                                                            <script>
                                                                document.querySelectorAll('input[name="sign_img_status"]').forEach(radio => {
                                                                    radio.addEventListener('change', function() {

                                                                        const remark = document.querySelector('textarea[name="sign_img_remark"]');

                                                                        if (this.value === 'पूर्णतः सही') {
                                                                            remark.required = false;
                                                                        } else {
                                                                            remark.required = true;
                                                                        }
                                                                    });
                                                                });
                                                            </script>
                                                        </tr>

                                                        <!-- caste Area -->
                                                        <?php if ($caste_cat != 'UN') { ?>
                                                            <tr>
                                                                <td><?= $a++; ?></td>
                                                                <td>जाति प्रमाणपत्र</td>
                                                                <td>
                                                                    <iframe src="../assets/aww_doc/<?= htmlspecialchars($row3['caste_img']); ?>"
                                                                        style="width:100%; height:300px; border:1px solid #ccc; border-radius:10px;"></iframe>

                                                                    <a href="../assets/aww_doc/<?= htmlspecialchars($row3['caste_img']); ?>"
                                                                        target="_blank" class="d-block text-center small mt-1">
                                                                        View Full <i class="fa fa-external-link"></i>
                                                                    </a>
                                                                </td>
                                                                <td><span class="blink">! Not Filled</span></td>
                                                                <td>
                                                                    <fieldset class="border-0">
                                                                        <label class="text-success">
                                                                            <input type="radio" name="caste_img_status" value="पूर्णतः सही"> पूर्णतः सही
                                                                        </label><br>

                                                                        <label style="color:#DD571C;">
                                                                            <input type="radio" name="caste_img_status" value="जाँच योग्य"> जाँच योग्य
                                                                        </label><br>

                                                                        <label class="text-danger">
                                                                            <input type="radio" name="caste_img_status" value="त्रुटिपूर्ण"> त्रुटिपूर्ण
                                                                        </label>
                                                                    </fieldset>
                                                                </td>
                                                                <td>
                                                                    <textarea name="caste_img_remark" rows="3" class="form-control"></textarea>
                                                                </td>
                                                                <script>
                                                                    document.querySelectorAll('input[name="caste_img_status"]').forEach(radio => {
                                                                        radio.addEventListener('change', function() {

                                                                            const remark = document.querySelector('textarea[name="caste_img_remark"]');

                                                                            if (this.value === 'पूर्णतः सही') {
                                                                                remark.required = false;
                                                                            } else {
                                                                                remark.required = true;
                                                                            }
                                                                        });
                                                                    });
                                                                </script>
                                                            </tr>
                                                        <?php } ?>


                                                        <!-- Niwas Area -->

                                                        <?php if (!empty($row3['niwas_img'])) { ?>
                                                            <tr>
                                                                <td><?= $a++; ?></td>
                                                                <td>स्थाई निवास/मूल निवास प्रमाण पत्र</td>
                                                                <td>
                                                                    <iframe src="../assets/aww_doc/<?= htmlspecialchars($row3['niwas_img']); ?>"
                                                                        style="width:100%; height:300px; border:1px solid #ccc; border-radius:10px;"></iframe>

                                                                    <a href="../assets/aww_doc/<?= htmlspecialchars($row3['niwas_img']); ?>"
                                                                        target="_blank" class="d-block text-center small mt-1">
                                                                        View Full <i class="fa fa-external-link"></i>
                                                                    </a>
                                                                </td>
                                                                <td><span class="blink">! Not Filled</span></td>
                                                                <td>
                                                                    <fieldset class="border-0">
                                                                        <label class="text-success">
                                                                            <input type="radio" name="niwas_img_status" value="पूर्णतः सही"> पूर्णतः सही
                                                                        </label><br>

                                                                        <label style="color:#DD571C;">
                                                                            <input type="radio" name="niwas_img_status" value="जाँच योग्य"> जाँच योग्य
                                                                        </label><br>

                                                                        <label class="text-danger">
                                                                            <input type="radio" name="niwas_img_status" value="त्रुटिपूर्ण"> त्रुटिपूर्ण
                                                                        </label>
                                                                    </fieldset>
                                                                </td>
                                                                <td>
                                                                    <textarea name="niwas_img_remark" rows="3" class="form-control"></textarea>
                                                                </td>
                                                                <script>
                                                                    document.querySelectorAll('input[name="niwas_img_status"]').forEach(radio => {
                                                                        radio.addEventListener('change', function() {

                                                                            const remark = document.querySelector('textarea[name="niwas_img_remark"]');

                                                                            if (this.value === 'पूर्णतः सही') {
                                                                                remark.required = false;
                                                                            } else {
                                                                                remark.required = true;
                                                                            }
                                                                        });
                                                                    });
                                                                </script>
                                                            </tr>
                                                        <?php } ?>

                                                        <!-- Appointment Letter Area -->
                                                        <tr>
                                                            <td><?= $a++; ?></td>
                                                            <td>नियुक्ति पत्र</td>
                                                            <td>
                                                                <iframe src="../assets/aww_doc/<?= htmlspecialchars($row3['appoint_img']); ?>"
                                                                    style="width:100%; height:300px; border:1px solid #ccc; border-radius:10px;"></iframe>

                                                                <a href="../assets/aww_doc/<?= htmlspecialchars($row3['appoint_img']); ?>"
                                                                    target="_blank" class="d-block text-center small mt-1">
                                                                    View Full <i class="fa fa-external-link"></i>
                                                                </a>
                                                            </td>
                                                            <td><span class="blink">! Not Filled</span></td>
                                                            <td>
                                                                <fieldset class="border-0">
                                                                    <label class="text-success">
                                                                        <input type="radio" name="appoint_img_status" value="पूर्णतः सही"> पूर्णतः सही
                                                                    </label><br>

                                                                    <label style="color:#DD571C;">
                                                                        <input type="radio" name="appoint_img_status" value="जाँच योग्य"> जाँच योग्य
                                                                    </label><br>

                                                                    <label class="text-danger">
                                                                        <input type="radio" name="appoint_img_status" value="त्रुटिपूर्ण"> त्रुटिपूर्ण
                                                                    </label>
                                                                </fieldset>
                                                            </td>
                                                            <td>
                                                                <textarea name="appoint_img_remark" rows="3" class="form-control"></textarea>
                                                            </td>
                                                            <script>
                                                                document.querySelectorAll('input[name="appoint_img_status"]').forEach(radio => {
                                                                    radio.addEventListener('change', function() {

                                                                        const remark = document.querySelector('textarea[name="appoint_img_remark"]');

                                                                        if (this.value === 'पूर्णतः सही') {
                                                                            remark.required = false;
                                                                        } else {
                                                                            remark.required = true;
                                                                        }
                                                                    });
                                                                });
                                                            </script>
                                                        </tr>

                                                        <!-- Joining Letter Area -->
                                                        <tr>
                                                            <td><?= $a++; ?></td>
                                                            <td>योगदान आख्या</td>
                                                            <td>
                                                                <iframe src="../assets/aww_doc/<?= htmlspecialchars($row3['join_img']); ?>"
                                                                    style="width:100%; height:300px; border:1px solid #ccc; border-radius:10px;"></iframe>

                                                                <a href="../assets/aww_doc/<?= htmlspecialchars($row3['join_img']); ?>"
                                                                    target="_blank" class="d-block text-center small mt-1">
                                                                    View Full <i class="fa fa-external-link"></i>
                                                                </a>
                                                            </td>
                                                            <td><span class="blink">! Not Filled</span></td>
                                                            <td>
                                                                <fieldset class="border-0">
                                                                    <label class="text-success">
                                                                        <input type="radio" name="join_img_status" value="पूर्णतः सही"> पूर्णतः सही
                                                                    </label><br>

                                                                    <label style="color:#DD571C;">
                                                                        <input type="radio" name="join_img_status" value="जाँच योग्य"> जाँच योग्य
                                                                    </label><br>

                                                                    <label class="text-danger">
                                                                        <input type="radio" name="join_img_status" value="त्रुटिपूर्ण"> त्रुटिपूर्ण
                                                                    </label>
                                                                </fieldset>
                                                            </td>
                                                            <td>
                                                                <textarea name="join_img_remark" rows="3" class="form-control"></textarea>
                                                            </td>
                                                            <script>
                                                                document.querySelectorAll('input[name="join_img_status"]').forEach(radio => {
                                                                    radio.addEventListener('change', function() {

                                                                        const remark = document.querySelector('textarea[name="join_img_remark"]');

                                                                        if (this.value === 'पूर्णतः सही') {
                                                                            remark.required = false;
                                                                        } else {
                                                                            remark.required = true;
                                                                        }
                                                                    });
                                                                });
                                                            </script>
                                                        </tr>

                                                        <!-- Divyang Area -->
                                                        <?php if ($divyang != 'No') { ?>
                                                            <tr>
                                                                <td><?= $a++; ?></td>
                                                                <td>दिव्यांग प्रमाणपत्र</td>
                                                                <td>
                                                                    <iframe src="../assets/aww_doc/<?= htmlspecialchars($row3['divyang_img']); ?>"
                                                                        style="width:100%; height:300px; border:1px solid #ccc; border-radius:10px;"></iframe>

                                                                    <a href="../assets/aww_doc/<?= htmlspecialchars($row3['divyang_img']); ?>"
                                                                        target="_blank" class="d-block text-center small mt-1">
                                                                        View Full <i class="fa fa-external-link"></i>
                                                                    </a>
                                                                </td>
                                                                <td><span class="blink">! Not Filled</span></td>
                                                                <td>
                                                                    <fieldset class="border-0">
                                                                        <label class="text-success">
                                                                            <input type="radio" name="divyang_img_status" value="पूर्णतः सही"> पूर्णतः सही
                                                                        </label><br>

                                                                        <label style="color:#DD571C;">
                                                                            <input type="radio" name="divyang_img_status" value="जाँच योग्य"> जाँच योग्य
                                                                        </label><br>

                                                                        <label class="text-danger">
                                                                            <input type="radio" name="divyang_img_status" value="त्रुटिपूर्ण"> त्रुटिपूर्ण
                                                                        </label>
                                                                    </fieldset>
                                                                </td>
                                                                <td>
                                                                    <textarea name="divyang_img_remark" rows="3" class="form-control"></textarea>
                                                                </td>
                                                                <script>
                                                                    document.querySelectorAll('input[name="divyang_img_status"]').forEach(radio => {
                                                                        radio.addEventListener('change', function() {

                                                                            const remark = document.querySelector('textarea[name="divyang_img_remark"]');

                                                                            if (this.value === 'पूर्णतः सही') {
                                                                                remark.required = false;
                                                                            } else {
                                                                                remark.required = true;
                                                                            }
                                                                        });
                                                                    });
                                                                </script>
                                                            </tr>
                                                        <?php } ?>

                                                    <?php } ?>
                                                </tbody>
                                            </table>
                                            <center>
                                                <button type="submit" name="add_ver" class="btn btn-primary">Submit</button>
                                            </center>
                                        </form>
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

        $form_id      = $_POST['form_id'];
        $doc_names    = $_POST['doc_name'];
        $doc_en_names = $_POST['doc_en_name'];
        $img_names    = $_POST['img_name'];

        // ⛔ Step 1: Check if entries already exist for this form_id
        $check_sql = "SELECT form_id FROM aww_doc_verification WHERE form_id = '$form_id' LIMIT 1";
        $check_res = mysqli_query($con, $check_sql);

        if (mysqli_num_rows($check_res) > 0) {
            echo "<script>alert('Verification already submitted for this Form ID. You cannot resubmit.'); window.history.back();</script>";
            exit();
        }

        // Step 2: If NOT exists → Insert new records
        for ($i = 0; $i < count($doc_names); $i++) {

            $doc      = $doc_names[$i];
            $doc_en   = $doc_en_names[$i];
            $img_name = $img_names[$i];

            $row_index = $i + 1;

            $status = isset($_POST["status_$row_index"]) ? $_POST["status_$row_index"] : '';
            $remark = isset($_POST["remark_$row_index"]) ? $_POST["remark_$row_index"] : '';

            date_default_timezone_set("Asia/Calcutta");
            $date = date('Y-m-d H:i:s');
            $user_ip = $_SERVER['REMOTE_ADDR'];

            $sql = "INSERT INTO aww_doc_verify 
                (form_id, doc_name, doc_en_name, img_name, status, remark, user_ip, added_on)
                VALUES 
                ('$form_id', '$doc', '$doc_en', '$img_name', '$status', '$remark', '$user_ip', '$date')";

            mysqli_query($con, $sql);
        }

        echo "<script>alert('Verification Saved Successfully');</script>";
        echo "<script>window.open('verify_aw.php?form_id=$form_id', '_self')</script>";
    }
    ?>


</body>

</html>