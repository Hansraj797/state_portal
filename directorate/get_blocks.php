<?php
include 'head.php'; // Include your database connection file

if (isset($_POST['district'])) {
    $district = $_POST['district'];
    $sql = mysqli_query($con, "SELECT * FROM block WHERE district = '$district'");
    $options = "<option selected disabled>Choose Block Name</option>";
    while ($row = mysqli_fetch_array($sql)) {
        $options .= "<option value='".$row['project_name']."'>".$row['project_name']."</option>";
    }
    echo $options;
}
?>
