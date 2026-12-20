<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="giaodien/style.css">
</head>
<body>
    <h3>Quản Lý Môn Học</h3>
    <a class="btn-add" href="index.php?page_layout=themmonhoc">Thêm Môn Học</a>
    <?php
     $sql = "SELECT mh.*, 
             (SELECT COUNT(*) FROM lop_hoc_phan WHERE mon_hoc_id = mh.id) AS so_lhp 
             FROM mon_hoc mh";
     $result = mysqli_query($conn,$sql);
     ?>
    
    <table>
        <tr>
            <th>STT</th>
            <th>Mã Môn</th>
            <th>Tên Môn Học</th>
            <th>Số Tín Chỉ</th>
            <th>Số Lớp Học Phần đã mở</th>
            <th>Chức năng</th>
        </tr>
        <?php
        while($row = mysqli_fetch_assoc($result))
            {
        ?>
        <tr>
            <td><?php echo $row['id'] ?></td>
            <td><?php echo $row['ma_mon'] ?></td>
            <td><?php echo $row['ten_mon'] ?></td>
            <td><?php echo $row['so_tin_chi'] ?></td>
            <td><?php echo $row['so_lhp'] ?></td>
            <td>
                <a class="capnhat" href="index.php?page_layout=capnhatmonhoc&id=<?php echo $row['id']?>">Cập Nhật</a>
                <a class="xoa" 
                   onclick="return confirm('Bạn có chắc chắn muốn xóa môn học <?php echo $row['ten_mon']; ?> không?');" 
                   href="index.php?page_layout=xoamonhoc&id=<?php echo $row['id']?>">Xóa</a>
            </td>
        </tr>
        <?php
        }
        ?>
    </table>
</body>
</html>