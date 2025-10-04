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

    $sql=$obj->query("select COUNT(a.id) as num_rows from $tbl_batch as a inner join $tbl_batch_teacher as b on a.id=b.batch_id inner join $tbl_class as c on c.batch_teacher_id=b.id where 1=1 $whr ",$debug=-1);
  
$line=$obj->fetchNextObject($sql);
$totalData=$line->num_rows;
$totalFiltered = $totalData; 



  $sql="select a.*,c.user_id as class_teacher_id,b.subject_id,c.status as class_status, c.date as class_date, c.time_from as class_time_from, c.time_to as class_time_to, c.topic as class_topic, c.sub_topic as class_sub_topic, c.time_taken, c.remark, c.id as class_id from $tbl_batch as a inner join $tbl_batch_teacher as b on a.id=b.batch_id inner join $tbl_class as c on c.batch_teacher_id=b.id where 1=1 $whr";
 
if( !empty($requestData['search']['value']) ) {
    $sql.=" AND ( batch_name LIKE '".$requestData['search']['value']."%' )";
}


$query = $obj->query($sql);
$totalFiltered=$obj->numRows($query);

$requestData['order'][0]['dir']='desc';
$sql.=" ORDER BY c.id desc LIMIT ".$requestData['start']." ,".$requestData['length']."  ";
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
  $edit = '';
  $today = date("Y-m-d");
  if($line->class_date == $today && $line->class_teacher_id == $_SESSION['sess_admin_id']){
    $edit = "<a class='text-primary' acion='javascript:void()' onclick='get_edit({$line->class_id})'><i class='fa fa-edit'></i></a>";
  }
  $class_topic = getNames('name', $tbl_topic, $line->class_topic);
  $class_sub_topic = getNames('name', $tbl_sub_topic, $line->class_sub_topic);
  $nestedData=array();
    $nestedData[] = "<span ".$color.">".$line->id."</span>";
    $nestedData[] = "<span ".$color.">".getField('name',$tbl_branch,$line->branch_id)."</span>";
    $nestedData[] = "<span ".$color.">".$line->batch_name."</span>";
    $nestedData[] = "<span ".$color.">".getField('name',$tbl_exam_type,$line->course_id)."</span>";
    $nestedData[] = "<span ".$color.">".getField('name',$tbl_admin,$line->class_teacher_id)."</span>";
    $nestedData[] = "<span ".$color.">".getField('name',$tbl_subject,$line->subject_id)."</span>";
    $nestedData[] = $line->class_status;
    $nestedData[] = "<span ".$color.">".$line->class_date."</span>";
    $nestedData[] = "<span ".$color.">".$line->class_time_from .' - '. $line->class_time_to ."</span>";
    $nestedData[] = "<span ".$color.">".$class_topic."</span>";
    $nestedData[] = "<span ".$color.">".$class_sub_topic."</span>";
    $nestedData[] = "<span ".$color.">".$timeTaken."</span>";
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