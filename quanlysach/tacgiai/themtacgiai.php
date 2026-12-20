<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Thêm tác giả</title>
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
    <h1>Thêm tác giả</h1>
    <form class="khoi" action="index.php?page_layout=themtacgiai" method="POST">
        <div class="i-text">
            <input type="text" name="id" placeholder="id">
        </div>
        <div class="i-text">
            <input type="text" name="ho_ten" placeholder="Tên tác giả">
        </div>
        <div class="i-text">
            <input type="date" name="ngay_sinh" placeholder="Ngày sinh">
        </div>
        <div class="i-text">
            <select name="gioi_tinh">
                <option value="0">Nữ</option>
                <option value="1">Nam</option>
            </select>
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
            
            if(!empty($id) &&
            !empty($ho_ten) &&
            !empty($ngay_sinh) &&
            $gioi_tinh !== '')
            {
                include_once __DIR__ . '/../connect.php';
                $sql = "INSERT INTO `tac_giai`(`id`, `ho_ten`, `ngay_sinh`, `gioi_tinh`) 
                        VALUES ('$id', '$ho_ten', '$ngay_sinh', '$gioi_tinh')";
              
                $result = mysqli_query($conn, $sql);
                if($result){
                    echo "<script>window.location.href='index.php?page_layout=tacgiai';</script>";
                    exit;
                }else{
                    echo "Thêm tác giả thất bại!";
                }
            }
            else{
                echo "<p style='color: red'>Vui lòng nhập đầy đủ thông tin</p>";
            }
        }
    ?>
</body>
</html>