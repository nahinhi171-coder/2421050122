<?php
$id = (int)$_GET['id'];

$check = mysqli_query($conn, "SELECT COUNT(*) AS c FROM lop_hoc_phan WHERE giang_vien_id = $id");
$row = mysqli_fetch_assoc($check);

if ($row['c'] > 0) {
    echo "<script>alert('Không thể xóa: giảng viên đang được phân công lớp học phần.');
          window.location='index.php?page_layout=khoa';</script>";
    exit;
}

mysqli_query($conn, "DELETE FROM giang_vien WHERE id = $id");
header('Location: index.php?page_layout=khoa');