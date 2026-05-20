<?php
session_start();
include("db.php");
$message = " ";
$message1 = " ";


 
// Check if the user is already logged in, if yes then redirect him to welcome pagea
if(isset($_SESSION["loggedin"]) && $_SESSION["loggedin"] === true){
  header("location: bank_details.php");
  exit;
}


if(isset($_POST["submit"]))
{
    $sql="SELECT * FROM `users` WHERE email='$_POST[email]' && acct_type='admin'";
    $result = mysqli_query($conn, $sql);
    if(mysqli_num_rows($result)>0){
       while($row = mysqli_fetch_array($result)) {
				
               

				if($_POST["password"] = $row["password"])
				{
                    session_start();
                    $_SESSION["loggedin"] = true;
                    $_SESSION["uin"] = $row['uin'];
                    $_SESSION["id"] = $row['id'];
                    $_SESSION["email"] = $row['email'];
                    $_SESSION["email_code"] = $row['email_code']; 
                    $_SESSION["firstname"] = $row['firstname'];
                    $_SESSION["lastname"] = $row['lastname'];
                    $_SESSION["middlename"] = $row['middlename'];
                    $_SESSION["acct_type"] = $row['acct_type'];
                    $_SESSION["account_type_user"] = $row['account_type_user'];
                    $_SESSION["account_number"] = $row['account_number'];
                    $_SESSION["random_code"] = $row['random_code'];
                    $_SESSION["currency"] = $row['currency'];
                    $_SESSION["source_of_income"] = $row['source_of_income'];
                    $_SESSION["pro_pic"] = $row['pro_pic'];
                    $_SESSION["dob"] = $row['dob'];
                    $_SESSION["zipcode"] = $row['zipcode'];
                    $_SESSION["current_balance"] = $row['current_balance'];
                    $_SESSION["credit_line"] = $row['credit_line'];
                    $_SESSION["pin"] = $row['pin'];

                    $_SESSION["gender"] = $row['gender'];
                    $_SESSION["country"] = $row['country'];
                    $_SESSION["state"] = $row['state'];
                    $_SESSION["city"] = $row['city'];
                    $_SESSION["address"] = $row['address'];

                    $_SESSION["total_credit"] = $row['total_credit'];
                    $_SESSION["cash_credit"] = $row['cash_credit'];
                    $_SESSION["card_credit_line"] = $row['card_credit_line'];
                    $_SESSION["amount_over_credit"] = $row['amount_over_credit'];










					header("location:admin");
				}
				else
				{
                    $message = "wrong Password";
                    echo "<script>alert('$message ')
     location.href='../admin_login.php'</script>";
        
          
				}
			
			
		
            }
        }
        else{
            $message1 = "Account does not Exist";
            echo "<script>alert('$message1 ')
            location.href='../admin_login.php'</script>";
    }
	
        }
        mysqli_close($conn);
?>