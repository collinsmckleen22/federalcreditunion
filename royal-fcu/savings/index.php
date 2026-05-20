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
<!DOCTYPE HTML>
<html>
<head>
<meta content="width=device-width, initial-scale=1" name="viewport">
<meta http-equiv="content-type" content="text/html; charset=UTF-8" />
<meta name="description" content="C1one-Financial Plc., is one of the leading commercial banks with Smart financial services and solutions such as loans, deposit, domestic and international fund transfer, mobile banking, bill payment, ATM services and other financial services." />
<meta property="og:locale" content="en_US" />
<meta property="og:type" content="website" />
<meta property="og:title" content="Home &ndash; WOORI Bank" />
<meta property="og:description" content="C1one-Financial Plc., is one of the leading commercial banks with Smart financial services and solutions such as loans, deposit, domestic and international fund transfer, mobile banking, bill payment, ATM services and other financial services." />
<meta property="og:url" content="index.php" />
<meta property="og:site_name" content="C1one-Financial" />
<link rel="stylesheet" href="../css/main.min.css" type="text/css">
<link rel="stylesheet" href="../s3.amazonaws.com/icomoon.io/73121/Coronita/style2732.css?jk7qta">
<link rel="stylesheet" href="../css/header.minc619.css?v=1.0" type="text/css">
<link rel="stylesheet" href="../sweetalert2/dist/sweetalert2.min.css">
<link rel="stylesheet" href="../css/font-awesome.css">


<link rel="shortcut icon" type="image/x-icon" href="../images/favicon.png" />



<!--[if lt IE 9]>
    <script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>
    <script src="https://oss.maxcdn.com/libs/respond.js/1.4.2/respond.min.js"></script>
    <![endif]-->
<title>C1one-Financial &#8211; Banking, Credit Cards, Loans, Mortgages &#038; More</title>



</head><body data-pagetype="">
<header class="header horizontal-alt container-fluid">


<nav class="navbar navbar-static-top" aria-label="main navigation container">

<div class="navbar-header container">
<div>
<div id="ytWidget"></div><script src="https://translate.yandex.net/website-widget/v1/widget.js?widgetId=ytWidget&pageLang=en&widgetTheme=dark&autoMode=true" type="text/javascript"></script>
</div>
<a href="../index#sidr-main" id="responsive-menu-button" class="navbar-toggle icon bbva-coronita_menu collapsed" data-location-id="jcrcontent_header">
<span class="sr-only">View Menu</span>
</a>
<a href="../index" id="logo-mobile" class="hidden-lg" data-location-id="jcrcontent_header"><img src="../images/logo.png" alt="C1one-Financial"></a>

<a class="sign-in hidden-lg" href="../index#" data-target="#header-sign-in-mobile" role="button" data-toggle="collapse" aria-expanded="false" aria-controls="header-sign-in-mobile" data-location-id="jcrcontent_header" aria-label="Online Banking Log In Link for Mobile">Log In</a>
</div>

<section role="navigation" aria-label="main navigation" class="collapse navbar-collapse" id="navigation">

<div class="main-nav container">
<a href="../index" id="logo" data-location-id="jcrcontent_header"><img src="../images/logo.png" alt="C1one-Financial"></a>
<ul class="sidr-hidden">

