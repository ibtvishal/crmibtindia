<?php
session_start(); 
include("../include/config.php");
include("../include/functions.php"); 
header('Content-Type: application/json');
validate_user(); 


$month = $_POST['month'];
$year = $_POST['year'];
$whr = "";
if($_SESSION['level_id'] == 19){
    $branchid = getField('branch_id',$tbl_admin,$_SESSION['sess_admin_id']);
    $whr .= " and branch_id in ($branchid)";
}

//LEAD GRAPH//////////////////////////////////////////////////////////////////////////////////////////
if(isset($_POST['type']) && $_POST['type'] == 'leads'){
    $data = [];
    $get = $obj->query("SELECT branch_id, COUNT(*) as total FROM `$tbl_lead` WHERE YEAR(cdate) = $year AND MONTH(cdate) = $month $whr GROUP BY branch_id ORDER BY COUNT(*) DESC limit 12", -1);
    while ($res = $obj->fetchNextObject($get)) {
        $data[] = [
            "label" => addslashes(getField('name', $tbl_branch, $res->branch_id)),
            "y" => (int)$res->total
        ];
    }
    
    echo json_encode($data);
}

//VISIT GRAPH//////////////////////////////////////////////////////////////////////////////////////////
if(isset($_POST['type']) && $_POST['type'] == 'visits'){
    $data = [];
    $get = $obj->query("SELECT branch_id, COUNT(*) as total FROM `$tbl_visit` WHERE YEAR(cdate) = $year AND MONTH(cdate) = $month $whr GROUP BY branch_id ORDER BY COUNT(*) DESC limit 12", -1);
    while ($res = $obj->fetchNextObject($get)) {
        $data[] = [
            "label" => addslashes(getField('name', $tbl_branch, $res->branch_id)),
            "y" => (int)$res->total
        ];
    }
    
    echo json_encode($data);
}

//REGISTRATION GRAPH//////////////////////////////////////////////////////////////////////////////////////////
if(isset($_POST['type']) && $_POST['type'] == 'registrations'){
    $data = [];
    $get = $obj->query("SELECT branch_id, COUNT(*) as total FROM `$tbl_visit` WHERE YEAR(registration_date) = $year AND MONTH(registration_date) = $month $whr and registration_by is not null and enrollment_counselor_date is null GROUP BY branch_id ORDER BY COUNT(*) DESC limit 12", -1);
    while ($res = $obj->fetchNextObject($get)) {
        $data[] = [
            "label" => addslashes(getField('name', $tbl_branch, $res->branch_id)),
            "y" => (int)$res->total
        ];
    }
    
    echo json_encode($data);
}

//OVERALL REGISTRATION GRAPH//////////////////////////////////////////////////////////////////////////////////////////
if(isset($_POST['type']) && $_POST['type'] == 'overall_registrations'){
    $data = [];
    $get = $obj->query("SELECT branch_id, COUNT(*) as total FROM `$tbl_visit` WHERE 1=1 $whr and registration_by is not null and enrollment_counselor_date is null GROUP BY branch_id ORDER BY COUNT(*) DESC limit 12", -1);
    while ($res = $obj->fetchNextObject($get)) {
        $data[] = [
            "label" => addslashes(getField('name', $tbl_branch, $res->branch_id)),
            "y" => (int)$res->total
        ];
    }
    
    echo json_encode($data);
}

//ENROLLMENT GRAPH//////////////////////////////////////////////////////////////////////////////////////////
if(isset($_POST['type']) && $_POST['type'] == 'enrollments'){
    $data = [];
    $get = $obj->query("SELECT branch_id, COUNT(*) as total FROM `$tbl_visit` WHERE YEAR(enrollment_counselor_date) = $year AND MONTH(enrollment_counselor_date) = $month $whr and (inital_status=8 OR followup1_status=8 OR followup2_status=8  OR followup3_status=8   OR followup4_status=8  OR followup5_status=8  OR followup6_status=8 OR last_followup_status=8) GROUP BY branch_id ORDER BY COUNT(*) DESC limit 12", -1);
    while ($res = $obj->fetchNextObject($get)) {
        $data[] = [
            "label" => addslashes(getField('name', $tbl_branch, $res->branch_id)),
            "y" => (int)$res->total
        ];
    }

    echo json_encode($data);
}

