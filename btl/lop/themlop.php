<?php
// Lấy danh sách khoa từ database để chọn
$ds_khoa = mysqli_query($conn, "SELECT * FROM khoa");
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Thêm Lớp</title>
    <style>
        .khoi1 {
            border: 1px solid black;
            border-radius: 10px;
            width: 280px;
            margin: 15vh auto;
            background-color: rgb(22, 139, 212);
        }
        .i-text input, .i-text select {
            padding: 5px;
            margin: 8px 0;
            width: 100%;
            box-sizing: border-box;
        }
        button {
            padding: 6px;
            width: 100%;
        }
        form {
            padding: 12px;
        }
        h5 {
            text-align: center;
            color: white;
        }
    </style>
</head>
<body>
    <h3>Thêm Lớp</h3>

    <form class="khoi1" action="index.php?page_layout=themlop" method="POST">
        <h5>Thông tin lớp</h5>

        <div class="i-text">
            <input type="text" name="malop" placeholder="Mã Lớp">
        </div>

        <div class="i-text">
            <input type="text" name="tenlop" placeholder="Tên lớp">
        </div>

        <div class="i-text">
            <select name="khoa_id">
                <option value="">-- Chọn Khoa --</option>
                <?php while ($k = mysqli_fetch_assoc($ds_khoa)) { ?>
                    <option value="<?php echo $k['id']; ?>">
                        <?php echo $k['ten_khoa']; ?>
                    </option>
                <?php } ?>
            </select>
        </div>

        <div class="i-text">
            <input type="text" name="khoahoc" placeholder="Khóa Học (VD: K69)">
        </div>

        <button type="submit">Thêm Lớp</button>
    </form>

    <?php
    if (isset($_POST['malop'])) {
        $malop   = trim($_POST['malop']);
        $tenlop  = trim($_POST['tenlop']);
        $khoa_id = $_POST['khoa_id'];
        $khoahoc = trim($_POST['khoahoc']);

        // 1. Kiểm tra nhập thiếu
        if (empty($malop) || empty($tenlop) || empty($khoa_id) || empty($khoahoc)) {
            echo "<p style='color: red; text-align: center;'>Vui lòng nhập đầy đủ thông tin!</p>";
        } else {
            // 2. Kiểm tra trùng mã lớp
            $kt = mysqli_query($conn, "SELECT * FROM lop WHERE ma_lop = '$malop'");
            if (mysqli_num_rows($kt) > 0) {
                echo "<p style='color: red; text-align: center;'>Mã lớp '$malop' đã tồn tại!</p>";
            } else {
                // 3. Thêm vào database
                $sql = "INSERT INTO lop (ma_lop, ten_lop, khoa_id, khoa_hoc)
                        VALUES ('$malop', '$tenlop', '$khoa_id', '$khoahoc')";

                if (mysqli_query($conn, $sql)) {
                    echo "<script>
                            alert('Thêm lớp thành công!');
                            window.location.href='index.php?page_layout=lop';
                          </script>";
                } else {
                    echo "<p style='color: red; text-align: center;'>Thêm lớp thất bại!</p>";
                }
            }
        }
    }
    ?>
</body>
</html>