<?php
session_start();
session_start();
ini_set('display_errors', '1'); 
	require 'includes/PHPMailer.php';
	require 'includes/SMTP.php';
	require 'includes/Exception.php';
//Define name spaces
	use PHPMailer\PHPMailer\PHPMailer;
	use PHPMailer\PHPMailer\SMTP;
	use PHPMailer\PHPMailer\Exception;
include('db.php');
if(isset($_POST['submit'])){
                    $firstname=$_POST['firstname'];
                    $middlename=$_POST['middlename'];
                    $lastname = $_POST['lastname'];
                    $gender=$_POST['gender'];
                    $address = $_POST['address'];
                    $email=$_POST['email'];
                    $country = $_POST['country'];
                    $state=$_POST['state'];
                    $city = $_POST['city'];
                    $zipcode=$_POST['zipcode'];
                    $phone = $_POST['phone'];
                    $password = $_POST['password'];
                    $pro_pic=$_POST['pro_pic'];
                    $dob=$_POST['dob'];
                    $account_number = $_POST['account_number'];

                    $uin = $_POST['uin'];

                    $email_code=$_POST['email_code'];
                    $random_code = $_POST['random_code'];
                    $citizen=$_POST['citizen'];
                    $country_citizen = $_POST['country_citizen'];

                    

                    $currency = $_POST['currency'];
                    $pin = $_POST['pin'];
                    $source_of_income = $_POST['source_of_income'];
                    $account_type_user = $_POST['account_type_user'];
                    $acct_type = $_POST['acct_type'];

                   





    
   
   
    $check=mysqli_query($conn, "SELECT * FROM users WHERE email='$email' ");
    $checkrows=mysqli_num_rows($check);
    if($checkrows>0){
    echo "<script> alert('Email is used by another user')
    location.href='registration.php'</script>";	
    }
    else{
   

        $sql="INSERT INTO users (firstname, middlename, lastname, gender, address, country, state, city, zipcode, email, phone, password, pro_pic, dob, account_number, uin, email_code, random_code, citizen, country_citizen, currency, pin, source_of_income, account_type_user, acct_type) VALUES ('$firstname','$middlename','$lastname','$gender','$address','$country','$state','$city','$zipcode','$email','$phone','$password','$pro_pic','$dob','$account_number','$uin','$email_code','$random_code','$citizen','$country_citizen','$currency','$pin','$source_of_income','$account_type_user','$acct_type')";
                   
                   mysqli_query($conn,$sql) or die (mysqli_error($conn));
                   $num=mysqli_insert_id($conn);
                             if(mysqli_affected_rows($conn)!=1){
                               $message= "Error inserting the application information.";
                               }
     

 //Create instance of PHPMailer
         $mail = new PHPMailer();
         //Set mailer to use smtp
             $mail->isSMTP();
         //Define smtp host
             $mail->Host = "$host";
         //Enable smtp authentication
             $mail->SMTPAuth = true;
         //Set smtp encryption type (ssl/tls)
             $mail->SMTPSecure = "tls";
         //Port to connect smtp
             $mail->Port = "$port";
         //Set gmail username
             $mail->Username = "$username2";
         //Set gmail password
             $mail->Password = "$password3";
         //Email subject
             $mail->Subject = "Registration";
             $mail->SMTPSecure = 'ssl';                            // Enable TLS encryption, `ssl` also accepted
         //Set sender email
             $mail->setFrom("$username2");
         //Enable HTML
             $mail->isHTML(true);
         //Attachment

	    //Email body
	$mail->Body = "<h1>Welcome to Royal Finance Credit Union </h1></br><p>Hi $firstname $lastname ,<br>
Your account has been successfully activated.<br>
We welcome you to  We are delighted to have you and we look forward to working with you<br>
Here are your login details<br><br>
Email:: $email<br>
Password:: $password<br>
Transaction Pin:: $pin<br>
Account Number:: $account_number<br>

Contact us immediately if you did not authorize this registration<br>
Thank You.<br><br>

 Team.</p>";
//Add recipient
	$mail->addAddress("$email");
//Finally send email
	if ( $mail->send() ) {
	    echo "<script>alert('registration successful  ')
     location.href='../index.php'</script>";
	
	}else{
	
	}
//Closing smtp connection
	$mail->smtpClose();
	    

        
        
        
	
	}
	
	
    










}

?>