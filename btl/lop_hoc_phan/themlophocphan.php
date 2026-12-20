<?php
// Lấy danh sách môn học, giảng viên, học kỳ từ database để chọn
$ds_mon = mysqli_query($conn, "SELECT * FROM mon_hoc");
$ds_gv  = mysqli_query($conn, "SELECT * FROM giang_vien");
$ds_hk  = mysqli_query($conn, "SELECT * FROM hoc_ky");
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Mở Lớp Học Phần</title>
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
    <h3>Mở Lớp Học Phần</h3>

    <form class="khoi1" action="index.php?page_layout=themlophocphan" method="POST">
        <h5>Thông tin lớp học phần</h5>

        <div class="i-text">
            <input type="text" name="malhp" placeholder="Mã Lớp Học Phần">
        </div>

        <div class="i-text">
            <select name="mon_hoc_id">
                <option value="">Chọn Môn Học</option>
                <?php while ($mh = mysqli_fetch_assoc($ds_mon)) { ?>
                    <option value="<?php echo $mh['id']; ?>">
                        <?php echo $mh['ten_mon']; ?>
                    </option>
                <?php } ?>
            </select>
        </div>

        <div class="i-text">
            <select name="giang_vien_id">
                <option value="">Chọn Giảng Viên</option>
                <?php while ($gv = mysqli_fetch_assoc($ds_gv)) { ?>
                    <option value="<?php echo $gv['id']; ?>">
                        <?php echo $gv['ho_ten']; ?>
                    </option>
                <?php } ?>
            </select>
        </div>

        <div class="i-text">
            <select name="hoc_ky_id">
                <option value="">Chọn Học Kỳ</option>
                <?php while ($hk = mysqli_fetch_assoc($ds_hk)) { ?>
                    <option value="<?php echo $hk['id']; ?>">
                        <?php echo $hk['ten_hoc_ky']; ?>
                    </option>
                <?php } ?>
            </select>
        </div>

        <div class="i-text">
            <input type="text" name="ghichu" placeholder="Ghi chú">
        </div>

        <button type="submit">Thêm</button>
    </form>

    <?php
    // Khi người dùng bấm nút Thêm
    if (isset($_POST['malhp'])) {
        $malhp         = trim($_POST['malhp']);
        $mon_hoc_id    = $_POST['mon_hoc_id'];
        $giang_vien_id = $_POST['giang_vien_id'];
        $hoc_ky_id     = $_POST['hoc_ky_id'];
        $ghichu        = trim($_POST['ghichu']);

        // 1. Kiểm tra nhập thiếu
        if (empty($malhp) || empty($mon_hoc_id) || empty($giang_vien_id) || empty($hoc_ky_id)) {
            echo "<p style='color: red; text-align: center;'>Vui lòng nhập đầy đủ thông tin!</p>";
        } else {
            // 2. Kiểm tra trùng mã lớp học phần
            $kt = mysqli_query($conn, "SELECT * FROM lop_hoc_phan WHERE ma_lhp = '$malhp'");
            if (mysqli_num_rows($kt) > 0) {
                echo "<p style='color: red; text-align: center;'>Mã lớp học phần '$malhp' đã tồn tại!</p>";
            } else {
                // 3. Thêm vào database
                $sql = "INSERT INTO lop_hoc_phan (ma_lhp, mon_hoc_id, giang_vien_id, hoc_ky_id, ghi_chu)
                        VALUES ('$malhp', '$mon_hoc_id', '$giang_vien_id', '$hoc_ky_id', '$ghichu')";

                if (mysqli_query($conn, $sql)) {
                    echo "<script>
                            alert('Mở lớp học phần thành công!');
                            window.location.href='index.php?page_layout=lophocphan';
                          </script>";
                } else {
                    echo "<p style='color: red; text-align: center;'>Thêm thất bại!</p>";
                }
            }
        }
    }
    ?>
</body>
</html>