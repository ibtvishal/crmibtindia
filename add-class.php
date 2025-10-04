<?php 
ob_start(); 
session_start();
include('include/config.php');
include("include/functions.php");
validate_user();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <?php include('head.php'); ?>
</head>
<style type="text/css">
.material-switch>input[type="checkbox"] {
    display: none;
}

.material-switch>label {
    cursor: pointer;
    height: 0px;
    position: relative;
    width: 40px;
}

.material-switch>label::before {
    background: rgb(0, 0, 0);
    box-shadow: inset 0px 0px 10px rgba(0, 0, 0, 0.5);
    border-radius: 8px;
    content: '';
    height: 16px;
    margin-top: -8px;
    position: absolute;
    opacity: 0.3;
    transition: all 0.4s ease-in-out;
    width: 40px;
}

.material-switch>label::after {
    background: rgb(255, 255, 255);
    border-radius: 16px;
    box-shadow: 0px 0px 5px rgba(0, 0, 0, 0.3);
    content: '';
    height: 24px;
    right: 0;
    margin-top: -8px;
    position: absolute;
    top: 0px;
    transition: all 0.3s ease-in-out;
    width: 24px;
}

.material-switch>input[type="checkbox"]:checked+label::before {
    background: inherit;
    opacity: 0.5;
    left: 0;
}

.material-switch>input[type="checkbox"]:checked+label::after {
    background: inherit;
    left: 20px;
}

.dataTables_filter {
    margin-top: -17px !important
}

.dt-buttons {
    float: none !important
}

.buttons-csv {
    float: right !important
}

input::-webkit-outer-spin-button,
input::-webkit-inner-spin-button {
    -webkit-appearance: none;
}
</style>

