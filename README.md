# Phone Store - PHP Thuần (Tối giản)

Đây là dự án website bán điện thoại viết bằng **PHP thuần**, **không dùng framework**, **không dùng API**, **không cần CSS/JS đẹp**, chỉ phục vụ mục đích học tập hoặc demo.

Người dùng không cần đăng nhập, admin cần đăng nhập để quản lý sản phẩm và đơn hàng.

---

## 1. Cấu trúc dự án

phone_store/
│
├── index.php # Trang chủ
├── db.php # Kết nối database
│
├── assets/ # CSS & JS cơ bản
│ ├── css/
│ │ └── style.css
│ └── js/
│ └── script.js
│
├── pages/ # Các trang user
│ ├── products.php # Danh sách sản phẩm
│ ├── product_detail.php # Chi tiết sản phẩm
│ └── cart.php # Giỏ hàng
│
├── admin/ # Quản trị
│ ├── login.php
│ ├── logout.php
│ ├── dashboard.php
│ │
│ ├── products/
│ │ ├── list.php
│ │ ├── add.php
│ │ ├── edit.php
│ │ └── delete.php
│ │
│ └── orders/
│ ├── list.php
│ └── detail.php
│
├── partials/ # HTML dùng chung
│ ├── header.php
│ └── footer.php
│
├── sql/
│ └── schema.sql # Cấu trúc database
│
└── README.md

---

## 2. Yêu cầu

-   PHP 7 trở lên
-   MySQL
-   Web server: Apache / Local server (XAMPP)

---

## 3. Cài đặt

1. Clone hoặc tải dự án về máy:
2. Tạo database trong MySQL:
```bash
git clone <repo_url>
```


2. Tạo database trong MySQL:
```sql
CREATE DATABASE phone_store;
```
3. Import file sql/schema.sql vào database vừa tạo.
4. Chỉnh sửa db.php nếu cần, ví dụ thay đổi tên database, username, password.
5. Chạy project trên local server, mở trình duyệt:
http://localhost/phone_store/

4. Sử dụng
#   Người dùng (Client)
- Xem danh sách sản phẩm: pages/products.php
- Xem chi tiết sản phẩm: pages/product_detail.php
- Quản lý giỏ hàng: pages/cart.php
- Không cần đăng nhập.

#   Admin
- Đăng nhập: admin/login.php
- Quản lý sản phẩm: admin/products/ (add, edit, delete)
- Quản lý đơn hàng: admin/orders/
- Bắt buộc đăng nhập để truy cập admin.

5. Ghi chú
- Dự án không lưu ảnh sản phẩm, chỉ lưu thông tin sản phẩm.
- Giỏ hàng sử dụng PHP session, không có cơ chế thanh toán.
- HTML tối giản, CSS/JS cơ bản, dễ tùy chỉnh.
- Dự án không có bảo mật, chỉ dùng cho mục đích học tập.

6. Mở rộng
- Thêm CSS/JS trong assets/ để cải thiện giao diện.