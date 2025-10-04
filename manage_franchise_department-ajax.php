<?php
session_start(); 
include("include/config.php");
include("include/functions.php"); 
validate_user();
$requestData= $_REQUEST;
$columns = array(
  0 =>'id'
);


    $sql=$obj->query("select COUNT(id) as num_rows from $tbl_franchise_department",$debug=-1);
  
$line=$obj->fetchNextObject($sql);
$totalData=$line->num_rows;
$totalFiltered = $totalData; 



  $sql="select * from $tbl_franchise_department where 1=1";
 
if( !empty($requestData['search']['value']) ) {
    $sql.=" AND ( center_name LIKE '".$requestData['search']['value']."%' 
    OR director_name LIKE '".$requestData['search']['value']."%')";
}


$sql.=" GROUP BY id";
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
    $nestedData[] = "<span ".$color.">".$line->payment_date."</span>";
    $nestedData[] = "<span ".$color.">".$line->license_payment_status."</span>";
    $nestedData[] = "<span ".$color.">".$line->center_name."</span>";
    $nestedData[] = "<span ".$color.">".$line->director_name."</span>";
    $nestedData[] = "<span ".$color.">".$line->contact_number."</span>";
    $nestedData[] = "<span ".$color.">".$line->fms_name."</span>";
    $nestedData[] = "<span ".$color.">".$line->official_email_id."</span>";
    $nestedData[] = "<span ".$color.">".$line->welcome_mail."</span>";
    $nestedData[] = "<span ".$color.">".$line->introductory_calls."</span>";
    $nestedData[] = "<span ".$color.">".$line->franchise_details_form."</span>";
    $nestedData[] = "<span ".$color.">".$line->start_up_kit_status."</span>";
    $nestedData[] = "<span ".$color.">".$line->agreement_status."</span>";
    $nestedData[] = "<span ".$color.">".$line->inspection_form."</span>";
    $nestedData[] = "<span ".$color.">".$line->gmb."</span>";
    $nestedData[] = "<span ".$color.">".$line->website_locator."</span>";
    $nestedData[] = "<span ".$color.">".$line->crm_login."</span>";
    $nestedData[] = "<span ".$color.">".$line->w_app."</span>";
    $nestedData[] = "<span ".$color.">".$line->smart_class."</span>";
    $nestedData[] = "<span ".$color.">".$line->ibt_india_Webpages."</span>";
    $nestedData[] = "<span ".$color.">".$line->hr_recruitment."</span>";
    $nestedData[] = "<span ".$color.">".$line->induction."</span>";
    $nestedData[] = "<span ".$color.">".$line->agreement."</span>";

    $nestedData[] = "<span ".$color."><a href='add_franchise_department.php?id="
        .base64_encode(base64_encode(base64_encode($line->id)))
        ."' class='text-primary'><i class='fa fa-edit'></i></a></span>";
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