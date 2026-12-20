<?php
require_once '../includes/functions.php';
kiem_tra_quyen(array('admin'));

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$sv = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM sinh_vien WHERE id = $id"));
if (!$sv) {
    dat_thong_bao('Không tìm thấy sinh viên!', 'danger');
    chuyen_trang('sinh_vien/index.php');
}

$loi = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $cac_truong = array('ma_sv', 'ho_ten', 'ngay_sinh', 'gioi_tinh', 'email', 'so_dien_thoai', 'dia_chi', 'lop_id');
    foreach ($cac_truong as $key) {
        $sv[$key] = isset($_POST[$key]) ? trim($_POST[$key]) : '';
    }
    $sv['lop_id'] = (int)$sv['lop_id'];

    if ($sv['ma_sv'] == '' || $sv['ho_ten'] == '' || $sv['lop_id'] == 0) {
        $loi = 'Vui lòng nhập mã SV, họ tên và chọn lớp.';
    } elseif ($sv['email'] != '' && !filter_var($sv['email'], FILTER_VALIDATE_EMAIL)) {
        $loi = 'Email không hợp lệ.';
    } else {
        $ma_sv = lam_sach($sv['ma_sv']);
        $check1 = mysqli_query($conn, "SELECT id FROM sinh_vien WHERE ma_sv = '$ma_sv' AND id != $id");
        $check2 = mysqli_query($conn, "SELECT id FROM tai_khoan WHERE ten_dang_nhap = '$ma_sv' AND (sinh_vien_id IS NULL OR sinh_vien_id != $id)");
        if (mysqli_num_rows($check1) > 0 || mysqli_num_rows($check2) > 0) {
            $loi = 'Mã sinh viên đã tồn tại.';
        } else {
            $ngay_sinh = $sv['ngay_sinh'] == '' ? 'NULL' : "'" . lam_sach($sv['ngay_sinh']) . "'";
            $sql = "UPDATE sinh_vien SET
                        ma_sv = '$ma_sv',
                        ho_ten = '" . lam_sach($sv['ho_ten']) . "',
                        ngay_sinh = $ngay_sinh,
                        gioi_tinh = '" . lam_sach($sv['gioi_tinh']) . "',
                        email = '" . lam_sach($sv['email']) . "',
                        so_dien_thoai = '" . lam_sach($sv['so_dien_thoai']) . "',
                        dia_chi = '" . lam_sach($sv['dia_chi']) . "',
                        lop_id = " . $sv['lop_id'] . "
                    WHERE id = $id";
            mysqli_query($conn, $sql);

            // Đổi mã SV thì đổi luôn tên đăng nhập
            mysqli_query($conn, "UPDATE tai_khoan SET ten_dang_nhap = '$ma_sv' WHERE sinh_vien_id = $id");

            dat_thong_bao('Cập nhật sinh viên thành công!');
            chuyen_trang('sinh_vien/index.php');
        }
    }
}

$ds_lop = mysqli_query($conn, "SELECT * FROM lop ORDER BY ma_lop");

$tieu_de = 'Sửa sinh viên';
$menu = 'sinh_vien';
include '../includes/header.php';
?>

<div class="card" style="max-width: 800px;">
    <div class="card-header"><i class="bi bi-pencil"></i> Sửa thông tin sinh viên</div>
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
            <button type="submit" class="btn btn-primary"><i class="bi bi-save"></i> Cập nhật</button>
            <a href="index.php" class="btn btn-secondary">Quay lại</a>
        </form>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
