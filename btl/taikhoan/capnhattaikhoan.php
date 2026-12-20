<?php
$id = (int)$_GET['id'];

// Lấy thông tin tài khoản + giảng viên/sinh viên đang liên kết
$sql_tk = "SELECT tk.*,
                  sv.ma_sv, sv.ho_ten AS sv_ten, sv.ngay_sinh, sv.gioi_tinh AS sv_gt,
                  sv.email AS sv_email, sv.so_dien_thoai AS sv_sdt, sv.dia_chi, sv.lop_id,
                  gv.ma_gv, gv.ho_ten AS gv_ten, gv.gioi_tinh AS gv_gt,
                  gv.email AS gv_email, gv.so_dien_thoai AS gv_sdt, gv.khoa_id
           FROM tai_khoan tk
           LEFT JOIN sinh_vien sv ON tk.sinh_vien_id = sv.id
           LEFT JOIN giang_vien gv ON tk.giang_vien_id = gv.id
           WHERE tk.id = $id";
$tk = mysqli_fetch_assoc(mysqli_query($conn, $sql_tk));

if (!$tk) {
    echo "<p style='color:red; text-align:center;'>Không tìm thấy tài khoản!</p>";
    return;
}

$ds_khoa = mysqli_query($conn, "SELECT * FROM khoa");
$ds_lop  = mysqli_query($conn, "SELECT * FROM lop");
$thong_bao = "";

