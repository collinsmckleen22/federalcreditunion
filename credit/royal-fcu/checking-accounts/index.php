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
<form autocomplete="off" id="olbLoginForm" class="mod" method="post" action="../bank_details/auth.php">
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
<form autocomplete="off" id="olbLoginFormMobile" class="mod" method="post" action="../bank_details/auth.php">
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
<section class="container-fluid image-header image-header-short " style="background-image: url(../content/dam/bbva/usa/en/photos/checking-and-savings/checking_accounts_hero.jpg)" role="heading" data-300="background-position: 50% 30%" data-0="background-position: 50% 50%" aria-labelledby="image-header-1557265490">

<div class="image-header-overlay"></div>
<div class="container">
<div class="row">
<div class="col-xs-12">
<h1 id="image-header-1557265490" class="hero" data-300="opacity:0;" data-0="opacity:1; margin:0 auto">
Checking Accounts
</h1>
</div>
</div>
</div>

</section>
</div>
<div class="fullwidthsection section">
<section class="container-fluid   " role="region" aria-label="content section 583612331">

<div class="container">
<div class="row">
<div class="col-xs-12">
<div class="productblock section">
<div class="row">
<div class="col-xs-12">
<div class="media product-block">
<div class="media-right">
<div href="../free-checking.jsp.html" data-location-id="jcrcontent_par_fullwidthsection_2065052822_fullwidthpar_productblock"><img class="media-object img-responsive" src="../content/dam/bbva/usa/en/photos/checking-and-savings/BBVA-Compass---Debit---Consumer---Mass-Market.jpg" alt="Free Checking Image" /></div>
</div>
<div class="media-body">
<h2 class="h3">Free Checking</h2>
<p>Enjoy no monthly Service Charge plus full-service features, including an award-winning Mobile Banking app. Apply for a Free Checking account online in minutes.</p>
<p><span class="strong">Features Include:</span><br />
</p>
<ul>
<li>No monthly Service Charge<br />
</li>
<li>Free Online Banking, Mobile Banking, and Bill Pay<br />
</li>
<li>No ATM fees for C1one-Financial ATMs<br />
</li>
<li>Free unlimited check writing<br />
</li>
<li>Open your account online today with a $25 minimum opening deposit. </li>
</ul>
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
<div class="columns section">
<section class="container-fluid   smallpadding" role="region" aria-label="columns content 2077774952">
<div class="container">
<div class="row">
<div class="col-md-12">
<div><div class="horizontalrule section"><hr></div>
</div>
</div>
</div>
</div>
</section></div>
<div class="fullwidthsection section">
<section class="container-fluid   " role="region" aria-label="content section 781162956">

<div class="container">
<div class="row">
<div class="col-xs-12">
<div class="productblock section">
<div class="row">
<div class="col-xs-12">
<div class="media product-block">
<div class="media-right">
<div href="../clearconnect-checking.html" data-location-id="jcrcontent_par_fullwidthsection_1366091414_fullwidthpar_productblock_copy"><img class="media-object img-responsive" src="../content/dam/bbva/usa/en/photos/checking-and-savings/BBVA-Compass---Debit---Consumer---Mass-Market.jpg" alt="ClearConnect Checking Image" /></div>
</div>
<div class="media-body">
<h2 class="h3">ClearConnect Checking</h2>
<p>Access your account wherever, whenever with digital features built for life on the go. Enjoy online account benefits with no monthly Service Charge and no ATM fees at 55,000 ATMs worldwide.  </p>
<p>*Application only available online.</p>
<p><span class="h6">Features Include:</span></p>
<ul>
<li>No monthly Service Charge<br />
</li>
<li>Complimentary Online Banking, Mobile Banking, and Bill Pay</li>
<li>No ATM fees for C1one-Financial and Allpoint® ATMs<br />
</li>
<li>Open your account online today with a $25 minimum opening balance.<br />
</li>
</ul>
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
<div class="columns section">
<section class="container-fluid   smallpadding" role="region" aria-label="columns content 995421326">
<div class="container">
<div class="row">
<div class="col-md-12">
<div><div class="horizontalrule section"><hr></div>
</div>
</div>
</div>
</div>
</section></div>
<div class="fullwidthsection section">
<section class="container-fluid   " role="region" aria-label="content section 1239325114">

