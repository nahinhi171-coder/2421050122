
<?php
   include 'connect.php';
   $id = $_GET['id'];
   $sql = "DELETE FROM `nguoidung` where id= '$id'";
   mysqli_query($conn,$sql);
   header("location:index.php?page_layout=taikhoan");
?>
