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
$_SESSION['status']=1;

if(isset($_GET['filter_end_date'])){
$whr="  and ($tbl_visit.inital_status=8 OR $tbl_visit.followup1_status=8 OR $tbl_visit.followup2_status=8  OR followup3_status=8   OR $tbl_visit.followup4_status=8  OR $tbl_visit.followup5_status=8  OR $tbl_visit.followup6_status=8 OR $tbl_visit.last_followup_status=8)";
$whr1="  and (a.inital_status=8 OR a.followup1_status=8 OR a.followup2_status=8  OR a.followup3_status=8   OR a.followup4_status=8  OR a.followup5_status=8  OR a.followup6_status=8 OR a.last_followup_status=8)";
$whr2="  and ($tbl_visit.inital_status=8 OR $tbl_visit.followup1_status=8 OR $tbl_visit.followup2_status=8  OR $tbl_visit.followup3_status=8   OR $tbl_visit.followup4_status=8  OR $tbl_visit.followup5_status=8  OR $tbl_visit.followup6_status=8 OR $tbl_visit.last_followup_status=8) and $tbl_visit.status=1";
}else{
    $whr="  and ($tbl_visit.inital_status=8 OR $tbl_visit.followup1_status=8 OR $tbl_visit.followup2_status=8  OR followup3_status=8   OR $tbl_visit.followup4_status=8  OR $tbl_visit.followup5_status=8  OR $tbl_visit.followup6_status=8 OR $tbl_visit.last_followup_status=8)";
    $whr1="  and (a.inital_status=8 OR a.followup1_status=8 OR a.followup2_status=8  OR a.followup3_status=8   OR a.followup4_status=8  OR a.followup5_status=8  OR a.followup6_status=8 OR a.last_followup_status=8)";
    $whr2="  and ($tbl_visit.inital_status=8 OR $tbl_visit.followup1_status=8 OR $tbl_visit.followup2_status=8  OR $tbl_visit.followup3_status=8   OR $tbl_visit.followup4_status=8  OR $tbl_visit.followup5_status=8  OR $tbl_visit.followup6_status=8 OR $tbl_visit.last_followup_status=8) and $tbl_visit.status=1";
}
$con='';
$con1='';
$todate = date('Y-m-d');
$mtodate = date('Y-m-d' , strtotime(' -1 Days'));
$branchid = '';

$tbl_visa_sub_type_join = " inner join $tbl_visa_sub_type as c on a.visa_sub_type=c.id";
$condition_of_visa_sub_type = " and c.enrollment_count=1";

$addtional_role = explode(',',$_SESSION['additional_role']);
if($_SESSION['level_id'] == '1' || $_SESSION['level_id'] == 14 || $_SESSION['level_id'] == 19 || in_array(6,$addtional_role) || $_SESSION['level_id'] == 9 || $_SESSION['level_id'] == 11 || in_array(1,$addtional_role) || in_array(4,$addtional_role)){
  if($_SESSION['level_id'] == 11 || in_array(1,$addtional_role) || $_SESSION['level_id'] == 14 || $_SESSION['level_id'] == 19 || $_SESSION['level_id'] == 9 || in_array(6,$addtional_role)  || in_array(4,$addtional_role)){
    $branchid = getField('branch_id',$tbl_admin,$_SESSION['sess_admin_id']);
    $whr .= " and $tbl_visit.branch_id in ($branchid)";
    $whr1 .= " and a.branch_id in ($branchid)";
    $branchids = explode(',',$branchid);
    if(count($branchids) == 1){
        $branchid = $branchids;
    }
  }
}else{
  $councellor_id = $_SESSION['sess_admin_id'];
  $whr .= " and FIND_IN_SET('$councellor_id', $tbl_visit.councellor_id) > 0";
  $whr1 .= " and FIND_IN_SET('$councellor_id', a.councellor_id) > 0";
}

