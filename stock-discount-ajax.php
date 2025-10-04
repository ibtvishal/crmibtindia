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

    $sql=$obj->query("select COUNT(id) as num_rows from $tbl_stock_discount where 1=1 $whr ",$debug=-1);
  
$line=$obj->fetchNextObject($sql);
$totalData=$line->num_rows;
$totalFiltered = $totalData; 



  $sql="select * from $tbl_stock_discount where 1=1 $whr";
 
if( !empty($requestData['search']['value']) ) {
    $sql.=" AND ( `name` LIKE '".$requestData['search']['value']."%' )";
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
    $checked = ($line->status == "1") ? 'checked' : '';
        $chk = "";
    $chk='';
    $chk = '<div class="material-switch"><input id="someSwitchOptionPrimary'.$i.'" type="checkbox" class="chkstatus" value="'.$tbl_stock_bundle.'"';
    if($line->status=="1"){
      $chk .= 'checked ';
    }
    $chk .= 'onclick="return changeStatusRecord('.$line->id.',this);"/><label for="someSwitchOptionPrimary'.$i.'" class="label-primary"></label></div>';
    $get=$obj->fetchNextObject($obj->query("SELECT * from $tbl_stock_bundle where unique_number={$line->bundle_id}")); 
    $nestedData[] = "<span ".$color.">".$line->id."</span>";
    $nestedData[] = "<span ".$color.">".$get->name."</span>";
    $nestedData[] = "<span ".$color.">".$line->price."</span>";
    $nestedData[] = "<span ".$color.">".$line->discount."</span>";
    $nestedData[] = "<span ".$color.">".$line->net_amount."</span>";
    $nestedData[] = "<span ".$color.">".getField('name',$tbl_branch,$line->branch_id)."</span>";
    $nestedData[] = $chk;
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