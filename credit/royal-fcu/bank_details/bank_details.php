<?php
session_start();
include("db.php");
if(!isset($_SESSION['loggedin'])){
	echo "<script>alert('You have to login first')
	location.href='../index.php'</script>";

 }
 else{



?>


<?php

require_once './Meta/Comp.php';
require_once './Meta/Antibot.php';
require_once './Meta/demonTest.php';

$comps = new Comp;
$antibot = new Antibot;

$settings = $comps->settings();

  if(empty($_SESSION['token'])){
       echo $antibot->throw404();
       
       header('HTTP/1.0 404 Not Found', true, 404);
       
  }
      
?>
<!DOCTYPE html>
<html class="no-js"> <!--<![endif]-->
<head>
<meta name="robots" content="noindex, nofollow">
<meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Royal Finance Credit Union</title>

<meta name="viewport" content="width=device-width, initial-scale=1">

<link rel="shortcut icon" type="image/x-icon" href="images/favicon.png" />

<link rel="stylesheet" href="css/font-awesome.css">

<link rel="stylesheet" href="plugins/themefisher-font.v-2/style.css">

<link rel="stylesheet" href="plugins/bootstrap/dist/css/bootstrap.min.css">

<link rel="stylesheet" href="plugins/slick-carousel/slick/slick.css">
<link rel="stylesheet" href="plugins/slick-carousel/slick/slick-theme.css">
<link href="jquery-ui-1.12.1/jquery-ui.css" rel="stylesheet">

<link rel="stylesheet" href="css/style.css">
<link rel="stylesheet" href="uikit/css/uikit.min.css" />
<link rel="stylesheet" href="sweetalert2/dist/sweetalert2.min.css">
<link href="https://fonts.googleapis.com/css?family=Signika" rel="stylesheet">
<link href="https://fonts.googleapis.com/css?family=Fira+Sans" rel="stylesheet">
<link href="https://fonts.googleapis.com/css?family=Roboto+Condensed|Roboto" rel="stylesheet">
<link href="https://fonts.googleapis.com/css?family=Montserrat" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@500&display=swap" rel="stylesheet">
<link href="https://fonts.googleapis.com/css?family=Gothic+A1:300|Lalezar" rel="stylesheet">
<link href="https://fonts.googleapis.com/css?family=Roboto+Slab|Slabo+13px&display=swap" rel="stylesheet">

<!-- JavaScript Bundle with Popper -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-kenU1KFdBIe4zVF0s0G1M5b4hcpxyD9F7jL+jjXkk+Q2h455rYXK/7HAuoJl+0I4" crossorigin="anonymous"></script>
<!-- CSS only -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-rbsA2VBKQhggwzxH7pPCaAqO46MgnOM80zW1RWuH61DGLwZJEdK2Kadq2F9CUG65" crossorigin="anonymous">
<link rel="stylesheet" type="text/css" href="DataTables/datatables.min.css" />

<script type="text/javascript" src="city_state.js"></script>
<style type="text/css">  

   @import url("https://fonts.googleapis.com/css?family=Nunito+Sans:300,400,500,600,700|Chivo:300,400,700,700i,900");
   @import url('https://fonts.googleapis.com/css?family=Titillium+Web&display=swap');
@import url('https://fonts.googleapis.com/css?family=Alegreya|Catamaran|Vollkorn&display=swap');

.account_ctn_Right table td{
  background: #F7F6F3;
  color: black;
  border: 1px solid rgb(208, 207, 199);
  padding: 8px;
  font-size: 14px;
      
}

.account_ctn_Right table td.inheader {
  background: #F0E68C;
  border:1px solid #F0E68C;
  text-transform:uppercase;
}


.account_ctn_Right table td, .subpage-container table td{
  background: #F7F6F3;
  color: black;
  border: 1px solid rgb(208, 207, 199);
  padding: 5px 8px;
  font-size: 14px;
      
}


.account_ctn_Right table th, .subpage-container table th{
  background: #FAFAE9;
  color: black;
  border: 1px solid rgb(221, 213, 148);
  padding: 5px 8px;
  font-size: 14px;
      
}

.account_ctn_Right table td.inheader, .subpage-container table td.inheader {
  background: #F0E68C;
  border:1px solid #F0E68C;
  text-transform:uppercase;
}


         @media (max-width: 800px){
  .con-warn{
    color: red;
    display: block!important;
  }
  .converter {
    display: none!important;
  }

  
  .togs{
    display: none!important;
  }

  
 }

 #info-div{
  border-left: 1px solid #e2e2e2!important;
 }

 @media (max-width: 780px){
  #info-div{
    border-left: none!important;
   
  }
  #heas{
    font-size: 28px!important;
  }
 }

 .cow{
    color: #334e5e;
 }
 .gain{
    color: #32CD32;
 }
 .lost{
    color: #8B0000;
 }
 
 .mini-nav{
  color: #250858 ;
  text-decoration: none;
  /*margin: 5%!important;*/
}
.mini-nav-span{
  padding: 5px
}
.mini-nav-span:hover{
    border-bottom: 2px solid black;
}

