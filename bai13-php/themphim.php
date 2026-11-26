
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        .khoi{
            border: 1px solid black;
            border-radius: 10px;
            width: 250px;
            margin: 20vh auto;
            background-color: antiquewhite;
        }
        .i-text input{
            padding: 5px 0;
            margin: 10px 0;
            width: 100%;
        }
        button{
            padding: 5px 0;
            width: 100%;
        }
        form{
            padding: 10px;
        }
        h1{
            margin: 5px 0;
        }
        select{
            padding:5px 0px;
            width:100%;
        }
    </style>
</head>
<body>

    <h1>Thêm Phim</h1>

    <form class="khoi" action="index.php?page_layout=themphim" method="POST">

        <div class="i-text">
            <input type="text" name="tenPhim" placeholder="Tên Phim">
        </div>

        <div class="i-text">
            <input type="text" name="quocGia" placeholder="Quốc Gia">
        </div>

        <?php
        $sqlTheLoai = "SELECT * FROM the_loai";
        $result = mysqli_query($conn,$sqlTheLoai);
        ?>

        <div class="i-text">
            <select name="theLoai">
                <?php
                while($row = mysqli_fetch_array($result))
                {
                ?>
                    <option value="<?php echo $row['id']; ?>">
                        <?php echo $row['ten_the_loai']; ?>
                    </option>
                <?php
                }
                ?>
            </select>
        </div>

        <?php
        $sqlDaoDien = "SELECT * FROM dao_dien";
        $result = mysqli_query($conn,$sqlDaoDien);
        ?>

        <div class="i-text">
            <select name="daoDien">
                <?php
                while($row = mysqli_fetch_array($result))
                {
                ?>
                    <option value="<?php echo $row['id']; ?>">
                        <?php echo $row['ho_ten']; ?>
                    </option>
                <?php
                }
                ?>
            </select>
        </div>

        <div class="i-text">
            <input type="number" name="nam" placeholder="Năm phát hành">
        </div>

        <div class="i-text">
            <input type="number" name="doTuoi" placeholder="Độ Tuổi">
        </div>

        <div class="i-text">
            <textarea name="moTa" placeholder="Mô Tả Phim"></textarea>
        </div>

        <div class="i-text">
            <input type="text" name="trailer" placeholder="Trailer">
        </div>

        <div class="i-text">
            <input type="text" name="poster" placeholder="Poster">
        </div>

        <button type="submit" name="them">Thêm</button>

    </form>

    <?php

    if(isset($_POST['them']))
    {
        $tenPhim = mysqli_real_escape_string($conn,$_POST['tenPhim']);
        $quocGia = mysqli_real_escape_string($conn,$_POST['quocGia']);
        $theLoai = intval($_POST['theLoai']);
        $daoDienId = intval($_POST['daoDien']);
        $nam = intval($_POST['nam']);
        $doTuoi = intval($_POST['doTuoi']);
        $moTa = mysqli_real_escape_string($conn,$_POST['moTa']);
        $trailer = mysqli_real_escape_string($conn,$_POST['trailer']);
        $poster = mysqli_real_escape_string($conn,$_POST['poster']);

        if(
            !empty($tenPhim) &&
            !empty($quocGia) &&
            !empty($theLoai) &&
            !empty($daoDienId) &&
            !empty($nam) &&
            !empty($doTuoi) &&
            !empty($moTa) &&
            !empty($poster)
        )
        {
            // Thêm phim vào bảng phim
            $sql = "INSERT INTO phim
            (ten_phim, quoc_gia, dao_dien_id, nam, do_tuoi, mo_ta, trailer, poster)
            VALUES
            ('$tenPhim','$quocGia','$daoDienId','$nam','$doTuoi','$moTa','$trailer','$poster')";

            $result = mysqli_query($conn,$sql);

            if($result)
            {
                // Lấy ID phim vừa thêm
                $phimId = mysqli_insert_id($conn);

                // Thêm thể loại vào bảng trung gian
                $sqlTheLoai = "INSERT INTO phim_the_loai
                (phim_id, the_loai_id)
                VALUES ('$phimId','$theLoai')";

                $resultTheLoai = mysqli_query($conn,$sqlTheLoai);

                if($resultTheLoai)
                {
                  echo "<script>
                 window.location.href = 'index.php?page_layout=phim';
                 </script>";
                    exit();
                }
                      else
                {
                  echo "Thêm thể loại thất bại: " . mysqli_error($conn);
                }
                }else
                {
                echo "Thêm phim thất bại: " . mysqli_error($conn);
                }
                }else
                {
                echo "<p style='color:red'>Vui lòng nhập đầy đủ thông tin!</p>";
                }
            }

    ?>

</body>
</html>
