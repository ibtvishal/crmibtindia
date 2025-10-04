<?php 
ob_start(); 
session_start();
include('include/config.php');
include("include/functions.php");
validate_user();
$whr = '';

  if($_SESSION['level_id']==19 || $_SESSION['level_id']==4 || $_SESSION['level_id']==2){
    $branchid = getField('branch_id',$tbl_admin,$_SESSION['sess_admin_id']);
    $whr .= " and a.branch_id in ($branchid)";
  }

if($_REQUEST['branch_id']){
  $branchArr = $_REQUEST['branch_id'];
  if(is_array($branchArr)){
  $branch_id = implode(',',$branchArr);
}else{
      $branch_id = $_REQUEST['branch_id'];
  }
  $whr .= " and a.branch_id in ($branch_id)";
}
 if($_REQUEST['batch_id']){
    $whr .= " and c.batch_id='{$_REQUEST['batch_id']}'";
 }
 if($_REQUEST['teacher_id']){
    $whr .= " and c.user_id='{$_REQUEST['teacher_id']}'";
 }
 if($_REQUEST['status']){
    $whr .= " and c.status='{$_REQUEST['status']}'";
 }
if($_REQUEST['filter_start_date'] && $_REQUEST['filter_end_date']){
  $filter_start_date = $_REQUEST['filter_start_date'];
  $filter_end_date = $_REQUEST['filter_end_date'];
  $whr .= " and c.date >= '$filter_start_date' and c.date <= '$filter_end_date'";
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

.dataTables_filter {
    margin-top: -17px !important
}

.dt-buttons {
    float: none !important
}

.buttons-csv {
    float: right !important
}

.canvasjs-chart-credit {
    display: none !important;
}

.canvasjs-chart-toolbar {
    display: none !important;
}

.canvasjs-chart-canvas {
    border-radius: 5px !important;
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
                        <h5 class="txt-dark">Work Load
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
                        <?php
                        if($_SESSION['level_id'] == 1 || $_SESSION['level_id'] == 4 || $_SESSION['level_id'] == 19){
                        ?>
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


                    </div>
                    <?php } ?>
                    <div class="row mt-20"
                        style="<?=($_SESSION['level_id'] == 1 || $_SESSION['level_id'] == 4 || $_SESSION['level_id'] == 19) ? '' : 'display:none'?>">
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
                    </div>
                </form>

                <div class="col-md-12 mt-20">
                    <div id="total_converted_demo" style="height: 370px; width: 100%;"></div>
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

    <?php include("footer.php"); ?>
    <script src="js/select2.full.min.js"></script>
    <script src="https://cdn.canvasjs.com/canvasjs.min.js"></script>
    <script>
    $(".select2").select2({
        placeholder: "All Branches",
        allowClear: true
    });

    function submit() {
        $("#form_submit").submit();
    }
    </script>
    <script>
    var total_converted_demo = document.getElementById("total_converted_demo");
    if (total_converted_demo) {
        var chart = new CanvasJS.Chart("total_converted_demo", {
            animationEnabled: true,
            exportEnabled: true,
            theme: "light1",
            title: {
                text: "Total Work Load (In Hours)",
                fontFamily: "Arial",
                fontWeight: "bold",
                fontSize: 14
            },
            axisY: {
                includeZero: true,
                title: "Work Load",
                fontFamily: "Arial",
            },
            axisX: {
                title: "Teacher",
                interval: 1,
                labelAngle: -45,
                labelFontSize: 14,
                labelFontColor: "#5A5757",
                fontFamily: "Arial"
            },
            data: [{
                type: "column",
                indexLabelFontColor: "#5A5757",
                indexLabel: "{y} hr",
                indexLabelFontSize: 16,
                indexLabelPlacement: "outside",
                fontFamily: "Arial",
                dataPoints: [
                    <?php
                 $get = $obj->query("SELECT COALESCE(SUM(c.time_taken), 0) AS total_time_taken,c.user_id as teacher_user_id from $tbl_batch as a inner join $tbl_batch_teacher as b on a.id=b.batch_id inner join $tbl_class as c on c.batch_teacher_id=b.id where 1=1 $whr group by c.user_id order by sum(time_taken) desc limit 20");
                while($res = $obj->fetchNextObject($get)){
                    $hours = round($res->total_time_taken / 60, 2);
                     echo "{ label: '".addslashes(getField('name', $tbl_admin, $res->teacher_user_id))."', y: $hours },";
                }
                ?>
                ]
            }]
        });
        chart.render();
    }
    </script>
    <?php
    if(!isset($_REQUEST['filter_start_date'])){
    ?>
    <script>
    window.addEventListener('DOMContentLoaded', function() {
        const startInput = document.getElementById("filter_start_date");
        const endInput = document.getElementById("filter_end_date");

        const today = new Date();
        const dayOfWeek = today.getDay();
        // Calculate Monday (start of week)

        const diffToMonday = today.getDate() - dayOfWeek + (dayOfWeek === 0 ? -6 : 1);
        const monday = new Date(today.setDate(diffToMonday));
        const sunday = new Date(monday);
        sunday.setDate(monday.getDate() + 6);

        // Format as yyyy-mm-dd
        function formatDate(date) {
            return date.toISOString().split('T')[0];
        }

        // Set values
        startInput.value = formatDate(monday);
        endInput.value = formatDate(sunday);

        // Submit form
        document.getElementById("form_submit").submit();
    });
    </script>
    <?php } ?>


</body>

</html>