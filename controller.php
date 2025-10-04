<?php 
session_start();
include('include/config.php');
include("include/functions.php");
// require 'excel/vendor/autoload.php';
// // error_reporting(E_ALL);
// use PhpOffice\PhpSpreadsheet\Spreadsheet;
// use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
$$first_date = '2025-01-01';
if(isset($_POST['btn_add_file'])){
    $name = $obj->escapestring($_POST['file_name']);
    $category_id = $obj->escapestring($_POST['category_id']);
    $subcat_id = $obj->escapestring($_POST['subcat_id']);
    $country_id = $obj->escapestring($_POST['country_id']);
    $visa_id = $obj->escapestring($_POST['visa_id']);
 
    if($_FILES['file']['name']!=''){
        $file_name = 'file-'.rand('1','10000').'-'.$_FILES['file']['name'];
        $tmp = $_FILES['file']['tmp_name'];
        move_uploaded_file($tmp, 'uploads/'.$file_name);
    }

 $insert = $obj->query("INSERT `tbl_file` SET visa_id='$visa_id',country_id='$country_id', `category_id`='$category_id',`subcategory_id`='$subcat_id',`file_name`='$name',`file`='$file_name'");
if($insert){
    $_SESSION['sess_msg']='File added sucessfully';   
    header('location:manage-file.php');
}
}

if(isset($_POST['btn_update_file'])){
    $name = $obj->escapestring($_POST['file_name']);
    $category_id = $obj->escapestring($_POST['category_id']);
    $subcat_id = $obj->escapestring($_POST['subcat_id']);
    $id = $obj->escapestring($_POST['id']);
    $country_id = $obj->escapestring($_POST['country_id']);
    $visa_id = $obj->escapestring($_POST['visa_id']);
    if($_FILES['file']['name']!=''){
        $file_name = 'file-'.rand('1','10000').'-'.$_FILES['file']['name'];
        $tmp = $_FILES['file']['tmp_name'];
        move_uploaded_file($tmp, 'uploads/'.$file_name);
    }else{
        $file_name = $obj->escapestring($_POST['old_file']);
    }

 $insert = $obj->query("UPDATE `tbl_file` SET visa_id='$visa_id',country_id='$country_id', `category_id`='$category_id',`subcategory_id`='$subcat_id',`file_name`='$name',`file`='$file_name' WHERE id='$id'");
if($insert){
    $_SESSION['sess_msg']='File updated sucessfully';   
    header('location:manage-file.php');
}
}

if(isset($_GET['file_delete_id'])){
    $sql="delete from $tbl_file where id='".$_GET['file_delete_id']."'"; 

    $obj->query($sql);
    $sess_msg='Selected record(s) deleted successfully';
    $_SESSION['sess_msg']=$sess_msg;
    header("location: manage-file.php");
    exit();
}
if(isset($_POST['account_manage'])){
   foreach($_POST['account_manage'] as $res){
    $get = $obj->query("select * from tbl_admin where `branch_id` LIKE '%$res%' and level_id='3'");
    while($ress = $obj->fetchNextObject($get)){
        ?>
<option value="<?=$ress->id?>"><?=$ress->name?></option>
<?php
    }
   }
}

if(isset($_POST['get_account'])){
    $get = $obj->query("select * from tbl_admin where id='".$_POST['get_account']."'");
    $res = $obj->fetchNextObject($get);
    ?>
<option value="<?=$res->id?>" selected><?=$res->name?></option>
<?php
}
if(isset($_GET['slot_agent_del_id'])){
    $sql="delete from $tbl_slot_agent where id='".$_GET['slot_agent_del_id']."'"; 

    $obj->query($sql);
    $sess_msg='Selected record(s) deleted successfully';
    $_SESSION['sess_msg']=$sess_msg;
    header("location: slot-agent.php");
    exit();
}
if(isset($_POST['change_seen_status'])){
    $sql="update $tbl_student_notes set seen_status='1' where univercity_id='".$_POST['u_id']."' and stu_id='".$_POST['s_id']."'"; 
    $obj->query($sql);
}
if(isset($_POST['submit_to_family_fund'])){
    $id = $_POST['id'];
    $to = $_POST['to'];
    $sql="update $tbl_student_document set dtype='$to' where id='$id'"; 
    $obj->query($sql);
}

if(isset($_POST['btn_add_enrolled_fee'])){
    extract($_POST);
    $gst = intval($_POST['gst']);
    $after_visa_gst = intval($_POST['after_visa_gst']);
    $sql="INSERT $tbl_enrolled_fee SET `country_id`='$country_id',`visa_type`='$visa_type',`visa_sub_type`='$visa_sub_type',`amount`='$amount',`gst`='$gst',`discount`='$discount',`after_visa_amount`='$after_visa_amount',`after_visa_gst`='$after_visa_gst',`after_visa_discount`='$after_visa_discount',amount_after_gst='$amount_after_gst',after_visa_amount_after_gst='$after_visa_amount_after_gst'"; 
    $obj->query($sql);
    $sess_msg='Enrolled Fee Added successfully';
    $_SESSION['sess_msg']=$sess_msg;
    header("location: add-enrolled-fee.php");
}
if(isset($_POST['btn_update_enrolled_fee'])){
    extract($_POST);
    $gst = intval($_POST['gst']);
    $after_visa_gst = intval($_POST['after_visa_gst']);
    $sql="UPDATE $tbl_enrolled_fee SET `country_id`='$country_id',`visa_type`='$visa_type',`visa_sub_type`='$visa_sub_type',`amount`='$amount',`gst`='$gst',`discount`='$discount',`after_visa_amount`='$after_visa_amount',`after_visa_gst`='$after_visa_gst',`after_visa_discount`='$after_visa_discount',amount_after_gst='$amount_after_gst',after_visa_amount_after_gst='$after_visa_amount_after_gst' WHERE id='$id'"; 
    $obj->query($sql);
    $sess_msg='Enrolled Fee Updated successfully';
    $_SESSION['sess_msg']=$sess_msg;
    header("location: manage-enrolled-fee.php");
}
if(isset($_GET['delete_enrolled_fee'])){
    $id = $_GET['delete_enrolled_fee'];
    $sql="DELETE FROM $tbl_enrolled_fee WHERE id='$id'"; 
    $obj->query($sql);
    $sess_msg='Enrolled Fee Deleted successfully';
    $_SESSION['sess_msg']=$sess_msg;
    header("location: manage-enrolled-fee.php");
}

