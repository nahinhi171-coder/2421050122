<?php
require_once '../includes/functions.php';
kiem_tra_quyen(array('admin'));

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$khoa = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM khoa WHERE id = $id"));
if (!$khoa) {
    dat_thong_bao('Không tìm thấy khoa!', 'danger');
    chuyen_trang('khoa/index.php');
}

$loi = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $khoa['ma_khoa'] = trim($_POST['ma_khoa']);
    $khoa['ten_khoa'] = trim($_POST['ten_khoa']);

    if ($khoa['ma_khoa'] == '' || $khoa['ten_khoa'] == '') {
        $loi = 'Vui lòng nhập đầy đủ thông tin.';
    } else {
        // Mã khoa không được trùng với khoa khác
        $check = mysqli_query($conn, "SELECT id FROM khoa WHERE ma_khoa = '" . lam_sach($khoa['ma_khoa']) . "' AND id != $id");
        if (mysqli_num_rows($check) > 0) {
            $loi = 'Mã khoa đã tồn tại.';
        } else {
            $sql = "UPDATE khoa SET
                        ma_khoa = '" . lam_sach($khoa['ma_khoa']) . "',
                        ten_khoa = '" . lam_sach($khoa['ten_khoa']) . "'
                    WHERE id = $id";
            mysqli_query($conn, $sql);
            dat_thong_bao('Cập nhật khoa thành công!');
            chuyen_trang('khoa/index.php');
        }
    }
}

$tieu_de = 'Sửa khoa';
$menu = 'khoa';
include '../includes/header.php';
?>

<div class="card" style="max-width: 600px;">
    <div class="card-header"><i class="bi bi-pencil"></i> Sửa thông tin khoa</div>
    <div class="card-body">
        <?php if ($loi != '') { ?>
            <div class="alert alert-danger"><?php echo e($loi); ?></div>
        <?php } ?>
        <form method="post">
            <div class="mb-3">
                <label class="form-label">Mã khoa <span class="text-danger">*</span></label>
                <input type="text" name="ma_khoa" class="form-control" value="<?php echo e($khoa['ma_khoa']); ?>" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Tên khoa <span class="text-danger">*</span></label>
                <input type="text" name="ten_khoa" class="form-control" value="<?php echo e($khoa['ten_khoa']); ?>" required>
            </div>
            <button type="submit" class="btn btn-primary"><i class="bi bi-save"></i> Cập nhật</button>
            <a href="index.php" class="btn btn-secondary">Quay lại</a>
        </form>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
