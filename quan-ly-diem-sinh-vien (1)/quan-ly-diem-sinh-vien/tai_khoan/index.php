<?php
require_once '../includes/functions.php';
kiem_tra_quyen(array('admin'));

// Đặt lại mật khẩu về 123456
if (isset($_GET['reset'])) {
    $id = (int)$_GET['reset'];
    $mat_khau = password_hash('123456', PASSWORD_DEFAULT);
    mysqli_query($conn, "UPDATE tai_khoan SET mat_khau = '$mat_khau' WHERE id = $id");
    dat_thong_bao('Đã đặt lại mật khẩu về 123456.');
    chuyen_trang('tai_khoan/index.php');
}

$vai_tro_loc = isset($_GET['vai_tro']) ? $_GET['vai_tro'] : '';
$tu_khoa = isset($_GET['tu_khoa']) ? trim($_GET['tu_khoa']) : '';

$sql = "SELECT tk.*, sv.ho_ten AS ten_sv, gv.ho_ten AS ten_gv
        FROM tai_khoan tk
        LEFT JOIN sinh_vien sv ON tk.sinh_vien_id = sv.id
        LEFT JOIN giang_vien gv ON tk.giang_vien_id = gv.id
        WHERE 1 = 1";
if (in_array($vai_tro_loc, array('admin', 'giang_vien', 'sinh_vien'))) {
    $sql .= " AND tk.vai_tro = '$vai_tro_loc'";
}
if ($tu_khoa != '') {
    $tk_sach = lam_sach($tu_khoa);
    $sql .= " AND (tk.ten_dang_nhap LIKE '%$tk_sach%' OR sv.ho_ten LIKE '%$tk_sach%' OR gv.ho_ten LIKE '%$tk_sach%')";
}
$sql .= " ORDER BY tk.vai_tro, tk.ten_dang_nhap";
$result = mysqli_query($conn, $sql);

$tieu_de = 'Quản lý tài khoản';
$menu = 'tai_khoan';
include '../includes/header.php';
?>

<div class="card">
    <div class="card-header"><i class="bi bi-shield-lock"></i> Danh sách tài khoản (<?php echo mysqli_num_rows($result); ?>)</div>
    <div class="card-body">
        <form method="get" class="row g-2 mb-3">
            <div class="col-md-3">
                <select name="vai_tro" class="form-select">
                    <option value="">-- Tất cả vai trò --</option>
                    <option value="admin" <?php echo $vai_tro_loc == 'admin' ? 'selected' : ''; ?>>Quản trị viên</option>
                    <option value="giang_vien" <?php echo $vai_tro_loc == 'giang_vien' ? 'selected' : ''; ?>>Giảng viên</option>
                    <option value="sinh_vien" <?php echo $vai_tro_loc == 'sinh_vien' ? 'selected' : ''; ?>>Sinh viên</option>
                </select>
            </div>
            <div class="col-md-4">
                <input type="text" name="tu_khoa" class="form-control" placeholder="Tên đăng nhập hoặc họ tên..." value="<?php echo e($tu_khoa); ?>">
            </div>
            <div class="col-md-3">
                <button type="submit" class="btn btn-primary"><i class="bi bi-search"></i> Tìm</button>
            </div>
        </form>

        <p class="text-muted small">Tài khoản được tạo tự động khi thêm sinh viên / giảng viên. Mật khẩu mặc định: 123456.</p>

        <table class="table table-hover">
            <tr><th>STT</th><th>Tên đăng nhập</th><th>Họ tên</th><th>Vai trò</th><th>Thao tác</th></tr>
            <?php $stt = 1;
            while ($row = mysqli_fetch_assoc($result)) {
                $ho_ten = $row['vai_tro'] == 'sinh_vien' ? $row['ten_sv'] : ($row['vai_tro'] == 'giang_vien' ? $row['ten_gv'] : 'Quản trị viên');
                $mau = $row['vai_tro'] == 'admin' ? 'danger' : ($row['vai_tro'] == 'giang_vien' ? 'success' : 'primary'); ?>
                <tr>
                    <td><?php echo $stt++; ?></td>
                    <td><?php echo e($row['ten_dang_nhap']); ?></td>
                    <td><?php echo e($ho_ten); ?></td>
                    <td><span class="badge bg-<?php echo $mau; ?>"><?php echo ten_vai_tro($row['vai_tro']); ?></span></td>
                    <td>
                        <a href="?reset=<?php echo $row['id']; ?>" class="btn btn-outline-warning btn-sm"
                           onclick="return confirm('Đặt lại mật khẩu của <?php echo e($row['ten_dang_nhap']); ?> về 123456?');">
                            <i class="bi bi-arrow-counterclockwise"></i> Đặt lại mật khẩu
                        </a>
                    </td>
                </tr>
            <?php } ?>
        </table>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
