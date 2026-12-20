<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Thêm sinh viên</title>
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
        <h1>Thêm sinh vien</h1>
        <div class="khoi"action="index.php?page_layout=themsinhvien"method="POST">
            <input type="id" name="id" id="" placeholder="id">
        </div>
        
       
        
       
        
        <div class="">
            <input type="text" name="ho_ten" id="" placeholder="Họ và tên">
        </div>
        
        <div class="">
            <input type="date" name="ngay_sinh" id="" placeholder="Ngày sinh">
        </div>
         
        <div class="">
             <input type="radio" name="gioi_tinh" id="" value="1"checked> Nam
             <input type="radio" name="gioi_tinh" id="" value="0"> Nữ
        </div>
        
        <button>Thêm</button>
    </form>
    
<?php
        if(isset($_POST['id']) && 
           
           isset($_POST['ho_ten']) &&
           isset($_POST['ngay_sinh']) &&
           
           isset($_POST['gioi_tinh']))
        {
            $id = $_POST['id'];
           
            $ho_ten = $_POST['ho_ten'];
            $ngay_sinh = $_POST['ngay_sinh'];
            
            $gioi_tinh = $_POST['gioi_tinh'];

            if (
                !empty($id) &&
                
                !empty($ho_ten) &&
                !empty($ngay_sinh) &&
                !empty($gioi_tinh)
            ) 
            {
                // người dùng nhập đủ thông tin
                include 'connect.php';
                $sql = "INSERT INTO `sinh_vien`
                (`ho_ten`, `ngay_sinh`, `gioi_tinh`)
                VALUES ( '$ho_ten', '$ngay_sinh', '$gioi_tinh')";

                $result = mysqli_query($conn, $sql);

                if($result){
                    header("location:index.php?page_layout=themsinhvien");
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