<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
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
            }
        }
        ?>
</body>
</html>