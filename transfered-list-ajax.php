<?php
session_start(); 
include("include/config.php");
include("include/functions.php"); 
validate_user();
$addtional_role = explode(',',$_SESSION['additional_role']);
$requestData= $_REQUEST;
 $branchid = getField('branch_id',$tbl_admin,$_SESSION['sess_admin_id']);
$columns = array(
  0 =>'id'
);
$whr = '';
$whr1 = '';
$whr2 = '';
$con = '';
$con1 = '';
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

$sql=$obj->query("select COUNT(a.id) as num_rows from $tbl_visit as a inner join $tbl_visit_transfer as b on a.id=b.visit_id where 1=1 $whr ",$debug=-1);

$line=$obj->fetchNextObject($sql);
$totalData=$line->num_rows;
$totalFiltered = $totalData; 


  $sql="select a.*, b.to_branch,b.status as transfer_status,b.id as transferid from $tbl_visit as a inner join $tbl_visit_transfer as b on a.id=b.visit_id  where 1=1 $whr ";
if (!empty($requestData['search']['value'])) {
  $searchValue = $requestData['search']['value'];
    $sql .= " AND (a.applicant_name LIKE '{$searchValue}%' ";    
    $sql .= " OR a.applicant_contact_no LIKE '{$searchValue}%' ";
    $sql .= " OR a.id LIKE '{$searchValue}%' ";
    $sql .= " OR a.applicant_alternate_no LIKE '{$searchValue}%')";
}
// echo $sql;die;
$query = $obj->query($sql);
$totalFiltered=$obj->numRows($query);

$requestData['order'][0]['dir']='desc';
   $sql.=" ORDER BY a.id desc LIMIT ".$requestData['start']." ,".$requestData['length']." ";
$query = $obj->query($sql);
$data = array();
$i=1;
while($line=$obj->fetchNextObject($query)) { 
      $nestedData=array();     
      $visa='';
      $icard='';
      $visaArr = explode(',',$line->visa_type);
      foreach ($visaArr as $key => $val) {
        $visa .= $val;
        $visa .="<br>";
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

      if($line->full_payment == 0){
        $icard = "<a href='javascript:void' class='btn btn-danger' onclick='update_full_payment({$line->id})'>Full Payment Done</a>";
      }else{
        if($line->image!=''){
          $icard = "<a href='icard.php?id=".base64_encode(base64_encode(base64_encode($line->id)))."' target='_blank' class='text-primary'><i class='fa fa-eye'></i></a>";
        }else{
          $icard = "<a href='javascript:void' onclick='change_image({$line->id})' class='text-primary'><i class='fa fa-eye'></i></a>";
        }
      }
      $onclick = '';
      if($line->transfer_status == 0){
        if($_SESSION['level_id'] == 1){
            $onclick = " onclick='change_pending_status({$line->transferid})'";
        }elseif($_SESSION['level_id'] == 4 || $_SESSION['level_id'] == 19){
            if($line->to_branch == $branchid){
            $onclick = " onclick='change_pending_status({$line->transferid})'";
            }
        }
        $transfer_status = "<a href='javascript:void' class='btn btn-danger' $onclick>Pending</a>";
    }else{
        $transfer_status = "<a href='javascript:void' class='btn btn-success'>Accepted</a>";
      }
      $transfer = '';
      $half_month = date('Y-m-d', strtotime('- 45 Days'));
      
   
      $nestedData[] = "<span ".$color.">".$line->id."</span>";
      $nestedData[] = "<span ".$color.">".$line->enrollment_counselor_date."</span>";
      $nestedData[] = "<span ".$color.">".$line->applicant_name."</span>";
      $nestedData[] = "<span ".$color.">".$line->father_name."</span>";
      $nestedData[] = "<span ".$color.">".$line->applicant_contact_no."</span>";
      $nestedData[] = "<span ".$color.">".$exam."</span>";
        $nestedData[] = "<span ".$color.">".$line->source."</span>";
      $nestedData[] = "<span ".$color.">".getField('name',$tbl_branch,$line->branch_id)."</span>";
      $nestedData[] = "<span ".$color.">".getField('name',$tbl_branch,$line->to_branch)."</span>";
      $nestedData[] = "<span ".$color.">".$conss."</span>";
      $nestedData[] = "<span ".$color.">".$icard."</span>";
      $nestedData[] = "<span ".$color.">".$transfer_status."</span>";
      $nestedData[] = "<a href='visit-editf.php?id=".base64_encode(base64_encode(base64_encode($line->id)))."'><i class='fa fa-edit' style='margin-right: 6px;font-size: 16px;'></i> </a>";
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