<?php 
ob_start(); 
session_start();
include('include/config.php');
include("include/functions.php");
validate_user();
$_SESSION['whr']='';
$whr = '';
$whr1 = '';

  if($_SESSION['level_id']==19 || $_SESSION['level_id']==4){
    $branchid = getField('branch_id',$tbl_admin,$_SESSION['sess_admin_id']);
    $whr .= " and a.branch_id in ($branchid)";
    $whr1 .= " and a.branch_id in ($branchid)";
  }

  if($_SESSION['level_id']==2){
    $whr .= " and c.user_id='{$_SESSION['sess_admin_id']}'";
    $whr1 .= " and c.user_id='{$_SESSION['sess_admin_id']}'";
  }
if($_REQUEST['branch_id']){
  $branchArr = $_REQUEST['branch_id'];
  if(is_array($branchArr)){
  $branch_id = implode(',',$branchArr);
}else{
      $branch_id = $_REQUEST['branch_id'];
  }
  $whr .= " and a.branch_id in ($branch_id)";
  $whr1 .= " and a.branch_id in ($branch_id)";
}
 if($_REQUEST['batch_id']){
    $whr .= " and c.batch_id='{$_REQUEST['batch_id']}'";
    $whr1 .= " and c.batch_id='{$_REQUEST['batch_id']}'";
 }
 if($_REQUEST['teacher_id']){
    $whr .= " and c.user_id='{$_REQUEST['teacher_id']}'";
    $whr1 .= " and c.user_id='{$_REQUEST['teacher_id']}'";
 }
 if($_REQUEST['status']){
    $whr .= " and c.status='{$_REQUEST['status']}'";
    $whr1 .= " and c.status='{$_REQUEST['status']}'";
 }
if($_REQUEST['filter_start_date'] && $_REQUEST['filter_end_date']){
  $filter_start_date = $_REQUEST['filter_start_date'];
  $filter_end_date = $_REQUEST['filter_end_date'];
  $whr .= " and c.date >= '$filter_start_date' and c.date <= '$filter_end_date'";
  $whr1 .= " and c.date >= '$filter_start_date' and c.date <= '$filter_end_date'";
}else{
    $startOfWeek = new DateTime();
    $startOfWeek->setISODate((int)$startOfWeek->format('o'), (int)$startOfWeek->format('W'), 1); // 1 = Monday
    
    $endOfWeek = clone $startOfWeek;
    $endOfWeek->modify('+6 days');
    $start_date = $startOfWeek->format('Y-m-d');
    $end_date = $endOfWeek->format('Y-m-d');
    $whr1 .= " and c.date >= '$start_date' and c.date <= '$end_date'";

}

