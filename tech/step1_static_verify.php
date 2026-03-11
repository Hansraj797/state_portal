<!doctype html>
<html lang="en">

<?php require 'head.php'; ?>
<style>
    .table-scroll {
        /* max-height: 700px; */
        overflow-y: auto;
        position: relative;
    }

    td.tada {
        min-width: 160px;
    }

    td,
    th {
        min-width: 135px;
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
                                            <h3 class="fs-4 flex-grow-1 mb-3">Anganwadi Worker Document Verification Details</h3>
                                        </div>
                                    </div>
                                    <!-- <a href="aww_cdpo_verify_merit.php" class="btn btn-primary mt-2">Back</a> -->

                                    <?php
                                    $f = 1;
                                    $a = 1;
                                    /* STEP 1 */
                                    $sql1 = "SELECT * FROM aww_step1 WHERE form_id='$form_id'";
                                    $res1 = mysqli_query($con, $sql1);
                                    $step1 = mysqli_fetch_assoc($res1) ?? [];

                                    /* STEP 1 OTHER */
                                    $sql_other1 = "SELECT * FROM aww_step1_other WHERE form_id='$form_id'";
                                    $res_other1 = mysqli_query($con, $sql_other1);
                                    $step1_other = mysqli_fetch_assoc($res_other1) ?? [];

                                    /* STEP 2 */
                                    $sql2 = "SELECT * FROM aww_step2 WHERE form_id='$form_id'";
                                    $res2 = mysqli_query($con, $sql2);
                                    $step2 = mysqli_fetch_assoc($res2) ?? [];

                                    /* STEP 2 OTHER - multiple rows per form_id */
                                    $sql_other2 = "SELECT * FROM aww_step2_other WHERE form_id='$form_id'";
                                    $res_other2 = mysqli_query($con, $sql_other2);

                                    $step2_other_rows = [];
                                    if ($res_other2 && mysqli_num_rows($res_other2) > 0) {
                                        while ($row = mysqli_fetch_assoc($res_other2)) {
                                            $step2_other_rows[] = $row;
                                        }
                                    }
                                    // $step2_other_rows now contains all rows for this form_id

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

                                    // for step1
                                    function renderStatusRadios(
                                        string $name,
                                        ?string $selected,
                                        array $allowedStatuses,
                                        array $statusMaster,
                                        bool $required = true,
                                        bool $viewMode = false   // 👈 new parameter
                                    ) {
                                        echo '<fieldset class="border-0 status-group">';

                                        foreach ($allowedStatuses as $status) {

                                            if (!isset($statusMaster[$status])) continue;

                                            // ✅ VIEW MODE → show only selected
                                            if ($viewMode && $selected !== $status) {
                                                continue;
                                            }

                                            $isChecked = ($selected === $status) ? 'checked' : '';
                                            $req       = (!$viewMode && $required && empty($selected)) ? 'required' : '';

                                            $class = $statusMaster[$status]['class'];
                                            $icon  = $statusMaster[$status]['icon'];

                                            echo '
                                                    <label class="d-block mb-1">
                                                        <input type="radio"
                                                            name="' . $name . '"
                                                            value="' . $status . '"
                                                            ' . $isChecked . '
                                                            ' . $req . '
                                                            class="verify-status-radio"
                                                            ' . ($viewMode ? 'onclick="return false;"' : '') . '>
                                                        ' . $status . '
                                                        <i class="fa ' . $icon . ' ' . $class . '"></i>
                                                    </label>';
                                        }

                                        echo '</fieldset>';
                                    }

                                    ?>
                                    <h4 class="mt-4 text-center" style="background-color: lightblue;">1. Personal Details First</h4>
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
                                                                <th>Added Status</th>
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

                                                                <td class="tada">
                                                                    <?php
                                                                    renderStatusRadios(
                                                                        'filer_name_status',
                                                                        $doc_verify['filer_name_status'] ?? '',
                                                                        ['पूर्णतः सही', 'त्रुटिपूर्ण/अमान्य'],
                                                                        $statusMaster,
                                                                        false,
                                                                        true   // 👈 viewMode ON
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
                                                                    <textarea name="filer_name_remark" disabled
                                                                        class="form-control mb-1 verify-remark"
                                                                        rows="2"><?= $doc_verify['filer_name_remark'] ?? ''; ?></textarea>
                                                                    <input type="text" disabled
                                                                        name="filer_name"
                                                                        class="form-control verify-correction d-none"
                                                                        value="<?= $doc_verify['filer_name'] ?? $step1['filer_name']; ?>">

                                                                    <input type="text" disabled
                                                                        name="moth_name"
                                                                        class="form-control verify-correction d-none"
                                                                        value="<?= $doc_verify['moth_name'] ?? $step1['moth_name']; ?>">

                                                                    <input type="text" disabled
                                                                        name="fath_name"
                                                                        class="form-control verify-correction d-none"
                                                                        value="<?= $doc_verify['fath_name'] ?? $step1['fath_name']; ?>">
                                                                    <?php
                                                                    if (!empty($step1['husb_name'])) {
                                                                    ?>
                                                                        <input type="text" disabled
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

                                                                <td class="tada">
                                                                    <?php
                                                                    renderStatusRadios(
                                                                        'dob_status',
                                                                        $doc_verify['dob_status'] ?? '',
                                                                        ['पूर्णतः सही', 'जाँच योग्य', 'त्रुटिपूर्ण/अमान्य'],
                                                                        $statusMaster,
                                                                        false,
                                                                        true   // 👈 viewMode ON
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
                                                                    <textarea name="dob_remark" disabled
                                                                        class="form-control mb-1 verify-remark"
                                                                        rows="2"><?= $doc_verify['dob_remark'] ?? ''; ?></textarea>

                                                                    <input type="date" disabled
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


                                                                <td class="tada">
                                                                    <?php
                                                                    renderStatusRadios(
                                                                        'doj_status',
                                                                        $doc_verify['doj_status'] ?? '',
                                                                        ['पूर्णतः सही', 'त्रुटिपूर्ण'],
                                                                        $statusMaster,
                                                                        false,
                                                                        true   // 👈 viewMode ON
                                                                    );
                                                                    ?>
                                                                </td>

                                                                <td>
                                                                    <input type="hidden" name="join_img" value="<?php echo $step3['join_img']; ?>">
                                                                    <input type="hidden" name="appoint_img" value="<?php echo $step3['appoint_img']; ?>">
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
                                                                    <textarea name="doj_remark" disabled
                                                                        class="form-control mb-1 verify-remark"
                                                                        rows="2"><?= $doc_verify['doj_remark'] ?? ''; ?></textarea>

                                                                    <div class="correction-wrapper verify-correction-wrapper d-none">
                                                                        <input type="date" disabled
                                                                            name="doj"
                                                                            class="form-control verify-correction d-none"
                                                                            value="<?= $doc_verify['doj'] ?? $step1['doj']; ?>">
                                                                        <!-- FILE (for अपठनीय/त्रुटिपूर्ण) -->

                                                                    </div>
                                                                </td>
                                                            </tr>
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
                                        <h4 class="mt-4 text-center" style="background-color: lightblue;">2. Reservation Details</h4>
                                        <div class="table-responsive mt-2 border border-dark py-3">

                                            <table class="table table-striped table-bordered dt-responsive nowrap"
                                                style="border-collapse: collapse; border-spacing: 0; width: 100%; text-align: center;">
                                                <thead>
                                                    <tr>
                                                        <th>S.no</th>
                                                        <th>Category Name</th>
                                                        <th>Details Enter By AWW</th>
                                                        <th>DOC By AWW</th>
                                                        <th>Added Status</th>
                                                        <th>Details By CDPO</th>
                                                        <th>Details</th>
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
                                                                    $statusMaster,
                                                                    false,
                                                                    true   // 👈 viewMode ON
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
                                                                <!-- <select name="cdpo_is_ews"
                                                                    class="form-select js-correction js-select d-none js-reason">
                                                                    <option value="" disabled selected>त्रुटि का कारण चुनें</option>
                                                                    <option value="प्रमाण पत्र EWS वर्ग से संबंधित नहीं है।">प्रमाण पत्र EWS वर्ग से संबंधित नहीं है।</option>
                                                                    <option value="प्रमाण पत्र वैधता अवधि में नहीं है।">प्रमाण पत्र वैधता अवधि में नहीं है।</option>
                                                                    <option value="प्रमाण पत्र अभ्यर्थी के नाम से जारी नहीं है।">प्रमाण पत्र अभ्यर्थी के नाम से जारी नहीं है।</option>
                                                                    <option value="अन्य">अन्य</option>
                                                                </select> -->

                                                                <!-- FILE (for अपठनीय/त्रुटिपूर्ण) -->

                                                                <!-- REMARK (always exists but hidden initially) -->
                                                                <textarea name="ews_remark" disabled
                                                                    class="form-control mb-1 js-remark d-none"
                                                                    rows="2"><?= $doc_verify['ews_remark'] ?></textarea>

                                                            </td>

                                                        </tr>

                                                    </form>

                                                    <!-- Caste ROW -->
                                                    <form action="" method="POST" enctype="multipart/form-data">
                                                        <tr>
                                                            <td><?= $a++; ?></td>

                                                            <td>आरक्षित वर्ग</td>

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
                                                                    $statusMaster,
                                                                    false,
                                                                    true   // 👈 viewMode ON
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
                                                                <!-- <select name="cdpo_caste"
                                                                    class="form-select js-correction js-select d-none js-reason">
                                                                    <option value="" disabled selected>त्रुटि का कारण चुनें</option>
                                                                    <option value="प्रमाण पत्र <?php //echo $step1['caste_cat']; 
                                                                                                ?> वर्ग से संबंधित नहीं है।">प्रमाण पत्र <?php echo $step1['caste_cat']; ?> वर्ग से संबंधित नहीं है।</option>
                                                                    <option value="प्रमाण पत्र वैधता अवधि में नहीं है।">प्रमाण पत्र वैधता अवधि में नहीं है।</option>
                                                                    <option value="प्रमाण पत्र मान्य नहीं है।">प्रमाण पत्र मान्य नहीं है।</option>
                                                                    <option value="अन्य">अन्य</option>
                                                                </select> -->

                                                                <!-- FILE (for अपठनीय/त्रुटिपूर्ण) -->

                                                                <!-- REMARK (always exists but hidden initially) -->
                                                                <textarea name="caste_remark" disabled
                                                                    class="form-control mb-1 js-remark d-none"
                                                                    rows="2"><?= $doc_verify['caste_remark'] ?></textarea>

                                                            </td>


                                                        </tr>
                                                    </form>

                                                    <!-- Senani -->
                                                    <form action="" method="POST" enctype="multipart/form-data">
                                                        <tr>
                                                            <td><?= $a++; ?></td>

                                                            <td>स्वतंत्रता संग्राम सेनानी</td>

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
                                                                    $statusMaster,
                                                                    false,
                                                                    true   // 👈 viewMode ON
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
                                                                <!-- <select name="cdpo_senani"
                                                                    class="form-select js-correction js-select d-none js-reason">
                                                                    <option value="" disabled selected>त्रुटि का कारण चुनें</option>
                                                                    <option value="प्रमाण पत्र स्वतंत्रता संग्राम सेनानी वर्ग से संबंधित नहीं है।">प्रमाण पत्र स्वतंत्रता संग्राम सेनानी वर्ग से संबंधित नहीं है।</option>
                                                                    <option value="प्रमाण पत्र अभ्यर्थी के नाम से जारी नहीं है।">प्रमाण पत्र अभ्यर्थी के नाम से जारी नहीं है।</option>
                                                                    <option value="प्रमाण पत्र मान्य नहीं है।">प्रमाण पत्र मान्य नहीं है।</option>
                                                                    <option value="अन्य">अन्य</option>
                                                                </select> -->

                                                                <!-- FILE (for अपठनीय/त्रुटिपूर्ण) -->

                                                                <!-- REMARK (always exists but hidden initially) -->
                                                                <textarea name="senani_remark" disabled
                                                                    class="form-control mb-1 js-remark d-none"
                                                                    rows="2"><?= $doc_verify['senani_remark'] ?></textarea>

                                                            </td>

                                                        </tr>
                                                    </form>

                                                    <!-- andolan -->
                                                    <form action="" method="POST" enctype="multipart/form-data">
                                                        <tr>
                                                            <td><?= $a++; ?></td>

                                                            <td>उत्तराखंड राज्य आंदोलनकारी/आश्रित</td>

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
                                                                    $statusMaster,
                                                                    false,
                                                                    true   // 👈 viewMode ON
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
                                                                <!-- <select name="cdpo_andolan"
                                                                    class="form-select js-correction js-select d-none js-reason">
                                                                    <option value="" disabled selected>त्रुटि का कारण चुनें</option>
                                                                    <option value="प्रमाण पत्र उत्तराखंड राज्य आंदोलनकारी/आश्रित वर्ग से संबंधित नहीं है।">प्रमाण पत्र उत्तराखंड राज्य आंदोलनकारी/आश्रित वर्ग से संबंधित नहीं है।</option>
                                                                    <option value="प्रमाण पत्र अभ्यर्थी के नाम से जारी नहीं है।">प्रमाण पत्र अभ्यर्थी के नाम से जारी नहीं है।</option>
                                                                    <option value="प्रमाण पत्र मान्य नहीं है।">प्रमाण पत्र मान्य नहीं है।</option>
                                                                    <option value="अन्य">अन्य</option>
                                                                </select> -->

                                                                <!-- FILE (for अपठनीय/त्रुटिपूर्ण) -->

                                                                <!-- REMARK (always exists but hidden initially) -->
                                                                <textarea name="andolan_remark" disabled
                                                                    class="form-control mb-1 js-remark d-none"
                                                                    rows="2"><?= $doc_verify['andolan_remark'] ?></textarea>

                                                            </td>

                                                        </tr>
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
                                                                    $statusMaster,
                                                                    false,
                                                                    true   // 👈 viewMode ON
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
                                                                <!-- <select name="cdpo_state_award"
                                                                    class="form-select js-correction js-select d-none js-reason">
                                                                    <option value="" disabled selected>त्रुटि का कारण चुनें</option>
                                                                    <option value="प्रमाण पत्र आंगनवाड़ी कार्यकर्त्री राज्य स्तरीय पुरस्कार वर्ग से संबंधित नहीं है।">प्रमाण पत्र आंगनवाड़ी कार्यकर्त्री राज्य स्तरीय पुरस्कार वर्ग से संबंधित नहीं है।</option>
                                                                    <option value="प्रमाण पत्र अभ्यर्थी के नाम से जारी नहीं है।">प्रमाण पत्र अभ्यर्थी के नाम से जारी नहीं है।</option>
                                                                    <option value="प्रमाण पत्र मान्य नहीं है।">प्रमाण पत्र मान्य नहीं है।</option>
                                                                    <option value="अन्य">अन्य</option>
                                                                </select> -->

                                                                <!-- FILE (for अपठनीय/त्रुटिपूर्ण) -->

                                                                <!-- REMARK (always exists but hidden initially) -->
                                                                <textarea name="state_award_remark" disabled
                                                                    class="form-control mb-1 js-remark d-none"
                                                                    rows="2"><?= $doc_verify['state_award_remark'] ?></textarea>

                                                            </td>

                                                        </tr>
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
                                                                    $statusMaster,
                                                                    false,
                                                                    true   // 👈 viewMode ON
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
                                                                <!-- <select name="cdpo_national_award"
                                                                    class="form-select js-correction js-select d-none js-reason">
                                                                    <option value="" disabled selected>त्रुटि का कारण चुनें</option>
                                                                    <option value="प्रमाण पत्र आंगनवाड़ी कार्यकर्त्री राष्ट्रीय स्तरीय पुरस्कार वर्ग से संबंधित नहीं है।">प्रमाण पत्र आंगनवाड़ी कार्यकर्त्री राष्ट्रीय स्तरीय पुरस्कार वर्ग से संबंधित नहीं है।</option>
                                                                    <option value="प्रमाण पत्र अभ्यर्थी के नाम से जारी नहीं है।">प्रमाण पत्र अभ्यर्थी के नाम से जारी नहीं है।</option>
                                                                    <option value="प्रमाण पत्र मान्य नहीं है।">प्रमाण पत्र मान्य नहीं है।</option>
                                                                    <option value="अन्य">अन्य</option>
                                                                </select> -->

                                                                <!-- FILE (for अपठनीय/त्रुटिपूर्ण) -->

                                                                <!-- REMARK (always exists but hidden initially) -->
                                                                <textarea name="national_award_remark" disabled
                                                                    class="form-control mb-1 js-remark d-none"
                                                                    rows="2"><?= $doc_verify['national_award_remark'] ?></textarea>

                                                            </td>

                                                        </tr>
                                                    </form>

                                                    <!-- Divyang award -->
                                                    <form action="" method="POST" enctype="multipart/form-data">
                                                        <tr>
                                                            <td><?= $a++; ?></td>

                                                            <td>दिव्यांग</td>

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
                                                                    $statusMaster,
                                                                    false,
                                                                    true   // 👈 viewMode ON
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
                                                                <!-- <select name="cdpo_divyang"
                                                                    class="form-select js-correction js-select d-none js-reason">
                                                                    <option value="" disabled selected>त्रुटि का कारण चुनें</option>
                                                                    <option value="प्रमाण पत्र दिव्यांग वर्ग से संबंधित नहीं है।">प्रमाण पत्र दिव्यांग वर्ग से संबंधित नहीं है।</option>
                                                                    <option value="प्रमाण पत्र अभ्यर्थी के नाम से जारी नहीं है।">प्रमाण पत्र अभ्यर्थी के नाम से जारी नहीं है।</option>
                                                                    <option value="प्रमाण पत्र मान्य नहीं है।">प्रमाण पत्र मान्य नहीं है।</option>
                                                                    <option value="अन्य">अन्य</option>
                                                                </select> -->

                                                                <!-- FILE (for अपठनीय/त्रुटिपूर्ण) -->

                                                                <!-- REMARK (always exists but hidden initially) -->
                                                                <textarea name="divyang_remark" disabled
                                                                    class="form-control mb-1 js-remark d-none"
                                                                    rows="2"><?= $doc_verify['divyang_remark'] ?></textarea>
                                                            </td>
                                                        </tr>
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
                                        </div>

                                        <h4 class="mt-4 text-center" style="background-color: lightblue;">3. Other Document Details</h4>
                                        <div class="table-responsive mt-2 border border-dark py-3">

                                            <table class="table table-striped table-bordered dt-responsive nowrap"
                                                style="border-collapse: collapse; border-spacing: 0; width: 100%; text-align: center;">
                                                <thead>
                                                    <tr>
                                                        <th>S.no</th>
                                                        <th>Category Name</th>
                                                        <th>DOC By AWW</th>
                                                        <th>Added Status</th>
                                                        <th>Doc By CDPO</th>
                                                        <th>Remark</th>
                                                    </tr>
                                                </thead>

                                                <tbody>
                                                    <?php
                                                    $a = 1;
                                                    ?>

                                                    <!-- Ghoshna -->
                                                    <form action="" method="POST" enctype="multipart/form-data">
                                                        <tr>
                                                            <td><?= $a++; ?></td>

                                                            <td>अभ्यर्थी की घोषणा</td>

                                                            <td>
                                                                <?php if (!empty($step3['ghoshna_img'])) { ?>
                                                                    <iframe src="../assets/aww_doc/<?= $step3['ghoshna_img']; ?>"
                                                                        style="width:100%;height:100%;border:none;"></iframe>
                                                                    <a href="../assets/aww_doc/<?= htmlspecialchars($step3['ghoshna_img']); ?>"
                                                                        target="_blank" class="d-block text-center small mt-1">
                                                                        View Full <i class="fa fa-external-link"></i>
                                                                    </a>
                                                                <?php } else {
                                                                    echo "NA";
                                                                } ?>
                                                            </td>

                                                            <!-- STATUS -->
                                                            <td>
                                                                <?php
                                                                renderStatusRadios(
                                                                    'ghoshna_status',
                                                                    $doc_verify['ghoshna_status'] ?? '',
                                                                    ['पूर्णतः सही', 'त्रुटिपूर्ण'],
                                                                    $statusMaster,
                                                                    false,
                                                                    true   // 👈 viewMode ON
                                                                );
                                                                ?>
                                                            </td>

                                                            <!-- CDPO PREVIEW -->
                                                            <td>

                                                                <?php
                                                                if ($doc_verify['ghoshna_status'] == 'त्रुटिपूर्ण') {
                                                                    if (!empty($doc_verify['cdpo_ghoshna_img'])) { ?>

                                                                        <iframe src="../assets/aww_doc/<?= htmlspecialchars($doc_verify['cdpo_ghoshna_img']); ?>"
                                                                            style="width:100%;height:100%;border:none;"></iframe>

                                                                        <a href="../assets/aww_doc/<?= htmlspecialchars($doc_verify['cdpo_ghoshna_img']); ?>"
                                                                            target="_blank" class="d-block text-center small mt-1">
                                                                            View Full <i class="fa fa-external-link"></i>
                                                                        </a>
                                                                <?php }
                                                                } else {
                                                                    echo "NA";
                                                                }
                                                                ?>
                                                            </td>

                                                            <!-- CDPO INPUT -->
                                                            <td>
                                                                <input type="hidden" value="<?php echo $step3['ghoshna_img']; ?>" name="ghoshna_img">
                                                                <!-- SELECT (for त्रुटिपूर्ण) -->


                                                                <!-- REMARK (always exists but hidden initially) -->
                                                                <textarea name="ghoshna_remark" disabled
                                                                    class="form-control mb-1 js-remark d-none"
                                                                    rows="2"><?= $doc_verify['ghoshna_remark'] ?></textarea>

                                                            </td>

                                                        </tr>
                                                    </form>

                                                    <!-- Photo -->
                                                    <form action="" method="POST" enctype="multipart/form-data">
                                                        <tr>
                                                            <td><?= $a++; ?></td>

                                                            <td>फोटो</td>

                                                            <td>
                                                                <?php if (!empty($step3['pp_img'])) { ?>
                                                                    <iframe src="../assets/aww_doc/<?= $step3['pp_img']; ?>"
                                                                        style="width:100%;height:100%;border:none;"></iframe>
                                                                    <a href="../assets/aww_doc/<?= htmlspecialchars($step3['pp_img']); ?>"
                                                                        target="_blank" class="d-block text-center small mt-1">
                                                                        View Full <i class="fa fa-external-link"></i>
                                                                    </a>
                                                                <?php } else {
                                                                    echo "NA";
                                                                } ?>
                                                            </td>

                                                            <!-- STATUS -->
                                                            <td>
                                                                <?php
                                                                renderStatusRadios(
                                                                    'pp_status',
                                                                    $doc_verify['pp_status'] ?? '',
                                                                    ['पूर्णतः सही', 'त्रुटिपूर्ण'],
                                                                    $statusMaster,
                                                                    false,
                                                                    true   // 👈 viewMode ON
                                                                );
                                                                ?>
                                                            </td>

                                                            <!-- CDPO PREVIEW -->
                                                            <td>

                                                                <?php
                                                                if ($doc_verify['pp_status'] == 'त्रुटिपूर्ण') {
                                                                    if (!empty($doc_verify['cdpo_pp_img'])) { ?>

                                                                        <iframe src="../assets/aww_doc/<?= htmlspecialchars($doc_verify['cdpo_pp_img']); ?>"
                                                                            style="width:100%;height:100%;border:none;"></iframe>

                                                                        <a href="../assets/aww_doc/<?= htmlspecialchars($doc_verify['cdpo_pp_img']); ?>"
                                                                            target="_blank" class="d-block text-center small mt-1">
                                                                            View Full <i class="fa fa-external-link"></i>
                                                                        </a>
                                                                <?php }
                                                                } else {
                                                                    echo "NA";
                                                                }
                                                                ?>
                                                            </td>

                                                            <!-- CDPO INPUT -->
                                                            <td>
                                                                <input type="hidden" value="<?php echo $step3['pp_img']; ?>" name="pp_img">
                                                                <!-- SELECT (for त्रुटिपूर्ण) -->


                                                                <!-- REMARK (always exists but hidden initially) -->
                                                                <textarea name="pp_remark" disabled
                                                                    class="form-control mb-1 js-remark d-none"
                                                                    rows="2"><?= $doc_verify['pp_remark'] ?></textarea>

                                                            </td>

                                                        </tr>
                                                    </form>

                                                    <!-- Experience certificate -->
                                                    <form action="" method="POST" enctype="multipart/form-data">
                                                        <tr>
                                                            <td><?= $a++; ?></td>

                                                            <td>Upload Experience certificate </td>

                                                            <td>
                                                                <a href="download_exp.php"
                                                                    style="font-weight:bold;">
                                                                    Download format of Experience Letter <i class="fa fa-download" aria-hidden="true"></i>
                                                                </a>

                                                            </td>


                                                            <!-- STATUS -->
                                                            <td>

                                                            </td>

                                                            <!-- CDPO PREVIEW -->
                                                            <td>

                                                                <?php
                                                                if (!empty($doc_verify['cdpo_exp_img'])) { ?>

                                                                    <iframe src="../assets/aww_doc/<?= htmlspecialchars($doc_verify['cdpo_exp_img']); ?>"
                                                                        style="width:100%;height:100%;border:none;"></iframe>

                                                                    <a href="../assets/aww_doc/<?= htmlspecialchars($doc_verify['cdpo_exp_img']); ?>"
                                                                        target="_blank" class="d-block text-center small mt-1">
                                                                        View Full <i class="fa fa-external-link"></i>
                                                                    </a>
                                                                <?php } else { ?>
                                                                    <span class="blink">! Not Filled</span>
                                                                <?php
                                                                }
                                                                ?>
                                                            </td>

                                                            <!-- CDPO INPUT -->
                                                            <td>

                                                                <!-- REMARK (always exists but hidden initially) -->
                                                                <textarea name="exp_remark" disabled
                                                                    class="form-control mb-1"
                                                                    rows="2"><?= $doc_verify['exp_remark'] ?></textarea>

                                                            </td>

                                                        </tr>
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
                                                                   अपठनीय → FILE ONLY
                                                                ====================== */
                                                                if (radio.value === 'अपठनीय') {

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
                                                                else if (radio.value === 'त्रुटिपूर्ण') {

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
                                                                    files.forEach(el => {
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
                                                </tbody>

                                            </table>
                                            <div style="text-align:center;">
                                                <a href="step2_static_verify.php?form_id=<?php echo $form_id; ?>"
                                                    id="" class="btn btn-primary">
                                                    View Education Details <i class="fa fa-external-link" aria-hidden="true"></i>
                                                </a>
                                            </div>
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


</body>

</html>



