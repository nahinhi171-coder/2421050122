<?php
$id = $_GET['id'];

// Xóa điểm của lớp học phần trước rồi xóa lớp học phần
mysqli_query($conn, "DELETE FROM diem WHERE lop_hoc_phan_id = $id");
mysqli_query($conn, "DELETE FROM lop_hoc_phan WHERE id = $id");

header("Location: index.php?page_layout=lophocphan");
?>