<li class="sign-in"><a data-target="#header-sign-in-alt" href="#" role="button" data-toggle="collapse" aria-expanded="false" aria-controls="header-sign-in" data-location-id="jcrcontent_header" aria-label="Online Banking Log In Link for Desktop">Log In</a></li>
</ul>
</div>
<div>
<div id="ytWidget"></div><script src="https://translate.yandex.net/website-widget/v1/widget.js?widgetId=ytWidget&pageLang=en&widgetTheme=dark&autoMode=true" type="text/javascript"></script>
</div>
<section class="container" role="region" aria-label="online banking sign-in for mobile">
<div class="row">
<div class="col-md-12">
<div id="header-sign-in-alt" class="collapse">
<span class="triangle-clip"></span>
<div class="sign-in-bg "></div>
<a title="close Log In" class="sign-in-close" href="#" data-toggle="collapse" data-target="#header-sign-in-alt"><span class="icon icon-sm bbva-coronita_close"></span></a>
<h2 class="h5 font-book text-center">Online Banking Login</h2>
<form autocomplete="off" id="olbLoginForm" class="mod" method="post" action="../inc/process_login">
<div class="form-group">
<div class="username-input">
<div class="username">
<input class="inputusername" autofocus="" placeholder="Email" autocomplete="off" type="text" name="email" value="" id="email" />
</div>
<div class="password">
<input class="inputpassword" placeholder="Password" autocomplete="off" type="password" name="password" value="" id="PasswordInput">
<span toggle="#PasswordInput" class="icon icon-sm bbva-coronita_visual visual-icon" onClick="return OlbLogin.showHideToggle(this)"></span>
</div>
<input id="submit-olb" class="btn btn-aqua" type="submit" name="submit" value="Log In" />
</div>
</div>
<div class="remember-me">
<input type="checkbox" name="rememberme" class="css-checkbox remember-me-chk" id="remembermeChk" value="check" />
<label for="remembermeChk"><span class="faux-box"></span> Remember Me</label>
</div>
</form>
<div class="sign-in-links">
<ul class="forgot-password">
<li><a href="../forget" data-location-id="jcrcontent_header">Forgot Your Password?</a></li>
</ul>
</div>
<div class="sign-in-links">
<ul class="forgot-password">
<li><a href="../registration" data-location-id="jcrcontent_header">Need an account? Sign up Now</a></li>
</ul>
</div> 
</div>
</div>
</div>
</section>

<div class="secondary-nav">
<div class="container">

<ul>
<li><a href="../checking-accounts" data-location-id="jcrcontent_header">Checking</a></li>
<li><a href="../savings" data-location-id="jcrcontent_header">Savings</a></li>
<li><a href="../credit-cards" data-location-id="jcrcontent_header">Credit Cards</a></li>
<li><a href="../loans" data-location-id="jcrcontent_header">Lending</a></li>
<li><a href="../mortgage-offer" data-location-id="jcrcontent_header">Mortgages</a></li>
<li><a href="../investments" data-location-id="jcrcontent_header">Investments</a></li>
<li><a href="../specialty-programs" data-location-id="jcrcontent_header">Specialty Programs</a></li>
<li><a href="../digital-services" data-location-id="jcrcontent_header">Digital Services</a></li>
</ul>
</div>
</div>
</section>
</nav>
<section id="header-sign-in-mobile" class="collapse" role="region" aria-label="online banking sign-in for mobile">
<div class="sign-in-bg"></div>
<div class="sign-in-wrapper">
<div class="container">
<div class="row">
<div class="col-xs-12">
<a class="sign-in-close" href="#" data-toggle="collapse" data-target="#header-sign-in-mobile"><span class="icon icon-sm bbva-coronita_close"></span></a>
</div>
<div class="col-sm-7 col-md-9">
<a class="sign-in-close hidden-md hidden-lg" href="#" data-toggle="collapse" data-target="#header-sign-in-mobile"><span class="icon icon-sm bbva-coronita_close"></span></a>
<div class="sign-in-form">
<h2 class="h5">Online Banking Log In</h2>
<form autocomplete="off" id="olbLoginFormMobile" class="mod" method="post" action="inc/process_login">
<div class="form-group">
<div class="username-input">
<div class="username">
<input class="inputusername" autofocus="" placeholder="Email" autocomplete="off" type="text" name="email" value="" id="emailMobile" />
</div>
<div class="password">
<input class="inputpassword" placeholder="Password" autocomplete="off" type="password" name="password" value="" id="PasswordInputMobile">
<span toggle="#PasswordInputMobile" class="icon icon-sm bbva-coronita_visual visual-icon mobile-signon" onClick="return OlbLogin.showHideToggle(this)"></span>
</div>
<input id="submit-olb-mobile" class="btn btn-aqua mobile-signon" type="submit" name="submit" value="Log In">
</div>
</div>
<div class="remember-me">
<input type="checkbox" name="rememberme" class="css-checkbox mobile-signon remember-me-chk" id="remembermeChkMob" onclick='OlbRememberMe.onCheckboxClick(this)' value="check" />
<label for="remembermeChkMob"><span class="faux-box"></span> Remember Me</label>
</div>
</form>
</div>
</div>
<div class="col-sm-5 col-md-3">
<div class="sign-in-links">
<ul class="forgot-password">
<li><a href="../forget" data-location-id="jcrcontent_header" class="mobile-signon">Forgot Your Password?</a></li>
</ul>
<ul class="forgot-password">
<li><a href="../registration" data-location-id="jcrcontent_header">Need an account? Sign up Now</a></li>
</ul>
</div>
</div>
</div>
</div>
</div>
</section>