if(isset($_POST['btn_visit_fee'])){
    $id = $_POST['visit_id'];
    $payment_type = $_POST['payment_type'];
    $date = $_POST['date'];
    // print_r($_POST);die;
    $visa_type = '';
//    if(count($_POST['visa_type']) > 0){
    // $visa_types = implode(",", $_POST['visa_type']);
    // $visa_type = " ,visa_type='".$visa_types."'";
// }
$get_visit = $obj->query("select * from $tbl_visit where id='$id'");
$res_visit = $obj->fetchNextObject($get_visit);
$billing_name = getField('billing_name',$tbl_branch,$res_visit->branch_id);
$billing_address = getField('address',$tbl_branch,$res_visit->branch_id);
$gst_no = getField('gst',$tbl_branch,$res_visit->branch_id);

if($_POST['visa_sub_type'] != ''){
    $visa_type .= " ,visa_sub_type='".$_POST['visa_sub_type']."'";
   }
$sql="UPDATE $tbl_visit SET `status`='1',billing_name='$billing_name',billing_address='$billing_address',gst_no='$gst_no' $visa_type WHERE id='$id'"; 
$obj->query($sql);

   $c = '';
   if($_POST['registration_amount'] != ''){
    $c .= " ,registration_amount=".$_POST['registration_amount'];
   }
   if($_POST['gst_amount'] != ''){
    $gst = intval($_POST['gst_amount']);
    $c .= " ,gst_amount='$gst'";
   }
   if($_POST['total_amount'] != ''){
    $c .= " ,total_amount=".$_POST['total_amount'];
   }
   if($_POST['bank'] != ''){
    $c .= " ,bank=".$_POST['bank'];
   }
   if($_POST['cash'] != ''){
    $c .= " ,cash=".$_POST['cash'];
   }
   if($_POST['enrollment_amount'] != ''){
    $c .= " ,enrollment_amount=".$_POST['enrollment_amount'];
   }
   if($_POST['amount_already_paid'] != ''){
    $c .= " ,amount_already_paid=".$_POST['amount_already_paid'];
   }
   if($_POST['pending_enrollement_amount'] != ''){
    $c .= " ,pending_enrollement_amount=".$_POST['pending_enrollement_amount'];
   }
   if($_POST['discount_amount'] != ''){
    $c .= " ,discount_amount=".$_POST['discount_amount'];
   }
   if($_POST['net_amount'] != ''){
    $c .= " ,net_amount=".$_POST['net_amount'];
   }
   if($_POST['bank_tid'] != ''){
    $c .= " ,bank_tid='".$_POST['bank_tid']."'";
   }
   if($_POST['upi'] != ''){
    $c .= " ,upi=".$_POST['upi'];
   }
   if($_POST['upi_tid'] != ''){
    $c .= " ,upi_tid='".$_POST['upi_tid']."'";
   }
   if($_POST['cheque'] != ''){
    $c .= " ,cheque=".$_POST['cheque'];
   }
   if($_POST['cheque_tid'] != ''){
    $c .= " ,cheque_tid='".$_POST['cheque_tid']."'";
   }
   if($_POST['swipe'] != ''){
    $c .= " ,swipe=".$_POST['swipe'];
   }
   if($_POST['accountant_remark'] != ''){
    $c .= " ,accountant_remark='".$_POST['accountant_remark']."'";
   }
   if($_POST['swipe_tid'] != ''){
    $c .= " ,swipe_tid='".$_POST['swipe_tid']."'";
   }
   if(isset($_POST['accepted_by']) && $_POST['accepted_by'] != ''){
    $c .= " ,accepted_by='".$_POST['accepted_by']."'";
   }
   if(isset($_POST['discount_reason']) && $_POST['discount_reason'] != ''){
    $c .= " ,discount_reason='".$_POST['discount_reason']."'";
   }
   if(isset($_POST['after_visa_fee_commitment']) && $_POST['after_visa_fee_commitment'] != ''){
    $after_visa_fee_commitment = number_format($_POST['after_visa_fee_commitment']/100000,2);
    $c .= " ,after_visa_fee_commitment='$after_visa_fee_commitment'";
   }
   $visa_s_type = '';
   if($_POST['visa_sub_type'] != ''){
    $c .= " ,visa_sub_type='".$_POST['visa_sub_type']."'";
    $visa_s_type = $_POST['visa_sub_type'];
   }else{
    $sql_vs= $obj->query("select * from $tbl_visit_fee WHERE visit_id='$id'"); 
    $visas =$obj->fetchNextObject($sql_vs);
    $count_rs = $obj->numRows($sql_vs);
    if($count_rs > 0){
    $c .= " ,visa_sub_type='".$visas->visa_sub_type."'";
    $visa_s_type = $visas->visa_sub_type;
    }
   }
//    $get_v_s = $obj->query("select * from $tbl_enrolled_fee WHERE visa_sub_type='$visa_s_type'");
//    if($obj->numRows($get_v_s) > 0){
//     $v_s_type =$obj->fetchNextObject($get_v_s);
//     if($res_visit->branch_id == 1 || $res_visit->branch_id == 4){
//         $c .= " ,franchise_percentage='25'";
//         $c .= " ,av_franchise_percentage='25'";
//     }else{
//     $c .= " ,franchise_percentage='".$v_s_type->share_percentage."'";
//     $c .= " ,av_franchise_percentage='".$v_s_type->av_share_percentage."'";
//     }
//    }
$get_v_s1 = $obj->fetchNextObject($obj->query("SELECT * FROM `tbl_enrolled_fee` WHERE `visa_sub_type` = '$visa_s_type'"));
// echo "select * from $tbl_branch_franchise WHERE visa_sub_type='{$get_v_s1->id}' and branch_id='{$res_visit->branch_id}'";die;
   $get_v_s = $obj->query("select * from $tbl_branch_franchise WHERE visa_sub_type='{$get_v_s1->id}' and branch_id='{$res_visit->branch_id}'");
   if($obj->numRows($get_v_s) > 0){
    $v_s_type =$obj->fetchNextObject($get_v_s);
    $c .= " ,franchise_percentage='".$v_s_type->bv_per."'";
    $c .= " ,av_franchise_percentage='".$v_s_type->av_per."'";
   }
    if(isset($_POST['visa_type']) && count($_POST['visa_type']) > 0){
    $visa_types = implode(",", $_POST['visa_type']);
    $c .= " ,visa_type='".$visa_types."'";
}else{
    $sql_vs= $obj->query("select * from $tbl_visit_fee WHERE visit_id='$id'"); 
    $visas =$obj->fetchNextObject($sql_vs);
    $count_rs = $obj->numRows($sql_vs);
    if($count_rs > 0){
    $c .= " ,visa_type='".$visas->visa_type."'";
    }
    }
   if($_POST['fee_id'] == ''){
       $sql_v= $obj->query("select * from $tbl_visit WHERE id='$id'"); 
       $visa =$obj->fetchNextObject($sql_v);
    $get_r = $obj->query("select a.* from $tbl_visit_fee as a inner join $tbl_visit as b on b.id = a.visit_id where b.branch_id = '".$visa->branch_id."'  order by code desc");
    $res_r = $obj->fetchNextObject($get_r);
    $count_r = $obj->numRows($get_r);

    $get_branch = substr(getField('branch_code',$tbl_branch,$visa->branch_id), 0, 3);
    if($count_r > 0){
        if($res_r->id < 10){
            $zeros = '00';
        }elseif($res_r->id > 9 && $res_r->id < 100){
            $zeros = '0';
        }else{
            $zero = '';
        }
        $code = $res_r->code+1;
        $reciept_no = $get_branch.$zeros.$code;
    }else{
        $code = 1;
        $reciept_no = $get_branch.'001';
    }
       $c .= " ,code='$code'";
       $c .= " ,reciept_no='$reciept_no'";
       
       if($payment_type != 'Reapply'){
       $obj->query("UPDATE $tbl_visit_fee SET status='0' WHERE visit_id='$id'");
       }
   $sql="INSERT $tbl_visit_fee SET visit_id='$id', payment_type='$payment_type',payment_date='$date' $c"; 
   }else{
       $sql="UPDATE $tbl_visit_fee SET visit_id='$id', payment_type='$payment_type',payment_date='$date' $c WHERE id='".$_POST['fee_id']."'"; 
    }
   $obj->query($sql);
   
   if (strpos($payment_type, 'Reapply') !== false) {
       $count_stu=$obj->query("select * from $tbl_student where 1=1 and (student_contact_no in('{$res_visit->applicant_contact_no}','{$res_visit->applicant_alternate_no}') or alternate_contact in('{$res_visit->applicant_contact_no}','{$res_visit->applicant_alternate_no}')) and reapply_status=1",-1); //die();
       if($obj->numRows($count_stu) == 0){
           $sqll=$obj->query("select * from $tbl_student where 1=1 order by id desc",-1); //die();
           $result=$obj->fetchNextObject($sqll);
           $parts = explode("IBT", $result->student_no);
        $student_no=codeGenerate($parts[1]);
        
        $old_stu=$obj->fetchNextObject($obj->query("select * from $tbl_student where 1=1 and student_contact_no in('{$res_visit->applicant_contact_no}','{$res_visit->applicant_alternate_no}') or alternate_contact in('{$res_visit->applicant_contact_no}','{$res_visit->applicant_alternate_no}')",-1)); //die();
        $stu_old_id=$old_stu->id;

        if($visa_s_type == 50 || $visa_s_type == 48){
            $student_type = 6;
        }
        if($visa_s_type == 20 || $visa_s_type == 47){
            $student_type = 4;
        }
        if($visa_s_type == 42){
            $student_type = 5;
        }
        
       $obj->query("INSERT INTO $tbl_student 
        (branch_id, c_id, am_id, wc_id, am_assign_date_time, fm_id, slot_executive_id, student_no, stu_name, dob, alternate_contact, enrolment_date, crm_executive_id, passport_no, country_id, address, state_id, city_id, postalcode, visa_id, student_type, accept_student, education_verify, language_proficiency, student_contact_no, ten_start_year, ten_end_year, ten_stream, ten_percent, twl_start_year, twl_end_year, twl_stream, twl_percent, dip_start_year, dip_end_year, dip_stream, dip_percent, dip1_start_year, dip1_end_year, dip1_stream, dip1_percent, grd_start_year, grd_end_year, grd_stream, grd_percent, grd1_start_year, grd1_end_year, grd1_stream, grd1_percent, pgrd_start_year, pgrd_end_year, pgrd_stream, pgrd_percent, pgdrd_start_year, pgdrd_end_year, pgdrd_stream, pgdrd_percent, application_check, course_recomandateion_one, course_recomandateion_two, application_id, sam_assign, fm_assign, fm_allocated_id, status, refund_status, affidavit_remarks, with_financial_affidavit_remark, transfer_id, approve_review, special_remarks, management_member, management_type, management_remark, management_date, management_member_status, profile_accessed, profile_accessed_date, welcome_call_status, insentive_status, crm_insentive_status, passcode, student_login,reapply_status)
        SELECT branch_id, '".$_POST['allocate_counsellor']."', 0, 0, null, 0, slot_executive_id, '$student_no', stu_name, dob, alternate_contact, enrolment_date, crm_executive_id, passport_no, country_id, address, state_id, city_id, postalcode, visa_id, '$student_type', 0, education_verify, language_proficiency, student_contact_no, ten_start_year, ten_end_year, ten_stream, ten_percent, twl_start_year, twl_end_year, twl_stream, twl_percent, dip_start_year, dip_end_year, dip_stream, dip_percent, dip1_start_year, dip1_end_year, dip1_stream, dip1_percent, grd_start_year, grd_end_year, grd_stream, grd_percent, grd1_start_year, grd1_end_year, grd1_stream, grd1_percent, pgrd_start_year, pgrd_end_year, pgrd_stream, pgrd_percent, pgdrd_start_year, pgdrd_end_year, pgdrd_stream, pgdrd_percent, application_check, course_recomandateion_one, course_recomandateion_two, application_id, sam_assign, fm_assign, fm_allocated_id, status, refund_status, affidavit_remarks, with_financial_affidavit_remark, transfer_id, approve_review, special_remarks, management_member, management_type, management_remark, management_date, management_member_status, profile_accessed, profile_accessed_date, welcome_call_status, insentive_status, crm_insentive_status, passcode, student_login,1
        FROM $tbl_student 
        WHERE id=$stu_old_id");
        $new_stu_id = $obj->lastInsertedId();
       
       $obj->query("INSERT INTO $tbl_student_course (stu_id, course_name)
                    SELECT '$new_stu_id', course_name
                    FROM $tbl_student_course
                    WHERE stu_id = $stu_old_id;");

       $obj->query("INSERT INTO $tbl_student_relation (`sutdent_id`, `relation`, `name`, `sponser`, `dob`, `contact_no`, `email`)
                    SELECT '$new_stu_id',`relation`, `name`, `sponser`, `dob`, `contact_no`, `email`
                    FROM $tbl_student_relation
                    WHERE sutdent_id = $stu_old_id;");
                    
       $obj->query("INSERT INTO $tbl_student_univercity_course (`sutdent_id`,`state_id`, `univercity_id`, `course_id`, `month`, `year`)
                    SELECT '$new_stu_id',`state_id`, `univercity_id`, `course_id`, `month`, `year`
                    FROM $tbl_student_univercity_course
                    WHERE sutdent_id = $stu_old_id;");

       $obj->query("INSERT INTO $tbl_student_diploma (
                        sutdent_id, registration_no, diploma_id, institute_id, start_date, end_date, 
                        time_duration, status, slip_number, slip_photo, mother_name, stu_contact_number, 
                        imp_remarks, photo, days, roll_no_1, roll_no_2, institute_forms_status, 
                        exam_status, student_approval_status, media_gap_status, pimg, draft, changes
                    )
                    SELECT 
                        '$new_stu_id', registration_no, diploma_id, institute_id, start_date, end_date, 
                        time_duration, status, slip_number, slip_photo, mother_name, stu_contact_number, 
                        imp_remarks, photo, days, roll_no_1, roll_no_2, institute_forms_status, 
                        exam_status, student_approval_status, media_gap_status, pimg, draft, changes
                    FROM 
                        $tbl_student_diploma
                    WHERE sutdent_id = $stu_old_id;");

       $obj->query("INSERT INTO $tbl_student_experience (
                        `registration_no`, `sutdent_id`, `designation_id`, `company_id`, `start_date`, `end_date`, `time_duration`, `status`, `slip_number`, `slip_photo`, `stu_contact_number`, `salary`, `issue_date`, `imp_remarks`, `resume`, `address_proof`, `counsellor_status`, `pimg`
                    )
                    SELECT 
                        `registration_no`, '$new_stu_id', `designation_id`, `company_id`, `start_date`, `end_date`, `time_duration`, `status`, `slip_number`, `slip_photo`, `stu_contact_number`, `salary`, `issue_date`, `imp_remarks`, `resume`, `address_proof`, `counsellor_status`, `pimg`
                    FROM 
                        $tbl_student_experience
                    WHERE sutdent_id = $stu_old_id;");

       $obj->query("INSERT INTO $tbl_student_found (
                        `sutdent_id`, `amount`, `notes`, `status`, `stu_status`
                    )
                    SELECT 
                        '$new_stu_id', `amount`, `notes`, `status`, `stu_status`
                    FROM 
                        $tbl_student_found
                    WHERE sutdent_id = $stu_old_id;");

       $obj->query("INSERT INTO $tbl_student_english_proficiency (
                         `sutdent_id`, `course`, `wirting`, `reading`, `listening`, `speaking`, `overall_bands`, `exam_date`, `login_id`, `password`
                    )
                    SELECT 
                        '$new_stu_id', `course`, `wirting`, `reading`, `listening`, `speaking`, `overall_bands`, `exam_date`, `login_id`, `password`
                    FROM 
                        $tbl_student_english_proficiency
                    WHERE sutdent_id = $stu_old_id;");

       $obj->query("INSERT INTO $tbl_student_work_experience (
                         `sutdent_id`, `company_name`, `designation`, `start_date`, `end_date`
                    )
                    SELECT 
                        '$new_stu_id', `company_name`, `designation`, `start_date`, `end_date`
                    FROM 
                        $tbl_student_work_experience
                    WHERE sutdent_id = $stu_old_id;");



                    $old_code = getField('student_no',$tbl_student, $stu_old_id);
                    $new_code = getField('student_no',$tbl_student, $new_stu_id);
                    $new_id = $new_stu_id;

                    $obj->query("update $tbl_student set transfer_id='$old_code' where id='$new_id'",-1); 

                    $sql = $obj->query("SELECT id,country_id FROM $tbl_student WHERE student_no = '$old_code'", -1);
                    $line = $obj->fetchNextObject($sql);

                    $sql2 = $obj->query("SELECT id,country_id FROM $tbl_student WHERE student_no = '$new_code'", -1);
                    $line2 = $obj->fetchNextObject($sql2);

                    $sql1 = $obj->query("SELECT * FROM $tbl_student_document WHERE stu_id = '{$line->id}'", -1);
                    $file_uplaod = false;
                    if($obj->numRows($sql1) > 0){
                    while ($res = $obj->fetchNextObject($sql1)) {
                        $new_file = str_replace($old_code, $new_code, $res->name);
                        if (copy('uploads/' . $res->name, 'uploads/' . $new_file)) {
                            $file_uplaod = $obj->query("INSERT INTO $tbl_student_document SET stu_id = '$new_id', dtype = '{$res->dtype}', `name` = '$new_file', `orgname` = '$new_file', user_id = '" . $_SESSION['sess_admin_id'] . "', desiredExt = '{$res->desiredExt}', transfer_status = 1", -1);
                        }
                    }
                    }else{
                        $file_uplaod = true;
                    }
                    // if($line->country_id == $line2->country_id && $file_uplaod){
                        $sql3 = $obj->query("SELECT * FROM $tbl_student_application WHERE stu_id = '{$line->id}'", -1);
                        while ($totald = $obj->fetchNextObject($sql3)) {
                            if($totald->status == 'I-20 Issued'){
                                $status = 'I-20 Issued(Old)';
                            }else{
                                $status = $totald->status;
                            }
                            $obj->query("insert into $tbl_student_application set stu_id='$new_id',college_name='".$totald->college_name."',location='".$totald->location."',course='".$totald->course."',month='".$totald->month."',year='".$totald->year."',status='$status',portal_status='".$totald->portal_status."',remarks='".$obj->escapestring($totald->remarks)."',user_id='".$totald->user_id."',parent_id='".$totald->parent_id."',cdate='".$totald->cdate."',portal_id='".$totald->portal_id."',university_id='".$totald->university_id."',university_pass='".$totald->university_pass."',transfer_status=1", -1);
                        }

                        $sql31 = $obj->query("SELECT * FROM $tbl_user_recovery WHERE student_id = '{$line->id}'", -1);
                    while ($totald = $obj->fetchNextObject($sql31)) {
                        $obj->query("insert into $tbl_user_recovery set student_id='$new_id',user_id='".$totald->user_id."',offical_email='".$totald->offical_email."',password='".$totald->password."',recovery_email='".$totald->recovery_email."',recovery_number='".$totald->recovery_number."',transfer_status=1", -1);
                    }
                    $obj->query("INSERT $tbl_student_noc SET `user_id`='{$_SESSION['sess_admin_id']}',`stu_id`='$new_id',type=1,transfer_status=1");  
                    $usql=$obj->query("select * from $tbl_filing_credentials where student_id='{$line->id}'",-1);//die();
                    $res1=$obj->fetchNextObject($usql);
                    $obj->query("INSERT INTO $tbl_filing_credentials SET `user_id`='{$_SESSION['sess_admin_id']}',`student_id`='$new_id',`cgi_user_id`='{$res1->cgi_user_id}',`cgi_password`='{$res1->cgi_password}',`cgi_email`='{$res1->cgi_email}',`email_password`='{$res1->email_password}',`recovery_email`='{$res1->recovery_email}',`recovery_number`='{$res1->recovery_number}',`security_answer`='{$res1->security_answer}',`ds_application_id`='{$res1->ds_application_id}',`status`='{$res1->status}',`pstatus`='{$res1->pstatus}',`savis_id`='{$res1->savis_id}',`savis_payment_status`='{$res1->savis_payment_status}',`university`='{$res1->university}',`ds_status`='{$res1->ds_status}',`gc_key`='{$res1->gc_key}',`gc_password`='{$res1->gc_password}',`gc_code`='{$res1->gc_code}',`security_question`='{$res1->security_question}',`recovery_question`='{$res1->recovery_question}',`recovery_annser`='{$res1->recovery_annser}',`transfer_status`='1'");  

                    header("location:student-editf.php?id=".base64_encode(base64_encode(base64_encode($new_id)))); 
                    exit();
                }else{
                    $res = $obj->fetchNextObject($count_stu);
                    $obj->query("UPDATE $tbl_student set c_id='".$_POST['allocate_counsellor']."', am_id=0, wc_id=0, am_assign_date_time=null, slot_executive_id=0 WHERE id={$res->id}");
                    $id = $res->id;
                    $sql = $obj->query("delete from $tbl_appointment where student_id='$id'",-1); 
                    // $sql = $obj->query("delete from $tbl_user_recovery where student_id='$id'",-1); 
                    // $sql = $obj->query("delete from $tbl_student_application where stu_id='$id'",-1); 
                    $sql = $obj->query("delete from $tbl_student_enrollment where stu_id='$id'",-1); 
                    $sql = $obj->query("delete from $tbl_student_noc where stu_id='$id'",-1); 
                    // $sql = $obj->query("delete from $tbl_student_notes where stu_id='$id'",-1); 
                    $sql = $obj->query("delete from $tbl_student_passport_noc where stu_id='$id'",-1); 
                    $sql = $obj->query("delete from $tbl_student_status where stu_id='$id'",-1); 
                    // $sql = $obj->query("delete from $tbl_student_updated_time where stu_id='$id'",-1); 
                    header("location:student-editf.php?id=".base64_encode(base64_encode(base64_encode($id))));
                    exit(); 
                }
                // header("location:student-editf.php?id=".base64_encode(base64_encode(base64_encode($new_id)))); 
   }else{
   header("location:slip.php?id=".base64_encode(base64_encode(base64_encode($id)))."&full_payment&type=".$payment_type.""); 
   }
}

if(isset($_POST['get_modal_data_fee'])){
    $id = $_POST['id'];
    $sql = $obj->query("select * from $tbl_visit where id='$id'");
    $result = $obj->fetchNextObject($sql);

   ?>
<div>
    <table class="table table-borderless table-sm px-3">
        <tr>
            <td>
                Visit date
            </td>
            <td>:</td>
            <td>
                <?=date('d-m-Y',strtotime($result->cdate))?>
            </td>
        </tr>
        <tr>
            <td>
                Student Name
            </td>
            <td>:</td>
            <td>
                <?=$result->applicant_name?>
            </td>
        </tr>
        <tr>
            <td>Student Code</td>
            <td>:</td>
            <?php
                $get_student = $obj->query("select student_no from $tbl_student where student_contact_no='".$result->applicant_contact_no."' or alternate_contact='".$result->applicant_contact_no."' or student_contact_no='".$result->applicant_alternate_no."' or alternate_contact='".$result->applicant_alternate_no."'");
                $student = $obj->fetchNextObject($get_student);
            ?>
            <td> <?=$student->student_no?></td>
        </tr>
        <!-- <tr>
                                <td>Email</td>
                                <td>:</td>
                                <td> <?=$result->enquiry_id?></td>
                            </tr> -->
        <tr>
            <td>Father Name</td>
            <td>:</td>
            <td> <?=$result->father_name?></td>
        </tr>
        <tr>
            <td>Contact No</td>
            <td>:</td>
            <td> <?=$result->applicant_contact_no?></td>
        </tr>
        <!-- <tr>
                                <td>Membership</td>
                                <td>:</td>
                                <td> <?=$result1->payment_type?></td>
                            </tr> -->
    </table>
    <?php
                           $sql2 = $obj->query("select * from $tbl_visit_fee where visit_id='$id' and payment_type='Registration'");
                           $result_fee = $obj->fetchNextObject($sql2);
                           $totalFiltered=$obj->numRows($sql2);
                        if($totalFiltered > 0){
                        ?>
    <p class="text-center bg-white table-title" style="font-weight:bold;color:black">Registration Payment History</p>

    <table class="table table-sm">
        <tr>
            <th>Registration Fee Details</th>
            <td>:</td>
            <th><?=date('d M, Y',strtotime($result_fee->payment_date))?></th>
        </tr>
        <tr>
            <td>Registration Amount</td>
            <td>:</td>
            <td>₹ <?=$result_fee->registration_amount?></td>
        </tr>
        <tr>
            <td>GST Amount</td>
            <td>:</td>
            <td>₹ <?=$result_fee->gst_amount?></td>
        </tr>
        <tr class="total">
            <td>TOTAL</td>
            <td>:</td>
            <td>₹ <?=$result_fee->total_amount?></td>
        </tr>
        <?php
        if($result_fee->cash != '' && $result_fee->cash != '0'){
        ?>
        <tr>
            <th>Cash</th>
            <td>:</td>
            <th>₹ <?=$result_fee->cash?></th>
        </tr>
        <?php } ?>
        <?php
        if($result_fee->upi != '' && $result_fee->upi != '0'){
        ?>
        <tr>
            <th>UPI (<?=$result_fee->upi_tid?>)</th>
            <td>:</td>
            <th>₹ <?=$result_fee->upi?></th>
        </tr>
        <?php } ?>
        <?php
        if($result_fee->bank != '' && $result_fee->bank != '0'){
        ?>
        <tr>
            <th>Net Banking (<?=$result_fee->bank_tid?>)</th>
            <td>:</td>
            <th>₹ <?=$result_fee->bank?></th>
        </tr>
        <?php } ?>
        <?php
        if($result_fee->cheque != '' && $result_fee->cheque != '0'){
        ?>
        <tr>
            <th>Cheque / DD (<?=$result_fee->cheque_tid?>)</th>
            <td>:</td>
            <th>₹ <?=$result_fee->cheque?></th>
        </tr>
        <?php } ?>
        <?php
        if($result_fee->swipe != '' && $result_fee->swipe != '0'){
        ?>
        <tr>
            <th>Swipe (<?=$result_fee->swipe_tid?>)</th>
            <td>:</td>
            <th>₹ <?=$result_fee->swipe?></th>
        </tr>
        <?php } ?>

    </table>
    <?php }
                         $sql2s = $obj->query("select * from $tbl_visit_fee where visit_id='$id' and (payment_type IN ('Enrollment', 'Direct Enrollment') OR payment_type LIKE '%Reapply%')");
                         $totalFiltered=$obj->numRows($sql2s);
                         if($totalFiltered > 0){
                         while($result_fee2 = $obj->fetchNextObject($sql2s)){
                            if($result_fee2->payment_type == 'Direct Enrollment' && $result_fee2->upi == null && $result_fee2->cheque == null && $result_fee2->swipe == null && $result_fee2->bank == null && $result_fee2->payment_date > $first_date && ($result->visa_sub_type == 3 || $result->visa_sub_type == 43 || $result->visa_sub_type == 44)){
                                $net_amount = $result_fee2->net_amount*10/100;
                                $gst_amount = $result_fee2->gst_amount*10/100;
                                $total_amount = $result_fee2->total_amount*10/100;
                                $amount_already_paid = $result_fee2->amount_already_paid*10/100;
                                $enrollment_amount = $result_fee2->enrollment_amount*10/100;
                                $discount_amount = $result_fee2->discount_amount*10/100;
                                $cash = $result_fee2->cash*10/100;
                                $ten_per = 1;
                            }else{
                                $net_amount = $result_fee2->net_amount;
                                $gst_amount = $result_fee2->gst_amount;
                                $total_amount = $result_fee2->total_amount;
                                $amount_already_paid = $result_fee2->amount_already_paid;
                                $enrollment_amount = $result_fee2->enrollment_amount;
                                $discount_amount = $result_fee2->discount_amount;
                                $cash = $result_fee2->cash;
                                $ten_per = 0;
                            }
                            ?>
    <!-- <p class="table-devider"></p> -->
    <p class="text-center bg-white table-title" style="font-weight:bold;color:black">
        <?=$result_fee2->payment_type == 'Enrollment' || $result_fee2->payment_type == 'Direct Enrollment' ? 'Enrollment' : 'Reapply'?>
        Payment History</p>
    <table class="table table-sm mb-3">
        <tr>
            <th>Enrollment Fee Details</th>
            <td>:</td>
            <th><?=date('d M, Y',strtotime($result_fee2->payment_date))?></th>
        </tr>

        <?php
                                    $sql2 = $obj->query("select * from $tbl_visit_fee where visit_id='$id' and payment_type='Registration'");
                                    $result2 = $obj->fetchNextObject($sql2);
                                    $result_fee_count = $obj->numRows($sql2);
                                    if($result_fee_count > 0 && $result_fee2->payment_type != 'Reapply'){
                                        ?>
        <tr>
            <td>Registration Paid</td>
            <td>:</td>
            <td>₹ <?=$result_fee2->amount_already_paid?></td>
        </tr>
        <tr>
            <td>Pending Enrollment Amount</td>
            <td>:</td>
            <td>₹ <?=$result_fee2->pending_enrollement_amount?></td>
        </tr>
        <?php
                                    }
                                ?>
        <tr>
            <td><?=$result_fee2->payment_type == 'Reapply' ? 'Reapply' : 'Enrollment'?> Amount</td>
            <td>:</td>
            <td>₹ <?=$enrollment_amount?></td>
        </tr>
        <tr>
            <td>Discount Amount</td>
            <td>:</td>
            <td>₹ <?=$discount_amount?></td>
        </tr>
        <tr>
            <td>Net Amount</td>
            <td>:</td>
            <td>₹ <?=$net_amount?></td>
        </tr>
        <?php
          if($result_fee_count > 0 && $result_fee2->payment_type != 'Reapply'){
            ?>
        <tr>
            <td>Registration GST Amount</td>
            <td>:</td>
            <td>₹ <?=$result2->gst_amount?></td>
        </tr>
        <?php } ?>
        <tr>
            <td><?=$result_fee2->payment_type == 'Reapply' ? 'Reapply' : 'Enrollment'?> GST Amount</td>
            <td>:</td>
            <td>₹ <?=$gst_amount?></td>
        </tr>
        <tr class="total">
            <td>TOTAL</td>
            <td>:</td>
            <td>₹ <?=$total_amount + $amount_already_paid + $result2->gst_amount?> <?=$ten_per == 1 ? '*' : ''?></td>
        </tr>
        <?php
        if($result_fee2->cash != '' && $result_fee2->cash != '0'){
        ?>
        <tr>
            <th>Cash</th>
            <td>:</td>
            <th>₹ <?=$cash?></th>
        </tr>
        <?php } ?>
        <?php
        if($result_fee2->upi != '' && $result_fee2->upi != '0'){
        ?>
        <tr>
            <th>UPI (<?=$result_fee2->upi_tid?>)</th>
            <td>:</td>
            <th>₹ <?=$result_fee2->upi?></th>
        </tr>
        <?php } ?>
        <?php
        if($result_fee2->bank != '' && $result_fee2->bank != '0'){
        ?>
        <tr>
            <th>Net Banking (<?=$result_fee2->bank_tid?>)</th>
            <td>:</td>
            <th>₹ <?=$result_fee2->bank?></th>
        </tr>
        <?php } ?>
        <?php
        if($result_fee2->cheque != '' && $result_fee2->cheque != '0'){
        ?>
        <tr>
            <th>Cheque / DD (<?=$result_fee2->cheque_tid?>)</th>
            <td>:</td>
            <th>₹ <?=$result_fee2->cheque?></th>
        </tr>
        <?php } ?>
        <?php
        if($result_fee2->swipe != '' && $result_fee2->swipe != '0'){
        ?>
        <tr>
            <th>Swipe (<?=$result_fee2->swipe_tid?>)</th>
            <td>:</td>
            <th>₹ <?=$result_fee2->swipe?></th>
        </tr>
        <?php } ?>
        <?php
        if($result_fee2->discount_amount!='' && $result_fee2->discount_amount!='0'){
            ?>
        <tr>
            <th>Discount Reason</th>
            <td>:</td>
            <th><?=$result_fee2->discount_reason?></th>
        </tr>
        <tr>
            <th>Discount Approved By</th>
            <td>:</td>
            <th><?=$result_fee2->accepted_by?></th>
        </tr>
        <?php
        }
        ?>

    </table>
    <?php } }
                         $sql2 = $obj->query("select * from $tbl_visit_fee where visit_id='$id' and payment_type='After Visa'");
                         $result_fee3 = $obj->fetchNextObject($sql2);
                         $totalFiltered=$obj->numRows($sql2);
                        if($totalFiltered > 0){
                            ?>
    <p class="text-center bg-white table-title" style="font-weight:bold;color:black">After Visa Payment History</p>
    <table class="table table-sm mb-3">
        <tr>
            <th>Aftter Visa Fee Details</th>
            <td>:</td>
            <th><?=date('d M, Y',strtotime($result_fee3->payment_date))?></th>
        </tr>
        <tr>
            <td>After Visa Amount</td>
            <td>:</td>
            <td>₹ <?=$result_fee3->enrollment_amount?></td>
        </tr>
        <tr>
            <td>Discount Amount</td>
            <td>:</td>
            <td>₹ <?=$result_fee3->discount_amount?></td>
        </tr>
        <tr>
            <td>Net Amount</td>
            <td>:</td>
            <td>₹ <?=$result_fee3->net_amount?></td>
        </tr>
        <tr>
            <td>GST Amount</td>
            <td>:</td>
            <td>₹ <?=$result_fee3->gst_amount?></td>
        </tr>
        <tr class="total">
            <td>TOTAL</td>
            <td>:</td>
            <td>₹ <?=$result_fee3->total_amount?></td>
        </tr>
        <?php
        if($result_fee3->cash != '' && $result_fee3->cash != '0'){
        ?>
        <tr>
            <th>Cash</th>
            <td>:</td>
            <th>₹ <?=$result_fee3->cash?></th>
        </tr>
        <?php } ?>
        <?php
        if($result_fee3->upi != '' && $result_fee3->upi != '0'){
        ?>
        <tr>
            <th>UPI (<?=$result_fee3->upi_tid?>)</th>
            <td>:</td>
            <th>₹ <?=$result_fee3->upi?></th>
        </tr>
        <?php } ?>
        <?php
        if($result_fee3->bank != '' && $result_fee3->bank != '0'){
        ?>
        <tr>
            <th>Net Banking (<?=$result_fee3->bank_tid?>)</th>
            <td>:</td>
            <th>₹ <?=$result_fee3->bank?></th>
        </tr>
        <?php } ?>
        <?php
        if($result_fee3->cheque != '' && $result_fee3->cheque != '0'){
        ?>
        <tr>
            <th>Cheque / DD (<?=$result_fee3->cheque_tid?>)</th>
            <td>:</td>
            <th>₹ <?=$result_fee3->cheque?></th>
        </tr>
        <?php } ?>
        <?php
        if($result_fee3->swipe != '' && $result_fee3->swipe != '0'){
        ?>
        <tr>
            <th>Swipe (<?=$result_fee3->swipe_tid?>)</th>
            <td>:</td>
            <th>₹ <?=$result_fee3->swipe?></th>
        </tr>
        <?php } ?>
        <?php
        if($result_fee3->discount_amount!='' && $result_fee3->discount_amount!='0'){
            ?>
        <tr>
            <th>Discount Reason</th>
            <td>:</td>
            <th><?=$result_fee3->discount_reason?></th>
        </tr>
        <tr>
            <th>Discount Approved By</th>
            <td>:</td>
            <th><?=$result_fee3->accepted_by?></th>
        </tr>
        <?php
        }
        ?>

    </table>
    <?php
      } ?>
</div>
<?php
}

if(isset($_POST['change_audit_id'])){
    $sql=$obj->query("update $tbl_visit_fee set audit_status = 1 where id='".$_POST['change_audit_id']."'");
    echo 1;exit;
}
if(isset($_POST['change_noc_id'])){
    $sql=$obj->query("update $tbl_student_document set with_financial_verify = 1 where stu_id='".$_POST['change_noc_id']."'");
    $sql=$obj->query("INSERT $tbl_student_filing_noc SET `user_id`='".$_SESSION['sess_admin_id']."',`stu_id`='".$_POST['change_noc_id']."',value='second_affidavit', status=1");
    echo 1;exit;
}
if(isset($_POST['change_noc_id1'])){
    $sql=$obj->query("update $tbl_student_document set verify = 1 where stu_id='".$_POST['change_noc_id1']."'");
    $get = $obj->query("select * from $tbl_student_filing_noc where `stu_id`='".$_POST['change_noc_id1']."' and `value`='Affidavit'");
       if($obj->numRows($get) > 0){
           $sql=$obj->query("UPDATE $tbl_student_filing_noc SET `user_id`='".$_SESSION['sess_admin_id']."', status=1 where `stu_id`='".$_POST['change_noc_id1']."' and value='Affidavit'");
       }else{
    $sql=$obj->query("INSERT $tbl_student_filing_noc SET `user_id`='".$_SESSION['sess_admin_id']."',`stu_id`='".$_POST['change_noc_id1']."',value='Affidavit', status=1");
       }
    echo 1;exit;
}

if(isset($_POST['change_financial_id1'])){
    $sql=$obj->query("update $tbl_student_document set financial_verify = 1 where stu_id='".$_POST['change_financial_id1']."'");
    // $get = $obj->query("select * from $tbl_student_filing_noc where `stu_id`='".$_POST['change_financial_id1']."' and `value`='Financials'");
    //    if($obj->numRows($get) > 0){
    //     //    $sql=$obj->query("UPDATE $tbl_student_filing_noc SET `user_id`='".$_SESSION['sess_admin_id']."', status=1 where `stu_id`='".$_POST['change_financial_id1']."' and value='Financials'");
    //    }else{
    // // $sql=$obj->query("INSERT $tbl_student_filing_noc SET `user_id`='".$_SESSION['sess_admin_id']."',`stu_id`='".$_POST['change_financial_id1']."',value='Financials', status=1");
    //    }
    echo 1;exit;
}
if(isset($_POST['change_financial_id1_dis1'])){
    $sql=$obj->query("update $tbl_student_document set financial_verify = 2 where stu_id='".$_POST['change_financial_id1_dis1']."'");
    echo 1;exit;
}
if(isset($_POST['change_noc_id_dis'])){
    $sql=$obj->query("update $tbl_student_document set with_financial_verify = 2 where stu_id='".$_POST['change_noc_id_dis']."'");
    echo 1;exit;
}
if(isset($_POST['change_noc_id_dis1'])){
    $sql=$obj->query("update $tbl_student_document set verify = 2 where stu_id='".$_POST['change_noc_id_dis1']."'");
    echo 1;exit;
}

if(isset($_POST['btn_add_appointment'])){
    if (isset($_FILES['file']) && $_FILES['file']['error'] === UPLOAD_ERR_OK) {
        $csvFile = $_FILES['file']['tmp_name'];
        
        $handle = fopen($csvFile, 'r');
        
        $data = [];
        $c = 1;
        while (($row = fgetcsv($handle)) !== false) {
            if($c != 1){
                $sql='';
                $user_id = $obj->escapestring($row['0']);
                if($user_id!=''){
                    $sql .= "user_id='$user_id'";
                }
                $student_ids = $obj->escapestring($row['1']);
                if($student_ids!=''){
                    $get_s = $obj->query("select * from $tbl_student where student_no='$student_ids'");
                    $res_s=$obj->fetchNextObject($get_s);
                    $res_s_count=$obj->numRows($get_s);
                    $student_id = $res_s->id;
                    $sql .= ",student_id='$student_id'";
                }
                $slot_executive_id =$obj->escapestring($row['2']);
                if($slot_executive_id!=''){
                    $sql .= ",slot_executive_id='$slot_executive_id'";
                }
                $slot_type = $obj->escapestring($row['3']);
                if($slot_type!=''){
                    $sql .= ",slot_type='$slot_type'";
                }

                $reciept_no = $obj->escapestring($row['4']);
                if($reciept_no!=''){
                    $sql .= ",reciept_no='$reciept_no'";
                }
                $slot_agent_id = $obj->escapestring($row['5']);
                if($slot_agent_id!=''){
                    $sql .= ",slot_agent_id='$slot_agent_id'";
                }
                $priority = $obj->escapestring($row['6']);
                if($priority!=''){
                    $sql .= ",priority='$priority'";
                }
                $preference = $obj->escapestring($row['7']);
                if($preference!=''){
                    $sql .= ",preference='$preference'";
                }
                $biometric_date = $obj->escapestring($row['8']);
                if($biometric_date!=''){
                    $biometric_date = str_replace('/','-',$biometric_date);
                    $biometric_date = date('Y-m-d',strtotime($biometric_date));
                    $sql .= ",biometric_date='$biometric_date'";
                }
                $biometric_location = $obj->escapestring($row['9']);
                if($biometric_location!=''){
                    $sql .= ",biometric_location='$biometric_location'"; 
                }
                
                $interview_date = $obj->escapestring($row['10']);
                if($interview_date!=''){
                    $interview_date = str_replace('/','-',$interview_date);
                    $interview_date = date('Y-m-d',strtotime($interview_date));
                    $sql .= ",interview_date='$interview_date'";
                }

                $pdf_status = $obj->escapestring($row['12']);
                if($pdf_status!=''){
                    $sql .= ",pdf_status='$pdf_status'";
                }

                $interview_location=$obj->escapestring($row['11']);
                if($interview_location!=''){
                    $sql .= ",interview_location='$interview_location'";
                }

                $id_owner=$obj->escapestring($row['13']);
                if($id_owner!=''){
                    $sql .= ",id_owner='$id_owner'";
                }

                $refund_status	=$obj->escapestring($row['14']);
                if($refund_status !=''){
                    $sql .= ",refund_status	='$refund_status'";
                }

                $slot_status	=$obj->escapestring($row['15']);
                if($slot_status !=''){
                    $sql .= ",slot_status='$slot_status'";
                }
                $fee_status	=$obj->escapestring($row['16']);
                if($fee_status !=''){
                    $sql .= ",fee_status='$fee_status'";
                }
                $slot_type1	=$obj->escapestring($row['17']);
                if($slot_type1 !=''){
                    $sql .= ",slot_type1='$slot_type1'";
                }
                // echo $sql.'<br><br>';
                $get_a = $obj->query("select * from $tbl_appointment where student_id='$student_id'");
                $res_a=$obj->numRows($get_a);
                if($student_ids!='' && $res_s_count > 0){
                if ($res_a==0){
                    $obj->query("insert into $tbl_student_status set `parent_id`='0',`stu_id`='$student_id',`stage_id`='34',`cstatus`='Move to Visa Appointment',`remarks`='Appointment Booked',`user_id`='$user_id'",-1);	
                    $obj->query("insert into $tbl_appointment set $sql",-1);	
                }else{
                    $obj->query("UPDATE $tbl_appointment set $sql where student_id='$student_id'",-1);
                }
            }
            }
            $c++;
        }
        // die;
        $_SESSION['sess_msg'] = 'CSV Uploaded Successfully...';
        header("location:add-appointment-file.php");
    }else{
        $_SESSION['sess_msg_error'] = 'Something wents wrong...';
        header("location:add-appointment-file.php");
    }
}

if(isset($_POST['btn_add_filling'])){
    if (isset($_FILES['file']) && $_FILES['file']['error'] === UPLOAD_ERR_OK) {
        $csvFile = $_FILES['file']['tmp_name'];
        
        $handle = fopen($csvFile, 'r');
        
        $data = [];
        $c = 1;
        while (($row = fgetcsv($handle)) !== false) {
            if($c != 1){
                $sql='';
                $user_id = $obj->escapestring($row['0']);
                if($user_id!=''){
                    $sql .= "user_id='$user_id'";
                }
                $student_ids = $obj->escapestring($row['1']);
                if($student_ids!=''){
                    $get_s = $obj->query("select * from $tbl_student where student_no='$student_ids'");
                    $res_s=$obj->fetchNextObject($get_s);
                    $res_s_count=$obj->numRows($get_s);
                    $student_id = $res_s->id;
                    $sql .= ",student_id='$student_id'";
                }
                $fe_id =$obj->escapestring($row['2']);
                if($fe_id!=''){
                    $sql .= ",fe_id='$fe_id'";
                }
                $cgi_user_id = $obj->escapestring($row['3']);
                if($cgi_user_id!=''){
                    $sql .= ",cgi_user_id='$cgi_user_id'";
                }

                $cgi_password = $obj->escapestring($row['4']);
                if($cgi_password!=''){
                    $sql .= ",cgi_password='$cgi_password'";
                }
                $cgi_email = $obj->escapestring($row['5']);
                if($cgi_email!=''){
                    $sql .= ",cgi_email='$cgi_email'";
                }
                $email_password = $obj->escapestring($row['6']);
                if($email_password!=''){
                    $sql .= ",email_password='$email_password'";
                }
                $recovery_email = $obj->escapestring($row['7']);
                if($recovery_email!=''){
                    $sql .= ",recovery_email='$recovery_email'";
                }
                $recovery_number = $obj->escapestring($row['8']);
                if($recovery_number!=''){
                    $sql .= ",recovery_number='$recovery_number'";
                }
                $security_answer = $obj->escapestring($row['9']);
                if($security_answer!=''){
                    $sql .= ",security_answer='$security_answer'";
                }
                
                $ds_application_id = $obj->escapestring($row['10']);
                if($ds_application_id!=''){
                    $sql .= ",ds_application_id='$ds_application_id'";
                }

                $status = $obj->escapestring($row['11']);
                if($status!=''){
                    $sql .= ",status='$status'";
                }

                $pstatus=$obj->escapestring($_POST['12']);
                if($pstatus!=''){
                    $sql .= ",pstatus='$pstatus'";
                }

                $savis_id=$obj->escapestring($_POST['13']);
                if($savis_id!=''){
                    $sql .= ",savis_id='$savis_id'";
                }

                $savis_payment_status	=$obj->escapestring($_POST['14']);
                if($savis_payment_status !=''){
                    $sql .= ",savis_payment_status	='$savis_payment_status'";
                }

                $ds_status	=$obj->escapestring($_POST['15']);
                if($ds_status !=''){
                    $sql .= ",ds_status	='$ds_status'";
                }
                $get_a = $obj->query("select * from $tbl_filing_credentials where student_id='$student_id'");
                $res_a=$obj->numRows($get_a);
                if($student_ids!='' && $res_s_count > 0){
                if ($res_a==0){
                    // $obj->query("insert into $tbl_student_status set `parent_id`='0',`stu_id`='$student_id',`stage_id`='34',`cstatus`='Move to Visa Appointment',`remarks`='Appointment Booked',`user_id`='$user_id'",-1);	
                    $obj->query("insert into $tbl_filing_credentials set $sql",-1);	
                }else{
                    $obj->query("UPDATE $tbl_filing_credentials set $sql where student_id='$student_id'",-1);
                }
            }
            }
            $c++;
        }
        $_SESSION['sess_msg'] = 'CSV Uploaded Successfully...';
        header("location:add-filing-csv.php");
    }else{
        $_SESSION['sess_msg_error'] = 'Something wents wrong...';
        header("location:add-filing-csv.php");
    }
}


if(isset($_POST['btn_add_enrollment'])){
    if (isset($_FILES['file']) && $_FILES['file']['error'] === UPLOAD_ERR_OK) {
        $csvFile = $_FILES['file']['tmp_name'];
        
        $handle = fopen($csvFile, 'r');
        
        $data = [];
        $c = 1;
        while (($row = fgetcsv($handle)) !== false) {
            if($c != 1){
                $sql='';
                $user_id = $obj->escapestring($row['0']);
                if($user_id!=''){
                    $sql .= "user_id='$user_id'";
                }
                $student_ids = $obj->escapestring($row['1']);
                if($student_ids!=''){
                    $get_s = $obj->query("select * from $tbl_student where student_no='$student_ids'");
                    $res_s=$obj->fetchNextObject($get_s);
                    $res_s_count=$obj->numRows($get_s);
                    $student_id = $res_s->id;
                    $sql .= ",stu_id='$student_id'";
                }
                
                $portal_id	 = $obj->escapestring($row['2']);
                if($portal_id!=''){
                    $sql .= ",portal_id='$portal_id'";
                }
                $visa_issue_date = $obj->escapestring($row['3']);
                if($visa_issue_date!=''){
                    $visa_issue_date = date('Y-m-d',strtotime($visa_issue_date));
                    $sql .= ",visa_issue_date='$visa_issue_date'";
                }
                $university_name = $obj->escapestring($row['4']);
                if($university_name!=''){
                    $sql .= ",university_name='$university_name'";
                }
                $passport_status = $obj->escapestring($row['5']);
                if($passport_status!=''){
                    $sql .= ",passport_status='$passport_status'";
                }
                $after_visa_fee = $obj->escapestring($row['6']);
                if($after_visa_fee!=''){
                    $sql .= ",after_visa_fee='$after_visa_fee'";
                }
                $enrollment_status = $obj->escapestring($row['7']);
                if($enrollment_status!=''){
                    $sql .= ",enrollment_status='$enrollment_status'";
                }
                $mail_id = $obj->escapestring($row['8']);
                if($mail_id!=''){
                    $sql .= ",mail_id='$mail_id'";
                }
                $mail_password = $obj->escapestring($row['9']);
                if($mail_password!=''){
                    $sql .= ",mail_password='$mail_password'";
                }
                $university_portal_login	 = $obj->escapestring($row['10']);
                if($university_portal_login!=''){
                    $sql .= ",university_portal_login='$university_portal_login'";
                }
                $university_portal_password = $obj->escapestring($row['11']);
                if($university_portal_password!=''){
                    $sql .= ",university_portal_password='$university_portal_password'";
                }
                $advisor_meeting = $obj->escapestring($row['12']);
                if($advisor_meeting!=''){
                    $sql .= ",advisor_meeting='$advisor_meeting'";
                }
                $classes_start_date = $obj->escapestring($row['13']);
                if($classes_start_date!=''){
                    $classes_start_date = date('Y-m-d',strtotime($classes_start_date));
                    $sql .= ",classes_start_date='$classes_start_date'";
                }
                $total_fee = $obj->escapestring($row['14']);
                if($total_fee!=''){
                    $sql .= ",total_fee='$total_fee'";
                }
                $minimum_fee = $obj->escapestring($row['15']);
                if($minimum_fee!=''){
                    $sql .= ",minimum_fee='$minimum_fee'";
                }
                $rate = $obj->escapestring($row['16']);
                if($rate!=''){
                    $sql .= ",rate='$rate'";
                }
                $fee_in_inr = $obj->escapestring($row['17']);
                if($fee_in_inr!=''){
                    $sql .= ",fee_in_inr='$fee_in_inr'";
                }$fee_payment = $obj->escapestring($row['18']);
                if($fee_payment!=''){
                    $sql .= ",fee_payment='$fee_payment'";
                }$sattlement_amount = $obj->escapestring($row['19']);
                if($sattlement_amount!=''){
                    $sql .= ",sattlement_amount='$sattlement_amount'";
                }$sattlement_amount_status = $obj->escapestring($row['20']);
                if($sattlement_amount_status!=''){
                    $sql .= ",sattlement_amount_status='$sattlement_amount_status'";
                }$fee_paid_through = $obj->escapestring($row['21']);
                if($fee_paid_through!=''){
                    $sql .= ",fee_paid_through='$fee_paid_through'";
                }$payment_method = $obj->escapestring($row['22']);
                if($payment_method!=''){
                    $sql .= ",payment_method='$payment_method'";
                }$tt_receipt_no = $obj->escapestring($row['23']);
                if($tt_receipt_no!=''){
                    $sql .= ",tt_receipt_no='$tt_receipt_no'";
                }
                $refund_reason = $obj->escapestring($row['24']);
                if($refund_reason!=''){
                    $sql .= ",refund_reason='$refund_reason'";
                }
                $refund_applied_date = $obj->escapestring($row['25']);
                if($refund_applied_date!=''){
                    $sql .= ",refund_applied_date='$refund_applied_date'";
                }
                $refund_commission_committed = $obj->escapestring($row['26']);
                if($refund_commission_committed!=''){
                    $sql .= ",refund_commission_committed='$refund_commission_committed'";
                }
                $refund_status = $obj->escapestring($row['27']);
                if($refund_status!=''){
                    $sql .= ",refund_status='$refund_status'";
                }
                $refund_payment_status = $obj->escapestring($row['28']);
                if($refund_payment_status!=''){
                    $sql .= ",refund_payment_status='$refund_payment_status'";
                }
                $refund_received_amount = $obj->escapestring($row['29']);
                if($refund_received_amount!=''){
                    $sql .= ",refund_received_amount='$refund_received_amount'";
                }
                $refund_comission_status = $obj->escapestring($row['30']);
                if($refund_comission_status!=''){
                    $sql .= ",refund_comission_status='$refund_comission_status'";
                }
                $refund_comission_received = $obj->escapestring($row['31']);
                if($refund_comission_received!=''){
                    $sql .= ",refund_comission_received='$refund_comission_received'";
                }
                $mode = $obj->escapestring($row['32']);
                if($mode!=''){
                    $sql .= ",mode='$mode'";
                }
                $travel_status = $obj->escapestring($row['33']);
                if($travel_status!=''){
                    $sql .= ",travel_status='$travel_status'";
                }
                // $video_shoot = $obj->escapestring($row['33']);
                // if($video_shoot!=''){
                //     $sql .= ",video_shoot='$video_shoot'";
                // }
            //     $sql1 = '';
            //     $travel_status = $obj->escapestring($row['34']);
            //     if($travel_status!=''){
                //         $sql1 .= "user_id='$user_id'";
                //         $sql1 .= ",type='4'";
                //         $sql1 .= ",travel_status='$travel_status'";
                //     }
                
                //     $get_as = $obj->query("select * from $tbl_student_noc where stu_id='$student_id'");
                //     $res_as=$obj->numRows($get_as);
                //     if($student_ids!='' && $res_s_count > 0){
            //     if ($res_as==0){
                //         $obj->query("insert into $tbl_student_noc set $sql1",-1);	
                //     }else{
                    //         $obj->query("UPDATE $tbl_student_noc set $sql1 where stu_id='$student_id'",-1);
                    //     }
                    // }
                    
                    $get_a = $obj->query("select * from $tbl_student_enrollment where stu_id='$student_id'");
                    $res_a=$obj->numRows($get_a);
                    if($student_ids!='' && $res_s_count > 0){
                        if ($res_a==0){
                            $obj->query("insert into $tbl_student_enrollment set $sql",-1);	
                }else{
                    $obj->query("UPDATE $tbl_student_enrollment set $sql where stu_id='$student_id'",-1);
                }
            }
            }
            $c++;
        }
        $_SESSION['sess_msg'] = 'CSV Uploaded Successfully...';
        header("location:add-filing-csv.php");
    }else{
        $_SESSION['sess_msg_error'] = 'Something wents wrong...';
        header("location:add-filing-csv.php");
    }
}

if(isset($_GET['delete_visa_sub_type'])){
    $id = $_GET['delete_visa_sub_type'];
    $obj->query("delete from $tbl_visa_sub_type where id='$id'",-1);
    $_SESSION['sess_msg']='Visa Sub Type deleted sucessfully';   
    header('location:manage-visa-sub-type.php');
}

if(isset($_POST['visa_type'])){
    $country_id = $_POST['country_id'];
    $visa_type = $_POST['visa_type'];
    $sql=$obj->query("select * from $tbl_visa_sub_type where 1=1 and country_id='$country_id' and visa_type='$visa_type'",$debug=-1);
    ?>
<option value="">Select Visa Sub Type</option>
<?php
	while($line=$obj->fetchNextObject($sql)){
    ?>
<option value="<?=$line->id?>"><?=$line->visa_sub_type?></option>
<?php
    }
}

if(isset($_POST['get_visa_sub_type'])){
    $_SESSION['visa_sub_type'] = $_POST['get_visa_sub_type'];
}

if(isset($_POST['change_visa_type'])){
    $visa_types = $_POST['change_visa_type'];
    $_SESSION['visa_type_session'] = $visa_types;
    // $id = $_POST['id'];
    // $type = $_POST['type'];
    // $visit_id = $_POST['visit_id'];
    //     $visa_type = " ,visa_type='".$visa_types."'";
    //     if($id != ''){
    //         $sql="UPDATE $tbl_visit_fee SET `status`='1',payment_type='$type',visit_id='$visit_id' $visa_type where id='$id'"; 
    //         $obj->query($sql);
    //         echo $id;
    //     }else{
    //         $sql="INSERT $tbl_visit_fee SET `status`='1',payment_type='$type',visit_id='$visit_id' $visa_type"; 
    //         $obj->query($sql);
    //         echo $obj->lastInsertedId();
    //     }
}

if(isset($_POST['change_counsellor_id'])){
    $id = $_POST['change_counsellor_id'];
    $clSql = $obj->query("select * from $tbl_admin where status=1 and level_id=4 and FIND_IN_SET($id, branch_id) order by name");
    while($clResult = $obj->fetchNextObject($clSql)){?>
<option value="<?php echo $clResult->id; ?>">
    <?php echo $clResult->name; ?></option>
<?php }
}
if(isset($_POST['change_management_member'])){
    $id = $_POST['change_management_member'];
    echo '<option value="">Select Management Member</option>';
    $clSql = $obj->query("select * from $tbl_admin where 1=1 and status=1 and level_id in (1,19) and id not in (1,182,218) and branch_id and FIND_IN_SET(".$id.", branch_id)");
    while($clResult = $obj->fetchNextObject($clSql)){?>
<option value="<?php echo $clResult->id; ?>">
    <?php echo $clResult->name; ?></option>
<?php }
}

if(isset($_POST['chagne_refund_status_id'])){
    $id = $_POST['chagne_refund_status_id'];
    $obj->query("update $tbl_student set refund_status='".$_POST['status']."' where id='$id'",-1);
}

if(isset($_POST['update_remark'])){
    $remark = $_POST['remark'];
    $id = $_POST['id'];
    $obj->query("update $tbl_visit_fee set remark='$remark' where id='$id'",-1);
}
if(isset($_POST['update_remark_of_affidavit'])){
    $remark = $obj->escapestring($_POST['remark']);
    $id = $_POST['id'];
    $obj->query("update $tbl_student set affidavit_remarks='$remark' where id='$id'",-1);
}
if(isset($_POST['update_remark_of_affidavit1'])){
    $remark = $obj->escapestring($_POST['remark']);
    $id = $_POST['id'];
    $obj->query("update $tbl_student set with_financial_affidavit_remark='$remark' where id='$id'",-1);
}

if(isset($_GET['delete_pass_noc'])){
    $id = $_GET['delete_pass_noc'];
    $type = $_GET['type'];
    $obj->query("delete from $tbl_student_passport_noc where stu_id='$id' and value='$type'",-1);
    header('location:student-editf.php?id='.base64_encode(base64_encode(base64_encode($id))));
}

if(isset($_GET['delete_filing_noc'])){
    $id = $_GET['delete_filing_noc'];
    $type = $_GET['type'];
    $obj->query("delete from $tbl_student_filing_noc where stu_id='$id' and value='$type'",-1);
    header('location:student-editf.php?id='.base64_encode(base64_encode(base64_encode($id))));
}
if(isset($_POST['change_remarks'])){
    $stu_id = $_POST['stu_id'];
    $data = [];
    $clSql = $obj->query("SELECT * FROM $tbl_student_application WHERE `stu_id` = '$stu_id' AND `status` = 'I-20 Received'",-1);
    while($line = $obj->fetchNextObject($clSql)){ 
        $data[] = getField('name','tbl_univercity',$line->college_name) != '' ?getField('name','tbl_univercity',$line->college_name) : $line->college_name;
    }
    echo implode('/ ',$data);
}
if(isset($_GET['change_level_id'])){
    $id = base64_decode(base64_decode(base64_decode($_GET['change_level_id'])));

    $sql = $obj->query("select * from $tbl_admin where id='$id'",-1); //die;
    $line = mysqli_fetch_assoc($sql);
    $_SESSION['sess_admin_id']=$line['id'];
    $_SESSION['sess_admin_username']=$line['username'];
    $_SESSION['level_id']=$line['level_id'];
    $_SESSION['additional_role']=$line['additional_role'];
   
    setcookie('mobile', $line['phone'], time() + (86400 * 30), "/"); 
    
  
        ms_redirect("welcome.php");     
}

if(isset($_GET['delete_stu_id'])){
    $id = base64_decode(base64_decode(base64_decode($_GET['delete_stu_id'])));
    $sql = $obj->query("delete from $tbl_student where id='$id'",-1); 
    $sql = $obj->query("delete from $tbl_appointment where student_id='$id'",-1); 
    $sql = $obj->query("delete from $tbl_student_application where stu_id='$id'",-1); 
    $sql = $obj->query("delete from $tbl_student_diploma where sutdent_id='$id'",-1); 
    $sql = $obj->query("delete from $tbl_student_document where stu_id='$id'",-1); 
    $sql = $obj->query("delete from $tbl_student_english_proficiency where sutdent_id='$id'",-1); 
    $sql = $obj->query("delete from $tbl_student_enrollment where stu_id='$id'",-1); 
    $sql = $obj->query("delete from $tbl_student_experience where sutdent_id='$id'",-1); 
    $sql = $obj->query("delete from $tbl_student_found where sutdent_id='$id'",-1); 
    $sql = $obj->query("delete from $tbl_student_noc where stu_id='$id'",-1); 
    $sql = $obj->query("delete from $tbl_student_notes where stu_id='$id'",-1); 
    $sql = $obj->query("delete from $tbl_student_passport_noc where stu_id='$id'",-1); 
    $sql = $obj->query("delete from $tbl_student_relation where sutdent_id='$id'",-1); 
    $sql = $obj->query("delete from $tbl_student_status where stu_id='$id'",-1); 
    $sql = $obj->query("delete from $tbl_student_univercity_course where sutdent_id='$id'",-1); 
    $sql = $obj->query("delete from $tbl_student_updated_time where stu_id='$id'",-1); 
    $sql = $obj->query("delete from $tbl_student_work_experience where sutdent_id='$id'",-1);
    $_SESSION['success'] = 1;
    header('location:student-list.php');
}

if (isset($_POST['transfer'])) {
    $old_code = $_POST['old_ibt_code'];
    $new_code = $_POST['new_ibt_code'];
    $new_id = $_POST['new_id'];
    $obj->query("update $tbl_student set transfer_id='$old_code' where id='$new_id'",-1); 

    $sql = $obj->query("SELECT id,country_id FROM $tbl_student WHERE student_no = '$old_code'", -1);
    $line = $obj->fetchNextObject($sql);

    $sql2 = $obj->query("SELECT id,country_id FROM $tbl_student WHERE student_no = '$new_code'", -1);
    $line2 = $obj->fetchNextObject($sql2);

    $sql1 = $obj->query("SELECT * FROM $tbl_student_document WHERE stu_id = '{$line->id}'", -1);
    $file_uplaod = false;
    if($obj->numRows($sql1) > 0){
    while ($res = $obj->fetchNextObject($sql1)) {
        $new_file = str_replace($old_code, $new_code, $res->name);
        if (copy('uploads/' . $res->name, 'uploads/' . $new_file)) {
            $file_uplaod = $obj->query("INSERT INTO $tbl_student_document SET stu_id = '$new_id', dtype = '{$res->dtype}', `name` = '$new_file', `orgname` = '$new_file', user_id = '" . $_SESSION['sess_admin_id'] . "', desiredExt = '{$res->desiredExt}', transfer_status = 1", -1);
        }
    }
    }else{
        $file_uplaod = true;
    }
    if($line->country_id == $line2->country_id && $file_uplaod){
        $sql3 = $obj->query("SELECT * FROM $tbl_student_application WHERE stu_id = '{$line->id}'", -1);
        while ($totald = $obj->fetchNextObject($sql3)) {
            if($totald->status == 'I-20 Received'){
                $status = 'I-20 Received(Old)';
            }else{
                $status = $totald->status;
            }
            $obj->query("insert into $tbl_student_application set stu_id='$new_id',college_name='".$totald->college_name."',location='".$totald->location."',course='".$totald->course."',month='".$totald->month."',year='".$totald->year."',status='$status',portal_status='".$totald->portal_status."',remarks='".$obj->escapestring($totald->remarks)."',user_id='".$totald->user_id."',parent_id='".$totald->parent_id."',cdate='".$totald->cdate."',portal_id='".$totald->portal_id."',university_id='".$totald->university_id."',university_pass='".$totald->university_pass."',transfer_status=1", -1);
        }

        $sql31 = $obj->query("SELECT * FROM $tbl_user_recovery WHERE student_id = '{$line->id}'", -1);
    while ($totald = $obj->fetchNextObject($sql31)) {
        $obj->query("insert into $tbl_user_recovery set student_id='$new_id',user_id='".$totald->user_id."',offical_email='".$totald->offical_email."',password='".$totald->password."',recovery_email='".$totald->recovery_email."',recovery_number='".$totald->recovery_number."',transfer_status=1", -1);
    }
    $obj->query("INSERT $tbl_student_noc SET `user_id`='{$_SESSION['sess_admin_id']}',`stu_id`='$new_id',type=1,transfer_status=1");  
    $usql=$obj->query("select * from $tbl_filing_credentials where student_id='{$line->id}'",-1);//die();
    $res1=$obj->fetchNextObject($usql);
    $obj->query("INSERT INTO $tbl_filing_credentials SET `user_id`='{$_SESSION['sess_admin_id']}',`student_id`='$new_id',`cgi_user_id`='{$res1->cgi_user_id}',`cgi_password`='{$res1->cgi_password}',`cgi_email`='{$res1->cgi_email}',`email_password`='{$res1->email_password}',`recovery_email`='{$res1->recovery_email}',`recovery_number`='{$res1->recovery_number}',`security_answer`='{$res1->security_answer}',`ds_application_id`='{$res1->ds_application_id}',`status`='{$res1->status}',`pstatus`='{$res1->pstatus}',`savis_id`='{$res1->savis_id}',`savis_payment_status`='{$res1->savis_payment_status}',`university`='{$res1->university}',`ds_status`='{$res1->ds_status}',`gc_key`='{$res1->gc_key}',`gc_password`='{$res1->gc_password}',`gc_code`='{$res1->gc_code}',`security_question`='{$res1->security_question}',`recovery_question`='{$res1->recovery_question}',`recovery_annser`='{$res1->recovery_annser}',`transfer_status`='1'");  
}
    header('Location: student-editf.php?id=' . base64_encode(base64_encode(base64_encode($new_id))));
}

if(isset($_GET['transfer_undo'])){
    $new_id = $_GET['transfer_undo'];
    $result = $obj->query("SELECT name FROM $tbl_student_document WHERE stu_id='$new_id' and transfer_status=1", -1);
    while ($row = $obj->fetchNextObject($result)) {
        $filePath = 'uploads/'.$row->name;
        if (file_exists($filePath)) {
            unlink($filePath);
        }
    }
    $sql = $obj->query("delete from $tbl_student_document where stu_id='$new_id' and transfer_status=1",-1); 
    $sql = $obj->query("delete from $tbl_student_application where stu_id='$new_id' and transfer_status=1",-1); 
    $sql = $obj->query("delete from $tbl_student_noc where stu_id='$new_id' and transfer_status=1",-1); 
    $sql = $obj->query("delete from $tbl_filing_credentials where student_id='$new_id' and transfer_status=1",-1); 
    $sql = $obj->query("delete from $tbl_user_recovery where student_id='$new_id' and transfer_status=1",-1); 
    if($sql){
        header('Location: student-editf.php?id=' . base64_encode(base64_encode(base64_encode($new_id))));
    }
}

if(isset($_GET['claim_id'])){
    $id = base64_decode(base64_decode(base64_decode($_GET['claim_id'])));
    $sql = $obj->query("insert into $tbl_visit_claim set user_id='{$_SESSION['sess_admin_id']}',visit_id='$id'",-1); 
    $sql = $obj->query("update $tbl_visit set claim_staus='1' where id='$id'",-1); 
    header('Location: visit-list.php');
}

if(isset($_POST['change_claim'])){
    $id = $_POST['change_claim'];
    $type = $_POST['type'];
    $user_id = $_POST['user_id'];
    $claim_id = $_POST['claim_id'];
    if($type == 'approve'){
        $sql = $obj->query("update $tbl_visit_claim set updated_by='{$_SESSION['sess_admin_id']}', status = 1 where id='$claim_id'",-1); 
        $sql = $obj->query("update $tbl_visit set claim_staus='2',telecaller_id='$user_id' where id='$id'",-1); 
        $sql_v= $obj->query("select * from $tbl_visit WHERE id='$id'"); 
        $visa =$obj->fetchNextObject($sql_v);
        $sql = $obj->query("update $tbl_student set crm_executive_id='$user_id' where alternate_contact='".$visa->applicant_contact_no."' or student_contact_no='".$visa->applicant_contact_no."' or alternate_contact='".$visa->applicant_alternate_no."' or student_contact_no='".$visa->applicant_alternate_no."'",-1); 
        echo 1;exit;
    }elseif($type == 'transfer'){
        
       
        $sql_v= $obj->query("select * from $tbl_visit WHERE id='$id'"); 
        $visa =$obj->fetchNextObject($sql_v);




        $sql=" crm_executive_id='$user_id',source='".$visa->source."'";
  
    $applicant_name=$obj->escapestring($visa->applicant_name);
    if($applicant_name!=''){
        $sql .= ",applicant_name='$applicant_name'";
    }
    $applicant_contact_no=$obj->escapestring($visa->applicant_contact_no);
    if($applicant_contact_no!=''){
        $sql .= ",applicant_contact_no='$applicant_contact_no'";
    }
    $applicant_alternate_no=$obj->escapestring($visa->applicant_alternate_no);
    if($applicant_alternate_no!=''){ 
        $sql .= ",applicant_alternate_no='$applicant_alternate_no'";
    }
    $state_id=$obj->escapestring($visa->state_id);
    if($state_id!=''){
        $sql .= ",state_id='$state_id'";
    }
    $city_id=$obj->escapestring($visa->city_id);
    if($city_id!='' && $city_id!=1000){
        $sql .= ",city_id='$city_id'";
    }
 
    $visa_type=$visa->visa_type;
    if($visa_type!=''){
        $sql .= ",visa_type='$visa_type'";
    }
    
    $pre_country_id=$visa->pre_country_id;
    if($pre_country_id!=''){
        $sql .= ",pre_country_id='$pre_country_id'";
    }

    $branch_id=$visa->branch_id;
    if($branch_id!=''){
        $sql .= ",branch_id='$branch_id'";
    }
    $sqls = $obj->query("select * from $tbl_lead where applicant_alternate_no='".$visa->applicant_contact_no."' or applicant_contact_no='".$visa->applicant_contact_no."' or applicant_alternate_no='".$visa->applicant_alternate_no."' or applicant_contact_no='".$visa->applicant_alternate_no."'",-1); 
    if($obj->numRows($sqls) == 0){
        $vN = $obj->query("select lead_no from $tbl_lead where 1=1 order by id desc");
        $vNum = $obj->numRows($vN);
        if($vNum>0){
            $Vresult = $obj->fetchNextObject($vN);
            $lead_no=$Vresult->lead_no+1;
        }else{
            $lead_no=10000;
        }

        $sql .= ",lead_no='$lead_no'";
    $obj->query("insert into $tbl_lead set $sql",-1); //die;
    $sql = $obj->query("update $tbl_student set crm_executive_id='$user_id' where alternate_contact='".$visa->applicant_contact_no."' or student_contact_no='".$visa->applicant_contact_no."' or alternate_contact='".$visa->applicant_alternate_no."' or student_contact_no='".$visa->applicant_alternate_no."'",-1); 
    $sql = $obj->query("update $tbl_visit_claim set updated_by='{$_SESSION['sess_admin_id']}', status = 1 where id='$claim_id'",-1); 
    $sql = $obj->query("update $tbl_visit set claim_staus='2',telecaller_id='$user_id' where id='$id'",-1); 
    echo 1;exit;
    }else{
        echo 2;exit;
    }
    }else{
        $sql = $obj->query("update $tbl_visit_claim set updated_by='{$_SESSION['sess_admin_id']}', status = 2 where id='$claim_id'",-1); 
        $sql = $obj->query("update $tbl_visit set claim_staus='0' where id='$id'",-1); 
        echo 1;exit;
    }
}

if(isset($_POST['change_review'])){
    $id = $_POST['id'];
    $sql = $obj->query("update $tbl_student set approve_review='1' where id='$id'",-1); 
    echo 1;exit;
}
if(isset($_POST['change_share_percentage'])){
    $val = $_POST['change_share_percentage'];
    $id = $_POST['id'];
    $branch_id = $_POST['branch_id'];
    $get = $obj->query("select * from $tbl_branch_franchise where branch_id='$branch_id' and visa_sub_type='$id'");
    if($obj->numRows($get) > 0){
        $sql = $obj->query("update $tbl_branch_franchise set bv_per='$val' where branch_id='$branch_id' and visa_sub_type='$id'",-1); 
    }else{
        $sql = $obj->query("insert $tbl_branch_franchise set branch_id='$branch_id',visa_sub_type='$id',bv_per='$val'",-1); 
    }
    // $sql = $obj->query("update $tbl_enrolled_fee set share_percentage='$val' where id='$id'",-1); 
    echo 1;exit;
}
if(isset($_POST['change_share_percentages'])){
    $val = $_POST['change_share_percentages'];
    $id = $_POST['id'];
    $branch_id = $_POST['branch_id'];
    $get = $obj->query("select * from $tbl_branch_franchise where branch_id='$branch_id' and visa_sub_type='$id'");
    if($obj->numRows($get) > 0){
        $sql = $obj->query("update $tbl_branch_franchise set av_per='$val' where branch_id='$branch_id' and visa_sub_type='$id'",-1); 
    }else{
        $sql = $obj->query("insert $tbl_branch_franchise set branch_id='$branch_id',visa_sub_type='$id',av_per='$val'",-1); 
    }
    // $sql = $obj->query("update $tbl_enrolled_fee set av_share_percentage='$val' where id='$id'",-1); 
    echo 1;exit;
}
if(isset($_POST['btn_submit_branch'])){
    $sql = $obj->query("update $tbl_branch set show_franchises='0'",-1); 
    foreach($_POST['branch_id'] as $res){
        $sql = $obj->query("update $tbl_branch set show_franchises='1' where id='$res'",-1); 
    }
    header('location:franchise-admin.php');
}
if(isset($_POST['note_home'])){
    $note_home= $obj->escapestring($_POST['note_home']);
    $student_note_home= $obj->escapestring($_POST['student_note_home']);
    $sql = $obj->query("update tbl_note set note='$note_home',student_note='$student_note_home'",-1); 
    echo 1;exit;
}

if(isset($_POST['country_wise_visa_subtype'])){
    foreach($_POST['country_wise_visa_subtype'] as $res){
        ?>
<h4>Choose <?=getField('name',$tbl_country,$res)?> Payment Type</h4>
<div class="row">
    <?php
            $stateSqls = $obj->query("select * from $tbl_visa_sub_type where country_id='$res'", -1);
            while($ress = $obj->fetchNextObject($stateSqls)){
            ?>
    <div class="col-md-4">
        <input type="checkbox" value="1" onchange="change_status(this, <?=$ress->id?>)" id="chechbox<?=$ress->id?>"
            <?=$ress->student_show == 1 ? 'checked' : ''?>>
        <label for="chechbox<?=$ress->id?>"><?=$ress->visa_sub_type?></label>
    </div>
    <?php } ?>
</div>
<?php
    }
}
if(isset($_POST['country_wise_visa_subtype1'])){
    foreach($_POST['country_wise_visa_subtype1'] as $res){
        ?>
<h4>Choose <?=getField('name',$tbl_country,$res)?> Payment Type</h4>
<div class="row">
    <?php
            $stateSqls = $obj->query("select * from $tbl_visa_sub_type where country_id='$res'", -1);
            while($ress = $obj->fetchNextObject($stateSqls)){
            ?>
    <div class="col-md-4">
        <input type="checkbox" value="1" onchange="change_status(this, <?=$ress->id?>)" id="chechbox<?=$ress->id?>"
            <?=$ress->enrollment_count == 1 ? 'checked' : ''?>>
        <label for="chechbox<?=$ress->id?>"><?=$ress->visa_sub_type?></label>
    </div>
    <?php } ?>
</div>
<?php
    }
}
if(isset($_POST['subtype_checkbox'])){
    $subtype_checkbox= $_POST['subtype_checkbox'];
    $id= $_POST['id'];
    $sql = $obj->query("update $tbl_visa_sub_type set student_show='$subtype_checkbox' where id='$id'",-1); 
    echo 1;exit;
}
if(isset($_POST['subtype_checkbox1'])){
    $subtype_checkbox= $_POST['subtype_checkbox1'];
    $id= $_POST['id'];
    $sql = $obj->query("update $tbl_visa_sub_type set enrollment_count='$subtype_checkbox' where id='$id'",-1); 
    echo 1;exit;
}
if(isset($_GET['event_delete_id'])){
    $id= $_GET['event_delete_id'];
    $sql = $obj->query("delete from $tbl_event  where id='$id'",-1); 
    $_SESSION['sess_msg']='Event Deleted sucessfully';  
    header('location:event-list.php'); 
}

if(isset($_POST['get_welcome_data'])){
    $get_f_welcome = $obj->query("select * from $tbl_welcome where id='".$_POST['get_welcome_data']."'");
    $res_f_welcome = $obj->fetchNextObject($get_f_welcome);
    ?>
<div class="table-wrap">
    <div class="table-responsive">
        <div class="student_filter application_filter">
            <form action="" method="post">
                <input type="hidden" name="submit_welcome" id="submit_welcome" value="yes">
                <input type="hidden" name="user_id" id="user_id" value="<?php print_r($_SESSION['sess_admin_id']); ?>">
                <input type="hidden" name="sutdent_id" id="sutdent_id" value="<?php echo $res_f_welcome->stu_id; ?>">
                <input type="hidden" name="welcome_id" id="welcome_id" value="<?=$res_f_welcome->id?>">
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <div class="input-group">
                                <div class="input-group-addon">
                                    Date - Time
                                </div>
                                <input type="datetime-local" name="date_time" id="date_time_welcome"
                                    class="form-control required" value="<?=$res_f_welcome->date_time?>">
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <div class="input-group">
                                <div class="input-group-addon">
                                    Call Status
                                </div>
                                <select name="call_status" id="call_status_welcome"
                                    class="form-control form-select required"
                                    onchange="change_complete(this.value,'<?=$res_f_welcome->id?>')">
                                    <option value="">Select Call Status</option>
                                    <option value="Completed"
                                        <?=$res_f_welcome->call_status == 'Completed' ? 'selected' : ''?>>Completed
                                    </option>
                                    <option value="Not Completed"
                                        <?=$res_f_welcome->call_status == 'Not Completed' ? 'selected' : ''?>>Not
                                        Completed</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <?php
                        $w_style = '';
                        if($res_f_welcome->call_status == 'Not Completed'){
                        $w_style = 'style="display:none"';
                        }
                        // $message = explode(', ',$res_f_welcome->message);
                        $message = json_decode($res_f_welcome->message, true);
                        $cleaned_message = array();
                        foreach ($message as $key => $value) {
                            $cleaned_key = trim($key, "'");
                            $cleaned_value = is_string($value) ? trim($value, "'") : $value; 
                            $cleaned_message[$cleaned_key] = $cleaned_value;
                        }

                        $executive_remark = json_decode($res_f_welcome->executive_remark, true);
                        $cleaned_executive_remark = array();
                        foreach ($executive_remark as $key => $value) {
                            $cleaned_key = trim($key, "'");
                            $cleaned_value = is_string($value) ? trim($value, "'") : $value; 
                            $cleaned_executive_remark[$cleaned_key] = $cleaned_value;
                        }

                        $manager_remark = json_decode($res_f_welcome->manager_remark, true);
                        $cleaned_manager_remark = array();
                        foreach ($manager_remark as $key => $value) {
                            $cleaned_key = trim($key, "'");
                            $cleaned_value = is_string($value) ? trim($value, "'") : $value; 
                            $cleaned_manager_remark[$cleaned_key] = $cleaned_value;
                        }
                     ?>
                    <div class="col-md-12" id="welcome_complete<?=$res_f_welcome->id?>" <?=$w_style?>>
                        <table class="table table-bordered checklist-table">
                            <thead class="table-light">
                                <tr>
                                    <th>Check List
                                    </th>
                                    <th>Status</th>
                                    <th>Remarks
                                    </th>
                                    <th>Action
                                        Taken by
                                        Manager
                                    </th>
                                </tr>
                            </thead>
                            <tbody class="messages<?=$res_f_welcome->id?>">
                                <tr>
                                    <td>Payments
                                    </td>
                                    <td>
                                        <div class="checkbox-container">
                                            <div>
                                                <input type="radio" class="message<?=$res_f_welcome->id?>"
                                                    name="complete_feedback['Payments']" value="Ok"
                                                    onchange="check_validation1(this,'<?=$res_f_welcome->id?>','remark_exe_id')"
                                                    <?=$cleaned_message['Payments'] == 'Ok' ? 'checked' : ''; ?>>Ok
                                            </div>
                                            <div>
                                                <input type="radio" class="message<?=$res_f_welcome->id?>"
                                                    name="complete_feedback['Payments']" value="Not Ok"
                                                    onchange="check_validation(this,'<?=$res_f_welcome->id?>','remark_exe_id')"
                                                    <?=$cleaned_message['Payments'] == 'Not Ok' ? 'checked' : ''; ?>>Not
                                                Ok
                                            </div>
                                        </div>
                                    </td>
                                    <td><input type="text" class="remarks-input"
                                            id="remark_exe_id<?=$res_f_welcome->id?>" name="remark_exe['Payments']"
                                            placeholder="Enter Remarks"
                                            value="<?=$cleaned_executive_remark['Payments']?>">
                                    </td>
                                    <td><input type="text" class="remarks-input" name="remark_manager['Payments']"
                                            placeholder="Enter Remarks"
                                            <?=$_SESSION['level_id'] == 1 || $_SESSION['level_id'] == 20 ? '' : 'disabled'?>
                                            <?=$cleaned_message['Payments'] != 'Not Ok' ? 'style="display:none"'  : ''?>
                                            value="<?=$cleaned_manager_remark['Payments']?>">
                                    </td>
                                </tr>
                                <tr>
                                    <td>No Wrong
                                        Commitment
                                    </td>
                                    <td>
                                        <div class="checkbox-container">
                                            <div>
                                                <input type="radio" class="message<?=$res_f_welcome->id?>"
                                                    name="complete_feedback['no_wrong_commitment']"
                                                    onchange="check_validation1(this,'<?=$res_f_welcome->id?>','remark_exe_id1')"
                                                    value="Ok"
                                                    <?=$cleaned_message['no_wrong_commitment'] == 'Ok' ?'checked' : '' ;?>>Ok
                                            </div>
                                            <div>
                                                <input type="radio" class="message<?=$res_f_welcome->id?>"
                                                    name="complete_feedback['no_wrong_commitment']" value="Not Ok"
                                                    onchange="check_validation(this,'<?=$res_f_welcome->id?>','remark_exe_id1')"
                                                    <?=$cleaned_message['no_wrong_commitment'] == 'Not Ok' ? 'checked' : '' ;?>>Not
                                                Ok
                                            </div>
                                        </div>
                                    </td>
                                    <td><input type="text" class="remarks-input"
                                            id="remark_exe_id1<?=$res_f_welcome->id?>"
                                            name="remark_exe['no_wrong_commitment']" placeholder="Enter Remarks"
                                            value="<?=$cleaned_executive_remark['no_wrong_commitment']?>">
                                    </td>
                                    <td><input type="text" class="remarks-input"
                                            name="remark_manager['no_wrong_commitment']" placeholder="Enter Remarks"
                                            <?=$_SESSION['level_id'] == 1 || $_SESSION['level_id'] == 20 ? '' : 'disabled'?>
                                            <?=$cleaned_message['no_wrong_commitment'] != 'Not Ok' ? 'style="display:none"'  : ''?>
                                            value="<?=$cleaned_manager_remark['no_wrong_commitment']?>">
                                    </td>
                                </tr>
                                <tr>
                                    <td>Intake
                                        Commitment
                                    </td>
                                    <td>
                                        <div class="checkbox-container">
                                            <div>
                                                <input type="radio" class="message<?=$res_f_welcome->id?>"
                                                    name="complete_feedback['intake_commitment']" value="Ok"
                                                    onchange="check_validation1(this,'<?=$res_f_welcome->id?>','remark_exe_id2')"
                                                    <?=$cleaned_message['intake_commitment'] == 'Ok' ? 'checked' : '' ;?>>Ok
                                            </div>
                                            <div>
                                                <input type="radio" class="message<?=$res_f_welcome->id?>"
                                                    name="complete_feedback['intake_commitment']" value="Not Ok"
                                                    onchange="check_validation(this,'<?=$res_f_welcome->id?>','remark_exe_id2')"
                                                    <?=$cleaned_message['intake_commitment'] == 'Not Ok' ? 'checked'  : '';?>>Not
                                                Ok
                                            </div>
                                        </div>
                                    </td>
                                    <td><input type="text" class="remarks-input"
                                            id="remark_exe_id2<?=$res_f_welcome->id?>"
                                            name="remark_exe['intake_commitment']" placeholder="Enter Remarks"
                                            value="<?=$cleaned_executive_remark['intake_commitment']?>">
                                    </td>
                                    <td><input type="text" class="remarks-input"
                                            name="remark_manager['intake_commitment']" placeholder="Enter Remarks"
                                            <?=$_SESSION['level_id'] == 1 || $_SESSION['level_id'] == 20 ? '' : 'disabled'?>
                                            <?=$cleaned_message['intake_commitment'] != 'Not Ok' ? 'style="display:none"'  : ''?>
                                            value="<?=$cleaned_manager_remark['intake_commitment']?>">
                                    </td>
                                </tr>
                                <tr>
                                    <td>Welcome
                                        Message
                                    </td>
                                    <td>
                                        <div class="checkbox-container">
                                            <div>
                                                <input type="radio" class="message<?=$res_f_welcome->id?>"
                                                    name="complete_feedback['welcome_message']" value="Ok"
                                                    onchange="check_validation1(this,'<?=$res_f_welcome->id?>','remark_exe_id3')"
                                                    <?=$cleaned_message['welcome_message'] == 'Ok' ?'checked'  : '';?>>Ok
                                            </div>
                                            <div>
                                                <input type="radio" class="message<?=$res_f_welcome->id?>"
                                                    name="complete_feedback['welcome_message']" value="Not Ok"
                                                    onchange="check_validation(this,'<?=$res_f_welcome->id?>','remark_exe_id3')"
                                                    <?=$cleaned_message['welcome_message'] == 'Not Ok' ? 'checked' : '' ;?>>Not
                                                Ok
                                            </div>
                                        </div>
                                    </td>
                                    <td><input type="text" class="remarks-input"
                                            id="remark_exe_id3<?=$res_f_welcome->id?>"
                                            name="remark_exe['welcome_message']" placeholder="Enter Remarks"
                                            value="<?=$cleaned_executive_remark['welcome_message']?>">
                                    </td>
                                    <td><input type="text" class="remarks-input"
                                            name="remark_manager['welcome_message']" placeholder="Enter Remarks"
                                            <?=$_SESSION['level_id'] == 1 || $_SESSION['level_id'] == 20 ? '' : 'disabled'?>
                                            <?=$cleaned_message['welcome_message'] != 'Not Ok' ? 'style="display:none"'  : ''?>
                                            value="<?=$cleaned_manager_remark['welcome_message']?>">
                                    </td>
                                </tr>
                                <tr>
                                    <td>After Visa
                                        Fee
                                    </td>
                                    <td>
                                        <div class="checkbox-container">
                                            <div>
                                                <input type="radio" class="message<?=$res_f_welcome->id?>"
                                                    name="complete_feedback['after_visa_fee']" value="Ok"
                                                    onchange="check_validation1(this,'<?=$res_f_welcome->id?>','remark_exe_id4')"
                                                    required
                                                    <?=$cleaned_message['after_visa_fee'] == 'Ok' ? 'checked'  : '';?>>Ok
                                            </div>
                                            <div>
                                                <input type="radio" class="message<?=$res_f_welcome->id?>"
                                                    name="complete_feedback['after_visa_fee']" value="Not Ok"
                                                    onchange="check_validation(this,'<?=$res_f_welcome->id?>','remark_exe_id4')"
                                                    required
                                                    <?=$cleaned_message['after_visa_fee'] == 'Not Ok' ? 'checked'  : '';?>>Not
                                                Ok
                                            </div>
                                        </div>
                                    </td>
                                    <td><input type="text" class="remarks-input"
                                            id="remark_exe_id4<?=$res_f_welcome->id?>"
                                            name="remark_exe['after_visa_fee']" placeholder="Enter Remarks"
                                            value="<?=$cleaned_executive_remark['after_visa_fee']?>">
                                    </td>
                                    <td><input type="text" class="remarks-input" name="remark_manager['after_visa_fee']"
                                            placeholder="Enter Remarks"
                                            <?=$_SESSION['level_id'] == 1 || $_SESSION['level_id'] == 20 ? '' : 'disabled'?>
                                            <?=$cleaned_message['after_visa_fee'] != 'Not Ok' ? 'style="display:none"'  : ''?>
                                            value="<?=$cleaned_manager_remark['after_visa_fee']?>">
                                    </td>
                                </tr>
                            </tbody>
                        </table>

                        <div class="col-md-12" style="display: flex;align-items: center;">
                            <div>
                                <p style="margin: auto;font-weight: bold;text-decoration: underline;">
                                    Counsellor
                                    Rating: </p>
                            </div>
                            <div class="rating" id="rating<?=$res_f_welcome->id?>">
                                <input type="radio" id="star5<?=$res_f_welcome->id?>" name="rating" value="5"
                                    <?=$res_f_welcome->rating == '5' ? 'checked' : ''?> />
                                <label class="star" for="star5<?=$res_f_welcome->id?>" title="Awesome"
                                    aria-hidden="true"></label>
                                <input type="radio" id="star4<?=$res_f_welcome->id?>" name="rating" value="4"
                                    <?=$res_f_welcome->rating == '4' ? 'checked' : ''?> />
                                <label class="star" for="star4<?=$res_f_welcome->id?>" title="Great"
                                    aria-hidden="true"></label>
                                <input type="radio" id="star3<?=$res_f_welcome->id?>" name="rating" value="3"
                                    <?=$res_f_welcome->rating == '3' ? 'checked' : ''?> />
                                <label class="star" for="star3<?=$res_f_welcome->id?>" title="Very good"
                                    aria-hidden="true"></label>
                                <input type="radio" id="star2<?=$res_f_welcome->id?>" name="rating" value="2"
                                    <?=$res_f_welcome->rating == '2' ? 'checked' : ''?> />
                                <label class="star" for="star2<?=$res_f_welcome->id?>" title="Good"
                                    aria-hidden="true"></label>
                                <input type="radio" id="star1<?=$res_f_welcome->id?>" name="rating" value="1"
                                    <?=$res_f_welcome->rating == '1' ? 'checked' : ''?> />
                                <label class="star" for="star1<?=$res_f_welcome->id?>" title="Bad"
                                    aria-hidden="true"></label>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-12">
                        <div class="form-group">
                            <div class="input-group">
                                <div class="input-group-addon">
                                    Remarks
                                </div>
                                <input type="text" name="remark" id="remark_welcome" class="form-control required"
                                    value="<?=$res_f_welcome->remark?>">
                            </div>
                        </div>
                        <span style="background: green;color: white;padding: 10px;border-radius: 10px;">Called
                            By :
                            <?php echo getField('name',$tbl_admin,$res_f_welcome->user_id); ?></span>
                    </div>
                </div>
                <!-- <button type="submit" class="btn btn-sm" style="margin-top: 10px;=">Submit</button> -->
            </form>
        </div>

    </div>
</div>
<?php
}

if(isset($_POST['change_city_status_id'])){
    $id = $_POST['change_city_status_id'];
    $status = $_POST['status'];
    $obj->query("update $tbl_location_cities set status='$status' where id='$id'") ;
}
if(isset($_POST['chagne_management_member_status'])){
    $id = $_POST['chagne_management_member_status'];
    $status = $_POST['status'];
    $obj->query("update $tbl_admin set management_member='$status' where id='$id'") ;
}

if(isset($_POST['btn_city_transfer'])){
    $new_city_id = $_POST['transfer_to'];
    foreach($_POST['city_id'] as $res){
        $obj->query("update $tbl_lead set city_id='$new_city_id' where city_id='$res'") ;
        $obj->query("update $tbl_visit set city_id='$new_city_id' where city_id='$res'") ;
        $obj->query("update $tbl_student set city_id='$new_city_id' where city_id='$res'") ;
    }

    $_SESSION['sess_msg'] = 'Lead, Visit, Students District updated successfully..';
    header("location:lead-city.php?transfer");
}
if(isset($_POST['btn_city_delete'])){
    foreach($_POST['city_id'] as $res){
        $obj->query("delete from $tbl_location_cities where id='$res'") ;
    }
    $_SESSION['sess_msg'] = 'Cities deleted successfully..';
    header("location:lead-city.php");
}

if(isset($_POST['check_lead_validation'])){
    $applicant_contact_no = $_POST['applicant_contact_no'];
    $applicant_alternate_no = $_POST['applicant_alternate_no'];
	if(isset($_POST['id'])){
        $sql = $obj->query("select id from $tbl_lead where id!='".$_REQUEST['id']."' and (applicant_contact_no in ('$applicant_contact_no','$applicant_alternate_no') OR applicant_alternate_no in ('$applicant_contact_no','$applicant_alternate_no'))",-1);
	}else{
        $sql = $obj->query("select id from $tbl_lead where (applicant_contact_no in ('$applicant_contact_no','$applicant_alternate_no') OR applicant_alternate_no in ('$applicant_contact_no','$applicant_alternate_no'))",-1);
	}
    
	$sql2 = $obj->query("select id from $tbl_visit where (applicant_contact_no in ('$applicant_contact_no','$applicant_alternate_no') OR applicant_alternate_no in ('$applicant_contact_no','$applicant_alternate_no'))",-1);
	$resultNum2 = $obj->numRows($sql2);
	$sql1 = $obj->query("select id from $tbl_student where (student_contact_no in ('$applicant_contact_no','$applicant_alternate_no') or alternate_contact in ('$applicant_contact_no','$applicant_alternate_no'))",-1);
	$resultNum1 = $obj->numRows($sql1);
	$resultNum = $obj->numRows($sql);
	if($resultNum>0){
		echo 1; die;
	}
	elseif($resultNum1>0){
		echo 1; die;
	}
	elseif($resultNum2>0){
		echo 1; die;
	}else{
		echo 2; die;
	}
}
if(isset($_POST['check_visit_validation'])){
    $applicant_contact_no = $_POST['applicant_contact_no'];
    $applicant_alternate_no = $_POST['applicant_alternate_no'];
 
	$sql2 = $obj->query("select id from $tbl_visit where (applicant_contact_no in ('$applicant_contact_no','$applicant_alternate_no') OR applicant_alternate_no in ('$applicant_contact_no','$applicant_alternate_no'))",-1);
	$resultNum2 = $obj->numRows($sql2);
	$sql1 = $obj->query("select id from $tbl_student where (student_contact_no in ('$applicant_contact_no','$applicant_alternate_no') or alternate_contact in ('$applicant_contact_no','$applicant_alternate_no'))",-1);
	$resultNum1 = $obj->numRows($sql1);
	if($resultNum1>0){
		echo 1; die;
	}
	elseif($resultNum2>0){
		echo 1; die;
	}else{
		echo 2; die;
	}
}

if(isset($_POST['get_student_modal'])){
    $id = $_POST['get_student_modal'];
    $branch_id = getField('branch_id',$tbl_student,$id);
    $get1 = $obj->query("select * from $tbl_student where id='$id'");
    $result1 = $obj->fetchNextObject($get1);
    $get = $obj->query("select * from $tbl_student where id='$id' and management_date='".date("Y-m-d")."'");
    $result = $obj->fetchNextObject($get);
    ?>
<div class="modal-body">
    <input type="hidden" class="form-control" name="id" required value="<?=$id?>">
    <div class="form-group">
        <label class="control-label mb-10">Select Member:</label>
        <select name="management_member" id="management_member" class="form-control" required>
            <option value="">Select Management Member</option>
            <?php
                        $csql=$obj->query("select * from $tbl_admin where 1=1 and status=1 and level_id in (1,19) and id not in (1,182,218,113) and branch_id and FIND_IN_SET(".$result1->branch_id.", branch_id) and management_member = 1",-1);
                        while($cresult=$obj->fetchNextObject($csql)){?>
            <option value="<?php echo $cresult->id ?>"
                <?=$cresult->id == $result->management_member ? 'selected' : ''?>>
                <?php echo $cresult->name; ?></option>
            <?php } ?>
        </select>
    </div>
    <div class="form-group">
        <label class="control-label mb-10">Select Management:</label>
        <select class="form-control" name="management_type" id="management_type" required>
            <option value="">Select Management Type</option>
            <option value="Application" <?='Application' == $result->management_type ? 'selected' : ''?>>Application
            </option>
            <option value="Offer Letter" <?='Offer Letter' == $result->management_type ? 'selected' : ''?>>Offer Letter
            </option>
            <option value="Funds" <?='Funds' == $result->management_type ? 'selected' : ''?>>Funds</option>
            <option value="Filing" <?='Filing' == $result->management_type ? 'selected' : ''?>>Filing</option>
            <option value="Visa Outcome" <?='Visa Outcome' == $result->management_type ? 'selected' : ''?>>Visa Outcome
            </option>
            <option value="University Refund" <?='University Refund' == $result->management_type ? 'selected' : ''?>>
                University Refund</option>
            <option value="Student Refund" <?='Student Refund' == $result->management_type ? 'selected' : ''?>>Student
                Refund</option>
        </select>
    </div>
    <div class="form-group">
        <label class="control-label mb-10">Management Remarks:</label>
        <input type="text" class="form-control" name="management_remark" id="management_remark"
            value="<?=$result->management_remark?>">
    </div>
</div>
<div class="modal-footer">
    <button type="submit" name="submit_student_management" class="btn btn-primary rounded">Submit</button>
</div>
<?php
}

if(isset($_POST['submit_student_management'])){
    $management_member = $obj->escapestring($_POST['management_member']);
    $management_remark = $obj->escapestring($_POST['management_remark']);
    $management_type = $obj->escapestring($_POST['management_type']);
    $id = $obj->escapestring($_POST['id']);
    $management_date = date("Y-m-d");

    $obj->query("update $tbl_student set management_member='$management_member',management_remark='$management_remark',management_type='$management_type',management_date='$management_date' where id='$id'");
    header('location:student-list.php');
}

if(isset($_GET['export_source_report'])){
// File to export data
$tbl_visa_sub_type_join = " inner join $tbl_visa_sub_type as c on a.visa_sub_type=c.id";
$condition_of_visa_sub_type = " and c.enrollment_count=1";
if($_SESSION['whr']!=''){
    $whr = $_SESSION['whr'];
  }
if($_SESSION['whr1']!=''){
    $whr1 = $_SESSION['whr1'];
  }
$spreadsheet = new Spreadsheet();

// Set the active sheet to "Leads"
$sheet1 = $spreadsheet->setActiveSheetIndex(0);
$sheet1->setTitle('Leads');

// First, export tbl_lead source, total, and percentage data
$get = $obj->query("SELECT source, COUNT(*) as total FROM `$tbl_lead` WHERE date(cdate) > '2024-09-20' and source IS NOT NULL $whr GROUP BY source ORDER BY COUNT(*) DESC", -1);
$total_lead = $obj->numRows($obj->query("SELECT id FROM `$tbl_lead` WHERE 1=1 and date(cdate) > '2024-09-20'  $whr", -1)); // Total leads

// Set header row for "Leads" sheet
$sheet1->setCellValue('A1', 'Source Name');
$sheet1->setCellValue('B1', 'Total Leads');
$sheet1->setCellValue('C1', 'Percentage (%)');

// Fill data for "Leads" sheet
$row = 2;
while ($res = $obj->fetchNextObject($get)) {
    $percentage_lead = number_format($res->total / $total_lead * 100, 2);
    $sheet1->setCellValue('A' . $row, $res->source);
    $sheet1->setCellValue('B' . $row, $res->total);
    $sheet1->setCellValue('C' . $row, $percentage_lead . ' %');
    $row++;
}

// Create second sheet for "Visits"
$spreadsheet->createSheet();
$sheet2 = $spreadsheet->setActiveSheetIndex(1);
$sheet2->setTitle('Visits');

// Next, export tbl_visit source, total, and percentage data
$get_visit = $obj->query("SELECT source, COUNT(*) as total FROM `$tbl_visit` WHERE date(cdate) > '2024-09-20' and source IS NOT NULL and status=1 and enquiry_type!='Re-apply' $whr GROUP BY source ORDER BY COUNT(*) DESC", -1);
$total_visit = $obj->numRows($obj->query("SELECT id FROM `$tbl_visit` where 1=1 and status=1 and enquiry_type!='Re-apply' and date(cdate) > '2024-09-20' $whr", -1)); // Total visits

// Set header row for "Visits" sheet
$sheet2->setCellValue('A1', 'Source Name');
$sheet2->setCellValue('B1', 'Total Visits');
$sheet2->setCellValue('C1', 'Percentage (%)');

// Fill data for "Visits" sheet
$row = 2;
while ($res = $obj->fetchNextObject($get_visit)) {
    $percentage_visit = number_format($res->total / $total_visit * 100, 2);
    $sheet2->setCellValue('A' . $row, $res->source);
    $sheet2->setCellValue('B' . $row, $res->total);
    $sheet2->setCellValue('C' . $row, $percentage_visit . ' %');
    $row++;
}

// Create third sheet for "Enrollments"
$spreadsheet->createSheet();
$sheet3 = $spreadsheet->setActiveSheetIndex(2);
$sheet3->setTitle('Enrollments');

// Finally, export tbl_visit where status=0 (enrollment) source, total, and percentage data
$get_enrollment = $obj->query("SELECT a.source, COUNT(a.id) as total FROM `$tbl_visit` as a $tbl_visa_sub_type_join WHERE date(a.cdate) > '2024-09-20' and a.status=0 AND a.source IS NOT NULL $whr1 $condition_of_visa_sub_type GROUP BY a.source ORDER BY COUNT(a.id) DESC", -1);
$total_enrollment = $obj->numRows($obj->query("SELECT a.id FROM `$tbl_visit` as a $tbl_visa_sub_type_join WHERE date(a.cdate) > '2024-09-20' and a.status=0 $condition_of_visa_sub_type $whr1", -1)); // Total enrollments

// Set header row for "Enrollments" sheet
$sheet3->setCellValue('A1', 'Source Name');
$sheet3->setCellValue('B1', 'Total Enrollments');
$sheet3->setCellValue('C1', 'Percentage (%)');

// Fill data for "Enrollments" sheet
$row = 2;
while ($res = $obj->fetchNextObject($get_enrollment)) {
    $percentage_enrollment = number_format($res->total / $total_enrollment * 100, 2);
    $sheet3->setCellValue('A' . $row, $res->source);
    $sheet3->setCellValue('B' . $row, $res->total);
    $sheet3->setCellValue('C' . $row, $percentage_enrollment . ' %');
    $row++;
}

// Set the first sheet as active again
$spreadsheet->setActiveSheetIndex(0);

// Save the Excel file to the output
$writer = new Xlsx($spreadsheet);
$filename = 'export_source_data.xlsx';

// Output headers to prompt the user for download
header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
header('Content-Disposition: attachment; filename="' . $filename . '"');
header('Cache-Control: max-age=0');

// Write the file to output
$writer->save('php://output');

}

/////////////////////////////////////////////////////////////////////////////LOCATION REPORT////////////////////////////////////////////////////////
if(isset($_GET['export_location_report'])){
// File to export data
$tbl_visa_sub_type_join = " inner join $tbl_visa_sub_type as c on a.visa_sub_type=c.id";
$condition_of_visa_sub_type = " and c.enrollment_count=1";
if($_SESSION['whr']!=''){
    $whr = $_SESSION['whr'];
  }
if($_SESSION['whr1']!=''){
    $whr1 = $_SESSION['whr1'];
  }
$spreadsheet = new Spreadsheet();

// Set the active sheet to "Leads"
$sheet1 = $spreadsheet->setActiveSheetIndex(0);
$sheet1->setTitle('Leads');

// First, export tbl_lead source, total, and percentage data
$get = $obj->query("SELECT city_id, COUNT(*) as total FROM `$tbl_lead` WHERE city_id IS NOT NULL $whr GROUP BY city_id ORDER BY COUNT(*) DESC", -1);
$total_lead = $obj->numRows($obj->query("SELECT id FROM `$tbl_lead` WHERE 1=1 and city_id IS NOT NULL $whr", -1)); // Total leads

// Set header row for "Leads" sheet
$sheet1->setCellValue('A1', 'District Name');
$sheet1->setCellValue('B1', 'Total Leads');
$sheet1->setCellValue('C1', 'Percentage (%)');

// Fill data for "Leads" sheet
$row = 2;
while ($res = $obj->fetchNextObject($get)) {
    $percentage_lead = number_format($res->total / $total_lead * 100, 2);
    $sheet1->setCellValue('A' . $row, getField('name', $tbl_location_cities, $res->city_id));
    $sheet1->setCellValue('B' . $row, $res->total);
    $sheet1->setCellValue('C' . $row, $percentage_lead . ' %');
    $row++;
}

// Create second sheet for "Visits"
$spreadsheet->createSheet();
$sheet2 = $spreadsheet->setActiveSheetIndex(1);
$sheet2->setTitle('Visits');

// Next, export tbl_visit source, total, and percentage data
$get_visit = $obj->query("SELECT city_id, COUNT(*) as total FROM `$tbl_visit` WHERE city_id IS NOT NULL and status=1 and enquiry_type!='Re-apply' $whr GROUP BY city_id ORDER BY COUNT(*) DESC", -1);
$total_visit = $obj->numRows($obj->query("SELECT id FROM `$tbl_visit` where 1=1 and status=1 and enquiry_type!='Re-apply' and city_id IS NOT NULL $whr", -1)); // Total visits

// Set header row for "Visits" sheet
$sheet2->setCellValue('A1', 'District Name');
$sheet2->setCellValue('B1', 'Total Visits');
$sheet2->setCellValue('C1', 'Percentage (%)');

// Fill data for "Visits" sheet
$row = 2;
while ($res = $obj->fetchNextObject($get_visit)) {
    $percentage_visit = number_format($res->total / $total_visit * 100, 2);
    $sheet2->setCellValue('A' . $row, getField('name', $tbl_location_cities, $res->city_id));
    $sheet2->setCellValue('B' . $row, $res->total);
    $sheet2->setCellValue('C' . $row, $percentage_visit . ' %');
    $row++;
}

// Create third sheet for "Enrollments"
$spreadsheet->createSheet();
$sheet3 = $spreadsheet->setActiveSheetIndex(2);
$sheet3->setTitle('Enrollments');

// Finally, export tbl_visit where status=0 (enrollment) source, total, and percentage data
// $get_enrollment = $obj->query("SELECT city_id, COUNT(*) as total FROM `$tbl_student` WHERE  city_id IS NOT NULL $whr $condition_of_visa_sub_type GROUP BY city_id ORDER BY COUNT(*) DESC", -1);
// $total_enrollment = $obj->numRows($obj->query("SELECT id FROM `$tbl_student` WHERE 1=1 and city_id IS NOT NULL $whr $condition_of_visa_sub_type", -1)); // Total enrollments

$get_enrollment = $obj->query("SELECT a.city_id, COUNT(a.id) as total FROM `$tbl_visit` as a $tbl_visa_sub_type_join WHERE  a.status=0 AND a.source IS NOT NULL $whr1 $condition_of_visa_sub_type GROUP BY a.city_id ORDER BY COUNT(a.id) DESC", -1);
$total_enrollment = $obj->numRows($obj->query("SELECT a.id FROM `$tbl_visit` as a $tbl_visa_sub_type_join WHERE a.status=0 $condition_of_visa_sub_type $whr1", -1)); // Total enrollments

// Set header row for "Enrollments" sheet
$sheet3->setCellValue('A1', 'District Name');
$sheet3->setCellValue('B1', 'Total Enrollments');
$sheet3->setCellValue('C1', 'Percentage (%)');

// Fill data for "Enrollments" sheet
$row = 2;
while ($res = $obj->fetchNextObject($get_enrollment)) {
    $percentage_enrollment = number_format($res->total / $total_enrollment * 100, 2);
    $sheet3->setCellValue('A' . $row, getField('name', $tbl_location_cities, $res->city_id));
    $sheet3->setCellValue('B' . $row, $res->total);
    $sheet3->setCellValue('C' . $row, $percentage_enrollment . ' %');
    $row++;
}

// Set the first sheet as active again
$spreadsheet->setActiveSheetIndex(0);

// Save the Excel file to the output
$writer = new Xlsx($spreadsheet);
$filename = 'export_city_data.xlsx';

// Output headers to prompt the user for download
header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
header('Content-Disposition: attachment; filename="' . $filename . '"');
header('Cache-Control: max-age=0');

// Write the file to output
$writer->save('php://output');

}


if(isset($_GET['bypass'])){
    $id = base64_decode(base64_decode(base64_decode($_GET['bypass'])));
    $value=$_GET['value'];
    $obj->query("INSERT $tbl_student_filing_noc SET `user_id`='{$_SESSION['sess_admin_id']}',`stu_id`='$id',`value`='$value',`status`=2");
    header('location:student-editf.php?id='.$_GET['bypass']);
    exit();
} 

if(isset($_GET['changeDisplayOrder'])){
	$obj->query("update $tbl_stage set displayorder='".$_REQUEST['ival']."' where id ='".$_REQUEST['changeDisplayOrder']."'",-1);
	echo 1; die;
}

if(isset($_POST['get_team_member'])){
    $level = explode(',',$_POST['get_team_member']);
    $users = explode(',',$_POST['users']);
    $branch_id = $_POST['branch_id'];
    echo "<option value=''>Select Team Member</option>";
    foreach($level as $level_id){
        $get = $obj->query("select * from $tbl_support_user where level_id='$level_id' and find_in_set('$branch_id',branch_id) and status=1",-1);
        while($res = $obj->fetchNextObject($get)){
            ?><option value='<?=$res->id?>' <?=in_array($res->id, $users) ? 'selected' : ''?>><?=$res->name?>
    (<?=get_user_role($res->level_id, $res->director)?>) </option>
<?php
        }
    }
}
if(isset($_POST['change_type'])){
    $change_type =$_POST['c hange_type'];
    if($change_type == 2 || $change_type == 3){
        $visa_type = 'Visitior/tourist';
    }elseif($change_type == 5){
        $visa_type = 'Spouse';
    }
    ?>
<div class="form-group">
    <div class="input-group">
        <div class="input-group-addon">Case Type</div>
        <select class="required form-control" name="student_type" id="student_type">
            <option value="">Select Case Type</option>
            <?php
    $clSql = $obj->query("select * from $tbl_enrolled_fee where country_id='{$_POST['country_id']}' and visa_type = '$visa_type' order by displayorder asc");
    while($clResult = $obj->fetchNextObject($clSql)){
        ?>
            <option value="<?php echo $clResult->visa_sub_type; ?>">
                <?php echo getField('visa_sub_type',$tbl_visa_sub_type,$clResult->visa_sub_type);?>
            </option>
            <?php
    }
    ?>
        </select>
    </div>
</div>
<?php
}


if(isset($_POST['insentive_branch_id'])){
    $get = $obj->query("select * from $tbl_branch_incentive WHERE `branch_id`='{$_POST['insentive_branch_id']}'");
    $res = $obj->fetchNextObject($get);
    ?>
<div class="row">
    <button type="button" class="add_insentive btn btn-primary mt-15" style="float: right;margin-right: 30px;">Add Row
        +</button>
</div>
<div id="insentive_div">
    <div class="row mt-20">
        <div class="col-md-1">
            Type
        </div>
        <div class="col-md-2">
            From Month
        </div>
        <div class="col-md-2">
            To Month
        </div>
        <div class="col-md-1">
            From
        </div>
        <div class="col-md-1">
            To
        </div>
        <div class="col-md-1">
            Zone Name
        </div>
        <div class="col-md-1">
            Amount
        </div>
        <div class="col-md-1">
            Eligible
        </div>
        <div class="col-md-1">
            Bonus
        </div>
    </div>

    <?php
    $get = $obj->query("select * from $tbl_branch_incentive WHERE `branch_id`='{$_POST['insentive_branch_id']}'");
    if($obj->numRows($get)){
        $c = 1; 
    while($res = $obj->fetchNextObject($get)){
        if($res->type == 'Counsellor'){
            $eligible_for_bonus = $res->eligible_for_bonus;
            $bonus = $res->bonus;
        }elseif($res->type == 'CRM'){
            $eligible_for_bonus = $res->crm_eligible_for_bonus;
            $bonus = $res->crm_bonus;
        }elseif($res->type == 'CRM Visit'){
            $eligible_for_bonus = $res->crm_visit_eligible_for_bonus;
            $bonus = $res->crm_visit_bonus;
        }
    ?>
    <div class="row <?=$c != 1 ? 'mt-20' : ''?>">
        <div class="col-md-1">
            <select name="type[]" class="form-control form-select" required>
                <option value="">Select Type</option>
                <option value="Counsellor" <?=$res->type == 'Counsellor' ? 'selected' : ''?>>Counsellor</option>
                <option value="CRM" <?=$res->type == 'CRM' ? 'selected' : ''?>>CRM</option>
                <option value="CRM Visit" <?=$res->type == 'CRM Visit' ? 'selected' : ''?>>CRM Visit</option>
            </select>
        </div>
        <div class="col-md-2">
            <select name="month_from[]" class="form-control form-select" required>
                <option value="">From Month</option>
                <option value="1" <?=$res->month_from == 1 ? 'selected' : ''?>>January</option>
                <option value="2" <?=$res->month_from == 2 ? 'selected' : ''?>>February</option>
                <option value="3" <?=$res->month_from == 3 ? 'selected' : ''?>>March</option>
                <option value="4" <?=$res->month_from == 4 ? 'selected' : ''?>>April</option>
                <option value="5" <?=$res->month_from == 5 ? 'selected' : ''?>>May</option>
                <option value="6" <?=$res->month_from == 6 ? 'selected' : ''?>>June</option>
                <option value="7" <?=$res->month_from == 7 ? 'selected' : ''?>>July</option>
                <option value="8" <?=$res->month_from == 8 ? 'selected' : ''?>>August</option>
                <option value="9" <?=$res->month_from == 9 ? 'selected' : ''?>>September</option>
                <option value="10" <?=$res->month_from == 10 ? 'selected' : ''?>>October</option>
                <option value="11" <?=$res->month_from == 11 ? 'selected' : ''?>>November</option>
                <option value="12" <?=$res->month_from == 12 ? 'selected' : ''?>>December</option>
            </select>
        </div>
        <div class="col-md-2">
            <select name="month_to[]" class="form-control form-select" required>
                <option value="">To Month</option>
                <option value="1" <?=$res->month_to == 1 ? 'selected' : ''?>>January</option>
                <option value="2" <?=$res->month_to == 2 ? 'selected' : ''?>>February</option>
                <option value="3" <?=$res->month_to == 3 ? 'selected' : ''?>>March</option>
                <option value="4" <?=$res->month_to == 4 ? 'selected' : ''?>>April</option>
                <option value="5" <?=$res->month_to == 5 ? 'selected' : ''?>>May</option>
                <option value="6" <?=$res->month_to == 6 ? 'selected' : ''?>>June</option>
                <option value="7" <?=$res->month_to == 7 ? 'selected' : ''?>>July</option>
                <option value="8" <?=$res->month_to == 8 ? 'selected' : ''?>>August</option>
                <option value="9" <?=$res->month_to == 9 ? 'selected' : ''?>>September</option>
                <option value="10" <?=$res->month_to == 10 ? 'selected' : ''?>>October</option>
                <option value="11" <?=$res->month_to == 11 ? 'selected' : ''?>>November</option>
                <option value="12" <?=$res->month_to == 12 ? 'selected' : ''?>>December</option>
            </select>
        </div>
        <div class="col-md-1">
            <input type="number" name="enrollment_from[]" placeholder="From" class="form-control"
                value="<?=$res->enrollment_from?>" required>
        </div>
        <div class="col-md-1">
            <input type="number" name="enrollment_to[]" placeholder="To" class="form-control"
                value="<?=$res->enrollment_to?>" required>
        </div>
        <div class="col-md-1">
            <input type="text" name="zone[]" placeholder="Zone Name" class="form-control" value="<?=$res->zone?>"
                required>
        </div>
        <div class="col-md-1">
            <input type="number" name="amount[]" placeholder="Amount" class="form-control" value="<?=$res->amount?>"
                required>
        </div>
        <div class="col-md-1">
            <input type="number" name="eligible_for_bonus[]" placeholder="Eligible" class="form-control"
                value="<?=$eligible_for_bonus?>" required>
        </div>
        <div class="col-md-1">
            <input type="number" name="bonus[]" placeholder="Bonus" class="form-control" value="<?=$bonus?>" required>
        </div>
        <div class="col-md-1">
            <a href="#" class="remove_field">X</a>
        </div>
    </div>
    <?php $c++; } }else{
    ?>
    <div class="row">
        <div class="col-md-1">
            <select name="type[]" class="form-control form-select" required>
                <option value="">Select Type</option>
                <option value="Counsellor">Counsellor</option>
                <option value="CRM">CRM</option>
                <option value="CRM Visit">CRM Visit</option>
            </select>
        </div>
        <div class="col-md-2">
            <select name="month_from[]" class="form-control form-select" required>
                <option value="">From Month</option>
                <option value="1">January</option>
                <option value="2">February</option>
                <option value="3">March</option>
                <option value="4">April</option>
                <option value="5">May</option>
                <option value="6">June</option>
                <option value="7">July</option>
                <option value="8">August</option>
                <option value="9">September</option>
                <option value="10">October</option>
                <option value="11">November</option>
                <option value="12">December</option>
            </select>
        </div>
        <div class="col-md-2">
            <select name="month_to[]" class="form-control form-select" required>
                <option value="">To Month</option>
                <option value="1">January</option>
                <option value="2">February</option>
                <option value="3">March</option>
                <option value="4">April</option>
                <option value="5">May</option>
                <option value="6">June</option>
                <option value="7">July</option>
                <option value="8">August</option>
                <option value="9">September</option>
                <option value="10">October</option>
                <option value="11">November</option>
                <option value="12">December</option>
            </select>
        </div>
        <div class="col-md-1">
            <input type="number" name="enrollment_from[]" placeholder="From" class="form-control" required>
        </div>
        <div class="col-md-1">
            <input type="number" name="enrollment_to[]" placeholder="To" class="form-control" required>
        </div>
        <div class="col-md-1">
            <input type="text" name="zone[]" placeholder="Zone Name" class="form-control" required>
        </div>
        <div class="col-md-1">
            <input type="number" name="amount[]" placeholder="Amount" class="form-control" required>
        </div>
        <div class="col-md-1">
            <input type="number" name="eligible_for_bonus[]" placeholder="Eligible" class="form-control" required>
        </div>
        <div class="col-md-1">
            <input type="number" name="bonus[]" placeholder="Bonus" class="form-control" required>
        </div>
        <div class="col-md-1">

        </div>
    </div>
    <?php

    } ?>
</div>

<script>
var addButtonns = $('.add_insentive');
var wrapperrs = $('#insentive_div');
$(addButtonns).click(function() {
    $(wrapperrs).append(
        `    <div class="row mt-20">
        <div class="col-md-1">
            <select name="type[]" class="form-control form-select" required>
                <option value="">Select Type</option>
                <option value="Counsellor">Counsellor</option>
                <option value="CRM">CRM</option>
                <option value="CRM Visit">CRM Visit</option>
            </select>
        </div>
        <div class="col-md-2">
            <select name="month_from[]" class="form-control form-select" required>
                <option value="">From Month</option>
                <option value="1">January</option>
                <option value="2">February</option>
                <option value="3">March</option>
                <option value="4">April</option>
                <option value="5">May</option>
                <option value="6">June</option>
                <option value="7">July</option>
                <option value="8">August</option>
                <option value="9">September</option>
                <option value="10">October</option>
                <option value="11">November</option>
                <option value="12">December</option>
            </select>
        </div>
        <div class="col-md-2">
            <select name="month_to[]" class="form-control form-select" required>
                <option value="">To Month</option>
                <option value="1">January</option>
                <option value="2">February</option>
                <option value="3">March</option>
                <option value="4">April</option>
                <option value="5">May</option>
                <option value="6">June</option>
                <option value="7">July</option>
                <option value="8">August</option>
                <option value="9">September</option>
                <option value="10">October</option>
                <option value="11">November</option>
                <option value="12">December</option>
            </select>
        </div>
        <div class="col-md-1">
            <input type="number" name="enrollment_from[]" placeholder="From" class="form-control" required>
        </div>
        <div class="col-md-1">
            <input type="number" name="enrollment_to[]" placeholder="To" class="form-control" required>
        </div>
        <div class="col-md-1">
            <input type="text" name="zone[]" placeholder="Zone Name" class="form-control" required>
        </div>
        <div class="col-md-1">
            <input type="number" name="amount[]" placeholder="Amount" class="form-control" required>
        </div>
        <div class="col-md-1">
            <input type="number" name="eligible_for_bonus[]" placeholder="Eligible" class="form-control" required>
        </div>
        <div class="col-md-1">
            <input type="number" name="bonus[]" placeholder="Bonus" class="form-control" required>
        </div>
         <div class="col-md-1">
            <a href="#" class="remove_field">X</a>
         </div>
    </div>`
    );
});
$(wrapperrs).on('click', '.remove_field', function(e) {
    e.preventDefault();
    $(this).closest('.row').remove();
});
</script>
<?php
}

if(isset($_POST['insentive_submit'])){

    extract($_POST);
    $obj->query("DELETE FROM $tbl_branch_incentive WHERE `branch_id`='$branch_id'");
    echo '<pre>';
    foreach($type as $key => $res){
        $eligible_for_bonuss = '';
        $bonuss = '';
        if ($res === 'Counsellor') {
            $eligible_for_bonuss = ", eligible_for_bonus = '{$eligible_for_bonus[$key]}'";
            $bonuss = ", bonus = '{$bonus[$key]}'";
        } elseif ($res === 'CRM') {
            $eligible_for_bonuss = ", crm_eligible_for_bonus = '{$eligible_for_bonus[$key]}'";
            $bonuss = ", crm_bonus = '{$bonus[$key]}'";
        } elseif ($res === 'CRM Visit') {
            $eligible_for_bonuss = ", crm_visit_eligible_for_bonus = '{$eligible_for_bonus[$key]}'";
            $bonuss = ", crm_visit_bonus = '{$bonus[$key]}'";
        }
        $obj->query("INSERT $tbl_branch_incentive SET `user_id`='{$_SESSION['sess_admin_id']}',`branch_id`='$branch_id',`type`='$res',`month_from`='{$month_from[$key]}',`month_to`='{$month_to[$key]}',`enrollment_from`='{$enrollment_from[$key]}',`enrollment_to`='{$enrollment_to[$key]}',`zone`='{$zone[$key]}',`amount`='{$amount[$key]}' $eligible_for_bonuss $bonuss");
    }
    $_SESSION['sess_msg']='Insentive added sucessfully';
    header('location:branch-list.php');
}
if(isset($_POST['change_second_noc_required'])){

        $stu_id = $_POST['change_second_noc_required'];
       $get = $obj->query("SELECT * from $tbl_second_filing_request WHERE `stu_id`='$stu_id'");
        if($obj->numRows($get) == 0){
        $obj->query("INSERT $tbl_second_filing_request SET `user_id`='{$_SESSION['sess_admin_id']}',`stu_id`='$stu_id',status=1");
         }else{
            $obj->query("UPDATE $tbl_second_filing_request SET `user_id`='{$_SESSION['sess_admin_id']}',status=1 where `stu_id`='$stu_id'");
        }
        echo 1;
}
if(isset($_POST['change_second_noc_required_no'])){

        $stu_id = $_POST['change_second_noc_required_no'];
       $get = $obj->query("SELECT * from $tbl_second_filing_request WHERE `stu_id`='$stu_id'");
        if($obj->numRows($get) == 0){
        $obj->query("INSERT $tbl_second_filing_request SET `user_id`='{$_SESSION['sess_admin_id']}',`stu_id`='$stu_id',status=0");
         }else{
            $obj->query("UPDATE $tbl_second_filing_request SET `user_id`='{$_SESSION['sess_admin_id']}',status=0 where `stu_id`='$stu_id'");
        }
        echo 1;
    }
    
if(isset($_POST['change_visit_status'])){
    $id = $_POST['change_visit_status'];
    $status= $_POST['status'];
    $obj->query("UPDATE $tbl_file SET for_student_view='$status' where `id`='$id'");
}
if(isset($_POST['chage_login_status'])){
    $id = $_POST['chage_login_status'];
    $status= $_POST['status'];
    $obj->query("UPDATE $tbl_student SET student_login='$status' where `id`='$id'");
}
if(isset($_POST['get_user_detail'])){
    $id = $_POST['get_user_detail'];
    $img = getField('img',$tbl_support_user,$id);
    ?>
<style>
.center-container {
    display: flex;
    justify-content: center;
    align-items: center;
}

.image-border {
    display: inline-block;
    position: relative;
    padding: 10px;
    background-image: url('img/side.png');
    background-repeat: no-repeat;
    background-position: center;
    background-size: cover;
    border-radius: 10px;
}

.image-border img {
    display: block;
}
</style>
<table class="table table-bordered">
    <tr>
        <th>Image</th>
        <th>Name</th>
        <th>Department</th>
        <th>Number</th>
        <th>Email</th>
    </tr>
    <tr>
        <th><?php if($img!= ''){ ?><a href="javascript:void" class="image-border"><img src="uploads/<?=$img?>"
                    height="100px" loading="lazy"></a> <?php } ?></th>
        <th><?=getField('name',$tbl_support_user,$id)?></th>
        <th><?=getField('name',$tbl_department,getField('designation',$tbl_support_user,$id))?></th>
        <th> <a href="tel:<?=getField('phone',$tbl_support_user,$id)?>"><?=getField('phone',$tbl_support_user,$id)?></a>
        </th>
        <th> <a
                href="mailto:<?=getField('email',$tbl_support_user,$id)?>"><?=getField('email',$tbl_support_user,$id)?></a>
        </th>
    </tr>
</table>
<?php
}


if(isset($_POST['get_module_request'])){
    $gets = $obj->query("select * from $tbl_request_module WHERE `unique_no`='{$_POST['get_module_request']}'");
    $ress = $obj->fetchNextObject($gets);
    ?>
<div class="row" style="padding:20px">
    <div class="col-md-12">
        <input type="hidden" name="unique_no" value="<?=$_POST['get_module_request']?>" required>
        <input type="text" name="request_module" placeholder="Request Module Name" class="form-control"
            value="<?=isset($ress->request_module) ? $ress->request_module : ''?>" required>
    </div>
</div>
<div class="row">
    <button type="button" class="add_insentive btn btn-primary mt-15" style="float: right;margin-right: 30px;">Add Row
        +</button>
</div>

<div id="insentive_div">
    <div class="col-md-1">

    </div>
    <div class="row mt-20">
        <div class="col-md-5">
            Field Name
        </div>
        <div class="col-md-5">
            Field Type
        </div>
    </div>



    <?php
    if($_POST['get_module_request'] == ''){
        ?>
    <div class="row">
        <div class="col-md-1">

        </div>
        <div class="col-md-5">
            <input type="text" name="feild_name[]" placeholder="Field Name" class="form-control" required>
        </div>
        <div class="col-md-5">
            <select name="type[]" class="form-control form-select" required>
                <option value="">Select Field Type</option>
                <option value="text">Text</option>
                <option value="number">Number</option>
                <option value="email">Email</option>
                <option value="date">Date</option>
                <option value="file">File</option>
                <option value="url">Url</option>
            </select>
        </div>
        <div class="col-md-1">

        </div>
    </div>
    <?php
    }else{
        $get = $obj->query("select * from $tbl_request_module WHERE `unique_no`='{$_POST['get_module_request']}'");
        while($res = $obj->fetchNextObject($get)){
            ?>
    <div class="row mt-20">
        <div class="col-md-1">

        </div>
        <div class="col-md-5">
            <input type="text" name="feild_name[]" placeholder="Field Name" class="form-control"
                value="<?=$res->feild_name?>" required>
        </div>
        <div class="col-md-5">
            <select name="type[]" class="form-control form-select" required>
                <option value="">Select Field Type</option>
                <option value="text" <?=$res->type == 'text' ? 'selected' : ''?>>Text</option>
                <option value="number" <?=$res->type == 'number' ? 'selected' : ''?>>Number</option>
                <option value="email" <?=$res->type == 'email' ? 'selected' : ''?>>Email</option>
                <option value="date" <?=$res->type == 'date' ? 'selected' : ''?>>Date</option>
                <option value="file" <?=$res->type == 'file' ? 'selected' : ''?>>File</option>
                <option value="url" <?=$res->type == 'url' ? 'selected' : ''?>>Url</option>
            </select>
        </div>
        <div class="col-md-1">

        </div>
    </div>
    <?php
        }
    }
    ?>
</div>
<button class="btn btn-primary" type="submit" style="margin: 15px 55px;" name="btn_request_module">Submit</button>
<div class="row mt-20"></div>
<script>
var addButtonns = $('.add_insentive');
var wrapperrs = $('#insentive_div');
$(addButtonns).click(function() {
    $(wrapperrs).append(
        `     <div class="row mt-20">
        <div class="col-md-1">

        </div>
        <div class="col-md-5">
            <input type="text" name="feild_name[]" placeholder="Field Name" class="form-control" required>
        </div>
        <div class="col-md-5">
            <select name="type[]" class="form-control form-select" required>
                <option value="">Select Field Type</option>
                <option value="text">Text</option>
                <option value="number">Number</option>
                <option value="email">Email</option>
                <option value="date">Date</option>
                <option value="file">File</option>
                <option value="url">Url</option>
            </select>
        </div>
        <div class="col-md-1">
             <a href="#" class="remove_field">X</a>
        </div>
    </div>`
    );
});
$(wrapperrs).on('click', '.remove_field', function(e) {
    e.preventDefault();
    $(this).closest('.row').remove();
});
</script>
<?php
}

if(isset($_POST['btn_request_module'])){
    extract($_POST);
    if($unique_no == ''){
        $rand = rand(10, 99999);
        foreach($feild_name as $key=>$res){
            $obj->query("INSERT $tbl_request_module SET `unique_no`='$rand',`request_module`='$request_module',feild_name='$res',type='{$type[$key]}',`required`=1");
        }
        $_SESSION['sess_msg']='Request Module added sucessfully';
    }else{
        $rand = $unique_no;
        $obj->query("DELETE FROM $tbl_request_module WHERE `unique_no`='$rand'");
        foreach($feild_name as $key=>$res){
            $obj->query("INSERT $tbl_request_module SET `unique_no`='$rand',`request_module`='$request_module',feild_name='$res',type='{$type[$key]}',`required`=1");
        }
        $_SESSION['sess_msg']='Request Module updated sucessfully';
    }

    header('location:request-module-field.php');
}

if(isset($_GET['request_module_delete'])){
    extract($_GET);
        $obj->query("DELETE FROM $tbl_request_module WHERE `unique_no`='$request_module_delete'");
        $_SESSION['sess_msg']='Request Module deleted sucessfully';
        header('location:request-module-field.php');
}
if(isset($_GET['department_del_id'])){
    extract($_GET);
        $obj->query("DELETE FROM $tbl_department WHERE `id`='$department_del_id'");
        $_SESSION['sess_msg']='Department deleted sucessfully';
        header('location:department-list.php');
}
if(isset($_POST['chagnedisplayOrderSupportUser'])){
    extract($_POST);
        $obj->query("UPDATE  $tbl_support_user set display_order='$val' WHERE `id`='$chagnedisplayOrderSupportUser'");
}
if(isset($_POST['chagnedisplayOrderdepartment'])){
    extract($_POST);
        $obj->query("UPDATE  $tbl_department set displayorder='$val' WHERE `id`='$chagnedisplayOrderdepartment'");
    }
    
    if(isset($_POST['send_requirement_requests'])){
        $request = $obj->escapestring($_POST['request']);
        $request_remark = $obj->escapestring($_POST['request_remark']);
        $university = $obj->escapestring($_POST['university']);
        $stu_id = base64_decode(base64_decode(base64_decode($_POST['ids'])));
        $user_id = $_SESSION['sess_admin_id'];
        $send_by_level = $_SESSION['level_id'];
        $obj->query("INSERT $tbl_student_request set user_id='$user_id', stu_id='$stu_id',university='$university', request='$request',request_remark='$request_remark'");
        $requirement_id = $obj->lastInsertedId();
        $res = $obj->fetchNextObject($obj->query("select * from $tbl_request_module where 1=1 and unique_no='{$request}'"));
        $message = $res->request_module;
        $visible_by = date("Y-m-d", strtotime("+50 years"));
        $obj->query("INSERT $tbl_requirement_notification set send_by='$user_id', send_by_level='$send_by_level',stu_id='$stu_id', requirement_id='$requirement_id',`message`='$message',visible_by='$visible_by'");
        header("location:student-editf.php?id=".$_POST['ids'].'&request');
        exit();
}
if(isset($_POST['add_response'])){
    $id = $_POST['add_response'];
    $unique_no = getField("request", 'tbl_student_request', $id);
    ?>
<form action="controller.php" method="post" enctype="multipart/form-data">
    <input type="hidden" name="id" value="<?=$_POST['add_response']?>">
    <div class="row">
        <?php
		$sql=$obj->query("select * from tbl_request_module where 1=1 and unique_no='$unique_no'",$debug=-1);
		while($line=$obj->fetchNextObject($sql)){
    ?>
        <div class="col-md-4">
            <div class="form-group">
                <div class="input-group">
                    <div class="input-group-addon"><?=$line->feild_name?></div>
                    <input type="<?=$line->type?>" class="form-control" placeholder="<?=$line->feild_name?>"
                        name="response[]" style="line-height: normal;pointer-events: all;" required>
                    <input type="hidden" value=" <?=$line->feild_name?>" name="feild_name[]" required>
                    <input type="hidden" value="<?=$line->type?>" name="type[]" required>
                </div>
            </div>
        </div>
        <?php } ?>
        <div class="col-md-12 mt-20">
            <textarea name="request_remark" id="request_remark" class="form-control"
                placeholder="Enter Request Remark"></textarea>
        </div>
        <div class="col-md-3 mt-20">
            <button name="send_requirement_request" class="btn btn-success mt-20" type="submit">Submit</button>
        </div>
    </div>
</form>
<?php
}

if(isset($_POST['send_requirement_request'])){

    $data = '';
    $i  = 1;
    foreach($_POST['response'] as $key => $res){
        if($_POST['type'][$key] == 'url'){
            $data .= '<p><b>'.$_POST['feild_name'][$key].'</b> : <br> <a href="'.$res.'" target="_blank">View Link <i class="fa fa-eye"></i></a></p><br>';
        }else{
            $data .= '<p><b>'.$_POST['feild_name'][$key].'</b> : <br> '.$res.'</p><br>';
        }
    }
 foreach($_FILES['response']['name'] as $key => $res){
        $stu_code = getField("student_no", $tbl_student, $_SESSION['sess_admin_id']);
        $uploadsDir = 'uploads/';
        
        $fileName = pathinfo($_FILES['response']['name'][$key], PATHINFO_FILENAME);
        $fileName = preg_replace('/[^a-zA-Z0-9-_]/', '_', $fileName);
        $fileName = str_replace(' ', '_', $fileName);
        $fileName = generateSlug($obj->escapestring($fileName));
        
        $file = pathinfo($_FILES['response']['name'][$key]);
        $fileType = $file['extension'];
        
        $allowedExtensions = ['docx', 'doc', 'xlsx', 'xls', 'pdf'];
        $desiredExt = in_array($fileType, $allowedExtensions) ? $fileType : 'txt';
        
        $fileNameNew = $fileName . "_" . $stu_code . '_' . rand(0, 10) . "." . $desiredExt;
        
        $filePath = $uploadsDir . $fileNameNew;
        if(!is_dir($uploadsDir)){
            mkdir($uploadsDir, 0777, true);
        }
        if (move_uploaded_file($_FILES['response']['tmp_name'][$key], $filePath)){
            $data .= '<p><b>Files '.$i++.'</b> : <br> <a href="javascript:void"  onclick="show_file(\'https://ibtstudents.com/'.$filePath.'\')"><i class="fa fa-eye"></i> View</a></p> <br> ';
        }
    }
    $data = $obj->escapestring($data);
    $request_remark = $obj->escapestring($_POST['request_remark']);
    if($request_remark != ''){
        $sql = " ,student_response_remark='$request_remark'";
    }
    $user = getField("name",$tbl_admin, $_SESSION['sess_admin_id']);
    $obj->query("UPDATE tbl_student_request set responsed_by='Counsellor ($user)', response_by_type='".$_SESSION['level_id']."',response_by='".$_SESSION['sess_admin_id']."', student_response_date_time='".date('Y-m-d H:i:s')."',student_response='$data' $sql where id='{$_POST['id']}'");
    $visible_by = date("Y-m-d", strtotime("+2 days"));
    $obj->query("UPDATE tbl_requirement_notification set `status`='0',visible_by='$visible_by',response_by='".$_SESSION['sess_admin_id']."', response_by_type='".$_SESSION['level_id']."' where requirement_id='{$_POST['id']}'");
    $get_notify = $obj->fetchNextObject($obj->query("select * from tbl_requirement_notification where requirement_id='{$_POST['id']}'"));

    $obj->query("INSERT tbl_requirement_notification_seen set `user_id`='".$_SESSION['sess_admin_id']."', notification_id='{$get_notify->id}'");
    $stu_id = getField("stu_id", 'tbl_student_request', $_POST['id']);

    // $visible_by = date("Y-m-d", strtotime("+50 years"));
    // $obj->query("INSERT tbl_requirement_notification set `send_by`='".$_SESSION['sess_admin_id']."', send_by_level='".$_SESSION['level_id']."',stu_id='$stu_id',requirement_id='{$_POST['id']}',message='Reponse Submitted',visible_by='$visible_by'");

    header('location:student-editf.php?id='.base64_encode(base64_encode(base64_encode(getField("stu_id", 'tbl_student_request', $_POST['id'])))).'&request');
    exit();
}

if(isset($_GET['del_policy_id'])){
    $id = $_GET['del_policy_id'];
    $sql="delete from $tbl_policy_category where id='$id'"; 

    $obj->query($sql);
    $sess_msg='category deleted successfully';
    $_SESSION['sess_msg']=$sess_msg;
    header("location: policy-category-list.php");
    exit();
}

if(isset($_GET['subcat_delete_id'])){
    $id = $_GET['subcat_delete_id'];
    $sql="delete from $tbl_policy_subcategory where id='$id'"; 

    $obj->query($sql);
    $sess_msg='subcategory deleted successfully';
    $_SESSION['sess_msg']=$sess_msg;
    header("location: policy-subcategory-list.php");
    exit();
}

if(isset($_GET['question_delete_id'])){
    $id = $_GET['question_delete_id'];
    $sql="delete from $tbl_policy_question where id='$id'"; 

    $obj->query($sql);
    $sess_msg='Question deleted successfully';
    $_SESSION['sess_msg']=$sess_msg;
    header("location: policy-question-list.php");
    exit();
}

if(isset($_POST['requirement_status'])){
    $status  = $_POST['requirement_status'];
    $id = $_POST['id'];
    $get = $obj->query("select * from $tbl_requirement_notification_seen where notification_id='$id' and user_id='{$_SESSION['sess_admin_id']}'");
    if($obj->numRows($get) > 0){
        $res = $obj->fetchNextObject($get);
        $get = $obj->query("UPDATE $tbl_requirement_notification_seen set status='$status' where id='{$res->id}'");
    }else{
        $get = $obj->query("INSERT $tbl_requirement_notification_seen set `status`='$status',notification_id='$id',user_id='{$_SESSION['sess_admin_id']}'");
    }
}

if(isset($_POST['managent_meet'])){
    $id  = $_POST['managent_meet'];
    $get = $obj->fetchNextObject($obj->query("select * from $tbl_lead where id='$id'"));
    echo $get->management_datetime;
}
if(isset($_POST['expected_enrollment'])){
    $id  = $_POST['expected_enrollment'];
    $get = $obj->fetchNextObject($obj->query("select * from $tbl_visit where id='$id'"));
    echo $get->expected_enrollment_date;
}
if(isset($_POST['submit_appointment_booking'])){
    $id  = $_POST['lead_id'];
    $management_datetime  = $_POST['management_datetime'];
    $get = $obj->query("update $tbl_lead set management_datetime='$management_datetime' where id='$id'");
    $_SESSION['sess_msg']='Appointment Booked Successfully';
    header("location: ".$_POST['back_url']);
}
if(isset($_POST['submit_expected_enrollment_date'])){
    $id  = $_POST['visit_id'];
    $expected_enrollment_date  = $_POST['expected_enrollment_date'];
    $get = $obj->query("update $tbl_visit set expected_enrollment_date='$expected_enrollment_date' where id='$id'");
    $_SESSION['sess_msg']='Expected enrollment date updated Booked Successfully';
    header("location: ".$_POST['back_url']);
}
if(isset($_GET['lead_delete_id'])){
    $id  = base64_decode(base64_decode(base64_decode($_GET['lead_delete_id'])));
    $get = $obj->query("delete from $tbl_lead where id='$id'");
    $_SESSION['sess_msg']='Lead deleted Successfully';
    header("location: lead-list.php");
}
if(isset($_GET['enquiry_delete_id'])){
    $id  = base64_decode(base64_decode(base64_decode($_GET['enquiry_delete_id'])));
    $get = $obj->query("delete from tbl_lead_enquiry where id='$id'");
    $_SESSION['sess_msg']='Enquiry deleted Successfully';
    header("location: enquiry-list.php");
}

if(isset($_POST['column'])){
    $id = $_POST['enquiry_id'];
    $column = $_POST['column'];
    $remark = $obj->escapestring($_POST['remark']);
    if($column == 'status'){
        $added_by_column = 'remark_added_by1';
        $remark_column = 'remark1';
        $remark_added_at = 'remark_added_at1';
    }
    elseif($column == 'status1'){
        $added_by_column = 'remark_added_by2';
        $remark_column = 'remark2';
        $remark_added_at = 'remark_added_at2';
    }
    elseif($column == 'status2'){
        $added_by_column = 'remark_added_by3';
        $remark_column = 'remark3';
        $remark_added_at = 'remark_added_at3';
    }
    $val = $_POST['status'];
    $time_date = date("Y-m-d H:i:s");
    $obj->query("update $tbl_enquiry set $column = '$val',$remark_column = '$remark',$added_by_column='{$_SESSION['sess_admin_id']}',$remark_added_at='$time_date'  where id='$id'");
    $_SESSION['sess_msg1']='Remark Added Successfully';
    if($val == 1){
        header("location: lead-addf.php?enquiry_id=".base64_encode(base64_encode(base64_encode($id))));
    }else{
    header("location: manage-enquiry.php");
    }
}
if(isset($_GET['change_student_otp'])){
    $id = $_GET['change_student_otp'];
    $whr = '';
    if($id != 'All'){
        $id = base64_decode(base64_decode(base64_decode($id)));
        $whr = " and id='$id'";
    }
    $get = $obj->query("select * from $tbl_student where 1=1 $whr");
    while($res = $obj->fetchNextObject($get)){
        $rand = rand(1000,9999);
        $obj->query("update $tbl_student set passcode=$rand where id='{$res->id}'");
    }
    $_SESSION['sess_msg']='OTP Updated Successfully';
    header("location: student-list.php");
}

if(isset($_POST['frachise_branch_id'])){
    $id = $_POST['frachise_branch_id'];
    $status = $_POST['status'];
    $obj->query("update $tbl_branch set franchise_bill=$status where id='$id'");

}

if(isset($_POST['chagne_exam_sub_type'])){
    $id = $_POST['chagne_exam_sub_type'];
    foreach($id as $ids){
        $csql=$obj->query("select * from $tbl_exam_sub_type where 1=1 and status=1 and exam_type='$ids' order by displayorder asc",-1);
        while($cresult=$obj->fetchNextObject($csql)){
            echo "<option value='{$cresult->id}'>{$cresult->name}</option>";
        }
    }
}

if(isset($_POST['get_teacher'])){
    $id = $_POST['get_teacher'];
    $branch_id = $_POST['branch_id'];
    $data = '';
    $data .= "<option value=''>Select Teacher</option>";
        $csql = $obj->query("select * from $tbl_admin where level_id=2 and status=1 and FIND_IN_SET(".$branch_id.", branch_id) and FIND_IN_SET(".$id.", subject)");
        while($cresult=$obj->fetchNextObject($csql)){
            $data .= "<option value='{$cresult->id}'>{$cresult->name}</option>";
        }
        echo $data;
}

if(isset($_POST['get_demo_visit_id'])){
    $visit_id = $_POST['get_demo_visit_id'];
    $status = $_POST['status'];
    $get = $obj->query("SELECT * FROM $tbl_demo where visit_id='$visit_id' and status='$status'");
    $ress = $obj->fetchNextObject($get);
        ?>
<!-- <tr>
            <td><?=$res->date_time?></td>
            <td><?=getField('name',$tbl_admin,$res->teacher_id)?></td>
            <td><?=getField('name',$tbl_subject,$res->subject_id)?></td>
        </tr> -->
<div class="form-group">
    <input type="datetime-local" id="date_time" class="form-control" value='<?=$ress->date_time?>'>
    <span class="text-danger" id="show_err_date_time"></span>
</div>
<div class="form-group">
    <select name="" id="subject" class="form-control" disabled>
        <option value="">Select Subject</option>
        <?php
                    $get = $obj->query("select * from $tbl_subject where status=1");
                    while($res = $obj->fetchNextObject($get)){
                        ?>
        <option value="<?=$res->id?>" <?=$ress->subject_id == $res->id ? 'selected' : ''?>><?=$res->name?></option>
        <?php
                    }
                    ?>
    </select>
    <span class="text-danger" id="show_err_subject"></span>
</div>
<div class="form-group">
    <select name="" id="teacher" class="form-control" disabled>
        <option value="">Select Teacher</option>
        <?php
                    $get = $obj->query("select * from $tbl_admin where level_id=2 and status=1 and FIND_IN_SET(".$result->branch_id.", branch_id)");
                    while($res = $obj->fetchNextObject($get)){
                        ?>
        <option value="<?=$res->id?>" <?=$ress->teacher_id == $res->id ? 'selected' : ''?>><?=$res->name?></option>
        <?php
                    }
                    ?>
    </select>
    <span class="text-danger" id="show_err_teacher"></span>
</div>
<?php
    
}
if(isset($_GET['accept_demo'])){
    $id = $_GET['accept_demo'];
    $obj->query("UPDATE $tbl_demo set accept_status=1 where id='$id'");
    $_SESSION['sess_msg']='';   
    header("location:demo-list.php");
}
if(isset($_POST['submit_rejection_remark'])){
    $id = $_POST['id'];
    $remark = $obj->escapestring($_POST['remark']);
    $obj->query("UPDATE $tbl_demo set accept_status=2, teacher_remark='$remark' where id='$id'");
    $_SESSION['sess_msg']='';   
    header("location:demo-list.php");
}

if(isset($_POST['submit_change_alternate_id'])){
    $id = $_POST['id'];
    $whr = '';
    $applicant_alternate_no = $_POST['applicant_alternate_no'];
    $get = $obj->numRows($obj->query("SELECT * FROM $tbl_visit where (applicant_alternate_no='$applicant_alternate_no' or applicant_contact_no='$applicant_alternate_no')"));
    if($get > 0){
        $whr = " status=0,";
    }
    $obj->query("UPDATE $tbl_lead set $whr applicant_alternate_no='$applicant_alternate_no', change_alternate='1' where id='$id'");
    $_SESSION['sess_msg']='Alternate number changed successfully';   
    header("location:lead-list.php");
}

if(isset($_POST['update_full_payment'])){
    $id = $_POST['update_full_payment'];
    $obj->query("UPDATE $tbl_visit set full_payment='1' where id='$id'");
}
if(isset($_POST['submit_change_image'])){
    $id = $_POST['id'];
    // print_r($_FILES);
    $name = 'profile-'.rand(10,99999).'-'.$_FILES['image']['name'];
    $tmp_name = $_FILES['image']['tmp_name'];
    move_uploaded_file($tmp_name, 'uploads/'.$name);
    $obj->query("UPDATE $tbl_visit set `image`='$name' where id='$id'");
    header("location:icard.php?id=".base64_encode(base64_encode(base64_encode($id))));
}

if(isset($_POST['submit_transfer_visit'])){
    $visit_id = $_POST['visit_id'];
    $from_branch = getField('branch_id',$tbl_visit, $_POST['visit_id']);
    $to_branch = $_POST['branch_to'];
    $obj->query("INSERT $tbl_visit_transfer set user_id='{$_SESSION['sess_admin_id']}', visit_id='$visit_id',from_branch='$from_branch',to_branch='$to_branch'");
    $obj->query("UPDATE $tbl_visit set `transfer`='1' where id='$visit_id'");
    header("location:enrolled-list.php");
}

if(isset($_POST['change_pending_status'])){
    $id = $_POST['change_pending_status'];
    $obj->query("UPDATE $tbl_visit_transfer set status='1' where id='$id'");
}
if(isset($_POST['btn_add_batch'])){
    echo "<pre>";
     $branchid = getField('branch_id',$tbl_admin,$_SESSION['sess_admin_id']);
     if($_POST['id'] == ''){
         $obj->query("INSERT $tbl_batch SET `user_id`='{$_SESSION['sess_admin_id']}',`branch_id`='$branchid',`batch_name`='{$_POST['batch_name']}',`time_from`='{$_POST['time_from']}',`time_to`='{$_POST['time_to']}',`course_id`='{$_POST['course_id']}',`start_date`='{$_POST['start_date']}',`end_date`='{$_POST['end_date']}'");
         $last_id = $obj->lastInsertedId();
         foreach($_POST['subject_id'] as $key => $res){
             $obj->query("INSERT $tbl_batch_teacher SET `user_id`='{$_SESSION['sess_admin_id']}',`batch_id`='$last_id',`subject_id`='$res',`teacher_id`='{$_POST['teacher_id'][$key]}',`status`='{$_POST['status'][$key]}'");
            }
            $_SESSION['sess_msg']='Batch added successfully';  
        }else{
            $obj->query("UPDATE $tbl_batch SET `user_id`='{$_SESSION['sess_admin_id']}',`branch_id`='$branchid',`batch_name`='{$_POST['batch_name']}',`time_from`='{$_POST['time_from']}',`time_to`='{$_POST['time_to']}',`course_id`='{$_POST['course_id']}',`start_date`='{$_POST['start_date']}',`end_date`='{$_POST['end_date']}' where id='{$_POST['id']}'");
            $last_id = $_POST['id'];
            foreach($_POST['subject_id'] as $key => $res){
                $obj->query("UPDATE $tbl_batch_teacher SET `user_id`='{$_SESSION['sess_admin_id']}',`batch_id`='$last_id',`subject_id`='$res',`teacher_id`='{$_POST['teacher_id'][$key]}',`status`='{$_POST['status'][$key]}' where id='{$_POST['batch_id'][$key]}'");
            }
            $_SESSION['sess_msg']='Batch updated successfully';  
        }
    if($_POST['id'] == ''){
        header("location:add-batch.php");
    }else{
        header("location:manage-batch.php");
    }
}

if(isset($_POST['change_class_status_to_no'])){
    $batch_id = $_POST['change_class_status_to_no'];
    $batch_teacher_id = $_POST['batch_teacher_id'];
    $date = date("Y-m-d");
    $obj->query("INSERT $tbl_class SET `user_id`='{$_SESSION['sess_admin_id']}',`batch_id`='$batch_id',`batch_teacher_id`='$batch_teacher_id',`status`='Not Scheduled',`date`='$date'");
}

if(isset($_POST['select_topic_according_to_subject'])){
    ?>
<option value=""></option>
<?php
    $subject_id = getField('subject_id',$tbl_batch_teacher,$_POST['select_topic_according_to_subject']);
    $get = $obj->query("SELECT * from $tbl_topic where subject_id='$subject_id' and status='1'");
    while($ress = $obj->fetchNextObject($get)){
        ?>
<option value="<?=$ress->id?>"><?=$ress->name?> (<?=$ress->time_duration?> Minutes)</option>
<?php
    }
}

if(isset($_POST['change_sub_topic'])){
    $topics = implode(',',$_POST['change_sub_topic']);
    ?>
<option value=""></option>
<?php
    $get = $obj->query("SELECT * from $tbl_sub_topic where FIND_IN_SET(topic_id, '$topics') and status='1'");
    while($ress = $obj->fetchNextObject($get)){
        ?>
<option value="<?=$ress->id?>"><?=$ress->name?> (<?=$ress->time_duration?> Minutes)</option>
<?php
    }
}
if(isset($_POST['get_batch_by_branch'])){
    ?>
<option value="">Select Batch</option>
<?php
    $get_batch_by_branch = getField('branch_id',$tbl_visit,$_POST['get_batch_by_branch']);
    $get_batch=$obj->query("select a.* from $tbl_batch as a inner join $tbl_batch_teacher as b on a.id=b.batch_id where 1=1 and a.branch_id='$get_batch_by_branch' and b.status='Start Batch' group by a.id",$debug=-1);
    while($res_batch = $obj->fetchNextObject($get_batch)){
        ?>
<option value="<?=$res_batch->id?>"><?=$res_batch->batch_name?></option>
<?php
    }
}

if(isset($_POST['yes_class_btn_submit'])){
    extract($_POST);
    $remark = $obj->escapestring($remark);    
    $topic = implode(',',$topic);
    $sub_topic = implode(',',$sub_topic);
    $obj->query("INSERT $tbl_class SET `user_id`='{$_SESSION['sess_admin_id']}',`batch_id`='$batch_id',`batch_teacher_id`='$batch_teacher_id',`status`='Class Taken',`date`='$date',`time_from`='$time_from',`time_to`='$time_to',`topic`='$topic',`sub_topic`='$sub_topic', time_taken='$time_taken', remark='$remark'");
     $_SESSION['sess_msg']='Class Added successfully';  
      header("location:add-class.php");
}

if(isset($_POST['yes_class_btn_update'])){
    extract($_POST);
    $remark = $obj->escapestring($remark);
    if($status == 'Class Taken'){
           $topic = implode(',',$topic);
    $sub_topic = implode(',',$sub_topic);
    $obj->query("UPDATE $tbl_class SET `status`='$status',`date`='$date',`time_from`='$time_from',`time_to`='$time_to',`topic`='$topic',`sub_topic`='$sub_topic', time_taken='$time_taken', remark='$remark' where id='$id'");
}else{
        $obj->query("UPDATE $tbl_class SET `status`='$status',`date`='$date',`time_from`='',`time_to`='',`topic`='',`sub_topic`='', time_taken='', remark='' where id='$id'");
    }
     $_SESSION['sess_msg']='Class Updated successfully';  
      header("location:manage-class.php");
}

if(isset($_POST['submit_transfer_batch'])){
    $id = $_POST['id'];
    $batch_id = implode(',',$_POST['batch_id']);
    $obj->query("UPDATE $tbl_visit SET batch_id='$batch_id' where id='$id'");
     $_SESSION['sess_msg']='Batch Updated successfully';  
      header("location:enrolled-list.php");
}

if(isset($_POST['get_teacher_class_data'])){
    $id = $_POST['get_teacher_class_data'];
    $res_d = $obj->fetchNextObject($obj->query("SELECT * FROM $tbl_class where id='$id'"));
    ?>
<input type="hidden" name="id" value="<?=$id?>">
<div class="form-group">
    <label for="recipient-name" class="control-label mb-10">Update Status:</label>
    <select name="status" id="status" class="form-control" required onchange="change_status(this.value)">
        <option value="">Select Status</option>
        <option <?=$res_d->status == 'Class Taken' ? 'selected' : ''?> value="Class Taken">Class Taken</option>
        <option <?=$res_d->status == 'Not Scheduled' ? 'selected' : ''?> value="Not Scheduled">Not Scheduled</option>
        <option <?=$res_d->status == 'Leave' ? 'selected' : ''?> value="Leave">Leave</option>
    </select>
</div>
<div id="show_div" <?=$res_d->status == 'Class Taken' ? '' : 'style="display:none"'?>>
    <div class="form-group">
        <label for="date" class="control-label mb-10">Date:</label>
        <input type="date" value="<?=date("Y-m-d")?>" readonly class="form-control" name="date" id="date"
            value="<?=$res_d->date?>" required>
    </div>
    <div class="form-group">
        <label for="time_from" class="control-label mb-10">Time From:</label>
        <input type="time" class="form-control" name="time_from" id="time_from" min="07:00" max="19:00"
            value="<?=$res_d->time_from?>" required>
    </div>
    <div class="form-group">
        <label for="time_to" class="control-label mb-10">Time To:</label>
        <input type="time" class="form-control" name="time_to" id="time_to" min="07:00" max="21:00"
            value="<?=$res_d->time_to?>" required>
    </div>
    <div class="form-group">
        <label for="recipient-name" class="control-label mb-10">Topic:</label>
        <select name="topic[]" id="topic" class="form-control" style="width:100%" multiple
            onchange="change_sub_topic(this)">
            <option value="">Select Topic</option>
            <?php
             $subject_id = getField('subject_id',$tbl_batch_teacher,$res_d->batch_teacher_id);
             $topic = explode(',',$res_d->topic);
             $get = $obj->query("SELECT * from $tbl_topic where subject_id='$subject_id' and status='1'");
                                    while($res = $obj->fetchNextObject($get)){
                                ?>
            <option value="<?=$res->id?>" <?=in_array($res->id,$topic) ? 'selected' : ''?>><?=$res->name?></option>
            <?php } ?>
        </select>
    </div>
    <div class="form-group">
        <label for="recipient-name" class="control-label mb-10">Sub Topic:</label>
        <select name="sub_topic[]" id="sub_topic" class="form-control" style="width:100%" multiple>
            <option value="">Select Sub Topic</option>
            <?php
            $sub_topic = explode(',',$res_d->sub_topic);
                                    $get = $obj->query("select * from $tbl_sub_topic where FIND_IN_SET(topic_id, '{$res_d->topic}') and status=1");
                                    while($res = $obj->fetchNextObject($get)){
                                ?>
            <option value="<?=$res->id?>" <?=in_array($res->id,$sub_topic) ? 'selected' : ''?>><?=$res->name?></option>
            <?php } ?>
        </select>
    </div>
    <div class="form-group">
        <label for="recipient-name" class="control-label mb-10">Time Taken:</label>
        <select name="time_taken" id="time_taken" class="form-control" required>
            <option value="">Select Time Taken</option>
            <option <?=$res_d->time_taken == '0' ? 'selected' : ''?> value="0">Merge</option>
            <option <?=$res_d->time_taken == '30' ? 'selected' : ''?> value="30">30 Minutes</option>
            <option <?=$res_d->time_taken == '45' ? 'selected' : ''?> value="45">45 Minutes</option>
            <option <?=$res_d->time_taken == '60' ? 'selected' : ''?> value="60">60 Minutes</option>
            <option <?=$res_d->time_taken == '75' ? 'selected' : ''?> value="75">75 Minutes</option>
            <option <?=$res_d->time_taken == '90' ? 'selected' : ''?> value="90">90 Minutes</option>
            <option <?=$res_d->time_taken == '105' ? 'selected' : ''?> value="105">105 Minutes</option>
            <option <?=$res_d->time_taken == '120' ? 'selected' : ''?> value="120">120 Minutes</option>
            <option <?=$res_d->time_taken == '135' ? 'selected' : ''?> value="135">135 Minutes</option>
            <option <?=$res_d->time_taken == '150' ? 'selected' : ''?> value="150">150 Minutes</option>
        </select>
    </div>
    <div class="form-group">
        <label for="remark" class="control-label mb-10">Remark:</label>
        <input type="text" class="form-control" name="remark" id="remark" value="<?=$res_d->remark?>" required>
    </div>
</div>

<button type="submit" name="yes_class_btn_update" class="btn btn-success mt-20">Submit</button>
<script src="js/select2.full.min.js"></script>
<script>
function change_status(val) {
    const showDiv = $('#show_div');
    if (val === 'Class Taken') {
        showDiv.show();
        $("#time_from").prop('required', true);
        $("#time_to").prop('required', true);
        $("#time_taken").prop('required', true);
        $("#remark").prop('required', true);
    } else {
        showDiv.hide();
        $("#time_from").prop('required', false);
        $("#time_to").prop('required', false);
        $("#time_taken").prop('required', false);
        $("#remark").prop('required', false);
    }
}
$(document).ready(function() {
    change_status('<?=$res_d->status?>');
})
</script>
<script>
function change_sub_topic(val) {
    var selectedValues = Array.from(val.selectedOptions).map(option => option.value);
    $.ajax({
        method: "POST",
        url: "controller.php",
        data: {
            change_sub_topic: selectedValues,
        },
        success: function(data) {
            $("#sub_topic").html(data);
        }
    })
}
</script>

<script>
$("#topic").select2({
    placeholder: "Select Topic",
    allowClear: false,
});
$("#sub_topic").select2({
    placeholder: "Select Sub Topic",
    allowClear: false,
});
</script>
<?php
}

if(isset($_POST['get_stock_in_data'])){
    $get = $obj->fetchNextObject($obj->query("SELECT * FROM $tbl_stock_in where id='{$_POST['get_stock_in_data']}'"));
    ?>
<div class="form-group">
    <input type="hidden" class="form-control" id="id" name="id" value="<?=$_POST['get_stock_in_data']?>">
    <input type="hidden" class="form-control" id="type" name="type" value="<?=$_POST['type']?>">
    <label for="recipient-name" class="control-label mb-10">Stock Category:</label>
    <select class="form-control" id="category_id" name="category_id" onchange="get_stock(this.value)" required>
        <option value="">Select Stock Category</option>
        <?php
                                            $gets = $obj->query("SELECT * FROM $tbl_stock_category where status=1 order by displayorder asc");
                                            while($res = $obj->fetchNextObject($gets)){
                                                ?>
        <option value="<?=$res->id?>" <?=$get->category_id == $res->id ? 'selected' : ''?>><?=$res->name?></option>
        <?php
                                            }
                                            ?>
    </select>
</div>
<div class="form-group">
    <label for="recipient-name" class="control-label mb-10">Stock:</label>
    <select class="form-control" id="stock_id" name="stock_id" required <?php if($_POST['type'] == 'Out') { ?>
        onchange="change_max_qua(this.value)" <?php } ?>>
        <option value="">Select Stock</option>
        <?php
        $whr = '';
        if($_POST['get_stock_in_data'] != 0){
            $whr = " and category_id='{$get->category_id}'";
        }
                                            $gets = $obj->query("SELECT * FROM $tbl_stock where status=1 $whr order by displayorder asc");
                                            while($res = $obj->fetchNextObject($gets)){
                                                ?>
        <option value="<?=$res->id?>" <?=$get->stock_id == $res->id ? 'selected' : ''?>><?=$res->name?></option>
        <?php
                                            }
                                            ?>
    </select>
</div>

<div class="form-group">
    <label for="recipient-name" class="control-label mb-10">Quantity</label>
    <input type="number" class="form-control" id="quantity" name="quantity" value="<?=$get->quantity?>" required>
</div>
<div class="form-group">
    <label for="recipient-name" class="control-label mb-10">Stock <?=$_POST['type']?> Party:</label>
    <select class="form-control" id="stock_in_party_id" name="stock_in_party_id" required>
        <option value="">Select <?=$_POST['type']?> Party</option>
        <?php
                                            $gets = $obj->query("SELECT * FROM $tbl_stock_party where 1=1 and type='{$_POST['type']}' order by displayorder asc");
                                            while($res = $obj->fetchNextObject($gets)){
                                                ?>
        <option value="<?=$res->id?>" <?=$get->stock_in_party_id == $res->id ? 'selected' : ''?>><?=$res->name?>
        </option>
        <?php
                                            }
                                            ?>
    </select>
</div>

<div class="form-group">
    <label for="recipient-name" class="control-label mb-10">Person Name:</label>
    <input type="text" class="form-control" id="person" name="person" value="<?=$get->person?>" required>
</div>
<script>
function get_stock(id) {
    $.ajax({
        type: "POST",
        url: 'controller.php',
        data: {
            get_stock: id
        },
        success: function(data) {
            $("#stock_id").html(data);
        }
    });
}
</script>
<script>
function change_max_qua(id) {
    $.ajax({
        type: "POST",
        url: 'controller.php',
        data: {
            change_max_qua: id
        },
        success: function(data) {
            $("#quantity").attr("max", data);
        }
    });
}
</script>
<?php
}

if(isset($_POST['get_stock'])){
    $id = $_POST['get_stock'];
    ?>
<option value="">Select Stock</option>
<?php
                                            $gets = $obj->query("SELECT * FROM $tbl_stock where status=1 and category_id='$id' order by displayorder asc");
                                            while($res = $obj->fetchNextObject($gets)){
                                                ?>
<option value="<?=$res->id?>"><?=$res->name?></option>
<?php
                                            }
}

if(isset($_POST['get_stocks_multiple'])){
    $id = implode(',',$_POST['get_stocks_multiple']);
    ?>
<option value="">Select Stock</option>
<?php
                                            $gets = $obj->query("SELECT * FROM $tbl_stock where status=1 and category_id in ($id)  order by displayorder asc");
                                            while($res = $obj->fetchNextObject($gets)){
                                                ?>
<option value="<?=$res->id?>"><?=$res->name?></option>
<?php
                                            }
}

if(isset($_POST['btn_stock_in_submit'])){
    extract($_POST);
    $person = $obj->escapestring($_POST['person']);
    if($id == 0){
        $obj->query("INSERT `tbl_stock_in` SET `type`='$type', `user_id`='{$_SESSION['sess_admin_id']}',`category_id`='$category_id',`stock_id`='$stock_id',`quantity`='$quantity',`stock_in_party_id`='$stock_in_party_id',`person`='$person'");
         $_SESSION['sess_msg']='Stock '.$type.' Added Successfully';  
        }else{
            $obj->query("UPDATE `tbl_stock_in` SET `user_id`='{$_SESSION['sess_admin_id']}',`category_id`='$category_id',`stock_id`='$stock_id',`quantity`='$quantity',`stock_in_party_id`='$stock_in_party_id',`person`='$person' where id='$id'");
            $_SESSION['sess_msg']='Stock '.$type.' Updated Successfully';  
        }
        header("location:stock-in.php");
    }

if(isset($_POST['get_stock_out_data'])){
    $get = $obj->fetchNextObject($obj->query("SELECT * FROM $tbl_stock_out where id='{$_POST['get_stock_out_data']}'"));
    ?>
<div class="form-group">
    <input type="hidden" class="form-control" id="id" name="id" value="<?=$_POST['get_stock_out_data']?>">
    <label for="recipient-name" class="control-label mb-10">Stock Category:</label>
    <select class="form-control" id="category_id" name="category_id" onchange="get_stock(this.value)" required>
        <option value="">Select Stock Category</option>
        <?php
                                            $gets = $obj->query("SELECT * FROM $tbl_stock_category where status=1");
                                            while($res = $obj->fetchNextObject($gets)){
                                                ?>
        <option value="<?=$res->id?>" <?=$get->category_id == $res->id ? 'selected' : ''?>><?=$res->name?></option>
        <?php
                                            }
                                            ?>
    </select>
</div>
<div class="form-group">
    <label for="recipient-name" class="control-label mb-10">Stock:</label>
    <select class="form-control" id="stock_id" name="stock_id" required>
        <option value="">Select Stock</option>
        <?php
        $whr = '';
        if($_POST['get_stock_out_data'] != 0){
            $whr = " and category_id='{$get->category_id}'";
        }
                                            $gets = $obj->query("SELECT * FROM $tbl_stock where status=1 $whr");
                                            while($res = $obj->fetchNextObject($gets)){
                                                ?>
        <option value="<?=$res->id?>" <?=$get->stock_id == $res->id ? 'selected' : ''?>><?=$res->name?></option>
        <?php
                                            }
                                            ?>
    </select>
</div>

<div class="form-group">
    <label for="recipient-name" class="control-label mb-10">Quantity</label>
    <input type="number" class="form-control" id="quantity" name="quantity" min='1' value="<?=$get->quantity?>"
        required>
</div>
<div class="form-group">
    <label for="recipient-name" class="control-label mb-10">Stock In Party:</label>
    <select class="form-control" id="stock_out_party_id" name="stock_out_party_id" required>
        <option value="">Select In Party</option>
        <?php
                                            $gets = $obj->query("SELECT * FROM $tbl_stock_party where 1=1 and type='Out'");
                                            while($res = $obj->fetchNextObject($gets)){
                                                ?>
        <option value="<?=$res->id?>" <?=$get->stock_out_party_id == $res->id ? 'selected' : ''?>><?=$res->name?>
        </option>
        <?php
                                            }
                                            ?>
    </select>
</div>

<div class="form-group">
    <label for="recipient-name" class="control-label mb-10">Person Name:</label>
    <input type="text" class="form-control" id="person" name="person" value="<?=$get->person?>" required>
</div>
<script>
function get_stock(id) {
    $.ajax({
        type: "POST",
        url: 'controller.php',
        data: {
            get_stock: id
        },
        success: function(data) {
            $("#stock_id").html(data);
        }
    });
}
</script>
<?php
}

if(isset($_POST['btn_stock_out_submit'])){
    extract($_POST);
    $person = $obj->escapestring($_POST['person']);
    if($id == 0){
        $obj->query("INSERT $tbl_stock_out SET `user_id`='{$_SESSION['sess_admin_id']}',`category_id`='$category_id',`stock_id`='$stock_id',`quantity`='$quantity',`stock_out_party_id`='$stock_out_party_id',`person`='$person'");
         $_SESSION['sess_msg']='Stock Out Added Successfully';  
        }else{
            $obj->query("UPDATE $tbl_stock_out SET `user_id`='{$_SESSION['sess_admin_id']}',`category_id`='$category_id',`stock_id`='$stock_id',`quantity`='$quantity',`stock_out_party_id`='$stock_out_party_id',`person`='$person' where id='$id'");
            $_SESSION['sess_msg']='Stock Out Updated Successfully';
        }
        header("location:stock-out.php");
    }

    if(isset($_POST['change_max_qua'])){
        $id = $_POST['change_max_qua'];
        $get_in = $obj->fetchNextObject($obj->query("SELECT SUM(quantity) as total_in FROM $tbl_stock_in where stock_id='$id' and `type`='In'"));
        $get_out = $obj->fetchNextObject($obj->query("SELECT SUM(quantity) as total_out FROM $tbl_stock_in where stock_id='$id' and `type`='Out'"));
        echo $get_in->total_in - $get_out->total_out;
    }


    if(isset($_POST['get_stock_bundle_data'])){
    $get = $obj->fetchNextObject($obj->query("SELECT * FROM $tbl_stock_bundle where unique_number='{$_POST['get_stock_bundle_data']}'"));
    $gets=$obj->query("SELECT * from $tbl_stock_bundle where unique_number='{$_POST['get_stock_bundle_data']}'"); 
    $cat = [];
    $stock = [];
    while($res = $obj->fetchNextObject($gets)){
        $cat[] = $res->category_id;
        $stock[] = $res->stock_id;
    }
    $i_cat = implode(',',$cat);
    ?>
<div class="form-group">
    <input type="hidden" class="form-control" id="unique_number" name="unique_number"
        value="<?=$_POST['get_stock_bundle_data']?>">
    <label for="recipient-name" class="control-label mb-10">Bundle Category:</label>
    <select class="form-control" id="bundle_cat_id" name="bundle_cat_id" required>
        <option value="">Select Bundle Category</option>
        <?php
                                            $gets = $obj->query("SELECT * FROM $tbl_bundle_category where status=1 order by displayorder asc");
                                            while($res = $obj->fetchNextObject($gets)){
                                                ?>
        <option value="<?=$res->id?>"><?=$res->name?></option>
        <?php
                                            }
                                            ?>
    </select>
</div>
<div class="form-group">
    <label for="recipient-name" class="control-label mb-10">Stock Category:</label>
    <select class="form-control" id="category_ids" name="category_id[]" onchange="get_stock(this)" required multiple>
        <option value="">Select Stock Category</option>
        <?php
                                            $gets = $obj->query("SELECT * FROM $tbl_stock_category where status=1 order by displayorder asc");
                                            while($res = $obj->fetchNextObject($gets)){
                                                ?>
        <option value="<?=$res->id?>" <?=in_array($res->id, $cat) ? 'selected' : ''?>><?=$res->name?></option>
        <?php
                                            }
                                            ?>
    </select>
</div>
<div class="form-group">
    <label for="recipient-name" class="control-label mb-10">Stock:</label>
    <select class="form-control" id="stock_ids" name="stock_id[]" required multiple
        <?php if($_POST['type'] == 'Out') { ?> onchange="change_max_qua(this.value)" <?php } ?>>
        <option value="">Select Stock</option>
        <?php
        $whr = '';
        if($_POST['get_stock_bundle_data'] != 0){
            $whr = " and category_id in ($i_cat)";
        }
                                            $gets = $obj->query("SELECT * FROM $tbl_stock where status=1 $whr order by displayorder asc");
                                            while($res = $obj->fetchNextObject($gets)){
                                                ?>
        <option value="<?=$res->id?>" <?=in_array($res->id, $stock) ? 'selected' : ''?>><?=$res->name?></option>
        <?php
                                            }
                                            ?>
    </select>
</div>

<div class="form-group">
    <label for="recipient-name" class="control-label mb-10">Stock Bundle Name</label>
    <input type="text" class="form-control" id="name" name="name" value="<?=$get->name?>" required
        onkeyup="get_name(this.value)">
    <span class="text-danger" id="get_name_error"></span>
</div>

<div class="form-group">
    <label for="recipient-name" class="control-label mb-10">Price</label>
    <input type="number" class="form-control" id="price" name="price" value="<?=$get->price?>" required>
</div>
<div class="form-group">
    <label for="recipient-name" class="control-label mb-10">Language</label>
    <select class="form-control" id="language" name="language" required>
        <option value="">Select Language</option>
        <option <?=$get->language == 'English' ? 'selected' : ''?> value="English">English</option>
        <option <?=$get->language == 'Hindi' ? 'selected' : ''?> value="Hindi">Hindi</option>
        <option <?=$get->language == 'Punjabi' ? 'selected' : ''?> value="Punjabi">Punjabi</option>
        <option <?=$get->language == 'N/A' ? 'selected' : ''?> value="N/A">N/A</option>
    </select>
</div>
<div class="form-group">
    <label for="recipient-name" class="control-label mb-10">Minimum Stock Bundle Request</label>
    <input type="number" class="form-control" id="min_request" name="min_request" value="<?=$get->min_request?>"
        required>
</div>
<script>
$("#category_ids").select2({
    placeholder: "Select Category",
    allowClear: true,
    width: '100%'
});
$("#stock_ids").select2({
    placeholder: "Select Stock",
    allowClear: true,
    width: '100%'
});
</script>
<script>
function get_stock(id) {
    var selectedValues = Array.from(id.selectedOptions).map(option => option.value);
    $.ajax({
        type: "POST",
        url: 'controller.php',
        data: {
            get_stocks_multiple: selectedValues
        },
        success: function(data) {
            $("#stock_ids").html(data);
        }
    });
}
</script>
<script>
function get_name(val) {
    $.ajax({
        type: "POST",
        url: 'controller.php',
        data: {
            get_bundle_name: val
        },
        success: function(data) {
            if (data == 1) {
                $("#btnSubmit").attr('disabled', 'disabled');
                $("#get_name_error").html('This name already exist');
            } else {
                $("#btnSubmit").removeAttr('disabled', 'disabled');
                $("#get_name_error").html('');
            }
        }
    });
}
</script>
<?php
}

if(isset($_POST['get_bundle_name'])){
    $val = $_POST['get_bundle_name'];
    $sql = $obj->numRows($obj->query("SELECT * FROM $tbl_stock_bundle where name='$val'"));
    if($sql > 0){
        echo 1;
    }else{
        echo 0;
    }
}

if(isset($_POST['get_get_price'])){
    $val = $_POST['get_get_price'];
    $sql = $obj->query("SELECT * FROM $tbl_stock_bundle where unique_number='$val'");
    if($obj->numRows($sql) > 0){
        $res = $obj->fetchNextObject($sql);
        echo $res->price;
    }else{
        echo 0;
    }
}

if(isset($_POST['btn_stock_bundle_submit'])){
    if($_POST['unique_number'] == 0){
        $rand = rand(10,99999999999);
        foreach($_POST['stock_id'] as $stock_id){
            $category_id = getField("category_id", $tbl_stock, $stock_id);
            $obj->query("INSERT $tbl_stock_bundle SET bundle_cat_id='{$_POST['bundle_cat_id']}',`unique_number`='$rand',`user_id`='{$_SESSION['sess_admin_id']}',`category_id`='$category_id',`stock_id`='$stock_id',`name`='{$_POST['name']}',`price`='{$_POST['price']}',`language`='{$_POST['language']}',`min_request`='{$_POST['min_request']}'");
        }
        $_SESSION['sess_msg']='Stock Bundle Added Successfully';
    }else{
        $rand = $_POST['unique_number'];
        $obj->query("DELETE FROM $tbl_stock_bundle where `unique_number`='$rand'");
        foreach($_POST['stock_id'] as $stock_id){
            $category_id = getField("category_id", $tbl_stock, $stock_id);
            $obj->query("INSERT $tbl_stock_bundle SET `unique_number`='$rand',`user_id`='{$_SESSION['sess_admin_id']}',`category_id`='$category_id',`stock_id`='$stock_id',`name`='{$_POST['name']}',`price`='{$_POST['price']}',`language`='{$_POST['language']}',`min_request`='{$_POST['min_request']}'");
        }
        $_SESSION['sess_msg']='Stock Bundle Updated Successfully';
    }
    header("location:stock-bundle.php");
}

if(isset($_POST['changeStatusRecord'])){
    $id = $_POST['changeStatusRecord'];
    $status = $_POST['status'];
    $obj->query("UPDATE $tbl_stock_bundle SET `status`='$status' where unique_number='$id'");
}

if(isset($_POST['changeStatusRecord1'])){
    $id = $_POST['changeStatusRecord1'];
    $status = $_POST['status'];
    $obj->query("UPDATE $tbl_stock_discount SET `status`='$status' where id='$id'");
}

if(isset($_POST['get_stock_discount_data'])){
       $get = $obj->fetchNextObject($obj->query("SELECT * FROM $tbl_stock_discount where id='{$_POST['get_stock_discount_data']}'"));

    ?>
<div class="form-group">
    <input type="hidden" class="form-control" id="id" name="id" value="<?=$_POST['get_stock_discount_data']?>">
    <label for="recipient-name" class="control-label mb-10">Stock Bundle:</label>
    <select class="form-control" id="bundle_ids" name="bundle_id" onchange="get_price(this.value)" required>
        <option value="">Select Stock Bundle</option>
        <?php
            $gets = $obj->query("SELECT * FROM $tbl_stock_bundle where status=1 group by unique_number");
            while($res = $obj->fetchNextObject($gets)){
        ?>
        <option value="<?=$res->unique_number?>"><?=$res->name?></option>
        <?php
            }
        ?>
    </select>
</div>
<div class="form-group">
    <label for="recipient-name" class="control-label mb-10">Price</label>
    <input type="number" class="form-control" id="prices" name="price" readonly required>
</div>
<div class="form-group">
    <label for="recipient-name" class="control-label mb-10">Discount</label>
    <input type="number" class="form-control" id="discount" name="discount" onchange="get_net_amount(this.value)"
        required>
</div>
<div class="form-group">
    <label for="recipient-name" class="control-label mb-10">Net Amount</label>
    <input type="number" class="form-control" id="net_amount" name="net_amount" readonly required>
</div>
<label for="recipient-name" class="control-label mb-10">Branch</label>
<select class="form-control" id="branch_ids" name="branch_id[]" onchange="get_branch(this)" required multiple>
    <?php
        $gets = $obj->query("SELECT * FROM $tbl_branch where status=1");
        while($res = $obj->fetchNextObject($gets)){
    ?>
    <option value="<?=$res->id?>"><?=$res->name?></option>
    <?php
        }
    ?>
</select>
<span id="get_branch_error" class="text-danger"></span>
</div>
<script>
$("#branch_ids").select2({
    placeholder: "Select Branch",
    allowClear: true,
    width: '100%'
});
</script>
<script>
function get_branch(id) {
    boundle_id = $("#bundle_ids").val();
    var selectedValues = Array.from(id.selectedOptions).map(option => option.value);
    $.ajax({
        type: "POST",
        url: 'controller.php',
        data: {
            get_branch_multiple: selectedValues,
            boundle_id: boundle_id
        },
        success: function(data) {
            if (data == 1) {
                $("#btnSubmit").attr('disabled', 'disabled');
                $("#get_branch_error").html('This branch already exist with selected bundle');
            } else {
                $("#btnSubmit").removeAttr('disabled', 'disabled');
                $("#get_branch_error").html('');
            }
        }
    });
}
</script>
<script>
function get_price(val) {
    $.ajax({
        type: "POST",
        url: 'controller.php',
        data: {
            get_get_price: val
        },
        success: function(data) {
            $("#prices").val(data);
            $("#net_amount").val(data - $("#discount").val());
        }
    });
}
</script>
<script>
function get_net_amount(val) {
    $("#net_amount").val($("#prices").val() - $("#discount").val());
}
</script>
<?php
}

if(isset($_POST['btn_stock_discount_submit'])){
    extract($_POST);
    foreach($_POST['branch_id'] as $branch_id){
    $obj->query("INSERT $tbl_stock_discount SET `bundle_id`='$bundle_id',`user_id`='{$_SESSION['sess_admin_id']}',`price`='$price',`discount`='$discount',`net_amount`='$net_amount',`branch_id`='$branch_id'");
    $_SESSION['sess_msg']='Stock Discount Added Successfully';
    }
    header("location:stock-discount.php");
}

if(isset($_POST['get_branch_multiple'])){
     $branch_id = implode(',',$_POST['get_branch_multiple']);
     $bundle_id = $_POST['boundle_id'];
    $sql = $obj->numRows($obj->query("SELECT * FROM $tbl_stock_discount where bundle_id='$bundle_id' and status=1 and branch_id in ($branch_id)"));
    if($sql > 0){
        echo 1;
    }else{
        echo 0;
    }
}

if(isset($_POST['btn_stock_order'])){
    extract($_POST);
    $branch_id = getField('branch_id',$tbl_admin,$_SESSION['sess_admin_id']);
    $remark = $obj->escapestring($remark);
    $f_name = '';
    if(isset($_FILES['image']['name']) && $_FILES['image']['name'] != ''){
    $f_name = "ScreenShot-".rand(1,99999).'-'.$_FILES['image']['name'];
    $tmp = $_FILES['image']['tmp_name'];
    move_uploaded_file($tmp, 'uploads/'.$f_name);
    }
    $get = $obj->query("select * from $tbl_cart_bundle where status=1 and center_id='$branch_id' order by id desc");
    $unique_nos = rand(100000,9999999999);
    while($res = $obj->fetchNextObject($get)){
        $obj->query("INSERT $tbl_stock_order SET `user_id`='{$_SESSION['sess_admin_id']}',`branch_id`='$branch_id',`bundle_id`='{$res->bundle_id}',`quantity`='{$res->quantity}',`base_amount`='{$res->base_amount}',`discount`='{$res->discount}',`net_amount`='{$res->net_amount}',`total_amount`='{$res->total_amount}',`order_id`='$order_no',`order_id_num`='$order_id_num',`payment_mode`='$payment_mode',`screenshot`='$f_name',`remark`='$remark'");
    }
    $obj->query("DELETE from $tbl_cart_bundle where status=1 and center_id='$branch_id'");
    $_SESSION['sess_msg']='Stock Order Added Successfully';
    header("location:manage-requisition.php");
}

if(isset($_POST['btn_accoutanct_stock_order'])){
    $order_id = $obj->escapestring($_POST['order_id']);
    $accountant_status = $obj->escapestring($_POST['accountant_status']);
    $accountant_remark = $obj->escapestring($_POST['accountant_remark']);
    $obj->query("UPDATE $tbl_stock_order SET `accountant_id`='{$_SESSION['sess_admin_id']}',`accountant_status`='$accountant_status',`accountant_remark`='$accountant_remark' where order_id='$order_id'");
    $_SESSION['sess_msg']='Accountant Status Updated Successfully';
    header("location:send-requisition.php?id=".base64_encode($order_id));
}

if(isset($_POST['btn_courier_detail_stock_order'])){
    $order_id = $obj->escapestring($_POST['order_id']);
    $courier_by = $obj->escapestring($_POST['courier_by']);
    $dispatched_date = $obj->escapestring($_POST['dispatched_date']);
    $expected_delivery_date = $obj->escapestring($_POST['expected_delivery_date']);
    $remark = $obj->escapestring($_POST['remark']);
    $docket_no = $obj->escapestring($_POST['docket_no']);
    $person_name = $obj->escapestring($_POST['person_name']);
    $person_no = $obj->escapestring($_POST['person_no']);
    
    $obj->query("UPDATE $tbl_stock_order SET `order_status`='Dispatched' where order_id='$order_id'");
    $get = $obj->query("select * from $tbl_order_courier_detail where order_id='$order_id'");
    if($obj->numRows($get) > 0){
        $obj->query("UPDATE $tbl_order_courier_detail SET `user_id`='{$_SESSION['sess_admin_id']}',`order_id`='$order_id',`courier_by`='$courier_by',`dispatched_date`='$dispatched_date',`expected_delivery_date`='$expected_delivery_date',`remark`='$remark',`docket_no`='$docket_no',`person_name`='$person_name',`person_no`='$person_no' where order_id='$order_id'");
        $_SESSION['sess_msg']='Courier Details Updated Successfully';
    }else{
        $obj->query("INSERT $tbl_order_courier_detail SET `user_id`='{$_SESSION['sess_admin_id']}',`order_id`='$order_id',`courier_by`='$courier_by',`dispatched_date`='$dispatched_date',`expected_delivery_date`='$expected_delivery_date',`remark`='$remark',`docket_no`='$docket_no',`person_name`='$person_name',`person_no`='$person_no'");
        $_SESSION['sess_msg']='Courier Details Added Successfully';
    }
    header("location:manage-requisition.php");
}

if(isset($_POST['welcome_call_submit'])){
    echo '<pre>';
    print_r($_POST);
    $message = $_REQUEST['checklist'];
    $issue = 0;
    if(count($message) > 0){
        foreach($message as $res){
            if($res == 'Not Done'){
                $issue = 1;
            }
        }
        $msg = $obj->escapestring(json_encode($message,true));
        $sql .= ",message='$msg'";
    }
    $remark_exe = $_REQUEST['remark'];
    if(count($remark_exe) > 0){
        $remark_exe = $obj->escapestring(json_encode($remark_exe,true));
        $sql .= ",remark='$remark_exe'";
    }
    $final_remark = $obj->escapestring($_REQUEST['final_remark']);
    $obj->query("UPDATE $tbl_visit SET `welcome_call_status`='Completed',`welcome_call_issue`='$issue' where id='{$_REQUEST['id']}'");
    $obj->query("INSERT $tbl_welcome SET user_id='{$_SESSION['sess_admin_id']}', visit_id='{$_REQUEST['id']}', `call_status`='Completed',`raise_issue`='$issue',rating='{$_REQUEST['rating']}',final_remark='$final_remark' $sql");
    $_SESSION['sess_msg']='Welcome Call Added Successfully';
    header("location:welcome-call.php");
}

if(isset($_POST['welcome_call_notcompleted_submit'])){
    $remark = $obj->escapestring($_POST['remark']);
    $obj->query("UPDATE $tbl_visit SET `welcome_call_status`='Not Completed' where id='{$_REQUEST['id']}'");
    $obj->query("INSERT $tbl_welcome SET user_id='{$_SESSION['sess_admin_id']}', visit_id='{$_REQUEST['id']}', `call_status`='Not Completed', final_remark='$remark'");
    $_SESSION['sess_msg']='Welcome Call Status Updated Successfully';
    header("location:welcome-call.php");
}

if(isset($_POST['getAllWelcomeCallRecord'])){
    $id = $_POST['getAllWelcomeCallRecord'];
    $get = $obj->query("SELECT * FROM $tbl_welcome where visit_id='$id' order by id desc");
    while($res = $obj->fetchNextObject($get)){
        ?>
<tr>
<tr>
    <td><?=date('d M, Y h:i:s A', strtotime($res->cdate))?></td>
    <td><?=getField("name", $tbl_admin, $res->user_id)?></td>
    <td><?=$res->call_status?></td>
    <td>
        <?php
    if($res->call_status == 'Completed'){
        $msg = json_decode($res->message, true);
        $issue = [];
        if(is_array($msg) && count($msg) > 0){
            foreach($msg as $key => $value){
                $key = trim($key, "'");
                $value = trim($value, "'");
                $formattedKey = ucwords(str_replace('_', ' ', strtolower($key)));
                if($value == 'Not Done'){
                    $issue[] = $formattedKey;
                }

                echo '<p><b>' . $formattedKey . ':- </b>' . $value . '</p>';
            }
        }
    }else{
        echo 'N/A';
    }
    ?>
    <td>
        <?php
    if($res->call_status == 'Completed'){
        $msg = json_decode($res->remark, true);
        if(is_array($msg) && count($msg) > 0){
            foreach($msg as $key => $value){
                if($value != ''){
                $key = trim($key, "'");
                $value = trim($value, "'");
                $formattedKey = ucwords(str_replace('_', ' ', strtolower($key)));

                echo '<p><b>' . $formattedKey . ':- </b>' . $value . '</p>';
            }
        }
        }
    }else{
        echo 'N/A';
    }
    ?>
    </td>
    <td><?php if(is_array($issue) && count($issue) > 0) { echo implode(',<br>',$issue); }else{ echo 'No Issue'; } ?></td>
    <td><?=$res->rating?> Star</td>
    <td><?=$res->final_remark?></td>
</tr>
</tr>
<?php 
}
}

if(isset($_POST['solve_issue_btn'])){
    $id = $_POST['id'];
    $remark = $obj->escapestring($_POST['remark']);
    $date = date('Y-m-d H:i:s');
    $obj->query("UPDATE $tbl_visit SET `solve`='1', solved_by='{$_SESSION['sess_admin_id']}', solve_on='$date',solve_issue_remark='$remark' where id='$id'");
    $_SESSION['sess_msg']='Issue Solved Successfully';
    header("location:issued-call.php");
}
?>