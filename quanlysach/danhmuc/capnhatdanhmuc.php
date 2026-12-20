<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Cập nhật thể loại</title>
    <style>
        .khoi {
            border: 1px solid black;
            border-radius: 10px;
            width: 250px;
            margin: 20vh auto;
            background-color: antiquewhite;
        }
        .i-text input {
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
        }
    </style>
</head>
<body>

    <?php
    include 'connect.php';
    $id = $_GET['id'];

    // 1. Lấy tên thể loại đang sửa
    $sql = "SELECT * FROM the_loai WHERE id = '$id'";
    $result = mysqli_query($conn, $sql);
    $the_loai = mysqli_fetch_assoc($result);

    // 2. Lấy toàn bộ danh sách thể loại để đưa vào datalist
    $sql_all = "SELECT * FROM the_loai";
    $result_all = mysqli_query($conn, $sql_all);
    ?>

    <h1>Cập nhật Thể loại</h1>
    <form class="khoi" action="index.php?page_layout=capnhatdanhmuc&id=<?php echo $id; ?>" method="POST">
        <div class="i-text">
            <!-- Ô nhập có nối với datalist -->
            <input type="text" name="tenTheLoai" list="dsTheLoai" placeholder="<?php echo $the_loai['ten_the_loai']; ?>">
            
            <!-- Danh sách xổ xuống để chọn -->
            <datalist id="dsTheLoai">
                <?php
                while ($row = mysqli_fetch_assoc($result_all)) {
                    echo "<option value='" . $row['ten_the_loai'] . "'>";
                }
                ?>
            </datalist>
        </div>
        <button>Cập nhật</button>
    </form>

    <?php
    // 3. Xử lý lưu khi bấm nút Cập nhật
    if (isset($_POST['tenTheLoai'])) {
        $tenTheLoai = $_POST['tenTheLoai'];
        if (!empty($tenTheLoai)) {
            $sql = "UPDATE the_loai SET ten_the_loai = '$tenTheLoai' WHERE id = '$id'";
            $result = mysqli_query($conn, $sql);
            if ($result) {
                echo "<script>window.location.href='index.php?page_layout=danhmuc';</script>";
            } else {
                echo "Cập nhật thất bại!";
            }
        } else {
            echo "<p style='color: red'>Vui lòng chọn hoặc nhập thể loại!</p>";
        }
    }
    ?>

</body>
</html>