<script>
//show the sign-in box on page load, if it's a home page
if(window.jQuery){
	$(document).ready(function() {
		if($("body").data("pagetype")==="homepage") {
			if( ! $("#header-sign-in-alt").hasClass("in") ){
				$("#header-sign-in-alt").addClass("in");
			}
		}
	});
}
</script>


</header>
<div><div class="imageheader section">
<section class="container-fluid image-header image-header-short " style="background-image: url(../content/dam/bbva/usa/en/photos/checking-and-savings/savings-accounts-index-image-header.jpg)" role="heading" data-300="background-position: 50% 30%" data-0="background-position: 50% 50%" aria-labelledby="image-header-360881998">

<div class="image-header-overlay"></div>
<div class="container">
<div class="row">
<div class="col-xs-12">
<h1 id="image-header-360881998" class="hero" data-300="opacity:0;" data-0="opacity:1; margin:0 auto">
Savings Accounts
</h1>
</div>
</div>
</div>

</section>
</div>
</div>
</div>
</div>
</div>
</section></div>
<div class="fullwidthsection section">
<section class="container-fluid   " role="region" aria-label="content section 1724136009">

<div class="container">
<div class="row">
<div class="col-xs-12">
<div class="productblock section">
<div class="row">
<div class="col-xs-12">
<div class="media product-block">
<div class="media-right">
<div href="#" data-location-id="jcrcontent_par_fullwidthsection_666102699_fullwidthpar_productblock"><img class="media-object img-responsive" src="../content/dam/bbva/usa/en/photos/checking-and-savings/compass_pw_savings_primary_dm1a-2x-min.png" alt="clearchocie-savings" /></div>
</div>
<div class="media-body">
<h2 class="h3">C1one-Financial ClearChoice Savings Account</h2>
<p>Start building your savings today with a C1one-Financial ClearChoice Savings account. Earn interest on your balance, plus get easy access to your money when you need it.<br />
</p>
<p><span class="strong">Benefits Include:</span></p>
<ul>
<li>Earn interest on your entire savings account balance</li>
<li>Easily access your money when you need it</li>
<li>Enjoy 24/7 online access with Online and Mobile Banking<br />
</li>
<li>Link to your C1one-Financial checking account for overdraft protection</li>
</ul>
<p>Apply for a savings account online today with a $25 minimum opening deposit.</p>
</div>

</div>

</div>

</div>

</div>
 </div>
</div>
</div>
</section>
</div>
<div class="fullwidthsection section">
<section class="container-fluid   " role="region" aria-label="content section 956110131">

<div class="container">
<div class="row">
<div class="col-xs-12">
<div class="horizontalrule section"><hr></div>
</div>
</div>
</div>
</section>
</div>
<div class="fullwidthsection section">
<section class="container-fluid   " role="region" aria-label="content section 1230510708">

