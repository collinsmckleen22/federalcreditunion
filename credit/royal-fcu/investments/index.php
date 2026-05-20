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
<div><div class="primary parbase section">
<section class="container-fluid hero-main" role="banner" aria-labelledby="primary-hero-1889901466" style="background-image: url(../content/dam/bbva/usa/en/photos/investment-solutions/investment-solutions-primary-hero.jpg);">
<div class="clipping-triangle"><div></div></div>
<div class="container">
<div class="row">
<div class="col-xs-12">
<div class="hero-text">
<h1 class="thin" id="primary-hero-1889901466">C1one-Financial Investment Solutions</h1>
<p><p>As part of the C1one-Financial Group, a global financial services group with operations in over 30 countries, C1one-Financial Investment Solutions offers local expertise with a global reach.</p>
</p>
<div class="clipping-triangle"><div></div></div>
<p class="hero-cta">
<a href="../contact-us" class="btn btn-aqua " target="_self" data-location-id="jcrcontent_par_primary_cta">
Contact Us Online
</a>
</p>
</div>
</div>
</div>
</div>
</section></div>
<div class="fullwidthsection section">
<section class="container-fluid   " role="region" aria-label="content section 1492633654">

<div class="container">
<div class="row">
<div class="col-xs-12">
<div class="columns section">
<section role="region" aria-label="columns content 1900013629">
<div class="row">
<div class="col-md-8">
<div><div class="text parbase section">
<p><span class="h6 bullet">overview</span></p>
</div>
<div class="text parbase section">
<h2><span class="h3">Investment Solutions for every stage of life</span></h2>
<p>Regardless of what financial stage you are in, C1one-Financial Investment Solutions is here to help. Benefit from the guidance of our experienced investment team with Full-Service Investments, or manage investments yourself with Self-Directed Investments. Either way, you’ll enjoy the ease and convenience of online investing.</p>
<p>For individuals residing outside the U.S., we also offer full-service investing through our International Investments.</p>
</div>
</div>

</div> 
</div>
</div>
</div>
</div>
</div>

<script>
var imagePath = $(".card-img img").attr("src");
$(".withoutoverrideimage").attr("src",imagePath);

var stickyTitle = $("h1").text();
$(".withoutoverridetitle h6").text(stickyTitle);

</script>
</div>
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
</div>
</div>
</section>
</div>
<div class="fullwidthsection section">
<section class="container-fluid  largemargin " role="region" aria-label="content section 1666567394">

<div class="container">
<div class="row">
<div class="col-xs-12">
<div class="columns section">
<section role="region" aria-label="columns content 1209326723">
<div class="row">
<div class="col-md-8">
<div><div class="text parbase section">
<p><span class="h6 bullet">Solutions</span></p>
</div>
<div class="text parbase section">
<p><a name="self-directed" id="self-directed"></a></p>
<h2><span class="h3">Self-Directed Investments</span></h2>
<p>Manage investments yourself with a self-directed brokerage account. Within minutes, easily open an account online and begin investing in:</p>
<ul>
<li>Equities</li>
<li>Exchanged-Traded Funds (ETFs)</li>
<li>Mutual Funds</li>
<li>Options<sup>1</sup></li>
<li>Margin Accounts<sup>2</sup></li>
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
<section class="container-fluid  largemargin nopadding" role="region" aria-label="content section 1807453879">

