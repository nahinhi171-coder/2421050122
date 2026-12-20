<?php
require_once 'includes/functions.php';
kiem_tra_quyen();

$loi = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $mat_khau_cu = $_POST['mat_khau_cu'];
    $mat_khau_moi = $_POST['mat_khau_moi'];
    $nhap_lai = $_POST['nhap_lai'];

    $id = (int)$_SESSION['tai_khoan']['id'];
    $result = mysqli_query($conn, "SELECT mat_khau FROM tai_khoan WHERE id = $id");
    $row = mysqli_fetch_assoc($result);

    if (!password_verify($mat_khau_cu, $row['mat_khau'])) {
        $loi = 'Mật khẩu hiện tại không đúng.';
    } elseif (strlen($mat_khau_moi) < 6) {
        $loi = 'Mật khẩu mới phải có ít nhất 6 ký tự.';
    } elseif ($mat_khau_moi != $nhap_lai) {
        $loi = 'Nhập lại mật khẩu mới không khớp.';
    } else {
        $hash = password_hash($mat_khau_moi, PASSWORD_DEFAULT);
        mysqli_query($conn, "UPDATE tai_khoan SET mat_khau = '$hash' WHERE id = $id");
        dat_thong_bao('Đổi mật khẩu thành công!');
        chuyen_trang('doi_mat_khau.php');
    }
}

$tieu_de = 'Đổi mật khẩu';
$menu = 'doi_mat_khau';
include 'includes/header.php';
?>

<div class="card" style="max-width: 500px;">
    <div class="card-header"><i class="bi bi-key"></i> Đổi mật khẩu</div>
    <div class="card-body">
        <?php if ($loi != '') { ?>
            <div class="alert alert-danger"><?php echo e($loi); ?></div>
        <?php } ?>
        <form method="post">
            <div class="mb-3">
                <label class="form-label">Tên đăng nhập</label>
                <input type="text" class="form-control" value="<?php echo e($_SESSION['tai_khoan']['ten_dang_nhap']); ?>" disabled>
            </div>
            <div class="mb-3">
                <label class="form-label">Mật khẩu hiện tại</label>
                <input type="password" name="mat_khau_cu" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Mật khẩu mới</label>
                <input type="password" name="mat_khau_moi" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Nhập lại mật khẩu mới</label>
                <input type="password" name="nhap_lai" class="form-control" required>
            </div>
            <button type="submit" class="btn btn-primary"><i class="bi bi-save"></i> Lưu thay đổi</button>
        </form>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
