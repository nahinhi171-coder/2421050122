<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quản Lý Học Kì</title>
    <link rel="stylesheet" href="giaodien/style.css">
</head>
<body>
    <h3>Quản Lý Học Kì</h3>
    <a class="btn-add" href="index.php?page_layout=themhocki">Thêm Học Kì</a>
    <?php
     $sql = "SELECT hk.*,
             (SELECT COUNT(*) FROM lop_hoc_phan WHERE hoc_ky_id = hk.id) AS so_lhp
             FROM hoc_ky hk
             ORDER BY hk.nam_hoc DESC, hk.ten_hoc_ky DESC";
     $result = mysqli_query($conn, $sql);
     ?>
    
    <table>
        <tr>
            <th>STT</th>
            <th>Tên Học Kì</th>
            <th>Năm Học</th>
            <th>Số Lớp Học Phần</th>
            <th>Chức năng</th>
        </tr>
        <?php
        while ($row = mysqli_fetch_assoc($result)) {
        ?>
        <tr>
            <td><?php echo $row['id']; ?></td>
            <td><?php echo $row['ten_hoc_ky']; ?></td>
            <td><?php echo $row['nam_hoc']; ?></td>
            <td><?php echo $row['so_lhp']; ?></td>
            <td>
                <a class="capnhat" href="index.php?page_layout=capnhathocki&id=<?php echo $row['id']; ?>">Cập Nhật</a>
                <a class="xoa"
                   onclick="return confirm('Bạn có chắc chắn muốn xóa <?php echo $row['ten_hoc_ky'] . ' - ' . $row['nam_hoc']; ?> không?');"
                   href="index.php?page_layout=xoahocki&id=<?php echo $row['id']; ?>">Xóa</a>
            </td>
        </tr>
        <?php
        }
        ?>
    </table>
</body>
</html>