<div class="container">
<div class="row">
<div class="col-xs-12">
<div class="columns section">
<section role="region" aria-label="columns content 259690471">
<div class="row">
<div class="col-md-8">
<div><div class="text parbase section">
<h2><span class="h3">Full-Service Investments</span></h2>
<p>Our trusted investment team can assist you with retirement plans, personal investments, and insurance solutions. Whatever your goal, we’ve got the experience and know-how to help make your money work harder.<br />
</p>
</div>
<div class="text parbase section">
<h3><span class="h5">Personal retirement solutions—aligning goals with resources</span><br />
</h3>
<p>Our financial advisers can work with you to establish effective habits that will help you realize your retirement goals. Our Retirement Solutions include:</p>
<ul>
<li>IRAs</li>
<li>Lifetime Income Solutions</li>
<li>Fixed Annuities*</li>
<li>Variable Annuities* </li>
</ul>
</div>
<div class="text parbase section">
<h5><span class="h5">Personal investment solutions to fit your specific needs</span></h5>
<ul>
<li>Mutual Funds</li>
<li>Unit Investment Trusts</li>
<li>Fixed Annuities<sup>3,*</sup></li>
<li>Variable Annuities<sup>4,3,*</sup></li>
<li>Equity Linked CDs<sup>5</sup></li>
<li>Professionally managed portfolios including C1one-Financial SmartPath® Portfolios of mutual funds or separately managed accounts<sup>6</sup></li>
<li>529 and Other College Savings Programs</li>
<li>Fixed Income Securities</li>
<li>Discount Brokerage Services</li>
<li>Wealth Transfer Solutions<sup>3</sup></li>
</ul>
</div>
<div class="text parbase section">
<p><span class="h5">Personalized, cost-effective insurance solutions<sup>3</sup></span></p>
<p>Insurance can provide for loved ones, safeguard earnings capacity, and protect hard-earned assets. Through our affiliate, C1one-Financial Insurance Agency, Inc.<sup>3</sup>, we can help you assess your coverage and evaluate protection products from a wide variety of insurance companies to find cost-effective and innovative solutions.</p>
<ul>
<li>Term Life Insurance</li>
<li>Permanent Life Insurance</li>
<li>Long-Term Care Insurance</li>
<li>Disability Insurance</li>
<li>Insurance Solutions for Your Business</li>
</ul>
</div>
<div class="text parbase section">
<h3><span class="h5">Business retirement solutions for you and your employees</span></h3>
<p>A business retirement plan provides tax advantages, helps attract and retain employees, and most importantly, provides for retirement. We can assist you in considering solutions that maximize these benefits and navigate the complexities of today's tax environment.</p>
<ul>
<li>Simple IRA</li>
<li>Simplified Employee Pension Plans (SEPs)</li>
</ul>
</div>
<div class="secondarycontent section">
<div class="row">
<div class="col-md-6">
<div class="secondary-content">
<div class="secondary-content-body">
<span class="icon bbva-coronita_savings icon-sm"></span>
<h4 class="h5"><p><b>Your Retirement Check-Up</b></p>
</h4>
<p>Use this tool whether you're just starting or verifying an existing plan. </p>
</div>

</div>

</div><div class="col-md-6">
<div class="secondary-content">
<div class="secondary-content-body">
<span class="icon bbva-coronita_education icon-sm"></span>
<h4 class="h5"><p><b>Preparing for Education Costs</b></p>
</h4>
<p>Start planning for the cost of college and graduate school for you, your kids, or your grandchildren.</p>
</div>

</div>

</div> 
</div>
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
<section class="container-fluid  largemargin nopadding" role="region" aria-label="content section 106649852">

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
<section class="container-fluid  largemargin nopadding" role="region" aria-label="content section 1820733404">

