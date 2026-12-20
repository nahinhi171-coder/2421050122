<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Thêm nganh</title>
    <style>
        .khoi{
            border: 1px solid black;
            border-radius: 10px;
            width: 250px;
            margin: 20vh auto;
            background-color: antiquewhite;
        }
        .i-text input, .i-text select{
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
    <h1>Thêm nganh</h1>
    <form class="khoi" action="index.php?page_layout=themnganh" method="POST">
        <div class="i-text">
            <input type="text" name="id" placeholder="id">
        </div>
        <div class="i-text">
            <input type="text" name="ten_nganh" placeholder="Tên nganh">
        </div>
        <div class="i-text">
            <input type="text" name="mo_ta" placeholder="Mo ta">
        </div>
        
        
        <button>Thêm</button>
    </form>

    <?php
        if(isset($_POST['id']) && 
        isset($_POST['ten_nganh']) && 
       
        isset($_POST['mo_ta']))
        {
            $id = $_POST['id'];
            $ten_nganh = $_POST['ten_nganh'];
            
            $mo_ta = $_POST['mo_ta'];
            
            if(!empty($id) &&
            !empty($ten_nganh) &&
            !empty($mo_ta)) 
           
            {
                include_once __DIR__ . '/../connect.php';
                $sql = "INSERT INTO `nganh`(`id`, `ten_nganh`, `mo_ta`) 
                        VALUES ('$id', '$ten_nganh', '$mo_ta')";
              
                $result = mysqli_query($conn, $sql);
                if($result){
                    echo "<script>window.location.href='index.php?page_layout=nganh';</script>";
                    exit;
                }else{
                    echo "Thêm nganh thất bại!";
                }
            }
            else{
                echo "<p style='color: red'>Vui lòng nhập đầy đủ thông tin</p>";
            }
        }
    ?>
</body>
</html>