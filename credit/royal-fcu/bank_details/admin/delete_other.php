<?php 
include ("../db.php");
  if(isset($_REQUEST['id'])){
    $sql="SELECT * FROM `others` WHERE id='$_REQUEST[id]'";
    $result= mysqli_query($conn, $sql);
    $row= mysqli_fetch_array($result);
  
?>

<?php
$sql= "DELETE FROM others WHERE id=$_REQUEST[id]";
  if(mysqli_query($conn, $sql)){
      echo "<script>alert('Record deleted') 
      location.href='gift_cards_rate.php'</script>";
  }
  else{
      echo "Error deleting record" . mysqli_error($conn);
  }
    mysqli_close($conn);
}
?>
