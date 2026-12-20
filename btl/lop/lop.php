<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
   <link rel="stylesheet" href="giaodien/style.css">

</head>
<body>
    <h3>Quản Lý Lớp Học</h3>
    <a class="btn-add" href="index.php?page_layout=themlop">Thêm Lớp</a>
    <?php
     $sql = "SELECT l.*, k.ten_khoa,
        (SELECT COUNT(*) FROM sinh_vien WHERE lop_id = l.id) AS so_sv
        FROM lop l
        JOIN khoa k ON l.khoa_id = k.id";
     $result = mysqli_query($conn,$sql);
     ?>
    
    <table border>
        <tr>
            <th>STT</th>
            <th>Mã Lớp</th>
            <th>Tên Lớp</th>
            <th>Khoa</th>
            <th>Khóa Học</th>
            <th>Sĩ Số</th>
            <th>Chức năng</th>
        </tr>
        <?php
            while($row = mysqli_fetch_assoc($result))
            {
        ?>
        <tr>
            <td><?php echo $row['id'] ?></td>
            <td><?php echo $row['ma_lop'] ?></td>
            <td><?php echo $row['ten_lop'] ?></td>
            <td><?php echo $row['ten_khoa'] ?></td>
            <td><?php echo $row['khoa_hoc'] ?></td>
            <td><?php echo $row['so_sv'] ?></td>
            <td>
                <a class="capnhat" href="index.php?page_layout=capnhatlop&id=<?php echo $row['id']?>">Cập nhật</a>
                <a class="xoa" 
                   onclick="return confirm('Bạn có chắc chắn muốn xóa lớp <?php echo $row['ten_lop']; ?> không?');" 
                   href="index.php?page_layout=xoalop&id=<?php echo $row['id']?>">Xóa</a>
            </td>
        </tr>
        <?php
            }
        ?>
    </table>
</body>
</html>