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

    $sql=$obj->query("select COUNT(id) as num_rows from $tbl_stock_in where 1=1 $whr ",$debug=-1);
  
$line=$obj->fetchNextObject($sql);
$totalData=$line->num_rows;
$totalFiltered = $totalData; 



  $sql="select * from $tbl_stock_in where 1=1 $whr";
 
if( !empty($requestData['search']['value']) ) {
    $sql.=" AND ( person LIKE '".$requestData['search']['value']."%' )";
}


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
    $nestedData[] = "<span ".$color.">".$line->id."</span>";
    $nestedData[] = "<span ".$color.">".$line->cdate."</span>";
    $nestedData[] = "<span ".$color.">Stock ".$line->type."</span>";
    $nestedData[] = "<span ".$color.">".getField('name',$tbl_stock_category,$line->category_id)."</span>";
    $nestedData[] = "<span ".$color.">".getField('name',$tbl_stock,$line->stock_id)."</span>";
    $nestedData[] = "<span ".$color.">".$line->quantity."</span>";
    $nestedData[] = "<span ".$color.">".getField('name',$tbl_stock_party,$line->stock_in_party_id)."</span>";
    $nestedData[] = "<span ".$color.">".$line->person."</span>";
    // $nestedData[] = "<span ".$color."><a href='javascript:void();' onclick=\"ShowModal({$line->id}, 'Update', '{$line->type}');\"><i class='fa fa-edit'></i></a></span>";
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