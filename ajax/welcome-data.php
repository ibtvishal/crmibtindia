<?php
session_start(); 
include("../include/config.php");
include("../include/functions.php"); 
validate_user();
$today_date = date("Y-m-d");
$addtional_role = explode(',',$_SESSION['additional_role']);
$tbl_visa_sub_type_join = " inner join $tbl_visa_sub_type as c on a.visa_sub_type=c.id";
$condition_of_visa_sub_type = " and c.enrollment_count=1";
if(isset($_POST['today_performance'])){
                    ?>


<?php
                    if($_SESSION['level_id'] == 1 || $_SESSION['level_id'] == 9 || $_SESSION['level_id'] == 4){
                        $condition = '';
                        $condition1 = '';
                        $condition2 = '';
                        if($_SESSION['level_id'] == 9){
                            $condition .= " and a.crm_executive_id='".$_SESSION['sess_admin_id']."'";
                            $condition1 .= "   and a.crm_executive_id='".$_SESSION['sess_admin_id']."'";
                        }
                        if($_SESSION['level_id'] == 4){
                            $condition .= " and a.councellor_id='".$_SESSION['sess_admin_id']."'";
                            $condition1 .= "   and a.enrollment_counselor='".$_SESSION['sess_admin_id']."'";
                            $condition2 .= "   and a.registration_by='".$_SESSION['sess_admin_id']."'";
                        }
                        if($_POST['from_date'] != '' && $_POST['to_date'] != ''){
                            $condition .= " and date(a.cdate) between '{$_POST['from_date']}' and '{$_POST['to_date']}'";
                            $condition1 .= "  and date(a.enrollment_counselor_date) between '{$_POST['from_date']}' and '{$_POST['to_date']}'";
                            $condition2 .= "  and date(a.registration_date) between '{$_POST['from_date']}' and '{$_POST['to_date']}'";
                            $from_date = $_POST['from_date'];
                            $to_date = $_POST['to_date'];
                        }else{
                        $condition .= " and date(a.cdate)='$today_date'";
                        $condition1 .= "   and date(a.enrollment_counselor_date)='$today_date'";
                        $condition2 .= "   and date(a.registration_date)='$today_date'";
                        $from_date = date("Y-m-d");
                        $to_date = date("Y-m-d");
                        }
                        ?>
<div class="row">
    <h5 style="text-align: center; text-transform: none;margin-bottom: 10px;">
        <span style="background: #4e9de6;color: white;padding: 5px;"><?=$_POST['perform']?> Performance</span></h5>
        <?php
        if($_SESSION['level_id'] == 1 || $_SESSION['level_id'] == 9){
        ?>
    <div class="col-lg-3 col-md-2 col-sm-2 col-xs-12">
        <div class="panel panel-default card-view pa-0">
            <div class="panel-wrapper collapse in">
                <div class="panel-body pa-0">
        
                    <div class="sm-data-box">
                        <div class="container-fluid">
                            <div class="row">
                                <div class="col-xs-12 text-center pl-0 pr-0 data-wrap-left">
                                    <a href="javascript:void(0)">
                                        <span class="txt-dark block counter"><span class="">
                                                <?php
                                                                        $appsql1 = $obj->query("select COUNT(a.id) as total,a.branch_id from $tbl_lead as a where 1=1 $condition group by a.branch_id",$debug=-1);
                                                                        ?>
                                            </span></span>
                                        <span class="weight-500 uppercase-font block font-13">Leads</span>
                                    </a>
                                    <?php
                                                    $total = 0;
                                                    while($linem1=$obj->fetchNextObject($appsql1)){
                                                        $total += $linem1->total;
                                                        ?>
                                    <p style="cursor:pointer"
                                        onclick="go_urls('lead-list.php','<?=$linem1->branch_id?>','','<?=$from_date?>','<?=$to_date?>','show_admin_lead')">
                                        <?=getField('name',$tbl_branch,$linem1->branch_id)?> =>
                                        <?=$linem1->total?></p>
                                    <?php
                                                    }
                                                    ?>
                                    <p style="font-weight:bold">Total => <?=$total?></p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <?php } ?>
    <?php
        if($_SESSION['level_id'] == 1 || $_SESSION['level_id'] == 4){
        ?>
    <div class="col-lg-3 col-md-2 col-sm-2 col-xs-12">
        <div class="panel panel-default card-view pa-0">
            <div class="panel-wrapper collapse in">
                <div class="panel-body pa-0">
                    <div class="sm-data-box">
                        <div class="container-fluid">
                            <div class="row">
                                <div class="col-xs-12 text-center pl-0 pr-0 data-wrap-left">
                                    <a href="javascript:void(0)">
                                        <span class="txt-dark block counter"><span class="">
                                                <?php
                                                                        $appsql1 = $obj->query("select COUNT(a.id) as total,a.branch_id from $tbl_visit as a where 1=1  and a.enquiry_type!='Re-apply' $condition group by a.branch_id",$debug=-1);
                                                                        ?>
                                            </span></span>
                                        <span class="weight-500 uppercase-font block font-13">Visits</span>
                                    </a>
                                    <?php
                                                    $total = 0;
                                                    while($linem1=$obj->fetchNextObject($appsql1)){
                                                       $total += $linem1->total;
                                                        ?>
                                    <p style="cursor:pointer"
                                        onclick="go_urls('visit-list.php','<?=$linem1->branch_id?>','','<?=$from_date?>','<?=$to_date?>','show_admin_visit')">
                                        <?=getField('name',$tbl_branch,$linem1->branch_id)?> =>
                                        <?=$linem1->total?></p>
                                    <?php
                                                    }
                                                    ?>
                                    <p style="font-weight:bold">Total => <?=$total?></p>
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
                                    <a href="javascript:void(0)">
                                        <span class="txt-dark block counter"><span class="">
                                        <?php
                                $appsql1 = $obj->query("select COUNT(a.id) as total,a.branch_id from $tbl_visit as a where 1=1  $condition2 and registration_by is not null and enrollment_counselor_date is null group by a.branch_id",$debug=-1);
                                                                        ?>
                                            </span></span>
                                        <span class="weight-500 uppercase-font block font-13">Registration</span>
                                    </a>
                                    <?php
                                                    $total = 0;
                                                    while($linem1=$obj->fetchNextObject($appsql1)){
                                                        $total += $linem1->total;
                                                        ?>
                                    <p style="cursor:pointer" onclick="go_urls('manage-registration-fee.php','<?=$linem1->branch_id?>','','<?=$from_date?>','<?=$to_date?>','show_admin_registration')"><?=getField('name',$tbl_branch,$linem1->branch_id)?> =>
                                        <?=$linem1->total?></p>
                                    <?php
                                                    }
                                                    ?>
                                    <p style="font-weight:bold">Total => <?=$total?></p>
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
                                    <a href="javascript:void(0)">
                                        <span class="txt-dark block counter"><span class="">
                                                <?php
                                $appsql1 = $obj->query("select COUNT(a.id) as total,a.branch_id from $tbl_visit as a where 1=1  $condition1 and (a.inital_status=8 OR a.followup1_status=8 OR a.followup2_status=8  OR a.followup3_status=8 OR a.followup4_status=8 OR a.followup5_status=8 OR a.followup6_status=8 OR a.last_followup_status=8) group by a.branch_id",$debug=-1);
                                                                        ?>
                                            </span></span>
                                        <span class="weight-500 uppercase-font block font-13">Admission</span>
                                    </a>
                                    <?php
                                                    $total = 0;
                                                    while($linem1=$obj->fetchNextObject($appsql1)){
                                                        $total += $linem1->total;
                                                        ?>
                                    <p style="cursor:pointer"><?=getField('name',$tbl_branch,$linem1->branch_id)?> =>
                                        <?=$linem1->total?></p>
                                    <?php
                                                    }
                                                    ?>
                                    <p style="font-weight:bold">Total => <?=$total?></p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <?php } ?>
</div>
<?php
                    }

}

