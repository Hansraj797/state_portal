<!doctype html>
<html lang="en">
<?php require 'head.php'; ?>
<style>
    table td.tada {
        min-width: 125px;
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
                                    <h4 class="card-title mb-4">2. Fill Educational Details</h4>
                                    <a href="aww_step1.php"><i class="fa fa-arrow-circle-left" aria-hidden="true"></i>
                                        Click here for Step1 (Personal Details) [व्यक्तिगत विवरण चरण के लिए यहां क्लिक
                                        करें ]</a><br>
                                    <a href="aww_step1_other.php"><i class="fa fa-arrow-circle-left"
                                            aria-hidden="true"></i>
                                        Click here for Other Personal Details [अन्य व्यक्तिगत विवरण चरण के लिए यहां
                                        क्लिक करें]</a>
                                    <hr>
                                    <span style="color:red;">Note -> जिन कार्यकत्री ने 10th and 12th नहीं किया सिर्फ
                                        उनके
                                        लिए 5th और 8th की details भरी जानी है । </span><br>
                                    <span style="color:red;">Note -> Education Details में Extra Degree add करने के लिए
                                        Add row का Option नीचे दिया गया है कृपया Submit बटन पर क्लिक करने के बाद ही Add
                                        row पर क्लिक करे नहीं तो Submit बटन पर क्लिक करने के बाद Next Step पर क्लिक करके
                                        आगे बढ़ें । </span>
                                    <hr>
                                    <?php
                                    $form_id = $_SESSION['form_id'];

                                    $sql = "SELECT * FROM aww_step2 where form_id='$form_id'";
                                    $result = mysqli_query($con, $sql) or die("Error:databaase not conected :104");
                                    while ($row = mysqli_fetch_array($result)) {
                                    ?>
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
                                                            <td><?= $f = 1 ?>.</td>
                                                            <td>5वीं </td>
                                                            <td class="tada">
                                                                <select name="fifth_board" id="board-select"
                                                                    class="form-select" onchange="toggleOtherBoard(this)">
                                                                    <option value="" selected disabled>बोर्ड चुनें</option>

                                                                    <?php if (!empty($row['fifth_board'])): ?>
                                                                        <option
                                                                            value="<?= htmlspecialchars($row['fifth_board']); ?>"
                                                                            selected>
                                                                            <?= htmlspecialchars($row['fifth_board']); ?>
                                                                        </option>
                                                                    <?php endif; ?>

                                                                    <?php if ($row['fifth_board'] !== "CBSE"): ?>
                                                                        <option value="CBSE">CBSE</option>
                                                                    <?php endif; ?>

                                                                    <?php if ($row['fifth_board'] !== "ICSE"): ?>
                                                                        <option value="ICSE">ICSE</option>
                                                                    <?php endif; ?>

                                                                    <?php if ($row['fifth_board'] !== "UP Board"): ?>
                                                                        <option value="UP Board">UP Board</option>
                                                                    <?php endif; ?>

                                                                    <?php if ($row['fifth_board'] !== "UK Board"): ?>
                                                                        <option value="UK Board">UK Board</option>
                                                                    <?php endif; ?>

                                                                    <?php if ($row['fifth_board'] !== "Other"): ?>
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
                                                                <input type="number" name="fifth_year" class="form-control"
                                                                    min="1970" id="fifth_year_input" placeholder="YYYY"
                                                                    value="<?php echo $row['fifth_year']; ?>">
                                                            </td>
                                                            <td class="tada">
                                                                <select name="fifth_div" class="form-select">
                                                                    <option value="" selected disabled>Choose Division</option>

                                                                    <?php if (!empty($row['fifth_div'])): ?>
                                                                        <option
                                                                            value="<?= htmlspecialchars($row['fifth_div']); ?>"
                                                                            selected>
                                                                            <?= htmlspecialchars($row['fifth_div']); ?>
                                                                        </option>
                                                                    <?php endif; ?>

                                                                    <?php if ($row['fifth_div'] !== "First"): ?>
                                                                        <option value="First">First</option>
                                                                    <?php endif; ?>

                                                                    <?php if ($row['fifth_div'] !== "Second"): ?>
                                                                        <option value="Second">Second</option>
                                                                    <?php endif; ?>

                                                                    <?php if ($row['fifth_div'] !== "Third"): ?>
                                                                        <option value="Third">Third</option>
                                                                    <?php endif; ?>
                                                                </select>
                                                            </td>
                                                            <td class="tada"><input type="number" name="fifth_marks"
                                                                    id="fifth_marks" class="form-control"
                                                                    value="<?php echo $row['fifth_marks']; ?>"
                                                                    oninput="cal_fifth_per()"></td>
                                                            <td class="tada"><input type="number" name="fifth_tot"
                                                                    id="fifth_tot" value="<?php echo $row['fifth_tot']; ?>"
                                                                    class="form-control" oninput="cal_fifth_per()"></td>
                                                            <td class="tada"><input type="number" name="fifth_per"
                                                                    id="fifth_per" value="<?php echo $row['fifth_per']; ?>"
                                                                    class="form-control" readonly></td>
                                                            <td><a href="aww_step2.php?fifth=clear"
                                                                    class="btn btn-danger mb-2">डाटा मिटायें</a></td>
                                                        </tr>
                                                        <?php
                                                        if (isset($_GET['fifth'])) {
                                                            $user_ip = $_SERVER['REMOTE_ADDR'];
                                                            date_default_timezone_set("Asia/Calcutta");
                                                            $date = date('Y-m-d H:i:s');

                                                            $sqler = "update aww_step2 set fifth_board='',fifth_year='',fifth_div='',fifth_marks='',fifth_tot='',fifth_per='', updated_on= '$date' where form_id='$form_id'";
                                                            $sql2 = "INSERT INTO aww_log ( id, form_id, action, fill_by, user_ip, date ) VALUES(NULL, '$form_id', 'Fifth Entries Deleted', 'Center', '$user_ip', '$date')";

                                                            $result = (mysqli_query($con, $sqler) && mysqli_query($con, $sql2)) or die("Error:database not connected");
                                                            if ($result) {
                                                                echo "<script>alert('Row Cleared Successfully...')</script>";
                                                                echo "<script>window.open('aww_step2.php','_self')</script>";
                                                            } else {
                                                                echo "<script>alert('Something went Wrong...')</script>";
                                                                echo "<script>window.open('aww_step2.php','_self')</script>";
                                                            }
                                                        }
                                                        ?>
                                                        <tr>
                                                            <td><?= ++$f ?>.</td>
                                                            <td>8वीं </td>
                                                            <td class="tada">
                                                                <select name="eighth_board" id="board-select"
                                                                    class="form-select" onchange="toggleOtherBoard(this)">
                                                                    <option value="" selected disabled>बोर्ड चुनें</option>

                                                                    <?php if (!empty($row['eighth_board'])): ?>
                                                                        <option
                                                                            value="<?= htmlspecialchars($row['eighth_board']); ?>"
                                                                            selected>
                                                                            <?= htmlspecialchars($row['eighth_board']); ?>
                                                                        </option>
                                                                    <?php endif; ?>

                                                                    <?php if ($row['eighth_board'] !== "CBSE"): ?>
                                                                        <option value="CBSE">CBSE</option>
                                                                    <?php endif; ?>

                                                                    <?php if ($row['eighth_board'] !== "ICSE"): ?>
                                                                        <option value="ICSE">ICSE</option>
                                                                    <?php endif; ?>

                                                                    <?php if ($row['eighth_board'] !== "UP Board"): ?>
                                                                        <option value="UP Board">UP Board</option>
                                                                    <?php endif; ?>

                                                                    <?php if ($row['eighth_board'] !== "UK Board"): ?>
                                                                        <option value="UK Board">UK Board</option>
                                                                    <?php endif; ?>

                                                                    <?php if ($row['eighth_board'] !== "Other"): ?>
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
                                                                <input type="number" name="eighth_year" class="form-control"
                                                                    min="1970" id="eighth_year_input" placeholder="YYYY"
                                                                    value="<?php echo $row['eighth_year']; ?>">
                                                            </td>
                                                            <td class="tada">
                                                                <select name="eighth_div" class="form-select">
                                                                    <option value="" selected disabled>Choose Division</option>

                                                                    <?php if (!empty($row['eighth_div'])): ?>
                                                                        <option
                                                                            value="<?= htmlspecialchars($row['eighth_div']); ?>"
                                                                            selected>
                                                                            <?= htmlspecialchars($row['eighth_div']); ?>
                                                                        </option>
                                                                    <?php endif; ?>

                                                                    <?php if ($row['eighth_div'] !== "First"): ?>
                                                                        <option value="First">First</option>
                                                                    <?php endif; ?>

                                                                    <?php if ($row['eighth_div'] !== "Second"): ?>
                                                                        <option value="Second">Second</option>
                                                                    <?php endif; ?>

                                                                    <?php if ($row['eighth_div'] !== "Third"): ?>
                                                                        <option value="Third">Third</option>
                                                                    <?php endif; ?>
                                                                </select>
                                                            </td>
                                                            <td class="tada"><input type="number" name="eighth_marks"
                                                                    id="eighth_marks" class="form-control"
                                                                    value="<?php echo $row['eighth_marks']; ?>"
                                                                    oninput="cal_eighth_per()"></td>
                                                            <td class="tada"><input type="number" name="eighth_tot"
                                                                    id="eighth_tot"
                                                                    value="<?php echo $row['eighth_tot']; ?>"
                                                                    class="form-control" oninput="cal_eighth_per()"></td>
                                                            <td class="tada"><input type="number" name="eighth_per"
                                                                    id="eighth_per"
                                                                    value="<?php echo $row['eighth_per']; ?>"
                                                                    class="form-control" readonly></td>
                                                            <td><a href="aww_step2.php?eighth=clear"
                                                                    class="btn btn-danger mb-2">डाटा मिटायें</a></td>
                                                        </tr>
                                                        <?php
                                                        if (isset($_GET['eighth'])) {
                                                            $user_ip = $_SERVER['REMOTE_ADDR'];
                                                            date_default_timezone_set("Asia/Calcutta");
                                                            $date = date('Y-m-d H:i:s');

                                                            $sqler = "update aww_step2 set eighth_board='',eighth_year='',eighth_div='',eighth_marks='',eighth_tot='',eighth_per='', updated_on= '$date' where form_id='$form_id'";
                                                            $sql2 = "INSERT INTO aww_log ( id, form_id, action, fill_by, user_ip, date ) VALUES(NULL, '$form_id', 'Eighth Entries Deleted', 'Center', '$user_ip', '$date')";

                                                            $result = (mysqli_query($con, $sqler) && mysqli_query($con, $sql2)) or die("Error:database not connected");
                                                            if ($result) {
                                                                echo "<script>alert('Row Cleared Successfully...')</script>";
                                                                echo "<script>window.open('aww_step2.php','_self')</script>";
                                                            } else {
                                                                echo "<script>alert('Something went Wrong...')</script>";
                                                                echo "<script>window.open('aww_step2.php','_self')</script>";
                                                            }
                                                        }
                                                        ?>
                                                        <tr>
                                                            <td><?= ++$f ?>.</td>
                                                            <td>10वीं</td>
                                                            <td class="tada">
                                                                <select name="high_board" id="board-select"
                                                                    class="form-select" onchange="toggleOtherBoard(this)">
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
                                                                    value="<?php echo $row['high_year']; ?>">
                                                            </td>
                                                            <td class="tada">
                                                                <select name="high_div" class="form-select">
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
                                                            <td class="tada"><input type="number" name="high_marks"
                                                                    id="high_marks" class="form-control"
                                                                    value="<?php echo $row['high_marks']; ?>"
                                                                    oninput="cal_high_per()"></td>
                                                            <td class="tada"><input type="number" name="high_tot"
                                                                    id="high_tot" value="<?php echo $row['high_tot']; ?>"
                                                                    class="form-control" oninput="cal_high_per()"></td>
                                                            <td class="tada"><input type="number" name="high_per"
                                                                    id="high_per" value="<?php echo $row['high_per']; ?>"
                                                                    class="form-control" readonly></td>
                                                            <td><a href="aww_step2.php?high=clear"
                                                                    class="btn btn-danger mb-2">डाटा मिटायें</a></td>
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
                                                                echo "<script>window.open('aww_step2.php','_self')</script>";
                                                            } else {
                                                                echo "<script>alert('Something went Wrong...')</script>";
                                                                echo "<script>window.open('aww_step2.php','_self')</script>";
                                                            }
                                                        }
                                                        ?>
                                                        <tr>
                                                            <td><?= ++$f ?>.</td>
                                                            <td>12वीं</td>
                                                            <td class="tada">
                                                                <select name="int_board" id="board-select-12"
                                                                    class="form-select" onchange="toggleOtherBoard12(this)">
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
                                                                <input type="number" name="int_year" class="form-control"
                                                                    min="1970" id="int_year" placeholder="YYYY"
                                                                    value="<?php echo $row['int_year']; ?>">
                                                            </td>
                                                            <td class="tada">
                                                                <select name="int_div" class="form-select">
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
                                                                    id="int_marks" class="form-control"
                                                                    value="<?php echo $row['int_marks']; ?>"
                                                                    oninput="cal_int_per()"></td>
                                                            <td class="tada"><input type="number" name="int_tot"
                                                                    id="int_tot" class="form-control"
                                                                    value="<?php echo $row['int_tot']; ?>"
                                                                    oninput="cal_int_per()"></td>
                                                            <td class="tada"><input type="number" name="int_per"
                                                                    id="int_per" class="form-control"
                                                                    value="<?php echo $row['int_per']; ?>" readonly></td>
                                                            <td><a href="aww_step2.php?int=clear"
                                                                    class="btn btn-danger mb-2">डाटा मिटायें</a></td>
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
                                                                echo "<script>window.open('aww_step2.php','_self')</script>";
                                                            } else {
                                                                echo "<script>alert('Something went Wrong...')</script>";
                                                                echo "<script>window.open('aww_step2.php','_self')</script>";
                                                            }
                                                        }
                                                        ?>
                                                        <tr>
                                                            <td><?= ++$f ?>.</td>
                                                            <td>स्नातक</td>
                                                            <td class="tada"><input type="text" name="grad_board" id="grad_board"
                                                                    class="form-control" placeholder="विश्वविद्यालय का नाम लिखिए"
                                                                    value="<?php echo $row['grad_board']; ?>"></td>
                                                            <td class="tada">
                                                                <input type="number" name="grad_year" class="form-control"
                                                                    min="1970" id="grad_year" placeholder="YYYY"
                                                                    value="<?php echo $row['grad_year']; ?>">
                                                            </td>
                                                            <td class="tada">
                                                                <select name="grad_div" class="form-select">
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
                                                                    id="grad_marks" class="form-control"
                                                                    oninput="cal_grad_per()"
                                                                    value="<?php echo $row['grad_marks']; ?>"></td>
                                                            <td class="tada"><input type="number" name="grad_tot"
                                                                    id="grad_tot" class="form-control"
                                                                    oninput="cal_grad_per()"
                                                                    value="<?php echo $row['grad_tot']; ?>"></td>
                                                            <td class="tada"><input type="number" name="grad_per"
                                                                    id="grad_per" class="form-control"
                                                                    value="<?php echo $row['grad_per']; ?>" readonly></td>
                                                            <td><a href="aww_step2.php?grad=clear"
                                                                    class="btn btn-danger mb-2">डाटा मिटायें</a></td>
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
                                                                echo "<script>window.open('aww_step2.php','_self')</script>";
                                                            } else {
                                                                echo "<script>alert('Something went Wrong...')</script>";
                                                                echo "<script>window.open('aww_step2.php','_self')</script>";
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
                                                            <td><a href="aww_step2.php?pgrad=clear"
                                                                    class="btn btn-danger mb-2">डाटा मिटायें</a></td>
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
                                                                echo "<script>window.open('aww_step2.php','_self')</script>";
                                                            } else {
                                                                echo "<script>alert('Something went Wrong...')</script>";
                                                                echo "<script>window.open('aww_step2.php','_self')</script>";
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
                                                                <td><a href="aww_step2.php?other=<?= $rowId ?>"
                                                                        class="btn btn-danger mb-2">डिलीट</a></td>
                                                            </tr>
                                                        <?php } ?>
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
                                                                echo "<script>window.open('aww_step2.php','_self')</script>";
                                                            } else {
                                                                echo "<script>alert('Something went Wrong...')</script>";
                                                                echo "<script>window.open('aww_step2.php','_self')</script>";
                                                            }
                                                        }
                                                        ?>
                                                    </tbody>


                                                    <script>
                                                        function validateAllEducation() {

                                                            /* ===== Static qualifications ===== */
                                                            if (!validateStaticRow(["fifth_board", "fifth_year", "fifth_div", "fifth_marks", "fifth_tot"], "5वीं")) return false;
                                                            if (!validateStaticRow(["eighth_board", "eighth_year", "eighth_div", "eighth_marks", "eighth_tot"], "8वीं")) return false;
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

                                                </table>

                                                <!-- <button type="submit" name="add_row" class="btn btn-primary"> Add Row</button> -->
                                            </div>
                                            <div class="container mt-4">
                                                <!-- Centered submit button -->
                                                <div class="row">
                                                    <div class="col text-center">
                                                        <button type="submit" name="step2" class="btn btn-primary">
                                                            शिक्षा जानकारी सबमिट करें
                                                        </button>
                                                    </div>
                                                </div>

                                                <?php if (($row['status'] == 'Step2') && ($row['div_status'] == 'Done')) { ?>
                                                    <!-- Next row with left and right buttons -->
                                                    <div class="row mt-3">
                                                        <div class="col text-start">
                                                            <a href="aww_step2.php?add_row=<?php echo $form_id; ?>"
                                                                class="btn btn-primary">
                                                                Add Row
                                                            </a>
                                                        </div>
                                                        <div class="col text-end">
                                                            <a href="aww_step3.php" class="btn btn-primary">
                                                                Next Step
                                                            </a>
                                                        </div>
                                                    </div>
                                                <?php } ?>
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
                                                'fifth_year_input',
                                                'eighth_year_input',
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
                                                calculatePercentage("other_marks_" + rowId, "other_tot_" + rowId, "other_per_" + rowId, true);
                                            }
                                        </script>
                                    <?php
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