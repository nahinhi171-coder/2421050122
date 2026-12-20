<?php
$id = (int)$_GET['id'];
$hk = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM hoc_ky WHERE id = $id"));
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Cập nhật Học Kì</title>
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
        button { padding: 6px; width: 100%; }
        form { padding: 12px; }
        h5 { text-align: center; color: white; }
    </style>
</head>
<body>
    <h3>Cập nhật Học Kì</h3>

    <form class="khoi1" action="index.php?page_layout=capnhathocki&id=<?php echo $id; ?>" method="POST">
        <h5>Thông tin học kì</h5>

        <div class="i-text">
            <select name="ten_hoc_ky">
                <?php foreach (array('Học kỳ 1', 'Học kỳ 2', 'Học kỳ hè') as $ten) { ?>
                    <option value="<?php echo $ten; ?>" <?php if ($hk['ten_hoc_ky'] == $ten) echo 'selected'; ?>>
                        <?php echo $ten; ?>
                    </option>
                <?php } ?>
            </select>
        </div>
        <div class="i-text">
            <input type="text" name="nam_hoc" value="<?php echo $hk['nam_hoc']; ?>" placeholder="Năm học (VD: 2025-2026)">
        </div>

        <button type="submit">Cập Nhật</button>
    </form>

    <?php
    if (isset($_POST['ten_hoc_ky'])) {
        $ten_hoc_ky = trim($_POST['ten_hoc_ky']);
        $nam_hoc    = trim($_POST['nam_hoc']);

        if (empty($ten_hoc_ky) || empty($nam_hoc)) {
            echo "<p style='color: red; text-align: center;'>Vui lòng nhập đầy đủ thông tin!</p>";
        } else {
            $kt = mysqli_query($conn, "SELECT * FROM hoc_ky WHERE ten_hoc_ky = '$ten_hoc_ky' AND nam_hoc = '$nam_hoc' AND id != $id");
            if (mysqli_num_rows($kt) > 0) {
                echo "<p style='color: red; text-align: center;'>Học kì này đã tồn tại!</p>";
            } else {
                $sql = "UPDATE hoc_ky SET
                        ten_hoc_ky = '$ten_hoc_ky',
                        nam_hoc = '$nam_hoc'
                        WHERE id = $id";

                if (mysqli_query($conn, $sql)) {
                    echo "<script>
                            alert('Cập nhật học kì thành công!');
                            window.location.href='index.php?page_layout=hocki';
                          </script>";
                } else {
                    echo "<p style='color: red; text-align: center;'>Cập nhật học kì thất bại!</p>";
                }
            }
        }
    }
    ?>
</body>
</html>