<?php
$id = (int)$_GET['id'];

// Đếm số sinh viên trong lớp
$kq = mysqli_query($conn, "SELECT COUNT(*) AS so_luong FROM sinh_vien WHERE lop_id = $id");
$dong = mysqli_fetch_assoc($kq);

if ($dong['so_luong'] > 0) {
    // Còn sinh viên -> không xóa
    echo "<script>alert('Không thể xóa: lớp còn sinh viên!');</script>";
} else {
    // Hết sinh viên -> xóa lớp
    mysqli_query($conn, "DELETE FROM lop WHERE id = $id");
    echo "<script>alert('Xóa lớp thành công!');</script>";
}

echo "<script>window.location.href='index.php?page_layout=lop';</script>";
?>