if(isset($_POST['expected_data'])){
    if($_SESSION['level_id'] == 1){
        $whr = "";
    }elseif($_SESSION['level_id'] == 4){
        $whr = " and a.councellor_id ='{$_SESSION['sess_admin_id']}'";
    }else{
        $branch_id = getField('branch_id',$tbl_admin,$_SESSION['sess_admin_id']);
        $whr = " and a.branch_id in ($branch_id)";
    }
    if($_POST['from_date'] != '' && $_POST['to_date'] != ''){
        $e_vi = " $whr and date(a.management_datetime) between '{$_POST['from_date']}' and '{$_POST['to_date']}'";
        $e_en = " $whr and date(a.expected_enrollment_date) between '{$_POST['from_date']}' and '{$_POST['to_date']}'";
        $from_date = $_POST['from_date'];
        $to_date = $_POST['to_date'];
        
    }else{
        $e_vi = " $whr and date(a.management_datetime) = '$today_date'";
        $e_en = " $whr and date(a.expected_enrollment_date) = '$today_date'";
        $from_date = date('Y-m-d');
        $to_date = date('Y-m-d');
    } 
    ?>
<h5 style="text-align: center; text-transform: none;margin-bottom: 10px;">
   <span style="background: #4e9de6;color: white;padding: 5px;"> <?=$_POST['perform']?> Expected Visits and Admission</span></h5>
<div class="row">
    <?php
    if($_SESSION['level_id']==1){
    ?>
    <div class="col-lg-3 col-md-2 col-sm-2 col-xs-12">
        <div class="panel panel-default card-view pa-0">
            <div class="panel-wrapper collapse in">
                <div class="panel-body pa-0">
                    <div class="sm-data-box">
                        <div class="container-fluid">
                            <div class="row">
                                <div class="col-xs-12 text-center pl-0 pr-0 data-wrap-left">
                                    <a href="javascript:void(0)">
                                        <span class="txt-dark block counter"><span class="">
                                                <?php
                                                        $appsql1 = $obj->query("select COUNT(a.id) as total,a.branch_id from $tbl_lead as a where 1=1 $e_vi group by a.branch_id",$debug=-1);
                                                    ?>
                                            </span></span>
                                        <span class="weight-500 uppercase-font block font-13">Expected Visit</span>
                                    </a>
                                    <?php
                                                        $total = 0;
                                                        while($linem1=$obj->fetchNextObject($appsql1)){
                                                            $total += $linem1->total;
                                                            ?>
                                    <p <?php if($_SESSION['level_id'] == 1){ ?>
                                        onclick="go_urls('today-expected-visits.php','<?=$linem1->branch_id?>','','<?=$from_date?>','<?=$to_date?>','show_admin_lead')"
                                        <?php } ?> style="cursor:pointer">
                                        <?=getField('name',$tbl_branch,$linem1->branch_id)?> =>
                                        <?=$linem1->total?></p>
                                    <?php
                                                        }
                                                        ?>
                                    <p style="font-weight:bold">Total => <?=$total?></p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <?php } ?>
    <div class="col-lg-3 col-md-2 col-sm-2 col-xs-12">
        <div class="panel panel-default card-view pa-0">
            <div class="panel-wrapper collapse in">
                <div class="panel-body pa-0">
                    <div class="sm-data-box">
                        <div class="container-fluid">
                            <div class="row">
                                <div class="col-xs-12 text-center pl-0 pr-0 data-wrap-left">
                                    <a href="javascript:void(0)">
                                        <span class="txt-dark block counter"><span class="">
                                                <?php
                                                        $appsql1 = $obj->query("select COUNT(a.id) as total,a.branch_id from $tbl_visit as a where 1=1 $e_en group by a.branch_id",$debug=-1);
                                                    ?>
                                            </span></span>
                                        <span class="weight-500 uppercase-font block font-13">Expected Admission</span>
                                    </a>
                                    <?php
                                                        $total = 0;
                                                        while($linem1=$obj->fetchNextObject($appsql1)){
                                                            $total += $linem1->total;
                                                            ?>
                                    <p <?php if($_SESSION['level_id'] == 1){ ?>
                                        onclick="go_urls('expected-enrollment-list.php','<?=$linem1->branch_id?>','','<?=$from_date?>','<?=$to_date?>','show_admin_lead')"
                                        <?php } ?> style="cursor:pointer">
                                        <?=getField('name',$tbl_branch,$linem1->branch_id)?> =>
                                        <?=$linem1->total?></p>
                                    <?php
                                                        }
                                                        ?>
                                    <p style="font-weight:bold">Total => <?=$total?></p>
                                </div>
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