//counsellor visits GRAPH//////////////////////////////////////////////////////////////////////////////////////////
if(isset($_POST['type']) && $_POST['type'] == 'counsellor_visit'){
    $data = [];
    $get = $obj->query("SELECT councellor_id, COUNT(*) as total FROM `$tbl_visit` WHERE YEAR(cdate) = $year AND MONTH(cdate) = $month $whr GROUP BY councellor_id ORDER BY COUNT(*) DESC limit 12", -1);
    while ($res = $obj->fetchNextObject($get)) {
        if(getField('name', $tbl_admin, $res->councellor_id) != ''){
            $name = getField('name', $tbl_admin, $res->councellor_id);
        }else{
            $name = 'Unknown';
        }
        $data[] = [
            "label" => addslashes($name),
            "y" => (int)$res->total
        ];
    }
    
    echo json_encode($data);
}

//Source visits GRAPH//////////////////////////////////////////////////////////////////////////////////////////
if(isset($_POST['type']) && $_POST['type'] == 'source_Visit'){
    $data = [];
    $get = $obj->query("SELECT source, COUNT(*) as total FROM `$tbl_visit` WHERE YEAR(cdate) = $year AND MONTH(cdate) = $month $whr GROUP BY source ORDER BY COUNT(*) DESC limit 12", -1);
    while ($res = $obj->fetchNextObject($get)) {
        if($res->source != ''){
            $name = $res->source;
        }else{
            $name = 'Unknown';
        }
        $data[] = [
            "label" => addslashes($name),
            "y" => (int)$res->total
        ];
    }
    
    echo json_encode($data);
}

//counsellor Registrations GRAPH//////////////////////////////////////////////////////////////////////////////////////////
if(isset($_POST['type']) && $_POST['type'] == 'counsellor_Registrations'){
    $data = [];
    $get = $obj->query("SELECT registration_by, COUNT(*) as total FROM `$tbl_visit` WHERE YEAR(registration_date) = $year AND MONTH(registration_date) = $month $whr  and registration_by is not null and enrollment_counselor_date is null GROUP BY registration_by ORDER BY COUNT(*) DESC limit 12", -1);
    while ($res = $obj->fetchNextObject($get)) {
        $data[] = [
            "label" => addslashes(getField('name', $tbl_admin, $res->registration_by)),
            "y" => (int)$res->total
        ];
    }
    
    echo json_encode($data);
}

//counsellor Enrollments GRAPH//////////////////////////////////////////////////////////////////////////////////////////
if(isset($_POST['type']) && $_POST['type'] == 'counsellor_Enrollments'){
    $data = [];
    $get = $obj->query("SELECT enrollment_counselor, COUNT(*) as total FROM `$tbl_visit` WHERE YEAR(enrollment_counselor_date) = $year AND MONTH(enrollment_counselor_date) = $month $whr  and (inital_status=8 OR followup1_status=8 OR followup2_status=8  OR followup3_status=8   OR followup4_status=8  OR followup5_status=8  OR followup6_status=8 OR last_followup_status=8) GROUP BY enrollment_counselor ORDER BY COUNT(*) DESC limit 12", -1);
    while ($res = $obj->fetchNextObject($get)) {
        $data[] = [
            "label" => addslashes(getField('name', $tbl_admin, $res->enrollment_counselor)),
            "y" => (int)$res->total
        ];
    }
    
    echo json_encode($data);
}

//counsellor Enrollments GRAPH//////////////////////////////////////////////////////////////////////////////////////////
if (isset($_POST['type']) && $_POST['type'] == 'Overall_conversion_rate') {
    $data = [];
    $totalVisits = [];
    $getTotal = $obj->query("SELECT branch_id, COUNT(*) as total FROM `$tbl_visit` WHERE 1=1 $whr GROUP BY branch_id", -1);
    while ($row = $obj->fetchNextObject($getTotal)) {
        $totalVisits[$row->branch_id] = $row->total;
    }
    $getConverted = $obj->query("SELECT branch_id, COUNT(*) as total FROM `$tbl_visit` WHERE 1=1 and enquiry_type!='Re-apply' $whr AND (inital_status = 8 OR followup1_status = 8 OR followup2_status = 8 OR followup3_status = 8 OR followup4_status = 8 OR followup5_status = 8 OR followup6_status = 8 OR last_followup_status = 8) GROUP BY branch_id
        ORDER BY COUNT(*) DESC", -1);
    while ($res = $obj->fetchNextObject($getConverted)) {
        $branchName = addslashes(getField('name', $tbl_branch, $res->branch_id));
        $converted = (int)$res->total;
        $total = isset($totalVisits[$res->branch_id]) ? $totalVisits[$res->branch_id] : 0;

        $rate = ($total > 0) ? round(($converted / $total) * 100, 2) : 0;

        $data[] = [
            "label" => $branchName,
            "y" => $rate
        ];
    }

    echo json_encode($data);
}

?>  