<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Trang chủ</title>
    <style>
        ul{
            list-style: none;
            display: flex;
            gap:10px;
            background-color: blue;
            padding:10px;
        }
        a{
            text-decoration:none;
            color: white;
        }
    </style>
</head>
<body>
    <?php
    include 'connect.php';
    session_start();
    if(!isset($_SESSION['dangnhap']) && isset($_POST['thanhcong'])){
        header('Location: dangnhap.php');
    }
    ?>
    <header>
        <nav>
          <ul>
            <li> <a href="trangchu.php">Trang chủ</a></li>
            <li> <a href="index.php?page_layout=taikhoan">tài khỏan</a></li>
            <li> <a href="index.php?page_layout=nganh">ngành </a></li>
            <li> <a href="index.php?page_layout=sinhvien">Cựu sinh viên </a></li>
            <li> <a href="index.php?page_layout=dangxuat">Đăng xuất</a></li>
          </ul>
        </nav>
        <?php
        if(isset($_GET['page_layout'])){
            $page = $_GET['page_layout'];
            switch($page){
                case 'trangchu':
                    include 'trangchu.php';
                    break;
                case 'taikhoan':
                    include 'taikhoan/taikhoan.php';
                    break;
                case 'nganh':
                    include 'nganh/nganh.php';
                    break;
                case 'sinhvien':
                    include 'sinhvien/sinhvien.php';
                    break;
                case 'themsinhvien':
                    include 'sinhvien/themsinhvien.php';
                    break;
                case 'capnhatsinhvien':
                    include 'sinhvien/capnhatsinhvien.php';
                    break;
                case 'xoasinhvien':
                    include 'sinhvien/xoasinhvien.php';
                    break;
                case 'themtaikhoan':
                    include 'taikhoan/themtaikhoan.php';
                    break;
                case 'capnhattaikhoan':
                    include 'taikhoan/capnhattaikhoan.php';
                    break;
                case 'xoataikhoan':
                    include 'taikhoan/xoataikhoan.php';
                    break;
                case 'xoanganh':
                    include 'nganh/xoanganh.php';
                    break;        
                case 'themnganh':
                    include 'nganh/themnganh.php';
                    break;
                case 'capnhatnganh':
                    include 'nganh/capnhatnganh.php';
                    break;
               
                case 'dangxuat':
                    session_destroy();
                    echo "<script>window.location.href='dangxuat.php';</script>";
                    exit();
                    break;
            }
        }
        ?>
    </header>
</body>
</html>