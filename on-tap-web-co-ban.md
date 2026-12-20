# Hệ Thống Kiến Thức Lập Trình Web Cơ Bản (Ôn Tập Kiểm Tra)

Tài liệu này tổng hợp toàn bộ kiến thức từ `bai1` đến `bai13-php` trong thư mục `2421050157`, đồng thời **bổ sung** các phần quan trọng thường gặp khi làm bài kiểm tra thực hành (Validation JS, CSS Grid/Position/Responsive, Đăng xuất PHP, Bảo mật/lỗi thường gặp).

---

## 1. HTML Cơ Bản

### 1.1. Cấu trúc chuẩn một trang HTML
```html
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tiêu đề trang</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <!-- Nội dung trang web -->
    <script src="script.js"></script>
</body>
</html>
```

### 1.2. Các thẻ thường dùng
- **Văn bản & Bố cục**: `<h1>`..`<h6>`, `<p>`, `<br>`, `<hr>`, `<div>` (khối), `<span>` (nội tuyến), `<header>`, `<nav>`, `<main>`, `<section>`, `<footer>`.
- **Liên kết & Hình ảnh & Nhúng**:
  - `<a href="duong-dan.html" target="_blank">Chữ hiển thị</a>`
  - `<img src="img/anh.jpg" alt="Mô tả ảnh" width="200">`
  - `<iframe src="https://www.youtube.com/embed/ID_VIDEO" frameborder="0" allowfullscreen></iframe>`
- **Danh sách**:
  - Không thứ tự: `<ul><li>Mục 1</li><li>Mục 2</li></ul>`
  - Có thứ tự: `<ol><li>Bước 1</li></ol>`
- **Bảng (`table`)** *(rất hay dùng khi hiển thị dữ liệu PHP)*:
```html
<table border="1" cellspacing="0" cellpadding="8">
    <thead>
        <tr>
            <th>STT</th>
            <th>Tên phim</th>
            <th>Hành động</th>
        </tr>
    </thead>
    <tbody>
        <tr>
            <td>1</td>
            <td>Interstellar</td>
            <td><a href="sua.php?id=1">Sửa</a> | <a href="xoa.php?id=1">Xóa</a></td>
        </tr>
    </tbody>
</table>
```

### 1.3. Form (`<form>`)
> **Lưu ý**: Nếu form có `<input type="file">`, bắt buộc phải có `enctype="multipart/form-data"` và `method="POST"`.

```html
<form action="xuly.php" method="POST" enctype="multipart/form-data">
    <input type="text" name="hoTen" placeholder="Nhập họ tên" required>
    <input type="password" name="matKhau" placeholder="Mật khẩu">
    <input type="number" name="tuoi" min="1" max="100">
    <input type="date" name="ngaySinh">
    <input type="email" name="email">
    
    <!-- Radio (chọn 1, cùng name) -->
    <input type="radio" name="gioiTinh" value="Nam" checked> Nam
    <input type="radio" name="gioiTinh" value="Nu"> Nữ

    <!-- Checkbox (chọn nhiều) -->
    <input type="checkbox" name="soThich[]" value="Phim"> Xem phim

    <!-- Select (danh sách thả xuống) -->
    <select name="theLoai">
        <option value="">-- Chọn thể loại --</option>
        <option value="1">Hành động</option>
    </select>

    <!-- Upload file -->
    <input type="file" name="fileToUpload" accept="image/*">

    <button type="submit" name="submit">Gửi</button>
</form>
```

---

## 2. CSS Cơ Bản & Bố Cục (Layout)

### 2.1. Cách nhúng & Selector
- **Nhúng ngoài**: `<link rel="stylesheet" href="style.css">`
- **Selector**:
  - Thẻ: `p { color: red; }`
  - Class (`.`): `.khoi { width: 400px; }`
  - ID (`#`): `#header { height: 60px; }`
  - Con cháu: `.menu ul li a { text-decoration: none; }`
  - Trạng thái: `button:hover { background-color: darkblue; }`

### 2.2. Box Model
```css
.box {
    width: 300px;
    padding: 10px 20px;      /* Khoảng cách bên trong (trên/dưới 10px, trái/phải 20px) */
    margin: 20px auto;       /* Khoảng cách bên ngoài (auto để căn giữa khối có width) */
    border: 1px solid #ccc;  /* Viền */
    border-radius: 8px;      /* Bo góc */
    box-sizing: border-box;  /* Giữ width không bị phình to khi thêm padding/border */
}
```

### 2.3. Flexbox (Chia bố cục 1 chiều - hàng/cột)
```css
.container {
    display: flex;
    flex-direction: row;         /* row (ngang) | column (dọc) */
    justify-content: space-between; /* Căn trục chính: center | flex-start | flex-end | space-around */
    align-items: center;         /* Căn trục phụ: center | flex-start | flex-end | stretch */
    gap: 15px;                   /* Khoảng cách giữa các phần tử con */
    flex-wrap: wrap;             /* Tự xuống dòng khi hết chỗ */
}
```

