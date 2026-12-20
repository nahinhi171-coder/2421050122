# Website quản lý điểm sinh viên

Bài tập lớn học phần **Phát triển ứng dụng web** – nhóm 3 người.

Công nghệ: PHP 7.4 thuần (mysqli), MySQL/MariaDB, Bootstrap 5, chạy trên **XAMPP 7.4.16**.

## 1. Cài đặt

1. Copy thư mục `quan-ly-diem-sinh-vien` vào `C:\xampp\htdocs\`
2. Mở XAMPP Control Panel, bật **Apache** và **MySQL**
3. Tạo cơ sở dữ liệu, chọn 1 trong 2 cách:
   - Cách 1: vào http://localhost/phpmyadmin → tab **Nhập (Import)** → chọn file `database/quan_ly_diem_sv.sql` → Thực hiện
   - Cách 2: vào http://localhost/quan-ly-diem-sinh-vien/install.php → bấm **Cài đặt**
4. Truy cập http://localhost/quan-ly-diem-sinh-vien/

> File SQL sẽ xoá và tạo lại database `quan_ly_diem_sv`, có thể chạy lại bất cứ lúc nào để đưa dữ liệu về ban đầu.

## 2. Tài khoản dùng thử (mật khẩu đều là `123456`)

| Vai trò     | Tên đăng nhập             | Ghi chú                          |
|-------------|---------------------------|----------------------------------|
| Admin       | `admin`                   | Toàn quyền                       |
| Giảng viên  | `gv001` … `gv008`         | Tên đăng nhập = mã GV viết thường |
| Sinh viên   | `23010001`, `23020001`... | Tên đăng nhập = mã sinh viên     |

## 3. Chức năng

**Chung:** đăng nhập, đăng xuất, đổi mật khẩu, phân quyền theo 3 vai trò.

**Admin**
- Quản lý (thêm / sửa / xoá / tìm kiếm): Khoa, Lớp, Sinh viên, Giảng viên, Môn học, Học kỳ
- Mở lớp học phần, phân công giảng viên, thêm sinh viên vào lớp học phần (cả lớp hoặc từng em)
- Nhập điểm cho mọi lớp học phần, xuất bảng điểm ra Excel (CSV)
- Xem bảng điểm từng sinh viên, thống kê xếp loại học lực, phổ điểm, xếp hạng
- Quản lý tài khoản, đặt lại mật khẩu
- Thêm sinh viên / giảng viên sẽ **tự tạo tài khoản** đăng nhập

**Giảng viên**
- Xem các lớp học phần mình dạy, nhập điểm (tự tính điểm tổng kết khi gõ), xuất Excel

**Sinh viên**
- Xem thông tin cá nhân, điểm trung bình tích luỹ, xếp loại
- Xem / in bảng điểm theo từng học kỳ

## 4. Quy chế tính điểm

- Điểm tổng kết = Chuyên cần × 10% + Giữa kỳ × 30% + Cuối kỳ × 60% (làm tròn 1 chữ số)
- Quy đổi điểm chữ và hệ 4:

| Hệ 10      | Điểm chữ | Hệ 4 |
|------------|----------|------|
| 8.5 – 10   | A        | 4.0  |
| 8.0 – 8.4  | B+       | 3.5  |
| 7.0 – 7.9  | B        | 3.0  |
| 6.5 – 6.9  | C+       | 2.5  |
| 5.5 – 6.4  | C        | 2.0  |
| 5.0 – 5.4  | D+       | 1.5  |
| 4.0 – 4.9  | D        | 1.0  |
| < 4.0      | F        | 0    |

- Điểm TB tích luỹ (hệ 4) = Σ(điểm hệ 4 × số tín chỉ) / Σ số tín chỉ
- Xếp loại: Xuất sắc ≥ 3.6, Giỏi ≥ 3.2, Khá ≥ 2.5, Trung bình ≥ 2.0, còn lại Yếu

## 5. Cơ sở dữ liệu

| Bảng           | Ý nghĩa                                                        |
|----------------|----------------------------------------------------------------|
| `khoa`         | Khoa                                                           |
| `lop`          | Lớp hành chính, thuộc 1 khoa                                   |
| `sinh_vien`    | Sinh viên, thuộc 1 lớp                                         |
| `giang_vien`   | Giảng viên, thuộc 1 khoa                                       |
| `mon_hoc`      | Môn học, số tín chỉ                                            |
| `hoc_ky`       | Học kỳ, năm học                                                |
| `lop_hoc_phan` | Lớp học phần = môn học + giảng viên + học kỳ                   |
| `diem`         | Mỗi dòng = 1 sinh viên học 1 lớp học phần (điểm CC, GK, CK...)  |
| `tai_khoan`    | Tài khoản đăng nhập, vai trò admin / giang_vien / sinh_vien    |

Dữ liệu mẫu: 3 khoa, 4 lớp, 44 sinh viên, 8 giảng viên, 10 môn học, 3 học kỳ, 24 lớp học phần, 268 dòng điểm
(học kỳ 1 năm 2025-2026 đang học dở nên một số lớp mới có điểm chuyên cần, giữa kỳ).

## 6. Cấu trúc thư mục

```
quan-ly-diem-sinh-vien/
├── config/database.php      Kết nối CSDL, hằng số BASE_URL
├── includes/
│   ├── functions.php        Các hàm dùng chung (kiểm tra quyền, tính điểm, GPA...)
│   ├── header.php           Đầu trang + menu bên trái
│   └── footer.php           Cuối trang
├── assets/                  CSS, JS, Bootstrap (đã tải về, chạy không cần mạng)
├── database/quan_ly_diem_sv.sql   File tạo CSDL + dữ liệu mẫu
├── index.php                Trang chủ (khác nhau theo vai trò)
├── login.php, logout.php, doi_mat_khau.php, install.php
├── bang_diem.php            Bảng điểm của 1 sinh viên
├── khoa/  lop/  sinh_vien/  giang_vien/  mon_hoc/  hoc_ky/
│     └── index.php (danh sách) · them.php · sua.php · xoa.php
├── lop_hoc_phan/            Lớp học phần + sinh_vien.php (DS sinh viên của lớp HP)
├── diem/                    nhap_diem.php, xuat_excel.php
├── thong_ke/                Thống kê kết quả học tập
└── tai_khoan/               Quản lý tài khoản
```

## 7. Gợi ý phân công (3 thành viên)

| Thành viên | Phần việc |
|------------|-----------|
| Thành viên 1 | Thiết kế CSDL + dữ liệu mẫu, đăng nhập / phân quyền / đổi mật khẩu, layout chung (header, footer, CSS), quản lý tài khoản |
| Thành viên 2 | Quản lý danh mục: Khoa, Lớp, Sinh viên, Giảng viên, Môn học, Học kỳ |
| Thành viên 3 | Lớp học phần, nhập điểm, xuất Excel, bảng điểm sinh viên, trang chủ, thống kê |

> Nếu thư mục dự án đặt tên khác, sửa `BASE_URL` trong `config/database.php`.
