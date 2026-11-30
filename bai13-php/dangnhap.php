<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đăng nhập</title>
    <style>
        .khoi{
        border: 1px solid black;
        border-radius: 10px;
        width:250px;
        margin:20vh auto;
        background-color:yellow;
        }
        input{
            padding: 5px 0;
            margin: 10px 0;
        }
        form{
            padding:10px;
        }
        h1{
            margin:5px 0;
        }
    </style>
</head>
<body>
    <div class="">
        <div class="khoi">
            <div style="width:80%; margin:auto; text-align: center" class="">
                <h1> Đăng nhập </h1>
            <form action ="dangnhap.php" method="POST">
                <div>
                <input type="text" name="Ten_dang_nhap" id="" placeholder="Tên đăng nhập">
                 </div>

                <div>
                <input type="password" name="Mat_khau" id=""  placeholder="Mật khẩu">
                </div>

                <div>
                <button type="submit">Đăng nhập</button>
                </div>
            </form>
            </div>
        </div>
        <?php
        // Sử dụng include để nối 2 file php
        include 'connect.php';
        session_start();
        if(isset($_POST['Ten_dang_nhap']) && isset($_POST['Mat_khau'])){
           $Ten_dang_nhap = $_POST['Ten_dang_nhap'];
           $Mat_khau = $_POST['Mat_khau'];
           $sql = "SELECT * from nguoi_dung where ten_dang_nhap = '$Ten_dang_nhap' and mat_khau = '$Mat_khau'";

           $result = mysqli_query($conn,$sql);
           if(mysqli_num_rows($result) > 0){
            
            $_SESSION['dangnhap'] = "thanhcong";
            header("Location: index.php");
           }else{
            echo "Tên đăng nhập hoặc mật khẩu không chính xác";
           }
         }
        ?>
</body>
</html>