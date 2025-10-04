<?php
$addtional_role = explode(',', $_SESSION['additional_role']);

?>
<style>
.containers {
    text-align: center;
    margin: 20px auto;
}

.previews {
    margin-top: 20px;
    width: 240px;
    height: 240px;
    overflow: hidden;
    border-radius: 50%;
    border: 1px solid #ddd;
    margin: 0 auto;
}

#resultCanvas {
    border-radius: 50%;
    background: #f0f0f0;
}

.counter-notification {
    position: relative;
    display: inline-block;
}

.counter-notification-div {
    position: absolute;
    top: 24px;
    right: 8px;
    background: #363e91;
    color: white;
    font-size: xx-small;
    border-radius: 50%;
    height: 12px;
    width: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    transform: translate(50%, -50%);
}

.enquiry_count {
    position: absolute;
    top: 0;
    width: 24px;
    height: 24px;
    background-color: red;
    color: white;
    border-radius: 50%;
    align-items: center;
    text-align: center;
    font-size: 12px;
    font-weight: 700;
    box-shadow: 0 2px 5px rgba(0, 0, 0, 0.3);
    border: 2px solid white;
}

@media (max-width: 768px) {
    .change_revisit_tab {
        margin-bottom: 20px !important;
    }
}
</style>
<nav class="navbar navbar-inverse navbar-fixed-top">
    <div class="mobile-only-brand pull-left">
        <div class="nav-header pull-left">
            <div class="logo-wrap">
                <a href="welcome.php">
                    <img class="brand-img" src="<?=$site_logo?>" alt="brand" style="width: 88px;" />
                </a>
            </div>
        </div>
        <a id="toggle_nav_btn" class="toggle-left-nav-btn inline-block ml-20 pull-left" href="javascript:void(0);"><i
                class="zmdi zmdi-menu"></i></a>

        <a id="toggle_mobile_nav" class="mobile-only-view" href="javascript:void(0);"><i class="zmdi zmdi-more"></i></a>
        <form id="search_form" role="search" class="top-nav-search collapse pull-left" style="width:700px;display:none">
            <?php
            if ($_SESSION['level_id'] == 9 || $_SESSION['level_id'] == 11 || in_array(1, $addtional_role)) { ?>
            <span style="font-size: 18px;color: blue;">
                <?php
                    $branchArr = explode(',', getField('branch_id', $tbl_admin, $_SESSION['sess_admin_id']));
                    foreach ($branchArr as $val) {
                        echo getField('name', $tbl_branch, $val) . " Office OTP : " . getField('office_otp', $tbl_branch, $val) . ", Student OTP : " . getField('student_otp', $tbl_branch, $val);
                        echo "<br>";
                    }

                    ?></span>
            <!-- <input type="text" name="example-input1-group2" class="form-control" placeholder="Search">
                <span class="input-group-btn">
                    <button type="button" class="btn  btn-default"  data-target="#search_form" data-toggle="collapse" aria-label="Close" aria-expanded="true"><i class="zmdi zmdi-search"></i></button>
                </span> -->
            <?php } ?>
        </form>
    </div>
    <?php
     $get_note = $obj->query('select * from tbl_note where id=1');
     $res_note = mysqli_fetch_array($get_note);
    ?>
    <marquee behavior="" direction="" style="position: absolute;width: 60%;margin: 20px 10px;z-index:-1;color:red">
        <?=$res_note['note'];?>
    </marquee>
    <div id="mobile_only_nav" class="mobile-only-nav pull-right" style="background: white;">
        <?php
            if ($_SESSION['level_id'] == 1) { ?>
        <button href="javascript:void();" onclick="get_note_modal()" class="btn btn-primary" style="margin-top: 10px;">+
            Add Note</button>
        <?php } ?>
        <ul class="nav navbar-right top-nav mobile-only-nav pull-right">
            <?php
            if ($_SESSION['level_id'] == 9 || $_SESSION['level_id'] == 11 || in_array(1, $addtional_role)) { ?>
            <li class="auth-drp" id="show_otp"><a href="#" onclick="show_otp()"><i class="fa fa-eye"></i> Show OTP</a>
            </li>
            <li class="auth-drp" id="hide_otp" style="display:none"><a href="#" onclick="hide_otp()"><i
                        class="fa fa-eye-slash"></i> Hide OTP</a></li>
            <?php } ?>
            <li class="dropdown auth-drp">
                <a href="#" class="dropdown-toggle pr-0" data-toggle="dropdown"> <span style="margin: 0px 11px 0px 0px;
                font-size: 16px !important;"><?php echo getField('name', $tbl_admin, $_SESSION['sess_admin_id']); ?>
                        (<?= get_user_role($_SESSION['level_id'], getField('director', $tbl_admin, $_SESSION['sess_admin_id'])) ?>)</span>
                    <?php
                    $pimg = getField('img', $tbl_admin, $_SESSION['sess_admin_id']);
                    if (!empty($pimg)) { ?>
                    <img src="uploads/<?php echo $pimg; ?>" alt="user_auth" class="user-auth-img img-circle" />
                    <?php } else { ?>
                    <img src="img/user1.png" alt="user_auth" class="user-auth-img img-circle" />
                    <?php } ?>

                    <span class="user-online-status"></span></a>
                <ul class="dropdown-menu user-auth-dropdown" data-dropdown-in="flipInX" data-dropdown-out="flipOutX">
                    <?php
                    $phone = getField('phone', $tbl_admin, $_SESSION['sess_admin_id']);
                    $sqls = $obj->query("select * from $tbl_admin where status=1 and phone='$phone' and id!='".$_SESSION['sess_admin_id']."' ORDER BY id DESC ", $debug = -1);
                    if ($obj->numRows($sqls) > 0) {
                        while ($line = $obj->fetchNextObject($sqls)) {
                            ?>
                    <li>
                        <a
                            href="controller.php?change_level_id=<?=base64_encode(base64_encode(base64_encode($line->id))) ?>"><i
                                class="zmdi zmdi-account"></i><span> =>
                                <?=$line->name?> (<?= get_user_role($line->level_id); ?> )</span></a>
                    </li>
                    <?php }
                    } ?>
                    <li>
                        <a href="javascript:void(0)" data-toggle="modal" data-target="#imgprofileupload"
                            onclick="userprofileupload(<?php echo $_SESSION['sess_admin_id'] ?>,'profileupload')"><i
                                class="zmdi zmdi-account"></i><span>Change Profile Photo</span></a>
                    </li>
                    <li>
                        <a href="logout.php"><i class="zmdi zmdi-power"></i><span>Log Out</span></a>
                    </li>
                </ul>
            </li>
        </ul>
    </div>
