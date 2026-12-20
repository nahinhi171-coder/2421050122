<?php
   include 'connect.php';
   $id = $_GET['id'];

   $sql1 = "DELETE FROM sach_the_loai WHERE sach_id = '$id'";
   mysqli_query($conn,$sql1);

   $sql2 = "DELETE FROM sach_nhan_vat WHERE sach_id = '$id'";
   mysqli_query($conn,$sql2);

   $sql = "DELETE FROM sach WHERE id = '$id'";
   mysqli_query($conn,$sql);

   header("location:index.php?page_layout=sach");
?>