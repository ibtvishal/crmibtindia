<?php 
include('include/config.php');
include("include/functions.php");
validate_user();
// error_reporting(E_ALL);
$addtional_role = explode(',',$_SESSION['additional_role']);
if(isset($_GET['meet'])){
    $id = base64_decode(base64_decode(base64_decode($_REQUEST['id'])));
    $obj->query("update $tbl_visit set management_member_status = 1 where id='$id'");
}

if($_REQUEST['userDetails']=='yes'){
    $sql='';
    // echo '<pre>';
    // print_r($_POST);die;
    $applicant_name=$obj->escapestring($_POST['applicant_name']);
    if($applicant_name!=''){
        $sql .= "applicant_name='$applicant_name'";
    }
    
    if(isset($_POST['branch_id'])){
    $branch_id=$obj->escapestring($_POST['branch_id']);
    if($branch_id!=''){
        $sql .= ",branch_id='$branch_id'";
        $obj->query("UPDATE $tbl_lead set branch_id='$branch_id' where (applicant_contact_no in ('{$_REQUEST['applicant_contact_no']}', '{$_REQUEST['applicant_alternate_no']}') or applicant_alternate_no in ('{$_REQUEST['applicant_contact_no']}', '{$_REQUEST['applicant_alternate_no']}'))");
    }
    }
    $telecaller_id=$obj->escapestring($_POST['telecaller_id']);
    if($telecaller_id!=''){
        $sql .= ",telecaller_id='$telecaller_id'";
    }
    $councellor_id=$_POST['councellor_id'];
    if($councellor_id!=''){
        $councellor = implode(',',$councellor_id);
        $sql .= ",councellor_id='$councellor'";
    }
    $father_name=$obj->escapestring($_POST['father_name']);
    if($father_name!=''){
        $sql .= ",father_name='$father_name'";
    }
    $dob=$obj->escapestring($_POST['dob']);
    if($dob!=''){
        $dob = date('Y-m-d',strtotime($dob));
        $sql .= ",dob='$dob'";
    }
    $marital_status=$obj->escapestring($_POST['marital_status']);
    if($marital_status!=''){
        $sql .= ",marital_status='$marital_status'";
    }
    $enquiry_type=$obj->escapestring($_POST['enquiry_type']);
    if($enquiry_type!=''){
        $sql .= ",enquiry_type='$enquiry_type'";
    }
    $applicant_contact_no=$obj->escapestring($_POST['applicant_contact_no']);
    if($applicant_contact_no!='' && $applicant_contact_no!=1000){
        $sql .= ",applicant_contact_no='$applicant_contact_no'";
    }

    
    $applicant_alternate_no=$obj->escapestring($_POST['applicant_alternate_no']);
    if($applicant_alternate_no!=''){
        $sql .= ",applicant_alternate_no='$applicant_alternate_no'";
    }
    
    $state_id=$obj->escapestring($_POST['state_id']);
    if($state_id!=''){
        $sql .= ",state_id='$state_id'";
    }
    $city_id=$obj->escapestring($_POST['city_id']);
    if($city_id!=1000){
        $sql .= ",city_id='$city_id'";
    }
    $email=$obj->escapestring($_POST['email']);
    if($email!=''){
        $sql .= ",email='$email'";
    }

    if(isset($_POST['visa_type']) && count($_POST['visa_type'])>0){
        $visa_type=implode(',',$_POST['visa_type']);
        if($visa_type!=''){
            $sql .= ",visa_type='$visa_type'";
        }
    }
    if(isset($_POST['refuesed_visa_type']) && count($_POST['refuesed_visa_type'])> 0){
        $refuesed_visa_type=implode(',',$_POST['refuesed_visa_type']);
        if($refuesed_visa_type!=''){
            $sql .= ",refuesed_visa_type='$refuesed_visa_type'";
        }
    }
    
    $refuesed_date=$obj->escapestring($_POST['refuesed_date']);
    if($address!=''){
        $sql .= ",refuesed_date='$refuesed_date'";
    }
    $visa_outcome=$obj->escapestring($_POST['visa_outcome']);
    if($visa_outcome!=''){
        $sql .= ",visa_outcome='$visa_outcome'";
    }
    $address=$obj->escapestring($_POST['address']);
    if($address!=''){
        $sql .= ",address='$address'";
    }
    $visa_earlier=$obj->escapestring($_POST['visa_earlier']);
    if($visa_earlier!=''){
        $sql .= ",visa_earlier='$visa_earlier'";
    }
    $earlier_country_id=$obj->escapestring($_POST['earlier_country_id']);
    if($earlier_country_id!=''){
        $sql .= ",earlier_country_id='$earlier_country_id'";
    }

    $pre_country_id=$obj->escapestring($_POST['pre_country_id']);
    if($pre_country_id!=''){
        $sql .= ",pre_country_id='$pre_country_id'";
    }
    
    $pre_state_id=$obj->escapestring($_POST['pre_state_id']);
    if($pre_state_id!=''){
        $sql .= ",pre_state_id='$pre_state_id'";
    }
    $matri_board=$obj->escapestring($_POST['matri_board']);
    if($matri_board!=''){
        $sql .= ",matri_board='$matri_board'";
    }
    $matri_start_year=$obj->escapestring($_POST['matri_start_year']);
    if($matri_start_year!=''){
        $sql .= ",matri_start_year='$matri_start_year'";
    }
    $matri_finish_year=$obj->escapestring($_POST['matri_finish_year']);
    if($matri_finish_year!=''){
        $sql .= ",matri_finish_year='$matri_finish_year'";
    }
    $matri_percentage=$obj->escapestring($_POST['matri_percentage']);
    if($matri_percentage!=''){
        $sql .= ",matri_percentage='$matri_percentage'";
    }
    $matri_backlog=$obj->escapestring($_POST['matri_backlog']);
    if($matri_backlog!=''){
        $sql .= ",matri_backlog='$matri_backlog'";
    }

    $secondary_board=$obj->escapestring($_POST['secondary_board']);
    if($secondary_board!=''){
        $sql .= ",secondary_board='$secondary_board'";
    }
    $secondary_stream=$obj->escapestring($_POST['secondary_stream']);
    if($secondary_stream!=''){
        $sql .= ",secondary_stream='$secondary_stream'";
    }
    $secondary_start_year=$obj->escapestring($_POST['secondary_start_year']);
    if($secondary_start_year!=''){
        $sql .= ",secondary_start_year='$secondary_start_year'";
    }

    $secondary_finish_year=$obj->escapestring($_POST['secondary_finish_year']);
    if($secondary_finish_year!=''){
        $sql .= ",secondary_finish_year='$secondary_finish_year'";
    }
    $secondary_percentage=$obj->escapestring($_POST['secondary_percentage']);
    if($secondary_percentage!=''){
        $sql .= ",secondary_percentage='$secondary_percentage'";
    }
    $secondary_backlog=$obj->escapestring($_POST['secondary_backlog']);
    if($secondary_backlog!=''){
        $sql .= ",secondary_backlog='$secondary_backlog'";
    }
    $diploma_board=$obj->escapestring($_POST['diploma_board']);
    if($diploma_board!=''){
        $sql .= ",diploma_board='$diploma_board'";
    }
    $diploma_stream=$obj->escapestring($_POST['diploma_stream']);
    if($diploma_stream!=''){
        $sql .= ",diploma_stream='$diploma_stream'";
    }
    $diploma_start_year=$obj->escapestring($_POST['diploma_start_year']);
    if($diploma_start_year!=''){
        $sql .= ",diploma_start_year='$diploma_start_year'";
    }
    $diploma_finish_year=$obj->escapestring($_POST['diploma_finish_year']);
    if($diploma_finish_year!=''){
        $sql .= ",diploma_finish_year='$diploma_finish_year'";
    }
    $diploma_percentage=$obj->escapestring($_POST['diploma_percentage']);
    if($diploma_percentage!=''){
        $sql .= ",diploma_percentage='$diploma_percentage'";
    }
    
    $diploma_backlog=$obj->escapestring($_POST['diploma_backlog']);
    if($diploma_backlog!=''){
        $sql .= ",diploma_backlog='$diploma_backlog'";
    }
    $bachelor_board=$obj->escapestring($_POST['bachelor_board']);
    if($bachelor_board!=''){
        $sql .= ",bachelor_board='$bachelor_board'";
    }
    $bachelor_stream=$obj->escapestring($_POST['bachelor_stream']);
    if($bachelor_stream!=''){
        $sql .= ",bachelor_stream='$bachelor_stream'";
    }
    $bachelor_start_year=$obj->escapestring($_POST['bachelor_start_year']);
    if($bachelor_start_year!=''){
        $sql .= ",bachelor_start_year='$bachelor_start_year'";
    }
    $bachelor_finish_year=$obj->escapestring($_POST['bachelor_finish_year']);
    if($bachelor_finish_year!=''){
        $sql .= ",bachelor_finish_year='$bachelor_finish_year'";
    }
    $bachelor_percentage=$obj->escapestring($_POST['bachelor_percentage']);
    if($bachelor_percentage!=''){
        $sql .= ",bachelor_percentage='$bachelor_percentage'";
    }
    $bachelor_backlog=$obj->escapestring($_POST['bachelor_backlog']);
    if($bachelor_backlog!=''){
        $sql .= ",bachelor_backlog='$bachelor_backlog'";
    }
    
    $master_board=$obj->escapestring($_POST['master_board']);
    if($master_board!=''){
        $sql .= ",master_board='$master_board'";
    }
    $master_stream=$obj->escapestring($_POST['master_stream']);
    if($master_stream!=''){
        $sql .= ",master_stream='$master_stream'";
    }
    $master_start_year=$obj->escapestring($_POST['master_start_year']);
    if($master_start_year!=''){
        $sql .= ",master_start_year='$master_start_year'";
    }
    $master_finish_year=$obj->escapestring($_POST['master_finish_year']);
    if($master_finish_year!=''){
        $sql .= ",master_finish_year='$master_finish_year'";
    }
    $master_percentage=$obj->escapestring($_POST['master_percentage']);
    if($master_percentage!=''){
        $sql .= ",master_percentage='$master_percentage'";
    }
    $master_backlog=$obj->escapestring($_POST['master_backlog']);
    if($master_backlog!=''){
        $sql .= ",master_backlog='$master_backlog'";
    }
   
    $available_funds=$obj->escapestring($_POST['available_funds']);
    if($available_funds!=''){
        $sql .= ",available_funds='$available_funds'";
    }
    $source=$obj->escapestring($_POST['source']);
    if($source!=''){
        $sql .= ",source='$source'";
    }
    

    $inital_start_date=$obj->escapestring($_POST['inital_start_date']);
    if($inital_start_date!=''){
        $inital_start_date = date('Y-m-d',strtotime($inital_start_date));
        $sql .= ",inital_start_date='$inital_start_date'";
    }
    $inital_status=$obj->escapestring($_POST['inital_status']);
    if($inital_status!=''){
        $sql .= ",inital_status='$inital_status'";
    }else{
        // $sql .= ",inital_status=0";
    }
    $inital_remarks=$obj->escapestring($_POST['inital_remarks']);
    if($inital_remarks!=''){
        $sql .= ",inital_remarks='$inital_remarks'";
    }else{
        // $sql .= ",inital_remarks=0";
    }

    $current_occupation=$obj->escapestring($_POST['current_occupation']);
    if($current_occupation!=''){
        $sql .= ",current_occupation='$current_occupation'";
    }
    $competitive_exam=$obj->escapestring($_POST['competitive_exam']);
    if($competitive_exam!=''){
        $sql .= ",competitive_exam='$competitive_exam'";
    }
    $coaching_classes=$obj->escapestring($_POST['coaching_classes']);
    if($coaching_classes!=''){
        $sql .= ",coaching_classes='$coaching_classes'";
    }

    // $time_preference=$obj->escapestring($_POST['time_preference']);
    // if($time_preference!=''){
    //     $sql .= ",time_preference='$time_preference'";
    // }
    if(isset($_POST['time_preference']) && count($_POST['time_preference'])> 0){
        $time_preference=implode(',',$_POST['time_preference']);
        if($time_preference!=''){
            $sql .= ",time_preference='$time_preference'";
        }
    }
    // echo 'hi';die;
    if(isset($_POST['exam_type']) && count($_POST['exam_type'])> 0){
        $exam_type=implode(',',$_POST['exam_type']);
        if($exam_type!=''){
            $sql .= ",exam_type='$exam_type'";
        }
    }
    if(isset($_POST['exam_sub_type']) && count($_POST['exam_sub_type'])> 0){
        $exam_sub_type=implode(',',$_POST['exam_sub_type']);
        if($exam_sub_type!=''){
            $sql .= ",exam_sub_type='$exam_sub_type'";
        }
    }
    
    
    $inital_next_followup_date= $obj->escapestring($_POST['inital_next_followup_date']);
    if($inital_next_followup_date!=''){
        $inital_next_followup_date = date('Y-m-d',strtotime($inital_next_followup_date));
        $sql .= ",inital_next_followup_date='$inital_next_followup_date'";
    }
    
    $inital_additional_remarks=$obj->escapestring($_POST['inital_additional_remarks']);
    if($inital_additional_remarks!=''){
        $sql .= ",inital_additional_remarks='$inital_additional_remarks'";
    }
    
    $followup1_start_date=$obj->escapestring($_POST['followup1_start_date']);
    if($followup1_start_date!=''){
        $followup1_start_date = date('Y-m-d',strtotime($followup1_start_date));
        $sql .= ",followup1_start_date='$followup1_start_date'";
    }
    $followup1_status=$obj->escapestring($_POST['followup1_status']);
    if($followup1_status!=''){
        $sql .= ",followup1_status='$followup1_status'";
    }
    $followup1_remarks=$obj->escapestring($_POST['followup1_remarks']);
    if($followup1_remarks!=''){
        $sql .= ",followup1_remarks='$followup1_remarks'";
    }
    $followup1_next_followup_date=$obj->escapestring($_POST['followup1_next_followup_date']);
    if($followup1_next_followup_date!=''){
        $followup1_next_followup_date = date('Y-m-d',strtotime($followup1_next_followup_date));
        $sql .= ",followup1_next_followup_date='$followup1_next_followup_date'";
    }
    
    $followup1_additional_remarks=$obj->escapestring($_POST['followup1_additional_remarks']);
    if($followup1_additional_remarks!=''){
        $sql .= ",followup1_additional_remarks='$followup1_additional_remarks'";
    }
    
    $followup2_start_date=$obj->escapestring($_POST['followup2_start_date']);
    if($followup2_start_date!=''){
        $followup2_start_date = date('Y-m-d',strtotime($followup2_start_date));
        $sql .= ",followup2_start_date='$followup2_start_date'";
    }
    
    $followup2_status=$obj->escapestring($_POST['followup2_status']);
    if($followup2_status!=''){
        $sql .= ",followup2_status='$followup2_status'";
    }
    $followup2_remarks=$obj->escapestring($_POST['followup2_remarks']);
    if($followup2_remarks!=''){
        $sql .= ",followup2_remarks='$followup2_remarks'";
    }
    $followup2_next_followup_date=$obj->escapestring($_POST['followup2_next_followup_date']);
    if($followup2_next_followup_date!=''){
        $followup2_next_followup_date = date('Y-m-d',strtotime($followup2_next_followup_date));
        $sql .= ",followup2_next_followup_date='$followup2_next_followup_date'";
    }
    $followup2_additional_remarks=$obj->escapestring($_POST['followup2_additional_remarks']);
    if($followup2_additional_remarks!=''){
        $sql .= ",followup2_additional_remarks='$followup2_additional_remarks'";
    }
  
  
    $followup3_start_date=$obj->escapestring($_POST['followup3_start_date']);
    if($followup3_start_date!=''){
        $followup3_start_date = date('Y-m-d',strtotime($followup3_start_date));
        $sql .= ",followup3_start_date='$followup3_start_date'";
    }
    $followup3_status=$obj->escapestring($_POST['followup3_status']);
    if($followup3_status!=''){
        $sql .= ",followup3_status='$followup3_status'";
    }
    $followup3_remarks=$obj->escapestring($_POST['followup3_remarks']);
    if($followup3_remarks!=''){
        $sql .= ",followup3_remarks='$followup3_remarks'";
    }
    $followup3_next_followup_date=$obj->escapestring($_POST['followup3_next_followup_date']);
    if($followup3_next_followup_date!=''){
        $followup3_next_followup_date = date('Y-m-d',strtotime($followup3_next_followup_date));
        $sql .= ",followup3_next_followup_date='$followup3_next_followup_date'";
    }
    $followup3_additional_remarks=$obj->escapestring($_POST['followup3_additional_remarks']);
    if($followup3_additional_remarks!=''){
        $sql .= ",followup3_additional_remarks='$followup3_additional_remarks'";
    }
  
  
    $followup4_start_date=$obj->escapestring($_POST['followup4_start_date']);
    if($followup4_start_date!=''){
        $followup4_start_date = date('Y-m-d',strtotime($followup4_start_date));
        $sql .= ",followup4_start_date='$followup4_start_date'";
    }
    $followup4_status=$obj->escapestring($_POST['followup4_status']);
    if($followup4_status!=''){
        $sql .= ",followup4_status='$followup4_status'";
    }
    $followup4_remarks=$obj->escapestring($_POST['followup4_remarks']);
    if($followup4_remarks!=''){
        $sql .= ",followup4_remarks='$followup4_remarks'";
    }
    $followup4_next_followup_date=$obj->escapestring($_POST['followup4_next_followup_date']);
    if($followup4_next_followup_date!=''){
        $followup4_next_followup_date = date('Y-m-d',strtotime($followup4_next_followup_date));
        $sql .= ",followup4_next_followup_date='$followup4_next_followup_date'";
    }
    $followup4_additional_remarks=$obj->escapestring($_POST['followup4_additional_remarks']);
    if($followup4_additional_remarks!=''){
        $sql .= ",followup4_additional_remarks='$followup4_additional_remarks'";
    }
  
  
    $followup5_start_date=$obj->escapestring($_POST['followup5_start_date']);
    if($followup5_start_date!=''){
        $followup5_start_date = date('Y-m-d',strtotime($followup5_start_date));
        $sql .= ",followup5_start_date='$followup5_start_date'";
    }
    $followup5_status=$obj->escapestring($_POST['followup5_status']);
    if($followup5_status!=''){
        $sql .= ",followup5_status='$followup5_status'";
    }
    $followup5_remarks=$obj->escapestring($_POST['followup5_remarks']);
    if($followup5_remarks!=''){
        $sql .= ",followup5_remarks='$followup5_remarks'";
    }
    $followup5_next_followup_date=$obj->escapestring($_POST['followup5_next_followup_date']);
    if($followup5_next_followup_date!=''){
        $followup5_next_followup_date = date('Y-m-d',strtotime($followup5_next_followup_date));
        $sql .= ",followup5_next_followup_date='$followup5_next_followup_date'";
    }
    $followup5_additional_remarks=$obj->escapestring($_POST['followup5_additional_remarks']);
    if($followup5_additional_remarks!=''){
        $sql .= ",followup5_additional_remarks='$followup5_additional_remarks'";
    }
  
  
    $followup6_start_date=$obj->escapestring($_POST['followup6_start_date']);
    if($followup6_start_date!=''){
        $followup6_start_date = date('Y-m-d',strtotime($followup6_start_date));
        $sql .= ",followup6_start_date='$followup6_start_date'";
    }
    $followup6_status=$obj->escapestring($_POST['followup6_status']);
    if($followup6_status!=''){
        $sql .= ",followup6_status='$followup6_status'";
    }
    $followup6_remarks=$obj->escapestring($_POST['followup6_remarks']);
    if($followup6_remarks!=''){
        $sql .= ",followup6_remarks='$followup6_remarks'";
    }
    $followup6_next_followup_date=$obj->escapestring($_POST['followup6_next_followup_date']);
    if($followup6_next_followup_date!=''){
        $followup6_next_followup_date = date('Y-m-d',strtotime($followup6_next_followup_date));
        $sql .= ",followup6_next_followup_date='$followup6_next_followup_date'";
    }
    $followup6_additional_remarks=$obj->escapestring($_POST['followup6_additional_remarks']);
    if($followup6_additional_remarks!=''){
        $sql .= ",followup6_additional_remarks='$followup6_additional_remarks'";
    }
  
  
    $last_followup_start_date=$obj->escapestring($_POST['last_followup_start_date']);
    if($last_followup_start_date!=''){
        $last_followup_start_date = date('Y-m-d',strtotime($last_followup_start_date));
        $sql .= ",last_followup_start_date='$last_followup_start_date'";
    }
    
    $last_followup_status=$obj->escapestring($_POST['last_followup_status']);
    if($last_followup_status!=''){
        $sql .= ",last_followup_status='$last_followup_status'";
    }
    $last_followup_remarks=$obj->escapestring($_POST['last_followup_remarks']);
    if($last_followup_remarks!=''){
        $sql .= ",last_followup_remarks='$last_followup_remarks'";
    }
    $last_followup_next_followup_date=$obj->escapestring($_POST['last_followup_next_followup_date']);
    if($last_followup_next_followup_date!=''){
        $last_followup_next_followup_date = date('Y-m-d',strtotime($last_followup_next_followup_date));
        $sql .= ",last_followup_next_followup_date='$last_followup_next_followup_date'";
    }
    $last_followup_additional_remarks=$obj->escapestring($_POST['last_followup_additional_remarks']);
    if($last_followup_additional_remarks!=''){
        $sql .= ",last_followup_additional_remarks='$last_followup_additional_remarks'";
    }
    $management_member=$obj->escapestring($_POST['management_member']);
    if($management_member!=''){
        $sql .= ",management_member='$management_member'";
        $sql .= ",management_member_status='0'";
        $sql .= ",management_member_date='".date('Y-m-d')."'";
    }
    
    $enquiry_date=$obj->escapestring($_POST['enquiry_date']);
    if($enquiry_date!=''){
        $sql .= ",cdate='$enquiry_date'";
    }
    $university_name=$obj->escapestring($_POST['university_name']);
    if($university_name!=''){
        $sql .= ",university_name='$university_name'";
    }
    $schedule_date_time=$obj->escapestring($_POST['schedule_date_time']);
    if($schedule_date_time!=''){
        $sql .= ",schedule_date_time='$schedule_date_time'";
    }
    $batch_id=$obj->escapestring($_POST['batch_id']);
    if($batch_id!=''){
        $sql .= ",batch_id='$batch_id'";
    }
    $special_remarks=$obj->escapestring($_POST['special_remarks']);
    if($special_remarks!=''){
        $sql .= ",special_remarks='$special_remarks'";
    }else{
        $sql .= ",special_remarks=null";
    }
    if($city_id==1000){
        $city_name=$obj->escapestring($_POST['city_name']);
        $obj->query("insert into tbl_location_cities set name='$city_name',country_id=0,state_id='$state_id'",-1); //die;
        $city_id = $obj->lastInsertedId();
        $sql .= ",city_id='$city_id'";
    }
    $obj->query("update $tbl_visit set $sql where id='".$_REQUEST['id']."'",-1); //die;   
    $insert =  $obj->query("update $tbl_lead set status='0' where applicant_contact_no='$applicant_contact_no' or applicant_alternate_no='$applicant_contact_no' or applicant_contact_no = '$applicant_alternate_no' or applicant_alternate_no = '$applicant_alternate_no'",-1);
    
    if($last_followup_status == 8 || $followup6_status == 8 || $followup5_status == 8 || $followup4_status == 8 || $followup3_status == 8 || $followup2_status == 8 || $followup1_status == 8 || $inital_status == 8){
        $enrollment_counselor_date = date('Y-m-d H:i:s');
        $obj->query("update $tbl_visit set registration_by=null, enrollment_counselor='{$_SESSION['sess_admin_id']}',enrollment_counselor_date='$enrollment_counselor_date' where id='".$_REQUEST['id']."'",-1); //die;   
        // $insert =  $obj->query("update $tbl_lead set last_followup_status='10', last_followup_remarks='enrolled' where applicant_contact_no='$applicant_contact_no' or applicant_alternate_no='$applicant_contact_no' or applicant_contact_no = '$applicant_alternate_no' or applicant_alternate_no = '$applicant_alternate_no'",-1);
    }
    
    if($last_followup_status == 11 || $followup6_status == 11 || $followup5_status == 11 || $followup4_status == 11 || $followup3_status == 11 || $followup2_status == 11 || $followup1_status == 11 || $inital_status == 11){
        $obj->query("update $tbl_visit set registration_by=null where id='".$_REQUEST['id']."'",-1); //die;   
    }
    if($last_followup_status == 10 || $followup6_status == 10 || $followup5_status == 10 || $followup4_status == 10 || $followup3_status == 10 || $followup2_status == 10 || $followup1_status == 10 || $inital_status == 10){
        $registration_date = date('Y-m-d H:i:s');
        $obj->query("update $tbl_visit set registration_by='{$_SESSION['sess_admin_id']}',registration_date='$registration_date' where id='".$_REQUEST['id']."'",-1); //die;   
    }
     //die;   
    

    $vid = $_REQUEST['id'];
    $educationResult = $_POST['education'];
    $empDetailsResult = $_POST['empDetails'];
    $uniRecommendedResult = $_POST['uniRecommended'];
    $courseRecommended = $_POST['courseRecommended'];
    $langDetailsResult = $_POST['langDetails'];
    $examSectionResult = $_POST['exam_section'];
    if ($educationResult!='') {
        if(count($educationResult)>0){
            $sql="delete from $tbl_visit_education where visit_id='".$vid."'"; 
            $obj->query($sql);
            foreach($educationResult as $val){
                $obj->query("insert into $tbl_visit_education set visit_id='$vid', master_board='".$val['master_board']."',master_stream='".$val['master_stream']."',master_start_year='".$val['master_start_year']."',master_finish_year='".$val['master_finish_year']."',master_percentage='".$val['master_percentage']."',master_backlog='".$val['master_backlog']."'",-1);//die;
            }
        }
    }

    if ($empDetailsResult!='') {
        if(count($empDetailsResult)>0){
            $sql="delete from $tbl_visit_employee_details where visit_id='".$vid."'"; 
            $obj->query($sql);
            foreach($empDetailsResult as $val){
                $obj->query("insert into `tbl_visit_employee_details` SET `visit_id`='$vid',`company_name`='".$val['company_name']."',`designation`='".$val['designation']."',`start_date`='".$val['start_date']."',`end_date`='".$val['end_date']."',`last_salary`='".$val['last_salary']."'",-1);//die;
            }
        }
    }

    if ($uniRecommendedResult!='') {
        if(count($uniRecommendedResult)>0){
            $sql="delete from $tbl_visit_university_recommended where visit_id='".$vid."'"; 
            $obj->query($sql);
            foreach($uniRecommendedResult as $val){
                if($val['state_id'] !='' || $val['university_id'] != ''){
                $obj->query("insert into $tbl_visit_university_recommended set visit_id='$vid', state_id='".$val['state_id']."',university_id='".$val['university_id']."',course_id='".$val['course_id']."',intake='".$val['intake']."',year='".$val['year']."'",-1);//die;
                }
            }
        }
    }
    if ($courseRecommended!='') {
        if(count($courseRecommended)>0){
            $sqls="delete from $tbl_visit_course where visit_id='".$vid."'"; 
            $obj->query($sqls);
            foreach($courseRecommended as $val){
                if($val['course_name'] != ''){
                $obj->query("insert into $tbl_visit_course set visit_id='$vid', course_name='".$val['course_name']."'",-1);//die;
                }
            }
        }else{
            $sqls="delete from $tbl_visit_course where visit_id='".$vid."'"; 
            $obj->query($sqls);
        }
    }else{
        $sqls="delete from $tbl_visit_course where visit_id='".$vid."'"; 
        $obj->query($sqls);
    }

    if ($langDetailsResult!='') {
                if(count($langDetailsResult)>0){
                    $sql="delete from $tbl_visit_language_details where visit_id='".$vid."'"; 
                    $obj->query($sql);
                    foreach($langDetailsResult as $val){
                        $obj->query("insert into $tbl_visit_language_details set visit_id='$vid', exam_name='".$val['exam_name']."',lang_listening='".$val['lang_listening']."',lang_reading='".$val['lang_reading']."',lang_writing='".$val['lang_writing']."',lang_speaking='".$val['lang_speaking']."',scrore='".$val['scrore']."',exam_date='".$val['exam_date']."'",-1); //die;
                    }
                }
            }
            if ($examSectionResult!='') {
                if(count($examSectionResult)>0){
                    $sql="delete from $tbl_visit_exam_section where visit_id='".$vid."'"; 
                    $obj->query($sql);
                    foreach($examSectionResult as $val){
                        $esql='';
                        if($val['exam_name']!=''){
                            $esql .= ",exam_name='".$val['exam_name']."'";
                        }
                        if($val['value1']!=''){
                            $esql .= ",value1='".$val['value1']."'";
                        }
                        if($val['value2']!=''){
                            $esql .= ",value2='".$val['value2']."'";
                        }
                        if($val['value3']!=''){
                            $esql .= ",value3='".$val['value3']."'";
                        }
                        if($val['value4']!=''){
                            $esql .= ",value4='".$val['value4']."'";
                        }
                        if($val['scrore']!=''){
                            $esql .= ",scrore='".$val['scrore']."'";
                        }
                        $obj->query("insert into $tbl_visit_exam_section set visit_id='$vid' $esql",-1); //die;
                    }
                }
            }
    $_SESSION['sess_msg']='Thanks for allocating this enquiry to the counsellor';
    @header("location:visit-list.php");
}

