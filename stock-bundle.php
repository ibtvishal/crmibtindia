<?php 
ob_start(); 
session_start();
include('include/config.php');
include("include/functions.php");
validate_user();
$_SESSION['whr']='';
$whr = '';
$whr1 = '';

  if($_SESSION['level_id']==19 || $_SESSION['level_id']==4){
    $branchid = getField('branch_id',$tbl_admin,$_SESSION['sess_admin_id']);
    $whr .= " and a.branch_id in ($branchid)";
    $whr1 .= " and a.branch_id in ($branchid)";
  }
 if($_REQUEST['type']){
    $whr .= " and type='{$_REQUEST['type']}'";
 }
 if($_REQUEST['stock_in_party_id']){
    $whr .= " and stock_in_party_id='{$_REQUEST['stock_in_party_id']}'";
 }
 if($_REQUEST['category_id']){
    $whr .= " and category_id='{$_REQUEST['category_id']}'";
 }
 if($_REQUEST['stock_id']){
    $whr .= " and stock_id='{$_REQUEST['stock_id']}'";
 }

if($_REQUEST['filter_start_date'] && $_REQUEST['filter_end_date']){
  $filter_start_date = $_REQUEST['filter_start_date'];
  $filter_end_date = $_REQUEST['filter_end_date'];
  $whr .= " and date(cdate) >= '$filter_start_date' and date(cdate) <= '$filter_end_date'";
}else{
    $startOfWeek = new DateTime();
    $startOfWeek->setISODate((int)$startOfWeek->format('o'), (int)$startOfWeek->format('W'), 1); // 1 = Monday
    
    $endOfWeek = clone $startOfWeek;
    $endOfWeek->modify('+6 days');
    $start_date = $startOfWeek->format('Y-m-d');
    $end_date = $endOfWeek->format('Y-m-d');
    $whr1 .= " and c.date >= '$start_date' and c.date <= '$end_date'";

}

$_SESSION['whr'] = $whr;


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

