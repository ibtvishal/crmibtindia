<?php
include('include/config.php');
include("include/functions.php");
validate_user();
if (isset($_POST['submit'])) {
    $id = $_POST['id'];
    $sql = " user_id='{$_SESSION['sess_admin_id']}'";
    $payment_date = $_POST['payment_date'];
    if ($payment_date != '') {
        $sql .= ", payment_date='$payment_date'";
    }
    $license_payment_status = $_POST['license_payment_status'];
    if ($license_payment_status != '') {
        $sql .= ", license_payment_status='$license_payment_status'";
    }
    $center_name = $_POST['center_name'];
    if ($center_name != '') {
        $sql .= ", center_name='$center_name'";
    }
    $director_name = $_POST['director_name'];
    if ($director_name != '') {
        $sql .= ", director_name='$director_name'";
    }
    $contact_number = $_POST['contact_number'];
    if ($contact_number != '') {
        $sql .= ", contact_number='$contact_number'";
    }
    $fms_name = $_POST['fms_name'];
    if ($fms_name != '') {
        $sql .= ", fms_name='$fms_name'";
    }
    $official_email_id = $_POST['official_email_id'];
    if ($official_email_id != '') {
        $sql .= ", official_email_id='$official_email_id'";
    }
    $welcome_mail = $_POST['welcome_mail'];
    if ($welcome_mail != '') {
        $sql .= ", welcome_mail='$welcome_mail'";
    }
    $introductory_calls = $_POST['introductory_calls'];
    if ($introductory_calls != '') {
        $sql .= ", introductory_calls='$introductory_calls'";
    }
    $franchise_details_form = $_POST['franchise_details_form'];
    if ($franchise_details_form != '') {
        $sql .= ", franchise_details_form='$franchise_details_form'";
    }
    $start_up_kit_status = $_POST['start_up_kit_status'];
    if ($start_up_kit_status != '') {
        $sql .= ", start_up_kit_status='$start_up_kit_status'";
    }
    $agreement_status = $_POST['agreement_status'];
    if ($agreement_status != '') {
        $sql .= ", agreement_status='$agreement_status'";
    }
    $inspection_form = $_POST['inspection_form'];
    if ($inspection_form != '') {
        $sql .= ", inspection_form='$inspection_form'";
    }
    $gmb = $_POST['gmb'];
    if ($gmb != '') {
        $sql .= ", gmb='$gmb'";
    }
    $website_locator = $_POST['website_locator'];
    if ($website_locator != '') {
        $sql .= ", website_locator='$website_locator'";
    }
    $crm_login = $_POST['crm_login'];
    if ($crm_login != '') {
        $sql .= ", crm_login='$crm_login'";
    }
    $W_app = $_POST['W_app'];
    if ($W_app != '') {
        $sql .= ", w_app='$W_app'";
    }
    $smart_class = $_POST['smart_class'];
    if ($smart_class != '') {
        $sql .= ", smart_class='$smart_class'";
    }
    $ibt_india_Webpages = $_POST['ibt_india_Webpages'];
    if ($ibt_india_Webpages != '') {
        $sql .= ", ibt_india_Webpages='$ibt_india_Webpages'";
    }
    $hr_recruitment = $_POST['hr_recruitment'];
    if ($hr_recruitment != '') {
        $sql .= ", hr_recruitment='$hr_recruitment'";
    }

    $induction = $_POST['induction'];
    if ($induction != '') {
        $sql .= ", induction='$induction'";
    }
    $agreement = $_POST['agreement'];
    if ($agreement != '') {
        $sql .= ", agreement='$agreement'";
    }
    if ($id == '') {
        $sql = $obj->query("INSERT $tbl_franchise_department SET $sql");
        $_SESSION['sess_msg'] = "Franchise Department Added Successfully";
    } else {
        $sql = $obj->query("UPDATE $tbl_franchise_department SET $sql WHERE id = '$id'");
        $_SESSION['sess_msg'] = "Franchise Department Updated Successfully";
    }
    header("Location:manage_franchise_department.php");
}
if (isset($_GET['id']) && $_GET['id'] != '') {
    $id = base64_decode(base64_decode(base64_decode($_GET['id'])));
    $sql_lead = $obj->query("SELECT * FROM $tbl_franchise_department WHERE id = '$id'");
    $res = $obj->fetchNextObject($sql_lead);
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <?php include('head.php'); ?>
    <style>
    .counsller_visit {
        background: green;
        padding: 9px 12px;
        border-radius: 3px;
        color: white;
        text-transform: uppercase;
        text-align: center !important;
    }

    #err_applicant_alternate_no {
        color: red;
    }

    #err_contact_number {
        color: red;
    }

    .err_rpercentage {
        color: red;
    }

    .err_finish_year {
        color: red;
    }

    @media (max-width: 992px) {
        .label-required label.error {
            position: absolute !important;
            top: 290px !important;
            width: 12pc !important;
            max-width: 145px !important;
            left: 0 !important;
        }
    }

    @media (min-width: 992px) {
        .label-required label.error {
            position: absolute !important;
            bottom: -55px !important;
            width: 12pc !important;
            max-width: 145px !important;
            left: 480px !important;
        }
    }

    .lebel-intial-date label.error {
        position: absolute !important;
        bottom: -22px !important;
        width: 12pc !important;
        max-width: 145px !important;
    }
    </style>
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
                    <?php echo $_SESSION['sess_msg'];
                    $_SESSION['sess_msg'] = '';  ?></h5>
                <h5 style="color:red;"><?php echo $_SESSION['sess_msg_error'];
                                        $_SESSION['sess_msg_error'] = '';  ?></h5>
                                        
                <div class="student_filter">
                     <h4 class="my-3">
                        <?php
                    if($_REQUEST['id']==''){?>
                        Add
                        <?php }else{?>
                        Edit
                        <?php }?>
                        Franchise Department
                    </h4>
                    <div class="row form-group" style="padding:0 15px;">
                        <div>
                            <h6 style="background:#4b4b4d;padding:5px; color:white;  border-radius:5px;">Center
                                Details-Complete(Status)
                            </h6>
                        </div>
                    </div>
                    <form method="post" action="" name="leadfrm" id="leadfrm" enctype=multipart/form-data meaning>
                        <input type="hidden" name="id" id="id" value="<?php echo $id ?>">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <div class="input-group">
                                        <div class="input-group-addon "> <span>Payment Date&nbsp;&nbsp;&nbsp; </span>
                                        </div>
                                        <input type="date" class="required form-control" name="payment_date"
                                            value="<?php echo ($res->payment_date != '0000-00-00') ? $res->payment_date : '' ?>"
                                            id="payment_date" placeholder="Payment Date">
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <div class="input-group">
                                        <div class="input-group-addon ">
                                            <span>License Payment Status&nbsp;&nbsp;&nbsp; </span>
                                        </div>
                                        <select name="license_payment_status" id="license_payment_status"
                                            class="required form-control">
                                            <option value="">Select License Payment Status</option>
                                            <option value="Paid"
                                                <?php if ($res->license_payment_status == "Paid") echo "selected"; ?>>
                                                Full Paid</option>
                                            <option value="Pending"
                                                <?php if ($res->license_payment_status == "Pending") echo "selected"; ?>>
                                                Partial Paid</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <div class="input-group">
                                        <div class="input-group-addon"><span></span>
                                            <div class="input-group-addon space-Alternate space-Alternate">Center Name
                                            </div>
                                        </div>
                                        <input type="text" class="required form-control" placeholder="Center Name"
                                            name="center_name" id="center_name"
                                            value="<?php echo $res->center_name; ?>">
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <div class="input-group">
                                        <div class="input-group-addon"><span></span>
                                            <div class="input-group-addon space-Alternate space-Alternate">Director Name
                                            </div>
                                        </div>
                                        <input type="text" class="required form-control" placeholder="Director Name"
                                            name="director_name" id="director_name"
                                            value="<?php echo $res->director_name; ?>">
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <div class="input-group">
                                        <div class="input-group-addon"><span></span>
                                            <div class="input-group-addon space-Alternate space-Alternate">Contact
                                                Number</div>
                                        </div>
                                        <input type="text" class="required form-control" placeholder="Contact Number"
                                            name="contact_number" id="contact_number"
                                            value="<?php echo $res->contact_number; ?>">
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <div class="input-group">
                                        <div class="input-group-addon"><span></span>
                                            <div class="input-group-addon space-Alternate space-Alternate">FMS Name
                                            </div>
                                        </div>
                                        <input type="text" class="required form-control" placeholder="FMS Name"
                                            name="fms_name" id="fms_name" value="<?php echo $res->fms_name; ?>">
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <div class="input-group">
                                        <div class="input-group-addon"><span></span>
                                            <div class="input-group-addon space-Alternate space-Alternate">Official
                                                Email ID</div>
                                        </div>
                                        <input type="text" class="required form-control" placeholder="Email ID"
                                            name="official_email_id" id="official_email_id"
                                            value="<?php echo $res->official_email_id; ?>">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Primary Tasks -->
                        <div class="row form-group" style="padding:0 15px;">
                            <div>
                                <h6 style="background:#4b4b4d;padding:5px; color:white;  border-radius:5px;">
                                    Primary Tasks-Complete(Status)
                                </h6>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <div class="input-group">
                                        <div class="input-group-addon ">
                                            <span>Welcome Mail&nbsp;&nbsp;&nbsp; </span>
                                        </div>
                                        <select name="welcome_mail" id="welcome_mail" class="required form-control">
                                            <option value="">Select Welcome Mail</option>
                                            <option value="Pending"
                                                <?php if ($res->welcome_mail == "Pending") echo "selected"; ?>>Pending
                                            </option>
                                            <option value="Sent"
                                                <?php if ($res->welcome_mail == "Sent") echo "selected"; ?>>Sent
                                            </option>
                                        </select>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <div class="input-group">
                                        <div class="input-group-addon ">
                                            <span>Introductory Calls&nbsp;&nbsp;&nbsp; </span>
                                        </div>
                                        <select name="introductory_calls" id="Introductory_calls"
                                            class="required form-control">
                                            <option value="">Select Introductory Calls</option>
                                            <option value="Pending"
                                                <?php if ($res->introductory_calls == "Pending") echo "selected"; ?>>
                                                Pending</option>
                                            <option value="Sent"
                                                <?php if ($res->introductory_calls == "Sent") echo "selected"; ?>>Sent
                                            </option>
                                        </select>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <div class="input-group">
                                        <div class="input-group-addon"><span></span>
                                            <div class="input-group-addon space-Alternate space-Alternate">Franchise
                                                Details Form</div>
                                        </div>
                                        <input type="text" class="required form-control"
                                            placeholder="Franchise details form" name="franchise_details_form"
                                            id="franchise_details_form"
                                            value="<?php echo $res->franchise_details_form; ?>">
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <div class="input-group">
                                        <div class="input-group-addon">
                                            <span>Startup Kit Status&nbsp;&nbsp;&nbsp; </span>
                                        </div>
                                        <select name="start_up_kit_status" id="start_up_kit_status"
                                            class="required form-control">
                                            <option value="">Select Startup Kit Status</option>
                                            <option value="Pending"
                                                <?php if ($res->start_up_kit_status == "Pending") echo "selected"; ?>>
                                                Pending</option>
                                            <option value="Sent"
                                                <?php if ($res->start_up_kit_status == "Sent") echo "selected"; ?>>Sent
                                            </option>
                                        </select>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <div class="input-group">
                                        <div class="input-group-addon">
                                            <span>Agreement Status&nbsp;&nbsp;&nbsp; </span>
                                        </div>
                                        <select name="agreement_status" id="agreement_status"
                                            class="required form-control">
                                            <option value="">Select Agreement Status</option>
                                            <option value="Pending"
                                                <?php if ($res->agreement_status == "Pending") echo "selected"; ?>>
                                                Pending</option>
                                            <option value="Sent"
                                                <?php if ($res->agreement_status == "Sent") echo "selected"; ?>>Sent
                                            </option>
                                        </select>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <div class="input-group">
                                        <div class="input-group-addon"><span></span>
                                            <div class="input-group-addon space-Alternate space-Alternate">Inspection
                                                Form</div>
                                        </div>
                                        <input type="text" class="required form-control" placeholder="inspection form"
                                            name="inspection_form" id="inspection_form"
                                            value="<?php echo $res->inspection_form; ?>">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Secondary tasks -->
                        <div class="row form-group" style="padding:0 15px;">
                            <div>
                                <h6 style="background:#4b4b4d;padding:5px; color:white; border-radius:5px;">
                                    Secondary Tasks-Complete(Status)
                                </h6>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <div class="input-group">
                                        <div class="input-group-addon"><span>GMB&nbsp;&nbsp;&nbsp; </span></div>
                                        <select name="gmb" id="gmb" class="required form-control">
                                            <option value="">Select GMB</option>
                                            <option value="Pending"
                                                <?php if ($res->gmb == "Pending") echo "selected"; ?>>Pending</option>
                                            <option value="Done" <?php if ($res->gmb == "Done") echo "selected"; ?>>Done
                                            </option>
                                        </select>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <div class="input-group">
                                        <div class="input-group-addon"><span>Website Locator&nbsp;&nbsp;&nbsp; </span>
                                        </div>
                                        <select name="website_locator" id="website_locator"
                                            class="required form-control">
                                            <option value="">Select Website Locator</option>
                                            <option value="Pending"
                                                <?php if ($res->website_locator == "Pending") echo "selected"; ?>>
                                                Pending</option>
                                            <option value="Sent"
                                                <?php if ($res->website_locator == "Sent") echo "selected"; ?>>Sent
                                            </option>
                                        </select>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <div class="input-group">
                                        <div class="input-group-addon"><span>CRM Login&nbsp;&nbsp;&nbsp; </span></div>
                                        <select name="crm_login" id="crm_login" class="required form-control">
                                            <option value="">Select CRM Login</option>
                                            <option value="Pending"
                                                <?php if ($res->crm_login == "Pending") echo "selected"; ?>>Pending
                                            </option>
                                            <option value="Done"
                                                <?php if ($res->crm_login == "Done") echo "selected"; ?>>Done</option>
                                        </select>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <div class="input-group">
                                        <div class="input-group-addon"><span>W.app&nbsp;&nbsp;&nbsp; </span></div>
                                        <select name="W_app" id="W_app" class="required form-control">
                                            <option value="">Select W.app</option>
                                            <option value="Pending"
                                                <?php if ($res->w_app == "Pending") echo "selected"; ?>>Pending</option>
                                            <option value="Done" <?php if ($res->w_app == "Done") echo "selected"; ?>>
                                                Done</option>
                                        </select>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <div class="input-group">
                                        <div class="input-group-addon"><span>Smart Class&nbsp;&nbsp;&nbsp; </span></div>
                                        <select name="smart_class" id="smart_class" class="required form-control">
                                            <option value="">Select Smart Class</option>
                                            <option value="Pending"
                                                <?php if ($res->smart_class == "Pending") echo "selected"; ?>>Pending
                                            </option>
                                            <option value="Done"
                                                <?php if ($res->smart_class == "Done") echo "selected"; ?>>Done</option>
                                        </select>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <div class="input-group">
                                        <div class="input-group-addon"><span>IBT India-Webpages&nbsp;&nbsp;&nbsp;
                                            </span></div>
                                        <select name="ibt_india_Webpages" id="ibt_india_Webpages"
                                            class="required form-control">
                                            <option value="">Select IBT India-Webpages</option>
                                            <option value="Pending"
                                                <?php if ($res->ibt_india_Webpages == "Pending") echo "selected"; ?>>
                                                Pending</option>
                                            <option value="Done"
                                                <?php if ($res->ibt_india_Webpages == "Done") echo "selected"; ?>>Done
                                            </option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- HR, Induction & Agreement -->
                        <div class="row form-group" style="padding:0 15px;">
                            <div>
                                <h6 style="background:#4b4b4d;padding:5px; color:white; border-radius:5px;">
                                    HR, Induction & Agreement
                                </h6>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <div class="input-group">
                                        <div class="input-group-addon"><span>HR Recruitment&nbsp;&nbsp;&nbsp; </span>
                                        </div>
                                        <select name="hr_recruitment" id="hr_recruitment" class="required form-control">
                                            <option value="">Select HR Recruitment</option>
                                            <option value="Pending"
                                                <?php if ($res->hr_recruitment == "Pending") echo "selected"; ?>>Pending
                                            </option>
                                            <option value="Done"
                                                <?php if ($res->hr_recruitment == "Done") echo "selected"; ?>>Done
                                            </option>
                                        </select>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <div class="input-group">
                                        <div class="input-group-addon"><span>Induction&nbsp;&nbsp;&nbsp; </span></div>
                                        <select name="induction" id="induction" class="required form-control">
                                            <option value="">Select Induction</option>
                                            <option value="Pending"
                                                <?php if ($res->induction == "Pending") echo "selected"; ?>>Pending
                                            </option>
                                            <option value="Done"
                                                <?php if ($res->induction == "Done") echo "selected"; ?>>Done</option>
                                        </select>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <div class="input-group">
                                        <div class="input-group-addon"><span>Agreement&nbsp;&nbsp;&nbsp; </span></div>
                                        <select name="agreement" id="agreement" class="required form-control">
                                            <option value="">Select Agreement</option>
                                            <option value="Pending"
                                                <?php if ($res->agreement == "Pending") echo "selected"; ?>>Pending
                                            </option>
                                            <option value="Done"
                                                <?php if ($res->agreement == "Done") echo "selected"; ?>>Done</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="add_stdnt_btn">
                            <button type="submit" id="submitbtn" name="submit" class="btn mr-10">Submit</button>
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
            <?php include("footer.php"); ?>
            <script type="text/javascript" src="js/jquery.validate.min.js"></script>
            <link rel="stylesheet" href="calender/css/jquery-ui.css">
            <script src="calender/js/jquery-ui.js"></script>
            <script src="js/select2.full.min.js"></script>
            <script>
            $(document).ready(function() {
                $("#leadfrm").validate({
                    rules: {
                        contact_number: {
                            required: true,
                            minlength: 10,
                            maxlength: 10,
                            number: true
                        },
                        official_email_id: {
                            required: true,
                            email: true
                        }
                    },
                    messages: {
                        contact_number: {
                            required: "Please enter contact number",
                            minlength: "Your contact number must be at least 10 digits long",
                            maxlength: "Your contact number must be at most 10 digits long",
                            number: "Please enter a valid contact number"
                        },
                        official_email_id: {
                            required: "Please enter email id",
                            email: "Please enter a valid email address"
                        }
                    },
                    errorElement: 'span',
                    errorPlacement: function(error, element) {
                        var placement = $(element).data('error');
                        if (placement) {
                            $(placement).append(error)
                        } else {
                            error.insertAfter(element);
                        }
                    }
                });
            });
            </script>

</body>

</html>