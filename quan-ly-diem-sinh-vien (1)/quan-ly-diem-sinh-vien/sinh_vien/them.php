<?php
require_once '../includes/functions.php';
kiem_tra_quyen(array('admin'));

$loi = '';
$sv = array(
    'ma_sv' => '', 'ho_ten' => '', 'ngay_sinh' => '', 'gioi_tinh' => 'Nam',
    'email' => '', 'so_dien_thoai' => '', 'dia_chi' => '', 'lop_id' => 0,
);

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Lấy dữ liệu từ form
    foreach ($sv as $key => $value) {
        $sv[$key] = isset($_POST[$key]) ? trim($_POST[$key]) : '';
    }
    $sv['lop_id'] = (int)$sv['lop_id'];

    // Kiểm tra dữ liệu
    if ($sv['ma_sv'] == '' || $sv['ho_ten'] == '' || $sv['lop_id'] == 0) {
        $loi = 'Vui lòng nhập mã SV, họ tên và chọn lớp.';
    } elseif ($sv['email'] != '' && !filter_var($sv['email'], FILTER_VALIDATE_EMAIL)) {
        $loi = 'Email không hợp lệ.';
    } else {
        $ma_sv = lam_sach($sv['ma_sv']);
        $check1 = mysqli_query($conn, "SELECT id FROM sinh_vien WHERE ma_sv = '$ma_sv'");
        $check2 = mysqli_query($conn, "SELECT id FROM tai_khoan WHERE ten_dang_nhap = '$ma_sv'");
        if (mysqli_num_rows($check1) > 0 || mysqli_num_rows($check2) > 0) {
            $loi = 'Mã sinh viên đã tồn tại.';
        } else {
            $ngay_sinh = $sv['ngay_sinh'] == '' ? 'NULL' : "'" . lam_sach($sv['ngay_sinh']) . "'";
            $sql = "INSERT INTO sinh_vien (ma_sv, ho_ten, ngay_sinh, gioi_tinh, email, so_dien_thoai, dia_chi, lop_id) VALUES (
                        '$ma_sv',
                        '" . lam_sach($sv['ho_ten']) . "',
                        $ngay_sinh,
                        '" . lam_sach($sv['gioi_tinh']) . "',
                        '" . lam_sach($sv['email']) . "',
                        '" . lam_sach($sv['so_dien_thoai']) . "',
                        '" . lam_sach($sv['dia_chi']) . "',
                        " . $sv['lop_id'] . ")";
            mysqli_query($conn, $sql);
            $sv_id = mysqli_insert_id($conn);

            // Tự động tạo tài khoản cho sinh viên: tên đăng nhập = mã SV, mật khẩu = 123456
            $mat_khau = password_hash('123456', PASSWORD_DEFAULT);
            mysqli_query($conn, "INSERT INTO tai_khoan (ten_dang_nhap, mat_khau, vai_tro, sinh_vien_id)
                                 VALUES ('$ma_sv', '$mat_khau', 'sinh_vien', $sv_id)");

            dat_thong_bao('Thêm sinh viên thành công! Tài khoản: ' . $sv['ma_sv'] . ' / 123456');
            chuyen_trang('sinh_vien/index.php');
        }
    }
}

$ds_lop = mysqli_query($conn, "SELECT * FROM lop ORDER BY ma_lop");

$tieu_de = 'Thêm sinh viên';
$menu = 'sinh_vien';
include '../includes/header.php';
?>

<div class="card" style="max-width: 800px;">
    <div class="card-header"><i class="bi bi-plus-lg"></i> Thêm sinh viên mới</div>
    <div class="card-body">
        <?php if ($loi != '') { ?>
            <div class="alert alert-danger"><?php echo e($loi); ?></div>
        <?php } ?>
        <form method="post">
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Mã sinh viên <span class="text-danger">*</span></label>
                    <input type="text" name="ma_sv" class="form-control" value="<?php echo e($sv['ma_sv']); ?>" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Họ tên <span class="text-danger">*</span></label>
                    <input type="text" name="ho_ten" class="form-control" value="<?php echo e($sv['ho_ten']); ?>" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Ngày sinh</label>
                    <input type="date" name="ngay_sinh" class="form-control" value="<?php echo e($sv['ngay_sinh']); ?>">
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Giới tính</label>
                    <select name="gioi_tinh" class="form-select">
                        <option value="Nam" <?php echo $sv['gioi_tinh'] == 'Nam' ? 'selected' : ''; ?>>Nam</option>
                        <option value="Nữ" <?php echo $sv['gioi_tinh'] == 'Nữ' ? 'selected' : ''; ?>>Nữ</option>
                    </select>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" class="form-control" value="<?php echo e($sv['email']); ?>">
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Số điện thoại</label>
                    <input type="text" name="so_dien_thoai" class="form-control" value="<?php echo e($sv['so_dien_thoai']); ?>">
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Lớp <span class="text-danger">*</span></label>
                    <select name="lop_id" class="form-select" required>
                        <option value="">-- Chọn lớp --</option>
                        <?php while ($l = mysqli_fetch_assoc($ds_lop)) { ?>
                            <option value="<?php echo $l['id']; ?>" <?php echo $sv['lop_id'] == $l['id'] ? 'selected' : ''; ?>><?php echo e($l['ma_lop'] . ' - ' . $l['ten_lop']); ?></option>
                        <?php } ?>
                    </select>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Địa chỉ</label>
                    <input type="text" name="dia_chi" class="form-control" value="<?php echo e($sv['dia_chi']); ?>">
                </div>
            </div>
            <p class="text-muted small">* Hệ thống sẽ tự tạo tài khoản đăng nhập: tên đăng nhập là mã sinh viên, mật khẩu mặc định 123456.</p>
            <button type="submit" class="btn btn-primary"><i class="bi bi-save"></i> Lưu</button>
            <a href="index.php" class="btn btn-secondary">Quay lại</a>
        </form>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