if($_REQUEST['submitdemo']=='yes'){
    // echo '<pre>';
    // print_r($_POST);die;
    if ($_POST['demo']!='') {
        if(count($_POST['demo'])>0){
            $obj->query("delete from $tbl_demo where visit_id='".$_REQUEST['visit_id']."'",-1);
        foreach($_POST['demo'] as $key => $res){
                if($res['date_time'] != ''){
                $c = '';
                if($res['date_time'] != ''){
                    $c .= " ,date_time='{$res['date_time']}'"; 
                }
                if($res['subject'] != ''){
                    $c .= " ,subject_id='{$res['subject']}'"; 
                }
                if($res['teacher'] != ''){
                    $c .= " ,teacher_id='{$res['teacher']}'"; 
                }
                if($res['status'] != ''){
                    $c .= " ,status='{$res['status']}'"; 
                }
            
                if($res['remark'] != ''){
                    $c .= " ,remark='{$res['remark']}'"; 
                }
            
                if($res['accept_status'] != ''){
                    $c .= " ,accept_status='{$res['accept_status']}'"; 
                }
                if($res['demo_count'] != ''){
                    $c .= " ,demo_count='{$res['demo_count']}'"; 
                }
            
                $obj->query("insert $tbl_demo set visit_id='".$_REQUEST['visit_id']."', user_id='{$_SESSION['sess_admin_id']}' $c",-1); //die;   
            }
        }
    }
    }
    $_SESSION['sess_msg']='Demo updated successfully..';
    @header("location:visit-list.php");
}
if($_REQUEST['id']!=''){
    $telecaller_id=0;
    $id = base64_decode(base64_decode(base64_decode($_REQUEST['id'])));
    $sql = $obj->query("select * from $tbl_visit where id='$id'");
    $result = $obj->fetchNextObject($sql);
    $enq_id = 1000+$id;
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <?php include('head.php'); ?>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.css" rel="stylesheet">
    <style type="text/css">
    .container1 {
        background: #fff;
        padding: 20px 30px;
        border-radius: 10px;
        /* box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1); */
        width: 100%;
    }

    /* Question Section */
    .question {
        margin-bottom: 20px;
    }

    .question p {
        font-size: 16px;
        font-weight: 600;
        margin-bottom: 10px;
        color: #333;
    }

    /* Custom Radio Button Styling */
    .custom-radio {
        display: inline-block;
        position: relative;
        cursor: pointer;
        margin-right: 10px;
    }

    .custom-radio input {
        display: none;
    }

    .radio-btn {
        display: inline-block;
        padding: 10px 18px;
        border: 2px solid #ccc;
        border-radius: 20px;
        background-color: #fff;
        color: #333;
        font-size: 14px;
        font-weight: 500;
        transition: all 0.3s ease;
        cursor: pointer;
    }

    /* Selected State */
    .custom-radio input:checked+.radio-btn {
        background-color: #007bff;
        color: #fff;
        border-color: #007bff;
        box-shadow: 0 3px 6px rgba(0, 123, 255, 0.3);
    }

    /* Hover Effect */
    .radio-btn:hover {
        border-color: #007bff;
        color: #007bff;
    }

    .removecls {
        position: absolute;
        top: 3px;
        right: 0px;
        font-size: 20px;
    }


    .removeuniclss {
        position: absolute;
        top: 3px;
        right: -12px;
        font-size: 20px;
    }

    .removemastercls {
        position: absolute;
        top: 0px;
        right: 0px;
        font-size: 20px;
    }

    .removeeducatoncls {
        position: absolute;
        top: 52px;
        right: 15px;
        font-size: 20px;
    }

    .counsller_visit {
        background: green;
        padding: 9px 12px;
        border-radius: 3px;
        color: white;
        text-transform: uppercase;
        text-align: center !important;
    }

    .removelangcls {
        position: absolute;
        top: 50px;
        right: 248px;
        font-size: 20px;
    }

    .add-section-removeeducaton {
        position: absolute;
        top: -241px;
        right: 13px;
    }

    @media (max-width: 992px) {
        .text-center-in-mobile-tab {
            text-align: center;
        }
    }

    @media (min-width: 541px) {
        .display-flex {
            display: flex;
        }

        .display-flex .boxing {
            width: 50%;
        }

        .display-flex .boxing1 {
            width: 50%;
            margin-left: 10px;
        }
    }

    @media (max-width: 541px) {
        .display-flex .boxing {
            width: 100%;
        }
    }

    .label-required label.error {
        position: absolute !important;
        bottom: -56px !important;
        width: 12pc !important;
        max-width: 145px !important;
        left: 480px !important;
    }

    @media (max-width: 992px) {
        .label-required label.error {
            position: absolute !important;
            bottom: -280px !important;
            width: 12pc !important;
            max-width: 145px !important;
            left: 0 !important;
        }
    }

    input::-webkit-outer-spin-button,
    input::-webkit-inner-spin-button {
        -webkit-appearance: none;
        margin: 0;
    }

    /* Firefox */
    input[type=number] {
        -moz-appearance: textfield;
    }

    .custom-radio label.error {
        position: absolute !important;
        bottom: -20px !important;
        width: 12pc !important;
        max-width: 145px !important;
    }

    /* Custom Modal Styling */
    .custom-modal {
        padding: 25px;
        background: #ffffff;
        border-radius: 10px;
    }

    /* Title Styling */
    .modal-title {
        font-size: 22px;
        font-weight: bold;
        color: #333;
        margin-bottom: 15px;
    }

    /* Date & Time Styling */
    .enroll-time {
        font-size: 18px;
        font-weight: bold;
        color: #007bff;
        /* Bootstrap primary color */
        margin-bottom: 10px;
    }

    /* Message Styling */
    .modal-message {
        font-size: 16px;
        color: #666;
        line-height: 1.5;
        margin-bottom: 20px;
    }

    /* Warning Text */
    .warning-text {
        color: #dc3545;
        font-weight: bold;
    }

    /* Buttons Container */
    .modal-buttons {
        display: flex;
        justify-content: center;
        gap: 15px;
    }

    /* Decline Button */
    .btn-decline {
        background: #ff5c5c !important;
        color: #fff !important;
        border: none;
        padding: 10px 20px;
        font-size: 16px;
        font-weight: bold;
        border-radius: 5px;
        cursor: pointer;
        transition: 0.3s ease-in-out;
    }

    .btn-decline:hover {
        background: #e04747 !important;
    }

    /* Confirm Button */
    .btn-confirm {
        background: #28a745 !important;
        color: #fff !important;
        border: none;
        padding: 10px 20px;
        font-size: 16px;
        font-weight: bold;
        border-radius: 5px;
        cursor: pointer;
        transition: 0.3s ease-in-out;
    }

    .btn-confirm:hover {
        background: #218838 !important;
    }
    </style>
</head>

<body>
    <div class="preloader-it">
        <div class="la-anim-1"></div>
    </div>
    <div class="wrapper theme-1-active pimary-color-green">
        <?php include("menu.php"); ?>
        <div class="page-wrapper">
            <div class="container">
                <h5 style="color:#2a911d; text-align: center;">
                    <?php echo $_SESSION['sess_msg']; $_SESSION['sess_msg']='';  ?></h5>
                <h5 style="color:red;"><?php echo $_SESSION['sess_msg_error']; $_SESSION['sess_msg_error']='';  ?></h5>
                <div class="student_filter">
                    <h4 class="my-3">
                        <?php
                    if($_REQUEST['id']!=''){?>
                        Edit Visit
                        <?php }else{?>
                        Add Visit
                        <?php }?>

                    </h4>
                    <form method="post" action="" name="visitfrm" id="visitfrm" enctype=multipart/form-data meaning>
                        <input type="hidden" name="userDetails" id="userDetails" value="yes">
                        <input type="hidden" name="id" id="id" value="<?php echo $id ?>">
                        <?php
                        if($_SESSION['level_id'] == 1 || in_array(1,$addtional_role)){
                        ?>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <div class="input-group">
                                        <div class="input-group-addon"><span><i class="fa-solid fa-user"
                                                    style="font-size:15px;"></i></span>&nbsp; <span>Branch</span></div>
                                        <select name="branch_id" id="branch_id" onchange="change_counsellor(this.value)"
                                            class="required form-control">
                                            <option value="">Select Branch</option>
                                            <?php
                                            $csql=$obj->query("select * from $tbl_branch where 1=1 and status=1 group by name",-1);
                                            while($cresult=$obj->fetchNextObject($csql)){?>
                                            <option value="<?php echo $cresult->id ?>"
                                                <?=$cresult->id == $result->branch_id ? 'selected' : ''?>>
                                                <?php echo $cresult->name; ?></option>
                                            <?php } ?>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <!-- <div class="col-md-6">
                                <div class="form-group">
                                    <div class="input-group">
                                        <div class="input-group-addon"><span><i class="fa-solid fa-user"
                                                    style="font-size:15px;"></i></span>&nbsp; <span>Management
                                                Member</span></div>
                                        <select name="management_member" id="management_member" class="form-control">
                                            <option value="">Select Management Member</option>
                                            <?php
                                            $csql=$obj->query("select * from $tbl_admin where 1=1 and status=1 and level_id in (1,19) and id not in (1,182,218,113) and branch_id and FIND_IN_SET(".$result->branch_id.", branch_id) and management_member = 1",-1);
                                            while($cresult=$obj->fetchNextObject($csql)){?>
                                            <option value="<?php echo $cresult->id ?>"
                                                <?=$cresult->id == $result->management_member ? 'selected' : ''?>>
                                                <?php echo $cresult->name; ?></option>
                                            <?php } ?>
                                        </select>
                                    </div>
                                </div>
                            </div> -->
                        </div>
                        <?php } ?>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <div class="input-group">
                                        <div class="input-group-addon"><span><i class="fa-solid fa-user"
                                                    style="font-size:15px;"></i></span> &nbsp; <span>Enquiry ID
                                                &nbsp;&nbsp;&nbsp; &nbsp; &nbsp;&nbsp;&nbsp; &nbsp; &nbsp;</span></div>
                                        <input type="text" class="required form-control" placeholder="Enquiry ID"
                                            name="enquiry_id" id="enquiry_id" value="<?php echo $result->enquiry_id; ?>"
                                            readonly>
                                    </div>
                                </div>
                            </div>
                            <?php
                            if($result->cdate!=''){ 
                                    $cdate = date('Y-m-d H:i:s',strtotime($result->cdate));
                             }else{
                                $cdate = date('Y-m-d H:i:s');
                              }
                            ?>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <div class="input-group">
                                        <div class="input-group-addon"><span><i class="fa-solid fa-user"
                                                    style="font-size:15px;"></i></span>&nbsp; <span>Enquiry
                                                Date&nbsp;&nbsp; &nbsp;
                                                &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</span></div>
                                        <input type="text" class="required form-control" id="datetime_enquiry"
                                            name="enquiry_date" id="enquiry_date" value="<?php echo $cdate ?>">



                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <div class="input-group">
                                        <div class="input-group-addon"><span><i class="fa-solid fa-user"
                                                    style="font-size:15px;"></i></span> &nbsp;
                                            <span>CRM Executive&nbsp;&nbsp;&nbsp; &nbsp; &nbsp;&nbsp;&nbsp; &nbsp;
                                                &nbsp;</span>
                                        </div>

                                        <?php
                                        $get_tel = $obj->query("select * from $tbl_lead where applicant_contact_no in ('".$result->applicant_contact_no."','".$result->applicant_alternate_no."') or applicant_alternate_no in ('".$result->applicant_contact_no."','".$result->applicant_alternate_no."')");
                                            $res_get_tel = $obj->fetchNextObject($get_tel);
                                        ?>
                                        <select name="telecaller_id" id="telecaller_id" class="form-control"
                                            <?php if($res_get_tel->crm_executive_id!='' || $_SESSION['level_id']==4) {?>
                                            disabled <?php } ?>>
                                            <option value="">Telecaller</option>
                                            <?php
                                            
                                          $clSql = $obj->query("select * from $tbl_admin where status=1 and level_id in (4,9) order by name");
                                          while($clResult = $obj->fetchNextObject($clSql)){?>
                                            <option value="<?php echo $clResult->id; ?>"
                                                <?php if($result->telecaller_id==$clResult->id || $res_get_tel->crm_executive_id==$clResult->id){?>
                                                selected <?php } ?>>
                                                <?php echo $clResult->name; ?></option>
                                            <?php }
                                        ?>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <div class="input-group">
                                        <div class="input-group-addon"><span><i class="fa-solid fa-user"
                                                    style="font-size:15px;"></i></span>&nbsp; <span>Councellor
                                                &nbsp;&nbsp;&nbsp;&nbsp; &nbsp;
                                                &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</span></div>
                                        <select name="councellor_id[]" id="councellor_id"
                                            class="required form-control select2" multiple
                                            <?php if($_SESSION['level_id']==4) {?> disabled <?php } ?>>
                                            <option value="">Councellor</option>
                                            <?php
                                            $coun = explode(',',$result->councellor_id);
                                          $clSql = $obj->query("select * from $tbl_admin where status=1 and level_id=4 and FIND_IN_SET($result->branch_id, branch_id) order by name");
                                          while($clResult = $obj->fetchNextObject($clSql)){?>
                                            <option value="<?php echo $clResult->id; ?>"
                                                <?php if(in_array($clResult->id,$coun)){?> selected <?php } ?>>
                                                <?php echo $clResult->name; ?></option>
                                            <?php }
                                        ?>
                                        </select>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <div class="input-group">
                                        <div class="input-group-addon"><span><i class="fa-solid fa-user"
                                                    style="font-size:15px;"></i></span> &nbsp; <span>Applicant Name
                                                &nbsp;</span></div>
                                        <input type="text" class="required form-control" placeholder="Applicant Name"
                                            name="applicant_name" id="applicant_name"
                                            value="<?php echo $result->applicant_name; ?>">
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <div class="input-group">
                                        <div class="input-group-addon"><span><i class="fa-solid fa-user"
                                                    style="font-size:15px;"></i></span>&nbsp; <span>Father
                                                Name&nbsp;&nbsp; &nbsp;
                                                &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</span></div>
                                        <input type="text" class="required form-control" placeholder="Father Name"
                                            name="father_name" id="father_name"
                                            value="<?php echo $result->father_name; ?>">
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <!-- <div class="col-md-6">
                                <div class="form-group">
                                    <div class="input-group">
                                        <div class="input-group-addon"><span><i class="fa-solid fa-calendar"
                                                    style="font-size:15px;"></i></span><span>&nbsp; &nbsp; Date Of Birth
                                                &nbsp; &nbsp;&nbsp;&nbsp;&nbsp;</span></div>
                                        <input type="text" class="required form-control change-date"
                                            placeholder="Date Of Birth" name="dob" id="dob"
                                            value="<?php echo $result->dob; ?>">
                                    </div>
                                </div>
                            </div> -->
                            <div class="col-md-6">
                                <div class="form-group">
                                    <div class="input-group">
                                        <div class="input-group-addon"><span><i class="fa-solid fa-envelope"
                                                    style="font-size:15px;"></i></span><span>&nbsp; &nbsp; Email
                                                &nbsp; &nbsp;&nbsp;&nbsp;&nbsp;</span></div>
                                        <input type="email" class="form-control" placeholder="Email" name="email"
                                            id="email" value="<?php echo $result->email; ?>">
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6" id="">
                                <div class="form-group">
                                    <div class="input-group ">
                                        <div class="input-group-addon "><span><i class="fa-solid fa-phone-volume"
                                                    style="font-size:15px;"></i></span>&nbsp; <span>Phone Number</span>
                                        </div>
                                        <input type="text" class="required form-control" placeholder="Phone Number"
                                            name="applicant_contact_no" id="applicant_contact_no"
                                            value="<?php echo $result->applicant_contact_no; ?>" maxlength="10"
                                            <?=$_SESSION['level_id'] != 1 ? 'readonly' : ''?>>
                                        <span class="text-danger" id="err_applicant_contact_no"></span>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <div class="input-group">
                                        <div class="input-group-addon "><span><i class="fa-solid fa-tty"
                                                    style="font-size:15px;"></i></span> &nbsp; <span>Alternate
                                                Number</span></div>
                                        <input type="text" class="form-control" placeholder="Alternate Number"
                                            name="applicant_alternate_no" id="applicant_alternate_no"
                                            value="<?php echo $result->applicant_alternate_no; ?>" maxlength="10"
                                            <?=$_SESSION['level_id'] != 1 ? 'readonly' : ''?>>
                                        <span class="text-danger" id="err_applicant_alternate_no"></span>
                                        <a href="#" class="text-primary" onclick="same_primary()">Same as Primary
                                            Number</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-<?=$result->enquiry_type == 'Online' ? '3' : '6'?>" style="display:none"
                                id="enquiry_type_div">
                                <div class="form-group">
                                    <div class="input-group">
                                        <div class="input-group-addon"><span><i class="fa-solid fa-question-circle"
                                                    style="font-size:15px;"></i></span>&nbsp; <span>Enquiry Type</span>
                                        </div>
                                        <select name="enquiry_type" class="form-control form-select"
                                            onchange="change_schedule(this.value)">
                                            <option value="">Select Type</option>
                                            <option value="Online"
                                                <?php echo $result->enquiry_type == 'Online' ? 'selected' : ''  ?>>
                                                Online</option>
                                            <option value="Walkin"
                                                <?php echo $result->enquiry_type == 'Walkin' ? 'selected' : ''  ?>>
                                                Walkin</option>
                                            <!-- <option value="Old Walkin"
                                                <?php echo $result->enquiry_type == 'Old Walkin' ? 'selected' : ''  ?>>
                                                Old Walkin</option> -->
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3" id="schedule_date_time_div" style="display:none"
                                <?php if($result->enquiry_type != 'Online'){ echo 'style="display:none"'; }?>>
                                <div class="form-group">
                                    <div class="input-group">
                                        <div class="input-group-addon"><span><i class="fa fa-calendar"
                                                    style="font-size:15px;"></i></span>&nbsp; <span>Schedule</span>
                                        </div>
                                        <input type="datetime-local" style="width:83%;padding:4px"
                                            class="form-control <?php if($result->enquiry_type == 'Online' && $result->councellor_id == null){ echo 'required'; }?>"
                                            name="schedule_date_time" id="schedule_date_time"
                                            value="<?php echo $result->schedule_date_time; ?>"
                                            <?=$result->schedule_date_time != null ? 'disabled' : ''?>>
                                    </div>
                                </div>
                            </div>
                            <!-- <div class="col-md-6">
                                <div class="form-group">
                                    <div class="input-group">
                                        <div class="input-group-addon "><span><i class="fa-solid fa-house"
                                                    style="font-size:15px;"></i></span>&nbsp; <span>Address</span>
                                        </div>
                                        <input type="text" class="form-control" placeholder="Address" name="address"
                                            id="address" value="<?php echo $result->address; ?>">
                                    </div>
                                </div>
                            </div> -->
                        </div>
                        <div class="row " style="margin-bottom:10px;">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <div class="input-group ">
                                        <div class="input-group-addon "><span><i class="fa-solid fa-location-dot"
                                                    style="font-size:15px;"></i></span>
                                            &nbsp; <span>State&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</span></div>
                                        <select class="required form-control" name="state_id" id="mstate_id">
                                            <option value="">Select State</option>
                                            <?php
                                            $i=1;
                                            $sql=$obj->query("select * from $tbl_location_states where 1=1 and status=1 order by name",$debug=-1);
                                            while($line=$obj->fetchNextObject($sql)){?>
                                            <option value="<?php echo $line->id ?>"
                                                <?php if($result->state_id==$line->id){?> selected <?php } ?>>
                                                <?php echo $line->name ?></option>
                                            <?php } ?>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <div class="input-group">
                                        <div class="input-group-addon "> <span><i class="fa-solid fa-city"
                                                    style="font-size:15px;"></i></span> &nbsp; <span>District</span>
                                        </div>
                                        <select class="required form-control" name="city_id" id="city_id">
                                            <option value="">Select District</option>
                                            <?php
                                            $i=1;
                                            $citysql=$obj->query("select * from $tbl_location_cities where 1=1 and status=1 and state_id='".$result->state_id."' order by name",$debug=-1);
                                            while($cityline=$obj->fetchNextObject($citysql)){?>
                                            <option value="<?php echo $cityline->id ?>"
                                                <?php if($result->city_id==$cityline->id){?> selected <?php } ?>>
                                                <?php echo $cityline->name ?></option>
                                            <?php } ?>
                                            <!-- <option value="1000">Other</option> -->
                                        </select>
                                    </div>
                                    <input type="text" name="city_name" id="city_name" value="" class="form-control"
                                        placeholder="Add Your District Here" style="display:none;">
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6" style="display:none">
                                <div class="form-group">
                                    <div class="input-group">
                                        <div class="input-group-addon "> <span><i class="fa-solid fa-globe"
                                                    style="font-size:15px;"></i></span>
                                            <span>Current Occupation</span>
                                        </div>

                                        <select class="form-control" name="current_occupation" id="current_occupation">
                                            <option value="">Select Current Occupation</option>
                                            <option value="Study"
                                                <?=$result->current_occupation == 'Study' ? 'selected' : ''?>>Study
                                            </option>
                                            <option value="Employed"
                                                <?=$result->current_occupation == 'Employed' ? 'selected' : ''?>>
                                                Employed
                                            </option>
                                            <option value="Not Employed"
                                                <?=$result->current_occupation == 'Not Employed' ? 'selected' : ''?>>Not
                                                Employed</option>
                                            <option value="Business"
                                                <?=$result->current_occupation == 'Business' ? 'selected' : ''?>>
                                                Business
                                            </option>
                                            <option value="Profession"
                                                <?=$result->current_occupation == 'Profession' ? 'selected' : ''?>>
                                                Profession</option>

                                        </select>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <div class="input-group">
                                        <div class="input-group-addon "><i class="fa-solid fa-location-crosshairs"
                                                style="font-size:15px;"></i>
                                        </div>
                                        <div class="input-group-addon  space-Alternate space-Alternate">Exam Type
                                        </div>

                                        <select class="required form-control" multiple name="exam_type[]" id="exam_type"
                                            onchange="chagne_exam_sub_type(this.value)">
                                            <option value="">Select Exam Type</option>
                                            <?php
                                                $csql=$obj->query("select * from $tbl_exam_type where 1=1 and status=1 order by displayorder asc",-1);
                                                while($cresult=$obj->fetchNextObject($csql)){
                                                    $exam_types = explode(',',$result->exam_type);
                                                    ?>
                                            <option value="<?php echo $cresult->id ?>"
                                                <?php if(in_array($cresult->id,$exam_types)){?>selected<?php } ?>>
                                                <?php echo $cresult->name; ?></option>
                                            <?php } ?>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <div class="input-group">
                                        <div class="input-group-addon text-uppercase"><i
                                                class="fa-solid fa-location-crosshairs" style="font-size:15px;"></i>
                                        </div>
                                        <div class="input-group-addon  space-Alternate space-Alternate"> Exam Sub Type
                                        </div>
                                        <select class="required form-control" name="exam_sub_type[]" multiple
                                            id="exam_sub_types">
                                            <option value="">Select Exam Sub Type</option>
                                            <?php
                                            foreach($exam_types as $id){
                                                $csql=$obj->query("select * from $tbl_exam_sub_type where 1=1 and exam_type='$id' and status=1 order by displayorder asc",-1);
                                                while($cresult=$obj->fetchNextObject($csql)){
                                                    $exam_sub_types = explode(',',$result->exam_sub_type);
                                                    ?>
                                            <option value="<?php echo $cresult->id ?>"
                                                <?php if(in_array($cresult->id,$exam_sub_types)){?>selected<?php } ?>>
                                                <?php echo $cresult->name; ?></option>
                                            <?php } } ?>
                                        </select>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="row form-group" style="padding: 0 15px">
                            <div>
                                <h6 class="text-center-in-mobile-tab"
                                    style="background:#4b4b4d;padding:5px; color:white; border-radius:5px;">
                                    Educational Details
                                    <!-- <a class="add_master_field_button button"
                                        style="cursor: pointer;color:white;float:right"> Add
                                        More</a> -->
                                </h6>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-3">
                                <div class="form-group">
                                    <P
                                        style="text-align: left; background:#4b4b4d; padding:5px; color:white; border-radius:5px;font-size:x-small">
                                        Last Qualification </P>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <div class="input-group" style="width:100%;">
                                        <select class="required form-control" name="matri_percentage">
                                            <option value="">Select Last Qualification</option>
                                            <option <?=$result->matri_percentage == '10Th' ? 'selected' : ''?>
                                                value="10Th">10Th</option>
                                            <option <?=$result->matri_percentage == '12Th' ? 'selected' : ''?>
                                                value="12Th">12Th</option>
                                            <option <?=$result->matri_percentage == 'Graduation' ? 'selected' : ''?>
                                                value="Graduation">Graduation</option>
                                            <option
                                                <?=$result->matri_percentage == 'Post Graduation' ? 'selected' : ''?>
                                                value="Post Graduation">Post Graduation</option>
                                            <option <?=$result->matri_percentage == 'Diploma' ? 'selected' : ''?>
                                                value="Diploma">Diploma</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <div class="input-group" style="width:100%;">
                                        <select class="required  form-control" name="matri_finish_year"
                                            id="matri_finish_year">
                                            <option value="">Passed Year</option>
                                            <?php
                                            for($i=date('Y')-30; $i <=date('Y'); $i++){?>
                                            <option value="<?php echo $i; ?>"
                                                <?php if($result->matri_finish_year==$i){?> selected <?php } ?>>
                                                <?php echo $i; ?></option>
                                            <?php }?>
                                        </select>
                                    </div>
                                </div>
                            </div>

                        </div>
                        <!-- </div> -->
                        <div class="row form-group" style="padding: 0 15px">
                            <div>
                                <h6 style="background:#4b4b4d;padding:5px; color:white; border-radius:5px;">How Do you
                                    find us?</h6>
                            </div>
                        </div>
                        <div class="row" style="font-size: 11px;">
                            <div class="col-md-3 label-required">
                                <div class="input-group" style="display: flex; align-items: center;">
                                    <input class="required form-check-input" name="source" type="radio" value="Youtube"
                                        <?php if($result->source=='Youtube'){?> checked <?php } ?>>
                                    &nbsp;
                                    <label class="form-check-label" style="margin-top:4px;">
                                        Youtube
                                    </label>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="input-group" style="display: flex; align-items: center;">
                                    <input class="required form-check-input" name="source" type="radio" value="Facebook"
                                        <?php if($result->source=='Facebook'){?> checked <?php } ?>> &nbsp;
                                    <label class="form-check-label" style="margin-top:4px;">
                                        Facebook
                                    </label>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="input-group" style="display: flex; align-items: center;">
                                    <input class="required form-check-input" name="source" type="radio"
                                        value="Instagram" <?php if($result->source=='Instagram'){?> checked <?php } ?>>
                                    &nbsp;
                                    <label class="form-check-label" style="margin-top:4px;">
                                        Instagram
                                    </label>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="input-group" style="display: flex; align-items: center;">
                                    <input class="required form-check-input" name="source" type="radio" value="Google"
                                        <?php if($result->source=='Google'){?> checked <?php } ?>> &nbsp;
                                    <label class="form-check-label" style="margin-top:4px;">
                                        Google
                                    </label>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="input-group" style="display: flex; align-items: center;">
                                    <input class="required form-check-input" name="source" type="radio" value="Website"
                                        <?php if($result->source=='Website'){?> checked <?php } ?>> &nbsp;
                                    <label class="form-check-label" style="margin-top:4px;">
                                        Website
                                    </label>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="input-group" style="display: flex; align-items: center;">
                                    <input class="required form-check-input" name="source" type="radio"
                                        value="Hoarding/Banner" <?php if($result->source=='Hoarding/Banner'){?> checked
                                        <?php } ?>> &nbsp;
                                    <label class="form-check-label" style="margin-top:4px;">
                                        Hoarding/Banner
                                    </label>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="input-group" style="display: flex; align-items: center;">
                                    <input class="required form-check-input" name="source" type="radio" value="Friends"
                                        <?php if($result->source=='Friends'){?> checked <?php } ?>> &nbsp;
                                    <label class="form-check-label" style="margin-top:4px;">
                                        Friends
                                    </label>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="input-group" style="display: flex; align-items: center;">
                                    <input class="required form-check-input" name="source" type="radio" value="Paper Ad"
                                        <?php if($result->source=='Paper Ad'){?> checked <?php } ?>> &nbsp;
                                    <label class="form-check-label" style="margin-top:4px;">
                                        Newspaper Advertisement
                                    </label>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="input-group" style="display: flex; align-items: center;">
                                    <input class="required form-check-input" name="source" type="radio" value="Seminar"
                                        <?php if($result->source=='Seminar'){?> checked <?php } ?>> &nbsp;
                                    <label class="form-check-label" style="margin-top:4px;">
                                        Seminar
                                    </label>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="input-group" style="display: flex; align-items: center;">
                                    <input class="required form-check-input" name="source" type="radio"
                                        value="Relatives" <?php if($result->source=='Relatives'){?> checked <?php } ?>>
                                    &nbsp;
                                    <label class="form-check-label" for="flexCheckChecked" style="margin-top:4px;">
                                        Relatives
                                    </label>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="input-group" style="display: flex; align-items: center;">
                                    <input class="required form-check-input" name="source" type="radio"
                                        value="Seminar/Education Fair"
                                        <?php if($result->source=='Seminar/Education Fair'){?> checked <?php } ?>>
                                    &nbsp;
                                    <label class="form-check-label" for="flexCheckChecked" style="margin-top:4px;">
                                        Seminar/Education Fair
                                    </label>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="input-group" style="display: flex; align-items: center;">
                                    <input class="required form-check-input" name="source" type="radio"
                                        value="Direct Visit" <?php if($result->source=='Direct Visit'){?> checked
                                        <?php } ?>>
                                    &nbsp;
                                    <label class="form-check-label" for="flexCheckChecked" style="margin-top:4px;">
                                        Direct Visit
                                    </label>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="input-group" style="display: flex; align-items: center;">
                                    <input class="required form-check-input" name="source" type="radio"
                                        value="Recommend by other Consultant"
                                        <?php if($result->source=='Recommend by other Consultant'){?> checked
                                        <?php } ?>>
                                    &nbsp;
                                    <label class="form-check-label" for="flexCheckChecked" style="margin-top:4px;">
                                        Recommend by other Consultant
                                    </label>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="input-group" style="display: flex; align-items: center;">
                                    <input class="required form-check-input" name="source" type="radio"
                                        value="Telecalling" <?php if($result->source=='Telecalling'){?> checked
                                        <?php } ?>>
                                    &nbsp;
                                    <label class="form-check-label" for="flexCheckChecked" style="margin-top:4px;">
                                        Telecalling
                                    </label>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="input-group" style="display: flex; align-items: center;">
                                    <input class="required form-check-input" name="source" type="radio"
                                        value="Marketing Executive" <?php if($result->source=='Marketing Executive'){?>
                                        checked <?php } ?>>
                                    &nbsp;
                                    <label class="form-check-label" for="flexCheckChecked" style="margin-top:4px;">
                                        Marketing Executive
                                    </label>
                                </div>
                            </div>
                        </div>

                        <div class="row form-group" style="padding: 0 15px; margin-top: 10px;">
                            <div>
                                <h6 style="background:#4b4b4d;padding:5px; color:white; border-radius:5px;">Some
                                    Questions For You?</h6>
                            </div>
                        </div>

                        <div class="row">
                            <div class="container1">
                                <div class="question">
                                    <p>Have you ever appeared for any competitive exam?</p>
                                    <label class="custom-radio">
                                        <input type="radio" name="competitive_exam" value="Yes"
                                            <?php if($result->competitive_exam=='Yes'){?> checked <?php } ?>>
                                        <span class="radio-btn">Yes</span>
                                    </label>
                                    <label class="custom-radio">
                                        <input type="radio" name="competitive_exam" value="No"
                                            <?php if($result->competitive_exam=='No'){?> checked <?php } ?>>
                                        <span class="radio-btn">No</span>
                                    </label>
                                </div>

                                <div class="question">
                                    <p>Have you taken any coaching classes in the past?</p>
                                    <label class="custom-radio">
                                        <input type="radio" name="coaching_classes" value="Yes"
                                            <?php if($result->coaching_classes=='Yes'){?> checked <?php } ?>>
                                        <span class="radio-btn">Yes</span>
                                    </label>
                                    <label class="custom-radio">
                                        <input type="radio" name="coaching_classes" value="No"
                                            <?php if($result->coaching_classes=='No'){?> checked <?php } ?>>
                                        <span class="radio-btn">No</span>
                                    </label>
                                </div>
                                <div class="question">
                                    <p>Time Preference</p>
                                    <label class="custom-radio">
                                        <?php
                                            $time_preference = explode(',',$result->time_preference);
                                        ?>
                                        <input type="checkbox" class="" required name="time_preference[]"
                                            value="Early Morning"
                                            <?php if(in_array('Early Morning',$time_preference)){?> checked <?php } ?>>
                                        <span class="radio-btn">Early Morning</span>
                                    </label>
                                    <label class="custom-radio">
                                        <input type="checkbox" class="" required name="time_preference[]"
                                            value="Morning" <?php if(in_array('Morning',$time_preference)){?> checked
                                            <?php } ?>>
                                        <span class="radio-btn">Morning</span>
                                    </label>
                                    <label class="custom-radio">
                                        <input type="checkbox" class="" required name="time_preference[]"
                                            value="Afternoon" <?php if(in_array('Afternoon',$time_preference)){?>
                                            checked <?php } ?>>
                                        <span class="radio-btn">Afternoon</span>
                                    </label>
                                    <label class="custom-radio">
                                        <input type="checkbox" class="" required name="time_preference[]"
                                            value="Evening" <?php if(in_array('Evening',$time_preference)){?> checked
                                            <?php } ?>>
                                        <span class="radio-btn">Evening</span>
                                    </label>
                                    <label class="custom-radio">
                                        <input type="checkbox" class="" required name="time_preference[]"
                                            value="Weekend" <?php if(in_array('Weekend',$time_preference)){?> checked
                                            <?php } ?>>
                                        <span class="radio-btn">Weekend</span>
                                    </label>
                                </div>
                            </div>
                        </div>


                        <?php
                        if($_SESSION['level_id'] == 1 || $_SESSION['level_id'] == 4 || $_SESSION['level_id'] == 19){?>
                        <div class="row form-group" style="padding:0 15px;">
                            <div>
                                <h6 class="text-center-in-mobile-tab"
                                    style="background:#4b4b4d;padding:5px; color:white; border-radius:5px;">Counsellor
                                    Remark</h6>
                            </div>
                        </div>
                        <div class="row">
                            <?php
                                    $readonly = '';
                                    $disabled = '';
                                    $readonly1 = 'readonly';
                                    $disabled1 = 'disabled';
                                    $readonly2 = 'readonly';
                                    $disabled2 = 'disabled';
                                    $readonly3 = 'readonly';
                                    $disabled3 = 'disabled';
                                    $readonly4 = 'readonly';
                                    $disabled4 = 'disabled';
                                    $readonly5 = 'readonly';
                                    $disabled5 = 'disabled';
                                    $readonly6 = 'readonly';
                                    $disabled6 = 'disabled';
                                    $readonly7 = 'readonly';
                                    $disabled7 = 'disabled';
                                    $todate = strtotime(date('Y-m-d'));
                                    
                                    if($result->inital_remarks!=0){
                                        $readonly = 'readonly';
                                        $disabled = 'disabled';
                                        $readonly1 = '';
                                        $disabled1 = '';
                                    }

                                    if($result->followup1_remarks!=0){
                                        $readonly = 'readonly';
                                        $disabled = 'disabled';
                                        $readonly1 = 'readonly';
                                        $disabled1 = 'disabled';
                                        $readonly2 = '';
                                        $disabled2 = '';
                                    }

                                    if($result->followup2_remarks!=0){
                                        $readonly = 'readonly';
                                        $disabled = 'disabled';
                                        $readonly1 = 'readonly';
                                        $disabled1 = 'disabled';
                                        $readonly2 = 'readonly';
                                        $disabled2 = 'disabled';
                                        $readonly3 = '';
                                        $disabled3 = '';
                                    }

                                    if($result->followup3_remarks!=0){
                                        $readonly = 'readonly';
                                        $disabled = 'disabled';
                                        $readonly1 = 'readonly';
                                        $disabled1 = 'disabled';
                                        $readonly2 = 'readonly';
                                        $disabled2 = 'disabled';
                                        $readonly3 = 'readonly';
                                        $disabled3 = 'disabled';
                                        $readonly4 = '';
                                        $disabled4 = '';
                                    }

                                    if($result->followup4_remarks!=0){
                                        $readonly = 'readonly';
                                        $disabled = 'disabled';
                                        $readonly1 = 'readonly';
                                        $disabled1 = 'disabled';
                                        $readonly2 = 'readonly';
                                        $disabled2 = 'disabled';
                                        $readonly3 = 'readonly';
                                        $disabled3 = 'disabled';
                                        $readonly4 = 'readonly';
                                        $disabled4 = 'disabled';
                                        $readonly5 = '';
                                        $disabled5 = '';
                                    }
                                    if($result->followup5_remarks!=0){
                                        $readonly = 'readonly';
                                        $disabled = 'disabled';
                                        $readonly1 = 'readonly';
                                        $disabled1 = 'disabled';
                                        $readonly2 = 'readonly';
                                        $disabled2 = 'disabled';
                                        $readonly3 = 'readonly';
                                        $disabled3 = 'disabled';
                                        $readonly4 = 'readonly';
                                        $disabled4 = 'disabled';
                                        $readonly5 = 'readonly';
                                        $disabled5 = 'disabled';
                                        $readonly6 = '';
                                        $disabled6 = '';
                                    }
                                    if($result->followup6_remarks!=0){
                                        $readonly = 'readonly';
                                        $disabled = 'disabled';
                                        $readonly1 = 'readonly';
                                        $disabled1 = 'disabled';
                                        $readonly2 = 'readonly';
                                        $disabled2 = 'disabled';
                                        $readonly3 = 'readonly';
                                        $disabled3 = 'disabled';
                                        $readonly4 = 'readonly';
                                        $disabled4 = 'disabled';
                                        $readonly5 = 'readonly';
                                        $disabled5 = 'disabled';
                                        $readonly6 = 'readonly';
                                        $disabled6 = 'disabled';
                                        $readonly7 = '';
                                        $disabled7 = '';
                                    }


                                    // if($result->inital_status==4){
                                    //     $readonly = '';
                                    //     $disabled = '';
                                    //     $readonly1 = 'readonly';
                                    //     $disabled1 = 'disabled';
                                    //     $readonly2 = 'readonly';
                                    //     $disabled2 = 'disabled';
                                    //     $readonly3 = 'readonly';
                                    //     $disabled3 = 'disabled';
                                    //     $readonly4 = 'readonly';
                                    //     $disabled4 = 'disabled';
                                    // }else if($result->followup1_status==4){
                                    //     $readonly = 'readonly';
                                    //     $disabled = 'disabled';
                                    //     $readonly1 = '';
                                    //     $disabled1 = '';
                                    //     $readonly2 = 'readonly';
                                    //     $disabled2 = 'disabled';
                                    //     $readonly3 = 'readonly';
                                    //     $disabled3 = 'disabled';
                                    //     $readonly4 = 'readonly';
                                    //     $disabled4 = 'disabled';
                                    // }else if($result->followup2_status==4){
                                    // }else if($result->followup3_status==4){
                                    // }else if($result->last_followup_status==4){

                                    // }

                                    if($result->inital_status==8 || $result->followup1_status==8 || $result->followup2_status==8 || $result->followup3_status==8 || $result->followup4_status==8 || $result->followup5_status==8 || $result->followup6_status==8 || $result->last_followup_status==8){
                                        $readonly = 'readonly';
                                        $disabled = 'disabled';
                                        $readonly1 = 'readonly';
                                        $disabled1 = 'disabled';
                                        $readonly2 = 'readonly';
                                        $disabled2 = 'disabled';
                                        $readonly3 = 'readonly';
                                        $disabled3 = 'disabled';
                                        $readonly4 = 'readonly';
                                        $disabled4 = 'disabled';
                                    }
                                    ?>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <div class="input-group-addon  text-upparcase" style="height: 35px; color: #fff;">
                                        Inital remark</div>
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="form-group">
                                    <div class="input-group" style="width:100%;">
                                        <input type="text" name="inital_start_date" <?php if($readonly == ''){ ?>
                                            id="inital_start_date" <?php }?>
                                            value="<?php if($result->inital_start_date != ''){ echo $result->inital_start_date; }else{ echo date('Y-m-d'); }  ?>"
                                            placeholder="Date"
                                            class="<?=$_SESSION['level_id'] == '1' || in_array(1,$addtional_role) ? '' : 'required'?> form-control"
                                            <?php echo $readonly; ?>>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="form-group">
                                    <div class="input-group" style="width:100%;">
                                        <select
                                            class="<?=$_SESSION['level_id'] == '1' || in_array(1,$addtional_role) ? '' : 'required'?> form-control select2"
                                            name="inital_status" id="inital_status"
                                            onchange="change_remark(this.value,'inital_remarks');get_demo(this.value)"
                                            <?php echo $disabled; ?>>
                                            <option value="">Select Status</option>
                                            <?php
                                            $statussql=$obj->query("select * from $tbl_visit_status where 1=1 and status=1 group by name order by displayorder asc",-1);
                                            while($statusResult=$obj->fetchNextObject($statussql)){?>
                                            <option value="<?php echo $statusResult->id ?>"
                                                <?php if($statusResult->id==$result->inital_status){?> selected
                                                <?php } ?>>
                                                <?php echo $statusResult->name; ?></option>
                                            <?php } ?>
                                        </select>


                                    </div>
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="form-group">
                                    <div class="input-group" style="width:100%;">

                                        <select
                                            class="<?=$_SESSION['level_id'] == '1' || in_array(1,$addtional_role) ? '' : 'required'?> form-control select2"
                                            name="inital_remarks" id="inital_remarks" <?php echo $disabled; ?>>
                                            <option value="">Remarks</option>
                                            <?php
                                            if($_REQUEST['id']!='' && $result->inital_status!=0){
                                                $sSql = $obj->query("select * from $tbl_visit_remarks_status where status=1 and stage_id='".$result->inital_status."'",-1); //die();
                                                $cstatusArr = array();
                                                while($sResult = $obj->fetchNextObject($sSql)){?>
                                            <option value="<?php echo $sResult->id; ?>"
                                                <?php if($sResult->id==$result->inital_remarks){?> selected <?php } ?>>
                                                <?php echo $sResult->remarks; ?></option>
                                            <?php }                                            
                                                
                                            }
                                            ?>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="form-group">
                                    <div class="input-group" style="width:100%;">
                                        <input type="text" name="inital_next_followup_date" <?php if($readonly==''){?>
                                            id="inital_next_followup_date" <?php }?> placeholder="Next Follow up Date"
                                            class="form-control"
                                            value="<?php if($result->inital_next_followup_date!=''){ echo date('Y-m-d',strtotime($result->inital_next_followup_date)); }else{ if($readonly==''){ echo date('Y-m-d', strtotime(' + 2 days'));} } ?>"
                                            <?php echo $readonly; ?>>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group" style="width:100%;">
                                    <div class="input-group" style="width:100%;">
                                        <input type="text"
                                            class="form-control <?php if($_SESSION['level_id']!= 1){ if($readonly == ''){ echo 'required' ;} } ?>"
                                            placeholder="Enter Remark" name="inital_additional_remarks"
                                            id="inital_additional_remarks"
                                            value="<?php echo stripslashes($result->inital_additional_remarks); ?>"
                                            <?php echo $readonly; ?>>
                                    </div>
                                </div>
                            </div>
                        </div>




                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <div class="input-group-addon " style="height: 35px; color: #fff;">
                                        Follow up 1</div>
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="form-group">
                                    <?php  
                                    if(empty($result->followup1_start_date)){
                                        if(!empty($result->inital_start_date)){
                                            $followup1_start_date =  date('Y-m-d'); 
                                        }                                                     
                                    }else{
                                        $followup1_start_date =  $result->followup1_start_date; 
                                    }
                                    ?>

                                    <div class="input-group" style="width:100%;">
                                        <input type="text" name="followup1_start_date" <?php if($readonly1==''){?>
                                            id="followup1_start_date" <?php }?>
                                            value="<?php echo $followup1_start_date ?>" placeholder="Date"
                                            class="form-control" <?php echo $readonly1; ?>>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="form-group">
                                    <div class="input-group" style="width:100%;">
                                        <select
                                            class="<?=$_SESSION['level_id'] == '1' || in_array(1,$addtional_role) ? '' : 'required'?> form-control select2"
                                            name="followup1_status" id="followup1_status"
                                            onchange="change_remark(this.value,'followup1_remarks');get_demo(this.value)"
                                            <?php echo $disabled1; ?>>
                                            <option value="">Select Status</option>
                                            <?php
                                            $statussql=$obj->query("select * from $tbl_visit_status where 1=1 and status=1 group by name order by displayorder asc",-1);
                                            while($statusResult=$obj->fetchNextObject($statussql)){?>
                                            <option value="<?php echo $statusResult->id ?>"
                                                <?php if($statusResult->id==$result->followup1_status){?> selected
                                                <?php } ?>>
                                                <?php echo $statusResult->name; ?></option>
                                            <?php } ?>
                                        </select>

                                    </div>
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="form-group">
                                    <div class="input-group" style="width:100%;">
                                        <select
                                            class="<?=$_SESSION['level_id'] == '1' || in_array(1,$addtional_role) ? '' : 'required'?> form-control select2"
                                            name="followup1_remarks" id="followup1_remarks" <?php echo $disabled1; ?>>
                                            <option value="">Remarks</option>
                                            <?php
                                            if($_REQUEST['id']!='' && $result->followup1_remarks!=0){
                                                $sSql = $obj->query("select * from $tbl_visit_remarks_status where status=1 and stage_id='".$result->followup1_status."'",-1); //die();
                                                while($sResult = $obj->fetchNextObject($sSql)){?>
                                            <option value="<?php echo $sResult->id; ?>"
                                                <?php if($sResult->id==$result->followup1_remarks){?> selected
                                                <?php } ?>>
                                                <?php echo $sResult->remarks; ?></option>
                                            <?php }                                            
                                                
                                            }
                                            ?>
                                        </select>

                                    </div>
                                </div>
                            </div>

                            <div class="col-md-2">
                                <div class="form-group">
                                    <div class="input-group" style="width:100%;">
                                        <input type="text" name="followup1_next_followup_date"
                                            <?php if($readonly1==''){?> id="followup1_next_followup_date" <?php }?>
                                            placeholder="Next Follow up Date" class="form-control"
                                            value="<?php if($result->followup1_next_followup_date!=''){ echo date('Y-m-d',strtotime($result->followup1_next_followup_date)); }else{ if($readonly1==''){ echo date('Y-m-d', strtotime(' + 2 days'));} }  ?>"
                                            <?php echo $readonly1; ?>
                                            onchange="change_validation_remark(this.value,'<?=date('Y-m-d', strtotime(' + 2 days'))?>','followup1_additional_remarks')">
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group" style="width:100%;">
                                    <div class="input-group" style="width:100%;">
                                        <input type="text" class="form-control" placeholder="Enter Remark"
                                            name="followup1_additional_remarks" id="followup1_additional_remarks"
                                            value="<?php echo stripslashes($result->followup1_additional_remarks); ?>"
                                            <?php echo $readonly1; ?>>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <div class="input-group-addon " style="height: 35px; color: #fff;">
                                        Follow up 2</div>
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="form-group">
                                    <div class="input-group" style="width:100%;">
                                        <?php  
                                    if(empty($result->followup2_start_date)){
                                        if(!empty($result->followup1_start_date)){
                                            $followup2_start_date =  date('Y-m-d'); 
                                        }             
                                    }else{
                                        $followup2_start_date =  $result->followup2_start_date; 
           
                                    }
                                    ?>
                                        <input type="text" name="followup2_start_date" <?php if($readonly2==''){?>
                                            id="followup2_start_date" <?php }?>
                                            value="<?php echo $followup2_start_date; ?>" placeholder="Date"
                                            class="form-control" <?php echo $readonly2; ?>>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="form-group">
                                    <div class="input-group" style="width:100%;">
                                        <select
                                            class="<?=$_SESSION['level_id'] == '1' || in_array(1,$addtional_role) ? '' : 'required'?> form-control select2"
                                            name="followup2_status" id="followup2_status"
                                            onchange="change_remark(this.value,'followup2_remarks');get_demo(this.value)"
                                            <?php echo $disabled2; ?>>
                                            <option value="">Select Status</option>
                                            <?php
                                            $statussql=$obj->query("select * from $tbl_visit_status where 1=1 and status=1 group by name order by displayorder asc",-1);
                                            while($statusResult=$obj->fetchNextObject($statussql)){?>
                                            <option value="<?php echo $statusResult->id ?>"
                                                <?php if($statusResult->id==$result->followup2_status){?> selected
                                                <?php } ?>>
                                                <?php echo $statusResult->name; ?></option>
                                            <?php } ?>
                                        </select>
                                        <?php
                                        if($_REQUEST['id']!='' && $result->followup2_status!=0 && $disabled2!=''){?>
                                        <input type="hidden" name="followup2_status"
                                            value="<?php echo $result->followup2_status ?>">
                                        <?php }?>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="form-group">
                                    <div class="input-group" style="width:100%;">
                                        <select
                                            class="<?=$_SESSION['level_id'] == '1' || in_array(1,$addtional_role) ? '' : 'required'?> form-control select2"
                                            name="followup2_remarks" id="followup2_remarks" <?php echo $disabled2; ?>>
                                            <option value="">Remarks</option>
                                            <?php
                                            if($_REQUEST['id']!='' && $result->followup2_remarks!=0){
                                                $sSql = $obj->query("select * from $tbl_visit_remarks_status where status=1 and stage_id='".$result->followup2_status."'",-1); //die();
                                                while($sResult = $obj->fetchNextObject($sSql)){?>
                                            <option value="<?php echo $sResult->id; ?>"
                                                <?php if($sResult->id==$result->followup2_remarks){?> selected
                                                <?php } ?>>
                                                <?php echo $sResult->remarks; ?></option>
                                            <?php }                                            
                                                
                                            }
                                            ?>
                                        </select>

                                    </div>
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="form-group">
                                    <div class="input-group" style="width:100%;">
                                        <input type="text" name="followup2_next_followup_date"
                                            <?php if($readonly2==''){?> id="followup2_next_followup_date" <?php }?>
                                            placeholder="Next Follow up Date" class="form-control"
                                            value="<?php if($result->followup2_next_followup_date!=''){ echo date('Y-m-d',strtotime($result->followup2_next_followup_date)); }else{ if($readonly2==''){ echo date('Y-m-d', strtotime(' + 2 days'));} }  ?>"
                                            <?php echo $readonly2; ?>
                                            onchange="change_validation_remark(this.value,'<?=date('Y-m-d', strtotime(' + 2 days'))?>','followup2_additional_remarks')">
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group" style="width:100%;">
                                    <div class="input-group" style="width:100%;">
                                        <input type="text" class="form-control" placeholder="Enter Remark"
                                            name="followup2_additional_remarks" id="followup2_additional_remarks"
                                            value="<?php echo stripslashes($result->followup2_additional_remarks); ?>"
                                            <?php echo $readonly2; ?>>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <div class="input-group-addon " style="height: 35px; color: #fff;">
                                        Follow up 3</div>
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="form-group">
                                    <?php  
                                    if(empty($result->followup3_start_date)){
                                        if(!empty($result->followup2_start_date)){
                                            $followup3_start_date =  date('Y-m-d');
                                        }              
                                    }else{
                                        $followup3_start_date =  $result->followup3_start_date; 
           
                                    }
                                    ?>
                                    <div class="input-group" style="width:100%;">
                                        <input type="text" name="followup3_start_date" <?php if($readonly3==''){?>
                                            id="followup3_start_date" <?php }?>
                                            value="<?php echo $followup3_start_date; ?>" placeholder="Date"
                                            class="form-control" <?php echo $readonly3; ?>>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="form-group">
                                    <div class="input-group" style="width:100%;">
                                        <select
                                            class="<?=$_SESSION['level_id'] == '1' || in_array(1,$addtional_role) ? '' : 'required'?> form-control select2"
                                            name="followup3_status" id="followup3_status"
                                            onchange="change_remark(this.value,'followup3_remarks');get_demo(this.value)"
                                            <?php echo $disabled3; ?>>
                                            <option value="">Select Status</option>
                                            <?php
                                            $statussql=$obj->query("select * from $tbl_visit_status where 1=1 and status=1 group by name order by displayorder asc",-1);
                                            while($statusResult=$obj->fetchNextObject($statussql)){?>
                                            <option value="<?php echo $statusResult->id ?>"
                                                <?php if($statusResult->id==$result->followup3_status){?> selected
                                                <?php } ?>>
                                                <?php echo $statusResult->name; ?></option>
                                            <?php } ?>
                                        </select>

                                    </div>
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="form-group">
                                    <div class="input-group" style="width:100%;">
                                        <select
                                            class="<?=$_SESSION['level_id'] == '1' || in_array(1,$addtional_role) ? '' : 'required'?> form-control select2"
                                            name="followup3_remarks" id="followup3_remarks" <?php echo $disabled3; ?>>
                                            <option value="">Remarks</option>
                                            <?php
                                            if($_REQUEST['id']!='' && $result->followup3_remarks!=0){
                                                $sSql = $obj->query("select * from $tbl_visit_remarks_status where status=1 and stage_id='".$result->followup3_status."'",-1); //die();
                                                while($sResult = $obj->fetchNextObject($sSql)){?>
                                            <option value="<?php echo $sResult->id; ?>"
                                                <?php if($sResult->id==$result->followup3_remarks){?> selected
                                                <?php } ?>>
                                                <?php echo $sResult->remarks; ?></option>
                                            <?php }                                            
                                                
                                            }
                                            ?>
                                        </select>

                                    </div>
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="form-group">
                                    <div class="input-group" style="width:100%;">
                                        <input type="text" name="followup3_next_followup_date"
                                            <?php if($readonly3==''){?> id="followup3_next_followup_date" <?php }?>
                                            placeholder="Next Follow up Date" class="form-control"
                                            value="<?php if($result->followup3_next_followup_date!=''){ echo date('Y-m-d',strtotime($result->followup3_next_followup_date)); }else{ if($readonly3==''){ echo date('Y-m-d', strtotime(' + 2 days'));} }  ?>"
                                            <?php echo $readonly3; ?>
                                            onchange="change_validation_remark(this.value,'<?=date('Y-m-d', strtotime(' + 2 days'))?>','followup3_additional_remarks')">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group" style="width:100%;">
                                    <div class="input-group" style="width:100%;">
                                        <input type="text" class="form-control" placeholder="Enter Remark"
                                            name="followup3_additional_remarks" id="followup3_additional_remarks"
                                            value="<?php echo stripslashes($result->followup3_additional_remarks); ?>"
                                            <?php echo $readonly3; ?>>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <div class="input-group-addon" style="height: 35px; color: #fff;">
                                        Follow up 4</div>
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="form-group">
                                    <?php  
                                    if(empty($result->followup4_start_date)){
                                        if(!empty($result->followup3_start_date)){
                                            $followup4_start_date =  date('Y-m-d');
                                        }              
                                    }else{
                                        $followup4_start_date =  $result->followup4_start_date; 
           
                                    }
                                    ?>
                                    <div class="input-group" style="width:100%;">
                                        <input type="text" name="followup4_start_date" <?php if($readonly4==''){?>
                                            id="followup4_start_date" <?php }?>
                                            value="<?php echo $followup4_start_date; ?>" placeholder="Date"
                                            class="form-control" <?php echo $readonly4; ?>>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="form-group">
                                    <div class="input-group" style="width:100%;">
                                        <select
                                            class="<?=$_SESSION['level_id'] == '1' || in_array(1,$addtional_role) ? '' : 'required'?> form-control select2"
                                            name="followup4_status" id="followup4_status"
                                            onchange="change_remark(this.value,'followup4_remarks');get_demo(this.value)"
                                            <?php echo $disabled4; ?>>
                                            <option value="">Select Status</option>
                                            <?php
                                            $statussql=$obj->query("select * from $tbl_visit_status where 1=1 and status=1 group by name order by displayorder asc",-1);
                                            while($statusResult=$obj->fetchNextObject($statussql)){?>
                                            <option value="<?php echo $statusResult->id ?>"
                                                <?php if($statusResult->id==$result->followup4_status){?> selected
                                                <?php } ?>>
                                                <?php echo $statusResult->name; ?></option>
                                            <?php } ?>
                                        </select>

                                    </div>
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="form-group">
                                    <div class="input-group" style="width:100%;">
                                        <select
                                            class="<?=$_SESSION['level_id'] == '1' || in_array(1,$addtional_role) ? '' : 'required'?> form-control select2"
                                            name="followup4_remarks" id="followup4_remarks" <?php echo $disabled4; ?>>
                                            <option value="">Remarks</option>
                                            <?php
                                            if($_REQUEST['id']!='' && $result->followup4_remarks!=0){
                                                $sSql = $obj->query("select * from $tbl_visit_remarks_status where status=1 and stage_id='".$result->followup4_status."'",-1); //die();
                                                while($sResult = $obj->fetchNextObject($sSql)){?>
                                            <option value="<?php echo $sResult->id; ?>"
                                                <?php if($sResult->id==$result->followup4_remarks){?> selected
                                                <?php } ?>>
                                                <?php echo $sResult->remarks; ?></option>
                                            <?php }                                            
                                                
                                            }
                                            ?>
                                        </select>

                                    </div>
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="form-group">
                                    <div class="input-group" style="width:100%;">
                                        <input type="text" name="followup4_next_followup_date"
                                            <?php if($readonly4==''){?> id="followup4_next_followup_date" <?php }?>
                                            placeholder="Next Follow up Date" class="form-control"
                                            value="<?php if($result->followup4_next_followup_date!=''){ echo date('Y-m-d',strtotime($result->followup4_next_followup_date)); }else{ if($readonly4==''){ echo date('Y-m-d', strtotime(' + 2 days'));} }  ?>"
                                            <?php echo $readonly4; ?>
                                            onchange="change_validation_remark(this.value,'<?=date('Y-m-d', strtotime(' + 2 days'))?>','followup4_additional_remarks')">
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group" style="width:100%;">
                                    <div class="input-group" style="width:100%;">
                                        <input type="text" class="form-control" placeholder="Enter Remark"
                                            name="followup4_additional_remarks" id="followup4_additional_remarks"
                                            value="<?php echo stripslashes($result->followup4_additional_remarks); ?>"
                                            <?php echo $readonly4; ?>>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <div class="input-group-addon" style="height: 35px; color: #fff;">
                                        Follow up 5</div>
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="form-group">
                                    <?php  
                                    if(empty($result->followup5_start_date)){
                                        if(!empty($result->followup4_start_date)){
                                            $followup5_start_date =  date('Y-m-d');
                                        }              
                                    }else{
                                        $followup5_start_date =  $result->followup5_start_date; 
                                    }
                                    ?>
                                    <div class="input-group" style="width:100%;">
                                        <input type="text" name="followup5_start_date" <?php if($readonly5==''){?>
                                            id="followup5_start_date" <?php }?>
                                            value="<?php echo $followup5_start_date; ?>" placeholder="Date"
                                            class="form-control" <?php echo $readonly5; ?>>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="form-group">
                                    <div class="input-group" style="width:100%;">
                                        <select
                                            class="<?=$_SESSION['level_id'] == '1' || in_array(1,$addtional_role) ? '' : 'required'?> form-control select2"
                                            name="followup5_status" id="followup5_status"
                                            onchange="change_remark(this.value,'followup5_remarks');get_demo(this.value)"
                                            <?php echo $disabled5; ?>>
                                            <option value="">Select Status</option>
                                            <?php
                                            $statussql=$obj->query("select * from $tbl_visit_status where 1=1 and status=1 group by name order by displayorder asc",-1);
                                            while($statusResult=$obj->fetchNextObject($statussql)){?>
                                            <option value="<?php echo $statusResult->id ?>"
                                                <?php if($statusResult->id==$result->followup5_status){?> selected
                                                <?php } ?>>
                                                <?php echo $statusResult->name; ?></option>
                                            <?php } ?>
                                        </select>

                                    </div>
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="form-group">
                                    <div class="input-group" style="width:100%;">
                                        <select
                                            class="<?=$_SESSION['level_id'] == '1' || in_array(1,$addtional_role) ? '' : 'required'?> form-control select2"
                                            name="followup5_remarks" id="followup5_remarks" <?php echo $disabled5; ?>>
                                            <option value="">Remarks</option>
                                            <?php
                                            if($_REQUEST['id']!='' && $result->followup5_remarks!=0){
                                                $sSql = $obj->query("select * from $tbl_visit_remarks_status where status=1 and stage_id='".$result->followup5_status."'",-1); //die();
                                                while($sResult = $obj->fetchNextObject($sSql)){?>
                                            <option value="<?php echo $sResult->id; ?>"
                                                <?php if($sResult->id==$result->followup5_remarks){?> selected
                                                <?php } ?>>
                                                <?php echo $sResult->remarks; ?></option>
                                            <?php }                                            
                                                
                                            }
                                            ?>
                                        </select>

                                    </div>
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="form-group">
                                    <div class="input-group" style="width:100%;">
                                        <input type="text" name="followup5_next_followup_date"
                                            <?php if($readonly5==''){?> id="followup5_next_followup_date" <?php }?>
                                            placeholder="Next Follow up Date" class="form-control"
                                            value="<?php if($result->followup5_next_followup_date!=''){ echo date('Y-m-d',strtotime($result->followup5_next_followup_date)); }else{ if($readonly5==''){ echo date('Y-m-d', strtotime(' + 2 days'));} }  ?>"
                                            <?php echo $readonly5; ?>
                                            onchange="change_validation_remark(this.value,'<?=date('Y-m-d', strtotime(' + 2 days'))?>','followup5_additional_remarks')">
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group" style="width:100%;">
                                    <div class="input-group" style="width:100%;">
                                        <input type="text" class="form-control" placeholder="Enter Remark"
                                            name="followup5_additional_remarks" id="followup5_additional_remarks"
                                            value="<?php echo stripslashes($result->followup5_additional_remarks); ?>"
                                            <?php echo $readonly5; ?>>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <div class="input-group-addon" style="height: 35px; color: #fff;">
                                        Follow up 6</div>
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="form-group">
                                    <?php  
                                    if(empty($result->followup6_start_date)){
                                        if(!empty($result->followup5_start_date)){
                                            $followup6_start_date =  date('Y-m-d');
                                        }              
                                    }else{
                                        $followup6_start_date =  $result->followup6_start_date; 
           
                                    }
                                    ?>
                                    <div class="input-group" style="width:100%;">
                                        <input type="text" name="followup6_start_date" <?php if($readonly6==''){?>
                                            id="followup6_start_date" <?php }?>
                                            value="<?php echo $followup6_start_date; ?>" placeholder="Date"
                                            class="form-control" <?php echo $readonly6; ?>>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="form-group">
                                    <div class="input-group" style="width:100%;">
                                        <select
                                            class="<?=$_SESSION['level_id'] == '1' || in_array(1,$addtional_role) ? '' : 'required'?> form-control select2"
                                            name="followup6_status" id="followup6_status"
                                            onchange="change_remark(this.value,'followup6_remarks');get_demo(this.value)"
                                            <?php echo $disabled6; ?>>
                                            <option value="">Select Status</option>
                                            <?php
                                            $statussql=$obj->query("select * from $tbl_visit_status where 1=1 and status=1 group by name order by displayorder asc",-1);
                                            while($statusResult=$obj->fetchNextObject($statussql)){?>
                                            <option value="<?php echo $statusResult->id ?>"
                                                <?php if($statusResult->id==$result->followup6_status){?> selected
                                                <?php } ?>>
                                                <?php echo $statusResult->name; ?></option>
                                            <?php } ?>
                                        </select>

                                    </div>
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="form-group">
                                    <div class="input-group" style="width:100%;">
                                        <select
                                            class="<?=$_SESSION['level_id'] == '1' || in_array(1,$addtional_role) ? '' : 'required'?> form-control select2"
                                            name="followup6_remarks" id="followup6_remarks" <?php echo $disabled6; ?>>
                                            <option value="">Remarks</option>
                                            <?php
                                            if($_REQUEST['id']!='' && $result->followup6_remarks!=0){
                                                $sSql = $obj->query("select * from $tbl_visit_remarks_status where status=1 and stage_id='".$result->followup6_status."'",-1); //die();
                                                while($sResult = $obj->fetchNextObject($sSql)){?>
                                            <option value="<?php echo $sResult->id; ?>"
                                                <?php if($sResult->id==$result->followup6_remarks){?> selected
                                                <?php } ?>>
                                                <?php echo $sResult->remarks; ?></option>
                                            <?php }                                            
                                                
                                            }
                                            ?>
                                        </select>

                                    </div>
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="form-group">
                                    <div class="input-group" style="width:100%;">
                                        <input type="text" name="followup6_next_followup_date"
                                            <?php if($readonly6==''){?> id="followup6_next_followup_date" <?php }?>
                                            placeholder="Next Follow up Date" class="form-control"
                                            value="<?php if($result->followup6_next_followup_date!=''){ echo date('Y-m-d',strtotime($result->followup6_next_followup_date)); }else{ if($readonly6==''){ echo date('Y-m-d', strtotime(' + 2 days'));} }  ?>"
                                            <?php echo $readonly6; ?>
                                            onchange="change_validation_remark(this.value,'<?=date('Y-m-d', strtotime(' + 2 days'))?>','followup6_additional_remarks')">
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group" style="width:100%;">
                                    <div class="input-group" style="width:100%;">
                                        <input type="text" class="form-control" placeholder="Enter Remark"
                                            name="followup6_additional_remarks" id="followup6_additional_remarks"
                                            value="<?php echo stripslashes($result->followup6_additional_remarks); ?>"
                                            <?php echo $readonly6; ?>>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <div class="input-group-addon text-uppercase" style="height: 35px; color: #fff;">
                                        Last Follow up</div>
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="form-group">
                                    <?php  
                                        if(empty($result->last_followup_start_date)){
                                            if(!empty($result->followup6_start_date)){
                                                $last_followup_start_date =  date('Y-m-d');              
                                            }
                                        }else{
                                            $last_followup_start_date =  $result->last_followup_start_date; 
               
                                        }
                                        ?>
                                    <div class="input-group" style="width:100%;">
                                        <input type="text" name="last_followup_start_date" id="last_followup_start_date"
                                            value="<?php echo $last_followup_start_date; ?>" placeholder="Date"
                                            class="form-control change_required" <?php echo $readonly7; ?>>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="form-group">
                                    <div class="input-group lebel-intial-date" style="width:100%;">
                                        <select class="form-control select2 change_required" name="last_followup_status"
                                            onchange="change_remark(this.value,'last_followup_remarks');get_demo(this.value)"
                                            id="last_followup_status" <?php echo $disabled7; ?>>
                                            <option value="">Select Status</option>
                                            <?php
                                            $statussql=$obj->query("select * from $tbl_visit_status where 1=1 and status=1 group by name order by displayorder asc",-1);
                                            while($statusResult=$obj->fetchNextObject($statussql)){?>
                                            <option value="<?php echo $statusResult->id ?>"
                                                <?php if($statusResult->id==$result->last_followup_status){?> selected
                                                <?php } ?>><?php echo $statusResult->name; ?></option>
                                            <?php } ?>
                                        </select>

                                    </div>
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="form-group">
                                    <div class="input-group lebel-intial-date" style="width:100%;">
                                        <select class="form-control select2 change_required"
                                            name="last_followup_remarks" id="last_followup_remarks"
                                            <?php echo $disabled7; ?>>
                                            <option value="">Remarks </option>
                                            <?php
                                            if($_REQUEST['id']!='' && $result->last_followup_remarks!=0){
                                                $sSql = $obj->query("select * from $tbl_visit_remarks_status where status=1 and stage_id='".$result->last_followup_status."'",-1); //die();
                                                while($sResult = $obj->fetchNextObject($sSql)){?>
                                            <option value="<?php echo $sResult->id; ?>"
                                                <?php if($sResult->id==$result->last_followup_remarks){?> selected
                                                <?php } ?>>
                                                <?php echo $sResult->remarks; ?></option>
                                            <?php }                                            
                                                
                                            }
                                            ?>
                                        </select>

                                    </div>
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="form-group">
                                    <div class="input-group" style="width:100%;">
                                        <input type="text" name="last_followup_next_followup_date"
                                            <?php if($readonly7==''){?> id="last_followup_next_followup_date" <?php }?>
                                            placeholder="Last Follow up Date"
                                            class="form-control change-date  change_required <?php if($readonly7==''){?> required <?php }?>"
                                            value="<?php if($result->last_followup_next_followup_date!=''){ echo date('Y-m-d',strtotime($result->last_followup_next_followup_date)); } ?>"
                                            <?php echo $readonly7; ?>>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group" style="width:100%;">
                                    <div class="input-group" style="width:100%;">
                                        <input type="text" class="form-control" placeholder="ENTER REMARK"
                                            name="last_followup_additional_remarks"
                                            id="last_followup_additional_remarks"
                                            value="<?php echo stripslashes($result->last_followup_additional_remarks); ?>"
                                            <?php echo $readonly7; ?>>
                                    </div>
                                </div>
                            </div>
                        </div>

                           <div class="modal fade" id="show_enrolled_popup" tabindex="-1" role="dialog"
                            aria-labelledby="applicationPassModalLabeladd" aria-hidden="true">
                            <div class="modal-dialog" role="document">

                                <div class="modal-content">
                                    <div class="modal-body custom-modal text-center">
                                        <h4 class="modal-title">📌 Enrolled</h4>
                                        <p class="enroll-time">
                                            <strong>Enrolled Date & Time:</strong>
                                            <span id="now_date_time"></span>
                                        </p>
                                        <p class="modal-message">
                                            Are you sure you want to move this student to enrollment?
                                            <br>
                                            <strong class="warning-text">You cannot undo the same</strong>
                                        </p>
                                        <select name="batch_id" id="batch_id" class='form-control'>
                                            <option value="">Select Batch</option>
                                            <?php
                                             $get_batch=$obj->query("select a.* from $tbl_batch as a inner join $tbl_batch_teacher as b on a.id=b.batch_id where 1=1 and a.branch_id='{$result->branch_id}' and b.status='Start Batch' group by a.id",$debug=-1);
                                             while($res_batch = $obj->fetchNextObject($get_batch)){
                                                ?>
                                                <option value="<?=$res_batch->id?>"><?=$res_batch->batch_name?></option>
                                                <?php
                                             }
                                            ?>
                                        </select>
                                        <div class="modal-buttons mt-30">
                                            <button type="button" class="btn btn-decline"
                                                data-dismiss="modal">No</button>
                                            <button class="btn btn-confirm" type="button" onclick="final_submit()">Yes,
                                                Confirm</button>
                                        </div>
                                    </div>

                                </div>
                            </div>
                        </div>
                        <?php }?>
                        <?php
                        if($_SESSION['level_id'] != 9){
                        ?>
                        <div class="row">
                            <div class="add_stdnt_btn">
                                <button type="button" onclick="submit_form1()" id="submitbtn" class="btn mr-10 mb-30"><?php
                        if(!in_array(1,$addtional_role)){?> Submit
                                    <?php }else{ if($result->councellor_id == ''){ ?>Assign Enquiry to consellor
                                    <?php }else{ echo "Reassign Enquiry to consellor"; } }?></button>
                            </div>
                        </div>
                        <?php } ?>
                    </form>

                    <form action="" method="post">
                        <input type="hidden" name="submitdemo" id="submitdemo" value="yes">
                        <input type="hidden" name="visit_id" id="visit_id"
                            value="<?php echo base64_decode(base64_decode(base64_decode($_REQUEST['id']))); ?>">
                        <div class="row form-group" style="padding: 0 15px">
                            <div>
                                <h6 class="text-center-in-mobile-tab"
                                    style="background:#4b4b4d;padding:5px; color:white; border-radius:5px;">
                                    Demo
                                    <a class="add_master_field_button button"
                                        style="cursor: pointer;color:white;float:right"> Add More</a>
                                </h6>
                            </div>
                        </div>
                        <div id="masterDetails_add" style="position:relative">
                            <?php
                            $c_demo = 1;
                            $count_demo = 0;
                            $id = base64_decode(base64_decode(base64_decode($_REQUEST['id'])));
                            ?>
                            <?php
                            $gets = $obj->query("SELECT * FROM $tbl_demo where visit_id='$id'");
                            if($obj->numRows($gets) > 0){
                            while($ress = $obj->fetchNextObject($gets)){
                            $count_demo = 1;
                                ?>
                            <div class="row">
                                <div class="col-md-2">
                                    <div class="form-group">
                                        <P
                                            style="text-align: left; background:#4b4b4d; padding:5px; color:white; border-radius:5px;">
                                            Demo <?=$c_demo?> </P>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="form-group">
                                        <div class="input-group" style="width:100%;">
                                            <input type="hidden" name="demo[<?=$c_demo?>][demo_count]"
                                                value="<?=$ress->demo_count?>">
                                            <input type="datetime-local" name="demo[<?=$c_demo?>][date_time]"
                                                class="form-control" style="width:80%" value="<?=$ress->date_time?>">
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="form-group">
                                        <div class="input-group" style="width:100%;">
                                            <select name="demo[<?=$c_demo?>][subject]" class="form-control"
                                                onchange="get_teacher(this.value,<?=$result->branch_id?>,<?=$c_demo?>)">
                                                <option value="">Select Subject</option>
                                                <?php
                                                $get = $obj->query("select * from $tbl_subject where status=1");
                                                while($res = $obj->fetchNextObject($get)){
                                                    ?>
                                                <option value="<?=$res->id?>"
                                                    <?=$ress->subject_id == $res->id ? 'selected' : ''?>><?=$res->name?>
                                                </option>
                                                <?php } ?>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="form-group">
                                        <div class="input-group" style="width:100%;">
                                            <select name="demo[<?=$c_demo?>][teacher]" id="teacher<?=$c_demo?>"
                                                class="form-control">
                                                <option value="">Select Teacher</option>
                                                <?php
                                                $get = $obj->query("select * from $tbl_admin where level_id=2 and status=1 and FIND_IN_SET(".$result->branch_id.", branch_id)");
                                                while($res = $obj->fetchNextObject($get)){
                                                    ?>
                                                <option value="<?=$res->id?>"
                                                    <?=$ress->teacher_id == $res->id ? 'selected' : ''?>><?=$res->name?>
                                                </option>
                                                <?php } ?>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="form-group">
                                        <div class="input-group" style="width:100%;">
                                            <select name="demo[<?=$c_demo?>][status]" class="form-control"
                                                <?=$ress->accept_status != 1 ? 'disabled' : ''?>>
                                                <option value="">Select Status</option>
                                                <?php
                                                $get = $obj->query("select * from $tbl_demo_status where status=1 order by displayorder asc");
                                                while($res = $obj->fetchNextObject($get)){
                                                    ?>
                                                <option value="<?=$res->id?>"
                                                    <?=$ress->status == $res->id ? 'selected' : ''?>><?=$res->name?>
                                                </option>
                                                <?php } ?>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="form-group">
                                        <div class="input-group" style="width:100%;">
                                            <?php
                                            if($ress->accept_status == 0){
                                                echo '<button class="btn btn-warning" style="background:orange">Pending</button>';
                                            }elseif($ress->accept_status == 1){
                                                echo '<button class="btn btn-success" style="background:green">Accepted</button>';
                                            }else{
                                                echo "<button class='btn btn-danger' style='background:red' onclick=\"remark('$ress->teacher_remark')\">Rejected Remark</button>";
                                            }
                                            ?>
                                            <input type="hidden" name="demo[<?=$c_demo?>][accept_status]"
                                                class="form-control" value="<?=$ress->accept_status?>">
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <div class="input-group" style="width:100%;">
                                            <input type="text" name="demo[<?=$c_demo?>][remark]" class="form-control"
                                                value="<?=$ress->remark?>" placeholder="Enter Remark">
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <?php
                                $c_demo++;
                            } }else{
                            ?>
                            <div class="row">
                                <div class="col-md-2">
                                    <div class="form-group">
                                        <P
                                            style="text-align: left; background:#4b4b4d; padding:5px; color:white; border-radius:5px;">
                                            Demo <?=$c_demo?> </P>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="form-group">
                                        <div class="input-group" style="width:100%;">
                                            <input type="hidden" name="demo[<?=$c_demo?>][demo_count]"
                                                value="<?=$c_demo?>">
                                            <input type="datetime-local" name="demo[<?=$c_demo?>][date_time]"
                                                class="form-control" style="width:80%">
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="form-group">
                                        <div class="input-group" style="width:100%;">
                                            <select name="demo[<?=$c_demo?>][subject]" class="form-control"
                                                onchange="get_teacher(this.value,<?=$result->branch_id?>,<?=$c_demo?>)">
                                                <option value="">Select Subject</option>
                                                <?php
                                                $get = $obj->query("select * from $tbl_subject where status=1");
                                                while($res = $obj->fetchNextObject($get)){
                                                    ?>
                                                <option value="<?=$res->id?>"><?=$res->name?></option>
                                                <?php } ?>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="form-group">
                                        <div class="input-group" style="width:100%;">
                                            <select name="demo[<?=$c_demo?>][teacher]" id="teacher<?=$c_demo?>"
                                                class="form-control">
                                                <option value="">Select Teacher</option>
                                                <?php
                                                $get = $obj->query("select * from $tbl_admin where level_id=2 and status=1 and FIND_IN_SET(".$result->branch_id.", branch_id)");
                                                while($res = $obj->fetchNextObject($get)){
                                                    ?>
                                                <option value="<?=$res->id?>"><?=$res->name?></option>
                                                <?php } ?>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="form-group">
                                        <div class="input-group" style="width:100%;">
                                            <select name="demo[<?=$c_demo?>][status]" id="teacher" class="form-control"
                                                disabled>
                                                <option value="">Select Status</option>
                                                <?php
                                                $get = $obj->query("select * from $tbl_demo_status where status=1 order by displayorder asc");
                                                while($res = $obj->fetchNextObject($get)){
                                                    ?>
                                                <option value="<?=$res->id?>"><?=$res->name?></option>
                                                <?php } ?>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="form-group">
                                        <div class="input-group" style="width:100%;">
                                            <button class="btn btn-warning" style="background:orange">Pending</button>
                                            <input type="hidden" name="demo[<?=$c_demo?>][accept_status]"
                                                class="form-control" value="0">
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <div class="input-group" style="width:100%;">
                                            <input type="text" name="demo[<?=$c_demo?>][remark]" class="form-control"
                                                placeholder="Enter Remark">
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <?php } ?>
                        </div>
                     
                        <button type="submit" id="submitbtn" class="btn mr-10 mb-30">Submit</button>
                    </form>
                </div>


                <footer class="footer container-fluid pl-30 pr-30">
                    <div class="row">
                        <div class="col-sm-12">
                            <p>2023 &copy; Powered by IBT India Pvt Ltd</p>
                        </div>
                    </div>
                </footer>
            </div>
        </div>


        <?php include("footer.php"); ?>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/js/toastr.min.js"></script>
        <script type="text/javascript" src="js/jquery.validate.min.js"></script>
        <link rel="stylesheet" href="calender/css/jquery-ui.css">
        <script src="calender/js/jquery-ui.js"></script>
        <script src="js/select2.full.min.js"></script>
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
        <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
        <script>
        $(".select2").select2();

        $("#exam_type").select2({
            placeholder: "Select Exam Type",
            allowClear: true
        });
        $("#exam_sub_types").select2({
            placeholder: "Select Exam Sub Type",
            allowClear: true
        });

        function change_matriculation(val) {
            // alert();
            var check = document.getElementById('flexCheckCheckeds');
            if (check.checked == true) {
                $("#matri_board").removeClass('required');
                $("#matri_board").removeClass('error');
                $("#matri_start_year").removeClass('required');
                $("#matri_start_year").removeClass('error');
                $("#matri_finish_year").removeClass('required');
                $("#matri_finish_year").removeClass('error');
                $("#matri_percentage").removeClass('required');
                $("#matri_percentage").removeClass('error');
            } else {
                $("#matri_board").addClass('required');
                $("#matri_start_year").addClass('required');
                $("#matri_finish_year").addClass('required');
                $("#matri_percentage").addClass('required');
            }
        }

        const targetDiv = document.getElementById("third");
        const btn = document.getElementById("toggle");
        btn.onclick = function() {
            if (targetDiv.style.display !== "none") {
                targetDiv.style.display = "none";
                btn.innerHTML = 'View Details';
            } else {
                btn.innerHTML = 'Hide Details';
                targetDiv.style.display = "block";
            }
        };

        $(".datepicker").datepicker({
            format: 'dd/MM/yyyy',
            minDate: new Date('<?php echo date('Y-m-d') ?>'),
            maxDate: new Date('<?php echo date('Y-m-d', strtotime('+10 year')) ?>'),
        });

        $("#dob").datepicker({
            format: 'dd/MM/yyyy',
            minDate: new Date('<?php echo date('Y-m-d', strtotime('-80 year')) ?>'),
            maxDate: new Date('<?php echo date('Y-m-d', strtotime('-10 year')) ?>'),
        });
        flatpickr("#datetime_enquiry", {
            enableTime: true,
            dateFormat: "Y-m-d H:i",
        });
        </script>
        <script>
        $(document).ready(function() {
            $("#visitfrm").validate();

            $("#inital_start_date").datepicker({
                minDate: 0,
                onSelect: function(selected) {
                    console.log(selected);
                    var date = $(this).datepicker('getDate');
                    var tempStartDate = new Date(date);
                    var default_end = new Date(tempStartDate.getFullYear(), tempStartDate
                        .getMonth(),
                        tempStartDate.getDate() + 1
                    ); //this parses date to overcome new year date weirdness
                    $("#inital_next_followup_date").datepicker("option", "minDate",
                        default_end);
                    $('#inital_next_followup_date').datepicker('setDate',
                        default_end); // Set as default
                }
            });

            $("#inital_next_followup_date").datepicker({
                minDate: 1,
            });





            $("#followup1_start_date").datepicker({
                minDate: 0,
                onSelect: function(selected) {
                    console.log(selected);
                    var date = $(this).datepicker('getDate');
                    var tempStartDate = new Date(date);
                    var default_end = new Date(tempStartDate.getFullYear(), tempStartDate
                        .getMonth(),
                        tempStartDate.getDate() + 1
                    ); //this parses date to overcome new year date weirdness
                    $("#followup1_next_followup_date").datepicker("option", "minDate",
                        default_end);
                    $('#followup1_next_followup_date').datepicker('setDate',
                        default_end); // Set as default
                }
            });

            $("#followup1_next_followup_date").datepicker({
                minDate: '<?=date('m/d/Y', strtotime($result->inital_next_followup_date . ' +1 day'))?>',
            });


            $("#followup2_start_date").datepicker({
                minDate: 0,
                onSelect: function(selected) {
                    console.log(selected);
                    var date = $(this).datepicker('getDate');
                    var tempStartDate = new Date(date);
                    var default_end = new Date(tempStartDate.getFullYear(), tempStartDate
                        .getMonth(),
                        tempStartDate.getDate() + 1
                    ); //this parses date to overcome new year date weirdness
                    $("#followup2_next_followup_date").datepicker("option", "minDate",
                        default_end);
                    $('#followup2_next_followup_date').datepicker('setDate',
                        default_end); // Set as default
                }
            });

            $("#followup2_next_followup_date").datepicker({
                minDate: '<?=date('m/d/Y', strtotime($result->followup1_next_followup_date . ' +1 day'))?>',
            });


            $("#followup3_start_date").datepicker({
                minDate: 0,
                onSelect: function(selected) {
                    console.log(selected);
                    var date = $(this).datepicker('getDate');
                    var tempStartDate = new Date(date);
                    var default_end = new Date(tempStartDate.getFullYear(), tempStartDate
                        .getMonth(),
                        tempStartDate.getDate() + 1
                    ); //this parses date to overcome new year date weirdness
                    $("#followup3_next_followup_date").datepicker("option", "minDate",
                        default_end);
                    $('#followup3_next_followup_date').datepicker('setDate',
                        default_end); // Set as default
                }
            });

            $("#followup3_next_followup_date").datepicker({
                minDate: '<?=date('m/d/Y', strtotime($result->followup2_next_followup_date . ' +1 day'))?>'
            });


            $("#followup4_start_date").datepicker({
                minDate: 0,
                onSelect: function(selected) {
                    console.log(selected);
                    var date = $(this).datepicker('getDate');
                    var tempStartDate = new Date(date);
                    var default_end = new Date(tempStartDate.getFullYear(), tempStartDate
                        .getMonth(),
                        tempStartDate.getDate() + 1
                    ); //this parses date to overcome new year date weirdness
                    $("#followup3_next_followup_date").datepicker("option", "minDate",
                        default_end);
                    $('#followup3_next_followup_date').datepicker('setDate',
                        default_end); // Set as default
                }
            });

            $("#followup4_next_followup_date").datepicker({
                minDate: '<?=date('m/d/Y', strtotime($result->followup2_next_followup_date . ' +1 day'))?>'
            });


            $("#followup5_start_date").datepicker({
                minDate: 0,
                onSelect: function(selected) {
                    console.log(selected);
                    var date = $(this).datepicker('getDate');
                    var tempStartDate = new Date(date);
                    var default_end = new Date(tempStartDate.getFullYear(), tempStartDate
                        .getMonth(),
                        tempStartDate.getDate() + 1
                    ); //this parses date to overcome new year date weirdness
                    $("#followup3_next_followup_date").datepicker("option", "minDate",
                        default_end);
                    $('#followup3_next_followup_date').datepicker('setDate',
                        default_end); // Set as default
                }
            });

            $("#followup5_next_followup_date").datepicker({
                minDate: '<?=date('m/d/Y', strtotime($result->followup2_next_followup_date . ' +1 day'))?>'
            });

            $("#followup6_start_date").datepicker({
                minDate: 0,
                onSelect: function(selected) {
                    console.log(selected);
                    var date = $(this).datepicker('getDate');
                    var tempStartDate = new Date(date);
                    var default_end = new Date(tempStartDate.getFullYear(), tempStartDate
                        .getMonth(),
                        tempStartDate.getDate() + 1
                    ); //this parses date to overcome new year date weirdness
                    $("#followup3_next_followup_date").datepicker("option", "minDate",
                        default_end);
                    $('#followup3_next_followup_date').datepicker('setDate',
                        default_end); // Set as default
                }
            });

            $("#followup6_next_followup_date").datepicker({
                minDate: '<?=date('m/d/Y', strtotime($result->followup2_next_followup_date . ' +1 day'))?>'
            });


            $("#last_followup_start_date").datepicker({
                minDate: 0,
                onSelect: function(selected) {
                    console.log(selected);
                    var date = $(this).datepicker('getDate');
                    var tempStartDate = new Date(date);
                    var default_end = new Date(tempStartDate.getFullYear(), tempStartDate
                        .getMonth(),
                        tempStartDate.getDate() + 1
                    ); //this parses date to overcome new year date weirdness
                    $("#last_followup_next_followup_date").datepicker("option", "minDate",
                        default_end);
                    $('#last_followup_next_followup_date').datepicker('setDate',
                        default_end); // Set as default
                }
            });

            $("#last_followup_next_followup_date").datepicker({
                minDate: '<?=date('m/d/Y', strtotime($result->followup3_next_followup_date . ' +1 day'))?>'
            });


            $("#city_id").change(function() {
                var id = this.value;
                if (id == 1000) {
                    $("#city_name").show();
                    $("#city_name").addClass("required");
                } else {
                    $("#city_name").hide();
                    $("#city_name").removeClass("required")
                }
            });

            $("#pre_country_id").change(function() {
                var id = $(this).val();
                $.ajax({
                    type: "GET",
                    url: 'ajax/getModalData.php',
                    data: {
                        id: id,
                        type: 'getState'
                    },
                    beforeSend: function() {},
                    success: function(response) {
                        //console.log(response);
                        $("#pre_state_id").html(response);
                    }
                });
            });

            $("#visa_earlier1, #visa_earlier2").change(function() {

                if ($("#visa_earlier1").is(":checked") == true) {
                    $('.earliercountry').show();
                    $("#earlier_country_id").addClass("required");
                    $("#visa_outcome").addClass("required");
                    $("#refuesed_date").addClass("required");
                }

                if ($("#visa_earlier2").is(":checked") == true) {
                    $('.earliercountry').hide();
                    $("#visa_outcome").removeClass("required");
                    $("#refuesed_date").removeClass("required");
                    $("#earlier_country_id").removeClass("required");
                }
            });

            $("#matri_percentage").change(function() {
                v1 = $(this).val();
                v2 = "%";
                $(this).val(v1.concat(v2));
            })

            $("#secondary_percentage").change(function() {
                v1 = $(this).val();
                v2 = "%";
                $(this).val(v1.concat(v2));
            })

            $("#diploma_percentage").change(function() {
                v1 = $(this).val();
                v2 = "%";
                $(this).val(v1.concat(v2));
            })

            $(".addpercentage").change(function() {
                v1 = parseFloat($(this).val());
                v2 = "%";
                if (v1 < 101) {
                    v2 = "%";
                    $(this).val(v1.concat(v2));
                } else {
                    $(this).val('100%');
                }
            })

            $("#mstate_id").change(function() {
                var id = this.value;
                $.ajax({
                    type: "GET",
                    url: 'ajax/getModalData.php',
                    data: {
                        id: id,
                        type: 'getLeadCity'
                    },
                    beforeSend: function() {},
                    success: function(response) {
                        $("#city_id").html(response);
                    }
                });
            });


            var addButtons = $('.add_uni_field_button');
            var addButtonn = $('.add_master_field_button');
            var wrapperr = $('#masterDetails_add');
            <?php
                if($count_demo==1){
                ?>
            var m = <?=$c_demo-1?>;
            <?php }else{
                ?>
            var m = <?=$c_demo?>;
            <?php
                }?>
            maxField = 10;
            $(addButtonn).click(function() {
                ++m;
                $(wrapperr).append(`
                  <div class="row">
                                <div class="col-md-2">
                                    <div class="form-group">
                                        <P
                                            style="text-align: left; background:#4b4b4d; padding:5px; color:white; border-radius:5px;">
                                            Demo ` + m +
                    ` </P>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="form-group">
                                        <div class="input-group" style="width:100%;">
                                        <input type="hidden" name="demo[` + m + `][demo_count]" value="` + m + `">
                                            <input type="datetime-local" name="demo[` + m + `][date_time]" class="form-control required" style="width:80%">
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="form-group">
                                        <div class="input-group" style="width:100%;">
                                            <select name="demo[` + m +
                    `][subject]" class="form-control required" onchange="get_teacher(this.value,<?=$result->branch_id?>,` +
                    m + `)">
                                                <option value="">Select Subject</option>
                                                <?php
                                                $get = $obj->query("select * from $tbl_subject where status=1");
                                                while($res = $obj->fetchNextObject($get)){
                                                    ?>
                                                <option value="<?=$res->id?>"><?=$res->name?></option>
                                                <?php } ?>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="form-group">
                                        <div class="input-group" style="width:100%;">
                                            <select name="demo[` + m + `][teacher]" id="teacher` + m + `" class="form-control required">
                                                <option value="">Select Teacher</option>
                                                <?php
                                                $get = $obj->query("select * from $tbl_admin where level_id=2 and status=1 and FIND_IN_SET(".$result->branch_id.", branch_id)");
                                                while($res = $obj->fetchNextObject($get)){
                                                    ?>
                                                <option value="<?=$res->id?>"><?=$res->name?></option>
                                                <?php } ?>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="form-group">
                                        <div class="input-group" style="width:100%;">
                                            <select name="demo[` + m + `][status]" id="teacher" class="form-control" disabled>
                                                <option value="">Select Status</option>
                                                <?php
                                                $get = $obj->query("select * from $tbl_demo_status where status=1 order by displayorder asc");
                                                while($res = $obj->fetchNextObject($get)){
                                                    ?>
                                                <option value="<?=$res->id?>"><?=$res->name?></option>
                                                <?php } ?>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="form-group">
                                        <div class="input-group" style="width:100%;">
                                        <button class="btn btn-warning" style="background:orange">Pending</button>
                                         <input type="hidden" name="demo[` + m + `][accept_status]" class="form-control"
                                                value="0">
                                        </div>
                                    </div>
                                    <a href="#" class="remove_field removemastercls delete_btn">X</a>
                                </div>
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <div class="input-group" style="width:100%;">
                                            <input type="text" name="demo[` + m + `][remark]" class="form-control" placeholder="Enter Remark">
                                        </div>
                                    </div>
                                </div>  
                            </div>
                            `);
            });


            $(wrapperr).on('click', '.remove_field', function(e) {
                e.preventDefault();
                $(this).closest('.row').remove();
                m--;
            });







            $('#state_id').change(function() {
                var id = $('#state_id').val();
                var action = 'get_UCR_state_id'
                $.ajax({
                    type: "post",
                    url: "ajax/getModalData.php",
                    data: {
                        'key': id,
                        'action': action
                    },
                    success: function(res) {
                        $('#university_id').html(res);
                    }
                });
            });

            $('#university_id').change(function() {
                var id = $('#university_id').val();
                var action = 'get_UCR_course_id'
                $.ajax({
                    type: "post",
                    url: "ajax/getModalData.php",
                    data: {
                        'key': id,
                        'action': action
                    },
                    success: function(res) {
                        $('#course_id').html(res);
                    }
                });
            });

        })
        </script>

        <script>
        function change_matric_board(val, id) {
            if (val == 'other') {
                $("#board_name").val('');
                $("#" + id).val('');

                $("#" + id + "_refresh").html(
                    '<form id="submit_board" method="post"><div class="input-group" style="width:100%;display: flex;"><input type="text" onblur="submit_form()" class="form-control" placeholder="Board Name"name="name" id="board_name"><p style="cursor: pointer;margin: auto;padding-left: 5px;" onclick="refresh_div(' +
                    "'" + id + "'" + ')">x</p></div></div></form>');
            }
        }

        function refresh_div(id) {
            if (id == 'matri_board') {
                $("#matri_board_refresh").load(location.href +
                    " #matri_board_refresh");
            } else {
                $("#secondary_board_refresh").load(location.href +
                    " #secondary_board_refresh");
            }
        }

        function submit_form() {
            $("#submit_board").submit();
        }

        $(document).ready(function() {
            $("#submit_board").submit(function(e) {
                e.preventDefault();
                let name = $("#board_name").val();
                if (name == '') {
                    toastr.options.timeOut = 10000;
                    toastr.error("Please enter board name");
                } else {
                    $.ajax({
                        method: "POST",
                        url: 'ajax/ajax.php',
                        data: {
                            name: name,
                            submit_board_name: '1'
                        },
                        success: function(data) {
                            console.log(data);
                            if (data.trim() === '2') {
                                toastr.options.timeOut = 10000;
                                toastr.error("This board is already exist");
                            } else {
                                $("#exampleModal").modal('hide');
                                $("#board_name").val('');
                                $("#matri_board_refresh").load(location.href +
                                    " #matri_board_refresh");
                                $("#secondary_board_refresh").load(location.href +
                                    " #secondary_board_refresh");
                                toastr.options.timeOut = 10000;
                                toastr.success("Board Added Successfully");
                            }
                        }
                    })
                }
            })
        })
        </script>
        <script>
        function change_last_year(val, id) {
            if (val != '') {
                data = '';
                data += '<option value="">Finish Year</option>';
                for (i = val; i <= <?=date('Y')?>; i++) {
                    data += '<option value="' + i + '">' + i + '</option>'
                }
                $("#" + id).html(data);
            } else {
                data = '';
                data += '<option value="">Finish Year</option>';
                for (i = <?=date('Y')-30?>; i <= <?=date('Y')?>; i++) {
                    data += '<option value="' + i + '">' + i + '</option>'
                }
                $("#" + id).html(data);
            }
        }
        </script>
        <script>
        function change_refused(val) {
            $("#refused_date_change").html(val + " Date");
        }
        </script>




        <script>
        $(document).ready(function() {
            $(".change-date").change(function() {
                var val = $(this).val();
                if (val != '') {
                    $(this).removeClass('required');
                    $(this).next('.error').hide();
                    $(this).css("color", "black");
                } else {
                    $(this).addClass('required');
                    $(this).next('.error').show();
                    $(this).css("color", "red");
                }
            });
        });
        </script>
        <script>
        function change_counsellor(id) {
            $.ajax({
                type: "post",
                url: "controller.php",
                data: {
                    'change_counsellor_id': id
                },
                success: function(data) {
                    $("#councellor_id").html(data);
                }
            });
            $.ajax({
                type: "post",
                url: "controller.php",
                data: {
                    'change_management_member': id
                },
                success: function(data) {
                    $("#management_member").html(data);
                }
            });
        }
        </script>
        <script>
        $("#applicant_contact_no").change(function() {
            appcontactNo = $(this).val();
            $("#err_applicant_contact_no").show();
            $.ajax({
                type: "GET",
                url: 'ajax/getModalData.php',
                data: {
                    mobile: appcontactNo,
                    id: '<?=base64_decode(base64_decode(base64_decode($_REQUEST['id'])))?>',
                    type: 'checkContactNumbers'
                },
                beforeSend: function() {},
                success: function(response) {
                    if (response == 1) {
                        $("#err_applicant_contact_no").html(
                            "Your contact number is already added.");
                        $("#applicant_contact_no").focus();
                        $("#submitbtn").attr('disabled', 'disabled');
                    } else {
                        $("#err_applicant_contact_no").hide();
                        $("#submitbtn").removeAttr('disabled', 'disabled');
                    }
                }
            });
        })
        $("#applicant_alternate_no").change(function() {
            appcontactNo = $(this).val();
            $("#err_applicant_alternate_no").show();
            contactNo = $("#applicant_contact_no").val();
            // if (appcontactNo == contactNo) {
            //     $("#err_applicant_alternate_no").html("Can not be same as phone number.");
            //     $("#applicant_contact_no").focus();
            //     $("#submitbtn").attr('disabled', 'disabled');
            // } else {

            $("#err_applicant_alternate_no").hide();
            $("#submitbtn").removeAttr('disabled', 'disabled');

            $.ajax({
                type: "GET",
                url: 'ajax/getModalData.php',
                data: {
                    mobile: appcontactNo,
                    id: '<?=base64_decode(base64_decode(base64_decode($_REQUEST['id'])))?>',
                    type: 'checkContactNumbers'
                },
                beforeSend: function() {},
                success: function(response) {
                    if (response == 1) {
                        $("#err_applicant_alternate_no").show();
                        $("#err_applicant_alternate_no").html(
                            "Your contact number is already added.");
                        $("#applicant_alternate_no").focus();
                        $("#submitbtn").attr('disabled', 'disabled');
                    } else {
                        $("#err_applicant_alternate_no").hide();
                        $("#submitbtn").removeAttr('disabled', 'disabled');
                    }
                }
            });
            // }

        })
        </script>
        <script>
        function change_validation_remark(val, date, id) {
            if (val == date) {
                $("#" + id).removeClass('required');
            } else {
                $("#" + id).addClass('required');
            }
        }
        </script>
        <script>
        function same_primary() {
            $("#applicant_alternate_no").val($("#applicant_contact_no").val());
        }
        </script>
        <script>
        function change_university(val) {
            get = document.getElementById("visa_earlier1").checked;
            if (val.checked == 1 && get == 1) {
                $(".earlieruniversity").show();
            } else {
                $(".earlieruniversity").hide();
                $("#university_name").val('');
            }
        }
        </script>

        <script>
        function change_schedule(val) {
            if (val == 'Online') {
                $("#schedule_date_time_div").show();

                $("#enquiry_type_div").removeClass('col-md-6');
                $("#enquiry_type_div").addClass('col-md-3');
                $("#schedule_date_time").addClass('required');
            } else {
                $("#schedule_date_time").val('');
                $("#schedule_date_time_div").hide();
                $("#enquiry_type_div").removeClass('col-md-3');
                $("#enquiry_type_div").addClass('col-md-6');
                $("#schedule_date_time").removeClass('required');
            }
        }
        </script>
        <script>
        function submit_form1() {
            let inital_status = parseInt($("#inital_status").val());
            let followup1_status = parseInt($("#followup1_status").val());
            let followup2_status = parseInt($("#followup2_status").val());
            let followup3_status = parseInt($("#followup3_status").val());
            let followup4_status = parseInt($("#followup4_status").val());
            let followup5_status = parseInt($("#followup5_status").val());
            let followup6_status = parseInt($("#followup6_status").val());
            let last_followup_status = parseInt($("#last_followup_status").val());

            if (inital_status === 8 || followup1_status === 8 || followup2_status === 8 || followup3_status === 8 ||
                followup4_status === 8 || followup5_status === 8 || followup6_status === 8 || last_followup_status === 8
                ) {

                function updateDateTime() {
                    let now = new Date();

                    // Formatting date
                    let options = {
                        day: '2-digit',
                        month: 'short',
                        year: 'numeric'
                    };
                    let formattedDate = now.toLocaleDateString('en-GB', options); // Output: "13 Feb 2025"

                    // Formatting time
                    let formattedTime = now.toLocaleTimeString('en-US', {
                        hour: '2-digit',
                        minute: '2-digit',
                        second: '2-digit', // Added seconds for real-time update
                        hour12: true
                    }).toLowerCase(); // Output: "01:10:05 pm"

                    let finalDateTime = `${formattedDate} ${formattedTime}`; // "13 Feb 2025 01:10:05 pm"
                    $("#now_date_time").html(finalDateTime); // Update the date
                }

                // Update time every second
                updateDateTime(); // Initial update
                setInterval(updateDateTime, 1000); // Update every second

                $("#show_enrolled_popup").modal('show'); // Show modal
            } else {
                $("#visitfrm").submit(); // Submit the form
            }
        }
        </script>
        <script>
        function final_submit() {
            $("#show_enrolled_popup").modal('hide'); // Show modal
            $("#visitfrm").submit(); // Submit the form
        }
        </script>
        <script>
        function chagne_exam_sub_type(id) {
            var selectedIds = $("#exam_type").val();
            $.ajax({
                method: "post",
                url: "controller.php",
                data: {
                    chagne_exam_sub_type: selectedIds
                },
                success: function(data) {
                    $("#exam_sub_types").html(data);
                }
            })
        }
        </script>
        <script>
        function get_teacher(id, branch_id, div_id) {
            $.ajax({
                method: "post",
                url: "controller.php",
                data: {
                    get_teacher: id,
                    branch_id: branch_id
                },
                success: function(data) {
                    $("#teacher" + div_id).html(data);
                }
            })
        }
        </script>

        <script>
        // $(document).ready(function() {
        //     $("input[name='time_preference[]']").change(function() {
        //         if ($("input[name='time_preference[]']:checked").length > 1) {
        //             $("input[name='time_preference[]']").prop("checked", false);
        //             $(this).prop("checked", true);
        //         }
        //     });
        // });
        </script>
        <script>
        // function get_demo(val){
        //     if(val == 9){
        //         $("#show_demo_modal").modal('show');
        //     }
        // }
        </script>
        <script>
        function close_modal() {
            var subject = $("#subject").val();
            var teacher = $("#teacher").val();
            if (subject == '') {
                $("#show_err_subject").html("This field is required");
                return;
            }
            if (teacher == '') {
                $("#show_err_teacher").html("This field is required");
                return;
            }
            $("#show_demo_modal").modal('hide');
        }
        </script>
        <script>
        function get_data(val, id) {

        }
        </script>
        <script>
        function change_remark(val, id) {
            $.ajax({
                type: "GET",
                url: 'ajax/getModalData.php',
                data: {
                    id: val,
                    type: 'getVisitRemarks'
                },
                beforeSend: function() {},
                success: function(response) {
                    $("#" + id).html(response);
                }
            });
        }
        </script>
        <script>
        function remark(val) {
            Swal.fire({
                title: "",
                text: val,
                confirmButtonColor: "#4E9DE6",
                confirmButtonText: "Close"
            });
        }
        </script>
</body>

</html>