<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cập nhật tác giả</title>
    <style>
        form {
            border: 1px solid black;
            border-radius: 10px;
            width: 500px;
            margin: 30vh auto;
            background-color: yellow;
            padding: 10px;
            text-align: center;
        }

        input {
            padding: 7.5px 10px;
            margin: 10px 0;
            text-align: center;
        }

        button {
            display: block;
            margin: 0 auto;
        }

        h1 {
            display: flex;
            justify-content: center;
        }
    </style>
</head>
<body>

<?php
include_once __DIR__ . '/../connect.php';

$id = isset($_GET['id']) ? $_GET['id'] : '';

$sql = "SELECT * FROM tac_giai WHERE id = '$id'";
$result = mysqli_query($conn, $sql);

$tac_giai = mysqli_fetch_assoc($result);
?>

<form action="index.php?page_layout=capnhattacgiai&id=<?php echo $id; ?>" method="POST">

    <h1>Cập nhật tác giả</h1>

    <div>
        <input type="text" name="id"
        value="<?php echo $tac_giai['id'] ?? ''; ?>"
        placeholder="ID" readonly>
    </div>

    <div>
        <input type="text" name="ho_ten"
        value="<?php echo $tac_giai['ho_ten'] ?? ''; ?>"
        placeholder="Họ và tên">
    </div>

    <div>
        <input type="date" name="ngay_sinh"
        value="<?php echo $tac_giai['ngay_sinh'] ?? ''; ?>">
    </div>

    <button type="submit">Cập nhật</button>

</form>

<?php
if (isset($_POST['id']) &&
    isset($_POST['ho_ten']) &&
    isset($_POST['ngay_sinh']))
{
    $id = $_POST['id'];
    $ho_ten = $_POST['ho_ten'];
    $ngay_sinh = $_POST['ngay_sinh'];

    if (!empty($id) &&
        !empty($ho_ten) &&
        !empty($ngay_sinh))
    {
        $sql = "UPDATE tac_giai SET
                ho_ten = '$ho_ten',
                ngay_sinh = '$ngay_sinh'
                WHERE id = '$id'";

        $result = mysqli_query($conn, $sql);

        if ($result) {
            echo "<script>window.location.href='index.php?page_layout=tacgiai';</script>";
            exit;
        } else {
            echo "Cập nhật tác giả thất bại!";
        }
    }
    else {
        echo "<p style='color:red;text-align:center'>
        Vui lòng nhập đầy đủ thông tin</p>";
    }
}
?>

</body>
</html>