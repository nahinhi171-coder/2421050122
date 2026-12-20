<?php
require_once '../includes/functions.php';
kiem_tra_quyen(array('admin'));

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$lhp = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM lop_hoc_phan WHERE id = $id"));
if (!$lhp) {
    dat_thong_bao('Không tìm thấy lớp học phần!', 'danger');
    chuyen_trang('lop_hoc_phan/index.php');
}

$loi = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $lhp['ma_lhp'] = trim($_POST['ma_lhp']);
    $lhp['mon_hoc_id'] = (int)$_POST['mon_hoc_id'];
    $lhp['giang_vien_id'] = (int)$_POST['giang_vien_id'];
    $lhp['hoc_ky_id'] = (int)$_POST['hoc_ky_id'];
    $lhp['ghi_chu'] = trim($_POST['ghi_chu']);

    if ($lhp['ma_lhp'] == '' || $lhp['mon_hoc_id'] == 0 || $lhp['giang_vien_id'] == 0 || $lhp['hoc_ky_id'] == 0) {
        $loi = 'Vui lòng nhập đầy đủ thông tin bắt buộc.';
    } else {
        $check = mysqli_query($conn, "SELECT id FROM lop_hoc_phan WHERE ma_lhp = '" . lam_sach($lhp['ma_lhp']) . "' AND id != $id");
        if (mysqli_num_rows($check) > 0) {
            $loi = 'Mã lớp học phần đã tồn tại.';
        } else {
            $sql = "UPDATE lop_hoc_phan SET
                        ma_lhp = '" . lam_sach($lhp['ma_lhp']) . "',
                        mon_hoc_id = " . $lhp['mon_hoc_id'] . ",
                        giang_vien_id = " . $lhp['giang_vien_id'] . ",
                        hoc_ky_id = " . $lhp['hoc_ky_id'] . ",
                        ghi_chu = '" . lam_sach($lhp['ghi_chu']) . "'
                    WHERE id = $id";
            mysqli_query($conn, $sql);
            dat_thong_bao('Cập nhật lớp học phần thành công!');
            chuyen_trang('lop_hoc_phan/index.php');
        }
    }
}

$ds_mon = mysqli_query($conn, "SELECT * FROM mon_hoc ORDER BY ten_mon");
$ds_gv = mysqli_query($conn, "SELECT * FROM giang_vien ORDER BY ho_ten");
$ds_hk = mysqli_query($conn, "SELECT * FROM hoc_ky ORDER BY nam_hoc DESC, ten_hoc_ky DESC");

$tieu_de = 'Sửa lớp học phần';
$menu = 'lop_hoc_phan';
include '../includes/header.php';
?>

<div class="card" style="max-width: 700px;">
    <div class="card-header"><i class="bi bi-pencil"></i> Sửa lớp học phần</div>
    <div class="card-body">
        <?php if ($loi != '') { ?>
            <div class="alert alert-danger"><?php echo e($loi); ?></div>
        <?php } ?>
        <form method="post">
            <div class="mb-3">
                <label class="form-label">Mã lớp học phần <span class="text-danger">*</span></label>
                <input type="text" name="ma_lhp" class="form-control" value="<?php echo e($lhp['ma_lhp']); ?>" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Môn học <span class="text-danger">*</span></label>
                <select name="mon_hoc_id" class="form-select" required>
                    <?php while ($m = mysqli_fetch_assoc($ds_mon)) { ?>
                        <option value="<?php echo $m['id']; ?>" <?php echo $lhp['mon_hoc_id'] == $m['id'] ? 'selected' : ''; ?>><?php echo e($m['ten_mon'] . ' (' . $m['so_tin_chi'] . ' TC)'); ?></option>
                    <?php } ?>
                </select>
            </div>
            <div class="mb-3">
                <label class="form-label">Giảng viên phụ trách <span class="text-danger">*</span></label>
                <select name="giang_vien_id" class="form-select" required>
                    <?php while ($g = mysqli_fetch_assoc($ds_gv)) { ?>
                        <option value="<?php echo $g['id']; ?>" <?php echo $lhp['giang_vien_id'] == $g['id'] ? 'selected' : ''; ?>><?php echo e($g['ma_gv'] . ' - ' . $g['ho_ten']); ?></option>
                    <?php } ?>
                </select>
            </div>
            <div class="mb-3">
                <label class="form-label">Học kỳ <span class="text-danger">*</span></label>
                <select name="hoc_ky_id" class="form-select" required>
                    <?php while ($h = mysqli_fetch_assoc($ds_hk)) { ?>
                        <option value="<?php echo $h['id']; ?>" <?php echo $lhp['hoc_ky_id'] == $h['id'] ? 'selected' : ''; ?>><?php echo e($h['ten_hoc_ky'] . ' - ' . $h['nam_hoc']); ?></option>
                    <?php } ?>
                </select>
            </div>
            <div class="mb-3">
                <label class="form-label">Ghi chú</label>
                <input type="text" name="ghi_chu" class="form-control" value="<?php echo e($lhp['ghi_chu']); ?>">
            </div>
            <button type="submit" class="btn btn-primary"><i class="bi bi-save"></i> Cập nhật</button>
            <a href="index.php" class="btn btn-secondary">Quay lại</a>
        </form>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
