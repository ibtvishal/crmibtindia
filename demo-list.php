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

if($_SESSION['level_id'] == 19){
    $branchid = getField('branch_id',$tbl_admin,$_SESSION['sess_admin_id']);
    $whr .= " and b.branch_id in ($branchid)";
    $whr1 .= " and b.branch_id in ($branchid)";
}
if($_SESSION['level_id'] == 4){
    $councellor_id = $_SESSION['sess_admin_id'];
  $whr .= " and FIND_IN_SET('$councellor_id', b.councellor_id) > 0";
  $whr1 .= " and FIND_IN_SET('$councellor_id', b.councellor_id) > 0";
}
if($_SESSION['level_id'] == 2){
    $teacher_id = $_SESSION['sess_admin_id'];
  $whr .= " and a.teacher_id='$teacher_id'";
  $whr1 .= " and a.teacher_id='$teacher_id'";
}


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
  $whr1 .= " and date(a.date_time) >= '$filter_start_date' and date(a.date_time) <= '$filter_end_date'";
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
                        <h5 class="txt-dark">Manage Demos
                        </h5>
                    </div>
                    <div class="breadcrumb-section col-lg-6 col-sm-8 col-md-8 col-xs-12">
                        <ol class="breadcrumb">
                            <li><a href="welcome.php">Dashboard</a></li>
                        </ol>
                    </div>
                </div>
                <form method="post" name="searchfrm" id="searchfrm" action="demo-list.php">
                    <div class="row">
                        <div class="col-sm-12">
                            <div class="panel panel-default card-view">
                                <div class="panel-wrapper">
                                    <?php
                                    if($_SESSION['level_id'] == 1 || $_SESSION['level_id'] == 19){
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
                                                <?php }?>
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
                                    $clSql = $obj->query("select * from $tbl_admin where status=1 and level_id=2 $whrr order by name",-1);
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
                                    <?php } ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>

                <div class="row">
                    <h5
                        style="text-align: center; text-transform: none;margin-bottom: 10px;">
                        <span style="background: #4e9de6;color: white;padding: 5px;">Demo Stats</span></h5>
                </div>
                <div class="row" style="display: flex; justify-content: center; flex-wrap: wrap; gap: 20px;">
                    <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12">
                        <div class="panel panel-default card-view pa-0">
                            <div class="panel-wrapper collapse in">
                                <div class="panel-body pa-0">
                                    <div class="sm-data-box">
                                        <div class="container-fluid">
                                            <div class="row">
                                                <div class="col-xs-6 text-center pl-0 pr-0 data-wrap-left">
                                                    <a href="javascript:void(0)">
                                                        <span class="txt-dark block counter"><span class="counter-anim">
                                                                <?php
                                                                    $obj->query("select b.id from $tbl_demo as a inner join $tbl_visit as b on a.visit_id=b.id where 1=1 $whr group by a.visit_id",$debug=-1);
                                                                    $line131=$obj->numRows($sql);
                                                                    echo $line131;
                                                                    ?>
                                                            </span></span>
                                                        <span class="weight-500 uppercase-font block font-13">Total
                                                            Demo</span>
                                                    </a>
                                                </div>
                                                <div class="col-xs-6 text-center  pl-0 pr-0 data-wrap-right">
                                                    <i
                                                        class="icon-user-following data-right-rep-icon txt-light-grey"></i>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12">
                        <div class="panel panel-default card-view pa-0">
                            <div class="panel-wrapper collapse in">
                                <div class="panel-body pa-0">
                                    <div class="sm-data-box">
                                        <div class="container-fluid">
                                            <div class="row">
                                                <div class="col-xs-6 text-center pl-0 pr-0 data-wrap-left">
                                                    <a href="javascript:void(0)" onclick="getAppRecord('Pending')">
                                                        <span class="txt-dark block counter"><span class="counter-anim">
                                                                <?php
                                                                    $obj->query("select COUNT(a.id) as num_rows from $tbl_demo as a inner join $tbl_visit as b  on a.visit_id=b.id where 1=1 and a.accept_status=0 $whr group by a.visit_id",$debug=-1);
                                                                    $line13=$obj->numRows($sql);
                                                                    echo $line13;
                                                                    ?>
                                                            </span></span>
                                                        <span class="weight-500 uppercase-font block font-13">Pending
                                                            Demo</span>
                                                    </a>
                                                </div>
                                                <div class="col-xs-6 text-center  pl-0 pr-0 data-wrap-right">
                                                    <i
                                                        class="icon-user-following data-right-rep-icon txt-light-grey"></i>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12">
                        <div class="panel panel-default card-view pa-0">
                            <div class="panel-wrapper collapse in">
                                <div class="panel-body pa-0">
                                    <div class="sm-data-box">
                                        <div class="container-fluid">
                                            <div class="row">
                                                <div class="col-xs-6 text-center pl-0 pr-0 data-wrap-left">
                                                    <a href="javascript:void(0)" onclick="getAppRecord(1)">
                                                        <span class="txt-dark block counter"><span class="counter-anim">
                                                                <?php
                                                                    $obj->query("select COUNT(a.id) as num_rows from $tbl_demo as a inner join $tbl_visit as b  on a.visit_id=b.id where 1=1 and a.accept_status=1 $whr group by a.visit_id",$debug=-1);
                                                                    $line13=$obj->numRows($sql);
                                                                    echo $line13;
                                                                    ?>
                                                            </span></span>
                                                        <span class="weight-500 uppercase-font block font-13">Accepted
                                                            Demo</span>
                                                    </a>
                                                </div>
                                                <div class="col-xs-6 text-center  pl-0 pr-0 data-wrap-right">
                                                    <i
                                                        class="icon-user-following data-right-rep-icon txt-light-grey"></i>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <h5
                        style="text-align: center; text-transform: none;margin-bottom: 10px;">
                        <span style="background: #4e9de6;color: white;padding: 5px;">Demo Remark</span></h5>
                </div>
                <div class="row" style="display: flex; justify-content: center; flex-wrap: wrap; gap: 20px;">
                    <!-- <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12">
                        <div class="panel panel-default card-view pa-0">
                            <div class="panel-wrapper collapse in">
                                <div class="panel-body pa-0">
                                    <div class="sm-data-box">
                                        <div class="container-fluid">
                                            <div class="row">
                                                <div class="col-xs-6 text-center pl-0 pr-0 data-wrap-left">
                                                    <a href="javascript:void(0)" onclick="getAppRecord(4)">
                                                        <span class="txt-dark block counter"><span class="counter-anim">
                                                                <?php
                                                                    $obj->query("select a.id from $tbl_demo as a inner join $tbl_visit as b  on a.visit_id=b.id where 1=1 and a.status=1 $whr",$debug=-1);
                                                                    $line13=$obj->numRows($sql);
                                                                    echo $line13;
                                                                    ?>
                                                            </span></span>
                                                        <span class="weight-500 uppercase-font block font-13">Convinced
                                                            Demo</span>
                                                    </a>
                                                </div>
                                                <div class="col-xs-6 text-center  pl-0 pr-0 data-wrap-right">
                                                    <i
                                                        class="icon-user-following data-right-rep-icon txt-light-grey"></i>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div> -->
                    <!-- <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12">
                        <div class="panel panel-default card-view pa-0">
                            <div class="panel-wrapper collapse in">
                                <div class="panel-body pa-0">
                                    <div class="sm-data-box">
                                        <div class="container-fluid">
                                            <div class="row">
                                                <div class="col-xs-6 text-center pl-0 pr-0 data-wrap-left">
                                                    <a href="javascript:void(0)" onclick="getAppRecord(5)">
                                                        <span class="txt-dark block counter"><span class="counter-anim">
                                                                <?php
                                                                    $obj->query("select a.id from $tbl_demo as a inner join $tbl_visit as b  on a.visit_id=b.id where 1=1 and a.status=2 $whr",$debug=-1);
                                                                    $line13=$obj->numRows($sql);
                                                                    echo $line13;
                                                                    ?>
                                                            </span></span>
                                                        <span class="weight-500 uppercase-font block font-13">Not
                                                            Convinced
                                                            Demo</span>
                                                    </a>
                                                </div>
                                                <div class="col-xs-6 text-center  pl-0 pr-0 data-wrap-right">
                                                    <i
                                                        class="icon-user-following data-right-rep-icon txt-light-grey"></i>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div> -->
                    <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12">
                        <div class="panel panel-default card-view pa-0">
                            <div class="panel-wrapper collapse in">
                                <div class="panel-body pa-0">
                                    <div class="sm-data-box">
                                        <div class="container-fluid">
                                            <div class="row">
                                                <div class="col-xs-6 text-center pl-0 pr-0 data-wrap-left">
                                                    <a href="javascript:void(0)" onclick="getAppRecord(3)">
                                                        <span class="txt-dark block counter"><span class="counter-anim">
                                                                <?php
                                                                    $obj->query("select COUNT(b.id) as num_rows from $tbl_demo as a inner join $tbl_visit as b on a.visit_id=b.id where 1=1 and (b.inital_status=8 OR b.followup1_status=8 OR b.followup2_status=8  OR b.followup3_status=8 OR b.followup4_status=8 OR b.followup5_status=8 OR b.followup6_status=8 OR b.last_followup_status=8) $whr group by a.visit_id",$debug=-1);
                                                                    $line13=$obj->numRows($sql);
                                                                    echo $line13;
                                                                    ?>
                                                            </span></span>
                                                        <span class="weight-500 uppercase-font block font-13">Admitted
                                                            Demo</span>
                                                    </a>
                                                </div>
                                                <div class="col-xs-6 text-center  pl-0 pr-0 data-wrap-right">
                                                    <i
                                                        class="icon-user-following data-right-rep-icon txt-light-grey"></i>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12">
                        <div class="panel panel-default card-view pa-0">
                            <div class="panel-wrapper collapse in">
                                <div class="panel-body pa-0">
                                    <div class="sm-data-box">
                                        <div class="container-fluid">
                                            <div class="row">
                                                <div class="col-xs-6 text-center pl-0 pr-0 data-wrap-left">
                                                    <a href="javascript:void(0)" onclick="getAppRecord(8)">
                                                        <span class="txt-dark block counter"><span class="counter-anim">
                                                                <?php
                                                                    $obj->query("select COUNT(b.id) as num_rows from $tbl_demo as a inner join $tbl_visit as b on a.visit_id=b.id where 1=1 and enrollment_counselor_date is null and registration_by is not null $whr group by a.visit_id",$debug=-1);
                                                                    $line13s=$obj->numRows($sql);
                                                                    echo $line13s;
                                                                    ?>
                                                            </span></span>
                                                        <span class="weight-500 uppercase-font block font-13">Registered
                                                            Demo</span>
                                                    </a>
                                                </div>
                                                <div class="col-xs-6 text-center  pl-0 pr-0 data-wrap-right">
                                                    <i
                                                        class="icon-user-following data-right-rep-icon txt-light-grey"></i>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12">
                        <div class="panel panel-default card-view pa-0">
                            <div class="panel-wrapper collapse in">
                                <div class="panel-body pa-0">
                                    <div class="sm-data-box">
                                        <div class="container-fluid">
                                            <div class="row">
                                                <div class="col-xs-6 text-center pl-0 pr-0 data-wrap-left">
                                                    <a href="javascript:void(0)" onclick="getAppRecord(7)">
                                                        <span class="txt-dark block counter"><span class="counter-anim">
                                                                <?php
                                                                    echo $line131 - $line13;
                                                                    ?>
                                                            </span></span>
                                                        <span class="weight-500 uppercase-font block font-13">Not Admitted
                                                            Demo</span>
                                                    </a>
                                                </div>
                                                <div class="col-xs-6 text-center  pl-0 pr-0 data-wrap-right">
                                                    <i
                                                        class="icon-user-following data-right-rep-icon txt-light-grey"></i>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-sm-12">
                        <div class="panel panel-default card-view">
                            <div class="panel-wrapper collapse in">
                                <div class="panel-body">
                                    <div class="table-wrap">
                                        <div class="row">
                                            <div class="col-md-12r">Color Code: <span style="color:blue">
                                                    Registered</span>, <span style="color:green">
                                                    Admitted</span></div>
                                        </div>
                                        <div class="table-responsive">
                                            <table id="ApplicationList" class="table table-hover display  pb-30">
                                                <thead>
                                                    <tr>
                                                        <th>Demo Taken</th>
                                                        <?php
                                                        if($_SESSION['level_id'] == 1 || $_SESSION['level_id'] == 4 || $_SESSION['level_id'] == 19){
                                                        ?>
                                                        <th>Date</th>
                                                        <?php } ?>
                                                        <th>Name</th>
                                                        <th>Father Name</th>
                                                        <th>Mobile Number</th>
                                                        <?php
                                                        if($_SESSION['level_id'] == 1 || $_SESSION['level_id'] == 4 || $_SESSION['level_id'] == 19){
                                                        ?>
                                                        <th>Teacher</th>
                                                        <?php } ?>
                                                        <th>Subject</th>
                                                        <th>Exam Type</th>
                                                        <th>Exam Sub Type</th>
                                                        <th>Demo Date & Time</th>
                                                        <th>Demo Count</th>
                                                        <th>Counsellor</th>
                                                        <?php
                                                        if($_SESSION['level_id'] == 1 || $_SESSION['level_id'] == 4 || $_SESSION['level_id'] == 19){
                                                        ?>
                                                        <th>Status</th>
                                                        <?php } ?>
                                                        <th>Accept</th>
                                                        <?php
                                                        if($_SESSION['level_id'] == 1 || $_SESSION['level_id'] == 4){
                                                        ?>
                                                        <th>Action</th>
                                                        <?php } ?>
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
    </div>

    <div class="modal fade" id="show_popup" tabindex="-1" role="dialog" aria-labelledby="applicationPassModalLabeladd"
        aria-hidden="true">
        <div class="modal-dialog" role="document">

            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span
                            aria-hidden="true">×</span></button>
                    <h5 class="modal-title" id="applicationPassModalLabeladd">Enter Rejection Remark</h5>
                </div>
                <div class="modal-body custom-modal text-center">
                    <form action="controller.php" method="post">
                        <input type="hidden" id="demo_id" name="id">
                        <input type="text" class="form-control" placeholder="Enter Remark" name="remark" required>
                        <button type="submit" class="btn btn-primary mt-20"
                            name="submit_rejection_remark">Submit</button>
                    </form>
                </div>

            </div>
        </div>
    </div>
    <?php include("footer.php"); ?>
    <script src="js/select2.full.min.js"></script>
    <script type="text/javascript">
    $(".select2").select2({
        placeholder: "All Branch",
        allowClear: true
    });

    $(document).ready(function() {
        var dataTable = $('#ApplicationList').DataTable({
            "processing": true,
            "serverSide": true,
            "stateSave": false,
            "lengthMenu": [
                [50, 100, 500, 1000, 1500, 2000],
                [50, 100, 500, 1000, 1500, 2000]
            ],
            "pageLength": 50,
            "aoColumnDefs": [{
                    "bSortable": false,
                    "aTargets": [0, 1, 2, 3]
                },
                {
                    "bSearchable": false,
                    "aTargets": [0, 1, 2, 3]
                }
            ],
            "ajax": {
                url: "demo-list-ajax.php",
                type: "post",
                error: function() {
                    $(".product-grid-error").html("");
                    $("#product-grid").append(
                        '<tbody class="product-grid-error"><tr><th colspan="3">No data found in the server</th></tr></tbody>'
                    );
                    $("#product-grid_processing").css("display", "none");
                }
            },
        });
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
    <script src="js/change-status.js"></script>
    <script>
    function change_accept_status(id) {
        Swal.fire({
            title: "Are you sure?",
            html: "Are you sure the student is in the class for a demo? <br><span class='text-danger'>You can not undo this action</span>",
            icon: "question",
            showCancelButton: true,
            confirmButtonColor: "#3085d6",
            cancelButtonColor: "#d33",
            confirmButtonText: "Yes, Accept",
            cancelButtonText: 'No'
        }).then((result) => {
            if (result.isConfirmed) {
                window.location.href = "controller.php?accept_demo=" + id;
            }
            //  else {
            //     $("#demo_id").val(id);
            //     $("#show_popup").modal('show');
            // }
        });
    }
    </script>
    <script>
    function remark(val) {
        Swal.fire({
            title: "",
            text: val,
            confirmButtonColor: "#4E9DE6",
            confirmButtonText: "Close"
        });
    }
    </script>
    <script>
    function getAppRecord(status) {
        $('#searchfrm').append('<input name="status" value="' + status + '" type="hidden"/>');
        $("#searchfrm").submit();
    }
    </script>
</body>

</html>