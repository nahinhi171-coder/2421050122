
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quản lý sinh viên</title>
    <link rel="stylesheet" href="giaodien/style.css">
</head>
<body>

    <h3>Quản Lý Sinh Viên</h3>

    <a class="btn-add" href="index.php?page_layout=themsinhvien">
        Thêm Thông Tin Sinh Viên
    </a>

    <?php
    $sql = "SELECT sv.*, l.ma_lop
            FROM sinh_vien sv
            JOIN lop l ON sv.lop_id = l.id
            
            ORDER BY sv.ma_sv";

    $result = mysqli_query($conn, $sql);
    ?>

    <table>
        <tr>
            <th>ID</th>
            <th>Mã Sinh Viên</th>
            <th>Họ và Tên</th>
            <th>Ngày Sinh</th>
            <th>Giới Tính</th>
            <th>Email</th>
            <th>Số Điện Thoại</th>
            <th>Địa Chỉ</th>
            <th>Lớp</th>
            <th>Chức năng</th>
        </tr>

        <?php
        while ($row = mysqli_fetch_assoc($result)) {
        ?>
            <tr>
                <td><?php echo $row['id']; ?></td>
                <td><?php echo $row['ma_sv']; ?></td>
                <td><?php echo $row['ho_ten']; ?></td>
                <td><?php echo $row['ngay_sinh']; ?></td>
                <td>
                    <?php
                        if ($row['gioi_tinh'] == 1) {
                            echo "Nam";
                        } else {
                            echo "Nữ";
                        }
                    ?>
                 </td>
                <td><?php echo $row['email']; ?></td>
                <td><?php echo $row['so_dien_thoai']; ?></td>
                <td><?php echo $row['dia_chi']; ?></td>
                <td><?php echo $row['ma_lop']; ?></td>

                <td>
                    <a class="capnhat" href="index.php?page_layout=capnhatsinhvien&id=<?php echo $row['id']; ?>">
                        Cập Nhật
                    </a>

                    <a class="xoa" href="index.php?page_layout=xoasinhvien&id=<?php echo $row['id']; ?>">
                        Xóa
                    </a>
                </td>
            </tr>
        <?php
        }
        ?>
    </table>

</body>
</html>
