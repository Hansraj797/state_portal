<!doctype html>
<html lang="en">
<?php require 'head.php'; ?>
<style>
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
        <?php
        //     if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        // echo '<pre>';
        // print_r($_POST);
        // print_r($_FILES);
        // exit;
        // } 
        require 'navbar.php'; ?>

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
                                    <h4 class="card-title mb-4">2. Educational Details</h4>
                                    <a href="step1_static_verify.php">
                                        <i class="fa fa-arrow-circle-left" aria-hidden="true"></i>
                                        Click here for Step1 (Personal Details)
                                        [व्यक्तिगत विवरण चरण के लिए यहां क्लिक करें]
                                    </a>

                                    <br><br>

                                    <a href="https://www.cobse.org.in/recognized-educational-boards-list/"
                                        target="_blank">
                                        <i class="fa fa-arrow-circle-right" aria-hidden="true"></i>
                                        Recognized Educational Boards List
                                        [मान्यता प्राप्त शैक्षणिक बोर्डों की सूची]
                                    </a>
                                    <br>
                                    <a href="../assets/documents/univerity_list.pdf"
                                        target="_blank">
                                        <i class="fa fa-arrow-circle-right" aria-hidden="true"></i>
                                        Recognized Educational Universities List
                                        [मान्यता प्राप्त शैक्षणिक विश्वविद्यालयों की सूची]
                                    </a>


                                    <br>

                                    <hr>
                                    <?php
                                    // $form_id = $_SESSION['form_id'];
                                    $f = 1;
                                    /* STEP 1 */
                                    $sql1 = "SELECT * FROM aww_step1 WHERE form_id='$form_id'";
                                    $res1 = mysqli_query($con, $sql1);
                                    $step1 = mysqli_fetch_assoc($res1) ?? [];

                                    /* STEP 1 */
                                    $sql1_other = "SELECT * FROM aww_step1_other WHERE form_id='$form_id'";
                                    $res1_other = mysqli_query($con, $sql1_other);
                                    $step1_other = mysqli_fetch_assoc($res1_other) ?? [];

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


                                    /* STEP 3 */
                                    $sql3 = "SELECT * FROM aww_step3 WHERE form_id='$form_id'";
                                    $res3 = mysqli_query($con, $sql3);
                                    $step3 = mysqli_fetch_assoc($res3) ?? [];

                                    $savedStatuses = [
                                        'high_status' => $doc_verify['high_status'] ?? '',
                                        'int_status'  => $doc_verify['int_status'] ?? '',
                                        'grad_status' => $doc_verify['grad_status'] ?? '',
                                        'sociology_status' => $doc_verify['sociology_status'] ?? '',
                                        'pgrad_status' => $doc_verify['pgrad_status'] ?? ''
                                    ];

                                    // function v($verify, $step)
                                    // {
                                    //     return (!empty($verify)) ? $verify : $step;
                                    // }

                                    //  function v($verify, $step = '')
                                    // {
                                    //     return (!empty($verify)) ? $verify : '';
                                    // }

                                    // function v($verify, $step = '')
                                    // {
                                    //     return ($verify !== null && $verify !== '') ? $verify : $step;
                                    // }

                                    function renderStaticRadios(
                                        string $name,
                                        array $options,          // ['value' => 'css-class']
                                        ?string $selected,
                                        bool $viewMode = false,
                                        bool $required = false,
                                        string $onChange = ''
                                    ) {
                                        echo '<fieldset class="border-0">';

                                        foreach ($options as $value => $class) {

                                            // ✅ View mode me sirf selected show kare
                                            if ($viewMode && $selected !== $value) {
                                                continue;
                                            }

                                            $checked = ($selected === $value) ? 'checked' : '';
                                            $req     = (!$viewMode && $required) ? 'required' : '';
                                            $lock    = ($viewMode) ? 'onclick="return false;"' : '';
                                            $change  = (!$viewMode && $onChange) ? 'onchange="' . $onChange . '"' : '';

                                            echo '
            <label>
                <input type="radio"
                    name="' . $name . '"
                    value="' . $value . '"
                    ' . $checked . '
                    ' . $req . '
                    ' . $change . '
                    ' . $lock . '>
                ' . $value . ' <i class="fa fa-circle ' . $class . '"></i>
            </label><br>
        ';
                                        }

                                        echo '</fieldset>';
                                    }


                                    function v($val1, $val2)
                                    {
                                        // return val1 if it exists and not null/empty, else val2
                                        if (isset($val1) && $val1 !== '' && $val1 !== null) {
                                            return $val1;
                                        }
                                        if (isset($val2) && $val2 !== '' && $val2 !== null) {
                                            return $val2;
                                        }
                                        return ''; // fallback
                                    }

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
                                                            <th>
                                                                बोर्ड / विश्वविद्यालय
                                                            </th>
                                                            <th>उत्तीर्ण वर्ष</th>
                                                            <th>Division</th>
                                                            <th>प्राप्त अंक</th>
                                                            <th>कुल अंक</th>
                                                            <th>प्रतिशत %</th>
                                                            <th>doc by Aww</th>
                                                            <th>doc by CDPO</th>
                                                            <th>Added Status</th>
                                                            <th style="min-width: 200px;">Remark</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <!-- high School -->
                                                        <form method="POST" enctype="multipart/form-data">
                                                            <table class="table">
                                                                <tr class="view-row" data-saved-status='<?= htmlspecialchars(json_encode($savedStatuses), ENT_QUOTES); ?>'>
                                                                    <td><?php echo $f++ ?></td>
                                                                    <td>10वीं</td>
                                                                    <td><?= htmlspecialchars($step2['high_board']); ?></td>
                                                                    <td><?= htmlspecialchars($step2['high_year']); ?></td>
                                                                    <td><?= htmlspecialchars($step2['high_div']); ?></td>
                                                                    <td><?= htmlspecialchars($step2['high_marks']); ?></td>
                                                                    <td><?= htmlspecialchars($step2['high_tot']); ?></td>
                                                                    <td><?= htmlspecialchars($step2['high_per']); ?>%</td>

                                                                    <td>
                                                                        <iframe src="../assets/aww_doc/<?= htmlspecialchars($step3['ten_img']); ?>" style="width:100%; height:80px; border:none;"></iframe>
                                                                        <a href="../assets/aww_doc/<?= htmlspecialchars($step3['ten_img']); ?>" target="_blank" class="d-block text-center small mt-1"> View Full <i class="fa fa-external-link"></i>
                                                                        </a>
                                                                    </td>

                                                                    <!-- STATUS RADIO (CONTROLLER) -->
                                                                    <td><?php if ($doc_verify['high_status'] == 'सुधार योग्य') { ?>
                                                                            <iframe src="../assets/aww_doc/<?= $doc_verify['cdpo_high_img']; ?>"
                                                                                style="width:100%; height:80px; border:none;"></iframe>
                                                                            <a href="../assets/aww_doc/<?= htmlspecialchars($doc_verify['cdpo_high_img']); ?>"
                                                                                target="_blank" class="d-block text-center small mt-1">
                                                                                View Full <i class="fa fa-external-link"></i>
                                                                            </a>
                                                                        <?php } else {
                                                                            echo "NA";
                                                                        } ?>
                                                                    </td>
                                                                    <td>
                                                                        <?php
                                                                        $selectedHighStatus = $doc_verify['high_status'] ?? '';
                                                                        $viewMode = true;

                                                                        $options = [
                                                                            'पूर्णतः सही' => 'text-success',
                                                                            'जाँच योग्य'  => 'text-warning',
                                                                            'सुधार योग्य' => 'text-info',
                                                                            'अमान्य'      => 'text-danger'
                                                                        ];

                                                                        renderStaticRadios(
                                                                            'high_status',
                                                                            $options,
                                                                            $selectedHighStatus,
                                                                            $viewMode,
                                                                            true,
                                                                            'handleStatus(this)'
                                                                        );
                                                                        ?>
                                                                    </td>
                                                                    <td style="min-width: 200px;">
                                                                        <textarea name="high_remark" disabled
                                                                            class="form-control text-remark"
                                                                            rows="2"><?= htmlspecialchars($doc_verify['high_remark']); ?></textarea>

                                                                    </td>

                                                                </tr>

                                                                <!-- 🔴 CORRECTION ROW (SAME RECORD) -->
                                                                <tr class="edit-row d-none bg-light">
                                                                    <td></td>
                                                                    <td>10वीं</td>

                                                                    <!-- Board -->
                                                                    <td>
                                                                        <?php
                                                                        $boards = ['CBSE', 'ICSE', 'UP Board', 'UK Board', 'Other'];
                                                                        $selected_board = v($doc_verify['high_board'], $step2['high_board']);
                                                                        ?>
                                                                        <select name="high_board" id="board-select" class="form-select" onchange="toggleOtherBoard(this)" required disabled>
                                                                            <option value="" disabled <?= ($selected_board === '' ? 'selected' : '') ?>>बोर्ड चुनें</option>
                                                                            <?php foreach ($boards as $board): ?>
                                                                                <option value="<?= $board ?>" <?= ($selected_board === $board ? 'selected' : '') ?>><?= $board ?></option>
                                                                            <?php endforeach; ?>
                                                                        </select>

                                                                        <div class="mt-2 other-board-div" style="display: <?= ($selected_board === 'Other' ? 'block' : 'none') ?>;">
                                                                            <input type="text" class="form-control" name="otherBoard" disabled
                                                                                placeholder="बोर्ड का नाम लिखिए..."
                                                                                value="<?= ($selected_board === 'Other' ? v($doc_verify['otherBoard'], $step2['otherBoard']) : '') ?>">
                                                                        </div>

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

                                                                            document.addEventListener('DOMContentLoaded', function() {
                                                                                document.querySelectorAll('#board-select').forEach(select => toggleOtherBoard(select));
                                                                            });
                                                                        </script>
                                                                    </td>

                                                                    <!-- Year -->
                                                                    <td>
                                                                        <input type="number" name="high_year" class="form-control" required disabled
                                                                            min="1970" id="high_year" placeholder="YYYY"
                                                                            value="<?= htmlspecialchars(v($doc_verify['high_year'], $step2['high_year'])); ?>">
                                                                    </td>

                                                                    <!-- Division -->
                                                                    <td>
                                                                        <?php
                                                                        $selected_div = v($doc_verify['high_div'], $step2['high_div']);
                                                                        $divisions = ['First', 'Second', 'Third'];
                                                                        ?>
                                                                        <select name="high_div" class="form-select" required disabled>
                                                                            <option value="" disabled <?= ($selected_div === '' ? 'selected' : '') ?>>Choose Division</option>
                                                                            <?php foreach ($divisions as $div): ?>
                                                                                <option value="<?= $div ?>" <?= ($selected_div === $div ? 'selected' : '') ?>><?= $div ?></option>
                                                                            <?php endforeach; ?>
                                                                        </select>
                                                                    </td>

                                                                    <!-- Marks -->
                                                                    <td>
                                                                        <input type="number" name="high_marks" required id="high_marks" class="form-control" disabled
                                                                            value="<?= htmlspecialchars(v($doc_verify['high_marks'], $step2['high_marks'])); ?>"
                                                                            oninput="cal_high_per()">
                                                                    </td>

                                                                    <!-- Total -->
                                                                    <td>
                                                                        <input type="number" name="high_tot" required id="high_tot" disabled
                                                                            value="<?= htmlspecialchars(v($doc_verify['high_tot'], $step2['high_tot'])); ?>"
                                                                            class="form-control" oninput="cal_high_per()">
                                                                    </td>

                                                                    <!-- Percentage -->
                                                                    <td>
                                                                        <input type="number" name="high_per" required id="high_per" disabled
                                                                            value="<?= htmlspecialchars(v($doc_verify['high_per'], $step2['high_per'])); ?>"
                                                                            class="form-control" readonly>
                                                                    </td>

                                                                    <!-- Hidden image -->
                                                                    <input type="hidden" name="ten_img" value="<?= htmlspecialchars($step3['ten_img']); ?>" required>

                                                                    <!-- File upload / remove -->
                                                                    <td colspan="4">

                                                                    </td>
                                                                </tr>

                                                            </table>
                                                        </form>

                                                        <!-- Intermediate -->
                                                        <form method="POST" enctype="multipart/form-data">
                                                            <table class="table">
                                                                <tr class="view-row" data-saved-status='<?= htmlspecialchars(json_encode($savedStatuses), ENT_QUOTES); ?>'>
                                                                    <td><?php echo $f++ ?></td>
                                                                    <td>12वीं</td>
                                                                    <td><?= htmlspecialchars($step2['int_board']); ?></td>
                                                                    <td><?= htmlspecialchars($step2['int_year']); ?></td>
                                                                    <td><?= htmlspecialchars($step2['int_div']); ?></td>
                                                                    <td><?= htmlspecialchars($step2['int_marks']); ?></td>
                                                                    <td><?= htmlspecialchars($step2['int_tot']); ?></td>
                                                                    <td><?= htmlspecialchars($step2['int_per']); ?>%</td>

                                                                    <td>
                                                                        <iframe src="../assets/aww_doc/<?= htmlspecialchars($step3['twel_img']); ?>" style="width:100%; height:80px; border:none;"></iframe>
                                                                        <a href="../assets/aww_doc/<?= htmlspecialchars($step3['twel_img']); ?>" target="_blank" class="d-block text-center small mt-1"> View Full <i class="fa fa-external-link"></i>
                                                                        </a>
                                                                    </td>

                                                                    <!-- STATUS RADIO (CONTROLLER) -->
                                                                    <td><?php if ($doc_verify['int_status'] == 'सुधार योग्य') { ?>
                                                                            <iframe src="../assets/aww_doc/<?= $doc_verify['cdpo_int_img']; ?>"
                                                                                style="width:100%; height:80px; border:none;"></iframe>
                                                                            <a href="../assets/aww_doc/<?= htmlspecialchars($doc_verify['cdpo_int_img']); ?>"
                                                                                target="_blank" class="d-block text-center small mt-1">
                                                                                View Full <i class="fa fa-external-link"></i>
                                                                            </a>
                                                                        <?php } else {
                                                                            echo "NA";
                                                                        } ?>
                                                                    </td>

                                                                    <td>
                                                                        <?php
                                                                        $selectedIntStatus = $doc_verify['int_status'] ?? '';
                                                                        $viewMode = true;

                                                                        $options = [
                                                                            'पूर्णतः सही' => 'text-success',
                                                                            'जाँच योग्य'  => 'text-warning',
                                                                            'सुधार योग्य' => 'text-info',
                                                                            'अमान्य'      => 'text-danger'
                                                                        ];

                                                                        renderStaticRadios(
                                                                            'int_status',
                                                                            $options,
                                                                            $selectedIntStatus,
                                                                            $viewMode,
                                                                            true,
                                                                            'handleStatus(this)'
                                                                        );
                                                                        ?>
                                                                    </td>
                                                                    <td style="min-width: 200px;">
                                                                        <textarea name="int_remark" disabled
                                                                            class="form-control text-remark"
                                                                            rows="2"><?= htmlspecialchars($doc_verify['int_remark']); ?></textarea>

                                                                    </td>

                                                                </tr>

                                                                <!-- 🔴 CORRECTION ROW (SAME RECORD) -->
                                                                <tr class="edit-row d-none bg-light">
                                                                    <td></td>
                                                                    <td>12वीं</td>

                                                                    <!-- Board -->
                                                                    <td>
                                                                        <?php
                                                                        $boards = ['CBSE', 'ICSE', 'UP Board', 'UK Board', 'Other'];
                                                                        $selected_board = v($doc_verify['int_board'], $step2['int_board']);
                                                                        ?>
                                                                        <select name="int_board" id="board-select" class="form-select" onchange="toggleOtherBoard(this)" required disabled>
                                                                            <option value="" disabled <?= ($selected_board === '' ? 'selected' : '') ?>>बोर्ड चुनें</option>
                                                                            <?php foreach ($boards as $board): ?>
                                                                                <option value="<?= $board ?>" <?= ($selected_board === $board ? 'selected' : '') ?>><?= $board ?></option>
                                                                            <?php endforeach; ?>
                                                                        </select>

                                                                        <div class="mt-2 other-board-div" style="display: <?= ($selected_board === 'Other' ? 'block' : 'none') ?>;">
                                                                            <input type="text" class="form-control" name="otherBoard" disabled
                                                                                placeholder="बोर्ड का नाम लिखिए..."
                                                                                value="<?= ($selected_board === 'Other' ? v($doc_verify['otherBoard'], $step2['otherBoard']) : '') ?>">
                                                                        </div>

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

                                                                            document.addEventListener('DOMContentLoaded', function() {
                                                                                document.querySelectorAll('#board-select').forEach(select => toggleOtherBoard(select));
                                                                            });
                                                                        </script>
                                                                    </td>

                                                                    <!-- Year -->
                                                                    <td>
                                                                        <input type="number" name="int_year" class="form-control" required disabled
                                                                            min="1970" id="int_year" placeholder="YYYY"
                                                                            value="<?= htmlspecialchars(v($doc_verify['int_year'], $step2['int_year'])); ?>">
                                                                    </td>

                                                                    <!-- Division -->
                                                                    <td>
                                                                        <?php
                                                                        $selected_div = v($doc_verify['int_div'], $step2['int_div']);
                                                                        $divisions = ['First', 'Second', 'Third'];
                                                                        ?>
                                                                        <select name="int_div" class="form-select" required disabled>
                                                                            <option value="" disabled <?= ($selected_div === '' ? 'selected' : '') ?>>Choose Division</option>
                                                                            <?php foreach ($divisions as $div): ?>
                                                                                <option value="<?= $div ?>" <?= ($selected_div === $div ? 'selected' : '') ?>><?= $div ?></option>
                                                                            <?php endforeach; ?>
                                                                        </select>
                                                                    </td>

                                                                    <!-- Marks -->
                                                                    <td>
                                                                        <input type="number" name="int_marks" required id="int_marks" class="form-control" disabled
                                                                            value="<?= htmlspecialchars(v($doc_verify['int_marks'], $step2['int_marks'])); ?>"
                                                                            oninput="cal_int_per()">
                                                                    </td>

                                                                    <!-- Total -->
                                                                    <td>
                                                                        <input type="number" name="int_tot" required id="int_tot" disabled
                                                                            value="<?= htmlspecialchars(v($doc_verify['int_tot'], $step2['int_tot'])); ?>"
                                                                            class="form-control" oninput="cal_int_per()">
                                                                    </td>

                                                                    <!-- Percentage -->
                                                                    <td>
                                                                        <input type="number" name="int_per" required id="int_per" disabled
                                                                            value="<?= htmlspecialchars(v($doc_verify['int_per'], $step2['int_per'])); ?>"
                                                                            class="form-control" readonly>
                                                                    </td>

                                                                    <!-- Hidden image -->
                                                                    <input type="hidden" name="twel_img" value="<?= htmlspecialchars($step3['twel_img']); ?>" required>

                                                                    <!-- File upload / remove -->
                                                                    <td colspan="4">

                                                                    </td>
                                                                </tr>
                                                            </table>
                                                        </form>

                                                        <!-- Graduation -->
                                                        <form method="POST" enctype="multipart/form-data">
                                                            <table class="table">
                                                                <tr class="view-row" data-saved-status='<?= htmlspecialchars(json_encode($savedStatuses), ENT_QUOTES); ?>'>
                                                                    <td><?php echo $f++ ?></td>
                                                                    <td>स्नातक</td>
                                                                    <td><?= htmlspecialchars($step2['grad_board']); ?></td>
                                                                    <td><?= htmlspecialchars($step2['grad_year']); ?></td>
                                                                    <td><?= htmlspecialchars($step2['grad_div']); ?></td>
                                                                    <td><?= htmlspecialchars($step2['grad_marks']); ?></td>
                                                                    <td><?= htmlspecialchars($step2['grad_tot']); ?></td>
                                                                    <td><?= htmlspecialchars($step2['grad_per']); ?>%</td>

                                                                    <td>
                                                                        <iframe src="../assets/aww_doc/<?= htmlspecialchars($step3['grad_img']); ?>" style="width:100%; height:80px; border:none;"></iframe>
                                                                        <a href="../assets/aww_doc/<?= htmlspecialchars($step3['grad_img']); ?>" target="_blank" class="d-block text-center small mt-1"> View Full <i class="fa fa-external-link"></i>
                                                                        </a>
                                                                    </td>

                                                                    <!-- STATUS RADIO (CONTROLLER) -->
                                                                    <td><?php if ($doc_verify['grad_status'] == 'सुधार योग्य') { ?>
                                                                            <iframe src="../assets/aww_doc/<?= $doc_verify['cdpo_grad_img']; ?>"
                                                                                style="width:100%; height:80px; border:none;"></iframe>
                                                                            <a href="../assets/aww_doc/<?= htmlspecialchars($doc_verify['cdpo_grad_img']); ?>"
                                                                                target="_blank" class="d-block text-center small mt-1">
                                                                                View Full <i class="fa fa-external-link"></i>
                                                                            </a>
                                                                        <?php } else {
                                                                            echo "NA";
                                                                        } ?>
                                                                    </td>
                                                                    <td>
                                                                        <?php
                                                                        $selectedGradStatus = $doc_verify['grad_status'] ?? '';
                                                                        $viewMode = true;

                                                                        $options = [
                                                                            'पूर्णतः सही' => 'text-success',
                                                                            'जाँच योग्य'  => 'text-warning',
                                                                            'सुधार योग्य' => 'text-info',
                                                                            'अमान्य'      => 'text-danger'
                                                                        ];

                                                                        renderStaticRadios(
                                                                            'grad_status',
                                                                            $options,
                                                                            $selectedGradStatus,
                                                                            $viewMode,
                                                                            true,
                                                                            'handleStatus(this)'
                                                                        );
                                                                        ?>
                                                                    </td>
                                                                    <td style="min-width: 200px;">
                                                                        <textarea name="grad_remark" disabled
                                                                            class="form-control text-remark"
                                                                            rows="2"><?= htmlspecialchars($doc_verify['grad_remark']); ?></textarea>

                                                                    </td>

                                                                </tr>

                                                                <!-- 🔴 CORRECTION ROW (SAME RECORD) -->
                                                                <tr class="edit-row d-none bg-light">
                                                                    <td></td>
                                                                    <td>स्नातक</td>

                                                                    <!-- Board -->
                                                                    <td>
                                                                        <textarea name="grad_board" class="form-control" id="grad_board" rows="3" required disabled><?= htmlspecialchars(v($doc_verify['grad_board'], $step2['grad_board'])); ?></textarea>
                                                                    </td>

                                                                    <!-- Year -->
                                                                    <td>
                                                                        <input type="number" name="grad_year" class="form-control" required disabled
                                                                            min="1970" id="grad_year" placeholder="YYYY"
                                                                            value="<?= htmlspecialchars(v($doc_verify['grad_year'], $step2['grad_year'])); ?>">
                                                                    </td>

                                                                    <!-- Division -->
                                                                    <td>
                                                                        <?php
                                                                        $selected_div = v($doc_verify['grad_div'], $step2['grad_div']);
                                                                        $divisions = ['First', 'Second', 'Third'];
                                                                        ?>
                                                                        <select name="grad_div" class="form-select" required disabled>
                                                                            <option value="" disabled <?= ($selected_div === '' ? 'selected' : '') ?>>Choose Division</option>
                                                                            <?php foreach ($divisions as $div): ?>
                                                                                <option value="<?= $div ?>" <?= ($selected_div === $div ? 'selected' : '') ?>><?= $div ?></option>
                                                                            <?php endforeach; ?>
                                                                        </select>
                                                                    </td>

                                                                    <!-- Marks -->
                                                                    <td>
                                                                        <input type="number" name="grad_marks" required id="grad_marks" class="form-control" disabled
                                                                            value="<?= htmlspecialchars(v($doc_verify['grad_marks'], $step2['grad_marks'])); ?>"
                                                                            oninput="cal_grad_per()">
                                                                    </td>

                                                                    <!-- Total -->
                                                                    <td>
                                                                        <input type="number" name="grad_tot" required id="grad_tot" disabled
                                                                            value="<?= htmlspecialchars(v($doc_verify['grad_tot'], $step2['grad_tot'])); ?>"
                                                                            class="form-control" oninput="cal_grad_per()">
                                                                    </td>

                                                                    <!-- Percentage -->
                                                                    <td>
                                                                        <input type="number" name="grad_per" required id="grad_per" disabled
                                                                            value="<?= htmlspecialchars(v($doc_verify['grad_per'], $step2['grad_per'])); ?>"
                                                                            class="form-control" readonly>
                                                                    </td>

                                                                    <!-- Hidden image -->
                                                                    <input type="hidden" name="grad_img" value="<?= htmlspecialchars($step3['grad_img']); ?>" required>

                                                                    <!-- File upload / remove -->
                                                                    <td colspan="4">

                                                                    </td>
                                                                </tr>

                                                            </table>
                                                        </form>


                                                        <!-- sociology -->
                                                        <form method="POST" enctype="multipart/form-data">
                                                            <table class="table">
                                                                <tr class="view-row"
                                                                    data-section="sociology"
                                                                    data-saved-status='<?= htmlspecialchars(json_encode($savedStatuses), ENT_QUOTES); ?>'>

                                                                    <td><?php echo $f++ ?></td>
                                                                    <td>Preferential Subjects in Graduation (Sociology/ Home Science/ Social Work)</td>
                                                                    <td><?php echo $step1_other['sociology'] ?></td>
                                                                    <td></td>
                                                                    <td></td>
                                                                    <td></td>
                                                                    <td></td>
                                                                    <td></td>

                                                                    <td>
                                                                        <iframe src="../assets/aww_doc/<?= htmlspecialchars($step3['grad_img']); ?>" style="width:100%; height:80px; border:none;"></iframe>
                                                                        <a href="../assets/aww_doc/<?= htmlspecialchars($step3['grad_img']); ?>" target="_blank" class="d-block text-center small mt-1"> View Full <i class="fa fa-external-link"></i>
                                                                        </a>
                                                                    </td>

                                                                    <!-- STATUS RADIO (CONTROLLER) -->
                                                                    <td>
                                                                        <?php if (!empty($doc_verify['cdpo_sociology'])) {
                                                                            echo $doc_verify['cdpo_sociology'];
                                                                        } ?>
                                                                    </td>
                                                                    <td>
                                                                        <?php
                                                                        $selectedSociologyStatus = $doc_verify['sociology_status'] ?? '';
                                                                        $viewMode = true;

                                                                        $options = [
                                                                            'पूर्णतः सही' => 'text-success',
                                                                            'त्रुटिपूर्ण/अमान्य' => 'text-danger'
                                                                        ];

                                                                        renderStaticRadios(
                                                                            'sociology_status',
                                                                            $options,
                                                                            $selectedSociologyStatus,
                                                                            $viewMode,
                                                                            true,
                                                                            'handleStatus(this)'
                                                                        );
                                                                        ?>
                                                                    </td>
                                                                    <td style="min-width: 200px;">
                                                                        <input type="hidden" name="sociology" value="<?php echo $step1_other['sociology']; ?>">
                                                                        <textarea name="sociology_remark" disabled
                                                                            class="form-control text-remark"
                                                                            rows="2"><?= htmlspecialchars($doc_verify['sociology_remark']); ?></textarea>

                                                                        <!-- Select wrapper -->
                                                                        <div class="sociologyWrapper" style="display:none; margin-top:5px;">
                                                                            <select name="cdpo_sociology" class="form-select" disabled>
                                                                                <option disabled <?= empty($doc_verify['cdpo_sociology']) ? 'selected' : '' ?>>Choose</option>
                                                                                <option value="Yes" <?= ($doc_verify['cdpo_sociology'] ?? '') === 'Yes' ? 'selected' : '' ?>>Yes</option>
                                                                                <option value="No" <?= ($doc_verify['cdpo_sociology'] ?? '') === 'No'  ? 'selected' : '' ?>>No</option>
                                                                            </select>
                                                                        </div>



                                                                        <script>
                                                                            function handleSociologyStatus(radio) {

                                                                                const row = radio.closest('tr');
                                                                                const wrapper = row.querySelector('.sociologyWrapper');
                                                                                const select = wrapper?.querySelector('select');

                                                                                if (!wrapper) return;

                                                                                if (radio.value === 'त्रुटिपूर्ण/अमान्य') {
                                                                                    wrapper.style.display = 'block';
                                                                                    if (select) select.required = true;
                                                                                } else {
                                                                                    wrapper.style.display = 'none';
                                                                                    if (select) select.required = false;
                                                                                }
                                                                            }

                                                                            /* 🔥 AUTO-RUN AFTER RELOAD */
                                                                            document.addEventListener('DOMContentLoaded', function() {
                                                                                document
                                                                                    .querySelectorAll('tr[data-section="sociology"] input[name="sociology_status"]:checked')
                                                                                    .forEach(radio => handleSociologyStatus(radio));
                                                                            });
                                                                        </script>


                                                                    </td>

                                                                </tr>
                                                            </table>
                                                        </form>

                                                        <!-- post Graduation -->
                                                        <?php
                                                        if (!empty($step2['pgrad_board']) || !empty($step2['pgrad_year']) || !empty($step2['pgrad_per'])) {
                                                        ?>
                                                            <form method="POST" enctype="multipart/form-data">
                                                                <table class="table">
                                                                    <tr class="view-row" data-saved-status='<?= htmlspecialchars(json_encode($savedStatuses), ENT_QUOTES); ?>'>
                                                                        <td><?php echo $f++ ?></td>
                                                                        <td>स्नातकोत्तर</td>
                                                                        <td><?= htmlspecialchars($step2['pgrad_board']); ?></td>
                                                                        <td><?= htmlspecialchars($step2['pgrad_year']); ?></td>
                                                                        <td><?= htmlspecialchars($step2['pgrad_div']); ?></td>
                                                                        <td><?= htmlspecialchars($step2['pgrad_marks']); ?></td>
                                                                        <td><?= htmlspecialchars($step2['pgrad_tot']); ?></td>
                                                                        <td><?= htmlspecialchars($step2['pgrad_per']); ?>%</td>

                                                                        <td>
                                                                            <iframe src="../assets/aww_doc/<?= htmlspecialchars($step3['pgrad_img']); ?>" style="width:100%; height:80px; border:none;"></iframe>
                                                                            <a href="../assets/aww_doc/<?= htmlspecialchars($step3['pgrad_img']); ?>" target="_blank" class="d-block text-center small mt-1"> View Full <i class="fa fa-external-link"></i>
                                                                            </a>
                                                                        </td>

                                                                        <!-- STATUS RADIO (CONTROLLER) -->
                                                                        <td><?php if ($doc_verify['pgrad_status'] == 'सुधार योग्य') { ?>
                                                                                <iframe src="../assets/aww_doc/<?= $doc_verify['cdpo_pgrad_img']; ?>"
                                                                                    style="width:100%; height:80px; border:none;"></iframe>
                                                                                <a href="../assets/aww_doc/<?= htmlspecialchars($doc_verify['cdpo_pgrad_img']); ?>"
                                                                                    target="_blank" class="d-block text-center small mt-1">
                                                                                    View Full <i class="fa fa-external-link"></i>
                                                                                </a>
                                                                            <?php } else {
                                                                                echo "NA";
                                                                            } ?>
                                                                        </td>
                                                                        <td>
                                                                            <?php
                                                                            $selectedPGradStatus = $doc_verify['pgrad_status'] ?? '';
                                                                            $viewMode = true;

                                                                            $options = [
                                                                                'पूर्णतः सही' => 'text-success',
                                                                                'जाँच योग्य'  => 'text-warning',
                                                                                'सुधार योग्य' => 'text-info',
                                                                                'अमान्य'      => 'text-danger'
                                                                            ];

                                                                            renderStaticRadios(
                                                                                'pgrad_status',
                                                                                $options,
                                                                                $selectedPGradStatus,
                                                                                $viewMode,
                                                                                true,
                                                                                'handleStatus(this)'
                                                                            );
                                                                            ?>
                                                                        </td>
                                                                        <td style="min-width: 200px;">
                                                                            <textarea name="pgrad_remark" disabled
                                                                                class="form-control text-remark"
                                                                                rows="2"><?= htmlspecialchars($doc_verify['pgrad_remark']); ?></textarea>

                                                                        </td>

                                                                    </tr>

                                                                    <!-- 🔴 CORRECTION ROW (SAME RECORD) -->
                                                                    <tr class="edit-row d-none bg-light">
                                                                        <td></td>
                                                                        <td>स्नातकोत्तर</td>

                                                                        <!-- Board -->
                                                                        <td>
                                                                            <textarea name="pgrad_board" class="form-control" id="pgrad_board" rows="3" required disabled><?= htmlspecialchars(v($doc_verify['pgrad_board'], $step2['pgrad_board'])); ?></textarea>
                                                                        </td>

                                                                        <!-- Year -->
                                                                        <td>
                                                                            <input type="number" name="pgrad_year" class="form-control" required disabled
                                                                                min="1970" id="pgrad_year" placeholder="YYYY"
                                                                                value="<?= htmlspecialchars(v($doc_verify['pgrad_year'], $step2['pgrad_year'])); ?>">
                                                                        </td>

                                                                        <!-- Division -->
                                                                        <td>
                                                                            <?php
                                                                            $selected_div = v($doc_verify['pgrad_div'], $step2['pgrad_div']);
                                                                            $divisions = ['First', 'Second', 'Third'];
                                                                            ?>
                                                                            <select name="pgrad_div" class="form-select" required disabled>
                                                                                <option value="" disabled <?= ($selected_div === '' ? 'selected' : '') ?>>Choose Division</option>
                                                                                <?php foreach ($divisions as $div): ?>
                                                                                    <option value="<?= $div ?>" <?= ($selected_div === $div ? 'selected' : '') ?>><?= $div ?></option>
                                                                                <?php endforeach; ?>
                                                                            </select>
                                                                        </td>

                                                                        <!-- Marks -->
                                                                        <td>
                                                                            <input type="number" name="pgrad_marks" required id="pgrad_marks" class="form-control" disabled
                                                                                value="<?= htmlspecialchars(v($doc_verify['pgrad_marks'], $step2['pgrad_marks'])); ?>"
                                                                                oninput="cal_pgrad_per()">
                                                                        </td>

                                                                        <!-- Total -->
                                                                        <td>
                                                                            <input type="number" name="pgrad_tot" required id="pgrad_tot" disabled
                                                                                value="<?= htmlspecialchars(v($doc_verify['pgrad_tot'], $step2['pgrad_tot'])); ?>"
                                                                                class="form-control" oninput="cal_pgrad_per()">
                                                                        </td>

                                                                        <!-- Percentage -->
                                                                        <td>
                                                                            <input type="number" name="pgrad_per" required id="pgrad_per" disabled
                                                                                value="<?= htmlspecialchars(v($doc_verify['pgrad_per'], $step2['pgrad_per'])); ?>"
                                                                                class="form-control" readonly>
                                                                        </td>

                                                                        <!-- Hidden image -->
                                                                        <input type="hidden" name="pgrad_img" value="<?= htmlspecialchars($step3['pgrad_img']); ?>" required>

                                                                        <!-- File upload / remove -->
                                                                        <td colspan="4">

                                                                        </td>
                                                                    </tr>
                                                                </table>
                                                            </form>
                                                        <?php } ?>

                                                        <!-- other Education -->
                                                        <?php if (!empty($step2_other_rows)) { ?>
                                                            <?php foreach ($step2_other_rows as $other) {
                                                                $other_id = $other['id'];   // IMPORTANT

                                                                if (!empty($other['other_board']) || !empty($other['other_year']) || !empty($other['other_per']) || !empty($other['other_img'])) {
                                                            ?>
                                                                    <?php
                                                                    if ($other['qual'] == 'Graduation' || $other['qual'] == 'Post Graduation') {
                                                                    ?>
                                                                        <form method="POST" enctype="multipart/form-data">
                                                                            <table class="table table-bordered">
                                                                                <tr class="view-row"
                                                                                    data-cdpo-status="<?= htmlspecialchars($other['cdpo_status'] ?? '', ENT_QUOTES); ?>">

                                                                                    <td><?= $f++ ?></td>
                                                                                    <td><?= htmlspecialchars($other['edu']) ?><br>
                                                                                        <?= htmlspecialchars($other['qual']) ?>
                                                                                    </td>
                                                                                    <td><?= htmlspecialchars($other['other_board']) ?></td>
                                                                                    <td><?= htmlspecialchars($other['other_year']) ?></td>
                                                                                    <td><?= htmlspecialchars($other['other_div']) ?></td>
                                                                                    <td><?= htmlspecialchars($other['other_marks']) ?></td>
                                                                                    <td><?= htmlspecialchars($other['other_tot']) ?></td>
                                                                                    <td><?= htmlspecialchars($other['other_per']) ?>%</td>

                                                                                    <!-- ORIGINAL DOC -->
                                                                                    <td>
                                                                                        <?php if (!empty($other['other_img'])) { ?>
                                                                                            <iframe src="../assets/aww_doc/<?= $other['other_img'] ?>" style="width:100%;height:80px"></iframe>
                                                                                            <a href="../assets/aww_doc/<?= htmlspecialchars($other['other_img']); ?>" target="_blank" class="d-block text-center small mt-1"> View Full <i class="fa fa-external-link"></i>
                                                                                            <?php } else echo "NA"; ?>
                                                                                            </a>
                                                                                    </td>


                                                                                    <!-- CDPO DOC -->
                                                                                    <td>
                                                                                        <?php if ($other['cdpo_status'] === 'सुधार योग्य' && !empty($other['cdpo_other_img'])) { ?>
                                                                                            <iframe src="../assets/aww_doc/<?= $other['cdpo_other_img'] ?>" style="width:100%;height:80px"></iframe>

                                                                                            <a href="../assets/aww_doc/<?= htmlspecialchars($other['cdpo_other_img']); ?>" target="_blank" class="d-block text-center small mt-1"> View Full <i class="fa fa-external-link"></i>
                                                                                            </a>
                                                                                        <?php } else echo "NA"; ?>
                                                                                    </td>

                                                                                    <input type="hidden" name="other_id" value="<?= $other_id ?>">
                                                                                    <input type="hidden" name="old_img" value="<?= $other['other_img'] ?>">
                                                                                    <!-- STATUS RADIO -->

                                                                                    <td>
                                                                                        <?php
                                                                                        $selectedOtherStatus = $other['cdpo_status'] ?? '';
                                                                                        $viewMode = true;

                                                                                        $options = [
                                                                                            'पूर्णतः सही' => 'text-success',
                                                                                            'जाँच योग्य'  => 'text-warning',
                                                                                            'सुधार योग्य' => 'text-info',
                                                                                            'अमान्य'      => 'text-danger'
                                                                                        ];

                                                                                        renderStaticRadios(
                                                                                            'cdpo_status',
                                                                                            $options,
                                                                                            $selectedOtherStatus,
                                                                                            $viewMode,
                                                                                            true,
                                                                                            'handleStatus(this)'
                                                                                        );
                                                                                        ?>
                                                                                    </td>
                                                                                    <!-- REMARK -->
                                                                                    <td style="min-width: 200px;">
                                                                                        
                                                                                        <textarea name="cdpo_remark" class="form-control text-remark" rows="2" disabled><?= htmlspecialchars($other['cdpo_remark'] ?? '') ?></textarea>
                                                                                    </td>

                                                                                </tr>

                                                                                <!-- 🔴 CORRECTION ROW -->
                                                                                <tr class="edit-row d-none bg-light">
                                                                                    <td></td>
                                                                                    <td><?= htmlspecialchars($other['edu']) ?> <br>
                                                                                        <?= htmlspecialchars($other['qual']) ?>
                                                                                    </td>

                                                                                    <!-- Board -->
                                                                                    <td>
                                                                                        <textarea name="cdpo_board" class="form-control" id="cdpo_board" rows="3" required disabled><?= htmlspecialchars(v($other['cdpo_board'], $other['other_board'])); ?></textarea>
                                                                                    </td>

                                                                                    <!-- Year -->
                                                                                    <td>
                                                                                        <input type="number" name="cdpo_year" class="form-control" required disabled
                                                                                            min="1970" id="cdpo_year" placeholder="YYYY"
                                                                                            value="<?= htmlspecialchars(v($other['cdpo_year'], $other['other_year'])); ?>">
                                                                                    </td>

                                                                                    <!-- Division -->
                                                                                    <td>
                                                                                        <?php
                                                                                        $selected_div = v($other['cdpo_div'], $other['other_div']);
                                                                                        $divisions = ['First', 'Second', 'Third'];
                                                                                        ?>
                                                                                        <select name="cdpo_div" class="form-select" required disabled>
                                                                                            <option value="" disabled <?= ($selected_div === '' ? 'selected' : '') ?>>Choose Division</option>
                                                                                            <?php foreach ($divisions as $div): ?>
                                                                                                <option value="<?= $div ?>" <?= ($selected_div === $div ? 'selected' : '') ?>><?= $div ?></option>
                                                                                            <?php endforeach; ?>
                                                                                        </select>
                                                                                    </td>

                                                                                    <!-- Marks -->
                                                                                    <td>
                                                                                        <input type="number" name="cdpo_marks" id="cdpo_marks_<?= $other_id ?>" class="form-control" disabled
                                                                                            value="<?= htmlspecialchars(v($other['cdpo_marks'], $other['other_marks'])); ?>" required
                                                                                            oninput="cal_other_per(<?= $other_id ?>)">
                                                                                    </td>

                                                                                    <!-- Total -->
                                                                                    <td>
                                                                                        <input type="number" name="cdpo_tot" id="cdpo_tot_<?= $other_id ?>" class="form-control" disabled
                                                                                            value="<?= htmlspecialchars(v($other['cdpo_tot'], $other['other_tot'])); ?>" required
                                                                                            oninput="cal_other_per(<?= $other_id ?>)">
                                                                                    </td>

                                                                                    <!-- Percentage -->
                                                                                    <td>
                                                                                        <input type="number" name="cdpo_per" id="cdpo_per_<?= $other_id ?>" class="form-control" readonly required disabled
                                                                                            value="<?= htmlspecialchars(v($other['cdpo_per'], $other['other_per'])); ?>">
                                                                                    </td>

                                                                                    <!-- File upload / remove -->
                                                                                    <td colspan="4">

                                                                                    </td>
                                                                                </tr>

                                                                            </table>
                                                                        </form>
                                                                    <?php } ?>


                                                        <?php }
                                                            }
                                                        } ?>

                                                    </tbody>
                                                    <script>
                                                        (function() {

                                                            /* =========================
                                                               CORE STATUS HANDLER
                                                               Works for all radio buttons
                                                            ========================= */
                                                            function applyStatusLogic(radio) {
                                                                const viewRow = radio.closest('tr');
                                                                const editRow = viewRow.nextElementSibling;
                                                                const remark = viewRow.querySelector('.text-remark');

                                                                // 🚫 SPECIAL CASE: Sociology
                                                                if (viewRow.dataset.section === 'sociology') {
                                                                    const wrapper = viewRow.querySelector('.sociologyWrapper');
                                                                    if (wrapper) {
                                                                        if (radio.value === 'त्रुटिपूर्ण/अमान्य') {
                                                                            wrapper.style.display = 'block';
                                                                            const select = wrapper.querySelector('select');
                                                                            if (select) select.required = true;
                                                                        } else {
                                                                            wrapper.style.display = 'none';
                                                                            const select = wrapper.querySelector('select');
                                                                            if (select) select.required = false;
                                                                        }
                                                                    }
                                                                    return; // stop old Step2 logic for Sociology
                                                                }

                                                                // =========================
                                                                // OLD STEP2 / OTHER EDUCATION LOGIC
                                                                // =========================
                                                                if (remark) remark.required = false;
                                                                if (editRow && editRow.classList.contains('edit-row')) {
                                                                    editRow.classList.add('d-none');
                                                                }

                                                                switch (radio.value) {
                                                                    case 'जाँच योग्य':
                                                                    case 'अमान्य': // still required for remarks in Step2
                                                                        if (remark) remark.required = true;
                                                                        break;
                                                                    case 'त्रुटिपूर्ण/अमान्य': // still required for remarks in Step2
                                                                        if (remark) remark.required = true;
                                                                        break;

                                                                    case 'सुधार योग्य':
                                                                        if (editRow) editRow.classList.remove('d-none');
                                                                        break;
                                                                }
                                                            }

                                                            /* =========================
                                                               CHANGE HANDLER (GLOBAL)
                                                            ========================= */
                                                            document.addEventListener('change', function(e) {
                                                                if (e.target.matches('input[type="radio"]')) {
                                                                    applyStatusLogic(e.target);
                                                                }
                                                            });

                                                            /* =========================
                                                               AUTO-SELECT AFTER RELOAD
                                                            ========================= */
                                                            document.addEventListener('DOMContentLoaded', function() {

                                                                /* ---- OLD VERIFICATION (JSON) ---- */
                                                                document.querySelectorAll('tr[data-saved-status]').forEach(viewRow => {
                                                                    let saved;
                                                                    try {
                                                                        saved = JSON.parse(viewRow.dataset.savedStatus);
                                                                    } catch (e) {
                                                                        return;
                                                                    }

                                                                    for (const [name, value] of Object.entries(saved)) {
                                                                        const radio = viewRow.querySelector(`input[name="${name}"][value="${value}"]`);
                                                                        if (radio) {
                                                                            radio.checked = true;
                                                                            applyStatusLogic(radio);
                                                                        }
                                                                    }
                                                                });

                                                                /* ---- OTHER EDUCATION (SINGLE STATUS) ---- */
                                                                document.querySelectorAll('tr[data-cdpo-status]').forEach(viewRow => {
                                                                    const value = viewRow.dataset.cdpoStatus;
                                                                    if (!value) return;

                                                                    const radio = viewRow.querySelector(`input[name="cdpo_status"][value="${value}"]`);
                                                                    if (radio) {
                                                                        radio.checked = true;
                                                                        applyStatusLogic(radio);
                                                                    }
                                                                });

                                                                /* ---- SOCIOLOGY ROWS AUTO-SELECT ---- */
                                                                document.querySelectorAll('tr[data-section="sociology"] input[name="sociology_status"]').forEach(radio => {
                                                                    if (radio.checked) {
                                                                        applyStatusLogic(radio);
                                                                    }
                                                                });

                                                            });

                                                        })();
                                                    </script>

                                                    <script>
                                                        function calculatePercentage(obtId, totId, perId, limitTo100 = false) {
                                                            const obt = parseFloat(document.getElementById(obtId).value || 0);
                                                            const tot = parseFloat(document.getElementById(totId).value || 0);
                                                            let per = tot ? (obt / tot * 100) : 0;

                                                            if (limitTo100 && per > 100) {
                                                                per = 100;
                                                            }

                                                            document.getElementById(perId).value = per.toFixed(2);
                                                        }

                                                        function cal_fifth_per() {
                                                            calculatePercentage("fifth_marks", "fifth_tot", "fifth_per", true);
                                                        }

                                                        function cal_eighth_per() {
                                                            calculatePercentage("eighth_marks", "eighth_tot", "eighth_per", true);
                                                        }

                                                        function cal_high_per() {
                                                            calculatePercentage("high_marks", "high_tot", "high_per", true);
                                                        }

                                                        function cal_int_per() {
                                                            calculatePercentage("int_marks", "int_tot", "int_per", true);
                                                        }

                                                        function cal_grad_per() {
                                                            calculatePercentage("grad_marks", "grad_tot", "grad_per", true);
                                                        }

                                                        function cal_pgrad_per() {
                                                            calculatePercentage("pgrad_marks", "pgrad_tot", "pgrad_per", true);
                                                        }

                                                        function cal_other_per(rowId) {
                                                            calculatePercentage(
                                                                "cdpo_marks_" + rowId, // obtained marks
                                                                "cdpo_tot_" + rowId, // total marks
                                                                "cdpo_per_" + rowId, // percentage field
                                                                true
                                                            );
                                                        }
                                                    </script>
                                            </div>
                                            </table>
                                        </div>
                                    </div>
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

    <?php include 'bottom_links.php'; ?>
</body>

</html>