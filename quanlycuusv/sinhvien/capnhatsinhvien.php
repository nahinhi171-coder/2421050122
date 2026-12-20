<?php
include __DIR__ . '/../connect.php';

$id = isset($_GET['id']) ? mysqli_real_escape_string($conn, $_GET['id']) : '';

// Đổi 'nguoidung' thành đúng tên bảng trong database quanlycuusv nếu bảng của bạn tên khác
$sql = "SELECT * FROM nguoidung WHERE id = '$id'";
$result = mysqli_query($conn, $sql);
$sinhvien = mysqli_fetch_assoc($result);

if (!$sinhvien) {
    echo "<p style='color: red; text-align:center;'>Không tìm thấy dữ liệu với ID: " . htmlspecialchars($id) . "</p>";
    exit;
}

if (
    isset($_POST['ho_ten']) &&
    isset($_POST['ngay_sinh']) &&
    isset($_POST['gioi_tinh'])
) {
    $ho_ten = trim($_POST['ho_ten']);
    $ngay_sinh = trim($_POST['ngay_sinh']);
    $gioi_tinh = $_POST['gioi_tinh'];

    if (!empty($ho_ten) && !empty($ngay_sinh) && ($gioi_tinh === '0' || $gioi_tinh === '1')) {
        // Đổi 'nguoidung' thành đúng tên bảng trong database quanlycuusv nếu bảng của bạn tên khác
        $sql_update = "UPDATE nguoidung SET
            ho_ten = '$ho_ten',
            ngay_sinh = '$ngay_sinh',
            gioi_tinh = '$gioi_tinh'
            WHERE id = '$id'";

        if (mysqli_query($conn, $sql_update)) {
            echo "<script>
                alert('Cập nhật thành công!');
                window.location.href='index.php?page_layout=sinhvien';
            </script>";
            exit;
        } else {
            echo "<p style='color: red; text-align:center;'>Cập nhật thất bại: " . mysqli_error($conn) . "</p>";
        }
    } else {
        echo "<p style='color: red; text-align:center;'>Vui lòng nhập đầy đủ thông tin</p>";
    }
}
?>

<style>
    .form-capnhat {
        border: 1px solid black;
        border-radius: 10px;
        width: 500px;
        margin: 5vh auto;
        background-color: yellow;
        padding: 20px;
        text-align: center;
    }
    .form-capnhat input[type="text"],
    .form-capnhat input[type="date"] {
        padding: 7.5px 10px;
        margin: 10px 0;
        text-align: center;
        width: 80%;
    }
    .form-capnhat button {
        display: block;
        margin: 15px auto 0;
        padding: 8px 20px;
        cursor: pointer;
    }
</style>

<form class="form-capnhat" action="index.php?page_layout=capnhatsinhvien&id=<?php echo htmlspecialchars($id); ?>" method="POST">
    <h1>Cập nhật sinh viên</h1>

    <div>
        <input type="text" name="id"
            value="<?php echo htmlspecialchars($sinhvien['id']); ?>"
            readonly>
    </div>

    <div>
        <input type="text" name="ho_ten"
            value="<?php echo htmlspecialchars($sinhvien['ho_ten']); ?>"
            placeholder="Họ và tên">
    </div>

    <div>
        <input type="date" name="ngay_sinh"
            value="<?php echo htmlspecialchars($sinhvien['ngay_sinh']); ?>">
    </div>

    <div style="margin: 10px 0;">
        <label>
            <input type="radio" name="gioi_tinh" value="1"
                <?php if ($sinhvien['gioi_tinh'] == 1) echo 'checked'; ?>> Nam
        </label>
        <label style="margin-left: 15px;">
            <input type="radio" name="gioi_tinh" value="0"
                <?php if ($sinhvien['gioi_tinh'] == 0) echo 'checked'; ?>> Nữ
        </label>
    </div>

    <button type="submit">Cập nhật</button>
</form>