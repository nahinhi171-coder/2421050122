<?php
// Quản lý danh sách sinh viên của 1 lớp học phần (thêm / bỏ sinh viên)
require_once '../includes/functions.php';
kiem_tra_quyen(array('admin'));

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$sql = "SELECT lhp.*, m.ten_mon, gv.ho_ten AS ten_gv, hk.ten_hoc_ky, hk.nam_hoc
        FROM lop_hoc_phan lhp
        JOIN mon_hoc m ON lhp.mon_hoc_id = m.id
        JOIN giang_vien gv ON lhp.giang_vien_id = gv.id
        JOIN hoc_ky hk ON lhp.hoc_ky_id = hk.id
        WHERE lhp.id = $id";
$lhp = mysqli_fetch_assoc(mysqli_query($conn, $sql));
if (!$lhp) {
    dat_thong_bao('Không tìm thấy lớp học phần!', 'danger');
    chuyen_trang('lop_hoc_phan/index.php');
}

// 1. Thêm cả lớp hành chính vào lớp học phần
if (isset($_POST['them_ca_lop'])) {
    $lop_id = (int)$_POST['lop_id'];
    // INSERT IGNORE: sinh viên nào đã có trong lớp HP thì bỏ qua (vì có UNIQUE)
    mysqli_query($conn, "INSERT IGNORE INTO diem (sinh_vien_id, lop_hoc_phan_id)
                         SELECT id, $id FROM sinh_vien WHERE lop_id = $lop_id");
    $so_them = mysqli_affected_rows($conn);
    dat_thong_bao("Đã thêm $so_them sinh viên vào lớp học phần.");
    chuyen_trang('lop_hoc_phan/sinh_vien.php?id=' . $id);
}

// 2. Thêm 1 sinh viên theo mã SV
if (isset($_POST['them_mot_sv'])) {
    $ma_sv = lam_sach($_POST['ma_sv']);
    $sv = mysqli_fetch_assoc(mysqli_query($conn, "SELECT id, ho_ten FROM sinh_vien WHERE ma_sv = '$ma_sv'"));
    if (!$sv) {
        dat_thong_bao('Không tìm thấy sinh viên có mã ' . $_POST['ma_sv'], 'danger');
    } else {
        mysqli_query($conn, "INSERT IGNORE INTO diem (sinh_vien_id, lop_hoc_phan_id) VALUES (" . $sv['id'] . ", $id)");
        if (mysqli_affected_rows($conn) > 0) {
            dat_thong_bao('Đã thêm sinh viên ' . $sv['ho_ten'] . ' vào lớp.');
        } else {
            dat_thong_bao('Sinh viên ' . $sv['ho_ten'] . ' đã có trong lớp này.', 'warning');
        }
    }
    chuyen_trang('lop_hoc_phan/sinh_vien.php?id=' . $id);
}

// 3. Bỏ sinh viên khỏi lớp học phần
if (isset($_GET['bo'])) {
    $diem_id = (int)$_GET['bo'];
    mysqli_query($conn, "DELETE FROM diem WHERE id = $diem_id AND lop_hoc_phan_id = $id");
    dat_thong_bao('Đã bỏ sinh viên khỏi lớp học phần.');
    chuyen_trang('lop_hoc_phan/sinh_vien.php?id=' . $id);
}

// Danh sách sinh viên hiện có trong lớp
$ds_sv = mysqli_query($conn, "SELECT d.id AS diem_id, d.diem_tong_ket, sv.ma_sv, sv.ho_ten, sv.ngay_sinh, l.ma_lop
                              FROM diem d
                              JOIN sinh_vien sv ON d.sinh_vien_id = sv.id
                              JOIN lop l ON sv.lop_id = l.id
                              WHERE d.lop_hoc_phan_id = $id
                              ORDER BY sv.ma_sv");
$ds_lop = mysqli_query($conn, "SELECT * FROM lop ORDER BY ma_lop");

$tieu_de = 'Danh sách sinh viên lớp học phần';
$menu = 'lop_hoc_phan';
include '../includes/header.php';
?>

<a href="index.php" class="btn btn-secondary mb-3"><i class="bi bi-arrow-left"></i> Quay lại</a>

<div class="card mb-3">
    <div class="card-body">
        <h5 class="mb-2"><?php echo e($lhp['ma_lhp'] . ' - ' . $lhp['ten_mon']); ?></h5>
        Giảng viên: <b><?php echo e($lhp['ten_gv']); ?></b> &nbsp;|&nbsp;
        <?php echo e($lhp['ten_hoc_ky'] . ' - ' . $lhp['nam_hoc']); ?> &nbsp;|&nbsp;
        Sĩ số: <b><?php echo mysqli_num_rows($ds_sv); ?></b>
    </div>
</div>

<div class="row g-3">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header"><i class="bi bi-people"></i> Sinh viên trong lớp</div>
            <div class="card-body p-0">
                <table class="table table-hover mb-0">
                    <tr><th>STT</th><th>Mã SV</th><th>Họ tên</th><th>Ngày sinh</th><th>Lớp</th><th></th></tr>
                    <?php $stt = 1;
                    while ($row = mysqli_fetch_assoc($ds_sv)) { ?>
                        <tr>
                            <td><?php echo $stt++; ?></td>
                            <td><?php echo e($row['ma_sv']); ?></td>
                            <td><?php echo e($row['ho_ten']); ?></td>
                            <td><?php echo $row['ngay_sinh'] ? date('d/m/Y', strtotime($row['ngay_sinh'])) : ''; ?></td>
                            <td><?php echo e($row['ma_lop']); ?></td>
                            <td>
                                <a href="?id=<?php echo $id; ?>&bo=<?php echo $row['diem_id']; ?>" class="btn btn-outline-danger btn-sm btn-xoa" title="Bỏ khỏi lớp (xoá luôn điểm nếu có)"><i class="bi bi-x-lg"></i></a>
                            </td>
                        </tr>
                    <?php } ?>
                    <?php if ($stt == 1) { ?>
                        <tr><td colspan="6" class="text-center text-muted">Lớp chưa có sinh viên</td></tr>
                    <?php } ?>
                </table>
            </div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="card mb-3">
            <div class="card-header"><i class="bi bi-people-fill"></i> Thêm cả lớp hành chính</div>
            <div class="card-body">
                <form method="post">
                    <select name="lop_id" class="form-select mb-2" required>
                        <option value="">-- Chọn lớp --</option>
                        <?php while ($l = mysqli_fetch_assoc($ds_lop)) { ?>
                            <option value="<?php echo $l['id']; ?>"><?php echo e($l['ma_lop'] . ' - ' . $l['ten_lop']); ?></option>
                        <?php } ?>
                    </select>
                    <button type="submit" name="them_ca_lop" class="btn btn-primary w-100"><i class="bi bi-plus-lg"></i> Thêm cả lớp</button>
                </form>
            </div>
        </div>
        <div class="card">
            <div class="card-header"><i class="bi bi-person-plus"></i> Thêm 1 sinh viên</div>
            <div class="card-body">
                <form method="post">
                    <input type="text" name="ma_sv" class="form-control mb-2" placeholder="Nhập mã sinh viên" required>
                    <button type="submit" name="them_mot_sv" class="btn btn-success w-100"><i class="bi bi-plus-lg"></i> Thêm</button>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
