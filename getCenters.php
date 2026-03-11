<?php
include 'connection/config.php';

if (!empty($_POST["district2"]) && !empty($_POST["project"]) && !empty($_POST["sector"])) {
    $district = $_POST['district2'];
    $project  = $_POST['project'];
    $sector   = $_POST['sector'];

    if (preg_match('/^[a-zA-Z0-9_]+$/', $district)) {
        echo '<option selected disabled value="">Choose Center</option>';

        $query = "SELECT awc_code, awc FROM `$district` WHERE project=? AND sector=? ORDER BY awc ASC";
        $stmt = $con->prepare($query);
        $stmt->bind_param("ss", $project, $sector);
        $stmt->execute();
        $result = $stmt->get_result();

        while ($row = $result->fetch_assoc()) {
            $awcCode = htmlspecialchars($row['awc_code'], ENT_QUOTES, 'UTF-8');
            $awc     = htmlspecialchars($row['awc'], ENT_QUOTES, 'UTF-8');
            echo "<option value=\"$awcCode\">$awc ($awcCode)</option>";
        }
    } else {
        echo '<option disabled>Invalid district</option>';
    }
}
?>
