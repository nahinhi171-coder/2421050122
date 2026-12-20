<?php
   require_once 'functions.php';
   kiem_tra_quyen(array('admin'));
   $lop_id = isset($_GET['lop_id']) ? (int)$_GET['lop_id'] : 0;
   $hoc_ky_id = isset($_GET['hoc_ky_id']) ? (int)$_GET['hoc_ky_id'] : 0;

    $ds_lop = mysqli_query($conn, "SELECT * FROM lop ORDER BY ma_lop");
    $ds_hoc_ky = mysqli_query($conn, "SELECT * FROM hoc_ky ORDER BY nam_hoc DESC, ten_hoc_ky DESC");
            // Xếp loại học lực sinh viên
        $sql = "SELECT sv.id, sv.ma_sv, sv.ho_ten, l.ma_lop
                FROM sinh_vien sv
                JOIN lop l ON sv.lop_id = l.id";

        if ($lop_id > 0) {
            $sql .= " WHERE sv.lop_id = $lop_id";
        }

        $result = mysqli_query($conn, $sql);

        $ds_sv = [];
        $dem_xep_loai = [
            'Xuất sắc' => 0,
            'Giỏi' => 0,
            'Khá' => 0,
            'Trung bình' => 0,
            'Yếu' => 0,
            'Chưa có' => 0
        ];
        while ($sv = mysqli_fetch_assoc($result)) {
            $kq = tinh_gpa($sv['id'], $hoc_ky_id);
            $sv['gpa'] = $kq['gpa'];
            $sv['tin_chi'] = $kq['tin_chi_dat'] . '/' . $kq['tong_tin_chi'];
            $sv['xep_loai'] = xep_loai($sv['gpa']);

            $dem_xep_loai[$sv['xep_loai']]++;
            $ds_sv[] = $sv;
        }
        // Sắp xếp giảm dần theo GPA
        usort($ds_sv, function ($a, $b) {
    return $b['gpa'] <=> $a['gpa'];
});
        // Phổ điểm chữ
    $sql = "SELECT d.diem_chu, COUNT(*) AS so_luong
        FROM diem d
        JOIN lop_hoc_phan lhp ON d.lop_hoc_phan_id = lhp.id
        JOIN sinh_vien sv ON d.sinh_vien_id = sv.id
        WHERE d.diem_chu IS NOT NULL";
        if ($lop_id > 0) {
            $sql .= " AND sv.lop_id = $lop_id";
        }
        if ($hoc_ky_id > 0) {
            $sql .= " AND lhp.hoc_ky_id = $hoc_ky_id";
        }
        $sql .= " GROUP BY d.diem_chu";
        $result = mysqli_query($conn, $sql);
        $pho_diem = [
            'A' => 0, 'B+' => 0, 'B' => 0, 'C+' => 0,
            'C' => 0, 'D+' => 0, 'D' => 0, 'F' => 0
        ];
        $tong_luot = 0;
        while ($row = mysqli_fetch_assoc($result)) {
            $pho_diem[$row['diem_chu']] = $row['so_luong'];
            $tong_luot += $row['so_luong'];
        }
        $max_luot = max($pho_diem);
        if ($max_luot == 0) {
            $max_luot = 1;
        }
        ?>

<!-- 1. Bộ lọc lớp và học kỳ -->
<form method="GET" action="index.php" class="row g-2 mb-3 no-print">

    <!-- Giữ lại tên trang thống kê -->
    <input type="hidden" name="page_layout" value="thongke">

    <div class="col-md-3">
        <select name="lop_id" class="form-select">
            <option value="0">Tất cả lớp</option>

            <?php while ($l = mysqli_fetch_assoc($ds_lop)) { ?>
                <option value="<?php echo $l['id']; ?>"
                    <?php if ($lop_id == $l['id']) echo 'selected'; ?>>
                    <?php echo e($l['ma_lop']); ?>
                </option>
            <?php } ?>
        </select>
    </div>

    <div class="col-md-3">
        <select name="hoc_ky_id" class="form-select">
            <option value="0">Tất cả học kỳ</option>

            <?php while ($h = mysqli_fetch_assoc($ds_hoc_ky)) { ?>
                <option value="<?php echo $h['id']; ?>"
                    <?php if ($hoc_ky_id == $h['id']) echo 'selected'; ?>>
                    <?php echo e($h['ten_hoc_ky'] . ' - ' . $h['nam_hoc']); ?>
                </option>
            <?php } ?>
        </select>
    </div>

    <div class="col-md-4">
        <button type="submit" class="btn btn-primary">
            Xem thống kê
        </button>
    </div>

