<?php
$sect = 0;
$proj = 0;
$schemes=0;
$maha_ben=0;
$district = $_SESSION['district'];
//$schemes_name = $_SESSION['schemes_name'];
$proco=$_SESSION['project_code'];

echo $sqler = "SELECT * FROM cdpo_login where district='$district'";
$resulter = mysqli_query($con, $sqler) or die("Error:databaase not conected");
while ($rower = mysqli_fetch_array($resulter)) {
    $proj++;
}

$sqler = "SELECT * FROM sector_login where project_code='$proco'";
$resulter = mysqli_query($con, $sqler) or die("Error:databaase not conected");
while ($rower = mysqli_fetch_array($resulter)) {
    $sect++;
}
$sqler = "SELECT * FROM schemes";
$resulter = mysqli_query($con, $sqler) or die("Error:databaase not conected");
while ($rower = mysqli_fetch_array($resulter)) {
    $schemes++;
}


$sqler = "SELECT * FROM maha_ben where project='$proco'";
$resulter = mysqli_query($con, $sqler) or die("Error:databaase not conected");
while ($rower = mysqli_fetch_array($resulter)) {
    if($rower['child_born']==1){
         $maha_ben++;
    }
   elseif($rower['child_born']==2){
       $maha_ben+=2;
   }
      elseif($rower['child_born']==3){
       $maha_ben+=3;
   }
}



                                                


                                            