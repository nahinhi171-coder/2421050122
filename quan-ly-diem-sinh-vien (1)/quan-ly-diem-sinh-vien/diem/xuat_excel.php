<?php
// Xuất bảng điểm của 1 lớp học phần ra file CSV (mở được bằng Excel)
require_once '../includes/functions.php';
kiem_tra_quyen(array('admin', 'giang_vien'));

$lhp_id = isset($_GET['lhp_id']) ? (int)$_GET['lhp_id'] : 0;
$lhp = mysqli_fetch_assoc(mysqli_query($conn, "SELECT lhp.*, m.ten_mon FROM lop_hoc_phan lhp JOIN mon_hoc m ON lhp.mon_hoc_id = m.id WHERE lhp.id = $lhp_id"));

if (!$lhp || (vai_tro() == 'giang_vien' && $lhp['giang_vien_id'] != $_SESSION['tai_khoan']['giang_vien_id'])) {
    dat_thong_bao('Không thể xuất bảng điểm lớp này!', 'danger');
    chuyen_trang('lop_hoc_phan/index.php');
}

$result = mysqli_query($conn, "SELECT d.*, sv.ma_sv, sv.ho_ten, l.ma_lop
                               FROM diem d
                               JOIN sinh_vien sv ON d.sinh_vien_id = sv.id
                               JOIN lop l ON sv.lop_id = l.id
                               WHERE d.lop_hoc_phan_id = $lhp_id
                               ORDER BY sv.ma_sv");

// Báo cho trình duyệt biết đây là file tải về
header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename="bang_diem_' . $lhp['ma_lhp'] . '.csv"');

$file = fopen('php://output', 'w');
fwrite($file, "\xEF\xBB\xBF"); // BOM để Excel hiển thị đúng tiếng Việt

fputcsv($file, array('BẢNG ĐIỂM LỚP HỌC PHẦN ' . $lhp['ma_lhp'] . ' - ' . $lhp['ten_mon']));
fputcsv($file, array('STT', 'Mã SV', 'Họ tên', 'Lớp', 'Chuyên cần', 'Giữa kỳ', 'Cuối kỳ', 'Tổng kết', 'Điểm chữ'));

$stt = 1;
while ($row = mysqli_fetch_assoc($result)) {
    fputcsv($file, array(
        $stt++,
        $row['ma_sv'],
        $row['ho_ten'],
        $row['ma_lop'],
        $row['diem_cc'],
        $row['diem_gk'],
        $row['diem_ck'],
        $row['diem_tong_ket'],
        $row['diem_chu'],
    ));
}
fclose($file);
