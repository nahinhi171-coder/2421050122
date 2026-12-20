<?php
require_once 'includes/functions.php';

// Đã đăng nhập rồi thì về trang chủ
if (isset($_SESSION['tai_khoan'])) {
    chuyen_trang('index.php');
}

$loi = '';
$ten_dang_nhap = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $ten_dang_nhap = trim($_POST['ten_dang_nhap']);
    $mat_khau = $_POST['mat_khau'];

    if ($ten_dang_nhap == '' || $mat_khau == '') {
        $loi = 'Vui lòng nhập đầy đủ tên đăng nhập và mật khẩu.';
    } else {
        // Lấy tài khoản kèm họ tên của sinh viên / giảng viên
        $sql = "SELECT tk.*, sv.ho_ten AS ten_sv, gv.ho_ten AS ten_gv
                FROM tai_khoan tk
                LEFT JOIN sinh_vien sv ON tk.sinh_vien_id = sv.id
                LEFT JOIN giang_vien gv ON tk.giang_vien_id = gv.id
                WHERE tk.ten_dang_nhap = '" . lam_sach($ten_dang_nhap) . "'";
        $result = mysqli_query($conn, $sql);
        $row = mysqli_fetch_assoc($result);

        if ($row && password_verify($mat_khau, $row['mat_khau'])) {
            $ho_ten = 'Quản trị viên';
            if ($row['vai_tro'] == 'sinh_vien') $ho_ten = $row['ten_sv'];
            if ($row['vai_tro'] == 'giang_vien') $ho_ten = $row['ten_gv'];

            // Lưu thông tin đăng nhập vào session
            $_SESSION['tai_khoan'] = array(
                'id' => $row['id'],
                'ten_dang_nhap' => $row['ten_dang_nhap'],
                'vai_tro' => $row['vai_tro'],
                'ho_ten' => $ho_ten,
                'sinh_vien_id' => $row['sinh_vien_id'],
                'giang_vien_id' => $row['giang_vien_id'],
            );
            chuyen_trang('index.php');
        } else {
            $loi = 'Tên đăng nhập hoặc mật khẩu không đúng.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đăng nhập - Quản lý điểm sinh viên</title>
    <link rel="stylesheet" href="assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="assets/css/bootstrap-icons.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<div class="login-page">
    <div class="login-box">
        <div class="logo"><i class="bi bi-mortarboard-fill"></i></div>
        <h4 class="text-center mb-1">Quản lý điểm sinh viên</h4>
        <p class="text-center text-muted mb-4">Đăng nhập để tiếp tục</p>

        <?php if ($loi != '') { ?>
            <div class="alert alert-danger py-2"><?php echo e($loi); ?></div>
        <?php } ?>

        <form method="post">
            <div class="mb-3">
                <label class="form-label">Tên đăng nhập</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-person"></i></span>
                    <input type="text" name="ten_dang_nhap" class="form-control" value="<?php echo e($ten_dang_nhap); ?>" placeholder="Mã SV / mã GV / admin" autofocus>
                </div>
            </div>
            <div class="mb-3">
                <label class="form-label">Mật khẩu</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-lock"></i></span>
                    <input type="password" name="mat_khau" class="form-control" placeholder="Mật khẩu">
                </div>
            </div>
            <button type="submit" class="btn btn-primary w-100">
                <i class="bi bi-box-arrow-in-right"></i> Đăng nhập
            </button>
        </form>

        <div class="text-muted small mt-4 border-top pt-3">
            <b>Tài khoản dùng thử</b> (mật khẩu: 123456)<br>
            Admin: <code>admin</code> &nbsp;|&nbsp; Giảng viên: <code>gv001</code><br>
            Sinh viên: <code>23010001</code>
        </div>
    </div>
</div>
</body>
</html>
