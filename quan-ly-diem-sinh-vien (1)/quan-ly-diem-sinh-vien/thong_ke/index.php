<?php
require_once '../includes/functions.php';
kiem_tra_quyen(array('admin'));

$lop_id = isset($_GET['lop_id']) ? (int)$_GET['lop_id'] : 0;
$hoc_ky_id = isset($_GET['hoc_ky_id']) ? (int)$_GET['hoc_ky_id'] : 0;

$ds_lop = mysqli_query($conn, "SELECT * FROM lop ORDER BY ma_lop");
$ds_hoc_ky = mysqli_query($conn, "SELECT * FROM hoc_ky ORDER BY nam_hoc DESC, ten_hoc_ky DESC");

// ===== 1. Xếp loại học lực sinh viên =====
$sql = "SELECT sv.id, sv.ma_sv, sv.ho_ten, l.ma_lop FROM sinh_vien sv JOIN lop l ON sv.lop_id = l.id";
if ($lop_id > 0) {
    $sql .= " WHERE sv.lop_id = $lop_id";
}
$result = mysqli_query($conn, $sql);

$ds_sv = array();
$dem_xep_loai = array('Xuất sắc' => 0, 'Giỏi' => 0, 'Khá' => 0, 'Trung bình' => 0, 'Yếu' => 0, 'Chưa có' => 0);
while ($row = mysqli_fetch_assoc($result)) {
    $kq = tinh_gpa($row['id'], $hoc_ky_id);
    $row['gpa'] = $kq['gpa'];
    $row['tin_chi'] = $kq['tin_chi_dat'] . '/' . $kq['tong_tin_chi'];
    $row['xep_loai'] = xep_loai($kq['gpa']);
    $dem_xep_loai[$row['xep_loai']]++;
    $ds_sv[] = $row;
}
// Sắp xếp giảm dần theo GPA
usort($ds_sv, function ($a, $b) {
    return $b['gpa'] <=> $a['gpa'];
});

// ===== 2. Phổ điểm chữ =====
$sql = "SELECT d.diem_chu, COUNT(*) AS so_luong
        FROM diem d
        JOIN lop_hoc_phan lhp ON d.lop_hoc_phan_id = lhp.id
        JOIN sinh_vien sv ON d.sinh_vien_id = sv.id
        WHERE d.diem_chu IS NOT NULL";
if ($lop_id > 0) $sql .= " AND sv.lop_id = $lop_id";
if ($hoc_ky_id > 0) $sql .= " AND lhp.hoc_ky_id = $hoc_ky_id";
$sql .= " GROUP BY d.diem_chu";
$result = mysqli_query($conn, $sql);

$pho_diem = array('A' => 0, 'B+' => 0, 'B' => 0, 'C+' => 0, 'C' => 0, 'D+' => 0, 'D' => 0, 'F' => 0);
$tong_luot = 0;
while ($row = mysqli_fetch_assoc($result)) {
    $pho_diem[$row['diem_chu']] = $row['so_luong'];
    $tong_luot += $row['so_luong'];
}
$max_luot = max(1, max($pho_diem));

$tieu_de = 'Thống kê kết quả học tập';
$menu = 'thong_ke';
include '../includes/header.php';
?>

<form method="get" class="row g-2 mb-3 no-print">
    <div class="col-md-3">
        <select name="lop_id" class="form-select">
            <option value="0">-- Tất cả lớp --</option>
            <?php while ($l = mysqli_fetch_assoc($ds_lop)) { ?>
                <option value="<?php echo $l['id']; ?>" <?php echo $lop_id == $l['id'] ? 'selected' : ''; ?>><?php echo e($l['ma_lop']); ?></option>
            <?php } ?>
        </select>
    </div>
    <div class="col-md-3">
        <select name="hoc_ky_id" class="form-select">
            <option value="0">-- Tích luỹ (tất cả học kỳ) --</option>
            <?php while ($h = mysqli_fetch_assoc($ds_hoc_ky)) { ?>
                <option value="<?php echo $h['id']; ?>" <?php echo $hoc_ky_id == $h['id'] ? 'selected' : ''; ?>><?php echo e($h['ten_hoc_ky'] . ' - ' . $h['nam_hoc']); ?></option>
            <?php } ?>
        </select>
    </div>
    <div class="col-md-4">
        <button type="submit" class="btn btn-primary"><i class="bi bi-funnel"></i> Xem thống kê</button>
        <button type="button" onclick="window.print()" class="btn btn-outline-dark"><i class="bi bi-printer"></i> In</button>
    </div>
