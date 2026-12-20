<?php
$id = (int)$_GET['id'];

// Lấy thông tin lớp cần sửa
$lop = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM lop WHERE id = $id"));

// Lấy danh sách khoa để chọn
$ds_khoa = mysqli_query($conn, "SELECT * FROM khoa");
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Cập nhật Lớp Học</title>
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
    <h3>Cập nhật lớp học</h3>

    <form class="khoi1" action="index.php?page_layout=capnhatlop&id=<?php echo $id; ?>" method="POST">
        <h5>Thông tin lớp học</h5>

        <div class="i-text">Mã Lớp
            <input type="text" name="malop" value="<?php echo $lop['ma_lop']; ?>" placeholder="Mã Lớp">
        </div>

        <div class="i-text">Tên lớp
            <input type="text" name="tenlop" value="<?php echo $lop['ten_lop']; ?>" placeholder="Tên lớp">
        </div>

        <div class="i-text">
            <select name="khoa_id">
                <option value="">-- Chọn Khoa --</option>
                <?php while ($k = mysqli_fetch_assoc($ds_khoa)) { ?>
                    <option value="<?php echo $k['id']; ?>" <?php if ($k['id'] == $lop['khoa_id']) echo 'selected'; ?>>
                        <?php echo $k['ten_khoa']; ?>
                    </option>
                <?php } ?>
            </select>
        </div>

        <div class="i-text">Khóa Học
            <input type="text" name="khoahoc" value="<?php echo $lop['khoa_hoc']; ?>" placeholder="Khóa Học">
        </div>

        <button type="submit">Cập Nhật</button>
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
            // 2. Kiểm tra trùng mã lớp (trừ chính lớp đang sửa)
            $kt = mysqli_query($conn, "SELECT * FROM lop WHERE ma_lop = '$malop' AND id != $id");
            if (mysqli_num_rows($kt) > 0) {
                echo "<p style='color: red; text-align: center;'>Mã lớp '$malop' đã tồn tại!</p>";
            } else {
                // 3. Cập nhật vào database
                $sql = "UPDATE lop SET
                        ma_lop = '$malop',
                        ten_lop = '$tenlop',
                        khoa_id = '$khoa_id',
                        khoa_hoc = '$khoahoc'
                        WHERE id = $id";

                if (mysqli_query($conn, $sql)) {
                    echo "<script>
                            alert('Cập nhật lớp thành công!');
                            window.location.href='index.php?page_layout=lop';
                          </script>";
                } else {
                    echo "<p style='color: red; text-align: center;'>Cập nhật lớp thất bại!</p>";
                }
            }
        }
    }
    ?>
</body>
</html>