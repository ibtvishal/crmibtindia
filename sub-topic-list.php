<?php 
ob_start(); 
session_start();
include('include/config.php');
include("include/functions.php");
validate_admin();
$_SESSION['reload']="1";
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
    left: -4px;
    margin-top: -8px;
    position: absolute;
    top: -4px;
    transition: all 0.3s ease-in-out;
    width: 24px;
}

.material-switch>input[type="checkbox"]:checked+label::before {
    background: inherit;
    opacity: 0.5;
}

.material-switch>input[type="checkbox"]:checked+label::after {
    background: inherit;
    left: 20px;
}
</style>

<body>
    <!--Preloader-->
    <div class="preloader-it">
        <div class="la-anim-1"></div>
    </div>
    <!--/Preloader-->
    <div class="wrapper theme-1-active pimary-color-green">
        <?php include("menu.php"); ?>

        <!-- Main Content -->
        <div class="page-wrapper">
            <div class="container-fluid">
                <!-- Title -->
                <div class="row heading-bg">
                    <div class="col-lg-3 col-md-3 col-sm-3 col-xs-12">
                        <h5 class="txt-dark">Manage Sub Topic</h5>
                    </div>
                    <div class="col-lg-5 col-md-5 col-sm-5 col-xs-12 text-center">
                        <h5 style="color:#2a911d;"><?php echo $_SESSION['sess_msg']; $_SESSION['sess_msg']='';  ?></h5>
                        <h5 style="color:red;">
                            <?php echo $_SESSION['sess_msg_error']; $_SESSION['sess_msg_error']='';  ?></h5>
                    </div>
                    <!-- Breadcrumb -->

                    <div class="breadcrumb-section col-lg-4 col-sm-8 col-md-8 col-xs-12">
                        <ol class="breadcrumb">
                            <li><a href="welcome.php">Dashboard</a></li>
                            <li class="active"><span><a href="javascript:void();" onclick="ShowModal();">Add
                                        Sub Topic</a></span></li>

                        </ol>
                    </div>
                    <!-- /Breadcrumb -->
                </div>
                <!-- /Title -->

                <!-- Row -->
                <div class="row">
                    <div class="col-sm-12">
                        <div class="panel panel-default card-view">

                            <form name="frm" method="post" action="state-del.php" enctype="multipart/form-data">
                                <div class="panel-wrapper collapse in">
                                    <div class="panel-body">
                                        <div class="table-wrap">
                                            <div class="table-responsive">
                                                <table id="datable_1" class="table table-hover display  pb-30">
                                                    <thead>
                                                        <tr>
                                                            <th>Id</th>
                                                            <th>Subject Name</th>
                                                            <th>Topic Name</th>
                                                            <th>Sub Topic Name</th>
                                                            <th>Time Duration</th>
                                                            <th>Status</th>
                                                            <th>Action</th>

                                                        </tr>
                                                    </thead>
                                                    <tfoot>
                                                        <tr>
                                                            <th>Id</th>
                                                            <th>Subject Name</th>
                                                            <th>topic Name</th>
                                                            <th>Sub Topic Name</th>
                                                            <th>Time Duration</th>
                                                            <th>Status</th>
                                                            <th>Action</th>

                                                        </tr>
                                                    </tfoot>
                                                    <tbody>
                                                        <?php
													$i=1;
													$sql=$obj->query("select * from $tbl_sub_topic where 1=1",$debug=-1);
													while($line=$obj->fetchNextObject($sql)){?>
                                                        <tr>
                                                            <td><?php echo $line->id ?></td>
                                                            <td><?php echo getField('name',$tbl_subject, $line->subject_id) ?>
                                                            </td>
                                                            <td><?php echo getField('name',$tbl_topic, $line->topic_id) ?>
                                                            </td>
                                                            <td><?php echo $line->name ?></td>
                                                            <td><?php echo $line->time_duration ?> Minutes</td>
                                                            <td>
                                                                <div class="material-switch">
                                                                    <input id="someSwitchOptionPrimary<?php echo $i; ?>"
                                                                        type="checkbox" class="chkstatus"
                                                                        value="<?php echo $line->id;?>"
                                                                        <?php echo ($line->status=="1")?'checked':'' ?>
                                                                        data-one="<?php echo $tbl_sub_topic?>" />
                                                                    <label
                                                                        for="someSwitchOptionPrimary<?php echo $i; ?>"
                                                                        class="label-primary"></label>
                                                                </div>
                                                            </td>


                                                            <td>
                                                                <a href="javascript:void(0);"
                                                                    onclick="getModalData(<?php echo $line->id ?>)"><i
                                                                        class="fa fa-edit"
                                                                        style="margin-right: 6px;font-size: 16px;"></i>
                                                                </a>

                                                                <!-- 	<a href="state-del.php?id=<?php echo $line->id ?>" value="Delete" type="submit" class="delete_button" onclick="return confirm('Are you sure you want to delete record(s)')" style=" background: transparent;
															border: none;"><i class="fa fa-trash"  style="margin-right: 6px;font-size: 16px;" ></i> </a>  -->
                                                        </tr>
                                                        <?php ++$i;} ?>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
                <!-- /Row -->

                <!-- Modal Add -->
                <div class="modal fade" id="subjectpleModal" tabindex="-1" role="dialog"
                    aria-labelledby="subjectpleModalLabel" aria-hidden="true">
                    <div class="modal-dialog" role="document">
                        <div class="modal-content">
                            <form method="post" id="addsubject" name="addsubject">
                                <input type="hidden" name="id" id="id" value="">
                                <div class="modal-header">
                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span
                                            aria-hidden="true">×</span></button>
                                    <h5 class="modal-title" id="subjectpleModalLabel1">Add Sub Topic</h5>
                                </div>

                                <div class="modal-body">
                                    <div class="form-group">
                                        <label for="recipient-name" class="control-label mb-10">Subject:</label>
                                        <select name="subject_id" id="subject_id" class="form-control"
                                            onchange="change_topic(this.value)">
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
                                    <div class="form-group">
                                        <label for="recipient-name" class="control-label mb-10">Topic:</label>
                                        <select name="topic_id" id="topic_id" class="form-control">
                                            <option value="">Select Topic</option>
                                            <?php
                                                $get = $obj->query("select * from $tbl_topic where status=1");
                                                while($res = $obj->fetchNextObject($get)){
                                                    ?>
                                            <option value="<?=$res->id?>">
                                                <?=$res->name?>
                                            </option>
                                            <?php } ?>
                                        </select>
                                    </div>

                                    <span id="err_subject_id" style="color:red;"></span>
                                    <div class="form-group">
                                        <label for="recipient-name" class="control-label mb-10">Sub topic Name:</label>
                                        <input type="text" class="form-control" id="name" name="name">
                                    </div>

                                    <span id="err_name" style="color:red;"></span>
                                    <div class="form-group">
                                        <label for="recipient-name" class="control-label mb-10">Time Duration:</label>
                                        <select name="time_duration" id="time_duration" class="form-control">
                                            <option value="">Select Time Duration</option>
                                            <option value="30">30 Minutes</option>
                                            <option value="45">45 Minutes</option>
                                            <option value="60">60 Minutes</option>
                                            <option value="75">75 Minutes</option>
                                            <option value="60">90 Minutes</option>
                                        </select>
                                    </div>

                                    <span id="err_time_duration" style="color:red;"></span>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                                    <button type="button" id="btnSubmit" class="btn btn-primary">Submit</button>
                                </div>
                            </form>
                        </div>

                    </div>
                </div>



                <!-- Footer -->
                <footer class="footer container-fluid pl-30 pr-30">
                    <div class="row">
                        <div class="col-sm-12">
                            <p>2023 &copy; Powered by IBT India Pvt Ltd</p>
                        </div>
                    </div>
                </footer>
                <!-- /Footer -->

            </div>
        </div>
        <!-- /Main Content -->

    </div>
    <!-- /#wrapper -->

    <?php include("footer.php"); ?>


    <script>
    function ShowModal() {
        $("#subjectpleModalLabel1").html("Add Sub Topic");
        $("#subject_id").val("");
        $("#name").val("");
        $("#topic_id").val("");
        $("#time_duration").val("");
        $("#id").val("");
        $("#subjectpleModal").modal('show');
        $("#err_subject_name").hide();
    }

    function getModalData(id) {
        $("#subjectpleModalLabel1").html("Update Sub Topic");
        $.ajax({
            type: "GET",
            url: 'ajax/getModalData.php',
            data: {
                id: id,
                type: 'getSubTopic'
            }, //set data
            beforeSend: function() {},
            success: function(response) {
                response = response.split('##');
                $("#id").val(response[0]);
                $("#subject_id").val(response[1]);
                $("#name").val(response[2]);
                $("#time_duration").val(response[3]);
                $("#topic_id").val(response[4]);
                $("#subjectpleModal").modal('show');
            }
        });

    }

    $("#btnSubmit").on("click", function() {
        var id = $("#id").val();
        subject_id = $("#subject_id").val();
        name = $("#name").val();
        time_duration = $("#time_duration").val();
        topic_id = $("#topic_id").val();

        if (subject_id == '') {
            $("#err_subject_id").show().html("This field is required.");
            return;
        }
        if (topic_id == '') {
            $("#err_topic_id").show().html("This field is required.");
            return;
        }
        if (name == '') {
            $("#err_name").show().html("This field is required.");
            return;
        }
        if (time_duration == '') {
            $("#err_time_duration").show().html("This field is required.");
            return;
        }
        if (id == '') {
            action = 'addSubTopic';
        } else {
            action = 'updateSubTopic';
        }
        $.ajax({
            type: "POST",
            url: 'ajax/submitData.php',
            data: {
                'id': id,
                'subject_id': subject_id,
                'topic_id': topic_id,
                'name': name,
                'time_duration': time_duration,
                'action': action
            },
            success: function(response) {
                //console.log(response); return;
                if (response == 1) {
                    $("#subjectpleModal").modal('hide');
                    location.reload(true);
                }
            },
        });
    });
    $("#country_id").change(function() {
        $("#err_country_id").hide();
    })
    $("#subject_name").keypress(function() {
        $("#err_subject_name").hide();
    })
    </script>
    <script>
    function chagnedisplayOrder(id, ival) {
        $.ajax({
            type: "GET",
            url: 'ajax/getModalData.php',
            data: {
                id: id,
                ival: ival,
                type: 'changefeeDisplayOrder'
            }, //set data
            beforeSend: function() {},
            success: function(response) {
                $("#sess_msg").html("Order successfully updated.");
                setTimeout(function() {
                    $("#sess_msg").hide();
                }, 1000);
            }
        });

    }
    </script>
    <script>
    function change_topic(id) {
        $.ajax({
            type: "GET",
            url: 'ajax/getModalData.php',
            data: {
                change_topic_id: id,
            },
            success: function(data) {
                $("#topic_id").html(data);
            }
        });

    }
    </script>
    <script src="js/change-status.js"></script>
</body>

</html>