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
  $whr .= " and date(a.date_time) >= '$filter_start_date' and date(a.date_time) <= '$filter_end_date'";
//   $whr1 .= " and date(b.enrollment_counselor_date) >= '$filter_start_date' and date(b.enrollment_counselor_date) <= '$filter_end_date'";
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
                        <h5 class="txt-dark">Manage Demo Report
                        </h5>
                    </div>
                    <div class="breadcrumb-section col-lg-6 col-sm-8 col-md-8 col-xs-12">
                        <ol class="breadcrumb">
                            <li><a href="welcome.php">Dashboard</a></li>
                        </ol>
                    </div>
                </div>
                <form method="post" name="searchfrm" id="searchfrm" action="demo-report.php">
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
                                            <div class="input-group" style="width:100%;">
                                                <select name="subject_id" id="subject_id" class="form-control">
                                                    <option value="">Select Subject</option>
                                                    <?php
                                                $get = $obj->query("select * from $tbl_subject where status=1");
                                                while($res = $obj->fetchNextObject($get)){
                                                    ?>
                                                    <option value="<?=$res->id?>"
                                                        <?=$_REQUEST['subject_id'] == $res->id ? 'selected' : ''?>>
                                                        <?=$res->name?>
                                                    </option>
                                                    <?php } ?>
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <select name="teacher_id" id="teacher_id" class="form-control">
                                                <option value="">Teacher</option>
                                                <?php
                                                $b_con = '';
                                                  if($_SESSION['level_id']!=1){
                                                    $branch_id = getField('branch_id',$tbl_admin,$_SESSION['sess_admin_id']);
                                                    $b_con = " and branch_id in ($branch_id)";
                                                }             
                                        if(!empty($_REQUEST['branch_id'])){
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
                                        if($_REQUEST['subject_id']){
                                            $whrr .= " and FIND_IN_SET({$_REQUEST['subject_id']}, subject)";
                                        }   
                                        
                                    }
                                    if($_REQUEST['subject_id']){
                                        $whrr .= " and FIND_IN_SET({$_REQUEST['subject_id']}, subject)";
                                    }   
                                    $clSql = $obj->query("select * from $tbl_admin where status=1 and level_id=2 $whrr $b_con order by name",-1);
                                        while($clResult = $obj->fetchNextObject($clSql)){?>
                                                <option value="<?php echo $clResult->id; ?>"
                                                    <?php if($_REQUEST['teacher_id']==$clResult->id){?> selected
                                                    <?php } ?>><?php echo $clResult->name; ?></option>
                                                <?php }
                                         ?>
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


                <div class="row">
                    <div class="col-md-6 me-md-3"
                        style="background: #d9d9d9;border-radius: 6px;border: 1px solid;margin-bottom: 15px;">
                        <div class="row">
                            <h5 style="text-align: center; text-transform: none;margin-bottom: 10px;">
                                <span style="background: #4e9de6;color: white;padding: 5px;">Demo Stats</span>
                            </h5>
                        </div>
                        <div class="row" style="display: flex; justify-content: center; flex-wrap: wrap;">
                            <div class="col-lg-4 col-md-2 col-sm-2 col-xs-12">
                                <div class="panel panel-default card-view pa-0">
                                    <div class="panel-wrapper collapse in">
                                        <div class="panel-body pa-0">
                                            <div class="sm-data-box">
                                                <div class="container-fluid">
                                                    <div class="row">
                                                        <div class="col-xs-12 text-center pl-0 pr-0 data-wrap-left">
                                                            <a href="javascript:void(0)">
                                                                <span class="txt-dark block counter"><span
                                                                        class="counter-anim">
                                                                        <?php
                                                                    $obj->query("select b.id from $tbl_demo as a inner join $tbl_visit as b on a.visit_id=b.id where 1=1 $whr group by a.visit_id",$debug=-1);
                                                                    $line131=$obj->numRows($sql);
                                                                    echo $line131;
                                                                    ?>
                                                                    </span></span>
                                                                <span
                                                                    class="weight-500 uppercase-font block font-13">Total Visited</span>
                                                            </a>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-4 col-md-2 col-sm-2 col-xs-12">
                                <div class="panel panel-default card-view pa-0">
                                    <div class="panel-wrapper collapse in">
                                        <div class="panel-body pa-0">
                                            <div class="sm-data-box">
                                                <div class="container-fluid">
                                                    <div class="row">
                                                        <div class="col-xs-12 text-center pl-0 pr-0 data-wrap-left">
                                                            <a href="javascript:void(0)"
                                                                onclick="getAppRecord('Pending')">
                                                                <span class="txt-dark block counter"><span
                                                                        class="counter-anim">
                                                                        <?php
                                                                    $obj->query("select COUNT(a.id) as num_rows from $tbl_demo as a inner join $tbl_visit as b  on a.visit_id=b.id where 1=1 and a.accept_status=0 $whr group by a.visit_id",$debug=-1);
                                                                    $line13=$obj->numRows($sql);
                                                                    echo $line13;
                                                                    ?>
                                                                    </span></span>
                                                                <span
                                                                    class="weight-500 uppercase-font block font-13">Pending</span>
                                                            </a>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-4 col-md-2 col-sm-2 col-xs-12">
                                <div class="panel panel-default card-view pa-0">
                                    <div class="panel-wrapper collapse in">
                                        <div class="panel-body pa-0">
                                            <div class="sm-data-box">
                                                <div class="container-fluid">
                                                    <div class="row">
                                                        <div class="col-xs-12 text-center pl-0 pr-0 data-wrap-left">
                                                            <a href="javascript:void(0)" onclick="getAppRecord(1)">
                                                                <span class="txt-dark block counter"><span
                                                                        class="counter-anim">
                                                                        <?php
                                                                    $obj->query("select COUNT(a.id) as num_rows from $tbl_demo as a inner join $tbl_visit as b  on a.visit_id=b.id where 1=1 and a.accept_status=1 $whr group by a.visit_id",$debug=-1);
                                                                    $line13=$obj->numRows($sql);
                                                                    echo $line13;
                                                                    ?>
                                                                    </span></span>
                                                                <span
                                                                    class="weight-500 uppercase-font block font-13">Accepted</span>
                                                            </a>
                                                        </div>

                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6"
                        style="background: #d9d9d9;border-radius: 6px;border: 1px solid;margin-bottom: 15px;">
                        <div class="row">
                            <h5 style="text-align: center; text-transform: none;margin-bottom: 10px;">
                                <span style="background: #4e9de6;color: white;padding: 5px;">Demo Remark</span>
                            </h5>
                        </div>
                        <div class="row" style="display: flex; justify-content: center; flex-wrap: wrap;">
                            <!-- <div class="col-lg-3 col-md-2 col-sm-2 col-xs-12">
                                <div class="panel panel-default card-view pa-0">
                                    <div class="panel-wrapper collapse in">
                                        <div class="panel-body pa-0">
                                            <div class="sm-data-box">
                                                <div class="container-fluid">
                                                    <div class="row">
                                                        <div class="col-xs-12 text-center pl-0 pr-0 data-wrap-left">
                                                            <a href="javascript:void(0)" onclick="getAppRecord(4)">
                                                                <span class="txt-dark block counter"><span
                                                                        class="counter-anim">
                                                                        <?php
                                                                    $obj->query("select a.id from $tbl_demo as a inner join $tbl_visit as b  on a.visit_id=b.id where 1=1 and a.status=1 $whr",$debug=-1);
                                                                    $line13=$obj->numRows($sql);
                                                                    echo $line13;
                                                                    ?>
                                                                    </span></span>
                                                                <span
                                                                    class="weight-500 uppercase-font block font-13">Convinced
                                                                    Demo</span>
                                                            </a>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-2 col-sm-2 col-xs-12">
                                <div class="panel panel-default card-view pa-0">
                                    <div class="panel-wrapper collapse in">
                                        <div class="panel-body pa-0">
                                            <div class="sm-data-box">
                                                <div class="container-fluid">
                                                    <div class="row">
                                                        <div class="col-xs-12 text-center pl-0 pr-0 data-wrap-left">
                                                            <a href="javascript:void(0)" onclick="getAppRecord(5)">
                                                                <span class="txt-dark block counter"><span
                                                                        class="counter-anim">
                                                                        <?php
                                                                    $obj->query("select a.id from $tbl_demo as a inner join $tbl_visit as b  on a.visit_id=b.id where 1=1 and a.status=2 $whr",$debug=-1);
                                                                    $line13=$obj->numRows($sql);
                                                                    echo $line13;
                                                                    ?>
                                                                    </span></span>
                                                                <span
                                                                    class="weight-500 uppercase-font block font-13">Not
                                                                    Convinced
                                                                    Demo</span>
                                                            </a>
                                                        </div>

                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div> -->
                            <div class="col-lg-3 col-md-2 col-sm-2 col-xs-12">
                                <div class="panel panel-default card-view pa-0">
                                    <div class="panel-wrapper collapse in">
                                        <div class="panel-body pa-0">
                                            <div class="sm-data-box">
                                                <div class="container-fluid">
                                                    <div class="row">
                                                        <div class="col-xs-12 text-center pl-0 pr-0 data-wrap-left">
                                                            <a href="javascript:void(0)" onclick="getAppRecord(3)">
                                                                <span class="txt-dark block counter"><span
                                                                        class="counter-anim">
                                                                        <?php
                                                                    $obj->query("select COUNT(b.id) as num_rows from $tbl_demo as a inner join $tbl_visit as b on a.visit_id=b.id where 1=1 and (b.inital_status=8 OR b.followup1_status=8 OR b.followup2_status=8  OR b.followup3_status=8 OR b.followup4_status=8 OR b.followup5_status=8 OR b.followup6_status=8 OR b.last_followup_status=8) $whr group by a.visit_id",$debug=-1);
                                                                    $line13=$obj->numRows($sql);
                                                                    echo $line13;
                                                                    ?>
                                                                    </span></span>
                                                                <span
                                                                    class="weight-500 uppercase-font block font-13">Admitted</span>
                                                            </a>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-2 col-sm-2 col-xs-12">
                                <div class="panel panel-default card-view pa-0">
                                    <div class="panel-wrapper collapse in">
                                        <div class="panel-body pa-0">
                                            <div class="sm-data-box">
                                                <div class="container-fluid">
                                                    <div class="row">
                                                        <div class="col-xs-12 text-center pl-0 pr-0 data-wrap-left">
                                                            <a href="javascript:void(0)" onclick="getAppRecord(7)">
                                                                <span class="txt-dark block counter"><span
                                                                        class="counter-anim">
                                                                        <?php
                                                                    echo $line131 - $line13;
                                                                    ?>
                                                                    </span></span>
                                                                <span
                                                                    class="weight-500 uppercase-font block font-13">Not
                                                                    Admitted</span>
                                                            </a>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                </form>
                <div class="row">
                    <div class="col-md-12">
                        <div id="total_demo" style="height: 370px; width: 100%;"></div>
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
                                                    <th>Teacher Name</th>
                                                    <th>Demo</th>
                                                    <th>Admission</th>
                                                    <th>Conversion Rate</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                    <?php
                                                    $get = $obj->query("SELECT a.*,b.branch_id FROM $tbl_demo as a inner join $tbl_visit as b on b.id=a.visit_id where 1=1 $whr GROUP BY a.teacher_id");
                                                    while($res = $obj->fetchNextObject($get)){
                                                        $total_demo = $obj->numRows($obj->query("SELECT a.id FROM $tbl_demo as a inner join $tbl_visit as b on b.id=a.visit_id where a.teacher_id='{$res->teacher_id}' $whr"));
                                                        $total_enrollment = $obj->numRows($obj->query("SELECT a.id FROM $tbl_demo as a inner join $tbl_visit as b on b.id=a.visit_id where a.teacher_id='{$res->teacher_id}' and (b.inital_status=8 OR b.followup1_status=8 OR b.followup2_status=8  OR b.followup3_status=8 OR b.followup4_status=8 OR b.followup5_status=8 OR b.followup6_status=8 OR b.last_followup_status=8) $whr"));
                                                        ?>
                                                        <tr>
                                                            <td><?=getField('name',$tbl_branch,$res->branch_id)?></td>
                                                            <td><?=getField('name',$tbl_admin,$res->teacher_id)?></td>
                                                            <td><?=$total_demo?></td>
                                                            <td><?=$total_enrollment?></td>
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
                                        <table id="datable_2" class="table table-hover display pb-30">
                                            <thead>
                                                <tr>
                                                    <th>Branch</th>
                                                    <th>Teacher Name</th>
                                                    <th>Demo</th>
                                                    <th>Admission</th>
                                                    <th>Conversion Rate</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                    <?php
                                                    $get = $obj->query("SELECT a.*,b.branch_id FROM $tbl_demo as a inner join $tbl_visit as b on b.id=a.visit_id where 1=1 $whr1 GROUP BY a.teacher_id");
                                                    while($res = $obj->fetchNextObject($get)){
                                                        $total_demo = $obj->numRows($obj->query("SELECT a.id FROM $tbl_demo as a inner join $tbl_visit as b on b.id=a.visit_id where a.teacher_id='{$res->teacher_id}' $whr1"));
                                                        $total_enrollment = $obj->numRows($obj->query("SELECT a.id FROM $tbl_demo as a inner join $tbl_visit as b on b.id=a.visit_id where a.teacher_id='{$res->teacher_id}' and (b.inital_status=8 OR b.followup1_status=8 OR b.followup2_status=8  OR b.followup3_status=8 OR b.followup4_status=8 OR b.followup5_status=8 OR b.followup6_status=8 OR b.last_followup_status=8) $whr1"));
                                                        ?>
                                                        <tr>
                                                            <td><?=getField('name',$tbl_branch,$res->branch_id)?></td>
                                                            <td><?=getField('name',$tbl_admin,$res->teacher_id)?></td>
                                                            <td><?=$total_demo?></td>
                                                            <td><?=$total_enrollment?></td>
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
                text: "Total Subject Demo",
                fontFamily: "Arial",
                fontWeight: "bold",
                fontSize: 14
            },
            axisY: {
                includeZero: true,
                title: "Total Subject Demo",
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
                indexLabel: "{y}",
                indexLabelFontSize: 16,
                indexLabelPlacement: "outside",
                fontFamily: "Arial",
                dataPoints: [
                    <?php
                                    
                                        $month = date('m');
                                        $year = date('Y');
                                        if($_SESSION['level_id'] == 1){
                                            $get = $obj->query("SELECT b.branch_id,COUNT(a.id) as total FROM $tbl_demo as a inner join $tbl_visit as b on a.visit_id=b.id where 1=1 $whr GROUP BY b.branch_id order by COUNT(a.id) desc limit 20",-1);
                                        }else{
                                            $get = $obj->query("SELECT a.teacher_id,COUNT(a.id) as total FROM $tbl_demo as a inner join $tbl_visit as b on a.visit_id=b.id where 1=1 $whr GROUP BY a.teacher_id order by COUNT(a.id) desc limit 20",-1);
                                        }
                                        while($res = $obj->fetchNextObject($get)){
                                            if($_SESSION['level_id'] == 1){
                                            echo "{ label: '".addslashes(getField('name', $tbl_branch, $res->branch_id))."', y: $res->total },";
                                        }else{
                                                echo "{ label: '".addslashes(getField('name', $tbl_admin, $res->teacher_id))."', y: $res->total },";
                                            }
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
                text: "Subject Admitted Demo",
                fontFamily: "Arial",
                fontWeight: "bold",
                fontSize: 14
            },
            axisY: {
                includeZero: true,
                title: "Subject Admitted",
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
                indexLabel: "{y}",
                indexLabelFontSize: 16,
                indexLabelPlacement: "outside",
                fontFamily: "Arial",
                dataPoints: [
                    <?php
                        $month = date('m');
                        $year = date('Y');
                        if($_SESSION['level_id'] == 1){
                        $get = $obj->query("SELECT COUNT(*) AS total, t.branch_id FROM (
                                SELECT a.visit_id, b.branch_id
                                FROM $tbl_demo AS a
                                INNER JOIN $tbl_visit AS b ON a.visit_id = b.id
                                WHERE b.enrollment_counselor_date IS NOT NULL
                                $whr
                                -- GROUP BY a.visit_id
                            ) AS t
                            GROUP BY t.branch_id
                            ORDER BY total DESC
                            LIMIT 20
                        ",-1);
                        }else{
                        // $get = $obj->query("SELECT COUNT(*) AS total, t.teacher_id FROM (
                        //         SELECT a.visit_id, a.teacher_id
                        //         FROM $tbl_demo AS a
                        //         INNER JOIN $tbl_visit AS b ON a.visit_id = b.id
                        //         WHERE (b.inital_status=8 OR b.followup1_status=8 OR b.followup2_status=8  OR b.followup3_status=8 OR b.followup4_status=8 OR b.followup5_status=8 OR b.followup6_status=8 OR b.last_followup_status=8)
                        //         $whr
                        //         GROUP BY a.visit_id
                        //     ) AS t
                        //     GROUP BY t.teacher_id
                        //     ORDER BY total DESC
                        //     LIMIT 20
                        // ",-1);
                        $get = $obj->query("SELECT COUNT(a.id) AS total, a.teacher_id FROM $tbl_demo AS a INNER JOIN $tbl_visit AS b ON a.visit_id = b.id WHERE b.enrollment_counselor_date IS not NULL $whr GROUP BY a.teacher_id ORDER BY total DESC LIMIT 20", -1);
                        }
                        while($res = $obj->fetchNextObject($get)){
                            if($_SESSION['level_id'] == 1){
                                echo "{ label: '".addslashes(getField('name', $tbl_branch, $res->branch_id))."', y: $res->total },";
                            }else{
                                    echo "{ label: '".addslashes(getField('name', $tbl_admin, $res->teacher_id))."', y: $res->total },";
                                }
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
                text: "Subject Not Admitted Demo",
                fontFamily: "Arial",
                fontWeight: "bold",
                fontSize: 14
            },
            axisY: {
                includeZero: true,
                title: "Subject Not Admitted",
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
                indexLabel: "{y}",
                indexLabelFontSize: 16,
                indexLabelPlacement: "outside",
                fontFamily: "Arial",
                dataPoints: [
                    <?php
                        $month = date('m');
                        $year = date('Y');
                        if($_SESSION['level_id'] == 1){
                        $get = $obj->query("SELECT COUNT(*) AS total, t.branch_id FROM (
                                SELECT a.visit_id, b.branch_id
                                FROM $tbl_demo AS a
                                INNER JOIN $tbl_visit AS b ON a.visit_id = b.id
                                WHERE b.enrollment_counselor_date IS NULL
                                $whr
                                -- GROUP BY a.visit_id
                            ) AS t
                            GROUP BY t.branch_id
                            ORDER BY total DESC
                            LIMIT 20
                        ", -1);
                        // $get = $obj->query("SELECT COUNT(a.id) AS total, b.branch_id FROM $tbl_demo AS a INNER JOIN $tbl_visit AS b ON a.visit_id = b.id WHERE b.enrollment_counselor_date IS NULL $whr GROUP BY b.branch_id ORDER BY total DESC LIMIT 20", -1);
                        }else{
                        $get = $obj->query("SELECT COUNT(a.id) AS total, a.teacher_id FROM $tbl_demo AS a INNER JOIN $tbl_visit AS b ON a.visit_id = b.id WHERE b.enrollment_counselor_date IS NULL $whr GROUP BY a.teacher_id ORDER BY total DESC LIMIT 20", -1);
                        }
                        while($res = $obj->fetchNextObject($get)){
                            if($_SESSION['level_id'] == 1){
                                echo "{ label: '".addslashes(getField('name', $tbl_branch, $res->branch_id))."', y: $res->total },";
                            }else{
                                    echo "{ label: '".addslashes(getField('name', $tbl_admin, $res->teacher_id))."', y: $res->total },";
                                }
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