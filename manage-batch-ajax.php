<?php
session_start(); 
include("include/config.php");
include("include/functions.php"); 
validate_user();
$requestData= $_REQUEST;
$columns = array(
  0 =>'id'
);
$whr = '';
if($_SESSION['whr']!=''){
  $whr = $_SESSION['whr'];
}

    $sql=$obj->query("select COUNT(a.id) as num_rows from $tbl_batch as a inner join $tbl_batch_teacher as b on a.id=b.batch_id where 1=1 $whr ",$debug=-1);
  
$line=$obj->fetchNextObject($sql);
$totalData=$line->num_rows;
$totalFiltered = $totalData; 



  $sql="select a.* from $tbl_batch as a inner join $tbl_batch_teacher as b on a.id=b.batch_id where 1=1 $whr";
 
if( !empty($requestData['search']['value']) ) {
    $sql.=" AND ( batch_name LIKE '".$requestData['search']['value']."%' )";
}


$sql.=" GROUP BY a.id";
$query = $obj->query($sql);
$totalFiltered=$obj->numRows($query);

$requestData['order'][0]['dir']='desc';
$sql.=" ORDER BY ". $columns[$requestData['order'][0]['column']]."   ".$requestData['order'][0]['dir']."  LIMIT ".$requestData['start']." ,".$requestData['length']."   ";
// echo $sql;die;

$query = $obj->query($sql);


$data = array();
$i=1;
while($line=$obj->fetchNextObject($query)) { 
    $nestedData=array();
    $nestedData[] = "<span ".$color.">".$line->id."</span>";
    $nestedData[] = "<span ".$color.">".getField('name',$tbl_branch,$line->branch_id)."</span>";
    $nestedData[] = "<span ".$color.">".$line->batch_name."</span>";
    $nestedData[] = "<span ".$color.">".date("h:i A", strtotime($line->time_from))."</span>";
    $nestedData[] = "<span ".$color.">".date("h:i A", strtotime($line->time_to))."</span>";
    $nestedData[] = "<span ".$color.">".getField('name',$tbl_exam_type,$line->course_id)."</span>";
    $nestedData[] = "<span ".$color.">".$line->start_date."</span>";
    $nestedData[] = "<span ".$color.">".$line->end_date."</span>";
    $nestedData[] = "<span ".$color."><a href='add-batch.php?id=".base64_encode(base64_encode(base64_encode($line->id)))."' class='text-primary'><i class='fa fa-edit'></i></a></span>";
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