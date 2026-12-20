<?php
include_once 'connect.php';

// Lấy danh sách sách kèm tên tác giả từ bảng tac_giai
$sql = "SELECT s.*, tg.ho_ten AS ten_tac_gia 
        FROM sach s 
        LEFT JOIN tac_giai tg ON s.tac_giai_id = tg.id 
        ORDER BY s.id DESC";
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Trang chủ - Quản lý sách</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f4f4f4;
        }
        /* Thanh menu đồng bộ với index.php */
        .menu {
            list-style: none;
            display: flex;
            gap: 15px;
            background-color: blue;
            padding: 12px 20px;
            margin: 0;
        }
        .menu a {
            text-decoration: none;
            color: white;
            font-weight: bold;
        }
        .container {
            width: 90%;
            max-width: 1100px;
            margin: 20px auto;
        }
        .banner {
            background-color: antiquewhite;
            border: 1px solid #ccc;
            border-radius: 8px;
            padding: 20px;
            margin-bottom: 20px;
            text-align: center;
        }
        .danh-sach-sach {
            display: flex;
            flex-wrap: wrap;
            gap: 20px;
        }
        .the-sach {
            background-color: white;
            border: 1px solid #ddd;
            border-radius: 8px;
            width: calc(33.333% - 20px);
            padding: 15px;
            box-sizing: border-box;
        }
        .the-sach h3 {
            margin-top: 0;
            color: #0033cc;
        }
        .the-sach p {
            margin: 6px 0;
            font-size: 14px;
        }
        .nut-chi-tiet {
            display: inline-block;
            margin-top: 10px;
            padding: 6px 12px;
            background-color: blue;
            color: white;
            text-decoration: none;
            border-radius: 4px;
            font-size: 14px;
        }
    </style>
</head>
<body>

    <!-- Thanh điều hướng (nếu mở trực tiếp trangchu.php từ menu của index.php) -->
    <ul class="menu">
        <li><a href="trangchu.php">Trang chủ</a></li>
        <li><a href="index.php?page_layout=taikhoan">Tài khoản</a></li>
        <li><a href="index.php?page_layout=danhmuc">Thể loại</a></li>
        <li><a href="index.php?page_layout=sach">Sách</a></li>
        <li><a href="index.php?page_layout=tacgiai">Tác giả</a></li>
        <li><a href="index.php?page_layout=dangxuat">Đăng xuất</a></li>
    </ul>

    <div class="container">
        <div class="banner">
            <h1>Chào mừng đến với Hệ thống Quản lý Sách</h1>
            <p>Danh sách các tác phẩm hiện có trong thư viện</p>
        </div>

        <h2>Sách nổi bật</h2>
        <div class="danh-sach-sach">
            <?php
            if ($result && mysqli_num_rows($result) > 0) {
                while ($row = mysqli_fetch_assoc($result)) {
                    // Lấy riêng năm từ cột datetime 'nam' (ví dụ: 2018-01-01 00:00:00 -> 2018)
                    $nam_xuat_ban = !empty($row['nam']) ? date('Y', strtotime($row['nam'])) : 'Chưa cập nhật';
                    $mo_ta = !empty($row['mo_ta']) ? $row['mo_ta'] : 'Chưa có mô tả cho cuốn sách này.';
            ?>
                <div class="the-sach">
                    <h3><?php echo htmlspecialchars($row['ten_sach']); ?></h3>
                    <p><strong>Tác giả:</strong> <?php echo htmlspecialchars($row['ten_tac_gia'] ?? 'Đang cập nhật'); ?></p>
                    <p><strong>Quốc gia:</strong> <?php echo htmlspecialchars($row['quoc_gia']); ?></p>
                    <p><strong>Năm xuất bản:</strong> <?php echo $nam_xuat_ban; ?></p>
                    <p><strong>Độ tuổi:</strong> <?php echo htmlspecialchars($row['do_tuoi']); ?>+</p>
                    <p><strong>Mô tả:</strong> <?php echo htmlspecialchars($mo_ta); ?></p>
                    <a class="nut-chi-tiet" href="index.php?page_layout=capnhatsach&id=<?php echo $row['id']; ?>">Chỉnh sửa sách</a>
                </div>
            <?php
                }
            } else {
                echo "<p>Hiện chưa có cuốn sách nào trong cơ sở dữ liệu.</p>";
            }
            ?>
        </div>
    </div>

</body>
</html>