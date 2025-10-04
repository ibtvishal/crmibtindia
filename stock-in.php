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
    right: 0;
    margin-top: -8px;
    position: absolute;
    top: 0px;
    transition: all 0.3s ease-in-out;
    width: 24px;
}

.material-switch>input[type="checkbox"]:checked+label::before {
    background: inherit;
    opacity: 0.5;
    left: 0;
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
                <h5 style="color:red;"><?php echo $_SESSION['sess_msg_error']; $_SESSION['sess_msg_error']='';  ?></h5>
                <div class="row heading-bg">
                    <div class="col-lg-6 col-md-4 col-sm-4 col-xs-12">
                        <h5 class="txt-dark">Stock In & Out
                            <?php if($_REQUEST['status']){ echo "<span style='color:#2e0cdd;'>of ".$stauscontent."</span>"; } ?>
                        </h5>
                    </div>


                    <div class="breadcrumb-section col-lg-6 col-sm-8 col-md-8 col-xs-12">
                        <ol class="breadcrumb">
                            <li><a href="welcome.php">Dashboard</a></li>
                        </ol>
                    </div>
                </div>
                <div class="row mb-20">
                    <buton class="btn btn-success" onclick="ShowModal(0, 'Add','In')">Stock In</buton>
                    <buton class="btn btn-success" onclick="ShowModal(0, 'Add','Out')">Stock Out</buton>
                </div>
                <form action="" id="submit_form" method="post">
                    <div class="row">
                        <div class="col-md-3">
                            <div class="form-group">
                                <select name="type" id="type" class="form-control form-select" onchange="submit()">
                                    <option value="">Select Stock Type</option>
                                    <option value="In" <?php echo $_REQUEST['type'] == 'In' ? 'selected' : ''  ?>>
                                        In</option>
                                    <option value="Out" <?php echo $_REQUEST['type'] == 'Out' ? 'selected' : ''  ?>>
                                        Out</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <select class="form-control" id="category_id" name="category_id" onchange="submit()">
                                    <option value="">Select Stock Category</option>
                                    <?php
                                            $gets = $obj->query("SELECT * FROM $tbl_stock_category where status=1");
                                            while($res = $obj->fetchNextObject($gets)){
                                                ?>
                                    <option value="<?=$res->id?>"
                                        <?=$_REQUEST['category_id'] == $res->id ? 'selected' : ''?>>
                                        <?=$res->name?></option>
                                    <?php
                                            }
                                            ?>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <select class="form-control" id="stock_id" name="stock_id" onchange="submit()">
                                    <option value="">Select Stock</option>
                                    <?php
                                        $whr = '';
                                        if($_REQUEST['category_id']){
                                            $whr = " and category_id='{$_REQUEST['category_id']}'";
                                        }
                                            $gets = $obj->query("SELECT * FROM $tbl_stock where status=1 $whr");
                                            while($res = $obj->fetchNextObject($gets)){
                                                ?>
                                    <option value="<?=$res->id?>" <?=$_REQUEST['stock_id'] == $res->id ? 'selected' : ''?>>
                                        <?=$res->name?></option>
                                    <?php
                                            }
                                            ?>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <select class="form-control" id="stock_in_party_id" name="stock_in_party_id"
                                    onchange="submit()">
                                    <option value="">Select In Party</option>
                                    <?php
                                            $gets = $obj->query("SELECT * FROM $tbl_stock_party where 1=1 and type='In'");
                                            while($res = $obj->fetchNextObject($gets)){
                                                ?>
                                    <option value="<?=$res->id?>"
                                        <?=$get->stock_in_party_id == $res->id ? 'selected' : ''?>><?=$res->name?>
                                    </option>
                                    <?php
                                            }
                                            ?>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="form-group">
                                <input type="text" name="filter_start_date" id="filter_start_date" class="form-control"
                                    style="height: 36px;" value="<?php echo $_REQUEST['filter_start_date']; ?>"
                                    placeholder="Start Date" onfocus="(this.type='date')" onblur="(this.type='text')">
                            </div>
                        </div>

                        <div class="col-md-2">
                            <div class="form-group">
                                <input type="text" name="filter_end_date" id="filter_end_date" class="form-control"
                                    style="height: 36px;" value="<?php echo $_REQUEST['filter_end_date']; ?>"
                                    placeholder="End Date" onfocus="(this.type='date')" onblur="(this.type='text')">
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="form-group">
                                <button type="submit" name="subit" class="btn btn-primary download_csv_button"
                                    style="width: 170px; height: 40px;">Submit</button>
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
                                        <div class="table-responsive">
                                            <table id="ApplicationList" class="table table-hover display  pb-30">
                                                <div class="choose_prog" style="">
                                                </div>
                                                <thead>
                                                    <tr>
                                                        <th>ID</th>
                                                        <th>Date & Time</th>
                                                        <th>Stock Type</th>
                                                        <th>Category</th>
                                                        <th>Item</th>
                                                        <th>Quantity</th>
                                                        <th>Stock In Party</th>
                                                        <th>Person Name</th>
                                                        <!-- <th>Action</th> -->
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
                    <button type="submit" name="btn_stock_in_submit" id="btnSubmit"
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
            url: "stock-in-ajax.php",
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
    function ShowModal(val, title, type) {
        $.ajax({
            type: "POST",
            url: 'controller.php',
            data: {
                get_stock_in_data: val,
                type: type
            },
            success: function(data) {
                $("#exampleModalLabel1").html(title + " Stock "+type);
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
</body>

</html>