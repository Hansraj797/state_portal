<?php
include '../connection/config.php';

if (($_POST["district"]) == "All") { ?>

    <option selected="" disabled="" value="">Select Projects</option>
    <option value="All">All Projects</option>

<?php } else if (!empty($_POST["district"])) {
    if ($_POST['district'] == 'Pauri Garhwal') {
        $district = 'Pauri';
    } else if ($_POST['district'] == 'Tehri Garhwal') {
        $district = 'Tehri';
    } else {
        $district = $_POST['district'];
    }
    ?>
        <option selected="" disabled="" value="">Choose Project</option>
        <option value="All">Select All Projects of <?php echo $district ?></option>
        <?php
        $sql = mysqli_query($con, "SELECT DISTINCT project_code FROM cdpo_login where district='$district'");
        while ($row = mysqli_fetch_array($sql)) {
            $project = $row['project_code'];
            ?>

            <option value="<?php echo $row['project_code']; ?>"><?php echo $row['project_code']; ?></option>
        <?php

        }
}
?>