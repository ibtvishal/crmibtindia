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

    $sql=$obj->query("select COUNT(id) as num_rows from $tbl_stock_in where 1=1 and type='In'",$debug=-1);
  
$line=$obj->fetchNextObject($sql);
$totalData=$line->num_rows;
$totalFiltered = $totalData; 



  $sql="select * from $tbl_stock_in where 1=1 and type='In'";
 
if( !empty($requestData['search']['value']) ) {
    $sql.=" AND ( batch_name LIKE '".$requestData['search']['value']."%' )";
}

$sql.=" GROUP BY stock_id";

$query = $obj->query($sql);
$totalFiltered=$obj->numRows($query);

$requestData['order'][0]['dir']='desc';
$sql.=" ORDER BY id desc LIMIT ".$requestData['start']." ,".$requestData['length']."   ";
// echo $sql;die;

$query = $obj->query($sql);


$data = array();
$i=1;

while($line=$obj->fetchNextObject($query)) { 
  $nestedData=array();
    $get_in = $obj->fetchNextObject($obj->query("SELECT SUM(quantity) as total_in FROM $tbl_stock_in where stock_id='{$line->stock_id}' and `type`='In'"));
    $get_out = $obj->fetchNextObject($obj->query("SELECT SUM(quantity) as total_out FROM $tbl_stock_in where stock_id='{$line->stock_id}' and `type`='Out'"));
    $nestedData[] = "<span ".$color.">".getField('name',$tbl_stock_category,$line->category_id)."</span>";
    $nestedData[] = "<span ".$color.">".getField('name',$tbl_stock,$line->stock_id)."</span>";
    $nestedData[] = "<span ".$color.">".$get_in->total_in - $get_out->total_out."</span>";
    $nestedData[] = "<span ".$color."><a href='stock-in.php?stock_id={$line->stock_id}'><i class='fa fa-eye'></i></a></span>";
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