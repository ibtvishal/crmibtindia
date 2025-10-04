<?php
session_start();
include("../include/config.php");
include("../include/functions.php");
header('Content-Type: application/json');

$data        = $_POST['data'] ?? '';
$sheet_id    = $_POST['sheet_id'] ?? '';
$action      = $_POST['action'] ?? '';
$current_tab = $_POST['current_tab'] ?? '';
$changes     = $_POST['changes'] ?? '';
$user_id     = $_SESSION['sess_admin_id'] ?? 0;

if (!empty($data)) {
    $dataArray = json_decode($data, true);
    $sheet_id  = $obj->escapestring($sheet_id);

    // Delete existing data to replace with fresh
    $obj->query("DELETE FROM `$tbl_sheet_data` WHERE sheet_id='$sheet_id'");

    foreach ($dataArray as $sheet) {
        $sheetName = $obj->escapestring($sheet['name']);
        $sheetData = $obj->escapestring(json_encode($sheet));
        $obj->query("INSERT INTO `$tbl_sheet_data` (sheet_id, user_id, sheet_name, sheet_data) VALUES ('$sheet_id', '$user_id', '$sheetName', '$sheetData')");
    }

    if (!empty($changes)) {
        $changesArray = json_decode($changes, true);
        if (is_array($changesArray)) {
            foreach ($changesArray as $change) {
                $row    = $change['range'][0]['row'][0] ?? 0;
                $column = $change['range'][0]['column'][0] ?? 0;
                $oldVal = $obj->escapestring($change['oldValue'] ?? '');
                $newVal = $obj->escapestring($change['value'] ?? '');
                $act    = $obj->escapestring($action);

                $obj->query("INSERT INTO `$tbl_sheet_history` (sheet_id, user_id, tab_index, row, col, old_value, new_value, action) VALUES ('$sheet_id', '$user_id', '$current_tab', '$row', '$column', '$oldVal', '$newVal', '$act')");
            }
        }
    }
    echo json_encode(["status" => "success"]);
} else {
    echo json_encode(["status" => "no_data"]);
}
?>
