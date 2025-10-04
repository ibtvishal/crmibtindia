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

$order_id = base64_decode($_GET['id']);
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

.plus,
.minus {
    cursor: pointer;
}

th,
td {
    border: 1px solid #ccc;
    padding: 8px 13px;
    text-align: center;
    word-wrap: break-word;
    word-break: break-word;
}

th {
    background-color: #f5f5f5;
}

.sub-table th {
    background-color: #fafafa;
}

/* sub rows hidden */
.sub-row {
    display: none;
}

/* Tiny arrow button */
.expand-btn {
    cursor: pointer;
    font-size: 14px;
    background: none;
    border: none;
    padding: 0;
    margin: 0;
    color: #333;
}

.expand-btn:hover {
    color: #000;
}
/* Common Input & Textarea */
/* Input Styling */
input.form-control,
textarea.form-control {
    margin: 0;
    border: 1px solid #ccc;
    border-radius: 100px;        /* Rounded pill */
    padding: 10px 14px;
    font-size: 14px;
    color: #333;
    background-color: #fff;
    transition: all 0.3s ease;
    width: 100%;
}

/* Select Box Styling */
select.form-control {
    margin: 0;
    border: 1px solid #ccc;
    border-radius: 50px;          /* little less rounded so text fits */
    padding: 8px 35px 8px 14px;   /* reduced vertical padding */
    font-size: 12px;              /* or 11.5px if you want smaller */
    color: #333;
    background-color: #fff;
    transition: all 0.3s ease;
    width: 100%;

    /* Custom dropdown arrow */
    appearance: none;
    background-image: url('data:image/svg+xml;utf8,<svg fill="black" height="20" width="20" viewBox="0 0 20 20"><path d="M5.5 7l4.5 4.5L14.5 7z"/></svg>');
    background-repeat: no-repeat;
    background-position: right 12px center;
    background-size: 16px;
}

/* Fix for focus */
select.form-control:focus,
input.form-control:focus,
textarea.form-control:focus {
    border-color: #000;
    box-shadow: 0 0 5px rgba(0, 0, 0, 0.5);
    outline: none;
}

/* Specific for payment select */
.payment-select {
    font-size: 12px !important;
}


/* Plus-Minus Counter */
.input_counter {
    display: inline-flex;
    align-items: center;
    border: 1px solid #ccc;
    border-radius: 8px;
    overflow: hidden;
    background: #fff;
}

.input_counter input {
    width: 50px;
    text-align: center;
    border: none;
    outline: none;
    font-size: 14px;
    padding: 6px;
}

.input_counter .plus,
.input_counter .minus {
    width: 32px;
    height: 32px;
    display: flex;
    align-items: center;
    justify-content: center;
    background: #f9f9f9;
    color: #333;
    cursor: pointer;
    transition: all 0.2s ease-in-out;
}

.input_counter .plus:hover,
.input_counter .minus:hover {
    background: #4e9de6;
    color: #fff;
}

/* Force correct icons */
.input_counter .plus i::before {
    content: "\f068"; /* minus icon */
    font-family: "Font Awesome 5 Free";
    font-weight: 900;
}

.input_counter .minus i::before {
    content: "\f067"; /* plus icon */
    font-family: "Font Awesome 5 Free";
    font-weight: 900;
}

/* ---------------- RESPONSIVE FOR ANDROID / MOBILE ---------------- */
@media (max-width: 768px) {
    .col-md-3, .col-md-4, .col-md-6 {
        width: 100% !important;   /* Columns full width */
        margin-bottom: 12px;      /* Spacing between fields */
    }

    .form-control {
        font-size: 16px;          /* Bigger text for touch */
        padding: 12px 16px;
    }

    button, .btn {
        width: 100%;              /* Button full width */
        border-radius: 100px;     /* Rounded-pill button */
        padding: 12px;
        font-size: 16px;
        text-align: center;
        display: block;
    }

    .input_counter {
        width: 100%;              /* Counter full width */
        justify-content: space-between;
    }
}

