<?php 
ob_start(); 
session_start();
include('include/config.php');
include("include/functions.php");
validate_user();
$addtional_role = explode(',',$_SESSION['additional_role']);
if($_SESSION['level_id'] == 14){
    ms_redirect('visit-list.php');
}
if($_SESSION['level_id'] == 13){
    ms_redirect('manage-fee-report.php');
}
$yesterday = date('d-M-Y', strtotime("-1 day"));
$today = date('d-M-Y');
$tomorrow = date('d-M-Y', strtotime("+1 day"));
?>
<!DOCTYPE html>
<html lang="en">


<head>
    <link rel="stylesheet" href="https://code.jquery.com/ui/1.12.1/themes/base/jquery-ui.css">

    <style>
    .canvasjs-chart-credit {
        display: none !important;
    }

    .canvasjs-chart-toolbar {
        display: none !important;
    }

    .canvasjs-chart-canvas {
        border-radius: 5px !important;
    }


    @media only screen and (max-width: 768px) {
        .show_button {
            display: block !important;
        }
    }
    </style>
    <?php include('head.php'); ?>
</head>

<body>
    <!-- Preloader -->
    <div class="preloader-it">
        <div class="la-anim-1"></div>
    </div>
    <!-- /Preloader -->
    <div class="wrapper theme-1-active pimary-color-green">
        <!-- Top Menu Items -->
        <!--  -->
        <?php include("menu.php"); ?>
        <!-- /Top Menu Items -->
        <!-- Main Content -->
        <div class="page-wrapper" style="margin-top: 0;">

            <div class="container-fluid pt-25">
                <h5 style="color:#2a911d; text-align: center;">
                    <?php echo $_SESSION['sess_msg']; $_SESSION['sess_msg']='';  ?></h5>
                <h5 style="color:red;"><?php echo $_SESSION['sess_msg_error']; $_SESSION['sess_msg_error']='';  ?></h5>
                <div class="row heading-bg">
                    <div class="col-lg-6 col-md-4 col-sm-4 col-xs-12">
                        <h5 class="txt-dark">Manage Report
                            <?php if($_REQUEST['status']){ echo "<span style='color:#2e0cdd;'>of ".$stauscontent."</span>"; } ?>
                        </h5>
                    </div>
                    <div class="breadcrumb-section col-lg-6 col-sm-8 col-md-8 col-xs-12">
                        <ol class="breadcrumb">
                            <li><a href="welcome.php">Dashboard</a></li>
                        </ol>
                    </div>
                </div>

                <form method="post" name="searchfrm" id="searchfrm" action="visit-list.php">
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

                                            </select>
                                        </div>
                                    </div>


                                    <div class="col-md-2">
                                        <div class="form-group">
                                            <input type="text" name="filter_start_date" id="filter_start_date"
                                                class="form-control" style="height: 36px;"
                                                value="<?php echo $_REQUEST['filter_start_date']; ?>"
                                                placeholder="Visit Start Date" onfocus="(this.type='date')"
                                                onblur="(this.type='text')">
                                        </div>
                                    </div>

                                    <div class="col-md-2">
                                        <div class="form-group">
                                            <input type="text" name="filter_end_date" id="filter_end_date"
                                                class="form-control" style="height: 36px;"
                                                value="<?php echo $_REQUEST['filter_end_date']; ?>"
                                                placeholder="Visit End Date" onfocus="(this.type='date')"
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
                <!-- GRAPHS -->
                <div class="row">
                    <div class="col-md-6">
                        <div id="Current_Month_Leads_All_Branches" style="height: 400px; width: 100%;"></div>
                    </div>
                    <div class="col-md-6">
                        <div id="Current_Month_visits_All_Branches" style="height: 400px; width: 100%;"></div>
                    </div>
                    <div class="col-md-6 mt-30">
                        <div id="Current_Month_registration_All_Branches" style="height: 400px; width: 100%;"></div>
                    </div>
                    <div class="col-md-6 mt-30">
                        <div id="Current_Month_enrollment_All_Branches" style="height: 400px; width: 100%;"></div>
                    </div>
                    <div class="col-md-6 mt-30">
                        <div id="Current_Month_visits_all_counsellor" style="height: 400px; width: 100%;"></div>
                    </div>
                    <div class="col-md-6 mt-30">
                        <div id="Current_Month_registration_all_counsellor" style="height: 400px; width: 100%;"></div>
                    </div>
                    <div class="col-md-6 mt-30">
                        <div id="Current_Month_enrollments_all_counsellor" style="height: 400px; width: 100%;"></div>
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
            <!-- /Main Content -->

        </div>
        <!-- /#wrapper -->

        <!-- JavaScript -->
        <?php include("footer.php"); ?>
        <script src="js/select2.full.min.js"></script>
        <script src="https://code.jquery.com/ui/1.12.1/jquery-ui.min.js"></script>
        <!-- jQuery -->
        <script>
        $(".select2").select2({
            placeholder: "All Branch",
            allowClear: true
        });
        </script>
