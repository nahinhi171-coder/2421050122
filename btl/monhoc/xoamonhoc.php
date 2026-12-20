<?php
$id = (int)$_GET['id'];
mysqli_query($conn, "DELETE FROM diem WHERE lop_hoc_phan_id IN (SELECT id FROM lop_hoc_phan WHERE mon_hoc_id = $id)");
mysqli_query($conn, "DELETE FROM lop_hoc_phan WHERE mon_hoc_id = $id");
mysqli_query($conn, "DELETE FROM mon_hoc WHERE id = $id");
echo "<script>window.location.href='index.php?page_layout=monhoc';</script>";
?>