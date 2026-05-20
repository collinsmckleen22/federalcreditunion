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
<section class="container-fluid image-header image-header-short " style="background-image: url(../content/dam/bbva/usa/en/photos/-digital/digital-banking-services.jpg)" role="heading" data-300="background-position: 50% 30%" data-0="background-position: 50% 50%" aria-labelledby="image-header-1686381823">

<div class="image-header-overlay"></div>
<div class="container">
<div class="row">
<div class="col-xs-12">
<h1 id="image-header-1686381823" class="hero" data-300="opacity:0;" data-0="opacity:1; margin:0 auto">
Digital Banking Services
</h1>
</div>
</div>
</div>

</section>
</div>
<div class="fullwidthsection section">
<section class="container-fluid   nopadding" role="region" aria-label="content section 1825082184">

<div class="container">
<div class="row">
<div class="col-xs-12">
<div class="columns section">
<section role="region" aria-label="columns content 1943414652">
<div class="row">
<div class="col-md-2">
<div>
</div>
</div>
<div class="col-md-8">
<div><div class="text parbase section">
<h2 class="h3 thin text-center mediummargin">Banking on the go... any time, anywhere with our Digital Banking Services</h2>
</div>
</div>
</div>
<div class="col-md-2">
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
<section class="container-fluid  largemargin nopadding" role="region" aria-label="content section 112950620">

<div class="container">
<div class="row">
<div class="col-xs-12">
<div class="productblock section">
<div class="row">
<div class="col-xs-12">
<div class="media product-block">
<div class="media-body">
<h2 class="h3">Mobile Banking</h2>
<p>We know life is hectic. That's why we designed our award-winning Mobile Banking App to handle what you need wherever you are. From depositing checks and paying bills to transferring money and viewing account balances, Mobile Banking is one of the fastest, easiest and most convenient ways to manage your accounts. In fact, it's been named a Mobile Banking Leader in functionality by Javelin for three years running.<br />
</p>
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
<section class="container-fluid   nopadding" role="region" aria-label="columns content 167476474">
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
<section class="container-fluid  largemargin nopadding" role="region" aria-label="content section 1091335754">

<div class="container">
<div class="row">
<div class="col-xs-12">
<div class="productblock section">
<div class="row">
<div class="col-xs-12">
<div class="media product-block">
<div class="media-body">
<h2 class="h3">C1one-Financial Wallet</h2>
<h3><span class="lead">Safe + Secure + Smart</span></h3>
<p>C1one-Financial Wallet provides convenient control of your C1one-Financial debit and credit cards. You can activate your new card, change your PIN, set up account alerts, redeem rewards in real time, and even temporarily or permanently block use of your card.</p>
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
<section class="container-fluid   nopadding" role="region" aria-label="content section 2081412495">

<div class="container">
<div class="row">
<div class="col-xs-12">
<div class="columns section">
<section class=" nopadding" role="region" aria-label="columns content 1958365111">
<div class="row">
<div class="col-md-12">
<div><div class="horizontalrule section"><hr></div>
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
<section class="container-fluid  largemargin nopadding" role="region" aria-label="content section 857799481">

<div class="container">
<div class="row">
<div class="col-xs-12">
<div class="productblock section">
<div class="row">
<div class="col-xs-12">
<div class="media product-block">
<div class="media-body">
<h2 class="h3">Apps to make faster payments</h2>
<p>C1one-Financial Visa® Cards are eligible for enrollment in Apple Pay, Google Pay, and Samsung Pay, which allows you to pay retailers directly from your mobile device.</p>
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
<section class="container-fluid   nopadding" role="region" aria-label="columns content 989941333">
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
<section class="container-fluid  largemargin nopadding" role="region" aria-label="content section 722052696">

<div class="container">
<div class="row">
<div class="col-xs-12">
<div class="productblock section">
<div class="row">
<div class="col-xs-12">
<div class="media product-block">
<div class="media-body">
<h2 class="h3">Online Banking</h2>
<p><span class="lead">The tools to bank your way</span></p>
<p>Online Banking from C1one-Financial allows you to manage your money when you want, where you want — all you need is an Internet connection. Whether you are paying bills, checking statements, or transferring funds, you can fully manage your accounts with the peace of mind that your money and your personal information will remain safe and secure.</p>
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
<section class="container-fluid   nopadding" role="region" aria-label="columns content 135130387">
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
<section class="container-fluid  largemargin nopadding" role="region" aria-label="content section 1476426019">

<div class="container">
<div class="row">
<div class="col-xs-12">
<div class="productblock section">
<div class="row">
<div class="col-xs-12">
<div class="media product-block">
<div class="media-body">
<h2 class="h3">ATM Banking</h2>
<p><span class="lead">Full-service banking, 24 hours a day</span></p>
<p>If you thought ATMs were just for withdrawing cash, you haven't been to a C1one-Financial ATM lately. Our ATMs give you 24/7 access to your account, 365 days a year, allowing you to make cash or check deposits, transfer money, withdraw cash, view account balances, and even print a mini-statement. Our ATMs are also fluent in both English and Spanish and can speak to our blind or visually impaired customers.</p>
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
<section class="container-fluid   nopadding" role="region" aria-label="columns content 168176745">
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
<section class="container-fluid  largemargin nopadding" role="region" aria-label="content section 190898613">

<div class="container">
<div class="row">
<div class="col-xs-12">
<div class="productblock section">
<div class="row">
<div class="col-xs-12">
<div class="media product-block">
<div class="media-body">
<h2 class="h3">Remote Banking</h2>
<p><span class="lead">Access to your own team of personal bankers</span></p>
<p>When you open a C1one-Financial checking account online, you'll be assigned a team of dedicated concierge bankers at no extra cost. They're experienced financial advisers who you can contact via text, email, chat, or phone. You will be able to take care of almost anything remotely instead of heading to a branch location — saving you valuable time and money. Discover a new level of personal service.</p>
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
<section class="container-fluid   " role="region" aria-label="content section 1284173104">

<div class="container">
<div class="row">
<div class="col-xs-12">
<div class="columns section">
<section role="region" aria-label="columns content 51587998">
<div class="row">
<div class="col-md-8">
<div><div class="text parbase section">
<p><span class="h3">Details you need to make a smart decision</span></p>
<p><span class="disclosure">Apple, the Apple logo, and iPhone are trademarks of Apple Inc., registered in the U.S. and other countries. Apple Pay and Touch ID are trademarks of Apple Inc.</span></p>
<p><span class="disclosure">Google, the Google logo are trademarks of Google Inc., registered in the U.S. and other countries. Google Pay is a trademark of Google Inc.</span></p>
<p><span class="disclosure">Samsung, the Samsung logo are trademarks of Samsung Inc., registered in the U.S. and other countries. Samsung Pay is a trademark of Samsung Inc.</span></p>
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
