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
            <li> <a href="index.php?page_layout=taikhoan">taikhoan</a></li>
            <li> <a href="index.php?page_layout=danhmuc">danhmuc </a></li>
            <li> <a href="index.php?page_layout=phim">phim </a></li>
             <li> <a href="index.php?page_layout=daodien">Đạo diễn </a></li>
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
                    include 'taikhoan.php';
                    break;
                case 'danhmuc':
                    include 'danhmuc.php';
                    break;
                case 'phim':
                    include 'phim.php';
                    break;
                case 'themphim':
                    include 'themphim.php';
                    break;
                 case 'capnhatphim':
                    include 'capnhatphim.php';
                    break;
                case 'xoaphim':
                    include 'xoaphim.php';
                    break;
                case 'themtaikhoan':
                    include 'themtaikhoan.php';
                    break;
                case 'capnhattaikhoan':
                   include 'capnhattaikhoan.php';
                    break;
                case 'xoataikhoan':
                    include 'xoataikhoan.php';
                    break;
                case 'xoadanhmuc':
                    include 'xoadanhmuc.php';
                    break;        
                case 'themdanhmuc':
                    include 'themdanhmuc.php';
                    break;
            case 'capnhatdanhmuc':
                    include 'capnhatdanhmuc.php';
                    break;
             case 'daodien':
                    include 'daodien.php';
                    break;
            case 'xoadaodien':
                    include 'xoadaodien.php';
                    break;        
           case 'themdaodien':
                    include 'themdaodien.php';
                     break;
            case 'capnhatdaodien':
                    include 'capnhatdaodien.php';
                    break;
            
             case ' dangxuat ':
                    sesion_destroy();
                    hearder('locaition:dangnhap.php');
                    break;
            }
        }
        ?>
    </header>

   
</body>
</html>