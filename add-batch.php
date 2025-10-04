<?php 
include('include/config.php');
include("include/functions.php");
validate_user();
$id = '';
if(isset($_GET['id'])){
    $id = base64_decode(base64_decode(base64_decode($_GET['id'])));
    $result = $obj->fetchNextObject($obj->query("SELECT * FROM $tbl_batch where id='$id'"));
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
                        Add Batch
                        <?php }else{?>
                        Edit Batch
                        <?php }?>
                    </h4>
                    <form method="post" action="controller.php" enctype="multipart/form-data">
                        <input type="hidden" name="userDetails" id="userDetails" value="yes">
                        <input type="hidden" name="seen_status" id="seen_status"
                            value="<?=isset($_GET['lead_appointment']) ? 1 : 0?>">
                        <input type="hidden" name="id" id="id" value="<?php echo $id ?>">
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <div class="input-group">
                                        <div class="input-group-addon "><span><i class="fa-solid fa-user"
                                                    style="font-size:15px;"></i></span> &nbsp; <span>Batch Name
                                                &nbsp;&nbsp;&nbsp; </span></div>
                                        <input type="text" class="required form-control" placeholder="Batch Name"
                                            name="batch_name" id="batch_name"
                                            value="<?php echo $result->batch_name; ?>">
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <div class="input-group">
                                        <div class="input-group-addon "><span><i class="fa-solid fa-user"
                                                    style="font-size:15px;"></i></span> &nbsp; <span>Time From
                                                &nbsp;&nbsp;&nbsp; </span></div>
                                        <input type="time" class="required form-control" placeholder="Time From"
                                            name="time_from" id="time_from" value="<?php echo $result->time_from; ?>">
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <div class="input-group">
                                        <div class="input-group-addon "><span><i class="fa-solid fa-user"
                                                    style="font-size:15px;"></i></span> &nbsp; <span>Time To
                                                &nbsp;&nbsp;&nbsp; </span></div>
                                        <input type="time" class="required form-control" placeholder="Time To"
                                            name="time_to" id="time_to" value="<?php echo $result->time_to; ?>">
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <div class="input-group">
                                        <div class="input-group-addon "><span><i class="fa-solid fa-user"
                                                    style="font-size:15px;"></i></span> &nbsp; <span>Course
                                                &nbsp;&nbsp;&nbsp; </span></div>
                                        <select name="course_id" id="course_id" class="form-control">
                                            <option value="">Select Course</option>
                                            <?php
                                                $get = $obj->query("select * from $tbl_exam_type where status=1");
                                                while($res = $obj->fetchNextObject($get)){
                                                    ?>
                                            <option value="<?=$res->id?>"
                                                <?=$result->course_id == $res->id ? 'selected' : ''?>><?=$res->name?>
                                            </option>
                                            <?php } ?>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <div class="input-group">
                                        <div class="input-group-addon "><span><i class="fa-solid fa-user"
                                                    style="font-size:15px;"></i></span> &nbsp; <span>Start Date
                                                &nbsp;&nbsp;&nbsp; </span></div>
                                        <input type="date" class="required form-control" placeholder="Start Date"
                                            name="start_date" id="start_date"
                                            value="<?php echo $result->start_date; ?>">
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <div class="input-group">
                                        <div class="input-group-addon "><span><i class="fa-solid fa-user"
                                                    style="font-size:15px;"></i></span> &nbsp; <span>End Date
                                                &nbsp;&nbsp;&nbsp; </span></div>
                                        <input type="date" class="required form-control" placeholder="End Date"
                                            name="end_date" id="end_date" value="<?php echo $result->end_date; ?>">
                                    </div>
                                </div>
                            </div>
                        </div>
                        <h6 class="text-center-in-mobile-tab"
                            style="background:#4b4b4d;padding:5px; color:white; border-radius:5px;">
                            Subject
                            <?php
                            if(!isset($_GET['id'])){
                            ?>
                            <a class="add_master_field_button button" style="cursor: pointer;color:white;float:right">
                                Add More</a>
                                <?php } ?>
                        </h6>
                        <div id="masterDetails_add" style="position:relative; margin-top:10px">
                            <?php
                            $gets = $obj->query("SELECT * FROM $tbl_batch_teacher where batch_id='$id'");
                            if($obj->numRows($gets) > 0){
                                while($ress = $obj->fetchNextObject($gets)){
                                ?>
                                <input type="hidden" name="batch_id[]" id="batch_id" class="form-control" value="<?=$ress->id?>" required>
                            <div class="row">
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <div class="input-group">
                                            <div class="input-group-addon "><span><i
                                                        class="fa-solid fa-user" style="font-size:15px;"></i></span>
                                                &nbsp; <span>Subject
                                                    &nbsp;&nbsp;&nbsp; </span></div>
                                            <select name="subject_id[]" id="subject_id" class="form-control" required>
                                                <option value="">Select Subject</option>
                                                <?php
                                                $get = $obj->query("select * from $tbl_subject where status=1");
                                                while($res = $obj->fetchNextObject($get)){
                                                    ?>
                                                <option value="<?=$res->id?>" <?=$ress->subject_id == $res->id ? 'selected' : ''?>><?=$res->name?></option>
                                                <?php } ?>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <div class="input-group">
                                            <div class="input-group-addon "><span><i
                                                        class="fa-solid fa-user" style="font-size:15px;"></i></span>
                                                &nbsp; <span>Teacher
                                                    &nbsp;&nbsp;&nbsp; </span></div>
                                            <select name="teacher_id[]" id="teacher_id" class="form-control" required>
                                                <option value="">Select Teacher</option>
                                                <?php
                                                $wher = '';
                                                if($_SESSION['level_id'] != '1'){
                                                    $branchid = getField('branch_id',$tbl_admin,$_SESSION['sess_admin_id']);
                                                    $wher = " and FIND_IN_SET($branchid, branch_id)";
                                                }
                                                $get = $obj->query("select * from $tbl_admin where status=1 and level_id='2'");
                                                while($res = $obj->fetchNextObject($get)){
                                                    ?>
                                                <option value="<?=$res->id?>" <?=$ress->teacher_id == $res->id ? 'selected' : ''?>><?=$res->name?></option>
                                                <?php } ?>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <div class="input-group">
                                            <div class="input-group-addon "><span><i
                                                        class="fa-solid fa-user" style="font-size:15px;"></i></span>
                                                &nbsp; <span>Status
                                                    &nbsp;&nbsp;&nbsp; </span></div>
                                            <select name="status[]" id="status" class="form-control" required>
                                                <option value="Start Batch" <?=$ress->status == "Start Batch" ? 'selected' : ''?>>Start Batch</option>
                                                <option value="End Batch" <?=$ress->status == "End Batch" ? 'selected' : ''?>>End Batch</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <?php
                                }
                            }else{
                            ?>
                            <div class="row">
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <div class="input-group">
                                            <div class="input-group-addon "><span><i
                                                        class="fa-solid fa-user" style="font-size:15px;"></i></span>
                                                &nbsp; <span>Subject
                                                    &nbsp;&nbsp;&nbsp; </span></div>
                                            <select name="subject_id[]" id="subject_id" class="form-control" required>
                                                <option value="">Select Subject</option>
                                                <?php
                                                $get = $obj->query("select * from $tbl_subject where status=1");
                                                while($res = $obj->fetchNextObject($get)){
                                                    ?>
                                                <option value="<?=$res->id?>">
                                                    <?=$res->name?>
                                                </option>
                                                <?php } ?>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <div class="input-group">
                                            <div class="input-group-addon "><span><i
                                                        class="fa-solid fa-user" style="font-size:15px;"></i></span>
                                                &nbsp; <span>Teacher
                                                    &nbsp;&nbsp;&nbsp; </span></div>
                                            <select name="teacher_id[]" id="teacher_id" class="form-control" required>
                                                <option value="">Select Teacher</option>
                                                <?php
                                                $wher = '';
                                                 if($_SESSION['level_id'] != '1'){
                                                    $branchid = getField('branch_id',$tbl_admin,$_SESSION['sess_admin_id']);
                                                    $wher = " and FIND_IN_SET($branchid, branch_id)";
                                                }
                                                $get = $obj->query("select * from $tbl_admin where status=1 and level_id='2' $wher");
                                                while($res = $obj->fetchNextObject($get)){
                                                    ?>
                                                <option value="<?=$res->id?>">
                                                    <?=$res->name?>
                                                </option>
                                                <?php } ?>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <div class="input-group">
                                            <div class="input-group-addon "><span><i
                                                        class="fa-solid fa-user" style="font-size:15px;"></i></span>
                                                &nbsp; <span>Status
                                                    &nbsp;&nbsp;&nbsp; </span></div>
                                            <select name="status[]" id="status" class="form-control" required>
                                                <option value="Start Batch">Start Batch</option>
                                                <option value="End Batch">End Batch</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <?php } ?>
                        </div>

                        <div class="add_stdnt_btn">

                            <button type="submit" id="submitbtn" name="btn_add_batch" class="btn mr-10">Submit</button>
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
            <script src="js/select2.full.min.js"></script>
            <script>
            var addButtonn = $('.add_master_field_button');
            var wrapperr = $('#masterDetails_add');
            maxField = 10;
            $(addButtonn).click(function() {
                $(wrapperr).append(`
                  <div class="row">
                               <div class="col-md-4">
                                    <div class="form-group">
                                        <div class="input-group">
                                            <div class="input-group-addon "><span><i
                                                        class="fa-solid fa-user" style="font-size:15px;"></i></span>
                                                &nbsp; <span>Subject
                                                    &nbsp;&nbsp;&nbsp; </span></div>
                                            <select name="subject_id[]" id="subject_id" class="form-control" required>
                                                <option value="">Select Subject</option>
                                                <?php
                                                $get = $obj->query("select * from $tbl_subject where status=1");
                                                while($res = $obj->fetchNextObject($get)){
                                                    ?>
                                                <option value="<?=$res->id?>">
                                                    <?=$res->name?>
                                                </option>
                                                <?php } ?>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <div class="input-group">
                                            <div class="input-group-addon "><span><i
                                                        class="fa-solid fa-user" style="font-size:15px;"></i></span>
                                                &nbsp; <span>Teacher
                                                    &nbsp;&nbsp;&nbsp; </span></div>
                                            <select name="teacher_id[]" id="teacher_id" class="form-control" required>
                                                <option value="">Select Teacher</option>
                                               <?php
                                                $wher = '';
                                                 if($_SESSION['level_id'] != '1'){
                                                    $branchid = getField('branch_id',$tbl_admin,$_SESSION['sess_admin_id']);
                                                    $wher = " and FIND_IN_SET($branchid, branch_id)";
                                                }
                                                $get = $obj->query("select * from $tbl_admin where status=1 and level_id='2' $wher");
                                                while($res = $obj->fetchNextObject($get)){
                                                    ?>
                                                     <option value="<?=$res->id?>">
                                                    <?=$res->name?>
                                                </option>
                                                <?php } ?>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                                 <div class="col-md-4">
                                    <div class="form-group">
                                        <div class="input-group">
                                            <div class="input-group-addon "><span><i
                                                        class="fa-solid fa-user" style="font-size:15px;"></i></span>
                                                &nbsp; <span>Status
                                                    &nbsp;&nbsp;&nbsp; </span></div>
                                            <select name="status[]" id="status" class="form-control" required>
                                                <option value="Start Batch">Start Batch</option>
                                                <option value="End Batch">End Batch</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                              <a href="#" class="remove_field removemastercls delete_btn">X</a>
                            </div>`);
            });


            $(wrapperr).on('click', '.remove_field', function(e) {
                e.preventDefault();
                $(this).closest('.row').remove();
            });
            </script>

</body>

</html>