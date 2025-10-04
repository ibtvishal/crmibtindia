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
$con = '';
$con1 = '';
$tbl_visa_sub_type_join = " inner join $tbl_visa_sub_type as c on a.visa_sub_type=c.id";
$condition_of_visa_sub_type = " and c.enrollment_count=1";
$todate = date('Y-m-d');
$mtodate = date('Y-m-d' , strtotime(' -1 Days'));
if($_SESSION['whr']!=''){
  $whr = $_SESSION['whr'];
}
if($_SESSION['whr1']!=''){
  $whr1 = $_SESSION['whr1'];
}
if($_SESSION['whr2']!=''){
  $whr2 = $_SESSION['whr2'];
}
if($_SESSION['con']!=''){
  $con = $_SESSION['con'];
}
if($_SESSION['con1']!=''){
  $con1 = $_SESSION['con1'];
}

if($_SESSION['status']==1){
  $stauscontent='Total Visits';
}else if($_SESSION['status']==2){
  $stauscontent='Intersted';
  $whr .= " $whr2 and (($tbl_visit.inital_status=3 and $tbl_visit.followup1_status=0) 
  OR ($tbl_visit.followup1_status=3 and $tbl_visit.followup2_status =0 ) 
  OR ($tbl_visit.followup2_status=3 and  $tbl_visit.followup3_status =0 ) 
  OR ($tbl_visit.followup3_status=3 and  $tbl_visit.last_followup_status =0 ))";
}else if($_SESSION['status']==3){
  $stauscontent='Not Intersted';
  $whr .= " $whr2 and (($tbl_visit.inital_status=4 and $tbl_visit.followup1_status=0 ) 
  OR ($tbl_visit.followup1_status=4 and $tbl_visit.followup2_status =0 ) 
  OR ($tbl_visit.followup2_status=4 and  $tbl_visit.followup3_status =0 ) 
  OR ($tbl_visit.followup3_status=4 and  $tbl_visit.last_followup_status =0 ))";
}else if($_SESSION['status']==4){
  $stauscontent='Enrolled';
}else if($_SESSION['status']==5){
  $stauscontent='Not Enrolled'; 
}else if($_SESSION['status']==6){
  $stauscontent='Pending Daily Follow Up';
  $whr .= " $whr2 and ((date($tbl_visit.inital_next_followup_date) = '$todate' and $tbl_visit.followup1_remarks =0  and $tbl_visit.inital_status not in (4,8))
  OR (date($tbl_visit.followup1_next_followup_date) = '$todate' and $tbl_visit.followup2_remarks =0  and $tbl_visit.followup1_status not in (4,8))
  OR (date($tbl_visit.followup2_next_followup_date) = '$todate' and  $tbl_visit.followup3_remarks =0  and $tbl_visit.followup2_status not in (4,8))
  OR (date($tbl_visit.followup3_next_followup_date) = '$todate' and  $tbl_visit.last_followup_remarks=0  and $tbl_visit.followup3_status not in (4,8)))";
}else if($_SESSION['status']==7){
  $stauscontent='Pending 1st Follow Up';
  $whr .= " $whr2 and date($tbl_visit.inital_start_date) < '$mtodate'  and $tbl_visit.followup1_status=0 and $tbl_visit.inital_status not in (4,8)";
}else if($_SESSION['status']==8){
  $stauscontent='Pending 2nd Follow Up';
  $whr .= " $whr2 and date($tbl_visit.followup1_start_date) < '$mtodate'  and $tbl_visit.followup2_status=0 and $tbl_visit.followup1_status not in (4,8)";
}else if($_SESSION['status']==9){
  $stauscontent='Pending 3rd Follow Up';
  $whr .= " $whr2 and date($tbl_visit.followup2_start_date) < '$mtodate'  and $tbl_visit.followup3_status=0 and $tbl_visit.followup2_status not in (4,8)";
}else if($_SESSION['status']==10){
  $stauscontent='Pending Last Follow Up';
  $whr .= " $whr2 and date($tbl_visit.last_followup_start_date) < '$mtodate'  and $tbl_visit.last_followup_status=0 and $tbl_visit.followup3_status not in (4,8)";
}else if($_SESSION['status']==11){
  $stauscontent='Partially Interested';
  $whr .= " $whr2 and (($tbl_visit.inital_status=6 and $tbl_visit.followup1_status=0 ) 
  OR ($tbl_visit.followup1_status=6 and $tbl_visit.followup2_status =0 ) 
  OR ($tbl_visit.followup2_status=6 and  $tbl_visit.followup3_status =0 ) 
  OR ($tbl_visit.followup3_status=6 and  $tbl_visit.last_followup_status =0 ))";
}else if($_SESSION['status']==12){
  $stauscontent='Highly Interested';
  $whr .= " $whr2 and (($tbl_visit.inital_status=7 and $tbl_visit.followup1_status=0 ) 
  OR ($tbl_visit.followup1_status=7 and $tbl_visit.followup2_status =0 ) 
  OR ($tbl_visit.followup2_status=7 and  $tbl_visit.followup3_status =0 ) 
  OR ($tbl_visit.followup3_status=7 and  $tbl_visit.last_followup_status =0 ))";
}else{
  $stauscontent='';
}
if($_SESSION['status']==1){
  $obj->query("select COUNT(*) as num_rows from $tbl_visit $con  where 1=1 and enrollment_counselor_date is null $whr ",$debug=-1);
  }else if($_SESSION['status']==4){ 
    $obj->query("select COUNT(*) as num_rows from $tbl_visit $con  where 1=1 $whr $whr2 and ($tbl_visit.inital_status=8 OR $tbl_visit.followup1_status=8 OR $tbl_visit.followup2_status=8  OR $tbl_visit.followup3_status=8 OR $tbl_visit.followup4_status=8 OR $tbl_visit.followup5_status=8 OR $tbl_visit.followup6_status=8 OR $tbl_visit.last_followup_status=8)",$debug=-1);
    }else if($_SESSION['status']==5){
      $obj->query("select COUNT($tbl_visit.id) as num_rows from $tbl_visit $con  where 1=1 $whr $whr2 and enrollment_counselor_date is null",$debug=-1);
      }else{
  $obj->query("select COUNT(*) as num_rows from $tbl_visit $con  where 1=1 $whr ",$debug=-1);
}


