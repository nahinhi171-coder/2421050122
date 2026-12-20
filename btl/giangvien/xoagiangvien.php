<?php
$id = (int)$_GET['id'];
mysqli_query($conn, "DELETE FROM diem WHERE lop_hoc_phan_id IN (SELECT id FROM lop_hoc_phan WHERE giang_vien_id = $id)");
mysqli_query($conn, "DELETE FROM lop_hoc_phan WHERE giang_vien_id = $id");
mysqli_query($conn, "DELETE FROM tai_khoan WHERE giang_vien_id = $id");
mysqli_query($conn, "DELETE FROM giang_vien WHERE id = $id");
echo "<script>window.location.href='index.php?page_layout=giangvien';</script>";
?>