### 2.4. *(Bổ sung)* CSS Grid (Chia lưới nhiều cột đều nhau)
```css
.grid-container {
    display: grid;
    grid-template-columns: repeat(4, 1fr); /* 4 cột bằng nhau */
    gap: 20px;
}
```

### 2.5. *(Bổ sung)* Position & Responsive
- **Position**:
  - `position: relative;` (làm gốc tọa độ cho phần tử con)
  - `position: absolute; top: 10px; right: 10px;` (định vị theo cha `relative` gần nhất)
  - `position: fixed; top: 0; left: 0; width: 100%;` (cố định trên màn hình khi cuộn, ví dụ navbar)
- **Responsive (`@media`)**:
```css
@media (max-width: 768px) {
    .grid-container {
        grid-template-columns: repeat(2, 1fr); /* Mobile/Tablet còn 2 cột */
    }
}
```

---

## 3. JavaScript & DOM

### 3.1. Cú pháp cơ bản
```javascript
// Biến
let ten = "An";          // Có thể gán lại
const PI = 3.14;         // Hằng số

// Mảng & Object
let dsPhim = [
    { id: 1, ten: "Mai", nam: 2024 },
    { id: 2, ten: "Bố già", nam: 2021 }
];

// Vòng lặp & Điều kiện
for (let i = 0; i < dsPhim.length; i++) {
    if (dsPhim[i].id == 1) {
        console.log(dsPhim[i].ten);
    }
}

// Hàm
function chonVid(id) {
    // xử lý
}
```

### 3.2. Thao tác DOM (Document Object Model)
- **Chọn phần tử**:
  - `document.getElementById('id_name')`
  - `document.getElementsByClassName('class_name')[0]`
  - `document.getElementsByTagName('iframe')[0]`
  - `document.querySelector('.class_name')` *(lấy phần tử đầu tiên khớp selector)*
  - `document.querySelectorAll('.item')` *(lấy danh sách tất cả phần tử khớp)*
- **Thay đổi nội dung & thuộc tính**:
  - `el.innerHTML = "<b>Nội dung mới</b>";` (hoặc `el.textContent = "Chữ thuần";`)
  - `el.src = "img/moi.jpg";`
  - `el.value = "Giá trị mới";` (dùng cho `<input>`, `<select>`)
  - `el.style.color = "red";`
  - `el.classList.add("active");` / `el.classList.remove("active");` / `el.classList.toggle("active");`

### 3.3. Sự kiện & *(Bổ sung)* Kiểm tra dữ liệu Form (Validation)
```html
<form id="formDangKy" onsubmit="return kiemTraForm()">
    <input type="text" id="username" placeholder="Tên đăng nhập">
    <input type="password" id="password" placeholder="Mật khẩu">
    <p id="thongBao" style="color: red;"></p>
    <button type="submit">Đăng ký</button>
</form>

<script>
function kiemTraForm() {
    let user = document.getElementById("username").value.trim();
    let pass = document.getElementById("password").value;
    let tb = document.getElementById("thongBao");

    if (user === "" || pass === "") {
        tb.textContent = "Vui lòng nhập đầy đủ thông tin!";
        return false; // Ngăn form submit
    }
    if (pass.length < 6) {
        tb.textContent = "Mật khẩu phải từ 6 ký tự trở lên!";
        return false;
    }
    return true; // Cho phép submit
}
</script>
```

---

## 4. SQL (MySQL) Cơ Bản

### 4.1. Tạo Database & Bảng
```sql
CREATE DATABASE IF NOT EXISTS quan_ly_phim;
USE quan_ly_phim;

CREATE TABLE the_loai (
    id INT AUTO_INCREMENT PRIMARY KEY,
    ten_the_loai VARCHAR(100) NOT NULL
);

CREATE TABLE phim (
    id INT AUTO_INCREMENT PRIMARY KEY,
    ten_phim VARCHAR(255) NOT NULL,
    nam_phat_hanh DATE,
    the_loai_id INT,
    poster VARCHAR(255),
    FOREIGN KEY (the_loai_id) REFERENCES the_loai(id)
);
```

### 4.2. Các câu lệnh CRUD trong SQL
- **SELECT (Lấy dữ liệu)**:
```sql
SELECT * FROM phim;
SELECT phim.*, the_loai.ten_the_loai 
FROM phim 
JOIN the_loai ON phim.the_loai_id = the_loai.id
WHERE phim.ten_phim LIKE '%Mai%'
ORDER BY phim.id DESC;
```
- **INSERT (Thêm dữ liệu)**:
```sql
INSERT INTO the_loai (ten_the_loai) VALUES ('Hành động');
```
- **UPDATE (Cập nhật dữ liệu)** *(luôn phải có `WHERE`)*:
```sql
UPDATE the_loai SET ten_the_loai = 'Tâm lý' WHERE id = 1;
```
- **DELETE (Xóa dữ liệu)** *(luôn phải có `WHERE`)*:
```sql
DELETE FROM the_loai WHERE id = 1;
```

---

## 5. PHP & Kết Nối MySQL

### 5.1. Kết nối Database (`connect.php`)
```php
<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "netflix";

$conn = new mysqli($servername, $username, $password, $dbname);
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
?>
```

