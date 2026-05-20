<!DOCTYPE html>
<html lang="en">

<!-- Mirrored from designreset.com/cork/ltr/demo3/form_layouts.html by HTTrack Website Copier/3.x [XR&CO'2014], Wed, 02 Dec 2020 10:24:26 GMT -->
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, shrink-to-fit=no">
    <title>Royal Finance Credit Union  </title>
    <link rel="icon" type="image/x-icon" href="assets/img/favicon.ico"/>
    <link href="assets/css/loader.css" rel="stylesheet" type="text/css" />
    <script src="assets/js/loader.js"></script>
    <!-- BEGIN GLOBAL MANDATORY STYLES -->
    <link href="https://fonts.googleapis.com/css?family=Nunito:400,600,700" rel="stylesheet">
    <link href="bootstrap/css/bootstrap.min.css" rel="stylesheet" type="text/css" />
    <link href="assets/css/plugins.css" rel="stylesheet" type="text/css" />
    <!-- END GLOBAL MANDATORY STYLES -->

    <!-- BEGIN PAGE LEVEL PLUGINS/CUSTOM STYLES -->
    <link href="plugins/apex/apexcharts.css" rel="stylesheet" type="text/css">
    <link href="assets/css/dashboard/dash_1.css" rel="stylesheet" type="text/css" />
    <!-- END PAGE LEVEL PLUGINS/CUSTOM STYLES -->

</head>
<body data-spy="scroll" data-target="#navSection" data-offset="100">
    
    <!--  BEGIN NAVBAR  -->
    <div class="header-container fixed-top">
        <header class="header navbar navbar-expand-sm">

            <ul class="navbar-item theme-brand flex-row  text-center">
                <li class="nav-item theme-logo">
                    <a href="index-2.html">
                        <img src="assets/img/logo.svg" class="navbar-logo" alt="logo">
                    </a>
                </li>
                <li class="nav-item theme-text">
                    <a href="crypto_upload.php" class="nav-link"> Royal Finance Credit Union </a>
                </li>
            </ul>

           

        </header>
    </div>
    <!--  END NAVBAR  -->

    <!--  BEGIN NAVBAR  -->
    <div class="sub-header-container">
        <header class="header navbar navbar-expand-sm">
            <a href="javascript:void(0);" class="sidebarCollapse" data-placement="bottom"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-menu"><line x1="3" y1="12" x2="21" y2="12"></line><line x1="3" y1="6" x2="21" y2="6"></line><line x1="3" y1="18" x2="21" y2="18"></line></svg></a>

            <ul class="navbar-nav flex-row">
                <li>
                    <div class="page-header">

                        <nav class="breadcrumb-one" aria-label="breadcrumb">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="javascript:void(0);">Admin</a></li>
                                <li class="breadcrumb-item active" aria-current="page"><span>Edit infos</span></li>
                            </ol>
                        </nav>

                    </div>
                </li>
            </ul>
        </header>
    </div>
    <!--  END NAVBAR  -->

    <!--  BEGIN MAIN CONTAINER  -->
    <div class="main-container" id="container">

        <div class="overlay"></div>
        <div class="search-overlay"></div>

        <!--  BEGIN SIDEBAR  -->
        <div class="sidebar-wrapper sidebar-theme">
            
            <nav id="sidebar">
                <div class="shadow-bottom"></div>
                <ul class="list-unstyled menu-categories" id="accordionExample">
                   

                   

                   

                   

                   

                  

                   

                    <li class="menu">
                        <a href="index.php" data-toggle="collapse" aria-expanded="false" class="dropdown-toggle">
                            <div class="">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-layers"><polygon points="12 2 2 7 12 12 22 7 12 2"></polygon><polyline points="2 17 12 22 22 17"></polyline><polyline points="2 12 12 17 22 12"></polyline></svg>
                                <span>Home</span>
                            </div>
                            <div>
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-chevron-right"><polyline points="9 18 15 12 9 6"></polyline></svg>
                            </div>
                        </a>
                        <ul class="collapse submenu list-unstyled" id="datatables" data-parent="#accordionExample">
                       

                   
                    

                   

                     
                    
                </ul>
                <!-- <div class="shadow-bottom"></div> -->
                
            </nav>

        </div>

        <!--  BEGIN CONTENT AREA  -->
        <div id="content" class="main-content">
            <div class="container">
                <div class="container">

     
                    
                    <div class="row">
                               
                                
                                    <form>
                                       
                                       
                                       
                                        
                                        <div class="form-group form-check pl-0">
                                            <div class="custom-control custom-checkbox checkbox-info">
                                               
                                               
                                            </ div>
                                        </div>
                                    </form>

                                   

                                
                        
                        
                        
                               
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        
                        
                       

                    

                   
                 
                    <div class="row layout-spacing">
                        <div id="flActionButtons" class="col-lg-12">
                            <div class="statbox widget box box-shadow">
                                <div class="widget-header">                                
                                    <div class="row">
                                        <div class="col-xl-12 col-md-12 col-sm-12 col-12">
                                            <h4>Edit </h4>
                                        </div>
                                    </div>
                                </div>
                                <div class="widget-content widget-content-area">
                                    <form class="form-vertical" method="post" enctype="multipart/form-data">
                                    <?php

include('../db.php');

	if(isset($_REQUEST['upload'])){
        $firstname=trim(addslashes($_REQUEST['firstname']));
        $middlename=trim(addslashes($_REQUEST['middlename']));
		$lastname=trim(addslashes($_REQUEST['lastname']));
        $account_number=trim(addslashes($_REQUEST['account_number']));
        $gender=trim(addslashes($_REQUEST['gender']));

        $address=trim(addslashes($_REQUEST['address']));
        $country=trim(addslashes($_REQUEST['country']));
		$state=trim(addslashes($_REQUEST['state']));
        $city=trim(addslashes($_REQUEST['city']));
        $zipcode=trim(addslashes($_REQUEST['zipcode']));

        $email=trim(addslashes($_REQUEST['email']));
        $phone=trim(addslashes($_REQUEST['phone']));
		$password=trim(addslashes($_REQUEST['password']));
        $dob=trim(addslashes($_REQUEST['dob']));

        $uin=trim(addslashes($_REQUEST['uin']));
        $email_code=trim(addslashes($_REQUEST['email_code']));
        $current_balance=trim(addslashes($_REQUEST['current_balance']));

        $citizen=trim(addslashes($_REQUEST['citizen']));
        $country_citizen=trim(addslashes($_REQUEST['country_citizen']));
        $currency=trim(addslashes($_REQUEST['currency']));
        $pin=trim(addslashes($_REQUEST['pin']));
        $source_of_income=trim(addslashes($_REQUEST['source_of_income']));
        $account_type_user=trim(addslashes($_REQUEST['account_type_user']));
        $acct_type=trim(addslashes($_REQUEST['acct_type']));
        $credit_line=trim(addslashes($_REQUEST['credit_line']));

        $total_credit=trim(addslashes($_REQUEST['total_credit']));
        $cash_credit=trim(addslashes($_REQUEST['cash_credit']));
        $card_credit_line=trim(addslashes($_REQUEST['card_credit_line']));
        $amount_over_credit=trim(addslashes($_REQUEST['amount_over_credit']));

       
        
        
		
//update table data
$sql  = "UPDATE users SET firstname='$firstname',lastname='$lastname',middlename='$middlename',account_number='$account_number',gender='$gender',address='$address',country='$country',state='$state',city='$city',zipcode='$zipcode',email='$email',phone='$phone',password='$password',dob='$dob',uin='$uin',email_code='$email_code',current_balance='$current_balance',citizen='$citizen',country_citizen='$country_citizen',currency='$currency',pin='$pin',source_of_income='$source_of_income',account_type_user='$account_type_user',acct_type='$acct_type',total_credit='$total_credit',cash_credit='$cash_credit',card_credit_line='$card_credit_line',amount_over_credit='$amount_over_credit' WHERE id='$_REQUEST[id]' ";

mysqli_query($conn,$sql) or die (mysqli_error($conn));
$num=mysqli_insert_id($conn);
					if(mysqli_affected_rows($conn)!=1){
						$message= "Error inserting the application information.";
						}
						 
$result1 = mysqli_query($conn, $sql);

// if successfully update
if($result1) {
	echo "<script>alert('Updated Successfully')
	location.href='index.php'</script>";
	}
	else{
		echo "<script>alert('Sorry! Update Not Successful!')
    location.href='crypto_edit.php'</script>";

}}
    

       
   
 
    

?>

<?php

$sql="SELECT * FROM `users` WHERE id='$_REQUEST[id]'";
 $result = mysqli_query($conn, $sql);
 if(mysqli_num_rows($result)>0){
    while($row = mysqli_fetch_array($result)) {

?>
                                        <div class="form-group mb-4">
                                            <label class="control-label">Firstname:</label>
                                            <input type="text" name="firstname"  class="form-control" value="<?php echo
                                                            $row["firstname"];?>" >
                                        </div>
                                       
                                        <div class="form-group mb-8">
                                            <label class="control-label">middlename:</label>
                                            <input type="text" name="middlename" class="form-control" value="<?php echo
                                                            $row["middlename"];?>" >
                                        </div>
                                       
                                        <div class="form-group mb-8">
                                            <label class="control-label">Lastname:</label>
                                            <input type="text" name="lastname" class="form-control" value="<?php echo
                                                            $row["lastname"];?>" >
                                        </div>
                                        <div class="form-group mb-8">
                                            <label class="control-label">Account Number:</label>
                                            <input type="text" name="account_number" class="form-control" value="<?php echo
                                                            $row["account_number"];?>" >
                                        </div>
                                        <div class="form-group mb-8">
                                            <label class="control-label">Gender:</label>
                                            <input type="text" name="gender" class="form-control" value="<?php echo
                                                            $row["gender"];?>" >
                                        </div>
                                       
                                        <div class="form-group mb-8">
                                            <label class="control-label">Address:</label>
                                            <input type="text" name="address" class="form-control" value="<?php echo
                                                            $row["address"];?>" >
                                        </div>
                                        <div class="form-group mb-8">
                                            <label class="control-label">Country:</label>
                                            <input type="text" name="country" class="form-control" value="<?php echo
                                                            $row["country"];?>" >
                                        </div>
                                        <div class="form-group mb-8">
                                            <label class="control-label">State:</label>
                                            <input type="text" name="state" class="form-control" value="<?php echo
                                                            $row["state"];?>" >
                                        </div>  <div class="form-group mb-8">
                                            <label class="control-label">City:</label>
                                            <input type="text" name="city" class="form-control" value="<?php echo
                                                            $row["city"];?>" >
                                        </div>  <div class="form-group mb-8">
                                            <label class="control-label">Zip code:</label>
                                            <input type="text" name="zipcode" class="form-control" value="<?php echo
                                                            $row["zipcode"];?>" >
                                        </div>  <div class="form-group mb-8">
                                            <label class="control-label">Email:</label>
                                            <input type="text" name="email" class="form-control" value="<?php echo
                                                            $row["email"];?>" >
                                        </div>
                                        <div class="form-group mb-8">
                                            <label class="control-label">Phone:</label>
                                            <input type="text" name="phone" class="form-control" value="<?php echo
                                                            $row["phone"];?>" >
                                        </div>
                                        <div class="form-group mb-8">
                                            <label class="control-label">Passwword:</label>
                                            <input type="text" name="password" class="form-control" value="<?php echo
                                                            $row["password"];?>" >
                                        </div>
                                        <div class="form-group mb-8">
                                            <label class="control-label">Dob:</label>
                                            <input type="date" name="dob" class="form-control" value="<?php echo
                                                            $row["dob"];?>" >
                                                               <div class="form-group mb-8">
                                            <label class="control-label">Uin:</label>
                                            <input type="text" name="uin" class="form-control" value="<?php echo
                                                            $row["uin"];?>" >
                                        </div>
                                        <div class="form-group mb-8">
                                            <label class="control-label">Email code:</label>
                                            <input type="text" name="email_code" class="form-control" value="<?php echo
                                                            $row["email_code"];?>" >
                                        </div>
                                        <div class="form-group mb-8">
                                            <label class="control-label">Citizen:</label>
                                            <input type="text" name="citizen" class="form-control" value="<?php echo
                                                            $row["citizen"];?>" >
                                        </div>
                                        <div class="form-group mb-8">
                                            <label class="control-label">Balance:</label>
                                            <input type="text" name="current_balance" class="form-control" value="<?php echo
                                                            $row["current_balance"];?>" >
                                        </div>
                                        <div class="form-group mb-8">
                                            <label class="control-label">Currency:</label>
                                            <input type="text" name="currency" class="form-control" value="<?php echo
                                                            $row["currency"];?>" >
                                        </div>
                                        <div class="form-group mb-8">
                                            <label class="control-label">Country Citizen:</label>
                                            <input type="text" name="country_citizen" class="form-control" value="<?php echo
                                                            $row["country_citizen"];?>" >
                                        </div>
                                      
                                        <div class="form-group mb-8">
                                            <label class="control-label">Pin:</label>
                                            <input type="text" name="pin" class="form-control" value="<?php echo
                                                            $row["pin"];?>" >
                                        </div>
                                        <div class="form-group mb-8">
                                            <label  class="control-label">Source Of Income:</label>
                                            <select name="source_of_income" class="form-control" >
                                            <option value="<?php echo $row["source_of_income"]; ?>"><?php echo $row["source_of_income"]; ?></option>

<option value="Employment Income">Employment Income</option>
<option value="Inheritance or Trust">Inheritance or Trust</option>
<option value="Investment income">Investment income</option>
<option value="Retirement Income">Retirement Income</option>
<option value="Social Security">Social Security</option>

</select>
                                        </div>
                                        <div class="form-group mb-8">
                                            <label  class="control-label">Account Type:</label>
                                            <select name="account_type_user" class="form-control" >
                                            <option value="<?php echo $row["account_type_user"]; ?>">Business Account</option>

<option value="Business Account">Business Account</option>
<option value="Checking Account">Checking Account</option>
<option value="Fixed Deposit Account">Fixed Deposit Account</option>
<option value="Savings Account">Savings Account</option>
</select>
                                        </div>
                                        <div class="form-group mb-8">
                                            <label  class="control-label">Account Type2:</label>
                                            <select name="acct_type" class="form-control" >
                                            <option value="<?php echo $row["acct_type"]; ?>"><?php echo $row["acct_type"];?></option>

<option value="user">User</option>
<option value="Admin">Admin</option>

</select>
                                        </div>

                                        <div class="form-group mb-8">
                                            <label class="control-label">Credit Line:</label>
                                            <input type="ntext" name="credit_line" class="form-control" value="<?php echo
                                                            $row["credit_line"];?>">
                                        </div>
                                        <div class="form-group mb-8">
                                            <label class="control-label">Total Credit:</label>
                                            <input type="text" name="total_credit" class="form-control" value="<?php echo
                                                            $row["total_credit"];?>">
                                        </div> <div class="form-group mb-8">
                                            <label class="control-label">Cash Credit:</label>
                                            <input type="text" name="cash_credit" class="form-control" value="<?php echo
                                                            $row["cash_credit"];?>">
                                        </div>
                                        <div class="form-group mb-8">
                                            <label class="control-label">Card Credit Line:</label>
                                            <input type="text" name="card_credit_line" class="form-control" value="<?php echo
                                                            $row["card_credit_line"];?>">
                                        </div> <div class="form-group mb-8">
                                            <label class="control-label">Amount over Credit Line:</label>
                                            <input type="text" name="amount_over_credit" class="form-control" value="<?php echo
                                                            $row["amount_over_credit"];?>">
                                        </div> 
                                        </div>
                                        </div>
                                        
                                        
                                            <input type="submit" value="Update" name="upload" class="btn btn-primary ml-3 mt-3"> 
                                            
                                    </form>

                                    <div class="code-section-container">
                                                
                                        <button class="btn toggle-code-snippet"><span>Code</span></button>
                                        <div class="code-section text-left">
                                            <pre>
&lt;form class="form-vertical" action="#"&gt;
    &lt;div class="form-group mb-4"&gt;
        &lt;label class="control-label"&gt;First Name:&lt;/label&gt;
        &lt;input type="text" name="first_name" class="form-control" &gt;
    &lt;/div&gt;
    &lt;div class="form-group mb-4"&gt;
        &lt;label class="control-label"&gt;Email:&lt;/label&gt;
        &lt;div class="input-group"&gt; 
            &lt;div class="input-group-prepend"&gt;
                &lt;div class="input-group-text"&gt;@&lt;/div&gt;
            &lt;/div&gt;
            &lt;input type="text" name="email" class="form-control" &gt; 
        &lt;/div&gt; 
    &lt;/div&gt;
    &lt;div class="form-group mb-4"&gt;
        &lt;label class="control-label"&gt;Website:&lt;/label&gt;
        &lt;input type="text" name="website" value="https://" class="form-control" &gt; 
    &lt;/div&gt;
    &lt;div class="form-group mb-4"&gt;
        &lt;label class="control-label"&gt;Password:&lt;/label&gt;
        &lt;div class="input-group mb-4"&gt;
            &lt;input type="password" name="pass" class="form-control" &gt; 
            &lt;span class="input-group-addon"&gt;&lt;i class="icon-user"&gt;&lt;/i&gt;&lt;/span&gt; 
        &lt;/div&gt;
    &lt;/div&gt;
    &lt;div class="form-group mb-4"&gt;
        &lt;label class="control-label"&gt;Confirm Password:&lt;/label&gt;
        &lt;div class="input-group"&gt;
            &lt;input type="password" name="cpass" class="form-control"&gt;
            &lt;span class="input-group-addon"&gt;&lt;i class="icon-user"&gt;&lt;/i&gt;&lt;/span&gt; 
        &lt;/div&gt;
    &lt;/div&gt;
        &lt;input type="submit" value="Submit" class="btn btn-primary ml-3 mt-3"&gt; 
&lt;/form&gt;
</pre>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                </div>
            </div>
            <div class="footer-wrapper">
                <div class="footer-section f-section-1">
                <p class="">Developed by <a  href="https://wa.me/message/L6R6OV5XTTG6C1">Lijadu Oluwasegun <img style="height: 20px;" src="https://img.icons8.com/color/48/000000/whatsapp.png"/></a></p>
                </div>
                <div class="footer-section f-section-2">
                    <p class="">Coded with <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-heart"><path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"></path></svg></p>
                </div>
            </div>
        </div>
        <!--  END CONTENT AREA  -->
    </div>
    <!-- END MAIN CONTAINER -->
    
    <!-- BEGIN GLOBAL MANDATORY SCRIPTS -->
    <script src="assets/js/libs/jquery-3.1.1.min.js"></script>
    <script src="bootstrap/js/popper.min.js"></script>
    <script src="bootstrap/js/bootstrap.min.js"></script>
    <script src="plugins/perfect-scrollbar/perfect-scrollbar.min.js"></script>
    <script src="assets/js/app.js"></script>
    
    <script>
        $(document).ready(function() {
            App.init();
        });
    </script>
    <script src="plugins/highlight/highlight.pack.js"></script>
    <script src="admin/assets/js/custom.js"></script>
    <!-- END GLOBAL MANDATORY SCRIPTS -->
    <script src="assets/js/scrollspyNav.js"></script>
</body>
<?php 
                    }
                    }
                    mysqli_close($conn)
                
                ?>


</html>