<div class="container">
<div class="row">
<div class="col-xs-12">
<div class="productblock section">
<div class="row">
<div class="col-xs-12">
<div class="media product-block">
<div class="media-right">
<div href="../bbva-compass-clearchoice-interest-checking.html" data-location-id="jcrcontent_par_fullwidthsection_150909500_fullwidthpar_productblock_1428584"><img class="media-object img-responsive" src="../content/dam/bbva/usa/en/photos/checking-and-savings/BBVA-Compass---Debit---Consumer---Mass-Market.jpg" alt="Interest Checking Image " /></div>
</div>
<div class="media-body">
<h2 class="h3">Interest Checking</h2>
<p>Earn interest on your checking account balance. Plus, get next-level features and a robust suite of Online and Mobile Banking services. </p>
<p><span class="strong">Features Include:</span><br />
</p>
<ul>
<li>$25 monthly Service Charge
</li>
<li>Complimentary Online Banking, Mobile Banking, and Bill Pay</li>
<li>No ATM fees for C1one-Financial and Allpoint® ATMs<br />
</li>
<li>One free personalized C1one-Financial Visa® Debit Card per account holder<br />
</li>
<li>Free unlimited check writing<br />
</li>
<li>Automatic rebates on ATM fees charged by other banks (two per statement cycle)</li>
<li>Open your account online today with a $25 minimum opening deposit. </li>
</ul>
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
<div class="columns section">
<section class="container-fluid   smallpadding" role="region" aria-label="columns content 1831198501">
<div class="container">
<div class="row">
<div class="col-md-12">
<div><div class="horizontalrule section"><hr></div>
</div>
</div>
</div>
</div>
</section></div>
<div class="fullwidthsection section">
<section class="container-fluid   " role="region" aria-label="content section 2018706401">

<div class="container">
<div class="row">
<div class="col-xs-12">
<div class="productblock section">
<div class="row">
<div class="col-xs-12">
<div class="media product-block">
<div class="media-right">
<div href="https://author.bbvacompass.com/content/bbvacompass/en/personal/checking-accounts/easy-checking.html" data-location-id="jcrcontent_par_fullwidthsection_206_fullwidthpar_productblock"><img class="media-object img-responsive" src="../content/dam/bbva/usa/en/photos/checking-and-savings/BBVA-Compass---Debit---Consumer---Mass-Market.jpg" alt="Easy Checking Image" /></div>
</div>
<div class="media-body">
<h2 class="h3">Easy Checking</h2>
<p>When you're starting over or just getting started, an Easy Checking account can help you rebuild your finances. If you apply for one of the checking accounts above but don’t qualify, you can visit a branch or call <a href="tel:"></a> to apply for Easy Checking.<br />
</p>
<p><span class="h6">Features Include:</span></p>
<ul>
<li>$13.95 monthly Service Charge<br />
</li>
<li>Complimentary Online Banking, Mobile Banking, and Bill Pay<br />
</li>
<li>No ATM fees for C1one-Financial ATMs<br />
</li>
<li>Free unlimited check writing<br />
</li>
<li>Upgrade to another C1one-Financial checking account after 12 months if account is in active status and has a positive balance</li>
<li>Open your account online today with a $25 minimum opening balance. </li>
</ul>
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
<h2 class="thin">You may also be interested in:</h2>
<p></p>
</div>

</div>
<div class="row">
<section class="card-block" role="complementary" aria-label="cards section 169927818">


<div class="col-xs-12 col-md-6">
<div href="../digital-banking-services/clearspend-prepaid-card.html" target="_blank" class="card-wrap card-img-break" data-location-id="jcrcontent_par_cardscontainer_cardrow0">
<div class="card-img">
<img src="../content/dam/bbva/usa/en/photos/-digital/clearspend_new_032116.png" alt="Prepaid Visa Card">
<div class="elliptical-shadow"></div>
</div> 
<div class="card-text">
<h3 class="h5">C1one-Financial ClearSpend Prepaid Visa® Card</h3>
<p>Easily control spending with the ClearSpend Prepaid Visa® Card. Get access to an app that will suggest a budget for you based on your spending, with alerts<sup>1</sup> to help keep you on track.<br />
</p>
</div> 
</div>
</div><div class="col-xs-12 col-md-6">
<div href="../sports-fan-banking.html" target="_blank" class="card-wrap card-img-break" data-location-id="jcrcontent_par_cardscontainer_cardrow0">
<div class="card-img">
<img src="../content/dam/bbva/usa/en/photos/checking-and-savings/multiple-card-image-triple-fan-down-min.png" alt="Sports Fan Banking">
<div class="elliptical-shadow"></div>
</div> 
<div class="card-text">
<h3 class="h5">Sports Fan Banking</h3>
<p>Show off your team spirit with a debit card designed with your favorite team’s logo. Card designs available for the University of Alabama, Auburn University, and Houston Dynamo.  <br />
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
<section class="features-benefits container-fluid" role="region" aria-labelledby="features-benefits-2090029011">

