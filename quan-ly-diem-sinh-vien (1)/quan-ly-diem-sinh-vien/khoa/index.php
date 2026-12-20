<?php
require_once '../includes/functions.php';
kiem_tra_quyen(array('admin'));

$sql = "SELECT k.*,
               (SELECT COUNT(*) FROM lop WHERE khoa_id = k.id) AS so_lop,
               (SELECT COUNT(*) FROM giang_vien WHERE khoa_id = k.id) AS so_gv
        FROM khoa k
        ORDER BY k.ma_khoa";
$result = mysqli_query($conn, $sql);

$tieu_de = 'Quản lý khoa';
$menu = 'khoa';
include '../includes/header.php';
?>

<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span><i class="bi bi-building"></i> Danh sách khoa</span>
        <a href="them.php" class="btn btn-primary btn-sm"><i class="bi bi-plus-lg"></i> Thêm khoa</a>
    </div>
    <div class="card-body p-0">
        <table class="table table-hover mb-0">
            <tr>
                <th>STT</th>
                <th>Mã khoa</th>
                <th>Tên khoa</th>
                <th>Số lớp</th>
                <th>Số giảng viên</th>
                <th width="150">Thao tác</th>
            </tr>
            <?php $stt = 1;
            while ($row = mysqli_fetch_assoc($result)) { ?>
                <tr>
                    <td><?php echo $stt++; ?></td>
                    <td><?php echo e($row['ma_khoa']); ?></td>
                    <td><?php echo e($row['ten_khoa']); ?></td>
                    <td><?php echo $row['so_lop']; ?></td>
                    <td><?php echo $row['so_gv']; ?></td>
                    <td>
                        <a href="sua.php?id=<?php echo $row['id']; ?>" class="btn btn-warning btn-sm"><i class="bi bi-pencil"></i> Sửa</a>
                        <a href="xoa.php?id=<?php echo $row['id']; ?>" class="btn btn-danger btn-sm btn-xoa"><i class="bi bi-trash"></i></a>
                    </td>
                </tr>
            <?php } ?>
        </table>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
