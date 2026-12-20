<?php
include '../connect.php';
?>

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
        <?php
        $sqltheloai = "SELECT * FROM the_loai";
        $danhsachtheloai = mysqli_query($conn, $sqltheloai);
        while ($theloai = mysqli_fetch_array($danhsachtheloai)) {
            $idtheloai = $theloai['id'];
            $sqlphim = "SELECT p.*, p.id AS phim_id FROM phim p
                        LEFT JOIN dao_dien dd ON p.dao_dien_id = dd.id
                        LEFT JOIN phim_the_loai ptl ON p.id = ptl.phim_id
                        LEFT JOIN the_loai tl ON tl.id = ptl.the_loai_id
                        WHERE tl.id = '$idtheloai' LIMIT 5";
            $danhsachphim = mysqli_query($conn, $sqlphim);
          while ($phim = mysqli_fetch_array($danhsachphim)) { 
        ?>
            <div class="the-loai">
                <div class="ten-the-loai">
                    <h2><?php echo($theloai['ten_the_loai']); ?></h2>
                </div>
                <div class="danh-sach-phim">
                    
                        <div class="phim">
                            <?php
                              if ($phim['poster']){
                                $url="../bai13-php/".$phim['poster'];

                              }else {
                                $url="../anh/images.png";
                              }
                            ?>
                            <img src="../<?php echo ($phim['poster']); ?>" 
                                 class="phim-poster" 
                                 onclick="chonPhim(<?php echo $phim['phim_id']; ?>)" 
                                 alt="<?php echo ($phim['ten_phim'] ?? ''); ?>">
                            
                        </div>
                    <?php } ?>
                </div>
            </div>
        <?php } ?>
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