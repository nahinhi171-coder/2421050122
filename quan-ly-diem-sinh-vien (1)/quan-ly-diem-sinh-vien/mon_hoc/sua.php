<?php
require_once '../includes/functions.php';
kiem_tra_quyen(array('admin'));

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$mon = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM mon_hoc WHERE id = $id"));
if (!$mon) {
    dat_thong_bao('Không tìm thấy môn học!', 'danger');
    chuyen_trang('mon_hoc/index.php');
}

$loi = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $mon['ma_mon'] = trim($_POST['ma_mon']);
    $mon['ten_mon'] = trim($_POST['ten_mon']);
    $mon['so_tin_chi'] = (int)$_POST['so_tin_chi'];

    if ($mon['ma_mon'] == '' || $mon['ten_mon'] == '') {
        $loi = 'Vui lòng nhập đầy đủ thông tin.';
    } elseif ($mon['so_tin_chi'] < 1 || $mon['so_tin_chi'] > 10) {
        $loi = 'Số tín chỉ phải từ 1 đến 10.';
    } else {
        $check = mysqli_query($conn, "SELECT id FROM mon_hoc WHERE ma_mon = '" . lam_sach($mon['ma_mon']) . "' AND id != $id");
        if (mysqli_num_rows($check) > 0) {
            $loi = 'Mã môn học đã tồn tại.';
        } else {
            $sql = "UPDATE mon_hoc SET
                        ma_mon = '" . lam_sach($mon['ma_mon']) . "',
                        ten_mon = '" . lam_sach($mon['ten_mon']) . "',
                        so_tin_chi = " . $mon['so_tin_chi'] . "
                    WHERE id = $id";
            mysqli_query($conn, $sql);
            dat_thong_bao('Cập nhật môn học thành công!');
            chuyen_trang('mon_hoc/index.php');
        }
    }
}

$tieu_de = 'Sửa môn học';
$menu = 'mon_hoc';
include '../includes/header.php';
?>

<div class="card" style="max-width: 600px;">
    <div class="card-header"><i class="bi bi-pencil"></i> Sửa môn học</div>
    <div class="card-body">
        <?php if ($loi != '') { ?>
            <div class="alert alert-danger"><?php echo e($loi); ?></div>
        <?php } ?>
        <form method="post">
            <div class="mb-3">
                <label class="form-label">Mã môn <span class="text-danger">*</span></label>
                <input type="text" name="ma_mon" class="form-control" value="<?php echo e($mon['ma_mon']); ?>" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Tên môn học <span class="text-danger">*</span></label>
                <input type="text" name="ten_mon" class="form-control" value="<?php echo e($mon['ten_mon']); ?>" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Số tín chỉ <span class="text-danger">*</span></label>
                <input type="number" name="so_tin_chi" class="form-control" min="1" max="10" value="<?php echo e($mon['so_tin_chi']); ?>" required>
            </div>
            <button type="submit" class="btn btn-primary"><i class="bi bi-save"></i> Cập nhật</button>
            <a href="index.php" class="btn btn-secondary">Quay lại</a>
        </form>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
