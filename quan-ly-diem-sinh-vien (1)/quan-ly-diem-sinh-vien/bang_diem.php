<?php
require_once 'includes/functions.php';
kiem_tra_quyen(array('admin', 'sinh_vien'));

// Sinh viên chỉ được xem bảng điểm của chính mình
// Admin xem bảng điểm của sinh viên bất kỳ qua tham số ?id=
if (vai_tro() == 'sinh_vien') {
    $sv_id = (int)$_SESSION['tai_khoan']['sinh_vien_id'];
} else {
    $sv_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
}

$sql = "SELECT sv.*, l.ma_lop, l.ten_lop, k.ten_khoa
        FROM sinh_vien sv
        JOIN lop l ON sv.lop_id = l.id
        JOIN khoa k ON l.khoa_id = k.id
        WHERE sv.id = $sv_id";
$sv = mysqli_fetch_assoc(mysqli_query($conn, $sql));
if (!$sv) {
    dat_thong_bao('Không tìm thấy sinh viên!', 'danger');
    chuyen_trang('sinh_vien/index.php');
}

// Lấy toàn bộ điểm của sinh viên, sắp xếp theo học kỳ
$sql = "SELECT d.*, m.ma_mon, m.ten_mon, m.so_tin_chi, lhp.ma_lhp,
               hk.id AS hoc_ky_id, hk.ten_hoc_ky, hk.nam_hoc
        FROM diem d
        JOIN lop_hoc_phan lhp ON d.lop_hoc_phan_id = lhp.id
        JOIN mon_hoc m ON lhp.mon_hoc_id = m.id
        JOIN hoc_ky hk ON lhp.hoc_ky_id = hk.id
        WHERE d.sinh_vien_id = $sv_id
        ORDER BY hk.nam_hoc, hk.ten_hoc_ky, m.ten_mon";
$result = mysqli_query($conn, $sql);

// Gom các môn theo từng học kỳ
$theo_hoc_ky = array();
while ($row = mysqli_fetch_assoc($result)) {
    $theo_hoc_ky[$row['hoc_ky_id']]['ten'] = $row['ten_hoc_ky'] . ' - Năm học ' . $row['nam_hoc'];
    $theo_hoc_ky[$row['hoc_ky_id']]['mon'][] = $row;
}

$tong = tinh_gpa($sv_id);

$tieu_de = vai_tro() == 'sinh_vien' ? 'Bảng điểm của tôi' : 'Bảng điểm sinh viên';
$menu = vai_tro() == 'sinh_vien' ? 'bang_diem' : 'sinh_vien';
include 'includes/header.php';
?>

<div class="d-flex justify-content-between mb-3 no-print">
    <?php if (vai_tro() == 'admin') { ?>
        <a href="sinh_vien/index.php" class="btn btn-secondary"><i class="bi bi-arrow-left"></i> Quay lại</a>
    <?php } else { echo '<span></span>'; } ?>
    <button onclick="window.print()" class="btn btn-outline-dark"><i class="bi bi-printer"></i> In bảng điểm</button>
</div>

<div class="card mb-3">
    <div class="card-body">
        <h4 class="text-center mb-3">BẢNG ĐIỂM SINH VIÊN</h4>
        <div class="row">
            <div class="col-md-6">
                <p class="mb-1"><b>Mã sinh viên:</b> <?php echo e($sv['ma_sv']); ?></p>
                <p class="mb-1"><b>Họ và tên:</b> <?php echo e($sv['ho_ten']); ?></p>
                <p class="mb-1"><b>Ngày sinh:</b> <?php echo $sv['ngay_sinh'] ? date('d/m/Y', strtotime($sv['ngay_sinh'])) : ''; ?></p>
            </div>
            <div class="col-md-6">
                <p class="mb-1"><b>Lớp:</b> <?php echo e($sv['ma_lop'] . ' - ' . $sv['ten_lop']); ?></p>
                <p class="mb-1"><b>Khoa:</b> <?php echo e($sv['ten_khoa']); ?></p>
                <p class="mb-1"><b>Điểm TB tích luỹ:</b>
                    <?php echo $tong['gpa'] === null ? '-' : number_format($tong['gpa'], 2); ?>
                    (<?php echo xep_loai($tong['gpa']); ?>) - <b>Tín chỉ đạt:</b> <?php echo $tong['tin_chi_dat']; ?>
                </p>
            </div>
        </div>
    </div>
</div>

<?php if (count($theo_hoc_ky) == 0) { ?>
    <div class="alert alert-info">Sinh viên chưa có điểm môn học nào.</div>
<?php } ?>

<?php foreach ($theo_hoc_ky as $hoc_ky_id => $hk) {
    $kq_hk = tinh_gpa($sv_id, $hoc_ky_id); ?>
    <div class="card mb-3">
        <div class="card-header"><i class="bi bi-calendar3"></i> <?php echo e($hk['ten']); ?></div>
        <div class="card-body p-0">
            <table class="table table-bordered mb-0 text-center">
                <tr>
                    <th>STT</th>
                    <th class="text-start">Môn học</th>
                    <th>Số TC</th>
                    <th>Chuyên cần (10%)</th>
                    <th>Giữa kỳ (30%)</th>
                    <th>Cuối kỳ (60%)</th>
                    <th>Tổng kết</th>
                    <th>Điểm chữ</th>
                    <th>Hệ 4</th>
                </tr>
                <?php foreach ($hk['mon'] as $i => $mon) { ?>
                    <tr>
                        <td><?php echo $i + 1; ?></td>
                        <td class="text-start"><?php echo e($mon['ten_mon']); ?> <small class="text-muted">(<?php echo e($mon['ma_mon']); ?>)</small></td>
                        <td><?php echo $mon['so_tin_chi']; ?></td>
                        <td><?php echo hien_diem($mon['diem_cc']); ?></td>
                        <td><?php echo hien_diem($mon['diem_gk']); ?></td>
                        <td><?php echo hien_diem($mon['diem_ck']); ?></td>
                        <td><b><?php echo hien_diem($mon['diem_tong_ket']); ?></b></td>
                        <td>
                            <?php if ($mon['diem_chu']) { ?>
                                <span class="badge bg-<?php echo mau_diem_chu($mon['diem_chu']); ?>"><?php echo $mon['diem_chu']; ?></span>
                            <?php } else { ?>
                                <span class="text-muted small">Chưa có</span>
                            <?php } ?>
                        </td>
                        <td><?php echo $mon['diem_chu'] ? diem_he_4($mon['diem_chu']) : '-'; ?></td>
                    </tr>
                <?php } ?>
                <tr class="table-light">
                    <td colspan="9" class="text-end">
                        Điểm TB học kỳ (hệ 4): <b><?php echo $kq_hk['gpa'] === null ? '-' : number_format($kq_hk['gpa'], 2); ?></b>
                        &nbsp;|&nbsp; Số tín chỉ đạt: <b><?php echo $kq_hk['tin_chi_dat']; ?>/<?php echo $kq_hk['tong_tin_chi']; ?></b>
                    </td>
                </tr>
            </table>
        </div>
    </div>
<?php } ?>

<?php include 'includes/footer.php'; ?>
