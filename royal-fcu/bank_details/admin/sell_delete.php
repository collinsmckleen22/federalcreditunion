<?php 
include ("../db.php");
  if(isset($_REQUEST['id'])){
    $sql="SELECT * FROM `crypto_table` WHERE id='$_REQUEST[id]'";
    $result= mysqli_query($conn, $sql);
    $row= mysqli_fetch_array($result);
  
?>

<?php
$sql= "DELETE FROM crypto_sell WHERE id=$_REQUEST[id]";
  if(mysqli_query($conn, $sql)){
      echo "<script>alert('Record deleted') 
      location.href='index.php'</script>";
  }
  else{
      echo "Error deleting record" . mysqli_error($conn);
  }
    mysqli_close($conn);
}
?>
