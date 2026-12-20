<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        table{
            width:100%;
        }
        tr,th,td{
            border:1px solid black;
        }
        .lkp{
            padding:5px;
            background-color:green;
            margin-bottom:15px;
            display: inline-block;
            text-decoration:none;
        }
        .capnhat{
            background-color:green;
        }
        .xoa{
            background-color:red;
        }
    </style>
</head>
<body>
    <h1>Phim</h1>
    <a class="lkp" href="index.php?page_layout=themphim">Thêm Phim</a>
    <?php
        include 'connect.php';

         $sql = "SELECT 
         p.id AS phim_id,
         p.ten_phim,
         p.quoc_gia,
          dd.ho_ten AS ten_dao_dien,
         p.nam,
         p.do_tuoi,
          p.mo_ta,
         tl.ten_the_loai,
        p.trailer,
         p.poster

         FROM phim p LEFT JOIN dao_dien dd
         ON p.dao_dien_id = dd.id
        LEFT JOIN phim_the_loai ptl
         ON p.id = ptl.phim_id
          LEFT JOIN the_loai tl
        ON tl.id = ptl.the_loai_id";

$result = mysqli_query($conn, $sql);
//$conn: Kết nối database.
//$sql: Câu truy vấn SQL.
//$result: Lưu kết quả trả về.
    ?>
    <table>
        <tr>
            <th>ID</th>
            <th>Tên phim</th>
            <th>Quốc Gia</th>
            <th>Đạo Diễn</th>
            <th>Năm</th>
            <th>Độ Tuổi</th>
            <th>Mô Tả</th>
            <th>Thể Loại</th>
            <th>trailer</th>
            <th>poster</th>
            <th>Chức Năng</th>
        </tr>
        <?php
while($row = mysqli_fetch_assoc($result))
{
?>

<tr>
    <td><?php echo $row['phim_id']; ?></td>
    <td><?php echo $row['ten_phim']; ?></td>
    <td><?php echo $row['quoc_gia']; ?></td>
    <td><?php echo $row['ten_dao_dien']; ?></td>
    <td><?php echo $row['nam']; ?></td>
    <td><?php echo $row['do_tuoi']; ?></td>
    <td><?php echo $row['mo_ta']; ?></td>
    <td><?php echo $row['ten_the_loai']; ?></td>
    <td><?php echo $row['trailer']; ?></td>
    <td>
        <img src="<?php echo $row['poster']; ?>" width="100">
    </td>
    <td>
        <a class="capnhat" href="index.php?page_layout=capnhatphim&id=<?php echo $row['phim_id']; ?>">Cập Nhật</a>

        <a class="xoa" href="index.php?page_layout=xoaphim&id=<?php echo $row['phim_id']; ?>">Xóa</a>
    </td>
</tr>

<?php
}
?>
    </table>
</body>
</html>