</form>

<div class="row g-3 mb-3">
    <div class="col-lg-6">
        <div class="card h-100">
            <div class="card-header"><i class="bi bi-award"></i> Xếp loại học lực</div>
            <div class="card-body p-0">
                <table class="table mb-0">
                    <tr><th>Xếp loại</th><th>Thang điểm (hệ 4)</th><th>Số sinh viên</th></tr>
                    <tr><td>Xuất sắc</td><td>3.60 - 4.00</td><td><?php echo $dem_xep_loai['Xuất sắc']; ?></td></tr>
                    <tr><td>Giỏi</td><td>3.20 - 3.59</td><td><?php echo $dem_xep_loai['Giỏi']; ?></td></tr>
                    <tr><td>Khá</td><td>2.50 - 3.19</td><td><?php echo $dem_xep_loai['Khá']; ?></td></tr>
                    <tr><td>Trung bình</td><td>2.00 - 2.49</td><td><?php echo $dem_xep_loai['Trung bình']; ?></td></tr>
                    <tr><td>Yếu</td><td>Dưới 2.00</td><td><?php echo $dem_xep_loai['Yếu']; ?></td></tr>
                    <tr><td>Chưa có điểm</td><td></td><td><?php echo $dem_xep_loai['Chưa có']; ?></td></tr>
                </table>
            </div>
        </div>
    </div>
    <div class="col-lg-6">
        <div class="card h-100">
            <div class="card-header"><i class="bi bi-bar-chart"></i> Phổ điểm chữ (<?php echo $tong_luot; ?> lượt điểm)</div>
            <div class="card-body">
                <?php foreach ($pho_diem as $chu => $so) { ?>
                    <div class="d-flex align-items-center mb-2">
                        <div style="width: 40px;"><b><?php echo $chu; ?></b></div>
                        <div class="progress flex-grow-1" style="height: 20px;">
                            <div class="progress-bar bg-<?php echo mau_diem_chu($chu); ?>" style="width: <?php echo round($so * 100 / $max_luot); ?>%"></div>
                        </div>
                        <div style="width: 90px;" class="text-end">
                            <?php echo $so; ?> (<?php echo $tong_luot > 0 ? round($so * 100 / $tong_luot) : 0; ?>%)
                        </div>
                    </div>
                <?php } ?>
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header"><i class="bi bi-list-ol"></i> Bảng xếp hạng sinh viên theo điểm trung bình</div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <tr><th>Hạng</th><th>Mã SV</th><th>Họ tên</th><th>Lớp</th><th>TC đạt / đã học</th><th>Điểm TB (hệ 4)</th><th>Xếp loại</th></tr>
                <?php foreach ($ds_sv as $i => $sv) { ?>
                    <tr>
                        <td><?php echo $i + 1; ?></td>
                        <td><?php echo e($sv['ma_sv']); ?></td>
                        <td><a href="../bang_diem.php?id=<?php echo $sv['id']; ?>"><?php echo e($sv['ho_ten']); ?></a></td>
                        <td><?php echo e($sv['ma_lop']); ?></td>
                        <td><?php echo $sv['tin_chi']; ?></td>
                        <td><b><?php echo $sv['gpa'] === null ? '-' : number_format($sv['gpa'], 2); ?></b></td>
                        <td><?php echo $sv['xep_loai']; ?></td>
                    </tr>
                <?php } ?>
            </table>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
