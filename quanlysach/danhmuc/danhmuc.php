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
        .btn-add{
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
    <h1>Thể loại</h1>
    <a class="btn-add" href="index.php?page_layout=themdanhmuc">Thêm Thể Loại</a>
    <?php
     include 'connect.php';
     $sql = "SELECT * FROM the_loai ";
     $result = mysqli_query($conn,$sql);
     ?>
    
    <table>
        <tr>
            <th>ID</th>
            <th>Tên Thể Loại</th>
            <th>Chức năng</th>
        </tr>
        <?php
        while($row = mysqli_fetch_assoc($result))
            {
        ?>
        <tr>
            <td><?php echo $row['id'] ?></td>
            <td><?php echo $row['ten_the_loai'] ?></td>
            <td>
                <a class="capnhat" href="index.php?page_layout=capnhatdanhmuc&id=<?php echo $row['id']?>">Cập Nhật</a>
                <a class="xoa" href="index.php?page_layout=xoadanhmuc&id=<?php echo $row['id']?>">Xóa</a>
            </td>
        </tr>
        <?php
        }
        ?>
    </table>
</body>
</html>