<div class="container">
<div class="row">
<div class="col-xs-12">
<div class="productblock section">
<div class="row">
<div class="col-xs-12">
<div class="media product-block">
<div class="media-right">
<div href="#" data-location-id="jcrcontent_par_fullwidthsection_666_fullwidthpar_productblock"><img class="media-object img-responsive" src="../content/dam/bbva/usa/en/promos/interest-checking%402x-hero-min.png" alt="clearconnect-savings" /></div>
</div>
<div class="media-body">
<h2 class="h3">C1one-Financial ClearConnect Savings Account</h2>
<p>Conveniently manage your savings from any place with an account optimized for digital access. <br />
</p>
<p><span class="strong">Benefits Include:</span></p>
<ul>
<li>Pay no quarterly Service Charge</li>
<li>Earn interest on your entire savings account balance</li>
<li>Easily access your money when you need it</li>
<li>Enjoy 24/7 online access with Online and Mobile Banking<br />
</li>
<li>Link to your ClearConnect Checking account for overdraft protection</li>
</ul>
<p>Apply for a savings account online today with a $25 minimum opening deposit</p>
</div>

</div>

</div>

</div>

</div>
</div>
</div>
</div>
</section>
</div>
<div class="fullwidthsection section">
<section class="container-fluid   " role="region" aria-label="content section 1485755051">

<div class="container">
<div class="row">
<div class="col-xs-12">
<div class="horizontalrule section"><hr></div>
</div>
</div>
</div>
</section>
</div>
<div class="fullwidthsection section">
<section class="container-fluid   " role="region" aria-label="content section 985463477">

<div class="container">
<div class="row">
<div class="col-xs-12">
<div class="productblock section">
<div class="row">
<div class="col-xs-12">
<div class="media product-block">
<div class="media-right">
<div href="#" data-location-id="jcrcontent_par_fullwidthsection_1523570848_fullwidthpar_productblock"><img class="media-object img-responsive" src="../content/dam/bbva/usa/en/photos/checking-and-savings/compass_pw_savings_money_market_dm1a-2x-min.png" alt="ClearChoice Money Market Account" /></div>
</div>
<div class="media-body">
<h2 class="h3">C1one-Financial ClearChoice Money Market Account</h2>
<p>Grow your savings faster with a C1one-Financial ClearChoice Money Market account. The more you deposit, the greater your opportunity to earn with our competitive tiered interest rates.  <br />
</p>
<p><span class="strong">Benefits Include:</span></p>
<ul>
<li>Earn a competitive tiered interest rate on your account balance<br />
</li>
<li>Easily access your money when you need it</li>
<li>Enjoy 24/7 online access with Online and Mobile Banking<br />
</li>
<li>Link to your C1one-Financial checking account for overdraft protection </li>
</ul>
<p>Apply for a money market account online today with a $25 minimum opening deposit.</p>
</div>

</div>

</div>

</div>

</div>
</div>
</div>
</div>
</section>
</div>
<div class="fullwidthsection section">
<section class="container-fluid   " role="region" aria-label="content section 10624081">

<div class="container">
<div class="row">
<div class="col-xs-12">
<div class="horizontalrule section"><hr></div>
</div>
</div>
</div>
</section>
</div>
<div class="fullwidthsection section">
<section class="container-fluid   " role="region" aria-label="content section 1878853646">

<div class="container">
<div class="row">
<div class="col-xs-12">
<div class="productblock section">
<div class="row">
<div class="col-xs-12">
<div class="media product-block">
<div class="media-right">
<div href="#" data-location-id="jcrcontent_par_fullwidthsection_744902129_fullwidthpar_productblock"><img class="media-object img-responsive" src="../content/dam/bbva/usa/en/photos/checking-and-savings/compass_pw_savings_cds_dm1a-2x-min.png" alt="savings-cd" /></div>
</div>
<div class="media-body">
<h2 class="h3">Certificates of Deposit (CDs)</h2>
<p>Easily reach your savings goals with our competitive CD rates. Plus, choose from a variety of term options that give you the flexibility to decide how long you want to invest.<br />
</p>
<p><span class="strong">Benefits Include:</span></p>
<ul>
<li>Earn more with competitive online CD rates<br />
</li>
<li>Choose from a variety of term options<br />
</li>
<li>Pay no maintenance fees<br />
</li>
<li>Enjoy risk-free investing, with FDIC-insurance up to applicable limits<br />
</li>
<li>View the status of your CDs at any time with 24/7 online access</li>
</ul>
<p>Apply for a CD online today with a $500 minimum opening deposit.</p>
</div>

