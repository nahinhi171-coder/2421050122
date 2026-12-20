
<?php
   include 'connect.php';
   $id = $_GET['id'];
   $sql = "DELETE FROM `sinh_vien` where id= '$id'";
   mysqli_query($conn,$sql);
   header("location:index.php?page_layout=sinhvien");
?>