input::-webkit-outer-spin-button,
input::-webkit-inner-spin-button {
    -webkit-appearance: none;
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
                <h5 style="color:red;"><?php echo $_SESSION['sess_msg_error']; $_SESSION['sess_msg_error']=''; ?></h5>
                <div class="row heading-bg">
                    <div class="col-lg-6 col-md-4 col-sm-4 col-xs-12">
                        <h5 class="txt-dark">Stock Bundle
                            <?php if($_REQUEST['status']){ echo "<span style='color:#2e0cdd;'>of ".$stauscontent."</span>"; } ?>
                        </h5>
                    </div>


                    <div class="breadcrumb-section col-lg-6 col-sm-8 col-md-8 col-xs-12">
                        <ol class="breadcrumb">
                            <li><a href="welcome.php">Dashboard</a></li>
                            <li class="active"><span><a href="javascript:void()" onclick="ShowModal(0, 'Add')">Add Stock
                                        Bundle</a></span></li>
                        </ol>
                    </div>
                </div>

                <div class="row">
                    <div class="col-sm-12">
                        <div class="panel panel-default card-view">
                            <div class="panel-wrapper collapse in">
                                <div class="panel-body">
                                    <div class="table-wrap">
                                        <div class="table-responsive">
                                            <table id="ApplicationList" class="table table-hover display pb-30">
                                                <div class="choose_prog" style="">
                                                </div>
                                                <thead>
                                                    <tr>
                                                        <th>ID</th>
                                                        <th>Bundle Category</th>
                                                        <th>Bundle Name</th>
                                                        <th>Category Name</th>
                                                        <th>Stock Name</th>
                                                        <th>Price</th>
                                                        <th>Language</th>
                                                        <th>Min Request</th>
                                                        <th>Display Order</th>
                                                        <th>Status</th>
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
    <div class="modal fade" id="exampleModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
        aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <input type="hidden" name="id" id="id" value="">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span
                            aria-hidden="true">×</span></button>
                    <h5 class="modal-title" id="exampleModalLabel1">Add</h5>
                </div>

                <div class="modal-body">
                    <form action="controller.php" method="post" id="submit_form">
                        <div id="get_data"></div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                    <button type="submit" name="btn_stock_bundle_submit" id="btnSubmit"
                        class="btn btn-primary">Submit</button>
                </div>
                </form>
            </div>

        </div>
    </div>
    <?php include("footer.php"); ?>
    <script src="js/select2.full.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.2.2/js/dataTables.buttons.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.2.2/js/buttons.html5.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.2.2/js/buttons.print.min.js"></script>

    <script type="text/javascript">
    $(".select2").select2({
        placeholder: "All Branches",
        allowClear: true
    });

    var dataTable = $('#ApplicationList').DataTable({
        "processing": true,
        "serverSide": true,
        "stateSave": false,
        "lengthMenu": [
            [50, 100, 500, 1000, 1500],
            [50, 100, 500, 1000, 1500]
        ],
        "pageLength": 50,
        "aoColumnDefs": [{
                "bSortable": false,
                "aTargets": [0, 1, 2, 3, 4, 5, 6]
            },
            {
                "bSearchable": false,
                "aTargets": [0, 1, 2, 3, 4, 5, 6]
            }
        ],
        "ajax": {
            url: "stock-bundle-ajax.php",
            type: "post",
            error: function() {
                $(".product-grid-error").html("");
                $("#product-grid").append(
                    '<tbody class="product-grid-error"><tr><th colspan="3">No data found in the server</th></tr></tbody>'
                );
                $("#product-grid_processing").css("display", "none");
            }
        },
        "fnRowCallback": function(nRow, aData, iDisplayIndex, iDisplayIndexFull) {
            if (aData[6] == "Class Taken") {
                $('td', nRow).css({
                    'background-color': 'green',
                    'color': 'white'
                });;
            } else if (aData[6] == "Leave") {
                $('td', nRow).css({
                    'background-color': 'red',
                    'color': 'white'
                });
            } else {
                $('td', nRow).css('background-color', '');
            }


        }
        <?php
        if($_SESSION['level_id'] == 1){
        ?>,
        "dom": '<"top"lfB>rt<"bottom"ip><"clear">',
        "buttons": [{
            extend: 'csvHtml5',
            text: 'Download CSV',
            title: 'Lead List',
            exportOptions: {
                columns: ':not(:last-child)' // Exclude last three columns
            }
        }]
        <?php } ?>
    })
    </script>
    <script>
    function ShowModal(val, title) {
        $.ajax({
            type: "POST",
            url: 'controller.php',
            data: {
                get_stock_bundle_data: val
            },
            success: function(data) {
                $("#exampleModalLabel1").html(title + " Stock Bundle");
                $("#exampleModal").modal('show');
                $("#get_data").html(data);
            }
        });
    }
    </script>
    <script>
    function submit() {
        $("#submit_form").submit();
    }
    </script>
    <script>
    function changeStatusRecord(id, val) {
        if (val.checked) {
            status = 1;
        } else {
            status = 0;
        }
        $.ajax({
            type: "post",
            url: "controller.php",
            data: {
                'changeStatusRecord': id,
                'status': status
            },
            success: function(data) {

            }
        });
    }
    </script>
    <script>
    function chagnedisplayOrder(id, ival) {
        $.ajax({
            type: "GET",
            url: 'ajax/getModalData.php',
            data: {
                id: id,
                ival: ival,
                type: 'changeStockBundleDisplayOrder'
            }, //set data
            beforeSend: function() {},
            success: function(response) {
                $("#sess_msg").html("Order successfully updated.");
                setTimeout(function() {
                    $("#sess_msg").hide();
                }, 1000);
            }
        });

    }
    </script>
</body>

</html>