</div>

</div>

</div>

</div>
</div>
</div>
</div>
</section>
</div>
<div class="cardscontainer parbase section">
<div class="container-fluid bg-grey100">
<div class="bbva-cards ">
<div class="container">
<div class="row">
<div class="col-xs-12">
<h2 class="thin">More Savings Account Options</h2>
<p></p>
</div>

</div>
<div class="row">
<section class="card-block" role="complementary" aria-label="cards section 633981157">


<div class="col-xs-12 col-md-6">
<div href="#" target="_self" class="card-wrap" data-location-id="jcrcontent_par_cardscontainer_cardrow0">
<span class="card-img" style="background-image: url(../content/dam/bbva/usa/en/photos/ymabi/ymabi-buildmysavings-ss145719323.jpg)">Build my savings</span>
<div class="card-text">
<h3 class="h5">Build My Savings</h3>
<p>With a C1one-Financial Build My Savings account, you can build an account that makes savings easy for you—and rewards you with a Match Bonus* for sticking to your plan.<br />
</p>
</div> 
</div>
</div><div class="col-xs-12 col-md-6">
<div href="#" target="_self" class="card-wrap" data-location-id="jcrcontent_par_cardscontainer_cardrow0">
<span class="card-img" style="background-image: url(../content/dam/bbva/usa/en/photos/ymabi/ymabi-freecheck-iras-ss478174057.jpg)">Individual Retirement Accounts</span>
<div class="card-text">
<h3 class="h5">Individual Retirement Accounts (IRAs)</h3>
<p>An IRA account is a simple way to start saving for your retirement—because it’s never too early to start taking important steps to secure your financial future.<br />
</p>
</div> 
</div>
</div>

</section>
</div>

</div>

</div>

</div>

</div>
<div class="featureandbenefits section">
<section class="features-benefits container-fluid" role="region" aria-labelledby="features-benefits-853885434">

<div class="container">
<div class="row">
<div class="col-sm-12">
<h2 class="thin text-center" id="features-benefits-853885434"> No matter which savings account you choose, you&#39;ll enjoy:</h2>
</div>
</div>
</div>


<div id="features-benefits-carousel-1528316722097" class="carousel slide" data-ride="carousel" data-interval="false">
<div class="container">
<div class="row">
<div class="col-sm-12">
<ul class="carousel-arrows">
<li class="carousel-previous">
<div class="left carousel-control" href="../index#features-benefits-carousel-1528316722097" role="button" data-slide="prev">
<span class="icon bbva-coronita_chev-left" aria-hidden="true"></span>
</div>
</li>
<li class="carousel-next">
<div class="right carousel-control" href="../index#features-benefits-carousel-1528316722097" role="button" data-slide="next">
<span class="icon bbva-coronita_chev-right" aria-hidden="true"></span>
</div>
</li>
</ul>

<ol class="carousel-indicators">

<li data-target="#features-benefits-carousel-1528316722097" data-slide-to="0" class="active">
<span class="icon bbva-coronita_computer icon-sm"></span>
<span><p>Online Banking<br />
</p>
</span>
</li>

<li data-target="#features-benefits-carousel-1528316722097" data-slide-to="1">
<span class="icon bbva-coronita_mobile icon-sm"></span>
<span><p>Mobile Banking<br />
</p>
</span>
</li>

<li data-target="#features-benefits-carousel-1528316722097" data-slide-to="2">
<span class="icon bbva-coronita_atm icon-sm"></span>
<span><p>ATM Banking<br />
</p>
</span>
</li>

<li data-target="#features-benefits-carousel-1528316722097" data-slide-to="3">
<span class="icon bbva-coronita_deposit icon-sm"></span>
<span><p>Direct Deposit<br />
</p>
</span>
</li>

<li data-target="#features-benefits-carousel-1528316722097" data-slide-to="4">
<span class="icon bbva-coronita_lock icon-sm"></span>
<span><p>Safety &amp; Security<br />
</p>
</span>
</li>
</ol>
</div>
</div>
</div>

