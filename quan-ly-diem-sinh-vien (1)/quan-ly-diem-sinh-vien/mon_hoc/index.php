<?php
require_once '../includes/functions.php';
kiem_tra_quyen(array('admin'));

$sql = "SELECT m.*, (SELECT COUNT(*) FROM lop_hoc_phan WHERE mon_hoc_id = m.id) AS so_lhp
        FROM mon_hoc m
        ORDER BY m.ma_mon";
$result = mysqli_query($conn, $sql);

$tieu_de = 'Quản lý môn học';
$menu = 'mon_hoc';
include '../includes/header.php';
?>

<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span><i class="bi bi-book"></i> Danh sách môn học</span>
        <a href="them.php" class="btn btn-primary btn-sm"><i class="bi bi-plus-lg"></i> Thêm môn học</a>
    </div>
    <div class="card-body p-0">
        <table class="table table-hover mb-0">
            <tr>
                <th>STT</th>
                <th>Mã môn</th>
                <th>Tên môn học</th>
                <th>Số tín chỉ</th>
                <th>Số lớp HP đã mở</th>
                <th width="150">Thao tác</th>
            </tr>
            <?php $stt = 1;
            while ($row = mysqli_fetch_assoc($result)) { ?>
                <tr>
                    <td><?php echo $stt++; ?></td>
                    <td><?php echo e($row['ma_mon']); ?></td>
                    <td><?php echo e($row['ten_mon']); ?></td>
                    <td><?php echo $row['so_tin_chi']; ?></td>
                    <td><?php echo $row['so_lhp']; ?></td>
                    <td>
                        <a href="sua.php?id=<?php echo $row['id']; ?>" class="btn btn-warning btn-sm"><i class="bi bi-pencil"></i> Sửa</a>
                        <a href="xoa.php?id=<?php echo $row['id']; ?>" class="btn btn-danger btn-sm btn-xoa"><i class="bi bi-trash"></i></a>
                    </td>
                </tr>
            <?php } ?>
        </table>
    </div>
    <div class="card-footer text-muted small">
        Cách tính điểm: Tổng kết = Chuyên cần x 10% + Giữa kỳ x 30% + Cuối kỳ x 60%
    </div>
</div>

<?php include '../includes/footer.php'; ?>