if($_REQUEST['branch_id']){
  $branchArr = $_REQUEST['branch_id'];
  if(is_array($branchArr)){
  $branch_id = implode(',',$branchArr);
}else{
      $branch_id = $_REQUEST['branch_id'];
  }
  $whr .= " and $tbl_visit.branch_id in ($branch_id)";
  $whr1 .= " and a.branch_id in ($branch_id)";
}
if($_REQUEST['country_id']){
  $country_id = $_REQUEST['country_id'];
  $whr .= " and $tbl_visit.pre_country_id=$country_id";
  $whr1 .= " and a.pre_country_id=$country_id";
}

if($_REQUEST['councellor_id']){
  $councellor_id = $_REQUEST['councellor_id'];
  $whr .= " and FIND_IN_SET('$councellor_id', $tbl_visit.councellor_id) > 0";
  $whr1 .= " and FIND_IN_SET('$councellor_id', a.councellor_id) > 0";
}

if($_REQUEST['batch_id']){
  $batch_id = $_REQUEST['batch_id'];
  $whr .= " and FIND_IN_SET('$batch_id', $tbl_visit.batch_id) > 0";
  $whr1 .= " and FIND_IN_SET('$batch_id', a.batch_id) > 0";
}

if($_REQUEST['telecaller_id']){
  $telecaller_id = $_REQUEST['telecaller_id'];

  $con .= " inner join $tbl_lead as d on $tbl_visit.applicant_contact_no=d.applicant_contact_no or $tbl_visit.applicant_alternate_no = d.applicant_alternate_no or $tbl_visit.applicant_contact_no=d.applicant_alternate_no or $tbl_visit.applicant_alternate_no = d.applicant_contact_no";
  $con1 .= " inner join $tbl_lead as d on a.applicant_contact_no=d.applicant_contact_no or a.applicant_alternate_no = d.applicant_alternate_no or a.applicant_contact_no=d.applicant_alternate_no or a.applicant_alternate_no = d.applicant_contact_no";

  $whr .= " and ($tbl_visit.telecaller_id in ($telecaller_id) or d.crm_executive_id in ($telecaller_id))";
  $whr1 .= " and (a.telecaller_id in ($telecaller_id) or d.crm_executive_id in ($telecaller_id))";
}

if($_REQUEST['visa_type']){
  $visa_type = $_REQUEST['visa_type'];
  $whr .= " and FIND_IN_SET('$visa_type',$tbl_visit.visa_type)";
  $whr1 .= " and FIND_IN_SET('$visa_type',a.visa_type)";
}
if($_REQUEST['visa_source']){
  $visa_source = $_REQUEST['visa_source'];
  $whr .= " and $tbl_visit.source='$visa_source'";
  $whr1 .= " and a.source='$visa_source'";
}
if($_REQUEST['state_id']){
    $state_id = $_REQUEST['state_id'];
    $whr .= " and $tbl_visit.state_id=$state_id";
    $whr1 .= " and a.state_id=$state_id";
  }
  if($_REQUEST['city_id']){
    $city_id = $_REQUEST['city_id'];
    $whr .= " and $tbl_visit.city_id=$city_id";
    $whr1 .= " and a.city_id=$city_id";
  }
  if($_REQUEST['enquiry_type']){
    $enquiry_type = $_REQUEST['enquiry_type'];
    $whr .= " and $tbl_visit.enquiry_type='$enquiry_type'";
    $whr1 .= " and a.enquiry_type='$enquiry_type'";
  }
