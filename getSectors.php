<?php
include 'connection/config.php';

if (!empty($_POST["district2"]) && !empty($_POST["project"])) {
    $district = $_POST['district2'];
    $project  = $_POST['project'];

    if (preg_match('/^[a-zA-Z0-9_]+$/', $district)) {
        echo '<option selected disabled value="">Choose Sector</option>';

        $query = "SELECT DISTINCT sector FROM `$district` WHERE project=? ORDER BY sector ASC";
        $stmt = $con->prepare($query);
        $stmt->bind_param("s", $project);
        $stmt->execute();
        $result = $stmt->get_result();

        while ($row = $result->fetch_assoc()) {
            $sector = htmlspecialchars($row['sector'], ENT_QUOTES, 'UTF-8');
            echo "<option value=\"$sector\">$sector</option>";
        }
    } else {
        echo '<option disabled>Invalid district</option>';
    }
}
?>
