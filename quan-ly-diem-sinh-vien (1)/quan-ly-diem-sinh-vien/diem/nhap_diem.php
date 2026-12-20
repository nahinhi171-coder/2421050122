<?php
require_once '../includes/functions.php';
kiem_tra_quyen(array('admin', 'giang_vien'));

$lhp_id = isset($_GET['lhp_id']) ? (int)$_GET['lhp_id'] : 0;

// Lấy thông tin lớp học phần
$sql = "SELECT lhp.*, m.ten_mon, m.ma_mon, m.so_tin_chi, gv.ho_ten AS ten_gv, hk.ten_hoc_ky, hk.nam_hoc
        FROM lop_hoc_phan lhp
        JOIN mon_hoc m ON lhp.mon_hoc_id = m.id
        JOIN giang_vien gv ON lhp.giang_vien_id = gv.id
        JOIN hoc_ky hk ON lhp.hoc_ky_id = hk.id
        WHERE lhp.id = $lhp_id";
$lhp = mysqli_fetch_assoc(mysqli_query($conn, $sql));

if (!$lhp) {
    dat_thong_bao('Không tìm thấy lớp học phần!', 'danger');
    chuyen_trang('lop_hoc_phan/index.php');
}

// Giảng viên chỉ được nhập điểm lớp mình dạy
if (vai_tro() == 'giang_vien' && $lhp['giang_vien_id'] != $_SESSION['tai_khoan']['giang_vien_id']) {
    dat_thong_bao('Bạn không phụ trách lớp học phần này!', 'danger');
    chuyen_trang('lop_hoc_phan/index.php');
}

// ===== LƯU ĐIỂM =====
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $ds_cc = isset($_POST['cc']) ? $_POST['cc'] : array();
    $ds_gk = isset($_POST['gk']) ? $_POST['gk'] : array();
    $ds_ck = isset($_POST['ck']) ? $_POST['ck'] : array();

    $so_loi = 0;
    $so_luu = 0;

    foreach ($ds_cc as $diem_id => $gia_tri) {
        $diem_id = (int)$diem_id;
        $cc = doc_diem($gia_tri);
        $gk = doc_diem(isset($ds_gk[$diem_id]) ? $ds_gk[$diem_id] : '');
        $ck = doc_diem(isset($ds_ck[$diem_id]) ? $ds_ck[$diem_id] : '');

        // Có ô nhập sai (không phải số hoặc ngoài khoảng 0-10) thì bỏ qua dòng đó
        if ($cc === false || $gk === false || $ck === false) {
            $so_loi++;
            continue;
        }

        $tong_ket = tinh_diem_tong_ket($cc, $gk, $ck);
        $chu = diem_chu($tong_ket);

        $sql = "UPDATE diem SET
                    diem_cc = " . ($cc === null ? 'NULL' : $cc) . ",
                    diem_gk = " . ($gk === null ? 'NULL' : $gk) . ",
                    diem_ck = " . ($ck === null ? 'NULL' : $ck) . ",
                    diem_tong_ket = " . ($tong_ket === null ? 'NULL' : $tong_ket) . ",
                    diem_chu = " . ($chu === null ? 'NULL' : "'$chu'") . "
                WHERE id = $diem_id AND lop_hoc_phan_id = $lhp_id";
        mysqli_query($conn, $sql);
        $so_luu++;
    }

    if ($so_loi > 0) {
        dat_thong_bao("Đã lưu $so_luu sinh viên. Có $so_loi dòng điểm không hợp lệ (điểm phải từ 0 đến 10) nên chưa được lưu.", 'warning');
    } else {
        dat_thong_bao('Lưu điểm thành công!');
    }
    chuyen_trang('diem/nhap_diem.php?lhp_id=' . $lhp_id);
}

// ===== LẤY DANH SÁCH SINH VIÊN VÀ ĐIỂM =====
$sql = "SELECT d.*, sv.ma_sv, sv.ho_ten, l.ma_lop
        FROM diem d
        JOIN sinh_vien sv ON d.sinh_vien_id = sv.id
        JOIN lop l ON sv.lop_id = l.id
        WHERE d.lop_hoc_phan_id = $lhp_id
        ORDER BY sv.ma_sv";
$result = mysqli_query($conn, $sql);

// Thống kê nhanh
$ds = array();
$tong_diem = 0;
$so_co_diem = 0;
$so_dat = 0;
while ($row = mysqli_fetch_assoc($result)) {
    $ds[] = $row;
    if ($row['diem_tong_ket'] !== null) {
        $tong_diem += $row['diem_tong_ket'];
        $so_co_diem++;
        if ($row['diem_chu'] != 'F') $so_dat++;
    }
}

