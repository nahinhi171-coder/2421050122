<?php
// Hàm lấy nhanh danh sách từ SQL vào mảng
function lay_ds($conn, $sql) {
    $res = mysqli_query($conn, $sql);
    return $res ? mysqli_fetch_all($res, MYSQLI_ASSOC) : [];
}

$ds_gv   = lay_ds($conn, "SELECT * FROM giang_vien ORDER BY ma_gv");
$ds_sv   = lay_ds($conn, "SELECT * FROM sinh_vien ORDER BY ma_sv");
$ds_khoa = lay_ds($conn, "SELECT * FROM khoa");
$ds_lop  = lay_ds($conn, "SELECT * FROM lop");

$tb = "";

// Lấy dữ liệu form (giữ lại khi có lỗi)
$tenDangNhap = trim($_POST['tenDangNhap'] ?? '');
$vaitro      = trim($_POST['vaitro'] ?? '');
$tim_gv      = trim($_POST['tim_gv'] ?? '');
$tim_sv      = trim($_POST['tim_sv'] ?? '');

$ma_gv   = trim($_POST['ma_gv'] ?? '');
$ten_gv  = trim($_POST['ho_ten_gv'] ?? '');
$gt_gv   = $_POST['gioi_tinh_gv'] ?? 'Nam';
$mail_gv = trim($_POST['email_gv'] ?? '');
$sdt_gv  = trim($_POST['sdt_gv'] ?? '');
$khoa_id = (int)($_POST['khoa_id'] ?? 0);

$ma_sv     = trim($_POST['ma_sv'] ?? '');
$ten_sv    = trim($_POST['ho_ten_sv'] ?? '');
$ngay_sinh = $_POST['ngay_sinh'] ?? '';
$gt_sv     = $_POST['gioi_tinh_sv'] ?? '1';
$mail_sv   = trim($_POST['email_sv'] ?? '');
$sdt_sv    = trim($_POST['sdt_sv'] ?? '');
$dia_chi   = trim($_POST['dia_chi'] ?? '');
$lop_id    = (int)($_POST['lop_id'] ?? 0);

