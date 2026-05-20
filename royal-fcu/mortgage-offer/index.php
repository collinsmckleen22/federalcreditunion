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
<section class="container-fluid image-header image-header-short " style="background-image: url(../content/dam/bbva/usa/en/photos/mortgage/mortgage-header.jpg)" role="heading" data-300="background-position: 50% 30%" data-0="background-position: 50% 50%" aria-labelledby="image-header-121066798">

<div class="image-header-overlay"></div>
<div class="container">
<div class="row">
<div class="col-xs-12">
<h1 id="image-header-121066798" class="hero" data-300="opacity:0;" data-0="opacity:1; margin:0 auto">
Mortgages
</h1>
</div>
</div>
</div>

</section>
</div>
<div class="fullwidthsection section">
<section class="container-fluid  nomargin nopadding" role="region" aria-label="content section 36225401">

<div class="container">
<div class="row">
<div class="col-xs-12">
<div class="columns section">
<section role="region" aria-label="columns content 454212608">
<div class="row">
<div class="col-md-3">
<div><div class="htmleditor section">

<div class="mediummargin"><span class="icon-md bbva-coronita_mortgage grey400 smallmargin"><br>
</span><h4><span class="h4 thin">Mortgage Options</span></h4>
<p>C1one-Financial offers different types of home loans to meet a wide variety of needs.</p>
</div>
 </div>
</div>
</div>
<div class="col-md-3">
<div><div class="htmleditor section">

<div class="mediummargin"><span class="icon-md bbva-coronita_info grey400 smallmargin"><br>
</span><h4><span class="h4 thin">Mortgage 101</span></h4>
<p>There are many factors to consider when deciding which mortgage will work for you.</p>
</div>
 </div>
</div>
</div>
<div class="col-md-3">
<div><div class="htmleditor section">

<div class="mediummargin"><span class="icon-md bbva-coronita_bank grey400 smallmargin"><br>
</span><h4><span class="h4 thin">Mortgage Calculators</span></h4>
<p>Estimate payments throughout the home buying and mortgage payment process.</p>
</div>
 </div>
</div>
</div>
<div class="col-md-3">
<div><div class="htmleditor section">

<div class="mediummargin"><span class="icon-md bbva-coronita_mortgage grey400 smallmargin"><br>
</span><h4><span class="h4 thin">Mortgage Servicing</span></h4>
<p>Resolve potential problems and get your questions answered on existing mortgage loans.</p>
</div>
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
<section class="container-fluid bg-primary  " role="region" aria-label="content section 858024550">

<div class="container">
<div class="row">
<div class="col-xs-12">
<div class="columns section">
<section role="region" aria-label="columns content 354794416">
<div class="row">
<div class="col-md-8">
<div><div class="text parbase section">
<h2><span class="h3"><a id="rates"></a>Current Rates</span></h2>
</div>
<div class="text parbase section">
<p>Rates and APR as of 6/6/2018 at 9:53 AM CST and is subject to change without notice.</p>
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
<div class="columns section">
<section role="region" aria-label="columns content 1618624493">
<div class="row">
<div class="col-md-12">
<div><div class="columns section">
<section role="region" aria-label="columns content 497510781">
<div class="row">
<div class="col-md-8">
<div><div class="text parbase section">
<p class="hidden-md"> </p>
<h3><span class="h5">Conventional Rates</span></h3>
<p class="nomargin">In most counties, these loans are less than or equal to $453,100.</p>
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
<div class="columns section">
<section role="region" aria-label="columns content 381571281">
<div class="row">
<div class="col-md-10">
<div><div class="table section">
<style>
  .customerRegionTableHeadline{
      display : none;
  }
</style>
<div class="row">
<div class="col-xs-12">
<table>
<thead>
<tr>
<th>Product</th>
<th>Interest Rates</th>
<th>Discount Points</th>
<th>APR</th>
</tr>
</thead>
<tbody>
<tr>
<td>
<p>30 Year Fixed Rate</p>
</td>
<td>
<p>4.625%</p>
</td>
<td>
<p>0.875%</p>
</td>
<td>
<p>4.840%</p>
</td>
</tr>
<tr>
<td>
<p>20 Year Fixed Rate</p>
</td>
<td>
<p>4.375%</p>
</td>
<td>
<p>1.125%</p>
</td>
<td>
<p>4.698%</p>
</td>
</tr>
<tr>
<td>
<p>15 Year Fixed Rate</p>
</td>
 <td>
