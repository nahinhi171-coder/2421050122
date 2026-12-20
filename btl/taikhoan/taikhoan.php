<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="giaodien/style.css">
</head>
<body>
    <h3> Quản Lý Tài khoản</h3>
    <a class="btn-add" href="index.php?page_layout=themtaikhoan">Thêm Tài Khoản</a>
    <?php
      $sql = "SELECT tk.*, 
                   sv.ho_ten AS ten_sv, 
                   gv.ho_ten AS ten_gv
            FROM tai_khoan tk
            LEFT JOIN sinh_vien sv ON tk.sinh_vien_id = sv.id
            LEFT JOIN giang_vien gv ON tk.giang_vien_id = gv.id
            ORDER BY tk.id ASC";
     $result = mysqli_query($conn,$sql);
     ?>
    
    <table>
        <tr>
            <th>STT</th>
            <th>Tên đăng nhập</th>
            <th>Họ và Tên</th>
            <th>Vai Trò</th>
            <th>Chức năng</th>
        </tr>
        <?php
        while($row = mysqli_fetch_assoc($result)){
             $ho_ten = $row['vai_tro'] == 'sinh_vien'
                ? $row['ten_sv']
                : ($row['vai_tro'] == 'giang_vien'
                    ? $row['ten_gv']
                    : 'Quản trị viên');
            
        ?>
        <tr>
            <td><?php echo $row['id'] ?></td>
            <td><?php echo $row['ten_dang_nhap'] ?></td>
            <td><?php echo $ho_ten ?></td>
            <td><?php echo $row['vai_tro'] ?></td>
            <td>
                <a class="capnhat" href="index.php?page_layout=capnhattaikhoan&id=<?php echo $row['id']?>">Cập Nhật</a>
                <a class="xoa" 
                   onclick="return confirm('Bạn có chắc chắn muốn xóa tài khoản <?php echo $row['ten_dang_nhap']; ?> không?');" 
                   href="index.php?page_layout=xoataikhoan&id=<?php echo $row['id']?>">Xóa</a>
            </td>
        </tr>
        <?php
        }
        ?>
    </table>
</body>
</html>