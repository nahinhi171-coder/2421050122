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
            <li> <a href="index.php?page_layout=danhmuc">Thể loại </a></li>
            <li> <a href="index.php?page_layout=sach">sách </a></li>
            <li> <a href="index.php?page_layout=tacgiai">Tác Giải </a></li>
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
                case 'danhmuc':
                    include 'danhmuc/danhmuc.php';
                    break;
                case 'sach':
                    include 'sach/sach.php';
                    break;
                case 'themsach':
                    include 'sach/themsach.php';
                    break;
                case 'capnhatsach':
                    include 'sach/capnhatsach.php';
                    break;
                case 'xoasach':
                    include 'sach/xoasach.php';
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
                case 'xoadanhmuc':
                    include 'danhmuc/xoadanhmuc.php';
                    break;        
                case 'themdanhmuc':
                    include 'danhmuc/themdanhmuc.php';
                    break;
                case 'capnhatdanhmuc':
                    include 'danhmuc/capnhatdanhmuc.php';
                    break;
                case 'tacgiai':
                    include 'tacgiai/tacgiai.php';
                    break;
                case 'xoatacgiai':
                    include 'tacgiai/xoatacgiai.php';
                    break;        
                case 'themtacgiai':
                    include 'tacgiai/themtacgiai.php';
                    break;
                case 'capnhattacgiai':
                    include 'tacgiai/capnhattacgiai.php';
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