$_SESSION['whr'] = $whr;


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
                        <h5 class="txt-dark">Class Report
                            <?php if($_REQUEST['status']){ echo "<span style='color:#2e0cdd;'>of ".$stauscontent."</span>"; } ?>
                        </h5>
                    </div>


                    <div class="breadcrumb-section col-lg-6 col-sm-8 col-md-8 col-xs-12">
                        <ol class="breadcrumb">
                            <li><a href="welcome.php">Dashboard</a></li>
                        </ol>
                    </div>
                </div>
                <form action="" method="post" id="form_submit">
                    <div class="row">
                        <?php
                        if($_SESSION['level_id'] == 1){
                        ?>
                        <div class="col-md-3">
                            <div class="form-group">
                                <select name="branch_id[]" id="branch_id" class="form-control select2" multiple=""
                                    onchange="submit()">
                                    <?php
                                                    if(!empty($_REQUEST['branch_id'])){
                                                    $branchArr = $_REQUEST['branch_id'];
                                                    if(is_array($branchArr)){
                                                        $branchArr = $branchArr;
                                                         }else{
                                                            $branchArr = array($branchArr);
                                                        }
                                                    }else{
                                                    $branchArr = array();
                                                    }                      
                                                    $b_con = '';
                                                    if($_SESSION['level_id']!=1){
                                                        $branch_id = getField('branch_id',$tbl_admin,$_SESSION['sess_admin_id']);
                                                        $b_con = " and id in ($branch_id)";
                                                    }
                                                    $branchSql = $obj->query("select * from $tbl_branch where status=1 $b_con");
                                                    while($branchResult = $obj->fetchNextObject($branchSql)){?>
                                    <option value="<?php echo $branchResult->id; ?>"
                                        <?php if(sizeof($branchArr)>0){ if(in_array($branchResult->id,$branchArr)){?>
                                        selected <?php }} ?>><?php echo $branchResult->name; ?></option>
                                    <?php }?>
                                </select>
                            </div>
                        </div>
                        <?php } ?>
                        <div class="col-md-3">
                            <select name="batch_id" id="batch_id" class="form-control" onchange="submit()">
                                <option value="">Select Batch</option>
                                <?php
                                                $wher = '';
                                                if($_SESSION['level_id'] == '4' || $_SESSION['level_id'] == '19'){
                                                    $branchid = getField('branch_id',$tbl_admin,$_SESSION['sess_admin_id']);
                                                    $wher .= " and FIND_IN_SET($branchid, a.branch_id)";
                                                }
                                                if($_SESSION['level_id'] == '2'){
                                                    $wher .= " and b.teacher_id='{$_SESSION['sess_admin_id']}'";
                                                }
                                                
                                                if($_REQUEST['branch_id']){
                                                    $branchid = implode(',', $branchArr);
                                                    $wher .= " and a.branch_id in ($branchid)";
                                                }
                                                $get = $obj->query("SELECT a.* FROM $tbl_batch as a inner join $tbl_batch_teacher as b on a.id=b.batch_id where b.status='Start Batch' $wher group by a.id");
                                                while($res = $obj->fetchNextObject($get)){
                                                    ?>
                                <option value="<?=$res->id?>" <?=$_REQUEST['batch_id'] == $res->id ? 'selected' : ''?>>
                                    <?=$res->batch_name?>
                                </option>
                                <?php } ?>
                            </select>
                        </div>
                            <?php
                        if($_SESSION['level_id'] == 1 || $_SESSION['level_id'] == 4 || $_SESSION['level_id'] == 19){
                        ?>
                        <div class="col-md-3">
                            <select name="teacher_id" id="teacher_id" class="form-control" onchange="submit()">
                                <option value="">Select Teacher</option>
                                <?php
                                                $wher = '';
                                                if($_SESSION['level_id'] != '1'){
                                                    $branchid = getField('branch_id',$tbl_admin,$_SESSION['sess_admin_id']);
                                                    $wher .= " and FIND_IN_SET($branchid, branch_id)";
                                                }
                                                if($_REQUEST['branch_id']){
                                                    $branchid = implode(',', $branchArr);
                                                    $wher .= " and FIND_IN_SET($branchid, branch_id)";
                                                }
                                                $get = $obj->query("select * from $tbl_admin where status=1 and level_id='2' $wher");
                                                while($res = $obj->fetchNextObject($get)){
                                                    ?>
                                <option value="<?=$res->id?>"
                                    <?=$_REQUEST['teacher_id'] == $res->id ? 'selected' : ''?>>
                                    <?=$res->name?>
                                </option>
                                <?php } ?>
                            </select>
                        </div>

                        <?php } ?>
                        <div class="col-md-3">
                            <select name="status" id="status" class="form-control" onchange="submit()">
                                <option value="">Select Status</option>
                                <option value="Class Taken" <?=$_REQUEST['status'] == "Class Taken" ? 'selected' : ''?>>
                                    Class Taken</option>
                                <option value="Not Scheduled"
                                    <?=$_REQUEST['status'] == "Not Scheduled" ? 'selected' : ''?>>Not Scheduled</option>
                                <option value="Leave" <?=$_REQUEST['status'] == "Leave" ? 'selected' : ''?>>Leave
                                </option>
                            </select>
                        </div>
                    </div>
                    <div class="row mt-20">
                        <div class="col-md-2">
                            <div class="form-group">
                                <input type="text" name="filter_start_date" id="filter_start_date" class="form-control"
                                    style="height: 36px;" value="<?php echo $_REQUEST['filter_start_date']; ?>"
                                    placeholder="Start Date" onfocus="(this.type='date')" onblur="(this.type='text')">
                            </div>
                        </div>

                        <div class="col-md-2">
                            <div class="form-group">
                                <input type="text" name="filter_end_date" id="filter_end_date" class="form-control"
                                    style="height: 36px;" value="<?php echo $_REQUEST['filter_end_date']; ?>"
                                    placeholder="End Date" onfocus="(this.type='date')" onblur="(this.type='text')">
                            </div>
                        </div>
                        <input type="submit" value="Submit" class="btn btn-primary">
                </form>

                <div class="row mt-30">
                    <?php
                if($_SESSION['level_id'] == 2 || $_REQUEST['branch_id']){
                    ?>
                    <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12">
                        <div class="panel panel-default card-view pa-0">
                            <div class="panel-wrapper collapse in">
                                <div class="panel-body pa-0">
                                    <div class="sm-data-box">
                                        <div class="container-fluid">
                                            <div class="row">
                                                <div class="col-xs-12 text-center pl-0 pr-0 data-wrap-left">
                                                    <a href="javascript:void(0)">
                                                        <span class="txt-dark block counter"><span>
                                                                <?php
                                                            $get = $obj->fetchNextObject($obj->query("SELECT sum(time_taken) as total_time_taken from $tbl_batch as a inner join $tbl_batch_teacher as b on a.id=b.batch_id inner join $tbl_class as c on c.batch_teacher_id=b.id where 1=1 $whr1"));
                                                            $totalMinutes = (int)$get->total_time_taken;
                                                            $hours = floor($totalMinutes / 60);
                                                            $minutes = $totalMinutes % 60;
                                                            echo "{$hours}h {$minutes}m";
                                                            ?>
                                                            </span></span>
                                                        <span class="weight-500 uppercase-font block font-13">Total Work
                                                            Load</span>
                                                    </a>
                                                </div>

                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <?php
                }
                ?>
                </div>
                <div class="row">
                    <div class="col-sm-12">
                        <div class="panel panel-default card-view">
                            <div class="panel-wrapper collapse in">
                                <div class="panel-body">
                                    <div class="table-wrap">
                                        <div class="table-responsive">
                                            <table id="ApplicationList" class="table table-hover display  pb-30">
                                                <div class="choose_prog" style="">
                                                </div>
                                                <thead>
                                                    <tr>
                                                        <th>ID</th>
                                                        <th>Branch Name</th>
                                                        <th>Batch Name</th>
                                                        <th>Course</th>
                                                        <th>Teacher</th>
                                                        <th>Subject</th>
                                                        <th>Status</th>
                                                        <th>Date</th>
                                                        <th>Timing</th>
                                                        <th>Topic</th>
                                                        <th>Sub Topic</th>
                                                        <th>Time Taken</th>
                                                        <th>Remark</th>
                                                        <th>Action</th>
                                                    </tr>
                                                </thead>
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
       <div class="modal" id="get_edit" tabindex="-1" role="dialog">
        <div class="modal-dialog modal-xl" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Add Class </h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <form action="controller.php" method="post" id="get_teacher_class_data">

                    </form>
                </div>
            </div>
        </div>
    </div>
    <?php include("footer.php"); ?>
    <script src="js/select2.full.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.2.2/js/dataTables.buttons.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.2.2/js/buttons.html5.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.2.2/js/buttons.print.min.js"></script>

    <script type="text/javascript">
    $(".select2").select2({
        placeholder: "All Branches",
        allowClear: true
    });

    var dataTable = $('#ApplicationList').DataTable({
        "processing": true,
        "serverSide": true,
        "stateSave": false,
        "lengthMenu": [
            [50, 100, 500, 1000, 1500],
            [50, 100, 500, 1000, 1500]
        ],
        "pageLength": 50,
        "aoColumnDefs": [{
                "bSortable": false,
                "aTargets": [0, 1, 2, 3, 4, 5, 6]
            },
            {
                "bSearchable": false,
                "aTargets": [0, 1, 2, 3, 4, 5, 6]
            }
        ],
        "ajax": {
            url: "manage-class-ajax.php",
            type: "post",
            error: function() {
                $(".product-grid-error").html("");
                $("#product-grid").append(
                    '<tbody class="product-grid-error"><tr><th colspan="3">No data found in the server</th></tr></tbody>'
                );
                $("#product-grid_processing").css("display", "none");
            }
        },
        "fnRowCallback": function(nRow, aData, iDisplayIndex, iDisplayIndexFull) {
                if (aData[6] == "Class Taken") {
                $('td', nRow).css({
                    'background-color': 'green',
                    'color': 'white'
                });;
            } else if (aData[6] == "Leave") {
                $('td', nRow).css({
                    'background-color': 'red',
                    'color': 'white'
                });
            } else {
                $('td', nRow).css('background-color', '');
            }


        }
        <?php
        if($_SESSION['level_id'] == 1){
        ?>,
        "dom": '<"top"lfB>rt<"bottom"ip><"clear">',
        "buttons": [{
            extend: 'csvHtml5',
            text: 'Download CSV',
            title: 'Lead List',
            exportOptions: {
                columns: ':not(:last-child)' // Exclude last three columns
            }
        }]
        <?php } ?>
    })
    </script>
    <script>
    function submit() {
        $("#form_submit").submit();
    }
    </script>
    <script>
        function get_edit(id){
            $.ajax({
                method: "POST",
                url: "controller.php",
                data: {get_teacher_class_data:id},
                success: function(data){
                    $("#get_edit").modal('show');
                    $("#get_teacher_class_data").html(data);
                }
            })
        }
    </script>
</body>

</html>