<p>3.875%</p>
</td>
<td>
<p>1.250%</p>
</td>
<td>
<p>4.301%</p>
</td>
</tr>
<tr>
<td>
<p>10 Year Fixed Rate</p>
</td>
<td>
<p>3.875%</p>
</td>
<td>
<p>1.000%</p>
</td>
<td>
<p>4.435%</p>
</td>
</tr>
</tbody>
</table>
</div>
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
</div>
</div>
</div>
</section>
</div>
<div class="fullwidthsection section">
<section class="container-fluid bg-primary largemargin nopadding" role="region" aria-label="content section 1530483880">

<div class="container">
<div class="row">
<div class="col-xs-12">
<div class="columns section">
<section role="region" aria-label="columns content 2140536801">
<div class="row">
<div class="col-md-8">
<div><div class="text parbase section">
<h3><span class="h5">Jumbo Rates</span></h3>
<p>Jumbo mortgage products are for loan amounts that exceed $453,100.</p>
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
<div class="columns section">
<section role="region" aria-label="columns content 345580173">
<div class="row">
<div class="col-md-10">
<div><div class="table section">
<style>
  .customerRegionTableHeadline{
      display : none;
  }
</style>
<div class="row">
<div class="col-xs-12">
<table>
<thead>
<tr>
<th>Product</th>
<th>Interest Rates</th>
<th>Discount Points</th>
<th>APR</th>
</tr>
</thead>
<tbody>
<tr>
<td>
<p>30 Year Fixed Rate</p>
</td>
<td>
<p>4.375%</p>
</td>
<td>
<p>0.875%</p>
</td>
<td>
<p>4.551%</p>
</td>
</tr>
<tr>
<td>
<p>20 Year Fixed Rate</p>
</td>
<td>
<p>4.375%</p>
</td>
<td>
<p>0.875%</p>
</td>
<td>
<p>4.618%</p>
</td>
</tr>
<tr>
<td>
<p>15 Year Fixed Rate</p>
</td>
<td>
<p>4.125%</p>
</td>
<td>
<p>1.125%</p>
</td>
 <td>
<p>4.472%</p>
</td>
</tr>
<tr>
<td>
<p>10 Year Fixed Rate</p>
</td>
<td>
<p>4.125%</p>
</td>
<td>
<p>1.125%</p>
</td>
<td>
<p>4.625%</p>
</td>
</tr>
</tbody>
</table>
</div>
</div>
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
<section class="container-fluid   " role="region" aria-label="content section 320491458">

<div class="container">
<div class="row">
<div class="col-xs-12">
<div class="text parbase section">
<h2><span class="h3">Choose a Calculator</span></h2>
<p> </p>
</div>
<div class="columns section">
<section role="region" aria-label="columns content 870946758">
<div class="row">
<div class="col-md-3">
<div><div class="callouts section">
<div class="media call-out info">
<div class="media-body">
<h5>How much can I borrow?</h5>
<p>Your down payment, credit score, and income affect how much you can borrow.<br />
</p>
</div>
</div>
</div>
</div>
</div>
<div class="col-md-3">
<div><div class="callouts section">
<div class="media call-out info">
<div class="media-body">
<h5>How much will my payments be?</h5>
<p>Calculate your monthly mortgage payments before you buy your dream home.<br />
</p>
</div>
</div>
</div>
</div>
</div>
<div class="col-md-3">
<div><div class="callouts section">
<div class="media call-out info">
<div class="media-body">
<h5>15 year or 30 year?</h5>
<p>Which option is right for you: a 15 or 30-year fixed-rate mortgage loan?                   <br />
</p>
</div>
</div>
</div>
</div>
</div>
<div class="col-md-3">
<div><div class="callouts section">
<div class="media call-out info">
<div class="media-body">
<h5>What will my closing costs be?</h5>
<p>Typically, home closing costs are between 2% and 5% of the purchase price.<br />
</p>
</div>
</div>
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
<section class="container-fluid bg-primary  " role="region" aria-label="content section 817672784">