$tieu_de = 'Nhập điểm';
$menu = 'lop_hoc_phan';
include '../includes/header.php';
?>

<div class="d-flex justify-content-between mb-3 no-print">
    <a href="../lop_hoc_phan/index.php" class="btn btn-secondary"><i class="bi bi-arrow-left"></i> Quay lại</a>
    <div>
        <a href="xuat_excel.php?lhp_id=<?php echo $lhp_id; ?>" class="btn btn-success"><i class="bi bi-file-earmark-excel"></i> Xuất Excel</a>
        <button onclick="window.print()" class="btn btn-outline-dark"><i class="bi bi-printer"></i> In</button>
    </div>
</div>

<div class="card mb-3">
    <div class="card-body">
        <div class="row">
            <div class="col-md-8">
                <h5 class="mb-2"><?php echo e($lhp['ten_mon']); ?> <small class="text-muted">(<?php echo e($lhp['ma_lhp']); ?>)</small></h5>
                Giảng viên: <b><?php echo e($lhp['ten_gv']); ?></b> &nbsp;|&nbsp;
                <?php echo e($lhp['ten_hoc_ky'] . ' - ' . $lhp['nam_hoc']); ?> &nbsp;|&nbsp;
                Số tín chỉ: <b><?php echo $lhp['so_tin_chi']; ?></b>
            </div>
            <div class="col-md-4 text-md-end">
                Sĩ số: <b><?php echo count($ds); ?></b> &nbsp;|&nbsp; Đã có điểm: <b><?php echo $so_co_diem; ?></b><br>
                Điểm TB lớp: <b><?php echo $so_co_diem > 0 ? number_format($tong_diem / $so_co_diem, 2) : '-'; ?></b> &nbsp;|&nbsp;
                Tỉ lệ đạt: <b><?php echo $so_co_diem > 0 ? round($so_dat * 100 / $so_co_diem) . '%' : '-'; ?></b>
            </div>
        </div>
    </div>
</div>

<?php if (count($ds) == 0) { ?>
    <div class="alert alert-info">Lớp học phần chưa có sinh viên.
        <?php if (vai_tro() == 'admin') { ?>
            <a href="../lop_hoc_phan/sinh_vien.php?id=<?php echo $lhp_id; ?>">Thêm sinh viên vào lớp</a>
        <?php } ?>
    </div>
<?php } else { ?>
    <form method="post">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="bi bi-pencil-square"></i> Bảng điểm lớp học phần</span>
                <small class="text-muted">Tổng kết = CC x 10% + GK x 30% + CK x 60%. Để trống nếu chưa có điểm.</small>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-bordered table-hover mb-0 text-center">
                        <tr>
                            <th>STT</th>
                            <th>Mã SV</th>
                            <th class="text-start">Họ tên</th>
                            <th>Lớp</th>
                            <th>Chuyên cần</th>
                            <th>Giữa kỳ</th>
                            <th>Cuối kỳ</th>
                            <th>Tổng kết</th>
                            <th>Điểm chữ</th>
                        </tr>
                        <?php foreach ($ds as $i => $row) { ?>
                            <tr class="dong-diem">
                                <td><?php echo $i + 1; ?></td>
                                <td><?php echo e($row['ma_sv']); ?></td>
                                <td class="text-start"><?php echo e($row['ho_ten']); ?></td>
                                <td><?php echo e($row['ma_lop']); ?></td>
                                <td><input type="text" name="cc[<?php echo $row['id']; ?>]" class="form-control form-control-sm o-diem mx-auto" value="<?php echo $row['diem_cc'] === null ? '' : (float)$row['diem_cc']; ?>"></td>
                                <td><input type="text" name="gk[<?php echo $row['id']; ?>]" class="form-control form-control-sm o-diem mx-auto" value="<?php echo $row['diem_gk'] === null ? '' : (float)$row['diem_gk']; ?>"></td>
                                <td><input type="text" name="ck[<?php echo $row['id']; ?>]" class="form-control form-control-sm o-diem mx-auto" value="<?php echo $row['diem_ck'] === null ? '' : (float)$row['diem_ck']; ?>"></td>
                                <td class="tong-ket fw-bold"><?php echo hien_diem($row['diem_tong_ket']); ?></td>
                                <td class="diem-chu fw-bold"><?php echo $row['diem_chu'] ? $row['diem_chu'] : '-'; ?></td>
                            </tr>
                        <?php } ?>
                    </table>
                </div>
            </div>
            <div class="card-footer text-end no-print">
                <button type="submit" class="btn btn-primary"><i class="bi bi-save"></i> Lưu bảng điểm</button>
            </div>
        </div>
    </form>
<?php } ?>

<?php include '../includes/footer.php'; ?>
