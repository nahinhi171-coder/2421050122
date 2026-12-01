<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>cập nhật đạo diễn </title>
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
    include 'connect.php';
    $id = $_GET['id'];
    $sql ="select * from dao_dien where id= '$id'";
    $result = mysqli_query($conn,$sql);
    $dao_dien = mysqli_fetch_assoc($result);
    
    
    ?>
    <form action="index.php?page_layout=capnhatdaodien&id=<?php echo $id ?>" method="POST">
        <h1> Cập nhật Đạo diễn</h1>
        <div class="khoi">
           <input type="text" name="id"value="<?php echo $dao_dien['id']; ?>"placeholder="id">
        </div>
        
        <div class="">
            <input type="text" name="ho_ten"value="<?php echo $dao_dien['ho_ten' ]; ?>" placeholder="Họ và tên">
        </div>
        
        <div class="">
            <input type="date" name="ngay_sinh" value="<?php echo $dao_dien['ngay_sinh' ];?>" placeholder="Ngày sinh">
        </div>
 
        <button>cập nhật</button>
    </form>
    <?php
        if(isset($_POST['id']) && 
           isset($_POST['ho_ten']) &&
           isset($_POST['ngay_sinh'])) 
        {
            $id = $_POST['id'];
            $ho_ten = $_POST['ho_ten'];
            $ngay_sinh = $_POST['ngay_sinh'];
            if(!empty($id) && 
                !empty($ho_ten) &&
                !empty($ngay_sinh) 
            ){
                //người dùng nhập đủ thông tin
               $sql = "UPDATE `dao_dien` SET
                id = '$id',
                ho_ten = '$ho_ten',
               ngay_sinh = '$ngay_sinh'
                WHERE id = '$id'";

                $result = mysqli_query($conn,$sql);
                if($result){
                    header("location:index.php?page_layout=daodien");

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