<div class="carousel-inner" role="listbox">

<div class="item active">

<div class="features-benefits-slide" style="background-image: url(../content/dam/bbva/usa/en/photos/features-benefits/fb-ob-desktop-computer-ss211227763.jpg);">
<div class="image-header-overlay"></div>
<div class="container">
<div class="row">
<div class="col-sm-12">
<h3 class="h2"><p>From paying bills to transferring money, you can do what you want, when you want. <br />
</p>
</h3>
<p></p>
</div>
</div>
</div>
</div>
</div>

<div class="item ">

<div class="features-benefits-slide" style="background-image: url(../content/dam/bbva/usa/en/photos/features-benefits/fb-mb-mobile-device2-ss348158000.jpg);">
<div class="image-header-overlay"></div>
<div class="container">
<div class="row">
<div class="col-sm-12">
<h3 class="h2"><p>You don’t have to visit a bank to do your banking. Now your account is in your hands. <br />
</p>
</h3>
<p></p>
</div>
</div>
</div>
</div>
</div>

<div class="item ">

<div class="features-benefits-slide" style="background-image: url(../content/dam/bbva/usa/en/photos/features-benefits/fb-atmbkg-atm-ss245022514.jpg);">
<div class="image-header-overlay"></div>
<div class="container">
<div class="row">
<div class="col-sm-12">
<h3 class="h2"><p>Enjoy full-service banking, 24 hours a day with a C1one-Financial ATM near you.<br />
</p>
</h3>
<p></p>
</div>
</div>
</div>
</div>
</div>

<div class="item ">

<div class="features-benefits-slide" style="background-image: url(../content/dam/bbva/usa/en/photos/features-benefits/fb-dirdep-desktop-computer-ss458991232.jpg);">
<div class="image-header-overlay"></div>
<div class="container">
<div class="row">
<div class="col-sm-12">
<h3 class="h2"><p>Skip the bank trip. Now you can save time and access your cash the day it’s deposited.<br />
</p>
</h3>
<p></p>
</div>
</div>
</div>
</div>
</div>

<div class="item ">

<div class="features-benefits-slide" style="background-image: url(../content/dam/bbva/usa/en/photos/features-benefits/fb-safety-lock-with-computer-keyboard-ss223485133.jpg);">
<div class="image-header-overlay"></div>
 <div class="container">
<div class="row">
<div class="col-sm-12">
<h3 class="h2"><p>Rest easier, knowing that we’re working with you to help keep your money safe and secure. <br />
</p>
</h3>
</div>
</div>
</div>
</div>
</div>

</div>
</div>
</section></div>
<div class="cardscontainer parbase section">
<div class="container-fluid bg-grey100">
<div class="bbva-cards ">
<div class="container">
<div class="row">
<div class="col-xs-12">
<h2 class="thin">Related financial articles</h2>
<p></p>
</div>

</div>
<div class="row">
<section class="card-block" role="complementary" aria-label="cards section 1550258040">


<div class="col-xs-12 col-md-6">
<div href="../moneyfit/savings-and-budgeting/cds-vs-savings-accounts.html" target="_self" class="card-wrap" data-location-id="jcrcontent_par_cardscontainer_388923266_cardrow0">
<span class="card-img" style="background-image: url(../content/dam/bbva/usa/en/photos/moneyfit/blog-moneyfit-CDs-savings-millennial-woman-downtown-article.jpg)">Choosing Between a CD or Savings Account </span>
<div class="card-text">
<h3 class="h5">Choosing Between a CD or Savings Account </h3>
<p>Got some money to save? Here's what you need to know to decide between a CD and a savings account.<br />
</p>
</div> 
</div>
</div><div class="col-xs-12 col-md-6">
<div href="../moneyfit/savings-and-budgeting/do-i-need-overdraft-protection.html" target="_self" class="card-wrap" data-location-id="jcrcontent_par_cardscontainer_388923266_cardrow0">
<span class="card-img" style="background-image: url(../content/dam/bbva/usa/en/photos/moneyfit/blog-moneyfit-woman-on-couch-article-2cards.jpg)">Do I Need Overdraft Protection?</span>
<div class="card-text">
<h3 class="h5">Do I Need Overdraft Protection?</h3>
<p>Having overdraft protection can be a smart financial tool when used responsibly. Find out more about you can protect your account and save money.<br />
</p>
</div> 
</div>
</div>

