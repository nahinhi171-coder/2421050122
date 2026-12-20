<?php
require_once '../includes/functions.php';
kiem_tra_quyen(array('admin', 'giang_vien'));

$hoc_ky_id = isset($_GET['hoc_ky_id']) ? (int)$_GET['hoc_ky_id'] : 0;

$sql = "SELECT lhp.*, m.ma_mon, m.ten_mon, m.so_tin_chi, gv.ho_ten AS ten_gv,
               hk.ten_hoc_ky, hk.nam_hoc,
               COUNT(d.id) AS so_sv,
               SUM(CASE WHEN d.diem_tong_ket IS NOT NULL THEN 1 ELSE 0 END) AS da_nhap
        FROM lop_hoc_phan lhp
        JOIN mon_hoc m ON lhp.mon_hoc_id = m.id
        JOIN giang_vien gv ON lhp.giang_vien_id = gv.id
        JOIN hoc_ky hk ON lhp.hoc_ky_id = hk.id
        LEFT JOIN diem d ON d.lop_hoc_phan_id = lhp.id
        WHERE 1 = 1";
// Giảng viên chỉ thấy lớp mình dạy
if (vai_tro() == 'giang_vien') {
    $sql .= " AND lhp.giang_vien_id = " . (int)$_SESSION['tai_khoan']['giang_vien_id'];
}
if ($hoc_ky_id > 0) {
    $sql .= " AND lhp.hoc_ky_id = $hoc_ky_id";
}
$sql .= " GROUP BY lhp.id ORDER BY hk.nam_hoc DESC, hk.ten_hoc_ky DESC, lhp.ma_lhp";
$result = mysqli_query($conn, $sql);

$ds_hoc_ky = mysqli_query($conn, "SELECT * FROM hoc_ky ORDER BY nam_hoc DESC, ten_hoc_ky DESC");

$tieu_de = vai_tro() == 'admin' ? 'Quản lý lớp học phần' : 'Lớp học phần tôi giảng dạy';
$menu = 'lop_hoc_phan';
include '../includes/header.php';
?>

<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span><i class="bi bi-journal-text"></i> Danh sách lớp học phần</span>
        <?php if (vai_tro() == 'admin') { ?>
            <a href="them.php" class="btn btn-primary btn-sm"><i class="bi bi-plus-lg"></i> Mở lớp học phần</a>
        <?php } ?>
    </div>
    <div class="card-body">
        <form method="get" class="row g-2 mb-3">
            <div class="col-md-4">
                <select name="hoc_ky_id" class="form-select" onchange="this.form.submit()">
                    <option value="0">-- Tất cả học kỳ --</option>
                    <?php while ($hk = mysqli_fetch_assoc($ds_hoc_ky)) { ?>
                        <option value="<?php echo $hk['id']; ?>" <?php echo $hoc_ky_id == $hk['id'] ? 'selected' : ''; ?>>
                            <?php echo e($hk['ten_hoc_ky'] . ' - ' . $hk['nam_hoc']); ?>
                        </option>
                    <?php } ?>
                </select>
            </div>
        </form>

        <div class="table-responsive">
            <table class="table table-hover">
                <tr>
                    <th>Mã lớp HP</th>
                    <th>Môn học</th>
                    <th>TC</th>
                    <th>Giảng viên</th>
                    <th>Học kỳ</th>
                    <th>Sĩ số</th>
                    <th>Đã có điểm</th>
                    <th>Thao tác</th>
                </tr>
                <?php while ($row = mysqli_fetch_assoc($result)) { ?>
                    <tr>
                        <td><b><?php echo e($row['ma_lhp']); ?></b><br><small class="text-muted"><?php echo e($row['ghi_chu']); ?></small></td>
                        <td><?php echo e($row['ten_mon']); ?></td>
                        <td><?php echo $row['so_tin_chi']; ?></td>
                        <td><?php echo e($row['ten_gv']); ?></td>
                        <td><?php echo e($row['ten_hoc_ky'] . ' (' . $row['nam_hoc'] . ')'); ?></td>
                        <td><?php echo $row['so_sv']; ?></td>
                        <td>
                            <?php if ($row['so_sv'] > 0 && $row['da_nhap'] == $row['so_sv']) { ?>
                                <span class="badge bg-success">Đủ điểm</span>
                            <?php } else { ?>
                                <span class="badge bg-warning text-dark"><?php echo (int)$row['da_nhap'] . '/' . $row['so_sv']; ?></span>
                            <?php } ?>
                        </td>
                        <td class="text-nowrap">
                            <a href="../diem/nhap_diem.php?lhp_id=<?php echo $row['id']; ?>" class="btn btn-primary btn-sm"><i class="bi bi-pencil-square"></i> Nhập điểm</a>
                            <?php if (vai_tro() == 'admin') { ?>
                                <a href="sinh_vien.php?id=<?php echo $row['id']; ?>" class="btn btn-info btn-sm" title="Danh sách sinh viên"><i class="bi bi-people"></i></a>
                                <a href="sua.php?id=<?php echo $row['id']; ?>" class="btn btn-warning btn-sm" title="Sửa"><i class="bi bi-pencil"></i></a>
                                <a href="xoa.php?id=<?php echo $row['id']; ?>" class="btn btn-danger btn-sm btn-xoa" title="Xoá"><i class="bi bi-trash"></i></a>
                            <?php } ?>
                        </td>
                    </tr>
                <?php } ?>
            </table>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
