<?php
$host='localhost';
$user = 'fcuroyal_union2';
$pass = 'o(K9gL?1EO.g';
$database = 'fcuroyal_union2';

$conn = mysqli_connect($host, $user, $pass, $database);
if(!$conn){
    echo("could not connect.".mysqli_connect_error());
}

$port = "465";
$host = "mail.fcu-royal.com";
$password3 = "Arsenal2018";
$username2 = "info@fcu-royal.com";
?>