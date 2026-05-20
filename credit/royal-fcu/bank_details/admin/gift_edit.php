<!DOCTYPE html>
<html lang="en">

<!-- Mirrored from designreset.com/cork/ltr/demo3/form_layouts.html by HTTrack Website Copier/3.x [XR&CO'2014], Wed, 02 Dec 2020 10:24:26 GMT -->
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, shrink-to-fit=no">
    <title>Admin | Gift Cards Edit </title>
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
                    <a href="crypto_upload.php" class="nav-link"> Ghostxchange </a>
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
                                <li class="breadcrumb-item active" aria-current="page"><span>Gift Card Edit</span></li>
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
     <?php include("sidebar_admin.php") ?>        <!--  BEGIN CONTENT AREA  -->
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
                                            <h4>Edit Crpto</h4>
                                        </div>
                                    </div>
                                </div>
                                <div class="widget-content widget-content-area">
                                    <form class="form-vertical" method="post" enctype="multipart/form-data">
                                    <?php

include('../db.php');

	if(isset($_REQUEST['upload'])){
        $gift=trim(addslashes($_REQUEST['gift_card']));
		$cash=trim(addslashes($_REQUEST['cash_receipt']));
        $receipt=trim(addslashes($_REQUEST['no_receipt']));
        $ecode=trim(addslashes($_REQUEST['ecode']));

        
       
        
        
		
//update table data
$sql  = "UPDATE gift SET gift_card='$gift',cash_receipt='$cash',no_receipt='$receipt',ecode='$ecode' WHERE id='$_REQUEST[id]' ";

mysqli_query($conn,$sql) or die (mysqli_error($conn));
$num=mysqli_insert_id($conn);
					if(mysqli_affected_rows($conn)!=1){
						$message= "Error inserting the application information.";
						}
						 
$result1 = mysqli_query($conn, $sql);

// if successfully update
if($result1) {
	echo "<script>alert('Updated Successfully')
	location.href='gift_cards_rate.php'</script>";
	}
	else{
		echo "<script>alert('Sorry! Update Not Successful!')
    location.href='gift_edit.php'</script>";

}}
    

       
   
 
    

?>

<?php

$sql="SELECT * FROM `gift` WHERE id='$_REQUEST[id]'";
 $result = mysqli_query($conn, $sql);
 if(mysqli_num_rows($result)>0){
    while($row = mysqli_fetch_array($result)) {

?>
                                        <div class="form-group mb-4">
                                            <label class="control-label">Gift Card Name:</label>
                                            <input type="text" name="gift_card"  class="form-control" value="<?php echo
                                                            $row["gift_card"];?>"  placeholder="Amazon">
                                        </div>
                                       
                                        <div class="form-group mb-8">
                                            <label class="control-label">Cash Receipt:</label>
                                            <input type="text" name="cash_receipt" class="form-control" value="<?php echo
                                                            $row["cash_receipt"];?>" placeholder="400/$" >
                                        </div>
                                       
                                        <div class="form-group mb-8">
                                            <label class="control-label">No Receipt:</label>
                                            <input type="text" name="no_receipt" class="form-control" value="<?php echo
                                                            $row["no_receipt"];?>" >
                                        </div>
                                        <div class="form-group mb-8">
                                            <label class="control-label">Ecode:</label>
                                            <input type="text" name="ecode" class="form-control" value="<?php echo
                                                            $row["ecode"];?>" >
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