<?php
$con = mysqli_connect("localhost", "root", "", "your_db") or die("DB Error");

$draw = $_POST['draw'];
$row = $_POST['start'];
$rowperpage = $_POST['length'];
$columnIndex = $_POST['order'][0]['column'];
$columnName = $_POST['columns'][$columnIndex]['data'];
$columnSortOrder = $_POST['order'][0]['dir'];
$searchValue = mysqli_real_escape_string($con, $_POST['search']['value']);

$searchQuery = "";
if($searchValue != ''){
   $searchQuery = " AND (name LIKE '%".$searchValue."%' OR 
        district LIKE '%".$searchValue."%' OR
        project LIKE '%".$searchValue."%' OR 
        awc_name LIKE '%".$searchValue."%' OR 
        ben_mob LIKE '%".$searchValue."%' OR 
        adhar_num LIKE '%".$searchValue."%')";
}

## Total records
$totalRecords = mysqli_fetch_assoc(mysqli_query($con,"SELECT COUNT(*) AS allcount FROM maha_ben_2024"))['allcount'];
$totalRecordwithFilter = mysqli_fetch_assoc(mysqli_query($con,"SELECT COUNT(*) AS allcount FROM maha_ben_2024 WHERE 1 ".$searchQuery))['allcount'];

## Fetch records
$empQuery = "SELECT id, name, district, project, awc_name, ben_mob, adhar_num, child_born 
             FROM maha_ben_2024 WHERE 1 ".$searchQuery."
             ORDER BY ".$columnName." ".$columnSortOrder." 
             LIMIT ".$row.",".$rowperpage;

$empRecords = mysqli_query($con, $empQuery);
$data = array();
$sno = $row + 1;

while ($row = mysqli_fetch_assoc($empRecords)) {
    $data[] = array(
        "id"=>$row['id'],
        "sno"=>$sno++,
        "name"=>$row['name'],
        "district"=>$row['district'],
        "project"=>$row['project'],
        "awc_name"=>$row['awc_name'],
        "ben_mob"=>$row['ben_mob'],
        "adhar_num"=>$row['adhar_num'],
        "child_born"=>$row['child_born']
    );
}

$response = array(
    "draw" => intval($draw),
    "iTotalRecords" => $totalRecords,
    "iTotalDisplayRecords" => $totalRecordwithFilter,
    "aaData" => $data
);

echo json_encode($response);