$sql=$obj->query("select COUNT(*) as num_rows from $tbl_visit $con  where 1=1 and enrollment_counselor_date is null $whr ",$debug=-1);

$line=$obj->fetchNextObject($sql);
$totalData=$line->num_rows;
$totalFiltered = $totalData; 


if($_SESSION['status']==1){
  $sql="select $tbl_visit.* from $tbl_visit $con  where 1=1 and enrollment_counselor_date is null $whr ";
}else if($_SESSION['status']==4){
 $sql="select * from $tbl_visit $con  where 1=1 $whr $whr2 and ($tbl_visit.inital_status=8 OR $tbl_visit.followup1_status=8 OR $tbl_visit.followup2_status=8  OR $tbl_visit.followup3_status=8 OR $tbl_visit.followup4_status=8 OR $tbl_visit.followup5_status=8 OR $tbl_visit.followup6_status=8 OR $tbl_visit.last_followup_status=8)";
}else if($_SESSION['status']==5){
  $sql="select * from $tbl_visit $con  where 1=1 $whr $whr2 and  enrollment_counselor_date is null";
}else{
  $sql="select $tbl_visit.* from $tbl_visit $con  where 1=1 and enrollment_counselor_date is null $whr ";
}
if (!empty($requestData['search']['value'])) {
  $searchValue = $requestData['search']['value'];
    $sql .= " AND ($tbl_visit.applicant_name LIKE '{$searchValue}%' ";    
    $sql .= " OR $tbl_visit.applicant_contact_no LIKE '{$searchValue}%' ";
    $sql .= " OR $tbl_visit.id LIKE '{$searchValue}%' ";
    $sql .= " OR $tbl_visit.applicant_alternate_no LIKE '{$searchValue}%')";

}
// echo $sql;die;
$query = $obj->query($sql);
$totalFiltered=$obj->numRows($query);

