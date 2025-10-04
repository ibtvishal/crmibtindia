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

    $sql=$obj->query("select id from $tbl_stock_bundle where 1=1 $whr GROUP BY unique_number",$debug=-1);
  
$line=$obj->numRows($sql);
$totalData=$line;
$totalFiltered = $totalData; 



  $sql="select * from $tbl_stock_bundle where 1=1 $whr";
 
if( !empty($requestData['search']['value']) ) {
    $sql.=" AND ( `name` LIKE '".$requestData['search']['value']."%' )";
}

$sql.=" GROUP BY unique_number";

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
    $get=$obj->query("SELECT * from $tbl_stock_bundle where unique_number={$line->unique_number}"); 
    $cat = [];
    $stock = [];
    while($res = $obj->fetchNextObject($get)){
        $cat[] = getField('name',$tbl_stock_category,$res->category_id);
        $stock[] = getField('name',$tbl_stock,$res->stock_id);
    }
    $checked = ($line->status == "1") ? 'checked' : '';
        $chk = "";
    $chk='';
    $chk = '<div class="material-switch"><input id="someSwitchOptionPrimary'.$i.'" type="checkbox" class="chkstatus" value="'.$tbl_stock_bundle.'"';
    if($line->status=="1"){
      $chk .= 'checked ';
    }
    $chk .= 'onclick="return changeStatusRecord('.$line->unique_number.',this);"/><label for="someSwitchOptionPrimary'.$i.'" class="label-primary"></label></div>';
    $nestedData[] = "<span ".$color.">".$line->id."</span>";
    $nestedData[] = "<span ".$color.">".getField('name',$tbl_bundle_category,$line->bundle_cat_id)."</span>";
    $nestedData[] = "<span ".$color.">".$line->name."</span>";
    $nestedData[] = "<span ".$color.">".implode(', ',$cat)."</span>";
    $nestedData[] = "<span ".$color.">".implode(', ',$stock)."</span>";
    $nestedData[] = "<span ".$color.">".$line->price."</span>";
    $nestedData[] = "<span ".$color.">".$line->language."</span>";
    $nestedData[] = "<span ".$color.">".$line->min_request."</span>";
    $nestedData[] = "<span ".$color."><input type='text' size='5' maxlength='2' value='{$line->displayorder}' onchange='chagnedisplayOrder({$line->id},this.value)'></span>";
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