<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cập nhật sách</title>
    <style>
        .khoi {
            border: 1px solid black;
            border-radius: 10px;
            width: 250px;
            margin: 15vh auto;
            background-color: antiquewhite;
        }

        .i-text input,
        .i-text select {
            padding: 5px 0;
            margin: 10px 0;
            width: 100%;
        }

        button {
            padding: 5px 0;
            width: 100%;
        }

        form {
            padding: 10px;
        }

        h1 {
            margin: 5px 0;
            text-align: center;
        }
    </style>
</head>

<body>
    <?php
    include_once __DIR__ . '/../connect.php';
    $id = isset($_GET['id']) ? $_GET['id'] : '';

    $sql = "SELECT sach.*, sach_the_loai.the_loai_id FROM sach
            LEFT JOIN sach_the_loai ON sach.id = sach_the_loai.sach_id
            WHERE sach.id = '$id'";
    $result = mysqli_query($conn, $sql);
    $sach = mysqli_fetch_assoc($result);

    $sql_tg = "SELECT * FROM tac_giai";
    $result_tg = mysqli_query($conn, $sql_tg);

    $sql_tl = "SELECT * FROM the_loai";
    $result_tl = mysqli_query($conn, $sql_tl);

    // Lấy riêng 4 chữ số năm từ datetime (ví dụ: 2018-01-01 00:00:00 -> 2018)
    $nam_hien_tai = !empty($sach['nam']) ? date('Y', strtotime($sach['nam'])) : '';
    ?>

    <h1>Cập nhật sách</h1>
    <form class="khoi" action="index.php?page_layout=capnhatsach&id=<?php echo $id ?>" method="POST">
        <div class="i-text">
            <input type="text" name="tensach" value="<?php echo $sach['ten_sach'] ?? ''; ?>" placeholder="Tên sách">
        </div>
        <div class="i-text">
            <input type="text" name="quocGia" value="<?php echo $sach['quoc_gia'] ?? ''; ?>" placeholder="Quốc gia">
        </div>

        <div class="i-text">
            <select name="theLoai">
                <option value="">Chọn thể loại</option>
                <?php
                while ($tl = mysqli_fetch_array($result_tl)) {
                ?>
                    <option value="<?php echo $tl['id'] ?>" 
                    <?php
                    if ($tl['id'] == ($sach['the_loai_id'] ?? '')) {
                        echo 'selected';
                    }
                    ?>>
                        <?php echo $tl['ten_the_loai'] ?>
                    </option>
                <?php
                }
                ?>
            </select>
        </div>

        <div class="i-text">
            <select name="tacgiai">
                <option value="">Chọn tác giả</option>
                <?php
                while ($tg = mysqli_fetch_array($result_tg)) {
                ?>
                    <option value="<?php echo $tg['id'] ?>" 
                    <?php
                    if ($tg['id'] == ($sach['tac_giai_id'] ?? '')) {
                        echo 'selected';
                    }
                    ?>>
                        <?php echo $tg['ho_ten'] ?>
                    </option>
                <?php
                }
                ?>
            </select>
        </div>

        <div class="i-text">
            <input type="number" name="nam" value="<?php echo $nam_hien_tai; ?>" placeholder="Năm">
        </div>
        <div class="i-text">
            <input type="number" name="doTuoi" value="<?php echo $sach['do_tuoi'] ?? ''; ?>" placeholder="Độ tuổi">
        </div>
        <div class="i-text">
            <input type="text" name="moTa" value="<?php echo $sach['mo_ta'] ?? ''; ?>" placeholder="Mô tả">
        </div>
        
        <button type="submit">Cập nhật</button>
    </form>

    <?php
    if (
        isset($_POST['tensach']) &&
        isset($_POST['quocGia']) &&
        isset($_POST['theLoai']) &&
        isset($_POST['tacgiai']) &&
        isset($_POST['nam']) &&
        isset($_POST['doTuoi']) &&
        isset($_POST['moTa'])
    ) {
        $tensach = $_POST['tensach'];
        $quocGia = $_POST['quocGia'];
        $theLoai = $_POST['theLoai'];
        $tacgiai = $_POST['tacgiai'];
        $nam = $_POST['nam'];
        $doTuoi = $_POST['doTuoi'];
        $moTa = $_POST['moTa'];

        if (
            !empty($tensach) &&
            !empty($quocGia) &&
            !empty($theLoai) &&
            !empty($tacgiai) &&
            !empty($nam) &&
            !empty($doTuoi) &&
            !empty($moTa)
        ) {
            $tensach = mysqli_real_escape_string($conn, $tensach);
            $quocGia = mysqli_real_escape_string($conn, $quocGia);
            $moTa = mysqli_real_escape_string($conn, $moTa);
            $nam_datetime = $nam . "-01-01 00:00:00";

            // Đã xóa dấu phẩy thừa trước WHERE
            $sql = "UPDATE `sach` SET
                    `ten_sach`='$tensach',
                    `quoc_gia`='$quocGia',
                    `tac_giai_id`='$tacgiai',
                    `nam`='$nam_datetime',
                    `do_tuoi`='$doTuoi',
                    `mo_ta`='$moTa'
                    WHERE id='$id'";

            $result = mysqli_query($conn, $sql);

            if ($result) {
                // Kiểm tra xem sách đã có trong bảng sach_the_loai chưa để UPDATE hoặc INSERT
                $check_stl = mysqli_query($conn, "SELECT * FROM `sach_the_loai` WHERE sach_id='$id'");
                if (mysqli_num_rows($check_stl) > 0) {
                    $sql_stl = "UPDATE `sach_the_loai` SET `the_loai_id`='$theLoai' WHERE sach_id='$id'";
                } else {
                    $sql_stl = "INSERT INTO `sach_the_loai` (`sach_id`, `the_loai_id`) VALUES ('$id', '$theLoai')";
                }
                mysqli_query($conn, $sql_stl);

                echo "<script>
                    window.location.href='index.php?page_layout=sach';
                </script>";
                exit();
            } else {
                echo "Cập nhật sách thất bại: " . mysqli_error($conn);
            }
        } else {
            echo "<p style='color:red; text-align:center;'>Vui lòng nhập đầy đủ thông tin</p>";
        }
    }
    ?>

</body>

</html>