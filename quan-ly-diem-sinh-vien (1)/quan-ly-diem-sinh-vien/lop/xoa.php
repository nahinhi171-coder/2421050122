<?php
require_once '../includes/functions.php';
kiem_tra_quyen(array('admin'));

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// Không cho xoá lớp nếu lớp vẫn còn sinh viên
$so_sv = mysqli_num_rows(mysqli_query($conn, "SELECT id FROM sinh_vien WHERE lop_id = $id"));

if ($so_sv > 0) {
    dat_thong_bao("Không thể xoá: lớp đang có $so_sv sinh viên.", 'danger');
} else {
    mysqli_query($conn, "DELETE FROM lop WHERE id = $id");
    dat_thong_bao('Đã xoá lớp.');
}
chuyen_trang('lop/index.php');
