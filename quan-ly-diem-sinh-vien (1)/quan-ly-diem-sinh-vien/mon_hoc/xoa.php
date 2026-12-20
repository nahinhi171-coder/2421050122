<?php
require_once '../includes/functions.php';
kiem_tra_quyen(array('admin'));

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// Không cho xoá môn học đã được mở lớp học phần
$so_lhp = mysqli_num_rows(mysqli_query($conn, "SELECT id FROM lop_hoc_phan WHERE mon_hoc_id = $id"));

if ($so_lhp > 0) {
    dat_thong_bao("Không thể xoá: môn học đã được mở $so_lhp lớp học phần.", 'danger');
} else {
    mysqli_query($conn, "DELETE FROM mon_hoc WHERE id = $id");
    dat_thong_bao('Đã xoá môn học.');
}
chuyen_trang('mon_hoc/index.php');
