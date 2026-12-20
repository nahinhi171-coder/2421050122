<?php
$id = (int)$_GET['id'];
$sinhvien = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM sinh_vien WHERE id = $id"));
$ds_lop = mysqli_query($conn, "SELECT * FROM lop");
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Cập nhật Sinh Viên</title>
    <style>
        .khoi1 {
            border: 1px solid black;
            border-radius: 10px;
            width: 280px;
            margin: 10vh auto;
            background-color: rgb(22, 139, 212);
        }
        .i-text input, .i-text select {
            padding: 5px;
            margin: 8px 0;
            width: 100%;
            box-sizing: border-box;
        }
        button { padding: 6px; width: 100%; }
        form { padding: 12px; }
        h5 { text-align: center; color: white; }
    </style>
</head>
<body>
    <h3>Cập nhật thông tin sinh viên</h3>

    <form class="khoi1" action="index.php?page_layout=capnhatsinhvien&id=<?php echo $id; ?>" method="POST">
        <h5>Thông tin sinh viên</h5>

        <div class="i-text">Mã số sinh viên<input type="text" name="masv" value="<?php echo $sinhvien['ma_sv']; ?>" placeholder="Mã số sinh viên"></div>
        <div class="i-text">Họ và tên<input type="text" name="hoten" value="<?php echo $sinhvien['ho_ten']; ?>" placeholder="Họ và tên"></div>
        <div class="i-text">Ngày sinh<input type="date" name="ngaysinh" value="<?php echo $sinhvien['ngay_sinh']; ?>"></div>
        <div style="margin: 8px 0; color: white;">Giới tính
            <input type="radio" name="gioitinh" value="1" <?php if ($sinhvien['gioi_tinh'] == 1) echo 'checked'; ?>> Nam
            <input type="radio" name="gioitinh" value="0" <?php if ($sinhvien['gioi_tinh'] == 0) echo 'checked'; ?>> Nữ
        </div>
        <div class="i-text">email<input type="email" name="email" value="<?php echo $sinhvien['email']; ?>" placeholder="Email"></div>
        <div class="i-text">ố điện thoại<input type="text" name="sdt" value="<?php echo $sinhvien['so_dien_thoai']; ?>" placeholder="Số điện thoại"></div>
        <div class="i-text">Địa chỉ<input type="text" name="diachi" value="<?php echo $sinhvien['dia_chi']; ?>" placeholder="Địa chỉ"></div>

        <div class="i-text">
            <select name="lop_id">
                <option value="">-- Chọn lớp --</option>
                <?php while ($row = mysqli_fetch_assoc($ds_lop)) { ?>
                    <option value="<?php echo $row['id']; ?>" <?php if ($row['id'] == $sinhvien['lop_id']) echo 'selected'; ?>>
                        <?php echo $row['ma_lop']; ?>
                    </option>
                <?php } ?>
            </select>
        </div>

        <button type="submit">Cập Nhật</button>
    </form>

    <?php
    if (isset($_POST['masv'])) {
        $masv     = trim($_POST['masv']);
        $hoten    = trim($_POST['hoten']);
        $ngaysinh = $_POST['ngaysinh'];
        $gioitinh = $_POST['gioitinh'];
        $email    = trim($_POST['email']);
        $sdt      = trim($_POST['sdt']);
        $diachi   = trim($_POST['diachi']);
        $lop_id   = $_POST['lop_id'];

        if (empty($masv) || empty($hoten) || empty($ngaysinh) || empty($email) || empty($sdt) || empty($diachi) || empty($lop_id)) {
            echo "<p style='color: red; text-align: center;'>Vui lòng nhập đầy đủ thông tin!</p>";
        } else {
            $kt = mysqli_query($conn, "SELECT * FROM sinh_vien WHERE ma_sv = '$masv' AND id != $id");
            if (mysqli_num_rows($kt) > 0) {
                echo "<p style='color: red; text-align: center;'>Mã sinh viên '$masv' đã tồn tại!</p>";
            } else {
                $sql = "UPDATE sinh_vien SET
                        ma_sv = '$masv',
                        ho_ten = '$hoten',
                        ngay_sinh = '$ngaysinh',
                        gioi_tinh = '$gioitinh',
                        email = '$email',
                        so_dien_thoai = '$sdt',
                        dia_chi = '$diachi',
                        lop_id = '$lop_id'
                        WHERE id = $id";

                if (mysqli_query($conn, $sql)) {
                    echo "<script>
                            alert('Cập nhật sinh viên thành công!');
                            window.location.href='index.php?page_layout=sinhvien';
                          </script>";
                } else {
                    echo "<p style='color: red; text-align: center;'>Cập nhật thất bại!</p>";
                }
            }
        }
    }
    ?>
</body>
</html>