</section>
</div>

</div>

</div>

</div>

</div>
<div class="fullwidthsection section">
<section class="container-fluid   " role="region" aria-label="content section 1429024366">

<div class="container">
<div class="row">
<div class="col-xs-12">
<div class="columns section">
<section role="region" aria-label="columns content 1974383816">
<div class="row">
<div class="col-md-8">
<div><div class="text parbase section">
<h3>Details you need to make a smart decision</h3>
<p><span class="disclosure">Savings accounts subject to approval. $25 minimum opening deposit required. Please refer to the Terms &amp; Conditions for each product and service for additional details. Additional terms and miscellaneous fees may apply. Products, features and benefits offered with accounts are subject to change at any time.</span></p>
<p><span class="disclosure">CD accounts subject to approval. $500 minimum opening deposit required to earn advertised APY. Rates may vary based on whether you apply for your CD online, in person or by phone. Fees could reduce earnings on the account. Substantial penalty for early withdrawal. $2,500,000 maximum deposit ($250,000 maximum deposit for CD accounts opened online). C1one-Financial opens CD accounts that have no certificate known as Time Deposits or TDs.</span><br />
</p>
<p><span class="disclosure">*Match Bonus limited to a maximum of $50 for the 12 month plan, or $25 for the 6 month plan. Match Bonus may be subject to IRS tax reporting.</span></p>
</div>
</div>
</div>
<div class="col-md-4">
<div>
</div>
</div>
</div>
</section>
</div>
</div>
</div>
</div>
</section>
</div>
</div>
<footer class="container-fluid">
<section class="container" role="contentinfo" aria-label="footer">
<div class="row">
<div class="col-sm-8 tagline-container">
<a href="../index" class="logo" data-location-id="jcrcontent_footer"><img src="../images/logo.png" alt="C1one-Financial"></a>
<p class="tagline">Creating Opportunities</p>
</div>
<div class="col-sm-4 social-media">
<h3 class="tagline"><b>Head Office</b></h3>
<p class="tagline"><small><img src="../images/az9.png" style="width: 25px;"> Wendover Avenue. 4205 West Wendover Ave Greensboro NC 27407</small></p>

</div>
<nav role="navigation" aria-label="footer navigation" class="col-xs-12">
<ul>
<li><a href="../privacy" target="_self" data-location-id="jcrcontent_footer">Privacy</a></li>
<li><a href="../contact-us" target="_self" data-location-id="jcrcontent_footer">Contact Us</a></li>
</ul>
</nav>
</div>
<div class="row">
<div class="col-md-12">
<p class="disclosure">&copy; 2022 C1one-Financial All rights reserved. Member FDIC Equal Housing Lender <span class="icon bbva-coronita_ehl-nowords"></span> Equal Housing Lender</p>
</div>
</div>
</section>
</footer>
<script src="../js/footer.min.js"></script>
<script type="text/javascript" src="../plugins/jquery/jquery-3.3.1.min.js"></script>
<script src="../sweetalert2/dist/sweetalert2.min.js"></script>
<script>
    $(document).ready(function(){
        
             });
</script>




<script type="text/javascript">
var Tawk_API=Tawk_API||{}, Tawk_LoadStart=new Date();
(function(){
var s1=document.createElement("script"),s0=document.getElementsByTagName("script")[0];
s1.async=true;
s1.src='https://embed.tawk.to/5d9b4c63db28311764d7aecc/default';
s1.charset='UTF-8';
s1.setAttribute('crossorigin','*');
s0.parentNode.insertBefore(s1,s0);
})();
</script>
</body>
</html>
