<?php
require_once '../includes/functions.php';
kiem_tra_quyen(array('admin'));

$loi = '';
$ten_hoc_ky = 'Học kỳ 1';
$nam_hoc = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $ten_hoc_ky = trim($_POST['ten_hoc_ky']);
    $nam_hoc = trim($_POST['nam_hoc']);

    // Năm học phải có dạng 2025-2026
    if (!preg_match('/^\d{4}-\d{4}$/', $nam_hoc)) {
        $loi = 'Năm học phải có dạng YYYY-YYYY, ví dụ 2025-2026.';
    } else {
        $check = mysqli_query($conn, "SELECT id FROM hoc_ky WHERE ten_hoc_ky = '" . lam_sach($ten_hoc_ky) . "' AND nam_hoc = '" . lam_sach($nam_hoc) . "'");
        if (mysqli_num_rows($check) > 0) {
            $loi = 'Học kỳ này đã tồn tại.';
        } else {
            mysqli_query($conn, "INSERT INTO hoc_ky (ten_hoc_ky, nam_hoc) VALUES ('" . lam_sach($ten_hoc_ky) . "', '" . lam_sach($nam_hoc) . "')");
            dat_thong_bao('Thêm học kỳ thành công!');
            chuyen_trang('hoc_ky/index.php');
        }
    }
}

$tieu_de = 'Thêm học kỳ';
$menu = 'hoc_ky';
include '../includes/header.php';
?>

<div class="card" style="max-width: 600px;">
    <div class="card-header"><i class="bi bi-plus-lg"></i> Thêm học kỳ mới</div>
    <div class="card-body">
        <?php if ($loi != '') { ?>
            <div class="alert alert-danger"><?php echo e($loi); ?></div>
        <?php } ?>
        <form method="post">
            <div class="mb-3">
                <label class="form-label">Học kỳ</label>
                <select name="ten_hoc_ky" class="form-select">
                    <?php foreach (array('Học kỳ 1', 'Học kỳ 2', 'Học kỳ hè') as $ten) { ?>
                        <option <?php echo $ten_hoc_ky == $ten ? 'selected' : ''; ?>><?php echo $ten; ?></option>
                    <?php } ?>
                </select>
            </div>
            <div class="mb-3">
                <label class="form-label">Năm học <span class="text-danger">*</span></label>
                <input type="text" name="nam_hoc" class="form-control" value="<?php echo e($nam_hoc); ?>" placeholder="VD: 2025-2026" required>
            </div>
            <button type="submit" class="btn btn-primary"><i class="bi bi-save"></i> Lưu</button>
            <a href="index.php" class="btn btn-secondary">Quay lại</a>
        </form>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