</body>


<script src="https://canvasjs.com/assets/script/canvasjs.min.js"></script>
<script>
<?php
    if($_SESSION['level_id'] == 1){
    ?>

function showLoader(chartId) {
    $("#" + chartId).html('<div class="chart-loader"><div class="spinner"></div> Loading...</div>');
}

function hideLoader(chartId) {
    $("#" + chartId + " .chart-loader").remove();
}

<?php
if(isset($_GET['month']) && isset($_GET['year'])){
    $month = $_GET['month'];
    $year = $_GET['year'];
    $month_name = date('F', mktime(0, 0, 0, $month, 1));
}else{
    $month = date('m');
    $year = date('Y');
    $month_name = 'Current';
}


?>

function loadChart(chartId, url, title, type, total_word, bellow_word) {
    showLoader(chartId);

    $.ajax({
        url: url,
        method: "POST",
        dataType: "json",
        data: {
            type: type,
            month: '<?=$month?>',
            year: '<?=$year?>'
        },
        success: function(data) {
            hideLoader(chartId);

            // if (Array.isArray(data) && data.length > 0) {
            var chart = new CanvasJS.Chart(chartId, {
                animationEnabled: true,
                exportEnabled: true,
                theme: "light1",
                title: {
                    text: title,
                    fontFamily: "Arial",
                    fontWeight: "bold",
                    fontSize: 14
                },
                axisY: {
                    includeZero: true,
                    title: total_word,
                    fontFamily: "Arial",
                },
                axisX: {
                    title: bellow_word,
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
                    dataPoints: data
                }]
            });
            chart.render();
            // } else {
            // $("#" + chartId).html('<div class="no-data">No data available</div>');
            // }
        },
        error: function(xhr, status, error) {
            hideLoader(chartId);
            console.log("Error loading chart:", error);
            $("#" + chartId).html('<div class="error-message">Failed to load data</div>');
        }
    });
}

$(document).ready(function() {
    loadChart("Current_Month_Leads_All_Branches", "ajax/chart-ajax.php",
        "<?=$month_name?> Month Leads - All Branches", "leads", "Total Leads", 'Branch');
    loadChart("Current_Month_visits_All_Branches", "ajax/chart-ajax.php",
        "<?=$month_name?> Month Visits - All Branches", "visits", "Total Visits", 'Branch');
    loadChart("Current_Month_registration_All_Branches", "ajax/chart-ajax.php",
        "<?=$month_name?> Month Registrations - All Branches", "registrations", "Total Registration",
        'Branch');
    loadChart("Current_Month_enrollment_All_Branches", "ajax/chart-ajax.php",
        "<?=$month_name?> Month Enrollments - All Branches", "enrollments", "Total Enrollments", 'Branch');
    loadChart("Current_Month_visits_all_counsellor", "ajax/chart-ajax.php",
        "<?=$month_name?> Month Visits - All Counsellors", "counsellor_visit", "Total Visits", 'Counsellor');
    loadChart("Current_Month_registration_all_counsellor", "ajax/chart-ajax.php",
        "<?=$month_name?> Month Registrations - All Counsellors", "counsellor_Registrations",
        "Total Registrations", 'Counsellor');
    loadChart("Current_Month_enrollments_all_counsellor", "ajax/chart-ajax.php",
        "<?=$month_name?> Month Enrollments - All Counsellors", "counsellor_Enrollments",
        "Total Enrollments", 'Counsellor');
});
</script>
<?php } ?>



</html>