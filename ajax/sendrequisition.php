<?php 
include("../include/config.php");
include("../include/functions.php"); 

$id=$_POST['id'];
$qty=$_POST['qty'];
$center_id = $_SESSION['user_id'];
$rate = $_POST['rate'];
$discount = $_POST['discount'];
$discount_type = $_POST['discount_type'];
$dtype = $_POST['dtype'];
if(empty($dtype)){
  $dtype=0;
}
$action = $_POST['action'];


if($qty!='' && $id!="" && $action=='addn'){
    $data='';
    $totNewAmount=0;
    $status = $_POST['status'];
    $data='';
    $branchid = getField('branch_id',$tbl_admin,$_SESSION['sess_admin_id']);
    $total_amount = $_POST['qty'] * $_POST['net_amount'];
    $stisqls = $obj->query("select * from $tbl_cart_bundle where status=1 and center_id='$branchid' and bundle_id='{$_POST['id']}' order by id desc");
    if($obj->numRows($stisqls) > 0){
      $res = $obj->fetchNextObject($stisqls);
      if($_POST['qty'] == 0){
        $obj->query("DELETE FROM $tbl_cart_bundle where id='{$res->id}'");  
      }
      $obj->query("UPDATE $tbl_cart_bundle SET `user_id`='{$_SESSION['sess_admin_id']}',`base_amount`='{$_POST['rate']}',`discount`='{$_POST['discount']}',`quantity`='{$_POST['qty']}',`net_amount`='{$_POST['net_amount']}',`total_amount`='$total_amount' where id='{$res->id}'");  
     }else{
       $obj->query("INSERT $tbl_cart_bundle SET `user_id`='{$_SESSION['sess_admin_id']}',`center_id`='$branchid',`bundle_id`='{$_POST['id']}',`base_amount`='{$_POST['rate']}',`discount`='{$_POST['discount']}',`quantity`='{$_POST['qty']}',`net_amount`='{$_POST['net_amount']}',`total_amount`='$total_amount'");  
     }
}

if($id!="" && $action=='del'){
    $totNewAmount=0;
    $obj->query("delete from $tbl_cart_bundle where id='$id'",$debug=-1); //die;
}

if($id!="" && $action=='detail'){
  $i = 1;
  $stisql1 = $obj->query("select * from $tbl_stock_bundle where status=1 and unique_number='{$id}' order by id desc");
  while($res = $obj->fetchNextObject($stisql1)){
    ?>
<tr>
    <td><?=$i++?></td>
    <td><?=getField("name",$tbl_stock_category, $res->category_id)?></td>
    <td><?=getField("name",$tbl_stock, $res->stock_id)?></td>
</tr>
<?php
  }
}


if($action=='search'){
  $whr="";
  if(is_array($_POST['stocktype']) && count($_POST['stocktype']) > 0){
    $stocktype = implode(',',$_POST['stocktype']);
    $whr .= " and bundle_cat_id in ($stocktype)";
  }
  $lang_id = $_POST['lang_id'];
  if(!empty($lang_id)){
    $whr .= " and language = '$lang_id'";
  }
  $keysearch = $_POST['keysearch'];
  if(!empty($keysearch)){
    $whr .= " and name like '%$keysearch%'";
  }
  ?>

<?php
    $stisql = $obj->query("select * from $tbl_stock_bundle where 1=1 and status=1 $whr group by unique_number order by displayorder asc",$debug=-1); //die;
    while($stiResult = $obj->fetchNextObject($stisql)){
       $center_id = getField('branch_id',$tbl_admin,$_SESSION['sess_admin_id']);
       $dsql = $obj->query("select discount,net_amount from $tbl_stock_discount where branch_id='$center_id' and bundle_id='{$stiResult->unique_number}' order by id desc",-1);
       $dresult = $obj->fetchNextObject($dsql);
       $stisqls = $obj->fetchNextObject($obj->query("select * from $tbl_cart_bundle where status=1 and center_id='$center_id' and bundle_id='{$stiResult->unique_number}' order by id desc"));
      $stisql1 = $obj->numRows($obj->query("select * from $tbl_stock_bundle where status=1 and unique_number='{$stiResult->unique_number}' order by id desc"));
      ?>

<tr>
    <td><?php echo getField('name',$tbl_bundle_category,$stiResult->category_id) ?>
    <td><?php echo $stiResult->name; ?></td>
    <td><?=$stisql1?> Items <a href="javascript:void" onclick="get_details(<?=$stiResult->unique_number?>)"><i
                class="fa fa-eye"></i></a></td>
    </td>
    <td><?php echo $stiResult->price ?></td>
    <td><?=$dresult->discount?></td>
    <td><?php echo $stiResult->price - $dresult->discount; ?></td>
    <td>
        <div class="input_counter">
          <span class="plus" data-four="<?php echo $stiResult->unique_number; ?>">
            <i class="fas fa-plus"
            onclick="return minu_requisition(<?php echo $stiResult->unique_number; ?>,<?php echo $stiResult->price; ?>,<?php echo $dresult->discount ?? 0; ?>,<?php echo $stiResult->price - $dresult->discount; ?>,<?php echo $stiResult->min_request; ?>,0);"></i>
          </span>
          <input type="text" name="qty" id="qty<?php echo $stiResult->unique_number;?>"
              value="<?=$stisqls->quantity ?? 0?>"
              onchange="return add_requisitionn(<?php echo $stiResult->unique_number; ?>,<?php echo $stiResult->price; ?>,<?php echo $dresult->discount ?? 0; ?>,<?php echo $stiResult->price - $dresult->discount; ?>,<?php echo $stiResult->min_request; ?>, '0');" />
            <span class="minus" data-four="<?php echo $stiResult->unique_number; ?>">
                <i class="fas fa-minus"
                    onclick="return add_requisition(<?php echo $stiResult->unique_number; ?>,<?php echo $stiResult->price; ?>,<?php echo $dresult->discount ?? 0; ?>,<?php echo $stiResult->price - $dresult->discount; ?>,<?php echo $stiResult->min_request; ?>,0);"></i>
            </span>
        </div>
    </td>
</tr>

<?php } ?>
<?php }
?>
