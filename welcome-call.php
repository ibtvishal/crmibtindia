<?php 
ob_start(); 
session_start();
include('include/config.php');
include("include/functions.php");
validate_user();
$_SESSION['whr1']='';

$todate = date('Y-m-d');
$mtodate = date('Y-m-d' , strtotime(' -1 Days'));
$branchid = '';
$whr1 = " and enrollment_counselor!='0' and enrollment_counselor_date >= '2025-07-01'";

if($_SESSION['level_id'] == 4){
  $councellor_id = $_SESSION['sess_admin_id'];
  $whr1 .= " and FIND_IN_SET('$councellor_id', a.councellor_id) > 0";
}
if($_SESSION['level_id'] == 19 || $_SESSION['level_id'] == 20){
  $branchid = getField('branch_id',$tbl_admin,$_SESSION['sess_admin_id']);
  $whr1 .= " and a.branch_id in ($branchid)";
}

if($_REQUEST['branch_id']){
  $branchArr = $_REQUEST['branch_id'];
  if(is_array($branchArr)){
  $branch_id = implode(',',$branchArr);
}else{
      $branch_id = $_REQUEST['branch_id'];
  }
  $whr1 .= " and a.branch_id in ($branch_id)";
}
if($_REQUEST['country_id']){
  $country_id = $_REQUEST['country_id'];
  $whr1 .= " and a.pre_country_id=$country_id";
}

if($_REQUEST['councellor_id']){
  $councellor_id = $_REQUEST['councellor_id'];
  $whr1 .= " and FIND_IN_SET('$councellor_id', a.councellor_id) > 0";
}

if($_REQUEST['batch_id']){
  $batch_id = $_REQUEST['batch_id'];
  $whr1 .= " and FIND_IN_SET('$batch_id', a.batch_id) > 0";
}

if($_REQUEST['visa_type']){
  $visa_type = $_REQUEST['visa_type'];
  $whr1 .= " and FIND_IN_SET('$visa_type',a.visa_type)";
}
if($_REQUEST['visa_source']){
  $visa_source = $_REQUEST['visa_source'];
  $whr1 .= " and a.source='$visa_source'";
}
if($_REQUEST['state_id']){
    $state_id = $_REQUEST['state_id'];
    $whr1 .= " and a.state_id=$state_id";
  }
  if($_REQUEST['city_id']){
    $city_id = $_REQUEST['city_id'];
    $whr1 .= " and a.city_id=$city_id";
  }
  if($_REQUEST['enquiry_type']){
    $enquiry_type = $_REQUEST['enquiry_type'];
    $whr1 .= " and a.enquiry_type='$enquiry_type'";
  }
  if($_REQUEST['welcome_call_status']){
    $welcome_call_status = $_REQUEST['welcome_call_status'];
    if($welcome_call_status == 'Pending'){
      $whr1 .= " and (a.welcome_call_status is null or a.welcome_call_status='')";
    }else{
        $whr1 .= " and a.welcome_call_status='$welcome_call_status'";
    }
  }
if($_REQUEST['filter_start_date'] && $_REQUEST['filter_end_date']){
  $filter_start_date = $_REQUEST['filter_start_date'];
  $filter_end_date = $_REQUEST['filter_end_date'];
  $whr1 .= " and date(a.enrollment_counselor_date) >= '$filter_start_date' and date(a.enrollment_counselor_date) <= '$filter_end_date'";
}

$_SESSION['whr1'] = $whr1;

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <?php include('head.php'); ?>
</head>
<style type="text/css">
:root {
    --color-dark: #000000;
    --color-graydark: #222428;
    --color-graylight: #e2e6e9;
    --color-yellow: #ffc700;
}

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

.rating-options {
    --icon-size: 25px;
    display: flex;
    gap: 20px;
}

.rating-options label svg {
    display: block;
    width: var(--icon-size);
    height: var(--icon-size);
    fill: light-dark(var(--color-graydark), var(--color-graylight));
    transition: color 0.2s ease-in-out, transform 0.2s ease-in-out;
}

.rating-options [type="radio"]:checked:is(:focus-visible)+label {
    outline: 1px dotted light-dark(var(--color-graydark), var(--color-graylight));
}

.rating-options label:hover svg {
    transform: scale(1.4);
    cursor: pointer;
}

/* a label which is being hovered on */
.rating-options label:hover svg,
/* labels which are previous siblings of a hovered label */
.rating-options label:has(~ label:hover) svg,
/* the label which is the next sibling of a checked radio */
.rating-options [type='radio']:checked+label svg,
/* labels which are previous siblings of a checked radio button */
.rating-options:has([type='radio']:checked) label:has(~ [type='radio']:checked) svg {
    fill: var(--color-yellow);
}

