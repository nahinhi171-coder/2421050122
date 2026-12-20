<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="giaodien/style.css">
</head>
<body>
    <h3>Quản Lý Khoa</h3>
    <a class="btn-add" href="index.php?page_layout=themkhoa">Thêm Khoa</a>
    <?php
     $sql = "SELECT k.*,
             (SELECT COUNT(*) FROM lop WHERE khoa_id = k.id) AS so_lop,
             (SELECT COUNT(*) FROM giang_vien WHERE khoa_id = k.id) AS so_giang_vien
             FROM khoa k";
     $result = mysqli_query($conn,$sql);
     ?>
    
    <table>
        <tr>
            <th>STT</th>
            <th>Mã Khoa</th>
            <th>Tên Khoa</th>
            <th>Số Lớp</th>
            <th>Số Giảng Viên</th>
            <th>Chức năng</th>
        </tr>
        <?php
        while($row = mysqli_fetch_assoc($result))
            {
        ?>
        <tr>
            <td><?php echo $row['id'] ?></td>
            <td><?php echo $row['ma_khoa'] ?></td>
            <td><?php echo $row['ten_khoa'] ?></td>
            <td><?php echo $row['so_lop'] ?></td>
            <td><?php echo $row['so_giang_vien'] ?></td>
            <td>
                <a class="capnhat" href="index.php?page_layout=capnhatkhoa&id=<?php echo $row['id']?>">Cập Nhật</a>
                <a class="xoa" href="index.php?page_layout=xoakhoa&id=<?php echo $row['id']?>">Xóa</a>
            </td>
        </tr>
        <?php
        }
        ?>
    </table>
</body>
</html>