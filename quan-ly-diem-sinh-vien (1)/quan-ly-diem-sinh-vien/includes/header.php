<?php
// Phần đầu trang: dùng chung cho mọi trang sau khi đăng nhập
// Trước khi include file này, mỗi trang cần đặt biến $tieu_de và $menu (để tô sáng menu đang chọn)
if (!isset($tieu_de)) $tieu_de = 'Quản lý điểm sinh viên';
if (!isset($menu)) $menu = '';
$tk = $_SESSION['tai_khoan'];
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo e($tieu_de); ?> - Quản lý điểm SV</title>
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>assets/css/bootstrap-icons.min.css">
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>assets/css/style.css">
</head>
<body>

<div class="wrapper">
    <!-- Thanh menu bên trái -->
    <nav class="sidebar">
        <div class="sidebar-logo">
            <i class="bi bi-mortarboard-fill"></i> QL Điểm SV
        </div>

        <a href="<?php echo BASE_URL; ?>index.php" class="<?php echo $menu == 'trang_chu' ? 'active' : ''; ?>">
            <i class="bi bi-speedometer2"></i> Trang chủ
        </a>

        <?php if ($tk['vai_tro'] == 'admin') { ?>
            <div class="sidebar-title">Danh mục</div>
            <a href="<?php echo BASE_URL; ?>khoa/index.php" class="<?php echo $menu == 'khoa' ? 'active' : ''; ?>">
                <i class="bi bi-building"></i> Khoa
            </a>
            <a href="<?php echo BASE_URL; ?>lop/index.php" class="<?php echo $menu == 'lop' ? 'active' : ''; ?>">
                <i class="bi bi-people"></i> Lớp
            </a>
            <a href="<?php echo BASE_URL; ?>sinh_vien/index.php" class="<?php echo $menu == 'sinh_vien' ? 'active' : ''; ?>">
                <i class="bi bi-person-badge"></i> Sinh viên
            </a>
            <a href="<?php echo BASE_URL; ?>giang_vien/index.php" class="<?php echo $menu == 'giang_vien' ? 'active' : ''; ?>">
                <i class="bi bi-person-video3"></i> Giảng viên
            </a>
            <a href="<?php echo BASE_URL; ?>mon_hoc/index.php" class="<?php echo $menu == 'mon_hoc' ? 'active' : ''; ?>">
                <i class="bi bi-book"></i> Môn học
            </a>
            <a href="<?php echo BASE_URL; ?>hoc_ky/index.php" class="<?php echo $menu == 'hoc_ky' ? 'active' : ''; ?>">
                <i class="bi bi-calendar3"></i> Học kỳ
            </a>
        <?php } ?>

        <?php if ($tk['vai_tro'] == 'admin' || $tk['vai_tro'] == 'giang_vien') { ?>
            <div class="sidebar-title">Quản lý điểm</div>
            <a href="<?php echo BASE_URL; ?>lop_hoc_phan/index.php" class="<?php echo $menu == 'lop_hoc_phan' ? 'active' : ''; ?>">
                <i class="bi bi-journal-text"></i> <?php echo $tk['vai_tro'] == 'admin' ? 'Lớp học phần' : 'Lớp tôi dạy'; ?>
            </a>
        <?php } ?>

        <?php if ($tk['vai_tro'] == 'admin') { ?>
            <a href="<?php echo BASE_URL; ?>thong_ke/index.php" class="<?php echo $menu == 'thong_ke' ? 'active' : ''; ?>">
                <i class="bi bi-bar-chart"></i> Thống kê
            </a>
            <div class="sidebar-title">Hệ thống</div>
            <a href="<?php echo BASE_URL; ?>tai_khoan/index.php" class="<?php echo $menu == 'tai_khoan' ? 'active' : ''; ?>">
                <i class="bi bi-shield-lock"></i> Tài khoản
            </a>
        <?php } ?>

        <?php if ($tk['vai_tro'] == 'sinh_vien') { ?>
            <div class="sidebar-title">Học tập</div>
            <a href="<?php echo BASE_URL; ?>bang_diem.php" class="<?php echo $menu == 'bang_diem' ? 'active' : ''; ?>">
                <i class="bi bi-card-checklist"></i> Bảng điểm của tôi
            </a>
        <?php } ?>

        <a href="<?php echo BASE_URL; ?>doi_mat_khau.php" class="<?php echo $menu == 'doi_mat_khau' ? 'active' : ''; ?>">
            <i class="bi bi-key"></i> Đổi mật khẩu
        </a>
    </nav>

    <!-- Nội dung chính -->
    <div class="main">
        <header class="topbar">
            <h5 class="mb-0"><?php echo e($tieu_de); ?></h5>
            <div class="dropdown">
                <a href="#" class="text-decoration-none text-dark dropdown-toggle" data-bs-toggle="dropdown">
                    <i class="bi bi-person-circle"></i>
                    <?php echo e($tk['ho_ten']); ?>
                    <span class="badge bg-secondary"><?php echo ten_vai_tro($tk['vai_tro']); ?></span>
                </a>
                <ul class="dropdown-menu dropdown-menu-end">
                    <li><a class="dropdown-item" href="<?php echo BASE_URL; ?>doi_mat_khau.php"><i class="bi bi-key"></i> Đổi mật khẩu</a></li>
                    <li><hr class="dropdown-divider"></li>
                    <li><a class="dropdown-item text-danger" href="<?php echo BASE_URL; ?>logout.php"><i class="bi bi-box-arrow-right"></i> Đăng xuất</a></li>
                </ul>
            </div>
        </header>

        <div class="content">
            <?php hien_thong_bao(); ?>
