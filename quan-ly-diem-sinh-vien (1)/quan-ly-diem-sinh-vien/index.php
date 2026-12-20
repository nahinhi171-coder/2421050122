<?php
require_once 'includes/functions.php';
kiem_tra_quyen();

$tieu_de = 'Trang chủ';
$menu = 'trang_chu';
$tk = $_SESSION['tai_khoan'];

// Hàm nhỏ: đếm số dòng của 1 câu SQL dạng SELECT COUNT(*)
function dem($sql)
{
    global $conn;
    $row = mysqli_fetch_row(mysqli_query($conn, $sql));
    return $row[0];
}

include 'includes/header.php';
?>

<?php if ($tk['vai_tro'] == 'admin') { ?>
    <?php
    // ===== TRANG CHỦ CỦA ADMIN =====
    $so_sv = dem("SELECT COUNT(*) FROM sinh_vien");
    $so_gv = dem("SELECT COUNT(*) FROM giang_vien");
    $so_mon = dem("SELECT COUNT(*) FROM mon_hoc");
    $so_lhp = dem("SELECT COUNT(*) FROM lop_hoc_phan");

    // Học kỳ mới nhất
    $hk_moi = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM hoc_ky ORDER BY nam_hoc DESC, ten_hoc_ky DESC LIMIT 1"));

    // Các lớp học phần của học kỳ mới nhất và tiến độ nhập điểm
    $ds_lhp = array();
    if ($hk_moi) {
        $sql = "SELECT lhp.id, lhp.ma_lhp, m.ten_mon, gv.ho_ten AS ten_gv,
                       COUNT(d.id) AS so_sv,
                       SUM(CASE WHEN d.diem_tong_ket IS NOT NULL THEN 1 ELSE 0 END) AS da_nhap
                FROM lop_hoc_phan lhp
                JOIN mon_hoc m ON lhp.mon_hoc_id = m.id
                JOIN giang_vien gv ON lhp.giang_vien_id = gv.id
                LEFT JOIN diem d ON d.lop_hoc_phan_id = lhp.id
                WHERE lhp.hoc_ky_id = " . $hk_moi['id'] . "
                GROUP BY lhp.id
                ORDER BY lhp.ma_lhp";
        $result = mysqli_query($conn, $sql);
        while ($row = mysqli_fetch_assoc($result)) {
            $ds_lhp[] = $row;
        }
    }

    // Top 5 sinh viên có điểm trung bình cao nhất
    $ds_sv = array();
    $result = mysqli_query($conn, "SELECT sv.id, sv.ma_sv, sv.ho_ten, l.ma_lop FROM sinh_vien sv JOIN lop l ON sv.lop_id = l.id");
    while ($row = mysqli_fetch_assoc($result)) {
        $kq = tinh_gpa($row['id']);
        if ($kq['gpa'] !== null) {
            $row['gpa'] = $kq['gpa'];
            $ds_sv[] = $row;
        }
    }
    usort($ds_sv, function ($a, $b) {
        return $b['gpa'] <=> $a['gpa'];
    });
    $top_sv = array_slice($ds_sv, 0, 5);
    ?>

    <div class="row g-3 mb-4">
        <div class="col-md-3">
            <div class="stat-box bg-xanh">
                <div><div class="so"><?php echo $so_sv; ?></div>Sinh viên</div>
                <i class="bi bi-person-badge"></i>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stat-box bg-la">
                <div><div class="so"><?php echo $so_gv; ?></div>Giảng viên</div>
                <i class="bi bi-person-video3"></i>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stat-box bg-cam">
                <div><div class="so"><?php echo $so_mon; ?></div>Môn học</div>
                <i class="bi bi-book"></i>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stat-box bg-tim">
                <div><div class="so"><?php echo $so_lhp; ?></div>Lớp học phần</div>
                <i class="bi bi-journal-text"></i>
            </div>
        </div>
    </div>

    <div class="row g-3">
        <div class="col-lg-7">
            <div class="card">
                <div class="card-header">
                    <i class="bi bi-hourglass-split"></i> Tiến độ nhập điểm
                    <?php if ($hk_moi) echo '- ' . e($hk_moi['ten_hoc_ky'] . ' ' . $hk_moi['nam_hoc']); ?>
                </div>
                <div class="card-body p-0">
                    <table class="table mb-0">
                        <tr><th>Lớp HP</th><th>Môn học</th><th>Giảng viên</th><th>Tiến độ</th></tr>
                        <?php foreach ($ds_lhp as $lhp) {
                            $phan_tram = $lhp['so_sv'] > 0 ? round($lhp['da_nhap'] * 100 / $lhp['so_sv']) : 0; ?>
                            <tr>
                                <td><a href="diem/nhap_diem.php?lhp_id=<?php echo $lhp['id']; ?>"><?php echo e($lhp['ma_lhp']); ?></a></td>
                                <td><?php echo e($lhp['ten_mon']); ?></td>
                                <td><?php echo e($lhp['ten_gv']); ?></td>
                                <td style="width: 150px;">
                                    <div class="progress" title="<?php echo $lhp['da_nhap'] . '/' . $lhp['so_sv']; ?>">
                                        <div class="progress-bar <?php echo $phan_tram == 100 ? 'bg-success' : ''; ?>" style="width: <?php echo $phan_tram; ?>%"><?php echo $phan_tram; ?>%</div>
                                    </div>
                                </td>
                            </tr>
                        <?php } ?>
                        <?php if (count($ds_lhp) == 0) { ?>
                            <tr><td colspan="4" class="text-center text-muted">Chưa có lớp học phần</td></tr>
                        <?php } ?>
                    </table>
                </div>
            </div>
        </div>
        <div class="col-lg-5">
            <div class="card">
                <div class="card-header"><i class="bi bi-trophy"></i> Top 5 sinh viên có điểm TB cao nhất</div>
                <div class="card-body p-0">
                    <table class="table mb-0">
                        <tr><th>#</th><th>Sinh viên</th><th>Lớp</th><th>GPA</th></tr>
                        <?php foreach ($top_sv as $i => $sv) { ?>
                            <tr>
                                <td><?php echo $i + 1; ?></td>
                                <td><a href="bang_diem.php?id=<?php echo $sv['id']; ?>"><?php echo e($sv['ho_ten']); ?></a></td>
                                <td><?php echo e($sv['ma_lop']); ?></td>
                                <td><b><?php echo number_format($sv['gpa'], 2); ?></b></td>
                            </tr>
                        <?php } ?>
                    </table>
                </div>
            </div>
        </div>
    </div>

<?php } elseif ($tk['vai_tro'] == 'giang_vien') { ?>
    <?php
    // ===== TRANG CHỦ CỦA GIẢNG VIÊN =====
    $gv_id = (int)$tk['giang_vien_id'];
    $gv = mysqli_fetch_assoc(mysqli_query($conn, "SELECT gv.*, k.ten_khoa FROM giang_vien gv JOIN khoa k ON gv.khoa_id = k.id WHERE gv.id = $gv_id"));

    $sql = "SELECT lhp.id, lhp.ma_lhp, m.ten_mon, hk.ten_hoc_ky, hk.nam_hoc,
                   COUNT(d.id) AS so_sv,
                   SUM(CASE WHEN d.diem_tong_ket IS NOT NULL THEN 1 ELSE 0 END) AS da_nhap
            FROM lop_hoc_phan lhp
            JOIN mon_hoc m ON lhp.mon_hoc_id = m.id
            JOIN hoc_ky hk ON lhp.hoc_ky_id = hk.id
            LEFT JOIN diem d ON d.lop_hoc_phan_id = lhp.id
            WHERE lhp.giang_vien_id = $gv_id
            GROUP BY lhp.id
            ORDER BY hk.nam_hoc DESC, hk.ten_hoc_ky DESC";
    $result = mysqli_query($conn, $sql);
    ?>
    <div class="row g-3">
        <div class="col-lg-4">
            <div class="card">
                <div class="card-header"><i class="bi bi-person-video3"></i> Thông tin giảng viên</div>
                <div class="card-body">
                    <p><b>Mã GV:</b> <?php echo e($gv['ma_gv']); ?></p>
                    <p><b>Họ tên:</b> <?php echo e($gv['ho_ten']); ?></p>
                    <p><b>Khoa:</b> <?php echo e($gv['ten_khoa']); ?></p>
                    <p><b>Email:</b> <?php echo e($gv['email']); ?></p>
                    <p class="mb-0"><b>Điện thoại:</b> <?php echo e($gv['so_dien_thoai']); ?></p>
                </div>
            </div>
        </div>
        <div class="col-lg-8">
            <div class="card">
                <div class="card-header"><i class="bi bi-journal-text"></i> Các lớp học phần tôi giảng dạy</div>
                <div class="card-body p-0">
                    <table class="table mb-0">
                        <tr><th>Lớp HP</th><th>Môn học</th><th>Học kỳ</th><th>Đã nhập điểm</th><th></th></tr>
                        <?php while ($row = mysqli_fetch_assoc($result)) { ?>
                            <tr>
                                <td><?php echo e($row['ma_lhp']); ?></td>
                                <td><?php echo e($row['ten_mon']); ?></td>
                                <td><?php echo e($row['ten_hoc_ky'] . ' (' . $row['nam_hoc'] . ')'); ?></td>
                                <td>
                                    <?php echo $row['da_nhap'] . '/' . $row['so_sv']; ?>
                                    <?php if ($row['so_sv'] > 0 && $row['da_nhap'] == $row['so_sv']) { ?>
                                        <span class="badge bg-success">Hoàn thành</span>
                                    <?php } ?>
                                </td>
                                <td><a href="diem/nhap_diem.php?lhp_id=<?php echo $row['id']; ?>" class="btn btn-sm btn-primary"><i class="bi bi-pencil-square"></i> Nhập điểm</a></td>
                            </tr>
                        <?php } ?>
                    </table>
                </div>
            </div>
        </div>
    </div>

<?php } else { ?>
    <?php
    // ===== TRANG CHỦ CỦA SINH VIÊN =====
    $sv_id = (int)$tk['sinh_vien_id'];
    $sv = mysqli_fetch_assoc(mysqli_query($conn, "SELECT sv.*, l.ten_lop, k.ten_khoa FROM sinh_vien sv JOIN lop l ON sv.lop_id = l.id JOIN khoa k ON l.khoa_id = k.id WHERE sv.id = $sv_id"));
    $kq = tinh_gpa($sv_id);
    $so_mon_dang_hoc = dem("SELECT COUNT(*) FROM diem WHERE sinh_vien_id = $sv_id AND diem_tong_ket IS NULL");
    ?>
    <div class="row g-3 mb-4">
        <div class="col-md-3">
            <div class="stat-box bg-xanh">
                <div><div class="so"><?php echo $kq['gpa'] === null ? '-' : number_format($kq['gpa'], 2); ?></div>Điểm TB tích luỹ (hệ 4)</div>
                <i class="bi bi-graph-up"></i>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stat-box bg-la">
                <div><div class="so"><?php echo $kq['tin_chi_dat']; ?></div>Tín chỉ tích luỹ</div>
                <i class="bi bi-check2-circle"></i>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stat-box bg-cam">
                <div><div class="so"><?php echo $so_mon_dang_hoc; ?></div>Môn đang học</div>
                <i class="bi bi-hourglass-split"></i>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stat-box bg-tim">
                <div><div class="so" style="font-size: 22px;"><?php echo xep_loai($kq['gpa']); ?></div>Xếp loại học lực</div>
                <i class="bi bi-award"></i>
            </div>
        </div>
    </div>

    <div class="card" style="max-width: 600px;">
        <div class="card-header"><i class="bi bi-person-badge"></i> Thông tin sinh viên</div>
        <div class="card-body">
            <table class="table table-borderless mb-2">
                <tr><td width="150"><b>Mã sinh viên</b></td><td><?php echo e($sv['ma_sv']); ?></td></tr>
                <tr><td><b>Họ tên</b></td><td><?php echo e($sv['ho_ten']); ?></td></tr>
                <tr><td><b>Ngày sinh</b></td><td><?php echo $sv['ngay_sinh'] ? date('d/m/Y', strtotime($sv['ngay_sinh'])) : ''; ?></td></tr>
                <tr><td><b>Giới tính</b></td><td><?php echo e($sv['gioi_tinh']); ?></td></tr>
                <tr><td><b>Lớp</b></td><td><?php echo e($sv['ten_lop']); ?></td></tr>
                <tr><td><b>Khoa</b></td><td><?php echo e($sv['ten_khoa']); ?></td></tr>
                <tr><td><b>Email</b></td><td><?php echo e($sv['email']); ?></td></tr>
            </table>
            <a href="bang_diem.php" class="btn btn-primary"><i class="bi bi-card-checklist"></i> Xem bảng điểm</a>
        </div>
    </div>
<?php } ?>

<?php include 'includes/footer.php'; ?>
