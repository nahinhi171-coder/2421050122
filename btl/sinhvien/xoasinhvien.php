<?php
$id = (int)$_GET['id'];

if (!isset($_GET['xacnhan'])) {
    echo "<script>
        if (confirm('Xóa sinh viên này sẽ xóa luôn điểm và tài khoản. Bạn chắc chắn muốn xóa?'))
            window.location.href = 'index.php?page_layout=xoasinhvien&id=$id&xacnhan=1';
        else
            window.location.href = 'index.php?page_layout=sinhvien';
    </script>";
} else {
    mysqli_query($conn, "DELETE FROM diem WHERE sinh_vien_id = $id");
    mysqli_query($conn, "DELETE FROM tai_khoan WHERE sinh_vien_id = $id");
    mysqli_query($conn, "DELETE FROM sinh_vien WHERE id = $id");
    echo "<script>window.location.href='index.php?page_layout=sinhvien';</script>";
}
?>