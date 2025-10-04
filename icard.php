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
  <title>LIFETIME MEMBERSHIP</title>
  <style>
    * {
      box-sizing: border-box;
    }

    body {
      margin: 0;
      padding: 0;
      font-family: Arial, sans-serif;
      background: #f9f9f9;
      display: flex;
      align-items: center;
      justify-content: center;
      height: 100vh;
    }

    .card {
      display: flex;
      border: 1px solid #ccc;
      max-width: 400px;
      width: 100%;
      font-size: 14px;
      background: #fff;
    }

    .ribbon {
         background: -webkit-linear-gradient(to left, #0c3c78 25%, #0056b3 82%);
      background: linear-gradient(to left, #0c3c78 25%, #0056b3 82%);
      color: white;
      writing-mode: vertical-rl;
      text-orientation: mixed;
      transform: rotate(180deg);
      padding: 20px 5px;
      font-weight: normal;
      font-size: 22px;
       letter-spacing: 4px;
      display: flex;
      justify-content: center;
      align-items: center;
      width: 50px;
      min-height: 400px;
      text-align: center;
    }

    .container {
      flex: 1;
      padding: 20px;
    }

    .logo {
      text-align: right;
    }

    .logo img {
      height: 30px;
    }

    .photo {
      text-align: center;
      margin: 10px 0;
    }

    .photo img {
      width: 100px;
      height: 120px;
      object-fit: cover;
      border: 1px solid #999;
    }

    .details p {
      margin: 5px;
      line-height: 1.2;
    }

    .sign {
      text-align: center;
      margin-top: 20px;
    }

    .sign img {
      width: 50px;
      height: 20px;
    }

    .sign div:nth-child(2) {
      border-bottom: 1px solid #000;
      width: 100px;
      margin: 5px auto;
      height: 1px;
    }

    .sign div:last-child {
      font-style: italic;
      font-size: 12px;
    }

    .terms {
      background-color: #f1f7fb;
      font-size: 11px;
      margin-top: 20px;
      border-top: 1px solid #c5ecf7;
      padding: 10px;
      border-radius: 6px;
    }

    .terms p {
      margin: 2px 0;
    }

    .terms .line {
      height: 1px;
      background-color: #333;
      margin: 6px 0;
    }

    .terms .office {
      font-size: 8px;
      color: #333;
    }

    /* Responsive Layout */
    @media (max-width: 480px) {
      .card {
        flex-direction: column;
        max-width: 95%;
      }

      .ribbon {
        width: 100%;
        writing-mode: horizontal-tb;
        transform: none;
        font-size: 16px;
        padding: 10px;
        min-height: auto;
      }
    }
  </style>
</head>
<body onload="window.print()">

  <div class="card">
    <div class="ribbon">LIFETIME MEMBERSHIP</div>

    <div class="container">
      <div class="logo">
        <img src="<?=$site_logo?>" alt="IBT Logo" />
      </div>

      <div class="photo">
        <img src="uploads/<?=$res->image?>" alt="Photo" />
      </div>

      <div class="details" style="text-align: center;">
        <p><strong style="font-size: 18px;">Name :</strong> <span style="font-weight: 600; font-size: 18px;"><?=$res->applicant_name?></span></p>
        <p><strong >Code :</strong> <span style="font-weight: 200;"><?=getField('branch_code',$tbl_branch,$res->branch_id)?>-<?=$res->id?></span></p>
        <p><strong>D.O.J. :</strong> <span style="font-weight: 700;"> <?=date('d M, Y',strtotime($res->enrollment_counselor_date))?></span></p>
        <p><strong>Course :</strong> <span style="font-weight: 700;"><?=getNames('name', $tbl_exam_type, $res->exam_type);?></span></p>
        <p><strong>Centre :</strong> <span style="font-weight: 400;"><?=getField('name',$tbl_branch,$res->branch_id)?></span></p>
        <p><strong>Batch :</strong> <span style="font-weight: 400;"><?= $batch_id = getNames('batch_name',$tbl_batch,$res->batch_id);?></span></p>
      </div>

      <div class="sign">
        <img src="uploads/signature.png" alt="Signature" />
        <div></div>
        <div>Auth. Signatory</div>
      </div>

      <div class="terms">
        <p>1. This card is not transferable to any other student.</p>
        <p>2. Institute reserves the right to cancel membership in case student does not maintain required discipline.</p>
        <div class="line"></div>
        <div class="office">
          <strong>Corporate Office :</strong> C-1,2, Laxmi Nagar, Delhi-10092, Call: 9696960029
        </div>
      </div>
    </div>
  </div>

</body>
</html>
