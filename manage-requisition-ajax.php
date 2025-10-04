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

    $sql=$obj->query("select COUNT(id) as num_rows from $tbl_stock_order where 1=1 $whr ",$debug=-1);
  
$line=$obj->fetchNextObject($sql);
$totalData=$line->num_rows;
$totalFiltered = $totalData; 



  $sql="select id, order_id, branch_id, sum(quantity) as sum_qty, sum(total_amount) as total_total_amount,order_status,payment_mode,screenshot,remark from $tbl_stock_order where 1=1 $whr";
 
if( !empty($requestData['search']['value']) ) {
    $sql.=" AND ( batch_name LIKE '".$requestData['search']['value']."%' )";
}
$sql.=" GROUP BY order_id";


$query = $obj->query($sql);
$totalFiltered=$obj->numRows($query);

$requestData['order'][0]['dir']='desc';
$sql.=" ORDER BY id desc LIMIT ".$requestData['start']." ,".$requestData['length']."  ";
// echo $sql;die;

$query = $obj->query($sql);


$data = array();
$i=1;

while($line=$obj->fetchNextObject($query)) { 
  if($line->time_taken!=null){
    if($line->time_taken == 0){
      $timeTaken = 'Merge';
    }else{
      $timeTaken = $line->time_taken.' Minutes';
    }
  }else{
    $timeTaken = '';
  }
  $today = date("Y-m-d");
    $edit = "<a class='text-primary' href='send-requisition.php?id=".base64_encode($line->order_id)."'><i class='fa fa-edit'></i></a>";
  $class_topic = getNames('name', $tbl_topic, $line->class_topic);
  $class_sub_topic = getNames('name', $tbl_sub_topic, $line->class_sub_topic);
  $nestedData=array();
    $nestedData[] = "<span ".$color.">".$line->id."</span>";
    $nestedData[] = "<span ".$color.">".$line->order_id."</span>";
    $nestedData[] = "<span ".$color.">".getField('name',$tbl_branch,$line->branch_id)."</span>";
    $nestedData[] = "<span ".$color.">".$line->sum_qty."</span>";
    $nestedData[] = "<span ".$color.">".$line->total_total_amount."</span>";
    $nestedData[] = "<span ".$color.">".$line->order_status."</span>";
    $nestedData[] = "<span ".$color.">".$line->payment_mode."</span>";
    $nestedData[] =  "<span {$color}>" . ($line->screenshot != '' ? "<a href='uploads/{$line->screenshot}' target='_blank'><img src='uploads/{$line->screenshot}' style='height:50px'>" : '') . "</span>";
    $nestedData[] = "<span ".$color.">".$line->remark."</span>";
    $nestedData[] = "<span ".$color.">".$edit."</span>";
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