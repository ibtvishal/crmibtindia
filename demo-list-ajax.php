<?php
session_start(); 
include("include/config.php");
include("include/functions.php"); 
validate_user();
$addtional_role = explode(',',$_SESSION['additional_role']);
$requestData= $_REQUEST;
$columns = array(
  0 =>'id'
);
$whr = '';
$whr1 = '';
$whr2 = '';
$todate = date('Y-m-d');
$mtodate = date('Y-m-d' , strtotime(' -1 Days'));
if($_SESSION['whr']!=''){
  $whr = $_SESSION['whr'];
}
if($_SESSION['whr1']!=''){
  $whr1 = $_SESSION['whr1'];
}
if($_SESSION['status'] != ''){
  $status = $_SESSION['status'];
  if($status == 'Pending' || $status == 1 || $status == 2){
    if($status == 'Pending'){
      $whr1 .= " and a.accept_status='0'";
    }else{
      $whr1 .= " and a.accept_status='$status'";
    }
  }
  elseif($status == 3){
    $whr1 .= " and (b.inital_status=8 OR b.followup1_status=8 OR b.followup2_status=8  OR b.followup3_status=8 OR b.followup4_status=8 OR b.followup5_status=8 OR b.followup6_status=8 OR b.last_followup_status=8)";
  }
  elseif($status == 4){
    $whr1 .= " and a.status='1'";
}
  elseif($status == 5){
  $whr1 .= " and a.status='2'";
}
elseif($status == 5){
  $whr1 .= " and a.status='2'";
}
elseif($status == 7){
  $whr1 .= " and b.enrollment_counselor_date is null";
}
elseif($status == 8){
    $whr1 .= " and enrollment_counselor_date is null and registration_by is not null";
}
}
$sql=$obj->query("select COUNT(b.id) as num_rows from $tbl_demo as a inner join $tbl_visit as b on a.visit_id=b.id where 1=1 $whr1 ",$debug=-1);

$line=$obj->fetchNextObject($sql);
$totalData=$line->num_rows;
$totalFiltered = $totalData; 

  $sql="select b.*,a.id as demo_id,a.accept_status,a.demo_count,a.date_time as demo_date_time,a.teacher_remark,a.teacher_id as demo_teacher, a.subject_id as demo_subject from $tbl_demo as a inner join $tbl_visit as b on a.visit_id=b.id where 1=1 $whr1 ";
if (!empty($requestData['search']['value'])) {
  $searchValue = $requestData['search']['value'];
    $sql .= " AND (b.applicant_name LIKE '{$searchValue}%' ";    
    $sql .= " OR b.applicant_contact_no LIKE '{$searchValue}%' ";
    $sql .= " OR b.id LIKE '{$searchValue}%' ";
    $sql .= " OR b.applicant_alternate_no LIKE '{$searchValue}%')";
}
$query = $obj->query($sql);
$totalFiltered=$obj->numRows($query);

$requestData['order'][0]['dir']='desc';
$sql .=" ORDER BY a.date_time desc LIMIT ".$requestData['start']." ,".$requestData['length']." ";
// echo $sql;die;


$query = $obj->query($sql);


$data = array();
$i=1;
while($line=$obj->fetchNextObject($query)) { 
  $color = '';
      $nestedData=array();     
    
      $conss = getNames('name', $tbl_admin, $line->councellor_id);
      $exam = getNames('name', $tbl_exam_type, $line->exam_type);
      $exam_sub = getNames('name', $tbl_exam_sub_type, $line->exam_sub_type);
    


    if($line->inital_status==10 || $line->followup1_status==10 || $line->followup2_status==10 || $line->followup3_status==10 || $line->followup4_status==10 || $line->followup5_status==10 || $line->followup6_status==10 || $line->last_followup_status==10){
        $expected_enrollment = '';
        $color = "style='color:blue'"; 
      }


      if($line->inital_status==8 || $line->followup1_status==8 || $line->followup2_status==8 || $line->followup3_status==8 || $line->followup4_status==8 || $line->followup5_status==8 || $line->followup6_status==8 || $line->last_followup_status==8){
        $expected_enrollment = '';
        $color = "style='color:green'"; 
        $slip_data1 = '<img src="img/green-circle.svg" style="height:20px">';
      }
      $demo = '';
      if($_SESSION['level_id'] == 1 || $_SESSION['level_id'] == 2){
        $demo = "onclick='change_accept_status($line->demo_id)'";
      }
      if($line->accept_status == 0){
        $accept_status = "<a class='btn btn-warning' $demo>Pending</a>";
      }elseif($line->accept_status == 1){
        $accept_status = "<a class='btn btn-success'>Accepted</a>";
      }else{
        $accept_status = "<a class='btn btn-danger' onclick=\"remark('$line->teacher_remark')\">Rejected Remark</a>";
      }


      $status = '';

      $statuses = [
          'inital_status', 'followup1_status', 'followup2_status', 'followup3_status',
          'followup4_status', 'followup5_status', 'followup6_status', 'last_followup_status'
      ];

      foreach ($statuses as $status_field) {
          if ($line->$status_field != 0) {
              $status = getField('name', $tbl_visit_status, $line->$status_field);
          } else {
              break;
          }
      }




      $count_demo = $obj->numRows($obj->query("SELECT * FROM $tbl_demo where visit_id='{$line->id}'"));
      $nestedData[] = "<span ".$color.">".$line->id."</span>";
      if($_SESSION['level_id'] == 1 || $_SESSION['level_id'] == 4 || $_SESSION['level_id'] == 19){
      $nestedData[] = "<span ".$color.">".$line->cdate."</span>";
      }
      
      $nestedData[] = "<span ".$color.">".$line->applicant_name."</span>";
      $nestedData[] = "<span ".$color.">".$line->father_name."</span>";
      $nestedData[] = "<span ".$color.">".$line->applicant_contact_no."</span>";
      if($_SESSION['level_id'] == 1 || $_SESSION['level_id'] == 4 || $_SESSION['level_id'] == 19){
      $nestedData[] = "<span ".$color.">".getField("name",$tbl_admin,$line->demo_teacher)."</span>";
      }
      $nestedData[] = "<span ".$color.">".getField("name",$tbl_subject,$line->demo_subject)."</span>";
      $nestedData[] = "<span ".$color.">".$exam."</span>";
      $nestedData[] = "<span ".$color.">".$exam_sub."</span>";
      $nestedData[] = "<span ".$color.">".$line->demo_date_time."</span>";
      $nestedData[] = "<span ".$color.">".'Demo '.$line->demo_count."</span>";
      $nestedData[] = "<span ".$color.">".$conss."</span>";
      if($_SESSION['level_id'] == 1 || $_SESSION['level_id'] == 4 || $_SESSION['level_id'] == 19){
      $nestedData[] = "<span ".$color.">".$status."</span>";
      }
      $nestedData[] = $accept_status;
      if($_SESSION['level_id'] == 1 || $_SESSION['level_id'] == 4){
      $nestedData[] = "<a href='visit-editf.php?id=".base64_encode(base64_encode(base64_encode($line->id)))."'><i class='fa fa-edit' style='margin-right: 6px;font-size: 16px;'></i> </a>";
      }
    $data[] = $nestedData;
    $i++;
  }
  
  

$json_data = array(
  "draw"            => intval( $requestData['draw'] ),
  "recordsTotal"    => intval( $totalData ),
  "recordsFiltered" => intval( $totalFiltered ),
  "data"            => $data
);


echo json_encode($json_data);
?>