<div class="container">
<div class="row">
<div class="col-xs-12">
<div class="text parbase section">
<p><a name="disclosures" id="disclosures"></a></p>
<h3>Details you need to make a smart decision</h3>
<h3><span class="disclosure"><b>General Disclosures</b></span></h3>
<ul>
<li><span class="disclosure">All loan applications are subject to Borrower eligibility, Loan Program requirements, and Underwriting approval.</span></li>
<li><span class="disclosure">Interest Rates, including those published or quoted, are not guaranteed until Locked in.</span></li>
<li><span class="disclosure">Locked Interest Rates are subject to the terms of the Lock Agreement.</span></li>
<li><span class="disclosure">Interest Rates subject to change without notice.</span></li>
<li><span class="disclosure">Additional Loan Products / Programs and Pricing options may be available (e.g. FHA, VA, USDA, etc.).</span></li>
<li><span class="disclosure">Other terms, conditions, and restrictions may apply.</span></li>
<li><span class="disclosure">On some products, C1one-Financial offers discounted rates to borrowers who obtain a qualified C1one-Financial bank account and establish a monthly auto debit of their mortgage account from that account.  For qualifying mortgage products, the rates displayed reflect this auto debit rate reduction.  Please consult with one of our loan officers for further details.</span></li>
<li><span class="disclosure">All examples assume that this loan will be in first lien position.</span></li>
<li><span class="disclosure">If the down payment is less than 20%, mortgage insurance may be required and could increase the monthly payment and APR. The payment amount does not include homeowner's insurance, flood insurance (if applicable), or property taxes which must be paid in addition to your loan payment.</span></li>
<li><span class="disclosure">The displayed Annual Percentage Rate (APR) is a measure of the cost to borrow money expressed as a yearly percentage. For mortgage loans, excluding home equity lines of credit, it includes the interest rate plus other charges or fees (such as mortgage insurance, discount points, etc.). For home equity lines, the APR simply reflects the interest rate. When shopping for a mortgage, you can use the APR to compare the costs of similar loans between lenders.</span></li>
<li><span class="disclosure">Interest rates and annual percentage rates (APRs) are based on current market rates, are for informational purposes only, are subject to change without notice and may be subject to pricing add-ons related to property type, loan amount, loan-to-value, credit score, refinance with cash out and other variables—call for details. This is not a credit decision or a commitment to lend.</span></li>
<li><span class="disclosure">Additional closing costs may apply. Refer to your Loan Estimate (LE) for specific details.</span></li>
</ul>
<h3><span class="disclosure"><b><a name="conventional" id="conventional"></a>Conventional Products</b></span></h3>
<ul>
<li><span class="disclosure">This is a Purchase Transaction of an Owner-Occupied, Single-Family Primary Residence;  Detached 1-Unit Property in Jefferson County, Alabama.</span></li>
<li><span class="disclosure">The Loan Amount is $200,000, with an Appraised Value of $250,000, at approximately 80% Loan-to-Value (20% Down Payment). No secondary/subordinate financing.  <br />
</span></li>
<li><span class="disclosure">An ESCROW Account for the payment of Property Taxes and Homeowner's Insurance will be established with this loan. Escrows are not waived.</span></li>
<li><span class="disclosure">The Median Credit Score used in this example is 720.</span></li>
<li><span class="disclosure">Debt-to-Income Ratio is less than or equal to 45%.</span></li>
<li><span class="disclosure">The Lock Commitment Period for this Interest Rate is 45 Days.</span></li>
<li><span class="disclosure">Discount Points for this Interest Rate are the closest available option to 1.00.</span></li>
</ul>
<h3><span class="disclosure"><a name="jumbo" id="jumbo"></a><b>Jumbo Products</b></span></h3>
<ul>
<li><span class="disclosure">This is a Purchase Transaction of an Owner-Occupied, Single-Family Primary Residence;  Detached 1-Unit Property in Harris County, Texas.</span></li>
<li><span class="disclosure">The Loan Amount is $660,000, with an Appraised Value of $880,000, at approximately 75% Loan-to-Value (25% Down Payment). No secondary/subordinate financing.  </span></li>
<li><span class="disclosure">An ESCROW Account for the payment of Property Taxes and Homeowner's Insurance will be established with this loan. Escrows are not waived.</span></li>
<li><span class="disclosure">The Median Credit Score used in this example is 740.</span></li>
<li><span class="disclosure">Debt-to-Income Ratio is less than or equal to 43%.</span></li>
<li><span class="disclosure">The Lock Commitment Period for this Interest Rate is 45 Days.</span></li>
<li><span class="disclosure">Discount Points for this Interest Rate are the closest available option to 1.00.</span></li>
</ul>
<p><span class="disclosure"><b>Definitions</b></span></p>
<ul>
<li><span class="disclosure">&quot;Conventional&quot; Products refer to those mortgage applications with Loan Amounts less than or equal to $453,100 in most counties.</span></li>
<li><span class="disclosure">&quot;Jumbo&quot; Products refer to those mortgage applications with Loan Amount greater than $453,100.</span></li>
<li><span class="disclosure">Fixed Rate Mortgage - The Interest Rate is fixed for the life of the loan. The Monthly Principal &amp; Interest Payment cannot change.</span></li>
</ul>
<div><span class="disclosure">NMLS ID 402936</span></div>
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
