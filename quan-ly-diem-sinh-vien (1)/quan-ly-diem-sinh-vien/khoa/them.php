<?php
require_once '../includes/functions.php';
kiem_tra_quyen(array('admin'));

$loi = '';
$ma_khoa = '';
$ten_khoa = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $ma_khoa = trim($_POST['ma_khoa']);
    $ten_khoa = trim($_POST['ten_khoa']);

    if ($ma_khoa == '' || $ten_khoa == '') {
        $loi = 'Vui lòng nhập đầy đủ thông tin.';
    } else {
        // Kiểm tra trùng mã khoa
        $check = mysqli_query($conn, "SELECT id FROM khoa WHERE ma_khoa = '" . lam_sach($ma_khoa) . "'");
        if (mysqli_num_rows($check) > 0) {
            $loi = 'Mã khoa đã tồn tại.';
        } else {
            $sql = "INSERT INTO khoa (ma_khoa, ten_khoa) VALUES ('" . lam_sach($ma_khoa) . "', '" . lam_sach($ten_khoa) . "')";
            mysqli_query($conn, $sql);
            dat_thong_bao('Thêm khoa thành công!');
            chuyen_trang('khoa/index.php');
        }
    }
}

$tieu_de = 'Thêm khoa';
$menu = 'khoa';
include '../includes/header.php';
?>

<div class="card" style="max-width: 600px;">
    <div class="card-header"><i class="bi bi-plus-lg"></i> Thêm khoa mới</div>
    <div class="card-body">
        <?php if ($loi != '') { ?>
            <div class="alert alert-danger"><?php echo e($loi); ?></div>
        <?php } ?>
        <form method="post">
            <div class="mb-3">
                <label class="form-label">Mã khoa <span class="text-danger">*</span></label>
                <input type="text" name="ma_khoa" class="form-control" value="<?php echo e($ma_khoa); ?>" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Tên khoa <span class="text-danger">*</span></label>
                <input type="text" name="ten_khoa" class="form-control" value="<?php echo e($ten_khoa); ?>" required>
            </div>
            <button type="submit" class="btn btn-primary"><i class="bi bi-save"></i> Lưu</button>
            <a href="index.php" class="btn btn-secondary">Quay lại</a>
        </form>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