if($_REQUEST['filter_start_date'] && $_REQUEST['filter_end_date']){
  $filter_start_date = $_REQUEST['filter_start_date'];
  $filter_end_date = $_REQUEST['filter_end_date'];
  $whr .= " and date($tbl_visit.enrollment_counselor_date) >= '$filter_start_date' and date($tbl_visit.enrollment_counselor_date) <= '$filter_end_date'";
  $whr1 .= " and date(a.enrollment_counselor_date) >= '$filter_start_date' and date(a.enrollment_counselor_date) <= '$filter_end_date'";
}
if($_REQUEST['admission_type']){
    $admission_type = $_REQUEST['admission_type'];
    if($admission_type == 'Demo'){
        $con .= " INNER JOIN $tbl_demo as c on $tbl_visit.id = c.visit_id";
    }
    elseif($admission_type == 'Direct'){
        $con .= " LEFT JOIN $tbl_demo as c on $tbl_visit.id = c.visit_id";
        $whr .= " and c.id is null";
    }
}
if($_REQUEST['status']){
  $status = $_REQUEST['status'];
  if($status==1){
    $_SESSION['status']=1; 
    $stauscontent='Total Visits'; 
  }else if($status==2){
    $_SESSION['status']=2;
    $stauscontent='Intersted';
 
  }else if($status==3){
    $_SESSION['status']=3;
    $stauscontent='Not Intersted';
    
  }else if($status==4){
    $stauscontent='Admitted';
    $_SESSION['status']=4;
  }else if($status==5){
    $stauscontent='Not Admitted'; 
    $_SESSION['status']=5;
  }else if($status==6){
    $_SESSION['status']=6;
    $stauscontent='Pending Daily Follow Up';
 
  }else if($status==7){
    $_SESSION['status']=7;
    $stauscontent='Pending 1st Follow Up';
  
  }else if($status==8){
    $_SESSION['status']=8;
    $stauscontent='Pending 2nd Follow Up';
  }else if($status==9){
    $_SESSION['status']=9;
    $stauscontent='Pending 3rd Follow Up';
  }else if($status==10){
    $_SESSION['status']=10;
    $stauscontent='Pending Last Follow Up';
  }else if($status==11){
    $_SESSION['status']=11;
    $stauscontent='Partially Interested';
  }else if($status==12){
    $_SESSION['status']=12;
    $stauscontent='Highly Interested';
  }else{
    $_SESSION['status']=1;
    $stauscontent='';
  }
  
}