</nav>
<?php
$ibtv = 0;
if (basename($_SERVER['SCRIPT_NAME']) == 'country-list.php' || basename($_SERVER['SCRIPT_NAME']) == 'state-list.php' || basename($_SERVER['SCRIPT_NAME']) == 'univercity-list.php' || basename($_SERVER['SCRIPT_NAME']) == 'branch-list.php' || basename($_SERVER['SCRIPT_NAME']) == 'user-list.php' || basename($_SERVER['SCRIPT_NAME']) == 'stage-list.php' || basename($_SERVER['SCRIPT_NAME']) == 'student-addf.php' || basename($_SERVER['SCRIPT_NAME']) == 'country-status-list.php' || basename($_SERVER['SCRIPT_NAME']) == 'portal-status-list.php' || basename($_SERVER['SCRIPT_NAME']) == 'exam-list.php' || basename($_SERVER['SCRIPT_NAME']) == 'course-list.php' || basename($_SERVER['SCRIPT_NAME']) == 'portal-status-list') {
    $ibtv = 1;
} else if (basename($_SERVER['SCRIPT_NAME']) == 'search-programmes-list.php' || basename($_SERVER['SCRIPT_NAME']) == 'programmes-list.php') {
    $ibtv = 2;
} else if (basename($_SERVER['SCRIPT_NAME']) == 'search-gap-list.php' || basename($_SERVER['SCRIPT_NAME']) == 'manage-gap-list.php' || basename($_SERVER['SCRIPT_NAME']) == 'programmes-list.php' || basename($_SERVER['SCRIPT_NAME']) == 'gap-list.php' || basename($_SERVER['SCRIPT_NAME']) == 'qualification-list.php') {
    $ibtv = 3;
} else if (basename($_SERVER['SCRIPT_NAME']) == 'diploma-list.php' || basename($_SERVER['SCRIPT_NAME']) == 'institute-list.php' || basename($_SERVER['SCRIPT_NAME']) == 'company-list.php' || basename($_SERVER['SCRIPT_NAME']) == 'designation-list.php' || basename($_SERVER['SCRIPT_NAME']) == 'student-diploma.php' || basename($_SERVER['SCRIPT_NAME']) == 'student-experience.php') {
    $ibtv = 4;
} else if (basename($_SERVER['SCRIPT_NAME']) == 'category-list.php' || basename($_SERVER['SCRIPT_NAME']) == 'question-list.php' || basename($_SERVER['SCRIPT_NAME']) == 'wikipedia-list.php') {
    $ibtv = 5;
} else if (basename($_SERVER['SCRIPT_NAME']) == 'lead-addf.php' || basename($_SERVER['SCRIPT_NAME']) == 'lead-list.php' || basename($_SERVER['SCRIPT_NAME']) == 'followup-lead-list.php' || basename($_SERVER['SCRIPT_NAME']) == 'lead-status-list.php' || basename($_SERVER['SCRIPT_NAME']) == 'lead-remarks-list.php' || basename($_SERVER['SCRIPT_NAME']) == 'visit-lead-list.php' || basename($_SERVER['SCRIPT_NAME']) == 'enrolled-lead-list.php') {
    $ibtv = 6;
} else if (basename($_SERVER['SCRIPT_NAME']) == 'enquiry-addf.php' || basename($_SERVER['SCRIPT_NAME']) == 'enquiry-list.php') {
    // $ibtv = 7;
} else {
    $ibtv = 0;
}

