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
    </style>
</head>
<body>
    <h1>Thêm đạo diễn</h1>
    <form class="khoi" action="index.php?page_layout=themdaodien" method="POST">
        <div class="i-text">
            <input type="text" name="id" id="" placeholder="id">
        </div>
        <div class="i-text">
            <input type="text" name="ho_ten" id="" placeholder="Tên dạo dien">
        </div>
        <div class="i-text">
            <input type="date" name="ngay_sinh" id="" placeholder="Ngày sinh">
        </div>
        
        <button>Thêm</button>
    </form>

    <?php
        if(isset($_POST['id'])&& 
        isset($_POST['ho_ten'])&& 
        isset($_POST['ngay_sinh'])
           )
        {
            $id = $_POST['id'];
            $ho_ten = $_POST['ho_ten'];
            $ngay_sinh = $_POST['ngay_sinh'];
            
            if(!empty($id) &&
            !empty($ho_ten)&&
            !empty($ngay_sinh)
                ){
                //người dùng nhập đủ thông tin
                include 'connect.php';
                $sql="INSERT INTO `dao_dien`(`id`,`ho_ten`,`ngay_sinh`) VALUES ('$id','$ho_ten','$ngay_sinh') ";
              
                $result=mysqli_query($conn,$sql);
                if($result){
                    header("Location:index.php?page_layout=themdaodien");
                }else{
                    echo "thêm người dùng thất bại!";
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