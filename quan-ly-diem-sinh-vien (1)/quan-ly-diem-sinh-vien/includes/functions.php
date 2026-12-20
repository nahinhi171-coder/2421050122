<?php
// File chứa các hàm dùng chung cho toàn bộ website
session_start();
require_once __DIR__ . '/../config/database.php';

// Hiển thị chuỗi an toàn ra HTML (chống XSS)
function e($str)
{
    return htmlspecialchars((string)$str, ENT_QUOTES, 'UTF-8');
}

// Làm sạch dữ liệu trước khi đưa vào câu SQL
function lam_sach($str)
{
    global $conn;
    return mysqli_real_escape_string($conn, trim($str));
}

// Chuyển hướng trang
function chuyen_trang($url)
{
    header('Location: ' . BASE_URL . $url);
    exit;
}

// Lưu thông báo để hiển thị ở trang tiếp theo
function dat_thong_bao($noi_dung, $loai = 'success')
{
    $_SESSION['thong_bao'] = array('noi_dung' => $noi_dung, 'loai' => $loai);
}

// Hiển thị thông báo (nếu có) rồi xoá đi
function hien_thong_bao()
{
    if (isset($_SESSION['thong_bao'])) {
        $tb = $_SESSION['thong_bao'];
        echo '<div class="alert alert-' . $tb['loai'] . ' alert-dismissible fade show">'
            . e($tb['noi_dung'])
            . '<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>';
        unset($_SESSION['thong_bao']);
    }
}

// Kiểm tra đã đăng nhập chưa và có đúng vai trò được phép không
// Ví dụ: kiem_tra_quyen(array('admin', 'giang_vien'));
function kiem_tra_quyen($cac_vai_tro = array())
{
    if (!isset($_SESSION['tai_khoan'])) {
        chuyen_trang('login.php');
    }
    if (count($cac_vai_tro) > 0 && !in_array($_SESSION['tai_khoan']['vai_tro'], $cac_vai_tro)) {
        dat_thong_bao('Bạn không có quyền truy cập chức năng này!', 'danger');
        chuyen_trang('index.php');
    }
}

// Lấy vai trò của người đang đăng nhập
function vai_tro()
{
    return isset($_SESSION['tai_khoan']) ? $_SESSION['tai_khoan']['vai_tro'] : '';
}

// Tên hiển thị của vai trò
function ten_vai_tro($vai_tro)
{
    if ($vai_tro == 'admin') return 'Quản trị viên';
    if ($vai_tro == 'giang_vien') return 'Giảng viên';
    return 'Sinh viên';
}

// ================== CÁC HÀM VỀ ĐIỂM ==================
// Quy chế: Chuyên cần 10% + Giữa kỳ 30% + Cuối kỳ 60%

function tinh_diem_tong_ket($cc, $gk, $ck)
{
    if ($cc === null || $gk === null || $ck === null) {
        return null;
    }
    return round($cc * 0.1 + $gk * 0.3 + $ck * 0.6, 1);
}

// Đổi điểm hệ 10 sang điểm chữ
function diem_chu($diem)
{
    if ($diem === null) return null;
    if ($diem >= 8.5) return 'A';
    if ($diem >= 8.0) return 'B+';
    if ($diem >= 7.0) return 'B';
    if ($diem >= 6.5) return 'C+';
    if ($diem >= 5.5) return 'C';
    if ($diem >= 5.0) return 'D+';
    if ($diem >= 4.0) return 'D';
    return 'F';
}

// Đổi điểm chữ sang điểm hệ 4
function diem_he_4($diem_chu)
{
    $bang = array('A' => 4, 'B+' => 3.5, 'B' => 3, 'C+' => 2.5, 'C' => 2, 'D+' => 1.5, 'D' => 1, 'F' => 0);
    return isset($bang[$diem_chu]) ? $bang[$diem_chu] : 0;
}

// Xếp loại học lực theo điểm trung bình hệ 4
function xep_loai($gpa)
{
    if ($gpa === null) return 'Chưa có';
    if ($gpa >= 3.6) return 'Xuất sắc';
    if ($gpa >= 3.2) return 'Giỏi';
    if ($gpa >= 2.5) return 'Khá';
    if ($gpa >= 2.0) return 'Trung bình';
    return 'Yếu';
}

// Màu badge cho điểm chữ
function mau_diem_chu($chu)
{
    if ($chu == 'A' || $chu == 'B+') return 'success';
    if ($chu == 'B' || $chu == 'C+') return 'primary';
    if ($chu == 'C' || $chu == 'D+' || $chu == 'D') return 'warning';
    if ($chu == 'F') return 'danger';
    return 'secondary';
}

// Hiển thị điểm (null thì hiện dấu -)
function hien_diem($diem)
{
    return $diem === null ? '-' : number_format($diem, 1);
}

// Kiểm tra điểm nhập vào: trả về null nếu bỏ trống, false nếu sai, số nếu hợp lệ
function doc_diem($gia_tri)
{
    $gia_tri = str_replace(',', '.', trim($gia_tri));
    if ($gia_tri === '') return null;
    if (!is_numeric($gia_tri) || $gia_tri < 0 || $gia_tri > 10) return false;
    return round((float)$gia_tri, 1);
}

// Tính điểm trung bình tích luỹ hệ 4 của 1 sinh viên (có thể lọc theo học kỳ)
function tinh_gpa($sinh_vien_id, $hoc_ky_id = 0)
{
    global $conn;
    $sql = "SELECT d.diem_chu, m.so_tin_chi
            FROM diem d
            JOIN lop_hoc_phan l ON d.lop_hoc_phan_id = l.id
            JOIN mon_hoc m ON l.mon_hoc_id = m.id
            WHERE d.sinh_vien_id = " . (int)$sinh_vien_id . " AND d.diem_chu IS NOT NULL";
    if ($hoc_ky_id > 0) {
        $sql .= " AND l.hoc_ky_id = " . (int)$hoc_ky_id;
    }
    $result = mysqli_query($conn, $sql);

    $tong_diem = 0;
    $tong_tin_chi = 0;
    $tin_chi_dat = 0;
    while ($row = mysqli_fetch_assoc($result)) {
        $tong_diem += diem_he_4($row['diem_chu']) * $row['so_tin_chi'];
        $tong_tin_chi += $row['so_tin_chi'];
        if ($row['diem_chu'] != 'F') {
            $tin_chi_dat += $row['so_tin_chi'];
        }
    }

    return array(
        'gpa' => $tong_tin_chi > 0 ? round($tong_diem / $tong_tin_chi, 2) : null,
        'tong_tin_chi' => $tong_tin_chi,
        'tin_chi_dat' => $tin_chi_dat,
    );
}
