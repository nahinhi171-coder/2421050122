<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Thêm Khoa</title>
    <style>
        .khoi1 {
            border: 1px solid black;
            border-radius: 10px;
            width: 280px;
            margin: 15vh auto;
            background-color: rgb(22, 139, 212);
        }
        .i-text input {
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
    <h3>Thêm Khoa</h3>

    <form class="khoi1" action="index.php?page_layout=themkhoa" method="POST">
        <h5>Thông tin khoa</h5>

        <div class="i-text"><input type="text" name="makhoa" placeholder="Mã Khoa"></div>
        <div class="i-text"><input type="text" name="tenkhoa" placeholder="Tên Khoa"></div>

        <button type="submit">Thêm Khoa</button>
    </form>

    <?php
    if (isset($_POST['makhoa'])) {
        $makhoa  = trim($_POST['makhoa']);
        $tenkhoa = trim($_POST['tenkhoa']);

        if (empty($makhoa) || empty($tenkhoa)) {
            echo "<p style='color: red; text-align: center;'>Vui lòng nhập đầy đủ thông tin!</p>";
        } else {
            $kt = mysqli_query($conn, "SELECT * FROM khoa WHERE ma_khoa = '$makhoa'");
            if (mysqli_num_rows($kt) > 0) {
                echo "<p style='color: red; text-align: center;'>Mã khoa '$makhoa' đã tồn tại!</p>";
            } else {
                $sql = "INSERT INTO khoa (ma_khoa, ten_khoa) VALUES ('$makhoa', '$tenkhoa')";

                if (mysqli_query($conn, $sql)) {
                    echo "<script>
                            alert('Thêm khoa thành công!');
                            window.location.href='index.php?page_layout=khoa';
                          </script>";
                } else {
                    echo "<p style='color: red; text-align: center;'>Thêm khoa thất bại!</p>";
                }
            }
        }
    }
    ?>
</body>
</html>