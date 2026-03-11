<?php
$sector = 0;
$sqler = "SELECT * FROM sector_login";
$resulter = mysqli_query($con, $sqler) or die("Error:databaase not conected");
while ($rower = mysqli_fetch_array($resulter)) {
    $sector++;
}