?>
<div class="fixed-sidebar-left">
    <ul class="nav navbar-nav side-nav nicescroll-bar">
        <li class="navigation-header">
            <span>Dashboard</span>
            <i class="zmdi zmdi-more"></i>
        </li>
        <li>
            <a class="<?php echo (basename($_SERVER['SCRIPT_NAME']) == 'welcome.php') ? 'active-page' : '' ?>"
                href="welcome.php"><i class="zmdi zmdi-landscape mr-20"></i>Dashboard</a>
        </li>
        <?php
                    if($_SESSION['level_id'] == 1 || $_SESSION['level_id'] == 9 || $_SESSION['level_id'] == 4 || $_SESSION['level_id'] == 19){
                        $whr_enquiry = '';
                        if($_SESSION['level_id'] == 9 || $_SESSION['level_id'] == 4 || $_SESSION['level_id'] == 19){
                            $branchids = getField('branch_id',$tbl_admin,$_SESSION['sess_admin_id']);
                            $whr_enquiry .= " and branch_id in ($branchids)";
                        }
                        $get_all = $obj->numRows($obj->query("SELECT * FROM tbl_lead_enquiry where inital_status=0 $whr_enquiry"));
                ?>
        <li>
            <a href="javascript:void(0);" data-toggle="collapse" data-target="#enquiry_wp1">
                <div class="pull-left"><i class="zmdi zmdi-landscape mr-20"></i><span class="right-nav-text">Website
                        Enquiry</span> <?=$get_all > 0 ? '<span class="enquiry_count">'. $get_all. '</span>' : ''?>
                </div>
                <div class="pull-right"><i class="zmdi zmdi-caret-down"></i></div>
                <div class="clearfix"></div>
            </a>
            <ul id="enquiry_wp1" class="collapse collapse-level-1">
                <li>
                    <a class="<?php echo (basename($_SERVER['SCRIPT_NAME']) == 'enquiry-addf.php') ? 'active-page' : '' ?>"
                        href="enquiry-addf.php">Add Enquiry</a>
                </li>
                <li>
                    <a class="<?php echo (basename($_SERVER['SCRIPT_NAME']) == 'enquiry-list.php') ? 'active-page' : '' ?>"
                        href="enquiry-list.php">View Enquiry</a>
                </li>
                <?php
                    if ($_SESSION['level_id'] == 1) { ?>
                <li>
                    <a class="<?php echo (basename($_SERVER['SCRIPT_NAME']) == 'enquiry-status-list.php') ? 'active-page' : '' ?>"
                        href="enquiry-status-list.php">Manage Status</a>
                </li>
                <li>
                    <a class="<?php echo (basename($_SERVER['SCRIPT_NAME']) == 'enquiry-remarks-list.php') ? 'active-page' : '' ?>"
                        href="enquiry-remarks-list.php">Manage Remarks</a>
                </li>
                <?php } ?>
            </ul>
        </li>
        <?php } ?>
        <?php
                    if($_SESSION['level_id'] == 1 || $_SESSION['level_id'] == 9 || $_SESSION['level_id'] == 4 || $_SESSION['level_id'] == 19){
                ?>
        <li>
            <a <?php if ($ibtv == 6) { ?> class="active" aria-expanded="true" <?php } ?> href="javascript:void(0);"
                data-toggle="collapse" data-target="#visit_wp">
                <div class="pull-left"><i class="zmdi zmdi-landscape mr-20"></i><span class="right-nav-text">Telephonic
                        Lead</span></div>
                <div class="pull-right"><i class="zmdi zmdi-caret-down"></i></div>
                <div class="clearfix"></div>
            </a>
            <ul id="visit_wp" class="collapse collapse-level-1 <?php if ($ibtv == 6) { ?> collapse in <?php } ?>">
                <li>
                    <a class="<?php echo (basename($_SERVER['SCRIPT_NAME']) == 'lead-addf.php') ? 'active-page' : '' ?>"
                        href="lead-addf.php">Add Leads</a>
                </li>
                <li>
                    <a class="<?php echo (basename($_SERVER['SCRIPT_NAME']) == 'lead-list.php') ? 'active-page' : '' ?>"
                        href="lead-list.php">View Leads</a>
                </li>


                <li>
                    <a class="<?php echo (basename($_SERVER['SCRIPT_NAME']) == 'lead-today-list.php') ? 'active-page' : '' ?>"
                        href="lead-today-list.php">Past Missed Visits</a>
                </li>
                <li>
                    <a class="<?php echo (basename($_SERVER['SCRIPT_NAME']) == 'today-expected-visits.php') ? 'active-page' : '' ?>"
                        href="today-expected-visits.php">Today Expected Visits</a>
                </li>
                <li>
                    <a class="<?php echo (basename($_SERVER['SCRIPT_NAME']) == 'followup-lead-list.php') ? 'active-page' : '' ?>"
                        href="followup-lead-list.php">Today Pending Followup Leads</a>
                </li>
                <?php
                    if ($_SESSION['level_id'] == 1) { ?>
                <li>
                    <a class="<?php echo (basename($_SERVER['SCRIPT_NAME']) == 'lead-status-list.php') ? 'active-page' : '' ?>"
                        href="lead-status-list.php">Manage Status</a>
                </li>
                <li>
                    <a class="<?php echo (basename($_SERVER['SCRIPT_NAME']) == 'lead-remarks-list.php') ? 'active-page' : '' ?>"
                        href="lead-remarks-list.php">Manage Remarks</a>
                </li>
                <?php } ?>
                <li>
                    <a class="<?php echo (basename($_SERVER['SCRIPT_NAME']) == 'visit-lead-list.php') ? 'active-page' : '' ?>"
                        href="visit-lead-list.php">Visited Leads</a>
                </li>
                <li>
                    <a class="<?php echo (basename($_SERVER['SCRIPT_NAME']) == 'enrolled-lead-list.php') ? 'active-page' : '' ?>"
                        href="enrolled-lead-list.php">Admitted Leads</a>
                </li>
                <?php
                if ($_SESSION['level_id'] == 1 || $_SESSION['level_id'] == 19) {
                    ?>
                <!-- <li>
                    <a class="<?php echo (basename($_SERVER['SCRIPT_NAME']) == 'lead-list.php') ? 'active-page' : '' ?>"
                        href="lead-list.php?transfer">Lead Transfer</a>
                </li> -->
                <li>
                    <a class="<?php echo (basename($_SERVER['SCRIPT_NAME']) == 'outbound-call.php') ? 'active-page' : '' ?>"
                        href="outbound-call.php">Outbound Calls Stats</a>
                </li>
                <?php } ?>
            </ul>
        </li>
        <?php } ?>

        <?php
                    if($_SESSION['level_id'] == 1 || $_SESSION['level_id'] == 4 || $_SESSION['level_id'] == 11  || $_SESSION['level_id'] == 9 || $_SESSION['level_id'] == 19){
                ?>
        <li>
            <a <?php if ($ibtv == 7) { ?> class="active" aria-expanded="true" <?php } ?> href="javascript:void(0);"
                data-toggle="collapse" data-target="#enquiry_wp">
                <div class="pull-left"><i class="zmdi zmdi-landscape mr-20"></i><span class="right-nav-text">Enquiry
                        Visit</span></div>
                <div class="pull-right"><i class="zmdi zmdi-caret-down"></i></div>
                <div class="clearfix"></div>
            </a>
            <ul id="enquiry_wp" class="collapse collapse-level-1 <?php if ($ibtv == 7) { ?> collapse in <?php } ?>">
                <?php
                    if($_SESSION['level_id'] == 1 || $_SESSION['level_id'] == 4 || $_SESSION['level_id'] == 19 || $_SESSION['level_id'] == 11){
                ?>
                <li>
                    <a class="<?php echo (basename($_SERVER['SCRIPT_NAME']) == 'visit-addf.php') ? 'active-page' : '' ?>"
                        href="visit-addf.php">Add Visit</a>
                </li>
                <?php } ?>
                <li>
                    <a class="<?php echo (basename($_SERVER['SCRIPT_NAME']) == 'visit-list.php') ? 'active-page' : '' ?>"
                        href="visit-list.php">View Visits</a>
                </li>
                <?php
                    if($_SESSION['level_id'] == 1 || $_SESSION['level_id'] == 4 || $_SESSION['level_id'] == 19){
                ?>
                <li>
                    <a class="<?php echo (basename($_SERVER['SCRIPT_NAME']) == 'registration-list.php') ? 'active-page' : '' ?>"
                        href="registration-list.php">View Registrations</a>
                </li>
                <li>
                    <a class="<?php echo (basename($_SERVER['SCRIPT_NAME']) == 'enrolled-list.php') ? 'active-page' : '' ?>"
                        href="enrolled-list.php">View Admission</a>
                </li>
                <?php } ?>
                <?php
                if($_SESSION['level_id'] == 1 || $_SESSION['level_id'] == 4 || $_SESSION['level_id'] == 11){
                ?>
                <li>
                    <a class="<?php echo (basename($_SERVER['SCRIPT_NAME']) == 'expected-enrollment-list.php?past=1') ? 'active-page' : '' ?>"
                        href="expected-enrollment-list.php?past=1">Past Missed Admission</a>
                </li>
                <li>
                    <a class="<?php echo (basename($_SERVER['SCRIPT_NAME']) == 'expected-enrollment-list.php') ? 'active-page' : '' ?>"
                        href="expected-enrollment-list.php">Today Expected Admission</a>
                </li>
                <?php } ?>
                <?php
                if($_SESSION['level_id'] == 1 || $_SESSION['level_id'] == 4){
                    ?>
                <li>
                    <a class="<?php echo (basename($_SERVER['SCRIPT_NAME']) == 'followup-visit-list.php') ? 'active-page' : '' ?>"
                        href="followup-visit-list.php">Today Followup Visits</a>
                </li>
                <?php } ?>
                <?php
                if($_SESSION['level_id'] == 1 || $_SESSION['level_id'] == 4){
                ?>
                <!-- <li>
                    <a class="<?php echo (basename($_SERVER['SCRIPT_NAME']) == 'claim-visit-list.php') ? 'active-page' : '' ?>"
                        href="claim-visit-list.php">Claimed Visits</a>
                </li> -->
                <?php } ?>
                <?php
                if ($_SESSION['level_id'] == 1) {
                    ?>
                <li>
                    <a class="<?php echo (basename($_SERVER['SCRIPT_NAME']) == 'visit-status-list.php') ? 'active-page' : '' ?>"
                        href="visit-status-list.php">Manage Status</a>
                </li>
                <li>
                    <a class="<?php echo (basename($_SERVER['SCRIPT_NAME']) == 'visit-remarks-list.php') ? 'active-page' : '' ?>"
                        href="visit-remarks-list.php">Manage Remarks</a>
                </li>
                <li>
                    <a class="<?php echo (basename($_SERVER['SCRIPT_NAME']) == 'demo-status-list.php') ? 'active-page' : '' ?>"
                        href="demo-status-list.php">Manage Demo Status</a>
                </li>
                <li>
                    <a class="<?php echo (basename($_SERVER['SCRIPT_NAME']) == 'visit-report.php') ? 'active-page' : '' ?>"
                        href="visit-report.php">Manage Visit Report</a>
                </li>
                <?php } ?>
                <?php
                if ($_SESSION['level_id'] == 1 || $_SESSION['level_id'] == 19) {
                    ?>
                <li>
                    <a class="<?php echo (basename($_SERVER['SCRIPT_NAME']) == 'visit-outbound-call.php') ? 'active-page' : '' ?>"
                        href="visit-outbound-call.php">Outbound Calls Stats</a>
                </li>
                <?php } ?>
            </ul>

        </li>
        <?php } ?>
        <?php
                    if($_SESSION['level_id'] == 1 || $_SESSION['level_id'] == 4 || $_SESSION['level_id'] == 19 || $_SESSION['level_id'] == 20){
                ?>
        <li>
            <a <?php if ($ibtv == 7) { ?> class="active" aria-expanded="true" <?php } ?> href="javascript:void(0);"
                data-toggle="collapse" data-target="#welcome_call_view">
                <div class="pull-left"><i class="zmdi zmdi-landscape mr-20"></i><span class="right-nav-text">Welcome Call</span></div>
                <div class="pull-right"><i class="zmdi zmdi-caret-down"></i></div>
                <div class="clearfix"></div>
            </a>
            <ul id="welcome_call_view" class="collapse collapse-level-1 <?php if ($ibtv == 7) { ?> collapse in <?php } ?>">

            <?php
            if($_SESSION['level_id'] == 1 || $_SESSION['level_id'] == 20){
            ?>
                <li>
                    <a class="<?php echo (basename($_SERVER['SCRIPT_NAME']) == 'welcome-call.php') ? 'active-page' : '' ?>"
                        href="welcome-call.php">Welcome Call</a>
                </li>
                <?php } ?>
                <li>
                    <a class="<?php echo (basename($_SERVER['SCRIPT_NAME']) == 'issued-call.php') ? 'active-page' : '' ?>"
                        href="issued-call.php">Issued Raised</a>
                </li>
            </ul>
        </li>
        <?php } ?>
        <?php
                    if($_SESSION['level_id'] == 1 || $_SESSION['level_id'] == 4 || $_SESSION['level_id'] == 19){
                ?>
        <li>
            <a <?php if ($ibtv == 7) { ?> class="active" aria-expanded="true" <?php } ?> href="javascript:void(0);"
                data-toggle="collapse" data-target="#view-revisit">
                <div class="pull-left"><i class="zmdi zmdi-landscape mr-20"></i><span class="right-nav-text">Manage
                        Re-Join</span></div>
                <div class="pull-right"><i class="zmdi zmdi-caret-down"></i></div>
                <div class="clearfix"></div>
            </a>
            <ul id="view-revisit" class="collapse collapse-level-1 <?php if ($ibtv == 7) { ?> collapse in <?php } ?>">

                <li>
                    <a class="<?php echo (basename($_SERVER['SCRIPT_NAME']) == 'visit-add-revisit.php') ? 'active-page' : '' ?>"
                        href="visit-add-revisit.php">Add Re-Join</a>
                </li>
                <li>
                    <a class="<?php echo (basename($_SERVER['SCRIPT_NAME']) == 'revisit-list.php') ? 'active-page' : '' ?>"
                        href="revisit-list.php">View Re-Join</a>
                </li>
            </ul>
        </li>
        <?php } ?>
        <?php
                    if($_SESSION['level_id'] == 1 || $_SESSION['level_id'] == 4 || $_SESSION['level_id'] == 2 || $_SESSION['level_id'] == 19){
                ?>
        <li>
            <a <?php if ($ibtv == 7) { ?> class="active" aria-expanded="true" <?php } ?> href="javascript:void(0);"
                data-toggle="collapse" data-target="#view-demo">
                <div class="pull-left"><i class="zmdi zmdi-landscape mr-20"></i><span class="right-nav-text">Manage
                        Demo</span></div>
                <div class="pull-right"><i class="zmdi zmdi-caret-down"></i></div>
                <div class="clearfix"></div>
            </a>
            <ul id="view-demo" class="collapse collapse-level-1 <?php if ($ibtv == 7) { ?> collapse in <?php } ?>">

                <li>
                    <a class="<?php echo (basename($_SERVER['SCRIPT_NAME']) == 'demo-list.php') ? 'active-page' : '' ?>"
                        href="demo-list.php">View Demo</a>
                </li>
                <li>
                    <a class="<?php echo (basename($_SERVER['SCRIPT_NAME']) == 'demo-report.php') ? 'active-page' : '' ?>"
                        href="demo-report.php">Demo Report</a>
                </li>
            </ul>
        </li>
        <?php } ?>
        <?php
        if($_SESSION['level_id'] == 1 || $_SESSION['level_id'] == 4 || $_SESSION['level_id'] == 19){
            ?>
        <li>
            <a href="transfered-list.php">
                <div class="pull-left"><i class="zmdi zmdi-landscape mr-20"></i><span class="right-nav-text">Transfered
                        Student</span></div>
                <div class="clearfix"></div>
            </a>
        </li>
        <?php
        }
        ?>
        <?php
        if($_SESSION['level_id'] == 2){
            ?>
        <li>
            <a href="revisit-list.php">
                <div class="pull-left"><i class="zmdi zmdi-landscape mr-20"></i><span class="right-nav-text">View
                        Re-Visit</span></div>
                <div class="clearfix"></div>
            </a>
        </li>
        <?php
        }
        ?>
        <?php
                    if($_SESSION['level_id'] == 100){
                ?>
        <li>
            <a <?php if ($ibtv == 7) { ?> class="active" aria-expanded="true" <?php } ?> href="javascript:void(0);"
                data-toggle="collapse" data-target="#view-report">
                <div class="pull-left"><i class="zmdi zmdi-landscape mr-20"></i><span class="right-nav-text">Manage
                        Report</span></div>
                <div class="pull-right"><i class="zmdi zmdi-caret-down"></i></div>
                <div class="clearfix"></div>
            </a>
            <ul id="view-report" class="collapse collapse-level-1 <?php if ($ibtv == 7) { ?> collapse in <?php } ?>">

                <li>
                    <a class="<?php echo (basename($_SERVER['SCRIPT_NAME']) == 'manage-report.php') ? 'active-page' : '' ?>"
                        href="manage-report.php">Manage Report</a>
                </li>
            </ul>

        </li>
        <?php } ?>

        <?php
                if ($_SESSION['level_id'] == 1) { ?>
        <li>
            <a <?php if ($ibtv == 1) { ?> class="active" aria-expanded="true" <?php } ?> href="javascript:void(0);"
                data-toggle="collapse" data-target="#dashboard_dr">
                <div class="pull-left"><i class="zmdi zmdi-landscape mr-20"></i><span class="right-nav-text">Admin
                        Setting</span></div>
                <div class="pull-right"><i class="zmdi zmdi-caret-down"></i></div>
                <div class="clearfix"></div>
            </a>
            <ul id="dashboard_dr" class="collapse collapse-level-1 <?php if ($ibtv == 1) { ?> collapse in <?php } ?>">
                <li>
                    <a class="<?php echo (basename($_SERVER['SCRIPT_NAME']) == 'exam-list.php') ? 'active-page' : '' ?>"
                        href="exam-list.php">Manage Course</a>
                </li>
                <li>
                    <a class="<?php echo (basename($_SERVER['SCRIPT_NAME']) == 'exam-sub-list.php') ? 'active-page' : '' ?>"
                        href="exam-sub-list.php">Manage Exam</a>
                </li>
                <li>
                    <a class="<?php echo (basename($_SERVER['SCRIPT_NAME']) == 'branch-list.php') ? 'active-page' : '' ?>"
                        href="branch-list.php">Manage Branch</a>
                </li>
                <li>
                    <a class="<?php echo (basename($_SERVER['SCRIPT_NAME']) == 'subject-list.php') ? 'active-page' : '' ?>"
                        href="subject-list.php">Manage Subject</a>
                </li>
                <li>
                    <a class="<?php echo (basename($_SERVER['SCRIPT_NAME']) == 'topic-list.php') ? 'active-page' : '' ?>"
                        href="topic-list.php">Manage Topic</a>
                </li>
                <li>
                    <a class="<?php echo (basename($_SERVER['SCRIPT_NAME']) == 'sub-topic-list.php') ? 'active-page' : '' ?>"
                        href="sub-topic-list.php">Manage Sub Topic</a>
                </li>
                <li>
                    <a class="<?php echo (basename($_SERVER['SCRIPT_NAME']) == 'user-list.php') ? 'active-page' : '' ?>"
                        href="user-list.php">Manage User</a>
                </li>
                <li>
                    <a class="<?php echo (basename($_SERVER['SCRIPT_NAME']) == 'manage_franchise_department.php') ? 'active-page' : '' ?>"
                        href="manage_franchise_department.php">Manage Franchise Dep.</a>
                </li>
            </ul>
        </li>
        <?php
        }
        ?>
        <?php
                    if($_SESSION['level_id'] == 1 || $_SESSION['level_id'] == 4 || $_SESSION['level_id'] == 19){
                ?>
        <li>
            <a <?php if ($ibtv == 7) { ?> class="active" aria-expanded="true" <?php } ?> href="javascript:void(0);"
                data-toggle="collapse" data-target="#batch-report">
                <div class="pull-left"><i class="zmdi zmdi-landscape mr-20"></i><span class="right-nav-text">Manage
                        Batch</span></div>
                <div class="pull-right"><i class="zmdi zmdi-caret-down"></i></div>
                <div class="clearfix"></div>
            </a>
            <ul id="batch-report" class="collapse collapse-level-1 <?php if ($ibtv == 7) { ?> collapse in <?php } ?>">
                <?php
            if($_SESSION['level_id'] == 4 || $_SESSION['level_id'] == 19){
            ?>
                <li>
                    <a class="<?php echo (basename($_SERVER['SCRIPT_NAME']) == 'add-batch.php') ? 'active-page' : '' ?>"
                        href="add-batch.php">Add Batch</a>
                </li>
                <?php } ?>
                <li>
                    <a class="<?php echo (basename($_SERVER['SCRIPT_NAME']) == 'manage-batch.php') ? 'active-page' : '' ?>"
                        href="manage-batch.php">View Batch</a>
                </li>
                <?php
            if($_SESSION['level_id'] == 1){
            ?>
                <li>
                    <a class="<?php echo (basename($_SERVER['SCRIPT_NAME']) == 'manage-class.php') ? 'active-page' : '' ?>"
                        href="manage-class.php">View Class</a>
                </li>
                <li>
                    <a class="<?php echo (basename($_SERVER['SCRIPT_NAME']) == 'work-load.php') ? 'active-page' : '' ?>"
                        href="work-load.php">Work Load</a>
                </li>
                <?php } ?>
            </ul>

        </li>
        <?php } ?>
        <?php
                    if($_SESSION['level_id'] == 4 || $_SESSION['level_id'] == 19 || $_SESSION['level_id'] == 2){
                ?>
        <li>
            <a <?php if ($ibtv == 7) { ?> class="active" aria-expanded="true" <?php } ?> href="javascript:void(0);"
                data-toggle="collapse" data-target="#class-report">
                <div class="pull-left"><i class="zmdi zmdi-landscape mr-20"></i><span class="right-nav-text">Manage
                        Class</span></div>
                <div class="pull-right"><i class="zmdi zmdi-caret-down"></i></div>
                <div class="clearfix"></div>
            </a>
            <ul id="class-report" class="collapse collapse-level-1 <?php if ($ibtv == 7) { ?> collapse in <?php } ?>">
                <?php
            if($_SESSION['level_id'] == 2){
            ?>
                <li>
                    <a class="<?php echo (basename($_SERVER['SCRIPT_NAME']) == 'add-class.php') ? 'active-page' : '' ?>"
                        href="add-class.php">View Batch</a>
                </li>
                <?php } ?>
                <li>
                    <a class="<?php echo (basename($_SERVER['SCRIPT_NAME']) == 'manage-class.php') ? 'active-page' : '' ?>"
                        href="manage-class.php">Class Report</a>
                </li>
                <li>
                    <a class="<?php echo (basename($_SERVER['SCRIPT_NAME']) == 'work-load.php') ? 'active-page' : '' ?>"
                        href="work-load.php">Work Load</a>
                </li>
            </ul>

        </li>
        <?php } ?>
        <?php
                    if($_SESSION['level_id'] == 1){
                ?>
        <li>
            <a <?php if ($ibtv == 7) { ?> class="active" aria-expanded="true" <?php } ?> href="javascript:void(0);"
                data-toggle="collapse" data-target="#stock-setting">
                <div class="pull-left"><i class="zmdi zmdi-landscape mr-20"></i><span class="right-nav-text">Stock
                        Setting</span></div>
                <div class="pull-right"><i class="zmdi zmdi-caret-down"></i></div>
                <div class="clearfix"></div>
            </a>
            <ul id="stock-setting" class="collapse collapse-level-1 <?php if ($ibtv == 7) { ?> collapse in <?php } ?>">
                <li>
                    <a class="<?php echo (basename($_SERVER['SCRIPT_NAME']) == 'bundle-category.php') ? 'active-page' : '' ?>"
                        href="bundle-category.php">Manage Bundle Category</a>
                </li>
                <li>
                    <a class="<?php echo (basename($_SERVER['SCRIPT_NAME']) == 'stock-category.php') ? 'active-page' : '' ?>"
                        href="stock-category.php">Manage Stock Category</a>
                </li>
                <li>
                    <a class="<?php echo (basename($_SERVER['SCRIPT_NAME']) == 'manage-stock.php') ? 'active-page' : '' ?>"
                        href="manage-stock.php">Manage Stock</a>
                </li>
                <li>
                    <a class="<?php echo (basename($_SERVER['SCRIPT_NAME']) == 'stock-party.php?type=In') ? 'active-page' : '' ?>"
                        href="stock-party.php?type=In">Manage Stock In Party</a>
                </li>
                <li>
                    <a class="<?php echo (basename($_SERVER['SCRIPT_NAME']) == 'stock-party.php?type=Out') ? 'active-page' : '' ?>"
                        href="stock-party.php?type=Out">Manage Stock Out Party</a>
                </li>
                <li>
                    <a class="<?php echo (basename($_SERVER['SCRIPT_NAME']) == 'manage-courier.php') ? 'active-page' : '' ?>"
                        href="manage-courier.php">Manage Courier</a>
                </li>
            </ul>
        </li>
        <?php } ?>
        <?php
                    if($_SESSION['level_id'] == 1){
                ?>
        <li>
            <a <?php if ($ibtv == 7) { ?> class="active" aria-expanded="true" <?php } ?> href="javascript:void(0);"
                data-toggle="collapse" data-target="#stock-in">
                <div class="pull-left"><i class="zmdi zmdi-landscape mr-20"></i><span class="right-nav-text">Manage
                        Stock</span></div>
                <div class="pull-right"><i class="zmdi zmdi-caret-down"></i></div>
                <div class="clearfix"></div>
            </a>
            <ul id="stock-in" class="collapse collapse-level-1 <?php if ($ibtv == 7) { ?> collapse in <?php } ?>">
                <li>
                    <a class="<?php echo (basename($_SERVER['SCRIPT_NAME']) == 'stock-in.php') ? 'active-page' : '' ?>"
                        href="stock-in.php">Stock In & Out</a>
                </li>
                <li>
                    <a class="<?php echo (basename($_SERVER['SCRIPT_NAME']) == 'stock-summary.php') ? 'active-page' : '' ?>"
                        href="stock-summary.php">Stock Summary</a>
                </li>
                <li>
                    <a class="<?php echo (basename($_SERVER['SCRIPT_NAME']) == 'stock-bundle.php') ? 'active-page' : '' ?>"
                        href="stock-bundle.php">Stock Bundle</a>
                </li>
                <li>
                    <a class="<?php echo (basename($_SERVER['SCRIPT_NAME']) == 'stock-discount.php') ? 'active-page' : '' ?>"
                        href="stock-discount.php">Stock Discount</a>
                </li>
            </ul>
        </li>
        <?php } ?>
        <?php
                    if($_SESSION['level_id'] == 1){
                ?>
        <li>
            <a <?php if ($ibtv == 7) { ?> class="active" aria-expanded="true" <?php } ?> href="javascript:void(0);"
                data-toggle="collapse" data-target="#send-requisition">
                <div class="pull-left"><i class="zmdi zmdi-landscape mr-20"></i><span class="right-nav-text">Stock Requisition</span></div>
                <div class="pull-right"><i class="zmdi zmdi-caret-down"></i></div>
                <div class="clearfix"></div>
            </a>
            <ul id="send-requisition" class="collapse collapse-level-1 <?php if ($ibtv == 7) { ?> collapse in <?php } ?>">
                <li>
                    <a class="<?php echo (basename($_SERVER['SCRIPT_NAME']) == 'send-requisition.php') ? 'active-page' : '' ?>"
                        href="send-requisition.php">Stock Requisition</a>
                </li>
                <li>
                    <a class="<?php echo (basename($_SERVER['SCRIPT_NAME']) == 'manage-requisition.php') ? 'active-page' : '' ?>"
                        href="manage-requisition.php">Manage Requisition</a>
                </li>
            </ul>
        </li>
        <?php } ?>
        <?php
                    if($_SESSION['level_id'] == 1){
                ?>
        <li>
            <a <?php if ($ibtv == 7) { ?> class="active" aria-expanded="true" <?php } ?> href="javascript:void(0);"
                data-toggle="collapse" data-target="#sheets">
                <div class="pull-left"><i class="zmdi zmdi-landscape mr-20"></i><span class="right-nav-text">Manage
                        Sheet</span></div>
                <div class="pull-right"><i class="zmdi zmdi-caret-down"></i></div>
                <div class="clearfix"></div>
            </a>
            <ul id="sheets" class="collapse collapse-level-1 <?php if ($ibtv == 7) { ?> collapse in <?php } ?>">
                <li>
                    <a class="<?php echo (basename($_SERVER['SCRIPT_NAME']) == 'manage-sheet.php') ? 'active-page' : '' ?>"
                        href="manage-sheet.php">Manage Sheet</a>
                </li>
            </ul>
        </li>
        <?php } ?>
    </ul>
</div>
<div class="right-sidebar-backdrop"></div>


<div class="modal fade" id="imgprofileupload" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle"
    aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-body">
                <div class="containers">
                    <h3>Select Profile Image</h3>
                    <input type="file" id="imageInput" accept="image/*">
                    <div>
                        <img id="image" style="max-width: 100%; display: none;" />
                    </div>
                    <button id="cropButton" class="btn btn-primary" disabled>Crop & Save</button>
                    <div class="previews" style="display:none">
                        <canvas id="resultCanvas" width="200" height="200"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>