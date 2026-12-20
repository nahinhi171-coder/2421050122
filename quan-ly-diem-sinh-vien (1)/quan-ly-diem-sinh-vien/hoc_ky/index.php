<?php
require_once '../includes/functions.php';
kiem_tra_quyen(array('admin'));

$sql = "SELECT hk.*, (SELECT COUNT(*) FROM lop_hoc_phan WHERE hoc_ky_id = hk.id) AS so_lhp
        FROM hoc_ky hk
        ORDER BY hk.nam_hoc DESC, hk.ten_hoc_ky DESC";
$result = mysqli_query($conn, $sql);

$tieu_de = 'Quản lý học kỳ';
$menu = 'hoc_ky';
include '../includes/header.php';
?>

<div class="card" style="max-width: 900px;">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span><i class="bi bi-calendar3"></i> Danh sách học kỳ</span>
        <a href="them.php" class="btn btn-primary btn-sm"><i class="bi bi-plus-lg"></i> Thêm học kỳ</a>
    </div>
    <div class="card-body p-0">
        <table class="table table-hover mb-0">
            <tr>
                <th>STT</th>
                <th>Học kỳ</th>
                <th>Năm học</th>
                <th>Số lớp học phần</th>
                <th width="230">Thao tác</th>
            </tr>
            <?php $stt = 1;
            while ($row = mysqli_fetch_assoc($result)) { ?>
                <tr>
                    <td><?php echo $stt++; ?></td>
                    <td><?php echo e($row['ten_hoc_ky']); ?></td>
                    <td><?php echo e($row['nam_hoc']); ?></td>
                    <td><?php echo $row['so_lhp']; ?></td>
                    <td>
                        <a href="../lop_hoc_phan/index.php?hoc_ky_id=<?php echo $row['id']; ?>" class="btn btn-info btn-sm"><i class="bi bi-list"></i> Lớp HP</a>
                        <a href="sua.php?id=<?php echo $row['id']; ?>" class="btn btn-warning btn-sm"><i class="bi bi-pencil"></i> Sửa</a>
                        <a href="xoa.php?id=<?php echo $row['id']; ?>" class="btn btn-danger btn-sm btn-xoa"><i class="bi bi-trash"></i></a>
                    </td>
                </tr>
            <?php } ?>
        </table>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
