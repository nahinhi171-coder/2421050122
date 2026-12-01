
<?php
   include 'connect.php';
   $id = $_GET['id'];
   $sql = "DELETE FROM `dao_dien` where id= '$id'";
   mysqli_query($conn,$sql);
   header("location:index.php?page_layout=daodien");
?>
