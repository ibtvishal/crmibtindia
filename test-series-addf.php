<?php
include("include/config.php");
include("include/functions.php");

if($_REQUEST['submitForm']=='yes')
{ 
	$stu_name=$obj->escapestring($_POST['stu_name']);
	$mobile=$obj->escapestring($_POST['mobile']);
	$email=$obj->escapestring($_POST['email']);
	$course_id=$obj->escapestring($_POST['course_id']);


	$password = rand(10000000,99999999);
	$userData = UserRegistrationMakemyexam($stu_name,$email,$password);
	//print_r($userData); die;
	if($userData->status==1){
		$user_id = $userData->data->user_id;
		$jwt =  $userData->data->jwt;
	}else{
		$userDataa = UserGetIdMakemyexam($email);
		if($userDataa->status==1){
			$user_id = $userDataa->data->id;
		}else{
			$user_id=0;
		}
		$jwt =  "ADMIN";
		$password="";
	}

	$msql = $obj->query("select mme_course_id from $tbl_course_details where course_id='$course_id' and tier_id='4'");
	$mResult = $obj->fetchNextObject($msql);

	$mme_course_id = $mResult->mme_course_id;
	$mme_course_idArr = explode(',',$mme_course_id);
	foreach($mme_course_idArr as $val){
		if($jwt!='ADMIN'){
			$userDataaa = UserFreeCourseMakemyexam($user_id,$val,$jwt);
		}else{
			$userDataaa = UserFreeCourseMakemyexamAdmin($user_id,$val,$jwt);
		}
	}
	$_SESSION['sess_msg']='Test Series added sucessfully';
	$obj->query("insert into $tbl_testseries set center_id='".$_SESSION['user_id']."',mme_user_id='$user_id',mme_password='$password',mme_jwt='$jwt',stu_name='$stu_name',mobile='$mobile',email='$email',course_id='$course_id',status=1",-1); //die;

	header("location:test-series-list.php"); 
	exit();
}


?>
<!DOCTYPE html>
<html lang="en">

<head>
    <?php include('head.php'); ?>

</head>

<body>
    <div class="preloader-it">
        <div class="la-anim-1"></div>
    </div>
    <div class="wrapper theme-1-active pimary-color-green">
        <?php include("menu.php"); ?>
        <div class="page-wrapper">
            <div class="container">
                <h5 style="color:#2a911d; text-align: center;">
                    <?php echo $_SESSION['sess_msg']; $_SESSION['sess_msg']='';  ?></h5>
                <h5 style="color:red;"><?php echo $_SESSION['sess_msg_error']; $_SESSION['sess_msg_error']='';  ?></h5>
                <div class="student_filter">
                    <h4 class="my-3">
                        Test Series
                    </h4>
                    <form name="enquiryFrm" id="enquiryFrm" action="" method="POST" autocomplete="off">
                        <input type="hidden" name="submitForm" value="yes" />
                        <input type="hidden" name="id" value="<?php echo $_REQUEST['id']; ?>" />
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <div class="input-group">
                                        <div class="input-group-addon "><span><i class="fa-solid fa-user"
                                                    style="font-size:15px;"></i></span>&nbsp; <span>Student Name</span>
                                        </div>
                                        <input type="text" class="form-control required" id="stu_name" name="stu_name"
                                            placeholder="Name" value="<?php echo $_SESSION['stu_name']; ?>">
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <div class="input-group">
                                        <div class="input-group-addon "><span><i class="fa-solid fa-envelope"
                                                    style="font-size:15px;"></i></span>&nbsp; <span>Student Email</span>
                                        </div>
                                        <input type="text" name="email" class="form-control"
                                            value="<?php echo $_SESSION['email']; ?>" placeholder="Email (Optional)">
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <div class="input-group">
                                        <div class="input-group-addon "><span><i class="fa-solid fa-tty"
                                                    style="font-size:15px;"></i></span>&nbsp; <span>Student Mobile
                                                Number</span>
                                        </div>
                                        <input type="text" name="mobile" class="form-control required digits"
                                            id="mobile" placeholder="Mobile No"
                                            value="<?php echo $_SESSION['mobile']; ?>" maxlength="10" tabindex="3">
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <div class="input-group">
                                        <div class="input-group-addon "><span><i class="fa-solid fa-book"
                                                    style="font-size:15px;"></i></span>&nbsp; <span>Course</span>
                                        </div>
                                        <select name="course_id" id="course_id" class="form-control required"
                                            tabindex="5">
                                            <i class="flaticon-books"></i>
                                            <option selected="" disabled="">Course</option>
                                            <?php
										// $tier_id = 4;
										// $sql = $obj->query("select * from $tbl_course_details where status=1 and tier_id='$tier_id' group by course_id order by display_order asc",$debug=-1);
										// while($result = $obj->fetchNextObject($sql)){
											?>
                                            <!-- <option value="<?php echo $result->course_id; ?>">
                                                        <?php //echo getField('course_name',$tbl_course,$result->course_id); ?>
                                                    </option> -->
                                            <?php //} ?>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <div class="form-row justify-content-center">
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <input type="submit" class="btn btn-primary" value="Submit" id="subbtn"
                                            tabindex="12" style="width:120px; margin:auto;padding: 5px;">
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
    </div>
    <?php include("footer.php"); ?>

</body>

</html>