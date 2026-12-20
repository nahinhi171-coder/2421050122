<?php
$id = (int)$_GET['id'];
$khoa = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM khoa WHERE id = $id"));
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Cập nhật Khoa</title>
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
    <h3>Cập nhật Khoa</h3>

    <form class="khoi1" action="index.php?page_layout=capnhatkhoa&id=<?php echo $id; ?>" method="POST">
        <h5>Thông tin khoa</h5>

        <div class="i-text"><input type="text" name="makhoa" value="<?php echo $khoa['ma_khoa']; ?>" placeholder="Mã Khoa"></div>
        <div class="i-text"><input type="text" name="tenkhoa" value="<?php echo $khoa['ten_khoa']; ?>" placeholder="Tên Khoa"></div>

        <button type="submit">Cập Nhật</button>
    </form>

    <?php
    if (isset($_POST['makhoa'])) {
        $makhoa  = trim($_POST['makhoa']);
        $tenkhoa = trim($_POST['tenkhoa']);

        if (empty($makhoa) || empty($tenkhoa)) {
            echo "<p style='color: red; text-align: center;'>Vui lòng nhập đầy đủ thông tin!</p>";
        } else {
            $kt = mysqli_query($conn, "SELECT * FROM khoa WHERE ma_khoa = '$makhoa' AND id != $id");
            if (mysqli_num_rows($kt) > 0) {
                echo "<p style='color: red; text-align: center;'>Mã khoa '$makhoa' đã tồn tại!</p>";
            } else {
                $sql = "UPDATE khoa SET
                        ma_khoa = '$makhoa',
                        ten_khoa = '$tenkhoa'
                        WHERE id = $id";

                if (mysqli_query($conn, $sql)) {
                    echo "<script>
                            alert('Cập nhật khoa thành công!');
                            window.location.href='index.php?page_layout=khoa';
                          </script>";
                } else {
                    echo "<p style='color: red; text-align: center;'>Cập nhật khoa thất bại!</p>";
                }
            }
        }
    }
    ?>
</body>
</html>