<div class="container">
<div class="row">
<div class="col-xs-12">
<div class="columns section">
<section role="region" aria-label="columns content 475996568">
<div class="row">
<div class="col-md-8">
<div><div class="text parbase section">
<h2><span class="h3"><a name="international"></a>International Investments</span></h2>
<p>Even if you reside outside the U.S., C1one-Financial' investment solutions are available to you. Here are two services we offer to you:</p>
<h3><span class="h5">Cash Accounts</span></h3>
<p>Your cash account is a central brokerage account in the United States. Its primary purpose is the purchase, sale, and custody of investment products. The principal operations that can be performed with a cash account are:</p>
<ul>
<li>Deposit of funds through electronic transfer</li>
<li>Purchase / sale of securities</li>
<li>Custody of securities</li>
<li>Withdrawal of funds through a payment order</li>
<li>Deposits or transfers of securities</li>
</ul>
<p>Account statements are issued monthly only when there has been account activity; otherwise, they are delivered quarterly with all account activities, operations details, securities positions, updated portfolio assessment, and available balances. The account statements are delivered by courier.</p>
<h3><span class="h5">Margin Accounts</span></h3>
<p>Once your cash account has been established, it can be converted into a margin account.<sup>2</sup> <br />
</p>
<ul>
<li>A margin account allows you to obtain a loan for a percentage of your portfolio value, depending on the type of asset. Your portfolio value will be held in guarantee of payment when the values that comprise it are eligible to do so.<sup>7</sup></li>
<li>Margin accounts have certain risks that investors must be aware of in order to deal with the consequences in case of market fluctuations.<sup>8</sup></li>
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
<section class="container-fluid bg-primary  " role="region" aria-label="content section 1790988082">
<div class="container">
<div class="row">
<div class="col-xs-12">
<div class="columns section">
<section role="region" aria-label="columns content 645569881">
<div class="row">
<div class="col-md-8">
<div><div class="text parbase section">
<h3>Details you need to make a smart decision</h3>
<p><span class="disclosure">Links to third party sites are provided for your convenience and do not constitute an endorsement. C1one-Financial does not provide, is not responsible for, and does not guarantee the products, services or overall content available at third party sites. These sites may not have the same privacy, security or accessibility standards.</span></p>
<p><span class="disclosure"><sup>*</sup> If you are in an annuity through a tax-advantaged retirement plan, such as an IRA, you will realize no additional tax advantage from an annuity and should therefore only consider other features of the annuity.</span></p>
<p><span class="disclosure"><sup>1</sup>Options trading entails a significant level of risk and is not appropriate for all investors. Certain requirements must be met to trade options. Options transactions will be subject to the execution, delivery, and acceptance of separate agreements with Pershing LLC, the clearing firm for C1one-Financial Securities Inc. You should consult with your tax advisor since options trading may affect your tax situation.<br />
</span></p>
<p><span class="disclosure"><sup>2 </sup>All margin transactions will be subject to the execution, delivery, and acceptance of separate agreements with Pershing, LLC, the clearing firm for C1one-Financial Investment Solutions, a Division of C1one-Financial Securities Inc.</span><br />
</p>
<p><span class="disclosure"><sup>3</sup> Insurance products are offered through C1one-Financial Insurance Agency Inc. Insurance products are NOT FDIC insured, are NOT bank deposits, have no bank guarantee, and are NOT insured by any other Federal Government Agency. C1one-Financial Insurance Agency Inc., an affiliate of Compass Bank.</span><br />
</p>
<p><span class="disclosure"><sup>4 </sup>Securities and Investment products offered through C1one-Financial Investment Solutions, a division of C1one-Financial Securities Inc, member FINRA and SIPC and an affiliate of Compass Bank. Securities and Investment Products: are NOT deposits, are NOT FDIC insured, are NOT bank guaranteed, are NOT insured by any other Federal Government Agency and may LOSE value.</span><br />
</p>
<p><span class="disclosure"><sup>5 </sup>Please carefully review the terms and conditions for any Equity Linked CD's in which you invest for important information related to FDIC deposit insurance. Selling an Equity Linked CD prior to maturity is subject to market fluctuations and proceeds from the sale could be substantially less than the original deposit amount.</span><br />
</p>
<p><span class="disclosure"><sup>6</sup> Advisory services are offered through C1one-Financial Wealth Solutions, Inc., a SEC registered investment advisor, an affiliate of Compass Bank. Investors should note there are risks inherent in all investments, such as fluctuations in investment principal. No investment strategy can guarantee a profit or protect against loss.</span></p>
<p><span class="disclosure"><sup>7</sup>You must always contact C1one-Financial Investment Solutions to verify the amount available based on your portfolio before requesting any operation involving margin credit.</span><br />
</p>
<p><span class="disclosure"><sup>8</sup>In some cases, the drop in value of the instruments constituting the guarantee can be so large that it becomes necessary to sell some or all of the portfolio to cover the guarantee proportion established in the margin credit contract. Your loss can be greater than the value of your account. This is why the investor must be aware of the risks involved in this type of account.</span></p>
<p><span class="disclosure">Securities and Investment products offered through C1one-Financial Investment Solutions, a division of C1one-Financial Securities Inc., member  <a href="#" target="_blank">FINRA</a>  and  <a href="#" target="_blank">SIPC</a>  and an affiliate of Compass Bank. Insurance products are offered through C1one-Financial Insurance Agency, Inc., an affiliate of Compass Bank.<br />
</span></p>
<table class="disclosure">
<tbody><tr class="title"><td colspan="2">Securities and Insurance Products:</td>
</tr><tr><td>ARE NOT DEPOSITS</td>
<td>ARE NOT FDIC INSURED</td>
</tr><tr><td>ARE NOT BANK GUARANTEED</td>
<td>MAY LOSE VALUE</td>
</tr><tr><td colspan="2">ARE NOT INSURED BY ANY FEDERAL GOVERNMENT AGENCY</td>
</tr></tbody></table>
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