$_SESSION['whr'] = $whr;
$_SESSION['whr1'] = $whr1;
$_SESSION['con'] = $con;
$_SESSION['con1'] = $con1;
$_SESSION['whr2'] = $whr2;
$_SESSION['whr_new'] = $whr_new;
$_SESSION['whr_new1'] = $whr_new1;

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
                        <h5 class="txt-dark">View Admitted
                            <?php if($_REQUEST['status']){ echo "<span style='color:#2e0cdd;'>of ".$stauscontent."</span>"; } ?>
                        </h5>
                    </div>
                    <div class="breadcrumb-section col-lg-6 col-sm-8 col-md-8 col-xs-12">
                        <ol class="breadcrumb">
                            <li><a href="welcome.php">Dashboard</a></li>
                        </ol>
                    </div>
                </div>
                <form method="post" name="searchfrm" id="searchfrm" action="enrolled-list.php">
                    <div class="row">
                        <div class="col-sm-12">
                            <div class="panel panel-default card-view">
                                <div class="panel-wrapper">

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
                                            <select name="admission_type" id="admission_type"
                                                class="form-control form-select">
                                                <option value="">Select Admission Type</option>
                                                <option value="Demo"
                                                    <?php echo $_REQUEST['admission_type'] == 'Demo' ? 'selected' : ''  ?>>Demo</option>
                                                <option value="Direct"
                                                    <?php echo $_REQUEST['admission_type'] == 'Direct' ? 'selected' : ''  ?>>Direct</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <select name="enquiry_type" id="enquiry_type"
                                                class="form-control form-select">
                                                <option value="">Select Enquiry Type</option>
                                                <option value="Online"
                                                    <?php echo $_REQUEST['enquiry_type'] == 'Online' ? 'selected' : ''  ?>>
                                                    Online</option>
                                                <option value="Walkin"
                                                    <?php echo $_REQUEST['enquiry_type'] == 'Walkin' ? 'selected' : ''  ?>>
                                                    Walkin</option>
                                                <option value="Old Walkin"
                                                    <?php echo $_REQUEST['enquiry_type'] == 'Old Walkin' ? 'selected' : ''  ?>>
                                                    Old Walkin</option>
                                            </select>
                                        </div>
                                    </div>


                                    <?php
                                    if($_SESSION['level_id'] == 1 || $_SESSION['level_id'] == 19){
                                    ?>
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
                          $clSql = $obj->query("select * from $tbl_admin where status=1 and level_id=4 $whrr order by name",-1);
                        }else{
                          $clSql = $obj->query("select * from $tbl_admin where status=1 and level_id=4  order by name",-1);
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
                                    <?php } ?>

                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <select name="telecaller_id" id="telecaller_id" class="form-control">
                                                <option value="">CRM Executive</option>
                                                <?php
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
                          $clSql = $obj->query("select * from $tbl_admin where status=1 and level_id in (4,9) $whrr order by name",-1);
                        }else{
                          $clSql = $obj->query("select * from $tbl_admin where status=1 and level_id in (4,9) order by name",-1);
                        }
                          while($clResult = $obj->fetchNextObject($clSql)){?>
                                                <option value="<?php echo $clResult->id; ?>"
                                                    <?php if($_REQUEST['telecaller_id']==$clResult->id){?> selected
                                                    <?php } ?>><?php echo $clResult->name; ?></option>
                                                <?php }
                        ?>
                                            </select>
                                        </div>
                                    </div>

                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <select name="state_id" id="state_id" class="form-control">
                                                <option value="">Select State</option>
                                                <?php
                        $sSql = $obj->query("select * from $tbl_location_states where 1=1 and status=1 order by name asc");
                        while($sResult = $obj->fetchNextObject($sSql)){?>
                                                <option value="<?php echo $sResult->id; ?>"
                                                    <?php if($_REQUEST['state_id']==$sResult->id){?> selected
                                                    <?php } ?>><?php echo $sResult->name; ?></option>
                                                <?php } ?>
                                            </select>
                                        </div>
                                    </div>


                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <select name="city_id" id="city_id" class="form-control">
                                                <option value="">Select District</option>
                                                <?php
                                                    if($_REQUEST['state_id']){
                                                    $iSql = $obj->query("select * from $tbl_location_cities where 1=1 and status=1 and state_id='".$_REQUEST['state_id']."' order by name asc");
                                                    while($iResult = $obj->fetchNextObject($iSql)){?>
                                                <option value="<?php echo $iResult->id; ?>"
                                                    <?php if($_REQUEST['city_id']==$iResult->id){?> selected <?php } ?>>
                                                    <?php echo $iResult->name; ?></option>
                                                <?php } 
                                                  } ?>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <select class="form-control" id="visa_source" name="visa_source">
                                                <option value="">Source Type</option>
                                                <option value="Youtube" <?php if($_REQUEST['visa_source']=='Youtube'){?>
                                                    selected <?php }?>>Youtube</option>
                                                <option value="Facebook"
                                                    <?php if($_REQUEST['visa_source']=='Facebook'){?> selected
                                                    <?php }?>>Facebook</option>
                                                <option value="Instagram"
                                                    <?php if($_REQUEST['visa_source']=='Instagram'){?> selected
                                                    <?php }?>>Instagram</option>
                                                <option value="Google" <?php if($_REQUEST['visa_source']=='Google'){?>
                                                    selected <?php }?>>Google</option>
                                                <option value="Website" <?php if($_REQUEST['visa_source']=='Website'){?>
                                                    selected <?php }?>>Website</option>
                                                <option value="Hoarding/Banner"
                                                    <?php if($_REQUEST['visa_source']=='Hoarding/Banner'){?> selected
                                                    <?php }?>>Hoarding/Banner</option>
                                                <option value="Friends" <?php if($_REQUEST['visa_source']=='Friends'){?>
                                                    selected <?php }?>>Friends</option>
                                                <option value="Paper Ad"
                                                    <?php if($_REQUEST['visa_source']=='Paper Ad'){?> selected
                                                    <?php }?>> Newspaper Advertisement</option>
                                                <option value="Seminar" <?php if($_REQUEST['visa_source']=='Seminar'){?>
                                                    selected <?php }?>>Seminar</option>
                                                <option value="Relatives"
                                                    <?php if($_REQUEST['visa_source']=='Relatives'){?> selected
                                                    <?php }?>> Relatives</option>
                                                <option value="Seminar/Education Fair"
                                                    <?php if($_REQUEST['visa_source']=='Seminar/Education Fair'){?>
                                                    selected <?php }?>> Seminar/Education Fair</option>
                                                <option value="Direct Visit"
                                                    <?php if($_REQUEST['visa_source']=='Direct Visit'){?> selected
                                                    <?php }?>> Direct Visit</option>
                                                <option value="Recommend by other Consultant"
                                                    <?php if($_REQUEST['visa_source']=='Recommend by other Consultant'){?>
                                                    selected <?php }?>> Recommend by other Consultant</option>
                                                <option value="Telecalling"
                                                    <?php if($_REQUEST['visa_source']=='Telecalling'){?> selected
                                                    <?php }?>> Telecalling</option>
                                                <option value="Marketing Executive"
                                                    <?php if($_REQUEST['visa_source']=='Marketing Executive'){?>
                                                    selected <?php }?>> Marketing Executive</option>
                                            </select>
                                        </div>
                                    </div>
                                      <?php
                                    if($_SESSION['level_id'] == 1 || $_SESSION['level_id'] == 4 || $_SESSION['level_id'] == 19){
                                    ?>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <select name="batch_id" id="batch_id" class="form-control"
                                                onchange="submit()">
                                                <option value="">Select Batch</option>
                                                <?php
                                                $wher = '';
                                                if($_SESSION['level_id'] == '4' || $_SESSION['level_id'] == '19'){
                                                    $branchid = getField('branch_id',$tbl_admin,$_SESSION['sess_admin_id']);
                                                    $wher .= " and FIND_IN_SET($branchid, a.branch_id)";
                                                }
                                                
                                                if($_REQUEST['branch_id']){
                                                    $branchid = implode(',', $branchArr);
                                                    $wher .= " and a.branch_id in ($branchid)";
                                                }
                                                $get = $obj->query("SELECT a.* FROM $tbl_batch as a inner join $tbl_batch_teacher as b on a.id=b.batch_id where b.status='Start Batch' $wher group by a.id");
                                                while($res = $obj->fetchNextObject($get)){
                                                    ?>
                                                <option value="<?=$res->id?>"
                                                    <?=$_REQUEST['batch_id'] == $res->id ? 'selected' : ''?>>
                                                    <?=$res->batch_name?>
                                                </option>
                                                <?php } ?>
                                            </select>
                                        </div>
                                    </div>
                                    <?php } ?>


                                    <div class="col-md-2">
                                        <div class="form-group">
                                            <input type="text" name="filter_start_date" id="filter_start_date"
                                                class="form-control" style="height: 36px;"
                                                value="<?php echo $_REQUEST['filter_start_date']; ?>"
                                                placeholder="Admission Start Date" onfocus="(this.type='date')"
                                                onblur="(this.type='text')">
                                        </div>
                                    </div>

                                    <div class="col-md-2">
                                        <div class="form-group">
                                            <input type="text" name="filter_end_date" id="filter_end_date"
                                                class="form-control" style="height: 36px;"
                                                value="<?php echo $_REQUEST['filter_end_date']; ?>"
                                                placeholder="Admission End Date" onfocus="(this.type='date')"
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

                                </div>
                            </div>
                        </div>
                    </div>

                </form>

                <div class="row">
                    <div class="col-sm-12">
                        <div class="panel panel-default card-view">
                            <div class="panel-wrapper collapse in">
                                <div class="panel-body">
                                    <div class="table-wrap">
                                        <div class="row">
                                        </div>
                                        <div class="table-responsive">
                                            <table id="ApplicationList" class="table table-hover display pb-30">
                                                <thead>
                                                    <tr>
                                                        <th>ID</th>
                                                        <th>Date</th>
                                                        <th>Name</th>
                                                        <th>Father Name</th>
                                                        <th>Contact</th>
                                                        <th>Exam Type</th>
                                                        <?php
                                                        if($_SESSION['level_id'] == 1){ ?>
                                                        <th>Source</th>
                                                        <th>Branch</th>
                                                        <?php } ?>
                                                        <th>Counsellor</th>
                                                        <th>Telecaller</th>
                                                        <th>Status</th>
                                                        <th>Batch</th>
                                                        <th>Icard</th>
                                                        <th>Transfer</th>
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



    <div class="modal fade payNow" id="exampleModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
        aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content" style="background-color: #fffee0;">
                <div class="modal-header bg-white">
                    <h5 class="modal-title pull-left" id="exampleModalLabel">Pay Now</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form action="add-fee.php" method="get">
                    <div class="modal-body" style="text-align: center;">
                        <input type="hidden" class="form-control" id="get_id" name="id" required>
                        <input type="hidden" class="form-control" id="get_type" name="type" value="Registration"
                            required>
                        <center>
                            <div class="row ">
                                <div class="style-radio col-md-3 col-md-offset-2">
                                    <input type="radio" name="types" id="registration" value="Registration"
                                        onchange="change_radio(this.value)" required>
                                    <label for="registration">Registration</label>
                                </div>
                                <div class="col-md-1" style="padding: 1rem"> or</div>
                                <div class="style-radio col-md-3">
                                    <input type="radio" name="types" id="enroll" value="Enrollment"
                                        onchange="change_radio(this.value)" required>
                                    <label for="enroll">Enrollment</label>
                                </div>
                            </div>
                        </center>
                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-primary rounded">Pay Now</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <div class="modal fade" id="change_image" tabindex="-1" role="dialog" aria-labelledby="applicationPassModalLabeladd"
        aria-hidden="true">
        <div class="modal-dialog" role="document">

            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span
                            aria-hidden="true">×</span></button>
                    <h5 class="modal-title" id="applicationPassModalLabeladd">Update Image</h5>
                </div>
                <form method="post" action="controller.php" enctype="multipart/form-data">
                    <input type="hidden" name="id" id="change_image_id">
                    <div class="modal-body">
                        <div class="form-group">
                            <input type="hidden" name="visit_id" id="visit_id" class="form-control">
                            <input type="file" name="image" id="image" class="form-control" accept="image/*">
                            <span id="err_university_id_pass" style="color:red;"></span>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                        <button type="submit" name='submit_change_image' class="btn btn-primary">Submit</button>
                    </div>
                </form>

            </div>
        </div>
    </div>
    <div class="modal fade" id="transfer" tabindex="-1" role="dialog" aria-labelledby="applicationPassModalLabeladd"
        aria-hidden="true">
        <div class="modal-dialog" role="document">

            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span
                            aria-hidden="true">×</span></button>
                    <h5 class="modal-title" id="applicationPassModalLabeladd">Transfer Student</h5>
                </div>
                <form method="post" action="controller.php" enctype="multipart/form-data">
                    <input type="hidden" name="id" id="change_image_id">
                    <div class="modal-body">
                        <div class="form-group">
                            <input type="hidden" name="visit_id" id="transfer_id" class="form-control">
                            <select name="branch_to" class="form-control" required>
                                <option value="">Select Transfer Branch</option>
                                <?php
                                   $branchSql = $obj->query("select * from $tbl_branch where status=1");
                                   while($branchResult = $obj->fetchNextObject($branchSql)){?>
                                <option value="<?php echo $branchResult->id; ?>"><?php echo $branchResult->name; ?>
                                </option>
                                <?php }?>
                            </select>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                        <button type="submit" name='submit_transfer_visit' class="btn btn-primary">Submit</button>
                    </div>
                </form>

            </div>
        </div>
    </div>
    <div class="modal fade" id="update_batch" tabindex="-1" role="dialog" aria-labelledby="applicationPassModalLabeladd"
        aria-hidden="true">
        <div class="modal-dialog" role="document">

            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span
                            aria-hidden="true">×</span></button>
                    <h5 class="modal-title" id="applicationPassModalLabeladd">Update Batch</h5>
                </div>
                <form method="post" action="controller.php" enctype="multipart/form-data">
                    <input type="hidden" name="id" id="update_batch_id">
                    <div class="modal-body">
                        <div class="form-group">
                            <select name="batch_id[]" multiple id="update_batchs" class="form-control" style="width:100%" required></select>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                        <button type="submit" name='submit_transfer_batch' class="btn btn-primary">Submit</button>
                    </div>
                </form>

            </div>
        </div>
    </div>
    <?php include("footer.php"); ?>
    <script src="js/select2.full.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.2.2/js/dataTables.buttons.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.2.2/js/buttons.flash.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.2.2/js/buttons.html5.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.2.2/js/buttons.print.min.js"></script>
    <script type="text/javascript">
    $(".select2").select2({
        placeholder: "All Branch",
        allowClear: true
    });
    $("#update_batchs").select2({
        placeholder: "All Batch",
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
                    "aTargets": [0, 1, 2, 3, 4]
                },
                {
                    "bSearchable": false,
                    "aTargets": [0, 1, 2, 3, 4]
                }
            ],
            "ajax": {
                url: "enrolled-list-ajax.php",
                type: "post",
                error: function() {
                    $(".product-grid-error").html("");
                    $("#product-grid").append(
                        '<tbody class="product-grid-error"><tr><th colspan="3">No data found in the server</th></tr></tbody>'
                    );
                    $("#product-grid_processing").css("display", "none");
                }
            }
            <?php
        if($_SESSION['level_id'] == 1){
        ?>,
            "dom": '<"top"lfB>rt<"bottom"ip><"clear">', // Include this line to add the buttons container
            "buttons": [{
                extend: 'csvHtml5',
                text: 'Download CSV',
                title: 'Visit List',
                exportOptions: {
                    columns: ':not(:last-child):not(:nth-last-child(2)):not(:nth-last-child(3))' // Exclude last three columns
                }
            }]
            <?php } ?>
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
    $("#state_id").change(function() {
        $("#searchfrm").submit();
    })
    $("#city_id").change(function() {
        $("#searchfrm").submit();
    })
    $("#enquiry_type").change(function() {
        $("#searchfrm").submit();
    })
    $("#admission_type").change(function() {
        $("#searchfrm").submit();
    })


    function getAppRecord(status) {
        $('#searchfrm').append('<input name="status" value="' + status + '" type="hidden"/>');
        $("#searchfrm").submit();
    }
    </script>
    <script>
    function get_modal(id) {
        $("#get_id").val(id);
        $("#exampleModal").modal('show');
    }

    function change_radio(val) {
        $("#get_type").val(val);
        $("#exampleModal").modal('show');
    }
    </script>
    <script src="js/change-status.js"></script>
    <script>
    function warning(url) {
        Swal.fire({
            title: "Are you sure?",
            text: "Do you want to claim it?",
            icon: "warning",
            showCancelButton: true,
            confirmButtonColor: "#3085d6",
            cancelButtonColor: "#d33",
            confirmButtonText: "Yes",
            cancelButtonText: "No"
        }).then((result) => {
            if (result.isConfirmed) {
                window.location.href = url;
            }
        });
    }
    </script>
    <script>
    function expected_enrollment(id) {
        $.ajax({
            method: "post",
            url: "controller.php",
            data: {
                expected_enrollment: id
            },
            success: function(data) {
                $("#expected_enrollment").modal('show');
                $("#visit_id").val(id);
                $("#expected_enrollment_date").val(data);
            }
        })
    }
    </script>
    <script>
    function change_image(id) {
        $("#change_image").modal('show');
        $("#change_image_id").val(id);
    }
    </script>
    <script>
    function update_full_payment(id) {
        Swal.fire({
            title: "Are you sure?",
            text: "Has the full payment been done?",
            icon: "warning",
            showCancelButton: true,
            confirmButtonColor: "#3085d6",
            cancelButtonColor: "#d33",
            confirmButtonText: "Yes",
            cancelButtonText: "No"
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    method: "post",
                    url: "controller.php",
                    data: {
                        update_full_payment: id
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
    function transfer(id) {
        $("#transfer").modal('show');
        $("#transfer_id").val(id);
    }
    </script>
    <script>
    function update_batch(id) {
        $.ajax({
            method: "post",
            url: "controller.php",
            data: {
                get_batch_by_branch: id
            },
            success: function(data) {
                $("#update_batch").modal('show');
                $("#update_batch_id").val(id);
                $("#update_batchs").html(data);
            }
        })
    }
    </script>
</body>

</html>