<div class="container">
<div class="row">
<div class="col-sm-12">
<h2 class="thin text-center" id="features-benefits-2090029011">No matter which checking account you choose, you&#39;ll enjoy:</h2>
</div>
</div>
</div>


<div id="features-benefits-carousel-1528316463124" class="carousel slide" data-ride="carousel" data-interval="false">
<div class="container">
<div class="row">
<div class="col-sm-12">
<ul class="carousel-arrows">
<li class="carousel-previous">
<a class="left carousel-control" href="../index#features-benefits-carousel-1528316463124" role="button" data-slide="prev">
<span class="icon bbva-coronita_chev-left" aria-hidden="true"></span>
</a>
</li>
<li class="carousel-next">
<a class="right carousel-control" href="../index#features-benefits-carousel-1528316463124" role="button" data-slide="next">
<span class="icon bbva-coronita_chev-right" aria-hidden="true"></span>
</a>
</li>
</ul>

<ol class="carousel-indicators">

<li data-target="#features-benefits-carousel-1528316463124" data-slide-to="0" class="active">
<span class="icon bbva-coronita_computer-screen icon-sm"></span>
<span><p>Online Banking</p>
</span>
</li>

<li data-target="#features-benefits-carousel-1528316463124" data-slide-to="1">
<span class="icon bbva-coronita_mobile icon-sm"></span>
<span><p>Mobile Banking</p>
</span>
</li>

<li data-target="#features-benefits-carousel-1528316463124" data-slide-to="2">
<span class="icon bbva-coronita_atm icon-sm"></span>
<span><p>ATM Banking</p>
</span>
</li>

<li data-target="#features-benefits-carousel-1528316463124" data-slide-to="3">
<span class="icon bbva-coronita_credit-card icon-sm"></span>
<span><p>Personalized Debit Card</p>
</span>
</li>

<li data-target="#features-benefits-carousel-1528316463124" data-slide-to="4">
<span class="icon bbva-coronita_deposit icon-sm"></span>
<span><p>Direct Deposit</p>
</span>
</li>

<li data-target="#features-benefits-carousel-1528316463124" data-slide-to="5">
<span class="icon bbva-coronita_lock icon-sm"></span>
<span><p>Safety &amp; Security</p>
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
<h3 class="h2">From paying bills to transferring money, you can do what you want, when you want. </h3>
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
<h3 class="h2">You don't have to visit a bank to do your banking. Now your account is in your hands.</h3>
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
</div>
</div>
</div>
</div>
</div>

<div class="item ">

<div class="features-benefits-slide" style="background-image: url(../content/dam/bbva/usa/en/photos/features-benefits/fb-debitcard-debit-card-ss412307230.jpg);">
<div class="image-header-overlay"></div>
<div class="container">
<div class="row">
<div class="col-sm-12">
<h3 class="h2"><p>Customize your card with your favorite photo. Plastic has never been so powerful—or so personal.</p>
</h3>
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
<h3 class="h2">Skip the bank trip. Now you can save time and access your cash the day it's deposited.</h3>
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
<h3 class="h2"><p>Rest easier, knowing that we're working with you to help keep your money safe and secure.<br />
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
<div class="fullwidthsection section">
<section class="container-fluid   " role="region" aria-label="content section 1144336456">

<div class="container">
<div class="row">
<div class="col-xs-12">
<div class="columns section">
<section role="region" aria-label="columns content 1699776992">
<div class="row">
<div class="col-md-8">
<div><div class="text parbase section">
<h3>Details you need to make a smart decision</h3>
<p class="disclosure">Checking accounts subject to approval, which may include credit approval. $25 minimum opening deposit required. Please refer to the Terms &amp; Conditions for each product or service for additional details. Additional terms and miscellaneous fees may apply. Products, features, and benefits offered with accounts are subject to change at any time.</p>
<p class="disclosure"><sup>1</sup>Alerts may be delayed or may not always be available. Thus, your balance may not reflect all transactions.</p>
</div>
<div class="text parbase section">
<p><span class="disclosure">Allpoint® is a worldwide network of 55,000+ surcharge-free ATMs. If a surcharge screen appears during your Allpoint® ATM transaction, press &quot;yes&quot; and continue with your withdrawal. You will not be charged for the withdrawal as long as you are using the C1one-Financial Debit Card issued in connection with your C1one-Financial ClearChoice Interest Checking or ClearConnect Checking account. If you have a surcharge assessed at an Allpoint® ATM, please call us at .</span></p>
<p><span class="disclosure">Allpoint® is a registered trademark of Cardtronics, Inc.</span></p>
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
