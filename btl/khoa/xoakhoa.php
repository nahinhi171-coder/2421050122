<?php
$id = (int)$_GET['id'];
mysqli_query($conn, "DELETE FROM giang_vien WHERE khoa_id = $id");
mysqli_query($conn, "DELETE FROM lop WHERE khoa_id = $id");
mysqli_query($conn, "DELETE FROM khoa WHERE id = $id");
echo "<script>window.location.href='index.php?page_layout=khoa';</script>";
?>