<?php
session_start();
include('include/config.php');
include("include/functions.php");
$id = base64_decode(base64_decode(base64_decode($_GET['id'])));
$res = $obj->fetchNextObject($obj->query("SELECT * FROM $tbl_visit where id='$id'"));
?> 
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Membership Card</title>
  <style>
    html, body {
      margin: 0;
      padding: 0;
      -webkit-text-size-adjust: 100%;
      font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Arial, sans-serif;
      background: #fff;
    }

    .card {
      width: 600px;
      border: 2px solid #000;
      display: -webkit-flex;
      display: flex;
      box-shadow: 0 0 8px rgba(0, 0, 0, 0.2);
      -webkit-box-shadow: 0 0 8px rgba(0, 0, 0, 0.2);
      margin: 20px auto;
      background: #fff;
    }

    .left-strip {
      background: -webkit-linear-gradient(to left, #0c3c78 25%, #0056b3 82%);
      background: linear-gradient(to left, #0c3c78 25%, #0056b3 82%);
      color: white;
      writing-mode: vertical-rl;
      -webkit-writing-mode: vertical-rl;
      text-orientation: mixed;
      font-size: 24px;
      font-weight: bold;
      padding: 10px 5px;
      text-align: center;
      letter-spacing: 1px;
    }

    .card-content {
      padding: 20px;
      width: 100%;
      display: block;
    }

    .top {
      text-align: right;
    }

    .logo {
      height: 40px;
    }

    .photo {
      text-align: center;
      margin-top: 10px;
    }

    .photo img {
      width: 200px;
      height: 250px;
      object-fit: cover;
      border: 2px solid #0c3c78;
      padding: 3px;
    }

    .info {
      margin-top: 20px;
      font-size: 18px;
      line-height: 1.6;
      text-align: center;
    }

    .bold {
      font-weight: bold;
      font-size: 22px;
    }

    .red-underline {
      text-decoration: underline red 2px;
    }

    .signature-section {
      text-align: center;
      margin-top: 15px;
    }

    .signature {
      height: 40px;
    }

    .rules {
      background: #f0f4f9;
      font-size: 14px;
      margin-top: 10px;
      padding: 10px;
    }

    .footer {
      font-size: 14px;
      margin-top: 5px;
    }

    @media print {
      body {
        -webkit-print-color-adjust: exact;
        print-color-adjust: exact;
      }
    }
  </style>
</head>
<body>
  <div class="card">
    <div class="left-strip">LIFETIME MEMBERSHIP</div>
    <div class="card-content">
      <div class="top">
        <img src="<?=$site_logo?>" alt="IBT Logo" class="logo" />
      </div>
      <div class="photo">
        <img src="uploads/<?=$res->image?>" alt="Member Photo" />
      </div>
      <div class="info">
        <p><strong>Name :</strong> <span class="bold"><?=$res->applicant_name?></span></p>
        <p><strong>Code :</strong> <?=getField('branch_code',$tbl_branch,$res->branch_id)?>-<?=$res->id?></p>
        <p><strong>D.O.J. :</strong> <?=date('d M, Y',strtotime($res->enrollment_counselor_date))?></p>
        <p><strong>Course :</strong> <?=getNames('name', $tbl_exam_type, $res->exam_type);?></p>
        <p><strong>Centre :</strong> <?=getField('name',$tbl_branch,$res->branch_id)?></p>
      </div>
      <div class="signature-section">
        <img src="uploads/signature.png" alt="Signature" class="signature" />
        <p>Auth. Signatory</p>
      </div>
      <div class="rules">
        <p>1. This card is not transferable to any other student.</p>
        <p>2. Institute reserves the right to cancel membership in case student does not maintain required discipline.</p>
      </div>
      <div class="footer">
        <strong>Coorporate Office :</strong> C-1,2, Laxmi Nagar, Delhi-10092, Call: 9696960029
      </div>
    </div>
  </div>

  <script>
    window.onload = function() {
      setTimeout(() => window.print(), 500); // Safari-compatible print delay
    };
  </script>
</body>
</html>
