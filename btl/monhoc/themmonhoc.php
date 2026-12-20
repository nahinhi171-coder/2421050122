<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Thêm Môn Học</title>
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
    <h3>Thêm Môn Học</h3>

    <form class="khoi1" action="index.php?page_layout=themmonhoc" method="POST">
        <h5>Thông tin môn học</h5>

        <div class="i-text"><input type="text" name="mamon" placeholder="Mã Môn"></div>
        <div class="i-text"><input type="text" name="tenmon" placeholder="Tên Môn"></div>
        <div class="i-text"><input type="number" name="sotinchi" min="1" placeholder="Số Tín Chỉ"></div>

        <button type="submit">Thêm</button>
    </form>

    <?php
    if (isset($_POST['mamon'])) {
        $mamon    = trim($_POST['mamon']);
        $tenmon   = trim($_POST['tenmon']);
        $sotinchi = (int)$_POST['sotinchi'];

        if (empty($mamon) || empty($tenmon) || $sotinchi <= 0) {
            echo "<p style='color: red; text-align: center;'>Vui lòng nhập đầy đủ thông tin (số tín chỉ > 0)!</p>";
        } else {
            $kt = mysqli_query($conn, "SELECT * FROM mon_hoc WHERE ma_mon = '$mamon'");
            if (mysqli_num_rows($kt) > 0) {
                echo "<p style='color: red; text-align: center;'>Mã môn '$mamon' đã tồn tại!</p>";
            } else {
                $sql = "INSERT INTO mon_hoc (ma_mon, ten_mon, so_tin_chi)
                        VALUES ('$mamon', '$tenmon', $sotinchi)";

                if (mysqli_query($conn, $sql)) {
                    echo "<script>
                            alert('Thêm môn học thành công!');
                            window.location.href='index.php?page_layout=monhoc';
                          </script>";
                } else {
                    echo "<p style='color: red; text-align: center;'>Thêm môn học thất bại!</p>";
                }
            }
        }
    }
    ?>
</body>
</html>