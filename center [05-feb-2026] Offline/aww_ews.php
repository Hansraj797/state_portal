<!doctype html>
<html lang="en">
<?php require 'head.php'; ?>
<style>
    table td {
        min-width: 130px;
    }

    .incomplete-field {
        background-color: #ffe6e6 !important;
        /* light red */
        border-color: #ff9999;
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
                                    <h3 class="mb-4 text-center">Fill Pending Details (आपकी डिजिटल पत्रावली में निम्न सूचनाएं अपलोड की जानी शेष हैं)</h3>
                                    <hr>
                                    <?php
                                    $x = 1;
                                    $e = 1;
                                    $a = 1;
                                    if (isset($_GET['form_id'])) {
                                        $_SESSION['form_id'] = $_GET['form_id'];
                                    }

                                    $form_id = $_SESSION['form_id'] ?? null;


                                    $sql = "SELECT * FROM aww_step3 where form_id='$form_id'";
                                    $result = mysqli_query($con, $sql) or die("Error:databaase not conected :104");
                                    while ($row3 = mysqli_fetch_array($result)) {

                                        $sql2 = "SELECT * FROM aww_step2 where form_id='$form_id'";
                                        $result2 = mysqli_query($con, $sql2) or die("Error:databaase not conected :104");
                                        while ($row = mysqli_fetch_array($result2)) {

                                            $sql12 = "SELECT * FROM aww_step1 where form_id='$form_id'";
                                            $result12 = mysqli_query($con, $sql12) or die("Error:databaase not conected :101");
                                            while ($row12 = mysqli_fetch_array($result12)) {

                                                $sql123 = "SELECT * FROM aww_step1_other where form_id='$form_id'";
                                                $result123 = mysqli_query($con, $sql123) or die("Error:databaase not conected :101");
                                                while ($row123 = mysqli_fetch_array($result123)) {
                                    ?>

                                                    <div style="border:1px solid black; padding:10px;" class="mt-3">




                                                        <h4 class="card-title mb-4 mt-3">1. Fill Educational Details</h4>
                                                        <hr>
                                                        <form method="POST" onsubmit="return validateAllEducation();">
                                                            <div class="table-responsive">
                                                                <table class="table table-striped table-bordered dt-responsive nowrap"
                                                                    style="border-collapse: collapse; border-spacing: 0; width: 100%;">
                                                                    <thead>
                                                                        <tr>
                                                                            <th>क्रमांक</th>
                                                                            <th>शिक्षा</th>
                                                                            <th style="min-width: 200px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">
                                                                                बोर्ड / विश्वविद्यालय
                                                                            </th>
                                                                            <th>उत्तीर्ण वर्ष</th>
                                                                            <th>Division</th>
                                                                            <th>प्राप्त अंक</th>
                                                                            <th>कुल अंक</th>
                                                                            <th>प्रतिशत %</th>
                                                                            <th>Action</th>
                                                                        </tr>
                                                                    </thead>
                                                                    <tbody>
                                                                        <tr>
                                                                            <td><?= $f = 1; ?>.</td>
                                                                            <td>10वीं</td>
                                                                            <td class="tada">
                                                                                <select name="high_board" id="board-select"
                                                                                    class="form-select" onchange="toggleOtherBoard(this)" required>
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

                                                                            <td class="tada">
                                                                                <input type="number" name="high_year" class="form-control"
                                                                                    min="1970" id="high_year" placeholder="YYYY"
                                                                                    value="<?php echo $row['high_year']; ?>" required>
                                                                            </td>
                                                                            <td class="tada">
                                                                                <select name="high_div" class="form-select" required>
                                                                                    <option value="" selected disabled>Choose Division</option>

                                                                                    <?php if (!empty($row['high_div'])): ?>
                                                                                        <option
                                                                                            value="<?= htmlspecialchars($row['high_div']); ?>"
                                                                                            selected>
                                                                                            <?= htmlspecialchars($row['high_div']); ?>
                                                                                        </option>
                                                                                    <?php endif; ?>

                                                                                    <?php if ($row['high_div'] !== "First"): ?>
                                                                                        <option value="First">First</option>
                                                                                    <?php endif; ?>

                                                                                    <?php if ($row['high_div'] !== "Second"): ?>
                                                                                        <option value="Second">Second</option>
                                                                                    <?php endif; ?>

                                                                                    <?php if ($row['high_div'] !== "Third"): ?>
                                                                                        <option value="Third">Third</option>
                                                                                    <?php endif; ?>
                                                                                </select>
                                                                            </td>
                                                                            <td class="tada">
                                                                                <input type="number" name="high_marks"
                                                                                    id="high_marks" class="form-control"
                                                                                    value="<?php echo $row['high_marks']; ?>"
                                                                                    oninput="cal_high_per()" required>
                                                                            </td>
                                                                            <td class="tada"><input type="number" name="high_tot"
                                                                                    id="high_tot" value="<?php echo $row['high_tot']; ?>"
                                                                                    class="form-control" required oninput="cal_high_per()"></td>
                                                                            <td class="tada"><input type="number" name="high_per"
                                                                                    id="high_per" value="<?php echo $row['high_per']; ?>"
                                                                                    class="form-control" required readonly></td>
                                                                            <td><a href="aww_ews.php?high=clear"
                                                                                    class="btn btn-danger mb-2">Clear</a></td>
                                                                        </tr>
                                                                        <?php
                                                                        if (isset($_GET['high'])) {
                                                                            $user_ip = $_SERVER['REMOTE_ADDR'];
                                                                            date_default_timezone_set("Asia/Calcutta");
                                                                            $date = date('Y-m-d H:i:s');

                                                                            $sqler = "update aww_step2 set high_board='',high_year='',high_div='',high_marks='',high_tot='',high_per='', updated_on= '$date' where form_id='$form_id'";
                                                                            $sql2 = "INSERT INTO aww_log ( id, form_id, action, fill_by, user_ip, date ) VALUES(NULL, '$form_id', 'Tenth Entries Deleted', 'Center', '$user_ip', '$date')";

                                                                            $result = (mysqli_query($con, $sqler) && mysqli_query($con, $sql2)) or die("Error:database not connected");
                                                                            if ($result) {
                                                                                echo "<script>alert('Row Cleared Successfully...')</script>";
                                                                                echo "<script>window.open('aww_ews.php','_self')</script>";
                                                                            } else {
                                                                                echo "<script>alert('Something went Wrong...')</script>";
                                                                                echo "<script>window.open('aww_ews.php','_self')</script>";
                                                                            }
                                                                        }
                                                                        ?>
                                                                        <tr>
                                                                            <td><?= ++$f ?>.</td>
                                                                            <td>12वीं</td>
                                                                            <td class="tada">
                                                                                <select name="int_board" id="board-select-12"
                                                                                    class="form-select" onchange="toggleOtherBoard12(this)" required>
                                                                                    <option value="" selected disabled>बोर्ड चुनें</option>

                                                                                    <?php if (!empty($row['int_board'])): ?>
                                                                                        <option
                                                                                            value="<?= htmlspecialchars($row['int_board']); ?>"
                                                                                            selected><?= htmlspecialchars($row['int_board']); ?>
                                                                                        </option>
                                                                                    <?php endif; ?>

                                                                                    <?php if ($row['int_board'] !== "CBSE"): ?>
                                                                                        <option value="CBSE">CBSE</option>
                                                                                    <?php endif; ?>

                                                                                    <?php if ($row['int_board'] !== "ICSE"): ?>
                                                                                        <option value="ICSE">ICSE</option>
                                                                                    <?php endif; ?>

                                                                                    <?php if ($row['int_board'] !== "UP Board"): ?>
                                                                                        <option value="UP Board">UP Board</option>
                                                                                    <?php endif; ?>

                                                                                    <?php if ($row['int_board'] !== "UK Board"): ?>
                                                                                        <option value="UK Board">UK Board</option>
                                                                                    <?php endif; ?>

                                                                                    <?php if ($row['int_board'] !== "Other"): ?>
                                                                                        <option value="Other">Other</option>
                                                                                    <?php endif; ?>
                                                                                </select>

                                                                                <div class="mt-2 other-board12-div" style="display: none;">
                                                                                    <input type="text" class="form-control"
                                                                                        name="otherIntBoard"
                                                                                        placeholder="बोर्ड का नाम लिखिए...">
                                                                                </div>
                                                                            </td>

                                                                            <script>
                                                                                function toggleOtherBoard12(selectElement) {
                                                                                    var row = selectElement.closest("td");
                                                                                    var otherBoardDiv = row.querySelector(".other-board12-div");

                                                                                    if (selectElement.value === "Other") {
                                                                                        otherBoardDiv.style.display = "block";
                                                                                    } else {
                                                                                        otherBoardDiv.style.display = "none";
                                                                                    }
                                                                                }
                                                                            </script>

                                                                            <td class="tada">
                                                                                <input type="number" name="int_year" class="form-control" required
                                                                                    min="1970" id="int_year" placeholder="YYYY"
                                                                                    value="<?php echo $row['int_year']; ?>">
                                                                            </td>
                                                                            <td class="tada">
                                                                                <select name="int_div" class="form-select" required>
                                                                                    <option value="" selected disabled>Choose Division</option>

                                                                                    <?php if (!empty($row['int_div'])): ?>
                                                                                        <option
                                                                                            value="<?= htmlspecialchars($row['int_div']); ?>"
                                                                                            selected>
                                                                                            <?= htmlspecialchars($row['int_div']); ?>
                                                                                        </option>
                                                                                    <?php endif; ?>

                                                                                    <?php if ($row['int_div'] !== "First"): ?>
                                                                                        <option value="First">First</option>
                                                                                    <?php endif; ?>

                                                                                    <?php if ($row['int_div'] !== "Second"): ?>
                                                                                        <option value="Second">Second</option>
                                                                                    <?php endif; ?>

                                                                                    <?php if ($row['int_div'] !== "Third"): ?>
                                                                                        <option value="Third">Third</option>
                                                                                    <?php endif; ?>
                                                                                </select>
                                                                            </td>
                                                                            <td class="tada"><input type="number" name="int_marks"
                                                                                    id="int_marks" class="form-control" required
                                                                                    value="<?php echo $row['int_marks']; ?>"
                                                                                    oninput="cal_int_per()"></td>
                                                                            <td class="tada"><input type="number" name="int_tot"
                                                                                    id="int_tot" class="form-control" required
                                                                                    value="<?php echo $row['int_tot']; ?>"
                                                                                    oninput="cal_int_per()"></td>
                                                                            <td class="tada"><input type="number" name="int_per"
                                                                                    id="int_per" class="form-control" required
                                                                                    value="<?php echo $row['int_per']; ?>" readonly></td>
                                                                            <td><a href="aww_ews.php?int=clear"
                                                                                    class="btn btn-danger mb-2">Clear</a></td>
                                                                        </tr>
                                                                        <?php
                                                                        if (isset($_GET['int'])) {

                                                                            $user_ip = $_SERVER['REMOTE_ADDR'];
                                                                            date_default_timezone_set("Asia/Calcutta");
                                                                            $date = date('Y-m-d H:i:s');
                                                                            $sqler = "update aww_step2 set int_board='',int_year='',int_div='',int_marks='',int_tot='',int_per='', updated_on= '$date' where form_id='$form_id'";
                                                                            $sql2 = "INSERT INTO aww_log ( id, form_id, action, fill_by, user_ip, date ) VALUES(NULL, '$form_id', 'Twelfth Entries Deleted', 'Center', '$user_ip', '$date')";

                                                                            $result = (mysqli_query($con, $sqler) && mysqli_query($con, $sql2)) or die("Error:database not connected");
                                                                            if ($result) {
                                                                                echo "<script>alert('Row Cleared Successfully...')</script>";
                                                                                echo "<script>window.open('aww_ews.php','_self')</script>";
                                                                            } else {
                                                                                echo "<script>alert('Something went Wrong...')</script>";
                                                                                echo "<script>window.open('aww_ews.php','_self')</script>";
                                                                            }
                                                                        }
                                                                        ?>
                                                                        <tr>
                                                                            <td><?= ++$f ?>.</td>
                                                                            <td>स्नातक</td>
                                                                            <td class="tada"><input type="text" name="grad_board" id="grad_board"
                                                                                    class="form-control" placeholder="विश्वविद्यालय का नाम लिखिए"
                                                                                    value="<?php echo $row['grad_board']; ?>" required></td>
                                                                            <td class="tada">
                                                                                <input type="number" name="grad_year" class="form-control" required
                                                                                    min="1970" id="grad_year" placeholder="YYYY"
                                                                                    value="<?php echo $row['grad_year']; ?>">
                                                                            </td>
                                                                            <td class="tada">
                                                                                <select name="grad_div" class="form-select" required>
                                                                                    <option value="" selected disabled>Choose Division</option>

                                                                                    <?php if (!empty($row['grad_div'])): ?>
                                                                                        <option
                                                                                            value="<?= htmlspecialchars($row['grad_div']); ?>"
                                                                                            selected>
                                                                                            <?= htmlspecialchars($row['grad_div']); ?>
                                                                                        </option>
                                                                                    <?php endif; ?>

                                                                                    <?php if ($row['grad_div'] !== "First"): ?>
                                                                                        <option value="First">First</option>
                                                                                    <?php endif; ?>

                                                                                    <?php if ($row['grad_div'] !== "Second"): ?>
                                                                                        <option value="Second">Second</option>
                                                                                    <?php endif; ?>

                                                                                    <?php if ($row['grad_div'] !== "Third"): ?>
                                                                                        <option value="Third">Third</option>
                                                                                    <?php endif; ?>
                                                                                </select>
                                                                            </td>
                                                                            <td class="tada"><input type="number" name="grad_marks"
                                                                                    id="grad_marks" class="form-control" required
                                                                                    oninput="cal_grad_per()"
                                                                                    value="<?php echo $row['grad_marks']; ?>"></td>
                                                                            <td class="tada"><input type="number" name="grad_tot"
                                                                                    id="grad_tot" class="form-control" required
                                                                                    oninput="cal_grad_per()"
                                                                                    value="<?php echo $row['grad_tot']; ?>"></td>
                                                                            <td class="tada"><input type="number" name="grad_per"
                                                                                    id="grad_per" class="form-control" required
                                                                                    value="<?php echo $row['grad_per']; ?>" readonly></td>
                                                                            <td><a href="aww_ews.php?grad=clear"
                                                                                    class="btn btn-danger mb-2">Clear</a></td>
                                                                        </tr>
                                                                        <?php
                                                                        if (isset($_GET['grad'])) {
                                                                            $user_ip = $_SERVER['REMOTE_ADDR'];
                                                                            date_default_timezone_set("Asia/Calcutta");
                                                                            $date = date('Y-m-d H:i:s');

                                                                            $sqler = "update aww_step2 set grad_board='',grad_year='',grad_div='',grad_marks='',grad_tot='',grad_per='', updated_on= '$date' where form_id='$form_id'";
                                                                            $sql2 = "INSERT INTO aww_log ( id, form_id, action, fill_by, user_ip, date ) VALUES(NULL, '$form_id', 'Graduation Entries Deleted', 'Center', '$user_ip', '$date')";

                                                                            $result = (mysqli_query($con, $sqler)  && mysqli_query($con, $sql2)) or die("Error:database not connected");
                                                                            if ($result) {
                                                                                echo "<script>alert('Row Cleared Successfully...')</script>";
                                                                                echo "<script>window.open('aww_ews.php','_self')</script>";
                                                                            } else {
                                                                                echo "<script>alert('Something went Wrong...')</script>";
                                                                                echo "<script>window.open('aww_ews.php','_self')</script>";
                                                                            }
                                                                        }
                                                                        ?>
                                                                        <tr>
                                                                            <td><?= ++$f ?>.</td>
                                                                            <td>स्नातकोत्तर</td>
                                                                            <td class="tada"><input type="text" name="pgrad_board" id="pgrad_board"
                                                                                    class="form-control" placeholder="विश्वविद्यालय का नाम लिखिए"
                                                                                    value="<?php echo $row['pgrad_board']; ?>"></td>
                                                                            <td class="tada">
                                                                                <input type="number" name="pgrad_year" class="form-control"
                                                                                    min="1970" id="pgrad_year" placeholder="YYYY"
                                                                                    value="<?php echo $row['pgrad_year']; ?>">
                                                                            </td>
                                                                            <td class="tada">
                                                                                <select name="pgrad_div" class="form-select">
                                                                                    <option value="" selected disabled>Choose Division</option>

                                                                                    <?php if (!empty($row['pgrad_div'])): ?>
                                                                                        <option
                                                                                            value="<?= htmlspecialchars($row['pgrad_div']); ?>"
                                                                                            selected>
                                                                                            <?= htmlspecialchars($row['pgrad_div']); ?>
                                                                                        </option>
                                                                                    <?php endif; ?>

                                                                                    <?php if ($row['pgrad_div'] !== "First"): ?>
                                                                                        <option value="First">First</option>
                                                                                    <?php endif; ?>

                                                                                    <?php if ($row['pgrad_div'] !== "Second"): ?>
                                                                                        <option value="Second">Second</option>
                                                                                    <?php endif; ?>

                                                                                    <?php if ($row['pgrad_div'] !== "Third"): ?>
                                                                                        <option value="Third">Third</option>
                                                                                    <?php endif; ?>
                                                                                </select>
                                                                            </td>
                                                                            <td class="tada"><input type="number" name="pgrad_marks"
                                                                                    id="pgrad_marks" class="form-control"
                                                                                    oninput="cal_pgrad_per()"
                                                                                    value="<?php echo $row['pgrad_marks']; ?>"></td>
                                                                            <td class="tada"><input type="number" name="pgrad_tot"
                                                                                    id="pgrad_tot" class="form-control"
                                                                                    oninput="cal_pgrad_per()"
                                                                                    value="<?php echo $row['pgrad_tot']; ?>"></td>
                                                                            <td class="tada"><input type="number" name="pgrad_per"
                                                                                    id="pgrad_per" class="form-control"
                                                                                    value="<?php echo $row['pgrad_per']; ?>" readonly>
                                                                                <input type="hidden" name="adhar_no" class="form-control"
                                                                                    value="<?php echo $row['adhar_no']; ?>">
                                                                                <input type="hidden" name="awc_name" class="form-control"
                                                                                    value="<?php echo $row['awc_name']; ?>">
                                                                                <input type="hidden" name="awc_code" class="form-control"
                                                                                    value="<?php echo $row['awc_code']; ?>">
                                                                            </td>
                                                                            <td><a href="aww_ews.php?pgrad=clear"
                                                                                    class="btn btn-danger mb-2">Clear</a></td>
                                                                        </tr>

                                                                        <?php
                                                                        if (isset($_GET['pgrad'])) {
                                                                            $user_ip = $_SERVER['REMOTE_ADDR'];
                                                                            date_default_timezone_set("Asia/Calcutta");
                                                                            $date = date('Y-m-d H:i:s');

                                                                            $sqler = "update aww_step2 set pgrad_board='',pgrad_year='',pgrad_div='',pgrad_marks='',pgrad_tot='',pgrad_per='', updated_on= '$date' where form_id='$form_id'";
                                                                            $sql2 = "INSERT INTO aww_log ( id, form_id, action, fill_by, user_ip, date ) VALUES(NULL, '$form_id', 'Post Graduation Entries Deleted', 'Center', '$user_ip', '$date')";

                                                                            $result = (mysqli_query($con, $sqler) && mysqli_query($con, $sql2)) or die("Error:database not connected");
                                                                            if ($result) {
                                                                                echo "<script>alert('Row Cleared Successfully...')</script>";
                                                                                echo "<script>window.open('aww_ews.php','_self')</script>";
                                                                            } else {
                                                                                echo "<script>alert('Something went Wrong...')</script>";
                                                                                echo "<script>window.open('aww_ews.php','_self')</script>";
                                                                            }
                                                                        }
                                                                        ?>
                                                                        <?php
                                                                        $sql1 = "SELECT * FROM aww_step2_other where form_id='$form_id'";
                                                                        $result1 = mysqli_query($con, $sql1) or die("Error:databaase not conected :104");
                                                                        while ($row1 = mysqli_fetch_array($result1)) {
                                                                            $rowId = $row1['id'];
                                                                        ?>
                                                                            <tr>
                                                                                <td><?= ++$f ?>.</td>

                                                                                <td>
                                                                                    <input type="text"
                                                                                        name="edu[<?= $rowId ?>]"
                                                                                        class="form-control"
                                                                                        value="<?= $row1['edu'] ?>"
                                                                                        placeholder="कोर्स का नाम">
                                                                                </td>

                                                                                <td>
                                                                                    <input type="text"
                                                                                        name="other_board[<?= $rowId ?>]"
                                                                                        class="form-control"
                                                                                        value="<?= $row1['other_board']; ?>"
                                                                                        placeholder="विश्वविद्यालय का नाम लिखिए">
                                                                                </td>

                                                                                <td>
                                                                                    <input type="number"
                                                                                        name="other_year[<?= $rowId ?>]"
                                                                                        class="form-control"
                                                                                        min="1970"
                                                                                        placeholder="YYYY"
                                                                                        value="<?= $row1['other_year']; ?>">
                                                                                </td>

                                                                                <td>
                                                                                    <select name="other_div[<?= $rowId ?>]" class="form-select">
                                                                                        <option value="" selected disabled>Choose Division</option>
                                                                                        <?php if (!empty($row1['other_div'])): ?>
                                                                                            <option
                                                                                                value="<?= htmlspecialchars($row1['other_div']); ?>"
                                                                                                selected>
                                                                                                <?= htmlspecialchars($row1['other_div']); ?>
                                                                                            </option>
                                                                                        <?php endif; ?>

                                                                                        <?php if ($row1['other_div'] !== "First"): ?>
                                                                                            <option value="First">First</option>
                                                                                        <?php endif; ?>

                                                                                        <?php if ($row1['other_div'] !== "Second"): ?>
                                                                                            <option value="Second">Second</option>
                                                                                        <?php endif; ?>

                                                                                        <?php if ($row1['other_div'] !== "Third"): ?>
                                                                                            <option value="Third">Third</option>
                                                                                        <?php endif; ?>
                                                                                    </select>
                                                                                </td>

                                                                                <td>
                                                                                    <input type="number"
                                                                                        name="other_marks[<?= $rowId ?>]"
                                                                                        id="other_marks_<?= $rowId ?>"
                                                                                        class="form-control"
                                                                                        oninput="cal_other_per(<?= $rowId ?>)"
                                                                                        value="<?= $row1['other_marks']; ?>">
                                                                                </td>

                                                                                <td>
                                                                                    <input type="number"
                                                                                        name="other_tot[<?= $rowId ?>]"
                                                                                        id="other_tot_<?= $rowId ?>"
                                                                                        class="form-control"
                                                                                        oninput="cal_other_per(<?= $rowId ?>)"
                                                                                        value="<?= $row1['other_tot']; ?>">
                                                                                </td>

                                                                                <td>
                                                                                    <input type="number"
                                                                                        name="other_per[<?= $rowId ?>]"
                                                                                        id="other_per_<?= $rowId ?>"
                                                                                        class="form-control"
                                                                                        value="<?= $row1['other_per']; ?>"
                                                                                        readonly>
                                                                                </td>
                                                                                <td><a href="aww_ews.php?other=<?= $rowId ?>"
                                                                                        class="btn btn-danger mb-2">डिलीट</a></td>
                                                                            </tr>
                                                                            <?php
                                                                            if (isset($_GET['other'])) {
                                                                                $id = $_GET['other'];
                                                                                $user_ip = $_SERVER['REMOTE_ADDR'];
                                                                                date_default_timezone_set("Asia/Calcutta");
                                                                                $date = date('Y-m-d H:i:s');
                                                                                $sql2 = "INSERT INTO aww_log ( id, form_id, action, fill_by, user_ip, date ) VALUES(NULL, '$form_id', 'Extra Row Deleted', 'Center', '$user_ip', '$date')";
                                                                                $sqler = "DELETE FROM aww_step2_other WHERE id='$id'";

                                                                                $result = (mysqli_query($con, $sql2) && mysqli_query($con, $sqler)) or die("Error:database not connected");
                                                                                if ($result) {
                                                                                    echo "<script>alert('Row Deleted Successfully...')</script>";
                                                                                    echo "<script>window.open('aww_ews.php','_self')</script>";
                                                                                } else {
                                                                                    echo "<script>alert('Something went Wrong...')</script>";
                                                                                    echo "<script>window.open('aww_ews.php','_self')</script>";
                                                                                }
                                                                            }
                                                                            ?>
                                                                        <?php } ?>
                                                                    </tbody>
                                                                    <script>
                                                                        function validateAllEducation() {

                                                                            /* ===== Static qualifications ===== */
                                                                            if (!validateStaticRow(["high_board", "high_year", "high_div", "high_marks", "high_tot"], "10वीं")) return false;
                                                                            if (!validateStaticRow(["int_board", "int_year", "int_div", "int_marks", "int_tot"], "12वीं")) return false;
                                                                            if (!validateStaticRow(["grad_board", "grad_year", "grad_div", "grad_marks", "grad_tot"], "स्नातक")) return false;
                                                                            if (!validateStaticRow(["pgrad_board", "pgrad_year", "pgrad_div", "pgrad_marks", "pgrad_tot"], "स्नातकोत्तर")) return false;

                                                                            /* ===== Dynamic Other Education rows ===== */
                                                                            const rows = document.querySelectorAll('[name^="edu["]');

                                                                            for (const el of rows) {
                                                                                const index = el.name.match(/\[(\d+)\]/)[1];

                                                                                if (!validateRowByIndex(index, "अन्य शिक्षा")) {
                                                                                    return false; // ⛔ STOP submission
                                                                                }
                                                                            }

                                                                            return true; // ✅ Allow submit only if everything is valid
                                                                        }

                                                                        /* Static row validator */
                                                                        function validateStaticRow(fields, label) {
                                                                            const values = fields.map(name => {
                                                                                const el = document.getElementsByName(name)[0];
                                                                                return el ? el.value.trim() : "";
                                                                            });

                                                                            const anyFilled = values.some(v => v !== "");
                                                                            const anyEmpty = values.some(v => v === "");

                                                                            if (anyFilled && anyEmpty) {
                                                                                alert(`यदि ${label} की किसी भी एक फील्ड में जानकारी भरी है, तो सभी फील्ड भरना अनिवार्य है।`);
                                                                                return false;
                                                                            }
                                                                            return true;
                                                                        }
                                                                    </script>
                                                                    <script>
                                                                        function validateRowByIndex(index, label) {

                                                                            const fields = [
                                                                                `edu[${index}]`,
                                                                                `other_board[${index}]`,
                                                                                `other_year[${index}]`,
                                                                                `other_div[${index}]`,
                                                                                `other_marks[${index}]`,
                                                                                `other_tot[${index}]`
                                                                            ];

                                                                            const values = fields.map(name => {
                                                                                const el = document.querySelector(`[name="${name}"]`);
                                                                                return el ? el.value.trim() : "";
                                                                            });

                                                                            const anyFilled = values.some(v => v !== "");
                                                                            const anyEmpty = values.some(v => v === "");

                                                                            if (anyFilled && anyEmpty) {
                                                                                alert(`यदि ${label} की किसी भी एक फील्ड में जानकारी भरी है, तो सभी फील्ड भरना अनिवार्य है।`);
                                                                                return false;
                                                                            }
                                                                            return true;
                                                                        }
                                                                    </script>
                                                                    <script>
                                                                        function highlightIncompleteRow(inputs) {

                                                                            const values = inputs.map(el => el.value.trim());
                                                                            const anyFilled = values.some(v => v !== "");
                                                                            const anyEmpty = values.some(v => v === "");

                                                                            inputs.forEach(el => {
                                                                                if (anyFilled && anyEmpty && el.value.trim() === "") {
                                                                                    el.classList.add("incomplete-field");
                                                                                } else {
                                                                                    el.classList.remove("incomplete-field");
                                                                                }
                                                                            });
                                                                        }
                                                                    </script>
                                                                    <script>
                                                                        function checkHighRow() {
                                                                            highlightIncompleteRow([
                                                                                document.querySelector('[name="high_board"]'),
                                                                                document.querySelector('[name="high_year"]'),
                                                                                document.querySelector('[name="high_div"]'),
                                                                                document.querySelector('[name="high_marks"]'),
                                                                                document.querySelector('[name="high_tot"]')
                                                                            ]);
                                                                        }

                                                                        document.querySelectorAll(
                                                                            '[name="high_board"], [name="high_year"], [name="high_div"], [name="high_marks"], [name="high_tot"]'
                                                                        ).forEach(el => {
                                                                            el.addEventListener("input", checkHighRow);
                                                                            el.addEventListener("change", checkHighRow);
                                                                        });
                                                                    </script>
                                                                    <script>
                                                                        function checkIntRow() {
                                                                            highlightIncompleteRow([
                                                                                document.querySelector('[name="int_board"]'),
                                                                                document.querySelector('[name="int_year"]'),
                                                                                document.querySelector('[name="int_div"]'),
                                                                                document.querySelector('[name="int_marks"]'),
                                                                                document.querySelector('[name="int_tot"]')
                                                                            ]);
                                                                        }

                                                                        document.querySelectorAll(
                                                                            '[name="int_board"],[name="int_year"],[name="int_div"],[name="int_marks"],[name="int_tot"]'
                                                                        ).forEach(el => {
                                                                            el.addEventListener("input", checkIntRow);
                                                                            el.addEventListener("change", checkIntRow);
                                                                        });
                                                                    </script>
                                                                    <script>
                                                                        function checkGradRow() {
                                                                            highlightIncompleteRow([
                                                                                document.querySelector('[name="grad_board"]'),
                                                                                document.querySelector('[name="grad_year"]'),
                                                                                document.querySelector('[name="grad_div"]'),
                                                                                document.querySelector('[name="grad_marks"]'),
                                                                                document.querySelector('[name="grad_tot"]')
                                                                            ]);
                                                                        }

                                                                        document.querySelectorAll(
                                                                            '[name="grad_board"],[name="grad_year"],[name="grad_div"],[name="grad_marks"],[name="grad_tot"]'
                                                                        ).forEach(el => {
                                                                            el.addEventListener("input", checkGradRow);
                                                                            el.addEventListener("change", checkGradRow);
                                                                        });
                                                                    </script>
                                                                    <script>
                                                                        function checkPGradRow() {
                                                                            highlightIncompleteRow([
                                                                                document.querySelector('[name="pgrad_board"]'),
                                                                                document.querySelector('[name="pgrad_year"]'),
                                                                                document.querySelector('[name="pgrad_div"]'),
                                                                                document.querySelector('[name="pgrad_marks"]'),
                                                                                document.querySelector('[name="pgrad_tot"]')
                                                                            ]);
                                                                        }

                                                                        document.querySelectorAll(
                                                                            '[name="pgrad_board"],[name="pgrad_year"],[name="pgrad_div"],[name="pgrad_marks"],[name="pgrad_tot"]'
                                                                        ).forEach(el => {
                                                                            el.addEventListener("input", checkPGradRow);
                                                                            el.addEventListener("change", checkPGradRow);
                                                                        });
                                                                    </script>

                                                                    <script>
                                                                        function checkOtherRow(index) {

                                                                            const inputs = [
                                                                                document.querySelector(`[name="edu[${index}]"]`),
                                                                                document.querySelector(`[name="other_board[${index}]"]`),
                                                                                document.querySelector(`[name="other_year[${index}]"]`),
                                                                                document.querySelector(`[name="other_div[${index}]"]`),
                                                                                document.querySelector(`[name="other_marks[${index}]"]`),
                                                                                document.querySelector(`[name="other_tot[${index}]"]`)
                                                                            ].filter(Boolean);

                                                                            highlightIncompleteRow(inputs);
                                                                        }
                                                                    </script>

                                                                </table>

                                                                <!-- <button type="submit" name="add_row" class="btn btn-primary"> Add Row</button> -->
                                                            </div>
                                                            <div class="container mt-2">
                                                                <!-- Centered submit button -->
                                                                <div class="row">
                                                                    <div class="col text-center">
                                                                        <button type="submit" name="sub_step2" class="btn btn-primary">
                                                                            शिक्षा जानकारी सबमिट करें
                                                                        </button>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <script>
                                                                document.addEventListener("DOMContentLoaded", function() {
                                                                    const form = document.querySelector("form"); // अपने फॉर्म का selector बदल सकते हैं

                                                                    form.addEventListener("submit", function(e) {
                                                                        let high = document.querySelector("[name='high_year']").value.trim(); // 10th
                                                                        let intYear = document.querySelector("[name='int_year']").value.trim(); // 12th
                                                                        let gradYear = document.querySelector("[name='grad_year']").value.trim(); // Graduation
                                                                        let pgradYear = document.querySelector("[name='pgrad_year']").value.trim(); // Post Graduation

                                                                        if (pgradYear !== "") {
                                                                            if (gradYear === "" || intYear === "" || high === "") {
                                                                                alert("अगर आपने परास्नातक (Post Graduation) भरा है तो स्नातक (Graduation), बारहवीं (12वीं) और दसवीं (10वीं) की जानकारी अनिवार्य है।");
                                                                                e.preventDefault();
                                                                                return false;
                                                                            }
                                                                        }

                                                                        if (gradYear !== "") {
                                                                            if (intYear === "" || high === "") {
                                                                                alert("अगर आपने स्नातक (Graduation) भरा है तो बारहवीं (12वीं) और दसवीं (10वीं) की जानकारी अनिवार्य है।");
                                                                                e.preventDefault();
                                                                                return false;
                                                                            }
                                                                        }

                                                                        if (intYear !== "") {
                                                                            if (high === "") {
                                                                                alert("अगर आपने बारहवीं (12वीं) भरी है तो दसवीं (10वीं) की जानकारी अनिवार्य है।");
                                                                                e.preventDefault();
                                                                                return false;
                                                                            }
                                                                        }
                                                                    });
                                                                });
                                                            </script>
                                                            <script>
                                                                document.querySelector("form").addEventListener("submit", function(e) {

                                                                    let rowValid = false;

                                                                    const rows = document.querySelectorAll("tbody tr");

                                                                    for (let tr of rows) {

                                                                        const board = tr.querySelector("select[name$='_board']");
                                                                        const year = tr.querySelector("input[name$='_year']");
                                                                        const div = tr.querySelector("select[name$='_div']");
                                                                        const marks = tr.querySelector("input[name$='_marks']");
                                                                        const tot = tr.querySelector("input[name$='_tot']");

                                                                        // skip rows without required fields
                                                                        if (!board || !year || !div || !marks || !tot) continue;

                                                                        if (
                                                                            board.value.trim() !== "" &&
                                                                            year.value.trim() !== "" &&
                                                                            div.value.trim() !== "" &&
                                                                            marks.value.trim() !== "" &&
                                                                            tot.value.trim() !== ""
                                                                        ) {
                                                                            rowValid = true;
                                                                            break; // ✅ stop after first valid row
                                                                        }
                                                                    }

                                                                    if (!rowValid) {
                                                                        e.preventDefault();
                                                                        alert("कृपया कम से कम कोई एक शिक्षा (Board, Year, Division, Marks, Total) पूरी भरें फिर सबमिट करें।");
                                                                    }
                                                                });
                                                            </script>

                                                        </form>
                                                        <script>
                                                            const today = new Date();
                                                            const currentYear = today.getFullYear();
                                                            const isAfterJulyFirst = today.getMonth() >= 6; // July = month 6 (0-indexed)
                                                            const maxYear = isAfterJulyFirst ? currentYear : currentYear - 1;

                                                            const yearFields = [
                                                                'high_year',
                                                                'int_year',
                                                                'grad_year',
                                                                'pgrad_year',
                                                                'other_year'
                                                            ];

                                                            yearFields.forEach(id => {
                                                                const input = document.getElementById(id);
                                                                if (input) {
                                                                    input.max = maxYear;
                                                                }
                                                            });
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
                                                                calculatePercentage("other_marks_" + rowId, "other_tot_" + rowId, "other_per_" + rowId, true);
                                                            }
                                                        </script>

                                                        <hr style="color: black;">

                                                        <h4 class="card-title mb-4 mt-4">2. Fill Certificates Details</h4>
                                                        <div class="table-responsive">
                                                            <table class="table table-striped table-bordered dt-responsive nowrap"
                                                                style="border-collapse: collapse; border-spacing: 0; width: 100%;">
                                                                <thead>
                                                                    <tr>
                                                                        <th>Document Name </th>
                                                                        <th>अपलोड प्रमाण पत्र/दस्तावेज </th>
                                                                        <th>Action</th>
                                                                    </tr>
                                                                </thead>
                                                                <tbody>
                                                                    <?php
                                                                    $as_on_date = '2025-12-25';
                                                                    $min_date = date('Y-m-d', strtotime('-3 years', strtotime($as_on_date)));
                                                                    ?>

                                                                    <form method="POST" enctype="multipart/form-data" action="">
                                                                        <tr>
                                                                            <td><?php echo $x++ . '.) '; ?>क्या आप EWS श्रेणी में आते हैं ? <span
                                                                                    style="color:red">*</span></td>
                                                                            <td>
                                                                                <select name="is_ews" id="is_ews" class="form-select" required>
                                                                                    <option value="" disabled <?= empty($row3['is_ews']) ? 'selected' : ''; ?>>चुनें</option>
                                                                                    <option value="Yes" <?= ($row3['is_ews'] == 'Yes') ? 'selected' : ''; ?>>हाँ</option>
                                                                                    <option value="No" <?= ($row3['is_ews'] == 'No') ? 'selected' : ''; ?>>नहीं</option>
                                                                                </select>
                                                                            </td>
                                                                            <td>
                                                                                <center>
                                                                                    <input type="submit" class="btn btn-primary"
                                                                                        value="Submit Answer" name="sub_is_ews">
                                                                                </center>
                                                                            </td>
                                                                        </tr>
                                                                    </form>

                                                                    <form method="POST" enctype="multipart/form-data" action="">
                                                                        <?php if ($row3['is_ews'] == 'Yes') { ?>
                                                                            <?php
                                                                            $today = date('Y-m-d');
                                                                            ?>
                                                                            <tr>
                                                                                <td>
                                                                                    <?php echo $x++ . '.) '; ?>EWS प्रमाण पत्र की जारी दिनांक क्या है?
                                                                                    <span style="color:red">*</span>
                                                                                </td>

                                                                                <td>
                                                                                    <input type="date"
                                                                                        name="ews_date"
                                                                                        class="form-control"
                                                                                        min="2025-04-01"
                                                                                        max="<?php echo $today; ?>"
                                                                                        required
                                                                                        value="<?php echo $row3['ews_date']; ?>">
                                                                                </td>

                                                                                <td>
                                                                                    <center>
                                                                                        <input type="submit"
                                                                                            class="btn btn-primary"
                                                                                            value="Submit EWS issue date"
                                                                                            name="sub_date_ews">
                                                                                    </center>
                                                                                </td>
                                                                            </tr>

                                                                        <?php } ?>
                                                                    </form>

                                                                    <form method="POST" enctype="multipart/form-data" action="">
                                                                        <?php if ($row12['caste_cat'] == 'OBC') { ?>
                                                                            <tr>
                                                                                <td>
                                                                                    <?php echo $x++ . '.) '; ?>OBC प्रमाण पत्र की जारी दिनांक क्या है?
                                                                                    <span style="color:red">*</span>
                                                                                </td>

                                                                                <td>
                                                                                    <input type="date"
                                                                                        name="obc_date"
                                                                                        class="form-control"
                                                                                        max="<?php echo date('Y-m-d'); ?>"
                                                                                        required
                                                                                        value="<?php echo $row3['obc_date'] ?? ''; ?>">

                                                                                </td>

                                                                                <td>
                                                                                    <center>
                                                                                        <input type="submit"
                                                                                            class="btn btn-primary"
                                                                                            value="Submit OBC issue date"
                                                                                            name="sub_date_obc">
                                                                                    </center>
                                                                                </td>
                                                                            </tr>
                                                                        <?php } ?>
                                                                    </form>

                                                                    <form method="POST" enctype="multipart/form-data" action="">
                                                                        <?php if ($row12['caste_cat'] == 'OBC') { ?>
                                                                            <tr>
                                                                                <td><?php echo $x++ . '.) '; ?>OBC प्रमाण पत्र
                                                                                    <span style="color:red">*</span>
                                                                                </td>

                                                                                <?php if ($row3['caste_img'] == '') { ?>
                                                                                    <td>
                                                                                        <input type="file" accept=".jpg,.jpeg,.png,.pdf,image/jpeg,image/png,application/pdf" name="caste" id="caste"
                                                                                            required class="form-control js-file-validate">
                                                                                        <small>Upload size up to 100KB to 1MB (File Format: jpg, png, pdf)</small>
                                                                                    </td>
                                                                                    <td>
                                                                                        <center>
                                                                                            <input type="submit" class="btn btn-warning"
                                                                                                value="Upload Document" name="sub_caste">
                                                                                        </center>
                                                                                    </td>

                                                                                <?php } else {
                                                                                    $e++; ?>
                                                                                    <td>
                                                                                        <?php
                                                                                        $caste_img = $row3['caste_img'];
                                                                                        $ext = pathinfo($caste_img, PATHINFO_EXTENSION);
                                                                                        if (in_array(strtolower($ext), ['jpg', 'jpeg', 'png'])) {
                                                                                        ?>
                                                                                            <img src="../assets/aww_doc/<?php echo $row3['caste_img']; ?>"
                                                                                                class="img-responsive img-thumbnail"
                                                                                                style="width:100px; height:100px;">
                                                                                        <?php } else if (strtolower($ext) == 'pdf') { ?>
                                                                                            <a href="../assets/aww_doc/<?php echo $caste_img; ?>"
                                                                                                target="_blank">
                                                                                                <div class="card" style="width:500px;">
                                                                                                    <iframe
                                                                                                        src="../assets/aww_doc/<?php echo $caste_img; ?>"
                                                                                                        style="width: 100%; height: 100%; border: none;"></iframe>
                                                                                                </div>
                                                                                            </a>
                                                                                        <?php } ?>
                                                                                    </td>
                                                                                    <td>
                                                                                        <span>Caste Certificate uploaded successfully <i
                                                                                                class="fa fa-check text-success"></i></span><br>
                                                                                        <a href="aww_ews.php?rem_caste=<?php echo $form_id; ?>"
                                                                                            class="btn btn-danger btn-sm">
                                                                                            <small>Click here to remove this document</small>
                                                                                        </a>
                                                                                    </td>
                                                                                <?php } ?>
                                                                            </tr>
                                                                        <?php } ?>
                                                                    </form>
                                                                    <script>
                                                                        appoint_let_val = () => {
                                                                            const fi = document.getElementById('appoint_let');
                                                                            // Check if any file is selected.
                                                                            if (fi.files.length > 0) {
                                                                                for (const i = 0; i <= fi.files.length - 1; i++) {

                                                                                    const fsize = fi.files.item(i).size;
                                                                                    const file = Math.round((fsize / 1024));
                                                                                    // The size of the file.
                                                                                    if (file >= 1024) {
                                                                                        alert(
                                                                                            "File too Big, please select a file less than 1MB");
                                                                                        window.location.replace("aww_ews.php");
                                                                                    } else if (file < 100) {
                                                                                        alert(
                                                                                            "File too small, please select a file greater than 100 kb");
                                                                                        window.location.replace("aww_ews.php");
                                                                                    } else {
                                                                                        document.getElementById('size').innerHTML = '<b>' +
                                                                                            file + '</b> KB';
                                                                                    }
                                                                                }
                                                                            }
                                                                        }
                                                                    </script>
                                                                    <?php
                                                                    if (isset($_POST['sub_caste'])) {

                                                                        $user_ip = $_SERVER['REMOTE_ADDR'];
                                                                        date_default_timezone_set("Asia/Calcutta");
                                                                        $date = date('Y-m-d H:i:s');

                                                                        $originalName = $_FILES["caste"]["name"];
                                                                        $ext = pathinfo($originalName, PATHINFO_EXTENSION); // safer than explode
                                                                        $caste = rand(1000, 99999999999) . '.' . strtolower($ext);
                                                                        move_uploaded_file($_FILES["caste"]["tmp_name"], "../assets/aww_doc/" . $caste);


                                                                        $sql1 = "update aww_step3 set caste_img='$caste', status='Step3' where form_id='$form_id'";
                                                                        $sql2 = "INSERT INTO aww_log ( id, form_id, action, fill_by, user_ip, date ) VALUES(NULL, '$form_id', 'Caste Image Submit', 'Center', '$user_ip', '$date')";

                                                                        if (mysqli_query($con, $sql1) && mysqli_query($con, $sql2)) {
                                                                            echo "<script>alert('Your! Caste Certificate is Uploaded Successfully...')</script>";
                                                                            echo "<script>window.open('aww_ews.php','_self')</script>";
                                                                        } else {
                                                                            echo "<script>alert('Something went Wrong... please logout and try again')</script>";
                                                                            echo "<script>window.open('aww_ews.php','_self')</script>";
                                                                        }
                                                                    }
                                                                    if (isset($_GET['rem_caste'])) {
                                                                        $form_id = $_GET['rem_caste'];

                                                                        // Fetch old Caste Certificate file
                                                                        $queryOldCaste = "SELECT caste_img FROM aww_step3 WHERE form_id='$form_id'";
                                                                        $resultOldCaste = mysqli_query($con, $queryOldCaste);

                                                                        if ($resultOldCaste && mysqli_num_rows($resultOldCaste) > 0) {
                                                                            $rowOldCaste = mysqli_fetch_assoc($resultOldCaste);
                                                                            $oldFile = $rowOldCaste['caste_img'];
                                                                            $oldFilePath = "../assets/aww_doc/" . $oldFile;
                                                                        }
                                                                        $user_ip = $_SERVER['REMOTE_ADDR'];
                                                                        date_default_timezone_set("Asia/Calcutta");
                                                                        $date = date('Y-m-d H:i:s');
                                                                        // Remove Caste Certificate from DB
                                                                        $sql = "UPDATE aww_step3 SET caste_img='' WHERE form_id='$form_id'";
                                                                        $sql2 = "INSERT INTO aww_log ( id, form_id, action, fill_by, user_ip, date ) VALUES(NULL, '$form_id', 'Caste Image Removed', 'Center', '$user_ip', '$date')";
                                                                        if (mysqli_query($con, $sql) && mysqli_query($con, $sql2)) {
                                                                            // Delete file from folder if it exists
                                                                            if (!empty($oldFile) && file_exists($oldFilePath)) {
                                                                                unlink($oldFilePath);
                                                                            }
                                                                            echo "<script>alert('Your Caste Certificate is removed. You can reupload it now...')</script>";
                                                                            echo "<script>window.open('aww_ews.php','_self')</script>";
                                                                        } else {
                                                                            echo "<script>alert('Something went Wrong...')</script>";
                                                                            echo "<script>window.open('aww_ews.php','_self')</script>";
                                                                        }
                                                                    }
                                                                    ?>


                                                                    <form method="POST" enctype="multipart/form-data" action="">
                                                                        <?php if ($row3['is_ews'] == 'Yes') { ?>
                                                                            <tr <?php if ($row3['ews_img'] != '') { ?>
                                                                                class="success" <?php } ?>>
                                                                                <td><?php echo $x++ . '.) '; ?>EWS प्रमाण पत्र <span
                                                                                        style="color:red">*</span></td>

                                                                                <?php if ($row3['ews_img'] == '') { ?>
                                                                                    <td>
                                                                                        <input type="file" accept=".jpg,.jpeg,.png,.pdf,image/jpeg,image/png,application/pdf" name="ews" id="ews"
                                                                                            required class="form-control js-file-validate">
                                                                                        <small>Upload size up to 100KB to 1MB (File Format: jpg, png, pdf)</small>
                                                                                    </td>
                                                                                    <td>
                                                                                        <center>
                                                                                            <input type="submit" class="btn btn-warning"
                                                                                                value="Upload Document" name="sub_ews">
                                                                                        </center>
                                                                                    </td>

                                                                                <?php } else {
                                                                                    $e++; ?>
                                                                                    <td>
                                                                                        <?php
                                                                                        $ews_img = $row3['ews_img'];
                                                                                        $ext = pathinfo($ews_img, PATHINFO_EXTENSION);
                                                                                        if (in_array(strtolower($ext), ['jpg', 'jpeg', 'png'])) {
                                                                                        ?>
                                                                                            <img src="../assets/aww_doc/<?php echo $row3['ews_img']; ?>"
                                                                                                class="img-responsive img-thumbnail"
                                                                                                style="width:100px; height:100px;">
                                                                                        <?php } else if (strtolower($ext) == 'pdf') { ?>
                                                                                            <a href="../assets/aww_doc/<?php echo $ews_img; ?>"
                                                                                                target="_blank">
                                                                                                <div class="card" style="width:500px;">
                                                                                                    <iframe
                                                                                                        src="../assets/aww_doc/<?php echo $ews_img; ?>"
                                                                                                        style="width: 100%; height: 100%; border: none;"></iframe>
                                                                                                </div>
                                                                                            </a>
                                                                                        <?php } ?>
                                                                                    </td>
                                                                                    <td>
                                                                                        <span>EWS Certificate image uploaded successfully <i
                                                                                                class="fa fa-check text-success"></i></span><br>
                                                                                        <a href="aww_ews.php?rem_ews=<?php echo $form_id; ?>"
                                                                                            class="btn btn-danger btn-sm">
                                                                                            <small>Click here to remove this document</small>
                                                                                        </a>
                                                                                    </td>
                                                                                <?php } ?>
                                                                            </tr>
                                                                        <?php } ?>
                                                                    </form>
                                                                    <script>
                                                                        ews_val = () => {
                                                                            const fi = document.getElementById('ews');
                                                                            // Check if any file is selected.
                                                                            if (fi.files.length > 0) {
                                                                                for (const i = 0; i <= fi.files.length - 1; i++) {

                                                                                    const fsize = fi.files.item(i).size;
                                                                                    const file = Math.round((fsize / 1024));
                                                                                    // The size of the file.
                                                                                    if (file >= 1024) {
                                                                                        alert(
                                                                                            "File too Big, please select a file less than 1MB");
                                                                                        window.location.replace("aww_ews.php");
                                                                                    } else if (file < 100) {
                                                                                        alert(
                                                                                            "File too small, please select a file greater than 100 kb");
                                                                                        window.location.replace("aww_ews.php");
                                                                                    } else {
                                                                                        document.getElementById('size').innerHTML = '<b>' +
                                                                                            file + '</b> KB';
                                                                                    }
                                                                                }
                                                                            }
                                                                        }
                                                                    </script>
                                                                    <?php
                                                                    if (isset($_POST['sub_date_obc'])) {

                                                                        $issue_raw = $_POST['obc_date'];

                                                                        if (empty($issue_raw)) {
                                                                            echo "<script>alert('कृपया OBC प्रमाण पत्र की जारी दिनांक दर्ज करें');</script>";
                                                                            exit;
                                                                        }

                                                                        $issue_date  = new DateTime($issue_raw);
                                                                        $expiry_date = (clone $issue_date)->modify('+3 years');
                                                                        $cutoff_date = new DateTime('2025-12-25');

                                                                        // ❌ Reject expiry <= 25-12-2025
                                                                        if ($expiry_date <= $cutoff_date) {
                                                                            echo "<script>
            alert('OBC प्रमाण पत्र वैध नहीं है (3 वर्ष की वैधता समाप्त हो चुकी है, OBC प्रमाण पत्र 25-12-2025 के बाद तक वैध होना चाहिए)');
        </script>";
                                                                            exit;
                                                                        }

                                                                        $user_ip = $_SERVER['REMOTE_ADDR'];
                                                                        date_default_timezone_set("Asia/Calcutta");
                                                                        $date = date('Y-m-d H:i:s');


                                                                        $sql1 = "update aww_step3 set obc_date='$issue_raw' where form_id='$form_id'";
                                                                        $sql2 = "INSERT INTO aww_log ( id, form_id, action, fill_by, user_ip, date ) VALUES(NULL, '$form_id', 'OBC Date = $issue_raw', 'Center', '$user_ip', '$date')";

                                                                        if (mysqli_query($con, $sql1) && mysqli_query($con, $sql2)) {
                                                                            echo "<script>alert('OBC Certificate Issue Date Submitted Successfully')</script>";
                                                                            echo "<script>window.open('aww_ews.php','_self')</script>";
                                                                        } else {
                                                                            echo "<script>alert('Something went Wrong... please logout and try again')</script>";
                                                                            echo "<script>window.open('aww_ews.php','_self')</script>";
                                                                        }
                                                                    }

                                                                    if (isset($_POST['sub_date_ews'])) {

                                                                        $user_ip = $_SERVER['REMOTE_ADDR'];
                                                                        date_default_timezone_set("Asia/Calcutta");
                                                                        $date = date('Y-m-d H:i:s');

                                                                        $ews_date = $_POST['ews_date'];

                                                                        $sql1 = "update aww_step3 set ews_date='$ews_date' where form_id='$form_id'";
                                                                        $sql2 = "INSERT INTO aww_log ( id, form_id, action, fill_by, user_ip, date ) VALUES(NULL, '$form_id', 'EWS Date = $ews_date', 'Center', '$user_ip', '$date')";

                                                                        if (mysqli_query($con, $sql1) && mysqli_query($con, $sql2)) {
                                                                            echo "<script>alert('EWS Certificate Issue Date Submitted Successfully')</script>";
                                                                            echo "<script>window.open('aww_ews.php','_self')</script>";
                                                                        } else {
                                                                            echo "<script>alert('Something went Wrong... please logout and try again')</script>";
                                                                            echo "<script>window.open('aww_ews.php','_self')</script>";
                                                                        }
                                                                    }

                                                                    if (isset($_POST['sub_is_ews'])) {

                                                                        $user_ip = $_SERVER['REMOTE_ADDR'];
                                                                        date_default_timezone_set("Asia/Calcutta");
                                                                        $date = date('Y-m-d H:i:s');

                                                                        $is_ews = $_POST['is_ews'];

                                                                        $sql1 = "update aww_step3 set is_ews='$is_ews' where form_id='$form_id'";
                                                                        $sql2 = "INSERT INTO aww_log ( id, form_id, action, fill_by, user_ip, date ) VALUES(NULL, '$form_id', 'Is EWS = $is_ews', 'Center', '$user_ip', '$date')";

                                                                        if (mysqli_query($con, $sql1) && mysqli_query($con, $sql2)) {

                                                                            if ($is_ews == 'Yes') {
                                                                                echo "<script>alert('आपका उत्तर सफलतापूर्वक सबमिट हो गया है... अब आप अपना EWS प्रमाणपत्र अपलोड कर सकते हैं।')</script>";
                                                                            } else {
                                                                                echo "<script>alert('आपका उत्तर सफलतापूर्वक सबमिट हो गया है।')</script>";
                                                                            }
                                                                            echo "<script>window.open('aww_ews.php','_self')</script>";
                                                                        } else {
                                                                            echo "<script>alert('Something went Wrong... please logout and try again')</script>";
                                                                            echo "<script>window.open('aww_ews.php','_self')</script>";
                                                                        }
                                                                    }

                                                                    if (isset($_POST['sub_ews'])) {

                                                                        $user_ip = $_SERVER['REMOTE_ADDR'];
                                                                        date_default_timezone_set("Asia/Calcutta");
                                                                        $date = date('Y-m-d H:i:s');

                                                                        $originalName = $_FILES["ews"]["name"];
                                                                        $ext = pathinfo($originalName, PATHINFO_EXTENSION); // safer than explode
                                                                        $ews = rand(1000, 99999999999) . '.' . strtolower($ext);
                                                                        move_uploaded_file($_FILES["ews"]["tmp_name"], "../assets/aww_doc/" . $ews);


                                                                        $sql1 = "update aww_step3 set ews_img='$ews' where form_id='$form_id'";
                                                                        $sql2 = "INSERT INTO aww_log ( id, form_id, action, fill_by, user_ip, date ) VALUES(NULL, '$form_id', 'EWS Image Submit', 'Center', '$user_ip', '$date')";

                                                                        if (mysqli_query($con, $sql1) && mysqli_query($con, $sql2)) {
                                                                            echo "<script>alert('Your! EWS Certificate is Uploaded Successfully...')</script>";
                                                                            echo "<script>window.open('aww_ews.php','_self')</script>";
                                                                        } else {
                                                                            echo "<script>alert('Something went Wrong... please logout and try again')</script>";
                                                                            echo "<script>window.open('aww_ews.php','_self')</script>";
                                                                        }
                                                                    }
                                                                    if (isset($_GET['rem_ews'])) {
                                                                        $form_id = $_GET['rem_ews'];

                                                                        // Fetch old EWS certificate file
                                                                        $queryOldEws = "SELECT ews_img FROM aww_step3 WHERE form_id='$form_id'";
                                                                        $resultOldEws = mysqli_query($con, $queryOldEws);

                                                                        if ($resultOldEws && mysqli_num_rows($resultOldEws) > 0) {
                                                                            $rowOldEws = mysqli_fetch_assoc($resultOldEws);
                                                                            $oldFile = $rowOldEws['ews_img'];
                                                                            $oldFilePath = "../assets/aww_doc/" . $oldFile;
                                                                        }
                                                                        $user_ip = $_SERVER['REMOTE_ADDR'];
                                                                        date_default_timezone_set("Asia/Calcutta");
                                                                        $date = date('Y-m-d H:i:s');

                                                                        // Remove EWS certificate from DB
                                                                        $sql = "UPDATE aww_step3 SET ews_img='' WHERE form_id='$form_id'";
                                                                        $sql2 = "INSERT INTO aww_log ( id, form_id, action, fill_by, user_ip, date ) VALUES(NULL, '$form_id', 'EWS Image Removed', 'Center', '$user_ip', '$date')";
                                                                        if (mysqli_query($con, $sql)) {
                                                                            // Delete file from folder if it exists
                                                                            if (!empty($oldFile) && file_exists($oldFilePath)) {
                                                                                unlink($oldFilePath);
                                                                            }
                                                                            echo "<script>alert('Your EWS Certificate is removed. You can reupload it now...')</script>";
                                                                            echo "<script>window.open('aww_ews.php','_self')</script>";
                                                                        } else {
                                                                            echo "<script>alert('Something went Wrong...')</script>";
                                                                            echo "<script>window.open('aww_ews.php','_self')</script>";
                                                                        }
                                                                    }
                                                                    ?>
                                                                    <script>
                                                                        document.addEventListener('change', function(e) {
                                                                            if (!e.target.classList.contains('js-file-validate')) return;

                                                                            const input = e.target;
                                                                            if (!input.files || input.files.length === 0) return;

                                                                            const fileSizeKB = Math.round(input.files[0].size / 1024);

                                                                            const minSize = parseInt(input.dataset.min || 100, 10);
                                                                            const maxSize = parseInt(input.dataset.max || 1024, 10);

                                                                            if (fileSizeKB > maxSize) {
                                                                                alert(`फ़ाइल बहुत बड़ी है। अधिकतम आकार ${maxSize} KB होना चाहिए।`);
                                                                                input.value = '';
                                                                                return;
                                                                            }

                                                                            if (fileSizeKB < minSize) {
                                                                                alert(`फ़ाइल बहुत छोटी है। न्यूनतम आकार ${minSize} KB होना चाहिए।`);
                                                                                input.value = '';
                                                                                return;
                                                                            }
                                                                        });
                                                                    </script>
                                                                </tbody>
                                                            </table>
                                                        </div>


                                                        <hr style="color: black;">

                                                        <h4 class="card-title mt-4">3. Fill Ghoshna Letter</h4>
                                                        <p style="color:red;" class="mt-2 mb-4">
                                                            घोषणा पत्र के प्रारूप को डाउनलोड कर घोषणा पत्र में दिए गए रिक्त स्थान को भरकर एवं अभ्यर्थी द्वारा हस्ताक्षर कर पुनः अपलोड किया जाना है।
                                                            <a href="download_ghoshna.php"
                                                                style="font-weight:bold;">
                                                                घोषणा पत्र डाउनलोड करने के लिए यहां क्लिक करें <i class="fa fa-download" aria-hidden="true"></i>
                                                            </a>

                                                        </p>
                                                        <div class="table-responsive">
                                                            <table class="table table-striped table-bordered dt-responsive nowrap"
                                                                style="border-collapse: collapse; border-spacing: 0; width: 100%;">
                                                                <thead>
                                                                    <tr>
                                                                        <th>Document Name </th>
                                                                        <th>अपलोड प्रमाण पत्र/दस्तावेज </th>
                                                                        <th>Action</th>
                                                                    </tr>
                                                                </thead>
                                                                <tbody>
                                                                    <form method="POST" enctype="multipart/form-data" action="">
                                                                        <tr>
                                                                            <td><?php echo $a++ . '.) '; ?>घोषणा पत्र <span
                                                                                    style="color:red">*</span></td>

                                                                            <?php if ($row3['ghoshna_img'] == '') { ?>
                                                                                <td>
                                                                                    <input type="file" accept=".jpg,.jpeg,.png,.pdf,image/jpeg,image/png,application/pdf" name="ghoshna" id="ghoshna"
                                                                                        required class="form-control js-file-validate">
                                                                                    <small>Upload size up to 100KB to 1MB (File Format: jpg, png, pdf)</small>
                                                                                </td>
                                                                                <td>
                                                                                    <center>
                                                                                        <input type="submit" class="btn btn-warning"
                                                                                            value="Upload Document" name="sub_ghoshna">
                                                                                    </center>
                                                                                </td>

                                                                            <?php } else {
                                                                                $e++; ?>
                                                                                <td>
                                                                                    <?php
                                                                                    $ghoshna_img = $row3['ghoshna_img'];
                                                                                    $ext = pathinfo($ghoshna_img, PATHINFO_EXTENSION);
                                                                                    if (in_array(strtolower($ext), ['jpg', 'jpeg', 'png'])) {
                                                                                    ?>
                                                                                        <img src="../assets/aww_doc/<?php echo $row3['ghoshna_img']; ?>"
                                                                                            class="img-responsive img-thumbnail"
                                                                                            style="width:100px; height:100px;">
                                                                                    <?php } else if (strtolower($ext) == 'pdf') { ?>
                                                                                        <a href="../assets/aww_doc/<?php echo $ghoshna_img; ?>"
                                                                                            target="_blank">
                                                                                            <div class="card" style="width:500px;">
                                                                                                <iframe
                                                                                                    src="../assets/aww_doc/<?php echo $ghoshna_img; ?>"
                                                                                                    style="width: 100%; height: 100%; border: none;"></iframe>
                                                                                            </div>
                                                                                        </a>
                                                                                    <?php } ?>
                                                                                </td>
                                                                                <td>
                                                                                    <span>Ghoshna Letter image uploaded successfully <i
                                                                                            class="fa fa-check text-success"></i></span><br>
                                                                                    <a href="aww_ews.php?rem_ghoshna=<?php echo $form_id; ?>"
                                                                                        class="btn btn-danger btn-sm">
                                                                                        <small>Click here to remove this document</small>
                                                                                    </a>
                                                                                </td>
                                                                            <?php } ?>
                                                                        </tr>

                                                                    </form>
                                                                    <script>
                                                                        ghoshna_val = () => {
                                                                            const fi = document.getElementById('ghoshna');
                                                                            // Check if any file is selected.
                                                                            if (fi.files.length > 0) {
                                                                                for (const i = 0; i <= fi.files.length - 1; i++) {

                                                                                    const fsize = fi.files.item(i).size;
                                                                                    const file = Math.round((fsize / 1024));
                                                                                    // The size of the file.
                                                                                    if (file >= 1024) {
                                                                                        alert(
                                                                                            "File too Big, please select a file less than 1MB");
                                                                                        window.location.replace("aww_ews.php");
                                                                                    } else if (file < 100) {
                                                                                        alert(
                                                                                            "File too small, please select a file greater than 100 kb");
                                                                                        window.location.replace("aww_ews.php");
                                                                                    } else {
                                                                                        document.getElementById('size').innerHTML = '<b>' +
                                                                                            file + '</b> KB';
                                                                                    }
                                                                                }
                                                                            }
                                                                        }
                                                                    </script>
                                                                    <?php

                                                                    if (isset($_POST['sub_ghoshna'])) {

                                                                        $user_ip = $_SERVER['REMOTE_ADDR'];
                                                                        date_default_timezone_set("Asia/Calcutta");
                                                                        $date = date('Y-m-d H:i:s');

                                                                        $originalName = $_FILES["ghoshna"]["name"];
                                                                        $ext = pathinfo($originalName, PATHINFO_EXTENSION); // safer than explode
                                                                        $ghoshna = rand(1000, 99999999999) . '.' . strtolower($ext);
                                                                        move_uploaded_file($_FILES["ghoshna"]["tmp_name"], "../assets/aww_doc/" . $ghoshna);


                                                                        $sql1 = "update aww_step3 set ghoshna_img='$ghoshna' where form_id='$form_id'";
                                                                        $sql2 = "INSERT INTO aww_log ( id, form_id, action, fill_by, user_ip, date ) VALUES(NULL, '$form_id', 'Ghoshna Image Submit', 'Center', '$user_ip', '$date')";

                                                                        if (mysqli_query($con, $sql1) && mysqli_query($con, $sql2)) {
                                                                            echo "<script>alert('Your! Ghoshna Letter is Uploaded Successfully...')</script>";
                                                                            echo "<script>window.open('aww_ews.php','_self')</script>";
                                                                        } else {
                                                                            echo "<script>alert('Something went Wrong... please logout and try again')</script>";
                                                                            echo "<script>window.open('aww_ews.php','_self')</script>";
                                                                        }
                                                                    }

                                                                    if (isset($_GET['rem_ghoshna'])) {
                                                                        $form_id = $_GET['rem_ghoshna'];

                                                                        // Fetch old ghoshna certificate file
                                                                        $queryOldghoshna = "SELECT ghoshna_img FROM aww_step3 WHERE form_id='$form_id'";
                                                                        $resultOldghoshna = mysqli_query($con, $queryOldghoshna);

                                                                        if ($resultOldghoshna && mysqli_num_rows($resultOldghoshna) > 0) {
                                                                            $rowOldghoshna = mysqli_fetch_assoc($resultOldghoshna);
                                                                            $oldFile = $rowOldghoshna['ghoshna_img'];
                                                                            $oldFilePath = "../assets/aww_doc/" . $oldFile;
                                                                        }
                                                                        $user_ip = $_SERVER['REMOTE_ADDR'];
                                                                        date_default_timezone_set("Asia/Calcutta");
                                                                        $date = date('Y-m-d H:i:s');

                                                                        // Remove ghoshna certificate from DB
                                                                        $sql = "UPDATE aww_step3 SET ghoshna_img='' WHERE form_id='$form_id'";
                                                                        $sql2 = "INSERT INTO aww_log ( id, form_id, action, fill_by, user_ip, date ) VALUES(NULL, '$form_id', 'Ghoshna Image Removed', 'Center', '$user_ip', '$date')";
                                                                        if (mysqli_query($con, $sql)) {
                                                                            // Delete file from folder if it exists
                                                                            if (!empty($oldFile) && file_exists($oldFilePath)) {
                                                                                unlink($oldFilePath);
                                                                            }
                                                                            echo "<script>alert('Your Ghoshna Letter is removed. You can reupload it now...')</script>";
                                                                            echo "<script>window.open('aww_ews.php','_self')</script>";
                                                                        } else {
                                                                            echo "<script>alert('Something went Wrong...')</script>";
                                                                            echo "<script>window.open('aww_ews.php','_self')</script>";
                                                                        }
                                                                    }
                                                                    ?>
                                                                </tbody>
                                                            </table>
                                                        </div>
                                                    </div>

                                                    <div class="d-flex justify-content-between mt-2">
                                                        <a href="aww_step3.php" class="btn btn-primary">
                                                            <i class="fa fa-arrow-left" aria-hidden="true"></i> Edit Form
                                                        </a>
                                                        <?php
                                                        function isValidDateField($date)
                                                        {
                                                            return (
                                                                isset($date) &&
                                                                $date !== null &&
                                                                trim($date) !== '' &&
                                                                $date !== '0000-00-00'
                                                            );
                                                        }

                                                        if (
                                                            $row['div_status'] != '' &&

                                                            // EWS choice must exist
                                                            $row3['is_ews'] != '' &&

                                                            // If EWS = YES → date + image required
                                                            (
                                                                $row3['is_ews'] != 'Yes' ||
                                                                (
                                                                    isValidDateField($row3['ews_date']) &&
                                                                    $row3['ews_img'] != ''
                                                                )
                                                            ) &&

                                                            // Ghoshna image required always
                                                            $row3['ghoshna_img'] != '' &&

                                                            // OBC rule
                                                            (
                                                                $row12['caste_cat'] != 'OBC' ||
                                                                (
                                                                    isValidDateField($row3['obc_date']) &&
                                                                    $row3['caste_img'] != ''
                                                                )
                                                            )

                                                        ) {
                                                        ?>
                                                            <a href="aww_preview_final.php" class="btn btn-primary">
                                                                <i class="fa fa-arrow-circle-right"></i>
                                                                पूर्ण फॉर्म देखने के लिए यहां क्लिक करें
                                                            </a>

                                                        <?php } ?>
                                                    </div>
                                    <?php
                                                }
                                            }
                                        }
                                    }
                                    ?>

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

    <?php


    if (isset($_POST['sub_step2'])) {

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
        // EDUCATION DETAILS
        // =========================

        // High School
        $high_board = esc($_POST['high_board'], $con);
        if ($high_board === 'Other') $high_board = esc($_POST['otherBoard'], $con);
        $high_year  = esc($_POST['high_year'], $con);
        $high_div   = esc($_POST['high_div'], $con);
        $high_marks = esc($_POST['high_marks'], $con);
        $high_tot   = esc($_POST['high_tot'], $con);
        $high_per   = calcPercentage($high_marks, $high_tot);

        // Intermediate
        $int_board = esc($_POST['int_board'], $con);
        if ($int_board === 'Other') $int_board = esc($_POST['otherIntBoard'], $con);
        $int_year  = esc($_POST['int_year'], $con);
        $int_div   = esc($_POST['int_div'], $con);
        $int_marks = esc($_POST['int_marks'], $con);
        $int_tot   = esc($_POST['int_tot'], $con);
        $int_per   = calcPercentage($int_marks, $int_tot);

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
            ($int_marks  !== '' && $int_marks  > $int_tot) ||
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
        // UPDATE OTHER QUALIFICATIONS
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
            title: 'Education Details Submitted Successfully',
            icon: 'success',
            timer: 3000
        }).then(() => { window.open('aww_ews.php', '_self'); });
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