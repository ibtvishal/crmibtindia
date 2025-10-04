<?php 
include('include/config.php');
include("include/functions.php");

if($_REQUEST['userDetails']=='yes'){

    $_SESSION['visit_data']=$_POST;

    @header("location:visit-otp-verify.php");
}
if($_SESSION['visit_data']){
    $_POST = $_SESSION['visit_data'];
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

     .custom-radio label.error {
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
                        <img src="<?=$site_logo?>" alt="" style="width: 130px;">
                    </div>
                    <div style="width:46%;">
                        <h1 class="text-bold" style="font-size:2rem; margin: 0 10px"><b style="font-weight:bold">VISIT
                            </b> FORM</h1>
                    </div>
                </div>
                <h5 style="color:#2a911d; text-align: center;">
                    <?php echo $_SESSION['sess_msg']; $_SESSION['sess_msg']='';  ?></h5>
                <h5 style="color:red;"><?php echo $_SESSION['sess_msg_error']; $_SESSION['sess_msg_error']='';  ?></h5>
                <div class="student_filter">
                    <h4 class="my-3">Add Visit</h4>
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
                                            value="<?php echo $_POST['applicant_name']; ?>">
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
                                            value="<?php echo $_POST['father_name']; ?>">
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
                                        <input type="date" class="required form-control "
                                            placeholder="Date Of Birth" name="dob" id="dob1"
                                            value="<?php echo $_POST['dob']; ?>">
                                    </div>
                                </div>
                            </div> -->
                            <!-- <div class="col-md-6">
                                <div class="form-group">
                                    <div class="input-group">
                                        <div class="input-group-addon"><span><i class="fa-solid fa-envelope"
                                                    style="font-size:15px;"></i></span><span>&nbsp; &nbsp; Email
                                                &nbsp; &nbsp;&nbsp;&nbsp;&nbsp;</span></div>
                                        <input type="email" class="form-control" placeholder="Email"
                                            name="email" id="email" value="<?php echo $_POST['email']; ?>">
                                    </div>
                                </div>
                            </div> -->
                            <div class="col-md-6" id="">
                                <div class="form-group">
                                    <div class="input-group ">
                                        <div class="input-group-addon"><span><i class="fa-solid fa-phone-volume"
                                                    style="font-size:15px;"></i></span> &nbsp; <span>Phone Number</span>
                                        </div>
                                        <input type="text" class="required form-control" placeholder="Phone Number"
                                            name="applicant_contact_no" id="applicant_contact_no"
                                            value="<?php echo $_POST['applicant_contact_no']; ?>" maxlength="10">
                                    </div>
                                    <span id="err_applicant_contact_no"></span>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <div class="input-group">
                                        <div class="input-group-addon"><span><i class="fa-solid fa-tty"
                                                    style="font-size:15px;"></i></span> &nbsp; <span>Alternate
                                                Number</span></div>
                                        <input type="text" class="required form-control" placeholder="Alternate Number"
                                            name="applicant_alternate_no" id="applicant_alternate_no"
                                            value="<?php echo $_POST['applicant_alternate_no']; ?>" maxlength="10">
                                    </div>
                                    <span id="err_applicant_alternate_no"></span>
                                    <a href="#" class="text-primary" onclick="same_primary()">Same as Primary Number</a>
                                </div>
                            </div>
                            <div class="col-md-6" style="display:none">
                                <div class="form-group">
                                    <div class="input-group">
                                        <div class="input-group-addon"><span><i class="fa-solid fa-question-circle"
                                                    style="font-size:15px;"></i></span>&nbsp; <span>Enquiry Type</span>
                                        </div>
                                        <select name="enquiry_type" class="form-control form-select">
                                            <option value="">Select Type</option>
                                            <option value="Online"
                                                <?php echo $_POST['enquiry_type'] == 'Online' ? 'selected' : ''  ?>>
                                                Online</option>
                                            <?php
                                                if($_SESSION['level_id'] != 9){
                                                ?>
                                            <option value="Walkin"
                                                <?php echo  $_POST['enquiry_type'] == 'Walkin' ? 'selected' : ''  ?>
                                                <?=!$_POST['enquiry_type'] ? 'selected' : ''?>>
                                                Walkin</option>
                                            <!-- <option value="Old Walkin"
                                                <?php echo $_POST['enquiry_type'] == 'Old Walkin' ? 'selected' : ''  ?>>
                                                Old Walkin</option> -->
                                            <!-- <option value="Re-apply"
                                                <?php echo $_POST['enquiry_type'] == 'Re-apply' ? 'selected' : ''  ?>>
                                                Re-apply (Existing IBT Student)</option> -->
                                            <?php } ?>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <!-- <div class="col-md-6">
                                <div class="form-group">
                                    <div class="input-group">
                                        <div class="input-group-addon "><span><i class="fa-solid fa-house"
                                                    style="font-size:15px;"></i></span>&nbsp; <span>Address</span>
                                        </div>
                                        <input type="text" class="required form-control" placeholder="Address"
                                            name="address" id="address" value="<?php echo $_POST['address']; ?>">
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
                                        <select class="required form-control" name="state_id" id="state_id">
                                            <option value="">Select State</option>
                                            <?php
                                            $i=1;
                                            $sql=$obj->query("select * from $tbl_location_states where 1=1 and status=1 order by name",$debug=-1);
                                            while($line=$obj->fetchNextObject($sql)){?>
                                            <option value="<?php echo $line->id ?>"
                                                <?php if($_POST['state_id']==$line->id){?> selected <?php } ?>>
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
                                            if($_POST['state_id']!=''){
                                                $citysql=$obj->query("select * from $tbl_location_cities where 1=1 and status=1 and state_id ='".$_POST['state_id']."' group by name order by name",$debug=-1);
                                                while($cityline=$obj->fetchNextObject($citysql)){?>
                                            <option value="<?php echo $cityline->id ?>"
                                                <?php if($_POST['city_id']==$cityline->id){?> selected <?php } ?>>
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
                            <div class="col-md-6"    style="display:none">
                                <div class="form-group">
                                    <div class="input-group">
                                        <div class="input-group-addon "> <span><i class="fa-solid fa-globe"
                                                    style="font-size:15px;"></i></span>
                                            <span>Current Occupation</span>
                                        </div>

                                        <select class="form-control" name="current_occupation"
                                            id="current_occupation">
                                            <option value="">Select Current Occupation</option>
                                            <option value="Study"
                                                <?=$_POST['current_occupation'] == 'Study' ? 'selected' : ''?>>Study
                                            </option>
                                            <option value="Employed"
                                                <?=$_POST['current_occupation'] == 'Employed' ? 'selected' : ''?>>
                                                Employed</option>
                                            <option value="Not Employed"
                                                <?=$_POST['current_occupation'] == 'Not Employed' ? 'selected' : ''?>>
                                                Not Employed</option>
                                            <option value="Business"
                                                <?=$_POST['current_occupation'] == 'Business' ? 'selected' : ''?>>
                                                Business</option>
                                            <option value="Profession"
                                                <?=$_POST['current_occupation'] == 'Profession' ? 'selected' : ''?>>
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

                                        <select class="required form-control select2" name="exam_type[]" multiple
                                            id="exam_type" onchange="chagne_exam_sub_type(this.value)">
                                            <?php
                                                $exam_types = [];
                                                if($_POST['exam_type'] != ''){
                                                $exam_types = $_POST['exam_type'];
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
                                        <div class="input-group-addon text-uppercase"><i
                                                class="fa-solid fa-location-crosshairs" style="font-size:15px;"></i>
                                        </div>
                                        <div class="input-group-addon  space-Alternate space-Alternate"> Exam Sub Type
                                        </div>
                                        <select class="form-control" name="exam_sub_type[]" multiple
                                            id="exam_sub_types">
                                            <option value="">Select Exam Sub Type</option>
                                            <?php
                                                $csql=$obj->query("select * from $tbl_exam_sub_type where 1=1 and status=1 order by displayorder asc",-1);
                                                while($cresult=$obj->fetchNextObject($csql)){
                                                    $exam_sub_types = [];
                                                    if($_POST['exam_sub_type'] != ''){
                                                        $exam_sub_types = $_POST['exam_sub_type'];
                                                    }
                                                    ?>
                                            <option value="<?php echo $cresult->id ?>"
                                                <?php if(in_array($cresult->id,$exam_sub_types)){?>selected<?php } ?>>
                                                <?php echo $cresult->name; ?></option>
                                            <?php } ?>
                                        </select>
                                    </div>
                                </div>
                            </div>
                        </div>



                        <div class="row " style="margin-top:10px;">

                        </div>

                        <div class="row form-group" style="padding: 0 15px">
                            <div>
                                <h6 style="background:#4b4b4d;padding:5px; color:white; border-radius:5px">
                                    Educational
                                    Details
                                    <!-- <a class="add_master_field_button button"
                                        style="cursor: pointer;color:white;float: right;">Add
                                        More</a> -->
                                </h6>

                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-3">
                                <div class="form-group">
                                    <P style="text-align: left; ;background:#4b4b4d; padding:5px; color:white; border-radius:5px">
                                        Last Qualification </P>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <div class="input-group" style="width:100%;">
                                        <select class="required form-control" name="matri_percentage"
                                            id="matri_percentage">
                                            <option value="">Select Last Qualification</option>
                                            <option value="10Th">10Th</option>
                                            <option value="12Th">12Th</option>
                                            <option value="Graduation">Graduation</option>
                                            <option value="Post Graduation">Post Graduation</option>
                                            <option value="Diploma">Diploma</option>
                                            
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <div class="input-group" style="width:100%;">
                                        <select class="required form-control" name="matri_finish_year"
                                            id="matri_finish_year">
                                            <option value="">Passed Year</option>
                                            <?php
                                            for($i=date('Y')-30; $i <=date('Y'); $i++){?>
                                            <option value="<?php echo $i; ?>"
                                                <?php if($_POST['matri_finish_year']==$i){?> selected <?php } ?>>
                                                <?php echo $i; ?></option>
                                            <?php }?>
                                        </select>
                                    </div>
                                </div>
                            </div>
                        </div>
                   

                        <div class="row form-group" style="padding: 0 15px;">
                            <div>
                                <h6
                                    style="background:#4b4b4d;padding:5px; color:white; border-radius:5px;margin-top:30px">
                                    General
                                    Information</h6>
                            </div>
                        </div>

                        <div class="row">
                            <div class="container1">
                                <div class="question">
                                    <p>Have you ever appeared for any competitive exam?</p>
                                    <label class="custom-radio">
                                        <input type="radio" class="" required name="competitive_exam" value="Yes"
                                            <?php if($_POST['competitive_exam']=='Yes'){?> checked <?php } ?>>
                                        <span class="radio-btn">Yes</span>
                                    </label>
                                    <label class="custom-radio">
                                        <input type="radio" class="" required name="competitive_exam" value="No"
                                            <?php if($_POST['competitive_exam']=='No'){?> checked <?php } ?>>
                                        <span class="radio-btn">No</span>
                                    </label>
                                </div>

                                <div class="question">
                                    <p>Have you taken any coaching classes in the past?</p>
                                    <label class="custom-radio">
                                        <input type="radio" class="" required name="coaching_classes" value="Yes"
                                            <?php if($_POST['coaching_classes']=='Yes'){?> checked <?php } ?>>
                                        <span class="radio-btn">Yes</span>
                                    </label>
                                    <label class="custom-radio">
                                        <input type="radio" class="" required name="coaching_classes" value="No"
                                            <?php if($_POST['coaching_classes']=='No'){?> checked <?php } ?>>
                                        <span class="radio-btn">No</span>
                                    </label>
                                </div>
                                <div class="question">
                                    <p>Time Preference</p>
                                    <label class="custom-radio">
                                        <?php
                                        $time_preference = [];
                                        if($_POST['time_preference'] != ''){
                                            $time_preference = $_POST['time_preference'];
                                        }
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




                </div>
                <div class="row">
                    <div class="add_stdnt_btn">
                        <button type="button" onclick="check_validation()" id="submitbtn" class="btn mr-10"
                            <?php if($_SESSION['visit_data']){ echo ''; }else{ echo 'disabled'; }?>>Submit</button>
                    </div>
                </div>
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