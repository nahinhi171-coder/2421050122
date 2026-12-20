<?php
require_once '../includes/functions.php';
kiem_tra_quyen(array('admin'));

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$gv = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM giang_vien WHERE id = $id"));
if (!$gv) {
    dat_thong_bao('Không tìm thấy giảng viên!', 'danger');
    chuyen_trang('giang_vien/index.php');
}

$loi = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $cac_truong = array('ma_gv', 'ho_ten', 'gioi_tinh', 'email', 'so_dien_thoai', 'khoa_id');
    foreach ($cac_truong as $key) {
        $gv[$key] = isset($_POST[$key]) ? trim($_POST[$key]) : '';
    }
    $gv['khoa_id'] = (int)$gv['khoa_id'];

    if ($gv['ma_gv'] == '' || $gv['ho_ten'] == '' || $gv['khoa_id'] == 0) {
        $loi = 'Vui lòng nhập mã GV, họ tên và chọn khoa.';
    } elseif ($gv['email'] != '' && !filter_var($gv['email'], FILTER_VALIDATE_EMAIL)) {
        $loi = 'Email không hợp lệ.';
    } else {
        $ma_gv = lam_sach($gv['ma_gv']);
        $ten_dang_nhap = strtolower($ma_gv);
        $check1 = mysqli_query($conn, "SELECT id FROM giang_vien WHERE ma_gv = '$ma_gv' AND id != $id");
        $check2 = mysqli_query($conn, "SELECT id FROM tai_khoan WHERE ten_dang_nhap = '$ten_dang_nhap' AND (giang_vien_id IS NULL OR giang_vien_id != $id)");
        if (mysqli_num_rows($check1) > 0 || mysqli_num_rows($check2) > 0) {
            $loi = 'Mã giảng viên đã tồn tại.';
        } else {
            $sql = "UPDATE giang_vien SET
                        ma_gv = '$ma_gv',
                        ho_ten = '" . lam_sach($gv['ho_ten']) . "',
                        gioi_tinh = '" . lam_sach($gv['gioi_tinh']) . "',
                        email = '" . lam_sach($gv['email']) . "',
                        so_dien_thoai = '" . lam_sach($gv['so_dien_thoai']) . "',
                        khoa_id = " . $gv['khoa_id'] . "
                    WHERE id = $id";
            mysqli_query($conn, $sql);
            mysqli_query($conn, "UPDATE tai_khoan SET ten_dang_nhap = '$ten_dang_nhap' WHERE giang_vien_id = $id");

            dat_thong_bao('Cập nhật giảng viên thành công!');
            chuyen_trang('giang_vien/index.php');
        }
    }
}

$ds_khoa = mysqli_query($conn, "SELECT * FROM khoa ORDER BY ten_khoa");

$tieu_de = 'Sửa giảng viên';
$menu = 'giang_vien';
include '../includes/header.php';
?>

<div class="card" style="max-width: 800px;">
    <div class="card-header"><i class="bi bi-pencil"></i> Sửa thông tin giảng viên</div>
    <div class="card-body">
        <?php if ($loi != '') { ?>
            <div class="alert alert-danger"><?php echo e($loi); ?></div>
        <?php } ?>
        <form method="post">
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Mã giảng viên <span class="text-danger">*</span></label>
                    <input type="text" name="ma_gv" class="form-control" value="<?php echo e($gv['ma_gv']); ?>" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Họ tên <span class="text-danger">*</span></label>
                    <input type="text" name="ho_ten" class="form-control" value="<?php echo e($gv['ho_ten']); ?>" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Giới tính</label>
                    <select name="gioi_tinh" class="form-select">
                        <option value="Nam" <?php echo $gv['gioi_tinh'] == 'Nam' ? 'selected' : ''; ?>>Nam</option>
                        <option value="Nữ" <?php echo $gv['gioi_tinh'] == 'Nữ' ? 'selected' : ''; ?>>Nữ</option>
                    </select>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Khoa <span class="text-danger">*</span></label>
                    <select name="khoa_id" class="form-select" required>
                        <?php while ($k = mysqli_fetch_assoc($ds_khoa)) { ?>
                            <option value="<?php echo $k['id']; ?>" <?php echo $gv['khoa_id'] == $k['id'] ? 'selected' : ''; ?>><?php echo e($k['ten_khoa']); ?></option>
                        <?php } ?>
                    </select>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" class="form-control" value="<?php echo e($gv['email']); ?>">
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Số điện thoại</label>
                    <input type="text" name="so_dien_thoai" class="form-control" value="<?php echo e($gv['so_dien_thoai']); ?>">
                </div>
            </div>
            <button type="submit" class="btn btn-primary"><i class="bi bi-save"></i> Cập nhật</button>
            <a href="index.php" class="btn btn-secondary">Quay lại</a>
        </form>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
