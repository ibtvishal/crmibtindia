<?php 
include('include/config.php');
include("include/functions.php");
validate_user();
if($_REQUEST['userDetails']=='yes'){
    $sql='';
    $applicant_name=$obj->escapestring($_POST['applicant_name']);
    if($applicant_name!=''){
        $sql .= "applicant_name='$applicant_name'";
    }
    $applicant_contact_no=$obj->escapestring($_POST['applicant_contact_no']);
    if($applicant_contact_no!=''){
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
    if($city_id!='' && $city_id!=1000){
        $sql .= ",city_id='$city_id'";
    }
    
    $father_name=$obj->escapestring($_POST['father_name']);
    if($father_name!=''){
        $sql .= ",father_name='$father_name'";
    }
    $lead_type=$obj->escapestring($_POST['lead_type']);
    if($lead_type!=''){
        $sql .= ",lead_type='$lead_type'";
    }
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
    
    $pre_country_id=$obj->escapestring($_POST['pre_country_id']);
    if($pre_country_id!=''){
        $sql .= ",pre_country_id='$pre_country_id'";
    }
    
    $branch_id=$obj->escapestring($_POST['branch_id']);
    if($branch_id!=''){
        $sql .= ",branch_id='$branch_id'";
    }
    // $councellor_id=$obj->escapestring($_POST['councellor_id']);
    // if($councellor_id!=''){
    //     $sql .= ",counsellor_id='$councellor_id'";
    // }
    if(isset($_POST['councellor_id']) && count($_POST['councellor_id'])> 0){
        $councellor_id=implode(',',$_POST['councellor_id']);
        if($councellor_id!=''){
            $sql .= ",counsellor_id='$councellor_id'";
        }
    }
    $recent_qualification=$obj->escapestring($_POST['recent_qualification']);
    if($recent_qualification!=''){
        $sql .= ",recent_qualification='$recent_qualification'";
    }
    
    $board_id=$obj->escapestring($_POST['board_id']);
    if($board_id!='' && $board_id!='other'){
        $sql .= ",board='$board_id'";
    }else{
        $board=$obj->escapestring($_POST['board']);
        if($board!=''){
            $sql .= ",board='$board'";
        }
    }
   //echo $sql; die;

    $stream=$obj->escapestring($_POST['stream']);
    if($stream!='' && $stream!='Other'){
        $sql .= ",stream='$stream'";
    }else{
        $streams=$obj->escapestring($_POST['streams']);
        if($streams!=''){
            $sql .= ",stream='$streams'";
        }
    }

    $start_year=$obj->escapestring($_POST['start_year']);
    if($start_year!=''){
        $sql .= ",start_year='$start_year'";
    }
    $finish_year=$obj->escapestring($_POST['finish_year']);
    if($finish_year!=''){
        $sql .= ",finish_year='$finish_year'";
    }
    $rpercentage=$obj->escapestring($_POST['rpercentage']);
    if($rpercentage!=''){
        $sql .= ",rpercentage='$rpercentage'";
    }
    $backlog=$obj->escapestring($_POST['backlog']);
    if($backlog!=''){
        $sql .= ",backlog='$backlog'";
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
    }
    $inital_remarks=$obj->escapestring($_POST['inital_remarks']);
    if($inital_remarks!=''){
        $sql .= ",inital_remarks='$inital_remarks'";
    }

    $inital_next_followup_date=$obj->escapestring($_POST['inital_next_followup_date']);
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


    $last_followup_next_followup_date=$obj->escapestring($_POST['last_followup_next_followup_date']);
    if($last_followup_next_followup_date!=''){
        $last_followup_next_followup_date = date('Y-m-d',strtotime($last_followup_next_followup_date));
        $sql .= ",last_followup_next_followup_date='$last_followup_next_followup_date'";
    }
    $last_followup_additional_remarks=$obj->escapestring($_POST['last_followup_additional_remarks']);
    if($last_followup_additional_remarks!=''){
        $sql .= ",last_followup_additional_remarks='$last_followup_additional_remarks'";
    }
    $telecaller_id=$obj->escapestring($_POST['telecaller_id']);
    if($telecaller_id!=''){
        $sql .= ",crm_executive_id='$telecaller_id'";
    }
    $seen_status=$obj->escapestring($_POST['seen_status']);
    if($seen_status!=''){
        $sql .= ",seen_status='$seen_status'";
    }
    

   
    
    //echo $sql; die;
    if($_REQUEST['id']==''){

        if($city_id==1000){
            $city_name=$obj->escapestring($_POST['city_name']);
            $obj->query("insert into tbl_location_cities set name='$city_name',country_id=0,state_id='$state_id'",-1); //die;
            $city_id = $obj->lastInsertedId();
            $sql .= ",city_id='$city_id'";
        }


        $vN = $obj->query("select lead_no from $tbl_lead where 1=1 order by id desc");
        $vNum = $obj->numRows($vN);
        if($vNum>0){
            $Vresult = $obj->fetchNextObject($vN);
            $lead_no=$Vresult->lead_no+1;
        }else{
            $lead_no=10000;
        }

        $sql .= ",lead_no='$lead_no'";
    //    echo "insert into $tbl_lead set $sql";die;
        $obj->query("insert into $tbl_lead set $sql",-1);// die;

        $l_id = $obj->lastInsertedId();
       
    }else{
        if($city_id==1000){
            $city_name=$obj->escapestring($_POST['city_name']);
            $obj->query("insert into tbl_location_cities set name='$city_name',country_id=0,state_id='$state_id'");
            $city_id = $obj->lastInsertedId();
            $sql .= ",city_id='$city_id'";
        }
        $obj->query("update $tbl_lead set $sql where id='".$_REQUEST['id']."'",-1); //die;
        $l_id = $_REQUEST['id'];
    }

    @header("location:lead-list.php");
}


if($_REQUEST['id']!=''){
    $id = base64_decode(base64_decode(base64_decode($_REQUEST['id'])));
    $sql = $obj->query("select * from $tbl_lead where id='$id'");
    $result = $obj->fetchNextObject($sql);
}elseif($_REQUEST['enquiry_id']!=''){
    $id = base64_decode(base64_decode(base64_decode($_REQUEST['enquiry_id'])));
    $sql = $obj->query("select * from $tbl_enquiry where id='$id'");
    $result = $obj->fetchNextObject($sql);
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <?php include('head.php'); ?>
    <style>
    .counsller_visit {
        background: green;
        padding: 9px 12px;
        border-radius: 3px;
        color: white;
        text-transform: uppercase;
        text-align: center !important;
    }

    #err_applicant_alternate_no {
        color: red;
    }

    #err_applicant_contact_no {
        color: red;
    }

    .err_rpercentage {
        color: red;
    }

    .err_finish_year {
        color: red;
    }

    @media (max-width: 992px) {
        .label-required label.error {
            position: absolute !important;
            top: 290px !important;
            width: 12pc !important;
            max-width: 145px !important;
            left: 0 !important;
        }
    }

    @media (min-width: 992px) {
        .label-required label.error {
            position: absolute !important;
            bottom: -55px !important;
            width: 12pc !important;
            max-width: 145px !important;
            left: 480px !important;
        }
    }

    .lebel-intial-date label.error {
        position: absolute !important;
        bottom: -22px !important;
        width: 12pc !important;
        max-width: 145px !important;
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
                    if($_REQUEST['id']==''){?>
                        Add Lead
                        <?php }else{?>
                        Edit Lead
                        <?php }?>
                    </h4>
                    <form method="post" action="" name="leadfrm" id="leadfrm" enctype=multipart/form-data meaning>
                        <input type="hidden" name="userDetails" id="userDetails" value="yes">
                        <input type="hidden" name="seen_status" id="seen_status"
                            value="<?=isset($_GET['lead_appointment']) ? 1 : 0?>">
                        <input type="hidden" name="id" id="id" value="<?php echo $id ?>">
                        <div class="row">

                            <div class="col-md-6">
                                <div class="form-group">
                                    <div class="input-group">
                                        <div class="input-group-addon text-uppercase"><span><i class="fa-solid fa-user"
                                                    style="font-size:15px;"></i></span> &nbsp; <span>Applicant Name
                                                &nbsp;&nbsp;&nbsp; </span></div>
                                        <input type="text" class="required form-control" placeholder="Applicant Name"
                                            name="applicant_name" id="applicant_name"
                                            value="<?php if(isset($_GET['enquiry_id'])) { echo $result->name; }else{ echo stripslashes($result->applicant_name) ; } ?>"
                                            <?=isset($_GET['id']) ? 'onchange="change_required()"' : ''?>>
                                    </div>
                                </div>
                            </div>
                        </div>




                        <div class="add_stdnt_btn">

                            <button type="button" onclick="check_validation()" id="submitbtn"
                                class="btn mr-10">Submit</button>
                        </div>
                    </form>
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
            <script type="text/javascript" src="js/jquery.validate.min.js"></script>
            <link rel="stylesheet" href="calender/css/jquery-ui.css">
            <script src="calender/js/jquery-ui.js"></script>
            <script src="js/select2.full.min.js"></script>
</body>

</html>