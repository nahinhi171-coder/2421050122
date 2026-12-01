<?php
   include 'connect.php';
   $id = $_GET['id'];

   $sql1 = "DELETE FROM phim_the_loai WHERE phim_id = '$id'";
   mysqli_query($conn,$sql1);

   $sql2 = "DELETE FROM phim_dien_vien WHERE phim_id = '$id'";
   mysqli_query($conn,$sql2);

   $sql = "DELETE FROM phim WHERE id = '$id'";
   mysqli_query($conn,$sql);

   header("location:index.php?page_layout=phim");
?>