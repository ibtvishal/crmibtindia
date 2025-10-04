<?php
session_start();
include('../include/config.php');
include("../include/functions.php");

$get = $obj->query("SELECT a.*,b.id as batch_teacher_id,b.teacher_id from $tbl_batch as a inner join $tbl_batch_teacher as b on a.id=b.batch_id where 1=1 and b.status='Start Batch'");
$date = date("Y-m-d");
while($res = $obj->fetchNextObject($get)){
    $gets = $obj->query("SELECT * from $tbl_class where batch_id='{$res->id}' and batch_teacher_id='{$res->batch_teacher_id}' and `date`='$date'");
    if($obj->numRows($gets) == 0){
        $obj->query("INSERT $tbl_class SET `user_id`='$res->teacher_id',`batch_id`='{$res->id}',`batch_teacher_id`='{$res->batch_teacher_id}',`status`='Leave',`date`='$date'");
    }
}
?>