
<?php
   include 'connect.php';
   $id = $_GET['id'];
   $sql = "DELETE FROM `tac_giai` where id= '$id'";
   mysqli_query($conn,$sql);
   header("location:index.php?page_layout=daodien");
?>
