<?php
$id = (int)$_GET['id'];
mysqli_query($conn, "DELETE FROM diem WHERE sinh_vien_id = $id");
mysqli_query($conn, "DELETE FROM tai_khoan WHERE sinh_vien_id = $id");
mysqli_query($conn, "DELETE FROM sinh_vien WHERE id = $id");
echo "<script>window.location.href='index.php?page_layout=sinhvien';</script>";
?>