<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Netflix</title>
    <link rel="stylesheet" href="style.css" type="text/css">
</head>
<body>
    <header>
    <!-- danh mục /chứa khu vực điều hướng -->
     <nav class="danh-muc">
        <ul class="danh-sach-muc">
            <img class="logo" src="../anh/netfix.svg" alt="">
            <li class="muc dang-chon"><a class="lien-ket-muc" > Trang chủ</a></li>
            <li class="muc"><a class="lien-ket-muc"href="#">Nhân vật</a></li>
            <li class="muc"><a class="lien-ket-muc"href="#">Series</a></li>
            <li class="muc"><a class="lien-ket-muc"href="#">Phim</a></li>
            <li class="muc"><a class="lien-ket-muc"href="#">Mới & Phổ biến</a></li>
            <li class="muc"><a class="lien-ket-muc"href="#">Netflix của tôi</a></li>
            <li class="muc"><a class="lien-ket-muc"href="#"> Duyệt tìm theo ngôn ngữ</a></li>
        </ul>
     </nav>
     <div class="chuc-nang">
        <div class="tim-kiem"></div>
        <div class="thong-tin">
            <img class="avata" src="../anh/tre em.jpg" alt="">
        </div>
         
     </div>
    </header>
    <main>
        
        <div id="bannerPhim" onclick="xemTrailer()" class="banner">
           <img  id="bannerAnh" class="banner-anh" src="../anh/banner.jpg" alt="">
        </div>
        
        <div  id="khungTrailer"style="display:none;"class="banner">
            <iframe  id="videoTrailer" class="banner-anh" src="https://www.youtube.com/embed/I9qUzR3bHxA?si=lWeUDmp58rkm5Q4j" 
            title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
             referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>
             <h1 class="ten">cảnh sát trưởng labrador</h1>
        </div>
        <div class="danh-sach-the-loai">
            <div class="the-loai">
                <div class="ten-the-loai">
                   <h2> Có thể bạn chưa xem</h2>
                </div>
                <!-- danh sach 1 -->
          <div class="danh-sach-phim">
           <div class="phim">
                <img src="../anh/anh1.jpg" class="phim-poster"onclick="chonPhim(1)"></img>
                <img src="../anh/anh2.jpg" class="phim-poster"onclick="chonPhim(2)"></img>
                <img src="../anh/anh3.jpg" class="phim-poster"onclick="chonPhim(3)"></img>
                <img src="../anh/anh4.jpg" class="phim-poster"onclick="chonPhim(4)"></img>
                <img src="../anh/banner.jpg" class="phim-poster"onclick="chonPhim(5)"></img>
                
            </div>
          </div>
           
             <div class="the-loai">
                <div class="ten-the-loai">
                   <h2>Phim hài hước</h2>
                   <!-- danh sach 2 -->
          <div class="danh-sach-phim">
            <div class="phim">
                <img src="netflix/BỐ GIÀ.jpg" class="phim-poster"onclick="chonPhim(6)"></img>
                <img src="netflix/CẬU ÚT CẬU CON CÚC.jpg" class="phim-poster"onclick="chonPhim(7)"></img>
                <img src="netflix/CHUYẾN XE BÁ ĐẠO.jpg" class="phim-poster"onclick="chonPhim(8)"></img>
                <img src="netflix/HẺM CỤT.jpg" class="phim-poster"onclick="chonPhim(9)"></img>
                <img src="netflix/Những kẻ lừa đảo siêu đẳng.jpg" class="phim-poster"onclick="chonPhim(10)"></img>
                
            </div>
          </div>
           
            
            <div class="the-loai">
                <div class="ten-the-loai">
                   <h2> Hoạt hình</h2>
                   <!-- danh sach 3-->
          <div class="danh-sach-phim">
           <div class="phim">
                <img src="netflix/CÔNG CHÚA ORI.jpg" class="phim-poster"onclick="chonPhim(11)"></img>
                <img src="netflix/Shin - Cậu Bé Bút Chì-hoathinh.jpg" class="phim-poster"onclick="chonPhim(12)"></img>
                <img src="netflix/doremon.jpg" class="phim-poster"onclick="chonPhim(13)"></img>
                <img src="netflix/Những Chú Cừu Thông Minh.jpg" class="phim-poster"onclick="chonPhim(14)"></img>
                <img src="netflix/Xin Chào Jadoo.jpg" class="phim-poster"onclick="chonPhim(15)"></img>
                
            </div>
          </div>
           
            <div class="the-loai">
                <div class="ten-the-loai">
                   <h2>Phim tình cảm</h2>
                   <!-- danh sach 4 -->
         <div class="danh-sach-phim">
             <div class="phim">
                <img src="netflix/mai.jpg" class="phim-poster"onclick="chonPhim(16)"></img>
                <img src="netflix/total dhamaal.jpg" class="phim-poster"onclick="chonPhim(17)"></img>
                <img src="netflix/xóm trọ 3d.jpg" class="phim-poster"onclick="chonPhim(18)"></img>
                <img src="netflix/TRÁI TIM CỦA THIÊN THẦN.jpg" class="phim-poster"onclick="chonPhim(19)"></img>
                <img src="netflix/Yêu Em.jpg" class="phim-poster"onclick="chonPhim(20)"></img>
                
            </div>
          </div>
          <div class="the-loai">
                <div class="ten-the-loai">
                   <h2>Phim hành động</h2>
                   <!-- danh sach 5 -->
         <div class="danh-sach-phim">
           <div class="danh-sach-phim">
             <div class="phim">
                <img src="netflix/BA ĐƯỜNG LUÂN HỒI.jpg" class="phim-poster"onclick="chonPhim(21)"></img>
                <img src="netflix/CHỊ ĐẠI RA TÙ.jpg" class="phim-poster"onclick="chonPhim(22)"></img>
                <img src="netflix/CHIẾN ĐỘI MỸ NHÂN NGƯ.jpg" class="phim-poster"onclick="chonPhim(23)"></img>
                <img src="netflix/Hồ Sơ Nam Bộ.jpg" class="phim-poster"onclick="chonPhim(24)"></img>
                <img src="netflix/HOÀNG ĐẾ TRONG TÙ.jpg" class="phim-poster"onclick="chonPhim(25)"></img>
                
            </div>
          </div>
            <div class="the-loai">
                <div class="ten-the-loai">
                   <h2>Phim kinh dị</h2>
                   <!-- danh sach 6 -->
         <div class="danh-sach-phim">
           <div class="danh-sach-phim">
             <div class="phim">
                <img src="netflix/SIÊU BÃO-kinhdi.jpg" class="phim-poster"onclick="chonPhim(26)"></img>
                <img src="netflix/CÁ MẬP CẠN-kinhdi.jpg" class="phim-poster"onclick="chonPhim(27)"></img>
                <img src="netflix/NGÔI ĐỀN MA QUÁI.jpg" class="phim-poster"onclick="chonPhim(28)"></img>
                <img src="netflix/Đoạt Hồn-kinhdi.jpg" class="phim-poster"onclick="chonPhim(29)"></img>
                <img src="netflix/TỬ ĐỊA AMAZON-kinhdi.jpg" class="phim-poster"onclick="chonPhim(30)"></img>
                
            </div>
          </div>
           <div class="the-loai">
           <div class="ten-the-loai">
                   <h2>Nhân vật</h2>
                   <!-- danh sach 7 -->
          <div class="danh-sach-nhan-vat">
                <img src="../anh/nv1.jpg" class="nhan-vat"></img>
                <img src="../anh/nv2.jpg" class="nhan-vat"></img>
                <img src="../anh/nv3.jpg" class="nhan-vat"></img>
                <img src="../anh/nv4.jpg" class="nhan-vat"></img>
                <img src="../anh/nv5.jpg" class="nhan-vat"></img>
                <img src="../anh/nv6.jpg" class="nhan-vat"></img>
                <img src="../anh/nobita.png" class="nhan-vat"></img>
            </div>
          </div>
        </div>
        <div class="thong-tin">
            <div class="cot">
                <p> Mô tả âm thanh</p>
                <p> Việc làm</p>
                <p> Tùy chọn cookie</p>
                <p> 1997-2026 Netfilx, Inc.</p>
            </div>
            <div class="cot">
                <p>Thẻ quà tặng</p>
                <p>Điều khoản sử dụng</p>
                <p> Thông tin doanh nghiệp</p>
            </div>
            <div class="cot">
                <p>Trung tâm đa phương tiện</p>
                <p> Quyền riêng tư</p>
                <p>Liên hệ với chúng tối</p>
            </div>
            <div class="cot">
                <p>Quan hệ với nhà đầu tư</p>
                <p> Thông báo pháp lý</p>
            </div>
        </div>
    </main>
    <script src="script.js"></script>
</body>
</html>