if (isset($_POST['tenDangNhap'])) {
    $matKhau = trim($_POST['matKhau'] ?? '');

    if ($tenDangNhap == '' || $matKhau == '' || $vaitro == '') {
        $tb = "Vui lòng nhập đầy đủ Tên đăng nhập, Mật khẩu và Vai trò!";
    } else {
        $user_esc = mysqli_real_escape_string($conn, $tenDangNhap);
        $pass_esc = mysqli_real_escape_string($conn, $matKhau);
        $vt_esc   = mysqli_real_escape_string($conn, $vaitro);

        if (mysqli_num_rows(mysqli_query($conn, "SELECT id FROM tai_khoan WHERE ten_dang_nhap = '$user_esc'")) > 0) {
            $tb = "Tên đăng nhập '$tenDangNhap' đã tồn tại!";
        } else {
            $sv_id = "NULL";
            $gv_id = "NULL";

            // 1. Xử lý Giảng viên
            if ($vaitro == 'giang_vien') {
                if ($ma_gv == '' || $ten_gv == '' || $mail_gv == '' || $sdt_gv == '' || $khoa_id == 0) {
                    $tb = "Vui lòng nhập đầy đủ thông tin giảng viên!";
                } else {
                    $ma_esc   = mysqli_real_escape_string($conn, $ma_gv);
                    $ten_esc  = mysqli_real_escape_string($conn, $ten_gv);
                    $gt_esc   = mysqli_real_escape_string($conn, $gt_gv);
                    $mail_esc = mysqli_real_escape_string($conn, $mail_gv);
                    $sdt_esc  = mysqli_real_escape_string($conn, $sdt_gv);

                    $gv_cu = mysqli_fetch_assoc(mysqli_query($conn, "SELECT id FROM giang_vien WHERE ma_gv = '$ma_esc' LIMIT 1"));
                    if ($gv_cu) {
                        $id_tim = (int)$gv_cu['id'];
                        if (mysqli_num_rows(mysqli_query($conn, "SELECT id FROM tai_khoan WHERE giang_vien_id = $id_tim")) > 0) {
                            $tb = "Giảng viên mã '$ma_gv' đã có tài khoản!";
                        } else {
                            mysqli_query($conn, "UPDATE giang_vien SET ho_ten='$ten_esc', gioi_tinh='$gt_esc', email='$mail_esc', so_dien_thoai='$sdt_esc', khoa_id=$khoa_id WHERE id=$id_tim");
                            $gv_id = $id_tim;
                        }
                    } else {
                        mysqli_query($conn, "INSERT INTO giang_vien (ma_gv, ho_ten, gioi_tinh, email, so_dien_thoai, khoa_id)
                                             VALUES ('$ma_esc', '$ten_esc', '$gt_esc', '$mail_esc', '$sdt_esc', $khoa_id)");
                        $gv_id = mysqli_insert_id($conn);
                    }
                }
            }

            // 2. Xử lý Sinh viên
            elseif ($vaitro == 'sinh_vien') {
                if ($ma_sv == '' || $ten_sv == '' || $ngay_sinh == '' || $mail_sv == '' || $sdt_sv == '' || $dia_chi == '' || $lop_id == 0) {
                    $tb = "Vui lòng nhập đầy đủ thông tin sinh viên!";
                } else {
                    $ma_esc   = mysqli_real_escape_string($conn, $ma_sv);
                    $ten_esc  = mysqli_real_escape_string($conn, $ten_sv);
                    $ns_esc   = mysqli_real_escape_string($conn, $ngay_sinh);
                    $gt_int   = (int)$gt_sv;
                    $mail_esc = mysqli_real_escape_string($conn, $mail_sv);
                    $sdt_esc  = mysqli_real_escape_string($conn, $sdt_sv);
                    $dc_esc   = mysqli_real_escape_string($conn, $dia_chi);

                    $sv_cu = mysqli_fetch_assoc(mysqli_query($conn, "SELECT id FROM sinh_vien WHERE ma_sv = '$ma_esc' LIMIT 1"));
                    if ($sv_cu) {
                        $id_tim = (int)$sv_cu['id'];
                        if (mysqli_num_rows(mysqli_query($conn, "SELECT id FROM tai_khoan WHERE sinh_vien_id = $id_tim")) > 0) {
                            $tb = "Sinh viên mã '$ma_sv' đã có tài khoản!";
                        } else {
                            mysqli_query($conn, "UPDATE sinh_vien SET ho_ten='$ten_esc', ngay_sinh='$ns_esc', gioi_tinh=$gt_int, email='$mail_esc', so_dien_thoai='$sdt_esc', dia_chi='$dc_esc', lop_id=$lop_id WHERE id=$id_tim");
                            $sv_id = $id_tim;
                        }
                    } else {
                        mysqli_query($conn, "INSERT INTO sinh_vien (ma_sv, ho_ten, ngay_sinh, gioi_tinh, email, so_dien_thoai, dia_chi, lop_id)
                                             VALUES ('$ma_esc', '$ten_esc', '$ns_esc', $gt_int, '$mail_esc', '$sdt_esc', '$dc_esc', $lop_id)");
                        $sv_id = mysqli_insert_id($conn);
                    }
                }
            }

            // 3. Lưu tài khoản
            if ($tb == '') {
                $sql = "INSERT INTO tai_khoan (ten_dang_nhap, mat_khau, vai_tro, sinh_vien_id, giang_vien_id)
                        VALUES ('$user_esc', '$pass_esc', '$vt_esc', $sv_id, $gv_id)";
                if (mysqli_query($conn, $sql)) {
                    echo "<script>alert('Thêm tài khoản thành công!'); window.location.href='index.php?page_layout=taikhoan';</script>";
                    exit;
                }
                $tb = "Thêm tài khoản thất bại!";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Thêm Tài Khoản</title>
    <style>
        .khoi1 { border: 1px solid #000; border-radius: 10px; width: 340px; margin: 3vh auto; background: #168bd4; padding: 16px; color: #fff; font-family: Arial, sans-serif; }
        .khoi1 label { display: block; margin-top: 6px; font-size: 14px; }
        .khoi1 input[type="text"], .khoi1 input[type="password"], .khoi1 input[type="date"],
        .khoi1 input[type="email"], .khoi1 input[list], .khoi1 select {
            width: 100%; padding: 7px; margin: 5px 0; box-sizing: border-box;
            border: 1px solid #ccc; border-radius: 3px; font-size: 14px; background: #fff; color: #000;
        }
        .radio-group { margin: 6px 0; font-size: 14px; }
        .radio-group input { width: auto; margin-left: 6px; }
        hr { border: 0; border-top: 1px solid rgba(255,255,255,0.4); margin: 12px 0; }
        button { width: 100%; padding: 8px; margin-top: 10px; cursor: pointer; font-weight: bold; }
        h5 { text-align: center; margin: 0 0 10px; font-size: 16px; }
    </style>
</head>
<body>
    <h3>Thêm tài khoản</h3>

    <form class="khoi1" action="index.php?page_layout=themtaikhoan" method="POST" autocomplete="off">
        <h5>Thông tin tài khoản</h5>

        <label>Tên đăng nhập</label>
        <input type="text" name="tenDangNhap" value="<?php echo htmlspecialchars($tenDangNhap); ?>" placeholder="Tên đăng nhập">

        <label>Mật khẩu</label>
        <input type="password" name="matKhau" autocomplete="new-password" placeholder="Mật khẩu">

        <label>Vai trò</label>
        <select name="vaitro" id="vaitro" onchange="hienThiForm()">
            <option value="">-- Chọn vai trò --</option>
            
            <option value="giang_vien" <?php if ($vaitro == 'giang_vien') echo 'selected'; ?>>Giảng viên</option>
            <option value="sinh_vien" <?php if ($vaitro == 'sinh_vien') echo 'selected'; ?>>Sinh viên</option>
        </select>

        <!-- Form Giảng viên -->
        <div id="form_gv" style="display:none;">
            <hr>
            <label>Tìm Giảng viên (hoặc nhập mới bên dưới)</label>
            <input list="list_gv" name="tim_gv" id="tim_gv" value="<?php echo htmlspecialchars($tim_gv); ?>" oninput="chonGV()" placeholder="-- Tìm giảng viên có sẵn --">
            <datalist id="list_gv">
                <?php foreach ($ds_gv as $gv) { ?>
                    <option value="<?php echo htmlspecialchars($gv['ma_gv'] . ' - ' . $gv['ho_ten']); ?>">
                <?php } ?>
            </datalist>

            <input type="text" name="ma_gv" id="ma_gv" value="<?php echo htmlspecialchars($ma_gv); ?>" placeholder="Mã Giảng Viên">
            <input type="text" name="ho_ten_gv" id="ho_ten_gv" value="<?php echo htmlspecialchars($ten_gv); ?>" placeholder="Họ và Tên">
            <div class="radio-group">
                Giới tính:
                <input type="radio" name="gioi_tinh_gv" id="gt_gv_nam" value="Nam" <?php if ($gt_gv == 'Nam') echo 'checked'; ?>> Nam
                <input type="radio" name="gioi_tinh_gv" id="gt_gv_nu" value="Nữ" <?php if ($gt_gv == 'Nữ') echo 'checked'; ?>> Nữ
            </div>
            <input type="email" name="email_gv" id="email_gv" value="<?php echo htmlspecialchars($mail_gv); ?>" placeholder="Email">
            <input type="text" name="sdt_gv" id="sdt_gv" value="<?php echo htmlspecialchars($sdt_gv); ?>" placeholder="Số Điện Thoại">

            <label>Khoa</label>
            <select name="khoa_id" id="khoa_id">
                <option value="0">-- Chọn Khoa --</option>
                <?php foreach ($ds_khoa as $k) { ?>
                    <option value="<?php echo $k['id']; ?>" <?php if ($khoa_id == $k['id']) echo 'selected'; ?>>
                        <?php echo htmlspecialchars($k['ten_khoa']); ?>
                    </option>
                <?php } ?>
            </select>
        </div>

        <!-- Form Sinh viên -->
        <div id="form_sv" style="display:none;">
            <hr>
            <label>Tìm Sinh viên (hoặc nhập mới bên dưới)</label>
            <input list="list_sv" name="tim_sv" id="tim_sv" value="<?php echo htmlspecialchars($tim_sv); ?>" oninput="chonSV()" placeholder="-- Tìm sinh viên có sẵn --">
            <datalist id="list_sv">
                <?php foreach ($ds_sv as $sv) { ?>
                    <option value="<?php echo htmlspecialchars($sv['ma_sv'] . ' - ' . $sv['ho_ten']); ?>">
                <?php } ?>
            </datalist>

            <input type="text" name="ma_sv" id="ma_sv" value="<?php echo htmlspecialchars($ma_sv); ?>" placeholder="Mã Sinh Viên">
            <input type="text" name="ho_ten_sv" id="ho_ten_sv" value="<?php echo htmlspecialchars($ten_sv); ?>" placeholder="Họ và Tên">
            <label>Ngày sinh</label>
            <input type="date" name="ngay_sinh" id="ngay_sinh" value="<?php echo htmlspecialchars($ngay_sinh); ?>">
            <div class="radio-group">
                Giới tính:
                <input type="radio" name="gioi_tinh_sv" id="gt_sv_nam" value="1" <?php if ($gt_sv == '1') echo 'checked'; ?>> Nam
                <input type="radio" name="gioi_tinh_sv" id="gt_sv_nu" value="0" <?php if ($gt_sv == '0') echo 'checked'; ?>> Nữ
            </div>
            <input type="email" name="email_sv" id="email_sv" value="<?php echo htmlspecialchars($mail_sv); ?>" placeholder="Email">
            <input type="text" name="sdt_sv" id="sdt_sv" value="<?php echo htmlspecialchars($sdt_sv); ?>" placeholder="Số Điện Thoại">
            <input type="text" name="dia_chi" id="dia_chi" value="<?php echo htmlspecialchars($dia_chi); ?>" placeholder="Địa Chỉ">

            <label>Lớp</label>
            <select name="lop_id" id="lop_id">
                <option value="0">-- Chọn Lớp --</option>
                <?php foreach ($ds_lop as $l) { ?>
                    <option value="<?php echo $l['id']; ?>" <?php if ($lop_id == $l['id']) echo 'selected'; ?>>
                        <?php echo htmlspecialchars($l['ma_lop']); ?>
                    </option>
                <?php } ?>
            </select>
        </div>

        <button type="submit">Thêm</button>
    </form>

    <?php if ($tb != '') { ?>
        <p style="color:red; text-align:center;"><?php echo htmlspecialchars($tb); ?></p>
    <?php } ?>

    <script>
        var dataGV = <?php echo json_encode($ds_gv, JSON_UNESCAPED_UNICODE); ?>;
        var dataSV = <?php echo json_encode($ds_sv, JSON_UNESCAPED_UNICODE); ?>;

        function hienThiForm() {
            var vt = document.getElementById('vaitro').value;
            document.getElementById('form_gv').style.display = (vt === 'giang_vien') ? 'block' : 'none';
            document.getElementById('form_sv').style.display = (vt === 'sinh_vien') ? 'block' : 'none';
        }

        function chonGV() {
            var val = document.getElementById('tim_gv').value.trim();
            var gv = dataGV.find(x => (x.ma_gv + ' - ' + x.ho_ten) === val || x.ma_gv === val);
            if (!gv) return;

            ma_gv.value     = gv.ma_gv || '';
            ho_ten_gv.value = gv.ho_ten || '';
            email_gv.value  = gv.email || '';
            sdt_gv.value    = gv.so_dien_thoai || '';
            khoa_id.value   = gv.khoa_id || '0';
            (gv.gioi_tinh === 'Nữ' ? gt_gv_nu : gt_gv_nam).checked = true;
        }

        function chonSV() {
            var val = document.getElementById('tim_sv').value.trim();
            var sv = dataSV.find(x => (x.ma_sv + ' - ' + x.ho_ten) === val || x.ma_sv === val);
            if (!sv) return;

            ma_sv.value     = sv.ma_sv || '';
            ho_ten_sv.value = sv.ho_ten || '';
            ngay_sinh.value = sv.ngay_sinh || '';
            email_sv.value  = sv.email || '';
            sdt_sv.value    = sv.so_dien_thoai || '';
            dia_chi.value   = sv.dia_chi || '';
            lop_id.value    = sv.lop_id || '0';
            (sv.gioi_tinh == '0' || sv.gioi_tinh === 'Nữ' ? gt_sv_nu : gt_sv_nam).checked = true;
        }

        hienThiForm();
    </script>
</body>
</html>