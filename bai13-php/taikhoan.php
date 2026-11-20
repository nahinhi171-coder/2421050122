
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tài khoản</title>

    <style>
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        tr, th, td {
            border: 1px solid black;
            padding: 10px;
            text-align: center;
        }

        .btn-add {
            background-color: green;
            padding: 10px;
            color: white;
            text-decoration: none;
            border-radius: 5px;
        }

        .capnhat {
            background-color: blue;
            color: white;
            padding: 5px;
            text-decoration: none;
            border-radius: 5px;
        }

        .xoa {
            background-color: red;
            color: white;
            padding: 5px;
            text-decoration: none;
            border-radius: 5px;
        }
    </style>
</head>

<body>

    <h1>Tài khoản</h1>

    <a class="btn-add"
       href="index.php?page_layout=themtaikhoan">
       Thêm tài khoản
    </a>

    <?php
    $sql = "SELECT * FROM nguoidung";
    $result = mysqli_query($conn, $sql);

    
    ?>

    <table>
        <tr>
            <th>ID</th>
            <th>Tên đăng nhập</th>
            <th>Email</th>
            <th>Họ tên</th>
            <th>Ngày sinh</th>
            <th>Số điện thoại</th>
            <th>Giới tính</th>
            <th>Chức năng</th>
        </tr>

        <?php
        while ($row = mysqli_fetch_assoc($result)) {
        ?>

        <tr>
            <td><?php echo $row['id']; ?></td>

            <td><?php echo $row['Ten_dang_nhap']; ?></td>

            <td><?php echo $row['email']; ?></td>

            <td><?php echo $row['Ho_ten']; ?></td>

            <td><?php echo $row['NGAY_SINH']; ?></td>

            <td><?php echo $row['So_dien_thoai']; ?></td>

            <td>
                <?php echo $row['Gioi_tinh'] == 1 ? "Nam" : "Nữ"; ?>
            </td>

            <td>
                <a class="capnhat" href="index.php?page_layout=capnhattaikhoan&id=<?php echo $row['id']; ?>">Cập Nhật </a>

                <a class="xoa" href="index.php?page_layout=xoataikhoan&id=<?php echo $row['id']; ?>">Xóa</a>
            </td>
        </tr>

        <?php
        }
        ?>

    </table>

</body>
</html>
