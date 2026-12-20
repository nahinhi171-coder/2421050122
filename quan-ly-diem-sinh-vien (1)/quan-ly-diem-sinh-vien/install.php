<?php
// Trang cài đặt nhanh: tạo lại cơ sở dữ liệu từ file database/quan_ly_diem_sv.sql
// CHÚ Ý: chạy lại sẽ XOÁ TOÀN BỘ dữ liệu cũ và nạp lại dữ liệu mẫu.

$thong_bao = '';
$thanh_cong = false;

if (isset($_POST['cai_dat'])) {
    $conn = mysqli_connect('localhost', 'root', '');
    if (!$conn) {
        $thong_bao = 'Không kết nối được MySQL. Hãy bật MySQL trong XAMPP Control Panel.';
    } else {
        mysqli_set_charset($conn, 'utf8mb4');
        $sql = file_get_contents(__DIR__ . '/database/quan_ly_diem_sv.sql');

        // Chạy nhiều câu lệnh SQL cùng lúc
        if (mysqli_multi_query($conn, $sql)) {
            do {
                if ($result = mysqli_store_result($conn)) {
                    mysqli_free_result($result);
                }
            } while (mysqli_more_results($conn) && mysqli_next_result($conn));
        }

        if (mysqli_errno($conn)) {
            $thong_bao = 'Lỗi: ' . mysqli_error($conn);
        } else {
            $thanh_cong = true;
            $thong_bao = 'Cài đặt cơ sở dữ liệu thành công!';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Cài đặt cơ sở dữ liệu</title>
    <link rel="stylesheet" href="assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<div class="login-page">
    <div class="login-box" style="width: 480px;">
        <h4 class="mb-3">Cài đặt cơ sở dữ liệu</h4>
        <?php if ($thong_bao != '') { ?>
            <div class="alert alert-<?php echo $thanh_cong ? 'success' : 'danger'; ?>">
                <?php echo htmlspecialchars($thong_bao); ?>
            </div>
        <?php } ?>

        <?php if ($thanh_cong) { ?>
            <a href="login.php" class="btn btn-primary w-100">Đến trang đăng nhập</a>
        <?php } else { ?>
            <p>Trang này sẽ tạo database <b>quan_ly_diem_sv</b> và nạp dữ liệu mẫu
                (khoa, lớp, 44 sinh viên, 8 giảng viên, môn học, điểm...).</p>
            <p class="text-danger">Nếu database đã tồn tại, toàn bộ dữ liệu cũ sẽ bị xoá!</p>
            <form method="post">
                <button type="submit" name="cai_dat" class="btn btn-danger w-100"
                        onclick="return confirm('Xoá dữ liệu cũ và cài đặt lại?');">
                    Cài đặt / Cài đặt lại
                </button>
            </form>
        <?php } ?>
    </div>
</div>
</body>
</html>