<body>
    <div class="preloader-it">
        <div class="la-anim-1"></div>
    </div>
    <div class="wrapper theme-1-active pimary-color-green">
        <?php include("menu.php"); ?>
        <div class="page-wrapper">
            <div class="container-fluid">
                <h5 style="color:#2a911d; text-align: center;">
                    <?php echo $_SESSION['sess_msg']; $_SESSION['sess_msg']='';  ?></h5>
                <h5 style="color:red;"><?php echo $_SESSION['sess_msg_error']; $_SESSION['sess_msg_error']='';  ?></h5>
                <div class="row heading-bg">
                    <div class="col-lg-6 col-md-4 col-sm-4 col-xs-12">
                        <h5 class="txt-dark">View Batch
                            <?php if($_REQUEST['status']){ echo "<span style='color:#2e0cdd;'>of ".$stauscontent."</span>"; } ?>
                        </h5>
                    </div>


                    <div class="breadcrumb-section col-lg-6 col-sm-8 col-md-8 col-xs-12">
                        <ol class="breadcrumb">
                            <li><a href="welcome.php">Dashboard</a></li>
                        </ol>
                    </div>
                </div>
                <div id="get_counter_data"></div>
                <div class="row">
                    <div class="col-sm-12">
                        <div class="panel panel-default card-view">
                            <div class="panel-wrapper collapse in">
                                <div class="panel-body">
                                    <div class="table-wrap">
                                        <div class="table-responsive">
                                            <table id="datable_3" class="table table-hover display pb-30">
                                                <thead>
                                                    <tr>
                                                        <th>Batch Name</th>
                                                        <th>Batch Duration</th>
                                                        <th>Subject</th>
                                                        <th>Timing</th>
                                                        <th>Action</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <?php
                                                    $get = $obj->query("SELECT a.*,b.id as teacher_batch_id,b.subject_id FROM $tbl_batch as a inner join $tbl_batch_teacher as b on a.id=b.batch_id where b.status='Start Batch' and b.teacher_id='{$_SESSION['sess_admin_id']}' ORDER BY TIME(a.time_from) ASC");
                                                    while($res = $obj->fetchNextObject($get)){
                                                        $class = $obj->query("SELECT * FROM $tbl_class where batch_id='{$res->id}' and date='".date("Y-m-d")."' and batch_teacher_id='{$res->teacher_batch_id}'");
                                                        $count_red = $obj->numRows($class);
                                                        $res_class = $obj->fetchNextObject($class);
                                                        ?>
                                                    <tr
                                                        style="<?=$res_class->status == 'Class Taken' ? 'background:green;color:white' : ''?> <?=$res_class->status == 'Not Scheduled' ? 'background:red;color:white' : ''?>">
                                                        <td><?=$res->batch_name?></td>
                                                        <td><?=date("d M, Y", strtotime($res->start_date))?> -
                                                            <?=date("d M, Y", strtotime($res->end_date))?></td>
                                                        <td><?=getField('name',$tbl_subject, $res->subject_id)?></td>
                                                        <td><?=date("h:i A", strtotime($res->time_from))?> - <?=date("h:i A", strtotime($res->time_to))?></td>
                                                        <td>
                                                            <?php
                                                                if($count_red == 0){
                                                                ?>
                                                            <a href="javascript:void()" class="btn btn-primary"
                                                                onclick="add_class(<?=$res->id?>, <?=$res->teacher_batch_id?>)">Add
                                                                Class</a>
                                                            <?php }else{
                                                                echo  $res_class->status;
                                                            } ?>
                                                        </td>
                                                    </tr>
                                                    <?php
                                                    }
                                                    ?>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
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
    </div>
    <div class="modal" id="add_class" tabindex="-1" role="dialog">
        <div class="modal-dialog modal-xl" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Add Class </h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <form action="controller.php" method="post">
                        <input type="hidden" name="batch_id" id="batch_id">
                        <input type="hidden" name="batch_teacher_id" id="batch_teacher_id">
                        <div class="form-group">
                            <label for="date" class="control-label mb-10">Date:</label>
                            <input type="date" value="<?=date("Y-m-d")?>" readonly class="form-control" name="date"
                                id="date" required>
                        </div>
                        <div class="form-group">
                            <label for="time_from" class="control-label mb-10">Time From:</label>
                            <input type="time" class="form-control" name="time_from" id="time_from" min="07:00"
                                max="19:00" required>
                        </div>
                        <div class="form-group">
                            <label for="time_to" class="control-label mb-10">Time To:</label>
                            <input type="time" class="form-control" name="time_to" id="time_to" min="07:00" max="21:00"
                                required>
                        </div>
                        <div class="form-group">
                            <label for="recipient-name" class="control-label mb-10">Topic:</label>
                            <select name="topic[]" id="topic" class="form-control" style="width:100%" multiple required
                                onchange="change_sub_topic(this)">
                                <option value="">Select Topic</option>
                                <?php
                                    $get = $obj->query("select * from $tbl_topic where status=1");
                                    while($res = $obj->fetchNextObject($get)){
                                ?>
                                <option value="<?=$res->id?>"><?=$res->name?></option>
                                <?php } ?>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="recipient-name" class="control-label mb-10">Sub Topic:</label>
                            <select name="sub_topic[]" id="sub_topic" class="form-control" style="width:100%" multiple required>
                                
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="recipient-name" class="control-label mb-10">Time Taken:</label>
                            <select name="time_taken" id="time_taken" class="form-control" required>
                                <option value="">Select Time Taken</option>
                                <option value="0">Merge</option>
                                <option value="30">30 Minutes</option>
                                <option value="45">45 Minutes</option>
                                <option value="60">60 Minutes</option>
                                <option value="75">75 Minutes</option>
                                <option value="90">90 Minutes</option>
                                <option value="105">105 Minutes</option>
                                <option value="120">120 Minutes</option>
                                <option value="135">135 Minutes</option>
                                <option value="150">150 Minutes</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="remark" class="control-label mb-10">Remark:</label>
                            <input type="text" class="form-control" name="remark" id="remark" required>
                        </div>

                        <button type="submit" name="yes_class_btn_submit" class="btn btn-success mt-20">Submit</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <?php include("footer.php"); ?>
    <script src="js/select2.full.min.js"></script>
    <script>
    $("#topic").select2({
        placeholder: "Select Topic",
        allowClear: false,
        // maximumSelectionLength: 1
    });
    $("#sub_topic").select2({
        placeholder: "Select Sub Topic",
        allowClear: false,
        // maximumSelectionLength: 1
    });
    </script>
    <script>
    function add_class(batch_id, batch_teacher_id) {
        Swal.fire({
            title: "Are you sure?",
            text: "Do You have class?",
            icon: "warning",
            showCancelButton: true,
            confirmButtonColor: "#3085d6",
            cancelButtonColor: "#d33",
            cancelButtonText: "No",
            confirmButtonText: "Yes"
        }).then((result) => {
            if (result.isConfirmed) {
                $("#add_class").modal('show');
                $("#batch_id").val(batch_id);
                $("#batch_teacher_id").val(batch_teacher_id);
                $.ajax({
                    method: "POST",
                    url: "controller.php",
                    data: {
                        select_topic_according_to_subject: batch_teacher_id,
                    },
                    success: function(data) {
                        $("#topic").html(data);
                    }
                })
            } else {
                $.ajax({
                    method: "POST",
                    url: "controller.php",
                    data: {
                        change_class_status_to_no: batch_id,
                        batch_teacher_id: batch_teacher_id
                    },
                    success: function(data) {
                        location.reload();
                    }
                })
            }
        });
    }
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
</body>

</html>