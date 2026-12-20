
<?php
session_start();
include 'connect.php';

// Kiểm tra người dùng đã nhập tên đăng nhập và mật khẩu
if (isset($_POST['tenDangNhap']) && isset($_POST['matKhau'])) {

    $tenDangNhap = $_POST['tenDangNhap'];
    $matKhau = $_POST['matKhau'];

    // Tìm tài khoản trong database
    $sql = "SELECT * FROM tai_khoan
            WHERE ten_dang_nhap = ? AND mat_khau = ?";

    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "ss", $tenDangNhap, $matKhau);
    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);

    if (mysqli_num_rows($result) > 0) {

        // Lấy thông tin tài khoản
        $row = mysqli_fetch_assoc($result);

        // Lưu thông tin tài khoản vào Session
        $_SESSION['tai_khoan'] = $row;

        // Chuyển sang trang chủ
        header("Location: index.php?page_layout=trangchu");
        exit();

    } else {
        $thongbao = "Tên đăng nhập hoặc mật khẩu không chính xác!";
    }
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đăng nhập</title>
    <link rel="stylesheet" href="giaodien/bootstrap.min.css">
    <link rel="stylesheet" href="giaodien/bootstrap-icons.min.css">
    <link rel="stylesheet" href="giaodien/style.css">
</head>
<body class="phong">

    <div class="khoi">
        <div style="width:80%; margin:auto; text-align:center">
            <div class="logo">
                <i class="bi bi-mortarboard-fill"></i>
            </div>

            <h4>Quản Lý Điểm Sinh Viên</h4>
            <p>Đăng nhập để tiếp tục</p>

            <form action="dangnhap.php" method="POST">
                <p class="nhan">Tên đăng nhập</p>

                <div class="input-group mb-3">
                    <span class="input-group-text">
                        <i class="bi bi-person"></i>
                    </span>
                    <input type="text" class="ô"
                           name="tenDangNhap"
                           placeholder="Tên Đăng Nhập"
                           required>
                </div>

                <p class="nhan">Mật khẩu</p>

                <div class="input-group mb-3">
                    <span class="input-group-text">
                        <i class="bi bi-lock"></i>
                    </span>
                    <input type="password" class="ô"
                           name="matKhau"
                           placeholder="Mật Khẩu"
                           required>
                </div>

                <?php
                if (isset($thongbao)) {
                    echo htmlspecialchars($thongbao, ENT_QUOTES, 'UTF-8');
                }
                ?>

                <div>
                    <button type="submit">Đăng Nhập</button>
                </div>
            </form>
        </div>
    </div>

</body>
</html>
