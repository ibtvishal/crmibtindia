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
  OR ($tbl_visit.followup3_status=3 and  $tbl_visit.followup4_status is null ) 
  OR ($tbl_visit.followup4_status=3 and  $tbl_visit.followup5_status is null ) 
  OR ($tbl_visit.followup5_status=3 and  $tbl_visit.followup6_status is null ) 
  OR ($tbl_visit.followup6_status=3 and  $tbl_visit.last_followup_status =0 ) or ($tbl_visit.last_followup_status =3))";
}else if($_SESSION['status']==3){
  $stauscontent='Not Intersted';
  $whr .= " $whr2 and (($tbl_visit.inital_status=4 and $tbl_visit.followup1_status=0 ) 
  OR ($tbl_visit.followup1_status=4 and $tbl_visit.followup2_status =0 ) 
  OR ($tbl_visit.followup2_status=4 and  $tbl_visit.followup3_status =0 ) 
  OR ($tbl_visit.followup3_status=4 and  $tbl_visit.last_followup_status =0 ))";
}else if($_SESSION['status']==4){
  $stauscontent='Admitted';
}else if($_SESSION['status']==5){
  $stauscontent='Not Admitted'; 
}else if($_SESSION['status']==6){
  $stauscontent='Pending Daily Follow Up';
  $whr .= " $whr2 and ((date($tbl_visit.inital_next_followup_date) = '$todate' and $tbl_visit.followup1_remarks =0  and $tbl_visit.inital_status not in (4,8))
  OR (date($tbl_visit.followup1_next_followup_date) = '$todate' and $tbl_visit.followup2_remarks =0  and $tbl_visit.followup1_status not in (4,8))
  OR (date($tbl_visit.followup2_next_followup_date) = '$todate' and  $tbl_visit.followup3_remarks =0  and $tbl_visit.followup2_status not in (4,8))
  OR (date($tbl_visit.followup3_next_followup_date) = '$todate' and  $tbl_visit.followup4_remarks =0  and $tbl_visit.followup3_status not in (4,8))
  OR (date($tbl_visit.followup4_next_followup_date) = '$todate' and  $tbl_visit.followup5_remarks =0  and $tbl_visit.followup4_status not in (4,8))
  OR (date($tbl_visit.followup5_next_followup_date) = '$todate' and  $tbl_visit.followup6_remarks =0  and $tbl_visit.followup5_status not in (4,8))
  OR (date($tbl_visit.followup6_next_followup_date) = '$todate' and  $tbl_visit.last_followup_remarks=0  and $tbl_visit.followup6_status not in (4,8)))";
}else if($_SESSION['status']==7){
  $stauscontent='Pending 1st Follow Up';
  $whr .= " $whr2 and date($tbl_visit.inital_next_followup_date) <= '$todate'  and $tbl_visit.followup1_status=0 and $tbl_visit.inital_status not in (4,8) and enrollment_counselor=0";
}else if($_SESSION['status']==8){
  $stauscontent='Pending 2nd Follow Up';
  $whr .= " $whr2 and date($tbl_visit.followup1_next_followup_date) <= '$todate'  and $tbl_visit.followup2_status=0 and $tbl_visit.followup1_status not in (4,8) and enrollment_counselor=0";
}else if($_SESSION['status']==9){
  $stauscontent='Pending 3rd Follow Up';
  $whr .= " $whr2 and date($tbl_visit.followup2_next_followup_date) <= '$todate'  and $tbl_visit.followup3_status=0 and $tbl_visit.followup2_status not in (4,8) and enrollment_counselor=0";
}else if($_SESSION['status']==10){
  $stauscontent='Pending Last Follow Up';
  $whr .= " $whr2 and date($tbl_visit.followup6_next_followup_date) <= '$todate'  and $tbl_visit.last_followup_status=0 and $tbl_visit.followup6_status not in (4,8) and enrollment_counselor=0";
}else if($_SESSION['status']==11){
  $stauscontent='Partially Interested';
  $whr .= " $whr2 and (($tbl_visit.inital_status=6 and $tbl_visit.followup1_status=0 ) 
  OR ($tbl_visit.followup1_status=6 and $tbl_visit.followup2_status =0 ) 
  OR ($tbl_visit.followup2_status=6 and  $tbl_visit.followup3_status =0 ) 
  OR ($tbl_visit.followup3_status=6 and  $tbl_visit.followup4_status =0 ) 
  OR ($tbl_visit.followup4_status=6 and  $tbl_visit.followup5_status =0 ) 
  OR ($tbl_visit.followup5_status=6 and  $tbl_visit.followup6_status =0 ) 
  OR ($tbl_visit.followup6_status=6 and  $tbl_visit.last_followup_status =0 ))";
}
else if($_SESSION['status']==12){
  $stauscontent='Highly Interested';
  $whr .= " $whr2 and (($tbl_visit.inital_status=7 and $tbl_visit.followup1_status=0 ) 
  OR ($tbl_visit.followup1_status=7 and $tbl_visit.followup2_status =0 ) 
  OR ($tbl_visit.followup2_status=7 and  $tbl_visit.followup3_status =0 ) 
  OR ($tbl_visit.followup3_status=7 and  $tbl_visit.followup4_status =0 ) 
  OR ($tbl_visit.followup4_status=7 and  $tbl_visit.followup5_status =0 ) 
  OR ($tbl_visit.followup5_status=7 and  $tbl_visit.followup6_status =0 ) 
  OR ($tbl_visit.followup6_status=7 and  $tbl_visit.last_followup_status =0 ))";
}
else if($_SESSION['status']==20){
  $stauscontent='Unable To Connect';
  $whr .= " $whr2 and (($tbl_visit.inital_status=14 and $tbl_visit.followup1_status=0 ) 
  OR ($tbl_visit.followup1_status=14 and $tbl_visit.followup2_status =0 ) 
  OR ($tbl_visit.followup2_status=14 and  $tbl_visit.followup3_status =0 ) 
  OR ($tbl_visit.followup3_status=14 and  $tbl_visit.followup4_status =0 ) 
  OR ($tbl_visit.followup4_status=14 and  $tbl_visit.followup5_status =0 ) 
  OR ($tbl_visit.followup5_status=14 and  $tbl_visit.followup6_status =0 ) 
  OR ($tbl_visit.followup6_status=14 and  $tbl_visit.last_followup_status =0 ))";
}
 else if($_SESSION['status']==13){
    $stauscontent='Pending 4th Follow Up';
    $whr .= " $whr2 and date(followup3_next_followup_date) <= '$todate'  and followup4_status=0 and followup3_status not in (4,8)";
  }
  else if($_SESSION['status']==14){
    $stauscontent='Pending 5th Follow Up';
    $whr .= " $whr2 and date(followup4_next_followup_date) <='$todate'  and followup5_status=0 and followup4_status not in (4,8)";
  }
  else if($_SESSION['status']==15){
    $stauscontent='Pending 6th Follow Up';
    $whr .= " $whr2 and date(followup5_next_followup_date) <= '$todate'  and followup6_status=0 and followup5_status not in (4,8)";
  }
  else{
  $stauscontent='';
}
if($_SESSION['status']==1){
  $obj->query("select COUNT(*) as num_rows from $tbl_visit $con  where 1=1 $whr ",$debug=-1);
  }else if($_SESSION['status']==4){ 
    $obj->query("select COUNT(*) as num_rows from $tbl_visit $con  where 1=1 $whr $whr2 and ($tbl_visit.inital_status=8 OR $tbl_visit.followup1_status=8 OR $tbl_visit.followup2_status=8  OR $tbl_visit.followup3_status=8 OR $tbl_visit.followup4_status=8 OR $tbl_visit.followup5_status=8 OR $tbl_visit.followup6_status=8 OR $tbl_visit.last_followup_status=8)",$debug=-1);
    }else if($_SESSION['status']==5){
      $obj->query("select COUNT($tbl_visit.id) as num_rows from $tbl_visit $con  where 1=1 $whr $whr2 and enrollment_counselor_date is null",$debug=-1);
      }else{
  $obj->query("select COUNT(*) as num_rows from $tbl_visit $con  where 1=1 $whr ",$debug=-1);
}


