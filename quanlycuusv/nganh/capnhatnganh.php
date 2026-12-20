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

$sql = "SELECT * FROM nganh WHERE id = '$id'";
$result = mysqli_query($conn, $sql);

$nganh = mysqli_fetch_assoc($result);
?>

<form action="index.php?page_layout=capnhatnganh&id=<?php echo $id; ?>" method="POST">

    <h1>Cập nhật nganh</h1>

    <div>
        <input type="text" name="id"
        value="<?php echo $nganh['id'] ?? ''; ?>"
        placeholder="ID" readonly>
    </div>

    <div>
        <input type="text" name="ten_nganh"
        value="<?php echo $nganh['ten_nganh'] ?? ''; ?>"
        placeholder=" tên nganh">
    </div>

    <div>
        <input type="text" name="mo_ta"
        value="<?php echo $nganh['mo_ta'] ?? ''; ?>">
    </div>

    <button type="submit">Cập nhật</button>

</form>

<?php
if (isset($_POST['id']) &&
    isset($_POST['ten_nganh']) &&
    isset($_POST['mo_ta']))
{
    $id = $_POST['id'];
    $ten_nganh = $_POST['ten_nganh'];
    $mo_ta = $_POST['mo_ta'];

    if (!empty($id) &&
        !empty($ten_nganh) &&
        !empty($mo_ta))
    {
        $sql = "UPDATE nganh SET
                ten_nganh = '$ten_nganh',
                mo_ta = '$mo_ta'
                WHERE id = '$id'";

        $result = mysqli_query($conn, $sql);

        if ($result) {
            echo "<script>window.location.href='index.php?page_layout=nganh';</script>";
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