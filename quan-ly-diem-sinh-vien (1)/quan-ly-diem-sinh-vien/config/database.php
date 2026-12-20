<?php
// Thông tin kết nối cơ sở dữ liệu (mặc định của XAMPP)
$db_host = 'localhost';
$db_user = 'root';
$db_pass = '';
$db_name = 'quan_ly_diem_sv';

// Đường dẫn gốc của website (tên thư mục trong htdocs)
define('BASE_URL', '/quan-ly-diem-sinh-vien/');

$conn = mysqli_connect($db_host, $db_user, $db_pass, $db_name);

if (!$conn) {
    die('Kết nối cơ sở dữ liệu thất bại: ' . mysqli_connect_error()
        . '<br>Hãy import file database/quan_ly_diem_sv.sql hoặc chạy <a href="' . BASE_URL . 'install.php">install.php</a>');
}

mysqli_set_charset($conn, 'utf8mb4');
