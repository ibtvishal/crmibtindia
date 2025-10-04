<?php 
ob_start(); 
session_start();
include('include/config.php');
include("include/functions.php");
validate_user();
$addtional_role = explode(',',$_SESSION['additional_role']);
if($_SESSION['level_id'] == 2){
    ms_redirect('demo-report.php');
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

    .btn_date {
        height: 40px;
        color: black !important;
        /* border: 1px solid #ccc; */
        box-shadow: rgba(100, 100, 111, 0.2) 0px 7px 29px 0px !important;
        background: white;
    }

    .btn_date:hover {
        color: black !important;
        box-shadow: rgba(0, 0, 0, 0.35) 0px 5px 15px !important;
    }

    .active_btn_date {
        background: #4e9de6 !important;
        color: white !important;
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
                <form action="" id="form_submit" method="get" class="">
                    <input type="hidden" name="perfor" id="perform"
                        value="<?=isset($_GET['perfor']) ? $_GET['perfor'] : "Today's"?>">
                    <center>
                        <div class="row show_button" style="display: flex;justify-content: center;">
                            <div class="col-md-2" style="display:none">
                                <div class="form-group">
                                    <input type="text" name="from_date" id="from_date" class="form-control"
                                        style="height: 36px;" value="<?php echo $_GET['from_date']; ?>"
                                        placeholder="From Date" onfocus="(this.type='date')"
                                        onblur="(this.type='text')">
                                </div>
                            </div>
                            <div class="col-md-2" style="display:none">
                                <div class="form-group">
                                    <input type="text" name="to_date" id="to_date" class="form-control"
                                        style="height: 36px;" value="<?php echo $_GET['to_date']; ?>"
                                        placeholder="To Date" onfocus="(this.type='date')" onblur="(this.type='text')">
                                </div>
                            </div>

                            <div class="col-md-2">
                                <div class="form-group">
                                    <button type="button"
                                        class="btn btn_date <?=isset($_GET['from_date']) && $_GET['from_date'] == date('Y-m-d',strtotime($yesterday)) ? 'active_btn_date' : ''?>"
                                        style="height: 40px;"
                                        onclick="change_date('<?=date('Y-m-d',strtotime($yesterday))?>','Yesterday\'s')">Yesterday
                                        (<?=$yesterday?>)</button>
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="form-group">
                                    <button type="button"
                                        class="btn btn_date <?=isset($_GET['from_date']) ? '' : 'active_btn_date'?> <?=isset($_GET['from_date']) && $_GET['from_date'] == date('Y-m-d',strtotime($today)) ? 'active_btn_date' : ''?>"
                                        style="height: 40px; position: relative;" id="dateButton">
                                        <?=isset($_GET['perfor']) && $_GET['perfor'] != "Yesterday's" && $_GET['perfor'] != "Tomorrow's" ? 'Selected ('.date('d-M-Y',strtotime($_GET['to_date'])) .')' : 'Today ('.$today.')'?>
                                    </button>
                                    <div id="calendar" style="display: none; z-index: 1000;"></div>

                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="form-group">
                                    <button type="button"
                                        class="btn btn_date <?=isset($_GET['from_date']) && $_GET['from_date'] == date('Y-m-d',strtotime($tomorrow)) ? 'active_btn_date' : ''?>"
                                        style="height: 40px;"
                                        onclick="change_date('<?=date('Y-m-d',strtotime($tomorrow))?>','Tomorrow\'s')">Tomorrow
                                        (<?=$tomorrow?>)</button>
                                </div>
                            </div>
                        </div>
                    </center>
                </form>
                <div id="get_todays_performance_data"></div>
                <div id="get_todays_expected_data"></div>

                <?php 
                if($_SESSION['level_id'] == 1 || $_SESSION['level_id'] == 19){
                ?>
                <h5 style="text-align: center; text-transform: none;margin-bottom: 10px;">
                    <span style="background: #4e9de6;color: white;padding: 5px;">Monthly Stats</span>
                </h5>

                <form action="" id="form_submit1" method="get" class="">
                        <div class="row show_button" style="display: flex;justify-content: center;">
                            <div class="col-md-2">
                                <div class="form-group">
                                    <select name="month" class="form-control">
                                        <option value="">Select Month</option>
                                        <option <?=$_GET['month'] == '1' ? 'selected' : ''?> value="1">January</option>
                                        <option <?=$_GET['month'] == '2' ? 'selected' : ''?> value="2">February</option>
                                        <option <?=$_GET['month'] == '3' ? 'selected' : ''?> value="3">March</option>
                                        <option <?=$_GET['month'] == '4' ? 'selected' : ''?> value="4">April</option>
                                        <option <?=$_GET['month'] == '5' ? 'selected' : ''?> value="5">May</option>
                                        <option <?=$_GET['month'] == '6' ? 'selected' : ''?> value="6">June</option>
                                        <option <?=$_GET['month'] == '7' ? 'selected' : ''?> value="7">July</option>
                                        <option <?=$_GET['month'] == '8' ? 'selected' : ''?> value="8">August</option>
                                        <option <?=$_GET['month'] == '9' ? 'selected' : ''?> value="9">September
                                        </option>
                                        <option <?=$_GET['month'] == '10' ? 'selected' : ''?> value="10">October
                                        </option>
                                        <option <?=$_GET['month'] == '11' ? 'selected' : ''?> value="11">Movember
                                        </option>
                                        <option <?=$_GET['month'] == '12' ? 'selected' : ''?> value="12">December
                                        </option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="form-group">
                                    <select name="year" class="form-control">
                                        <option value="">Select Year</option>
                                        <option <?=$_GET['year'] == '2025' ? 'selected' : ''?> value="2025">2025
                                        </option>
                                        <option <?=$_GET['year'] == '2026' ? 'selected' : ''?> value="2026">2026
                                        </option>
                                        <option <?=$_GET['year'] == '2027' ? 'selected' : ''?> value="2027">2027
                                        </option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="form-group">
                                    <input type="submit" class="btn btn-primary" value="Submit">
                                </div>
                            </div>
                        </div>
                </form>
                <!-- GRAPHS -->
                <div class="row">
                    <h5 style="text-align: center; text-transform: none;margin-bottom: 10px;">
                        <span style="background: #4e9de6;color: white;padding: 5px;">Branch Stats</span>
                    </h5>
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
                </div>
                <div class="row">
                    <h5 style="text-align: center; text-transform: none;margin-bottom: 10px;margin-top:25px">
                        <span style="background: #4e9de6;color: white;padding: 5px;">Counsellor Stats</span>
                    </h5>
                    <div class="col-md-6 mt-10">
                        <div id="Current_Month_visits_all_counsellor" style="height: 400px; width: 100%;"></div>
                    </div>
                    <div class="col-md-6 mt-10">
                        <div id="Current_Month_registration_all_counsellor" style="height: 400px; width: 100%;"></div>
                    </div>
                    <div class="col-md-6 mt-30">
                        <div id="Current_Month_enrollments_all_counsellor" style="height: 400px; width: 100%;"></div>
                    </div>
                    <div class="col-md-6 mt-30">
                        <div id="Current_Month_visit_all_sourse" style="height: 400px; width: 100%;"></div>
                    </div>
                </div>
                <div class="row">
                    <h5 style="text-align: center; text-transform: none;margin-bottom: 10px;margin-top:25px">
                        <span style="background: #4e9de6;color: white;padding: 5px;">Overall Stats</span>
                    </h5>
                    <div class="col-md-6 mt-10">
                        <div id="Overall_registration_All_Branches" style="height: 400px; width: 100%;"></div>
                    </div>
                    <div class="col-md-6 mt-10">
                        <div id="Overall_conversion_rate" style="height: 400px; width: 100%;"></div>
                    </div>
                  
                </div>
                <?php } ?>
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
        <script src="https://code.jquery.com/ui/1.12.1/jquery-ui.min.js"></script>
        <script src="https://cdn.canvasjs.com/canvasjs.min.js"></script>
        <!-- jQuery -->

</body>

<script type="text/javascript">
/*Accordion js*/
$(document).on('show.bs.collapse', '.panel-collapse', function(e) {
    $(this).siblings('.panel-heading').addClass('activestate');
});

$(document).on('hide.bs.collapse', '.panel-collapse', function(e) {
    $(this).siblings('.panel-heading').removeClass('activestate');
});
$(".panel-heading").on("click", function() {
    $(".panel-heading").removeClass("activestate");
});



function getAppRecord(status) {
    $('#searchfrm').append('<input name="status" value="' + status + '" type="hidden"/>');
    $("#searchfrm").submit();
}

function getAppRecord2(status) {
    $('#searchfrm2').append('<input name="statuss1" value="' + status + '" type="hidden"/>');
    $("#searchfrm2").submit();
}

function getAppRecords(status) {
    $('#sent_not_submit').append('<input name="statuss" value="' + status + '" type="hidden"/>');
    $("#sent_not_submit").submit();
}
</script>


<script>
<?php
    if($_SESSION['level_id'] == 1 || $_SESSION['level_id'] == 19 || $_SESSION['level_id'] == 4 || $_SESSION['level_id'] == 9){
    ?>

function get_todays_expected_data() {
    $("#get_todays_expected_data").html(`
            <div style="text-align:center">
                <h4>Today's Performance Loading...</h4>
                <i class="fas fa-spinner fa-spin" style="font-size:24px;"></i>
            </div>
        `);
    var from_date = "<?=isset($_GET['from_date']) ? $_GET['from_date'] : ''?>";
    var to_date = "<?=isset($_GET['to_date']) ? $_GET['to_date'] : ''?>";
    var perform = $("#perform").val();
    $.ajax({
        method: "post",
        url: "ajax/welcome-data.php",
        data: {
            expected_data: 1,
            from_date: from_date,
            to_date: to_date,
            perform: perform
        },
        success: function(data) {
            $("#get_todays_expected_data").html(data);
        }
    })
}
<?php } ?>

function show_performance() {
    $("#get_todays_performance_data").html(`
            <div style="text-align:center">
                <h4>Today's Performance Loading...</h4>
                <i class="fas fa-spinner fa-spin" style="font-size:24px;"></i>
            </div>
        `);
    var from_date = "<?=isset($_GET['from_date']) ? $_GET['from_date'] : ''?>";
    var to_date = "<?=isset($_GET['to_date']) ? $_GET['to_date'] : ''?>";
    var perform = $("#perform").val();
    $.ajax({
        method: "post",
        url: "ajax/welcome-data.php",
        data: {
            today_performance: 1,
            from_date: from_date,
            to_date: to_date,
            perform: perform
        },
        success: function(data) {
            $("#get_todays_performance_data").html(data);
        }
    })
}

window.onload = function() {
    show_performance();
    <?php
            if($_SESSION['level_id'] == 1 || $_SESSION['level_id'] == 19 || $_SESSION['level_id'] == 4){
            ?>
    get_todays_expected_data();
    <?php } ?>
};
</script>
<script src="https://cdn.canvasjs.com/canvasjs.min.js"></script>
<script>
function show_graphs() {
    $("#get_graph_data").html(`
            <div style="text-align:center">
                <h4>Graphs Loading...</h4>
                <i class="fas fa-spinner fa-spin" style="font-size:24px;"></i>
            </div>
        `);
    $.ajax({
        method: "post",
        url: "ajax/welcome-data.php",
        data: {
            graph_data: 1
        },
        success: function(data) {
            $("#get_graph_data").html(data);
        }
    })
}
</script>
<script>
function show_counters() {
    $("#get_counter_data").html(`
            <div style="text-align:center">
                <h4>Counters Loading...</h4>
                <i class="fas fa-spinner fa-spin" style="font-size:24px;"></i>
            </div>
        `);
    $.ajax({
        method: "post",
        url: "ajax/welcome-data.php",
        data: {
            counter_data: 1
        },
        success: function(data) {
            $("#get_counter_data").html(data);
        }
    })
}
</script>
<script>
function change_date(date, perform) {
    $("#from_date").val(date);
    $("#to_date").val(date);
    $("#perform").val(perform);
    $("#form_submit").submit();
}
</script>
<script>
$(document).ready(function() {
    const today = new Date();

    // Disable yesterday and tomorrow
    function disableSpecificDates(date) {
        const yesterday = new Date(today);
        yesterday.setDate(today.getDate() - 1);

        const tomorrow = new Date(today);
        tomorrow.setDate(today.getDate() + 1);

        if (
            date.toDateString() === yesterday.toDateString() ||
            date.toDateString() === tomorrow.toDateString()
        ) {
            return [false, "", "Date disabled"];
        }
        return [true, "", ""];
    }

    $("#calendar").datepicker({
        dateFormat: "yy-mm-dd",
        beforeShowDay: disableSpecificDates,
        onSelect: function(dateText) {
            $("#calendar").hide();
            const [year, month, day] = dateText.split("-");
            const dateObject = new Date(year, month - 1, day);
            const monthName = dateObject.toLocaleString("default", {
                month: "short"
            });

            const formattedDate = `${day}-${monthName}-${year}`;
            change_date(dateText, formattedDate);
        }
    });

    // Show calendar on button click
    $("#dateButton").click(function(event) {
        const offset = $(this).offset();
        const height = $(this).outerHeight();
        $("#calendar").css({
            top: offset.top + height + 5 + "px",
            left: offset.left + "px"
        }).toggle(); // Toggle visibility
        event.stopPropagation(); // Prevent document click from closing
    });

    // Prevent calendar from closing when clicking inside
    $("#calendar").click(function(event) {
        event.stopPropagation(); // Stop event from reaching document
    });

    // Hide calendar when clicking outside
    $(document).click(function(event) {
        if (!$(event.target).closest("#calendar, #dateButton").length) {
            $("#calendar").hide();
        }
    });
});
</script>
<script src="https://canvasjs.com/assets/script/canvasjs.min.js"></script>
<script>
<?php
    if($_SESSION['level_id'] == 1 || $_SESSION['level_id'] == 19){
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
        "<?=$month_name?> Month Admission - All Branches", "enrollments", "Total Admission", 'Branch');
    loadChart("Current_Month_visits_all_counsellor", "ajax/chart-ajax.php",
        "<?=$month_name?> Month Visits - All Counsellors", "counsellor_visit", "Total Visits", 'Counsellor');
    loadChart("Current_Month_registration_all_counsellor", "ajax/chart-ajax.php",
        "<?=$month_name?> Month Registrations - All Counsellors", "counsellor_Registrations",
        "Total Registrations", 'Counsellor');
    loadChart("Current_Month_enrollments_all_counsellor", "ajax/chart-ajax.php",
        "<?=$month_name?> Month Admission - All Counsellors", "counsellor_Enrollments",
        "Total Admission", 'Counsellor');
    loadChart("Current_Month_visit_all_sourse", "ajax/chart-ajax.php",
        "<?=$month_name?> Month Visit - All Source", "source_Visit",
        "Total Visit", 'Source');
    loadChart("Overall_registration_All_Branches", "ajax/chart-ajax.php",
        "Overall Registrations - All Branches", "overall_registrations",
        "Total Registration", 'Branch');
    loadChart("Overall_conversion_rate", "ajax/chart-ajax.php",
        "Overall Conversion Rate - All Branches", "Overall_conversion_rate",
        "Total Percentage", 'Branch');
});
</script>
<?php } ?>



</html>