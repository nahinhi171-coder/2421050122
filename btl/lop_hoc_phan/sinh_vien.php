
<?php
require_once __DIR__ . '/../functions.php';

kiem_tra_quyen(array('admin'));

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id <= 0) {
    chuyen_trang('index.php?page_layout=lophocphan');
}

// Lấy thông tin lớp học phần
$sql = "SELECT lhp.*, m.ten_mon, gv.ho_ten AS ten_gv,
        hk.ten_hoc_ky, hk.nam_hoc
        FROM lop_hoc_phan lhp
        JOIN mon_hoc m ON lhp.mon_hoc_id = m.id
        JOIN giang_vien gv ON lhp.giang_vien_id = gv.id
        JOIN hoc_ky hk ON lhp.hoc_ky_id = hk.id
        WHERE lhp.id = $id";

$lhp = mysqli_fetch_assoc(mysqli_query($conn, $sql));

if (!$lhp) {
    dat_thong_bao('Không tìm thấy lớp học phần!', 'danger');
    chuyen_trang('index.php?page_layout=lophocphan');
}

// Thêm cả lớp hành chính
if (isset($_POST['them_ca_lop'])) {
    $lop_id = (int)$_POST['lop_id'];

    mysqli_query($conn, "INSERT IGNORE INTO diem (sinh_vien_id, lop_hoc_phan_id)
                         SELECT id, $id FROM sinh_vien WHERE lop_id = $lop_id");

    dat_thong_bao('Đã thêm sinh viên vào lớp học phần!');
    chuyen_trang("index.php?page_layout=sinhvienlhp&id=$id");
}

// Thêm một sinh viên
if (isset($_POST['them_mot_sv'])) {
    $ma_sv = lam_sach($_POST['ma_sv']);

    $sv = mysqli_fetch_assoc(mysqli_query($conn,
        "SELECT * FROM sinh_vien WHERE ma_sv = '$ma_sv'"));

    if ($sv) {
        mysqli_query($conn, "INSERT IGNORE INTO diem (sinh_vien_id, lop_hoc_phan_id)
                             VALUES ({$sv['id']}, $id)");
        dat_thong_bao('Đã thêm sinh viên!');
    } else {
        dat_thong_bao('Không tìm thấy sinh viên!', 'danger');
    }

   chuyen_trang("index.php?page_layout=sinhvienlhp&id=$id");
}

// Xóa sinh viên khỏi lớp
if (isset($_GET['bo'])) {
    $diem_id = (int)$_GET['bo'];

    mysqli_query($conn, "DELETE FROM diem
                         WHERE id = $diem_id AND lop_hoc_phan_id = $id");

    dat_thong_bao('Đã xóa sinh viên khỏi lớp!');
    chuyen_trang("index.php?page_layout=sinhvienlhp&id=$id");
}

// Danh sách sinh viên
$ds_sv = mysqli_query($conn, "SELECT d.id AS diem_id, sv.ma_sv,
    sv.ho_ten, sv.ngay_sinh, l.ma_lop
    FROM diem d
    JOIN sinh_vien sv ON d.sinh_vien_id = sv.id
    JOIN lop l ON sv.lop_id = l.id
    WHERE d.lop_hoc_phan_id = $id
    ORDER BY sv.ma_sv");

// Danh sách lớp hành chính
$ds_lop = mysqli_query($conn, "SELECT * FROM lop ORDER BY ma_lop");

?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Danh sách sinh viên lớp học phần</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <link rel="stylesheet" href="giaodien/style.css">
</head>

<body>

<a href="index.php?page_layout=lophocphan" class="btn btn-secondary mb-3">
    <i class="bi bi-arrow-left"></i> Quay lại
</a>

<div class="card mb-3">
    <div class="card-body">
        <h5><?php echo e($lhp['ma_lhp'] . ' - ' . $lhp['ten_mon']); ?></h5>
        Giảng viên: <b><?php echo e($lhp['ten_gv']); ?></b> |
        <?php echo e($lhp['ten_hoc_ky'] . ' - ' . $lhp['nam_hoc']); ?> |
        Sĩ số: <b><?php echo mysqli_num_rows($ds_sv); ?></b>
    </div>
</div>

<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">Sinh viên trong lớp</div>
            <table class="table table-bordered">
                <tr>
                    <th>STT</th>
                    <th>Mã SV</th>
                    <th>Họ tên</th>
                    <th>Ngày sinh</th>
                    <th>Lớp</th>
                    <th></th>
                </tr>

                <?php
                $stt = 1;
                while ($sv = mysqli_fetch_assoc($ds_sv)) {
                ?>
                    <tr>
                        <td><?php echo $stt++; ?></td>
                        <td><?php echo e($sv['ma_sv']); ?></td>
                        <td><?php echo e($sv['ho_ten']); ?></td>
                        <td><?php echo $sv['ngay_sinh']; ?></td>
                        <td><?php echo e($sv['ma_lop']); ?></td>
                        <td>
                            <a href="index.php?page_layout=sinhvienlhp&id=<?php echo $id; ?>&bo=<?php echo $sv['diem_id']; ?>"
                               class="btn btn-danger btn-sm"
                               onclick="return confirm('Bạn có muốn xóa sinh viên này?')">
                                Xóa
                            </a>
                        </td>
                    </tr>
                <?php } ?>

                <?php if ($stt == 1) { ?>
                    <tr>
                        <td colspan="6">Lớp chưa có sinh viên</td>
                    </tr>
                <?php } ?>
            </table>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card mb-3">
            <div class="card-header">Thêm cả lớp hành chính</div>
            <div class="card-body">
                <form method="post">
                    <select name="lop_id" class="form-select mb-2" required>
                        <option value="">-- Chọn lớp --</option>

                        <?php while ($lop = mysqli_fetch_assoc($ds_lop)) { ?>
                            <option value="<?php echo $lop['id']; ?>">
                                <?php echo e($lop['ma_lop']); ?>
                            </option>
                        <?php } ?>
                    </select>

                    <button name="them_ca_lop" class="btn btn-primary w-100">
                        Thêm cả lớp
                    </button>
                </form>
            </div>
        </div>

        <div class="card">
            <div class="card-header">Thêm một sinh viên</div>
            <div class="card-body">
                <form method="post">
                    <input type="text" name="ma_sv"
                           class="form-control mb-2"
                           placeholder="Nhập mã sinh viên" required>

                    <button name="them_mot_sv" class="btn btn-success w-100">
                        Thêm sinh viên
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
</body>
</html>

