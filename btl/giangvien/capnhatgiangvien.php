<?php
$id = (int)$_GET['id'];
$gv = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM giang_vien WHERE id = $id"));
$ds_khoa = mysqli_query($conn, "SELECT * FROM khoa");
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Cập Nhật Giảng Viên</title>
    <style>
        .khoi1 {
            border: 1px solid black;
            border-radius: 10px;
            width: 280px;
            margin: 12vh auto;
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
    <h3>Cập nhật Giảng Viên</h3>

    <form class="khoi1" action="index.php?page_layout=capnhatgiangvien&id=<?php echo $id; ?>" method="POST">
        <h5>Thông tin giảng viên</h5>

        <div class="i-text">Mã Giảng Viên<input type="text" name="magv" value="<?php echo $gv['ma_gv']; ?>" placeholder="Mã Giảng Viên"></div>
        <div class="i-text">Họ và Tên<input type="text" name="hoten" value="<?php echo $gv['ho_ten']; ?>" placeholder="Họ và Tên"></div>
        <div style="margin: 8px 0; color: white;"> Giới Tính
            <input type="radio" name="gioitinh" value="Nam" <?php if ($gv['gioi_tinh'] == 'Nam') echo 'checked'; ?>> Nam
            <input type="radio" name="gioitinh" value="Nữ" <?php if ($gv['gioi_tinh'] == 'Nữ') echo 'checked'; ?>> Nữ
        </div>
        <div class="i-text">Email<input type="email" name="email" value="<?php echo $gv['email']; ?>" placeholder="Email"></div>
        <div class="i-text">Số Điện Thoại<input type="text" name="sdt" value="<?php echo $gv['so_dien_thoai']; ?>" placeholder="Số Điện Thoại"></div>

        <div class="i-text">
            <select name="khoa_id">
                <option value="">-- Chọn Khoa --</option>
                <?php while ($k = mysqli_fetch_assoc($ds_khoa)) { ?>
                    <option value="<?php echo $k['id']; ?>" <?php if ($k['id'] == $gv['khoa_id']) echo 'selected'; ?>>
                        <?php echo $k['ten_khoa']; ?>
                    </option>
                <?php } ?>
            </select>
        </div>

        <button type="submit">Cập Nhật</button>
    </form>

    <?php
    if (isset($_POST['magv'])) {
        $magv     = trim($_POST['magv']);
        $hoten    = trim($_POST['hoten']);
        $gioitinh = $_POST['gioitinh'];
        $email    = trim($_POST['email']);
        $sdt      = trim($_POST['sdt']);
        $khoa_id  = $_POST['khoa_id'];

        if (empty($magv) || empty($hoten) || empty($email) || empty($sdt) || empty($khoa_id)) {
            echo "<p style='color: red; text-align: center;'>Vui lòng nhập đầy đủ thông tin!</p>";
        } else {
            $kt = mysqli_query($conn, "SELECT * FROM giang_vien WHERE ma_gv = '$magv' AND id != $id");
            if (mysqli_num_rows($kt) > 0) {
                echo "<p style='color: red; text-align: center;'>Mã giảng viên '$magv' đã tồn tại!</p>";
            } else {
                $sql = "UPDATE giang_vien SET
                        ma_gv = '$magv',
                        ho_ten = '$hoten',
                        gioi_tinh = '$gioitinh',
                        email = '$email',
                        so_dien_thoai = '$sdt',
                        khoa_id = '$khoa_id'
                        WHERE id = $id";

                if (mysqli_query($conn, $sql)) {
                    echo "<script>
                            alert('Cập nhật giảng viên thành công!');
                            window.location.href='index.php?page_layout=giangvien';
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