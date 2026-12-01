<?php
include 'connect.php';

$sql_lst = "SELECT * FROM phim ORDER BY id DESC LIMIT 1";
$result_lst = mysqli_query($conn, $sql_lst);
$result_lst = mysqli_fetch_assoc($result_lst);


$sql_all = "SELECT * FROM phim ORDER BY id ASC";
$result_all = mysqli_query($conn, $sql_all);
$danhSachPhim = [];
while ($row_all = mysqli_fetch_assoc($result_all)) {
    $danhSachPhim[] = $row_all;
}

// Lấy ngẫu nhiên 5 phim cho mục "Có thể bạn chưa xem"
$sql = "SELECT * FROM phim ORDER BY RAND() LIMIT 5";
$result = mysqli_query($conn, $sql);

// Lấy danh sách Phim hài hước
$sql_hai = "SELECT p.* FROM phim p 
            INNER JOIN phim_the_loai ptl ON p.id = ptl.phim_id 
            INNER JOIN the_loai tl ON ptl.the_loai_id = tl.id 
            WHERE tl.ten_the_loai LIKE '%hài%' 
            ORDER BY p.id ASC";
$result_hai = mysqli_query($conn, $sql_hai);

// Lấy danh sách Phim hoạt hình
$sql_hoat_hinh = "SELECT p.* FROM phim p 
                  INNER JOIN phim_the_loai ptl ON p.id = ptl.phim_id 
                  INNER JOIN the_loai tl ON ptl.the_loai_id = tl.id 
                  WHERE tl.ten_the_loai LIKE '%hoạt hình%' 
                  ORDER BY p.id ASC";
$result_hoat_hinh = mysqli_query($conn, $sql_hoat_hinh);

// Lấy danh sách Phim tình cảm
$sql_tinh_cam = "SELECT p.* FROM phim p 
                 INNER JOIN phim_the_loai ptl ON p.id = ptl.phim_id 
                 INNER JOIN the_loai tl ON ptl.the_loai_id = tl.id 
                 WHERE tl.ten_the_loai LIKE '%tình cảm%' 
                 ORDER BY p.id ASC";
$result_tinh_cam = mysqli_query($conn, $sql_tinh_cam);

// Lấy danh sách Phim hành động
$sql_hanh_dong = "SELECT p.* FROM phim p 
                  INNER JOIN phim_the_loai ptl ON p.id = ptl.phim_id 
                  INNER JOIN the_loai tl ON ptl.the_loai_id = tl.id 
                  WHERE tl.ten_the_loai LIKE '%hành động%' 
                  ORDER BY p.id ASC";
$result_hanh_dong = mysqli_query($conn, $sql_hanh_dong);

// Lấy danh sách Phim kinh dị
$sql_kinh_di = "SELECT p.* FROM phim p 
                INNER JOIN phim_the_loai ptl ON p.id = ptl.phim_id 
                INNER JOIN the_loai tl ON ptl.the_loai_id = tl.id 
                WHERE tl.ten_the_loai LIKE '%kinh dị%' 
                ORDER BY p.id ASC";
$result_kinh_di = mysqli_query($conn, $sql_kinh_di);
?>
<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Netflix</title>
    <link rel="stylesheet" href="style.css" type="text/css">
</head>

