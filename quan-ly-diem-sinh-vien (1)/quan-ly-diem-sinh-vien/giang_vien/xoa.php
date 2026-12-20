<?php
require_once '../includes/functions.php';
kiem_tra_quyen(array('admin'));

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// Không cho xoá giảng viên đang được phân công dạy lớp học phần
$so_lhp = mysqli_num_rows(mysqli_query($conn, "SELECT id FROM lop_hoc_phan WHERE giang_vien_id = $id"));

if ($so_lhp > 0) {
    dat_thong_bao("Không thể xoá: giảng viên đang phụ trách $so_lhp lớp học phần.", 'danger');
} else {
    // Tài khoản của giảng viên sẽ tự xoá theo (ON DELETE CASCADE)
    mysqli_query($conn, "DELETE FROM giang_vien WHERE id = $id");
    dat_thong_bao('Đã xoá giảng viên.');
}
chuyen_trang('giang_vien/index.php');