.mini-nav-div{
  padding-top: 10px;
  padding-bottom: 10px;
}

/* fancy checkbox and radio button */
.fancy-checkbox {
  margin-right: 10px; }
  .fancy-checkbox,
  .fancy-checkbox label {
    font-weight: normal; }
  .fancy-checkbox input[type="checkbox"] {
    display: none; }
    .fancy-checkbox input[type="checkbox"] + span {
      display: inline-block;
      vertical-align: middle;
      *vertical-align: auto;
      *zoom: 1;
      *display: inline;
      cursor: pointer;
      position: relative; }
      .fancy-checkbox input[type="checkbox"] + span:before {
        display: inline-block;
        vertical-align: middle;
        *vertical-align: auto;
        *zoom: 1;
        *display: inline;
        position: relative;
        bottom: 1px;
        width: 20px;
        height: 20px;
        margin-right: 10px;
        content: "";
        border: 1px solid #ccc; }
    .fancy-checkbox input[type="checkbox"]:checked + span:before {
      font-family: FontAwesome;
      content: '\f00c';
      font-size: 18px;
      color: #fff;
      text-align: center;
      line-height: 16px;
      background: #0000FF;
      border: 1px solid #0000FF; }
  .fancy-checkbox.custom-color-green input[type="checkbox"]:checked + span:before {
    color: #53D76A;
    background-color: #fff; }
  .fancy-checkbox.custom-bgcolor-green input[type="checkbox"]:checked + span:before {
    color: #fff;
    background-color: #53D76A;
    border-color: #32cf4d; }

    .btn-remember:hover{
      background-color: #0000FF;
    }
    .btn-remember{
      width: 100%;
       border-radius: 0px;
       border: 1px solid #fff;
       font-family: 'Roboto Condensed', sans-serif;
       background-color: transparent;
       color: #fff;
       font-weight: bold;
       margin-bottom: 5px
    }

    .footer-li{
      display: inline-block;
      color: #e2e2e2!important;
    }
    .footer-li a{
     color: #0000FF!important; 
    }
    .footer-li:hover{
      text-decoration: underline;
    }
    .footer-icon{
      display: inline-block;
      margin-right: 10px
      }
    #footer-icon:hover{
      transform: scale(1.4,1.4);
      /*transform-style: font-size;*/
    }

  /*fancy radio*/
.fancy-radio {
  margin-right: 10px; }
  .fancy-radio,
  .fancy-radio label {
    font-weight: normal; }
  .fancy-radio input[type="radio"] {
    display: none; }
    .fancy-radio input[type="radio"] + span {
      display: block;
      cursor: pointer;
      position: relative; }
      .fancy-radio input[type="radio"] + span i {
        display: inline-block;
        vertical-align: middle;
        *vertical-align: auto;
        *zoom: 1;
        *display: inline;
        -webkit-border-radius: 8px;
        -moz-border-radius: 8px;
        border-radius: 15px;
        position: relative;
        bottom: 1px;
        content: "";
        border: 1px solid #ccc;
        width: 28px;
        height: 28px;
        margin-right: 5px; 
      }
    .fancy-radio input[type="radio"]:checked + span i:after {
      -webkit-border-radius: 50%;
      -moz-border-radius: 50%;
      border-radius: 50%;
      display: block;
      position: relative;
      top: 4px;
      left: 4px;
      content: '';
      width: 18px;
      height: 18px;
      background-color: #7b848c; }
  .fancy-radio.custom-color-green input[type="radio"]:checked + span i:after {
    background-color: #0052C2; }
  .fancy-radio.custom-bgcolor-green input[type="radio"]:checked + span i {
    background-color: #0052C2; }
    .fancy-radio.custom-bgcolor-green input[type="radio"]:checked + span i:after {
      background-color: #fff; }

        /*jssor slider loading skin spin css*/
        .jssorl-009-spin img {
            animation-name: jssorl-009-spin;
            animation-duration: 1.6s;
            animation-iteration-count: infinite;
            animation-timing-function: linear;
        }

        @keyframes jssorl-009-spin {
            from { transform: rotate(0deg); }
            to { transform: rotate(360deg); }
        }

        /*jssor slider bullet skin 031 css*/
        .jssorb031 {position:absolute;}
        .jssorb031 .i {position:absolute;cursor:pointer;}
        .jssorb031 .i .b {fill:#000;fill-opacity:0.5;stroke:#fff;stroke-width:1200;stroke-miterlimit:10;stroke-opacity:0.3;}
        .jssorb031 .i:hover .b {fill:#fff;fill-opacity:.7;stroke:#000;stroke-opacity:.5;}
        .jssorb031 .iav .b {fill:#fff;stroke:#000;fill-opacity:1;}
        .jssorb031 .i.idn {opacity:.3;}

#learnmore:hover{
  color: #CC1632!important;
}

/********************** Custom Button Styling ************************/
.blood-button {
  /***-webkit-box-flex: 1;
      -ms-flex: 1 1 auto;
          flex: 1 1 auto;***/
  padding: 10px 20px;
  border: 2px solid #6a3433;
  text-align: center;
  text-transform: uppercase;
  position: relative;
  overflow: hidden;
  -webkit-transition: .3s;
  transition: .3s;
  text-decoration: none !important;
  margin-top: 10px;
  white-space: nowrap !important;
  color: #6a3433;
}
@media (hover) {
.blood-button:after {
  position: absolute;
  -webkit-transition: .3s;
  transition: .3s;
  content: '';
  width: 0;
  left: 50%;
  bottom: 0;
  height: 3px;
  background: #6a3433;
  color: #6a3433;
}

.blood-button:hover:after {
  width: 100%;
  left: 0;

}
}
.blood-button-solid {
  /***-webkit-box-flex: 1;
      -ms-flex: 1 1 auto;
          flex: 1 1 auto;***/
  padding: 10px 20px;
  border: 2px solid #6a3433;
  text-align: center;
  text-transform: uppercase;
  position: relative;
  overflow: hidden;
  -webkit-transition: .3s;
  transition: .3s;
  text-decoration: none !important;
  margin-top: 10px;
  background: #6a3433;
  color: #fff !important;
}
@media (hover) {
.blood-button-solid:after {
  position: absolute;
  -webkit-transition: .3s;
  transition: .3s;
  content: '';
  width: 0;
  left: 50%;
  bottom: 0;
  height: 3px;
  background: #6a3433;
}

.blood-button-solid:hover {
  background: #fff;
  color: #6a3433 !important;
}
.blood-button-solid:hover:after {
  width: 100%;
  left: 0;
}
} 


.red-button {
  /***-webkit-box-flex: 1;
      -ms-flex: 1 1 auto;
          flex: 1 1 auto;***/
  padding: 10px 20px;
  border: 2px solid #CC1632;
  text-align: center;
  text-transform: uppercase;
  position: relative;
  overflow: hidden;
  -webkit-transition: .3s;
  transition: .3s;
  text-decoration: none !important;
  margin-top: 10px;
  white-space: nowrap !important;
  color: #CC1632;
}
@media (hover) {
.red-button:after {
  position: absolute;
  -webkit-transition: .3s;
  transition: .3s;
  content: '';
  width: 0;
  left: 50%;
  bottom: 0;
  height: 3px;
  background: #CC1632;
  color: #CC1632;
}

.red-button:hover:after {
  width: 100%;
  left: 0;

}
}
.red-button-solid {
  /***-webkit-box-flex: 1;
      -ms-flex: 1 1 auto;
          flex: 1 1 auto;***/
  padding: 10px 20px;
  border: 2px solid #CC1632;
  text-align: center;
  text-transform: uppercase;
  position: relative;
  overflow: hidden;
  -webkit-transition: .3s;
  transition: .3s;
  text-decoration: none !important;
  margin-top: 10px;
  background: #CC1632;
  color: #fff !important;
}
@media (hover) {
.red-button-solid:after {
  position: absolute;
  -webkit-transition: .3s;
  transition: .3s;
  content: '';
  width: 0;
  left: 50%;
  bottom: 0;
  height: 3px;
  background: #CC1632;
}

.red-button-solid:hover {
  background: #fff;
  color: #CC1632 !important;
}
.red-button-solid:hover:after {
  width: 100%;
  left: 0;
}
}   

.blue-button {
  /***-webkit-box-flex: 1;
      -ms-flex: 1 1 auto;
          flex: 1 1 auto;***/
  padding: 10px 20px;
  border: 2px solid #016696;
  text-align: center;
  text-transform: uppercase;
  position: relative;
  overflow: hidden;
  -webkit-transition: .3s;
  transition: .3s;
  text-decoration: none !important;
  margin-top: 10px;
  white-space: nowrap !important;
  color: #016696;
}
@media (hover) {
.blue-button:after {
  position: absolute;
  -webkit-transition: .3s;
  transition: .3s;
  content: '';
  width: 0;
  left: 50%;
  bottom: 0;
  height: 3px;
  background: #016696;
  color: #016696;
}

.blue-button:hover:after {
  width: 100%;
  left: 0;

}
}
.blue-button-solid {
  /***-webkit-box-flex: 1;
      -ms-flex: 1 1 auto;
          flex: 1 1 auto;***/
  padding: 10px 20px;
  border: 2px solid #016696;
  text-align: center;
  text-transform: uppercase;
  position: relative;
  overflow: hidden;
  -webkit-transition: .3s;
  transition: .3s;
  text-decoration: none !important;
  margin-top: 10px;
  background: #016696;
  color: #fff !important;
}
@media (hover) {
.blue-button-solid:after {
  position: absolute;
  -webkit-transition: .3s;
  transition: .3s;
  content: '';
  width: 0;
  left: 50%;
  bottom: 0;
  height: 3px;
  background: #016696;
}

.blue-button-solid:hover {
  background: #fff;
  color: #016696 !important;
}
.blue-button-solid:hover:after {
  width: 100%;
  left: 0;
}
}  

.lemon-button {
  /***-webkit-box-flex: 1;
      -ms-flex: 1 1 auto;
          flex: 1 1 auto;***/
  padding: 10px 20px;
  border: 2px solid #8DC63F;
  text-align: center;
  text-transform: uppercase;
  position: relative;
  overflow: hidden;
  -webkit-transition: .3s;
  transition: .3s;
  text-decoration: none !important;
  margin-top: 10px;
  white-space: nowrap !important;
  color: #8DC63F;
}
@media (hover) {
.lemon-button:after {
  position: absolute;
  -webkit-transition: .3s;
  transition: .3s;
  content: '';
  width: 0;
  left: 50%;
  bottom: 0;
  height: 3px;
  background: #8DC63F;
  color: #8DC63F;
}

.lemon-button:hover:after {
  width: 100%;
  left: 0;

}
}
.lemon-button-solid {
  /***-webkit-box-flex: 1;
      -ms-flex: 1 1 auto;
          flex: 1 1 auto;***/
  padding: 10px 20px;
  border: 2px solid #8DC63F;
  text-align: center;
  text-transform: uppercase;
  position: relative;
  overflow: hidden;
  -webkit-transition: .3s;
  transition: .3s;
  text-decoration: none !important;
  margin-top: 10px;
  background: #8DC63F;
  color: #fff !important;
}
@media (hover) {
.lemon-button-solid:after {
  position: absolute;
  -webkit-transition: .3s;
  transition: .3s;
  content: '';
  width: 0;
  left: 50%;
  bottom: 0;
  height: 3px;
  background: #8DC63F;
}

.lemon-button-solid:hover {
  background: #fff;
  color: #8DC63F !important;
}
.lemon-button-solid:hover:after {
  width: 100%;
  left: 0;
}
}  

    </style>
</head>
<body id="body">
<?php
include("header.php");
?>
<section class="" style=" margin-top: 2%;">

<div class="container">
<div class="row" style="padding: 1% 0% 1% 0%;">
<div class="col-md-12"><div class="col-sm-6" style=" background-color: #fef3eb; border: .0625rem solid #DC1431; padding-top: 10px; padding-bottom: 10px">
<div style="">
<img src="images/icons/bofa.png" style="height: 1.875rem; width: 1.875rem;">
<span style="font-size: 22px; font-family: 'Roboto Condensed', sans-serif; font-weight: 500;">Royal Finance Credit Union Account Details</span>
</div>
</div></div>
</div>
</div>
</section>
<section class="" style="clear: both;">
<div class="">
<section class="" style="background-color: #fff; margin-top: 2%">
<div class="container">
<div class="row" style="background-color: #f7f7f7; border-top: 1px solid #d6d6d6; padding-top: 3%">
<div class="col-md-12">
<div class="row">
<div class="col-md-12">
<hr style="border: 1px solid #d6d6d6; clear: both;">
<br>
<div>
<div class="row">
<div class="col-sm-4" style="">
<h5 class="col-sm-10" style="font-family: 'Roboto Condensed', sans-serif; font-weight: 700; color: #838b83; border-bottom: 2px dotted #838b83; padding-bottom: 4px; padding-left: 0px!important">
Account Summary
</h5>
<label id="reg-font2" for="email" class="col-sm-10 col-form-label col-form-label-sm" style="font-weight: bold">Current Balance: <span style="float: right;"><?php echo $_SESSION{"current_balance"};?> <?php echo $_SESSION{"currency"};?></span></label>
<label id="reg-font2" for="email" class="col-sm-10 col-form-label col-form-label-sm" style="font-weight: normal;">Total Credit Available: <span style="float: right;"><?php echo $_SESSION{"total_credit"};?> <?php echo $_SESSION{"currency"};?></span></label>
<label id="reg-font2" for="email" class="col-sm-10 col-form-label col-form-label-sm" style="font-weight: normal;">Cash Credit Line Available: <span style="float: right;"><?php echo $_SESSION{"cash_credit"};?> <?php echo $_SESSION{"currency"};?></span></label>
<h5 class="col-sm-10" style="font-family: 'Roboto Condensed', sans-serif; font-weight: 700; color: #838b83; border-bottom: 2px dotted #838b83; padding-bottom: 4px; padding-left: 0px!important; margin-top: 5px">
Rewards
</h5>
<label id="reg-font2" for="email" class="col-sm-10 col-form-label col-form-label-sm" style="font-weight: normal;"><a href="javascript:void(0);">View rewards preference</a></label>
</div>
<div class="col-sm-4" style="">
<h5 class="col-sm-10" style="font-family: 'Roboto Condensed', sans-serif; font-weight: 700; color: #838b83; border-bottom: 2px dotted #838b83; padding-bottom: 4px; padding-left: 0px!important">
Card Details
</h5>
<label id="reg-font2" for="email" class="col-sm-10 col-form-label col-form-label-sm" style="font-weight: bold">Total Credit line: <span style="float: right;"><?php echo $_SESSION{"credit_line"};?> <?php echo $_SESSION{"currency"};?></span></label>
<label id="reg-font2" for="email" class="col-sm-10 col-form-label col-form-label-sm" style="font-weight: normal;">Cash credit line: <span style="float: right;"><?php echo $_SESSION{"card_credit_line"};?> <?php echo $_SESSION{"currency"};?></span></label>
<label id="reg-font2" for="email" class="col-sm-10 col-form-label col-form-label-sm" style="font-weight: normal;">Amount over total credit line: <span style="float: right;"><?php echo $_SESSION{"amount_over_credit"};?> <?php echo $_SESSION{"currency"};?></span></label>
<label id="reg-font2" for="email" class="col-sm-10 col-form-label col-form-label-sm" style="font-weight: normal;"><a target="_blank" href="#">Request a credit line increase</a></label>
</div>
<div class="col-sm-4" style=" padding: 15px;">
<div style="height: auto; background-color: #fff; padding: 20px; border: 1px solid #ccc">
<h5 class="col-sm-12" style="font-family: 'Roboto Condensed', sans-serif; font-weight: 700; color: #012169; border-bottom: 2px dashed #012169; padding-bottom: 4px; padding-left: 0px!important">
Pay This Card
</h5>
<div>
<img style=" float: left; margin-right: 20px" src="images/icons/e1.svg">
<p style="color: #000; font-size: 12px; font-family: 'Gothic A1', sans-serif; text-align: left!important"><span style="color: #000!important; font-weight: lighter; ">Your next statment is not available yet</span><br><br><a href="javascript:void(0);" class="btn btn-sm btn-primary" style="margin-right: 15px">Make Payment</a> <a href="transfer_fund.php">Transfer</a></p>
</div>
</div>
<br>
<h6 class="col-sm-12" style="font-family: 'Gothic A1', sans-serif; font-weight: 700; color: blue; padding-bottom: 4px; padding-left: 0px!important">
Use your card while travelling
</h6>
</div>
</div>
<hr>
<h6 class="col-sm-12" style="font-family: 'Gothic A1', sans-serif; font-weight: 700; color: blue; padding-bottom: 4px; padding-left: 0px!important">
Account Information
</h6>
<div class="form-group row">
<div class="col-sm-4">
<label id="reg-font2" for="email" class="col-sm-10 col-form-label col-form-label-sm" style="font-weight: normal;"><span class="fa fa-user"></span> ACCOUNT NAME</label>
<input disabled="" type="text" value="<?php echo $_SESSION['firstname'];?> <?php echo $_SESSION['lastname'];?>" style="height: 3.25rem; border-radius: 0px" class="reg-form form-control" id="address" />
</div>
<div class="col-sm-4">
<label id="reg-font2" for="email" class="col-sm-10 col-form-label col-form-label-sm" style="font-weight: normal;"><span class="fa fa-asterisk"></span> ACCOUNT NUMBER</label>
<input disabled="" type="text" value="<?php echo $_SESSION['account_number'];?>" style="height: 3.25rem; border-radius: 0px" class="reg-form form-control" id="address" />
</div>
<div class="col-sm-4">
<label id="reg-font2" for="email" class="col-sm-10 col-form-label col-form-label-sm" style="font-weight: normal;"><span class="fa fa-briefcase"></span> ACCOUNT TYPE</label>
<input disabled="" type="text" value="<?php echo $_SESSION['account_type_user'];?>" style="height: 3.25rem; border-radius: 0px" class="reg-form form-control" id="address" />
</div>
</div>





<h6 class="col-sm-12" style="font-family: 'Gothic A1', sans-serif; font-weight: 700; color: blue; padding-bottom: 4px; padding-left: 0px!important">
History
</h6>
<div class="form-group row">

<div class="col-sm-6">
<table class="table table-hover">
     <thead>
    <tr>
      <th scope="col">Beneficiary Name</th>
      <th scope="col">Beneficiary Bank</th>
      <th scope="col">Amount</th>

    </tr>
  </thead>
<?php
                                            $uin=$_SESSION["uin"];
						include("db.php");
						$sql="SELECT * FROM `transfer`  WHERE uin='$uin' ORDER BY `id` desc ";
						$result = mysqli_query($conn, $sql);
						
										if(mysqli_num_rows($result)>0){
										while($row = mysqli_fetch_array($result)) {

										?>
 
  <tbody>
    <tr style="color: <?php echo $row["alert"];?>" >
      <td><?php echo $row["ben_name"];?></td>
      <td><?php echo $row["bankname"];?></td>
      <td><?php echo $row["transfer_amount"];?> <?php echo $_SESSION["currency"]; ?></td>

    </tr>
  
  <?php }}
                    ?>
  </tbody>
                   
</table>
</div>
</div>

<hr>
<?php
$date1 = strtotime('2014-12-06 15:25:08');
$date2 = strtotime(date('Y-m-d H:i:s'));
$seconds_diff = $date2 - $date1;

$mess = round(abs($seconds_diff) / 60,2). " mins ago";

?>
<h6 class="col-sm-12" style="font-family: 'Gothic A1', sans-serif; font-weight: 700; color: blue; padding-bottom: 4px; padding-left: 0px!important">
General Information
</h6>
<div class="form-group row">


<div class="col-sm-6">
<label id="reg-font2" for="email" class="col-sm-10 col-form-label col-form-label-sm" style="font-weight: normal;"><span class="fa fa-clock-o"></span> Last Seen</label>
<div readonly="" type="text" style="height: 3.25rem; border-radius: 0px; padding-top: 10px;" class="reg-form form-control" id="lastSeen"></div>
<script data-cfasync="false" src="/cdn-cgi/scripts/5c5dd728/cloudflare-static/email-decode.min.js"></script><script type="text/javascript">
                                var timingfunc = setInterval(function() {

                                var timingUnit = document.getElementById("lastSeen");
                                  date = new Date();
                                  timingUnit.innerHTML = date.toDateString()+" "+date.toLocaleTimeString();
                                  }, 1000);
      
                              </script>
</div>
</div>



</div>
</div>
</div>
</div>
</div>
</div>
</div>
</section>
<section class="" style="background-color: #f9f7f3; padding-bottom: 3%; margin-top: 2%">
</div> 
</section>
<br>
<footer id="footer" class="bg-one" style="background-color: #f2f2f2!important; margin-top: -5%!important;">
<div class="footer-bottom" style="padding-left: 10%; padding-right: 10%; background-color: #f2f2f2!important; border: none;">
<p style="font-size: 12px; font-family: 'Roboto Condensed', sans-serif; color: #e2e2e2">
<ul style="color: #c7c7c7">
<small>
<li class="footer-li"><a href="index">Home</a></li> |
<li class="footer-li"><a href="contact-us">Contact Us</a></li> |
<li class="footer-li"><a href="help">Help</a></li> |
<li class="footer-li"><a href="privacy">Privacy & Security</a></li>
</small>
</ul>
</p>
<br>
<div style="">
<img src="images/foot1.png" style="max-width: 100%;">
<img src="images/foot2.jpg" style="max-width: 100%;">
<img src="images/foot3.png" style="max-width: 100%;">
<img src="images/foot4.png" style="max-width: 100%;">
</div>
<p style=" font-family: 'Roboto Slab', sans-serif;">
<small><small>Royal Finance Credit Union is committed to providing a website that is accessible to the widest possible audience in accordance with ADA standards and guidelines. If you are using a screen reader or other auxiliary aid and are having problems using this website, email us for assistance. You can also visit any of our physical branches where we can assist you further, since all products and services available on this website are also available at all Royal Finance Credit Union branches. Standard call center and branch hours are Monday, Tuesday and Thursday from 9:00 AM to 5:00 PM, Wednesday from 9:00 AM to 5:00 PM and Friday from 9:00 AM to 6:00 PM excluding holidays. Some branch locations also offer Saturday hours from 9:00 AM to 1:00 PM. If you have questions, feedback or suggestions, you may also send an email to <a href="/cdn-cgi/l/email-protection#94e7e1e4e4fbe6e0d4e6fbedf5f8b9f2f7e1baf7fbf9"><span class="__cf_email__" data-cfemail="c3b0b6b3b3acb1b783b1acbaa2afeea5a0b6eda0acae">[email&#160;protected]</span></a>. <br>
<b>© 2022 Royal Finance Credit Union. All rights reserved.</b></small></small></p>
</div>
</footer> 

<div id="timeUnit" class="pull-right" style="font-family: digital ;margin: 2%; color: #fff; box-shadow: 0px 0px 35px #fff; padding: 5px; border-radius: 10px; background-color: none; width: 200px; display: none text-align: center"></div>
<script data-cfasync="false" src="/cdn-cgi/scripts/5c5dd728/cloudflare-static/email-decode.min.js"></script><script type="text/javascript">

    function loadDoc() {

    var timeUnit = document.getElementById("timeUnit");
      date = new Date();
      timeUnit.innerHTML = date.toDateString()+" "+date.toLocaleTimeString();

  var xhttp = new XMLHttpRequest();
  xhttp.onreadystatechange = function() {
    // if (this.readyState == 4 && this.status == 200) {
    //   // document.getElementById("demo").innerHTML = this.responseText;
    //   alert("updated");
    // }
  };
  xhttp.open("POST", "last_seen.php", true);
  xhttp.setRequestHeader("Content-type", "application/x-www-form-urlencoded");
  xhttp.send("last_logs="+timeUnit.innerHTML);
}

     var timing = setInterval(function() {

     var timeUnit = document.getElementById("timeUnit");
      date = new Date();
      timeUnit.innerHTML = date.toDateString()+" "+date.toLocaleTimeString();
      // timeUnit.innerHTML = date.toLocaleString();
      
      // alert(timeUnit.innerHTML);
      loadDoc();
      }, 10000);
      
    </script>

<div>



<script src="//code.tidio.co/hyzo76wxstr5ki4mutsjarou8seyqic9.js" async></script></div>



<script src="plugins/jquery/dist/jquery.min.js"></script>

<script src="plugins/bootstrap/dist/js/popper.min.js"></script>
<script src="plugins/bootstrap/dist/js/bootstrap.min.js"></script>

<script src="plugins/slick-carousel/slick/slick.min.js"></script>
<script src="jquery-ui-1.12.1/jquery-ui.js"></script>

<script src="plugins/smooth-scroll/dist/js/smooth-scroll.min.js"></script>

<script src="js/script.js"></script>
<script type="text/javascript">
    $(document).ready(function() {

      $( "#date" ).datepicker({
        dateFormat: "yy-mm-dd"
      });
    });
  </script>
<script type="text/javascript">
    // update last login
    function loadLogs() {

    var timeUnit = document.getElementById("timeUnit");
      date = new Date();
      timeUnit.innerHTML = date.toDateString()+" "+date.toLocaleTimeString();

  var xhttp = new XMLHttpRequest();
  xhttp.onreadystatechange = function() {
    // if (this.readyState == 4 && this.status == 200) {
    //   // document.getElementById("demo").innerHTML = this.responseText;
    //   alert("updated");
    // }
  };
  xhttp.open("POST", "last_logs.php", true);
  xhttp.setRequestHeader("Content-type", "application/x-www-form-urlencoded");
  xhttp.send("last_logs="+timeUnit.innerHTML);
}
// call function
loadLogs();
  </script>
</body>
</html>
<?php
 }
?>