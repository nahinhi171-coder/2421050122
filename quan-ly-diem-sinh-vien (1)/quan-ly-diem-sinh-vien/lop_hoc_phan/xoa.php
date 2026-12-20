<?php
require_once '../includes/functions.php';
kiem_tra_quyen(array('admin'));

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// Không cho xoá lớp học phần đã có sinh viên được nhập điểm
$co_diem = mysqli_num_rows(mysqli_query($conn, "SELECT id FROM diem WHERE lop_hoc_phan_id = $id AND (diem_cc IS NOT NULL OR diem_gk IS NOT NULL OR diem_ck IS NOT NULL)"));

if ($co_diem > 0) {
    dat_thong_bao('Không thể xoá: lớp học phần đã có điểm của sinh viên.', 'danger');
} else {
    // Danh sách sinh viên trong lớp (bảng diem) sẽ tự xoá theo (ON DELETE CASCADE)
    mysqli_query($conn, "DELETE FROM lop_hoc_phan WHERE id = $id");
    dat_thong_bao('Đã xoá lớp học phần.');
}
chuyen_trang('lop_hoc_phan/index.php');
