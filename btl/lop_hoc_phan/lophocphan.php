
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>lớp học phần</title>
    <link rel="stylesheet" href="giaodien/style.css">
</head>
<body>

<?php
$role = vai_tro();

if ($role == 'admin') {
?>
    <h3>Quản Lý Lớp Học Phần</h3>
    <a class="btn-add" href="index.php?page_layout=themlophocphan">
        Mở Lớp Học Phần
    </a>
<?php
} else {
?>
    <h3>Lớp Học Phần Tôi Giảng Dạy</h3>
<?php
}

// Lấy danh sách lớp học phần
// Lấy danh sách lớp học phần
$sql = "SELECT 
            lhp.*, 
            mh.ten_mon, 
            mh.so_tin_chi,
            gv.ho_ten AS ten_gv, 
            hk.ten_hoc_ky,

            (SELECT COUNT(*) 
             FROM diem d
             WHERE d.lop_hoc_phan_id = lhp.id) AS so_sv,

            (SELECT COUNT(*) 
             FROM diem d
             WHERE d.lop_hoc_phan_id = lhp.id
             AND d.diem_cc IS NOT NULL
             AND d.diem_gk IS NOT NULL
             AND d.diem_ck IS NOT NULL) AS da_nhap

        FROM lop_hoc_phan lhp
        LEFT JOIN mon_hoc mh ON lhp.mon_hoc_id = mh.id
        LEFT JOIN giang_vien gv ON lhp.giang_vien_id = gv.id
        LEFT JOIN hoc_ky hk ON lhp.hoc_ky_id = hk.id";

// Giảng viên chỉ xem lớp mình dạy
if ($role == 'giang_vien') {
    $gv_id = (int)$_SESSION['tai_khoan']['giang_vien_id'];
    $sql .= " WHERE lhp.giang_vien_id = $gv_id";
}

$result = mysqli_query($conn, $sql);
?>

<table>
    <tr>
        <th>Mã Lớp HP</th>
        <th>Môn Học</th>
        <th>Tín Chỉ</th>
        <th>Giảng Viên</th>
        <th>Học Kỳ</th>
        <th>Sĩ Số</th>
        <th>Đã có điểm</th>
        <th>Chức năng</th>
    </tr>

    <?php while ($row = mysqli_fetch_assoc($result)) { ?>
        <tr>
            <td><?php echo $row['ma_lhp']; ?></td>
            <td><?php echo $row['ten_mon']; ?></td>
            <td><?php echo $row['so_tin_chi']; ?></td>
            <td><?php echo $row['ten_gv']; ?></td>
            <td><?php echo $row['ten_hoc_ky']; ?></td>
            <td><?php echo $row['so_sv']; ?></td>
              <td>
                            <?php if ($row['so_sv'] > 0 && $row['da_nhap'] == $row['so_sv']) { ?>
                                <span class="badge bg-success">Đủ điểm</span>
                            <?php } else { ?>
                                <span class="badge bg-warning text-dark"><?php echo (int)$row['da_nhap'] . '/' . $row['so_sv']; ?></span>
                            <?php } ?>
                        </td>

            <td>
                <?php if ($role == 'admin') { ?>
                     <a class="capnhat"
                    href="index.php?page_layout=nhapdiem&lhp_id=<?php echo $row['id']; ?>">
                        Nhập điểm
                    </a>
                    <a href="index.php?page_layout=sinhvienlhp&id=<?php echo $row['id']; ?>"
                    class="capnhat" title="Danh sách sinh viên">
                        <i class="bi bi-people"></i>
                    </a>
                    <a class="capnhat"
                       href="index.php?page_layout=capnhatlophocphan&id=<?php echo $row['id']; ?>">
                        Cập Nhật
                    </a>

                    <a class="xoa"
                       onclick="return confirm('Bạn có chắc chắn muốn xóa lớp học phần này không?');"
                       href="index.php?page_layout=xoalophocphan&id=<?php echo $row['id']; ?>">
                        Xóa
                    </a>

                <?php } else { ?>

                    <a class="capnhat"
                    href="index.php?page_layout=nhapdiem&lhp_id=<?php echo $row['id']; ?>">
                        Nhập điểm
                    </a>

                <?php } ?>
            </td>
        </tr>
    <?php } ?>
</table>

</body>
</html>
