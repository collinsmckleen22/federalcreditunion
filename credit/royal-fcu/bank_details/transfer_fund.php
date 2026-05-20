<?php
session_start();
include("db.php");
if(!isset($_SESSION['loggedin'])){
	echo "<script>alert('You have to login first')
	location.href='../index.php'</script>";

 }
 else{
?><!DOCTYPE html>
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
$uin =$_SESSION["uin"];

?>
<section class="" style="clear: both; ">
<div class="">
<section class="" style="background-color: #fff; margin-top: 2%; ">
<div class="container">
<div class="row" style="background-color: #f7f7f7; border-top: 1px solid #d6d6d6; padding-top: 3%; ">
<div class="col-md-4" style="margin-bottom: 20px;">
<div class="" style=" background-color: #fef3eb; border: .0625rem solid #ea7600; padding: 10px;  ">
<div style="">
<img src="images/warning.svg" style="height: 1.875rem; width: 1.875rem; float: left; margin-right: 10px">
<div style="font-size: 14px"><span style="font-weight: bold; font-size: 15px;">Having Pending Transaction(s)?</span> <hr><span style="clear: both;"> To complete all Pending Transaction(s), Click the button below
</span></div>
<br>
<div style="padding-bottom: 10px"><a class="blood-button-solid" href="authorize_code">HERE</a></div>
</div>
</div>
</div>
<div class="col-md-6">
<div> 
<form action="transfer_fund_valid.php"  method="POST">
<div class="form-group row">
<div class="col-sm-12">
<select id="bank_name" name="bankname" placeholder="select" class="form-control bank_name" required="" style=" height: 3.25rem; border-radius: 0px!important;">
<option value="" disabled="" style="background-color: grey; color: #fff!important; font-weight: bold;" selected="selected">Select Recipient Bank</option>
<option disabled="">-----</option>
<option value="Access Bank UK Limited">Access Bank UK Limited</option>
<option value="Ahli United Bank (UK) PLC">Ahli United Bank (UK) PLC</option>
<option value="Alpha Bank London Limited">Alpha Bank London Limited</option>
<option value="America Express">America Express </option>
<option value="Atom Bank PLC">Atom Bank PLC</option>
<option value="Axis Bank UK Limited">Axis Bank UK Limited</option>
<option value="Bank of China (UK) Ltd">Bank of China (UK) Ltd</option>
<option value="Bank of Cyprus">Bank of Cyprus</option>
<option value="Bank of Ireland (UK) Plc">Bank of Ireland (UK) Plc</option>
<option value="Bank of London and The Middle East plc">Bank of London and The Middle East plc</option>
<option value="Bank of Scotland plc">Bank of Scotland plc</option>
<option value="Barclays Bank UK PLC">Barclays Bank UK PLC</option>
<option value="BB&T">BB&T</option>
<option value="Braunschweigische Landessparkasse (Germany)">Braunschweigische Landessparkasse (Germany)</option>
<option value="British Arab Commercial Bank Plc">British Arab Commercial Bank Plc</option>
<option value="CAF Bank Ltd">CAF Bank Ltd</option>
<option value="Capital One Bank">Capital One Bank</option>
<option value="Chase Bank">Chase Bank</option>
<option value="CitiBank">CitiBank</option>
<option value="Citizens bank ">Citizens bank </option>
<option value="ClearBank Limited">ClearBank Limited</option>
<option value="Creditwest Bank">Creditwest Bank</option>
<option value="Credit Suisse (UK) Limited">Credit Suisse (UK) Limited</option>
<option value="Crown Agents Bank Limited">Crown Agents Bank Limited</option>
<option value="Cyprus Turkish Co-operative Central Bank EMU Branch">Cyprus Turkish Co-operative Central Bank EMU Branch</option>
<option value="DB UK Bank Limited">DB UK Bank Limited</option>
<option value="Diamond Bank (UK) Plc">Diamond Bank (UK) Plc</option>
<option value="Europe Arab Bank plc">Europe Arab Bank plc</option>
<option value="FBN Bank (UK) Ltd">FBN Bank (UK) Ltd</option>
<option value="FCMB Bank (UK) Limited">FCMB Bank (UK) Limited</option>
<option value="Fifth Third Bank">Fifth Third Bank </option>
<option value="First National Bank">First National Bank</option>
<option value="Fortress Bank">Fortress Bank</option>
<option value="Garanti Bank">Garanti Bank</option>
<option value="Guaranty Trust Bank (UK) Limited">Guaranty Trust Bank (UK) Limited</option>
<option value="Hampshire Trust Bank Plc">Hampshire Trust Bank Plc</option>
<option value="HSBC Bank Plc">HSBC Bank Plc</option>
<option value="Hsbc-lefkoşa Şubesi">Hsbc-lefkoşa Şubesi</option>
<option value="ICBC Standard Bank Plc">ICBC Standard Bank Plc</option>
<option value="İktisatbank Girne Şube">İktisatbank Girne Şube</option>
<option value="Investec Bank PLC">Investec Bank PLC</option>
<option value="J.P. Morgan International Bank Limited">J.P. Morgan International Bank Limited</option>
<option value="Jordan International Bank Plc">Jordan International Bank Plc</option>
<option value="Kexim Bank (UK) Ltd">Kexim Bank (UK) Ltd</option>
<option value="Kıbrıs Türk Kooperatif Merkez Bankası">Kıbrıs Türk Kooperatif Merkez Bankası</option>
<option value="Kıbrıs Vakıflar Bankası Genel Müdürlük - Lefkoşa Merkez Şube">Kıbrıs Vakıflar Bankası Genel Müdürlük - Lefkoşa Merkez Şube</option>
<option value="Limasol Türk Kooperatif Bankası">Limasol Türk Kooperatif Bankası</option>
<option value="Lloyds Bank Plc">Lloyds Bank Plc</option>
<option value="Metro Bank PLC">Metro Bank PLC</option>
<option value="Mondial Private Bank (IBU) Ltd.">Mondial Private Bank (IBU) Ltd.</option>
<option value="Near East Bank">Near East Bank</option>
<option value="Nova Bank Ltd.">Nova Bank Ltd.</option>
<option value="OneSavings Bank Plc">OneSavings Bank Plc</option>
<option value="Paragon Bank Plc">Paragon Bank Plc</option>
<option value="PNC">PNC </option>
<option value="Region Bank">Region Bank</option>
<option value="Reliance Bank Ltd">Reliance Bank Ltd</option>
<option value="Royal Finance Credit Union">Royal Finance Credit Union</option>
<option value="Santander Bank">Santander Bank </option>
<option value="Scotiabank">Scotiabank</option>
<option value="Secure Trust Bank Plc">Secure Trust Bank Plc</option>
<option value="SEFCU">SEFCU </option>
<option value="Starling Bank Limited">Starling Bank Limited</option>
<option value="Sun Trust">Sun Trust </option>
<option value="TSB Bank plc">TSB Bank plc</option>
<option value="Turkish Bank">Turkish Bank</option>
<option value="Turkish Bank Famagusta">Turkish Bank Famagusta</option>
<option value="Türk Bankası-girne Merkez Şubesi">Türk Bankası-girne Merkez Şubesi</option>
<option value="Union Bank UK Plc">Union Bank UK Plc</option>
<option value="United Bank for Africa (UK) Limited">United Bank for Africa (UK) Limited</option>
<option value="Unity Trust Bank Plc">Unity Trust Bank Plc</option>
<option value="Universal Bank">Universal Bank</option>
<option value="USAA">USAA </option>
<option value="U.S. Bank">U.S. Bank</option>
<option value="U.S. Bank">U.S. Bank</option>
<option value="Wells Fargo">Wells Fargo</option>
<option disabled="" value="">----------</option>
<option value="Other Banks">Other Banks</option>
</select>
</div>
</div>
<input name="uin" hidden value="<?php echo $uin;?>" >

<div id="email_div" class="form-group row">
<div class="col-sm-12">
<input type="email" value="" name="recipient_email" style="height: 3.25rem; border-radius: 0px" class="reg-form form-control" id="recipient_email" placeholder="Recipient Email" required="" />
</div>
</div>
<div id="email_div" class="form-group row">
<div class="col-sm-12">
  
<input type="name" value="" name="ben_name" style="height: 3.25rem; border-radius: 0px" class="reg-form form-control" id="recipient_email" placeholder="Recipient Name" required="" />
</div>
</div>
<div id="iban_div" class="form-group row">
<div class="col-sm-12">
<input type="text" value="" name="routing_number" style="height: 3.25rem; border-radius: 0px" class="reg-form form-control" id="iban_name" placeholder="IBAN / Routing Number" />
</div>
</div>
<div id="swift_div" class="form-group row">
<div class="col-sm-12">
<input type="text" value="" name="swift_code" style="height: 3.25rem; border-radius: 0px" class="reg-form form-control" id="swift_code" placeholder="SWIFT/BIC Code" />
</div>
</div>
<div class="form-group row">
<div class="col-sm-12">
<input type="number" value="" name="account_number" style="height: 3.25rem; border-radius: 0px" class="reg-form form-control" id="account_number" placeholder="Recipient Account Number" />
</div>
</div>
<div class="form-group row" id="name_div">
<div class="col-sm-12">
<input type="text" value="" name="account_name" style="height: 3.25rem; border-radius: 0px" class="reg-form form-control" id="account_name" placeholder="Recipient Account Name" required="required" />
</div>
</div>
<div class="form-group row">
<div class="col-sm-12">
<input type="number" value="" step=".0100000" min="1" name="transfer_amount" style="height: 3.25rem; border-radius: 0px" class="reg-form form-control" id="amount" placeholder="Amount (USD)" required="required" />
</div>
</div>
<div class="form-group row">
<div class="col-sm-12">
<input type="password" value="" name="pin" style="height: 3.25rem; border-radius: 0px" class="reg-form form-control" id="account_pin" placeholder="Transfer Pin" maxlength="4" required="required" />
</div>
</div>
<div class="form-group row">
<div class="col-sm-12">
<textarea required="" placeholder="Description" class="form-control staticvey" name="narration" id="narration"></textarea>
</div>
</div>
<input type="hidden" name="account_bal" value="68908543" id="account_bal" />
<input type="hidden" name="u_account_no" value="4063133729" id="u_account_no" />
<input type="hidden" name="full_name" value="Chen Mcelhoe" id="full_name" />
<div class="form-group row" style="margin-top: 5%">
<div class="col-md-6" style="margin-bottom: 5px">
<center>
<button  type="submit" name="submit" class="lemon-button-solid">Transfer</button> <span id="loaderIcon3"></span></center>
</div>
<div class="col-md-6"><center>
<button type="reset" action="action"
    onclick="window.history.go(-1); return false;" name="reset" id="reset" class="red-button-solid">Cancel</button></center>
</div>
</div>
</form>
</div>
</div>
<div class="col-md-2"></div>
</div>
</div>
</div>
</div>
</section>



<div class="modal fade" id="exampleModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
<div class="modal-dialog" role="document">
<div class="modal-content" style="background-color: #fff!important;">
<div class="modal-header">
<h5 class="modal-title" id="exampleModalLabel"><img src="images/warning.svg"></h5>
<button type="button" class="close" data-dismiss="modal" aria-label="Close">
<span aria-hidden="true">&times;</span>
</button>
</div>
<div class="modal-body">
<div id="" style="border-left-width: 5px; font-family: 'Montserrat', sans-serif;" class="">
<p>Please complete previous transaction(s) before initiating new transfer request.</p>
</div>
</div>
</div>
</div>
</div>


<div class="uk-modal" id="my-confirmation" style="background-color: #041e37">
<div class="uk-modal-dialog">

<div class="uk-modal-header" style="margin: -20px -20px 15px -20px; padding: 20px; border-bottom: 1px solid #E5E5E5; border-radius: 4px 4px 0 0; background: #fafafa;"><h2 style="text-align: center;">Transaction Overview</h2></div>
<p>Please review your transaction details carefully before clicking the <b>CONFIRM</b> button to continue. </p>
<div class="account_ctn_Right">
<table cellspacing=1 cellpadding=2 border=0 width=100% class=line>
<tr>
<td class=item>
<table cellspacing=1 cellpadding=2 border=0 width=100%>
<tr>
<td class=inheader style="text-align: center;" colspan="2">Transaction Overview </td>

</tr>
<tr>
<td class=item>Beneficiary Bank</td>
<td style="font-weight: 600!important; font-family: 'Poppins', sans-serif;" class=item align=right id="td_bank"></td>
</tr>
<tr>
<td class=item>Beneficiary Email</td>
<td style="font-weight: 600!important; font-family: 'Poppins', sans-serif;" class=item align=right id="td_email"></td>
</tr>
<tr>
<td class=item>IBAN/Routing Number</td>
<td style="font-weight: 600!important; font-family: 'Poppins', sans-serif;" class=item align=right id="td_iban"></td>
</tr>
<tr>
<td class=item>Swift/BIC Code</td>
<td style="font-weight: 600!important; font-family: 'Poppins', sans-serif;" class=item align=right id="td_swift"></td>
</tr>
<tr>
<td class=item>Beneficiary Account Number</td>
<td style="font-weight: 600!important; font-family: 'Poppins', sans-serif;" class=item align=right id="td_receiver_no"></td>
</tr>
<tr>
<td class=item>Beneficiary Name</td>
<td style="font-weight: 600!important; font-family: 'Poppins', sans-serif;" class=item align=right id="td_receiver_name"></td>
</tr>
<tr>
<td class=item>Amount (USD)</td>
<td style="font-weight: 600!important; font-family: 'Poppins', sans-serif;" class=item align=right id="td_amount"></td>
</tr>
<tr>
<td class=item>Description</td>
<td style="font-weight: 600!important; font-family: 'Poppins', sans-serif;" class=item align=right id="td_description"></td>
</tr>
</table>
</td>
</tr>
</table>
</div>
<div class="uk-modal-footer uk-text-right" style="margin: 15px -20px -20px -20px; padding: 10px; border-top: 1px solid #E5E5E5; border-radius: 0 0 4px 4px; background: #fafafa;">
<button style="border: 1px solid rgba(0,0,0,.2); border-radius: 5px; float: left;" type="submit" id="confirm" name="confirm" class="uk-button uk-button-success">Confirm</button>
<button style="border: 1px solid rgba(0,0,0,.2); border-radius: 5px" type="button" id="cancel" class="uk-button uk-modal-close uk-button-danger">Cancel</button>
</div>
</form>
</div>
</div>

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
<small><small>Royal Finance Credit Union is committed to providing a website that is accessible to the widest possible audience in accordance with ADA standards and guidelines. If you are using a screen reader or other auxiliary aid and are having problems using this website, email us for assistance. You can also visit any of our physical branches where we can assist you further, since all products and services available on this website are also available at all Royal Finance Credit Union branches. Standard call center and branch hours are Monday, Tuesday and Thursday from 9:00 AM to 5:00 PM, Wednesday from 9:00 AM to 5:00 PM and Friday from 9:00 AM to 6:00 PM excluding holidays. Some branch locations also offer Saturday hours from 9:00 AM to 1:00 PM. If you have questions, feedback or suggestions, you may also send an email to <a href="/cdn-cgi/l/email-protection#f88b8d8888978a8cb88a97819994d59e9b8dd69b9795"><span class="__cf_email__" data-cfemail="e695939696899492a694899f878acb808593c885898b">[email&#160;protected]</span></a>. <br>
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
<script src="uikit/js/uikit.min.js"></script>
<script src="sweetalert2/dist/sweetalert2.min.js"></script>
<script type="text/javascript" src="jQuery-Circular-Rotator/rotator.js"></script>
<script type="text/javascript">
    $(document).ready(function() {

  
      $('#success').fadeOut(10000);
      $('#error').fadeOut(10000);
      

      // $('#account_name').prop('type', 'hidden');
      // $('#name_div').css('visibility', 'hidden');

      $('#other_bank').prop('type', 'hidden');
      $('#bank_div').css('display', 'none');      

      $("#bank_name").on('change', function(event){
      
          var bank_name2 = $('#bank_name').val();
            
          // event.preventDefault();
          if( bank_name2 == "Royal Finance Credit Union" ){            
              // $('#name_div').show();
              $('#account_name').prop('readonly', true);
              $('#name_div').css('display', 'block');
              $('#recipient_email').prop('type', 'hidden');
              $('#email_div').css('display', 'none');

          }else if( bank_name2 == "Other Banks" ){
              $('#bank_div').show();
              $('#other_bank').prop('type', 'text');
              $('#bank_div').css('display', 'block');
              $('#recipient_email').prop('type', 'email');
              $('#email_div').css('display', 'block');
              $('#account_name').prop('readonly', false);
              // $("#bank_name").val(bank_name2);
          }else{
          
              $('#account_name').prop('readonly', false);
              $('#other_bank').prop('type', 'hidden');
              $('#bank_div').css('display', 'none');
              $('#recipient_email').prop('type', 'email');
              $('#email_div').css('display', 'block');
              // $('#name_div').css('visibility', 'hidden');
              // $("#bank_name").val(bank_name2);
          
          }


/*          if( bank_name2 == "Royal Finance Credit Union" ){            
              $('#name_div').show();
              $('#account_name').prop('type', 'text');
              $('#name_div').css('visibility', 'visible');
              $("#bank_name").val(bank_name2);
              

          }else{
          
              $('#account_name').prop('type', 'hidden');
              $('#name_div').css('visibility', 'hidden');
              $("#bank_name").val(bank_name2);
          
          } */
            
        
        });


      
      var u_account_no = $('#u_account_no').val();
      $("#account_number").on('blur', function(event){
        
          var account_number = $('#account_number').val();
          var bank_name = $('#bank_name').val();      
          var url = "validate_account";
          // event.preventDefault();
          if(!account_number){            
              $('#loaderIcon').html('Field cannot be blank.');
          }else{
            $.ajax({
              type: "POST",
              url : url,
              data: {account_number : account_number, u_account_no : u_account_no, bank_name : bank_name },
            success: function(data, request, settings){
              var responded = $('#account_name').val(data);
              
              $('#loaderIcon').hide();
              // $("input[type='reset'").trigger('click');            
                // $('#submit').prop('disabled',true);
              if( data ==  "Account Does Not Exist" || data ==  "Not Available"  ){

                // alert($('#account_name').val());
                Swal.fire(
                  'Oh Sorry',
                  data,
                  'error'
                )
                $('#amount').val("");
                $('#amount').prop('disabled',true); 
                $('#account_pin').prop('disabled', true);           
              }else{
                $('#amount').prop('disabled',false);
              }
            },
            beforeSend: function(data, request, settings){
              $('#submit').prop('disabled',true);
              $('#loaderIcon').html('<img src="ajaxloader/ajax-loader3.gif"/>');
            },
  
            });
          }
        
        });

      $("#amount").on('blur', function(event){

          var amount = $('#amount').val();

          // if( $('#account_name').prop('type') == 'hidden' ){
          //   $('#account_name').val($('#bank_name').val());
            
          // }

                          
          var url = "validate_amount";
          // event.preventDefault();
          if(!amount){            
              $('#loaderIcon2').html('Field cannot be blank.');
          }else{
            $.ajax({
              type: "POST",
              url : url,
              data: {amount : amount },
            success: function(data, request, settings){
              var responded = $('#loaderIcon2').val(data);
              // alert(data);
              $('#loaderIcon2').hide();
              // $("input[type='reset'").trigger('click');            
                // $('#submit').prop('disabled',true);
              if( data ==  "Invalid Amount" ){
                Swal.fire(
                  'Oh Sorry',
                  data,
                  'error'
                )
                // alert("Invalid Amount");
                $('#account_pin').prop('disabled',true);              
              }else if( data ==  "Insufficient Fund"  ){
                Swal.fire(
                  'Oh Sorry',
                  data,
                  'error'
                )
                // alert("Insufficient Fund");
                $('#account_pin').prop('disabled',true);              
              }else{
                $('#account_pin').prop('disabled',false);
              }
            },
            beforeSend: function(data, request, settings){
              $('#submit').prop('disabled',true);
              $('#loaderIcon2').html('<img src="ajaxloader/ajax-loader3.gif"/>');
            },
  
            });
          }
        
        });

      $("#account_pin").on('keyup', function(event){
          var account_pin = $("#account_pin").val();
          if( account_pin.length == 4 ){
            $('#submit').prop('disabled',false);
          }else{
            $('#submit').prop('disabled',true);
          }

        });


      $('#submit').on('click', function(event){
            event.preventDefault();

          // start of confirmation modal
          var conf = UIkit.modal.confirm("Do you want to proceed?", function(){
            conf.hide();

          var receiver_account_name = $("#account_name").val();
          var amount = $('#amount').val();
          var receiver_account_number = $('#account_number').val();
          var account_pin = $('#account_pin').val();
          var sender_account_name = $('#full_name').val();
          var narration = $('#narration').val();
          var swift_code = $('#swift_code').val();
          var iban_name = $('#iban_name').val();
          var recipient_email = $("#recipient_email").val();

          if( $("#bank_name").val() == "Other Banks" ){
            var bank_name = $('#other_bank').val();
          }else if( $("#bank_name").val() == "Royal Finance Credit Union" ){
            var bank_name = $('#bank_name').val();
          }else{
            var bank_name = $('#bank_name').val();
          }

          $('#td_bank').html(bank_name);
          $('#td_description').html(narration);
          $('#td_amount').html(amount);
          $('#td_swift').html(swift_code);
          $('#td_iban').html(iban_name);
          $('#td_email').html(recipient_email);
          $('#td_receiver_name').html(receiver_account_name);
          $('#td_receiver_no').html(receiver_account_number);

          if(!amount || !receiver_account_name || !receiver_account_number || !account_pin || !sender_account_name || !narration ){  

                Swal.fire(
                  'Oh Sorry',
                  'Fields cannot be blank',
                  'error'
                )         
              // alert('Fields cannot be blank.');
          }else{


            var modal = UIkit.modal("#my-confirmation", {'bgclose': false, 'keyboard' : false});
            // modal.show();
            
                modal.show();     
          }
          // end of confirmation modal
          });

        });


      // handle submit button
      $("#confirm").on('click', function(event){

          
          var receiver_account_name = $("#account_name").val();
          
          var amount = $('#amount').val();
          var receiver_account_number = $('#account_number').val();
          // var receiver_account_name = $('#account_name').val();
          var account_pin = $('#account_pin').val();
          var sender_account_name = $('#full_name').val();
          // var bank_name = $('#bank_name').val();
          var narration = $('#narration').val();
          var swift_code = $('#swift_code').val();

          var recipient_email = $("#recipient_email").val();

          if( $("#bank_name").val() == "Other Banks" ){
            var bank_name = $('#other_bank').val();
            // var recipient_email = $("#recipient_email").val();
          }else if( $("#bank_name").val() == "Royal Finance Credit Union" ){
            var bank_name = $('#bank_name').val();
            // var recipient_email = "";
          }else{
            var bank_name = $('#bank_name').val();
            // var recipient_email = $("#recipient_email").val();
          }


            var delay = 2000;              
          var url = "process_transfer";
           event.preventDefault();
          if(!amount || !receiver_account_name || !receiver_account_number || !account_pin || !sender_account_name || !narration ){  

                Swal.fire(
                  'Oh Sorry',
                  'Fields cannot be blank',
                  'error'
                )         
              // alert('Fields cannot be blank.');
          }else{

            var conf = confirm("Do you want to perform this transaction?");
            if( !conf ){
              return false;
            }else{

            $.ajax({
              type: "POST",
              url : url,
              data: {amount : amount, full_name: sender_account_name, account_number : receiver_account_number, account_name : receiver_account_name, account_pin : account_pin, bank_name : bank_name, narration: narration, recipient_email : recipient_email, swift_code : swift_code },
            success: function(data, request, settings){
              
              // alert(data);
              $('#loaderIcon3').hide();
              $("#reset").trigger('click');           
              $('#submit').prop('disabled',true);
              $('#confirm').prop('disabled',true);
              $('#cancel').prop('disabled',true);

              var obj = JSON.parse(data);

              // start of timer
                  let timerInterval
                  Swal.fire({
                    title: '<small></small>',
                    html: '<i style="font-family:Titillium Web; color:#25ae88">...processing request...</i><br><center><div id="rotator" style="height:100px;width:100px"></div></center>',
                    timer: 90000,
                    showConfirmButton: false,
                    allowOutsideClick: false,
                    allowEscapeKey: false,
                    allowEnterKey: false,
                    onBeforeOpen: () => {
                    // Swal.showLoading()
                      timerInterval = setInterval(() => {
                      // Swal.getContent().querySelector('i')
                      //   i.textContent = Swal.getTimerLeft()
                      }, 10)

                      function sayHi() {
                        $("#rotator").rotator({
                          starting: obj.start,
                          ending: obj.end,
                          percentage: true,
                          color: 'blue',
                          lineWidth: 10,
                          timer: 50,
                          radius: 35,
                          fontStyle: 'Calibri',
                          fontSize: '10pt',
                          fontColor: 'darkblue',
                          backgroundColor: 'lightgray',
                          callback: function () {
                            
                            setTimeout(function() {
                              Swal.fire({
                              title: obj.title,
                              imageUrl: obj.image,
                              imageHeight: 87,
                              html: obj.status,
                              icon: obj.icon,
                              showCancelButton: false,
                              confirmButtonColor: '#03a84e',
                              cancelButtonColor: '#d33',
                              confirmButtonText: obj.confirmButtonText,
                              allowOutsideClick: false,
                              allowEscapeKey: false,
                              allowEnterKey: false,
                            }).then((result) => {
                              if (result.value) {
                                // location.reload();
                                window.location = obj.redirect_url;
                              }
                            })
                            }, 1000);
                          }
                          });
                      }

                      sayHi();
                    },
                    onClose: () => {
                      clearInterval(timerInterval)
                    }
                  }).then((result) => {
                  if (
                    // Read more about handling dismissals below 
                    result.dismiss === Swal.DismissReason.timer
                  ) {
                    console.log('I was closed by the timer')
                  }
                  })
                  // end of timer
              
            },
            beforeSend: function(data, request, settings){

// start of timer

// end of timer
              $('#loaderIcon3').html('<img src="ajaxloader/ajax-loader3.gif"/>');


            },
  
            });
            }

          }
        
        });
    });
  </script>
</body>
</html>
<?php
 }
?>