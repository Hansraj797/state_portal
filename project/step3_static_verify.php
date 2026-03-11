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
<?php
if (isset($_GET['form_id']) && $_GET['form_id'] !== '') {
    $_SESSION['form_id'] = trim($_GET['form_id']);
}
$form_id = $_SESSION['form_id'] ?? null;
?>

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

                                    <a href="step1_static_verify.php"><i class="fa fa-arrow-circle-left" aria-hidden="true"></i>
                                        Click here for Step1 (Personal Details) [व्यक्तिगत विवरण चरण के लिए यहां क्लिक
                                        करें ]</a><br>
                                    <a href="step2_static_verify.php"><i class="fa fa-arrow-circle-left" aria-hidden="true"></i>
                                        Click here for Step2 (Educational Details) [शिक्षा विवरण चरण के लिए यहां क्लिक
                                        करें ]</a><br>

                                    <hr>


                                    <!-- document Verify -->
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
                                    //     'अपठनीय' => 'text-warning',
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
                                        'अपठनीय' => [
                                            'class' => 'text-warning',
                                            'icon'  => 'fa-exclamation-triangle'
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
                                                            <textarea name="ghoshna_remark"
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
                                                            <textarea name="pp_remark"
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
                                                            <textarea name="exp_remark"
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

                                    </div>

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

</body>

</html>