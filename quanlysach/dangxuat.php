<?php
session_start();
include 'connect.php';

$thongbao = "";

if (isset($_POST['btn_dangnhap'])) {
    $ten_dang_nhap = mysqli_real_escape_string($conn, $_POST['ten_dang_nhap']);
    $mat_khau = mysqli_real_escape_string($conn, $_POST['mat_khau']);

    $sql = "SELECT * FROM nguoidung WHERE ten_dang_nhap = '$ten_dang_nhap' AND mat_khau = '$mat_khau'";
    $result = mysqli_query($conn, $sql);

    if ($result && mysqli_num_rows($result) > 0) {
        $_SESSION['dangnhap'] = $ten_dang_nhap;
        header("Location: index.php");
        exit();
    } else {
        $thongbao = "Sai tên đăng nhập hoặc mật khẩu!";
    }
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Đăng nhập</title>
</head>
<body>
    <h2>Đăng nhập hệ thống Quản lý sách</h2>
    <?php if ($thongbao != "") echo "<p style='color:red;'>$thongbao</p>"; ?>
    <form method="POST" action="">
        <div>
            <label>Tên đăng nhập:</label><br>
            <input type="text" name="ten_dang_nhap" required>
        </div><br>
        <div>
            <label>Mật khẩu:</label><br>
            <input type="password" name="mat_khau" required>
        </div><br>
        <button type="submit" name="btn_dangnhap">Đăng nhập</button>
    </form>
</body>
</html>