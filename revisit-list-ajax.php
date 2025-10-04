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

  $obj->query("select COUNT(*) as num_rows from $tbl_revisit where 1=1 $whr ",$debug=-1);

$line=$obj->fetchNextObject($sql);
$totalData=$line->num_rows;
$totalFiltered = $totalData; 


  $sql="select * from $tbl_revisit  where 1=1 $whr ";
if (!empty($requestData['search']['value'])) {
  $searchValue = $requestData['search']['value'];
    $sql .= " AND (applicant_name LIKE '{$searchValue}%' ";    
    $sql .= " OR applicant_contact_no LIKE '{$searchValue}%' ";
    $sql .= " OR id LIKE '{$searchValue}%' ";
    $sql .= " OR applicant_alternate_no LIKE '{$searchValue}%')";

}
// echo $sql;die;
$query = $obj->query($sql);
$totalFiltered=$obj->numRows($query);

$requestData['order'][0]['dir']='desc';
   $sql.=" ORDER BY id desc  LIMIT ".$requestData['start']." ,".$requestData['length']."   ";


$query = $obj->query($sql);


$data = array();
$i=1;
while($line=$obj->fetchNextObject($query)) { 
      $nestedData=array();    
         $conss = getNames('name', $tbl_admin, $line->c_id);
      $exam = getNames('name', $tbl_exam_type, $line->exam_type); 
      $new_batch_allocation_time = getNames('batch_name', $tbl_batch, $line->new_batch_allocation_time); 
     
      $nestedData[] = "<span ".$color.">".$line->id."</span>";
      $nestedData[] = "<span ".$color.">".$line->cdate."</span>";
      $nestedData[] = "<span ".$color.">".$line->applicant_name."</span>";
      $nestedData[] = "<span ".$color.">".$line->father_name."</span>";
      $nestedData[] = "<span ".$color.">".$line->applicant_contact_no."</span>";
      $nestedData[] = "<span ".$color.">".$exam."</span>";
      $nestedData[] = "<span ".$color.">".$line->admission_date."</span>";
      $nestedData[] = "<span ".$color.">".$new_batch_allocation_time."</span>";
      $nestedData[] = "<span ".$color.">".$line->class_room_no."</span>";
      if($_SESSION['level_id'] == 1){
      $nestedData[] = "<span ".$color.">".getField('name',$tbl_branch,$line->branch_id)."</span>";
      }
      $nestedData[] = "<span ".$color.">".$conss."</span>";
      if($_SESSION['level_id'] == 1 || $_SESSION['level_id'] == 4 || $_SESSION['level_id'] == 19){
      $nestedData[] = "<a href='visit-add-revisit.php?id=".base64_encode(base64_encode(base64_encode($line->id)))."'><i class='fa fa-edit' style='margin-right: 6px;font-size: 16px;'></i> </a>". $expected_enrollment;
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