### 5.2. Hiển thị danh sách (Read)
```php
<?php
include 'connect.php';
$sql = "SELECT * FROM the_loai";
$result = mysqli_query($conn, $sql);
?>
<table border="1">
    <tr>
        <th>ID</th>
        <th>Tên thể loại</th>
        <th>Chức năng</th>
    </tr>
    <?php while ($row = mysqli_fetch_array($result)) { ?>
    <tr>
        <td><?php echo $row['id']; ?></td>
        <td><?php echo $row['ten_the_loai']; ?></td>
        <td>
            <a href="sua.php?id=<?php echo $row['id']; ?>">Sửa</a> |
            <a href="xoa.php?id=<?php echo $row['id']; ?>" onclick="return confirm('Bạn có chắc muốn xóa?')">Xóa</a>
        </td>
    </tr>
    <?php } ?>
</table>
```

### 5.3. Thêm dữ liệu (Create)
```php
<?php
include 'connect.php';
if (isset($_POST['submit'])) {
    $ten = $_POST['tenTheLoai'];
    $sql = "INSERT INTO the_loai (ten_the_loai) VALUES ('$ten')";
    if (mysqli_query($conn, $sql)) {
        header("Location: danhmuc.php");
        exit();
    } else {
        echo "Lỗi: " . mysqli_error($conn);
    }
}
?>
```

### 5.4. Sửa dữ liệu (Update)
```php
<?php
include 'connect.php';
$id = $_GET['id']; // Lấy id từ URL: sua.php?id=1

// 1. Lấy dữ liệu cũ để điền vào form
$sql_old = "SELECT * FROM the_loai WHERE id = $id";
$row = mysqli_fetch_assoc(mysqli_query($conn, $sql_old));

// 2. Xử lý khi bấm nút Cập nhật
if (isset($_POST['submit'])) {
    $tenMoi = $_POST['tenTheLoai'];
    $sql_update = "UPDATE the_loai SET ten_the_loai = '$tenMoi' WHERE id = $id";
    if (mysqli_query($conn, $sql_update)) {
        header("Location: danhmuc.php");
        exit();
    }
}
?>
<form method="POST">
    <input type="text" name="tenTheLoai" value="<?php echo $row['ten_the_loai']; ?>">
    <button type="submit" name="submit">Cập nhật</button>
</form>
```

### 5.5. Xóa dữ liệu (Delete)
```php
<?php
include 'connect.php';
if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $sql = "DELETE FROM the_loai WHERE id = $id";
    mysqli_query($conn, $sql);
}
header("Location: danhmuc.php");
exit();
?>
```

### 5.6. Upload File (`$_FILES`)
```php
<?php
if (isset($_POST['submit']) && isset($_FILES['fileToUpload'])) {
    $target_dir = "upload/";
    $fileName = basename($_FILES["fileToUpload"]["name"]);
    $target_file = $target_dir . $fileName;

    if (move_uploaded_file($_FILES["fileToUpload"]["tmp_name"], $target_file)) {
        // Lưu $target_file vào database
    }
}
?>
```

### 5.7. Đăng nhập, Session & *(Bổ sung)* Đăng xuất
- **Đăng nhập (`dangnhap.php`)**:
```php
<?php
session_start();
include 'connect.php';

if (isset($_POST['tenDangNhap']) && isset($_POST['matKhau'])) {
    $user = $_POST['tenDangNhap'];
    $pass = $_POST['matKhau'];

    $sql = "SELECT * FROM nguoi_dung WHERE ten_dang_nhap = '$user' AND mat_khau = '$pass'";
    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result) > 0) {
        $_SESSION['dangnhap'] = $user;
        header("Location: index.php");
        exit();
    } else {
        echo "Sai tên đăng nhập hoặc mật khẩu!";
    }
}
?>
```
- **Kiểm tra đăng nhập ở trang cần bảo vệ (`index.php`)**:
```php
<?php
session_start();
if (!isset($_SESSION['dangnhap'])) {
    header("Location: dangnhap.php");
    exit();
}
?>
```
- **Đăng xuất (`dangxuat.php`)**:
```php
<?php
session_start();
session_destroy();
header("Location: dangnhap.php");
exit();
?>
```

---

## 6. Checklist Nhanh Khi Làm Bài Kiểm Tra
1. **Đường dẫn & Tên file**: Kiểm tra kỹ `action="..."`, `href="..."`, `src="..."` xem có đúng tên file và thư mục không.
2. **Thuộc tính `name` trong Form**: Tên trong `$_POST['ten_bien']` phải khớp **chính xác 100%** với `name="ten_bien"` trong thẻ `<input>` / `<select>`.
3. **Upload ảnh**: Form bắt buộc phải có `method="POST"` và `enctype="multipart/form-data"`, thư mục `upload/` phải tồn tại.
4. **Session**: `session_start()` phải đặt ở **dòng đầu tiên** của file PHP trước khi xuất bất kỳ thẻ HTML nào.
5. **SQL**: Luôn kiểm tra `WHERE id = $id` khi viết `UPDATE` và `DELETE` để tránh sửa/xóa nhầm toàn bộ bảng.
