<?php
require_once '../includes/functions.php';
kiem_tra_quyen(array('admin'));

$tu_khoa = isset($_GET['tu_khoa']) ? trim($_GET['tu_khoa']) : '';

$sql = "SELECT gv.*, k.ten_khoa,
               (SELECT COUNT(*) FROM lop_hoc_phan WHERE giang_vien_id = gv.id) AS so_lhp
        FROM giang_vien gv
        JOIN khoa k ON gv.khoa_id = k.id";
if ($tu_khoa != '') {
    $tk_sach = lam_sach($tu_khoa);
    $sql .= " WHERE gv.ma_gv LIKE '%$tk_sach%' OR gv.ho_ten LIKE '%$tk_sach%'";
}
$sql .= " ORDER BY gv.ma_gv";
$result = mysqli_query($conn, $sql);

$tieu_de = 'Quản lý giảng viên';
$menu = 'giang_vien';
include '../includes/header.php';
?>

<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span><i class="bi bi-person-video3"></i> Danh sách giảng viên</span>
        <a href="them.php" class="btn btn-primary btn-sm"><i class="bi bi-plus-lg"></i> Thêm giảng viên</a>
    </div>
    <div class="card-body">
        <form method="get" class="row g-2 mb-3">
            <div class="col-md-4">
                <input type="text" name="tu_khoa" class="form-control" placeholder="Tìm theo mã hoặc họ tên..." value="<?php echo e($tu_khoa); ?>">
            </div>
            <div class="col-md-3">
                <button type="submit" class="btn btn-primary"><i class="bi bi-search"></i> Tìm kiếm</button>
            </div>
        </form>

        <div class="table-responsive">
            <table class="table table-hover">
                <tr>
                    <th>STT</th>
                    <th>Mã GV</th>
                    <th>Họ tên</th>
                    <th>Giới tính</th>
                    <th>Khoa</th>
                    <th>Email</th>
                    <th>Điện thoại</th>
                    <th>Số lớp HP</th>
                    <th width="150">Thao tác</th>
                </tr>
                <?php $stt = 1;
                while ($row = mysqli_fetch_assoc($result)) { ?>
                    <tr>
                        <td><?php echo $stt++; ?></td>
                        <td><?php echo e($row['ma_gv']); ?></td>
                        <td><?php echo e($row['ho_ten']); ?></td>
                        <td><?php echo e($row['gioi_tinh']); ?></td>
                        <td><?php echo e($row['ten_khoa']); ?></td>
                        <td><?php echo e($row['email']); ?></td>
                        <td><?php echo e($row['so_dien_thoai']); ?></td>
                        <td><?php echo $row['so_lhp']; ?></td>
                        <td>
                            <a href="sua.php?id=<?php echo $row['id']; ?>" class="btn btn-warning btn-sm"><i class="bi bi-pencil"></i> Sửa</a>
                            <a href="xoa.php?id=<?php echo $row['id']; ?>" class="btn btn-danger btn-sm btn-xoa"><i class="bi bi-trash"></i></a>
                        </td>
                    </tr>
                <?php } ?>
            </table>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