<body>
    <header>
        <!-- Danh mục / chứa khu vực điều hướng -->
        <nav class="danh-muc">
            <ul class="danh-sach-muc">
                <li><img class="logo" src="../anh/netfix.svg" alt="Netflix Logo"></li>
                <li class="muc dang-chon"><a class="lien-ket-muc" href="#">Trang chủ</a></li>
                <li class="muc"><a class="lien-ket-muc" href="#">Nhân vật</a></li>
                <li class="muc"><a class="lien-ket-muc" href="#">Series</a></li>
                <li class="muc"><a class="lien-ket-muc" href="#">Phim</a></li>
                <li class="muc"><a class="lien-ket-muc" href="#">Mới Phổ biến</a></li>
                <li class="muc"><a class="lien-ket-muc" href="#">Netflix của tôi</a></li>
                <li class="muc"><a class="lien-ket-muc" href="#">Duyệt tìm theo ngôn ngữ</a></li>
            </ul>
        </nav>
        <div class="chuc-nang">
            <div class="tim-kiem"></div>
            <div class="thong-tin">
                <img class="avata" src="../anh/tre em.jpg" alt="Avatar">
            </div>
        </div>
    </header>

    <main>
        <!-- Banner ảnh mặc định -->
        <div id="bannerPhim" onclick="chonPhim(<?php echo $result_lst ? $result_lst['id'] : 0; ?>)" class="banner">
            <img id="bannerAnh" class="banner-anh film__image" src="<?php echo $result_lst ? htmlspecialchars($result_lst['poster']) : ''; ?>" alt="Banner">
            <p id="tenPhimBanner" class="film"><?php echo $result_lst ? htmlspecialchars($result_lst['ten_phim']) : ''; ?></p>
        </div>

        <!-- Khung phát trailer YouTube (ẩn mặc định) -->
        <div id="khungTrailer" style="display: none;" class="banner">
            <iframe id="videoTrailer" class="banner-anh" style="width: 100%; height: 500px;"
                src=""
                title="YouTube video player" frameborder="0"
                allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>
            <h1 id="tenPhimTrailer" class="ten">Yêu em</h1>
        </div>

        <div class="danh-sach-the-loai">
            <!-- Danh sách 1: Lấy động từ Database -->
            <!-- Danh sách 1: Lấy 5 phim từ Database -->
            <div class="the-loai">
                <div class="ten-the-loai">
                    <h2>Có thể bạn chưa xem</h2>
                </div>
                <div class="danh-sach-phim">
                    <div class="phim">
                        <?php
                        while ($row = mysqli_fetch_assoc($result)) {
                        ?>
                            <img class="phim-poster"
                                src="<?php echo htmlspecialchars($row['poster']); ?>"
                                alt="<?php echo htmlspecialchars($row['ten_phim']); ?>"
                                onclick="chonPhim(<?php echo $row['id']; ?>)">
                        <?php
                        }
                        ?>
                    </div>
                </div>
            </div>
            </div>

            <!-- Danh sách 2: Phim hài hước (Lấy động từ Database) -->
            <div class="the-loai">
                <div class="ten-the-loai">
                    <h2>Phim hài hước</h2>
                </div>
                <div class="danh-sach-phim">
                    <div class="phim">
                        <?php
                        while ($row_hai = mysqli_fetch_assoc($result_hai)) {
                        ?>
                            <img class="phim-poster"
                                src="<?php echo htmlspecialchars($row_hai['poster']); ?>"
                                alt="<?php echo htmlspecialchars($row_hai['ten_phim']); ?>"
                                onclick="chonPhim(<?php echo $row_hai['id']; ?>)">
                        <?php
                        }
                        ?>
                    </div>
                </div>
            </div>

            <!-- Danh sách 3: Hoạt hình (Lấy động từ Database) -->
            <div class="the-loai">
                <div class="ten-the-loai">
                    <h2>Hoạt hình</h2>
                </div>
                <div class="danh-sach-phim">
                    <div class="phim">
                        <?php
                        while ($row_hh = mysqli_fetch_assoc($result_hoat_hinh)) {
                        ?>
                            <img class="phim-poster"
                                src="<?php echo htmlspecialchars($row_hh['poster']); ?>"
                                alt="<?php echo htmlspecialchars($row_hh['ten_phim']); ?>"
                                onclick="chonPhim(<?php echo $row_hh['id']; ?>)">
                        <?php
                        }
                        ?>
                    </div>
                </div>
            </div>

            <!-- Danh sách 4: Phim tình cảm -->
            <div class="the-loai">
                <div class="ten-the-loai">
                    <h2>Phim tình cảm</h2>
                </div>
                <div class="danh-sach-phim">
                    <div class="phim">
                        <?php
                        while ($row_tc = mysqli_fetch_assoc($result_tinh_cam)) {
                        ?>
                            <img class="phim-poster"
                                src="<?php echo htmlspecialchars($row_tc['poster']); ?>"
                                alt="<?php echo htmlspecialchars($row_tc['ten_phim']); ?>"
                                onclick="chonPhim(<?php echo $row_tc['id']; ?>)">
                        <?php
                        }
                        ?>
                    </div>
                </div>
            </div>

            <!-- Danh sách 5: Phim hành động -->
            <div class="the-loai">
                <div class="ten-the-loai">
                    <h2>Phim hành động</h2>
                </div>
                <div class="danh-sach-phim">
                    <div class="phim">
                        <?php
                        while ($row_hd = mysqli_fetch_assoc($result_hanh_dong)) {
                        ?>
                            <img class="phim-poster"
                                src="<?php echo htmlspecialchars($row_hd['poster']); ?>"
                                alt="<?php echo htmlspecialchars($row_hd['ten_phim']); ?>"
                                onclick="chonPhim(<?php echo $row_hd['id']; ?>)">
                        <?php
                        }
                        ?>
                    </div>
                </div>
            </div>

            <!-- Danh sách 6: Phim kinh dị -->
            <div class="the-loai">
                <div class="ten-the-loai">
                    <h2>Phim kinh dị</h2>
                </div>
                <div class="danh-sach-phim">
                    <div class="phim">
                        <?php
                        while ($row_kd = mysqli_fetch_assoc($result_kinh_di)) {
                        ?>
                            <img class="phim-poster"
                                src="<?php echo htmlspecialchars($row_kd['poster']); ?>"
                                alt="<?php echo htmlspecialchars($row_kd['ten_phim']); ?>"
                                onclick="chonPhim(<?php echo $row_kd['id']; ?>)">
                        <?php
                        }
                        ?>
                    </div>
                </div>
            </div>
            <!-- Danh sách 7 -->
            <div class="">
                <div class="">
                    <h2>Nhân vật</h2>
                </div>
                <div class="danh-sach-nhan-vat">
                    <img src="../anh/nv1.jpg" alt="Nhân vật 1" class="nhan-vat">
                    <img src="../anh/nv2.jpg" alt="Nhân vật 2" class="nhan-vat">
                    <img src="../anh/nv3.jpg" alt="Nhân vật 3" class="nhan-vat">
                    <img src="../anh/nv4.jpg" alt="Nhân vật 4" class="nhan-vat">
                    <img src="../anh/nv5.jpg" alt="Nhân vật 5" class="nhan-vat">
                    <img src="../anh/nv6.jpg" alt="Nhân vật 6" class="nhan-vat">
                    <img src="../anh/nobita.png" alt="Nobita" class="nhan-vat">
                </div>
            </div>
        </div>

        <!-- Chân trang -->
        <footer class="thong-tin">
            <div class="cot">
                <p>Mô tả âm thanh</p>
                <p>Việc làm</p>
                <p>Tùy chọn cookie</p>
                <p>1997-2026 Netflix, Inc.</p>
            </div>
            <div class="cot">
                <p>Thẻ quà tặng</p>
                <p>Điều khoản sử dụng</p>
                <p>Thông tin doanh nghiệp</p>
            </div>
            <div class="cot">
                <p>Trung tâm đa phương tiện</p>
                <p>Quyền riêng tư</p>
                <p>Liên hệ với chúng tôi</p>
            </div>
            <div class="cot">
                <p>Quan hệ với nhà đầu tư</p>
                <p>Thông báo pháp lý</p>
            </div>
        </footer>
    </main>

    <script>
        var danhSachPhim = <?php echo json_encode($danhSachPhim, JSON_UNESCAPED_UNICODE) ?: '[]'; ?>;

        function chonPhim(filmId) {
            var selectedFilm = null;
            for (var i = 0; i < danhSachPhim.length; i++) {
                if (danhSachPhim[i].id == filmId) {
                    selectedFilm = danhSachPhim[i];
                    break;
                }
            }

            if (!selectedFilm) {
                return alert('Không tìm thấy phim');
            }

            if (!selectedFilm.trailer) {
                return alert('Phim chưa có trailer');
            }

            var videoTrailer = document.getElementById('videoTrailer');
            if (videoTrailer) {
                videoTrailer.src = selectedFilm.trailer;
            } else {
                return console.log('Hiện không có iframe hiển thị video');
            }

            var imgBanner = document.getElementById('bannerPhim');
            var khungTrailer = document.getElementById('khungTrailer');

            if (imgBanner) {
                imgBanner.style.display = 'none';
            }
            if (khungTrailer) {
                khungTrailer.style.display = 'block';
            }

            document.getElementById('tenPhimTrailer').innerHTML = selectedFilm.ten_phim;
        }
    </script>
</body>

</html>