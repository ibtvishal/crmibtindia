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
$whr1 = '';
$todate = date('Y-m-d');
$mtodate = date('Y-m-d' , strtotime(' -1 Days'));

if($_SESSION['whr1']!=''){
  $whr1 = $_SESSION['whr1'];
}
$sql=$obj->query("select COUNT(a.id) as num_rows from $tbl_visit as a where 1=1 $whr1",$debug=-1);

$line=$obj->fetchNextObject($sql);
$totalData=$line->num_rows;
$totalFiltered = $totalData; 


  $sql="select a.* from $tbl_visit as a  where 1=1 $whr1";
if (!empty($requestData['search']['value'])) {
  $searchValue = $requestData['search']['value'];
    $sql .= " AND (a.applicant_name LIKE '{$searchValue}%' ";    
    $sql .= " OR a.applicant_contact_no LIKE '{$searchValue}%' ";
    $sql .= " OR a.id LIKE '{$searchValue}%' ";
    $sql .= " OR a.applicant_alternate_no LIKE '{$searchValue}%')";
  }
  $sql .= " GROUP BY a.id";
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
      $disabled = '';
      $color = '';
      $record = '';
      if($line->welcome_call_status != ''){
        $record = "<a class='text-primary' onclick='getDetail({$line->id})'><i class='fa fa-eye'></i> {$line->welcome_call_status}</a>";
        if($line->welcome_call_status == 'Completed'){
          $disabled = "disabled";
        } 
      }
      if($line->solve == 0){
        if($_SESSION['level_id'] == 1 || $_SESSION['level_id'] == 19){
          $solve = "<a class='btn btn-danger' onclick='warning_solve({$line->id})'>Solve</a>";
        }
      }else{
        $solve = "<a class='text-success'>Solved</a> <br> By: ".getNames('name',$tbl_admin,$line->solved_by)." <br> On: ".date('d-m-Y',strtotime($line->solve_on))." <br> Remark: ".$line->solve_issue_remark;
      }
      $call = "<select class='form-control call_status' data-id='".$line->id."' onchange='changeCallStatus(this.value, ".$line->id.")' $disabled>
                <option value=''>Select Call Status</option>
                <option value='1' ".($line->welcome_call_status=='Completed'?'selected':'').">Connected</option>
                <option value='2'>Not Connected</option>
              </select> $record";
  
      $conss = getNames('name', $tbl_admin, $line->councellor_id);
      $exam = getNames('name', $tbl_exam_type, $line->exam_type);
      $nestedData[] = "<span ".$color.">".$line->id."</span>";
      $nestedData[] = "<span ".$color.">".$line->enrollment_counselor_date."</span>";
      $nestedData[] = "<span ".$color.">".$line->applicant_name."</span>";
      $nestedData[] = "<span ".$color.">".$line->father_name."</span>";
      $nestedData[] = "<span ".$color.">".$line->applicant_contact_no."</span>";
      $nestedData[] = "<span ".$color.">".$exam."</span>";
      $nestedData[] = "<span ".$color.">".getField('name',$tbl_branch,$line->branch_id)."</span>";
      $nestedData[] = "<span ".$color.">".$conss."</span>";
      $nestedData[] = "<span ".$color.">".$call."</span>";
      $nestedData[] = "<span ".$color.">".$solve."</span>";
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