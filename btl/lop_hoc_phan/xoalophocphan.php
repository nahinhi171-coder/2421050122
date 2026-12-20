<?php
$id = (int)$_GET['id'];

// Đếm số sinh viên trong lớp học phần này
$kq = mysqli_query($conn, "SELECT COUNT(DISTINCT sinh_vien_id) AS so_luong FROM diem WHERE lop_hoc_phan_id = $id");
$dong = mysqli_fetch_assoc($kq);

if ($dong['so_luong'] > 0) {
    // Còn sinh viên -> không xóa
    echo "<script>alert('Không thể xóa: lớp học phần còn " . $dong['so_luong'] . " sinh viên!');</script>";
} else {
    // Không còn sinh viên -> xóa lớp học phần
    mysqli_query($conn, "DELETE FROM lop_hoc_phan WHERE id = $id");
    echo "<script>alert('Xóa lớp học phần thành công!');</script>";
}

echo "<script>window.location.href='index.php?page_layout=lophocphan';</script>";
?>