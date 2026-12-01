<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Thêm tài khoản</title>
    <style>
        form{
        border: 1px solid black;
        border-radius: 10px;
        width:500px;
        margin:30vh auto;
        background-color:yellow;
        padding: 10px;
        text-align: center;
        }
        input{
           padding: 7.5px 10px;
           margin: 10px 0;
            align-items: center;
            text-align: center;
        }
        button{
              display: block;
          margin: 0 auto;
        }
        h1{
          display: flex;
          justify-content: center;
        }
    </style>
</head>
<body>
    
    <form action="" method="POST">
        <h1>Thêm tài khoản</h1>
        <div class="khoi"action="index.php?page_layout=themtaikhoan"method="POST">
            <input type="text" name="Ten_dang_nhap" id="" placeholder="Tên đăng nhập">
        </div>
        
        <div class="">
            <input type="password" name="Mat_khau" id="" placeholder="Mật khẩu">
        </div>
        
        <div class="">
            <input type="email" name="email" id="" placeholder="Email">
        </div>
        
        <div class="">
            <input type="text" name="Ho_ten" id="" placeholder="Họ và tên">
        </div>
        
        <div class="">
            <input type="date" name="NGAY_SINH" id="" placeholder="Ngày sinh">
        </div>
         <div class="">
            <input type="text" name="So_dien_thoai" id="" placeholder="số điện thoại">
        </div>
        <div class="">
             <input type="radio" name="Gioi_tinh" id="" value="1"checked> Nam
             <input type="radio" name="Gioi_tinh" id="" value="0"> Nữ
        </div>
        
        <button>Thêm</button>
    </form>
    
<?php
        if(isset($_POST['Ten_dang_nhap']) && 
           isset($_POST['Mat_khau']) && 
           isset($_POST['email']) && 
           isset($_POST['Ho_ten']) &&
           isset($_POST['NGAY_SINH']) &&
           isset($_POST['So_dien_thoai']) &&
           isset($_POST['Gioi_tinh']))
        {
            $Ten_dang_nhap = $_POST['Ten_dang_nhap'];
            $Mat_khau = $_POST['Mat_khau'];
            $email = $_POST['email'];
            $Ho_ten = $_POST['Ho_ten'];
            $NGAY_SINH = $_POST['NGAY_SINH'];
            $So_dien_thoai = $_POST['So_dien_thoai'];
            $Gioi_tinh = $_POST['Gioi_tinh'];

            if (
                !empty($Ten_dang_nhap) &&
                !empty($Mat_khau) &&
                !empty($email) &&
                !empty($Ho_ten) &&
                !empty($NGAY_SINH) &&
                !empty($So_dien_thoai)
            ) 
            {
                // người dùng nhập đủ thông tin
                include 'connect.php';
                $sql = "INSERT INTO `nguoidung`
                (`Ten_dang_nhap`, `Mat_khau`, `email`, `Ho_ten`, `NGAY_SINH`, `So_dien_thoai`, `Gioi_tinh`)
                VALUES ('$Ten_dang_nhap', '$Mat_khau', '$email', '$Ho_ten', '$NGAY_SINH', '$So_dien_thoai', '$Gioi_tinh')";

                $result = mysqli_query($conn, $sql);

                if($result){
                    header("location:index.php?page_layout=themtaikhoan");
                } else {
                    echo "them nguoi dung that bai!";
                }
            }
            else {
                // người dùng nhập thiếu thông tin
                echo "<p style='color: red'>Vui lòng nhập đầy đủ thông tin</p>";
            }
        }
?>


</body>
</html>