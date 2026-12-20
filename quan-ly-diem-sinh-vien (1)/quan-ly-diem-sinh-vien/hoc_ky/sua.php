<?php
require_once '../includes/functions.php';
kiem_tra_quyen(array('admin'));

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$hk = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM hoc_ky WHERE id = $id"));
if (!$hk) {
    dat_thong_bao('Không tìm thấy học kỳ!', 'danger');
    chuyen_trang('hoc_ky/index.php');
}

$loi = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $hk['ten_hoc_ky'] = trim($_POST['ten_hoc_ky']);
    $hk['nam_hoc'] = trim($_POST['nam_hoc']);

    if (!preg_match('/^\d{4}-\d{4}$/', $hk['nam_hoc'])) {
        $loi = 'Năm học phải có dạng YYYY-YYYY, ví dụ 2025-2026.';
    } else {
        $check = mysqli_query($conn, "SELECT id FROM hoc_ky WHERE ten_hoc_ky = '" . lam_sach($hk['ten_hoc_ky']) . "' AND nam_hoc = '" . lam_sach($hk['nam_hoc']) . "' AND id != $id");
        if (mysqli_num_rows($check) > 0) {
            $loi = 'Học kỳ này đã tồn tại.';
        } else {
            mysqli_query($conn, "UPDATE hoc_ky SET ten_hoc_ky = '" . lam_sach($hk['ten_hoc_ky']) . "', nam_hoc = '" . lam_sach($hk['nam_hoc']) . "' WHERE id = $id");
            dat_thong_bao('Cập nhật học kỳ thành công!');
            chuyen_trang('hoc_ky/index.php');
        }
    }
}

$tieu_de = 'Sửa học kỳ';
$menu = 'hoc_ky';
include '../includes/header.php';
?>

<div class="card" style="max-width: 600px;">
    <div class="card-header"><i class="bi bi-pencil"></i> Sửa học kỳ</div>
    <div class="card-body">
        <?php if ($loi != '') { ?>
            <div class="alert alert-danger"><?php echo e($loi); ?></div>
        <?php } ?>
        <form method="post">
            <div class="mb-3">
                <label class="form-label">Học kỳ</label>
                <select name="ten_hoc_ky" class="form-select">
                    <?php foreach (array('Học kỳ 1', 'Học kỳ 2', 'Học kỳ hè') as $ten) { ?>
                        <option <?php echo $hk['ten_hoc_ky'] == $ten ? 'selected' : ''; ?>><?php echo $ten; ?></option>
                    <?php } ?>
                </select>
            </div>
            <div class="mb-3">
                <label class="form-label">Năm học <span class="text-danger">*</span></label>
                <input type="text" name="nam_hoc" class="form-control" value="<?php echo e($hk['nam_hoc']); ?>" required>
            </div>
            <button type="submit" class="btn btn-primary"><i class="bi bi-save"></i> Cập nhật</button>
            <a href="index.php" class="btn btn-secondary">Quay lại</a>
        </form>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
