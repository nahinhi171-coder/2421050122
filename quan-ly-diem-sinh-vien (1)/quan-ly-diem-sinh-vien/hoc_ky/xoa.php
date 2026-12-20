<?php
require_once '../includes/functions.php';
kiem_tra_quyen(array('admin'));

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

$so_lhp = mysqli_num_rows(mysqli_query($conn, "SELECT id FROM lop_hoc_phan WHERE hoc_ky_id = $id"));

if ($so_lhp > 0) {
    dat_thong_bao("Không thể xoá: học kỳ đang có $so_lhp lớp học phần.", 'danger');
} else {
    mysqli_query($conn, "DELETE FROM hoc_ky WHERE id = $id");
    dat_thong_bao('Đã xoá học kỳ.');
}
chuyen_trang('hoc_ky/index.php');
