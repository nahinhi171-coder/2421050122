\
<?php
require_once '../includes/functions.php';
kiem_tra_quyen(array('admin'));

// Lấy điều kiện tìm kiếm
$tu_khoa = isset($_GET['tu_khoa']) ? trim($_GET['tu_khoa']) : '';
$lop_id = isset($_GET['lop_id']) ? (int)$_GET['lop_id'] : 0;

$where = "WHERE 1 = 1";
if ($tu_khoa != '') {
    $tk_sach = lam_sach($tu_khoa);
    $where .= " AND (sv.ma_sv LIKE '%$tk_sach%' OR sv.ho_ten LIKE '%$tk_sach%')";
}
if ($lop_id > 0) {
    $where .= " AND sv.lop_id = $lop_id";
}

// Phân trang: mỗi trang 10 sinh viên
$so_dong = 10;
$trang = isset($_GET['trang']) ? max(1, (int)$_GET['trang']) : 1;
$tong = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM sinh_vien sv $where"))[0];
$so_trang = max(1, ceil($tong / $so_dong));
$bat_dau = ($trang - 1) * $so_dong;

$sql = "SELECT sv.*, l.ma_lop
        FROM sinh_vien sv
        JOIN lop l ON sv.lop_id = l.id
        $where
        ORDER BY sv.ma_sv
        LIMIT $bat_dau, $so_dong";
$result = mysqli_query($conn, $sql);

$ds_lop = mysqli_query($conn, "SELECT * FROM lop ORDER BY ma_lop");

$tieu_de = 'Quản lý sinh viên';
$menu = 'sinh_vien';
include '../includes/header.php';
?>

<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span><i class="bi bi-person-badge"></i> Danh sách sinh viên (<?php echo $tong; ?>)</span>
        <a href="them.php" class="btn btn-primary btn-sm"><i class="bi bi-plus-lg"></i> Thêm sinh viên</a>
    </div>
    <div class="card-body">
        <!-- Form tìm kiếm -->
        <form method="get" class="row g-2 mb-3">
            <div class="col-md-4">
                <input type="text" name="tu_khoa" class="form-control" placeholder="Tìm theo mã SV hoặc họ tên..." value="<?php echo e($tu_khoa); ?>">
            </div>
            <div class="col-md-3">
                <select name="lop_id" class="form-select">
                    <option value="0">-- Tất cả lớp --</option>
                    <?php while ($l = mysqli_fetch_assoc($ds_lop)) { ?>
                        <option value="<?php echo $l['id']; ?>" <?php echo $lop_id == $l['id'] ? 'selected' : ''; ?>><?php echo e($l['ma_lop']); ?></option>
                    <?php } ?>
                </select>
            </div>
            <div class="col-md-3">
                <button type="submit" class="btn btn-primary"><i class="bi bi-search"></i> Tìm kiếm</button>
                <a href="index.php" class="btn btn-outline-secondary">Làm mới</a>
            </div>
        </form>

        <div class="table-responsive">
            <table class="table table-hover">
                <tr>
                    <th>STT</th>
                    <th>Mã SV</th>
                    <th>Họ tên</th>
                    <th>Ngày sinh</th>
                    <th>Giới tính</th>
                    <th>Lớp</th>
                    <th>Email</th>
                    <th width="220">Thao tác</th>
                </tr>
                <?php $stt = $bat_dau + 1;
                while ($row = mysqli_fetch_assoc($result)) { ?>
                    <tr>
                        <td><?php echo $stt++; ?></td>
                        <td><?php echo e($row['ma_sv']); ?></td>
                        <td><?php echo e($row['ho_ten']); ?></td>
                        <td><?php echo $row['ngay_sinh'] ? date('d/m/Y', strtotime($row['ngay_sinh'])) : ''; ?></td>
                        <td><?php echo e($row['gioi_tinh']); ?></td>
                        <td><?php echo e($row['ma_lop']); ?></td>
                        <td><?php echo e($row['email']); ?></td>
                        <td>
                            <a href="../bang_diem.php?id=<?php echo $row['id']; ?>" class="btn btn-info btn-sm"><i class="bi bi-card-checklist"></i> Điểm</a>
                            <a href="sua.php?id=<?php echo $row['id']; ?>" class="btn btn-warning btn-sm"><i class="bi bi-pencil"></i> Sửa</a>
                            <a href="xoa.php?id=<?php echo $row['id']; ?>" class="btn btn-danger btn-sm btn-xoa"><i class="bi bi-trash"></i></a>
                        </td>
                    </tr>
                <?php } ?>
                <?php if ($tong == 0) { ?>
                    <tr><td colspan="8" class="text-center text-muted">Không tìm thấy sinh viên nào</td></tr>
                <?php } ?>
            </table>
        </div>

        <!-- Phân trang -->
        <?php if ($so_trang > 1) { ?>
            <nav>
                <ul class="pagination justify-content-center mb-0">
                    <?php for ($i = 1; $i <= $so_trang; $i++) { ?>
                        <li class="page-item <?php echo $i == $trang ? 'active' : ''; ?>">
                            <a class="page-link" href="?trang=<?php echo $i; ?>&tu_khoa=<?php echo urlencode($tu_khoa); ?>&lop_id=<?php echo $lop_id; ?>"><?php echo $i; ?></a>
                        </li>
                    <?php } ?>
                </ul>
            </nav>
        <?php } ?>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
