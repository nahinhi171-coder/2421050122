<?php
$id = (int)$_GET['id'];

// Lấy thông tin lớp học phần cần sửa
$lhp = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM lop_hoc_phan WHERE id = $id"));

// Lấy danh sách môn học, giảng viên, học kỳ để chọn
$ds_mon = mysqli_query($conn, "SELECT * FROM mon_hoc");
$ds_gv  = mysqli_query($conn, "SELECT * FROM giang_vien");
$ds_hk  = mysqli_query($conn, "SELECT * FROM hoc_ky");
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Cập nhật Lớp Học Phần</title>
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
    <h3>Cập nhật Lớp Học Phần</h3>

    <form class="khoi1" action="index.php?page_layout=capnhatlophocphan&id=<?php echo $id; ?>" method="POST">
        <h5>Thông tin lớp học phần</h5>

        <div class="i-text">Mã Lớp Học Phần
            <input type="text" name="malhp" value="<?php echo $lhp['ma_lhp']; ?>" placeholder="Mã Lớp Học Phần">
        </div>

        <div class="i-text">Chọn môn
            <select name="mon_hoc_id"> 
                <option value="">-- Chọn Môn Học --</option>
                <?php while ($mh = mysqli_fetch_assoc($ds_mon)) { ?>
                    <option value="<?php echo $mh['id']; ?>" <?php if ($mh['id'] == $lhp['mon_hoc_id']) echo 'selected'; ?>>
                        <?php echo $mh['ten_mon']; ?>
                    </option>
                <?php } ?>
            </select>
        </div>

        <div class="i-text">Chọn Giảng Viên
            <select name="giang_vien_id">
                <option value="">-- Chọn Giảng Viên --</option>
                <?php while ($gv = mysqli_fetch_assoc($ds_gv)) { ?>
                    <option value="<?php echo $gv['id']; ?>" <?php if ($gv['id'] == $lhp['giang_vien_id']) echo 'selected'; ?>>
                        <?php echo $gv['ho_ten']; ?>
                    </option>
                <?php } ?>
            </select>
        </div>

        <div class="i-text">Chọn Học Kỳ
            <select name="hoc_ky_id">
                <option value="">-- Chọn Học Kỳ --</option>
                <?php while ($hk = mysqli_fetch_assoc($ds_hk)) { ?>
                    <option value="<?php echo $hk['id']; ?>" <?php if ($hk['id'] == $lhp['hoc_ky_id']) echo 'selected'; ?>>
                        <?php echo $hk['ten_hoc_ky']; ?>
                    </option>
                <?php } ?>
            </select>
        </div>

        <div class="i-text">Ghi Chú
            <input type="text" name="ghichu" value="<?php echo $lhp['ghi_chu']; ?>" placeholder="Ghi Chú">
        </div>

        <button type="submit">Cập Nhật</button>
    </form>

    <?php
    // Khi người dùng bấm nút Cập Nhật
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
            // 2. Kiểm tra trùng mã lớp học phần (trừ chính lớp đang sửa)
            $kt = mysqli_query($conn, "SELECT * FROM lop_hoc_phan WHERE ma_lhp = '$malhp' AND id != $id");
            if (mysqli_num_rows($kt) > 0) {
                echo "<p style='color: red; text-align: center;'>Mã lớp học phần '$malhp' đã tồn tại!</p>";
            } else {
                // 3. Cập nhật vào database
                $sql = "UPDATE lop_hoc_phan SET
                        ma_lhp = '$malhp',
                        mon_hoc_id = '$mon_hoc_id',
                        giang_vien_id = '$giang_vien_id',
                        hoc_ky_id = '$hoc_ky_id',
                        ghi_chu = '$ghichu'
                        WHERE id = $id";

                if (mysqli_query($conn, $sql)) {
                    echo "<script>
                            alert('Cập nhật lớp học phần thành công!');
                            window.location.href='index.php?page_layout=lophocphan';
                          </script>";
                } else {
                    echo "<p style='color: red; text-align: center;'>Cập nhật thất bại!</p>";
                }
            }
        }
    }
    ?>
</body>
</html>