.visually-hidden {
    border: 0;
    clip: rect(0 0 0 0);
    height: 0;
    margin: 0;
    overflow: hidden;
    padding: 0;
    position: absolute;
    width: 1px;
    white-space: nowrap;
}

.text-center {
    display: flex;
    gap: 10px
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
                        <h5 class="txt-dark">Welcome Call
                            <?php if($_REQUEST['status']){ echo "<span style='color:#2e0cdd;'>of ".$stauscontent."</span>"; } ?>
                        </h5>
                    </div>
                    <div class="breadcrumb-section col-lg-6 col-sm-8 col-md-8 col-xs-12">
                        <ol class="breadcrumb">
                            <li><a href="welcome.php">Dashboard</a></li>
                        </ol>
                    </div>
                </div>
                <form method="post" name="searchfrm" id="searchfrm" action="">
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
                                    <?php
                                        if($_SESSION['level_id'] == 1){
                                    ?>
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

                                    <?php } ?>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <select class="form-control" id="welcome_call_status"
                                                name="welcome_call_status">
                                                <option value="">Select Call Status</option>
                                                <option value="Pending"
                                                    <?php if($_REQUEST['welcome_call_status']=='Pending'){?>selected
                                                    <?php }?>>Pending</option>
                                                <option value="Completed"
                                                    <?php if($_REQUEST['welcome_call_status']=='Completed'){?>selected
                                                    <?php }?>>Completed</option>
                                                <option value="Not Completed"
                                                    <?php if($_REQUEST['welcome_call_status']=='Not Completed'){?>selected
                                                    <?php }?>>Not Completed</option>
                                            </select>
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
                                                        <th>Admission Date</th>
                                                        <th>Name</th>
                                                        <th>Father Name</th>
                                                        <th>Contact</th>
                                                        <th>Exam Type</th>
                                                        <th>Branch</th>
                                                        <th>Counsellor</th>
                                                        <th>Welcome Call</th>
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

    <div class="modal fade" id="detailModala" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span
                            aria-hidden="true">×</span></button>
                    <h5 class="modal-title" id="exampleModalLabel1">Details</h5>
                </div>
                <div class="modal-body">
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>Called Date & Time</th>
                                <th>Called By</th>
                                <th>Status</th>
                                <th>Message</th>
                                <th>Remark</th>
                                <th>Issue</th>
                                <th>Counsellor Rating</th>
                                <th>Final Remark</th>
                            </tr>
                        </thead>
                        <tbody id="detailDatas"></tbody>
                    </table>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                    <button type="button" id="btnSubmit" class="btn btn-primary">Submit</button>
                </div>
            </div>

        </div>
    </div>
    <div class="modal fade" id="connectedCall" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content" style="background-color: #fffee0;">
                <div class="modal-header bg-white">
                    <h5 class="modal-title pull-left" id="exampleModalLabel">Call Connected</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form action="controller.php" method="post" class="bg-white" id="connectedCallForm">
                    <div class="modal-body" style="text-align: left;">
                        <input type="hidden" class="form-control" id="get_id" name="id" required>
                        <table class="table table-bordered align-middle best-checklist-table">
                            <thead class="table-light sticky-header">
                                <tr>
                                    <th style="width:40%">CHECK LIST</th>
                                    <th style="width:20%">STATUS</th>
                                    <th style="width:40%">REMARKS</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr class="best-row">
                                    <td><span class="checklist-icon"><i class="bi bi-journal-check"></i></span> Test
                                        Series</td>
                                    <td>
                                        <div class="text-center">
                                            <div class="form-check form-check-inline">
                                                <input class="form-check-input best-radio" type="radio"
                                                    name="checklist['test_series']" id="testSeriesDone" value="Done"
                                                    onchange="get_validate(this.value, 'testSeriesRemark')" required>
                                                <label class="form-check-label" for="testSeriesDone">Yes</label>
                                            </div>
                                            <div class="form-check form-check-inline">
                                                <input class="form-check-input best-radio" type="radio"
                                                    name="checklist['test_series']" id="testSeriesNotDone"
                                                    value="Not Done"
                                                    onchange="get_validate(this.value, 'testSeriesRemark')" required>
                                                <label class="form-check-label" for="testSeriesNotDone">No</label>
                                            </div>
                                        </div>
                                    </td>
                                    <td><input type="text" class="form-control best-input" name="remark['test_series']"
                                            id="testSeriesRemark" placeholder="Enter Remarks"></td>
                                </tr>
                                <tr class="best-row">
                                    <td><span class="checklist-icon"><i class="bi bi-book"></i></span> Books</td>
                                    <td>
                                        <div class="text-center">
                                            <div class="form-check form-check-inline">
                                                <input class="form-check-input best-radio" type="radio"
                                                    name="checklist['book']" id="booksDone" value="Done"
                                                    onchange="get_validate(this.value, 'booksRemark')" required>
                                                <label class="form-check-label" for="booksDone">Yes</label>
                                            </div>
                                            <div class="form-check form-check-inline">
                                                <input class="form-check-input best-radio" type="radio"
                                                    name="checklist['book']" id="booksNotDone" value="Not Done"
                                                    onchange="get_validate(this.value, 'booksRemark')" required>
                                                <label class="form-check-label" for="booksNotDone">No</label>
                                            </div>
                                        </div>
                                    </td>
                                    <td><input type="text" class="form-control best-input" name="remark['book']"
                                            id="booksRemark" placeholder="Enter Remarks"></td>
                                </tr>
                                <tr class="best-row">
                                    <td><span class="checklist-icon"><i class="bi bi-receipt"></i></span> Fee Slip</td>
                                    <td class="">
                                        <div class="text-center">
                                            <div class="form-check form-check-inline">
                                                <input class="form-check-input best-radio" type="radio"
                                                    name="checklist['fee_slip']" id="feeSlipDone" value="Done"
                                                    onchange="get_validate(this.value, 'feeSlipRemark')" required>
                                                <label class="form-check-label" for="feeSlipDone">Yes</label>
                                            </div>
                                            <div class="form-check form-check-inline">
                                                <input class="form-check-input best-radio" type="radio"
                                                    name="checklist['fee_slip']" id="feeSlipNotDone" value="Not Done"
                                                    onchange="get_validate(this.value, 'feeSlipRemark')" required>
                                                <label class="form-check-label" for="feeSlipNotDone">No</label>
                                            </div>
                                        </div>
                                    </td>
                                    <td><input type="text" class="form-control best-input" name="remark['fee_slip']"
                                            id="feeSlipRemark" placeholder="Enter Remarks"></td>
                                </tr>
                                <tr class="best-row">
                                    <td><span class="checklist-icon"><i class="bi bi-card-checklist"></i></span> LMC
                                    </td>
                                    <td class="">
                                        <div class="text-center">
                                            <div class="form-check form-check-inline">
                                                <input class="form-check-input best-radio" type="radio"
                                                    name="checklist['lmc']" id="lmcDone" value="Done"
                                                    onchange="get_validate(this.value, 'lmcRemark')" required>
                                                <label class="form-check-label" for="lmcDone">Yes</label>
                                            </div>
                                            <div class="form-check form-check-inline">
                                                <input class="form-check-input best-radio" type="radio"
                                                    name="checklist['lmc']" id="lmcNotDone" value="Not Done"
                                                    onchange="get_validate(this.value, 'lmcRemark')" required>
                                                <label class="form-check-label" for="lmcNotDone">No</label>
                                            </div>
                                        </div>
                                    </td>
                                    <td><input type="text" class="form-control best-input" name="remark['lmc']"
                                            id="lmcRemark" placeholder="Enter Remarks"></td>
                                </tr>
                            </tbody>
                        </table>
                        <div class="rating-options">
                            <p class="fw-bold">Counsellor Rating:</p>
                            <input type="radio" name="rating" class="visually-hidden" id="rating-1" value="1" required>
                            <label for="rating-1">
                                <svg xmlns="http://www.w3.org/2000/svg" role="img" viewBox="0 0 48 48" width="48"
                                    height="48">
                                    <title>1</title>
                                    <path
                                        d="M24 34.54 36.36 42l-3.27-14.06L44 18.49l-14.38-1.24L24 4l-5.62 13.25L4 18.49l10.91 9.45L11.64 42z">
                                    </path>
                                </svg>
                            </label>

                            <input type="radio" name="rating" class="visually-hidden" id="rating-2" value="2" required>
                            <label for="rating-2">
                                <svg xmlns="http://www.w3.org/2000/svg" role="img" viewBox="0 0 48 48" width="48"
                                    height="48">
                                    <title>2</title>
                                    <path
                                        d="M24 34.54 36.36 42l-3.27-14.06L44 18.49l-14.38-1.24L24 4l-5.62 13.25L4 18.49l10.91 9.45L11.64 42z">
                                    </path>
                                </svg>
                            </label>

                            <input type="radio" name="rating" class="visually-hidden" id="rating-3" value="3" required>
                            <label for="rating-3">
                                <svg xmlns="http://www.w3.org/2000/svg" role="img" viewBox="0 0 48 48" width="48"
                                    height="48">
                                    <title>3</title>
                                    <path
                                        d="M24 34.54 36.36 42l-3.27-14.06L44 18.49l-14.38-1.24L24 4l-5.62 13.25L4 18.49l10.91 9.45L11.64 42z">
                                    </path>
                                </svg>
                            </label>

                            <input type="radio" name="rating" class="visually-hidden" id="rating-4" value="4" required>
                            <label for="rating-4">
                                <svg xmlns="http://www.w3.org/2000/svg" role="img" viewBox="0 0 48 48" width="48"
                                    height="48">
                                    <title>4</title>
                                    <path
                                        d="M24 34.54 36.36 42l-3.27-14.06L44 18.49l-14.38-1.24L24 4l-5.62 13.25L4 18.49l10.91 9.45L11.64 42z">
                                    </path>
                                </svg>
                            </label>

                            <input type="radio" name="rating" class="visually-hidden" id="rating-5" value="5" required>
                            <label for="rating-5">
                                <svg xmlns="http://www.w3.org/2000/svg" role="img" viewBox="0 0 48 48" width="48"
                                    height="48">
                                    <title>5</title>
                                    <path
                                        d="M24 34.54 36.36 42l-3.27-14.06L44 18.49l-14.38-1.24L24 4l-5.62 13.25L4 18.49l10.91 9.45L11.64 42z">
                                    </path>
                                </svg>

                            </label>

                        </div>
                    </div>
                    <div class="col-md-12">
                        <input type="text" class="form-control best-input" name="final_remark"
                            placeholder="Enter Overall Remarks">
                    </div>
                    <div class="modal-footer mt-30">
                        <button type="submit" name="welcome_call_submit"
                            class="btn btn-success rounded w-100 py-2">Submit</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <div class="modal fade" id="notConnectedCall" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
        aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content" style="background-color: #fffee0;">
                <div class="modal-header bg-white">
                    <h5 class="modal-title pull-left" id="exampleModalLabel">Call Not Connected</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form action="controller.php" method="post" class="bg-white" id="connectedCallForm">
                    <div class="modal-body" style="text-align: left;">
                        <input type="hidden" class="form-control" id="get_ids" name="id" required>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Reason for not connected</label><br>
                            <div class="form-check form-check-inline">
                                <select name="remark" class="form-control" required>
                                    <option value="">Select Reason</option>
                                    <?php
                                                $sSql = $obj->query("select * from $tbl_visit_remarks_status where status=1 and stage_id='14'",-1); //die();
                                                while($sResult = $obj->fetchNextObject($sSql)){?>
                                    <option value="<?php echo $sResult->remarks; ?>"><?php echo $sResult->remarks; ?>
                                    </option>
                                    <?php } ?>
                                </select>
                            </div>
                            <div class="modal-footer">
                                <button type="submit" name="welcome_call_notcompleted_submit"
                                    class="btn btn-success rounded w-100 py-2">Submit</button>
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
                url: "welcome-call-ajax.php",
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
            "dom": '<"top"lfB>rt<"bottom"ip><"clear">',
            "buttons": [{
                extend: 'csvHtml5',
                text: 'Download CSV',
                title: 'Visit List',
                exportOptions: {
                    columns: ':not(:last-child):not(:nth-last-child(2)):not(:nth-last-child(3))'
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
    $("#welcome_call_status").change(function() {
        $("#searchfrm").submit();
    })


    function getAppRecord(status) {
        $('#searchfrm').append('<input name="status" value="' + status + '" type="hidden"/>');
        $("#searchfrm").submit();
    }
    </script>

    <script src="js/change-status.js"></script>



    <script>
    function changeCallStatus(status, id) {
        if (status == '') {
            alert('Please select call status');
            return false;
        }
        if (status == 1) {
            $("#connectedCall").modal('show');
            $("#get_id").val(id);
            return false;
        }
        if (status == 2) {
            $("#notConnectedCall").modal('show');
            $("#get_ids").val(id);
            return false;
        }
    }
    </script>
    <script>
    function get_validate(value, id) {
        if (value == 'Not Done') {
            $('#' + id).attr('required', true);
        } else {
            $('#' + id).attr('required', false);
        }
    }
    </script>
    <script>
    function getDetail(id) {
        $.ajax({
            type: "POST",
            url: "controller.php",
            data: {
                getAllWelcomeCallRecord: id
            },
            success: function(response) {
                $('#detailModala').modal('show');
                $('#detailDatas').html(response);
            }
        });
    }
    </script>
</body>

</html>