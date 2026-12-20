<?php
require_once '../includes/functions.php';
kiem_tra_quyen(array('admin'));

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// Không cho xoá khoa nếu khoa đó vẫn còn lớp hoặc giảng viên
$so_lop = mysqli_num_rows(mysqli_query($conn, "SELECT id FROM lop WHERE khoa_id = $id"));
$so_gv = mysqli_num_rows(mysqli_query($conn, "SELECT id FROM giang_vien WHERE khoa_id = $id"));

if ($so_lop > 0 || $so_gv > 0) {
    dat_thong_bao("Không thể xoá: khoa đang có $so_lop lớp và $so_gv giảng viên.", 'danger');
} else {
    mysqli_query($conn, "DELETE FROM khoa WHERE id = $id");
    dat_thong_bao('Đã xoá khoa.');
}
chuyen_trang('khoa/index.php');
