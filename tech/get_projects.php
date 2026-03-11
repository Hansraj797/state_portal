<?php
require 'head.php';

if (isset($_POST['fc_district'])) {
    $district = mysqli_real_escape_string($con, $_POST['fc_district']);
    $sql = mysqli_query($con, "SELECT DISTINCT project_code FROM cdpo_login WHERE district_new='$district'");

    echo "<option selected disabled>Filter Project</option>";
    echo "<option value='All'>All Project</option>";

    while ($row = mysqli_fetch_array($sql)) {
        echo "<option value='" . $row['project_code'] . "'>" . $row['project_code'] . "</option>";
    }
}
?>
