<?php
require_once '../includes/functions.php';
kiem_tra_quyen(array('admin'));

$loi = '';
$lop = array('ma_lop' => '', 'ten_lop' => '', 'khoa_id' => 0, 'khoa_hoc' => '');

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $lop['ma_lop'] = trim($_POST['ma_lop']);
    $lop['ten_lop'] = trim($_POST['ten_lop']);
    $lop['khoa_id'] = (int)$_POST['khoa_id'];
    $lop['khoa_hoc'] = trim($_POST['khoa_hoc']);

    if ($lop['ma_lop'] == '' || $lop['ten_lop'] == '' || $lop['khoa_id'] == 0) {
        $loi = 'Vui lòng nhập đầy đủ thông tin bắt buộc.';
    } else {
        $check = mysqli_query($conn, "SELECT id FROM lop WHERE ma_lop = '" . lam_sach($lop['ma_lop']) . "'");
        if (mysqli_num_rows($check) > 0) {
            $loi = 'Mã lớp đã tồn tại.';
        } else {
            $sql = "INSERT INTO lop (ma_lop, ten_lop, khoa_id, khoa_hoc) VALUES (
                        '" . lam_sach($lop['ma_lop']) . "',
                        '" . lam_sach($lop['ten_lop']) . "',
                        " . $lop['khoa_id'] . ",
                        '" . lam_sach($lop['khoa_hoc']) . "')";
            mysqli_query($conn, $sql);
            dat_thong_bao('Thêm lớp thành công!');
            chuyen_trang('lop/index.php');
        }
    }
}

$ds_khoa = mysqli_query($conn, "SELECT * FROM khoa ORDER BY ten_khoa");

$tieu_de = 'Thêm lớp';
$menu = 'lop';
include '../includes/header.php';
?>

<div class="card" style="max-width: 600px;">
    <div class="card-header"><i class="bi bi-plus-lg"></i> Thêm lớp mới</div>
    <div class="card-body">
        <?php if ($loi != '') { ?>
            <div class="alert alert-danger"><?php echo e($loi); ?></div>
        <?php } ?>
        <form method="post">
            <div class="mb-3">
                <label class="form-label">Mã lớp <span class="text-danger">*</span></label>
                <input type="text" name="ma_lop" class="form-control" value="<?php echo e($lop['ma_lop']); ?>" placeholder="VD: DHCNTT18A" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Tên lớp <span class="text-danger">*</span></label>
                <input type="text" name="ten_lop" class="form-control" value="<?php echo e($lop['ten_lop']); ?>" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Khoa <span class="text-danger">*</span></label>
                <select name="khoa_id" class="form-select" required>
                    <option value="">-- Chọn khoa --</option>
                    <?php while ($k = mysqli_fetch_assoc($ds_khoa)) { ?>
                        <option value="<?php echo $k['id']; ?>" <?php echo $lop['khoa_id'] == $k['id'] ? 'selected' : ''; ?>><?php echo e($k['ten_khoa']); ?></option>
                    <?php } ?>
                </select>
            </div>
            <div class="mb-3">
                <label class="form-label">Khoá học</label>
                <input type="text" name="khoa_hoc" class="form-control" value="<?php echo e($lop['khoa_hoc']); ?>" placeholder="VD: 2024-2028">
            </div>
            <button type="submit" class="btn btn-primary"><i class="bi bi-save"></i> Lưu</button>
            <a href="index.php" class="btn btn-secondary">Quay lại</a>
        </form>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
