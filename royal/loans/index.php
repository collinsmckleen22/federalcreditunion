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
<section class="container-fluid image-header image-header-short " style="background-image: url(../content/dam/bbva/usa/en/photos/people/financial-advisor_280.jpg)" role="heading" data-300="background-position: 50% 30%" data-0="background-position: 50% 50%" aria-labelledby="image-header-1456338908">

<div class="image-header-overlay"></div>
<div class="container">
<div class="row">
<div class="col-xs-12">
<h1 id="image-header-1456338908" class="hero" data-300="opacity:0;" data-0="opacity:1; margin:0 auto">
Types of Loans
</h1>
</div>
</div>
</div>

</section>
</div>
<div class="fullwidthsection section">
<section class="container-fluid  largemargin nopadding" role="region" aria-label="content section 757061295">

<div class="container">
<div class="row">
<div class="col-xs-12">
<div class="text parbase section">
<h2 style="text-align: center;"><span class="sans-serif-light">A variety of loan options to fit your needs </span></h2>
</div>
</div>
</div>
</div>
</section>
</div>
<div class="fullwidthsection section">
<section class="container-fluid  largemargin nopadding" role="region" aria-label="content section 1524456913">

<div class="container">
<div class="row">
<div class="col-xs-12">
<div class="columns section">
<section role="region" aria-label="columns content 1663802955">
<div class="row">
<div class="col-md-8">
<div><div class="text parbase section">
<h2 class="h3">C1one-Financial Express Personal Loans</h2>
<p class="lead">Get the money you need, fast with a personal loan</p>
<p>Consolidate debt or finance major purchases with our Express Personal Loan. Our competitive low rates make borrowing affordable and easy. Apply for a personal loan online, with potential same-day funding upon approval.</p>
<p><b>Benefits Include:</b></p>
<ul>
<li>Competitive personal loan rates</li>
<li>No collateral requirements</li>
<li>Affordable borrowing</li>
<li>Rate discount with set up of recurring auto-debit loan payments</li>
<li>Simplified budgeting</li>
<li>Fast access to your funds</li>
</ul>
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
<div class="fullwidthsection section">
<section class="container-fluid   " role="region" aria-label="content section 2084337692">

<div class="container">
<div class="row">
<div class="col-xs-12">
<div class="horizontalrule section"><hr></div>
<div class="productblock section">
<div class="row">
<div class="col-xs-12">
<div class="media product-block">
<div class="media-body">
<h2 class="h3">Auto Loans</h2>
<p><span class="lead">Make buying your next car affordable and hassle-free</span></p>
<p>Buy new or used—you'll get the same competitive rate. Flexible terms and no prepayment penalties make paying off your car faster and easier than ever. Apply for a car loan today and enjoy the benefits of financing through C1one-Financial.</p>
<p><span class="strong">Benefits Include:</span></p>
<ul>
<li>Competitive fixed auto loan rates</li>
<li>Rate discount with set up of recurring auto-debit loan payments</li>
<li>No documentation fees</li>
<li>Same-day decisions on most applications</li>
<li>Free online insurance quotes</li>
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
<div class="fullwidthsection section">
<section class="container-fluid   " role="region" aria-label="content section 1398844189">

<div class="container">
<div class="row">
<div class="col-xs-12">
<div class="horizontalrule section"><hr></div>
<div class="htmleditor section">

<a name="home"></a>&nbsp;  </div>
<div class="productblock section">
<div class="row">
<div class="col-xs-12">
<div class="media product-block">
<div class="media-body">
<h2 class="h3">Home Equity Line of Credit</h2>
<p><span class="lead">Tap into your home’s equity when you need it</span></p>
<p>Utilize your home's equity to finance home improvements, major purchases, or unexpected expenses. With a Home Equity Line of Credit (HELOC), you can easily access available credit when you need it. Enjoy low monthly payments and competitive HELOC rates when you apply online.</p>
<p><span class="strong">Benefits Include:</span><br />
</p>
<ul>
<li>Lower rates than most other loan options</li>
<li>Rate discount with set up of recurring auto-debit loan payments</li>
<li>Flexible access to funds for almost any purpose</li>
<li>Flexible repayment options</li>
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
<div class="fullwidthsection section">
<section class="container-fluid   " role="region" aria-label="content section 880787029">

<div class="container">
<div class="row">
<div class="col-xs-12">
<div class="horizontalrule section"><hr></div>
<div class="productblock section">
<div class="row">
<div class="col-xs-12">
<div class="media product-block">
<div class="media-body">
<h2 class="h3">Home Equity Loans</h2>
<p><span class="lead">Make your home's equity work for you</span></p>
<p>Use your home’s equity for almost any purpose including home improvements, unexpected expenses, and major purchases. With a home equity loan, funds are disbursed as a lump sum, making it a great option when you need to borrow a specific amount. Apply online and get your low rate today.</p>
<p><b>Benefits Include:</b></p>
<ul>
<li>Lower rates than most other loan options<br />
</li>
<li>Funds disbursed as lump sum<br />
</li>
<li>Fixed home equity loan rates, with fixed monthly payments<br />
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
<div class="fullwidthsection section">
<section class="container-fluid   " role="region" aria-label="content section 193252303">

<div class="container">
<div class="row">
<div class="col-xs-12">
<div class="horizontalrule section"><hr></div>
<div class="productblock section">
<div class="row">
<div class="col-xs-12">
<div class="media product-block">
<div class="media-body">
<h2 class="h3">Mortgage Loans</h2>
<p><span class="lead">Buy, renovate, build, or refinance a home</span></p>
<p>Find a mortgage loan that fits your needs. No matter if you’re a first-time home buyer or an existing homeowner looking to refinance, we offer a variety of loan options for every situation. Apply for a mortgage loan today to make financing your home fast and easy.  </p>
<p><b>Benefits May Include:</b><br />
</p>
<ul>
<li>Refinancing for a lower rate</li>
<li>Converting equity into cash</li>
<li>Fixed and adjustable-rate options</li>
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
<div class="fullwidthsection section">
<section class="container-fluid bg-primary  " role="region" aria-label="content section 134032464">

<div class="container">
<div class="row">
<div class="col-xs-12">
<div class="columns section">
<section role="region" aria-label="columns content 1507525287">
<div class="row">
<div class="col-md-8">
<div><div class="text parbase section">
<h2><span class="h3">Details you need to make a smart decision</span></h2>
<p class="disclosure">All loans subject to program eligibility, underwriting and collateral requirements and approval, including credit approval.</p>
<p class="disclosure"><b>Debt Consolidation:</b> The relative benefits you receive from loan consolidation will vary depending on your individual circumstances. If your Home Equity Line has a longer term than the bills you are consolidating, you may not realize savings over the entire terms of your Home Equity Line. Home-secured credit may include expenses, including hazard and flood insurance, which are not required for comparison lines of credit.</p>
<p class="disclosure">C1one-Financial is a trade name of Compass Bank, a member of the C1one-Financial Group. Compass Bank, Member FDIC and an Equal Housing Lender. <span class="bbva-coronita_ehl"></span></p>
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
