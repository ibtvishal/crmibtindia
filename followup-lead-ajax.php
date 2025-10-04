<?php
session_start(); 
include("include/config.php");
include("include/functions.php"); 
validate_user();
$requestData= $_REQUEST; 
$columns = array(
  0 =>'id'
);

$todate = date('Y-m-d');

$whr = '';
if($_SESSION['whr']!=''){
  $whr = $_SESSION['whr'];
}


$sql=$obj->query("select COUNT(id) as num_rows from $tbl_lead where 1=1  $whr
 and ((date(inital_next_followup_date) = '$todate' and followup1_remarks =0  and inital_status not in (4,10,11) ) 
OR (date(followup1_next_followup_date) = '$todate' and followup2_remarks =0  and followup1_status not in (4,10,11) ) 
OR (date(followup2_next_followup_date) = '$todate' and  followup3_remarks =0  and followup2_status not in (4,10,11) ) 
OR (date(followup3_next_followup_date) = '$todate' and  followup4_remarks =0  and followup3_status not in (4,10,11) ) 
OR (date(followup4_next_followup_date) = '$todate' and  followup5_remarks =0  and followup4_status not in (4,10,11) ) 
OR (date(followup5_next_followup_date) = '$todate' and  followup6_remarks =0  and followup5_status not in (4,10,11) ) 
OR (date(followup6_next_followup_date) = '$todate' and  last_followup_remarks=0  and followup6_status not in (4,10,11) ))",$debug=-1);

$line=$obj->fetchNextObject($sql);
$totalData=$line->num_rows;
$totalFiltered = $totalData; 



$sql="select * from $tbl_lead where 1=1  $whr
 and ((date(inital_next_followup_date) = '$todate' and followup1_remarks =0  and inital_status not in (4,10,11) ) 
OR (date(followup1_next_followup_date) = '$todate' and followup2_remarks =0  and followup1_status not in (4,10,11) ) 
OR (date(followup2_next_followup_date) = '$todate' and  followup3_remarks =0  and followup2_status not in (4,10,11) ) 
OR (date(followup3_next_followup_date) = '$todate' and  followup4_remarks =0  and followup3_status not in (4,10,11) ) 
OR (date(followup4_next_followup_date) = '$todate' and  followup5_remarks =0  and followup4_status not in (4,10,11) ) 
OR (date(followup5_next_followup_date) = '$todate' and  followup6_remarks =0  and followup5_status not in (4,10,11) ) 
OR (date(followup6_next_followup_date) = '$todate' and  last_followup_remarks=0  and followup6_status not in (4,10,11) ))";

//echo $sql; die;
if( !empty($requestData['search']['value']) ) {
  $sql.=" AND ( applicant_name LIKE '".$requestData['search']['value']."%' ";    
  $sql.=" OR applicant_contact_no LIKE '".$requestData['search']['value']."%' ";
  $sql.=" OR applicant_alternate_no LIKE '".$requestData['search']['value']."%' )";
}

// echo $sql;die;
$query = $obj->query($sql);
$totalFiltered=$obj->numRows($query);

$requestData['order'][0]['dir']='desc';
$sql.=" ORDER BY ". $columns[$requestData['order'][0]['column']]."   ".$requestData['order'][0]['dir']."  LIMIT ".$requestData['start']." ,".$requestData['length']."   ";



$query = $obj->query($sql);


$data = array();
$i=1;
while($line=$obj->fetchNextObject($query)) { 
    $nestedData=array();     

        
    $remarks='';
    $status='';

    

    if($line->inital_status!=0 && $line->followup1_status==0 && $line->followup2_status==0 && $line->followup3_status==0 && $line->last_followup_status==0){
      $status = getField('name',$tbl_lead_status,$line->inital_status);
    }else if($line->inital_status!=0 && $line->followup1_status!=0 && $line->followup2_status==0 && $line->followup3_status==0 && $line->last_followup_status==0){
      $status = getField('name',$tbl_lead_status,$line->followup1_status);
    }else if($line->inital_status!=0 && $line->followup1_status!=0 && $line->followup2_status!=0 && $line->followup3_status==0 && $line->last_followup_status==0){
      $status = getField('name',$tbl_lead_status,$line->followup2_status);
    }else if($line->inital_status!=0 && $line->followup1_status!=0 && $line->followup2_status!=0 && $line->followup3_status!=0 && $line->last_followup_status==0){
      $status = getField('name',$tbl_lead_status,$line->followup3_status);
    }else if($line->inital_status!=0 && $line->followup1_status!=0 && $line->followup2_status!=0 && $line->followup3_status!=0 && $line->last_followup_status!=0){
      $status = getField('name',$tbl_lead_status,$line->last_followup_status);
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
      } else {
          break;
      }
  }

      $nestedData[] = $line->id;
      $nestedData[] = $line->cdate;
      $nestedData[] = $line->applicant_name;
      $nestedData[] = $line->applicant_contact_no."<br>".$line->applicant_alternate_no;
      $nestedData[] = getField('name',$tbl_location_states,$line->state_id);
      $nestedData[] = getField('name',$tbl_location_cities,$line->city_id); 
      $nestedData[] = getField('name',$tbl_branch,$line->branch_id);
      $nestedData[] = getField('name',$tbl_admin,$line->crm_executive_id);
      $nestedData[] = $line->source;
      $nestedData[] = $status;
      $nestedData[] = $all_remarks;
        $nestedData[] = "<a href='lead-addf.php?id=".base64_encode(base64_encode(base64_encode($line->id)))."'><i class='fa fa-edit' style='margin-right: 6px;font-size: 16px;'></i> </a>";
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