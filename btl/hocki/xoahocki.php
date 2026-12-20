<?php
$id = (int)$_GET['id'];
mysqli_query($conn, "DELETE FROM lop_hoc_phan WHERE hoc_ky_id = $id");
mysqli_query($conn, "DELETE FROM hoc_ky WHERE id = $id");
echo "<script>window.location.href='index.php?page_layout=hocki';</script>";
?>