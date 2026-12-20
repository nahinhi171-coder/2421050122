<?php
$ds_lop = mysqli_query($conn, "SELECT * FROM lop");
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Thêm Sinh Viên</title>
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
    <h3>Thêm Sinh Viên</h3>

    <form class="khoi1" action="index.php?page_layout=themsinhvien" method="POST">
        <h5>Thông tin sinh viên</h5>

        <div class="i-text"><input type="text" name="maSv" placeholder="Mã Số Sinh Viên"></div>
        <div class="i-text"><input type="text" name="hoTen" placeholder="Họ và Tên"></div>
        <div class="i-text"><input type="date" name="ngaySinh"></div>
        <div style="margin: 8px 0; color: white;">
            <input type="radio" name="gioitinh" value="1" checked> Nam
            <input type="radio" name="gioitinh" value="0"> Nữ
        </div>
        <div class="i-text"><input type="email" name="email" placeholder="Email"></div>
        <div class="i-text"><input type="text" name="soDienThoai" placeholder="Số Điện Thoại"></div>
        <div class="i-text"><input type="text" name="diaChi" placeholder="Địa Chỉ"></div>

        <div class="i-text">
            <select name="lop">
                <option value="">-- Chọn lớp --</option>
                <?php while ($row = mysqli_fetch_assoc($ds_lop)) { ?>
                    <option value="<?php echo $row['id']; ?>"><?php echo $row['ma_lop']; ?></option>
                <?php } ?>
            </select>
        </div>

        <button type="submit">Thêm</button>
    </form>

    <?php
    if (isset($_POST['maSv'])) {
        $maSv        = trim($_POST['maSv']);
        $hoTen       = trim($_POST['hoTen']);
        $ngaySinh    = $_POST['ngaySinh'];
        $gioitinh    = $_POST['gioitinh'];
        $email       = trim($_POST['email']);
        $soDienThoai = trim($_POST['soDienThoai']);
        $diaChi      = trim($_POST['diaChi']);
        $lop         = $_POST['lop'];

        if (empty($maSv) || empty($hoTen) || empty($ngaySinh) || empty($email) || empty($soDienThoai) || empty($diaChi) || empty($lop)) {
            echo "<p style='color: red; text-align: center;'>Vui lòng nhập đầy đủ thông tin!</p>";
        } else {
            $kt = mysqli_query($conn, "SELECT * FROM sinh_vien WHERE ma_sv = '$maSv'");
            if (mysqli_num_rows($kt) > 0) {
                echo "<p style='color: red; text-align: center;'>Mã sinh viên '$maSv' đã tồn tại!</p>";
            } else {
                $sql = "INSERT INTO sinh_vien (ma_sv, ho_ten, ngay_sinh, gioi_tinh, email, so_dien_thoai, dia_chi, lop_id)
                        VALUES ('$maSv', '$hoTen', '$ngaySinh', '$gioitinh', '$email', '$soDienThoai', '$diaChi', '$lop')";

                if (mysqli_query($conn, $sql)) {
                    echo "<script>
                            alert('Thêm sinh viên thành công!');
                            window.location.href='index.php?page_layout=sinhvien';
                          </script>";
                } else {
                    echo "<p style='color: red; text-align: center;'>Thêm sinh viên thất bại!</p>";
                }
            }
        }
    }
    ?>
</body>
</html>