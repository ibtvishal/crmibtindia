<?php
session_start(); 
include("../include/config.php");
include("../include/functions.php"); 
header('Content-Type: application/json');
$id = $_GET['sheet_id'];
$sql = "SELECT sheet_data FROM $tbl_sheet_data where sheet_id='$id'";
$result = $obj->query($sql);

$sheets = [];
if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $sheets[] = json_decode($row['sheet_data'], true);
    }
}

header('Content-Type: application/json');
echo json_encode($sheets);

$obj->close();
?>