$sql=$obj->query("select COUNT(*) as num_rows from $tbl_visit $con  where 1=1 $whr ",$debug=-1);

$line=$obj->fetchNextObject($sql);
$totalData=$line->num_rows;
$totalFiltered = $totalData; 


if($_SESSION['status']==1){
  $sql="select $tbl_visit.* from $tbl_visit $con  where 1=1 $whr ";
}else if($_SESSION['status']==4){
 $sql="select * from $tbl_visit $con  where 1=1 $whr $whr2 and ($tbl_visit.inital_status=8 OR $tbl_visit.followup1_status=8 OR $tbl_visit.followup2_status=8  OR $tbl_visit.followup3_status=8 OR $tbl_visit.followup4_status=8 OR $tbl_visit.followup5_status=8 OR $tbl_visit.followup6_status=8 OR $tbl_visit.last_followup_status=8)";
}else if($_SESSION['status']==5){
  $sql="select * from $tbl_visit $con  where 1=1 $whr $whr2 and  enrollment_counselor_date is null";
}else{
  $sql="select $tbl_visit.* from $tbl_visit $con  where 1=1 $whr ";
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
      if($_SESSION['level_id'] == 1 || $_SESSION['level_id'] == 4 || $_SESSION['level_id'] == 19){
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
    //   if ($line->councellor_id !== '' && $line->councellor_id !== null) {
    //     $conselor = explode(',', $line->councellor_id);
    //     $cons = [];
    //     foreach ($conselor as $counselor_id) {
    //         $cons[] = getField('name', $tbl_admin, $counselor_id);
    //     }
    //     $conss = implode(', ', $cons);
    // } else {
    //     $conss = '';
    // }
    

    if($result_fee_count1 > 0){
      if($_SESSION['level_id'] == 1 || $_SESSION['level_id'] == 4 || $_SESSION['level_id'] == 11 || in_array(1,$addtional_role)){
        if($_SESSION['level_id'] == 1 || $_SESSION['level_id'] == 4){
          $slip_data1 = "<a href='student-addf.php?vid=".base64_encode(base64_encode(base64_encode($line->id)))."'><i class='fa-solid fa-school' style='margin-right: 6px;font-size: 16px;'></i></a>";
        }else{
          $slip_data1 = '';
        }
      }else{
        $slip_data1 = '';
      }
    }else{
      $slip_data1 = '';
    } 
    


    if($line->inital_status==10 || $line->followup1_status==10 || $line->followup2_status==10 || $line->followup3_status==10 || $line->followup4_status==10 || $line->followup5_status==10 || $line->followup6_status==10 || $line->last_followup_status==10){
        $expected_enrollment = '';
        // $color = "style='color:blue'"; 
      }

    if($line->inital_status==8 || $line->followup1_status==8 || $line->followup2_status==8 || $line->followup3_status==8 || $line->followup4_status==8 || $line->followup5_status==8 || $line->followup6_status==8 || $line->last_followup_status==8){
        $expected_enrollment = '';
        // $color = "style='color:green'"; 
        $slip_data1 = '<img src="img/green-circle.svg" style="height:20px">';
      }else{
        if($line->councellor_id==0){
          $color = "style='color:red'";
          $slip_data1 = $slip_data1;
        }else{
          if($line->inital_remarks == 0 || $line->inital_remarks == null){
            $color = "style='color:red'";
            $slip_data1 = $slip_data1;
          }
        }
      } 
      $get_tel = $obj->query("select * from $tbl_lead where applicant_contact_no in ('".$line->applicant_contact_no."','".$line->applicant_alternate_no."') or applicant_alternate_no in ('".$line->applicant_contact_no."','".$line->applicant_alternate_no."')");
      $res_get_tel = $obj->fetchNextObject($get_tel);
      if($line->telecaller_id != ''){
        $tel_caller = $line->telecaller_id;
      }else{
        $tel_caller = $res_get_tel->crm_executive_id;
      }
      if($line->claim_staus == 0){
        $claim = "<a href='javascript:void(0);' onclick='warning(\"controller.php?claim_id=".base64_encode(base64_encode(base64_encode($line->id)))."\")' class='btn btn-danger'>Claim</a>";
      }elseif($line->claim_staus == 1){
        $claim = "<a href='javascript:void(0);' class='btn btn-primary'>Claim Pending</a>";
      }else{
        $claim = "<a href='javascript:void(0);' class='btn btn-success'>Claimed</a>";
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

      $date_f = [
        'Initial Followup' => 'inital_start_date', 
        'Followup 1' => 'followup1_start_date', 
        'Followup 2' => 'followup2_start_date',
        'Followup 3' => 'followup3_start_date',
        'Followup 4' => 'followup4_start_date',
        'Followup 5' => 'followup5_start_date',
        'Followup 6' => 'followup6_start_date',
        'Last Followup' => 'last_followup_start_date'
    ];
    

       $all_remarks = '';
    foreach ($remarks as $key => $status_field) {
      if (!empty($line->$status_field)) {
          $date_field = $date_f[$key];
          $date_value = !empty($line->$date_field) ? ' (' . $line->$date_field . ')' : '';
          $all_remarks = '<div><span style="font-weight:bold">' . $key .$date_value. ' :- </span>' . $line->$status_field . '</div>';
      } 
  }
      $nestedData[] = "<span ".$color.">".$line->id."</span>";
      $nestedData[] = "<span ".$color.">".$line->cdate."</span>";
      $nestedData[] = "<span ".$color.">".$line->applicant_name."</span>";
      $nestedData[] = "<span ".$color.">".$line->father_name."</span>";
      $nestedData[] = "<span ".$color.">".$line->applicant_contact_no."</span>";
      $nestedData[] = "<span ".$color.">".$exam."</span>";
      // $nestedData[] = "<span ".$color.">".$line->enquiry_type."</span>";
      // $nestedData[] = "<span ".$color.">".$line->dob."</span>";
      // $nestedData[] = "<span ".$color.">".$line->schedule_date_time."</span>";
      // $nestedData[] = "<span ".$color.">".$line->address."</span>";
      if($_SESSION['level_id'] == 1){
        $nestedData[] = "<span ".$color.">".$line->source."</span>";
      $nestedData[] = "<span ".$color.">".getField('name',$tbl_branch,$line->branch_id)."</span>";
      }
      $nestedData[] = "<span ".$color.">".$conss."</span>";
      $nestedData[] = "<span ".$color.">".getField('name',$tbl_admin,$tel_caller)."</span>";
      $nestedData[] = $status;
      $nestedData[] = "<span ".$color.">".$all_remarks."</span>";
      $nestedData[] = "<a href='visit-editf.php?id=".base64_encode(base64_encode(base64_encode($line->id)))."' target='_blank'><i class='fa fa-edit' style='margin-right: 6px;font-size: 16px;'></i> </a>". $expected_enrollment;
      if($_SESSION['level_id'] == 9){
        $nestedData[] = $claim;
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