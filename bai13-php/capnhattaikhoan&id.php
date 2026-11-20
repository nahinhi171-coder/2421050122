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
    <?php
    $id = $_GET['id'];
    $sql ="select * from nguoidung where id= '$id'";
    $result = mysqli_query($conn,$sql);
    $nguoidung = mysqli_fetch_assoc($result);
    
    
    ?>
    <form action="" method="POST">
        <h1>Thêm tài khoản</h1>
        <div class="khoi"action="index.php?page_layout=themtaikhoan$id<?php echo $id?>"method="POST">
            <input type="text" name="Ten_dang_nhap" value="<?php echo $nguoidung['Ten_dang_nhap' ] ?> id="" placeholder="Tên đăng nhập">
        </div>
        
        <div class="">
            <input type="paswword" name="Mat_khau" value="<?php echo $nguoidung['Mat_khau' ] ?>id="" placeholder="Mật khẩu">
        </div>
        
        <div class="">
            <input type="email" name="email" value="<?php echo $nguoidung['email' ] ?>id="" placeholder="Email">
        </div>
        
        <div class="">
            <input type="text" name="Ho_ten"value="<?php echo $nguoidung['Ho_ten' ] ?> id="" placeholder="Họ và tên">
        </div>
        
        <div class="">
            <input type="date" name="NGAY_SINH" value="<?php echo $nguoidung['NGAY_SINH' ] ?>id="" placeholder="Ngày sinh">
        </div>
         <div class="">
            <input type="text" name="So_dien_thoai"value="<?php echo $nguoidung['So_dien_thoai' ] ?> id="" placeholder="số điện thoại">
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
           isset($_POST['Ngay_Sinh']) &&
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
            if(!empty($Ten_dang_nhap) && 
                !empty($Mat_khau) && 
                !empty($email) && 
                !empty($Ho_ten) &&
                !empty($NGAY_SINH) &&
                !empty($So_dien_thoai) 
            ){
                //người dùng nhập đủ thông tin
               $sql = "UPDATE nguoidung SET
                Ten_dang_nhap = '$Ten_dang_nhap',
       Mat_khau = '$Mat_Khau',
    email = '$email',
    Ho_ten = '$Ho_ten',
    NGAY_SINH = '$NGAY_SINH',
    So_dien_thoai = '$So_dien_thoai',
    Gioi_tinh = '$Gioi_tinh'
    WHERE id = '$id'";

                $result = mysqli_query($conn,$sql);
                if($result){
                    header("location:index.php?page_layout=taikhoan");

                }else{
                    echo"them nguoi dung that bai!";
                }
            }
            else{
                //người dùng nhập thiếu thông tin
                echo "<p style='color: red'>Vui lòng nhập đầy đủ thông tin</p>";
            }
        }
        
    ?>

</body>
</html>