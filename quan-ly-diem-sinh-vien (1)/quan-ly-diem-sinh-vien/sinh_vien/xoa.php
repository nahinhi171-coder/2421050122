<?php
require_once '../includes/functions.php';
kiem_tra_quyen(array('admin'));

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// Bảng diem và tai_khoan có ON DELETE CASCADE
// nên khi xoá sinh viên thì điểm và tài khoản của sinh viên đó cũng tự động bị xoá
mysqli_query($conn, "DELETE FROM sinh_vien WHERE id = $id");

if (mysqli_affected_rows($conn) > 0) {
    dat_thong_bao('Đã xoá sinh viên (kèm điểm và tài khoản).');
} else {
    dat_thong_bao('Không tìm thấy sinh viên cần xoá.', 'danger');
}
chuyen_trang('sinh_vien/index.php');
