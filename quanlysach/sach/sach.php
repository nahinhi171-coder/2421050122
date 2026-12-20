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
    <h1>sách</h1>
    <a class="lkp" href="index.php?page_layout=themsach">Thêm Sách</a>
    <?php
        include 'connect.php';

         $sql = "SELECT 
         s.id AS sach_id,
         s.ten_sach,
         s.quoc_gia,
          tg.ho_ten AS ten_tac_giai,
         s.nam,
         s.do_tuoi,
          s.mo_ta,
         tl.ten_the_loai
       

         FROM sach s LEFT JOIN tac_giai tg
         ON s.tac_giai_id = tg.id
        LEFT JOIN sach_the_loai stl
         ON s.id = stl.sach_id
          LEFT JOIN the_loai tl
        ON tl.id = stl.the_loai_id";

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
           
            <th>Chức Năng</th>
        </tr>
        <?php
while($row = mysqli_fetch_assoc($result))
{
?>

<tr>
    <td><?php echo $row['sach_id']; ?></td>
    <td><?php echo $row['ten_sach']; ?></td>
    <td><?php echo $row['quoc_gia']; ?></td>
    <td><?php echo $row['ten_tac_giai']; ?></td>
    <td><?php echo $row['nam']; ?></td>
    <td><?php echo $row['do_tuoi']; ?></td>
    <td><?php echo $row['mo_ta']; ?></td>
    <td><?php echo $row['ten_the_loai']; ?></td>
    
    
    <td>
        <a class="capnhat" href="index.php?page_layout=capnhatsach&id=<?php echo $row['sach_id']; ?>">Cập Nhật</a>

        <a class="xoa" href="index.php?page_layout=xoasach&id=<?php echo $row['sach_id']; ?>">Xóa</a>
    </td>
</tr>

<?php
}
?>
    </table>
</body>
</html>