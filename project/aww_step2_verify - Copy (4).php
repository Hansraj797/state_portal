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
                                    <h4 class="card-title mb-4">2. Verify Educational Details</h4>
                                    <a href="aww_step1_verify.php">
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
                                    $form_id = $_SESSION['form_id'];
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

                                    function v($verify, $step)
                                    {
                                        return (!empty($verify)) ? $verify : $step;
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
                                                            <th>Current Status</th>
                                                            <th style="min-width: 150px;">Add Status</th>
                                                            <th>Remark</th>
                                                            <th>Action</th>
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
                                                                        <?php if (!empty($doc_verify['high_status'])) { ?>
                                                                            <?= htmlspecialchars($doc_verify['high_status']); ?>
                                                                        <?php } else { ?>
                                                                            <span class="blink">! Not Filled</span>
                                                                        <?php } ?>
                                                                    </td>
                                                                    <td>
                                                                        <fieldset class="border-0">
                                                                            <label>
                                                                                <input type="radio" name="high_status"
                                                                                    value="पूर्णतः सही" required
                                                                                    onchange="handleStatus(this)">
                                                                                पूर्णतः सही <i class="fa fa-circle text-success"></i>
                                                                            </label><br>

                                                                            <label>
                                                                                <input type="radio" name="high_status"
                                                                                    value="जाँच योग्य"
                                                                                    onchange="handleStatus(this)">
                                                                                जाँच योग्य <i class="fa fa-circle text-warning"></i>
                                                                            </label><br>

                                                                            <label>
                                                                                <input type="radio" name="high_status"
                                                                                    value="सुधार योग्य"
                                                                                    onchange="handleStatus(this)">
                                                                                सुधार योग्य <i class="fa fa-circle text-info"></i>
                                                                            </label><br>

                                                                            <label>
                                                                                <input type="radio" name="high_status"
                                                                                    value="अमान्य"
                                                                                    onchange="handleStatus(this)">
                                                                                अमान्य <i class="fa fa-circle text-danger"></i>
                                                                            </label>
                                                                        </fieldset>


                                                                    </td>
                                                                    <td>
                                                                        <textarea name="high_remark"
                                                                            class="form-control text-remark"
                                                                            rows="2"><?= htmlspecialchars($doc_verify['high_remark']); ?></textarea>

                                                                    </td>
                                                                    <td>
                                                                        <button type="submit" name="submit_high" class="form-control btn btn-primary">
                                                                            Submit
                                                                        </button>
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
                                                                        <select name="high_board" id="board-select" class="form-select" onchange="toggleOtherBoard(this)" required>
                                                                            <option value="" disabled <?= ($selected_board === '' ? 'selected' : '') ?>>बोर्ड चुनें</option>
                                                                            <?php foreach ($boards as $board): ?>
                                                                                <option value="<?= $board ?>" <?= ($selected_board === $board ? 'selected' : '') ?>><?= $board ?></option>
                                                                            <?php endforeach; ?>
                                                                        </select>

                                                                        <div class="mt-2 other-board-div" style="display: <?= ($selected_board === 'Other' ? 'block' : 'none') ?>;">
                                                                            <input type="text" class="form-control" name="otherBoard"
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
                                                                        <input type="number" name="high_year" class="form-control" required
                                                                            min="1970" id="high_year" placeholder="YYYY"
                                                                            value="<?= htmlspecialchars(v($doc_verify['high_year'], $step2['high_year'])); ?>">
                                                                    </td>

                                                                    <!-- Division -->
                                                                    <td>
                                                                        <?php
                                                                        $selected_div = v($doc_verify['high_div'], $step2['high_div']);
                                                                        $divisions = ['First', 'Second', 'Third'];
                                                                        ?>
                                                                        <select name="high_div" class="form-select" required>
                                                                            <option value="" disabled <?= ($selected_div === '' ? 'selected' : '') ?>>Choose Division</option>
                                                                            <?php foreach ($divisions as $div): ?>
                                                                                <option value="<?= $div ?>" <?= ($selected_div === $div ? 'selected' : '') ?>><?= $div ?></option>
                                                                            <?php endforeach; ?>
                                                                        </select>
                                                                    </td>

                                                                    <!-- Marks -->
                                                                    <td>
                                                                        <input type="number" name="high_marks" required id="high_marks" class="form-control"
                                                                            value="<?= htmlspecialchars(v($doc_verify['high_marks'], $step2['high_marks'])); ?>"
                                                                            oninput="cal_high_per()">
                                                                    </td>

                                                                    <!-- Total -->
                                                                    <td>
                                                                        <input type="number" name="high_tot" required id="high_tot"
                                                                            value="<?= htmlspecialchars(v($doc_verify['high_tot'], $step2['high_tot'])); ?>"
                                                                            class="form-control" oninput="cal_high_per()">
                                                                    </td>

                                                                    <!-- Percentage -->
                                                                    <td>
                                                                        <input type="number" name="high_per" required id="high_per"
                                                                            value="<?= htmlspecialchars(v($doc_verify['high_per'], $step2['high_per'])); ?>"
                                                                            class="form-control" readonly>
                                                                    </td>

                                                                    <!-- Hidden image -->
                                                                    <input type="hidden" name="ten_img" value="<?= htmlspecialchars($step3['ten_img']); ?>" required>

                                                                    <!-- File upload / remove -->
                                                                    <td colspan="3">
                                                                        <?php if (empty($doc_verify['cdpo_high_img'])): ?>
                                                                            <input type="file" name="cdpo_ten_img" class="form-control" accept=".jpg,.jpeg,.png,.pdf">
                                                                        <?php else: ?>
                                                                            <a href="aww_step2_verify.php?rem_cdpo_high_img=<?= $form_id; ?>" class="btn btn-secondary btn-sm">
                                                                                <small>Document already uploaded. Click here to remove</small>
                                                                            </a>
                                                                        <?php endif; ?>
                                                                    </td>
                                                                </tr>

                                                            </table>
                                                            <?php
                                                            if (isset($_POST['submit_high'])) {

                                                                $high_remark = $_POST['high_remark'] ?? '';
                                                                $high_status = $_POST['high_status'] ?? '';

                                                                $high_board = $step2['high_board'];
                                                                $high_year  = $step2['high_year'];
                                                                $high_div   = $step2['high_div'];
                                                                $high_marks = $step2['high_marks'];
                                                                $high_tot   = $step2['high_tot'];
                                                                $high_per   = $step2['high_per'];

                                                                if ($high_status === 'सुधार योग्य') {
                                                                    $high_board = $_POST['high_board'] ?? $high_board;
                                                                    $high_year  = $_POST['high_year'] ?? $high_year;
                                                                    $high_div   = $_POST['high_div'] ?? $high_div;
                                                                    $high_marks = $_POST['high_marks'] ?? $high_marks;
                                                                    $high_tot   = $_POST['high_tot'] ?? $high_tot;
                                                                    $high_per   = $_POST['high_per'] ?? $high_per;
                                                                }

                                                                if ($high_board === 'Other' && !empty($_POST['otherBoard'])) {
                                                                    $high_board = $_POST['otherBoard'];
                                                                }

                                                                $ten_img = $_POST['ten_img'] ?? '';

                                                                $user_ip = $_SERVER['REMOTE_ADDR'];
                                                                date_default_timezone_set("Asia/Calcutta");
                                                                $date = date('Y-m-d H:i:s');

                                                                /* =========================
                                                                IMAGE UPLOAD (OPTIONAL)
                                                                ========================= */

                                                                if (!empty($_FILES['cdpo_ten_img']['name'])) {
                                                                    $originalName = $_FILES['cdpo_ten_img']['name'];
                                                                    $ext = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));
                                                                    $allowed = ['jpg', 'jpeg', 'png', 'pdf'];
                                                                    if (in_array($ext, $allowed)) {
                                                                        $cdpo_ten_img = rand(1000, 999999999) . '.' . $ext;
                                                                        move_uploaded_file(
                                                                            $_FILES['cdpo_ten_img']['tmp_name'],
                                                                            "../assets/aww_doc/" . $cdpo_ten_img
                                                                        );
                                                                    }
                                                                } else {
                                                                    $cdpo_ten_img = $ten_img;
                                                                }

                                                                /* =========================
                                                                UPDATE QUERY
                                                                ========================= */
                                                                $sql1 = "
                                                                        UPDATE aww_doc_verify 
                                                                        SET 
                                                                            high_status   = '$high_status',
                                                                            high_board    = '$high_board',
                                                                            high_year     = '$high_year',
                                                                            high_div      = '$high_div',
                                                                            high_marks    = '$high_marks',
                                                                            high_tot      = '$high_tot',
                                                                            high_per      = '$high_per',
                                                                            high_remark   = '$high_remark',
                                                                            cdpo_high_img  = '$cdpo_ten_img'
                                                                        WHERE form_id = '$form_id'
                                                                    ";

                                                                $sql2 = "INSERT INTO aww_log ( id, form_id, action, fill_by, user_ip, date ) VALUES(NULL, '$form_id', 'High School Details Submitted', 'CDPO', '$user_ip', '$date')";
                                                                if (mysqli_query($con, $sql1) && mysqli_query($con, $sql2)) {

                                                                    echo "<script>alert('HighSchool Details is Submitted Successfully...')</script>";
                                                                    echo "<script>window.open('aww_step2_verify.php','_self')</script>";
                                                                } else {
                                                                    echo "<script>alert('Something went Wrong... please logout and try again')</script>";
                                                                    echo "<script>window.open('aww_step2_verify.php','_self')</script>";
                                                                }
                                                            }
                                                            if (isset($_GET['rem_cdpo_high_img'])) {
                                                                $form_id = $_GET['rem_cdpo_high_img'];

                                                                $user_ip = $_SERVER['REMOTE_ADDR'];
                                                                date_default_timezone_set("Asia/Calcutta");
                                                                $date = date('Y-m-d H:i:s');
                                                                // Remove Joining Letter from DB
                                                                $sql = "UPDATE aww_doc_verify SET cdpo_high_img='', high_status='' WHERE form_id='$form_id'";

                                                                $sql2 = "INSERT INTO aww_log ( id, form_id, action, fill_by, user_ip, date ) VALUES(NULL, '$form_id', 'HighSchool Image Removed', 'CDPO', '$user_ip', '$date')";
                                                                if (mysqli_query($con, $sql) && mysqli_query($con, $sql2)) {
                                                                    // Delete file from folder if it exists
                                                                    if (!empty($oldFile) && file_exists($oldFilePath)) {
                                                                        unlink($oldFilePath);
                                                                    }
                                                                    echo "<script>alert('HighSchool Image is removed. You can reupload it now...')</script>";
                                                                    echo "<script>window.open('aww_step2_verify.php','_self')</script>";
                                                                } else {
                                                                    echo "<script>alert('Something went Wrong...')</script>";
                                                                    echo "<script>window.open('aww_step2_verify.php','_self')</script>";
                                                                }
                                                            }
                                                            ?>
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
                                                                        <?php if (!empty($doc_verify['int_status'])) { ?>
                                                                            <?= htmlspecialchars($doc_verify['int_status']); ?>
                                                                        <?php } else { ?>
                                                                            <span class="blink">! Not Filled</span>
                                                                        <?php } ?>
                                                                    </td>
                                                                    <td>
                                                                        <fieldset class="border-0">
                                                                            <label>
                                                                                <input type="radio" name="int_status"
                                                                                    value="पूर्णतः सही" required
                                                                                    onchange="handleStatus(this)">
                                                                                पूर्णतः सही <i class="fa fa-circle text-success"></i>
                                                                            </label><br>

                                                                            <label>
                                                                                <input type="radio" name="int_status"
                                                                                    value="जाँच योग्य"
                                                                                    onchange="handleStatus(this)">
                                                                                जाँच योग्य <i class="fa fa-circle text-warning"></i>
                                                                            </label><br>

                                                                            <label>
                                                                                <input type="radio" name="int_status"
                                                                                    value="सुधार योग्य"
                                                                                    onchange="handleStatus(this)">
                                                                                सुधार योग्य <i class="fa fa-circle text-info"></i>
                                                                            </label><br>

                                                                            <label>
                                                                                <input type="radio" name="int_status"
                                                                                    value="अमान्य"
                                                                                    onchange="handleStatus(this)">
                                                                                अमान्य <i class="fa fa-circle text-danger"></i>
                                                                            </label>
                                                                        </fieldset>

                                                                    </td>
                                                                    <td>
                                                                        <textarea name="int_remark"
                                                                            class="form-control text-remark"
                                                                            rows="2"><?= htmlspecialchars($doc_verify['int_remark']); ?></textarea>

                                                                    </td>
                                                                    <td>
                                                                        <button type="submit" name="submit_int" class="form-control btn btn-primary">
                                                                            Submit
                                                                        </button>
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
                                                                        <select name="int_board" id="board-select" class="form-select" onchange="toggleOtherBoard(this)" required>
                                                                            <option value="" disabled <?= ($selected_board === '' ? 'selected' : '') ?>>बोर्ड चुनें</option>
                                                                            <?php foreach ($boards as $board): ?>
                                                                                <option value="<?= $board ?>" <?= ($selected_board === $board ? 'selected' : '') ?>><?= $board ?></option>
                                                                            <?php endforeach; ?>
                                                                        </select>

                                                                        <div class="mt-2 other-board-div" style="display: <?= ($selected_board === 'Other' ? 'block' : 'none') ?>;">
                                                                            <input type="text" class="form-control" name="otherBoard"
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
                                                                        <input type="number" name="int_year" class="form-control" required
                                                                            min="1970" id="int_year" placeholder="YYYY"
                                                                            value="<?= htmlspecialchars(v($doc_verify['int_year'], $step2['int_year'])); ?>">
                                                                    </td>

                                                                    <!-- Division -->
                                                                    <td>
                                                                        <?php
                                                                        $selected_div = v($doc_verify['int_div'], $step2['int_div']);
                                                                        $divisions = ['First', 'Second', 'Third'];
                                                                        ?>
                                                                        <select name="int_div" class="form-select" required>
                                                                            <option value="" disabled <?= ($selected_div === '' ? 'selected' : '') ?>>Choose Division</option>
                                                                            <?php foreach ($divisions as $div): ?>
                                                                                <option value="<?= $div ?>" <?= ($selected_div === $div ? 'selected' : '') ?>><?= $div ?></option>
                                                                            <?php endforeach; ?>
                                                                        </select>
                                                                    </td>

                                                                    <!-- Marks -->
                                                                    <td>
                                                                        <input type="number" name="int_marks" required id="int_marks" class="form-control"
                                                                            value="<?= htmlspecialchars(v($doc_verify['int_marks'], $step2['int_marks'])); ?>"
                                                                            oninput="cal_int_per()">
                                                                    </td>

                                                                    <!-- Total -->
                                                                    <td>
                                                                        <input type="number" name="int_tot" required id="int_tot"
                                                                            value="<?= htmlspecialchars(v($doc_verify['int_tot'], $step2['int_tot'])); ?>"
                                                                            class="form-control" oninput="cal_int_per()">
                                                                    </td>

                                                                    <!-- Percentage -->
                                                                    <td>
                                                                        <input type="number" name="int_per" required id="int_per"
                                                                            value="<?= htmlspecialchars(v($doc_verify['int_per'], $step2['int_per'])); ?>"
                                                                            class="form-control" readonly>
                                                                    </td>

                                                                    <!-- Hidden image -->
                                                                    <input type="hidden" name="twel_img" value="<?= htmlspecialchars($step3['twel_img']); ?>" required>

                                                                    <!-- File upload / remove -->
                                                                    <td colspan="3">
                                                                        <?php if (empty($doc_verify['cdpo_int_img'])): ?>
                                                                            <input type="file" name="cdpo_twel_img" class="form-control" accept=".jpg,.jpeg,.png,.pdf">
                                                                        <?php else: ?>
                                                                            <a href="aww_step2_verify.php?rem_cdpo_int_img=<?= $form_id; ?>" class="btn btn-secondary btn-sm">
                                                                                <small>Document already uploaded. Click here to remove</small>
                                                                            </a>
                                                                        <?php endif; ?>
                                                                    </td>
                                                                </tr>

                                                            </table>
                                                            <?php
                                                            if (isset($_POST['submit_int'])) {

                                                                $int_remark = $_POST['int_remark'] ?? '';
                                                                $int_status = $_POST['int_status'] ?? '';

                                                                $int_board = $step2['int_board'];
                                                                $int_year  = $step2['int_year'];
                                                                $int_div   = $step2['int_div'];
                                                                $int_marks = $step2['int_marks'];
                                                                $int_tot   = $step2['int_tot'];
                                                                $int_per   = $step2['int_per'];

                                                                if ($int_status === 'सुधार योग्य') {
                                                                    $int_board = $_POST['int_board'] ?? $int_board;
                                                                    $int_year  = $_POST['int_year'] ?? $int_year;
                                                                    $int_div   = $_POST['int_div'] ?? $int_div;
                                                                    $int_marks = $_POST['int_marks'] ?? $int_marks;
                                                                    $int_tot   = $_POST['int_tot'] ?? $int_tot;
                                                                    $int_per   = $_POST['int_per'] ?? $int_per;
                                                                }

                                                                if ($int_board === 'Other' && !empty($_POST['otherBoard'])) {
                                                                    $int_board = $_POST['otherBoard'];
                                                                }

                                                                $twel_img = $_POST['twel_img'] ?? '';

                                                                $user_ip = $_SERVER['REMOTE_ADDR'];
                                                                date_default_timezone_set("Asia/Calcutta");
                                                                $date = date('Y-m-d H:i:s');

                                                                /* =========================
                                                                IMAGE UPLOAD (OPTIONAL)
                                                                ========================= */

                                                                if (!empty($_FILES['cdpo_twel_img']['name'])) {
                                                                    $originalName = $_FILES['cdpo_twel_img']['name'];
                                                                    $ext = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));
                                                                    $allowed = ['jpg', 'jpeg', 'png', 'pdf'];
                                                                    if (in_array($ext, $allowed)) {
                                                                        $cdpo_twel_img = rand(1000, 999999999) . '.' . $ext;
                                                                        move_uploaded_file(
                                                                            $_FILES['cdpo_twel_img']['tmp_name'],
                                                                            "../assets/aww_doc/" . $cdpo_twel_img
                                                                        );
                                                                    }
                                                                } else {
                                                                    $cdpo_twel_img = $twel_img;
                                                                }

                                                                /* =========================
                                                                UPDATE QUERY
                                                                ========================= */
                                                                $sql1 = "
                                                                        UPDATE aww_doc_verify 
                                                                        SET 
                                                                            int_status   = '$int_status',
                                                                            int_board    = '$int_board',
                                                                            int_year     = '$int_year',
                                                                            int_div      = '$int_div',
                                                                            int_marks    = '$int_marks',
                                                                            int_tot      = '$int_tot',
                                                                            int_per      = '$int_per',
                                                                        int_remark   = '$int_remark',
                                                                            cdpo_int_img  = '$cdpo_twel_img'
                                                                        WHERE form_id = '$form_id'
                                                                    ";

                                                                $sql2 = "INSERT INTO aww_log ( id, form_id, action, fill_by, user_ip, date ) VALUES(NULL, '$form_id', 'Intermediate Submitted', 'CDPO', '$user_ip', '$date')";
                                                                if (mysqli_query($con, $sql1) && mysqli_query($con, $sql2)) {

                                                                    echo "<script>alert('Intermediate Details is Submitted Successfully...')</script>";
                                                                    echo "<script>window.open('aww_step2_verify.php','_self')</script>";
                                                                } else {
                                                                    echo "<script>alert('Something went Wrong... please logout and try again')</script>";
                                                                    echo "<script>window.open('aww_step2_verify.php','_self')</script>";
                                                                }
                                                            }
                                                            if (isset($_GET['rem_cdpo_int_img'])) {
                                                                $form_id = $_GET['rem_cdpo_int_img'];

                                                                $user_ip = $_SERVER['REMOTE_ADDR'];
                                                                date_default_timezone_set("Asia/Calcutta");
                                                                $date = date('Y-m-d H:i:s');
                                                                // Remove Joining Letter from DB
                                                                $sql = "UPDATE aww_doc_verify SET cdpo_int_img='', int_status='' WHERE form_id='$form_id'";

                                                                $sql2 = "INSERT INTO aww_log ( id, form_id, action, fill_by, user_ip, date ) VALUES(NULL, '$form_id', 'Intermediate Image Removed', 'CDPO', '$user_ip', '$date')";
                                                                if (mysqli_query($con, $sql) && mysqli_query($con, $sql2)) {
                                                                    // Delete file from folder if it exists
                                                                    if (!empty($oldFile) && file_exists($oldFilePath)) {
                                                                        unlink($oldFilePath);
                                                                    }
                                                                    echo "<script>alert('Intermediate Image is removed. You can reupload it now...')</script>";
                                                                    echo "<script>window.open('aww_step2_verify.php','_self')</script>";
                                                                } else {
                                                                    echo "<script>alert('Something went Wrong...')</script>";
                                                                    echo "<script>window.open('aww_step2_verify.php','_self')</script>";
                                                                }
                                                            }
                                                            ?>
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
                                                                        <?php if (!empty($doc_verify['grad_status'])) { ?>
                                                                            <?= htmlspecialchars($doc_verify['grad_status']); ?>
                                                                        <?php } else { ?>
                                                                            <span class="blink">! Not Filled</span>
                                                                        <?php } ?>
                                                                    </td>
                                                                    <td>
                                                                        <fieldset class="border-0">
                                                                            <label>
                                                                                <input type="radio" name="grad_status"
                                                                                    value="पूर्णतः सही" required
                                                                                    onchange="handleStatus(this)">
                                                                                पूर्णतः सही <i class="fa fa-circle text-success"></i>
                                                                            </label><br>

                                                                            <label>
                                                                                <input type="radio" name="grad_status"
                                                                                    value="जाँच योग्य"
                                                                                    onchange="handleStatus(this)">
                                                                                जाँच योग्य <i class="fa fa-circle text-warning"></i>
                                                                            </label><br>

                                                                            <label>
                                                                                <input type="radio" name="grad_status"
                                                                                    value="सुधार योग्य"
                                                                                    onchange="handleStatus(this)">
                                                                                सुधार योग्य <i class="fa fa-circle text-info"></i>
                                                                            </label><br>

                                                                            <label>
                                                                                <input type="radio" name="grad_status"
                                                                                    value="अमान्य"
                                                                                    onchange="handleStatus(this)">
                                                                                अमान्य <i class="fa fa-circle text-danger"></i>
                                                                            </label>
                                                                        </fieldset>

                                                                    </td>
                                                                    <td>
                                                                        <textarea name="grad_remark"
                                                                            class="form-control text-remark"
                                                                            rows="2"><?= htmlspecialchars($doc_verify['grad_remark']); ?></textarea>

                                                                    </td>
                                                                    <td>
                                                                        <button type="submit" name="submit_grad" class="form-control btn btn-primary">
                                                                            Submit
                                                                        </button>
                                                                    </td>
                                                                </tr>

                                                                <!-- 🔴 CORRECTION ROW (SAME RECORD) -->
                                                                <tr class="edit-row d-none bg-light">
                                                                    <td></td>
                                                                    <td>स्नातक</td>

                                                                    <!-- Board -->
                                                                    <td>
                                                                        <textarea name="grad_board" class="form-control" id="grad_board" rows="3" required><?= htmlspecialchars(v($doc_verify['grad_board'], $step2['grad_board'])); ?></textarea>
                                                                    </td>

                                                                    <!-- Year -->
                                                                    <td>
                                                                        <input type="number" name="grad_year" class="form-control" required
                                                                            min="1970" id="grad_year" placeholder="YYYY"
                                                                            value="<?= htmlspecialchars(v($doc_verify['grad_year'], $step2['grad_year'])); ?>">
                                                                    </td>

                                                                    <!-- Division -->
                                                                    <td>
                                                                        <?php
                                                                        $selected_div = v($doc_verify['grad_div'], $step2['grad_div']);
                                                                        $divisions = ['First', 'Second', 'Third'];
                                                                        ?>
                                                                        <select name="grad_div" class="form-select" required>
                                                                            <option value="" disabled <?= ($selected_div === '' ? 'selected' : '') ?>>Choose Division</option>
                                                                            <?php foreach ($divisions as $div): ?>
                                                                                <option value="<?= $div ?>" <?= ($selected_div === $div ? 'selected' : '') ?>><?= $div ?></option>
                                                                            <?php endforeach; ?>
                                                                        </select>
                                                                    </td>

                                                                    <!-- Marks -->
                                                                    <td>
                                                                        <input type="number" name="grad_marks" required id="grad_marks" class="form-control"
                                                                            value="<?= htmlspecialchars(v($doc_verify['grad_marks'], $step2['grad_marks'])); ?>"
                                                                            oninput="cal_grad_per()">
                                                                    </td>

                                                                    <!-- Total -->
                                                                    <td>
                                                                        <input type="number" name="grad_tot" required id="grad_tot"
                                                                            value="<?= htmlspecialchars(v($doc_verify['grad_tot'], $step2['grad_tot'])); ?>"
                                                                            class="form-control" oninput="cal_grad_per()">
                                                                    </td>

                                                                    <!-- Percentage -->
                                                                    <td>
                                                                        <input type="number" name="grad_per" required id="grad_per"
                                                                            value="<?= htmlspecialchars(v($doc_verify['grad_per'], $step2['grad_per'])); ?>"
                                                                            class="form-control" readonly>
                                                                    </td>

                                                                    <!-- Hidden image -->
                                                                    <input type="hidden" name="grad_img" value="<?= htmlspecialchars($step3['grad_img']); ?>" required>

                                                                    <!-- File upload / remove -->
                                                                    <td colspan="3">
                                                                        <?php if (empty($doc_verify['cdpo_grad_img'])): ?>
                                                                            <input type="file" name="cdpo_grad_img" class="form-control" accept=".jpg,.jpeg,.png,.pdf">
                                                                        <?php else: ?>
                                                                            <a href="aww_step2_verify.php?rem_cdpo_grad_img=<?= $form_id; ?>" class="btn btn-secondary btn-sm">
                                                                                <small>Document already uploaded. Click here to remove</small>
                                                                            </a>
                                                                        <?php endif; ?>
                                                                    </td>
                                                                </tr>

                                                            </table>
                                                            <?php
                                                            if (isset($_POST['submit_grad'])) {

                                                                $grad_remark = $_POST['grad_remark'] ?? '';
                                                                $grad_status = $_POST['grad_status'] ?? '';

                                                                $grad_board = $step2['grad_board'];
                                                                $grad_year  = $step2['grad_year'];
                                                                $grad_div   = $step2['grad_div'];
                                                                $grad_marks = $step2['grad_marks'];
                                                                $grad_tot   = $step2['grad_tot'];
                                                                $grad_per   = $step2['grad_per'];

                                                                if ($grad_status === 'सुधार योग्य') {
                                                                    $grad_board = $_POST['grad_board'] ?? $grad_board;
                                                                    $grad_year  = $_POST['grad_year'] ?? $grad_year;
                                                                    $grad_div   = $_POST['grad_div'] ?? $grad_div;
                                                                    $grad_marks = $_POST['grad_marks'] ?? $grad_marks;
                                                                    $grad_tot   = $_POST['grad_tot'] ?? $grad_tot;
                                                                    $grad_per   = $_POST['grad_per'] ?? $grad_per;
                                                                }

                                                                $grad_img = $_POST['grad_img'] ?? '';

                                                                $user_ip = $_SERVER['REMOTE_ADDR'];
                                                                date_default_timezone_set("Asia/Calcutta");
                                                                $date = date('Y-m-d H:i:s');

                                                                /* =========================
                                                                IMAGE UPLOAD (OPTIONAL)
                                                                ========================= */

                                                                if (!empty($_FILES['cdpo_grad_img']['name'])) {
                                                                    $originalName = $_FILES['cdpo_grad_img']['name'];
                                                                    $ext = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));
                                                                    $allowed = ['jpg', 'jpeg', 'png', 'pdf'];
                                                                    if (in_array($ext, $allowed)) {
                                                                        $cdpo_grad_img = rand(1000, 999999999) . '.' . $ext;
                                                                        move_uploaded_file(
                                                                            $_FILES['cdpo_grad_img']['tmp_name'],
                                                                            "../assets/aww_doc/" . $cdpo_grad_img
                                                                        );
                                                                    }
                                                                } else {
                                                                    $cdpo_grad_img = $grad_img;
                                                                }

                                                                /* =========================
                                                                UPDATE QUERY
                                                                ========================= */
                                                                $sql1 = "
                                                                        UPDATE aww_doc_verify 
                                                                        SET 
                                                                            grad_status   = '$grad_status',
                                                                            grad_board    = '$grad_board',
                                                                            grad_year     = '$grad_year',
                                                                            grad_div      = '$grad_div',
                                                                            grad_marks    = '$grad_marks',
                                                                            grad_tot      = '$grad_tot',
                                                                            grad_per      = '$grad_per',
                                                                        grad_remark   = '$grad_remark',
                                                                            cdpo_grad_img  = '$cdpo_grad_img'
                                                                        WHERE form_id = '$form_id'
                                                                    ";

                                                                $sql2 = "INSERT INTO aww_log ( id, form_id, action, fill_by, user_ip, date ) VALUES(NULL, '$form_id', 'Graduation Submitted', 'CDPO', '$user_ip', '$date')";
                                                                if (mysqli_query($con, $sql1) && mysqli_query($con, $sql2)) {

                                                                    echo "<script>alert('Graduation Details is Submitted Successfully...')</script>";
                                                                    echo "<script>window.open('aww_step2_verify.php','_self')</script>";
                                                                } else {
                                                                    echo "<script>alert('Something went Wrong... please logout and try again')</script>";
                                                                    echo "<script>window.open('aww_step2_verify.php','_self')</script>";
                                                                }
                                                            }
                                                            if (isset($_GET['rem_cdpo_grad_img'])) {
                                                                $form_id = $_GET['rem_cdpo_grad_img'];

                                                                $user_ip = $_SERVER['REMOTE_ADDR'];
                                                                date_default_timezone_set("Asia/Calcutta");
                                                                $date = date('Y-m-d H:i:s');
                                                                // Remove Joining Letter from DB
                                                                $sql = "UPDATE aww_doc_verify SET cdpo_grad_img='', grad_status='' WHERE form_id='$form_id'";

                                                                $sql2 = "INSERT INTO aww_log ( id, form_id, action, fill_by, user_ip, date ) VALUES(NULL, '$form_id', 'Graduation Image Removed', 'CDPO', '$user_ip', '$date')";
                                                                if (mysqli_query($con, $sql) && mysqli_query($con, $sql2)) {
                                                                    // Delete file from folder if it exists
                                                                    if (!empty($oldFile) && file_exists($oldFilePath)) {
                                                                        unlink($oldFilePath);
                                                                    }
                                                                    echo "<script>alert('Graduation Image is removed. You can reupload it now...')</script>";
                                                                    echo "<script>window.open('aww_step2_verify.php','_self')</script>";
                                                                } else {
                                                                    echo "<script>alert('Something went Wrong...')</script>";
                                                                    echo "<script>window.open('aww_step2_verify.php','_self')</script>";
                                                                }
                                                            }
                                                            ?>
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
                                                                        <?php if (!empty($doc_verify['sociology_status'])) { ?>
                                                                            <?= htmlspecialchars($doc_verify['sociology_status']); ?>
                                                                        <?php } else { ?>
                                                                            <span class="blink">! Not Filled</span>
                                                                        <?php } ?>
                                                                    </td>
                                                                    <td>
                                                                        <fieldset class="border-0">
                                                                            <label>
                                                                                <input type="radio" name="sociology_status"
                                                                                    value="पूर्णतः सही"
                                                                                    required
                                                                                    onchange="handleSociologyStatus(this)">
                                                                                पूर्णतः सही <i class="fa fa-circle text-success"></i>
                                                                            </label><br>

                                                                            <label>
                                                                                <input type="radio" name="sociology_status"
                                                                                    value="त्रुटिपूर्ण/अमान्य"
                                                                                    onchange="handleSociologyStatus(this)">
                                                                                त्रुटिपूर्ण/अमान्य <i class="fa fa-circle text-danger"></i>
                                                                            </label>
                                                                        </fieldset>


                                                                    </td>
                                                                    <td>
                                                                        <input type="hidden" name="sociology" value="<?php echo $step1_other['sociology']; ?>">
                                                                        <textarea name="sociology_remark"
                                                                            class="form-control text-remark"
                                                                            rows="2"><?= htmlspecialchars($doc_verify['sociology_remark']); ?></textarea>

                                                                        <!-- Select wrapper -->
                                                                        <div class="sociologyWrapper" style="display:none; margin-top:5px;">
                                                                            <select name="cdpo_sociology" class="form-select">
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
                                                                    <td>
                                                                        <button type="submit" name="submit_sociology" class="form-control btn btn-primary">
                                                                            Submit
                                                                        </button>
                                                                    </td>
                                                                </tr>
                                                            </table>
                                                            <?php
                                                            if (isset($_POST['submit_sociology'])) {
                                                                $user_ip = $_SERVER['REMOTE_ADDR'];
                                                                date_default_timezone_set("Asia/Calcutta");
                                                                $date = date('Y-m-d H:i:s');
                                                                $sociology = $_POST['sociology'] ?? '';
                                                                $cdpo_sociology = $_POST['cdpo_sociology'] ?? '';
                                                                if (empty($cdpo_sociology)) {
                                                                    $cdpo_sociology = $sociology;
                                                                }
                                                                $sociology_remark = $_POST['sociology_remark'] ?? '';
                                                                $sociology_status = $_POST['sociology_status'] ?? '';

                                                                /* =========================
                                                                UPDATE QUERY
                                                                ========================= */
                                                                $sql1 = "
                                                                        UPDATE aww_doc_verify 
                                                                        SET 
                                                                        sociology_status   = '$sociology_status',
                                                                        sociology_remark   = '$sociology_remark',
                                                                        cdpo_sociology  = '$cdpo_sociology'
                                                                        WHERE form_id = '$form_id'
                                                                    ";

                                                                $sql2 = "INSERT INTO aww_log ( id, form_id, action, fill_by, user_ip, date ) VALUES(NULL, '$form_id', 'Sociology Submitted', 'CDPO', '$user_ip', '$date')";
                                                                if (mysqli_query($con, $sql1) && mysqli_query($con, $sql2)) {

                                                                    echo "<script>alert('Sociology Details is Submitted Successfully...')</script>";
                                                                    echo "<script>window.open('aww_step2_verify.php','_self')</script>";
                                                                } else {
                                                                    echo "<script>alert('Something went Wrong... please logout and try again')</script>";
                                                                    echo "<script>window.open('aww_step2_verify.php','_self')</script>";
                                                                }
                                                            }
                                                            ?>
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
                                                                            <?php if (!empty($doc_verify['pgrad_status'])) { ?>
                                                                                <?= htmlspecialchars($doc_verify['pgrad_status']); ?>
                                                                            <?php } else { ?>
                                                                                <span class="blink">! Not Filled</span>
                                                                            <?php } ?>
                                                                        </td>
                                                                        <td>
                                                                            <fieldset class="border-0">
                                                                                <label>
                                                                                    <input type="radio" name="pgrad_status"
                                                                                        value="पूर्णतः सही" required
                                                                                        onchange="handleStatus(this)">
                                                                                    पूर्णतः सही <i class="fa fa-circle text-success"></i>
                                                                                </label><br>

                                                                                <label>
                                                                                    <input type="radio" name="pgrad_status"
                                                                                        value="जाँच योग्य"
                                                                                        onchange="handleStatus(this)">
                                                                                    जाँच योग्य <i class="fa fa-circle text-warning"></i>
                                                                                </label><br>

                                                                                <label>
                                                                                    <input type="radio" name="pgrad_status"
                                                                                        value="सुधार योग्य"
                                                                                        onchange="handleStatus(this)">
                                                                                    सुधार योग्य <i class="fa fa-circle text-info"></i>
                                                                                </label><br>

                                                                                <label>
                                                                                    <input type="radio" name="pgrad_status"
                                                                                        value="अमान्य"
                                                                                        onchange="handleStatus(this)">
                                                                                    अमान्य <i class="fa fa-circle text-danger"></i>
                                                                                </label>
                                                                            </fieldset>

                                                                        </td>
                                                                        <td>
                                                                            <textarea name="pgrad_remark"
                                                                                class="form-control text-remark"
                                                                                rows="2"><?= htmlspecialchars($doc_verify['pgrad_remark']); ?></textarea>

                                                                        </td>
                                                                        <td>
                                                                            <button type="submit" name="submit_pgrad" class="form-control btn btn-primary">
                                                                                Submit
                                                                            </button>
                                                                        </td>
                                                                    </tr>

                                                                    <!-- 🔴 CORRECTION ROW (SAME RECORD) -->
                                                                    <tr class="edit-row d-none bg-light">
                                                                        <td></td>
                                                                        <td>स्नातकोत्तर</td>

                                                                        <!-- Board -->
                                                                        <td>
                                                                            <textarea name="pgrad_board" class="form-control" id="pgrad_board" rows="3" required><?= htmlspecialchars(v($doc_verify['pgrad_board'], $step2['pgrad_board'])); ?></textarea>
                                                                        </td>

                                                                        <!-- Year -->
                                                                        <td>
                                                                            <input type="number" name="pgrad_year" class="form-control" required
                                                                                min="1970" id="pgrad_year" placeholder="YYYY"
                                                                                value="<?= htmlspecialchars(v($doc_verify['pgrad_year'], $step2['pgrad_year'])); ?>">
                                                                        </td>

                                                                        <!-- Division -->
                                                                        <td>
                                                                            <?php
                                                                            $selected_div = v($doc_verify['pgrad_div'], $step2['pgrad_div']);
                                                                            $divisions = ['First', 'Second', 'Third'];
                                                                            ?>
                                                                            <select name="pgrad_div" class="form-select" required>
                                                                                <option value="" disabled <?= ($selected_div === '' ? 'selected' : '') ?>>Choose Division</option>
                                                                                <?php foreach ($divisions as $div): ?>
                                                                                    <option value="<?= $div ?>" <?= ($selected_div === $div ? 'selected' : '') ?>><?= $div ?></option>
                                                                                <?php endforeach; ?>
                                                                            </select>
                                                                        </td>

                                                                        <!-- Marks -->
                                                                        <td>
                                                                            <input type="number" name="pgrad_marks" required id="pgrad_marks" class="form-control"
                                                                                value="<?= htmlspecialchars(v($doc_verify['pgrad_marks'], $step2['pgrad_marks'])); ?>"
                                                                                oninput="cal_pgrad_per()">
                                                                        </td>

                                                                        <!-- Total -->
                                                                        <td>
                                                                            <input type="number" name="pgrad_tot" required id="pgrad_tot"
                                                                                value="<?= htmlspecialchars(v($doc_verify['pgrad_tot'], $step2['pgrad_tot'])); ?>"
                                                                                class="form-control" oninput="cal_pgrad_per()">
                                                                        </td>

                                                                        <!-- Percentage -->
                                                                        <td>
                                                                            <input type="number" name="pgrad_per" required id="pgrad_per"
                                                                                value="<?= htmlspecialchars(v($doc_verify['pgrad_per'], $step2['pgrad_per'])); ?>"
                                                                                class="form-control" readonly>
                                                                        </td>

                                                                        <!-- Hidden image -->
                                                                        <input type="hidden" name="pgrad_img" value="<?= htmlspecialchars($step3['pgrad_img']); ?>" required>

                                                                        <!-- File upload / remove -->
                                                                        <td colspan="3">
                                                                            <?php if (empty($doc_verify['cdpo_pgrad_img'])): ?>
                                                                                <input type="file" name="cdpo_pgrad_img" class="form-control" accept=".jpg,.jpeg,.png,.pdf">
                                                                            <?php else: ?>
                                                                                <a href="aww_step2_verify.php?rem_cdpo_pgrad_img=<?= $form_id; ?>" class="btn btn-secondary btn-sm">
                                                                                    <small>Document already uploaded. Click here to remove</small>
                                                                                </a>
                                                                            <?php endif; ?>
                                                                        </td>
                                                                    </tr>


                                                                </table>
                                                                <?php
                                                                if (isset($_POST['submit_pgrad'])) {

                                                                    $pgrad_remark = $_POST['pgrad_remark'] ?? '';
                                                                    $pgrad_status = $_POST['pgrad_status'] ?? '';

                                                                    $pgrad_board = $step2['pgrad_board'];
                                                                    $pgrad_year  = $step2['pgrad_year'];
                                                                    $pgrad_div   = $step2['pgrad_div'];
                                                                    $pgrad_marks = $step2['pgrad_marks'];
                                                                    $pgrad_tot   = $step2['pgrad_tot'];
                                                                    $pgrad_per   = $step2['pgrad_per'];

                                                                    if ($pgrad_status === 'सुधार योग्य') {
                                                                        $pgrad_board = $_POST['pgrad_board'] ?? $pgrad_board;
                                                                        $pgrad_year  = $_POST['pgrad_year'] ?? $pgrad_year;
                                                                        $pgrad_div   = $_POST['pgrad_div'] ?? $pgrad_div;
                                                                        $pgrad_marks = $_POST['pgrad_marks'] ?? $pgrad_marks;
                                                                        $pgrad_tot   = $_POST['pgrad_tot'] ?? $pgrad_tot;
                                                                        $pgrad_per   = $_POST['pgrad_per'] ?? $pgrad_per;
                                                                    }

                                                                    $pgrad_img = $_POST['pgrad_img'] ?? '';

                                                                    $user_ip = $_SERVER['REMOTE_ADDR'];
                                                                    date_default_timezone_set("Asia/Calcutta");
                                                                    $date = date('Y-m-d H:i:s');

                                                                    /* =========================
                                                                IMAGE UPLOAD (OPTIONAL)
                                                                ========================= */

                                                                    if (!empty($_FILES['cdpo_pgrad_img']['name'])) {
                                                                        $originalName = $_FILES['cdpo_pgrad_img']['name'];
                                                                        $ext = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));
                                                                        $allowed = ['jpg', 'jpeg', 'png', 'pdf'];
                                                                        if (in_array($ext, $allowed)) {
                                                                            $cdpo_pgrad_img = rand(1000, 999999999) . '.' . $ext;
                                                                            move_uploaded_file(
                                                                                $_FILES['cdpo_pgrad_img']['tmp_name'],
                                                                                "../assets/aww_doc/" . $cdpo_pgrad_img
                                                                            );
                                                                        }
                                                                    } else {
                                                                        $cdpo_pgrad_img = $pgrad_img;
                                                                    }

                                                                    /* =========================
                                                                UPDATE QUERY
                                                                ========================= */
                                                                    $sql1 = "
                                                                        UPDATE aww_doc_verify 
                                                                        SET 
                                                                            pgrad_status   = '$pgrad_status',
                                                                            pgrad_board    = '$pgrad_board',
                                                                            pgrad_year     = '$pgrad_year',
                                                                            pgrad_div      = '$pgrad_div',
                                                                            pgrad_marks    = '$pgrad_marks',
                                                                            pgrad_tot      = '$pgrad_tot',
                                                                            pgrad_per      = '$pgrad_per',
                                                                        pgrad_remark   = '$pgrad_remark',
                                                                            cdpo_pgrad_img  = '$cdpo_pgrad_img'
                                                                        WHERE form_id = '$form_id'
                                                                    ";

                                                                    $sql2 = "INSERT INTO aww_log ( id, form_id, action, fill_by, user_ip, date ) VALUES(NULL, '$form_id', 'Post Graduation Submitted', 'CDPO', '$user_ip', '$date')";
                                                                    if (mysqli_query($con, $sql1) && mysqli_query($con, $sql2)) {

                                                                        echo "<script>alert('Post Graduation Details is Submitted Successfully...')</script>";
                                                                        echo "<script>window.open('aww_step2_verify.php','_self')</script>";
                                                                    } else {
                                                                        echo "<script>alert('Something went Wrong... please logout and try again')</script>";
                                                                        echo "<script>window.open('aww_step2_verify.php','_self')</script>";
                                                                    }
                                                                }
                                                                if (isset($_GET['rem_cdpo_pgrad_img'])) {
                                                                    $form_id = $_GET['rem_cdpo_pgrad_img'];

                                                                    $user_ip = $_SERVER['REMOTE_ADDR'];
                                                                    date_default_timezone_set("Asia/Calcutta");
                                                                    $date = date('Y-m-d H:i:s');
                                                                    // Remove Joining Letter from DB
                                                                    $sql = "UPDATE aww_doc_verify SET cdpo_pgrad_img='', pgrad_status='' WHERE form_id='$form_id'";

                                                                    $sql2 = "INSERT INTO aww_log ( id, form_id, action, fill_by, user_ip, date ) VALUES(NULL, '$form_id', 'Post Graduation Image Removed', 'CDPO', '$user_ip', '$date')";
                                                                    if (mysqli_query($con, $sql) && mysqli_query($con, $sql2)) {
                                                                        // Delete file from folder if it exists
                                                                        if (!empty($oldFile) && file_exists($oldFilePath)) {
                                                                            unlink($oldFilePath);
                                                                        }
                                                                        echo "<script>alert('Post Graduation Image is removed. You can reupload it now...')</script>";
                                                                        echo "<script>window.open('aww_step2_verify.php','_self')</script>";
                                                                    } else {
                                                                        echo "<script>alert('Something went Wrong...')</script>";
                                                                        echo "<script>window.open('aww_step2_verify.php','_self')</script>";
                                                                    }
                                                                }
                                                                ?>
                                                            </form>
                                                        <?php } ?>

                                                        <!-- other Education -->
                                                        <?php if (!empty($step2_other_rows)) { ?>
                                                            <?php foreach ($step2_other_rows as $other) {
                                                                $other_id = $other['id'];   // IMPORTANT

                                                                if (!empty($other['other_board']) || !empty($other['other_year']) || !empty($other['other_per']) || !empty($other['other_img'])) {
                                                            ?>

                                                                    <?php
                                                                    if ($other['qual'] == '' || $other['qual'] == 'Other') {
                                                                    ?>
                                                                        <form method="POST" class="mb-1">
                                                                            <table class="table table-bordered">
                                                                                <tr>
                                                                                    <td><?= $f++ ?></td>
                                                                                    <td><?= htmlspecialchars($other['edu']) ?><br>
                                                                                        <input type="hidden" name="other_id" value="<?= $other_id ?>">
                                                                                        <select name="qual" class="form-select form-select-sm" required>
                                                                                            <option value="" disabled <?= ($other['qual'] == '') ? 'selected' : '' ?>>Choose</option>
                                                                                            <option value="Graduation" <?= ($other['qual'] == 'Graduation') ? 'selected' : '' ?>>Graduation</option>
                                                                                            <option value="Post Graduation" <?= ($other['qual'] == 'Post Graduation') ? 'selected' : '' ?>>Post Graduation</option>
                                                                                            <option value="Other" <?= ($other['qual'] == 'Other') ? 'selected' : '' ?>>Other</option>
                                                                                        </select>

                                                                                        <button type="submit"
                                                                                            name="submit_other_qual"
                                                                                            class="btn btn-primary btn-sm mt-1">
                                                                                            Submit
                                                                                        </button>
                                                                                    </td>
                                                                                    <td><?= htmlspecialchars($other['other_board']) ?></td>
                                                                                    <td><?= htmlspecialchars($other['other_year']) ?></td>
                                                                                    <td><?= htmlspecialchars($other['other_div']) ?></td>
                                                                                    <td><?= htmlspecialchars($other['other_marks']) ?></td>
                                                                                    <td><?= htmlspecialchars($other['other_tot']) ?></td>
                                                                                    <td><?= htmlspecialchars($other['other_per']) ?>%</td>
                                                                                    <td>
                                                                                        <?php if (!empty($other['other_img'])) { ?>
                                                                                            <iframe src="../assets/aww_doc/<?= $other['other_img'] ?>" style="width:100%;height:80px"></iframe>
                                                                                            <a href="../assets/aww_doc/<?= htmlspecialchars($other['other_img']); ?>" target="_blank" class="d-block text-center small mt-1"> View Full <i class="fa fa-external-link"></i>
                                                                                            <?php } else echo "NA"; ?>
                                                                                            </a>
                                                                                    </td>
                                                                                    <td></td>
                                                                                    <td></td>
                                                                                    <td></td>
                                                                                </tr>
                                                                            </table>
                                                                        </form>
                                                                    <?php } ?>
                                                                    <?php
                                                                    if (isset($_POST['submit_other_qual']) && $_POST['other_id'] == $other_id) {

                                                                        $id   = $_POST['other_id'];
                                                                        $qual = $_POST['qual'];
                                                                        $user_ip = $_SERVER['REMOTE_ADDR'];
                                                                        date_default_timezone_set("Asia/Calcutta");
                                                                        $date = date('Y-m-d H:i:s');
                                                                        $sql1 = "
                                                                                            UPDATE aww_step2_other
                                                                                            SET qual = '$qual'
                                                                                            WHERE form_id = '$form_id' AND id = '$id'
                                                                                        ";

                                                                        $sql2 = "INSERT INTO aww_log (form_id, action, fill_by, user_ip, date) VALUES ('$form_id', 'Qualification Updated', 'CDPO', '$user_ip', '$date')";

                                                                        if (mysqli_query($con, $sql1) && mysqli_query($con, $sql2)) {
                                                                            echo "<script>alert('Qualification updated successfully');</script>";
                                                                            echo "<script>location.href='aww_step2_verify.php';</script>";
                                                                        } else {
                                                                            echo "<pre style='color:red; font-weight:bold;'>";
                                                                            echo "MySQL Error: " . mysqli_error($con);
                                                                            echo "</pre>";
                                                                        }
                                                                    }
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

                                                                                    <!-- CURRENT STATUS -->
                                                                                    <td>
                                                                                        <?= !empty($other['cdpo_status']) ? $other['cdpo_status'] : '<span class="blink">! Not Filled</span>' ?>
                                                                                    </td>



                                                                                    <input type="hidden" name="other_id" value="<?= $other_id ?>">
                                                                                    <input type="hidden" name="old_img" value="<?= $other['other_img'] ?>">
                                                                                    <!-- STATUS RADIO -->
                                                                                    <td>
                                                                                        <fieldset class="border-0">
                                                                                            <label>
                                                                                                <input type="radio" name="cdpo_status"
                                                                                                    value="पूर्णतः सही" required
                                                                                                    onchange="handleStatus(this)">
                                                                                                पूर्णतः सही <i class="fa fa-circle text-success"></i>
                                                                                            </label><br>

                                                                                            <label>
                                                                                                <input type="radio" name="cdpo_status"
                                                                                                    value="जाँच योग्य"
                                                                                                    onchange="handleStatus(this)">
                                                                                                जाँच योग्य <i class="fa fa-circle text-warning"></i>
                                                                                            </label><br>

                                                                                            <label>
                                                                                                <input type="radio" name="cdpo_status"
                                                                                                    value="सुधार योग्य"
                                                                                                    onchange="handleStatus(this)">
                                                                                                सुधार योग्य <i class="fa fa-circle text-info"></i>
                                                                                            </label><br>

                                                                                            <label>
                                                                                                <input type="radio" name="cdpo_status"
                                                                                                    value="अमान्य"
                                                                                                    onchange="handleStatus(this)">
                                                                                                अमान्य <i class="fa fa-circle text-danger"></i>
                                                                                            </label>
                                                                                        </fieldset>
                                                                                    </td>

                                                                                    <!-- REMARK -->
                                                                                    <td>
                                                                                        <textarea name="cdpo_remark" class="form-control text-remark" rows="2"><?= htmlspecialchars($other['cdpo_remark'] ?? '') ?></textarea>
                                                                                    </td>

                                                                                    <td>
                                                                                        <button type="submit" name="submit_other" class="btn btn-primary">
                                                                                            Submit
                                                                                        </button>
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
                                                                                        <textarea name="cdpo_board" class="form-control" id="cdpo_board" rows="3" required><?= htmlspecialchars(v($other['cdpo_board'], $other['other_board'])); ?></textarea>
                                                                                    </td>

                                                                                    <!-- Year -->
                                                                                    <td>
                                                                                        <input type="number" name="cdpo_year" class="form-control" required
                                                                                            min="1970" id="cdpo_year" placeholder="YYYY"
                                                                                            value="<?= htmlspecialchars(v($other['cdpo_year'], $other['other_year'])); ?>">
                                                                                    </td>

                                                                                    <!-- Division -->
                                                                                    <td>
                                                                                        <?php
                                                                                        $selected_div = v($other['cdpo_div'], $other['other_div']);
                                                                                        $divisions = ['First', 'Second', 'Third'];
                                                                                        ?>
                                                                                        <select name="cdpo_div" class="form-select" required>
                                                                                            <option value="" disabled <?= ($selected_div === '' ? 'selected' : '') ?>>Choose Division</option>
                                                                                            <?php foreach ($divisions as $div): ?>
                                                                                                <option value="<?= $div ?>" <?= ($selected_div === $div ? 'selected' : '') ?>><?= $div ?></option>
                                                                                            <?php endforeach; ?>
                                                                                        </select>
                                                                                    </td>

                                                                                    <!-- Marks -->
                                                                                    <td>
                                                                                        <input type="number" name="cdpo_marks" id="cdpo_marks_<?= $other_id ?>" class="form-control"
                                                                                            value="<?= htmlspecialchars(v($other['cdpo_marks'], $other['other_marks'])); ?>" required
                                                                                            oninput="cal_other_per(<?= $other_id ?>)">
                                                                                    </td>

                                                                                    <!-- Total -->
                                                                                    <td>
                                                                                        <input type="number" name="cdpo_tot" id="cdpo_tot_<?= $other_id ?>" class="form-control"
                                                                                            value="<?= htmlspecialchars(v($other['cdpo_tot'], $other['other_tot'])); ?>" required
                                                                                            oninput="cal_other_per(<?= $other_id ?>)">
                                                                                    </td>

                                                                                    <!-- Percentage -->
                                                                                    <td>
                                                                                        <input type="number" name="cdpo_per" id="cdpo_per_<?= $other_id ?>" class="form-control" readonly required
                                                                                            value="<?= htmlspecialchars(v($other['cdpo_per'], $other['other_per'])); ?>">
                                                                                    </td>

                                                                                    <!-- File upload / remove -->
                                                                                    <td colspan="3">
                                                                                        <?php if (empty($other['cdpo_other_img'])): ?>
                                                                                            <input type="file" accept=".jpg,.jpeg,.png,.pdf" name="cdpo_other_img" class="form-control">
                                                                                        <?php else: ?>
                                                                                            <a href="aww_step2_verify.php?rem_cdpo_other_img=<?= $other_id ?>" class="btn btn-secondary btn-sm">
                                                                                                Document already uploaded. Click here to remove
                                                                                            </a>
                                                                                        <?php endif; ?>
                                                                                    </td>
                                                                                </tr>

                                                                            </table>
                                                                        </form>
                                                                    <?php } ?>
                                                                    <?php
                                                                    if (isset($_POST['submit_other']) && $_POST['other_id'] == $other_id) {

                                                                        $id           = $_POST['other_id'];
                                                                        $cdpo_status  = $_POST['cdpo_status'] ?? '';
                                                                        $cdpo_remark  = $_POST['cdpo_remark'] ?? '';

                                                                        /* ===== ORIGINAL VALUES (fallback) ===== */
                                                                        $other_edu = $other['edu'];
                                                                        $other_board = $other['other_board'];
                                                                        $other_year  = $other['other_year'];
                                                                        $other_div   = $other['other_div'];
                                                                        $other_marks = $other['other_marks'];
                                                                        $other_tot   = $other['other_tot'];
                                                                        $other_per   = $other['other_per'];

                                                                        /* ===== DEFAULT VALUES ===== */
                                                                        $cdpo_board = $other_board;
                                                                        $cdpo_year  = $other_year;
                                                                        $cdpo_div   = $other_div;
                                                                        $cdpo_marks = $other_marks;
                                                                        $cdpo_tot   = $other_tot;
                                                                        $cdpo_per   = $other_per;

                                                                        /* ===== ONLY IF CORRECTION ===== */
                                                                        if ($cdpo_status === 'सुधार योग्य') {
                                                                            $cdpo_board = $_POST['cdpo_board'] ?? $other_board;
                                                                            $cdpo_year  = $_POST['cdpo_year'] ?? $other_year;
                                                                            $cdpo_div   = $_POST['cdpo_div'] ?? $other_div;
                                                                            $cdpo_marks = $_POST['cdpo_marks'] ?? $other_marks;
                                                                            $cdpo_tot   = $_POST['cdpo_tot'] ?? $other_tot;
                                                                            $cdpo_per   = $_POST['cdpo_per'] ?? $other_per;
                                                                        }

                                                                        /* ===== IMAGE HANDLING ===== */
                                                                        $old_img = $_POST['old_img'] ?? '';
                                                                        $cdpo_other_img = $old_img;

                                                                        if (!empty($_FILES['cdpo_other_img']['name'])) {
                                                                            $ext = strtolower(pathinfo($_FILES['cdpo_other_img']['name'], PATHINFO_EXTENSION));
                                                                            $allowed = ['jpg', 'jpeg', 'png', 'pdf'];

                                                                            if (in_array($ext, $allowed)) {
                                                                                $cdpo_other_img = rand(1000, 999999999) . '.' . $ext;
                                                                                move_uploaded_file(
                                                                                    $_FILES['cdpo_other_img']['tmp_name'],
                                                                                    "../assets/aww_doc/" . $cdpo_other_img
                                                                                );
                                                                            }
                                                                        }

                                                                        /* ===== META ===== */
                                                                        $user_ip = $_SERVER['REMOTE_ADDR'];
                                                                        date_default_timezone_set("Asia/Calcutta");
                                                                        $date = date('Y-m-d H:i:s');

                                                                        /* ===== UPDATE QUERY ===== */
                                                                        $sql1 = "
                                                                            UPDATE aww_step2_other SET
                                                                                cdpo_status    = '$cdpo_status',
                                                                                cdpo_board     = '$cdpo_board',
                                                                                cdpo_year      = '$cdpo_year',
                                                                                cdpo_div       = '$cdpo_div',
                                                                                cdpo_marks     = '$cdpo_marks',
                                                                                cdpo_tot       = '$cdpo_tot',
                                                                                cdpo_per       = '$cdpo_per',
                                                                                cdpo_remark    = '$cdpo_remark',
                                                                                cdpo_other_img = '$cdpo_other_img'
                                                                            WHERE form_id = '$form_id' AND id = '$id'
                                                                        ";

                                                                        $sql2 = "
                                                                            INSERT INTO aww_log 
                                                                            (form_id, action, fill_by, user_ip, date) 
                                                                            VALUES 
                                                                            ('$form_id', '$other_edu Submitted', 'CDPO', '$user_ip', '$date')
                                                                        ";

                                                                        if (mysqli_query($con, $sql1) && mysqli_query($con, $sql2)) {
                                                                            echo "<script>alert('$other_edu Education Details Submitted Successfully');</script>";
                                                                            echo "<script>location.href='aww_step2_verify.php';</script>";
                                                                        } else {
                                                                            echo "<script>alert('Something went Wrong... please logout and try again')</script>";
                                                                            echo "<script>window.open('aww_step2_verify.php','_self')</script>";
                                                                        }
                                                                    }

                                                                    if (isset($_GET['rem_cdpo_other_img'])) {
                                                                        $id = $_GET['rem_cdpo_other_img'];

                                                                        $other_edu = $other['edu'];
                                                                        $user_ip = $_SERVER['REMOTE_ADDR'];
                                                                        date_default_timezone_set("Asia/Calcutta");
                                                                        $date = date('Y-m-d H:i:s');
                                                                        // Remove Joining Letter from DB
                                                                        $sql = "UPDATE aww_step2_other SET cdpo_other_img='', cdpo_status='' WHERE form_id='$form_id' and id='$id'";

                                                                        $sql2 = "INSERT INTO aww_log (id, form_id, action, fill_by, user_ip, date ) VALUES(NULL, '$form_id', '$other_edu Image Removed', 'CDPO', '$user_ip', '$date')";
                                                                        if (mysqli_query($con, $sql) && mysqli_query($con, $sql2)) {


                                                                            echo "<script>alert('$other_edu Image is removed. You can reupload it now...')</script>";
                                                                            echo "<script>window.open('aww_step2_verify.php','_self')</script>";
                                                                        } else {
                                                                            echo "<script>alert('Something went Wrong...')</script>";
                                                                            echo "<script>window.open('aww_step2_verify.php','_self')</script>";
                                                                        }
                                                                    }
                                                                    ?>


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
                                    <div style="text-align:center;" class="mt-3">
                                        <a href="aww_step3_verify.php?form_id=<?php echo $form_id; ?>"
                                            id="finalSubmitBtn" class="btn btn-primary">
                                            Verify Other Doucments <i class="fa fa-external-link" aria-hidden="true"></i>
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
    ?>
</body>

</html>