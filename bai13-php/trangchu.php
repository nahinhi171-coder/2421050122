<?php
include 'connect.php';

$sql_lst = "SELECT * FROM phim ORDER BY id DESC LIMIT 1";
$result_lst = mysqli_query($conn, $sql_lst);
$result_lst = mysqli_fetch_assoc($result_lst);

$sql = "SELECT * FROM phim ORDER BY id asc";
$result = mysqli_query($conn, $sql);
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

        <!-- Đã sửa lại đúng class danh-sach-the-loai -->
        <div class="danh-sach-the-loai">
            <!-- Danh sách 1: Lấy động từ Database -->
            <div class="the-loai">
                <div class="ten-the-loai">
                    <h2>Có thể bạn chưa xem</h2>
                </div>
                <div class="danh-sach-phim">
                    <div class="phim">
                        <?php
                        $danhSachPhim = [];
                        while ($row = mysqli_fetch_assoc($result)) {
                            $danhSachPhim[] = $row;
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

            <!-- Danh sách 2 -->
            <div class="the-loai">
                <div class="ten-the-loai">
                    <h2>Phim hài hước</h2>
                </div>
                <div class="danh-sach-phim">
                    <div class="phim">
                        <img src="netflix/BỐ GIÀ.jpg" alt="Bố Già" class="phim-poster" onclick="chonPhim(30)">
                        <img src="netflix/CẬU ÚT CẬU CON CÚC.jpg" alt="Cậu Út Cậu Con Cúc" class="phim-poster" onclick="chonPhim(7)">
                        <img src="netflix/CHUYẾN XE BÁ ĐẠO.jpg" alt="Chuyến Xe Bá Đạo" class="phim-poster" onclick="chonPhim(8)">
                        <img src="netflix/HẺM CỤT.jpg" alt="Hẻm Cụt" class="phim-poster" onclick="chonPhim(9)">
                        <img src="netflix/Những kẻ lừa đảo siêu đẳng.jpg" alt="Những Kẻ Lừa Đảo Siêu Đẳng" class="phim-poster" onclick="chonPhim(10)">
                    </div>
                </div>
            </div>

            <!-- Danh sách 3 -->
            <div class="the-loai">
                <div class="ten-the-loai">
                    <h2>Hoạt hình</h2>
                </div>
                <div class="danh-sach-phim">
                    <div class="phim">
                        <img src="netflix/CÔNG CHÚA ORI.jpg" alt="Công Chúa Ori" class="phim-poster" onclick="chonPhim(33)">
                        <img src="netflix/Shin - Cậu Bé Bút Chì-hoathinh.jpg" alt="Shin - Cậu Bé Bút Chì" class="phim-poster" onclick="chonPhim(32)">
                        <img src="netflix/doremon.jpg" alt="Doremon" class="phim-poster" onclick="chonPhim(29)">
                        <img src="netflix/Những Chú Cừu Thông Minh.jpg" alt="Những Chú Cừu Thông Minh" class="phim-poster" onclick="chonPhim(14)">
                        <img src="netflix/Xin Chào Jadoo.jpg" alt="Xin Chào Jadoo" class="phim-poster" onclick="chonPhim(15)">
                    </div>
                </div>
            </div>

            <!-- Danh sách 4 -->
            <div class="the-loai">
                <div class="ten-the-loai">
                    <h2>Phim tình cảm</h2>
                </div>
                <div class="danh-sach-phim">
                    <div class="phim">
                        <img src="netflix/mai.jpg" alt="Mai" class="phim-poster" onclick="chonPhim(16)">
                        <img src="netflix/total dhamaal.jpg" alt="Total Dhamaal" class="phim-poster" onclick="chonPhim(34)">
                        <img src="netflix/xóm trọ 3d.jpg" alt="Xóm Trọ 3D" class="phim-poster" onclick="chonPhim(18)">
                        <img src="netflix/TRÁI TIM CỦA THIÊN THẦN.jpg" alt="Trái Tim Của Thiên Thần" class="phim-poster" onclick="chonPhim(19)">
                        <img src="netflix/Yêu Em.jpg" alt="Yêu Em" class="phim-poster" onclick="chonPhim(35)">
                    </div>
                </div>
            </div>

            <!-- Danh sách 5 -->
            <div class="the-loai">
                <div class="ten-the-loai">
                    <h2>Phim hành động</h2>
                </div>
                <div class="danh-sach-phim">
                    <div class="phim">
                        <img src="netflix/BA ĐƯỜNG LUÂN HỒI.jpg" alt="Ba Đường Luân Hồi" class="phim-poster" onclick="chonPhim(21)">
                        <img src="netflix/CHỊ ĐẠI RA TÙ.jpg" alt="Chị Đại Ra Tù" class="phim-poster" onclick="chonPhim(22)">
                        <img src="netflix/CHIẾN ĐỘI MỸ NHÂN NGƯ.jpg" alt="Chiến Đội Mỹ Nhân Ngư" class="phim-poster" onclick="chonPhim(23)">
                        <img src="netflix/Hồ Sơ Nam Bộ.jpg" alt="Hồ Sơ Nam Bộ" class="phim-poster" onclick="chonPhim(24)">
                        <img src="netflix/HOÀNG ĐẾ TRONG TÙ.jpg" alt="Hoàng Đế Trong Tù" class="phim-poster" onclick="chonPhim(25)">
                    </div>
                </div>
            </div>

            <!-- Danh sách 6 -->
            <div class="the-loai">
                <div class="ten-the-loai">
                    <h2>Phim kinh dị</h2>
                </div>
                <div class="danh-sach-phim">
                    <div class="phim">
                        <img src="netflix/SIÊU BÃO-kinhdi.jpg" alt="Siêu Bão" class="phim-poster" onclick="chonPhim(26)">
                        <img src="netflix/CÁ MẬP CẠN-kinhdi.jpg" alt="Cá Mập Cạn" class="phim-poster" onclick="chonPhim(27)">
                        <img src="netflix/NGÔI ĐỀN MA QUÁI.jpg" alt="Ngôi Đền Ma Quái" class="phim-poster" onclick="chonPhim(28)">
                        <img src="netflix/Đoạt Hồn-kinhdi.jpg" alt="Đoạt Hồn" class="phim-poster" onclick="chonPhim(29)">
                        <img src="netflix/TỬ ĐỊA AMAZON-kinhdi.jpg" alt="Tử Địa Amazon" class="phim-poster" onclick="chonPhim(30)">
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