<?php
require 'head.php';

if (isset($_GET['form_id'])) {
    $_SESSION['form_id'] = $_GET['form_id'];
}
$form_id = $_SESSION['form_id'];

$stat = "";
$step1_status = "";
$step1_other_empty = false;

// Check awh_step1 first (must be Step1)
$query1 = "SELECT status, perm_address FROM awh_step1 WHERE form_id='$form_id' LIMIT 1";
$result1 = mysqli_query($con, $query1) or die("MySQL Error: " . mysqli_error($con));
if ($row1 = mysqli_fetch_assoc($result1)) {
    $step1_status = $row1['status'];
    $perm_address = $row1['perm_address'];
}

// ✅ If awh_step1 is not Step1 → send to awh_step1.php
if ($step1_status == "Active" || $perm_address =="") {
    echo "<script>alert('Step 1 | Personal Details Info is Pending')</script>";
    echo "<script>window.open('awh_step1.php','_self')</script>";
    exit;
}

// Now check awh_step1_other
$query2 = "SELECT status FROM awh_step1_other WHERE form_id='$form_id' LIMIT 1";
$result2 = mysqli_query($con, $query2) or die("MySQL Error: " . mysqli_error($con));
if ($row2 = mysqli_fetch_assoc($result2)) {
    if ($row2['status'] == "") {
        $step1_other_empty = true;
    } else {
        $stat = $row2['status'];
    }
}

// ✅ If awh_step1_other exists but status is empty
if ($step1_other_empty) {
    echo "<script>alert('Step 1 | Other Personal Details Info is Pending')</script>";
    echo "<script>window.open('awh_step1_other.php','_self')</script>";
    exit;
}

// Check other tables only if step1 + step1_other are okay
$tables = ["awh_step2", "awh_step3"];
foreach ($tables as $table) {
    $query = "SELECT status FROM $table WHERE form_id='$form_id' AND status!='' LIMIT 1";
    $result = mysqli_query($con, $query) or die("MySQL Error: " . mysqli_error($con));
    if ($row = mysqli_fetch_assoc($result)) {
        $stat = $row['status'];
    }
}

switch ($stat) {
    case 'Step1_other':
        echo "<script>alert('Step 2 | Education Info is to be Submitted Next')</script>";
        echo "<script>window.open('awh_step2.php','_self')</script>";
        break;

    case 'Step2':
        echo "<script>alert('Step 3 | Document Uploading is to be Submitted Next')</script>";
        echo "<script>window.open('awh_step3.php','_self')</script>";
        break;

    case 'Step3':
        echo "<script>alert('Step 3 | Document Uploading is to be Submitted Next')</script>";
        echo "<script>window.open('awh_step3.php','_self')</script>";
        break;

    case 'Final':
        echo "<script>alert('All steps completed and form is Final Submitted')</script>";
        echo "<script>window.open('awh_preview.php','_self')</script>";
        break;

    default:
        echo "<script>alert('Something went Wrong... ')</script>";
        echo "<script>window.open('index.php','_self')</script>";
        break;
}
?>