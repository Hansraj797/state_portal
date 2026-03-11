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

    td.tada {
        min-width: 160px;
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
                                    <a href="awc_merit_final.php" class="btn btn-primary mt-2">Back</a>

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

                                    // $statusOptions = [
                                    //     'पूर्णतः सही' => 'text-success',
                                    //     'अपठनीय/त्रुटिपूर्ण' => 'text-warning',
                                    //     'जाँच योग्य'  => 'text-warning',
                                    //     'त्रुटिपूर्ण' => 'text-danger',
                                    // ];

                                    $statusMaster = [
                                        'पूर्णतः सही' => [
                                            'class' => 'text-success',
                                            'icon'  => 'fa-check-circle'
                                        ],
                                        'जाँच योग्य' => [
                                            'class' => 'text-info',
                                            'icon'  => 'fa-search'
                                        ],
                                        'अपठनीय/त्रुटिपूर्ण' => [
                                            'class' => 'text-warning',
                                            'icon'  => 'fa-exclamation-triangle'
                                        ],
                                        'अमान्य' => [
                                            'class' => 'text-danger',
                                            'icon'  => 'fa-times-circle'
                                        ],
                                        'त्रुटिपूर्ण/अमान्य' => [
                                            'class' => 'text-danger',
                                            'icon'  => 'fa-times-circle'
                                        ],
                                        'त्रुटिपूर्ण' => [
                                            'class' => 'text-danger',
                                            'icon'  => 'fa-times-circle'
                                        ]
                                    ];

                                    function renderStatusRadios(
                                        string $name,
                                        ?string $selected,
                                        array $allowedStatuses,
                                        array $statusMaster,
                                        bool $required = true
                                    ) {
                                        echo '<fieldset class="border-0 status-group">';

                                        foreach ($allowedStatuses as $status) {

                                            if (!isset($statusMaster[$status])) continue;

                                            $isChecked = ($selected === $status) ? 'checked' : '';
                                            $req       = ($required && empty($selected)) ? 'required' : '';

                                            $class = $statusMaster[$status]['class'];
                                            $icon  = $statusMaster[$status]['icon'];

                                            echo '
                                                <label class="d-block mb-1">
                                                    <input type="radio"
                                                        name="' . $name . '"
                                                        value="' . $status . '"
                                                        ' . $isChecked . '
                                                        ' . $req . '
                                                        class="verify-status-radio">
                                                    ' . $status . '
                                                    <i class="fa ' . $icon . ' ' . $class . '"></i>
                                                </label>';
                                        }

                                        echo '</fieldset>';
                                    }
                                    ?>
                                    <h4 class="mt-4 text-center" style="background-color: lightblue;">1. Verify Personal Details First</h4>
                                    <div class="table-responsive mt-2 border border-dark py-3">
                                        <div class="table-scroll">
                                            <div class="table-responsive">
                                                <form action="" method="POST" enctype="multipart/form-data">
                                                    <table class="table table-striped table-bordered dt-responsive nowrap"
                                                        style="border-collapse: collapse; border-spacing: 0; width: 100%;">
                                                        <thead>
                                                            <tr>
                                                                <th>S.no</th>
                                                                <th>Category Name</th>
                                                                <th>Details Enter By AWW</th>
                                                                <th>Current Status</th>
                                                                <th>Add Status</th>
                                                                <th>Details By CDPO</th>
                                                                <th>Remark</th>
                                                            </tr>
                                                        </thead>

                                                        <tbody>

                                                            <!-- NAME ROW -->
                                                            <tr data-verify-row>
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
                                                                    <input type="hidden" name="district" value="<?= $step1['district'] ?? ''; ?>">
                                                                    <input type="hidden" name="project_name" value="<?= $step1['project_name'] ?? ''; ?>">
                                                                    <input type="hidden" name="sector" value="<?= $step1['sector'] ?? ''; ?>">
                                                                    <input type="hidden" name="awc_code" value="<?= $step1['awc_code'] ?? ''; ?>">
                                                                    <input type="hidden" name="awc_name" value="<?= $step1['awc_name'] ?? ''; ?>">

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

                                                                <td class="tada">
                                                                    <?php
                                                                    renderStatusRadios(
                                                                        'filer_name_status',
                                                                        $doc_verify['filer_name_status'] ?? '',
                                                                        ['पूर्णतः सही', 'त्रुटिपूर्ण/अमान्य'],
                                                                        $statusMaster
                                                                    );
                                                                    ?>
                                                                </td>
                                                                <td>
                                                                    <?php if (!empty($doc_verify['filer_name_status'])) {
                                                                        if ($doc_verify['filer_name_status'] !== 'पूर्णतः सही') { ?>

                                                                            <?= $doc_verify['filer_name']; ?><br>
                                                                            <?= $doc_verify['moth_name']; ?><br>
                                                                            <?= $doc_verify['fath_name']; ?><br>

                                                                            <?php
                                                                            if (!empty($doc_verify['husb_name'])) {
                                                                            ?>
                                                                                <?= $doc_verify['husb_name']; ?>
                                                                            <?php } ?>

                                                                    <?php } else {
                                                                            echo "NA";
                                                                        }
                                                                    } else {
                                                                        echo "NA";
                                                                    }
                                                                    ?>
                                                                </td>
                                                                <td>
                                                                    <textarea name="filer_name_remark"
                                                                        class="form-control mb-1 verify-remark"
                                                                        rows="2"><?= $doc_verify['filer_name_remark'] ?? ''; ?></textarea>
                                                                    <input type="text"
                                                                        name="filer_name"
                                                                        class="form-control verify-correction d-none"
                                                                        value="<?= $doc_verify['filer_name'] ?? $step1['filer_name']; ?>">

                                                                    <input type="text"
                                                                        name="moth_name"
                                                                        class="form-control verify-correction d-none"
                                                                        value="<?= $doc_verify['moth_name'] ?? $step1['moth_name']; ?>">

                                                                    <input type="text"
                                                                        name="fath_name"
                                                                        class="form-control verify-correction d-none"
                                                                        value="<?= $doc_verify['fath_name'] ?? $step1['fath_name']; ?>">
                                                                    <?php
                                                                    if (!empty($step1['husb_name'])) {
                                                                    ?>
                                                                        <input type="text"
                                                                            name="husb_name"
                                                                            class="form-control verify-correction d-none"
                                                                            value="<?= $doc_verify['husb_name'] ?? $step1['husb_name']; ?>">
                                                                    <?php } ?>
                                                                </td>
                                                            </tr>

                                                            <!-- DOB ROW -->
                                                            <tr data-verify-row>
                                                                <td><?= $a++; ?></td>
                                                                <td>जन्म तिथि</td>

                                                                <td>
                                                                    <?= isset($step1['dob']) && $step1['dob'] !== ''
                                                                        ? date('d-M-Y', strtotime($step1['dob']))
                                                                        : ''; ?>
                                                                    <br>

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
                                                                    <a href="../assets/aww_doc/<?= htmlspecialchars($step3['ten_img']); ?>" target="_blank" class="d-block text-center small mt-2">View 10th Markesheet <i class="fa fa-external-link"></i>
                                                                </td>

                                                                <td>
                                                                    <?php if (!empty($doc_verify['dob_status'])) { ?>
                                                                        <?= htmlspecialchars($doc_verify['dob_status']); ?>
                                                                    <?php } else { ?>
                                                                        <span class="blink">! Not Filled</span>
                                                                    <?php } ?>
                                                                </td>

                                                                <td class="tada">
                                                                    <?php
                                                                    renderStatusRadios(
                                                                        'dob_status',
                                                                        $doc_verify['dob_status'] ?? '',
                                                                        ['पूर्णतः सही', 'जाँच योग्य', 'त्रुटिपूर्ण/अमान्य'],
                                                                        $statusMaster
                                                                    );
                                                                    ?>
                                                                </td>
                                                                <td>
                                                                    <?php if (!empty($doc_verify['dob_status'])) {
                                                                        if ($doc_verify['dob_status'] !== 'पूर्णतः सही' && !empty($doc_verify['dob'])) { ?>

                                                                            <?= date('d-M-Y', strtotime($doc_verify['dob'])) ?? ''; ?> <br>
                                                                            <span style="color: blue;">
                                                                                Age:
                                                                                <strong>
                                                                                    <?php
                                                                                    $dobDate = new DateTime($doc_verify['dob']);
                                                                                    $asOnDate = new DateTime('2025-07-01');
                                                                                    $diff = $dobDate->diff($asOnDate);
                                                                                    echo $diff->y . " वर्ष, " . $diff->m . " माह, " . $diff->d . " दिन";
                                                                                    ?>
                                                                                </strong><br>
                                                                                (as on 1-July-2025)
                                                                            </span><br>
                                                                    <?php } else {
                                                                            echo "NA";
                                                                        }
                                                                    } else {
                                                                        echo "NA";
                                                                    }
                                                                    ?>
                                                                </td>
                                                                <td>
                                                                    <textarea name="dob_remark"
                                                                        class="form-control mb-1 verify-remark"
                                                                        rows="2"><?= $doc_verify['dob_remark'] ?? ''; ?></textarea>

                                                                    <input type="date"
                                                                        name="dob"
                                                                        class="form-control verify-correction d-none"
                                                                        value="<?= $doc_verify['dob'] ?? $step1['dob']; ?>">
                                                                </td>

                                                            </tr>

                                                            <!-- DOJ ROW -->
                                                            <tr data-verify-row>
                                                                <td><?= $a++; ?></td>
                                                                <td>योगदान तिथि</td>

                                                                <td>
                                                                    <?= isset($step1['doj']) && $step1['doj'] !== ''
                                                                        ? date('d-M-Y', strtotime($step1['doj']))
                                                                        : ''; ?> <br>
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
                                                                    <a href="../assets/aww_doc/<?= htmlspecialchars($step3['join_img']); ?>" target="_blank" class="d-block text-center small mt-2">View योगदान आख्या <i class="fa fa-external-link"></i>
                                                                        <br>
                                                                        <a href="../assets/aww_doc/<?= htmlspecialchars($step3['appoint_img']); ?>" target="_blank" class="d-block text-center small mt-2">View नियुक्ति पत्र <i class="fa fa-external-link"></i>
                                                                </td>

                                                                <td>
                                                                    <?php if (!empty($doc_verify['doj_status'])) { ?>
                                                                        <?= htmlspecialchars($doc_verify['doj_status']); ?>
                                                                    <?php } else { ?>
                                                                        <span class="blink">! Not Filled</span>
                                                                    <?php } ?>
                                                                </td>

                                                                <td class="tada">
                                                                    <?php
                                                                    renderStatusRadios(
                                                                        'doj_status',
                                                                        $doc_verify['doj_status'] ?? '',
                                                                        ['पूर्णतः सही', 'त्रुटिपूर्ण'],
                                                                        $statusMaster
                                                                    );
                                                                    ?>
                                                                </td>

                                                                <td>
                                                                    <input type="hidden" name="join_img" value="<?php echo $step3['join_img']; ?>">
                                                                    <input type="hidden" name="appoint_img" value="<?php echo $step3['appoint_img']; ?>">
                                                                    <?php if (!empty($doc_verify['cdpo_join_img']) && !empty($doc_verify['cdpo_appoint_img'])) { ?>
                                                                        <input type="hidden" name="cdpo_join_img" value="<?php echo $doc_verify['cdpo_join_img']; ?>">
                                                                        <input type="hidden" name="cdpo_appoint_img" value="<?php echo $doc_verify['cdpo_appoint_img']; ?>">
                                                                    <?php } ?>
                                                                    <?php if (!empty($doc_verify['doj_status']) && $doc_verify['doj_status'] != 'पूर्णतः सही') { ?>

                                                                        <?= date('d-M-Y', strtotime($doc_verify['doj'])) ?? ''; ?> <br>
                                                                        <span style="color: blue;">
                                                                            Age:
                                                                            <strong>
                                                                                <?php
                                                                                $dojDate = new DateTime($doc_verify['doj']);
                                                                                $asOnDate = new DateTime('2025-07-01');
                                                                                $diff = $dojDate->diff($asOnDate);
                                                                                echo $diff->y . " वर्ष, " . $diff->m . " माह, " . $diff->d . " दिन";
                                                                                ?>
                                                                            </strong><br>
                                                                            (as on 1-July-2025)
                                                                        </span>

                                                                        <?php if (!empty($doc_verify['cdpo_join_img'])) { ?>
                                                                            <br>
                                                                            <a href="../assets/aww_doc/<?= htmlspecialchars($doc_verify['cdpo_join_img']); ?>"
                                                                                target="_blank">
                                                                                View योगदान आख्या <i class="fa fa-external-link"></i>
                                                                            </a>
                                                                        <?php } ?>

                                                                        <?php if (!empty($doc_verify['cdpo_appoint_img'])) { ?>
                                                                            <br>
                                                                            <a href="../assets/aww_doc/<?= htmlspecialchars($doc_verify['cdpo_appoint_img']); ?>"
                                                                                target="_blank">
                                                                                View नियुक्ति पत्र <i class="fa fa-external-link"></i>
                                                                            </a>
                                                                    <?php }
                                                                    } else {
                                                                        echo "NA";
                                                                    } ?>

                                                                </td>

                                                                <td>
                                                                    <textarea name="doj_remark"
                                                                        class="form-control mb-1 verify-remark"
                                                                        rows="2"><?= $doc_verify['doj_remark'] ?? ''; ?></textarea>

                                                                    <div class="correction-wrapper verify-correction-wrapper d-none">
                                                                        <input type="date"
                                                                            name="doj"
                                                                            class="form-control verify-correction d-none"
                                                                            value="<?= $doc_verify['doj'] ?? $step1['doj']; ?>">
                                                                        <!-- FILE (for अपठनीय/त्रुटिपूर्ण) -->
                                                                        <?php
                                                                        if (empty($doc_verify['cdpo_join_img'])) {
                                                                        ?>
                                                                            <label class="verify-correction d-none mt-2">*Upload योगदान आख्या</label>
                                                                            <input type="file"
                                                                                name="cdpo_join_img"
                                                                                class="form-control verify-correction d-none">
                                                                        <?php } else { ?>
                                                                            <br>
                                                                            <a href="aww_step1_verify.php?rem_cdpo_join_img=<?php echo $form_id; ?>"
                                                                                class="btn btn-secondary btn-sm verify-correction d-none">
                                                                                <small>Document already uploaded.Click here to remove योगदान आख्या doc</small>
                                                                            </a>
                                                                            <br>
                                                                        <?php } ?>

                                                                        <?php
                                                                        if (empty($doc_verify['cdpo_appoint_img'])) {
                                                                        ?>
                                                                            <label class="verify-correction d-none mt-2">*Upload नियुक्ति पत्र</label>
                                                                            <input type="file"
                                                                                name="cdpo_appoint_img"
                                                                                class="form-control verify-correction d-none">
                                                                        <?php } else { ?>
                                                                            <br>
                                                                            <a href="aww_step1_verify.php?rem_cdpo_appoint_img=<?php echo $form_id; ?>"
                                                                                class="btn btn-secondary btn-sm verify-correction d-none">
                                                                                <small>Document already uploaded.Click here to remove नियुक्ति पत्र doc</small>
                                                                            </a>
                                                                        <?php } ?>
                                                                    </div>
                                                                </td>
                                                            </tr>
                                                            <?php
                                                            if (isset($_GET['rem_cdpo_join_img'])) {
                                                                $form_id = $_GET['rem_cdpo_join_img'];

                                                                $user_ip = $_SERVER['REMOTE_ADDR'];
                                                                date_default_timezone_set("Asia/Calcutta");
                                                                $date = date('Y-m-d H:i:s');
                                                                // Remove Joining Letter from DB
                                                                $sql = "UPDATE aww_doc_verify SET cdpo_join_img='', doj_status=''  WHERE form_id='$form_id'";
                                                                $sql2 = "INSERT INTO aww_log ( id, form_id, action, fill_by, user_ip, date ) VALUES(NULL, '$form_id', 'योगदान आख्या Image Removed', 'CDPO', '$user_ip', '$date')";
                                                                if (mysqli_query($con, $sql) && mysqli_query($con, $sql2)) {

                                                                    echo "<script>alert('योगदान आख्या Image is removed. You can reupload it now...')</script>";
                                                                    echo "<script>window.open('aww_step1_verify.php','_self')</script>";
                                                                } else {
                                                                    echo "<script>alert('Something went Wrong...')</script>";
                                                                    echo "<script>window.open('aww_step1_verify.php','_self')</script>";
                                                                }
                                                            }

                                                            if (isset($_GET['rem_cdpo_appoint_img'])) {
                                                                $form_id = $_GET['rem_cdpo_appoint_img'];

                                                                $user_ip = $_SERVER['REMOTE_ADDR'];
                                                                date_default_timezone_set("Asia/Calcutta");
                                                                $date = date('Y-m-d H:i:s');
                                                                // Remove Joining Letter from DB
                                                                $sql = "UPDATE aww_doc_verify SET cdpo_appoint_img='', doj_status ='' WHERE form_id='$form_id'";

                                                                $sql2 = "INSERT INTO aww_log ( id, form_id, action, fill_by, user_ip, date ) VALUES(NULL, '$form_id', 'नियुक्ति पत्र Image Removed', 'CDPO', '$user_ip', '$date')";
                                                                if (mysqli_query($con, $sql) && mysqli_query($con, $sql2)) {

                                                                    echo "<script>alert('नियुक्ति पत्र Image is removed. You can reupload it now...')</script>";
                                                                    echo "<script>window.open('aww_step1_verify.php','_self')</script>";
                                                                } else {
                                                                    echo "<script>alert('Something went Wrong...')</script>";
                                                                    echo "<script>window.open('aww_step1_verify.php','_self')</script>";
                                                                }
                                                            }
                                                            ?>
                                                            <script>
                                                                document.addEventListener('DOMContentLoaded', () => {

                                                                    const STATUS_RULES = {
                                                                        'पूर्णतः सही': {
                                                                            remark: true,
                                                                            remarkRequired: false,
                                                                            correction: false
                                                                        },
                                                                        'जाँच योग्य': {
                                                                            remark: true,
                                                                            remarkRequired: true,
                                                                            correction: false
                                                                        },
                                                                        'त्रुटिपूर्ण/अमान्य': {
                                                                            remark: true,
                                                                            remarkRequired: true,
                                                                            correction: true
                                                                        },
                                                                        'त्रुटिपूर्ण': {
                                                                            remark: true,
                                                                            remarkRequired: true,
                                                                            correction: true
                                                                        }
                                                                    };

                                                                    function applyStatusLogic(radio, isInit = false) {
                                                                        const row = radio.closest('[data-verify-row]');
                                                                        if (!row) return;

                                                                        const remarks = row.querySelectorAll('.verify-remark');
                                                                        const corrections = row.querySelectorAll('.verify-correction');
                                                                        const wrappers = row.querySelectorAll('.verify-correction-wrapper');

                                                                        // Reset remarks
                                                                        remarks.forEach(el => {
                                                                            el.required = false;
                                                                            el.classList.add('d-none');
                                                                        });

                                                                        // Reset corrections
                                                                        corrections.forEach(el => {
                                                                            el.required = false;
                                                                            el.classList.add('d-none');
                                                                            el.removeAttribute('data-min-one');
                                                                            // Do NOT clear the value
                                                                            // if (!isInit && el.type !== 'file') el.value = '';
                                                                        });

                                                                        wrappers.forEach(w => w.classList.add('d-none'));

                                                                        const rule = STATUS_RULES[radio.value];
                                                                        if (!rule) return;

                                                                        if (rule.remark) {
                                                                            remarks.forEach(el => {
                                                                                el.classList.remove('d-none');
                                                                                el.required = !!rule.remarkRequired;
                                                                            });
                                                                        }

                                                                        if (rule.correction) {
                                                                            corrections.forEach(el => {
                                                                                el.classList.remove('d-none');
                                                                                el.setAttribute('data-min-one', 'true');
                                                                            });
                                                                            wrappers.forEach(w => w.classList.remove('d-none'));
                                                                        }
                                                                    }

                                                                    // Status change
                                                                    document.addEventListener('change', e => {
                                                                        if (!e.target.classList.contains('verify-status-radio')) return;
                                                                        applyStatusLogic(e.target, false);
                                                                    });

                                                                    // Form validation
                                                                    const form = document.querySelector('form');
                                                                    form.addEventListener('submit', e => {

                                                                        const rows = document.querySelectorAll('[data-verify-row]');

                                                                        for (const row of rows) {
                                                                            const status = row.querySelector('.verify-status-radio:checked');
                                                                            if (!status) continue;

                                                                            const rule = STATUS_RULES[status.value];
                                                                            if (!rule) continue;

                                                                            if (rule.remarkRequired) {
                                                                                const remarks = row.querySelectorAll('.verify-remark');
                                                                                const filled = Array.from(remarks).some(el => el.value.trim() !== '');
                                                                                if (!filled) {
                                                                                    e.preventDefault();
                                                                                    alert('टिप्पणी (Remark) भरना अनिवार्य है।');
                                                                                    remarks[0]?.focus();
                                                                                    return;
                                                                                }
                                                                            }

                                                                            if (rule.correction) {

                                                                                const corrections = row.querySelectorAll('.verify-correction');

                                                                                if (corrections.length === 0) return;

                                                                                let filled = false;

                                                                                corrections.forEach(el => {

                                                                                    if (el.type === 'file') {
                                                                                        if (el.files && el.files.length > 0) {
                                                                                            filled = true;
                                                                                        }
                                                                                    } else {
                                                                                        if (el.value && el.value.trim() !== '') {
                                                                                            filled = true;
                                                                                        }
                                                                                    }

                                                                                });

                                                                                if (!filled) {
                                                                                    e.preventDefault();
                                                                                    alert('कम से कम एक सुधार विवरण (Date या Document) भरना अनिवार्य है।');
                                                                                    corrections[0].focus();
                                                                                    return;
                                                                                }
                                                                            }

                                                                        }
                                                                    });

                                                                    // Apply on load
                                                                    document.querySelectorAll('.verify-status-radio:checked')
                                                                        .forEach(radio => applyStatusLogic(radio, true));

                                                                });
                                                            </script>
                                                        </tbody>
                                                    </table>

                                                    <center>
                                                        <?php if ($doc_status == '') { ?>
                                                            <button type="submit" name="add_ver" class="btn btn-primary">Submit</button>
                                                        <?php } else { ?>
                                                            <button type="submit" name="update_ver" class="btn btn-warning">Update</button>
                                                        <?php } ?>
                                                    </center>

                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                    <script>
                                        document.addEventListener('DOMContentLoaded', function() {

                                            function handleStatusChange(radio) {

                                                const row = radio.closest('tr') || radio.closest('form');
                                                if (!row) return;

                                                const remark = row.querySelector('.js-remark');
                                                const files = row.querySelectorAll('.js-file');
                                                const selects = row.querySelectorAll('.js-select');
                                                const dates = row.querySelectorAll('.js-date');

                                                // 🔁 RESET EVERYTHING
                                                [...files, ...selects, ...dates].forEach(el => {
                                                    el.classList.add('d-none');
                                                    el.required = false;
                                                });

                                                if (remark) {
                                                    remark.classList.add('d-none');
                                                    remark.required = false;
                                                }

                                                /* ======================
                                                   अपठनीय/त्रुटिपूर्ण → FILE ONLY
                                                ====================== */
                                                if (radio.value === 'अपठनीय/त्रुटिपूर्ण') {

                                                    // if (remark) {
                                                    //     remark.classList.remove('d-none');
                                                    //     remark.required = true;
                                                    // }

                                                    files.forEach(el => {
                                                        el.classList.remove('d-none');
                                                        el.required = true;
                                                    });
                                                }


                                                /* ======================
                                                   त्रुटिपूर्ण → SELECT + DATE
                                                ====================== */
                                                else if (radio.value === 'अमान्य') {

                                                    if (remark) {
                                                        remark.classList.remove('d-none');
                                                        remark.required = false; // ⭐ default NOT required
                                                    }

                                                    selects.forEach(el => {
                                                        el.classList.remove('d-none');
                                                        el.required = true;
                                                    });

                                                    dates.forEach(el => {
                                                        el.classList.remove('d-none');
                                                        el.required = true;
                                                    });

                                                    /* =========================
                                                       🔹 EXTRA LOGIC FOR "अन्य"
                                                    ========================= */
                                                    const reasonSelect = row.querySelector('.js-reason');

                                                    if (reasonSelect && remark) {
                                                        reasonSelect.addEventListener('change', function() {

                                                            if (this.value === 'अन्य') {
                                                                remark.required = true;
                                                            } else {
                                                                remark.required = false;
                                                            }
                                                        });
                                                    }
                                                }
                                                /* ======================
                                                   पूर्णतः सही → NOTHING
                                                ====================== */
                                                else if (radio.value === 'जाँच योग्य') {
                                                    if (remark) {
                                                        remark.classList.remove('d-none');
                                                        remark.required = true;
                                                    }
                                                } else {
                                                    if (remark) {
                                                        remark.classList.remove('d-none');
                                                        remark.required = false;
                                                    }
                                                }
                                            }

                                            // 🔹 Attach to ALL radios
                                            document.querySelectorAll('input[type="radio"]').forEach(radio => {
                                                radio.addEventListener('change', function() {
                                                    handleStatusChange(this);
                                                });
                                            });

                                            // 🔹 Page load support (DB values)
                                            document.querySelectorAll('tr, form').forEach(container => {

                                                const checkedRadio = container.querySelector('input[type="radio"]:checked');
                                                const remark = container.querySelector('.js-remark');

                                                if (checkedRadio) {
                                                    handleStatusChange(checkedRadio);
                                                }
                                                // ⭐ NO RADIO SELECTED → SHOW REMARK
                                                else if (remark) {
                                                    remark.classList.remove('d-none');
                                                    remark.required = false;
                                                }
                                            });

                                        });
                                    </script>

                                    <hr>
                                    <?php
                                    if ($doc_status != '') {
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
                                                                <?php
                                                                if (($step3['is_ews'] ?? '') === 'Yes' && !empty($step3['ews_date'])) { ?>
                                                                    <span class="fw-bold">जारी दिनांक-</span><br>
                                                                <?php
                                                                    echo date('d-M-Y', strtotime($step3['ews_date']));
                                                                }
                                                                ?>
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
                                                            <td class="tada">
                                                                <?php
                                                                renderStatusRadios(
                                                                    'ews_status',
                                                                    $doc_verify['ews_status'] ?? '',
                                                                    ['पूर्णतः सही', 'अपठनीय/त्रुटिपूर्ण', 'जाँच योग्य', 'अमान्य'],
                                                                    $statusMaster
                                                                );
                                                                ?>
                                                            </td>

                                                            <!-- CDPO PREVIEW -->
                                                            <td>

                                                                <?php
                                                                if ($doc_verify['ews_status'] == 'अपठनीय/त्रुटिपूर्ण') {
                                                                    if (!empty($doc_verify['cdpo_ews_img'])) { ?>

                                                                        <iframe src="../assets/aww_doc/<?= htmlspecialchars($doc_verify['cdpo_ews_img']); ?>"
                                                                            style="width:100%;height:100%;border:none;"></iframe>

                                                                        <a href="../assets/aww_doc/<?= htmlspecialchars($doc_verify['cdpo_ews_img']); ?>"
                                                                            target="_blank" class="d-block text-center small mt-1">
                                                                            View Full <i class="fa fa-external-link"></i>
                                                                        </a>
                                                                <?php }
                                                                } else if (!empty($doc_verify['cdpo_is_ews'])) {
                                                                    echo htmlspecialchars($doc_verify['cdpo_is_ews'] ?? '') . "<br>";
                                                                } else if (!empty($doc_verify['ews_remark'])) {
                                                                    echo htmlspecialchars($doc_verify['ews_remark'] ?? '') . "<br>";
                                                                } else {
                                                                    echo "NA";
                                                                }
                                                                ?>
                                                            </td>

                                                            <!-- CDPO INPUT -->
                                                            <td>
                                                                <input type="hidden" value="<?php echo $step3['ews_img']; ?>" name="ews_img">
                                                                <input type="hidden" value="<?php echo $step3['ews_date']; ?>" name="aww_ews_issue_date">
                                                                <input type="hidden" value="<?php echo $step3['is_ews']; ?>" name="aww_is_ews">
                                                                <!-- <?php
                                                                        if (empty($step3['is_ews'])) {
                                                                        ?>
                                                                    <select name="aww_is_ews" class="form-select" required>
                                                                        <option value="" disabled
                                                                            <?= empty($doc_verify['aww_is_ews']) ? 'selected' : '' ?>>
                                                                            Select EWS Category
                                                                        </option>

                                                                        <option value="Yes"
                                                                            <?= ($doc_verify['aww_is_ews'] === 'Yes') ? 'selected' : '' ?>>
                                                                            Yes
                                                                        </option>

                                                                        <option value="No"
                                                                            <?= ($doc_verify['aww_is_ews'] === 'No') ? 'selected' : '' ?>>
                                                                            No
                                                                        </option>
                                                                    </select>

                                                                <?php } else { ?>
                                                                    <input type="hidden" value="<?php echo $step3['is_ews']; ?>" name="aww_is_ews">
                                                                <?php } ?> -->
                                                                <!-- SELECT (for त्रुटिपूर्ण) -->
                                                                <select name="cdpo_is_ews"
                                                                    class="form-select js-correction js-select d-none js-reason">
                                                                    <option value="" disabled selected>त्रुटि का कारण चुनें</option>
                                                                    <option value="प्रमाण पत्र EWS वर्ग से संबंधित नहीं है।">प्रमाण पत्र EWS वर्ग से संबंधित नहीं है।</option>
                                                                    <option value="प्रमाण पत्र वैधता अवधि में नहीं है।">प्रमाण पत्र वैधता अवधि में नहीं है।</option>
                                                                    <option value="प्रमाण पत्र अभ्यर्थी के नाम से जारी नहीं है।">प्रमाण पत्र अभ्यर्थी के नाम से जारी नहीं है।</option>
                                                                    <option value="अन्य">अन्य</option>
                                                                </select>

                                                                <!-- FILE (for अपठनीय/त्रुटिपूर्ण) -->
                                                                <?php
                                                                if (empty($doc_verify['cdpo_ews_img'])) {
                                                                ?>
                                                                    <input type="file"
                                                                        name="cdpo_ews_img"
                                                                        accept=".jpg,.jpeg,.png,.pdf"
                                                                        class="form-control js-correction js-file d-none mt-1">
                                                                <?php } else { ?>
                                                                    <br>
                                                                    <a href="aww_step1_verify.php?rem_ews_img=<?php echo $form_id; ?>"
                                                                        class="btn btn-secondary btn-sm js-file">
                                                                        <small>Document already uploaded. Click here to remove</small>
                                                                    </a>
                                                                <?php } ?>

                                                                <!-- REMARK (always exists but hidden initially) -->
                                                                <textarea name="ews_remark"
                                                                    class="form-control mb-1 js-remark d-none"
                                                                    rows="2"><?= $doc_verify['ews_remark'] ?></textarea>

                                                            </td>

                                                            <td align="center">
                                                                <input type="submit" name="sub_ews_img"
                                                                    class="btn btn-primary" value="Submit">
                                                            </td>

                                                        </tr>
                                                        <?php
                                                        if (isset($_POST['sub_ews_img'])) {

                                                            $aww_ews_issue_date = $_POST['aww_ews_issue_date'] ?? '';
                                                            $aww_is_ews = $_POST['aww_is_ews'] ?? '';
                                                            $cdpo_is_ews = $_POST['cdpo_is_ews'] ?? '';
                                                            $ews_remark = $_POST['ews_remark'] ?? '';
                                                            $ews_status = $_POST['ews_status'] ?? '';
                                                            $ews_img = $_POST['ews_img'];

                                                            $user_ip = $_SERVER['REMOTE_ADDR'];
                                                            date_default_timezone_set("Asia/Calcutta");
                                                            $date = date('Y-m-d H:i:s');

                                                            /* =========================
                                                                IMAGE UPLOAD (OPTIONAL)
                                                                ========================= */

                                                            if (!empty($_FILES['cdpo_ews_img']['name'])) {

                                                                $originalName = $_FILES['cdpo_ews_img']['name'];
                                                                $ext = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));

                                                                $allowed = ['jpg', 'jpeg', 'png', 'pdf'];

                                                                if (in_array($ext, $allowed)) {

                                                                    $cdpo_ews_img = rand(1000, 999999999) . '.' . $ext;

                                                                    move_uploaded_file(
                                                                        $_FILES['cdpo_ews_img']['tmp_name'],
                                                                        "../assets/aww_doc/" . $cdpo_ews_img
                                                                    );
                                                                }
                                                            } else {
                                                                $cdpo_ews_img = $ews_img;
                                                            }

                                                            /* =========================
                                                                UPDATE QUERY
                                                                ========================= */
                                                            $sql1 = " UPDATE aww_doc_verify SET aww_is_ews='$aww_is_ews', aww_ews_issue_date='$aww_ews_issue_date', cdpo_is_ews='$cdpo_is_ews', ews_status='$ews_status', ews_remark='$ews_remark', cdpo_ews_img='$cdpo_ews_img' WHERE form_id='$form_id' ";

                                                            $sql2 = "INSERT INTO aww_log ( id, form_id, action, fill_by, user_ip, date ) VALUES(NULL, '$form_id', 'EWS Deatils Submitted', 'CDPO', '$user_ip', '$date')";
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

                                                            $user_ip = $_SERVER['REMOTE_ADDR'];
                                                            date_default_timezone_set("Asia/Calcutta");
                                                            $date = date('Y-m-d H:i:s');
                                                            // Remove Joining Letter from DB
                                                            $sql = "UPDATE aww_doc_verify SET cdpo_ews_img='', ews_status=''  WHERE form_id='$form_id'";

                                                            $sql2 = "INSERT INTO aww_log ( id, form_id, action, fill_by, user_ip, date ) VALUES(NULL, '$form_id', 'EWS Image Removed', 'CDPO', '$user_ip', '$date')";
                                                            if (mysqli_query($con, $sql) && mysqli_query($con, $sql2)) {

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
                                                                <?php if ($step1['caste_cat'] == 'OBC') { ?>
                                                                    <span class="fw-bold">जारी दिनांक-</span><br>
                                                                <?php echo date('d-M-Y', strtotime($step3['obc_date']));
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
                                                            <td class="tada">
                                                                <?php
                                                                renderStatusRadios(
                                                                    'caste_status',
                                                                    $doc_verify['caste_status'] ?? '',
                                                                    ['पूर्णतः सही', 'अपठनीय/त्रुटिपूर्ण', 'जाँच योग्य', 'अमान्य'],
                                                                    $statusMaster
                                                                );
                                                                ?>
                                                            </td>
                                                            <!-- CDPO PREVIEW -->
                                                            <td>
                                                                <?php
                                                                if ($doc_verify['caste_status'] == 'अपठनीय/त्रुटिपूर्ण') {
                                                                    if (!empty($doc_verify['cdpo_caste_img'])) { ?>

                                                                        <iframe src="../assets/aww_doc/<?= htmlspecialchars($doc_verify['cdpo_caste_img']); ?>"
                                                                            style="width:100%;height:100%;border:none;"></iframe>

                                                                        <a href="../assets/aww_doc/<?= htmlspecialchars($doc_verify['cdpo_caste_img']); ?>"
                                                                            target="_blank" class="d-block text-center small mt-1">
                                                                            View Full <i class="fa fa-external-link"></i>
                                                                        </a>
                                                                <?php }
                                                                } else if (!empty($doc_verify['cdpo_caste'])) {
                                                                    echo htmlspecialchars($doc_verify['cdpo_caste'] ?? '') . "<br>";
                                                                } else if (!empty($doc_verify['caste_remark'])) {
                                                                    echo htmlspecialchars($doc_verify['caste_remark'] ?? '') . "<br>";
                                                                } else {
                                                                    echo "NA";
                                                                }
                                                                ?>

                                                            </td>

                                                            <!-- CDPO INPUT -->
                                                            <td>
                                                                <input type="hidden" value="<?php echo $step1['caste_cat']; ?>" name="aww_caste_cat">
                                                                <input type="hidden" value="<?php echo $step3['caste_img']; ?>" name="caste_img">
                                                                <input type="hidden" value="<?php echo $step3['obc_date']; ?>" name="aww_caste_issue_date">
                                                                <!-- SELECT (for त्रुटिपूर्ण) -->
                                                                <select name="cdpo_caste"
                                                                    class="form-select js-correction js-select d-none js-reason">
                                                                    <option value="" disabled selected>त्रुटि का कारण चुनें</option>
                                                                    <option value="प्रमाण पत्र <?php echo $step1['caste_cat']; ?> वर्ग से संबंधित नहीं है।">प्रमाण पत्र <?php echo $step1['caste_cat']; ?> वर्ग से संबंधित नहीं है।</option>
                                                                    <option value="प्रमाण पत्र वैधता अवधि में नहीं है।">प्रमाण पत्र वैधता अवधि में नहीं है।</option>
                                                                    <option value="प्रमाण पत्र मान्य नहीं है।">प्रमाण पत्र मान्य नहीं है।</option>
                                                                    <option value="अन्य">अन्य</option>
                                                                </select>

                                                                <!-- FILE (for अपठनीय/त्रुटिपूर्ण) -->
                                                                <?php
                                                                if ($doc_verify['cdpo_caste_img'] == '') {
                                                                ?>
                                                                    <input type="file"
                                                                        name="cdpo_caste_img"
                                                                        accept=".jpg,.jpeg,.png,.pdf"
                                                                        class="form-control js-correction js-file d-none mt-1">
                                                                <?php } else { ?>
                                                                    <br>
                                                                    <a href="aww_step1_verify.php?rem_cdpo_caste_img=<?php echo $form_id; ?>"
                                                                        class="btn btn-secondary btn-sm js-file">
                                                                        <small>Document already uploaded. Click here to remove</small>
                                                                    </a>
                                                                <?php } ?>
                                                                <!-- REMARK (always exists but hidden initially) -->
                                                                <textarea name="caste_remark"
                                                                    class="form-control mb-1 js-remark d-none"
                                                                    rows="2"><?= $doc_verify['caste_remark'] ?></textarea>

                                                            </td>

                                                            <td align="center">
                                                                <input type="submit" name="sub_cdpo_caste_img"
                                                                    class="btn btn-primary" value="Submit">
                                                            </td>

                                                        </tr>
                                                        <?php
                                                        if (isset($_POST['sub_cdpo_caste_img'])) {

                                                            $aww_caste_issue_date = $_POST['aww_caste_issue_date'] ?? '';
                                                            $aww_caste_cat = $_POST['aww_caste_cat'] ?? '';
                                                            $cdpo_caste = $_POST['cdpo_caste'] ?? '';
                                                            $caste_remark = $_POST['caste_remark'] ?? '';
                                                            $caste_status = $_POST['caste_status'] ?? '';
                                                            $caste_img = $_POST['caste_img'];

                                                            $user_ip = $_SERVER['REMOTE_ADDR'];
                                                            date_default_timezone_set("Asia/Calcutta");
                                                            $date = date('Y-m-d H:i:s');

                                                            /* =========================
                                                                IMAGE UPLOAD (OPTIONAL)
                                                                ========================= */

                                                            if (!empty($_FILES['cdpo_caste_img']['name'])) {

                                                                $originalName = $_FILES['cdpo_caste_img']['name'];
                                                                $ext = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));

                                                                $allowed = ['jpg', 'jpeg', 'png', 'pdf'];

                                                                if (in_array($ext, $allowed)) {

                                                                    $cdpo_caste_img = rand(1000, 999999999) . '.' . $ext;

                                                                    move_uploaded_file(
                                                                        $_FILES['cdpo_caste_img']['tmp_name'],
                                                                        "../assets/aww_doc/" . $cdpo_caste_img
                                                                    );
                                                                }
                                                            } else {
                                                                $cdpo_caste_img = $caste_img;
                                                            }

                                                            /* =========================
                                                                UPDATE QUERY
                                                                ========================= */

                                                            $sql1 = " UPDATE aww_doc_verify SET aww_caste_cat ='$aww_caste_cat' , aww_caste_issue_date='$aww_caste_issue_date', cdpo_caste='$cdpo_caste', caste_status='$caste_status', caste_remark='$caste_remark', cdpo_caste_img='$cdpo_caste_img' WHERE form_id='$form_id' ";

                                                            $sql2 = "INSERT INTO aww_log ( id, form_id, action, fill_by, user_ip, date ) VALUES(NULL, '$form_id', 'Caste Details Submitted', 'CDPO', '$user_ip', '$date')";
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

                                                            $user_ip = $_SERVER['REMOTE_ADDR'];
                                                            date_default_timezone_set("Asia/Calcutta");
                                                            $date = date('Y-m-d H:i:s');
                                                            // Remove Joining Letter from DB
                                                            $sql = "UPDATE aww_doc_verify SET cdpo_caste_img='', caste_status='' WHERE form_id='$form_id'";

                                                            $sql2 = "INSERT INTO aww_log ( id, form_id, action, fill_by, user_ip, date ) VALUES(NULL, '$form_id', 'Caste Image Removed', 'CDPO', '$user_ip', '$date')";
                                                            if (mysqli_query($con, $sql) && mysqli_query($con, $sql2)) {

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
                                                            <td class="tada">
                                                                <?php
                                                                renderStatusRadios(
                                                                    'senani_status',
                                                                    $doc_verify['senani_status'] ?? '',
                                                                    ['पूर्णतः सही', 'अपठनीय/त्रुटिपूर्ण', 'जाँच योग्य', 'अमान्य'],
                                                                    $statusMaster
                                                                );
                                                                ?>
                                                            </td>
                                                            <!-- CDPO PREVIEW -->
                                                            <td>
                                                                <?php
                                                                if ($doc_verify['senani_status'] == 'अपठनीय/त्रुटिपूर्ण') {
                                                                    if (!empty($doc_verify['cdpo_senani_img'])) { ?>

                                                                        <iframe src="../assets/aww_doc/<?= htmlspecialchars($doc_verify['cdpo_senani_img']); ?>"
                                                                            style="width:100%;height:100%;border:none;"></iframe>

                                                                        <a href="../assets/aww_doc/<?= htmlspecialchars($doc_verify['cdpo_senani_img']); ?>"
                                                                            target="_blank" class="d-block text-center small mt-1">
                                                                            View Full <i class="fa fa-external-link"></i>
                                                                        </a>
                                                                <?php }
                                                                } else if (!empty($doc_verify['cdpo_senani'])) {
                                                                    echo htmlspecialchars($doc_verify['cdpo_senani'] ?? '') . "<br>";
                                                                } else if (!empty($doc_verify['senani_remark'])) {
                                                                    echo htmlspecialchars($doc_verify['senani_remark'] ?? '') . "<br>";
                                                                } else {
                                                                    echo "NA";
                                                                }
                                                                ?>
                                                            </td>

                                                            <!-- CDPO INPUT -->
                                                            <td>
                                                                <input type="hidden" name="aww_senani" value="<?php echo $step1_other['senani']; ?>">
                                                                <input type="hidden" name="senani_img" value="<?php echo $step3['senani_img']; ?>">
                                                                <!-- SELECT (for त्रुटिपूर्ण) -->
                                                                <select name="cdpo_senani"
                                                                    class="form-select js-correction js-select d-none js-reason">
                                                                    <option value="" disabled selected>त्रुटि का कारण चुनें</option>
                                                                    <option value="प्रमाण पत्र स्वतंत्रता संग्राम सेनानी वर्ग से संबंधित नहीं है।">प्रमाण पत्र स्वतंत्रता संग्राम सेनानी वर्ग से संबंधित नहीं है।</option>
                                                                    <option value="प्रमाण पत्र अभ्यर्थी के नाम से जारी नहीं है।">प्रमाण पत्र अभ्यर्थी के नाम से जारी नहीं है।</option>
                                                                    <option value="प्रमाण पत्र मान्य नहीं है।">प्रमाण पत्र मान्य नहीं है।</option>
                                                                    <option value="अन्य">अन्य</option>
                                                                </select>

                                                                <!-- FILE (for अपठनीय/त्रुटिपूर्ण) -->
                                                                <?php
                                                                if ($doc_verify['cdpo_senani_img'] == '') {
                                                                ?>
                                                                    <input type="file"
                                                                        name="cdpo_senani_img"
                                                                        accept=".jpg,.jpeg,.png,.pdf"
                                                                        class="form-control js-correction js-file d-none mt-1">
                                                                <?php } else { ?>
                                                                    <br>
                                                                    <a href="aww_step1_verify.php?rem_cdpo_senani_img=<?php echo $form_id; ?>"
                                                                        class="btn btn-secondary btn-sm js-file">
                                                                        <small>Document already uploaded. Click here to remove</small>
                                                                    </a>
                                                                <?php } ?>
                                                                <!-- REMARK (always exists but hidden initially) -->
                                                                <textarea name="senani_remark"
                                                                    class="form-control mb-1 js-remark d-none"
                                                                    rows="2"><?= $doc_verify['senani_remark'] ?></textarea>

                                                            </td>

                                                            <td align="center">
                                                                <input type="submit" name="sub_cdpo_senani_img"
                                                                    class="btn btn-primary" value="Submit">
                                                            </td>

                                                        </tr>
                                                        <?php
                                                        if (isset($_POST['sub_cdpo_senani_img'])) {

                                                            $aww_senani = $_POST['aww_senani'] ?? '';
                                                            $cdpo_senani = $_POST['cdpo_senani'] ?? '';
                                                            $senani_remark = $_POST['senani_remark'] ?? '';
                                                            $senani_status = $_POST['senani_status'] ?? '';
                                                            $senani_img = $_POST['senani_img'];

                                                            $user_ip = $_SERVER['REMOTE_ADDR'];
                                                            date_default_timezone_set("Asia/Calcutta");
                                                            $date = date('Y-m-d H:i:s');

                                                            /* =========================
                                                                IMAGE UPLOAD (OPTIONAL)
                                                                ========================= */

                                                            if (!empty($_FILES['cdpo_senani_img']['name'])) {

                                                                $originalName = $_FILES['cdpo_senani_img']['name'];
                                                                $ext = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));

                                                                $allowed = ['jpg', 'jpeg', 'png', 'pdf'];

                                                                if (in_array($ext, $allowed)) {

                                                                    $cdpo_senani_img = rand(1000, 999999999) . '.' . $ext;

                                                                    move_uploaded_file(
                                                                        $_FILES['cdpo_senani_img']['tmp_name'],
                                                                        "../assets/aww_doc/" . $cdpo_senani_img
                                                                    );
                                                                }
                                                            } else {
                                                                $cdpo_senani_img = $senani_img;
                                                            }

                                                            /* =========================
                                                                UPDATE QUERY
                                                                ========================= */
                                                            $sql1 = " UPDATE aww_doc_verify SET aww_senani='$aww_senani', cdpo_senani='$cdpo_senani', senani_status='$senani_status', senani_remark='$senani_remark', cdpo_senani_img='$cdpo_senani_img' WHERE form_id='$form_id' ";

                                                            $sql2 = "INSERT INTO aww_log ( id, form_id, action, fill_by, user_ip, date ) VALUES(NULL, '$form_id', 'Senani Details Submitted', 'CDPO', '$user_ip', '$date')";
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

                                                            $user_ip = $_SERVER['REMOTE_ADDR'];
                                                            date_default_timezone_set("Asia/Calcutta");
                                                            $date = date('Y-m-d H:i:s');
                                                            // Remove Joining Letter from DB
                                                            $sql = "UPDATE aww_doc_verify SET cdpo_senani_img='', senani_status='' WHERE form_id='$form_id'";

                                                            $sql2 = "INSERT INTO aww_log ( id, form_id, action, fill_by, user_ip, date ) VALUES(NULL, '$form_id', 'Senani Image Removed', 'CDPO', '$user_ip', '$date')";
                                                            if (mysqli_query($con, $sql) && mysqli_query($con, $sql2)) {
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
                                                    <form action="" method="POST" enctype="multipart/form-data">
                                                        <tr>
                                                            <td><?= $a++; ?></td>

                                                            <td>उत्तराखंड राज्य आंदोलनकारी/आश्रित</td>

                                                            <td>
                                                                <?php if (!empty($doc_verify['andolan_status'])) { ?>
                                                                    <?= htmlspecialchars($doc_verify['andolan_status']); ?>
                                                                <?php } else { ?>
                                                                    <span class="blink">! Not Filled</span>
                                                                <?php } ?>
                                                            </td>

                                                            <td><?= $step1_other['andolan']; ?></td>

                                                            <td>
                                                                <?php if ($step1_other['andolan'] == 'Yes') { ?>
                                                                    <iframe src="../assets/aww_doc/<?= $step3['andolan_img']; ?>"
                                                                        style="width:100%;height:100%;border:none;"></iframe>
                                                                    <a href="../assets/aww_doc/<?= htmlspecialchars($step3['andolan_img']); ?>"
                                                                        target="_blank" class="d-block text-center small mt-1">
                                                                        View Full <i class="fa fa-external-link"></i>
                                                                    </a>
                                                                <?php } else {
                                                                    echo "NA";
                                                                } ?>
                                                            </td>

                                                            <!-- STATUS -->
                                                            <td class="tada">
                                                                <?php
                                                                renderStatusRadios(
                                                                    'andolan_status',
                                                                    $doc_verify['andolan_status'] ?? '',
                                                                    ['पूर्णतः सही', 'अपठनीय/त्रुटिपूर्ण', 'जाँच योग्य', 'अमान्य'],
                                                                    $statusMaster
                                                                );
                                                                ?>
                                                            </td>

                                                            <!-- CDPO PREVIEW -->
                                                            <td>
                                                                <?php
                                                                if ($doc_verify['andolan_status'] == 'अपठनीय/त्रुटिपूर्ण') {
                                                                    if (!empty($doc_verify['cdpo_andolan_img'])) { ?>

                                                                        <iframe src="../assets/aww_doc/<?= htmlspecialchars($doc_verify['cdpo_andolan_img']); ?>"
                                                                            style="width:100%;height:100%;border:none;"></iframe>

                                                                        <a href="../assets/aww_doc/<?= htmlspecialchars($doc_verify['cdpo_andolan_img']); ?>"
                                                                            target="_blank" class="d-block text-center small mt-1">
                                                                            View Full <i class="fa fa-external-link"></i>
                                                                        </a>
                                                                <?php }
                                                                } else if (!empty($doc_verify['cdpo_andolan'])) {
                                                                    echo htmlspecialchars($doc_verify['cdpo_andolan'] ?? '') . "<br>";
                                                                } else if (!empty($doc_verify['andolan_remark'])) {
                                                                    echo htmlspecialchars($doc_verify['andolan_remark'] ?? '') . "<br>";
                                                                } else {
                                                                    echo "NA";
                                                                }
                                                                ?>
                                                            </td>

                                                            <!-- CDPO INPUT -->
                                                            <td>
                                                                <input name="andolan_img" value="<?php echo $step3['andolan_img']; ?>" type="hidden">
                                                                <input name="aww_andolan" value="<?php echo $step1_other['andolan']; ?>" type="hidden">
                                                                <!-- SELECT (for त्रुटिपूर्ण) -->
                                                                <select name="cdpo_andolan"
                                                                    class="form-select js-correction js-select d-none js-reason">
                                                                    <option value="" disabled selected>त्रुटि का कारण चुनें</option>
                                                                    <option value="प्रमाण पत्र उत्तराखंड राज्य आंदोलनकारी/आश्रित वर्ग से संबंधित नहीं है।">प्रमाण पत्र उत्तराखंड राज्य आंदोलनकारी/आश्रित वर्ग से संबंधित नहीं है।</option>
                                                                    <option value="प्रमाण पत्र अभ्यर्थी के नाम से जारी नहीं है।">प्रमाण पत्र अभ्यर्थी के नाम से जारी नहीं है।</option>
                                                                    <option value="प्रमाण पत्र मान्य नहीं है।">प्रमाण पत्र मान्य नहीं है।</option>
                                                                    <option value="अन्य">अन्य</option>
                                                                </select>

                                                                <!-- FILE (for अपठनीय/त्रुटिपूर्ण) -->
                                                                <?php
                                                                if ($doc_verify['cdpo_andolan_img'] == '') {
                                                                ?>
                                                                    <input type="file"
                                                                        name="cdpo_andolan_img"
                                                                        accept=".jpg,.jpeg,.png,.pdf"
                                                                        class="form-control js-correction js-file d-none mt-1">
                                                                <?php } else { ?>
                                                                    <br>
                                                                    <a href="aww_step1_verify.php?rem_cdpo_andolan_img=<?php echo $form_id; ?>"
                                                                        class="btn btn-secondary btn-sm js-file">
                                                                        <small>Document already uploaded. Click here to remove</small>
                                                                    </a>
                                                                <?php } ?>
                                                                <!-- REMARK (always exists but hidden initially) -->
                                                                <textarea name="andolan_remark"
                                                                    class="form-control mb-1 js-remark d-none"
                                                                    rows="2"><?= $doc_verify['andolan_remark'] ?></textarea>

                                                            </td>

                                                            <td align="center">
                                                                <input type="submit" name="sub_cdpo_andolan_img"
                                                                    class="btn btn-primary" value="Submit">
                                                            </td>

                                                        </tr>
                                                        <?php
                                                        if (isset($_POST['sub_cdpo_andolan_img'])) {

                                                            $aww_andolan = $_POST['aww_andolan'] ?? '';
                                                            $cdpo_andolan = $_POST['cdpo_andolan'] ?? '';
                                                            $andolan_remark = $_POST['andolan_remark'] ?? '';
                                                            $andolan_status = $_POST['andolan_status'] ?? '';
                                                            $andolan_img = $_POST['andolan_img'];

                                                            $user_ip = $_SERVER['REMOTE_ADDR'];
                                                            date_default_timezone_set("Asia/Calcutta");
                                                            $date = date('Y-m-d H:i:s');

                                                            /* =========================
                                                                IMAGE UPLOAD (OPTIONAL)
                                                                ========================= */

                                                            if (!empty($_FILES['cdpo_andolan_img']['name'])) {

                                                                $originalName = $_FILES['cdpo_andolan_img']['name'];
                                                                $ext = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));

                                                                $allowed = ['jpg', 'jpeg', 'png', 'pdf'];

                                                                if (in_array($ext, $allowed)) {

                                                                    $cdpo_andolan_img = rand(1000, 999999999) . '.' . $ext;

                                                                    move_uploaded_file(
                                                                        $_FILES['cdpo_andolan_img']['tmp_name'],
                                                                        "../assets/aww_doc/" . $cdpo_andolan_img
                                                                    );
                                                                }
                                                            } else {
                                                                $cdpo_andolan_img = $andolan_img;
                                                            }

                                                            /* =========================
                                                                UPDATE QUERY
                                                                ========================= */
                                                            $sql1 = " UPDATE aww_doc_verify SET aww_andolan='$aww_andolan', cdpo_andolan='$cdpo_andolan', andolan_status='$andolan_status', andolan_remark='$andolan_remark' , cdpo_andolan_img = '$cdpo_andolan_img' WHERE form_id='$form_id' ";

                                                            $sql2 = "INSERT INTO aww_log ( id, form_id, action, fill_by, user_ip, date ) VALUES(NULL, '$form_id', 'Andolan Details Submitted', 'CDPO', '$user_ip', '$date')";
                                                            if (mysqli_query($con, $sql1) && mysqli_query($con, $sql2)) {

                                                                echo "<script>alert('Andolan Details is Submitted Successfully...')</script>";
                                                                echo "<script>window.open('aww_step1_verify.php','_self')</script>";
                                                            } else {
                                                                echo "<script>alert('Something went Wrong... please logout and try again')</script>";
                                                                echo "<script>window.open('aww_step1_verify.php','_self')</script>";
                                                            }
                                                        }

                                                        if (isset($_GET['rem_cdpo_andolan_img'])) {
                                                            $form_id = $_GET['rem_cdpo_andolan_img'];

                                                            $user_ip = $_SERVER['REMOTE_ADDR'];
                                                            date_default_timezone_set("Asia/Calcutta");
                                                            $date = date('Y-m-d H:i:s');
                                                            // Remove Joining Letter from DB
                                                            $sql = "UPDATE aww_doc_verify SET cdpo_andolan_img='', andolan_status='' WHERE form_id='$form_id'";

                                                            $sql2 = "INSERT INTO aww_log ( id, form_id, action, fill_by, user_ip, date ) VALUES(NULL, '$form_id', 'Andolan Image Removed', 'CDPO', '$user_ip', '$date')";
                                                            if (mysqli_query($con, $sql) && mysqli_query($con, $sql2)) {
                                                                echo "<script>alert('Andolan Image is removed. You can reupload it now...')</script>";
                                                                echo "<script>window.open('aww_step1_verify.php','_self')</script>";
                                                            } else {
                                                                echo "<script>alert('Something went Wrong...')</script>";
                                                                echo "<script>window.open('aww_step1_verify.php','_self')</script>";
                                                            }
                                                        }
                                                        ?>
                                                    </form>

                                                    <!-- state award -->
                                                    <form action="" method="POST" enctype="multipart/form-data">
                                                        <tr>
                                                            <td><?= $a++; ?></td>

                                                            <td>आंगनवाड़ी कार्यकर्त्री राज्य स्तरीय पुरस्कार
                                                                <br>
                                                                <a href="../assets/documents/award_list.pdf"
                                                                    target="_blank" class="d-block text-center small mt-1">
                                                                    View Award List <i class="fa fa-external-link"></i>
                                                            </td>

                                                            <td>
                                                                <?php if (!empty($doc_verify['state_award_status'])) { ?>
                                                                    <?= htmlspecialchars($doc_verify['state_award_status']); ?>
                                                                <?php } else { ?>
                                                                    <span class="blink">! Not Filled</span>
                                                                <?php } ?>
                                                            </td>

                                                            <td><?= $step1_other['state_award']; ?></td>

                                                            <td>
                                                                <?php if ($step1_other['state_award'] == 'Yes') { ?>
                                                                    <iframe src="../assets/aww_doc/<?= $step3['state_award_img']; ?>"
                                                                        style="width:100%;height:100%;border:none;"></iframe>
                                                                    <a href="../assets/aww_doc/<?= htmlspecialchars($step3['state_award_img']); ?>"
                                                                        target="_blank" class="d-block text-center small mt-1">
                                                                        View Full <i class="fa fa-external-link"></i>
                                                                    </a>
                                                                <?php } else {
                                                                    echo "NA";
                                                                } ?>
                                                            </td>

                                                            <!-- STATUS -->
                                                            <td class="tada">
                                                                <?php
                                                                renderStatusRadios(
                                                                    'state_award_status',
                                                                    $doc_verify['state_award_status'] ?? '',
                                                                    ['पूर्णतः सही', 'अपठनीय/त्रुटिपूर्ण', 'अमान्य'],
                                                                    $statusMaster
                                                                );
                                                                ?>
                                                            </td>

                                                            <!-- CDPO PREVIEW -->
                                                            <td>
                                                                <?php
                                                                if ($doc_verify['state_award_status'] == 'अपठनीय/त्रुटिपूर्ण') {
                                                                    if (!empty($doc_verify['cdpo_state_award_img'])) { ?>

                                                                        <iframe src="../assets/aww_doc/<?= htmlspecialchars($doc_verify['cdpo_state_award_img']); ?>"
                                                                            style="width:100%;height:100%;border:none;"></iframe>

                                                                        <a href="../assets/aww_doc/<?= htmlspecialchars($doc_verify['cdpo_state_award_img']); ?>"
                                                                            target="_blank" class="d-block text-center small mt-1">
                                                                            View Full <i class="fa fa-external-link"></i>
                                                                        </a>
                                                                <?php }
                                                                } else if (!empty($doc_verify['cdpo_state_award'])) {
                                                                    echo htmlspecialchars($doc_verify['cdpo_state_award'] ?? '') . "<br>";
                                                                } else if (!empty($doc_verify['state_award_remark'])) {
                                                                    echo htmlspecialchars($doc_verify['state_award_remark'] ?? '') . "<br>";
                                                                } else {
                                                                    echo "NA";
                                                                }
                                                                ?>
                                                            </td>

                                                            <!-- CDPO INPUT -->
                                                            <td>
                                                                <input type="hidden" name="state_award_img" value="<?php echo $step3['state_award_img']; ?>">
                                                                <input type="hidden" name="aww_state_award" value="<?php echo $step1_other['state_award']; ?>">
                                                                <!-- SELECT (for त्रुटिपूर्ण) -->
                                                                <select name="cdpo_state_award"
                                                                    class="form-select js-correction js-select d-none js-reason">
                                                                    <option value="" disabled selected>त्रुटि का कारण चुनें</option>
                                                                    <option value="प्रमाण पत्र आंगनवाड़ी कार्यकर्त्री राज्य स्तरीय पुरस्कार वर्ग से संबंधित नहीं है।">प्रमाण पत्र आंगनवाड़ी कार्यकर्त्री राज्य स्तरीय पुरस्कार वर्ग से संबंधित नहीं है।</option>
                                                                    <option value="प्रमाण पत्र अभ्यर्थी के नाम से जारी नहीं है।">प्रमाण पत्र अभ्यर्थी के नाम से जारी नहीं है।</option>
                                                                    <option value="प्रमाण पत्र मान्य नहीं है।">प्रमाण पत्र मान्य नहीं है।</option>
                                                                    <option value="अन्य">अन्य</option>
                                                                </select>

                                                                <!-- FILE (for अपठनीय/त्रुटिपूर्ण) -->
                                                                <?php
                                                                if ($doc_verify['cdpo_state_award_img'] == '') {
                                                                ?>
                                                                    <input type="file"
                                                                        name="cdpo_state_award_img"
                                                                        accept=".jpg,.jpeg,.png,.pdf"
                                                                        class="form-control js-correction js-file d-none mt-1">
                                                                <?php } else { ?>
                                                                    <br>
                                                                    <a href="aww_step1_verify.php?rem_cdpo_state_award_img=<?php echo $form_id; ?>"
                                                                        class="btn btn-secondary btn-sm js-file">
                                                                        <small>Document already uploaded. Click here to remove</small>
                                                                    </a>
                                                                <?php } ?>
                                                                <!-- REMARK (always exists but hidden initially) -->
                                                                <textarea name="state_award_remark"
                                                                    class="form-control mb-1 js-remark d-none"
                                                                    rows="2"><?= $doc_verify['state_award_remark'] ?></textarea>

                                                            </td>

                                                            <td align="center">
                                                                <input type="submit" name="sub_cdpo_state_award_img"
                                                                    class="btn btn-primary" value="Submit">
                                                            </td>

                                                        </tr>
                                                        <?php
                                                        if (isset($_POST['sub_cdpo_state_award_img'])) {

                                                            $aww_state_award = $_POST['aww_state_award'] ?? '';
                                                            $cdpo_state_award = $_POST['cdpo_state_award'] ?? '';
                                                            $state_award_remark = $_POST['state_award_remark'] ?? '';
                                                            $state_award_status = $_POST['state_award_status'] ?? '';
                                                            $state_award_img = $_POST['state_award_img'];

                                                            $user_ip = $_SERVER['REMOTE_ADDR'];
                                                            date_default_timezone_set("Asia/Calcutta");
                                                            $date = date('Y-m-d H:i:s');

                                                            /* =========================
                                                                IMAGE UPLOAD (OPTIONAL)
                                                                ========================= */

                                                            if (!empty($_FILES['cdpo_state_award_img']['name'])) {

                                                                $originalName = $_FILES['cdpo_state_award_img']['name'];
                                                                $ext = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));

                                                                $allowed = ['jpg', 'jpeg', 'png', 'pdf'];

                                                                if (in_array($ext, $allowed)) {

                                                                    $cdpo_state_award_img = rand(1000, 999999999) . '.' . $ext;

                                                                    move_uploaded_file(
                                                                        $_FILES['cdpo_state_award_img']['tmp_name'],
                                                                        "../assets/aww_doc/" . $cdpo_state_award_img
                                                                    );
                                                                }
                                                            } else {
                                                                $cdpo_state_award_img = $state_award_img;
                                                            }

                                                            /* =========================
                                                                UPDATE QUERY
                                                                ========================= */
                                                            $sql1 = " UPDATE aww_doc_verify SET aww_state_award='$aww_state_award', cdpo_state_award='$cdpo_state_award', state_award_status='$state_award_status', state_award_remark='$state_award_remark' , cdpo_state_award_img = '$cdpo_state_award_img' WHERE form_id='$form_id' ";

                                                            $sql2 = "INSERT INTO aww_log ( id, form_id, action, fill_by, user_ip, date ) VALUES(NULL, '$form_id', 'State Award Details Submitted', 'CDPO', '$user_ip', '$date')";
                                                            if (mysqli_query($con, $sql1) && mysqli_query($con, $sql2)) {

                                                                echo "<script>alert('State Award Details is Submitted Successfully...')</script>";
                                                                echo "<script>window.open('aww_step1_verify.php','_self')</script>";
                                                            } else {
                                                                echo "<script>alert('Something went Wrong... please logout and try again')</script>";
                                                                echo "<script>window.open('aww_step1_verify.php','_self')</script>";
                                                            }
                                                        }

                                                        if (isset($_GET['rem_cdpo_state_award_img'])) {
                                                            $form_id = $_GET['rem_cdpo_state_award_img'];

                                                            $user_ip = $_SERVER['REMOTE_ADDR'];
                                                            date_default_timezone_set("Asia/Calcutta");
                                                            $date = date('Y-m-d H:i:s');
                                                            // Remove Joining Letter from DB
                                                            $sql = "UPDATE aww_doc_verify SET cdpo_state_award_img='', state_award_status='' WHERE form_id='$form_id'";

                                                            $sql2 = "INSERT INTO aww_log ( id, form_id, action, fill_by, user_ip, date ) VALUES(NULL, '$form_id', 'State Award Image Removed', 'CDPO', '$user_ip', '$date')";
                                                            if (mysqli_query($con, $sql) && mysqli_query($con, $sql2)) {
                                                                echo "<script>alert('State Award Image is removed. You can reupload it now...')</script>";
                                                                echo "<script>window.open('aww_step1_verify.php','_self')</script>";
                                                            } else {
                                                                echo "<script>alert('Something went Wrong...')</script>";
                                                                echo "<script>window.open('aww_step1_verify.php','_self')</script>";
                                                            }
                                                        }
                                                        ?>
                                                    </form>

                                                    <!-- National award -->
                                                    <form action="" method="POST" enctype="multipart/form-data">
                                                        <tr>
                                                            <td><?= $a++; ?></td>

                                                            <td>आंगनवाड़ी कार्यकर्त्री राष्ट्रीय स्तरीय पुरस्कार
                                                                <br>
                                                                <a href="../assets/documents/award_list.pdf"
                                                                    target="_blank" class="d-block text-center small mt-1">
                                                                    View Award List <i class="fa fa-external-link"></i>
                                                            </td>

                                                            <td>
                                                                <?php if (!empty($doc_verify['national_award_status'])) { ?>
                                                                    <?= htmlspecialchars($doc_verify['national_award_status']); ?>
                                                                <?php } else { ?>
                                                                    <span class="blink">! Not Filled</span>
                                                                <?php } ?>
                                                            </td>

                                                            <td><?= $step1_other['national_award']; ?></td>

                                                            <td>
                                                                <?php if ($step1_other['national_award'] == 'Yes') { ?>
                                                                    <iframe src="../assets/aww_doc/<?= $step3['national_award_img']; ?>"
                                                                        style="width:100%;height:100%;border:none;"></iframe>
                                                                    <a href="../assets/aww_doc/<?= htmlspecialchars($step3['national_award_img']); ?>"
                                                                        target="_blank" class="d-block text-center small mt-1">
                                                                        View Full <i class="fa fa-external-link"></i>
                                                                    </a>
                                                                <?php } else {
                                                                    echo "NA";
                                                                } ?>
                                                            </td>

                                                            <!-- STATUS -->
                                                            <td class="tada">
                                                                <?php
                                                                renderStatusRadios(
                                                                    'national_award_status',
                                                                    $doc_verify['national_award_status'] ?? '',
                                                                    ['पूर्णतः सही', 'अपठनीय/त्रुटिपूर्ण', 'अमान्य'],
                                                                    $statusMaster
                                                                );
                                                                ?>
                                                            </td>

                                                            <!-- CDPO PREVIEW -->
                                                            <td>
                                                                <?php
                                                                if ($doc_verify['national_award_status'] == 'अपठनीय/त्रुटिपूर्ण') {
                                                                    if (!empty($doc_verify['cdpo_national_award_img'])) { ?>

                                                                        <iframe src="../assets/aww_doc/<?= htmlspecialchars($doc_verify['cdpo_national_award_img']); ?>"
                                                                            style="width:100%;height:100%;border:none;"></iframe>

                                                                        <a href="../assets/aww_doc/<?= htmlspecialchars($doc_verify['cdpo_national_award_img']); ?>"
                                                                            target="_blank" class="d-block text-center small mt-1">
                                                                            View Full <i class="fa fa-external-link"></i>
                                                                        </a>
                                                                <?php }
                                                                } else if (!empty($doc_verify['cdpo_national_award'])) {
                                                                    echo htmlspecialchars($doc_verify['cdpo_national_award'] ?? '') . "<br>";
                                                                } else if (!empty($doc_verify['national_award_remark'])) {
                                                                    echo htmlspecialchars($doc_verify['national_award_remark'] ?? '') . "<br>";
                                                                } else {
                                                                    echo "NA";
                                                                }
                                                                ?>
                                                            </td>

                                                            <!-- CDPO INPUT -->
                                                            <td>
                                                                <input type="hidden" name="national_award_img" value="<?php echo $step3['national_award_img']; ?>">
                                                                <input type="hidden" name="aww_national_award" value="<?php echo $step1_other['national_award']; ?>">
                                                                <!-- SELECT (for त्रुटिपूर्ण) -->
                                                                <select name="cdpo_national_award"
                                                                    class="form-select js-correction js-select d-none js-reason">
                                                                    <option value="" disabled selected>त्रुटि का कारण चुनें</option>
                                                                    <option value="प्रमाण पत्र आंगनवाड़ी कार्यकर्त्री राष्ट्रीय स्तरीय पुरस्कार वर्ग से संबंधित नहीं है।">प्रमाण पत्र आंगनवाड़ी कार्यकर्त्री राष्ट्रीय स्तरीय पुरस्कार वर्ग से संबंधित नहीं है।</option>
                                                                    <option value="प्रमाण पत्र अभ्यर्थी के नाम से जारी नहीं है।">प्रमाण पत्र अभ्यर्थी के नाम से जारी नहीं है।</option>
                                                                    <option value="प्रमाण पत्र मान्य नहीं है।">प्रमाण पत्र मान्य नहीं है।</option>
                                                                    <option value="अन्य">अन्य</option>
                                                                </select>

                                                                <!-- FILE (for अपठनीय/त्रुटिपूर्ण) -->
                                                                <?php
                                                                if ($doc_verify['cdpo_national_award_img'] == '') {
                                                                ?>
                                                                    <input type="file"
                                                                        name="cdpo_national_award_img"
                                                                        accept=".jpg,.jpeg,.png,.pdf"
                                                                        class="form-control js-correction js-file d-none mt-1">
                                                                <?php } else { ?>
                                                                    <br>
                                                                    <a href="aww_step1_verify.php?rem_cdpo_national_award_img=<?php echo $form_id; ?>"
                                                                        class="btn btn-secondary btn-sm js-file">
                                                                        <small>Document already uploaded. Click here to remove</small>
                                                                    </a>
                                                                <?php } ?>
                                                                <!-- REMARK (always exists but hidden initially) -->
                                                                <textarea name="national_award_remark"
                                                                    class="form-control mb-1 js-remark d-none"
                                                                    rows="2"><?= $doc_verify['national_award_remark'] ?></textarea>

                                                            </td>

                                                            <td align="center">
                                                                <input type="submit" name="sub_cdpo_national_award_img"
                                                                    class="btn btn-primary" value="Submit">
                                                            </td>

                                                        </tr>
                                                        <?php
                                                        if (isset($_POST['sub_cdpo_national_award_img'])) {

                                                            $aww_national_award = $_POST['aww_national_award'] ?? '';
                                                            $cdpo_national_award = $_POST['cdpo_national_award'] ?? '';
                                                            $national_award_remark = $_POST['national_award_remark'] ?? '';
                                                            $national_award_status = $_POST['national_award_status'] ?? '';
                                                            $national_award_img = $_POST['national_award_img'];

                                                            $user_ip = $_SERVER['REMOTE_ADDR'];
                                                            date_default_timezone_set("Asia/Calcutta");
                                                            $date = date('Y-m-d H:i:s');

                                                            /* =========================
                                                                IMAGE UPLOAD (OPTIONAL)
                                                                ========================= */

                                                            if (!empty($_FILES['cdpo_national_award_img']['name'])) {

                                                                $originalName = $_FILES['cdpo_national_award_img']['name'];
                                                                $ext = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));

                                                                $allowed = ['jpg', 'jpeg', 'png', 'pdf'];

                                                                if (in_array($ext, $allowed)) {

                                                                    $cdpo_national_award_img = rand(1000, 999999999) . '.' . $ext;

                                                                    move_uploaded_file(
                                                                        $_FILES['cdpo_national_award_img']['tmp_name'],
                                                                        "../assets/aww_doc/" . $cdpo_national_award_img
                                                                    );
                                                                }
                                                            } else {
                                                                $cdpo_national_award_img = $national_award_img;
                                                            }

                                                            /* =========================
                                                                UPDATE QUERY
                                                                ========================= */
                                                            $sql1 = " UPDATE aww_doc_verify SET aww_national_award='$aww_national_award', cdpo_national_award='$cdpo_national_award', national_award_status='$national_award_status', national_award_remark='$national_award_remark' , cdpo_national_award_img = '$cdpo_national_award_img' WHERE form_id='$form_id' ";

                                                            $sql2 = "INSERT INTO aww_log ( id, form_id, action, fill_by, user_ip, date ) VALUES(NULL, '$form_id', 'National Award Details Submitted', 'CDPO', '$user_ip', '$date')";
                                                            if (mysqli_query($con, $sql1) && mysqli_query($con, $sql2)) {

                                                                echo "<script>alert('National Award Details is Submitted Successfully...')</script>";
                                                                echo "<script>window.open('aww_step1_verify.php','_self')</script>";
                                                            } else {
                                                                echo "<script>alert('Something went Wrong... please logout and try again')</script>";
                                                                echo "<script>window.open('aww_step1_verify.php','_self')</script>";
                                                            }
                                                        }

                                                        if (isset($_GET['rem_cdpo_national_award_img'])) {
                                                            $form_id = $_GET['rem_cdpo_national_award_img'];

                                                            $user_ip = $_SERVER['REMOTE_ADDR'];
                                                            date_default_timezone_set("Asia/Calcutta");
                                                            $date = date('Y-m-d H:i:s');
                                                            // Remove Joining Letter from DB
                                                            $sql = "UPDATE aww_doc_verify SET cdpo_national_award_img='', national_award_status='' WHERE form_id='$form_id'";

                                                            $sql2 = "INSERT INTO aww_log ( id, form_id, action, fill_by, user_ip, date ) VALUES(NULL, '$form_id', 'National Award Image Removed', 'CDPO', '$user_ip', '$date')";
                                                            if (mysqli_query($con, $sql) && mysqli_query($con, $sql2)) {
                                                                echo "<script>alert('National Award Image is removed. You can reupload it now...')</script>";
                                                                echo "<script>window.open('aww_step1_verify.php','_self')</script>";
                                                            } else {
                                                                echo "<script>alert('Something went Wrong...')</script>";
                                                                echo "<script>window.open('aww_step1_verify.php','_self')</script>";
                                                            }
                                                        }
                                                        ?>
                                                    </form>

                                                    <!-- Divyang award -->
                                                    <form action="" method="POST" enctype="multipart/form-data">
                                                        <tr>
                                                            <td><?= $a++; ?></td>

                                                            <td>दिव्यांग</td>

                                                            <td>
                                                                <?php if (!empty($doc_verify['divyang_status'])) { ?>
                                                                    <?= htmlspecialchars($doc_verify['divyang_status']); ?>
                                                                <?php } else { ?>
                                                                    <span class="blink">! Not Filled</span>
                                                                <?php } ?>
                                                            </td>

                                                            <td><?= $step1_other['divyang']; ?></td>

                                                            <td>
                                                                <?php if ($step1_other['divyang'] != 'No') { ?>
                                                                    <iframe src="../assets/aww_doc/<?= $step3['divyang_img']; ?>"
                                                                        style="width:100%;height:100%;border:none;"></iframe>
                                                                    <a href="../assets/aww_doc/<?= htmlspecialchars($step3['divyang_img']); ?>"
                                                                        target="_blank" class="d-block text-center small mt-1">
                                                                        View Full <i class="fa fa-external-link"></i>
                                                                    </a>
                                                                <?php } else {
                                                                    echo "NA";
                                                                } ?>
                                                            </td>

                                                            <!-- STATUS -->
                                                            <td class="tada">
                                                                <?php
                                                                renderStatusRadios(
                                                                    'divyang_status',
                                                                    $doc_verify['divyang_status'] ?? '',
                                                                    ['पूर्णतः सही', 'अपठनीय/त्रुटिपूर्ण', 'जाँच योग्य', 'अमान्य'],
                                                                    $statusMaster
                                                                );
                                                                ?>
                                                            </td>

                                                            <!-- CDPO PREVIEW -->
                                                            <td>
                                                                <?php
                                                                if ($doc_verify['divyang_status'] == 'अपठनीय/त्रुटिपूर्ण') {
                                                                    if (!empty($doc_verify['cdpo_divyang_img'])) { ?>

                                                                        <iframe src="../assets/aww_doc/<?= htmlspecialchars($doc_verify['cdpo_divyang_img']); ?>"
                                                                            style="width:100%;height:100%;border:none;"></iframe>

                                                                        <a href="../assets/aww_doc/<?= htmlspecialchars($doc_verify['cdpo_divyang_img']); ?>"
                                                                            target="_blank" class="d-block text-center small mt-1">
                                                                            View Full <i class="fa fa-external-link"></i>
                                                                        </a>
                                                                <?php }
                                                                } else if (!empty($doc_verify['cdpo_divyang'])) {
                                                                    echo htmlspecialchars($doc_verify['cdpo_divyang'] ?? '') . "<br>";
                                                                } else if (!empty($doc_verify['divyang_remark'])) {
                                                                    echo htmlspecialchars($doc_verify['divyang_remark'] ?? '') . "<br>";
                                                                } else {
                                                                    echo "NA";
                                                                }
                                                                ?>
                                                            </td>

                                                            <!-- CDPO INPUT -->
                                                            <td>
                                                                <input name="divyang_img" value="<?php echo $step3['divyang_img']; ?>" type="hidden">
                                                                <input name="aww_divyang" value="<?php echo $step1_other['divyang']; ?>" type="hidden">
                                                                <!-- SELECT (for त्रुटिपूर्ण) -->
                                                                <select name="cdpo_divyang"
                                                                    class="form-select js-correction js-select d-none js-reason">
                                                                    <option value="" disabled selected>त्रुटि का कारण चुनें</option>
                                                                    <option value="प्रमाण पत्र दिव्यांग वर्ग से संबंधित नहीं है।">प्रमाण पत्र दिव्यांग वर्ग से संबंधित नहीं है।</option>
                                                                    <option value="प्रमाण पत्र अभ्यर्थी के नाम से जारी नहीं है।">प्रमाण पत्र अभ्यर्थी के नाम से जारी नहीं है।</option>
                                                                    <option value="प्रमाण पत्र मान्य नहीं है।">प्रमाण पत्र मान्य नहीं है।</option>
                                                                    <option value="अन्य">अन्य</option>
                                                                </select>

                                                                <!-- FILE (for अपठनीय/त्रुटिपूर्ण) -->
                                                                <?php
                                                                if ($doc_verify['cdpo_divyang_img'] == '') {
                                                                ?>
                                                                    <input type="file"
                                                                        name="cdpo_divyang_img"
                                                                        accept=".jpg,.jpeg,.png,.pdf"
                                                                        class="form-control js-correction js-file d-none mt-1">
                                                                <?php } else { ?>
                                                                    <br>
                                                                    <a href="aww_step1_verify.php?rem_cdpo_divyang_img=<?php echo $form_id; ?>"
                                                                        class="btn btn-secondary btn-sm js-file">
                                                                        <small>Document already uploaded. Click here to remove</small>
                                                                    </a>
                                                                <?php } ?>
                                                                <!-- REMARK (always exists but hidden initially) -->
                                                                <textarea name="divyang_remark"
                                                                    class="form-control mb-1 js-remark d-none"
                                                                    rows="2"><?= $doc_verify['divyang_remark'] ?></textarea>

                                                            </td>

                                                            <td align="center">
                                                                <input type="submit" name="sub_cdpo_divyang_img"
                                                                    class="btn btn-primary" value="Submit">
                                                            </td>

                                                        </tr>
                                                        <?php
                                                        if (isset($_POST['sub_cdpo_divyang_img'])) {

                                                            $aww_divyang = $_POST['aww_divyang'] ?? '';
                                                            $cdpo_divyang = $_POST['cdpo_divyang'] ?? '';
                                                            $divyang_remark = $_POST['divyang_remark'] ?? '';
                                                            $divyang_status = $_POST['divyang_status'] ?? '';
                                                            $divyang_img = $_POST['divyang_img'];

                                                            $user_ip = $_SERVER['REMOTE_ADDR'];
                                                            date_default_timezone_set("Asia/Calcutta");
                                                            $date = date('Y-m-d H:i:s');

                                                            /* =========================
                                                                IMAGE UPLOAD (OPTIONAL)
                                                                ========================= */

                                                            if (!empty($_FILES['cdpo_divyang_img']['name'])) {

                                                                $originalName = $_FILES['cdpo_divyang_img']['name'];
                                                                $ext = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));

                                                                $allowed = ['jpg', 'jpeg', 'png', 'pdf'];

                                                                if (in_array($ext, $allowed)) {

                                                                    $cdpo_divyang_img = rand(1000, 999999999) . '.' . $ext;

                                                                    move_uploaded_file(
                                                                        $_FILES['cdpo_divyang_img']['tmp_name'],
                                                                        "../assets/aww_doc/" . $cdpo_divyang_img
                                                                    );
                                                                }
                                                            } else {
                                                                $cdpo_divyang_img = $divyang_img;
                                                            }

                                                            /* =========================
                                                                UPDATE QUERY
                                                                ========================= */
                                                            $sql1 = " UPDATE aww_doc_verify SET aww_divyang='$aww_divyang', cdpo_divyang='$cdpo_divyang', divyang_status='$divyang_status', divyang_remark='$divyang_remark' , cdpo_divyang_img = '$cdpo_divyang_img' WHERE form_id='$form_id' ";

                                                            $sql2 = "INSERT INTO aww_log ( id, form_id, action, fill_by, user_ip, date ) VALUES(NULL, '$form_id', 'Divyang Details Submitted', 'CDPO', '$user_ip', '$date')";
                                                            if (mysqli_query($con, $sql1) && mysqli_query($con, $sql2)) {

                                                                echo "<script>alert('Divyang Details is Submitted Successfully...')</script>";
                                                                echo "<script>window.open('aww_step1_verify.php','_self')</script>";
                                                            } else {
                                                                echo "<script>alert('Something went Wrong... please logout and try again')</script>";
                                                                echo "<script>window.open('aww_step1_verify.php','_self')</script>";
                                                            }
                                                        }

                                                        if (isset($_GET['rem_cdpo_divyang_img'])) {
                                                            $form_id = $_GET['rem_cdpo_divyang_img'];

                                                            $user_ip = $_SERVER['REMOTE_ADDR'];
                                                            date_default_timezone_set("Asia/Calcutta");
                                                            $date = date('Y-m-d H:i:s');
                                                            // Remove Joining Letter from DB
                                                            $sql = "UPDATE aww_doc_verify SET cdpo_divyang_img='', divyang_status='' WHERE form_id='$form_id'";

                                                            $sql2 = "INSERT INTO aww_log ( id, form_id, action, fill_by, user_ip, date ) VALUES(NULL, '$form_id', 'Divyang Image Removed', 'CDPO', '$user_ip', '$date')";
                                                            if (mysqli_query($con, $sql) && mysqli_query($con, $sql2)) {
                                                                echo "<script>alert('Divyang Image is removed. You can reupload it now...')</script>";
                                                                echo "<script>window.open('aww_step1_verify.php','_self')</script>";
                                                            } else {
                                                                echo "<script>alert('Something went Wrong...')</script>";
                                                                echo "<script>window.open('aww_step1_verify.php','_self')</script>";
                                                            }
                                                        }
                                                        ?>
                                                    </form>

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

                                            <div style="text-align:center;">
                                                <a href="aww_step2_verify.php?form_id=<?php echo $form_id; ?>"
                                                    id="finalSubmitBtn" class="btn btn-primary">
                                                    Verify Education Details <i class="fa fa-external-link" aria-hidden="true"></i>
                                                </a>
                                                <div id="finalupdateMsg" style="display:none; color:red; font-weight:bold; margin-top:8px;">
                                                    ⚠ आगे बढ़ने से पहले सभी वर्ग का विवरण एवं दस्तावेज़ भरना आवश्यक है।
                                                </div>
                                            </div>

                                            <script>
                                                // Get all elements with class 'blink'
                                                const blinkElements = document.querySelectorAll('.blink');

                                                // If any element has blink, hide the button and show the warning
                                                if (blinkElements.length > 0) {
                                                    document.getElementById('finalSubmitBtn').style.display = 'none';
                                                    document.getElementById('finalupdateMsg').style.display = 'block';
                                                } else {
                                                    document.getElementById('finalSubmitBtn').style.display = 'inline-block';
                                                    document.getElementById('finalupdateMsg').style.display = 'none';
                                                }
                                            </script>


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
        $district = $_POST['district'];
        $project_name = $_POST['project_name'];
        $sector = $_POST['sector'];

        $filer_name = $_POST['filer_name'];
        $moth_name = $_POST['moth_name'];
        $fath_name = $_POST['fath_name'];
        $husb_name = $_POST['husb_name'];
        $filer_name_status = $_POST['filer_name_status'];
        $filer_name_remark = $_POST['filer_name_remark'];

        $dob = $_POST['dob'];
        $dob_status = $_POST['dob_status'];
        $dob_remark = $_POST['dob_remark'];

        $doj = $_POST['doj'];
        $doj_status = $_POST['doj_status'];
        $doj_remark = $_POST['doj_remark'];
        $join_img = $_POST['join_img'];
        $appoint_img = $_POST['appoint_img'];

        // Check if record already exists
        $checkSql = "SELECT 1 
             FROM aww_doc_verify 
             WHERE form_id = '$form_id' 
               AND awc_code = '$awc_code' 
             LIMIT 1";

        $checkResult = mysqli_query($con, $checkSql);

        if (mysqli_num_rows($checkResult) > 0) {

            echo "<script>
        Swal.fire({
            title: 'Already Verified',
            text: 'Verification for this Form ID and AWC Code already exists.',
            icon: 'warning'
        }).then(() => {
            window.open('aww_step1_verify.php?form_id=$form_id', '_self');
        });
    </script>";
            exit;
        }

        if (!empty($_FILES['cdpo_join_img']['name'])) {

            $originalName = $_FILES['cdpo_join_img']['name'];
            $ext = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));

            $allowed = ['jpg', 'jpeg', 'png', 'pdf'];

            if (in_array($ext, $allowed)) {

                $cdpo_join_img = rand(1000, 999999999) . '.' . $ext;

                move_uploaded_file(
                    $_FILES['cdpo_join_img']['tmp_name'],
                    "../assets/aww_doc/" . $cdpo_join_img
                );
            }
        } else {
            $cdpo_join_img = $join_img;
        }

        if (!empty($_FILES['cdpo_appoint_img']['name'])) {

            $originalName = $_FILES['cdpo_appoint_img']['name'];
            $ext = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));

            $allowed = ['jpg', 'jpeg', 'png', 'pdf'];

            if (in_array($ext, $allowed)) {

                $cdpo_appoint_img = rand(1000, 999999999) . '.' . $ext;

                move_uploaded_file(
                    $_FILES['cdpo_appoint_img']['tmp_name'],
                    "../assets/aww_doc/" . $cdpo_appoint_img
                );
            }
        } else {
            $cdpo_appoint_img = $appoint_img;
        }

        $user_ip = $_SERVER['REMOTE_ADDR'];
        date_default_timezone_set("Asia/Calcutta");
        $date = date('Y-m-d H:i:s');

        $sql = "INSERT INTO aww_doc_verify (form_id, district, project_name, sector, awc_code, awc_name, filer_name, moth_name, fath_name, husb_name, filer_name_status, filer_name_remark, dob, dob_status, dob_remark, doj, doj_status, doj_remark, cdpo_join_img, cdpo_appoint_img, status, user_ip, added_on)
                VALUES ('$form_id', '$district', '$project_name', '$sector', '$awc_code', '$awc_name', '$filer_name','$moth_name','$fath_name','$husb_name', '$filer_name_status', '$filer_name_remark', '$dob', '$dob_status', '$dob_remark', '$doj', '$doj_status', '$doj_remark', '$cdpo_join_img', '$cdpo_appoint_img','Active', '$user_ip', '$date')";

        $sql2 = "INSERT INTO aww_log (id, form_id, action, fill_by, user_ip, date ) VALUES(NULL, '$form_id', 'Personal Details Verified', 'CDPO', '$user_ip', '$date')";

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

    if (isset($_POST['update_ver'])) {

        $form_id   = $_POST['form_id']   ?? '';
        $awc_code  = $_POST['awc_code']  ?? '';
        $awc_name  = $_POST['awc_name']  ?? '';

        $filer_name = $_POST['filer_name'] ?? '';
        $moth_name  = $_POST['moth_name']  ?? '';
        $fath_name  = $_POST['fath_name']  ?? '';
        $husb_name  = $_POST['husb_name']  ?? '';

        $filer_name_status = $_POST['filer_name_status'] ?? '';
        $filer_name_remark = $_POST['filer_name_remark'] ?? '';

        $dob        = $_POST['dob']        ?? '';
        $dob_status = $_POST['dob_status'] ?? '';
        $dob_remark = $_POST['dob_remark'] ?? '';

        $doj        = $_POST['doj']        ?? '';
        $doj_status = $_POST['doj_status'] ?? '';
        $doj_remark = $_POST['doj_remark'] ?? '';

        $join_img    = $_POST['cdpo_join_img']    ?? '';
        $appoint_img = $_POST['cdpo_appoint_img'] ?? '';

        /* ---------- FILE HANDLING ---------- */

        $cdpo_join_img = $join_img;
        $cdpo_appoint_img = $appoint_img;

        if (!empty($_FILES['cdpo_join_img']['name'])) {

            $ext = strtolower(pathinfo($_FILES['cdpo_join_img']['name'], PATHINFO_EXTENSION));
            if (in_array($ext, ['jpg', 'jpeg', 'png', 'pdf'])) {

                $cdpo_join_img = rand(1000, 999999999) . '.' . $ext;

                move_uploaded_file(
                    $_FILES['cdpo_join_img']['tmp_name'],
                    "../assets/aww_doc/" . $cdpo_join_img
                );
            }
        }

        if (!empty($_FILES['cdpo_appoint_img']['name'])) {

            $ext = strtolower(pathinfo($_FILES['cdpo_appoint_img']['name'], PATHINFO_EXTENSION));
            if (in_array($ext, ['jpg', 'jpeg', 'png', 'pdf'])) {

                $cdpo_appoint_img = rand(1000, 999999999) . '.' . $ext;

                move_uploaded_file(
                    $_FILES['cdpo_appoint_img']['tmp_name'],
                    "../assets/aww_doc/" . $cdpo_appoint_img
                );
            }
        }

        /* ---------- META ---------- */

        $user_ip = $_SERVER['REMOTE_ADDR'];
        date_default_timezone_set("Asia/Calcutta");
        $date = date('Y-m-d H:i:s');

        /* ---------- UPDATE QUERY ---------- */

        $sql = "
        UPDATE aww_doc_verify SET
            awc_code = '$awc_code',
            awc_name = '$awc_name',

            filer_name = '$filer_name',
            moth_name = '$moth_name',
            fath_name = '$fath_name',
            husb_name = '$husb_name',

            filer_name_status = '$filer_name_status',
            filer_name_remark = '$filer_name_remark',

            dob = '$dob',
            dob_status = '$dob_status',
            dob_remark = '$dob_remark',

            doj = '$doj',
            doj_status = '$doj_status',
            doj_remark = '$doj_remark',

            cdpo_join_img = '$cdpo_join_img',
            cdpo_appoint_img = '$cdpo_appoint_img',

            user_ip = '$user_ip',
            added_on = '$date'
        WHERE form_id = '$form_id'
    ";

        $sql2 = "
        INSERT INTO aww_log
        (form_id, action, fill_by, user_ip, date)
        VALUES
        ('$form_id', 'Personal Details Updated', 'CDPO', '$user_ip', '$date')
    ";

        if (mysqli_query($con, $sql) && mysqli_query($con, $sql2)) {
            echo "<script>
            Swal.fire({
                title: 'Verification Details Updated Successfully',
                icon: 'success',
                timer: 4000,
                showConfirmButton: true
            }).then(() => {
                window.location.href = 'aww_step1_verify.php?form_id=$form_id';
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