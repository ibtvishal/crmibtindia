<?php 
ob_start(); 
session_start();
include('include/config.php');
include("include/functions.php");
validate_user();
$_SESSION['whr']='';
$_SESSION['whr1']='';
$_SESSION['con']='';
$_SESSION['con1']='';
$_SESSION['status']='';


    $whr='';
    $whr1='';
$todate = date('Y-m-d');
$mtodate = date('Y-m-d' , strtotime(' -1 Days'));
$branchid = '';

if($_SESSION['level_id'] == 19 || $_SESSION['level_id'] == 2){
    $branchid = getField('branch_id',$tbl_admin,$_SESSION['sess_admin_id']);
    $whr .= " and b.branch_id in ($branchid)";
    $whr1 .= " and b.branch_id in ($branchid)";
}
if($_SESSION['level_id'] == 4){
    $councellor_id = $_SESSION['sess_admin_id'];
  $whr .= " and FIND_IN_SET('$councellor_id', b.councellor_id) > 0";
  $whr1 .= " and FIND_IN_SET('$councellor_id', b.councellor_id) > 0";
}
// if($_SESSION['level_id'] == 2){
//     $teacher_id = $_SESSION['sess_admin_id'];
//   $whr .= " and a.teacher_id='$teacher_id'";
//   $whr1 .= " and a.teacher_id='$teacher_id'";
// }


if($_REQUEST['branch_id']){
  $branchArr = $_REQUEST['branch_id'];
  $branch_id = implode(',',$branchArr);

  $whr .= " and b.branch_id in ($branch_id)";
  $whr1 .= " and b.branch_id in ($branch_id)";
}
if($_REQUEST['country_id']){
  $country_id = $_REQUEST['country_id'];
  $whr .= " and b.pre_country_id=$country_id";
  $whr1 .= " and b.pre_country_id=$country_id";
}
if($_REQUEST['teacher_id']){
  $teacher_id = $_REQUEST['teacher_id'];
  $whr .= " and a.teacher_id=$teacher_id";
  $whr1 .= " and a.teacher_id=$teacher_id";
}
if($_REQUEST['subject_id']){
  $subject_id = $_REQUEST['subject_id'];
  $whr .= " and a.subject_id=$subject_id";
  $whr1 .= " and a.subject_id=$subject_id";
}

if($_REQUEST['councellor_id']){
  $councellor_id = $_REQUEST['councellor_id'];
  $whr .= " and FIND_IN_SET('$councellor_id', b.councellor_id) > 0";
  $whr1 .= " and FIND_IN_SET('$councellor_id', b.councellor_id) > 0";
}

if($_REQUEST['visa_type']){
  $visa_type = $_REQUEST['visa_type'];
  $whr .= " and FIND_IN_SET('$visa_type',b.visa_type)";
  $whr1 .= " and FIND_IN_SET('$visa_type',b.visa_type)";
}
if($_REQUEST['visa_source']){
  $visa_source = $_REQUEST['visa_source'];
  $whr .= " and b.source='$visa_source'";
  $whr1 .= " and b.source='$visa_source'";
}
if($_REQUEST['state_id']){
    $state_id = $_REQUEST['state_id'];
    $whr .= " and b.state_id=$state_id";
    $whr1 .= " and b.state_id=$state_id";
  }
  if($_REQUEST['city_id']){
    $city_id = $_REQUEST['city_id'];
    $whr .= " and b.city_id=$city_id";
    $whr1 .= " and b.city_id=$city_id";
  }
  if($_REQUEST['enquiry_type']){
    $enquiry_type = $_REQUEST['enquiry_type'];
    $whr .= " and b.enquiry_type='$enquiry_type'";
    $whr1 .= " and b.enquiry_type='$enquiry_type'";
}
if($_REQUEST['filter_start_date'] && $_REQUEST['filter_end_date']){
  $filter_start_date = $_REQUEST['filter_start_date'];
  $filter_end_date = $_REQUEST['filter_end_date'];
  $whr .= " and date(b.cdate) >= '$filter_start_date' and date(b.cdate) <= '$filter_end_date'";
  $whr1 .= " and date(b.enrollment_counselor_date) >= '$filter_start_date' and date(b.enrollment_counselor_date) <= '$filter_end_date'";
}
if($_REQUEST['status']){
    $_SESSION['status'] = $_REQUEST['status'];
//   if($status == 0 || $status == 1 || $status == 2){
//       $whr1 .= " and a.accept_status='$status'";
//   }
//   $whr .= " and date(b.cdate) >= '$filter_start_date' and date(b.cdate) <= '$filter_end_date'";
//   $whr1 .= " and date(b.cdate) >= '$filter_start_date' and date(b.cdate) <= '$filter_end_date'";
}