/* Attractive h4 headings */
/* Style sab h4 ke liye, except .txt-dark */
h4:not(.txt-dark) {
    font-size: 1.5rem;
    font-weight: 700;
    margin-bottom: 18px;
    position: relative;
    padding-left: 32px;
    letter-spacing: 1px;
    background: linear-gradient(90deg, #c2e1fdff 60%, transparent 100%);
    border-radius: 8px;
    display: flex;
    align-items: center;
    min-height: 44px;
}

h4:not(.txt-dark)::before {
    content: "\f02b"; /* FontAwesome book icon */
    font-family: "Font Awesome 5 Free";
    font-weight: 900;
    color: #4e71ff;
    font-size: 1.2em;
    margin-right: 12px;
    margin-left: -24px;
    display: inline-block;
}


/* Modern Toggle Button Checkbox Style */
:root {
    --background-color: #6caae4ff;
    --border-color: #d9d9d9;
    --text-color-primary: #2d2d2d;
    --checked-color: #6caae4ff;
}

.toggle__button__container {
    max-width: 500px;
    padding: 0;
    border: none;
    display: flex;
    flex-flow: row wrap;
    gap: 1rem;
}

.toggle__button {
    position: relative;
    width: fit-content;
    padding: 1rem 1.5rem;
    border: 1px solid var(--border-color);
    border-radius: 2rem;
    color: var(--text-color-primary);
    background-color: whitesmoke;
    font-size: 1rem;
    display: inline-flex;
    justify-content: center;
    align-items: center;
    gap: 0.5rem;
    cursor: pointer;
    transition: background-color 0.3s ease, color 0.3s ease;
}

.toggle__button input[type="checkbox"] {
    position: absolute;
    inset: 0;
    appearance: none;
    z-index: -1;
    /* hide real checkbox */
}

.toggle__button input[type="checkbox"]:checked+i,
.toggle__button input[type="checkbox"]:checked+i+.text,
.toggle__button:has(input[type="checkbox"]:checked) {
    color: #6caae4ff;
    background-color: var(--checked-color);
}
.toggle__button:has(input[type="checkbox"]:checked) {
    background-color: #6caae4ff !important; /* Pure blue background */
    color: #000 !important; /* Text black hi rahe */
    border-color: #6caae4ff; /* Border bhi blue ho jaye */
}
.toggle__button:has(input[type="checkbox"]:checked) i {
    color: #000 !important;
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
                        <h4 class="txt-dark ">Stock Requisition
                            <?php if($_REQUEST['status']){ echo "<span style='color:#2e0cdd;'>of ".$stauscontent."</span>"; } ?>
                        </h4>
                    </div>

                    <div class="breadcrumb-section col-lg-6 col-sm-8 col-md-8 col-xs-12">
                        <ol class="breadcrumb">
                            <li><a href="welcome.php">Dashboard</a></li>
                        </ol>
                    </div>
                </div>

                <div class="tabs tabs_new">
                    <?php
                    if(!isset($_GET['id'])){
                    ?>
                    <div class="row">
                        <div class="col-sm-12">
                            <div class="panel panel-default card-view">
                                <div class="stock_table mt-2">
                                    <form name="searchfrm" id="searchfrm">
                                        <input type="hidden" name="action" value="search">
                                        <div class="row" style="padding: 20px 0;">
                                            <div class="col-md-6">
                                                <div class="course_tabs toggle__button__container">
                                            <?php
                                                $stsql = $obj->query("select * from $tbl_bundle_category where status=1");
                                                while($stResult = $obj->fetchNextObject($stsql)){ ?>
                                            <label class="toggle__button">
                                                <input type="checkbox" name="stocktype[]"
                                                    id="checkbox<?php echo $stResult->id; ?>" onclick="do_search();"
                                                    value="<?php echo $stResult->id; ?>" />
                                                <!-- Optional: Add an icon span -->
                                                <i class="fa fa-tag"></i>
                                                <span><?php echo stripcslashes($stResult->name); ?></span>
                                            </label>
                                            <?php } ?>
                                        </div>
                                            </div>
                                            <div class="col-md-3">
                                                <div>
                                                    <select name="lang_id" class="form-control" onchange="do_search();">
                                                        <option value="">Select Language</option>
                                                        <option value="English">English</option>
                                                        <option value="Hindi">Hindi</option>
                                                        <option value="Punjabi">Punjabi</option>
                                                        <option value="N/A">N/A</option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-md-3">
                                                <div>
                                                    <input type="text" name="keysearch" id="keysearch"
                                                        class="form-control" onkeydown="do_search()"
                                                        placeholder="Search Stock Item">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="all_search">
                                        </div>
                                    </form>
                                    <div class="table-responsive">
                                        <table class="table table-bordered text-center">
                                            <thead>
                                                <tr>
                                                    <th scope="col">Bundle Category</th>
                                                    <th scope="col">Bundle Name</th>
                                                    <th scope="col">Language</th>
                                                    <th scope="col">Items</th>
                                                    <th scope="col">Rate</th>
                                                    <th scope="col">Discount</th>
                                                    <th scope="col">Net Rate</th>
                                                    <th scope="col">Quantity</th>
                                                </tr>
                                            </thead>
                                            <tbody id="searchrequisitionlist">
                                                <?php
                                            $center_id = getField('branch_id',$tbl_admin,$_SESSION['sess_admin_id']);
                                            $stisql = $obj->query("select * from $tbl_stock_bundle where status=1 group by unique_number order by displayorder asc");
                                            while($stiResult = $obj->fetchNextObject($stisql)){
                                            $dsql = $obj->query("SELECT discount,net_amount from $tbl_stock_discount where branch_id='$center_id' and bundle_id='{$stiResult->unique_number}' order by id desc",-1);
                                            $dresult = $obj->fetchNextObject($dsql);
                                             $stisqls = $obj->fetchNextObject($obj->query("select * from $tbl_cart_bundle where status=1 and center_id='$center_id' and bundle_id='{$stiResult->unique_number}' order by id desc"));
                                             $stisql1 = $obj->numRows($obj->query("select * from $tbl_stock_bundle where status=1 and unique_number='{$stiResult->unique_number}' order by id desc"));
                                    
                                            ?>
                                                <tr>
                                                    <td><?php echo getField('name',$tbl_bundle_category,$stiResult->category_id) ?>
                                                    <td><?php echo $stiResult->name; ?></td>
                                                    <td><?php echo $stiResult->language; ?></td>
                                                    <td> Items <a href="javascript:void"
                                                            onclick="get_details(<?=$stiResult->unique_number?>)"><i
                                                                class="fa fa-eye"></i></a></td>
                                                    </td>
                                                    <td><?php echo $stiResult->price ?></td>
                                                    <td><?=$dresult->discount ?? 0?></td>
                                                    <td><?php echo $stiResult->price - $dresult->discount; ?></td>
                                                    <td>
                                                         <div class="input_counter">
                                                             <span class="plus"
                                                             data-four="<?php echo $stiResult->unique_number; ?>">
                                                             <i class="fas fa-minus"
                                                             onclick="return minu_requisition(<?php echo $stiResult->unique_number; ?>,<?php echo $stiResult->price; ?>,<?php echo $dresult->discount ?? 0; ?>,<?php echo $stiResult->price - $dresult->discount; ?>,<?php echo $stiResult->min_request; ?>,0);"></i>
                                                            </span>
                                                            <input type="text" name="qty"
                                                                id="qty<?php echo $stiResult->unique_number;?>"
                                                                value="<?=$stisqls->quantity ?? 0?>"
                                                                onchange="return add_requisitionn(<?php echo $stiResult->unique_number; ?>,<?php echo $stiResult->price; ?>,<?php echo $dresult->discount ?? 0; ?>,<?php echo $stiResult->price - $dresult->discount; ?>,<?php echo $stiResult->min_request; ?>, '0');" />
                                                            <span class="minus"
                                                            data-four="<?php echo $stiResult->unique_number; ?>">
                                                                <i class="fas fa-plus"
                                                                    onclick="return add_requisition(<?php echo $stiResult->unique_number; ?>,<?php echo $stiResult->price; ?>,<?php echo $dresult->discount ?? 0; ?>,<?php echo $stiResult->price - $dresult->discount; ?>,<?php echo $stiResult->min_request; ?>,0);"></i>
                                                            </span>
                                                        </div>
                                                    </td>
                                                </tr>
                                                <?php }?>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <?php } ?>
                    <h4>Requisition Items</h4>
                    <div class="row">
                        <div class="col-sm-12">
                            <div class="panel panel-default card-view">
                                <div id="stock_table" class="stock_table mt-2">
                                    <div class="table-responsive">
                                        <table class="table table-bordered text-center">
                                            <thead>
                                                <tr>
                                                    <th scope="col">Bundle Category</th>
                                                    <th scope="col">Bundle Name</th>
                                                    <th scope="col">Bundle Quantity</th>
                                                    <th scope="col">Rate</th>
                                                    <th scope="col">Discount</th>
                                                    <th scope="col">Net Amount</th>
                                                    <th scope="col">Total Amount</th>
                                                    <?php
                                                    if(!isset($_GET['id'])){
                                                    ?>
                                                    <th scope="col">Action</th>
                                                    <?php } ?>
                                                </tr>
                                            </thead>
                                            <tbody id="searchrequisitionlist">
                                                <?php
                                                $qty = 0;
                                                $total_amount = 0;
                                                $payment_mode = '';
                                                $screenshot = '';
                                                $remark = '';
                                                $order_no = '';
                                                $order_id_num = '';
                                                $accountant_status = '';
                                                $accountant_remark = '';
                                                $c = 0;
                                                if(isset($_GET['id'])){
                                                    $stisql = $obj->query("select * from $tbl_stock_order where status=1 and order_id='$order_id' order by id desc");
                                                }else{
                                                    $stisql = $obj->query("select * from $tbl_cart_bundle where status=1 and center_id='$center_id' order by id desc");
                                                }
                                                while($stiResult = $obj->fetchNextObject($stisql)){
                                                    if(isset($_GET['id'])){
                                                        $payment_mode = $stiResult->payment_mode;
                                                        $screenshot = $stiResult->screenshot;
                                                        $remark = $stiResult->remark;
                                                        $order_no = $stiResult->order_id;
                                                        $order_id_num = $stiResult->order_id_num;
                                                        $accountant_status = $stiResult->accountant_status;
                                                        $accountant_remark = $stiResult->accountant_remark;
                                                    }
                                                     $c = 1;
                                                    $stisqls = $obj->fetchNextObject($obj->query("select * from $tbl_stock_bundle where status=1 and unique_number='{$stiResult->bundle_id}'"));
                                                    $dsql = $obj->query("SELECT discount,net_amount from $tbl_stock_discount where branch_id='$center_id' and bundle_id='{$stisqls->unique_number}' order by id desc",-1);
                                                    $dresult = $obj->fetchNextObject($dsql);
                                                    $qty += $stiResult->quantity;
                                                    $total_amount += $stiResult->total_amount;
                                            ?>
                                                <tr>
                                                    <td><?php echo getField('name',$tbl_bundle_category,$stisqls->bundle_cat_id); ?>
                                                    </td>
                                                    <td><?php echo $stisqls->name ?>
                                                    </td>
                                                    <td>
                                                        <div class="input_counter">
                                                            <?php
                                                            if(!isset($_GET['id'])){
                                                                ?>
                                                            <span class="plus"
                                                            data-four="<?php echo $stisqls->unique_number; ?>">
                                                            <i class="fas fa-minus"
                                                            onclick="return minu_requisition1(<?php echo $stisqls->unique_number; ?>,<?php echo $stisqls->price; ?>,<?php echo $dresult->discount ?? 0; ?>,<?php echo $stisqls->price - $dresult->discount; ?>,<?php echo $stisqls->min_request; ?>,0)"></i>
                                                        </span>
                                                        <input type="text" name="qty"
                                                            id="qty1<?php echo $stisqls->unique_number;?>"
                                                            value="<?php echo $stiResult->quantity ?>"
                                                            onchange="return add_requisitionn1(<?php echo $stisqls->unique_number; ?>,<?php echo $stisqls->price; ?>,<?php echo $dresult->discount ?? 0; ?>,<?php echo $stisqls->price - $dresult->discount; ?>,<?php echo $stisqls->min_request; ?>,0);"
                                                            <?=isset($_GET['id']) ? 'disabled' : ''?> />
                                                            <span class="minus"
                                                                data-four="<?php echo $stisqls->unique_number; ?>">
                                                                <i class="fas fa-plus"
                                                                    onclick="return add_requisition1(<?php echo $stisqls->unique_number; ?>,<?php echo $stisqls->price; ?>,<?php echo $dresult->discount ?? 0; ?>,<?php echo $stisqls->price - $dresult->discount; ?>,<?php echo $stisqls->min_request; ?>,0);"></i>
                                                            </span>
                                                            <?php } ?>
                                                        </div>
                                                    </td>
                                                    <td><?=$stiResult->base_amount?></td>
                                                    <td><?=$stiResult->discount?></td>
                                                    <td><?=$stiResult->net_amount?></td>
                                                    <td><?php echo $stiResult->total_amount; ?></td>
                                                    <?php
                                                    if(!isset($_GET['id'])){
                                                    ?>
                                                    <td><a href="javascript:void"
                                                            onclick="del_requisition(<?=$stiResult->id?>,<?php echo $stisqls->unique_number; ?>)"><i
                                                                class="fa fa-trash"></i></a></td>
                                                    <?php } ?>
                                                </tr>
                                                <?php }?>
                                            </tbody>
                                        </table>
                                    </div>
                                    <?php
                                    if($c == 1){
                                    ?>
                                    <h4>Payment Mode</h4>
                                    <form action="controller.php" method="post" enctype="multipart/form-data">
                                        <?php
                                        
                                        if($order_no != '' ){
                                        $last_no = $order_id_num;
                                        $order_no = $order_no;
                                        }else{
                                            $get_order = $obj->query("select * from $tbl_stock_order where status=1 and branch_id='$center_id' order by id desc");
                                            if($obj->numRows($get_order) > 0){
                                                $res_order = $obj->fetchNextObject($get_order);
                                                $no = $res_order->order_id_num+1;
                                            }else{
                                                $no = 0+1;
                                            }
                                            if($no < 10){
                                                $last_no = '00'.$no;
                                            }elseif($no < 100){
                                                $last_no = '0'.$no;
                                            }else{
                                                $last_no = $no;
                                            }
                                            $order_no = getField('branch_code',$tbl_branch,$center_id).'ST'.$last_no;
                                        }
                                        ?>
                                        <div class="row student_filter" style="padding:0; margin:0">
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <div class="input-group">
                                                        <div class="input-group-addon"><span></span><span>Order
                                                                No.</span>
                                                        </div>
                                                        <input type="text" class="required form-control"
                                                            placeholder="Order No." name="order_no" id="order_no"
                                                            value="<?=$order_no?>" readonly>
                                                        <input type="hidden" class="required form-control"
                                                            name="order_id_num" id="order_id_num" value="<?=$last_no?>"
                                                            readonly>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <div class="input-group">
                                                        <div class="input-group-addon"><span></span><span>Total
                                                                Qty.</span>
                                                        </div>
                                                        <input type="text" class="required form-control"
                                                            placeholder="Total Qty." name="total_qty" id="total_qty"
                                                            value="<?=$qty?>" readonly>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <div class="input-group">
                                                        <div class="input-group-addon"><span></span><span>Payable
                                                                Amount</span></div>
                                                        <input type="text" class="required form-control"
                                                            placeholder="Payable Amount" name="total_amount"
                                                            id="total_amount" value="<?=$total_amount?>" readonly>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <div class="input-group">
                                                        <div class="input-group-addon"><span></span><span>Payment
                                                                Mode</span></div>
                                                        <select type="text" class="required form-control payment-select"
                                                            name="payment_mode" id="payment_mode" required
                                                            onchange="image_change(this.value)">
                                                            <option value="" >Select Payment Mode</option>
                                                            <option <?=$payment_mode == 'Cash' ? 'selected' : ''?>
                                                                value="Cash">Cash</option>
                                                            <option <?=$payment_mode == 'UPI' ? 'selected' : ''?>
                                                                value="UPI">UPI</option>
                                                            <option
                                                                <?=$payment_mode == 'Bank Transfer' ? 'selected' : ''?>
                                                                value="Bank Transfer">Bank Transfer</option>
                                                            <option <?=$payment_mode == 'Pay Later' ? 'selected' : ''?>
                                                                value="Pay Later">Pay Later</option>
                                                        </select>
                                                    </div>
                                                    <a href="javascript:void" class="text-primary"
                                                        <?=$payment_mode == 'UPI' ? '' : 'style="display:none"'?>
                                                        id="show_qr" onclick="get_qr()"><i class="fa fa-eye"></i> View
                                                        QR</a>
                                                    <a href="javascript:void" class="text-primary"
                                                        <?=$payment_mode == 'Bank Transfer' ? '' : 'style="display:none"'?>
                                                        id="show_bank_detail" onclick="bank_detai()"><i
                                                            class="fa fa-eye"></i> View Bank Details</a>
                                                </div>
                                            </div>

                                            <div class="col-md-4" id="image_change"
                                                <?=$payment_mode == 'Bank Transfer' || $payment_mode == 'UPI' ? '' : 'style="display:none"'?>>
                                                <div class="form-group">
                                                    <div class="input-group">
                                                        <div class="input-group-addon"><span></span><span>Upload
                                                                Image
                                                                <?=$screenshot != '' ? '<a onclick="get_screenshot(\''.$screenshot.'\')" style="color:white"><i class="fa fa-eye"></i></a>' : ''?></span>
                                                        </div>
                                                        <input type="file" class="required form-control" name="image"
                                                            id="image" accept="image/*">
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <div class="input-group">
                                                        <div class="input-group-addon"><span></span><span>Remark</span>
                                                        </div>
                                                        <input type="text" class="required form-control"
                                                            placeholder="Remark" name="remark" id="remark"
                                                            value="<?=$remark?>">
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="proceed-pay">
                                            <center>
                                                <button type="submit" name="btn_stock_order"
                                                    class="btn btn-primary mb-25"><?=isset($_GET['id']) ? 'Update' : 'Place' ?>
                                                    Order</button>
                                            </center>
                                        </div>
                                    </form>
                                    <?php } ?>
                                    <?php
                                    if(isset($_GET['id'])){
                                        ?>
                                    <h4>Accountant Details</h4>
                                    <form action="controller.php" method="post">
                                        <input type="hidden" value="<?=$order_id?>" name="order_id">
                                        <div class="row student_filter" style="padding:0; margin:0">
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <div class="input-group">
                                                        <div class="input-group-addon"><span></span><span>Payment
                                                                Status</span>
                                                        </div>
                                                        <select class="required form-control" name="accountant_status"
                                                            id="accountant_status"
                                                            onchange="get_accountant_remark(this.value)" required>
                                                            <option value="">Select Payment Status</option>
                                                            <option
                                                                <?=$accountant_status == 'Approved' ? 'selected' : '' ?>
                                                                value="Approved">Approved</option>
                                                            <option
                                                                <?=$accountant_status == 'Disapproved' ? 'selected' : '' ?>
                                                                value="Disapproved">Disapproved</option>
                                                        </select>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-md-4" id="accountant_remark_div"
                                                <?=$accountant_status == 'Disapproved' ? '' : 'style="display:none"' ?>>
                                                <div class="form-group">
                                                    <div class="input-group">
                                                        <div class="input-group-addon"><span></span><span>Remark</span>
                                                        </div>
                                                        <input type="text" class="required form-control"
                                                            placeholder="Remark" name="accountant_remark"
                                                            id="accountant_remark" value="<?=$accountant_remark?>">
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="proceed-pay">
                                            <center>
                                                <button type="submit" name="btn_accoutanct_stock_order"
                                                    class="btn btn-primary mb-25">Update Status</button>
                                            </center>
                                        </div>
                                    </form>

                                    <h4>Couriour Details</h4>
                                    <?php
                                    $get_courier = $obj->fetchNextObject($obj->query("select * from $tbl_order_courier_detail where order_id='$order_id'"));
                                    ?>
                                    <form action="controller.php" method="post">
                                        <input type="hidden" value="<?=$order_id?>" name="order_id">
                                        <div class="row student_filter" style="padding:0; margin:0">
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <div class="input-group">
                                                        <div class="input-group-addon"><span></span><span>Courier
                                                                by</span>
                                                        </div>
                                                        <select class="required form-control" name="courier_by"
                                                            id="courier_by" required>
                                                            <option value="">Select Courier by</option>
                                                            <?php
                                                            $get = $obj->query("select * from $tbl_courier where status=1 order by name asc");
                                                            while($res = $obj->fetchNextObject($get)){
                                                                ?>
                                                            <option value="<?=$res->id?>"
                                                                <?=$get_courier->courier_by == $res->id ? 'selected' : ''?>>
                                                                <?=$res->name?></option>
                                                            <?php } ?>
                                                        </select>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <div class="input-group">
                                                        <div class="input-group-addon"><span></span><span>Disspatched
                                                                Date</span>
                                                        </div>
                                                        <input type="date" class="required form-control"
                                                            placeholder="<?=$res->name?>" name="dispatched_date"
                                                            id="dispatched_date"
                                                            value="<?=$get_courier->dispatched_date?>" required>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <div class="input-group">
                                                        <div class="input-group-addon"><span></span><span>Expected
                                                                Delivery Date</span>
                                                        </div>
                                                        <input type="date" class="required form-control"
                                                            name="expected_delivery_date" id="expected_delivery_date"
                                                            value="<?=$get_courier->expected_delivery_date?>" required>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <div class="input-group">
                                                        <div class="input-group-addon"><span></span><span>Remark</span>
                                                        </div>
                                                        <input type="text" class="form-control" placeholder="Remark"
                                                            name="remark" id="remark" value="<?=$get_courier->remark?>">
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <div class="input-group">
                                                        <div class="input-group-addon"><span></span><span>Docket
                                                                No.</span>
                                                        </div>
                                                        <input type="text" class="form-control" placeholder="Docket No."
                                                            name="docket_no" id="docket_no"
                                                            value="<?=$get_courier->docket_no?>" required>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <div class="input-group">
                                                        <div class="input-group-addon"><span></span><span>Person
                                                                Name</span>
                                                        </div>
                                                        <input type="text" class="form-control"
                                                            placeholder="Person Name" name="person_name"
                                                            id="person_name" value="<?=$get_courier->person_name?>"
                                                            required>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <div class="input-group">
                                                        <div class="input-group-addon"><span></span><span>Person
                                                                No.</span>
                                                        </div>
                                                        <input type="text" class="form-control" placeholder="Person No."
                                                            name="person_no" id="person_no"
                                                            value="<?=$get_courier->person_no?>" required>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="proceed-pay">
                                            <center>
                                                <button type="submit" name="btn_courier_detail_stock_order"
                                                    class="btn btn-primary mb-25">Update</button>
                                            </center>
                                        </div>
                                    </form>

                                    <div class="table-responsive">
                                        <table class="table table-bordered">
                                            <tr>
                                                <th>Bundle Category</th>
                                                <th>Bundle Name</th>
                                                <th>Bundle QTY</th>
                                                <th></th>
                                            </tr>


                                            <tr>
                                                <td>Study Material</td>
                                                <td>SSC Book Set</td>
                                                <td>10</td>
                                                <td><button class="expand-btn">►</button></td>
                                            </tr>
                                            <tr class="sub-row">
                                                <td colspan="4">
                                                    <table class="table table-bordered sub-table">
                                                        <tr>
                                                            <th>Stock Item Name</th>
                                                            <th>Requested Qty</th>
                                                            <th>Dispatched Qty</th>
                                                            <th>Pending Qty</th>
                                                        </tr>
                                                        <tr>
                                                            <td>Reasoning Book</td>
                                                            <td>20</td>
                                                            <td>18</td>
                                                            <td>2</td>
                                                        </tr>
                                                        <tr>
                                                            <td>English Book</td>
                                                            <td>15</td>
                                                            <td>12</td>
                                                            <td>3</td>
                                                        </tr>
                                                        <tr>
                                                            <td>Maths Book</td>
                                                            <td>25</td>
                                                            <td>25</td>
                                                            <td>0</td>
                                                        </tr>
                                                    </table>
                                                </td>
                                            </tr>

                                            <!-- Banking Books -->
                                            <tr>
                                                <td>Study Material</td>
                                                <td>Banking Book Set</td>
                                                <td>10</td>
                                                <td><button class="expand-btn">►</button></td>
                                            </tr>
                                            <tr class="sub-row">
                                                <td colspan="4">
                                                    <table class="table table-bordered sub-table">
                                                        <tr>
                                                            <th>Stock Item Name</th>
                                                            <th>Requested Qty</th>
                                                            <th>Dispatched Qty</th>
                                                            <th>Pending Qty</th>
                                                        </tr>
                                                        <tr>
                                                            <td>Quant Book</td>
                                                            <td>30</td>
                                                            <td>28</td>
                                                            <td>2</td>
                                                        </tr>
                                                        <tr>
                                                            <td>Reasoning Book</td>
                                                            <td>20</td>
                                                            <td>20</td>
                                                            <td>0</td>
                                                        </tr>
                                                        <tr>
                                                            <td>GK Book</td>
                                                            <td>10</td>
                                                            <td>8</td>
                                                            <td>2</td>
                                                        </tr>
                                                    </table>
                                                </td>
                                            </tr>
                                        </table>
                                    </div>

                                    <?php } ?>
                                </div>
                            </div>
                        </div>



                        <footer class="footer container-fluid pl-40 pr-40">
                            <div class="row">
                                <div class="col-sm-14">
                                    <p>2023 &copy; Powered by IBT India Pvt Ltd</p>
                                </div>
                            </div>
                        </footer>
                    </div>
                </div>
            </div>
            <div class="modal" id="get_data" tabindex="-1" role="dialog">
                <div class="modal-dialog modal-xl" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title">Stock Details </h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <div class="modal-body">
                            <table class="table table-bordered">
                                <thead>
                                    <tr>
                                        <th>Sr. No.</th>
                                        <th>Category</th>
                                        <th>Stock</th>
                                    </tr>
                                </thead>
                                <tbody id="get_data1">
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal" id="get_qr" tabindex="-1" role="dialog">
                <div class="modal-dialog modal-xl" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title">QR Code </h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <div class="modal-body">
                            <img src="img/paymentGooglepay.png" alt="QR" style="height:100%;width:100%">
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal" id="bank_detai" tabindex="-1" role="dialog">
                <div class="modal-dialog modal-xl" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title">Bank Details </h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <div class="modal-body">
                            HDFC BANK<br>
                            A/c No. 50200002198301<br>
                            A/c Name : IBT INSTITUTE PRIVATE LIMITED<br>
                            BRANCH ADDRESS: HDFC BANK LTD.PLOT NO-911,G.T ROAD,<br>
                            NEAR NARINDER CINEMA,JALANDHAR<br>
                            IFSC CODE : HDFC0000046<br>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal" id="get_screenshot" tabindex="-1" role="dialog">
                <div class="modal-dialog modal-xl" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title">Screenshot </h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <div class="modal-body">
                            <img id="get_screenshot1" alt="QR" style="height:100%;width:100%">
                        </div>
                    </div>
                </div>
            </div>
            <?php include("footer.php"); ?>
            <script src="js/select2.full.min.js"></script>
            <script src="https://cdn.jsdelivr.net/npm/toastr@2.1.4/toastr.min.js"></script>

            <script type="text/javascript">
            function do_search() {
                var formdata = $("#searchfrm").serialize();
                $.ajax({
                    url: "ajax/sendrequisition.php",
                    type: 'POST',
                    contentType: "application/x-www-form-urlencoded; charset=UTF-8",
                    data: formdata,
                    success: function(result) {
                        $("#searchrequisitionlist").html(result);
                    }
                })

            }

            function add_requisitionn(id, rate, discount, net_amount, min_order, cart_id) {
                qty = $("#qty" + id).val();
                if (qty < min_order) {
                    toastr.options = {
                        timeOut: 3000,
                        extendedTimeOut: 3000,
                        closeButton: true,
                        progressBar: true
                    };
                    toastr.error("Min Order Quantity is " + min_order + " Bundles", 'Error!')
                    return
                }
                $.ajax({
                    url: "ajax/sendrequisition.php",
                    type: 'POST',
                    data: {
                        id: id,
                        qty: qty,
                        rate: rate,
                        discount: discount,
                        net_amount: net_amount,
                        cart_id: cart_id,
                        action: 'addn'
                    },
                    success: function(result) {
                        $("#stock_table").load(location.href + " #stock_table");
                    }
                })

            }

            function add_requisitionn1(id, rate, discount, net_amount, min_order, cart_id) {
                qty = $("#qty1" + id).val();
                if (qty > 0 && qty < min_order) {
                    toastr.options = {
                        timeOut: 3000,
                        extendedTimeOut: 3000,
                        closeButton: true,
                        progressBar: true
                    };
                    toastr.error("Min Order Quantity is " + min_order + " Bundles", 'Error!')
                    $("#qty" + id).val(min_order);
                    $("#qty1" + id).val(min_order);
                    return
                }
                $("#qty" + id).val(qty);
                $.ajax({
                    url: "ajax/sendrequisition.php",
                    type: 'POST',
                    data: {
                        id: id,
                        qty: qty,
                        rate: rate,
                        discount: discount,
                        net_amount: net_amount,
                        cart_id: cart_id,
                        action: 'addn'
                    },
                    success: function(result) {
                        $("#stock_table").load(location.href + " #stock_table");
                    }
                })

            }

            function add_requisition(id, rate, discount, net_amount, min_order, cart_id) {
                $input = $("#qty" + id);
                if ($input.val() < min_order) {
                    $input.val(min_order);
                } else {
                    $input.val(parseInt($input.val()) + 1);
                }
                $input.change();
            }

            function add_requisition1(id, rate, discount, net_amount, min_order, cart_id) {
                $input = $("#qty1" + id);
                if ($input.val() < min_order) {
                    $input.val(min_order);
                } else {
                    $input.val(parseInt($input.val()) + 1);
                }
                $input.change();
            }

            function minu_requisition(id, rate, discount, net_amount, min_order, cart_id) {
                $input = $("#qty" + id);
                $input = $("#qty1" + id);
                if ($input.val() < min_order) {
                    $input.val(0);
                } else {
                    $input.val(parseInt($input.val()) - 1);
                }
                $input.change();
            }

            function minu_requisition1(id, rate, discount, net_amount, min_order, cart_id) {
                $input = $("#qty1" + id);
                if ($input.val() < min_order) {
                    $input.val(0);
                } else {
                    $input.val(parseInt($input.val()) - 1);
                }
                $input.change();
            }

            function del_requisition(id, unique_no) {
                $.ajax({
                    url: "ajax/sendrequisition.php",
                    type: 'POST',
                    data: {
                        id: id,
                        action: 'del'
                    },
                    success: function(result) {
                        $("#qty" + unique_no).val(0);
                        $("#stock_table").load(location.href + " #stock_table");
                    }
                })

            }

            function get_details(id) {
                $.ajax({
                    url: "ajax/sendrequisition.php",
                    type: 'POST',
                    data: {
                        id: id,
                        action: 'detail'
                    },
                    success: function(result) {
                        $("#get_data").modal('show');
                        $("#get_data1").html(result);
                    }
                })

            }
            </script>
            <script>
            function image_change(val) {
                $("#show_bank_detail").hide();
                $("#show_qr").hide();
                if (val == 'UPI' || val == 'Bank Transfer') {
                    $("#image_change").show();
                    $("#image_change input").attr('required', 'required');
                    if (val == 'Bank Transfer') {
                        $("#show_bank_detail").show();
                    } else if (val == 'UPI') {
                        $("#show_qr").show();
                    }
                } else {
                    $("#image_change").hide();
                    $("#image_change input").removeAttr('required', 'required');
                }
            }
            </script>
            <script>
            function get_qr() {
                $("#get_qr").modal("show");
            }
            </script>
            <script>
            function bank_detai() {
                $("#bank_detai").modal("show");
            }
            </script>
            <script>
            function get_screenshot(val) {
                $("#get_screenshot").modal("show");
                $("#get_screenshot1").attr("src", "uploads/" + val);
            }
            </script>
            <script>
            function get_accountant_remark(val) {
                if (val == 'Disapproved') {
                    $("#accountant_remark_div").show();
                    $("#accountant_remark_div input").attr('required', 'required');
                } else {
                    $("#accountant_remark_div").hide();
                    $("#accountant_remark_div input").removeAttr('required', 'required');
                    $("#accountant_remark_div input").val('');
                }
            }
            </script>
            <script>
            const buttons = document.querySelectorAll(".expand-btn");

            buttons.forEach(btn => {
                btn.addEventListener("click", () => {
                    const row = btn.closest("tr");
                    const subRow = row.nextElementSibling;

                    if (subRow.style.display === "none" || subRow.style.display ===
                        "") {
                        subRow.style.display = "table-row";
                        btn.textContent = "▼"; // Down arrow
                    } else {
                        subRow.style.display = "none";
                        btn.textContent = "►"; // Right arrow
                    }
                });
            });
            </script>


</body>

</html>