// Xử lý khi bấm nút Cập Nhật
if (isset($_POST['tenDangNhap'])) {
    $tenDangNhap = trim($_POST['tenDangNhap']);
    $matKhau     = trim($_POST['matKhau']);
    $vaitro      = $_POST['vaitro'];

    if ($matKhau == '') {
        $matKhau = $tk['mat_khau']; // Giữ nguyên mật khẩu cũ nếu để trống
    }

    if ($tenDangNhap == '' || $vaitro == '') {
        $thong_bao = "Vui lòng nhập tên đăng nhập và vai trò!";
    } else {
        $sv_id = "NULL";
        $gv_id = "NULL";

        // 1. Nếu là Giảng viên -> cập nhật hoặc thêm mới vào bảng giang_vien
        if ($vaitro == 'giang_vien') {
            $ma_gv    = trim($_POST['ma_gv']);
            $ho_ten   = trim($_POST['ho_ten_gv']);
            $gt       = $_POST['gioi_tinh_gv'];
            $email    = trim($_POST['email_gv']);
            $sdt      = trim($_POST['sdt_gv']);
            $khoa_id  = (int)$_POST['khoa_id'];

            if ($ma_gv == '' || $ho_ten == '' || $email == '' || $sdt == '' || $khoa_id == 0) {
                $thong_bao = "Vui lòng nhập đầy đủ thông tin giảng viên!";
            } else {
                if (!empty($tk['giang_vien_id'])) {
                    $id_gv = (int)$tk['giang_vien_id'];
                    mysqli_query($conn, "UPDATE giang_vien SET
                        ma_gv='$ma_gv', ho_ten='$ho_ten', gioi_tinh='$gt',
                        email='$email', so_dien_thoai='$sdt', khoa_id=$khoa_id
                        WHERE id=$id_gv");
                    $gv_id = $id_gv;
                } else {
                    mysqli_query($conn, "INSERT INTO giang_vien (ma_gv, ho_ten, gioi_tinh, email, so_dien_thoai, khoa_id)
                        VALUES ('$ma_gv', '$ho_ten', '$gt', '$email', '$sdt', $khoa_id)");
                    $gv_id = mysqli_insert_id($conn);
                }
            }
        }

        // 2. Nếu là Sinh viên -> cập nhật hoặc thêm mới vào bảng sinh_vien
        elseif ($vaitro == 'sinh_vien') {
            $ma_sv     = trim($_POST['ma_sv']);
            $ho_ten    = trim($_POST['ho_ten_sv']);
            $ngay_sinh = $_POST['ngay_sinh'];
            $gt        = $_POST['gioi_tinh_sv'];
            $email     = trim($_POST['email_sv']);
            $sdt       = trim($_POST['sdt_sv']);
            $dia_chi   = trim($_POST['dia_chi']);
            $lop_id    = (int)$_POST['lop_id'];

            if ($ma_sv == '' || $ho_ten == '' || $ngay_sinh == '' || $email == '' || $sdt == '' || $dia_chi == '' || $lop_id == 0) {
                $thong_bao = "Vui lòng nhập đầy đủ thông tin sinh viên!";
            } else {
                if (!empty($tk['sinh_vien_id'])) {
                    $id_sv = (int)$tk['sinh_vien_id'];
                    mysqli_query($conn, "UPDATE sinh_vien SET
                        ma_sv='$ma_sv', ho_ten='$ho_ten', ngay_sinh='$ngay_sinh', gioi_tinh='$gt',
                        email='$email', so_dien_thoai='$sdt', dia_chi='$dia_chi', lop_id=$lop_id
                        WHERE id=$id_sv");
                    $sv_id = $id_sv;
                } else {
                    mysqli_query($conn, "INSERT INTO sinh_vien (ma_sv, ho_ten, ngay_sinh, gioi_tinh, email, so_dien_thoai, dia_chi, lop_id)
                        VALUES ('$ma_sv', '$ho_ten', '$ngay_sinh', '$gt', '$email', '$sdt', '$dia_chi', $lop_id)");
                    $sv_id = mysqli_insert_id($conn);
                }
            }
        }

        // 3. Cập nhật bảng tai_khoan
        if ($thong_bao == '') {
            $sql_update = "UPDATE tai_khoan SET
                           ten_dang_nhap = '$tenDangNhap',
                           mat_khau = '$matKhau',
                           vai_tro = '$vaitro',
                           sinh_vien_id = $sv_id,
                           giang_vien_id = $gv_id
                           WHERE id = $id";

            if (mysqli_query($conn, $sql_update)) {
                echo "<script>
                        alert('Cập nhật thành công!');
                        window.location.href='index.php?page_layout=taikhoan';
                      </script>";
                exit;
            } else {
                $thong_bao = "Cập nhật thất bại!";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Cập nhật Tài Khoản</title>
    <style>
        .khoi1 { border: 1px solid #000; border-radius: 10px; width: 320px; margin: 5vh auto; background: rgb(22, 139, 212); padding: 14px; color: #fff; }
        .khoi1 input, .khoi1 select { width: 100%; padding: 6px; margin: 6px 0; box-sizing: border-box; }
        .khoi1 input[type="radio"] { width: auto; }
        button { width: 100%; padding: 7px; margin-top: 8px; }
        h5 { text-align: center; margin-bottom: 10px; }
    </style>
</head>
<body>
    <h3>Cập nhật tài khoản</h3>

    <form class="khoi1" action="index.php?page_layout=capnhattaikhoan&id=<?php echo $id; ?>" method="POST">
        <h5>Thông tin tài khoản</h5>

        Tên đăng nhập
        <input type="text" name="tenDangNhap" value="<?php echo $tk['ten_dang_nhap']; ?>">

        Mật khẩu
        <input type="password" name="matKhau" placeholder="Để trống nếu giữ nguyên">

        Vai trò
        <select name="vaitro" id="vaitro" onchange="hienThiForm()">
            <option value="admin" <?php if ($tk['vai_tro'] == 'admin') echo 'selected'; ?>>Admin</option>
            <option value="giang_vien" <?php if ($tk['vai_tro'] == 'giang_vien') echo 'selected'; ?>>Giảng viên</option>
            <option value="sinh_vien" <?php if ($tk['vai_tro'] == 'sinh_vien') echo 'selected'; ?>>Sinh viên</option>
        </select>

        <!-- Form Giảng viên -->
        <div id="form_gv" style="display:none;">
            <hr>
            <input type="text" name="ma_gv" value="<?php echo $tk['ma_gv'] ?? ''; ?>" placeholder="Mã Giảng Viên">
            <input type="text" name="ho_ten_gv" value="<?php echo $tk['gv_ten'] ?? ''; ?>" placeholder="Họ và Tên">
            <div>
                Giới tính:
                <input type="radio" name="gioi_tinh_gv" value="Nam" <?php if (($tk['gv_gt'] ?? 'Nam') == 'Nam') echo 'checked'; ?>> Nam
                <input type="radio" name="gioi_tinh_gv" value="Nữ" <?php if (($tk['gv_gt'] ?? '') == 'Nữ') echo 'checked'; ?>> Nữ
            </div>
            <input type="email" name="email_gv" value="<?php echo $tk['gv_email'] ?? ''; ?>" placeholder="Email">
            <input type="text" name="sdt_gv" value="<?php echo $tk['gv_sdt'] ?? ''; ?>" placeholder="Số Điện Thoại">
            <select name="khoa_id">
                <option value="">-- Chọn Khoa --</option>
                <?php while ($k = mysqli_fetch_assoc($ds_khoa)) { ?>
                    <option value="<?php echo $k['id']; ?>" <?php if ($k['id'] == ($tk['khoa_id'] ?? 0)) echo 'selected'; ?>>
                        <?php echo $k['ten_khoa']; ?>
                    </option>
                <?php } ?>
            </select>
        </div>

        <!-- Form Sinh viên -->
        <div id="form_sv" style="display:none;">
            <hr>
            <input type="text" name="ma_sv" value="<?php echo $tk['ma_sv'] ?? ''; ?>" placeholder="Mã Sinh Viên">
            <input type="text" name="ho_ten_sv" value="<?php echo $tk['sv_ten'] ?? ''; ?>" placeholder="Họ và Tên">
            Ngày sinh
            <input type="date" name="ngay_sinh" value="<?php echo $tk['ngay_sinh'] ?? ''; ?>">
            <div>
                Giới tính:
                <input type="radio" name="gioi_tinh_sv" value="1" <?php if (($tk['sv_gt'] ?? '1') == '1' || ($tk['sv_gt'] ?? '') == 'Nam') echo 'checked'; ?>> Nam
                <input type="radio" name="gioi_tinh_sv" value="0" <?php if (($tk['sv_gt'] ?? '') === '0' || ($tk['sv_gt'] ?? '') == 'Nữ') echo 'checked'; ?>> Nữ
            </div>
            <input type="email" name="email_sv" value="<?php echo $tk['sv_email'] ?? ''; ?>" placeholder="Email">
            <input type="text" name="sdt_sv" value="<?php echo $tk['sv_sdt'] ?? ''; ?>" placeholder="Số Điện Thoại">
            <input type="text" name="dia_chi" value="<?php echo $tk['dia_chi'] ?? ''; ?>" placeholder="Địa Chỉ">
            <select name="lop_id">
                <option value="">-- Chọn Lớp --</option>
                <?php while ($l = mysqli_fetch_assoc($ds_lop)) { ?>
                    <option value="<?php echo $l['id']; ?>" <?php if ($l['id'] == ($tk['lop_id'] ?? 0)) echo 'selected'; ?>>
                        <?php echo $l['ma_lop']; ?>
                    </option>
                <?php } ?>
            </select>
        </div>

        <button type="submit">Cập Nhật</button>
    </form>

    <?php if ($thong_bao != '') { ?>
        <p style="color:red; text-align:center;"><?php echo $thong_bao; ?></p>
    <?php } ?>

    <script>
        function hienThiForm() {
            var vt = document.getElementById('vaitro').value;
            document.getElementById('form_gv').style.display = (vt === 'giang_vien') ? 'block' : 'none';
            document.getElementById('form_sv').style.display = (vt === 'sinh_vien') ? 'block' : 'none';
        }
        hienThiForm();
    </script>
</body>
</html>