</form>


<!-- 2. Thống kê học lực và phổ điểm -->
<div class="row g-3 mb-3">

    <!-- Bảng xếp loại -->
    <div class="col-lg-6">
        <div class="card">
            <div class="card-header">Xếp loại học lực</div>
            <div class="card-body p-0">

                <table class="table mb-0">
                    <tr>
                        <th>Xếp loại</th>
                        <th>Thang điểm</th>
                        <th>Số sinh viên</th>
                    </tr>

                    <?php
                    $muc_xep_loai = [
                        'Xuất sắc' => '3.60 - 4.00',
                        'Giỏi' => '3.20 - 3.59',
                        'Khá' => '2.50 - 3.19',
                        'Trung bình' => '2.00 - 2.49',
                        'Yếu' => 'Dưới 2.00',
                        'Chưa có' => ''
                    ];

                    foreach ($muc_xep_loai as $ten => $thang_diem) {
                    ?>
                        <tr>
                            <td><?php echo $ten; ?></td>
                            <td><?php echo $thang_diem; ?></td>
                            <td><?php echo $dem_xep_loai[$ten]; ?></td>
                        </tr>
                    <?php } ?>

                </table>
            </div>
        </div>
    </div>


    <!-- Phổ điểm chữ -->
    <div class="col-lg-6">
        <div class="card">
            <div class="card-header">
                Phổ điểm chữ (<?php echo $tong_luot; ?> lượt điểm)
            </div>

            <div class="card-body">

                <?php foreach ($pho_diem as $chu => $so) { ?>

                    <div class="d-flex align-items-center mb-2">

                        <b style="width: 40px;">
                            <?php echo $chu; ?>
                        </b>

                        <div class="progress flex-grow-1" style="height: 20px;">
                            <div class="progress-bar bg-<?php echo mau_diem_chu($chu); ?>"
                                style="width: <?php echo round($so * 100 / $max_luot); ?>%">
                            </div>
                        </div>

                        <div class="text-end" style="width: 90px;">
                            <?php echo $so; ?>
                            (<?php echo $tong_luot > 0 ? round($so * 100 / $tong_luot) : 0; ?>%)
                        </div>

                    </div>

                <?php } ?>

            </div>
        </div>
    </div>

</div>


<!-- 3. Bảng xếp hạng sinh viên -->
<div class="card">

    <div class="card-header">
        Bảng xếp hạng sinh viên theo điểm trung bình
    </div>

    <div class="card-body p-0">

        <table class="table table-hover mb-0">

            <tr>
                <th>Hạng</th>
                <th>Mã SV</th>
                <th>Họ tên</th>
                <th>Lớp</th>
                <th>Tín chỉ</th>
                <th>Điểm TB</th>
                <th>Xếp loại</th>
            </tr>

            <?php foreach ($ds_sv as $i => $sv) { ?>

                <tr>
                    <td><?php echo $i + 1; ?></td>
                    <td><?php echo e($sv['ma_sv']); ?></td>

                    <td>
                        <a class="ho_ten" href="index.php?page_layout=bangdiem&id=<?php echo $sv['id']; ?>&nguon=thongke&lop_id=<?php echo $lop_id; ?>&hoc_ky_id=<?php echo $hoc_ky_id; ?>">
                            <?php echo e($sv['ho_ten']); ?>
                        </a>
                    </td>

                    <td><?php echo e($sv['ma_lop']); ?></td>
                    <td><?php echo $sv['tin_chi']; ?></td>

                    <td>
                        <?php echo $sv['gpa'] === null ? '-' : number_format($sv['gpa'], 2); ?>
                    </td>

                    <td><?php echo $sv['xep_loai']; ?></td>
                </tr>

            <?php } ?>

        </table>

    </div>
</div>
