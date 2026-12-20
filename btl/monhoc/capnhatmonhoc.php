<?php
$id = (int)$_GET['id'];
$monhoc = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM mon_hoc WHERE id = $id"));
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Cập nhật Môn Học</title>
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
    <h3>Cập nhật Môn Học</h3>

    <form class="khoi1" action="index.php?page_layout=capnhatmonhoc&id=<?php echo $id; ?>" method="POST">
        <h5>Thông tin môn học</h5>

        <div class="i-text">Mã Môn<input type="text" name="mamon" value="<?php echo $monhoc['ma_mon']; ?>" placeholder="Mã Môn"></div>
        <div class="i-text">Tên Môn<input type="text" name="tenmon" value="<?php echo $monhoc['ten_mon']; ?>" placeholder="Tên Môn"></div>
        <div class="i-text">Số Tín Chỉ<input type="number" name="sotinchi" min="1" value="<?php echo $monhoc['so_tin_chi']; ?>" placeholder="Số Tín Chỉ"></div>

        <button type="submit">Cập Nhật</button>
    </form>

    <?php
    if (isset($_POST['mamon'])) {
        $mamon    = trim($_POST['mamon']);
        $tenmon   = trim($_POST['tenmon']);
        $sotinchi = (int)$_POST['sotinchi'];

        if (empty($mamon) || empty($tenmon) || $sotinchi <= 0) {
            echo "<p style='color: red; text-align: center;'>Vui lòng nhập đầy đủ thông tin (số tín chỉ > 0)!</p>";
        } else {
            $kt = mysqli_query($conn, "SELECT * FROM mon_hoc WHERE ma_mon = '$mamon' AND id != $id");
            if (mysqli_num_rows($kt) > 0) {
                echo "<p style='color: red; text-align: center;'>Mã môn '$mamon' đã tồn tại!</p>";
            } else {
                $sql = "UPDATE mon_hoc SET
                        ma_mon = '$mamon',
                        ten_mon = '$tenmon',
                        so_tin_chi = $sotinchi
                        WHERE id = $id";

                if (mysqli_query($conn, $sql)) {
                    echo "<script>
                            alert('Cập nhật môn học thành công!');
                            window.location.href='index.php?page_layout=monhoc';
                          </script>";
                } else {
                    echo "<p style='color: red; text-align: center;'>Cập nhật môn học thất bại!</p>";
                }
            }
        }
    }
    ?>
</body>
</html>