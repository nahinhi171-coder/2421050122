<?php
require_once 'functions.php';

// Kiểm tra đăng nhập
if (!isset($_SESSION['tai_khoan'])) {
    header("Location: dangnhap.php");
    exit();
}

// Lấy thông tin tài khoản
$tk = $_SESSION['tai_khoan'];

// Xử lý đăng xuất trước khi xuất HTML
if (isset($_GET['page_layout']) && $_GET['page_layout'] === 'dangxuat') {
    session_destroy();
    header('Location: dangnhap.php');
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Trang Chủ</title>
    <link rel="stylesheet" href="giaodien/bootstrap.min.css">
    <link rel="stylesheet" href="giaodien/bootstrap-icons.min.css">
    <link rel="stylesheet" href="giaodien/style.css">
</head>
<body>
    <header>
        <nav class="danh-muc">
         <ul class="danh-sach-muc">
            <li class="muc"><a href="index.php?page_layout=trangchu" class="lien-ket">Trang Chủ</a></li>
            <?php if ($tk['vai_tro'] == 'admin') { ?>
            <li class="muc"><a href="index.php?page_layout=taikhoan" class="lien-ket">Tài Khoản</a></li>
            <li class="muc"><a href="index.php?page_layout=sinhvien" class="lien-ket">Sinh Viên</a></li>
            <li class="muc"><a href="index.php?page_layout=giangvien" class="lien-ket">Giảng Viên</a></li>
            <li class="muc"><a href="index.php?page_layout=lop" class="lien-ket">Lớp Học</a></li>
            <li class="muc"><a href="index.php?page_layout=khoa" class="lien-ket">Khoa</a></li>
            <li class="muc"><a href="index.php?page_layout=monhoc" class="lien-ket">Môn Học</a></li>
            <li class="muc"><a href="index.php?page_layout=hocki" class="lien-ket">Học Kì</a></li>
            
            
            <?php } ?>
            <?php if ($tk['vai_tro'] == 'admin') { ?>
                <li class="muc">
                    <a href="index.php?page_layout=lophocphan" class="lien-ket">Lớp học phần</a>
                </li>
            <?php } elseif ($tk['vai_tro'] == 'giang_vien') { ?>
                <li class="muc">
                    <a href="index.php?page_layout=lophocphan" class="lien-ket">Lớp tôi dạy</a>
                </li>
            <?php } ?>
             <?php if ($tk['vai_tro'] == 'admin') { ?>
             <li class="muc"><a href="index.php?page_layout=thongke" class="lien-ket">Thống Kê</a></li>
             <?php } ?>
             <?php if ($tk['vai_tro'] == 'sinh_vien') { ?>
              <li class="muc"><a href="index.php?page_layout=bangdiem" class="lien-ket">Bảng điểm của tôi</a></li>
            <?php } ?>
        </ul>
        <div class="chuc-nang">
        <span class="thong-tin">
            <?php echo ten_vai_tro($tk['vai_tro']); ?>
            </span>
            <span class="thong-tin">
            <a href="index.php?page_layout=dangxuat" class="lien-ket">Đăng Xuất</a>
            </span>
</div>
        </nav>
    </header>
    <?php
    hien_thong_bao();
    $page = isset($_GET['page_layout']) ? $_GET['page_layout'] : 'trangchu';
    $quyen_admin = [
        'taikhoan', 'themtaikhoan', 'capnhattaikhoan', 'xoataikhoan',
        'sinhvien', 'themsinhvien', 'capnhatsinhvien', 'xoasinhvien',
        'giangvien', 'themgiangvien', 'capnhatgiangvien', 'xoagiangvien',
        'lop', 'themlop', 'capnhatlop', 'xoalop',
        'khoa', 'themkhoa', 'capnhatkhoa', 'xoakhoa',
        'monhoc', 'themmonhoc', 'capnhatmonhoc', 'xoamonhoc',
        'hocki', 'themhocki', 'capnhathocki', 'xoahocki',
        'themlophocphan', 'capnhatlophocphan', 'xoalophocphan', 'sinhvienlhp',
        'thongke'
    ];
    if (in_array($page, $quyen_admin)) {
        kiem_tra_quyen(['admin']);
    } elseif (in_array($page, ['lophocphan', 'nhapdiem'])) {
        kiem_tra_quyen(['admin', 'giang_vien']);
    } elseif ($page === 'bangdiem') {
        kiem_tra_quyen(['admin', 'sinh_vien']);
    }
    if(true){
        switch($page){
            case 'trangchu':
                include 'trangchu.php';
                break;
            case 'taikhoan':
                include 'taikhoan/taikhoan.php';
                break;
            case 'sinhvien':
                include 'sinhvien/sinhvien.php';
                break;
            case 'giangvien':
                include 'giangvien/giangvien.php';
                break;
            case 'capnhatgiangvien':
                include 'giangvien/capnhatgiangvien.php';
                break;
             case 'themgiangvien':
                include 'giangvien/themgiangvien.php';
                break;
             case 'xoagiangvien':
                include 'giangvien/xoagiangvien.php';
                break;
            case 'lop':
                include 'lop/lop.php';
                break;
            case 'lophocphan':
                include 'lop_hoc_phan/lophocphan.php';
                break;
            case 'sinhvienlhp':
                include 'lop_hoc_phan/sinh_vien.php';
                break;
            case 'monhoc':
                include 'monhoc/monhoc.php';
                break;
            case 'khoa':
                include 'khoa/khoa.php';
                break;
            case 'thongke':
                include 'thong_ke/thongke.php';
                break;
            case 'bangdiem':
                include 'bangdiem.php';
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
            case 'themlop':
                include 'lop/themlop.php';
                break;
            case 'capnhatlop':
                include 'lop/capnhatlop.php';
                break;
            case 'xoalop':
                include 'lop/xoalop.php';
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
            case 'themkhoa':
                include 'khoa/themkhoa.php';
                break;
            case 'capnhatkhoa':
                include 'khoa/capnhatkhoa.php';
                break;
            case 'xoakhoa':
                include 'khoa/xoakhoa.php';
                break;
            case 'capnhatlophocphan':
                include 'lop_hoc_phan/capnhatlophocphan.php';
                break;
            case 'themlophocphan':
                include 'lop_hoc_phan/themlophocphan.php';
                break;
            case 'xoalophocphan':
                include 'lop_hoc_phan/xoalophocphan.php';
                break;
            case 'themmonhoc':
                include 'monhoc/themmonhoc.php';
                break;
            case 'capnhatmonhoc':
                include 'monhoc/capnhatmonhoc.php';
                break;
            case 'xoamonhoc':
                include 'monhoc/xoamonhoc.php';
                break;
                            case 'hocki':
                include 'hocki/hocki.php';
                break;
            case 'themhocki':
                include 'hocki/themhocki.php';
                break;
            case 'capnhathocki':
                include 'hocki/capnhathocki.php';
                break;
            case 'xoahocki':
                include 'hocki/xoahocki.php';
                break;
             case 'nhapdiem':
                include 'diem/nhap_diem.php';
                break;
            case 'dangxuat':
                // session_destroy();:- Dùng để hủy phiên làm việc (Session) hiện tại.
                //                     - Xóa phiên đăng nhập của người dùng.
                //                     - Người dùng không còn được xem là đã đăng nhập thông qua Session đó.
                session_destroy();
                header('location: dangnhap.php');
                break;
                
        }
    }
    ?>
</body>
</html>