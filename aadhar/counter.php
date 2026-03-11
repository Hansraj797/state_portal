<?php
$sect = 0;
$proj = 0;
$schemes=0;

$district = $_SESSION['district'];
$schemes_name = $_SESSION['schemes_name'];

echo $sqler = "SELECT * FROM cdpo_login where district='$district'";
$resulter = mysqli_query($con, $sqler) or die("Error:databaase not conected");
while ($rower = mysqli_fetch_array($resulter)) {
    $proj++;
}

$sqler = "SELECT * FROM sector_login where district='$district'";
$resulter = mysqli_query($con, $sqler) or die("Error:databaase not conected");
while ($rower = mysqli_fetch_array($resulter)) {
    $sect++;
}

$sqler = "SELECT * FROM schemes";
$resulter = mysqli_query($con, $sqler) or die("Error:databaase not conected");
while ($rower = mysqli_fetch_array($resulter)) {
    $schemes++;
}



                                                


                                            