$_SESSION['whr'] = $whr;
$_SESSION['whr1'] = $whr1;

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
                        <h5 class="txt-dark">Manage Visit Report
                        </h5>
                    </div>
                    <div class="breadcrumb-section col-lg-6 col-sm-8 col-md-8 col-xs-12">
                        <ol class="breadcrumb">
                            <li><a href="welcome.php">Dashboard</a></li>
                        </ol>
                    </div>
                </div>
                <form method="post" name="searchfrm" id="searchfrm" action="visit-report.php">
                    <div class="row">
                        <div class="col-sm-12">
                            <div class="panel panel-default card-view">
                                <div class="panel-wrapper">
                                    <?php
                                    // if($_SESSION['level_id'] == 1 || $_SESSION['level_id'] == 2 || $_SESSION['level_id'] == 19){
                                    ?>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <select name="branch_id[]" id="branch_id" class="form-control select2"
                                                multiple="">
                                                <?php
                                                    if(!empty($_REQUEST['branch_id'])){
                                                    $branchArr = $_REQUEST['branch_id'];
                                                    if(is_array($branchArr)){
                                                        $branchArr = $branchArr;
                                                         }else{
                                                            $branchArr = array($branchArr);
                                                        }
                                                    }elseif(isset($branchids)){
                                                        $branchArr = $branchids;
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
                                                <?php } ?>
                                            </select>
                                        </div>
                                    </div>

                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <select name="councellor_id" id="councellor_id" class="form-control">
                                                <option value="">Counsellor</option>
                                                <?php
                                                $b_con = '';
                                                  if($_SESSION['level_id']!=1){
                                                    $branch_id = getField('branch_id',$tbl_admin,$_SESSION['sess_admin_id']);
                                                    $b_con = " and branch_id in ($branch_id)";
                                                }             
                                        if(!empty($_REQUEST['branch_id'])){
                                        $idArr = $_REQUEST['branch_id'];
                                        $idArr = $_REQUEST['branch_id'];
                                        $i=1; $whrr='';
                                        foreach($idArr as $val){
                                            if($i==1){
                                            $whrr .=" and ( FIND_IN_SET($val, branch_id)";
                                            }else{
                                            $whrr .=" or FIND_IN_SET($val, branch_id)";
                                            }
                                            if($i==count($idArr)){
                                            $whrr .=" )";
                                            }
                                            $i++;
                                        }                    
                                        $b_con = '';
                                        
                                        $clSql = $obj->query("select * from $tbl_admin where status=1 and level_id=4 $whrr order by name",-1);
                                        }else{
                                        $clSql = $obj->query("select * from $tbl_admin where status=1 and level_id=4 $b_con  order by name",-1);
                                        }
                                        while($clResult = $obj->fetchNextObject($clSql)){?>
                                                <option value="<?php echo $clResult->id; ?>"
                                                    <?php if($_REQUEST['councellor_id']==$clResult->id){?> selected
                                                    <?php } ?>><?php echo $clResult->name; ?></option>
                                                <?php }
                                         ?>
                                            </select>
                                        </div>
                                    </div>

                                    <div class="col-md-2">
                                        <div class="form-group">
                                            <input type="text" name="filter_start_date" id="filter_start_date"
                                                class="form-control" style="height: 36px;"
                                                value="<?php echo $_REQUEST['filter_start_date']; ?>"
                                                placeholder="Demo Start Date" onfocus="(this.type='date')"
                                                onblur="(this.type='text')">
                                        </div>
                                    </div>

                                    <div class="col-md-2">
                                        <div class="form-group">
                                            <input type="text" name="filter_end_date" id="filter_end_date"
                                                class="form-control" style="height: 36px;"
                                                value="<?php echo $_REQUEST['filter_end_date']; ?>"
                                                placeholder="Demo End Date" onfocus="(this.type='date')"
                                                onblur="(this.type='text')">
                                        </div>
                                    </div>

                                    <div class="col-md-2">
                                        <div class="form-group">
                                            <button type="submit" name="subit"
                                                class="btn btn-primary download_csv_button"
                                                style="width: 170px; height: 40px;">Submit</button>
                                        </div>
                                    </div>
                                    <?php 
                                // }
                                 ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>

                </form>
                <div class="row">
                    <div class="col-md-12">
                        <div id="total_demo" style="height: 370px; width: 100%;"></div>
                    </div>
                    <div class="col-md-12 mt-20">
                        <div id="total_converted_registration" style="height: 370px; width: 100%;"></div>
                    </div>
                    <div class="col-md-12 mt-20">
                        <div id="total_converted_demo" style="height: 370px; width: 100%;"></div>
                    </div>
                    <div class="col-md-12 mt-20">
                        <div id="total_not_converted_demo" style="height: 370px; width: 100%;"></div>
                    </div>
                </div>
                <h5 style="text-align: center;text-decoration: underline; text-transform: none;margin-bottom: 10px;">
                Current Month Conversion Rate</h5>
                <div class="col-sm-12">
                    <div class="panel panel-default card-view">
                        <div class="panel-wrapper collapse in">
                            <div class="panel-body">
                                <div class="table-wrap">
                                    <div class="table-responsive">
                                        <table id="datable_3" class="table table-hover display pb-30">
                                            <thead>
                                                <tr>
                                                    <th>Branch</th>
                                                    <th>Counsellor Name</th>
                                                    <th>Visit</th>
                                                    <th>Admission</th>
                                                    <th>Not Admitted</th>
                                                    <th>Conversion Rate</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                    <?php
                                                    $get = $obj->query("SELECT b.* FROM $tbl_visit as b where councellor_id!=0 $whr GROUP BY b.councellor_id");
                                                    while($res = $obj->fetchNextObject($get)){
                                                        $total_demo = $obj->numRows($obj->query("SELECT b.id FROM $tbl_visit as b where b.councellor_id='{$res->councellor_id}' $whr"));
                                                        $total_enrollment = $obj->numRows($obj->query("SELECT b.id FROM $tbl_visit as b where b.councellor_id='{$res->councellor_id}' and (b.inital_status=8 OR b.followup1_status=8 OR b.followup2_status=8  OR b.followup3_status=8 OR b.followup4_status=8 OR b.followup5_status=8 OR b.followup6_status=8 OR b.last_followup_status=8) $whr"));
                                                        ?>
                                                        <tr>
                                                            <td><?=getField('name',$tbl_branch,$res->branch_id)?></td>
                                                            <td><?=getField('name',$tbl_admin,$res->councellor_id)?></td>
                                                            <td><?=$total_demo?></td>
                                                            <td><?=$total_enrollment?></td>
                                                            <td><?=$total_demo - $total_enrollment?></td>
                                                            <td><?=number_format($total_enrollment/$total_demo*100,2)?></td>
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
                <h5 style="text-align: center;text-decoration: underline; text-transform: none;margin-bottom: 10px;">
                Overall Conversion Rate</h5>
                <div class="col-sm-12">
                    <div class="panel panel-default card-view">
                        <div class="panel-wrapper collapse in">
                            <div class="panel-body">
                                <div class="table-wrap">
                                    <div class="table-responsive">
                                        <table id="datable_3" class="table table-hover display pb-30">
                                            <thead>
                                                <tr>
                                                    <th>Branch</th>
                                                    <th>Counsellor Name</th>
                                                    <th>Visit</th>
                                                    <th>Admission</th>
                                                    <th>Not Admitted</th>
                                                    <th>Conversion Rate</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                    <?php
                                                    $get = $obj->query("SELECT b.* FROM $tbl_visit as b where councellor_id!=0 $whr1 GROUP BY b.councellor_id");
                                                    while($res = $obj->fetchNextObject($get)){
                                                        $total_demo = $obj->numRows($obj->query("SELECT b.id FROM $tbl_visit as b where b.councellor_id='{$res->councellor_id}'"));
                                                        $total_enrollment = $obj->numRows($obj->query("SELECT b.id FROM $tbl_visit as b where b.councellor_id='{$res->councellor_id}' and (b.inital_status=8 OR b.followup1_status=8 OR b.followup2_status=8  OR b.followup3_status=8 OR b.followup4_status=8 OR b.followup5_status=8 OR b.followup6_status=8 OR b.last_followup_status=8)"));
                                                        ?>
                                                        <tr>
                                                            <td><?=getField('name',$tbl_branch,$res->branch_id)?></td>
                                                            <td><?=getField('name',$tbl_admin,$res->councellor_id)?></td>
                                                            <td><?=$total_demo?></td>
                                                            <td><?=$total_enrollment?></td>
                                                            <td><?=$total_demo - $total_enrollment?></td>
                                                            <td><?=number_format($total_enrollment/$total_demo*100,2)?></td>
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
    <script src="js/change-status.js"></script>
    <script type="text/javascript">
    $(".select2").select2({
        placeholder: "All Branch",
        allowClear: true
    });


    $("#branch_id").change(function() {
        $("#searchfrm").submit();
    })
    $("#country_id").change(function() {
        $("#searchfrm").submit();
    })
    $("#councellor_id").change(function() {
        $("#searchfrm").submit();
    })
    $("#telecaller_id").change(function() {
        $("#searchfrm").submit();
    })
    $("#visa_type").change(function() {
        $("#searchfrm").submit();
    })
    $("#visa_source").change(function() {
        $("#searchfrm").submit();
    })
    $("#subject_id").change(function() {
        $("#searchfrm").submit();
    })
    $("#city_id").change(function() {
        $("#searchfrm").submit();
    })
    $("#enquiry_type").change(function() {
        $("#searchfrm").submit();
    })
    $("#teacher_id").change(function() {
        $("#searchfrm").submit();
    })
    </script>
    <?php
    if(!isset($_REQUEST['filter_start_date'])){
    ?>
    <script>
    $(document).ready(function() {
        const today = new Date();

        const firstDay = new Date(today.getFullYear(), today.getMonth(), 1);
        const lastDay = new Date(today.getFullYear(), today.getMonth() + 1, 0);

        const formatDate = (date) => {
            const year = date.getFullYear();
            const month = String(date.getMonth() + 1).padStart(2, '0');
            const day = String(date.getDate()).padStart(2, '0');
            return `${year}-${month}-${day}`;
        };

        $("#filter_start_date").val(formatDate(firstDay));
        $("#filter_end_date").val(formatDate(lastDay));
        $("#searchfrm").submit();
    });
    </script>
    <?php } ?>
    <script>
    var total_demo = document.getElementById("total_demo");
    if (total_demo) {
        var chart = new CanvasJS.Chart("total_demo", {
            animationEnabled: true,
            exportEnabled: true,
            theme: "light1",
            title: {
                text: "Total Visit",
                fontFamily: "Arial",
                fontWeight: "bold",
                fontSize: 14
            },
            axisY: {
                includeZero: true,
                title: "Total Visit",
                fontFamily: "Arial",
            },
            axisX: {
                title: "Counsellor",
                interval: 1,
                labelAngle: -45,
                labelFontSize: 14,
                labelFontColor: "#5A5757",
                fontFamily: "Arial"
            },
            data: [{
                type: "column",
                indexLabelFontColor: "#5A5757",
                indexLabel: "{y}",
                indexLabelFontSize: 16,
                indexLabelPlacement: "outside",
                fontFamily: "Arial",
                dataPoints: [
                    <?php
                                    
                        $month = date('m');
                        $year = date('Y');
                        $get = $obj->query("SELECT COUNT(b.id) AS total, b.councellor_id from $tbl_visit AS b WHERE 1=1 $whr GROUP BY b.councellor_id ORDER BY total DESC LIMIT 20",-1);
                        while($res = $obj->fetchNextObject($get)){
                            echo "{ label: '".addslashes(getField('name', $tbl_admin, $res->councellor_id))."', y: $res->total },";
                        }
                    ?>
                ]
            }]
        });
        chart.render();
    }
    </script>
    <script>
    var total_converted_registration = document.getElementById("total_converted_registration");
    if (total_converted_registration) {
        var chart = new CanvasJS.Chart("total_converted_registration", {
            animationEnabled: true,
            exportEnabled: true,
            theme: "light1",
            title: {
                text: "Total Registered Visit",
                fontFamily: "Arial",
                fontWeight: "bold",
                fontSize: 14
            },
            axisY: {
                includeZero: true,
                title: "Total Admitted",
                fontFamily: "Arial",
            },
            axisX: {
                title: "Counsellor",
                interval: 1,
                labelAngle: -45,
                labelFontSize: 14,
                labelFontColor: "#5A5757",
                fontFamily: "Arial"
            },
            data: [{
                type: "column",
                indexLabelFontColor: "#5A5757",
                indexLabel: "{y}",
                indexLabelFontSize: 16,
                indexLabelPlacement: "outside",
                fontFamily: "Arial",
                dataPoints: [
                    <?php
                        $month = date('m');
                        $year = date('Y');
                        $get = $obj->query("SELECT COUNT(b.id) AS total, b.councellor_id from $tbl_visit AS b WHERE b.registration_by is not null and b.enrollment_counselor_date is null $whr GROUP BY b.councellor_id ORDER BY total DESC LIMIT 20", -1);
                        while($res = $obj->fetchNextObject($get)){
                                    echo "{ label: '".addslashes(getField('name', $tbl_admin, $res->councellor_id))."', y: $res->total },";
                        }
                                        ?>
                ]
            }]
        });
        chart.render();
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
                text: "Total Admitted Visit",
                fontFamily: "Arial",
                fontWeight: "bold",
                fontSize: 14
            },
            axisY: {
                includeZero: true,
                title: "Total Admitted",
                fontFamily: "Arial",
            },
            axisX: {
                title: "Counsellor",
                interval: 1,
                labelAngle: -45,
                labelFontSize: 14,
                labelFontColor: "#5A5757",
                fontFamily: "Arial"
            },
            data: [{
                type: "column",
                indexLabelFontColor: "#5A5757",
                indexLabel: "{y}",
                indexLabelFontSize: 16,
                indexLabelPlacement: "outside",
                fontFamily: "Arial",
                dataPoints: [
                    <?php
                        $month = date('m');
                        $year = date('Y');
                        $get = $obj->query("SELECT COUNT(b.id) AS total, b.councellor_id from $tbl_visit AS b WHERE b.enrollment_counselor_date IS NOT NULL $whr1 GROUP BY b.councellor_id ORDER BY total DESC LIMIT 20", -1);
                        while($res = $obj->fetchNextObject($get)){
                                    echo "{ label: '".addslashes(getField('name', $tbl_admin, $res->councellor_id))."', y: $res->total },";
                        }
                                        ?>
                ]
            }]
        });
        chart.render();
    }
    </script>
    <script>
    var total_not_converted_demo = document.getElementById("total_not_converted_demo");
    if (total_not_converted_demo) {
        var chart = new CanvasJS.Chart("total_not_converted_demo", {
            animationEnabled: true,
            exportEnabled: true,
            theme: "light1",
            title: {
                text: "Total Not Admitted Visit",
                fontFamily: "Arial",
                fontWeight: "bold",
                fontSize: 14
            },
            axisY: {
                includeZero: true,
                title: "Total Not Admitted",
                fontFamily: "Arial",
            },
            axisX: {
                title: "Counsellor",
                interval: 1,
                labelAngle: -45,
                labelFontSize: 14,
                labelFontColor: "#5A5757",
                fontFamily: "Arial"
            },
            data: [{
                type: "column",
                indexLabelFontColor: "#5A5757",
                indexLabel: "{y}",
                indexLabelFontSize: 16,
                indexLabelPlacement: "outside",
                fontFamily: "Arial",
                dataPoints: [
                    <?php
                        $month = date('m');
                        $year = date('Y');
                        $get = $obj->query("SELECT COUNT(b.id) AS total, b.councellor_id from $tbl_visit AS b WHERE b.enrollment_counselor_date IS NULL $whr GROUP BY b.councellor_id ORDER BY total DESC LIMIT 20", -1);
                        while($res = $obj->fetchNextObject($get)){
                                    echo "{ label: '".addslashes(getField('name', $tbl_admin, $res->councellor_id))."', y: $res->total },";
                        }
                                        ?>
                ]
            }]
        });
        chart.render();
    }
    </script>
</body>

</html>