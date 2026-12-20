<?php
include_once __DIR__ . '/../connect.php';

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
        
        // Chuyển năm (ví dụ 2026) sang đúng định dạng datetime của cột 'nam'
        $nam_datetime = $nam . "-01-01 00:00:00";

        // 1. Thêm dữ liệu vào bảng sach
        $sql = "INSERT INTO `sach` (`ten_sach`, `quoc_gia`, `tac_giai_id`, `nam`, `do_tuoi`, `mo_ta`) 
                VALUES ('$tensach', '$quocGia', '$tacgiai', '$nam_datetime', '$doTuoi', '$moTa')";

        $result = mysqli_query($conn, $sql);

        if ($result) {
            // Lấy ID của cuốn sách vừa thêm để lưu vào bảng trung gian sach_the_loai
            $sach_id = mysqli_insert_id($conn);

            $sql_stl = "INSERT INTO `sach_the_loai` (`sach_id`, `the_loai_id`) 
                        VALUES ('$sach_id', '$theLoai')";
            mysqli_query($conn, $sql_stl);

            echo "<script>
                window.location.href='index.php?page_layout=sach';
            </script>";
            exit();
        } else {
            echo "<p style='color:red; text-align:center;'>Thêm sách thất bại: " . mysqli_error($conn) . "</p>";
        }
    } else {
        echo "<p style='color:red; text-align:center;'>Vui lòng nhập đầy đủ thông tin</p>";
    }
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Thêm sách</title>
    <style>
        .khoi {
            border: 1px solid black;
            border-radius: 10px;
            width: 280px;
            margin: 10vh auto;
            background-color: antiquewhite;
        }
        .i-text input, .i-text select, .i-text textarea {
            padding: 6px;
            margin: 8px 0;
            width: 100%;
            box-sizing: border-box;
        }
        button {
            padding: 8px 0;
            width: 100%;
            cursor: pointer;
        }
        form {
            padding: 15px;
        }
        h1 {
            margin: 5px 0 10px 0;
            text-align: center;
            font-size: 24px;
        }
    </style>
</head>
<body>
    <form class="khoi" action="index.php?page_layout=themsach" method="POST">
        <h1>Thêm sách</h1>
        
        <div class="i-text">
            <input type="text" name="tensach" placeholder="Tên sách">
        </div>
        
        <div class="i-text">
            <input type="text" name="quocGia" placeholder="Quốc gia">
        </div>

        <?php
            $sqlTheLoai = "SELECT * FROM the_loai";
            $result = mysqli_query($conn, $sqlTheLoai);

            // Sửa từ 'sach' thành 'tac_giai'
            $sqltacgiai = "SELECT * FROM tac_giai";
            $resultg = mysqli_query($conn, $sqltacgiai);
        ?>
       
        <div class="i-text">
            <select name="theLoai">
                <option value="">-- Chọn thể loại --</option>
                <?php while ($row = mysqli_fetch_array($result)) { ?>
                    <option value="<?php echo $row['id']; ?>"><?php echo $row['ten_the_loai']; ?></option>
                <?php } ?>
            </select>
        </div>

        <div class="i-text">
            <input type="number" name="nam" placeholder="Năm xuất bản" value="2026">
        </div>

        <div class="i-text">
            <select name="tacgiai">
                <option value="">-- Chọn tác giả --</option>
                <?php while ($row = mysqli_fetch_array($resultg)) { ?>
                    <option value="<?php echo $row['id']; ?>"><?php echo $row['ho_ten']; ?></option>
                <?php } ?>
            </select>
        </div>

        <div class="i-text">
            <input type="number" name="doTuoi" placeholder="Độ tuổi">
        </div>

        <div class="i-text">
            <textarea name="moTa" rows="3" placeholder="Mô tả nội dung sách"></textarea>
        </div>
        
        <button type="submit">Thêm</button>
    </form>
</body>
</html>