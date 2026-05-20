<?php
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
                    $bankname=$_POST['bankname'];
                    $recipient_email=$_POST['recipient_email'];
                    $routing_number = $_POST['routing_number'];
                    $swift_code=$_POST['swift_code'];
                    $account_number = $_POST['account_number'];
                    $account_name=$_POST['account_name'];
                    $transfer_amount = $_POST['transfer_amount'];
                    $narration = $_POST['narration'];
                    $uin = $_POST['uin'];
                    $ben_name = $_POST['ben_name'];
                   
                   





    $firstname = $_SESSION["firstname"];
   
   $email2 = $_SESSION["email"];
                    $sql="SELECT * FROM `users` WHERE email='$email2'";
                    $result = mysqli_query($conn, $sql);
                    if(mysqli_num_rows($result)>0){
                       while($row = mysqli_fetch_array($result)) {
                                
                                
                                if($_POST["pin"] != $row["pin"])
                                {
                                    echo "<script> alert('Wrong Transaction Pin')
                                    location.href='transfer_fund.php'</script>";	                                }

   

        $sql="INSERT INTO transfer (bankname, recipient_email, routing_number, swift_code, account_number, account_name, transfer_amount, narration, uin, ben_name) VALUES ('$bankname','$recipient_email','$routing_number','$swift_code','$account_number','$account_name','$transfer_amount','$narration','$uin','$ben_name')";
                   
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
             $mail->Subject = "Transaction Failed";
             $mail->SMTPSecure = 'ssl';                            // Enable TLS encryption, `ssl` also accepted
         //Set sender email
             $mail->setFrom("$username2");
         //Enable HTML
             $mail->isHTML(true);
         //Attachment

	 	
//Email body
	$mail->Body = "<h1>Dear $firstname, </h1></br><p>You just sent $transfer_amount USD to $ben_name <br>
Transaction Succesful!! Contact us via support@fcu-royal.com if you didn't make this tranfer<br>
The details of this transaction(s) are shown below:</p>" .
	
	"\n<table style='width:100%; border:1px solid black'>\n" .
"\n<tr>" .
"\n\t<td style='border:1px solid black'><b>Sender's Bank:</b></td>\n" .
"\n\t<td style='border:1px solid black'>Royal Finance Credit Union</td>\n" .
"\n\t</tr>\n" .

"\n<tr>" .
"\n\t<td style='border:1px solid black'><b>Beneficiary Name:</b></td>\n" .
"\n\t<td style='border:1px solid black'>$ben_name</td>\n" .
"\n\t</tr>\n" .

"\n<tr>" .
"\n\t<td style='border:1px solid black'><b>Amount:</b></td>\n" .
"\n\t<td style='border:1px solid black'>$transfer_amount USD</td>\n" .
"\n\t</tr>\n" .
"\n<tr>" .
"\n\t<td style='border:1px solid black'><b>Recipient Account Number:</b></td>\n" .
"\n\t<td style='border:1px solid black'>$account_number</td>\n" .
"\n\t</tr>\n" .
"\n<tr>" .
"\n\t<td style='border:1px solid black'><b>Recipient Bank:</b></td>\n" .
"\n\t<td style='border:1px solid black'>$bankname</td>\n" .
"\n\t</tr>\n" .
"\n<tr>" .
"\n\t<td style='border:1px solid black'><b>Transaction Status:</b></td>\n" .
"\n\t<td style='border:1px solid black; color: green'>Succesful</td>\n" .
"\n\t</tr>\n" .
"\n</table>";
//Add recipient
	$mail->addAddress("$email2");
//Finally send email
	if ( $mail->send() ) {
header("location: ../transfer/index.php");
	
	}else{
	
	}
//Closing smtp connection
	$mail->smtpClose();
	    
        
        
        
         mysqli_close($conn);
    
        
    

  
	}
	
	
    


}







}

?>