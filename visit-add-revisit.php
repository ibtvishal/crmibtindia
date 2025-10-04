<?php 
include('include/config.php');
include("include/functions.php");

$id = '';
if($_REQUEST['userDetails']=='yes'){

    // $_SESSION['visit_data']=$_POST;
      $applicant_name=$obj->escapestring($_POST['applicant_name']);
        if($applicant_name!=''){
            $sql .= "applicant_name='$applicant_name'";
        }
       
        $branch_id=$obj->escapestring($_POST['branch_id']);
        if($branch_id!=''){
            $sql .= ",branch_id='$branch_id'";
        }
        $father_name=$obj->escapestring($_POST['father_name']);
        if($father_name!=''){
            $sql .= ",father_name='$father_name'";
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
        
        $address=$obj->escapestring($_POST['address']);
        if($address!=''){
            $sql .= ",address='$address'";
        }
          $enquiry_type=$obj->escapestring($_POST['enquiry_type']);
        if($enquiry_type!=''){
            $sql .= ",enquiry_type='$enquiry_type'";
        }
         $city_id=$obj->escapestring($_POST['city_id']);
        if($city_id!=1000){
            $sql .= ",city_id='$city_id'";
        }
         $admission_date=$obj->escapestring($_POST['admission_date']);
        if($admission_date!=''){
            $sql .= ",admission_date='$admission_date'";
        }
         $new_batch_allocation_time=$_POST['new_batch_allocation_time'];
        if(is_array($new_batch_allocation_time) && $new_batch_allocation_time!=''){
            $new_batch_allocation_time = implode(',',$new_batch_allocation_time);
            $sql .= ",new_batch_allocation_time='$new_batch_allocation_time'";
        }
         $class_room_no=$obj->escapestring($_POST['class_room_no']);
        if($class_room_no!=''){
            $sql .= ",class_room_no='$class_room_no'";
        }

        if(isset($_POST['previous_course']) && count($_POST['previous_course'])> 0){
            $previous_course=implode(',',$_POST['previous_course']);
            if($previous_course!=''){
                $sql .= ",previous_course='$previous_course'";
            }
        }
        if(isset($_POST['exam_type']) && count($_POST['exam_type'])> 0){
            $exam_type=implode(',',$_POST['exam_type']);
            if($exam_type!=''){
                $sql .= ",exam_type='$exam_type'";
            }
        }
        if($_POST['id']!=''){
            $insert =  $obj->query("UPDATE $tbl_revisit set $sql where id='{$_POST['id']}'",-1);
        }else{
            $insert =  $obj->query("insert into $tbl_revisit set $sql",-1);
        }
         
         @header("location:revisit-list.php");
        }
        
        if(isset($_GET['id'])){
            $id = base64_decode(base64_decode(base64_decode($_GET['id'])));
            if($_SESSION['level_id'] == 4){
                $obj->query("UPDATE  $tbl_revisit set c_id='{$_SESSION['sess_admin_id']}' where id='$id' and c_id=0",-1);
            }
            $res = $obj->fetchNextObject($obj->query("SELECT * FROM $tbl_revisit where id='$id'",-1));
        }


?>
<!DOCTYPE html>
<html lang="en">

<head>

    <?php include('head.php'); ?>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.css" rel="stylesheet">
    <style type="text/css">
    /* Container */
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

    .refused-visa-type label.error {
        position: absolute !important;
        top: 25px !important;
    }

    .label-required label.error {
        position: absolute !important;
        bottom: -80px !important;
        width: 12pc !important;
        max-width: 145px !important;
        left: 480px !important;
    }

    6 .custom-radio label.error {
        position: absolute !important;
        bottom: -20px !important;
        width: 12pc !important;
        max-width: 145px !important;
    }

    .removecls {
        position: absolute;
        top: 3px;
        right: 0px;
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

    #err_applicant_alternate_no {
        color: red;
    }

    #err_applicant_contact_no {
        color: red;
    }

    .removeeducatoncls {
        position: absolute;
        top: 52px;
        right: 15px;
        font-size: 20px;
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

    @media (max-width: 650px) {
        .display_flex {
            display: block
        }

        .display_input1 {
            margin-left: 0;
        }
    }

    @media (max-width: 992px) {
        .label-required label.error {
            position: absolute !important;
            bottom: -270px !important;
            width: 12pc !important;
            max-width: 145px !important;
            left: 0 !important;
        }
    }

    @media (min-width: 650px) {
        .display_input {
            width: 100% !important;
        }

        .display_input input {
            width: 100% !important;
        }

        .display_flex {
            display: flex
        }

        .display_input1 {
            margin-left: 10px;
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
    </style>
</head>

<body>
    <div class="preloader-it">
        <div class="la-anim-1"></div>
    </div>
    <div class="wrapper theme-1-active pimary-color-green">
        <?php 
        if(isset($_SESSION['sess_admin_id'])){
        include("menu.php");
        }
         ?>
        <div class="page-wrapper">
            <div class="container">
                <div class="d-flex" style="height:60px;display: flex;">
                    <div style="width: 46%;text-align: right;height: 100%;border-right:2px solid;">
                        <img src="img/logo.svg" alt="" style="width: 130px;">
                    </div>
                    <div style="width:46%;">
                        <h1 class="text-bold" style="font-size:2rem; margin: 0 10px"><b style="font-weight:bold">Re-Join
                            </b> Form</h1>
                    </div>
                </div>
                <h5 style="color:#2a911d; text-align: center;">
                    <?php echo $_SESSION['sess_msg']; $_SESSION['sess_msg']='';  ?></h5>
                <h5 style="color:red;"><?php echo $_SESSION['sess_msg_error']; $_SESSION['sess_msg_error']='';  ?></h5>
                <div class="student_filter">
                    <h4 class="my-3">Add Re-Join</h4>
                    <form method="post" action="" name="visitfrm" id="visitfrm" enctype=multipart/form-data meaning>
                        <input type="hidden" name="userDetails" id="userDetails" value="yes">
                        <input type="hidden" name="id" id="id" value="<?php echo $id ?>">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <div class="input-group">
                                        <div class="input-group-addon"><span><i class="fa-solid fa-user"
                                                    style="font-size:15px;"></i></span> &nbsp; <span>Applicant Name
                                                &nbsp;</span></div>
                                        <input type="text" class="required form-control" placeholder="Applicant Name"
                                            name="applicant_name" id="applicant_name"
                                            value="<?php echo $res->applicant_name; ?>">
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
                                            value="<?php echo $res->father_name; ?>">
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6" id="">
                                <div class="form-group">
                                    <div class="input-group ">
                                        <div class="input-group-addon"><span><i class="fa-solid fa-phone-volume"
                                                    style="font-size:15px;"></i></span> &nbsp; <span>Phone Number</span>
                                        </div>
                                        <input type="text" class="required form-control" placeholder="Phone Number"
                                            name="applicant_contact_no" id="applicant_contact_no"
                                            value="<?php echo $res->applicant_contact_no; ?>" maxlength="10">
                                    </div>
                                    <span id="err_applicant_contact_no"></span>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <div class="input-group">
                                        <div class="input-group-addon"><span><i class="fa-solid fa-tty"
                                                    style="font-size:15px;"></i></span> &nbsp; <span>Parent's
                                                Number</span></div>
                                        <input type="text" class="required form-control" placeholder="Parent's Number"
                                            name="applicant_alternate_no" id="applicant_alternate_no"
                                            value="<?php echo $res->applicant_alternate_no; ?>" maxlength="10">
                                    </div>
                                    <span id="err_applicant_alternate_no"></span>
                                    <!-- <a href="#" class="text-primary" onclick="same_primary()">Same as Primary Number</a> -->
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <div class="input-group">
                                        <div class="input-group-addon"><span><i class="fa-solid fa-question-circle"
                                                    style="font-size:15px;"></i></span>&nbsp; <span>Enquiry Type</span>
                                        </div>
                                        <select name="enquiry_type" class="form-control form-select">
                                            <option value="Re-apply"
                                                <?php echo $res->enquiry_type == 'Re-apply' ? 'selected' : ''  ?>>
                                                Re-Join (Existing IBT Student)</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <div class="input-group">
                                        <div class="input-group-addon "><span><i class="fa-solid fa-house"
                                                    style="font-size:15px;"></i></span>&nbsp; <span>Address</span>
                                        </div>
                                        <input type="text" class="required form-control" placeholder="Address"
                                            name="address" id="address" value="<?php echo $res->address; ?>">
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="row " style="margin-bottom:10px;">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <div class="input-group ">
                                        <div class="input-group-addon "><span><i class="fa-solid fa-location-dot"
                                                    style="font-size:15px;"></i></span>
                                            &nbsp; <span>State&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</span></div>
                                        <select class="required form-control" name="state_id" id="state_id">
                                            <option value="">Select State</option>
                                            <?php
                                            $i=1;
                                            $sql=$obj->query("select * from $tbl_location_states where 1=1 and status=1 order by name",$debug=-1);
                                            while($line=$obj->fetchNextObject($sql)){?>
                                            <option value="<?php echo $line->id ?>"
                                                <?php if($res->state_id==$line->id){?> selected <?php } ?>>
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
                                            if($res->state_id!=''){
                                                $citysql=$obj->query("select * from $tbl_location_cities where 1=1 and status=1 and state_id ='".$res->state_id."' group by name order by name",$debug=-1);
                                                while($cityline=$obj->fetchNextObject($citysql)){?>
                                            <option value="<?php echo $cityline->id ?>"
                                                <?php if($res->city_id==$cityline->id){?> selected <?php } ?>>
                                                <?php echo $cityline->name ?></option>
                                            <?php } ?>
                                            <!-- <option value="1000" <?php if($_POST['city_id']==1000){?> selected
                                                <?php } ?>>Other</option> -->
                                            <?php }?>
                                        </select>
                                    </div>
                                    <input type="text" name="city_name" id="city_name"
                                        value="<?php echo $_POST['city_name'] ?>" class="form-control"
                                        placeholder="Add Your District Here" <?php if($_POST['city_id']==1000){?>
                                        style="display:block;" <?php }else{?> style="display:none;" <?php } ?>>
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

                                        <select class="required form-control select2" name="exam_type[]" multiple
                                            id="exam_type" onchange="chagne_exam_sub_type(this.value)">
                                            <?php
                                                $exam_types = [];
                                                if($res->exam_type != ''){
                                                $exam_types = explode(',',$res->exam_type);
                                                }
                                                $csql=$obj->query("select * from $tbl_exam_type where 1=1 and status=1 order by displayorder asc",-1);
                                                while($cresult=$obj->fetchNextObject($csql)){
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
                                        <div class="input-group-addon"><span><i class="fa-solid fa-user"
                                                    style="font-size:15px;"></i></span>&nbsp; <span>Branch</span></div>
                                        <select name="branch_id" id="branch_id" onchange="change_counsellor(this.value)"
                                            class="required form-control">
                                            <option value="">Select Branch</option>
                                            <?php
                                            $csql=$obj->query("select * from $tbl_branch where 1=1 and status=1 group by name",-1);
                                            while($cresult=$obj->fetchNextObject($csql)){?>
                                            <option value="<?php echo $cresult->id ?>"
                                                <?=$cresult->id == $res->branch_id ? 'selected' : ''?>>
                                                <?php echo $cresult->name; ?></option>
                                            <?php } ?>
                                        </select>
                                    </div>
                                </div>
                            </div>
                        </div>


                        <?php
                        if(isset($_GET['id'])){
                            ?>
                        <div class="row form-group" style="padding:0 15px;">
                            <div>
                                <h6 class="text-center-in-mobile-tab"
                                    style="background:#4b4b4d;padding:5px; color:white; border-radius:5px;">Counsellor
                                    Remark</h6>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <div class="input-group">
                                        <div class="input-group-addon"><span><i class="fa-solid fa-question-circle"
                                                    style="font-size:15px;"></i></span> &nbsp; <span>Admission
                                                Date</span></div>
                                        <input type="date" class="required form-control" placeholder="Admission Date"
                                            name="admission_date" id="admission_date"
                                            value="<?php echo $res->admission_date; ?>">
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <div class="input-group">
                                        <div class="input-group-addon"><span><i class="fa-solid fa-question-circle"
                                                    style="font-size:15px;"></i></span> &nbsp; <span>Previous
                                                Course</span></div>
                                        <select class="form-control select2" name="previous_course[]" multiple
                                            id="previous_course">
                                            <?php
                                                $previous_course = [];
                                                if($res->previous_course != ''){
                                                $previous_course = explode(',',$res->previous_course);
                                                }
                                                $csql=$obj->query("select * from $tbl_exam_type where 1=1 and status=1 order by displayorder asc",-1);
                                                while($cresult=$obj->fetchNextObject($csql)){
                                                    ?>
                                            <option value="<?php echo $cresult->id ?>"
                                                <?php if(in_array($cresult->id,$previous_course)){?>selected<?php } ?>>
                                                <?php echo $cresult->name; ?></option>
                                            <?php } ?>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <div class="input-group">
                                        <div class="input-group-addon"><span><i class="fa-solid fa-question-circle"
                                                    style="font-size:15px;"></i></span> &nbsp; <span>Batch Allocate</span></div>
                                        <select name="new_batch_allocation_time[]" multiple id="batch_id" class="form-control">
                                            <option value="">Select Batch</option>
                                            <?php
                                                $get = $obj->query("SELECT a.* FROM $tbl_batch as a inner join $tbl_batch_teacher as b on a.id=b.batch_id where b.status='Start Batch' and a.branch_id='{$res->branch_id}' group by a.id");
                                                while($ress = $obj->fetchNextObject($get)){
                                                    $batch = explode(",",$res->new_batch_allocation_time);
                                                    ?>
                                            <option value="<?=$ress->id?>"
                                                <?=in_array($ress->id,$batch) ? 'selected' : ''?>>
                                                <?=$ress->batch_name?>
                                            </option>
                                            <?php } ?>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <div class="input-group">
                                        <div class="input-group-addon"><span><i class="fa-solid fa-question-circle"
                                                    style="font-size:15px;"></i></span> &nbsp; <span>Classroom no</span>
                                        </div>
                                        <input type="number" min='1' max='10' class="required form-control"
                                            placeholder="Classroom no" name="class_room_no" id="class_room_no"
                                            value="<?php echo $res->class_room_no; ?>">
                                    </div>
                                </div>
                            </div>
                        </div>
                        <?php
                        }
                        ?>

                        <?php
                        if($_SESSION['level_id'] == 1 || $_SESSION['level_id'] == 4 || $_SESSION['level_id'] == 19){
                        ?>
                        <div class="row">
                            <div class="add_stdnt_btn">
                                <button type="submit" id="submitbtn" class="btn mr-10">Submit</button>
                            </div>
                        </div>
                        <?php } ?>
                    </form>
                    <footer class="footer container-fluid pl-30 pr-30">
                        <div class="row">
                            <div class="col-sm-12">
                                <p>2024 &copy; Powered by IBT India Pvt Ltd</p>
                            </div>
                        </div>
                    </footer>
                </div>
            </div>


            <div class="modal fade" id="exampleModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
                aria-hidden="true">
                <div class="modal-dialog" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="exampleModalLabel">Add Board</h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>

                        <div class="modal-body student_filter" style="margin: 0;">
                            <form id="submit_board" method="post">
                                <div class="col-md-2">
                                    <div class="form-group">
                                        <div class="input-group" style="width:100%;">
                                            <input type="text" class="form-control required" placeholder="Board Name"
                                                name="name" id="board_name">
                                        </div>
                                    </div>
                                </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
                            <button type="submit" class="btn btn-primary">Save changes</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
            <?php include("footer.php"); ?>
            <script src="js/select2.full.min.js"></script>
            <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/js/toastr.min.js"></script>
            <script type="text/javascript" src="js/jquery.validate.min.js"></script>
            <link rel="stylesheet" href="calender/css/jquery-ui.css">
            <script src="calender/js/jquery-ui.js"></script>
            <script>
            $("#exam_type").select2({
                placeholder: "Select Exam Type",
                allowClear: true
            });
            $("#exam_sub_types").select2({
                placeholder: "Select Exam Sub Type",
                allowClear: true
            });
            $("#previous_course").select2({
                placeholder: "Select Previous Course",
                allowClear: true
            });
            $("#batch_id").select2({
                placeholder: "Select Batch",
                allowClear: true
            });
            $(document).ready(function() {
                $("#visitfrm").validate();

                $("#dob").datepicker({
                    format: 'dd/MM/yyyy',
                    yearRange: '<?php echo date('Y')-80 ?>:<?php echo date('Y')-10 ?>',
                    changeMonth: true,
                    changeYear: true,
                    revereseYear: true
                });

                $("#city_id").change(function() {
                    var id = this.value;
                    if (id == 1000) {
                        $("#city_name").show();
                        $("#city_name").addClass("required");
                    } else {
                        $("#city_name").hide();
                        $("#city_name").removeClass("required");
                    }
                });

                $(".visatypecls").click(function() {
                    let visatype = [];
                    $("input:checkbox[name=visa_type]:checked").each(function() {
                        alert($(this).val());
                    });
                    console.log(visatype);
                })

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


                $(".addpercentage").change(function() {
                    v1 = $(this).val();
                    if (v1 < 101) {
                        v2 = "%";
                        $(this).val(v1.concat(v2));
                    } else {
                        $(this).val('100%');
                    }
                })


                $("#applicant_contact_no").change(function() {
                    appcontactNo = $(this).val();
                    $("#err_applicant_contact_no").show();
                    $.ajax({
                        type: "GET",
                        url: 'ajax/getModalData.php',
                        data: {
                            mobile: appcontactNo,
                            type: 'checkContactNumber'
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
                            type: 'checkContactNumber'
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


                $("#state_id").change(function() {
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







                var addButtonn = $('.add_master_field_button');
                var wrapperr = $('#masterDetails_add');
                var y = 0;

                <?php
                if(isset($_POST['education'])){?>
                var m = 0;
                <?php }else{?>
                var m = 0;
                <?php }?>

                maxField = 10;
                $(addButtonn).click(function() {
                    if (y < maxField) {
                        y++;
                        $(wrapperr).append(
                            '<div class="add" style="position:relative"><div class="row"><div class="col-md-3"><div class="form-group"><p style="text-align: left; ;background:#4b4b4d; padding:5px; color:white; border-radius:5px;font-size:x-small">Others</p></div></div><div class="col-md-3"><div class="form-group"><div class="input-group" style="width:100%;"><select class="form-control"  onchange="change_last_year(this.value, ' +
                            "'" + 'master_finish_year' + m + "'" + ')" name="education[' +
                            m +
                            '][master_start_year]" id="master_start_year"><option value="">Start Year</option><?php for($i=date('Y')-30; $i <=date('Y'); $i++){?><option value="<?php echo $i; ?>"><?php echo $i; ?></option><?php }?></select></div></div></div><div class="col-md-3"><div class="form-group"><div class="input-group" style="width:100%;"><select class="form-control" name="education[' +
                            m +
                            '][master_finish_year]" id="master_finish_year' + m +
                            '"><option value="">Finish Year</option><?php for($i=date('Y')-30; $i <=date('Y'); $i++){?><option value="<?php echo $i; ?>"><?php echo $i; ?></option><?php }?></select></div></div></div><div class="col-md-3"><div class="form-group"><div class="input-group" style="width:100%;"><input type="text" class="form-control addpercentage" placeholder="Percentage" name="education[' +
                            m +
                            '][master_percentage]" id="master_percentage" value="" onkeypress="return event.charCode == 46 || (event.charCode >= 48 && event.charCode <= 57)"></div></div></div><a href="#" class="remove_field removemastercls delete_btn">X</a></div>'
                        );
                        m++;
                    }


                    $(".addpercentage").change(function() {
                        v1 = $(this).val();
                        v2 = "%";
                        $(this).val(v1.concat(v2));
                    })

                });


                $(wrapperr).on('click', '.remove_field', function(e) {
                    e.preventDefault();
                    $(this).parent('div').remove();
                    x--;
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
            function change_matriculation() {
                var check = document.getElementsByClassName('visatypecls');
                var checkedCount = 0;
                var checkedValue = false;
                for (var i = 0; i < check.length; i++) {
                    if (check[i].checked) {
                        if (check[i].value == "Visitior/tourist") {
                            checkedValue = true;
                        } else {
                            checkedValue = false;
                        }
                        checkedCount++;
                    }
                }
                if (checkedCount == 1 && checkedValue == true) {
                    $("#matri_board").removeClass('required error');
                    $("#matri_board").next('.error').hide();
                    $("#matri_start_year").removeClass('required error');
                    $("#matri_start_year").next('.error').hide();
                    $("#matri_finish_year").removeClass('required error');
                    $("#matri_finish_year").next('.error').hide();
                    $("#matri_percentage").removeClass('required error');
                    $("#matri_percentage").next('.error').hide();
                } else {
                    $("#matri_board").addClass('required');
                    $("#matri_start_year").addClass('required');
                    $("#matri_finish_year").addClass('required');
                    $("#matri_percentage").addClass('required');
                }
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
            function check_validation() {
                applicant_contact_no = $("#applicant_contact_no").val();
                applicant_alternate_no = $("#applicant_alternate_no").val();
                $.ajax({
                    type: "post",
                    url: 'controller.php',
                    data: {
                        applicant_contact_no: applicant_contact_no,
                        applicant_alternate_no: applicant_alternate_no,
                        check_visit_validation: 1
                    },
                    success: function(data) {
                        if (data == 1) {
                            alert('Please enter another mobile number');
                        } else {
                            $("#visitfrm").submit();
                        }
                    }
                });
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
            // $(document).ready(function() {
            //     $("input[name='time_preference[]']").change(function() {
            //         if ($("input[name='time_preference[]']:checked").length > 1) {
            //             $("input[name='time_preference[]']").prop("checked", false);
            //             $(this).prop("checked", true);
            //         }
            //     });
            // });
            </script>
</body>

</html>