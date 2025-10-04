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
$whr1 = " and welcome_call_issue=1";
if($_SESSION['level_id'] == 4){
  $councellor_id = $_SESSION['sess_admin_id'];
  $whr1 .= " and FIND_IN_SET('$councellor_id', a.councellor_id) > 0";
}
if($_SESSION['level_id'] == 19 || $_SESSION['level_id'] == 20){
  $branchid = getField('branch_id',$tbl_admin,$_SESSION['sess_admin_id']);
  $whr1 .= " and a.branch_id in ($branchid)";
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
                        <h5 class="txt-dark">View Issued
                            <?php if($_REQUEST['status']){ echo "<span style='color:#2e0cdd;'>of ".$stauscontent."</span>"; } ?>
                        </h5>
                    </div>
                    <div class="breadcrumb-section col-lg-6 col-sm-8 col-md-8 col-xs-12">
                        <ol class="breadcrumb">
                            <li><a href="welcome.php">Dashboard</a></li>
                        </ol>
                    </div>
                </div>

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
                                                        <th>Solve</th>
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

    <div class="modal fade" id="remark_div" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
        aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span
                            aria-hidden="true">×</span></button>
                    <h5 class="modal-title" id="exampleModalLabel1">Remark</h5>
                </div>
                <form action="controller.php" method="post">
                    <div class="modal-body">
                        <input type="hidden" name="id" id="remark_id">
                        <input type="text" name="remark" placeholder="Enter Remark" id="" class="form-control" required>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                        <button type="submit" id="solve_issue_btn" name="solve_issue_btn"
                            class="btn btn-primary">Submit</button>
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
                url: "issued-call-ajax.php",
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
    <script>
    function warning_solve(id) {
        Swal.fire({
            title: "Are you sure?",
            text: "Do you want to solve this?",
            icon: "warning",
            showCancelButton: true,
            confirmButtonColor: "#3085d6",
            cancelButtonColor: "#d33",
            cancelButtonText: "No",
            confirmButtonText: "Yes"
        }).then((result) => {
            if (result.isConfirmed) {
                $("#remark_div").modal("show");
                $("#remark_id").val(id);
            }
        });
    }
    </script>
</body>

</html>