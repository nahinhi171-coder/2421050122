<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quản Lý Giảng Viên</title>
    <link rel="stylesheet" href="giaodien/style.css">
</head>
<body>
    <h3>Quản Lý Giảng Viên</h3>
    <a class="btn-add" href="index.php?page_layout=themgiangvien">Thêm Thông Tin Giảng Viên</a>
    <?php
     $sql = "SELECT gv.*, k.ten_khoa,
             (SELECT COUNT(*) FROM lop_hoc_phan WHERE giang_vien_id = gv.id) AS so_lop_hoc_phan
             FROM giang_vien gv
             LEFT JOIN khoa k ON gv.khoa_id = k.id
             ORDER BY gv.id ASC";
     $result = mysqli_query($conn, $sql);
     ?>
    
    <table>
        <tr>
            <th>ID</th>
            <th>Mã Giảng Viên</th>
            <th>Họ và Tên</th>
            <th>Giới Tính</th>
            <th>Email</th>
            <th>Số Điện Thoại</th>
            <th>Khoa</th>
            <th>Số Lớp Học Phần</th>
            <th>Chức năng</th>
        </tr>
        <?php
        while($row = mysqli_fetch_assoc($result))
            {
        ?>
        <tr>
            <td><?php echo $row['id'] ?></td>
            <td><?php echo $row['ma_gv'] ?></td>
            <td><?php echo $row['ho_ten'] ?></td>
            <td><?php echo $row['gioi_tinh'] ?></td>
            <td><?php echo $row['email'] ?></td>
            <td><?php echo $row['so_dien_thoai'] ?></td>
            <td><?php echo $row['ten_khoa'] ?? $row['khoa_id'] ?></td>
            <td><?php echo $row['so_lop_hoc_phan'] ?></td>
            <td>
                <a class="capnhat" href="index.php?page_layout=capnhatgiangvien&id=<?php echo $row['id']?>">Cập Nhật</a>
                <a class="xoa" 
                   onclick="return confirm('Bạn có chắc chắn muốn xóa giảng viên <?php echo $row['ho_ten']; ?> không?');" 
                   href="index.php?page_layout=xoagiangvien&id=<?php echo $row['id']?>">Xóa</a>
            </td>
        </tr>
        <?php
        }
        ?>
    </table>
</body>
</html>