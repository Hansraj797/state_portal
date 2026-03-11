<?php
include 'connection/config.php';

if (!empty($_POST["district2"])) {
    $district = $_POST['district2'];

    if (preg_match('/^[a-zA-Z0-9_]+$/', $district)) {
        echo '<option selected disabled value="">Choose Project</option>';

        $query = "SELECT DISTINCT project FROM `$district` ORDER BY project ASC";
        if ($result = mysqli_query($con, $query)) {
            while ($row = mysqli_fetch_assoc($result)) {
                $project = htmlspecialchars($row['project'], ENT_QUOTES, 'UTF-8');
                echo "<option value=\"$project\">$project</option>";
            }
        }
    } else {
        echo '<option disabled>Invalid district</option>';
    }
}
?>
