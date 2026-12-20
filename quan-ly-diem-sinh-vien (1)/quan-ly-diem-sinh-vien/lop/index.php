<?php
require_once '../includes/functions.php';
kiem_tra_quyen(array('admin'));

// Lọc theo khoa
$khoa_id = isset($_GET['khoa_id']) ? (int)$_GET['khoa_id'] : 0;

$sql = "SELECT l.*, k.ten_khoa,
               (SELECT COUNT(*) FROM sinh_vien WHERE lop_id = l.id) AS so_sv
        FROM lop l
        JOIN khoa k ON l.khoa_id = k.id";
if ($khoa_id > 0) {
    $sql .= " WHERE l.khoa_id = $khoa_id";
}
$sql .= " ORDER BY l.ma_lop";
$result = mysqli_query($conn, $sql);

$ds_khoa = mysqli_query($conn, "SELECT * FROM khoa ORDER BY ten_khoa");

$tieu_de = 'Quản lý lớp';
$menu = 'lop';
include '../includes/header.php';
?>

<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span><i class="bi bi-people"></i> Danh sách lớp</span>
        <a href="them.php" class="btn btn-primary btn-sm"><i class="bi bi-plus-lg"></i> Thêm lớp</a>
    </div>
    <div class="card-body">
        <form method="get" class="row g-2 mb-3">
            <div class="col-md-4">
                <select name="khoa_id" class="form-select" onchange="this.form.submit()">
                    <option value="0">-- Tất cả khoa --</option>
                    <?php while ($k = mysqli_fetch_assoc($ds_khoa)) { ?>
                        <option value="<?php echo $k['id']; ?>" <?php echo $khoa_id == $k['id'] ? 'selected' : ''; ?>><?php echo e($k['ten_khoa']); ?></option>
                    <?php } ?>
                </select>
            </div>
        </form>

        <table class="table table-hover">
            <tr>
                <th>STT</th>
                <th>Mã lớp</th>
                <th>Tên lớp</th>
                <th>Khoa</th>
                <th>Khoá học</th>
                <th>Sĩ số</th>
                <th width="230">Thao tác</th>
            </tr>
            <?php $stt = 1;
            while ($row = mysqli_fetch_assoc($result)) { ?>
                <tr>
                    <td><?php echo $stt++; ?></td>
                    <td><?php echo e($row['ma_lop']); ?></td>
                    <td><?php echo e($row['ten_lop']); ?></td>
                    <td><?php echo e($row['ten_khoa']); ?></td>
                    <td><?php echo e($row['khoa_hoc']); ?></td>
                    <td><?php echo $row['so_sv']; ?></td>
                    <td>
                        <a href="../sinh_vien/index.php?lop_id=<?php echo $row['id']; ?>" class="btn btn-info btn-sm"><i class="bi bi-list"></i> DS SV</a>
                        <a href="sua.php?id=<?php echo $row['id']; ?>" class="btn btn-warning btn-sm"><i class="bi bi-pencil"></i> Sửa</a>
                        <a href="xoa.php?id=<?php echo $row['id']; ?>" class="btn btn-danger btn-sm btn-xoa"><i class="bi bi-trash"></i></a>
                    </td>
                </tr>
            <?php } ?>
        </table>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