$requestData['order'][0]['dir']='desc';
   $sql.=" ORDER BY $tbl_visit.id desc  LIMIT ".$requestData['start']." ,".$requestData['length']."   ";


$query = $obj->query($sql);


$data = array();
$i=1;
while($line=$obj->fetchNextObject($query)) { 
      $nestedData=array();     
      $visa='';
      $visaArr = explode(',',$line->visa_type);
      foreach ($visaArr as $key => $val) {
        $visa .= $val;
        $visa .="<br>";
      }
      $expected_enrollment = '';
      if($_SESSION['level_id'] == 1 || $_SESSION['level_id'] == 4){
      $expected_enrollment = "<a href='javascript:void' onclick='expected_enrollment({$line->id})'><i class='fa fa-address-card' style='margin-right: 6px;font-size: 16px;'></i> </a>";
      }
      $color = ""; 
      $slip_data11 = '';
      
      if($line->inital_status==4 || $line->followup1_status==4 || $line->followup2_status==4 || $line->followup3_status==4 || $line->followup4_status==4 || $line->followup5_status==4 || $line->followup6_status==4 || $line->last_followup_status==4){
        $expected_enrollment = '';
      }



      if($_SESSION['level_id']==4){
        if($line->inital_status==0){
          $color = "style='color:red'";
        }else{
          $color = "";
        }        
      }


      $get_tel = $obj->query("select * from $tbl_lead where applicant_contact_no in ('".$line->applicant_contact_no."','".$line->applicant_alternate_no."') or applicant_alternate_no in ('".$line->applicant_contact_no."','".$line->applicant_alternate_no."')");
      $res_get_tel = $obj->fetchNextObject($get_tel);
      if($line->telecaller_id != ''){
        $tel_caller = $line->telecaller_id;
      }else{
        $tel_caller = $res_get_tel->crm_executive_id;
      }
    
      $conss = getNames('name', $tbl_admin, $line->councellor_id);
      $exam = getNames('name', $tbl_exam_type, $line->exam_type);
   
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
      $remark = '';

      $remarks = [
          'Initial Followup' => 'inital_additional_remarks', 
          'Followup 1' => 'followup1_additional_remarks', 
          'Followup 2' => 'followup2_additional_remarks',
          'Followup 3' => 'followup3_additional_remarks',
          'Followup 4' => 'followup4_additional_remarks', 
          'Followup 5' => 'followup5_additional_remarks', 
          'Followup 6' => 'followup6_additional_remarks', 
          'Last Followup' => 'last_followup_additional_remarks'
      ];

      foreach ($remarks as $key => $status_field) {
          if ($line->$status_field != '') {
              $remark = '<span style="font-weight:bold; text-decoration:underline">'.$key.' :- </span>'. $line->$status_field;
          } else {
              break;
          }
      }


      $nestedData[] = "<span ".$color.">".$line->id."</span>";
      $nestedData[] = "<span ".$color.">".$line->cdate."</span>";
      $nestedData[] = "<span ".$color.">".$line->applicant_name."</span>";
      $nestedData[] = "<span ".$color.">".$line->father_name."</span>";
      $nestedData[] = "<span ".$color.">".$line->applicant_contact_no."</span>";
      $nestedData[] = "<span ".$color.">".$exam."</span>";
      $nestedData[] = "<span ".$color.">".$line->source."</span>";
      if($_SESSION['level_id'] == 1){
      $nestedData[] = "<span ".$color.">".getField('name',$tbl_branch,$line->branch_id)."</span>";
      }
      $nestedData[] = "<span ".$color.">".$conss."</span>";
      $nestedData[] = "<span ".$color.">".getField('name',$tbl_admin,$tel_caller)."</span>";
      $nestedData[] = "<span ".$color.">".$status."</span>";
      $nestedData[] = "<span ".$color.">".$remark."</span>";
      $nestedData[] = "<a href='visit-editf.php?id=".base64_encode(base64_encode(base64_encode($line->id)))."'><i class='fa fa-edit' style='margin-right: 6px;font-size: 16px;'></i> </a>". $expected_enrollment;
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